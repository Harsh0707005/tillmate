<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Returns;
use App\Models\ReturnPurchase;
use App\Models\ProductPurchase;
use App\Models\Purchase;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Payroll;
use App\Models\Quotation;
use App\Models\Payment;
use App\Models\Account;
use App\Models\Product_Sale;
use App\Models\Customer;
use App\Models\CashRegister;
use App\Models\Product;
use App\Models\RewardPointSetting;
use App\Models\Product_Warehouse;
use App\Models\Unit;
use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use App\Models\landlord\Tenant as LandlordTenant;
use App\Models\landlord\Package;
use Cache;
use DB;
use Auth;
use Illuminate\Support\Facades\Schema;
use Printing;
use Rawilk\Printing\Contracts\Printer;
use Spatie\Permission\Models\Role;
use App\Traits\AutoUpdateTrait;
use App\Traits\ENVFilePutContent;
use Illuminate\Support\Facades\Artisan;
use Exception;
use ZipArchive;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
/*use vendor\autoload;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\Printer;*/

class HomeController extends Controller
{
    use AutoUpdateTrait, ENVFilePutContent;

    private $versionUpgradeInfo = [];

	public function __construct()
    {
        if(!config('database.connections.saleprosaas_landlord')) {
            $this->versionUpgradeInfo = $this->isUpdateAvailable();
        }
	}

    public function home()
    {
        return view('backend.home');
    }

    public function index()
    {
        return redirect('dashboard');
    }

    public function documentation()
    {
        $general_setting =  Cache::remember('general_setting', 60*60*24*365, function () {
            return DB::table('general_settings')->latest()->first();
        });
        return view('backend.documentation', compact('general_setting'));
    }

    public function ecomDocumentation()
    {
        $general_setting =  Cache::remember('general_setting', 60*60*24*365, function () {
            return DB::table('general_settings')->latest()->first();
        });
        return view('backend.ecom-documentation', compact('general_setting'));
    }

    public function landlordDocumentation()
    {
        $general_setting =  Cache::remember('general_setting', 60*60*24*365, function () {
            return DB::table('general_settings')->latest()->first();
        });
        return view('landlord.documentation', compact('general_setting'));
    }

    public function addonList()
    {
        if(!config('database.connections.saleprosaas_landlord')) {
            $role = Role::find(Auth::user()->role_id);
            if(!$role->hasPermissionTo('addons')) {
                return redirect('dashboard')->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
            }
        }
        return view('backend.addonlist');
    }

    public function dashboard(Request $request)
    {
        // Get timeframe from request (7, 30, or 'all'), default to 7 days
        $timeframe_days = $request->input('timeframe', 7);
        
        // Calculate date range based on timeframe
        if ($timeframe_days === 'all') {
            $timeframe_start_date = '2000-01-01'; // Very early date for "all time"
            $timeframe_end_date = date('Y-m-d');
        } else {
            $timeframe_days = (int)$timeframe_days;
            $timeframe_start_date = date('Y-m-d', strtotime("-{$timeframe_days} days"));
            $timeframe_end_date = date('Y-m-d');
        }
        
        // Redirect cashiers (role_id = 4) with sales-add permission to POS
        if(Auth::user()->role_id == 4) {
            $role = Role::find(Auth::user()->role_id);
            if($role && $role->hasPermissionTo('sales-add')) {
                return redirect('/pos');
            }
        }

        // Write your translatable strings in JSON format below
        // $jsonData = '{
        //     "Date Wise": "Date Wise",
        //     "Random": "Random",
        //     "Sequesntial": "Sequesntial"
        // }';

        // $translations = json_decode($jsonData, true);

        // $languages = DB::table('languages')->pluck('language');

        // foreach ($languages as $locale) {
        //     foreach ($translations as $key => $value) {
        //         // Optional: Check if this translation already exists to avoid duplication
        //         $exists = DB::table('translations')
        //             ->where('locale', $locale)
        //             ->where('key', $key)
        //             ->exists();

        //         if (!$exists) {
        //             DB::table('translations')->insert([
        //                 'locale' => $locale,
        //                 'group' => 'db',
        //                 'key' => $key,
        //                 'value' => $value,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ]);
        //         }
        //     }
        // };

        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();

        if(in_array('restaurant',explode(',',cache()->get('general_setting')->modules))){
            if(Auth::user()->role_id > 2 && isset(Auth::user()->kitchen_id)){

                $result = (new \Modules\Restaurant\Http\Controllers\KitchenController)->dashboard();

                return $result;
            }
        }

        if(Auth::user()->role_id == 5) {
            $customer = Customer::select('id', 'points')->where('user_id', Auth::id())->first();
            $lims_sale_data = Sale::with('warehouse')->where('customer_id', $customer->id)->orderBy('created_at', 'desc')->get();
            $lims_payment_data = DB::table('payments')
                           ->join('sales', 'payments.sale_id', '=', 'sales.id')
                           ->where('customer_id', $customer->id)
                           ->select('payments.*', 'sales.reference_no as sale_reference')
                           ->orderBy('payments.created_at', 'desc')
                           ->get();
            $lims_quotation_data = Quotation::with('biller', 'customer', 'supplier', 'user')->orderBy('id', 'desc')->where('customer_id', $customer->id)->orderBy('created_at', 'desc')->get();

            $lims_return_data = Returns::with('warehouse', 'customer', 'biller')->where('customer_id', $customer->id)->orderBy('created_at', 'desc')->get();
            $lims_reward_point_setting_data = RewardPointSetting::select('per_point_amount')->latest()->first();
            return view('backend.customer_index', compact('customer', 'lims_sale_data', 'lims_payment_data', 'lims_quotation_data', 'lims_return_data', 'lims_reward_point_setting_data'));
        }

        $start_date = date("Y").'-'.date("m").'-'.'01';
        $end_date = date("Y").'-'.date("m").'-'.date('t', mktime(0, 0, 0, date("m"), 1, date("Y")));
        $yearly_sale_amount = [];

        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own')
        {
            $product_sale_data = Sale::join('product_sales', 'sales.id','=', 'product_sales.sale_id')
                ->select(DB::raw('product_sales.product_id, product_sales.product_batch_id, product_sales.sale_unit_id, sum(product_sales.qty) as sold_qty, sum(product_sales.return_qty) as return_qty, sum(product_sales.total) as sold_amount'))
                ->where('sales.user_id', Auth::id())
                ->whereDate('sales.created_at', '>=' , $start_date)
                ->whereDate('sales.created_at', '<=' , $end_date)
                ->groupBy('product_sales.product_id', 'product_sales.product_batch_id')
                ->get();
            $product_cost = $this->calculateAverageCOGS($product_sale_data);
            $revenue = Sale::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum(DB::raw('grand_total - shipping_cost'));
            $return = Returns::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
            $purchase_return = ReturnPurchase::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
            $expense = Expense::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $income = Income::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $purchase = Purchase::whereDate('created_at', '>=', $start_date)
                ->where('user_id', Auth::id())
                ->whereDate('created_at', '<=', $end_date)
                ->sum('grand_total');
            $purchase = $purchase - $purchase_return;
            $revenue = $revenue - $return;
            $payroll = Payroll::whereDate('created_at', '>=', $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=', $end_date)->sum('amount');
            $profit = $revenue + $income - $product_cost - $expense - $payroll;
            $stock_count = Product_Warehouse::sum('qty');
        }
        else
        {
            $product_sale_data = Product_Sale::join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->select(DB::raw('
                    product_sales.product_id,
                    product_sales.product_batch_id,
                    product_sales.sale_unit_id,
                    sum(product_sales.qty) as sold_qty,
                    sum(product_sales.return_qty) as return_qty,
                    sum(product_sales.total) as sold_total
                '))
                ->whereDate('sales.created_at', '>=', $start_date)
                ->whereDate('sales.created_at', '<=', $end_date)
                ->groupBy('product_sales.product_id', 'product_sales.product_batch_id', 'product_sales.sale_unit_id')
                ->get();
            $product_cost = $this->calculateAverageCOGS($product_sale_data);
            $revenue = Sale::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum(DB::raw('grand_total - shipping_cost'));
            $expense = Expense::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $income = Income::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $return = Returns::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
            $purchase_return = ReturnPurchase::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
            $purchase = Purchase::whereDate('created_at', '>=', $start_date)
                ->where('user_id', Auth::id())
                ->whereDate('created_at', '<=', $end_date)
                ->sum('grand_total');
            $purchase = $purchase - $purchase_return;
            $revenue = $revenue - $return;
            $payroll = Payroll::whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date)->sum('amount');
            $profit = $revenue + $income - $product_cost - $expense - $payroll;
            $stock_count = Product_Warehouse::sum('qty');
        }

        //cash flow of last 6 months
        $start = strtotime(date('Y-m-01', strtotime('-6 month', strtotime(date('Y-m-d') ))));
        $end = strtotime(date('Y-m-'.date('t', mktime(0, 0, 0, date("m"), 1, date("Y")))));

        while($start < $end)
        {
            $start_date = date("Y-m", $start).'-'.'01';
            $end_date = date("Y-m", $start).'-'.date('t', mktime(0, 0, 0, date("m", $start), 1, date("Y", $start)));

            if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                $recieved_amount = DB::table('payments')->whereNotNull('sale_id')->whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->where('user_id', Auth::id())->sum('amount');
                $sent_amount = DB::table('payments')->whereNotNull('purchase_id')->whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->where('user_id', Auth::id())->sum('amount');
                $return_amount = Returns::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->where('user_id', Auth::id())->sum('grand_total');
                $purchase_return_amount = ReturnPurchase::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->where('user_id', Auth::id())->sum('grand_total');
                $expense_amount = Expense::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->where('user_id', Auth::id())->sum('amount');
                $payroll_amount = Payroll::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->where('user_id', Auth::id())->sum('amount');
            }
            else {
                $recieved_amount = DB::table('payments')->whereNotNull('sale_id')->whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
                $sent_amount = DB::table('payments')->whereNotNull('purchase_id')->whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
                $return_amount = Returns::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
                $purchase_return_amount = ReturnPurchase::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
                $expense_amount = Expense::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
                $payroll_amount = Payroll::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
            }
            $sent_amount = $expense_amount + $payroll_amount;

            $payment_recieved[] = number_format((float)($recieved_amount + $purchase_return_amount), config('decimal'), '.', '');
            $payment_sent[] = number_format((float)$sent_amount, config('decimal'), '.', '');
            $returns_data[] = number_format((float)$return_amount, config('decimal'), '.', '');
            $month[] = date("F", strtotime($start_date));
            $start = strtotime("+1 month", $start);
        }
        // yearly report
        $start = strtotime(date("Y") .'-01-01');
        $end = strtotime(date("Y") .'-12-31');
        while($start < $end)
        {
            $start_date = date("Y").'-'.date('m', $start).'-'.'01';
            $end_date = date("Y").'-'.date('m', $start).'-'.date('t', mktime(0, 0, 0, date("m", $start), 1, date("Y", $start)));
            if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                $sale_amount = Sale::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->where('user_id', Auth::id())->sum('grand_total');
                $purchase_amount = Purchase::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->where('user_id', Auth::id())->sum('grand_total');
            }
            else{
                $sale_amount = Sale::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
                $purchase_amount = Purchase::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
            }
            $yearly_sale_amount[] = number_format((float)$sale_amount, config('decimal'), '.', '');
            $yearly_purchase_amount[] = number_format((float)$purchase_amount, config('decimal'), '.', '');
            $start = strtotime("+1 month", $start);
        }
        //making strict mode true for this query
        config()->set('database.connections.mysql.strict', true);
        DB::reconnect();
        //fetching data for auto updates
        if(!config('database.connections.saleprosaas_landlord') && Auth::user()->role_id <= 2) {
            $versionUpgradeData = [];
            $versionUpgradeData = $this->versionUpgradeInfo;
        }
        else {
            $versionUpgradeData = [];
        }
        
        // Check company name and completion status
        $general_setting = Cache::get('general_setting');
        if (!$general_setting) {
            $general_setting = DB::table('general_settings')->latest()->first();
        }
        $companyNameFilled = !empty($general_setting->company_name ?? '');
        
        // Check completion status for each task
        $productCount = Product::count();
        $staffCount = DB::table('users')->where('role_id', '>', 1)->count();
        $hasProducts = $productCount > 0;
        
        // Check if purchase has been added (at least one purchase exists)
        $hasStock = Purchase::exists();
        
        $hasStaff = $staffCount > 1; // More than just the admin
        
        // Check if Powertranz is properly configured in general_settings
        $hasIntegrations = false;
        if ($general_setting) {
            // Check if at least one Powertranz field is configured (not null)
            if (!empty($general_setting->powertranz_id) || 
                !empty($general_setting->powertranz_password) ||
                !empty($general_setting->powertranz_hosted_page) ||
                !empty($general_setting->powertranz_page_name) ||
                !empty($general_setting->powertranz_details)) {
                $hasIntegrations = true;
            }
        }
        
        // Show quick setup if onboarding not completed OR if not all tasks are completed
        $onboardingCompleted = Auth::user()->onboarding_completed ?? false;
        $allTasksCompleted = $hasProducts && $hasStock && $hasStaff && $hasIntegrations;
        $showQuickSetup = ($onboardingCompleted == false) || !$allTasksCompleted;
        
        // Calculate Today's Sales (sales done on current date today)
        $today_date = date('Y-m-d');
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
            $todays_sales = Sale::whereDate('created_at', $today_date)
                ->where('user_id', Auth::id())
                ->sum(DB::raw('grand_total - shipping_cost'));
        } else {
            $todays_sales = Sale::whereDate('created_at', $today_date)
                ->sum(DB::raw('grand_total - shipping_cost'));
        }
        
        // Calculate MTD Sales (total sales for this month until today)
        $mtd_start_date = date("Y").'-'.date("m").'-'.'01';
        $mtd_end_date = date('Y-m-d');
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
            $mtd_sales = Sale::whereDate('created_at', '>=', $mtd_start_date)
                ->whereDate('created_at', '<=', $mtd_end_date)
                ->where('user_id', Auth::id())
                ->sum(DB::raw('grand_total - shipping_cost'));
        } else {
            $mtd_sales = Sale::whereDate('created_at', '>=', $mtd_start_date)
                ->whereDate('created_at', '<=', $mtd_end_date)
                ->sum(DB::raw('grand_total - shipping_cost'));
        }
        
        // Get Wallet Balance
        $wallet_balance = 0;
        if(config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if($tenantId) {
                $wallet = Wallet::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->first();
                if($wallet) {
                    $wallet_balance = (float) $wallet->balance;
                }
            }
        }
        
        // Calculate Stock Value (sum of qty * cost for all products in warehouses)
        $stock_value = DB::table('product_warehouse')
            ->join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->sum(DB::raw('product_warehouse.qty * products.cost'));
        
        // Calculate Sales Channel breakdown (using timeframe)
        $sales_channel_start_date = $timeframe_start_date;
        $sales_channel_end_date = $timeframe_end_date;
        
        // POS (In-Store) Sales - sales with cash_register_id (POS sales)
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
            $pos_sales = Sale::whereNotNull('cash_register_id')
                ->whereDate('created_at', '>=', $sales_channel_start_date)
                ->whereDate('created_at', '<=', $sales_channel_end_date)
                ->where('user_id', Auth::id())
                ->sum(DB::raw('grand_total - shipping_cost'));
        } else {
            $pos_sales = Sale::whereNotNull('cash_register_id')
                ->whereDate('created_at', '>=', $sales_channel_start_date)
                ->whereDate('created_at', '<=', $sales_channel_end_date)
                ->sum(DB::raw('grand_total - shipping_cost'));
        }
        
        // Digital Items Sales - wallet transactions for gift cards and mobile topups
        $digital_items_sales = 0;
        if(config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if($tenantId) {
                $digital_items_sales = WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('type', 'debit')
                    ->where('status', 'completed')
                    ->whereDate('created_at', '>=', $sales_channel_start_date)
                    ->whereDate('created_at', '<=', $sales_channel_end_date)
                    ->where(function($query) {
                        $query->where('description', 'like', '%Gift Card%')
                              ->orWhere('description', 'like', '%Mobile Topup%')
                              ->orWhere('description', 'like', '%gift card%')
                              ->orWhere('description', 'like', '%mobile topup%');
                    })
                    ->sum('amount');
            }
        }
        
        // Invoice Payments (One-time payments) - all non-POS sales with is_recurring = 0
        // Subscription Sales (Recurring payments) - all non-POS sales with is_recurring = 1
        // Non-POS sales are identified by cash_register_id IS NULL
        $invoice_payments = 0;
        $subscription_sales = 0;

        try {
            // Check if column exists
            if (Schema::hasColumn('sales', 'is_recurring')) {
                // One-time payments: non-POS sales with is_recurring = 0
                if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                    $invoice_payments = Sale::whereNull('cash_register_id')
                        ->where('is_recurring', 0)
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->where('user_id', Auth::id())
                        ->sum(DB::raw('grand_total - shipping_cost'));
                } else {
                    $invoice_payments = Sale::whereNull('cash_register_id')
                        ->where('is_recurring', 0)
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->sum(DB::raw('grand_total - shipping_cost'));
                }

                // Subscription Sales (Recurring payments) - non-POS sales with is_recurring = 1
                if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                    $subscription_sales = Sale::whereNull('cash_register_id')
                        ->where('is_recurring', 1)
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->where('user_id', Auth::id())
                        ->sum(DB::raw('grand_total - shipping_cost'));
                } else {
                    $subscription_sales = Sale::whereNull('cash_register_id')
                        ->where('is_recurring', 1)
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->sum(DB::raw('grand_total - shipping_cost'));
                }
            } else {
                // Column doesn't exist yet - all non-POS sales are considered one-time payments
                if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                    $invoice_payments = Sale::whereNull('cash_register_id')
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->where('user_id', Auth::id())
                        ->sum(DB::raw('grand_total - shipping_cost'));
                } else {
                    $invoice_payments = Sale::whereNull('cash_register_id')
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->sum(DB::raw('grand_total - shipping_cost'));
                }
            }
        } catch (\Exception $e) {
            // If there's an error, log it and default to 0
            \Log::error('Error calculating invoice_payments/subscription_sales: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            $invoice_payments = 0;
            $subscription_sales = 0;
        }
        
        // Payment Methods breakdown (using timeframe)
        $payment_methods_start_date = $timeframe_start_date;
        $payment_methods_end_date = $timeframe_end_date;
        
        $base_query = function() use ($payment_methods_start_date, $payment_methods_end_date) {
            $query = DB::table('payments')
                ->join('sales', 'payments.sale_id', '=', 'sales.id')
                ->whereDate('payments.created_at', '>=', $payment_methods_start_date)
                ->whereDate('payments.created_at', '<=', $payment_methods_end_date)
                ->whereNotNull('payments.sale_id');
                
            if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                $query->where('sales.user_id', Auth::id());
            }
            
            return $query;
        };
        
        // Get payment methods breakdown
        $cash_amount = $base_query()->where('payments.paying_method', 'Cash')->sum('payments.amount');
        $cards_amount = $base_query()->where('payments.paying_method', 'Cards')->sum('payments.amount');
        $qr_amount = $base_query()->where('payments.paying_method', 'QR')->sum('payments.amount');
        $credit_iou_amount = $base_query()->where('payments.paying_method', 'Credit/IOU')->sum('payments.amount');
        $wallet_amount = $base_query()->where('payments.paying_method', 'Wallet')->sum('payments.amount');
        $others_amount = $base_query()->whereNotIn('payments.paying_method', ['Cash', 'Cards', 'QR', 'Credit/IOU', 'Wallet'])->sum('payments.amount');
        
        $total_payment_methods_amount = $cash_amount + $cards_amount + $qr_amount + $credit_iou_amount + $wallet_amount + $others_amount;
        $total_payment_methods_transactions = $base_query()->count();
        
        // Sales Summary (using timeframe)
        $sales_summary_start_date = $timeframe_start_date;
        $sales_summary_end_date = $timeframe_end_date;
        
        // POS Sales Summary
        $pos_sales_summary_query = Sale::whereNotNull('cash_register_id')
            ->whereDate('created_at', '>=', $sales_summary_start_date)
            ->whereDate('created_at', '<=', $sales_summary_end_date);
            
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
            $pos_sales_summary_query->where('user_id', Auth::id());
        }
        
        $pos_sales_summary = $pos_sales_summary_query->sum(DB::raw('grand_total - shipping_cost'));
        $pos_transactions_count = (clone $pos_sales_summary_query)->count();
        
        // Digital Items Sales Summary
        $digital_sales_summary = 0;
        $digital_transactions_count = 0;
        if(config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if($tenantId) {
                $digital_transactions = WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('type', 'debit')
                    ->where('status', 'completed')
                    ->whereDate('created_at', '>=', $sales_summary_start_date)
                    ->whereDate('created_at', '<=', $sales_summary_end_date)
                    ->where(function($query) {
                        $query->where('description', 'like', '%Gift Card%')
                              ->orWhere('description', 'like', '%Mobile Topup%')
                              ->orWhere('description', 'like', '%gift card%')
                              ->orWhere('description', 'like', '%mobile topup%');
                    })
                    ->get();
                $digital_sales_summary = $digital_transactions->sum('amount');
                $digital_transactions_count = $digital_transactions->count();
            }
        }
        
        // Combined Sales Summary
        $combined_sales_summary = $pos_sales_summary + $digital_sales_summary;
        $combined_transactions_count = $pos_transactions_count + $digital_transactions_count;

        // Combined Payment Methods (Digital Items are considered Wallet payments)
        $combined_cash_amount = $cash_amount;
        $combined_cards_amount = $cards_amount;
        $combined_qr_amount = $qr_amount;
        $combined_credit_iou_amount = $credit_iou_amount;
        $combined_wallet_amount = $wallet_amount + $digital_sales_summary;
        $combined_others_amount = $others_amount;
        
        $combined_payment_methods_amount = $combined_cash_amount + $combined_cards_amount + $combined_qr_amount + $combined_credit_iou_amount + $combined_wallet_amount + $combined_others_amount;
        $combined_payment_methods_transactions = $total_payment_methods_transactions + $digital_transactions_count;
        
        // Calculate margin (for now, using a simple calculation - you may need to adjust based on your business logic)
        $pos_margin = $pos_sales_summary * 0.05; // 5% margin as placeholder
        $digital_margin = $digital_sales_summary * 0.05; // 5% margin as placeholder
        $combined_margin = $combined_sales_summary * 0.05; // 5% margin as placeholder
        
        // Cashflow Chart Data (using timeframe)
        $cashflow_chart_dates = [];
        $cashflow_chart_sales = [];
        $cashflow_chart_purchases = [];
        $cashflow_chart_expenses = [];
        $cashflow_chart_max_value = 0;
        
        // Determine number of days to show in chart
        if ($timeframe_days === 'all') {
            $chart_days = 30; // Show last 30 days for "all time"
        } else {
            $chart_days = min((int)$timeframe_days, 30); // Cap at 30 days for chart
        }
        
        $cashflow_chart_start_date = date('Y-m-d', strtotime("-{$chart_days} days"));
        
        for ($i = $chart_days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $cashflow_chart_dates[] = date('d/m', strtotime("-$i days"));
            
            // Sales for this day
            if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                $day_sales = Sale::whereDate('created_at', $date)
                    ->where('user_id', Auth::id())
                    ->sum(DB::raw('grand_total - shipping_cost'));
                $day_purchases = Purchase::whereDate('created_at', $date)
                    ->where('user_id', Auth::id())
                    ->sum('grand_total');
                $day_expenses = Expense::whereDate('created_at', $date)
                    ->where('user_id', Auth::id())
                    ->sum('amount');
            } else {
                $day_sales = Sale::whereDate('created_at', $date)
                    ->sum(DB::raw('grand_total - shipping_cost'));
                $day_purchases = Purchase::whereDate('created_at', $date)
                    ->sum('grand_total');
                $day_expenses = Expense::whereDate('created_at', $date)
                    ->sum('amount');
            }
            
            $cashflow_chart_sales[] = (float)$day_sales;
            $cashflow_chart_purchases[] = (float)$day_purchases;
            $cashflow_chart_expenses[] = (float)$day_expenses;
            
            $day_max = max($day_sales, $day_purchases, $day_expenses);
            if ($day_max > $cashflow_chart_max_value) {
                $cashflow_chart_max_value = $day_max;
            }
        }
        
        // Round max value to nearest nice number for Y-axis
        if ($cashflow_chart_max_value > 0) {
            $cashflow_chart_max_value = ceil($cashflow_chart_max_value / 50000) * 50000; // Round to nearest 50k
            if ($cashflow_chart_max_value < 50000) {
                $cashflow_chart_max_value = 50000;
            }
        } else {
            $cashflow_chart_max_value = 200000; // Default max
        }
        
        // Profit Overview Chart Data (using timeframe)
        $profit_chart_dates = [];
        $profit_chart_sales = [];
        $profit_chart_expenses = [];
        $profit_chart_profits = [];
        $profit_chart_max_abs_value = 0;
        
        // Use same chart_days as cashflow chart
        for ($i = $chart_days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $profit_chart_dates[] = date('d/m', strtotime("-$i days"));
            
            // Sales and Expenses for this day (same as cashflow chart)
            if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                $day_sales = Sale::whereDate('created_at', $date)
                    ->where('user_id', Auth::id())
                    ->sum(DB::raw('grand_total - shipping_cost'));
                $day_expenses = Expense::whereDate('created_at', $date)
                    ->where('user_id', Auth::id())
                    ->sum('amount');
            } else {
                $day_sales = Sale::whereDate('created_at', $date)
                    ->sum(DB::raw('grand_total - shipping_cost'));
                $day_expenses = Expense::whereDate('created_at', $date)
                    ->sum('amount');
            }
            
            $profit = $day_sales - $day_expenses;
            
            $profit_chart_sales[] = (float)$day_sales;
            $profit_chart_expenses[] = (float)$day_expenses;
            $profit_chart_profits[] = (float)$profit;
            
            // Find max absolute value for scaling
            $day_max_abs = max(abs($day_sales), abs($day_expenses), abs($profit));
            if ($day_max_abs > $profit_chart_max_abs_value) {
                $profit_chart_max_abs_value = $day_max_abs;
            }
        }
        
        // Round max value to nearest nice number for Y-axis (25k steps)
        if ($profit_chart_max_abs_value > 0) {
            $profit_chart_max_abs_value = ceil($profit_chart_max_abs_value / 25000) * 25000; // Round to nearest 25k
            if ($profit_chart_max_abs_value < 25000) {
                $profit_chart_max_abs_value = 25000;
            }
        } else {
            $profit_chart_max_abs_value = 25000; // Default max
        }
        
        // Top Physical Products (using timeframe)
        $top_products_start_date = $timeframe_start_date;
        $top_products_end_date = $timeframe_end_date;
        
        $base_physical_query = function() use ($top_products_start_date, $top_products_end_date) {
            $query = Product_Sale::join('products', 'product_sales.product_id', '=', 'products.id')
                ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->select(
                    'products.id',
                    'products.name',
                    'products.code',
                    'products.image',
                    DB::raw('SUM(product_sales.qty) as items_sold'),
                    DB::raw('SUM(product_sales.total) as revenue')
                )
                ->whereDate('product_sales.created_at', '>=', $top_products_start_date)
                ->whereDate('product_sales.created_at', '<=', $top_products_end_date)
                ->where('products.is_active', true);
                
            // Check if type column exists, if not, assume all are physical
            try {
                $query->where(function($q) {
                    $q->whereNull('products.type')
                      ->orWhere('products.type', '!=', 'digital')
                      ->orWhere('products.type', '=', 'standard');
                });
            } catch (\Exception $e) {
                // If type column doesn't exist, just continue
            }
            
            if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                $query->where('sales.user_id', Auth::id());
            }
            
            return $query;
        };
        
        $top_physical_products = $base_physical_query()
            ->groupBy('products.id', 'products.name', 'products.code', 'products.image')
            ->orderBy('items_sold', 'desc')
            ->take(5)
            ->get();
        
        // Top Digital Products (Last 7 days) - from wallet transactions or digital product sales
        $top_digital_products = collect();
        if(config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if($tenantId) {
                // Get digital products from wallet transactions
                $digital_transactions = WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('type', 'debit')
                    ->where('status', 'completed')
                    ->whereDate('created_at', '>=', $top_products_start_date)
                    ->whereDate('created_at', '<=', $top_products_end_date)
                    ->where(function($query) {
                        $query->where('description', 'like', '%Gift Card%')
                              ->orWhere('description', 'like', '%Mobile Topup%')
                              ->orWhere('description', 'like', '%gift card%')
                              ->orWhere('description', 'like', '%mobile topup%')
                              ->orWhere('description', 'like', '%Netflix%')
                              ->orWhere('description', 'like', '%Spotify%')
                              ->orWhere('description', 'like', '%Apple%')
                              ->orWhere('description', 'like', '%Xbox%');
                    })
                    ->select('description', DB::raw('COUNT(*) as items_sold'), DB::raw('SUM(amount) as revenue'))
                    ->groupBy('description')
                    ->orderBy('items_sold', 'desc')
                    ->take(5)
                    ->get()
                    ->map(function($item) {
                        return (object)[
                            'id' => null,
                            'name' => $item->description,
                            'code' => '',
                            'image' => null,
                            'items_sold' => $item->items_sold,
                            'revenue' => $item->revenue
                        ];
                    });
                $top_digital_products = $digital_transactions;
            }
        }
        
        // Also try to get from product_sales if digital products exist
        try {
            $digital_products_from_sales = Product_Sale::join('products', 'product_sales.product_id', '=', 'products.id')
                ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->select(
                    'products.id',
                    'products.name',
                    'products.code',
                    'products.image',
                    DB::raw('SUM(product_sales.qty) as items_sold'),
                    DB::raw('SUM(product_sales.total) as revenue')
                )
                ->whereDate('product_sales.created_at', '>=', $top_products_start_date)
                ->whereDate('product_sales.created_at', '<=', $top_products_end_date)
                ->where('products.type', '=', 'digital')
                ->where('products.is_active', true);
                
            if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                $digital_products_from_sales->where('sales.user_id', Auth::id());
            }
            
            $digital_from_sales = $digital_products_from_sales
                ->groupBy('products.id', 'products.name', 'products.code', 'products.image')
                ->orderBy('items_sold', 'desc')
                ->take(5)
                ->get();
                
            if($digital_from_sales->count() > 0) {
                $top_digital_products = $digital_from_sales;
            }
        } catch (\Exception $e) {
            // If type column doesn't exist, use wallet transactions only
        }
        
        // Slow Moving Items (products with low sales in last 30 days - less than 5 items sold)
        $slow_moving_start_date = date('Y-m-d', strtotime('-30 days'));
        $slow_moving_query = Product_Sale::join('products', 'product_sales.product_id', '=', 'products.id')
            ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
            ->select('products.id', DB::raw('SUM(product_sales.qty) as total_sold'))
            ->whereDate('product_sales.created_at', '>=', $slow_moving_start_date)
            ->where('products.is_active', true)
            ->groupBy('products.id')
            ->havingRaw('SUM(product_sales.qty) < 5');
            
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
            $slow_moving_query->where('sales.user_id', Auth::id());
        }
        
        $slow_moving_count = (clone $slow_moving_query)->count();
        
        // Also include products with no sales in last 30 days
        $products_with_sales = (clone $slow_moving_query)->pluck('products.id');
        $products_no_sales = Product::where('is_active', true)
            ->whereNotIn('id', $products_with_sales)
            ->count();
        
        $slow_moving_count = $slow_moving_count + $products_no_sales;
        
        // Low Stock SKUs (products with qty < reorder_level or qty < 10)
        $low_stock_count = Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->where(function($query) {
                $query->whereColumn('product_warehouse.qty', '<', 'products.alert_quantity')
                      ->orWhere('product_warehouse.qty', '<', 10);
            })
            ->where('product_warehouse.qty', '>', 0)
            ->distinct('products.id')
            ->count('products.id');
        
        // Out of Stock SKUs
        $out_of_stock_count = Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->where('product_warehouse.qty', '<=', 0)
            ->distinct('products.id')
            ->count('products.id');
        
        // Open Purchase Orders (purchases with status != 3 (received) or payment_status != 2 (paid))
        $open_purchase_orders = Purchase::where(function($query) {
            $query->where('status', '!=', 3)
                  ->orWhere('payment_status', '!=', 2);
        })->count();
        
        // Pending Refunds (returns that haven't been fully processed)
        $pending_refunds = Returns::count();
        
        // Unpaid Invoices (quotations that are sent but not yet converted to sales)
        // Note: Since quotations table doesn't have payment_status, we'll count sent quotations
        // that haven't been converted to sales (assuming sent quotations = invoices)
        $unpaid_invoices = Quotation::where('quotation_status', 2) // 2 = Sent
            ->count();
        
        // Register Status (check if any cash register is open)
        $register_status = CashRegister::where('status', 1)->exists();
        $register_status_text = $register_status ? 'Register Open' : 'Register Closed';
        
        // Customer Insights (using timeframe)
        $customer_insights_start_date = $timeframe_start_date;
        $customer_insights_end_date = $timeframe_end_date;
        
        // Total customers
        $total_customers = Customer::count();
        
        // New customers (created in last 7 days)
        $new_customers = Customer::whereDate('created_at', '>=', $customer_insights_start_date)
            ->whereDate('created_at', '<=', $customer_insights_end_date)
            ->count();
        
        // Customers who made purchases in last 7 days
        $customers_with_sales = Sale::whereDate('created_at', '>=', $customer_insights_start_date)
            ->whereDate('created_at', '<=', $customer_insights_end_date);
            
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
            $customers_with_sales->where('user_id', Auth::id());
        }
        
        $customers_with_sales_ids = (clone $customers_with_sales)->distinct()->pluck('customer_id');
        
        // Returning customers (customers who made purchases in last 7 days but were created before)
        $returning_customers = Customer::whereIn('id', $customers_with_sales_ids)
            ->whereDate('created_at', '<', $customer_insights_start_date)
            ->count();
        
        // Outstanding Credit (customers with negative balance - expense > deposit)
        $outstanding_credit_customers = Customer::whereRaw('COALESCE(expense, 0) > COALESCE(deposit, 0)')
            ->count();
        
        $outstanding_credit_amount = Customer::whereRaw('COALESCE(expense, 0) > COALESCE(deposit, 0)')
            ->selectRaw('SUM(COALESCE(expense, 0) - COALESCE(deposit, 0)) as total_credit')
            ->value('total_credit') ?? 0;
        
        // Top Spenders (using timeframe)
        $top_spenders = Sale::join('customers', 'sales.customer_id', '=', 'customers.id')
            ->select('customers.id', 'customers.name', DB::raw('SUM(sales.grand_total - sales.shipping_cost) as total_spent'))
            ->whereDate('sales.created_at', '>=', $customer_insights_start_date)
            ->whereDate('sales.created_at', '<=', $customer_insights_end_date);
            
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
            $top_spenders->where('sales.user_id', Auth::id());
        }
        
        $top_spenders = $top_spenders
            ->groupBy('customers.id', 'customers.name')
            ->orderBy('total_spent', 'desc')
            ->take(5)
            ->get();
        
        // Get trial information if tenant is on trial (time-based, no Stripe required)
        $trialDaysRemaining = null;
        $isOnTrial = false;
        $trialExpired = false;
        
        try {
            // Get current tenant - try multiple methods
            $tenant = null;
            $tenantId = null;
            
            if (function_exists('tenant') && tenant()) {
                $tenant = tenant();
                $tenantId = $tenant->id ?? null;
            } else {
                // Fallback: get tenant ID from subdomain
                $host = request()->getHost();
                $subdomain = explode('.', $host)[0];
                if ($subdomain && $subdomain !== 'www' && $subdomain !== env('CENTRAL_DOMAIN')) {
                    $tenantId = $subdomain;
                }
            }
            
            // If we have tenant ID but not tenant object, fetch from landlord DB
            if ($tenantId && !$tenant) {
                $tenant = LandlordTenant::on('saleprosaas_landlord')->find($tenantId);
            }
            
            if ($tenant) {
                // Get package to check if it's a free trial package
                $packageId = null;
                if (isset($tenant->package_id)) {
                    $packageId = $tenant->package_id;
                } else {
                    // Try to get from tenant's general_settings (tenant DB)
                    $general_setting = Cache::get('general_setting');
                    if ($general_setting && isset($general_setting->package_id)) {
                        $packageId = $general_setting->package_id;
                    }
                }
                
                if ($packageId) {
                    // Packages are in landlord database, not tenant database
                    $package = Package::on('saleprosaas_landlord')->find($packageId);
                    
                    // Check if package has free trial enabled
                    if ($package && $package->is_free_trial) {
                        // Get expiry date from tenant
                        $expiryDate = null;
                        if (isset($tenant->expiry_date) && $tenant->expiry_date) {
                            $expiryDate = Carbon::parse($tenant->expiry_date);
                        } else {
                            // Fallback: calculate from tenant creation date + free_trial_limit
                            $general_setting = Cache::get('general_setting');
                            if (!$general_setting) {
                                $general_setting = DB::table('general_settings')->latest()->first();
                            }
                            
                            // Use .env variable if set, otherwise fall back to general_settings
                            $trialDays = env('TRIAL_DAYS', $general_setting->free_trial_limit ?? 7);
                            $createdAt = $tenant->created_at ?? Carbon::now();
                            $expiryDate = Carbon::parse($createdAt)->addDays($trialDays);
                        }
                        
                        if ($expiryDate) {
                            $now = Carbon::now();
                            
                            if ($expiryDate->isFuture()) {
                                // Trial is still active
                                $trialDaysRemaining = max(0, $now->diffInDays($expiryDate, false));
                                $isOnTrial = true;
                                
                                \Log::info('Trial active', [
                                    'tenant_id' => $tenantId,
                                    'days_remaining' => $trialDaysRemaining,
                                    'expiry_date' => $expiryDate->toDateString()
                                ]);
                            } else {
                                // Trial has expired
                                $trialExpired = true;
                                \Log::info('Trial expired', [
                                    'tenant_id' => $tenantId,
                                    'expiry_date' => $expiryDate->toDateString()
                                ]);
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error checking trial status', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
        
        return view('backend.index', compact('revenue', 'purchase', 'expense', 'return', 'purchase_return', 'profit', 'payment_recieved', 'payment_sent', 'returns_data', 'month', 'yearly_sale_amount', 'yearly_purchase_amount', 'versionUpgradeData', 'payroll', 'stock_count', 'showQuickSetup', 'companyNameFilled', 'hasProducts', 'hasStock', 'hasStaff', 'hasIntegrations', 'todays_sales', 'mtd_sales', 'wallet_balance', 'stock_value', 'pos_sales', 'digital_items_sales', 'invoice_payments', 'subscription_sales', 'cash_amount', 'cards_amount', 'qr_amount', 'credit_iou_amount', 'wallet_amount', 'others_amount', 'total_payment_methods_amount', 'total_payment_methods_transactions', 'pos_sales_summary', 'pos_transactions_count', 'digital_sales_summary', 'digital_transactions_count', 'combined_sales_summary', 'combined_transactions_count', 'pos_margin', 'digital_margin', 'combined_margin', 'combined_cash_amount', 'combined_cards_amount', 'combined_qr_amount', 'combined_credit_iou_amount', 'combined_wallet_amount', 'combined_others_amount', 'combined_payment_methods_amount', 'combined_payment_methods_transactions', 'cashflow_chart_dates', 'cashflow_chart_sales', 'cashflow_chart_purchases', 'cashflow_chart_expenses', 'cashflow_chart_max_value', 'profit_chart_dates', 'profit_chart_sales', 'profit_chart_expenses', 'profit_chart_profits', 'profit_chart_max_abs_value', 'top_physical_products', 'top_digital_products', 'slow_moving_count', 'low_stock_count', 'out_of_stock_count', 'open_purchase_orders', 'pending_refunds', 'unpaid_invoices', 'register_status', 'register_status_text', 'total_customers', 'new_customers', 'returning_customers', 'outstanding_credit_customers', 'outstanding_credit_amount', 'top_spenders', 'trialDaysRemaining', 'isOnTrial', 'trialExpired', 'general_setting'));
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
                Artisan::call('migrate');
                Artisan::call('db:seed');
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

    public function yearlyBestSellingPrice()
    {
        //making strict mode false for this query
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();
        $yearly_best_selling_price = Product_Sale::join('products', 'products.id', '=', 'product_sales.product_id')
        ->select(DB::raw('products.name as product_name, products.code as product_code, products.image as product_images, sum(total) as total_price'))
        ->whereDate('product_sales.created_at', '>=' , date("Y").'-01-01')
        ->whereDate('product_sales.created_at', '<=' , date("Y").'-12-31')
        ->groupBy('products.code')
        ->orderBy('total_price', 'desc')
        ->take(5)
        ->get();

        return response()->json($yearly_best_selling_price);
    }

    public function yearlyBestSellingQty()
    {
        //making strict mode false for this query
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();
        $yearly_best_selling_qty = Product_Sale::join('products', 'products.id', '=', 'product_sales.product_id')
        ->select(DB::raw('products.name as product_name, products.code as product_code, products.image as product_images, sum(product_sales.qty) as sold_qty'))
        ->whereDate('product_sales.created_at', '>=' , date("Y").'-01-01')
        ->whereDate('product_sales.created_at', '<=' , date("Y").'-12-31')
        ->groupBy('products.code')
        ->orderBy('sold_qty', 'desc')
        ->take(5)
        ->get();

        return response()->json($yearly_best_selling_qty);
    }

    public function monthlyBestSellingQty()
    {
        //making strict mode false for this query
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();
        $start_date = date("Y").'-'.date("m").'-'.'01';
        $end_date = date("Y").'-'.date("m").'-'.date('t', mktime(0, 0, 0, date("m"), 1, date("Y")));
        $best_selling_qty = Product_Sale::join('products', 'products.id', '=', 'product_sales.product_id')
        ->select(DB::raw('products.name as product_name, products.code as product_code, products.image as product_images, sum(product_sales.qty) as sold_qty'))
        ->whereDate('product_sales.created_at', '>=' , $start_date)
        ->whereDate('product_sales.created_at', '<=' , $end_date)
        ->groupBy('products.code')
        ->orderBy('sold_qty', 'desc')
        ->take(5)
        ->get();

        return response()->json($best_selling_qty);
    }

    public function recentSale()
    {
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own')
        {
            $recent_sale = Sale::join('customers', 'customers.id', '=', 'sales.customer_id')->select('sales.id','sales.reference_no','sales.sale_status','sales.created_at','sales.grand_total','sales.user_id','customers.name')->orderBy('id', 'desc')->where('sales.user_id', Auth::id())->take(5)->get();
            return response()->json($recent_sale);
        }
        else
        {
            $recent_sale = Sale::join('customers', 'customers.id', '=', 'sales.customer_id')->select('sales.id','sales.reference_no','sales.sale_status','sales.created_at','sales.grand_total','customers.name')->orderBy('id', 'desc')->take(5)->get();
            return response()->json($recent_sale);
        }
    }

    public function recentPurchase()
    {
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own')
        {
            $recent_purchase = Purchase::leftJoin('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')->select('purchases.id','purchases.reference_no','purchases.status','purchases.created_at','purchases.grand_total','purchases.user_id','suppliers.name')->orderBy('id', 'desc')->where('purchases.user_id', Auth::id())->take(5)->get();
            return response()->json($recent_purchase);
        }
        else
        {
            $recent_purchase = Purchase::leftJoin('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')->select('purchases.id','purchases.reference_no','purchases.status','purchases.created_at','purchases.grand_total','suppliers.name')->orderBy('id', 'desc')->take(5)->get();
            return response()->json($recent_purchase);
        }
    }

    public function recentQuotation()
    {
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own')
        {
            $recent_quotation = Quotation::join('customers', 'customers.id', '=', 'quotations.customer_id')->select('quotations.id','quotations.reference_no','quotations.quotation_status','quotations.created_at','quotations.grand_total','quotations.user_id','customers.name')->orderBy('id', 'desc')->where('quotations.user_id', Auth::id())->take(5)->get();
            return response()->json($recent_quotation);
        }
        else
        {
            $recent_quotation = Quotation::join('customers', 'customers.id', '=', 'quotations.customer_id')->select('quotations.id','quotations.reference_no','quotations.quotation_status','quotations.created_at','quotations.grand_total','customers.name')->orderBy('id', 'desc')->take(5)->get();
            return response()->json($recent_quotation);
        }
    }

    public function recentPayment()
    {
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own')
        {
            $recent_payment = Payment::select('id','payment_reference','amount','paying_method','created_at','user_id')->orderBy('id', 'desc')->where('user_id', Auth::id())->take(5)->get();
            return response()->json($recent_payment);
        }
        else
        {
            $recent_payment = Payment::select('id','payment_reference','amount','paying_method','created_at')->orderBy('id', 'desc')->take(5)->get();
            return response()->json($recent_payment);
        }
    }

    public function dashboardFilter($start_date, $end_date, $warehouse_id)
    {
        if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
            config()->set('database.connections.mysql.strict', false);
            DB::reconnect();
            $product_sale_data = Sale::join('product_sales', 'sales.id','=', 'product_sales.sale_id')
                ->select(DB::raw('product_sales.product_id, product_sales.product_batch_id, sale_unit_id, sum(product_sales.qty) as sold_qty, sum(product_sales.total) as sold_amount'))
                ->where('sales.user_id', Auth::id())
                ->whereDate('sales.created_at', '>=' , $start_date)
                ->whereDate('sales.created_at', '<=' , $end_date)
                ->groupBy('product_sales.product_id', 'product_sales.product_batch_id')
                ->get();
            config()->set('database.connections.mysql.strict', true);
            DB::reconnect();
            $product_cost = $this->calculateAverageCOGS($product_sale_data);
            $revenue = Sale::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum(DB::raw('grand_total - shipping_cost'));
            $return = Returns::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
            $purchase_return = ReturnPurchase::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
            $expense = Expense::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $income = Income::whereDate('created_at', '>=' , $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $purchase = Purchase::whereDate('created_at', '>=', $start_date)
                ->where('user_id', Auth::id())
                ->whereDate('created_at', '<=', $end_date)
                ->sum('grand_total');
            $purchase = $purchase - $purchase_return;
            $revenue = $revenue - $return;
            $payroll = Payroll::whereDate('created_at', '>=', $start_date)->where('user_id', Auth::id())->whereDate('created_at', '<=', $end_date)->sum('amount');
            $profit = $revenue + $income - $product_cost - $expense - $payroll;
            \Log::info('Dashboard Payroll Value: ' . $payroll);
            
            // Calculate Today's Sales
            $today_date = date('Y-m-d');
            $todays_sales = Sale::whereDate('created_at', $today_date)
                ->where('user_id', Auth::id())
                ->sum(DB::raw('grand_total - shipping_cost'));
            
            // Calculate MTD Sales
            $mtd_start_date = date("Y").'-'.date("m").'-'.'01';
            $mtd_end_date = date('Y-m-d');
            $mtd_sales = Sale::whereDate('created_at', '>=', $mtd_start_date)
                ->whereDate('created_at', '<=', $mtd_end_date)
                ->where('user_id', Auth::id())
                ->sum(DB::raw('grand_total - shipping_cost'));
            
            // Get Wallet Balance
            $wallet_balance = 0;
            if(config('database.connections.saleprosaas_landlord')) {
                $tenantId = tenant()->id ?? null;
                if($tenantId) {
                    $wallet = Wallet::on('saleprosaas_landlord')
                        ->where('tenant_id', $tenantId)
                        ->first();
                    if($wallet) {
                        $wallet_balance = (float) $wallet->balance;
                    }
                }
            }
            
            // Calculate Stock Value
            if ($warehouse_id && $warehouse_id != 0) {
                $stock_value = DB::table('product_warehouse')
                    ->join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where('products.is_active', true)
                    ->where('product_warehouse.warehouse_id', $warehouse_id)
                    ->sum(DB::raw('product_warehouse.qty * products.cost'));
                $stock_count = Product_Warehouse::where('warehouse_id', $warehouse_id)->sum('qty');
                $out_of_stock_count = Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where('products.is_active', true)->where('product_warehouse.warehouse_id', $warehouse_id)
                    ->where('product_warehouse.qty', '<=', 0)->distinct('products.id')->count('products.id');
            } else {
                $stock_value = DB::table('product_warehouse')
                    ->join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where('products.is_active', true)
                    ->sum(DB::raw('product_warehouse.qty * products.cost'));
                $stock_count = Product_Warehouse::sum('qty');
                $out_of_stock_count = Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where('products.is_active', true)->where('product_warehouse.qty', '<=', 0)
                    ->distinct('products.id')->count('products.id');
            }

            $data[0] = $todays_sales;
            $data[1] = $mtd_sales;
            $data[2] = $wallet_balance;
            $data[3] = $expense;
            $data[4] = $profit;
            $data[5] = $stock_value;
            $data[6] = $stock_count ?? 0;
            $data[7] = $out_of_stock_count ?? 0;
        }
        else {
            config()->set('database.connections.mysql.strict', false);
            DB::reconnect();
            $q = Sale::join('product_sales', 'sales.id','=', 'product_sales.sale_id')
                ->select(DB::raw('product_sales.product_id, product_sales.product_batch_id, product_sales.sale_unit_id, sum(product_sales.qty) as sold_qty, sum(product_sales.return_qty) as return_qty, sum(product_sales.total) as sold_amount'))
                //->where('sales.user_id', Auth::id())
                ->whereDate('sales.created_at', '>=' , $start_date)
                ->whereDate('sales.created_at', '<=' , $end_date);
                //return $start_date.$end_date.$warehouse_id;
            if($warehouse_id == 0)
            {

                $product_sale_data = $q->groupBy('product_sales.product_id', 'product_sales.product_batch_id')->get();
            }
            else
            {
                $product_sale_data = $q->where('sales.warehouse_id',$warehouse_id)
                                        ->groupBy('product_sales.product_id', 'product_sales.product_batch_id')
                                        ->get();
            }


            config()->set('database.connections.mysql.strict', true);
            DB::reconnect();
            $product_cost = $this->calculateAverageCOGS($product_sale_data);

            if($warehouse_id == 0) {
                $revenue = Sale::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum(DB::raw('grand_total - shipping_cost'));
                $return = Returns::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
                $purchase_return = ReturnPurchase::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('grand_total');
                $purchase = Purchase::whereDate('created_at', '>=', $start_date)
                    ->where('user_id', Auth::id())
                    ->whereDate('created_at', '<=', $end_date)
                    ->sum('grand_total');
                $purchase = $purchase - $purchase_return;
                $payroll = Payroll::whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date)->sum('amount');
                \Log::info('Dashboard Payroll Value: ' . $payroll);
                $stock_count = Product_Warehouse::sum('qty');
            }

            else {

                $revenue = Sale::where('warehouse_id',$warehouse_id)
                ->whereDate('created_at', '>=' , $start_date)
                ->whereDate('created_at', '<=' , $end_date)
                ->sum(DB::raw('grand_total - shipping_cost'));

                $return = Returns::where('warehouse_id',$warehouse_id)
                        ->whereDate('created_at', '>=' , $start_date)
                        ->whereDate('created_at', '<=' , $end_date)
                        ->sum('grand_total');

                $purchase_return = ReturnPurchase::where('warehouse_id',$warehouse_id)
                                ->whereDate('created_at', '>=' , $start_date)
                                ->whereDate('created_at', '<=' , $end_date)
                                ->sum('grand_total');

                $purchase = Purchase::where('warehouse_id', $warehouse_id)
                    ->whereDate('created_at', '>=', $start_date)
                    ->whereDate('created_at', '<=', $end_date)
                    ->sum('grand_total');
                $purchase = $purchase - $purchase_return;

                $payroll = Payroll::where('warehouse_id', $warehouse_id)
                    ->whereDate('created_at', '>=', $start_date)
                    ->whereDate('created_at', '<=', $end_date)
                    ->sum('amount');
                \Log::info('Dashboard Payroll Value: ' . $payroll);

                $stock_count = Product_Warehouse::where('warehouse_id', $warehouse_id)->sum('qty');
            }

            $expense = Expense::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $income = Income::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $revenue = $revenue - $return;
            $profit = $revenue + $income - $product_cost - $expense - $payroll;

            // Calculate Today's Sales
            $today_date = date('Y-m-d');
            if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                $todays_sales = Sale::whereDate('created_at', $today_date)
                    ->where('user_id', Auth::id())
                    ->sum(DB::raw('grand_total - shipping_cost'));
            } else {
                $todays_sales = Sale::whereDate('created_at', $today_date)
                    ->sum(DB::raw('grand_total - shipping_cost'));
            }
            
            // Calculate MTD Sales
            $mtd_start_date = date("Y").'-'.date("m").'-'.'01';
            $mtd_end_date = date('Y-m-d');
            if(Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own') {
                $mtd_sales = Sale::whereDate('created_at', '>=', $mtd_start_date)
                    ->whereDate('created_at', '<=', $mtd_end_date)
                    ->where('user_id', Auth::id())
                    ->sum(DB::raw('grand_total - shipping_cost'));
            } else {
                $mtd_sales = Sale::whereDate('created_at', '>=', $mtd_start_date)
                    ->whereDate('created_at', '<=', $mtd_end_date)
                    ->sum(DB::raw('grand_total - shipping_cost'));
            }
            
            // Get Wallet Balance
            $wallet_balance = 0;
            if(config('database.connections.saleprosaas_landlord')) {
                $tenantId = tenant()->id ?? null;
                if($tenantId) {
                    $wallet = Wallet::on('saleprosaas_landlord')
                        ->where('tenant_id', $tenantId)
                        ->first();
                    if($wallet) {
                        $wallet_balance = (float) $wallet->balance;
                    }
                }
            }
            
            // Calculate Stock Value, Stock Count, Out of Stock (filtered by warehouse if selected)
            if ($warehouse_id && $warehouse_id != 0) {
                $stock_value = DB::table('product_warehouse')
                    ->join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where('products.is_active', true)
                    ->where('product_warehouse.warehouse_id', $warehouse_id)
                    ->sum(DB::raw('product_warehouse.qty * products.cost'));
                $stock_count = Product_Warehouse::where('warehouse_id', $warehouse_id)->sum('qty');
                $out_of_stock_count = Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where('products.is_active', true)->where('product_warehouse.warehouse_id', $warehouse_id)
                    ->where('product_warehouse.qty', '<=', 0)->distinct('products.id')->count('products.id');
            } else {
                $stock_value = DB::table('product_warehouse')
                    ->join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where('products.is_active', true)
                    ->sum(DB::raw('product_warehouse.qty * products.cost'));
                $stock_count = Product_Warehouse::sum('qty');
                $out_of_stock_count = Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where('products.is_active', true)->where('product_warehouse.qty', '<=', 0)
                    ->distinct('products.id')->count('products.id');
            }

            $data[0] = $todays_sales;
            $data[1] = $mtd_sales;
            $data[2] = $wallet_balance;
            $data[3] = $expense;
            $data[4] = $profit;
            $data[5] = $stock_value;
            $data[6] = $stock_count ?? 0;
            $data[7] = $out_of_stock_count ?? 0;
        }
        return $data;
    }

    /**
     * Return chart data only (for AJAX timeframe updates - no page reload)
     */
    public function dashboardCharts($start_date, $end_date, $warehouse_id = 0)
    {
        $warehouse_id = (int) $warehouse_id;
        $startTs = strtotime($start_date);
        $endTs = strtotime($end_date);
        $daysDiff = (int) (($endTs - $startTs) / 86400) + 1;
        $maxPoints = min(max($daysDiff, 1), 31);
        $step = $daysDiff <= 31 ? 1 : (int) ceil($daysDiff / 31);
        $isLimitedAccess = Auth::user()->role_id > 2 && cache()->get('general_setting')->staff_access == 'own';

        // Cashflow chart
        $cashflow_chart_dates = [];
        $cashflow_chart_sales = [];
        $cashflow_chart_purchases = [];
        $cashflow_chart_expenses = [];
        $cashflow_chart_max_value = 0;

        for ($i = 0; $i < $daysDiff && count($cashflow_chart_dates) < 31; $i += $step) {
            $date = date('Y-m-d', strtotime("+{$i} days", $startTs));
            $dateEnd = ($i + $step - 1) < $daysDiff
                ? date('Y-m-d', strtotime('+' . ($i + $step - 1) . ' days', $startTs))
                : $date;
            $cashflow_chart_dates[] = date('d/m', strtotime($date));

            $saleQuery = Sale::whereDate('created_at', '>=', $date)->whereDate('created_at', '<=', $dateEnd);
            $purchaseQuery = Purchase::whereDate('created_at', '>=', $date)->whereDate('created_at', '<=', $dateEnd);
            $expenseQuery = Expense::whereDate('created_at', '>=', $date)->whereDate('created_at', '<=', $dateEnd);
            if ($isLimitedAccess) {
                $saleQuery->where('user_id', Auth::id());
                $purchaseQuery->where('user_id', Auth::id());
                $expenseQuery->where('user_id', Auth::id());
            }
            if ($warehouse_id > 0) {
                $saleQuery->where('warehouse_id', $warehouse_id);
                $purchaseQuery->where('warehouse_id', $warehouse_id);
                $expenseQuery->where('warehouse_id', $warehouse_id);
            }
            $day_sales = $saleQuery->sum(DB::raw('grand_total - shipping_cost'));
            $day_purchases = $purchaseQuery->sum('grand_total');
            $day_expenses = $expenseQuery->sum('amount');

            $cashflow_chart_sales[] = (float) $day_sales;
            $cashflow_chart_purchases[] = (float) $day_purchases;
            $cashflow_chart_expenses[] = (float) $day_expenses;
            $day_max = max($day_sales, $day_purchases, $day_expenses);
            if ($day_max > $cashflow_chart_max_value) {
                $cashflow_chart_max_value = $day_max;
            }
        }

        if ($cashflow_chart_max_value > 0) {
            $cashflow_chart_max_value = ceil($cashflow_chart_max_value / 50000) * 50000;
            if ($cashflow_chart_max_value < 50000) $cashflow_chart_max_value = 50000;
        } else {
            $cashflow_chart_max_value = 200000;
        }

        // Profit chart
        $profit_chart_dates = [];
        $profit_chart_sales = [];
        $profit_chart_expenses = [];
        $profit_chart_profits = [];
        $profit_chart_max_abs_value = 0;

        for ($i = 0; $i < $daysDiff && count($profit_chart_dates) < 31; $i += $step) {
            $date = date('Y-m-d', strtotime("+{$i} days", $startTs));
            $dateEnd = ($i + $step - 1) < $daysDiff
                ? date('Y-m-d', strtotime('+' . ($i + $step - 1) . ' days', $startTs))
                : $date;
            $profit_chart_dates[] = date('d/m', strtotime($date));

            $saleQuery = Sale::whereDate('created_at', '>=', $date)->whereDate('created_at', '<=', $dateEnd);
            $expenseQuery = Expense::whereDate('created_at', '>=', $date)->whereDate('created_at', '<=', $dateEnd);
            if ($isLimitedAccess) {
                $saleQuery->where('user_id', Auth::id());
                $expenseQuery->where('user_id', Auth::id());
            }
            if ($warehouse_id > 0) {
                $saleQuery->where('warehouse_id', $warehouse_id);
                $expenseQuery->where('warehouse_id', $warehouse_id);
            }
            $day_sales = $saleQuery->sum(DB::raw('grand_total - shipping_cost'));
            $day_expenses = $expenseQuery->sum('amount');
            $day_profit = $day_sales - $day_expenses;

            $profit_chart_sales[] = (float) $day_sales;
            $profit_chart_expenses[] = (float) $day_expenses;
            $profit_chart_profits[] = (float) $day_profit;
            $day_max_abs = max(abs($day_sales), abs($day_expenses), abs($day_profit));
            if ($day_max_abs > $profit_chart_max_abs_value) {
                $profit_chart_max_abs_value = $day_max_abs;
            }
        }

        if ($profit_chart_max_abs_value > 0) {
            $profit_chart_max_abs_value = ceil($profit_chart_max_abs_value / 25000) * 25000;
            if ($profit_chart_max_abs_value < 25000) $profit_chart_max_abs_value = 25000;
        } else {
            $profit_chart_max_abs_value = 25000;
        }

        return response()->json([
            'cashflow_chart' => [
                'dates' => $cashflow_chart_dates,
                'sales' => $cashflow_chart_sales,
                'purchases' => $cashflow_chart_purchases,
                'expenses' => $cashflow_chart_expenses,
                'max_value' => (float) $cashflow_chart_max_value,
            ],
            'profit_chart' => [
                'dates' => $profit_chart_dates,
                'sales' => $profit_chart_sales,
                'expenses' => $profit_chart_expenses,
                'profits' => $profit_chart_profits,
                'max_abs_value' => (float) $profit_chart_max_abs_value,
            ],
        ]);
    }

    public function calculateAverageCOGS($product_sale_data)
    {
        $product_cost = 0;
        foreach ($product_sale_data as $product_sale) {
            $sold_qty = $product_sale->sold_qty - $product_sale->return_qty;
            if ($sold_qty > 0) {
                $product_purchases = ProductPurchase::where('product_id', $product_sale->product_id)
                    ->orderBy('created_at', 'asc')
                    ->get();

                $cost_for_sold_qty = 0;
                $remaining_sold_qty = $sold_qty;

                foreach ($product_purchases as $purchase) {
                    if ($remaining_sold_qty <= 0) {
                        break;
                    }

                    $purchased_qty = $purchase->qty;
                    $net_unit_cost = $purchase->net_unit_cost;

                    if ($remaining_sold_qty >= $purchased_qty) {
                        $cost_for_sold_qty += $purchased_qty * $net_unit_cost;
                        $remaining_sold_qty -= $purchased_qty;
                    } else {
                        $cost_for_sold_qty += $remaining_sold_qty * $net_unit_cost;
                        $remaining_sold_qty = 0;
                    }
                }
                $product_cost += $cost_for_sold_qty;
            }
        }
        return $product_cost;
    }

    public function myTransaction($year, $month)
    {
        $start = 1;
        $number_of_day = date('t', mktime(0, 0, 0, $month, 1, $year));
        while($start <= $number_of_day)
        {
            if($start < 10)
                $date = $year.'-'.$month.'-0'.$start;
            else
                $date = $year.'-'.$month.'-'.$start;
            $sale_generated[$start] = Sale::whereDate('created_at', $date)->where('user_id', Auth::id())->count();
            $sale_grand_total[$start] = Sale::whereDate('created_at', $date)->where('user_id', Auth::id())->sum('grand_total');
            $purchase_generated[$start] = Purchase::whereDate('created_at', $date)->where('user_id', Auth::id())->count();
            $purchase_grand_total[$start] = Purchase::whereDate('created_at', $date)->where('user_id', Auth::id())->sum('grand_total');
            $quotation_generated[$start] = Quotation::whereDate('created_at', $date)->where('user_id', Auth::id())->count();
            $quotation_grand_total[$start] = Quotation::whereDate('created_at', $date)->where('user_id', Auth::id())->sum('grand_total');
            $start++;
        }
        $start_day = date('w', strtotime($year.'-'.$month.'-01')) + 1;
        $prev_year = date('Y', strtotime('-1 month', strtotime($year.'-'.$month.'-01')));
        $prev_month = date('m', strtotime('-1 month', strtotime($year.'-'.$month.'-01')));
        $next_year = date('Y', strtotime('+1 month', strtotime($year.'-'.$month.'-01')));
        $next_month = date('m', strtotime('+1 month', strtotime($year.'-'.$month.'-01')));
        return view('backend.user.my_transaction', compact('start_day', 'year', 'month', 'number_of_day', 'prev_year', 'prev_month', 'next_year', 'next_month', 'sale_generated', 'sale_grand_total','purchase_generated', 'purchase_grand_total','quotation_generated', 'quotation_grand_total'));
    }

    public function switchTheme($theme)
    {
        setcookie('theme', $theme, time() + (86400 * 365), "/");
    }

    public function sessionRenew(Request $request)
    {
        return response()->json('success');
    }

    public function getDatabaseCount()
    {
        try {
            // Get all tables in the current database
            $tables = DB::select('SHOW TABLES');
            $tableColumn = 'Tables_in_' . DB::getDatabaseName();
            
            $totalEntries = 0;
            $tableCounts = [];
            
            foreach ($tables as $table) {
                $tableName = $table->$tableColumn;
                $count = DB::table($tableName)->count();
                $totalEntries += $count;
                $tableCounts[$tableName] = $count;
            }
            
            return response()->json([
                'success' => true,
                'total_entries' => $totalEntries,
                'table_counts' => $tableCounts,
                'database_name' => DB::getDatabaseName()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function createPowertranzTransaction(Request $request)
    {
        try {
            // Get parameters from request or use defaults
            $orderId = $request->input('order_id', 'order123');
            $amount = (float) $request->input('amount', 60.00);
            $description = $request->input('description', 'Card Payment');
            
            // Check if transaction already exists
            $existingTransaction = \App\Models\TenantPowertranzTransaction::where('order_id', $orderId)->first();
            
            if ($existingTransaction) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaction already exists',
                    'transaction' => $existingTransaction
                ]);
            }

            // Create new Powertranz transaction
            $transaction = \App\Models\TenantPowertranzTransaction::create([
                'order_id' => $orderId,
                'amount' => $amount,
                'status' => 'pending'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Powertranz transaction created successfully',
                'transaction' => $transaction
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function getPowertranzTransactionStatus($order_id)
    {
        try {
            // Find the transaction by order_id
            $transaction = \App\Models\TenantPowertranzTransaction::where('order_id', $order_id)->first();
            
            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found',
                    'order_id' => $order_id
                ], 404);
            }

            return response()->json([
                'success' => true,
                'transaction' => [
                    'id' => $transaction->id,
                    'order_id' => $transaction->order_id,
                    'amount' => $transaction->amount,
                    'status' => $transaction->status,
                    'created_at' => $transaction->created_at,
                    'updated_at' => $transaction->updated_at
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updatePowertranzTransactionStatus(Request $request)
    {
        try {
            $validated = $request->validate([
                'order_id' => 'required|string',
                'status' => 'required|string|in:pending,completed,failed',
                'transaction_id' => 'nullable|string',
            ]);

            $transaction = \App\Models\TenantPowertranzTransaction::where('order_id', $validated['order_id'])->first();
            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found',
                ], 404);
            }

            $transaction->status = $validated['status'];
            if (!empty($validated['transaction_id']) && \Schema::hasColumn($transaction->getTable(), 'transaction_id')) {
                $transaction->transaction_id = $validated['transaction_id'];
            }
            $transaction->save();

            return response()->json([
                'success' => true,
                'message' => 'Transaction status updated',
                'transaction' => $transaction,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Stripe QR Payment Methods

    public function createStripeTransaction(Request $request)
    {
        try {
            $orderId = $request->input('order_id');
            $amount = (float) $request->input('amount');
            $currency = $request->input('currency', 'USD'); // Default to USD
            $transactionType = $request->input('transaction_type'); // 'giftcard' or 'topup' for inwallet payments
            $transactionData = $request->input('transaction_data'); // Additional data for the purchase

            if (!$orderId || !$amount) {
                return response()->json(['success' => false, 'message' => 'Missing order_id or amount'], 400);
            }

            // Check if transaction already exists
            $existingTransaction = \App\Models\TenantStripeTransaction::where('order_id', $orderId)->first();
            if ($existingTransaction) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaction already exists',
                    'transaction' => $existingTransaction
                ]);
            }

            // Prepare metadata
            $metadata = [];
            if ($transactionType) {
                $metadata['transaction_type'] = $transactionType;
                $metadata['is_inwallet_digital_item'] = true;
                if ($transactionData) {
                    $metadata['transaction_data'] = $transactionData;
                }
            }

            // Create new transaction locally
            $transaction = \App\Models\TenantStripeTransaction::create([
                'order_id' => $orderId,
                'amount' => $amount,
                'currency' => $currency,
                'status' => 'pending',
                'metadata' => $metadata
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Stripe transaction created successfully',
                'transaction' => $transaction
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function qrStripePaymentPage($order_id)
    {
        try {
            $transaction = \App\Models\TenantStripeTransaction::where('order_id', $order_id)->first();
            if (!$transaction) {
                abort(404, 'Transaction not found');
            }

            if ($transaction->status == 'completed') {
                return "<div style='display:flex;justify-content:center;align-items:center;height:100vh;flex-direction:column;font-family:sans-serif;'>
                        <h1 style='color:green;'>Payment Successful!</h1>
                        <p>You can close this window now.</p>
                        </div>";
                // Or redirect to a nice success page
            }

            // Get Stripe Keys
            // Get Stripe Keys
            // Always use .env keys as requested
            $stripe_public_key = env('STRIPE_PUBLIC_KEY');
            $stripe_secret_key = env('STRIPE_SECRET_KEY');

            if (!$stripe_public_key || !$stripe_secret_key) {
                 return response()->make('Stripe configuration (STRIPE_PUBLIC_KEY, STRIPE_SECRET_KEY) not found in .env.', 500);
            }

            // Create PaymentIntent if not exists
            if (!$transaction->payment_intent_id) {
                \Stripe\Stripe::setApiKey($stripe_secret_key);
                
                // Prepare metadata for PaymentIntent
                $metadata = ['order_id' => $order_id];
                $txMetadata = is_array($transaction->metadata) ? $transaction->metadata : [];
                if (isset($txMetadata['is_inwallet_digital_item']) && $txMetadata['is_inwallet_digital_item']) {
                    $metadata['is_inwallet_digital_item'] = 'true';
                    $metadata['transaction_type'] = $txMetadata['transaction_type'] ?? null;
                    $tenantId = tenant()->id;
                    $metadata['tenant_id'] = $tenantId;
                }
                
                $intent = \Stripe\PaymentIntent::create([
                    'amount' => (int)($transaction->amount * 100), // Amount in cents
                    'currency' => $transaction->currency,
                    'metadata' => $metadata,
                    'automatic_payment_methods' => ['enabled' => true],
                ]);
                
                $transaction->payment_intent_id = $intent->id;
                $transaction->save();
                $client_secret = $intent->client_secret;
            } else {
                \Stripe\Stripe::setApiKey($stripe_secret_key);
                $intent = \Stripe\PaymentIntent::retrieve($transaction->payment_intent_id);
                $client_secret = $intent->client_secret;
            }

            // If we have an existing intent but it's succeeded, update status
            if ($intent->status == 'succeeded') {
                 $transaction->status = 'completed';
                 $transaction->save();
                 return "<div style='display:flex;justify-content:center;align-items:center;height:100vh;flex-direction:column;font-family:sans-serif;'>
                        <h1 style='color:green;'>Payment Successful!</h1>
                        <p>You can close this window now.</p>
                        </div>";
            }

            return view('payment.qr_stripe', compact('transaction', 'client_secret', 'stripe_public_key'));

        } catch (\Exception $e) {
            \Log::error('Stripe QR Page Error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return response()->make('Error loading payment page: ' . $e->getMessage(), 500);
            // abort(500, 'Error loading payment page: ' . $e->getMessage());

        }
    }
    
    // Stub for createQrStripePaymentIntent if needed, but we handle it in page load above.
    public function createQrStripePaymentIntent(Request $request) {
        // Not used currently as we do it on page load
        return response()->json(['success'=>false, 'message'=>'Use page load injection']);
    }

    public function getStripeTransactionStatus($order_id)
    {
        try {
            $transaction = \App\Models\TenantStripeTransaction::where('order_id', $order_id)->first();
            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found',
                ], 404);
            }

            // If pending, sync with Stripe
            if ($transaction->status != 'completed') {
                $stripe_secret_key = env('STRIPE_SECRET_KEY');
                
                if ($stripe_secret_key && $transaction->payment_intent_id) {
                    \Stripe\Stripe::setApiKey($stripe_secret_key);
                    $intent = \Stripe\PaymentIntent::retrieve($transaction->payment_intent_id);
                    
                    if ($intent->status == 'succeeded') {
                        $transaction->status = 'completed';
                        $transaction->save();
                        
                        // CREDIT THE WALLET HERE
                        $this->creditWalletForTransaction($transaction, $transaction->payment_intent_id);

                    } else if ($intent->status == 'canceled') {
                            $transaction->status = 'failed';
                            $transaction->save();
                    }
                }
            }

            return response()->json([
                'success' => true,
                'transaction' => $transaction
            ]);

        } catch (\Exception $e) {
            \Log::error('Stripe Transaction Status Error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function creditWalletForTransaction($transaction, $paymentIntentId) {
         try {
            $tenantId = tenant()->id;
            
            // Check if this payment intent has already credited a wallet transaction
            $existingCredit = \App\Models\landlord\WalletTransaction::on('saleprosaas_landlord')
                ->where('tenant_id', $tenantId)
                ->where('meta->payment_intent_id', $paymentIntentId)
                ->where('type', 'credit')
                 ->exists();

            if ($existingCredit) {
                return;
            }

            $wallet = \App\Models\landlord\Wallet::on('saleprosaas_landlord')->firstOrCreate([
                'tenant_id' => $tenantId,
            ], [
                'balance' => 0,
                'currency' => 'USD',
            ]);
            
            $reference = 'STRIPE-QR-' . Str::upper(Str::random(10));
            $amount = $transaction->amount;
            
            \DB::connection('saleprosaas_landlord')->transaction(function () use ($tenantId, $wallet, $amount, $reference, $paymentIntentId, $transaction) {
               
                $walletLocked = \App\Models\landlord\Wallet::on('saleprosaas_landlord')
                    ->where('id', $wallet->id)
                    ->lockForUpdate()
                    ->first();

                // Create Wallet Transaction
                $walletTx = \App\Models\landlord\WalletTransaction::on('saleprosaas_landlord')->create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $walletLocked->id,
                    'amount' => $amount,
                    'currency' => $transaction->currency ?? 'USD',
                    'status' => 'pending', // Will be completed by funding service
                    'type' => 'credit',
                    'reference' => $reference,
                    'description' => 'Wallet Funding via Stripe QR',
                    'initiated_by' => \Auth::id(),
                    'meta' => [
                        'payment_intent_id' => $paymentIntentId,
                        'stripe_transaction_order_id' => $transaction->order_id,
                        'source' => 'stripe_qr'
                    ],
                ]);

                // Call Funding Service logic to add funds and handle hold logic
                $fundingService = new \App\Services\WalletFundingService();
                $fundingService->addFunds($tenantId, $walletLocked->id, $amount, $transaction->currency ?? 'USD');
                
                // Credit the wallet balance explicitly as well since addFunds handles the HOLD calculation logic but we want to show the balance
                $walletLocked->balance = $walletLocked->balance + $amount;
                $walletLocked->save();
                
                // Mark transaction as completed
                $walletTx->status = 'completed';
                $walletTx->save();
            });

        } catch (\Exception $e) {
            \Log::error('Failed to credit wallet from Stripe QR', ['order_id' => $transaction->order_id, 'error' => $e->getMessage()]);
        }
    }
}
