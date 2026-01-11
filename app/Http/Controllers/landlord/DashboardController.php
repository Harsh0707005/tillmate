<?php

namespace App\Http\Controllers\landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\landlord\Tenant;
use Illuminate\Support\Facades\Artisan;
use App\Traits\AutoUpdateTrait;
use App\Traits\ENVFilePutContent;
use Exception;
use ZipArchive;
use Illuminate\Support\Facades\File;
use Stancl\Tenancy\Exceptions\TenantDatabaseDoesNotExistException;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    use AutoUpdateTrait, ENVFilePutContent;

    private $versionUpgradeInfo = [];

	public function __construct()
    {
		$this->middleware(['auth']);
        $this->versionUpgradeInfo = $this->isUpdateAvailable();
	}

    public function index()
    {
        $versionUpgradeData = $this->versionUpgradeInfo;

        $tenants = Tenant::all();
        $active_tenants = $tenants->where('expiry_date', '>=', now()->toDateString());
        $packages = DB::table('packages')->where('is_active', 1)->get();
        $package_count = $packages->count();
        $received_amount = DB::table('payments')->sum('amount');

        $subscription_value = 0;
        foreach ($tenants as $tenant) {
            if (isset($tenant->package_id, $tenant->subscription_type)) {
                $package = $packages->firstWhere('id', $tenant->package_id);
                if ($package) {
                    $subscription_value += ($tenant->subscription_type == 'yearly') ? $package->yearly_fee : $package->monthly_fee;
                }
            }
        }

        $now = now();

        // Financial Metrics
        $totalRevenueMTD = DB::table('payments')->whereYear('created_at', $now->year)->whereMonth('created_at', $now->month)->sum('amount');
        $totalRevenueYTD = DB::table('payments')->whereYear('created_at', $now->year)->sum('amount');
        $couponsUsed = DB::table('coupons')->sum('used');
        $averageSaleValue = DB::table('payments')->avg('amount');

        // Revenue by Plan Tier
        $revenueByPlan = DB::table('packages')
            ->leftJoin('tenants', 'packages.id', '=', DB::raw("JSON_UNQUOTE(JSON_EXTRACT(tenants.data, '$.package_id'))"))
            ->leftJoin('payments', 'tenants.id', '=', 'payments.tenant_id')
            ->select('packages.name', DB::raw('SUM(payments.amount) as total_revenue'))
            ->groupBy('packages.name')
            ->get();

        // Tenant Metrics
        $totalTenants = $tenants->count();
        $activeTenants = $active_tenants->count();
        $expiredTenants = $totalTenants - $activeTenants;
        $newSignupsThisWeek = DB::table('tenants')->where('created_at', '>=', $now->startOfWeek())->count();

        // Sales Trend (Last 7 Days) - This will be calculated within the tenant loop.
        $salesTrend = [];

        // Sales Activity Metrics
        $totalSalesToday = 0;
        $totalTransactionsToday = 0;
        $tenantSalesThisWeek = [];
        $topCategories = [];
        $topBrands = [];

        // Exclude the 'mainul' system tenant from sales calculations
        $tenantsForSales = $tenants->where('id', '!=', 'mainul');

        // Process each tenant individually to gracefully handle missing databases
        foreach ($tenantsForSales as $tenantModel) {
            try {
                tenancy()->run($tenantModel->id, function ($tenant) use (&$totalSalesToday, &$totalTransactionsToday, &$tenantSalesThisWeek, &$topCategories, &$topBrands, &$salesTrend) {
                    $today = now()->toDateString();
                    $startOfWeek = now()->startOfWeek();

                    $totalSalesToday += DB::table('sales')->whereDate('created_at', $today)->sum('grand_total');
                    $totalTransactionsToday += DB::table('sales')->whereDate('created_at', $today)->count();

                    $salesThisWeek = DB::table('sales')->where('created_at', '>=', $startOfWeek)->sum('grand_total');
                    $tenantSalesThisWeek[] = ['name' => $tenant->id, 'total_sales' => $salesThisWeek];

                    // Top Product Categories
                    $categoriesData = DB::table('product_sales')
                        ->join('products', 'product_sales.product_id', '=', 'products.id')
                        ->join('categories', 'products.category_id', '=', 'categories.id')
                        ->select('categories.name', DB::raw('SUM(product_sales.total) as total_revenue'))
                        ->groupBy('categories.name')
                        ->get();

                    foreach ($categoriesData as $data) {
                        if (isset($topCategories[$data->name])) {
                            $topCategories[$data->name] += $data->total_revenue;
                        } else {
                            $topCategories[$data->name] = $data->total_revenue;
                        }
                    }

                    // Top Brands
                    $brandsData = DB::table('product_sales')
                        ->join('products', 'product_sales.product_id', '=', 'products.id')
                        ->join('brands', 'products.brand_id', '=', 'brands.id')
                        ->select('brands.title', DB::raw('SUM(product_sales.total) as total_revenue'))
                        ->groupBy('brands.title')
                        ->get();

                    foreach ($brandsData as $data) {
                        if (isset($topBrands[$data->title])) {
                            $topBrands[$data->title] += $data->total_revenue;
                        } else {
                            $topBrands[$data->title] = $data->total_revenue;
                        }
                    }

                    // Sales Trend Data
                    $dailySales = DB::table('sales')
                        ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(grand_total) as total_sales'))
                        ->where('created_at', '>=', now()->copy()->subDays(6))
                        ->groupBy('date')
                        ->get();

                    foreach ($dailySales as $sale) {
                        if (isset($salesTrend[$sale->date])) {
                            $salesTrend[$sale->date] += $sale->total_sales;
                        } else {
                            $salesTrend[$sale->date] = $sale->total_sales;
                        }
                    }
                });
            } catch (TenantDatabaseDoesNotExistException $e) {
                // Log the missing database but continue processing other tenants
                Log::warning("Tenant database does not exist, skipping: {$tenantModel->id}", [
                    'tenant_id' => $tenantModel->id,
                    'exception' => $e->getMessage()
                ]);
                continue;
            } catch (Exception $e) {
                // Log other exceptions but continue processing other tenants
                Log::error("Error processing tenant: {$tenantModel->id}", [
                    'tenant_id' => $tenantModel->id,
                    'exception' => $e->getMessage()
                ]);
                continue;
            }
        }

        $averageSalePerTenantThisWeek = count($tenantSalesThisWeek) > 0 ? array_sum(array_column($tenantSalesThisWeek, 'total_sales')) / count($tenantSalesThisWeek) : 0;

        usort($tenantSalesThisWeek, function ($a, $b) {
            return $b['total_sales'] <=> $a['total_sales'];
        });

        $top3Tenants = array_slice($tenantSalesThisWeek, 0, 3);

    // Finalize Sales Trend Data
    $period = \Carbon\CarbonPeriod::create(now()->subDays(6), now());
    $dailyTotals = [];
    foreach ($period as $date) {
        $formattedDate = $date->toDateString();
        $dailyTotals[$formattedDate] = $salesTrend[$formattedDate] ?? 0;
    }
    ksort($dailyTotals);
    $salesTrend = $dailyTotals;

        arsort($topCategories);
        arsort($topBrands);

        $topCategories = array_slice($topCategories, 0, 5, true);
        $topBrands = array_slice($topBrands, 0, 5, true);

        return view('landlord.dashboard', compact(
            'tenants', 'active_tenants', 'package_count', 'subscription_value', 'received_amount', 'versionUpgradeData',
            'totalRevenueMTD', 'totalRevenueYTD', 'revenueByPlan', 'couponsUsed', 'averageSaleValue',
            'totalTenants', 'activeTenants', 'expiredTenants', 'newSignupsThisWeek', 'salesTrend',
            'totalSalesToday', 'totalTransactionsToday', 'averageSalePerTenantThisWeek', 'top3Tenants',
            'topCategories', 'topBrands'
        ));
    }


    public function newVersionReleasePage()
    {
		// Below line is deprecated, this code is needed for the client version 1.5.1 and below
        $this->dataWriteInENVFile('APP_ENV', 'local');
		// Below line is deprecated, this code is needed for the client version 1.5.1 and below

        $versionUpgradeData = [];
        $versionUpgradeData = $this->versionUpgradeInfo;
        return view('version_upgrade.index', compact('versionUpgradeData'));
    }


    public function versionUpgrade(Request $request) {
        $versionUpgradeData = [];
        $versionUpgradeData = $this->versionUpgradeInfo;
        $version_upgrade_file_url = $this->versionUpgradeFileUrl($request->purchasecode);

        if (!$version_upgrade_file_url) {
            return redirect()->back()->with('not_permitted', 'Wrong Purchase Code !');
        }

        try {
            //Check file is exist
            $header_array = @get_headers($version_upgrade_file_url);
            if(!strpos($header_array[0], '200')) {
                throw new Exception("Something wrong. Please contact with support team.");
            }

            $this->fileTransferProcess($version_upgrade_file_url);

            if ($versionUpgradeData['latest_version_db_migrate_enable']==true){
                Artisan::call('migrate --path=database/migrations/landlord');
                Artisan::call('db:seed');
                $tenant_all = Tenant::all();
                if(count($tenant_all)) {
                    Artisan::call('tenants:migrate');
                    Artisan::call('tenants:seed');
                }
            }

            Artisan::call('optimize:clear');

            $this->dataWriteInENVFile('VERSION', $versionUpgradeData['demo_version']);

            return redirect()->back()->with('message', 'Version Upgraded Successfully !!!');

        }
        catch(Exception $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }
    }

    public function fileTransferProcess($version_upgrade_file_url)
    {
        $remote_file_name = pathinfo($version_upgrade_file_url)['basename'];
        $local_file = base_path('/'.$remote_file_name);
        $copy = copy($version_upgrade_file_url, $local_file);
        if ($copy) {
            // ****** Unzip ********
            $zip = new ZipArchive;
            $file = base_path($remote_file_name);
            $res = $zip->open($file);
            if ($res === TRUE) {
                $zip->extractTo(base_path('/'));
                $zip->close();

                // ****** Delete Zip File ******
                File::delete(base_path($remote_file_name));
            }
        }
    }
}
