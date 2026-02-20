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
use App\Models\Currency;
use App\Models\Tax;
use App\Models\InvoiceSetting;
use App\Models\PosSetting;
use App\Models\MailSetting;
use App\Models\CustomerGroup;
use App\Models\CashRegister;
use Spatie\Permission\Models\Role as SpatieRole;
use Spatie\Permission\Models\Permission as SpatiePermission;
use App\Models\landlord\WalletTransaction;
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
                'icon' => 'dashboard_svg',
                'group' => false,
                'api_url' => '/dashboard'
            ],
            // Wholesale (standalone) - Uses dripicons-store (FontAwesome store equivalent)
            [
                'title' => 'Wholesale',
                'type' => 'wholesale',
                'icon' => 'dripicons-store',
                'group' => false,
                'api_url' => '/wholesale/wholesale-data'
            ],
            // Digital Items (standalone) - Uses dripicons-cart (FontAwesome cart equivalent)
            [
                'title' => 'Digital Items',
                'type' => 'digital_items',
                'icon' => 'dripicons-cart',
                'group' => false,
                'api_url' => '/digital-items'
            ],

            // Core Modules Section Header
            [
                'title' => 'Core Modules',
                'type' => 'header',
                'group' => false,
            ],

            // Staff Group - uses custom SVG (match web sidebar)
            [
                'title' => 'Staff',
                'type' => 'group',
                'icon' => 'staff_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Employees',
                        'type' => 'datatable',
                        'icon' => 'user',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/employees/employee-data'
                    ],
                    [
                        'title' => 'Departments',
                        'type' => 'custom',
                        'icon' => 'list',
                        'icon_type' => 'fontawesome',
                        'group' => false,
                        'screen' => 'DepartmentsScreen'
                    ],
                    [
                        'title' => 'Payroll',
                        'type' => 'datatable',
                        'icon' => 'money',
                        'icon_type' => 'heroicon',
                        'api_url' => '/payroll/payroll-data'
                    ],
                ]
            ],

            // Contacts Group - uses custom SVG
            [
                'title' => 'Contacts',
                'type' => 'group',
                'icon' => 'contacts_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Customers',
                        'type' => 'datatable',
                        'icon' => 'user',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/customers/customer-data'
                    ],
                    [
                        'title' => 'Suppliers',
                        'type' => 'datatable',
                        'icon' => 'truck',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/suppliers/supplier-data'
                    ],
                ]
            ],

            // Products Group - uses custom SVG
            [
                'title' => 'Products',
                'type' => 'group',
                'icon' => 'products_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Product List',
                        'type' => 'datatable',
                        'icon' => 'list',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/products/product-data'
                    ],
                    [
                        'title' => 'Categories',
                        'type' => 'datatable',
                        'icon' => 'category',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/categories/category-data'
                    ],
                ]
            ],

            // Inventory Group - uses custom SVG
            [
                'title' => 'Inventory',
                'type' => 'group',
                'icon' => 'inventory_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Stock Transfer',
                        'type' => 'datatable',
                        'icon' => 'truck',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/transfers/transfer-data'
                    ],
                    [
                        'title' => 'Stock Adjustment',
                        'type' => 'datatable',
                        'icon' => 'sliders',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/adjustments/adjustment-data'
                    ],
                ]
            ],

            // Sales Group - uses custom SVG
            [
                'title' => 'Sales',
                'type' => 'group',
                'icon' => 'sales_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Sale List',
                        'type' => 'datatable',
                        'icon' => 'list',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/sales/sale-data'
                    ],
                    [
                        'title' => 'Coupons',
                        'type' => 'datatable',
                        'icon' => 'ticket',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/coupons/coupon-data'
                    ],
                    [
                        'title' => 'Sale Refunds',
                        'type' => 'datatable',
                        'icon' => 'undo',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/return-sales/return-sale-data'
                    ],
                ]
            ],

            // Digital Wallet Group - uses custom SVG
            [
                'title' => 'Digital Wallet',
                'type' => 'group',
                'icon' => 'digital_wallet_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Wallet Overview',
                        'type' => 'custom',
                        'icon' => 'eye',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/wallet/overview'
                    ],
                    [
                        'title' => 'Wallet Transactions',
                        'type' => 'custom',
                        'icon' => 'list',
                        'icon_type' => 'fontawesome',
                        'screen' => 'WalletTransactionsScreen'
                    ],
                ]
            ],

            // Purchases Group - uses custom SVG
            [
                'title' => 'Purchases',
                'type' => 'group',
                'icon' => 'purchases_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Purchase List',
                        'type' => 'datatable',
                        'icon' => 'list',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/purchases/purchase-data'
                    ],
                    [
                        'title' => 'Purchase Refunds',
                        'type' => 'datatable',
                        'icon' => 'reply',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/return-purchases/return-purchase-data'
                    ],
                ]
            ],

            // Transactions Group - uses custom SVG
            [
                'title' => 'Transactions',
                'type' => 'group',
                'icon' => 'transactions_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Income List',
                        'type' => 'datatable',
                        'icon' => 'arrow-down',
                        'icon_type' => 'heroicon',
                        'api_url' => '/incomes/income-data'
                    ],
                    [
                        'title' => 'Expense List',
                        'type' => 'datatable',
                        'icon' => 'arrow-up',
                        'icon_type' => 'heroicon',
                        'api_url' => '/expenses/expense-data'
                    ],
                ]
            ],

            // Finance Group - uses custom SVG
            [
                'title' => 'Finance',
                'type' => 'group',
                'icon' => 'finance_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Money Transfer',
                        'type' => 'datatable',
                        'icon' => 'exchange',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/money-transfers/money-transfer-data'
                    ],
                    [
                        'title' => 'Tax Management',
                        'type' => 'datatable',
                        'icon' => 'percent',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/taxes/tax-data'
                    ],
                    [
                        'title' => 'Accounts',
                        'type' => 'datatable',
                        'icon' => 'book',
                        'icon_type' => 'fontawesome',
                        'api_url' => '/accounts/account-data'
                    ],
                ]
            ],

            // Insights Section Header (matches web sidebar - Reports under Insights)
            [
                'title' => 'Insights',
                'type' => 'header',
                'group' => false,
            ],

            // Reports Group - uses custom SVG (under Insights, like web sidebar)
            [
                'title' => 'Reports',
                'type' => 'group',
                'icon' => 'reports_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Summary Report',
                        'type' => 'custom',
                        'icon' => 'list',
                        'icon_type' => 'fontawesome',
                        'screen' => 'SummaryReportScreen'
                    ],
                    [
                        'title' => 'Sales Report',
                        'type' => 'custom',
                        'icon' => 'shopping-cart',
                        'icon_type' => 'fontawesome',
                        'screen' => 'SalesReportScreen'
                    ],
                    [
                        'title' => 'Purchase Report',
                        'type' => 'custom',
                        'icon' => 'shopping-bag',
                        'icon_type' => 'fontawesome',
                        'screen' => 'PurchaseReportScreen'
                    ],
                    [
                        'title' => 'Payment Report',
                        'type' => 'custom',
                        'icon' => 'credit-card', // Using credit-card as icon for payment
                        'icon_type' => 'fontawesome',
                        'screen' => 'PaymentReportScreen'
                    ],
                    [
                        'title' => 'Product Report',
                        'type' => 'custom',
                        'icon' => 'archive',
                        'icon_type' => 'fontawesome',
                        'screen' => 'ProductReportScreen'
                    ],
                    [
                        'title' => 'Customer Report',
                        'type' => 'custom',
                        'icon' => 'user',
                        'icon_type' => 'fontawesome',
                        'screen' => 'CustomerReportScreen'
                    ],
                    [
                        'title' => 'Supplier Report',
                        'type' => 'custom',
                        'icon' => 'truck',
                        'icon_type' => 'fontawesome',
                        'screen' => 'SupplierReportScreen'
                    ],
                    [
                        'title' => 'Location & Stock',
                        'type' => 'custom',
                        'icon' => 'warehouse',
                        'icon_type' => 'fontawesome',
                        'screen' => 'LocationStockReportScreen'
                    ],
                    [
                        'title' => 'Staff Performance',
                        'type' => 'custom',
                        'icon' => 'users',
                        'icon_type' => 'fontawesome',
                        'screen' => 'StaffPerformanceReportScreen'
                    ],
                    [
                        'title' => 'Daily Objectives',
                        'type' => 'custom',
                        'icon' => 'dollar',
                        'icon_type' => 'fontawesome',
                        'screen' => 'DailyObjectivesReportScreen'
                    ],
                ]
            ],

            // System Section Header (matches web sidebar "System")
            [
                'title' => 'System',
                'type' => 'header',
                'group' => false,
            ],

            // Settings Group - uses custom SVG
            [
                'title' => 'Settings',
                'type' => 'group',
                'icon' => 'settings_svg',
                'group' => true,
                'links' => [
                    [
                        'title' => 'Account Settings',
                        'type' => 'custom',
                        'icon' => 'user',
                        'icon_type' => 'fontawesome',
                        'group' => false,
                        'screen' => 'AccountSettingsScreen'
                    ],
                    [
                        'title' => 'Business Settings',
                        'type' => 'custom',
                        'icon' => 'warehouse',
                        'icon_type' => 'fontawesome',
                        'group' => false,
                        'screen' => 'BusinessSettingsScreen'
                    ],
                    [
                        'title' => 'Invoice & POS Settings',
                        'type' => 'custom',
                        'icon' => 'list',
                        'icon_type' => 'fontawesome',
                        'group' => false,
                        'screen' => 'InvoicePosSettingsScreen'
                    ],
                    [
                        'title' => 'Mail Settings',
                        'type' => 'custom',
                        'icon' => 'list',
                        'icon_type' => 'fontawesome',
                        'group' => false,
                        'screen' => 'MailSettingsScreen'
                    ],
                    [
                        'title' => 'Role Permissions',
                        'type' => 'custom',
                        'icon' => 'users',
                        'icon_type' => 'fontawesome',
                        'group' => false,
                        'screen' => 'RolePermissionsScreen'
                    ],
                ]
            ],

            // Help Center - uses custom SVG
            [
                'title' => 'Help Center',
                'type' => 'custom',
                'icon' => 'help_svg',
                'group' => false,
                'screen' => 'HelpCenterScreen'
            ],
        ];

        $commonData = [
            'roles' => Roles::where('is_active', true)->get(['id', 'name']),
            'customer_groups' => CustomerGroup::where('is_active', true)->get(['id', 'name']),
            'billers' => Biller::where('is_active', true)->get(['id', 'name']),
            'warehouses' => Warehouse::where('is_active', true)->get(['id', 'name']),
            // Full general_settings for app Account Settings and other consumers
            'general_settings' => $general_setting ? [
                'id' => $general_setting->id,
                'site_title' => $general_setting->site_title,
                'site_logo' => $general_setting->site_logo,
                'company_name' => $general_setting->company_name,
                'vat_registration_number' => $general_setting->vat_registration_number ?? null,
                'currency' => $general_setting->currency,
                'currency_position' => $general_setting->currency_position,
                'decimal' => $general_setting->decimal ?? 2,
                'date_format' => $general_setting->date_format,
                'timezone' => config('app.timezone', 'UTC'),
                'staff_access' => $general_setting->staff_access ?? '1',
                'expiry_type' => $general_setting->expiry_type ?? 'days',
                'expiry_value' => $general_setting->expiry_value ?? '30',
                'default_tax_rate' => $general_setting->default_tax_rate ?? 0,
                'default_discount_type' => $general_setting->default_discount_type ?? 'Flat',
                'default_discount_value' => $general_setting->default_discount_value ?? 0,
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
     * Get business settings data (warehouses/locations, currencies, taxes) for mobile app
     */
    public function getBusinessSettings(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated', 'invalid_token' => true], 401);
        }

        $general_setting = GeneralSetting::latest()->first();
        $default_currency_id = $general_setting ? (int) $general_setting->currency : null;

        $warehouses = Warehouse::where('is_active', true)->get()->map(function ($w) {
            $number_of_products = (int) Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
                ->where('product_warehouse.warehouse_id', $w->id)
                ->where('products.is_active', true)
                ->count();
            $stock_qty = (int) Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
                ->where('product_warehouse.warehouse_id', $w->id)
                ->where('products.is_active', true)
                ->sum('product_warehouse.qty');
            return [
                'id' => $w->id,
                'name' => $w->name,
                'phone' => $w->phone ?? '',
                'email' => $w->email ?? '',
                'address' => $w->address ?? '',
                'number_of_products' => $number_of_products,
                'stock_quantity' => $stock_qty,
            ];
        });

        $currencies = Currency::where('is_active', true)->get()->map(function ($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'code' => $c->code,
                'exchange_rate' => (float) $c->exchange_rate,
            ];
        });

        $taxes = Tax::where('is_active', true)->get()->map(function ($t) {
            return [
                'id' => $t->id,
                'name' => $t->name,
                'rate' => (float) $t->rate,
            ];
        });

        return response()->json([
            'success' => true,
            'warehouses' => $warehouses,
            'currencies' => $currencies,
            'taxes' => $taxes,
            'default_currency_id' => $default_currency_id,
        ]);
    }

    /**
     * Get invoice & POS settings for mobile app (invoice templates + POS defaults)
     */
    public function getInvoicePosSettings(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated', 'invalid_token' => true], 401);
        }

        $invoiceSettings = InvoiceSetting::all()->map(function ($inv) {
            return [
                'id' => $inv->id,
                'template_name' => $inv->template_name ?? '',
                'invoice_name' => $inv->invoice_name ?? '',
                'size' => $inv->size ?? 'a4',
                'status' => (int) ($inv->status ?? 0),
                'is_default' => (int) ($inv->is_default ?? 0),
                'prefix' => $inv->prefix ?? '',
                'numbering_type' => $inv->numbering_type ?? 'sequential',
            ];
        });

        $posSetting = PosSetting::latest()->first();
        $customer_id = $posSetting ? (int) $posSetting->customer_id : null;
        $warehouse_id = $posSetting ? (int) $posSetting->warehouse_id : null;
        $biller_id = $posSetting ? (int) $posSetting->biller_id : null;

        $default_customer_name = null;
        $default_warehouse_name = null;
        $default_biller_name = null;
        if ($customer_id) {
            $c = Customer::find($customer_id);
            $default_customer_name = $c ? $c->name : null;
        }
        if ($warehouse_id) {
            $w = Warehouse::find($warehouse_id);
            $default_warehouse_name = $w ? $w->name : null;
        }
        if ($biller_id) {
            $b = Biller::find($biller_id);
            $default_biller_name = $b ? $b->name : null;
        }

        $payment_options = [];
        if ($posSetting && !empty($posSetting->payment_options)) {
            $payment_options = array_values(array_filter(explode(',', $posSetting->payment_options)));
        }

        $pos_data = [
            'customer_id' => $customer_id,
            'warehouse_id' => $warehouse_id,
            'biller_id' => $biller_id,
            'default_customer_name' => $default_customer_name,
            'default_warehouse_name' => $default_warehouse_name,
            'default_biller_name' => $default_biller_name,
            'product_number' => $posSetting ? (int) ($posSetting->product_number ?? 0) : 0,
            'payment_options' => $payment_options,
            'invoice_option' => $posSetting ? ($posSetting->invoice_option ?? 'A4') : 'A4',
            'thermal_invoice_size' => $posSetting ? ($posSetting->thermal_invoice_size ?? null) : null,
            'keybord_active' => $posSetting ? (bool) $posSetting->keybord_active : false,
            'is_table' => $posSetting ? (bool) $posSetting->is_table : false,
        ];

        return response()->json([
            'success' => true,
            'invoice_settings' => $invoiceSettings,
            'pos_setting' => $pos_data,
        ]);
    }

    /**
     * Get mail settings for mobile app (SMTP config; password never returned)
     */
    public function getMailSettings(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated', 'invalid_token' => true], 401);
        }

        $mail = MailSetting::latest()->first();
        if (!$mail) {
            return response()->json([
                'success' => true,
                'mail_setting' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'mail_setting' => [
                'driver' => $mail->driver ?? '',
                'host' => $mail->host ?? '',
                'port' => $mail->port ?? '',
                'from_address' => $mail->from_address ?? '',
                'from_name' => $mail->from_name ?? '',
                'username' => $mail->username ?? '',
                'encryption' => $mail->encryption ?? '',
                'password_set' => !empty(trim((string) $mail->password)),
            ],
        ]);
    }

    /**
     * Get roles with their permissions for mobile app (Role Permissions page).
     * Only users with role_id <= 2 (admin) can access.
     */
    public function getRolePermissions(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated', 'invalid_token' => true], 401);
        }
        if ($user->role_id > 2) {
            return response()->json(['success' => false, 'message' => __('db.Sorry! You are not allowed to access this module')], 403);
        }

        $lims_roles = Roles::where('is_active', true)->get(['id', 'name', 'description']);
        $roles = $lims_roles->map(function ($r) {
            $permissionNames = [];
            $spatieRole = SpatieRole::where('name', $r->name)->where('guard_name', 'web')->first();
            if ($spatieRole) {
                $spatieRole->load('permissions');
                if ($spatieRole->permissions) {
                    $permissionNames = $spatieRole->permissions->pluck('name')->values()->all();
                }
            }
            return [
                'id' => $r->id,
                'name' => $r->name,
                'description' => $r->description ?? '',
                'permissions' => $permissionNames,
            ];
        });

        return response()->json([
            'success' => true,
            'roles' => $roles,
        ]);
    }

    /**
     * Create a new role (for mobile app). Same as web: creates Roles record and ensures Spatie role exists.
     * Only users with role_id <= 2 (admin) can access.
     */
    public function createRole(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated', 'invalid_token' => true], 401);
        }
        if ($user->role_id > 2) {
            return response()->json(['success' => false, 'message' => __('db.Sorry! You are not allowed to access this module')], 403);
        }

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('roles')->where(function ($query) {
                    return $query->where('is_active', 1);
                }),
            ],
            'description' => 'nullable|string|max:1000',
        ]);

        $name = trim($request->input('name'));
        $description = $request->input('description', '');

        try {
            $role = Roles::create([
                'name' => $name,
                'description' => $description ?? '',
                'guard_name' => 'web',
                'is_active' => true,
            ]);

            // Ensure Spatie has the role (same table or sync by name)
            try {
                SpatieRole::firstOrCreate(
                    ['name' => $name, 'guard_name' => 'web'],
                    ['name' => $name, 'guard_name' => 'web']
                );
            } catch (\Throwable $e) {
                // If same table, firstOrCreate may not be needed; ignore
            }

            cache()->forget('permissions');

            return response()->json([
                'success' => true,
                'message' => __('db.Data inserted successfully'),
                'role' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'description' => $role->description ?? '',
                    'permissions' => [],
                ],
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json(['success' => false, 'message' => __('db.Role name already exists')], 422);
            }
            throw $e;
        }
    }

    /**
     * Return permission groups with keys and labels (for app permission form).
     * Matches web permission_content.blade.php groups including Settings.
     */
    private static function getPermissionGroups()
    {
        $groups = [
            ['name' => 'Product', 'permissions' => [
                ['key' => 'products-index', 'label' => 'View'], ['key' => 'products-add', 'label' => 'Add'],
                ['key' => 'products-edit', 'label' => 'Edit'], ['key' => 'products-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Purchase', 'permissions' => [
                ['key' => 'purchases-index', 'label' => 'View'], ['key' => 'purchases-add', 'label' => 'Add'],
                ['key' => 'purchases-edit', 'label' => 'Edit'], ['key' => 'purchases-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Purchase Payment', 'permissions' => [
                ['key' => 'purchase-payment-index', 'label' => 'View'], ['key' => 'purchase-payment-add', 'label' => 'Add'],
                ['key' => 'purchase-payment-edit', 'label' => 'Edit'], ['key' => 'purchase-payment-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Sale', 'permissions' => [
                ['key' => 'sales-index', 'label' => 'View'], ['key' => 'sales-add', 'label' => 'Add'],
                ['key' => 'sales-edit', 'label' => 'Edit'], ['key' => 'sales-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Sale Payment', 'permissions' => [
                ['key' => 'sale-payment-index', 'label' => 'View'], ['key' => 'sale-payment-add', 'label' => 'Add'],
                ['key' => 'sale-payment-edit', 'label' => 'Edit'], ['key' => 'sale-payment-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Expense', 'permissions' => [
                ['key' => 'expenses-index', 'label' => 'View'], ['key' => 'expenses-add', 'label' => 'Add'],
                ['key' => 'expenses-edit', 'label' => 'Edit'], ['key' => 'expenses-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Income', 'permissions' => [
                ['key' => 'incomes-index', 'label' => 'View'], ['key' => 'incomes-add', 'label' => 'Add'],
                ['key' => 'incomes-edit', 'label' => 'Edit'], ['key' => 'incomes-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Quotation', 'permissions' => [
                ['key' => 'quotes-index', 'label' => 'View'], ['key' => 'quotes-add', 'label' => 'Add'],
                ['key' => 'quotes-edit', 'label' => 'Edit'], ['key' => 'quotes-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Transfer', 'permissions' => [
                ['key' => 'transfers-index', 'label' => 'View'], ['key' => 'transfers-add', 'label' => 'Add'],
                ['key' => 'transfers-edit', 'label' => 'Edit'], ['key' => 'transfers-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Sale Return', 'permissions' => [
                ['key' => 'returns-index', 'label' => 'View'], ['key' => 'returns-add', 'label' => 'Add'],
                ['key' => 'returns-edit', 'label' => 'Edit'], ['key' => 'returns-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Purchase Return', 'permissions' => [
                ['key' => 'purchase-return-index', 'label' => 'View'], ['key' => 'purchase-return-add', 'label' => 'Add'],
                ['key' => 'purchase-return-edit', 'label' => 'Edit'], ['key' => 'purchase-return-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Employee', 'permissions' => [
                ['key' => 'employees-index', 'label' => 'View'], ['key' => 'employees-add', 'label' => 'Add'],
                ['key' => 'employees-edit', 'label' => 'Edit'], ['key' => 'employees-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'User', 'permissions' => [
                ['key' => 'users-index', 'label' => 'View'], ['key' => 'users-add', 'label' => 'Add'],
                ['key' => 'users-edit', 'label' => 'Edit'], ['key' => 'users-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Customer', 'permissions' => [
                ['key' => 'customers-index', 'label' => 'View'], ['key' => 'customers-add', 'label' => 'Add'],
                ['key' => 'customers-edit', 'label' => 'Edit'], ['key' => 'customers-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Biller', 'permissions' => [
                ['key' => 'billers-index', 'label' => 'View'], ['key' => 'billers-add', 'label' => 'Add'],
                ['key' => 'billers-edit', 'label' => 'Edit'], ['key' => 'billers-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Supplier', 'permissions' => [
                ['key' => 'suppliers-index', 'label' => 'View'], ['key' => 'suppliers-add', 'label' => 'Add'],
                ['key' => 'suppliers-edit', 'label' => 'Edit'], ['key' => 'suppliers-delete', 'label' => 'Delete'],
            ]],
            ['name' => 'Dashboard', 'permissions' => [
                ['key' => 'revenue_profit_summary', 'label' => 'Revenue and Profit Summary'],
                ['key' => 'cash_flow', 'label' => 'Cash Flow'],
                ['key' => 'monthly_summary', 'label' => 'Monthly Summary'],
                ['key' => 'yearly_report', 'label' => 'Yearly Report'],
            ]],
            ['name' => 'Accounting', 'permissions' => [
                ['key' => 'account-index', 'label' => 'Account'], ['key' => 'money-transfer', 'label' => 'Money Transfer'],
                ['key' => 'balance-sheet', 'label' => 'Balance Sheet'], ['key' => 'account-statement', 'label' => 'Account Statement'],
            ]],
            ['name' => 'HRM', 'permissions' => [
                ['key' => 'department', 'label' => 'Department'], ['key' => 'attendance', 'label' => 'Attendance'],
                ['key' => 'payroll', 'label' => 'Payroll'], ['key' => 'holiday', 'label' => 'Holiday'],
            ]],
            ['name' => 'Reports', 'permissions' => [
                ['key' => 'profit-loss', 'label' => 'Summary Report'], ['key' => 'best-seller', 'label' => 'Best Seller'],
                ['key' => 'product-report', 'label' => 'Product Report'], ['key' => 'daily-sale', 'label' => 'Daily Sale'],
                ['key' => 'monthly-sale', 'label' => 'Monthly Sale'], ['key' => 'daily-purchase', 'label' => 'Daily Purchase'],
                ['key' => 'monthly-purchase', 'label' => 'Monthly Purchase'], ['key' => 'sale-report', 'label' => 'Sale Report'],
                ['key' => 'payment-report', 'label' => 'Payment Report'], ['key' => 'purchase-report', 'label' => 'Purchase Report'],
                ['key' => 'warehouse-report', 'label' => 'Warehouse Report'], ['key' => 'warehouse-stock-report', 'label' => 'Warehouse Stock Chart'],
                ['key' => 'product-expiry-report', 'label' => 'Product Expiry Report'], ['key' => 'product-qty-alert', 'label' => 'Product Quantity Alert'],
                ['key' => 'user-report', 'label' => 'User Report'], ['key' => 'biller-report', 'label' => 'Biller Report'],
                ['key' => 'customer-report', 'label' => 'Customer Report'], ['key' => 'supplier-report', 'label' => 'Supplier Report'],
                ['key' => 'supplier-due-report', 'label' => 'Supplier Due Report'], ['key' => 'due-report', 'label' => 'Customer Due Report'],
                ['key' => 'sale-report-chart', 'label' => 'Sale Report Chart'], ['key' => 'dso-report', 'label' => 'Daily Sale Objective Report'],
            ]],
            ['name' => 'Addons', 'permissions' => [['key' => 'addons', 'label' => 'Addons']]],
            ['name' => 'Settings', 'permissions' => [
                ['key' => 'custom_field', 'label' => 'Custom Field'], ['key' => 'all_notification', 'label' => 'All Notification'],
                ['key' => 'send_notification', 'label' => 'Send Notification'], ['key' => 'discount_plan', 'label' => 'Discount Plan'],
                ['key' => 'discount', 'label' => 'Discount'], ['key' => 'warehouse', 'label' => 'Warehouse'],
                ['key' => 'customer_group', 'label' => 'Customer Group'], ['key' => 'brand', 'label' => 'Brand'],
                ['key' => 'unit', 'label' => 'Unit'], ['key' => 'currency', 'label' => 'Currency'],
                ['key' => 'tax', 'label' => 'Tax'], ['key' => 'backup_database', 'label' => 'Backup Database'],
                ['key' => 'general_setting', 'label' => 'General Setting'], ['key' => 'mail_setting', 'label' => 'Mail Setting'],
                ['key' => 'payment_gateway_setting', 'label' => 'Payment Gateway'], ['key' => 'sms_setting', 'label' => 'SMS Setting'],
                ['key' => 'create_sms', 'label' => 'Create SMS'], ['key' => 'pos_setting', 'label' => 'POS Setting'],
                ['key' => 'hrm_setting', 'label' => 'HRM Setting'], ['key' => 'barcode_setting', 'label' => 'Barcode'],
                ['key' => 'language_setting', 'label' => 'Language'], ['key' => 'reward_point_setting', 'label' => 'Reward Point Setting'],
                ['key' => 'invoice_setting', 'label' => 'Invoice Settings'], ['key' => 'invoice_create_edit_delete', 'label' => 'Invoice Create/Edit/Delete'],
            ]],
            ['name' => 'Miscellaneous', 'permissions' => [
                ['key' => 'category', 'label' => 'Category'], ['key' => 'packing_slip_challan', 'label' => 'Packing Slip & Challan'],
                ['key' => 'delivery', 'label' => 'Delivery'], ['key' => 'stock_count', 'label' => 'Stock Count'],
                ['key' => 'adjustment', 'label' => 'Adjustment'], ['key' => 'gift_card', 'label' => 'Gift Card'],
                ['key' => 'coupon', 'label' => 'Coupon'], ['key' => 'product_history', 'label' => 'Product History'],
                ['key' => 'print_barcode', 'label' => 'Print Barcode'], ['key' => 'empty_database', 'label' => 'Empty Database'],
                ['key' => 'today_sale', 'label' => 'Today Sale'], ['key' => 'today_profit', 'label' => 'Today Profit'],
            ]],
        ];
        return $groups;
    }

    /**
     * Get permission form for a role (for mobile app). Returns groups with each permission key, label, and checked state.
     * Only users with role_id <= 2 (admin) can access.
     */
    public function getRolePermissionForm(Request $request, $roleId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated', 'invalid_token' => true], 401);
        }
        if ($user->role_id > 2) {
            return response()->json(['success' => false, 'message' => __('db.Sorry! You are not allowed to access this module')], 403);
        }

        $lims_role = Roles::where('is_active', true)->find($roleId);
        if (!$lims_role) {
            return response()->json(['success' => false, 'message' => __('db.Role not found')], 404);
        }

        $checkedSet = [];
        $spatieRole = SpatieRole::where('name', $lims_role->name)->where('guard_name', 'web')->first();
        if ($spatieRole) {
            $spatieRole->load('permissions');
            if ($spatieRole->permissions) {
                $checkedSet = $spatieRole->permissions->pluck('name')->flip()->all();
            }
        }

        $groups = self::getPermissionGroups();
        $groupsWithChecked = [];
        foreach ($groups as $g) {
            $permissions = [];
            foreach ($g['permissions'] as $p) {
                $permissions[] = [
                    'key' => $p['key'],
                    'label' => $p['label'],
                    'checked' => isset($checkedSet[$p['key']]),
                ];
            }
            $groupsWithChecked[] = ['name' => $g['name'], 'permissions' => $permissions];
        }

        return response()->json([
            'success' => true,
            'role' => ['id' => $lims_role->id, 'name' => $lims_role->name, 'description' => $lims_role->description ?? ''],
            'groups' => $groupsWithChecked,
        ]);
    }

    /**
     * Set permissions for a role (for mobile app). Accepts JSON: { role_id: int, permissions: string[] }.
     * Only users with role_id <= 2 (admin) can access.
     */
    public function setRolePermissions(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated', 'invalid_token' => true], 401);
        }
        if ($user->role_id > 2) {
            return response()->json(['success' => false, 'message' => __('db.Sorry! You are not allowed to access this module')], 403);
        }

        $request->validate([
            'role_id' => 'required|integer',
            'permissions' => 'required|array',
            'permissions.*' => 'string|max:100',
        ]);

        $roleId = (int) $request->input('role_id');
        $permissions = $request->input('permissions', []);

        $lims_role = Roles::where('is_active', true)->find($roleId);
        if (!$lims_role) {
            return response()->json(['success' => false, 'message' => __('db.Role not found')], 404);
        }

        if (!env('USER_VERIFIED', true)) {
            return response()->json(['success' => false, 'message' => __('db.This feature is disable for demo!')], 403);
        }

        $role = SpatieRole::firstOrCreate(
            ['name' => $lims_role->name, 'guard_name' => 'web'],
            ['name' => $lims_role->name, 'guard_name' => 'web']
        );

        $permissionModels = collect($permissions)->filter()->map(function ($name) {
            return SpatiePermission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['name' => $name, 'guard_name' => 'web']
            );
        })->all();

        $role->syncPermissions($permissionModels);
        cache()->forget('permissions');

        return response()->json(['success' => true, 'message' => __('db.Data updated successfully')]);
    }

    /**
     * Update a role (name, description) for mobile app.
     */
    public function updateRole(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated', 'invalid_token' => true], 401);
        }
        if ($user->role_id > 2) {
            return response()->json(['success' => false, 'message' => __('db.Sorry! You are not allowed to access this module')], 403);
        }
        $lims_role = Roles::where('is_active', true)->find($id);
        if (!$lims_role) {
            return response()->json(['success' => false, 'message' => __('db.Role not found')], 404);
        }
        $request->validate([
            'name' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('roles')->ignore($id)->where(fn ($q) => $q->where('is_active', 1))],
            'description' => 'nullable|string|max:1000',
        ]);
        $name = trim($request->input('name'));
        $oldName = $lims_role->name;
        $lims_role->name = $name;
        $lims_role->description = $request->input('description', '');
        $lims_role->save();
        if ($oldName !== $name) {
            try {
                $spatieRole = SpatieRole::where('name', $oldName)->where('guard_name', 'web')->first();
                if ($spatieRole) {
                    $spatieRole->name = $name;
                    $spatieRole->save();
                }
            } catch (\Throwable $e) {
            }
            SpatieRole::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['name' => $name, 'guard_name' => 'web']
            );
        }
        cache()->forget('permissions');
        $permissionNames = [];
        $spatieRole = SpatieRole::where('name', $name)->where('guard_name', 'web')->first();
        if ($spatieRole) {
            $spatieRole->load('permissions');
            if ($spatieRole->permissions) {
                $permissionNames = $spatieRole->permissions->pluck('name')->values()->all();
            }
        }
        return response()->json([
            'success' => true,
            'message' => __('db.Data updated successfully'),
            'role' => ['id' => $lims_role->id, 'name' => $lims_role->name, 'description' => $lims_role->description ?? '', 'permissions' => $permissionNames],
        ]);
    }

    /**
     * Soft-delete a role for mobile app.
     */
    public function deleteRole($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated', 'invalid_token' => true], 401);
        }
        if ($user->role_id > 2) {
            return response()->json(['success' => false, 'message' => __('db.Sorry! You are not allowed to access this module')], 403);
        }
        if (!env('USER_VERIFIED', true)) {
            return response()->json(['success' => false, 'message' => __('db.This feature is disable for demo!')], 403);
        }
        $lims_role = Roles::find($id);
        if (!$lims_role) {
            return response()->json(['success' => false, 'message' => __('db.Role not found')], 404);
        }
        $lims_role->is_active = false;
        $lims_role->save();
        cache()->forget('permissions');
        return response()->json(['success' => true, 'message' => __('db.Data deleted successfully')]);
    }

    /**
     * Get dashboard data
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $general_setting = Cache::get('general_setting') ?? GeneralSetting::latest()->first();

        $today_date = date('Y-m-d');
        $start_date = date("Y") . '-' . date("m") . '-' . '01';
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

        // Product Cost - use same method as web controller
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();

        if ($isLimitedAccess) {
            $product_sale_data = Sale::join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
                ->select(DB::raw('product_sales.product_id, product_sales.product_batch_id, sale_unit_id, sum(product_sales.qty) as sold_qty, sum(product_sales.total) as sold_amount'))
                ->where('sales.user_id', $user->id)
                ->whereDate('sales.created_at', '>=', $start_date)
                ->whereDate('sales.created_at', '<=', $end_date)
                ->groupBy('product_sales.product_id', 'product_sales.product_batch_id')
                ->get();
            // Add return_qty as 0 for limited access users (web controller doesn't select it)
            foreach ($product_sale_data as $data) {
                $data->return_qty = 0;
            }
        } else {
            $product_sale_data = Product_Sale::join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->select(DB::raw('product_sales.product_id, product_sales.product_batch_id, product_sales.sale_unit_id, sum(product_sales.qty) as sold_qty, sum(product_sales.return_qty) as return_qty, sum(product_sales.total) as sold_amount'))
                ->whereDate('sales.created_at', '>=', $start_date)
                ->whereDate('sales.created_at', '<=', $end_date)
                ->groupBy('product_sales.product_id', 'product_sales.product_batch_id', 'product_sales.sale_unit_id')
                ->get();
        }

        $product_cost = $this->calculateAverageCOGS($product_sale_data);

        config()->set('database.connections.mysql.strict', true);
        DB::reconnect();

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

        // Stock Count (total qty across all product_warehouse)
        $stock_count = DB::table('product_warehouse')
            ->join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->sum('product_warehouse.qty');

        // Get timeframe from request - supports 'today', 'last7', 'month', 'year', 'all', or integer days (default: last7)
        $timeframe = $request->input('timeframe', 'last7');
        $today = date('Y-m-d');
        if ($timeframe === 'today') {
            $timeframe_start_date = $timeframe_end_date = $today;
            $timeframe_days = 1;
        } elseif ($timeframe === 'last7') {
            $timeframe_start_date = date('Y-m-d', strtotime('-6 days', strtotime($today)));
            $timeframe_end_date = $today;
            $timeframe_days = 7;
        } elseif ($timeframe === 'month') {
            $timeframe_start_date = date('Y-m-01');
            $timeframe_end_date = $today;
            $timeframe_days = (int) (strtotime($timeframe_end_date) - strtotime($timeframe_start_date)) / 86400 + 1;
        } elseif ($timeframe === 'year') {
            $timeframe_start_date = date('Y-01-01');
            $timeframe_end_date = $today;
            $timeframe_days = (int) (strtotime($timeframe_end_date) - strtotime($timeframe_start_date)) / 86400 + 1;
        } elseif ($timeframe === 'all') {
            $timeframe_start_date = '2000-01-01';
            $timeframe_end_date = $today;
            $timeframe_days = 365;
        } else {
            $timeframe_days = (int) $timeframe;
            if ($timeframe_days < 1) $timeframe_days = 7;
            $timeframe_start_date = date('Y-m-d', strtotime("-" . ($timeframe_days - 1) . " days", strtotime($today)));
            $timeframe_end_date = $today;
        }

        // Sales Channel Data (Last 7 days by default)
        $sales_channel_start_date = $timeframe_start_date;
        $sales_channel_end_date = $timeframe_end_date;

        // POS (Retail) Sales
        if ($isLimitedAccess) {
            $pos_sales = Sale::whereNotNull('cash_register_id')
                ->whereDate('created_at', '>=', $sales_channel_start_date)
                ->whereDate('created_at', '<=', $sales_channel_end_date)
                ->where('user_id', $user->id)
                ->sum(DB::raw('grand_total - shipping_cost'));
        } else {
            $pos_sales = Sale::whereNotNull('cash_register_id')
                ->whereDate('created_at', '>=', $sales_channel_start_date)
                ->whereDate('created_at', '<=', $sales_channel_end_date)
                ->sum(DB::raw('grand_total - shipping_cost'));
        }

        // Digital Items Sales
        $digital_items_sales = 0;
        if (config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if ($tenantId) {
                $digital_items_sales = \App\Models\landlord\WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('type', 'debit')
                    ->where('status', 'completed')
                    ->whereDate('created_at', '>=', $sales_channel_start_date)
                    ->whereDate('created_at', '<=', $sales_channel_end_date)
                    ->where(function ($query) {
                        $query->where('description', 'like', '%Gift Card%')
                            ->orWhere('description', 'like', '%Mobile Topup%')
                            ->orWhere('description', 'like', '%gift card%')
                            ->orWhere('description', 'like', '%mobile topup%');
                    })
                    ->sum('amount');
            }
        }

        // Invoice Payments (One-time) and Subscription Sales
        $invoice_payments = 0;
        $subscription_sales = 0;
        try {
            if (Schema::hasColumn('sales', 'is_recurring')) {
                if ($isLimitedAccess) {
                    $invoice_payments = Sale::whereNull('cash_register_id')
                        ->where('is_recurring', 0)
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->where('user_id', $user->id)
                        ->sum(DB::raw('grand_total - shipping_cost'));
                    $subscription_sales = Sale::whereNull('cash_register_id')
                        ->where('is_recurring', 1)
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->where('user_id', $user->id)
                        ->sum(DB::raw('grand_total - shipping_cost'));
                } else {
                    $invoice_payments = Sale::whereNull('cash_register_id')
                        ->where('is_recurring', 0)
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->sum(DB::raw('grand_total - shipping_cost'));
                    $subscription_sales = Sale::whereNull('cash_register_id')
                        ->where('is_recurring', 1)
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->sum(DB::raw('grand_total - shipping_cost'));
                }
            } else {
                if ($isLimitedAccess) {
                    $invoice_payments = Sale::whereNull('cash_register_id')
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->where('user_id', $user->id)
                        ->sum(DB::raw('grand_total - shipping_cost'));
                } else {
                    $invoice_payments = Sale::whereNull('cash_register_id')
                        ->whereDate('created_at', '>=', $sales_channel_start_date)
                        ->whereDate('created_at', '<=', $sales_channel_end_date)
                        ->sum(DB::raw('grand_total - shipping_cost'));
                }
            }
        } catch (\Exception $e) {
            Log::error('Error calculating invoice_payments/subscription_sales: ' . $e->getMessage());
        }

        // Payment Methods Data
        $payment_methods_start_date = $timeframe_start_date;
        $payment_methods_end_date = $timeframe_end_date;

        $base_payment_query = function () use ($payment_methods_start_date, $payment_methods_end_date, $isLimitedAccess, $user) {
            $query = DB::table('payments')
                ->join('sales', 'payments.sale_id', '=', 'sales.id')
                ->whereDate('payments.created_at', '>=', $payment_methods_start_date)
                ->whereDate('payments.created_at', '<=', $payment_methods_end_date)
                ->whereNotNull('payments.sale_id');
            if ($isLimitedAccess) {
                $query->where('sales.user_id', $user->id);
            }
            return $query;
        };

        $cash_amount = $base_payment_query()->where('payments.paying_method', 'Cash')->sum('payments.amount');
        $cards_amount = $base_payment_query()->where('payments.paying_method', 'Cards')->sum('payments.amount');
        $qr_amount = $base_payment_query()->where('payments.paying_method', 'QR')->sum('payments.amount');
        $credit_iou_amount = $base_payment_query()->where('payments.paying_method', 'Credit/IOU')->sum('payments.amount');
        $wallet_amount = $base_payment_query()->where('payments.paying_method', 'Wallet')->sum('payments.amount');
        $others_amount = $base_payment_query()->whereNotIn('payments.paying_method', ['Cash', 'Cards', 'QR', 'Credit/IOU', 'Wallet'])->sum('payments.amount');

        $total_payment_methods_amount = $cash_amount + $cards_amount + $qr_amount + $credit_iou_amount + $wallet_amount + $others_amount;
        $total_payment_methods_transactions = $base_payment_query()->count();

        // Combined payment methods (including digital items as wallet)
        $combined_cash_amount = $cash_amount;
        $combined_cards_amount = $cards_amount;
        $combined_qr_amount = $qr_amount;
        $combined_credit_iou_amount = $credit_iou_amount;
        $combined_wallet_amount = $wallet_amount + $digital_items_sales;
        $combined_others_amount = $others_amount;
        $combined_payment_methods_amount = $combined_cash_amount + $combined_cards_amount + $combined_qr_amount + $combined_credit_iou_amount + $combined_wallet_amount + $combined_others_amount;

        // Sales Summary Data
        $sales_summary_start_date = $timeframe_start_date;
        $sales_summary_end_date = $timeframe_end_date;

        $pos_sales_summary_query = Sale::whereNotNull('cash_register_id')
            ->whereDate('created_at', '>=', $sales_summary_start_date)
            ->whereDate('created_at', '<=', $sales_summary_end_date);
        if ($isLimitedAccess) {
            $pos_sales_summary_query->where('user_id', $user->id);
        }
        $pos_sales_summary = $pos_sales_summary_query->sum(DB::raw('grand_total - shipping_cost'));
        $pos_transactions_count = (clone $pos_sales_summary_query)->count();

        // Digital Sales Summary
        $digital_sales_summary = $digital_items_sales;
        $digital_transactions_count = 0;
        if (config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if ($tenantId) {
                $digital_transactions = \App\Models\landlord\WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('type', 'debit')
                    ->where('status', 'completed')
                    ->whereDate('created_at', '>=', $sales_summary_start_date)
                    ->whereDate('created_at', '<=', $sales_summary_end_date)
                    ->where(function ($query) {
                        $query->where('description', 'like', '%Gift Card%')
                            ->orWhere('description', 'like', '%Mobile Topup%')
                            ->orWhere('description', 'like', '%gift card%')
                            ->orWhere('description', 'like', '%mobile topup%');
                    })
                    ->get();
                $digital_transactions_count = $digital_transactions->count();
            }
        }

        $combined_sales_summary = $pos_sales_summary + $digital_sales_summary;
        $combined_transactions_count = $pos_transactions_count + $digital_transactions_count;

        // Margin calculation (5% placeholder)
        $pos_margin = $pos_sales_summary * 0.05;
        $digital_margin = $digital_sales_summary * 0.05;
        $combined_margin = $combined_sales_summary * 0.05;

        // Cashflow Chart Data (last 7 days)
        $chart_days = min((int) $timeframe_days, 30);
        $cashflow_chart_dates = [];
        $cashflow_chart_sales = [];
        $cashflow_chart_purchases = [];
        $cashflow_chart_expenses = [];
        $cashflow_chart_max_value = 0;

        for ($i = $chart_days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $cashflow_chart_dates[] = date('d/m', strtotime("-$i days"));

            if ($isLimitedAccess) {
                $day_sales = Sale::whereDate('created_at', $date)
                    ->where('user_id', $user->id)
                    ->sum(DB::raw('grand_total - shipping_cost'));
                $day_purchases = Purchase::whereDate('created_at', $date)
                    ->where('user_id', $user->id)
                    ->sum('grand_total');
                $day_expenses = Expense::whereDate('created_at', $date)
                    ->where('user_id', $user->id)
                    ->sum('amount');
            } else {
                $day_sales = Sale::whereDate('created_at', $date)
                    ->sum(DB::raw('grand_total - shipping_cost'));
                $day_purchases = Purchase::whereDate('created_at', $date)
                    ->sum('grand_total');
                $day_expenses = Expense::whereDate('created_at', $date)
                    ->sum('amount');
            }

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
            if ($cashflow_chart_max_value < 50000) {
                $cashflow_chart_max_value = 50000;
            }
        } else {
            $cashflow_chart_max_value = 200000;
        }

        // Profit Overview Chart Data (using timeframe)
        $profit_chart_dates = [];
        $profit_chart_sales = [];
        $profit_chart_expenses = [];
        $profit_chart_profits = [];
        $profit_chart_max_abs_value = 0;

        for ($i = $chart_days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $profit_chart_dates[] = date('d/m', strtotime("-$i days"));

            if ($isLimitedAccess) {
                $day_sales = Sale::whereDate('created_at', $date)
                    ->where('user_id', $user->id)
                    ->sum(DB::raw('grand_total - shipping_cost'));
                $day_expenses = Expense::whereDate('created_at', $date)
                    ->where('user_id', $user->id)
                    ->sum('amount');
            } else {
                $day_sales = Sale::whereDate('created_at', $date)
                    ->sum(DB::raw('grand_total - shipping_cost'));
                $day_expenses = Expense::whereDate('created_at', $date)
                    ->sum('amount');
            }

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
            if ($profit_chart_max_abs_value < 25000) {
                $profit_chart_max_abs_value = 25000;
            }
        } else {
            $profit_chart_max_abs_value = 25000;
        }

        // Top Physical Products (using timeframe)
        $top_products_start_date = $timeframe_start_date;
        $top_products_end_date = $timeframe_end_date;

        $base_physical_query = function () use ($top_products_start_date, $top_products_end_date, $isLimitedAccess, $user) {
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

            try {
                $query->where(function ($q) {
                    $q->whereNull('products.type')
                        ->orWhere('products.type', '!=', 'digital')
                        ->orWhere('products.type', '=', 'standard');
                });
            } catch (\Exception $e) {
                // If type column doesn't exist, just continue
            }

            if ($isLimitedAccess) {
                $query->where('sales.user_id', $user->id);
            }

            return $query;
        };

        $top_physical_products = $base_physical_query()
            ->groupBy('products.id', 'products.name', 'products.code', 'products.image')
            ->orderBy('items_sold', 'desc')
            ->take(5)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code,
                    'image' => $product->image,
                    'items_sold' => (int) $product->items_sold,
                    'revenue' => (float) $product->revenue,
                ];
            });

        // Top Digital Products
        $top_digital_products = collect();
        if (config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if ($tenantId) {
                $digital_transactions = WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('type', 'debit')
                    ->where('status', 'completed')
                    ->whereDate('created_at', '>=', $top_products_start_date)
                    ->whereDate('created_at', '<=', $top_products_end_date)
                    ->where(function ($query) {
                        $query->where('description', 'like', '%Gift Card%')
                            ->orWhere('description', 'like', '%Mobile Topup%')
                            ->orWhere('description', 'like', '%gift card%')
                            ->orWhere('description', 'like', '%mobile topup%');
                    })
                    ->select('description', DB::raw('COUNT(*) as items_sold'), DB::raw('SUM(amount) as revenue'))
                    ->groupBy('description')
                    ->orderBy('items_sold', 'desc')
                    ->take(5)
                    ->get()
                    ->map(function ($item) {
                        return [
                            'id' => null,
                            'name' => $item->description,
                            'code' => '',
                            'image' => null,
                            'items_sold' => (int) $item->items_sold,
                            'revenue' => (float) $item->revenue,
                        ];
                    });
                $top_digital_products = $digital_transactions;
            }
        }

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

            if ($isLimitedAccess) {
                $digital_products_from_sales->where('sales.user_id', $user->id);
            }

            $digital_from_sales = $digital_products_from_sales
                ->groupBy('products.id', 'products.name', 'products.code', 'products.image')
                ->orderBy('items_sold', 'desc')
                ->take(5)
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'code' => $product->code,
                        'image' => $product->image,
                        'items_sold' => (int) $product->items_sold,
                        'revenue' => (float) $product->revenue,
                    ];
                });

            if ($digital_from_sales->count() > 0) {
                $top_digital_products = $digital_from_sales;
            }
        } catch (\Exception $e) {
            // If type column doesn't exist, use wallet transactions only
        }

        // Slow Moving Items (products with low sales in last 30 days)
        $slow_moving_start_date = date('Y-m-d', strtotime('-30 days'));
        $slow_moving_query = Product_Sale::join('products', 'product_sales.product_id', '=', 'products.id')
            ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
            ->select('products.id', DB::raw('SUM(product_sales.qty) as total_sold'))
            ->whereDate('product_sales.created_at', '>=', $slow_moving_start_date)
            ->where('products.is_active', true)
            ->groupBy('products.id')
            ->havingRaw('SUM(product_sales.qty) < 5');

        if ($isLimitedAccess) {
            $slow_moving_query->where('sales.user_id', $user->id);
        }

        $slow_moving_count = (clone $slow_moving_query)->count();
        $products_with_sales = (clone $slow_moving_query)->pluck('products.id');
        $products_no_sales = Product::where('is_active', true)
            ->whereNotIn('id', $products_with_sales)
            ->count();
        $slow_moving_count = $slow_moving_count + $products_no_sales;

        // Low Stock SKUs
        $low_stock_count = Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->where(function ($query) {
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

        // Open Purchase Orders
        $open_purchase_orders = Purchase::where(function ($query) {
            $query->where('status', '!=', 3)
                ->orWhere('payment_status', '!=', 2);
        })->count();

        // Pending Refunds
        $pending_refunds = Returns::count();

        // Unpaid Invoices
        $unpaid_invoices = Quotation::where('quotation_status', 2)->count();

        // Register Status
        $register_status = CashRegister::where('status', 1)->exists();
        $register_status_text = $register_status ? 'Register Open' : 'Register Closed';

        // Customer Insights
        $customer_insights_start_date = $timeframe_start_date;
        $customer_insights_end_date = $timeframe_end_date;

        $total_customers = Customer::count();
        $new_customers = Customer::whereDate('created_at', '>=', $customer_insights_start_date)
            ->whereDate('created_at', '<=', $customer_insights_end_date)
            ->count();

        $customers_with_sales = Sale::whereDate('created_at', '>=', $customer_insights_start_date)
            ->whereDate('created_at', '<=', $customer_insights_end_date);
        if ($isLimitedAccess) {
            $customers_with_sales->where('user_id', $user->id);
        }
        $customers_with_sales_ids = (clone $customers_with_sales)->distinct()->pluck('customer_id');

        $returning_customers = Customer::whereIn('id', $customers_with_sales_ids)
            ->whereDate('created_at', '<', $customer_insights_start_date)
            ->count();

        $outstanding_credit_customers = Customer::whereRaw('COALESCE(expense, 0) > COALESCE(deposit, 0)')->count();
        $outstanding_credit_amount = Customer::whereRaw('COALESCE(expense, 0) > COALESCE(deposit, 0)')
            ->selectRaw('SUM(COALESCE(expense, 0) - COALESCE(deposit, 0)) as total_credit')
            ->value('total_credit') ?? 0;

        // Top Spenders
        $top_spenders = Sale::join('customers', 'sales.customer_id', '=', 'customers.id')
            ->select('customers.id', 'customers.name', DB::raw('SUM(sales.grand_total - sales.shipping_cost) as total_spent'))
            ->whereDate('sales.created_at', '>=', $customer_insights_start_date)
            ->whereDate('sales.created_at', '<=', $customer_insights_end_date);
        if ($isLimitedAccess) {
            $top_spenders->where('sales.user_id', $user->id);
        }
        $top_spenders = $top_spenders
            ->groupBy('customers.id', 'customers.name')
            ->orderBy('total_spent', 'desc')
            ->take(5)
            ->get()
            ->map(function ($spender) {
                return [
                    'id' => $spender->id,
                    'name' => $spender->name,
                    'total_spent' => (float) $spender->total_spent,
                ];
            });

        return response()->json([
            'success' => true,
            'view_type' => 'dashboard',
            'user_name' => $user->name,
            'warehouses' => Warehouse::where('is_active', true)->get(['id', 'name'])->map(function($warehouse) {
                return [
                    'id' => $warehouse->id,
                    'name' => $warehouse->name
                ];
            })->values()->all(),
            'data' => [
                'todays_sales' => (float) $todays_sales,
                'period_sales' => (float) $mtd_sales, // default period = this month
                'mtd_sales' => (float) $mtd_sales,
                'wallet_balance' => (float) $wallet_balance,
                'expense' => (float) $expense,
                'profit' => (float) $profit,
                'stock_value' => (float) $stock_value,
                'stock_count' => (int) $stock_count,
                'out_of_stock_count' => (int) $out_of_stock_count,
            ],
            'sales_channel' => [
                'retail' => (float) $pos_sales,
                'digital_items' => (float) $digital_items_sales,
                'one_time_payments' => (float) $invoice_payments,
                'recurring_payments' => (float) $subscription_sales,
            ],
            'payment_methods' => [
                'retail' => [
                    'total' => (float) $total_payment_methods_amount,
                    'transactions' => (int) $total_payment_methods_transactions,
                    'cash' => (float) $cash_amount,
                    'cards' => (float) $cards_amount,
                    'qr' => (float) $qr_amount,
                    'credit_iou' => (float) $credit_iou_amount,
                    'wallet' => (float) $wallet_amount,
                    'others' => (float) $others_amount,
                ],
                'digital' => [
                    'total' => (float) $digital_items_sales,
                    'transactions' => (int) $digital_transactions_count,
                    'cash' => 0.0,
                    'cards' => 0.0,
                    'qr' => 0.0,
                    'credit_iou' => 0.0,
                    'wallet' => (float) $digital_items_sales,
                    'others' => 0.0,
                ],
                'combined' => [
                    'total' => (float) $combined_payment_methods_amount,
                    'transactions' => (int) ($total_payment_methods_transactions + $digital_transactions_count),
                    'cash' => (float) $combined_cash_amount,
                    'cards' => (float) $combined_cards_amount,
                    'qr' => (float) $combined_qr_amount,
                    'credit_iou' => (float) $combined_credit_iou_amount,
                    'wallet' => (float) $combined_wallet_amount,
                    'others' => (float) $combined_others_amount,
                ],
            ],
            'sales_summary' => [
                'retail' => [
                    'sales' => (float) $pos_sales_summary,
                    'transactions' => (int) $pos_transactions_count,
                    'margin' => (float) $pos_margin,
                ],
                'digital' => [
                    'sales' => (float) $digital_sales_summary,
                    'transactions' => (int) $digital_transactions_count,
                    'margin' => (float) $digital_margin,
                ],
                'combined' => [
                    'sales' => (float) $combined_sales_summary,
                    'transactions' => (int) $combined_transactions_count,
                    'margin' => (float) $combined_margin,
                ],
            ],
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
            'top_physical_products' => $top_physical_products,
            'top_digital_products' => $top_digital_products,
            'slow_moving_count' => (int) $slow_moving_count,
            'low_stock_count' => (int) $low_stock_count,
            'out_of_stock_count' => (int) $out_of_stock_count,
            'open_purchase_orders' => (int) $open_purchase_orders,
            'pending_refunds' => (int) $pending_refunds,
            'unpaid_invoices' => (int) $unpaid_invoices,
            'register_status' => [
                'is_open' => $register_status,
                'text' => $register_status_text,
            ],
            'customer_insights' => [
                'total_customers' => (int) $total_customers,
                'new_customers' => (int) $new_customers,
                'returning_customers' => (int) $returning_customers,
                'outstanding_credit_customers' => (int) $outstanding_credit_customers,
                'outstanding_credit_amount' => (float) $outstanding_credit_amount,
            ],
            'top_spenders' => $top_spenders,
            'currency' => $general_setting->currency ?? '$',
            'decimal' => $general_setting->decimal ?? 2,
            'timeframe' => $timeframe_days,
        ]);
    }

    /**
     * Calculate Average COGS (Cost of Goods Sold) - same as web controller
     */
    private function calculateAverageCOGS($product_sale_data)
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

    /**
     * Get yearly best selling products by price
     */
    public function yearlyBestSellingPrice()
    {
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();

        $yearly_best_selling_price = Product_Sale::join('products', 'products.id', '=', 'product_sales.product_id')
            ->select(DB::raw('products.name as product_name, products.code as product_code, products.image as product_images, sum(total) as total_price'))
            ->whereDate('product_sales.created_at', '>=', date("Y") . '-01-01')
            ->whereDate('product_sales.created_at', '<=', date("Y") . '-12-31')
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
            ->whereDate('product_sales.created_at', '>=', date("Y") . '-01-01')
            ->whereDate('product_sales.created_at', '<=', date("Y") . '-12-31')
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

        $start_date = date("Y") . '-' . date("m") . '-' . '01';
        $end_date = date("Y") . '-' . date("m") . '-' . date('t', mktime(0, 0, 0, date("m"), 1, date("Y")));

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
     * Dashboard filter - returns filtered metrics for mobile app
     */
    public function dashboardFilter($start_date, $end_date, $warehouse_id)
    {
        $user = Auth::user();
        $general_setting = Cache::get('general_setting') ?? GeneralSetting::latest()->first();
        $isLimitedAccess = $user->role_id > 2 && $general_setting->staff_access == 'own';
        $warehouse_id = (int) $warehouse_id;
        
        \Log::info('[API DashboardFilter] Request received', [
            'start_date' => $start_date,
            'end_date' => $end_date,
            'warehouse_id' => $warehouse_id,
            'user_id' => $user->id,
            'isLimitedAccess' => $isLimitedAccess,
        ]);

        // Calculate product cost (COGS)
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();

        $baseQuery = Sale::join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
            ->select(DB::raw('product_sales.product_id, product_sales.product_batch_id, product_sales.sale_unit_id, sum(product_sales.qty) as sold_qty, sum(product_sales.return_qty) as return_qty, sum(product_sales.total) as sold_amount'))
            ->whereDate('sales.created_at', '>=', $start_date)
            ->whereDate('sales.created_at', '<=', $end_date);

        if ($isLimitedAccess) {
            $baseQuery->where('sales.user_id', $user->id);
        }

        if ($warehouse_id > 0) {
            $baseQuery->where('sales.warehouse_id', $warehouse_id);
        }

        $product_sale_data = $baseQuery
            ->groupBy('product_sales.product_id', 'product_sales.product_batch_id', 'product_sales.sale_unit_id')
            ->get();

        config()->set('database.connections.mysql.strict', true);
        DB::reconnect();

        $product_cost = $this->calculateAverageCOGS($product_sale_data);

        // Revenue (Sales - Returns)
        $revenueQuery = Sale::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($isLimitedAccess) {
            $revenueQuery->where('user_id', $user->id);
        }
        if ($warehouse_id > 0) {
            $revenueQuery->where('warehouse_id', $warehouse_id);
        }
        $revenue = $revenueQuery->sum(DB::raw('grand_total - shipping_cost'));

        $returnQuery = Returns::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($isLimitedAccess) {
            $returnQuery->where('user_id', $user->id);
        }
        if ($warehouse_id > 0) {
            $returnQuery->where('warehouse_id', $warehouse_id);
        }
        $return = $returnQuery->sum('grand_total');
        $revenue = $revenue - $return;

        // Expenses
        $expenseQuery = Expense::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($isLimitedAccess) {
            $expenseQuery->where('user_id', $user->id);
        }
        if ($warehouse_id > 0) {
            $expenseQuery->where('warehouse_id', $warehouse_id);
        }
        $expense = $expenseQuery->sum('amount');

        // Income
        $incomeQuery = Income::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($isLimitedAccess) {
            $incomeQuery->where('user_id', $user->id);
        }
        if ($warehouse_id > 0) {
            $incomeQuery->where('warehouse_id', $warehouse_id);
        }
        $income = $incomeQuery->sum('amount');

        // Payroll (no warehouse_id on payroll table)
        $payrollQuery = Payroll::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($isLimitedAccess) {
            $payrollQuery->where('user_id', $user->id);
        }
        $payroll = $payrollQuery->sum('amount');

        // Net Profit
        $profit = $revenue + $income - $product_cost - $expense - $payroll;

        // Period sales = revenue in selected date range (for "Last 7 days", "This month", etc.)
        $period_sales = $revenue;

        // Today's Sales (sales on today's date only)
        $today_date = date('Y-m-d');
        $todaysQuery = Sale::whereDate('created_at', $today_date);
        if ($isLimitedAccess) {
            $todaysQuery->where('user_id', $user->id);
        }
        if ($warehouse_id > 0) {
            $todaysQuery->where('warehouse_id', $warehouse_id);
        }
        $todays_sales = $todaysQuery->sum(DB::raw('grand_total - shipping_cost'));

        // MTD Sales (month-to-date)
        $mtd_start_date = date("Y") . '-' . date("m") . '-' . '01';
        $mtd_end_date = date('Y-m-d');
        $mtdQuery = Sale::whereDate('created_at', '>=', $mtd_start_date)
            ->whereDate('created_at', '<=', $mtd_end_date);
        if ($isLimitedAccess) {
            $mtdQuery->where('user_id', $user->id);
        }
        if ($warehouse_id > 0) {
            $mtdQuery->where('warehouse_id', $warehouse_id);
        }
        $mtd_sales = $mtdQuery->sum(DB::raw('grand_total - shipping_cost'));

        // Wallet Balance (not filtered by date/warehouse)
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

        // Stock Value (filtered by warehouse if selected)
        if ($warehouse_id > 0) {
            $stock_value = DB::table('product_warehouse')
                ->join('products', 'product_warehouse.product_id', '=', 'products.id')
                ->where('products.is_active', true)
                ->where('product_warehouse.warehouse_id', $warehouse_id)
                ->sum(DB::raw('product_warehouse.qty * products.cost'));
        } else {
            $stock_value = DB::table('product_warehouse')
                ->join('products', 'product_warehouse.product_id', '=', 'products.id')
                ->where('products.is_active', true)
                ->sum(DB::raw('product_warehouse.qty * products.cost'));
        }

        // Stock Count (filtered by warehouse if selected)
        $stock_count_query = DB::table('product_warehouse')
            ->join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->where('products.is_active', true);
        if ($warehouse_id > 0) {
            $stock_count_query->where('product_warehouse.warehouse_id', $warehouse_id);
        }
        $stock_count = $stock_count_query->sum('product_warehouse.qty');

        // Low Stock SKUs (filtered by warehouse if selected)
        $low_stock_query = Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->where(function ($query) {
                $query->whereColumn('product_warehouse.qty', '<', 'products.alert_quantity')
                    ->orWhere('product_warehouse.qty', '<', 10);
            })
            ->where('product_warehouse.qty', '>', 0);
        if ($warehouse_id > 0) {
            $low_stock_query->where('product_warehouse.warehouse_id', $warehouse_id);
        }
        $low_stock_count = (clone $low_stock_query)->distinct('products.id')->count('products.id');

        // Out of Stock SKUs (filtered by warehouse if selected)
        $out_of_stock_query = Product_Warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->where('product_warehouse.qty', '<=', 0);
        if ($warehouse_id > 0) {
            $out_of_stock_query->where('product_warehouse.warehouse_id', $warehouse_id);
        }
        $out_of_stock_count = (clone $out_of_stock_query)->distinct('products.id')->count('products.id');

        // Sales Channel (filtered by warehouse + date range)
        $sc_retail_query = Sale::whereNotNull('cash_register_id')
            ->whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($isLimitedAccess) $sc_retail_query->where('user_id', $user->id);
        if ($warehouse_id > 0) $sc_retail_query->where('warehouse_id', $warehouse_id);
        $sc_retail = $sc_retail_query->sum(DB::raw('grand_total - shipping_cost'));

        $sc_invoice = 0;
        $sc_recurring = 0;
        try {
            if (Schema::hasColumn('sales', 'is_recurring')) {
                $sc_inv_q = Sale::whereNull('cash_register_id')->where('is_recurring', 0)
                    ->whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date);
                $sc_rec_q = Sale::whereNull('cash_register_id')->where('is_recurring', 1)
                    ->whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date);
                if ($isLimitedAccess) { $sc_inv_q->where('user_id', $user->id); $sc_rec_q->where('user_id', $user->id); }
                if ($warehouse_id > 0) { $sc_inv_q->where('warehouse_id', $warehouse_id); $sc_rec_q->where('warehouse_id', $warehouse_id); }
                $sc_invoice = $sc_inv_q->sum(DB::raw('grand_total - shipping_cost'));
                $sc_recurring = $sc_rec_q->sum(DB::raw('grand_total - shipping_cost'));
            } else {
                $sc_inv_q = Sale::whereNull('cash_register_id')
                    ->whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date);
                if ($isLimitedAccess) $sc_inv_q->where('user_id', $user->id);
                if ($warehouse_id > 0) $sc_inv_q->where('warehouse_id', $warehouse_id);
                $sc_invoice = $sc_inv_q->sum(DB::raw('grand_total - shipping_cost'));
            }
        } catch (\Exception $e) {}

        // Payment Methods (filtered by warehouse + date range)
        $pm_base = function () use ($start_date, $end_date, $isLimitedAccess, $user, $warehouse_id) {
            $q = DB::table('payments')
                ->join('sales', 'payments.sale_id', '=', 'sales.id')
                ->whereDate('payments.created_at', '>=', $start_date)
                ->whereDate('payments.created_at', '<=', $end_date)
                ->whereNotNull('payments.sale_id');
            if ($isLimitedAccess) $q->where('sales.user_id', $user->id);
            if ($warehouse_id > 0) $q->where('sales.warehouse_id', $warehouse_id);
            return $q;
        };
        $pm_cash        = $pm_base()->where('payments.paying_method', 'Cash')->sum('payments.amount');
        $pm_cards       = $pm_base()->where('payments.paying_method', 'Cards')->sum('payments.amount');
        $pm_qr          = $pm_base()->where('payments.paying_method', 'QR')->sum('payments.amount');
        $pm_credit_iou  = $pm_base()->where('payments.paying_method', 'Credit/IOU')->sum('payments.amount');
        $pm_wallet      = $pm_base()->where('payments.paying_method', 'Wallet')->sum('payments.amount');
        $pm_others      = $pm_base()->whereNotIn('payments.paying_method', ['Cash', 'Cards', 'QR', 'Credit/IOU', 'Wallet'])->sum('payments.amount');
        $pm_total       = $pm_cash + $pm_cards + $pm_qr + $pm_credit_iou + $pm_wallet + $pm_others;
        $pm_transactions = $pm_base()->count();

        // Sales Summary (filtered by warehouse + date range)
        $pos_sales_summary_query = Sale::whereNotNull('cash_register_id')
            ->whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($isLimitedAccess) $pos_sales_summary_query->where('user_id', $user->id);
        if ($warehouse_id > 0) $pos_sales_summary_query->where('warehouse_id', $warehouse_id);
        $pos_sales_summary = $pos_sales_summary_query->sum(DB::raw('grand_total - shipping_cost'));
        $pos_transactions_count = (clone $pos_sales_summary_query)->count();

        $digital_sales_summary = 0;
        $digital_transactions_count = 0;
        if (config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if ($tenantId) {
                $digital_sales_summary = \App\Models\landlord\WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('type', 'debit')
                    ->where('status', 'completed')
                    ->whereDate('created_at', '>=', $start_date)
                    ->whereDate('created_at', '<=', $end_date)
                    ->where(function ($query) {
                        $query->where('description', 'like', '%Gift Card%')
                            ->orWhere('description', 'like', '%Mobile Topup%')
                            ->orWhere('description', 'like', '%gift card%')
                            ->orWhere('description', 'like', '%mobile topup%');
                    })
                    ->sum('amount');
                $digital_transactions_count = \App\Models\landlord\WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('type', 'debit')
                    ->where('status', 'completed')
                    ->whereDate('created_at', '>=', $start_date)
                    ->whereDate('created_at', '<=', $end_date)
                    ->where(function ($query) {
                        $query->where('description', 'like', '%Gift Card%')
                            ->orWhere('description', 'like', '%Mobile Topup%')
                            ->orWhere('description', 'like', '%gift card%')
                            ->orWhere('description', 'like', '%mobile topup%');
                    })
                    ->count();
            }
        }

        $combined_sales_summary = $pos_sales_summary + $digital_sales_summary;
        $combined_transactions_count = $pos_transactions_count + $digital_transactions_count;
        $pos_margin = $pos_sales_summary * 0.05;
        $digital_margin = $digital_sales_summary * 0.05;
        $combined_margin = $combined_sales_summary * 0.05;

        // Cashflow Chart (filtered by warehouse + date range, max 31 points)
        $startTs = strtotime($start_date);
        $endTs = strtotime($end_date);
        $daysDiff = (int) (($endTs - $startTs) / 86400) + 1;
        $maxPoints = min($daysDiff, 31);
        $cashflow_chart_dates = [];
        $cashflow_chart_sales = [];
        $cashflow_chart_purchases = [];
        $cashflow_chart_expenses = [];
        $cashflow_chart_max_value = 0;

        if ($maxPoints > 0) {
            $step = $daysDiff <= 31 ? 1 : (int) ceil($daysDiff / 31);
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
                    $saleQuery->where('user_id', $user->id);
                    $purchaseQuery->where('user_id', $user->id);
                    $expenseQuery->where('user_id', $user->id);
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
        }

        if ($cashflow_chart_max_value > 0) {
            $cashflow_chart_max_value = ceil($cashflow_chart_max_value / 50000) * 50000;
            if ($cashflow_chart_max_value < 50000) $cashflow_chart_max_value = 50000;
        } else {
            $cashflow_chart_max_value = 200000;
        }

        // Profit Chart (filtered by warehouse + date range, max 31 points)
        $profit_chart_dates = [];
        $profit_chart_sales = [];
        $profit_chart_expenses = [];
        $profit_chart_profits = [];
        $profit_chart_max_abs_value = 0;

        if ($maxPoints > 0) {
            $step = $daysDiff <= 31 ? 1 : (int) ceil($daysDiff / 31);
            for ($i = 0; $i < $daysDiff && count($profit_chart_dates) < 31; $i += $step) {
                $date = date('Y-m-d', strtotime("+{$i} days", $startTs));
                $dateEnd = ($i + $step - 1) < $daysDiff
                    ? date('Y-m-d', strtotime('+' . ($i + $step - 1) . ' days', $startTs))
                    : $date;
                $profit_chart_dates[] = date('d/m', strtotime($date));

                $saleQuery = Sale::whereDate('created_at', '>=', $date)->whereDate('created_at', '<=', $dateEnd);
                $expenseQuery = Expense::whereDate('created_at', '>=', $date)->whereDate('created_at', '<=', $dateEnd);
                if ($isLimitedAccess) {
                    $saleQuery->where('user_id', $user->id);
                    $expenseQuery->where('user_id', $user->id);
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
        }

        if ($profit_chart_max_abs_value > 0) {
            $profit_chart_max_abs_value = ceil($profit_chart_max_abs_value / 25000) * 25000;
            if ($profit_chart_max_abs_value < 25000) $profit_chart_max_abs_value = 25000;
        } else {
            $profit_chart_max_abs_value = 25000;
        }

        // Top Physical Products (filtered by warehouse + date range)
        $top_physical_query = Product_Sale::join('products', 'product_sales.product_id', '=', 'products.id')
            ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
            ->select(
                'products.id',
                'products.name',
                'products.code',
                'products.image',
                DB::raw('SUM(product_sales.qty) as items_sold'),
                DB::raw('SUM(product_sales.total) as revenue')
            )
            ->whereDate('product_sales.created_at', '>=', $start_date)
            ->whereDate('product_sales.created_at', '<=', $end_date)
            ->where('products.is_active', true);
        try {
            $top_physical_query->where(function ($q) {
                $q->whereNull('products.type')
                    ->orWhere('products.type', '!=', 'digital')
                    ->orWhere('products.type', '=', 'standard');
            });
        } catch (\Exception $e) {}
        if ($isLimitedAccess) $top_physical_query->where('sales.user_id', $user->id);
        if ($warehouse_id > 0) $top_physical_query->where('sales.warehouse_id', $warehouse_id);
        $top_physical_products = $top_physical_query
            ->groupBy('products.id', 'products.name', 'products.code', 'products.image')
            ->orderBy('items_sold', 'desc')
            ->take(5)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code,
                    'image' => $product->image,
                    'items_sold' => (int) $product->items_sold,
                    'revenue' => (float) $product->revenue,
                ];
            });

        // Top Digital Products (date range only - no warehouse)
        $top_digital_products = collect();
        if (config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if ($tenantId) {
                $top_digital_products = \App\Models\landlord\WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('type', 'debit')
                    ->where('status', 'completed')
                    ->whereDate('created_at', '>=', $start_date)
                    ->whereDate('created_at', '<=', $end_date)
                    ->where(function ($query) {
                        $query->where('description', 'like', '%Gift Card%')
                            ->orWhere('description', 'like', '%Mobile Topup%')
                            ->orWhere('description', 'like', '%gift card%')
                            ->orWhere('description', 'like', '%mobile topup%');
                    })
                    ->select('description', DB::raw('COUNT(*) as items_sold'), DB::raw('SUM(amount) as revenue'))
                    ->groupBy('description')
                    ->orderBy('items_sold', 'desc')
                    ->take(5)
                    ->get()
                    ->map(function ($item) {
                        return [
                            'id' => null,
                            'name' => $item->description,
                            'code' => '',
                            'image' => null,
                            'items_sold' => (int) $item->items_sold,
                            'revenue' => (float) $item->revenue,
                        ];
                    });
            }
        }

        $responseData = [
            'success' => true,
            'data' => [
                'todays_sales' => (float) $todays_sales,
                'period_sales' => (float) $period_sales,
                'mtd_sales' => (float) $mtd_sales,
                'wallet_balance' => (float) $wallet_balance,
                'expense' => (float) $expense,
                'profit' => (float) $profit,
                'stock_value' => (float) $stock_value,
                'stock_count' => (int) $stock_count,
                'out_of_stock_count' => (int) $out_of_stock_count,
            ],
            'low_stock_count' => (int) $low_stock_count,
            'out_of_stock_count' => (int) $out_of_stock_count,
            'stock_count' => (int) $stock_count,
            'sales_channel' => [
                'retail'            => (float) $sc_retail,
                'digital_items'     => 0.0,
                'one_time_payments' => (float) $sc_invoice,
                'recurring_payments'=> (float) $sc_recurring,
            ],
            'payment_methods' => [
                'retail' => [
                    'total'        => (float) $pm_total,
                    'transactions' => (int) $pm_transactions,
                    'cash'         => (float) $pm_cash,
                    'cards'        => (float) $pm_cards,
                    'qr'           => (float) $pm_qr,
                    'credit_iou'   => (float) $pm_credit_iou,
                    'wallet'       => (float) $pm_wallet,
                    'others'       => (float) $pm_others,
                ],
                'digital' => [
                    'total' => 0.0, 'transactions' => 0,
                    'cash' => 0.0, 'cards' => 0.0, 'qr' => 0.0,
                    'credit_iou' => 0.0, 'wallet' => 0.0, 'others' => 0.0,
                ],
                'combined' => [
                    'total'        => (float) $pm_total,
                    'transactions' => (int) $pm_transactions,
                    'cash'         => (float) $pm_cash,
                    'cards'        => (float) $pm_cards,
                    'qr'           => (float) $pm_qr,
                    'credit_iou'   => (float) $pm_credit_iou,
                    'wallet'       => (float) $pm_wallet,
                    'others'       => (float) $pm_others,
                ],
            ],
            'sales_summary' => [
                'retail' => [
                    'sales' => (float) $pos_sales_summary,
                    'transactions' => (int) $pos_transactions_count,
                    'margin' => (float) $pos_margin,
                ],
                'digital' => [
                    'sales' => (float) $digital_sales_summary,
                    'transactions' => (int) $digital_transactions_count,
                    'margin' => (float) $digital_margin,
                ],
                'combined' => [
                    'sales' => (float) $combined_sales_summary,
                    'transactions' => (int) $combined_transactions_count,
                    'margin' => (float) $combined_margin,
                ],
            ],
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
            'top_physical_products' => $top_physical_products->values()->all(),
            'top_digital_products' => $top_digital_products->values()->all(),
            'start_date' => $start_date,
            'end_date' => $end_date,
            'warehouse_id' => $warehouse_id
        ];
        
        \Log::info('[API DashboardFilter] Response sent', [
            'warehouse_id' => $warehouse_id,
            'todays_sales' => $todays_sales,
            'period_sales' => $period_sales,
            'mtd_sales' => $mtd_sales,
            'expense' => $expense,
            'profit' => $profit,
            'stock_value' => $stock_value,
        ]);
        
        return response()->json($responseData);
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

