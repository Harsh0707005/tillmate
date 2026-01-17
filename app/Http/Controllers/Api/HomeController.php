<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
use App\Models\Product_Sale;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Product_Warehouse;
use App\Models\GeneralSetting;
use App\Models\Roles;
use App\Models\Biller;
use App\Models\Warehouse;
use App\Models\CustomerGroup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class HomeController extends Controller
{
    /**
     * Get authenticated user data
     */
    public function getUser(Request $request)
    {
        Log::info('[API] getUser called', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'mobile_token_present' => $request->query('token') ? 'yes' : 'no',
            'auth_header_present' => $request->header('Authorization') ? 'yes' : 'no',
            'auth_header_preview' => $request->header('Authorization') ? substr($request->header('Authorization'), 0, 30) . '...' : 'none',
        ]);

        // Check Sanctum token
        $bearerToken = $request->bearerToken();
        Log::info('[API] getUser: Bearer token check', [
            'bearer_token_present' => $bearerToken ? 'yes' : 'no',
            'bearer_token_preview' => $bearerToken ? substr($bearerToken, 0, 20) . '...' : 'none',
        ]);

        $user = Auth::user();
        
        Log::info('[API] getUser: Auth check', [
            'user_authenticated' => $user ? 'yes' : 'no',
            'user_id' => $user ? $user->id : null,
            'user_name' => $user ? $user->name : null,
            'guard' => Auth::getDefaultDriver(),
        ]);

        if (!$user) {
            // Try to get token details for debugging
            if ($bearerToken) {
                $token = \Laravel\Sanctum\PersonalAccessToken::findToken($bearerToken);
                Log::warning('[API] getUser: Token validation failed', [
                    'token_found' => $token ? 'yes' : 'no',
                    'token_id' => $token ? $token->id : null,
                    'tokenable_type' => $token ? $token->tokenable_type : null,
                    'tokenable_id' => $token ? $token->tokenable_id : null,
                ]);
            }
            
            Log::error('[API] getUser: Unauthenticated request', [
                'bearer_token_present' => $bearerToken ? 'yes' : 'no',
                'all_headers' => $request->headers->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
                'invalid_token' => true
            ], 401);
        }

        $role = Role::find($user->role_id);
        $general_setting = GeneralSetting::latest()->first();
        
        // User data matching the app's expected format
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email ?? '',
            'phone' => $user->phone ?? '',
            'company_name' => $user->company_name ?? ($general_setting->company_name ?? ''),
            'role_id' => $user->role_id,
            'role_name' => $role ? $role->name : null,
            'biller_id' => $user->biller_id,
            'warehouse_id' => $user->warehouse_id,
            'is_active' => $user->is_active,
        ];

        // Drawer menu items - matching Flutter app's NavLink format
        // The app uses 'type' and 'api_url' to generate dynamic screens
        // Icons must match the keys in the Flutter app's icons map
        // NOTE: api_url should NOT include '/api' prefix - the Flutter app's base URL already includes it
        $drawer = [
            [
                'title' => 'Dashboard',
                'type' => 'custom',
                'icon' => 'dashboard',
                'icon_type' => 'fontawesome',
                'group' => false,
                'api_url' => '/dashboard'
            ],
            [
                'title' => 'Sales',
                'type' => 'datatable',
                'icon' => 'sale',
                'icon_type' => 'heroicon',
                'group' => false,
                'api_url' => '/sales/sale-data'
            ],
            [
                'title' => 'Purchases',
                'type' => 'datatable',
                'icon' => 'purchase',
                'icon_type' => 'heroicon',
                'group' => false,
                'api_url' => '/purchases/purchase-data'
            ],
            [
                'title' => 'Products',
                'type' => 'datatable',
                'icon' => 'product',
                'icon_type' => 'heroicon',
                'group' => false,
                'api_url' => '/products/product-data'
            ],
            [
                'title' => 'Customers',
                'type' => 'datatable',
                'icon' => 'people',
                'icon_type' => 'heroicon',
                'group' => false,
                'api_url' => '/customers'
            ],
            [
                'title' => 'Suppliers',
                'type' => 'datatable',
                'icon' => 'people',
                'icon_type' => 'heroicon',
                'group' => false,
                'api_url' => '/suppliers'
            ],
            [
                'title' => 'Reports',
                'type' => 'custom',
                'icon' => 'reports',
                'icon_type' => 'fontawesome',
                'group' => false,
                'api_url' => '/report'
            ],
            [
                'title' => 'Settings',
                'type' => 'custom',
                'icon' => 'settings',
                'icon_type' => 'heroicon',
                'group' => false,
                'api_url' => '/setting'
            ],
        ];

        $commonData = [
            'roles' => Roles::where('is_active', true)->get(['id', 'name']),
            'customer_groups' => CustomerGroup::where('is_active', true)->get(['id', 'name']),
            'billers' => Biller::where('is_active', true)->get(['id', 'name']),
            'warehouses' => Warehouse::where('is_active', true)->get(['id', 'name']),
            'general_settings' => $general_setting ? [
                'site_title' => $general_setting->site_title,
                'company_name' => $general_setting->company_name,
                'currency' => $general_setting->currency,
                'currency_position' => $general_setting->currency_position,
                'date_format' => $general_setting->date_format,
                'theme' => $general_setting->theme,
            ] : null,
        ];

        Log::info('[API] getUser: Success', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'drawer_items_count' => count($drawer),
        ]);

        return response()->json([
            'success' => true,
            'user' => $userData,
            'drawer' => $drawer,
            ...$commonData
        ]);
    }

    /**
     * Get dashboard data
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $general_setting = Cache::get('general_setting') ?? GeneralSetting::latest()->first();
        
        $today_date = date('Y-m-d');
        $start_date = date("Y").'-'.date("m").'-'.'01';
        $end_date = date('Y-m-d');

        // Check if user has limited access
        $isLimitedAccess = $user->role_id > 2 && $general_setting->staff_access == 'own';

        // Today's Sales
        if ($isLimitedAccess) {
            $todays_sales = Sale::whereDate('created_at', $today_date)
                ->where('user_id', $user->id)
                ->sum(DB::raw('grand_total - shipping_cost'));
        } else {
            $todays_sales = Sale::whereDate('created_at', $today_date)
                ->sum(DB::raw('grand_total - shipping_cost'));
        }

        // MTD Sales
        if ($isLimitedAccess) {
            $mtd_sales = Sale::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->where('user_id', $user->id)
                ->sum(DB::raw('grand_total - shipping_cost'));
        } else {
            $mtd_sales = Sale::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->sum(DB::raw('grand_total - shipping_cost'));
        }

        // Expenses
        if ($isLimitedAccess) {
            $expense = Expense::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->where('user_id', $user->id)
                ->sum('amount');
        } else {
            $expense = Expense::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->sum('amount');
        }

        // Income
        if ($isLimitedAccess) {
            $income = Income::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->where('user_id', $user->id)
                ->sum('amount');
        } else {
            $income = Income::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->sum('amount');
        }

        // Revenue (MTD Sales minus returns)
        $revenue = $mtd_sales;
        if ($isLimitedAccess) {
            $return = Returns::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->where('user_id', $user->id)
                ->sum('grand_total');
        } else {
            $return = Returns::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->sum('grand_total');
        }
        $revenue = $revenue - $return;

        // Product Cost (simplified - using average cost from product_sales)
        if ($isLimitedAccess) {
            $product_cost = Product_Sale::join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->whereDate('sales.created_at', '>=', $start_date)
                ->whereDate('sales.created_at', '<=', $end_date)
                ->where('sales.user_id', $user->id)
                ->sum(DB::raw('product_sales.qty * product_sales.net_unit_cost'));
        } else {
            $product_cost = Product_Sale::join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->whereDate('sales.created_at', '>=', $start_date)
                ->whereDate('sales.created_at', '<=', $end_date)
                ->sum(DB::raw('product_sales.qty * product_sales.net_unit_cost'));
        }

        // Payroll
        if ($isLimitedAccess) {
            $payroll = Payroll::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->where('user_id', $user->id)
                ->sum('amount');
        } else {
            $payroll = Payroll::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->sum('amount');
        }

        // Net Profit = Revenue + Income - Product Cost - Expenses - Payroll
        $profit = $revenue + $income - $product_cost - $expense - $payroll;

        // Wallet Balance
        $wallet_balance = 0;
        if (config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if ($tenantId) {
                $wallet = \App\Models\landlord\Wallet::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->first();
                if ($wallet) {
                    $wallet_balance = (float) $wallet->balance;
                }
            }
        }

        // Stock Value
        $stock_value = DB::table('product_warehouse')
            ->join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->sum(DB::raw('product_warehouse.qty * products.cost'));

        return response()->json([
            'success' => true,
            'view_type' => 'dashboard',
            'data' => [
                'todays_sales' => (float) $todays_sales,
                'mtd_sales' => (float) $mtd_sales,
                'wallet_balance' => (float) $wallet_balance,
                'expense' => (float) $expense,
                'profit' => (float) $profit,
                'stock_value' => (float) $stock_value,
            ],
            'currency' => $general_setting->currency ?? '$',
            'decimal' => $general_setting->decimal ?? 2,
        ]);
    }

    /**
     * Get yearly best selling products by price
     */
    public function yearlyBestSellingPrice()
    {
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();
        
        $yearly_best_selling_price = Product_Sale::join('products', 'products.id', '=', 'product_sales.product_id')
            ->select(DB::raw('products.name as product_name, products.code as product_code, products.image as product_images, sum(total) as total_price'))
            ->whereDate('product_sales.created_at', '>=', date("Y").'-01-01')
            ->whereDate('product_sales.created_at', '<=', date("Y").'-12-31')
            ->groupBy('products.code')
            ->orderBy('total_price', 'desc')
            ->take(5)
            ->get();

        config()->set('database.connections.mysql.strict', true);
        DB::reconnect();

        return response()->json([
            'success' => true,
            'data' => $yearly_best_selling_price
        ]);
    }

    /**
     * Get yearly best selling products by quantity
     */
    public function yearlyBestSellingQty()
    {
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();
        
        $yearly_best_selling_qty = Product_Sale::join('products', 'products.id', '=', 'product_sales.product_id')
            ->select(DB::raw('products.name as product_name, products.code as product_code, products.image as product_images, sum(product_sales.qty) as sold_qty'))
            ->whereDate('product_sales.created_at', '>=', date("Y").'-01-01')
            ->whereDate('product_sales.created_at', '<=', date("Y").'-12-31')
            ->groupBy('products.code')
            ->orderBy('sold_qty', 'desc')
            ->take(5)
            ->get();

        config()->set('database.connections.mysql.strict', true);
        DB::reconnect();

        return response()->json([
            'success' => true,
            'data' => $yearly_best_selling_qty
        ]);
    }

    /**
     * Get monthly best selling products by quantity
     */
    public function monthlyBestSellingQty()
    {
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();
        
        $start_date = date("Y").'-'.date("m").'-'.'01';
        $end_date = date("Y").'-'.date("m").'-'.date('t', mktime(0, 0, 0, date("m"), 1, date("Y")));
        
        $best_selling_qty = Product_Sale::join('products', 'products.id', '=', 'product_sales.product_id')
            ->select(DB::raw('products.name as product_name, products.code as product_code, products.image as product_images, sum(product_sales.qty) as sold_qty'))
            ->whereDate('product_sales.created_at', '>=', $start_date)
            ->whereDate('product_sales.created_at', '<=', $end_date)
            ->groupBy('products.code')
            ->orderBy('sold_qty', 'desc')
            ->take(5)
            ->get();

        config()->set('database.connections.mysql.strict', true);
        DB::reconnect();

        return response()->json([
            'success' => true,
            'data' => $best_selling_qty
        ]);
    }

    /**
     * Get recent sales
     */
    public function recentSale()
    {
        $user = Auth::user();
        $general_setting = Cache::get('general_setting') ?? GeneralSetting::latest()->first();
        $isLimitedAccess = $user->role_id > 2 && $general_setting->staff_access == 'own';

        if ($isLimitedAccess) {
            $recent_sale = Sale::join('customers', 'customers.id', '=', 'sales.customer_id')
                ->select('sales.id', 'sales.reference_no', 'sales.sale_status', 'sales.created_at', 'sales.grand_total', 'sales.user_id', 'customers.name')
                ->where('sales.user_id', $user->id)
                ->orderBy('sales.id', 'desc')
                ->take(5)
                ->get();
        } else {
            $recent_sale = Sale::join('customers', 'customers.id', '=', 'sales.customer_id')
                ->select('sales.id', 'sales.reference_no', 'sales.sale_status', 'sales.created_at', 'sales.grand_total', 'customers.name')
                ->orderBy('sales.id', 'desc')
                ->take(5)
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $recent_sale
        ]);
    }

    /**
     * Get recent purchases
     */
    public function recentPurchase()
    {
        $user = Auth::user();
        $general_setting = Cache::get('general_setting') ?? GeneralSetting::latest()->first();
        $isLimitedAccess = $user->role_id > 2 && $general_setting->staff_access == 'own';

        if ($isLimitedAccess) {
            $recent_purchase = Purchase::leftJoin('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')
                ->select('purchases.id', 'purchases.reference_no', 'purchases.status', 'purchases.created_at', 'purchases.grand_total', 'purchases.user_id', 'suppliers.name')
                ->where('purchases.user_id', $user->id)
                ->orderBy('purchases.id', 'desc')
                ->take(5)
                ->get();
        } else {
            $recent_purchase = Purchase::leftJoin('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')
                ->select('purchases.id', 'purchases.reference_no', 'purchases.status', 'purchases.created_at', 'purchases.grand_total', 'suppliers.name')
                ->orderBy('purchases.id', 'desc')
                ->take(5)
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $recent_purchase
        ]);
    }

    /**
     * Get recent quotations
     */
    public function recentQuotation()
    {
        $user = Auth::user();
        $general_setting = Cache::get('general_setting') ?? GeneralSetting::latest()->first();
        $isLimitedAccess = $user->role_id > 2 && $general_setting->staff_access == 'own';

        if ($isLimitedAccess) {
            $recent_quotation = Quotation::join('customers', 'customers.id', '=', 'quotations.customer_id')
                ->select('quotations.id', 'quotations.reference_no', 'quotations.quotation_status', 'quotations.created_at', 'quotations.grand_total', 'quotations.user_id', 'customers.name')
                ->where('quotations.user_id', $user->id)
                ->orderBy('quotations.id', 'desc')
                ->take(5)
                ->get();
        } else {
            $recent_quotation = Quotation::join('customers', 'customers.id', '=', 'quotations.customer_id')
                ->select('quotations.id', 'quotations.reference_no', 'quotations.quotation_status', 'quotations.created_at', 'quotations.grand_total', 'customers.name')
                ->orderBy('quotations.id', 'desc')
                ->take(5)
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $recent_quotation
        ]);
    }

    /**
     * Get recent payments
     */
    public function recentPayment()
    {
        $user = Auth::user();
        $general_setting = Cache::get('general_setting') ?? GeneralSetting::latest()->first();
        $isLimitedAccess = $user->role_id > 2 && $general_setting->staff_access == 'own';

        if ($isLimitedAccess) {
            $recent_payment = Payment::select('id', 'payment_reference', 'amount', 'paying_method', 'created_at', 'user_id')
                ->where('user_id', $user->id)
                ->orderBy('id', 'desc')
                ->take(5)
                ->get();
        } else {
            $recent_payment = Payment::select('id', 'payment_reference', 'amount', 'paying_method', 'created_at')
                ->orderBy('id', 'desc')
                ->take(5)
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $recent_payment
        ]);
    }

    /**
     * Switch theme
     */
    public function switchTheme($theme)
    {
        $user = Auth::user();
        $user->theme = $theme;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Theme switched successfully',
            'theme' => $theme
        ]);
    }

    /**
     * Dashboard filter
     */
    public function dashboardFilter($start_date, $end_date, $warehouse_id)
    {
        $user = Auth::user();
        $general_setting = Cache::get('general_setting') ?? GeneralSetting::latest()->first();
        $isLimitedAccess = $user->role_id > 2 && $general_setting->staff_access == 'own';

        // Simplified dashboard filter response
        // You can expand this based on your needs
        return response()->json([
            'success' => true,
            'message' => 'Filter applied',
            'start_date' => $start_date,
            'end_date' => $end_date,
            'warehouse_id' => $warehouse_id
        ]);
    }

    /**
     * Get addon list
     */
    public function addonList()
    {
        // Return empty array for now, can be expanded later
        return response()->json([
            'success' => true,
            'data' => []
        ]);
    }

    /**
     * Get my transactions
     */
    public function myTransaction($year, $month)
    {
        $user = Auth::user();
        $start_date = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
        $end_date = date("Y-m-t", strtotime($start_date));

        $transactions = [
            'sales' => Sale::where('user_id', $user->id)
                ->whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->get(['id', 'reference_no', 'grand_total', 'created_at']),
            'purchases' => Purchase::where('user_id', $user->id)
                ->whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->get(['id', 'reference_no', 'grand_total', 'created_at']),
        ];

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }
}

