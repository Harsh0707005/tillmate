<?php

use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

// use App\Http\Controllers\DemoAutoUpdateController; // Commented out - controller missing
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\UnitController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\TaxController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\CustomerGroupController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\BillerController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\DiscountPlanController;
use App\Http\Controllers\Api\DiscountController;
use App\Http\Controllers\Api\ExpenseCategoryController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\IncomeCategoryController;
use App\Http\Controllers\Api\IncomeController;
use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\MoneyTransferController;
use App\Http\Controllers\Api\ReturnSaleController;
use App\Http\Controllers\Api\ReturnPurchaseController;
use App\Http\Controllers\Api\TransferController;
use App\Http\Controllers\Api\QuotationController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SmsTemplateController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\CategoryController as ApiCategoryController;
use App\Http\Controllers\Api\TransferController as ApiTransferController;
use App\Http\Controllers\Api\AdjustmentController as ApiAdjustmentController;
use App\Http\Controllers\Api\CouponController as ApiCouponController;
use App\Http\Controllers\Api\ReturnSaleController as ApiReturnSaleController;
use App\Http\Controllers\Api\ReturnPurchaseController as ApiReturnPurchaseController;
use App\Http\Controllers\Api\IncomeController as ApiIncomeController;
use App\Http\Controllers\Api\ExpenseController as ApiExpenseController;
use App\Http\Controllers\Api\MoneyTransferController as ApiMoneyTransferController;
use App\Http\Controllers\Api\TaxController as ApiTaxController;
use App\Http\Controllers\Api\AccountController as ApiAccountController;
use App\Http\Controllers\Api\WalletController as ApiWalletController;
use App\Http\Controllers\Api\WholesaleController as ApiWholesaleController;
use App\Http\Controllers\Api\ReportController as ApiReportController;
use App\Http\Controllers\Api\HelpCenterController as ApiHelpCenterController;
use App\Http\Controllers\Api\DepartmentController as ApiDepartmentController;
use App\Http\Controllers\DigitalItemsController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
$webhookMiddleware = ['api', \App\Http\Middleware\Cors::class];
// Public Stripe webhook (no tenancy middleware)
Route::post('/stripe/webhook', \App\Http\Controllers\StripeWebhookController::class)->middleware($webhookMiddleware);

// Tenant signup (runs on central domain - no tenancy middleware)
Route::prefix('tenant-signup')->middleware($webhookMiddleware)->group(function () {
    Route::post('/check-username', [\App\Http\Controllers\Api\TenantSignupController::class, 'checkUsername']);
    Route::post('/register', [\App\Http\Controllers\Api\TenantSignupController::class, 'register']);
});
$middleware = [
    'api',
    \App\Http\Middleware\Cors::class,
    \App\Http\Middleware\CheckSmsBalance::class,
];
if (config('database.connections.saleprosaas_landlord')) {
    $middleware[] = InitializeTenancyByDomain::class;
    $middleware[] = PreventAccessFromCentralDomains::class;
}

// Route::controller(DemoAutoUpdateController::class)->group(function () {
//     Route::get('fetch-data-general', 'fetchDataGeneral')->name('fetch-data-general');
//     Route::get('fetch-data-upgrade', 'fetchDataForAutoUpgrade')->name('data-read');
//     Route::get('fetch-data-bugs', 'fetchDataForBugs')->name('fetch-data-bugs');
// }); // Commented out - controller missing

// Public route for CORS preflight requests
Route::options('/powertranz-transaction-update-status', function () {
    return response()->json([], 200, [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'POST, OPTIONS',
        'Access-Control-Allow-Headers' => 'Content-Type, X-Requested-With, X-CSRF-TOKEN',
    ]);
});

Route::group(['middleware' => $middleware], function () {
    Route::post('/check', [LoginController::class, 'checkLicense']);
    Route::group(['middleware' => 'validate_mobile_token'], function () {
        Route::get('/get-registration-form-data', [RegisterController::class, 'getRegistrationFormData']);

        Route::post('/register', [RegisterController::class, 'register']);
        Route::post('/login', [LoginController::class, 'login']);
        Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkApi']);

        Route::controller(HomeController::class)->middleware('auth:sanctum')->group(function () {
            Route::get('/get-user', 'getUser');
            Route::get('/dashboard', 'dashboard');
        });
    });

    // Digital items purchase/send - setup token only (no Sanctum) for POS sale completion
    // App sends setup token as Bearer; these endpoints validate via query token (validate_mobile_token)
    Route::group(['middleware' => ['common', 'validate_mobile_token']], function () {
        Route::controller(\App\Http\Controllers\DigitalItemsController::class)->group(function () {
            Route::post('digital-items/purchase-gift-card', 'purchaseGiftCard');
            Route::post('digital-items/topups/send', 'sendTopup');
        });
    });

    Route::controller(HomeController::class)->middleware('auth:sanctum')->group(function () {
        Route::get('/get-user', 'getUser');
        Route::get('/business-settings', 'getBusinessSettings');
        Route::get('/invoice-pos-settings', 'getInvoicePosSettings');
        Route::get('/mail-settings', 'getMailSettings');
        Route::get('/role-permissions', 'getRolePermissions');
        Route::post('/role-permissions', 'createRole');
        Route::put('/role-permissions/{id}', 'updateRole');
        Route::delete('/role-permissions/{id}', 'deleteRole');
        Route::post('/role-permissions/set', 'setRolePermissions');
        Route::get('/role-permissions/{id}/form', 'getRolePermissionForm');
        Route::get('/dashboard', 'dashboard');
        Route::get('/yearly-best-selling-price', 'yearlyBestSellingPrice');
        Route::get('/yearly-best-selling-qty', 'yearlyBestSellingQty');
        Route::get('/monthly-best-selling-qty', 'monthlyBestSellingQty');
        Route::get('/recent-sale', 'recentSale');
        Route::get('/recent-purchase', 'recentPurchase');
        Route::get('/recent-quotation', 'recentQuotation');
        Route::get('/recent-payment', 'recentPayment');
        Route::get('switch-theme/{theme}', 'switchTheme')->name('switchTheme');
        Route::get('/dashboard-filter/{start_date}/{end_date}/{warehouse_id}', 'dashboardFilter');
        Route::get('addon-list', 'addonList');
        Route::get('my-transactions/{year}/{month}', 'myTransaction');
    });

    Route::controller(ApiHelpCenterController::class)->middleware('auth:sanctum')->prefix('help-center')->group(function () {
        Route::get('/', 'index');
        Route::get('/search', 'search');
        Route::get('/article/{articleId}', 'article');
        Route::get('/tickets', 'tickets');
        Route::get('/ticket/{ticketId}', 'showTicket');
        Route::post('/ticket', 'store');
        Route::post('/ticket/{ticketId}/reply', 'reply');
    });

    Route::group(['middleware' => ['auth:sanctum', 'common', 'validate_mobile_token']], function () {
        Route::get('/yearly-best-selling-price', [HomeController::class, 'yearlyBestSellingPrice']);
        Route::get('/yearly-best-selling-qty', [HomeController::class, 'yearlyBestSellingQty']);
        Route::get('/monthly-best-selling-qty', [HomeController::class, 'monthlyBestSellingQty']);
        Route::get('/recent-sale', [HomeController::class, 'recentSale']);
        Route::get('/recent-purchase', [HomeController::class, 'recentPurchase']);
        Route::get('/recent-quotation', [HomeController::class, 'recentQuotation']);
        Route::get('/recent-payment', [HomeController::class, 'recentPayment']);
        Route::get('switch-theme/{theme}', [HomeController::class, 'switchTheme'])->name('switchTheme');
        Route::get('/dashboard-filter/{start_date}/{end_date}/{warehouse_id}', [HomeController::class, 'dashboardFilter']);
        Route::get('addon-list', [HomeController::class, 'addonList']);
        Route::get('my-transactions/{year}/{month}', [HomeController::class, 'myTransaction']);

        Route::get('test', [BrandController::class, 'test']);
        Route::apiResource('brands', BrandController::class);
        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('units', UnitController::class);
        // Product routes - use API controller which delegates to web controller
        Route::controller(\App\Http\Controllers\Api\ProductController::class)->group(function () {
            Route::get('products/product-data', 'productData');
            Route::post('products/product-data', 'productData');
            Route::get('products/search', 'search');
            Route::get('products/search/{query}', 'search');
            Route::get('products/create-form', 'createForm');
            Route::get('products/gencode', 'generateCode');
        });
        Route::apiResource('products', ProductController::class);
        Route::apiResource('suppliers', SupplierController::class);
        Route::apiResource('currencies', CurrencyController::class);
        Route::get('get-all-units', [UnitController::class, 'getAllUnit']);
        Route::apiResource('warehouses', WarehouseController::class);
        Route::apiResource('taxes', TaxController::class);
        // Purchase routes - use API controller which delegates to web controller
        Route::controller(\App\Http\Controllers\Api\PurchaseController::class)->group(function () {
            // Support both "purchase" and "purchases" prefixes (some clients use singular)
            Route::get('purchase/create-form', 'createForm');
            Route::get('purchases/create-form', 'createForm');
            Route::get('purchases/purchase-data', 'purchaseData');
            Route::post('purchases/purchase-data', 'purchaseData');
            // Export/Import endpoints for mobile app (mirrors web purchase flows)
            Route::get('purchases/export', 'export');
            Route::post('purchases/import', 'importPurchase');
        });
        Route::apiResource('purchases', PurchaseController::class);

        // Customer routes for mobile app (data/groups must come before apiResource to avoid ID collision)
        Route::controller(CustomerController::class)->group(function () {
            Route::get('customers/customer-data', 'index');
            Route::post('customers/customer-data', 'index');
            Route::get('customers/search', 'search'); // Autocomplete for POS
            Route::get('customer-groups-list', 'getCustomerGroups');
        });
        Route::apiResource('customers', CustomerController::class);
        Route::apiResource('billers', BillerController::class);
        Route::apiResource('customergroups', CustomerGroupController::class);

        // Sale routes - use API controller which delegates to web controller
        Route::controller(\App\Http\Controllers\Api\SaleController::class)->group(function () {
            Route::get('sales/sale-data', 'saleData');
            Route::post('sales/sale-data', 'saleData');
            // POS quick action endpoints
            Route::get('sales/today-sale', 'todaySale');
            Route::get('sales/today-profit/{warehouse_id}', 'todayProfit');
            Route::get('sales/recent-sale', 'recentSale');
            Route::get('sales/recent-draft', 'recentDraft');
            Route::get('sales/print-last-receipt', 'printLastReceipt');
            Route::get('cash-register/showDetails/{warehouse_id}', 'cashRegisterDetails');
            // Export endpoint for mobile app
            Route::get('sales/export', 'export');
            // Import sale by CSV (mobile app) — mirrors web `sale.import` flow, returns JSON
            Route::post('sales/import', 'importSale');
            // Email receipt (mobile POS) — same handler as web `sales/sendmail`
            Route::post('sales/sendmail', 'sendMail');
        });
        Route::apiResource('sales', SaleController::class);
        Route::get('generate-code', [ProductController::class, 'generateCode']);
        Route::get('pos-setting', [SettingController::class, 'posSetting']);
        Route::post('pos-setting', [SettingController::class, 'posSettingStore'])->name('setting.posStore');
        Route::post('general-setting', [SettingController::class, 'generalSettingStore'])->name('setting.generalStore');

        // Powertranz QR Payment routes (for mobile app)
        Route::controller(\App\Http\Controllers\Api\PowertranzController::class)->group(function () {
            Route::post('powertranz/create-transaction', 'createTransaction');
            Route::get('powertranz/transaction-status/{order_id}', 'getStatus');
        });

        // Digital Items routes
        Route::controller(\App\Http\Controllers\Api\DigitalItemsController::class)->group(function () {
            Route::get('digital-items/gift-cards', 'getGiftCards');
            Route::get('digital-items/topup-products', 'getTopupProducts');
            Route::get('digital-items/countries', 'getCountries');
            // purchase-gift-card and purchase-topup moved to setup-token-only group (no Sanctum)
        });
        Route::apiResource('discount-plans', DiscountPlanController::class);
        Route::apiResource('discounts', DiscountController::class);
        Route::get('discounts/product-search/{code}', [DiscountController::class, 'productSearch']);
        Route::apiResource('expensecategories', ExpenseCategoryController::class);
        Route::apiResource('expenses', ExpenseController::class);
        Route::apiResource('incomecategories', IncomeCategoryController::class);
        Route::apiResource('incomes', IncomeController::class);

        Route::controller(ExpenseCategoryController::class)->group(function () {
            Route::get('expensecategories/gencode', 'generateCode');
            Route::post('expensecategories/import', 'import')->name('expense_category.import');
            Route::post('expensecategories/deletebyselection', 'deleteBySelection');
            Route::get('expensecategories/all', 'expenseCategoriesAll')->name('expense_category.all');
            ;
        });

        Route::controller(ExpenseController::class)->group(function () {
            Route::post('expenses/expense-data', 'expenseData')->name('expenses.data');
            Route::post('expenses/deletebyselection', 'deleteBySelection');
        });

        // IncomeCategory & Income Start
        Route::controller(IncomeCategoryController::class)->group(function () {
            Route::get('incomecategories/gencode', 'generateCode');
            Route::post('incomecategories/import', 'import')->name('income_category.import');
            Route::post('incomecategories/deletebyselection', 'deleteBySelection');
            Route::get('incomecategories/all', 'incomeCategoriesAll')->name('income_category.all');
            ;
        });

        Route::controller(IncomeController::class)->group(function () {
            Route::post('incomes/income-data', 'incomeData')->name('incomes.data');
            Route::post('incomes/deletebyselection', 'deleteBySelection');
        });

        // IncomeCategory & Income End

        // Settings Start
        Route::controller(SettingController::class)->group(function () {
            Route::prefix('setting')->group(function () {
                Route::post('hrm-setting', 'hrmSettingStore')->name('setting.hrmStore');

            });
            Route::post('mail-settings', 'mailSettingStore')->name('setting.mailStore');
            Route::post('payment-gateways', 'gatewayUpdate')->name('setting.gateway.update');
            Route::get('backup', 'backup')->name('setting.backup');
        });

        // Notifications
        Route::controller(NotificationController::class)->group(function () {
            Route::prefix('notifications')->group(function () {
                Route::get('/', 'index')->name('notifications.index');
                Route::post('store', 'store')->name('notifications.store');
                Route::get('mark-as-read', 'markAsRead');
            });
        });

        Route::controller(AccountController::class)->group(function () {
            Route::get('make-default/{id}', 'makeDefault');
            Route::get('balancesheet', 'balanceSheet')->name('accounts.balancesheet');
            Route::post('account-statement', 'accountStatement')->name('accounts.statement');
            Route::get('accounts/all', 'accountsAll')->name('account.all');
        });
        Route::apiResource('accounts', AccountController::class);

        Route::apiResource('money-transfers', MoneyTransferController::class);

        // Return Sale & Purchase
        Route::controller(ReturnSaleController::class)->group(function () {
            Route::prefix('return-sale')->group(function () {
                Route::post('return-data', 'returnData');
                Route::post('resolve-reference', 'resolveReference');
                Route::get('getcustomergroup/{id}', 'getCustomerGroup')->name('return-sale.getcustomergroup');
                Route::post('sendmail', 'sendMail')->name('return-sale.sendmail');
                Route::get('getproduct/{id}', 'getProduct')->name('return-sale.getproduct');
                Route::get('lims_product_search', 'limsProductSearch')->name('product_return-sale.search');
                Route::get('product_return/{id}', 'productReturnData');
                Route::post('deletebyselection', 'deleteBySelection');
            });
        });
        Route::apiResource('return-sale', ReturnSaleController::class);


        Route::controller(ReturnPurchaseController::class)->group(function () {
            Route::prefix('return-purchase')->group(function () {
                Route::post('return-data', 'returnData');
                Route::get('getcustomergroup/{id}', 'getCustomerGroup')->name('return-purchase.getcustomergroup');
                Route::post('sendmail', 'sendMail')->name('return-purchase.sendmail');
                Route::get('getproduct/{id}', 'getProduct')->name('return-purchase.getproduct');
                Route::get('lims_product_search', 'limsProductSearch')->name('product_return-purchase.search');
                Route::get('product_return/{id}', 'productReturnData');
                Route::post('deletebyselection', 'deleteBySelection');
            });
        });
        Route::apiResource('return-purchase', ReturnPurchaseController::class);
        Route::apiResource('transfers', TransferController::class);

        Route::controller(QuotationController::class)->group(function () {
            Route::prefix('quotations')->group(function () {
                Route::post('quotation-data', 'quotationData')->name('quotations.data');
                Route::get('product_quotation/{id}', 'productQuotationData');
                Route::get('lims_product_search', 'limsProductSearch')->name('product_quotation.search');
                Route::get('getcustomergroup/{id}', 'getCustomerGroup')->name('quotation.getcustomergroup');
                Route::get('getproduct/{id}', 'getProduct')->name('quotation.getproduct');
                Route::get('{id}/create_sale', 'createSale')->name('quotation.create_sale');
                Route::get('{id}/create_purchase', 'createPurchase')->name('quotation.create_purchase');
                Route::post('sendmail', 'sendMail')->name('quotation.sendmail');
                Route::post('deletebyselection', 'deleteBySelection');
            });
        });

        Route::resource('quotations', QuotationController::class);

        //Sms Template
        Route::resource('smstemplates', SmsTemplateController::class);

        Route::controller(ReportController::class)->group(function () {
            Route::prefix('report')->group(function () {
                Route::get('product-quantity-alert', 'productQuantityAlert')->name('report.qtyAlert');
                Route::get('daily-sale-objective', 'dailySaleObjective')->name('report.dailySaleObjective');
                Route::post('daily-sale-objective-data', 'dailySaleObjectiveData');
                Route::get('product-expiry', 'productExpiry')->name('report.productExpiry');
                Route::get('warehouse_stock', 'warehouseStock')->name('report.warehouseStock');
                Route::post('daily-sale/{year}/{month}', 'dailySale');
                Route::post('daily_sale/{year}/{month}', 'dailySaleByWarehouse')->name('report.dailySaleByWarehouse');
                Route::post('monthly-sale/{year}', 'monthlySale');
                Route::post('monthly_sale/{year}', 'monthlySaleByWarehouse')->name('report.monthlySaleByWarehouse');
                Route::post('daily-purchase/{year}/{month}', 'dailyPurchase');
                Route::post('daily_purchase/{year}/{month}', 'dailyPurchaseByWarehouse')->name('report.dailyPurchaseByWarehouse');
                Route::post('monthly-purchase/{year}', 'monthlyPurchase');
                Route::post('monthly_purchase/{year}', 'monthlyPurchaseByWarehouse')->name('report.monthlyPurchaseByWarehouse');
                Route::get('purchase-reports', 'purchaseReports')->name('report.purchaseReports');
                Route::post('daily_purchase_data', 'dailyPurchaseData');
                Route::post('monthly_purchase_data', 'monthlyPurchaseData');
                Route::get('best-seller', 'bestSeller');
                Route::post('best-seller', 'bestSellerByWarehouse')->name('report.bestSellerByWarehouse');
                Route::post('profit-loss', 'profitLoss')->name('report.profitLoss');
                Route::post('product-report', 'productReportData')->name('report.product');
                Route::post('product_report_data', 'productReportData');
                Route::post('purchase', 'purchaseReportData')->name('report.purchase');
                Route::post('purchase_report_data', 'purchaseReportData');
                Route::post('sale-report', 'saleReportData')->name('report.sale');
                Route::post('sale_report_data', 'saleReportData');
                Route::post('challan-report', 'challanReport')->name('report.challan');
                Route::post('sale-report-chart', 'saleReportChart')->name('report.saleChart');
                Route::get('sales-reports', 'salesReports')->name('report.salesReports');
                Route::post('daily_sale_data', 'dailySaleData');
                Route::post('monthly_sale_data', 'monthlySaleData');
                Route::post('payment-report-by-date', 'paymentReportByDate')->name('report.paymentByDate');
                Route::post('warehouse_report', 'warehouseReport')->name('report.warehouse');
                Route::post('warehouse-sale-data', 'warehouseSaleData');
                Route::post('warehouse-purchase-data', 'warehousePurchaseData');
                Route::post('warehouse-expense-data', 'warehouseExpenseData');
                Route::post('warehouse-quotation-data', 'warehouseQuotationData');
                Route::post('warehouse-return-data', 'warehouseReturnData');
                Route::post('user-report', 'userSalePurchaseQuotationTransferPaymentExpensePayrollData')->name('report.user');
                Route::post('user-sale-data', 'userSaleData');
                Route::post('user-purchase-data', 'userPurchaseData');
                Route::post('user-expense-data', 'userExpenseData');
                Route::post('user-quotation-data', 'userQuotationData');
                Route::post('user-payment-data', 'userPaymentData');
                Route::post('user-transfer-data', 'userTransferData');
                Route::post('user-payroll-data', 'userPayrollData');
                Route::post('biller-report', 'billerSaleQuotationPaymentData')->name('report.biller');
                Route::post('biller-sale-data', 'billerSaleData');
                Route::post('biller-quotation-data', 'billerQuotationData');
                Route::post('biller-payment-data', 'billerPaymentData');
                Route::post('customer-report', 'CustomerSalePaymentQuotationReturnData')->name('report.customer');
                Route::post('customer-sale-data', 'customerSaleData');
                Route::post('customer-payment-data', 'customerPaymentData');
                Route::post('customer-quotation-data', 'customerQuotationData');
                Route::post('customer-return-data', 'customerReturnData');
                Route::post('customer-group', 'CustomerGroupSalePaymentQuotationReturnData')->name('report.customer_group');
                Route::post('customer-group-sale-data', 'customerGroupSaleData');
                Route::post('customer-group-payment-data', 'customerGroupPaymentData');
                Route::post('customer-group-quotation-data', 'customerGroupQuotationData');
                Route::post('customer-group-return-data', 'customerGroupReturnData');
                Route::post('supplier', 'supplierPurchasePaymentReturnQuotationData')->name('report.supplier');
                Route::post('supplier-purchase-data', 'supplierPurchaseData');
                Route::post('supplier-payment-data', 'supplierPaymentData');
                Route::post('supplier-return-data', 'supplierReturnData');
                Route::post('supplier-quotation-data', 'supplierQuotationData');
                Route::post('customer-due-report', 'customerDueReportByDate')->name('report.customerDueByDate');
                Route::post('customer-due-report-data', 'customerDueReportData');
                Route::post('supplier-due-report', 'supplierDueReportByDate')->name('report.supplierDueByDate');
                Route::post('supplier-due-report-data', 'supplierDueReportByDate');
            });
        });

        Route::controller(UserController::class)->group(function () {
            Route::get('user/profile/{id}', 'profile')->name('user.profile');
            Route::put('user/update-profile/{id}', 'profileUpdate')->name('user.profileUpdate');
            Route::put('user/changepass/{id}', 'changePassword')->name('user.password');
            Route::get('user/genpass', 'generatePassword');
            Route::post('user/deletebyselection', 'deleteBySelection');
            Route::get('user/notification', 'notificationUsers')->name('user.notification');
            Route::get('user/all', 'allUsers')->name('user.all');
        });
        Route::resource('users', UserController::class);

        // Employee routes for mobile app
        Route::controller(EmployeeController::class)->group(function () {
            Route::get('employees/employee-data', 'employeeData');
            Route::post('employees/employee-data', 'employeeData');
            Route::get('employees/get-all', 'getEmployees');
            Route::get('employees/departments', 'getDepartments');
            Route::get('employees/roles', 'getRoles');
            Route::get('employees/warehouses', 'getWarehouses');
            Route::get('employees/billers', 'getBillers');
            Route::get('employees/{id}/edit', 'edit');
            Route::put('employees/{id}', 'update');
            Route::delete('employees/{id}', 'destroy');
            Route::get('employees/{id}', 'show');

            // Singular routes for compatibility
            Route::get('employee/{id}/edit', 'edit');
            Route::put('employee/{id}', 'update');
            Route::delete('employee/{id}', 'destroy');
            Route::get('employee/{id}', 'show');
        });
        Route::post('employees', [\App\Http\Controllers\EmployeeController::class, 'store']);

        // Department routes for mobile app (CRUD)
        Route::controller(ApiDepartmentController::class)->group(function () {
            Route::get('departments', 'index');
            Route::post('departments', 'store');
            Route::put('departments/{id}', 'update');
            Route::delete('departments/{id}', 'destroy');
        });

        // Payroll routes for mobile app
        Route::controller(PayrollController::class)->group(function () {
            Route::get('payroll/payroll-data', 'payrollData');
            Route::post('payroll/payroll-data', 'payrollData');
            Route::get('payroll/{id}', 'show');
            Route::delete('payroll/{id}', 'destroy');
        });
        Route::post('payrolls', [\App\Http\Controllers\Api\PayrollController::class, 'store']);



        // Supplier routes for mobile app
        Route::controller(SupplierController::class)->group(function () {
            Route::get('suppliers/supplier-data', 'index');
            Route::post('suppliers/supplier-data', 'index');
            Route::get('suppliers/{id}', 'show');
        });

        // Category routes for mobile app
        Route::controller(ApiCategoryController::class)->group(function () {
            Route::get('categories/category-data', 'categoryData');
            Route::post('categories/category-data', 'categoryData');
            Route::get('categories/{id}', 'show');
        });

        // Transfer routes for mobile app
        Route::controller(ApiTransferController::class)->group(function () {
            Route::get('transfers/transfer-data', 'transferData');
            Route::post('transfers/transfer-data', 'transferData');
            Route::get('transfers/{id}', 'show');
            Route::post('transfers', 'store');
        });

        // Adjustment routes for mobile app
        Route::controller(ApiAdjustmentController::class)->group(function () {
            Route::get('adjustments/adjustment-data', 'adjustmentData');
            Route::post('adjustments/adjustment-data', 'adjustmentData');
            Route::get('adjustments/{id}', 'show');
            Route::post('adjustments', 'store');
            Route::delete('adjustments/{id}', 'destroy');
        });

        // Coupon routes for mobile app
        Route::controller(ApiCouponController::class)->group(function () {
            Route::get('coupons/coupon-data', 'couponData');
            Route::post('coupons/coupon-data', 'couponData');
            Route::get('coupons/generate-code', 'generateCode');
            Route::post('coupons', 'store');
            Route::get('coupons/{id}', 'show');
            Route::put('coupons/{id}', 'update');
            Route::delete('coupons/{id}', 'destroy');
        });

        // Return Sale routes for mobile app
        Route::controller(ApiReturnSaleController::class)->group(function () {
            Route::get('return-sales/return-sale-data', 'returnSaleData');
            Route::post('return-sales/return-sale-data', 'returnSaleData');
            Route::get('return-sales/{id}', 'show');
        });

        // Return Purchase routes for mobile app
        Route::controller(ApiReturnPurchaseController::class)->group(function () {
            Route::get('return-purchases/return-purchase-data', 'returnPurchaseData');
            Route::post('return-purchases/return-purchase-data', 'returnPurchaseData');
            Route::post('return-purchases', 'store');
            Route::get('return-purchases/{id}', 'show');
        });

        // Income routes for mobile app
        Route::controller(ApiIncomeController::class)->group(function () {
            Route::get('incomes/income-data', 'incomeData');
            Route::post('incomes/income-data', 'incomeData');
            Route::get('incomes/export', 'export');
            Route::post('incomes', 'store');
            Route::get('incomes/{id}', 'show');
            Route::delete('incomes/{id}', 'destroy');
        });

        Route::controller(\App\Http\Controllers\Api\IncomeCategoryController::class)->group(function () {
            Route::get('income-categories', 'index');
            Route::post('income-categories', 'store');
        });

        // Expense routes for mobile app
        Route::controller(ApiExpenseController::class)->group(function () {
            Route::get('expenses/expense-data', 'expenseData');
            Route::post('expenses/expense-data', 'expenseData');
            Route::get('expenses/export', 'export');
            Route::post('expenses', 'store');
            Route::get('expenses/{id}', 'show');
            Route::put('expenses/{id}', 'update');
            Route::delete('expenses/{id}', 'destroy');
        });

        Route::controller(\App\Http\Controllers\Api\ExpenseCategoryController::class)->group(function () {
            Route::get('expense-categories', 'index');
            Route::post('expense-categories', 'store');
            Route::get('expense-categories/{id}', 'show');
            Route::put('expense-categories/{id}', 'update');
            Route::delete('expense-categories/{id}', 'destroy');
        });

        // Money Transfer routes for mobile app
        Route::controller(ApiMoneyTransferController::class)->group(function () {
            Route::get('money-transfers/money-transfer-data', 'moneyTransferData');
            Route::post('money-transfers/money-transfer-data', 'moneyTransferData');
            Route::post('money-transfers', 'store');
            Route::get('money-transfers/{id}', 'show');
            Route::delete('money-transfers/{id}', 'destroy');
        });

        // Tax routes for mobile app
        Route::controller(ApiTaxController::class)->group(function () {
            Route::get('taxes/tax-data', 'taxData');
            Route::post('taxes/tax-data', 'taxData');
            Route::post('taxes', 'store');
            Route::get('taxes/{id}', 'show');
            Route::put('taxes/{id}', 'update');
            Route::delete('taxes/{id}', 'destroy');
        });

        // Account routes for mobile app (Chart of Accounts)
        Route::controller(ApiAccountController::class)->group(function () {
            Route::get('accounts/account-data', 'accountData');
            Route::post('accounts/account-data', 'accountData');
            Route::get('accounts-list', 'getAccounts');
            Route::get('accounts/{id}', 'show');
            Route::delete('accounts/{id}', 'destroy');
        });

        // Wallet routes for mobile app
        Route::controller(ApiWalletController::class)->group(function () {
            Route::get('wallet/overview', 'walletOverview');
            Route::post('wallet/overview', 'walletOverview');
            Route::get('wallet/wallet-transaction-data', 'walletTransactionData');
            Route::post('wallet/wallet-transaction-data', 'walletTransactionData');
            Route::get('wallet/transactions/{id}', 'show');
            Route::get('wallet/config', 'getConfig');
            Route::post('wallet/create-payment-intent', 'createPaymentIntent');
        });

        // Wholesale routes for mobile app
        Route::controller(ApiWholesaleController::class)->group(function () {
            Route::get('wholesale/wholesale-data', 'wholesaleData');
            Route::post('wholesale/wholesale-data', 'wholesaleData');
            Route::get('wholesale/products', 'getProducts');
            Route::post('wholesale/checkout', 'checkout');
        });


        // Digital Items routes for mobile app
        Route::controller(DigitalItemsController::class)->group(function () {
            Route::get('digital-items/gift-cards', 'getGiftCards');
            Route::post('digital-items/gift-cards', 'getGiftCards');
        });

        // Report routes for mobile app
        Route::controller(ApiReportController::class)->group(function () {
            Route::get('reports/summary', 'summaryReport');
            Route::post('reports/summary', 'summaryReport');
            Route::get('report/daily_sale_data', 'dailySaleData');
            Route::post('report/daily_sale_data', 'dailySaleData');
            Route::get('report/monthly_sale_data', 'monthlySaleData');
            Route::post('report/monthly_sale_data', 'monthlySaleData');
            Route::get('report/daily_purchase_data', 'dailyPurchaseData');
            Route::post('report/daily_purchase_data', 'dailyPurchaseData');
            Route::get('report/monthly_purchase_data', 'monthlyPurchaseData');
            Route::post('report/monthly_purchase_data', 'monthlyPurchaseData');
            Route::post('report/payment_report_data', 'paymentReportData');
            Route::get('report/get_warehouses', 'getWarehouses');
            Route::post('report/product_report_data', 'productReportData');
        });

        Route::controller(DigitalItemsController::class)->group(function () {
            Route::get('digital-items/wallet-balance', 'getWalletBalance');
            Route::get('digital-items/topups', 'getTopupProducts');
            Route::get('digital-items/topups/skus', 'getTopupSkus');
            // purchase-gift-card and topups/send moved to setup-token-only group (no Sanctum)
            // Customer-related routes for mobile app
            Route::get('digital-items/customers/search', 'searchCustomers');
            Route::get('digital-items/customer-groups', 'getCustomerGroups');
            Route::post('digital-items/customers/create', 'createCustomer');
            Route::post('digital-items/customers', 'createCustomer'); // Alias for compatibility
        });
    });
});