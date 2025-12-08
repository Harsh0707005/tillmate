<style>
    /* Clean, modern sidebar */
    #side-main-menu {
        background: #f7f7fb;
        min-height: 100vh;
        padding: 1rem 0.75rem 1.5rem;
        margin: 0;
        border-right: none;
        font-family: "Public Sans", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    #side-main-menu > li {
        list-style: none;
        margin-bottom: 0.25rem;
    }

    /* Section labels like CORE MODULES / INSIGHTS / SYSTEM */
    #side-main-menu .menu-section-title {
        padding: 1rem 0.75rem 0.35rem;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        color: #99a1af;
    }

    #side-main-menu > li > a {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        height: 40px;
        padding: 8px;
        border-radius: 8px;
        color: #707070;
        font-weight: 500;
        font-size: 0.875rem;
        letter-spacing: 0.01em;
        text-decoration: none;
        border: 1px solid transparent;
        transition: background 0.16s ease, color 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    }

    #side-main-menu > li > a i {
        font-size: 1rem;
        margin-right: 0.25rem;
        color: #707070;
        transition: color 0.16s ease;
    }

    #side-main-menu > li > a span {
        flex: 1;
    }

    /* Active / current tab + hover state */
    #side-main-menu > li.active > a,
    #side-main-menu > li > a:hover,
    #side-main-menu > li > a:focus {
        background: #ffffff;
        color: #000000;
        border-color: #efefef;
        box-shadow: 0 1px 1.5px rgba(44, 54, 53, 0.03);
    }

    #side-main-menu > li.active > a i,
    #side-main-menu > li > a:hover i,
    #side-main-menu > li > a:focus i {
        color: #111827;
    }

    /* Collapse chevron */
    #side-main-menu li > a[data-toggle="collapse"]::after {
        content: '›';
        margin-left: auto;
        font-size: 0.7rem;
        color: #9ca3af;
        transform-origin: center;
        transition: transform 0.16s ease, color 0.16s ease;
    }

    #side-main-menu li > a[aria-expanded="true"][data-toggle="collapse"]::after {
        transform: rotate(90deg);
        color: #2563eb;
    }

    /* Submenus */
    #side-main-menu ul.collapse,
    #side-main-menu ul.collapsing {
        padding: 0.15rem 0 0.4rem 2.1rem;
        margin: 0.15rem 0 0.25rem;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    #side-main-menu ul.collapse li a,
    #side-main-menu ul.collapsing li a {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        height: 32px;
        padding: 0 0.25rem;
        font-size: 0.85rem;
        color: #6a7282;
        border-radius: 6px;
        transition: color 0.16s ease, background 0.16s ease;
    }

    #side-main-menu ul.collapse li a:hover,
    #side-main-menu ul.collapse li.active > a {
        color: #111827;
        background: transparent;
        text-decoration: none;
    }

    @media (max-width: 991.98px) {
        #side-main-menu {
            min-height: auto;
            padding: 0.75rem 0.5rem 1rem;
            border-right: 0;
        }

        #side-main-menu > li > a {
            padding: 0.65rem 0.7rem;
            font-size: 0.9rem;
        }
    }
</style>
<script>
(function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="UCJTVHo1gFnUkiLeIEGT4";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();
</script>
        <?php
            $currentRoute = request()->route() ? request()->route()->getName() : null;
            $currentUrl = request()->url();
            $currentPath = request()->path();
            
            // Helper function to check if URL path matches
            $isPathActive = function($path) use ($currentPath) {
                return strpos($currentPath, $path) === 0 || $currentPath === $path;
            };
            
            // Helper function to check if route matches
            $isActive = function($routeName) use ($currentRoute) {
                if (!$currentRoute) return false;
                return $currentRoute === $routeName;
            };
            
            // Helper function to check if any child route is active
            $hasActiveChild = function($routes) use ($currentRoute, $currentPath, $isPathActive) {
                if (!$currentRoute) return false;
                foreach ($routes as $route) {
                    if (is_array($route)) {
                        // If it's an array, check both route name and path
                        if (isset($route['name']) && $currentRoute === $route['name']) return true;
                        if (isset($route['path']) && $isPathActive($route['path'])) return true;
                    } else {
                        if ($currentRoute === $route) return true;
                    }
                }
                return false;
            };
            
            // Check if submenus should be expanded
            $digitalWalletActive = $hasActiveChild(['wallet.index', 'wallet.transactions']);
            $staffHrActive = $hasActiveChild(['employees.index', 'departments.index', 'payroll.index']);
            $businessContactsActive = $hasActiveChild(['customer.index', 'customer.create', 'supplier.index', 'supplier.create']);
            $productsMenuActive = $hasActiveChild(['products.index', 'category.index', 'products.create', 'product.printBarcode']);
            $inventoryActive = $hasActiveChild(['transfers.index', 'transfers.create', ['path' => 'transfers/transfer_by_csv'], 'qty_adjustment.index', 'qty_adjustment.create', ['path' => 'report/qtyAlert']]);
            $salesActive = $hasActiveChild(['sales.index', 'sale.pos', 'sales.create', ['path' => 'sales/sale_by_csv'], 'coupons.index', 'return-sale.index']);
            $purchasesMenuActive = $hasActiveChild(['purchases.index', 'return-purchase.index', 'purchases.create', ['path' => 'purchases/purchase_by_csv']]);
            $transactionsActive = $hasActiveChild(['income_categories.index', 'incomes.index', 'expense_categories.index', 'expenses.index']);
            $financeActive = $hasActiveChild(['money-transfers.index', 'tax.index', 'accounts.balancesheet', 'accounts.index']);
            // Reports can be accessed via various paths, check if we're in report section
            $reportActive = $isPathActive('report') || $hasActiveChild(['profit-loss', 'best-seller', 'warehouse-report', 'warehouse-stock-report', 'product-report', 'daily-sale', 'monthly-sale', 'daily-purchase', 'monthly-purchase', 'purchase-report', 'sale-report', 'sale-report-chart', 'payment-report', 'product-expiry-report', 'product-qty-alert', 'dso-report', 'customer-report', 'supplier-report', 'user-report', 'biller-report']);
            // Settings can be accessed via various paths, check if we're in setting section
            $settingActive = $isPathActive('setting') || $isPathActive('general_setting') || $isPathActive('pos_setting') || $isPathActive('email_setting') || $isPathActive('sms_setting') || $isPathActive('payment_gateway_setting') || $isPathActive('backup') || $isPathActive('account_setting') || $isPathActive('business_setting') || $hasActiveChild(['general_setting.index', 'pos_setting.index', 'email_setting.index', 'sms_setting.index', 'payment_gateway_setting.index', 'backup.index', 'currency.index', 'tax.index', 'unit.index', 'brand.index', 'warehouse.index', 'customer_group.index', 'discount-plans.index', 'role.index', 'user.profile', 'setting.account', 'setting.business']);
        ?>
        <ul id="side-main-menu" class="side-menu list-unstyled d-print-none">
            <li class="{{ request()->is('dashboard') ? 'active' : '' }}"><a href="{{url('/dashboard')}}"> <i class="dripicons-meter"></i><span>Dashboard</span></a></li>
            <li class="{{ $isActive('wholesale.index') ? 'active' : '' }}"><a href="{{ route('wholesale.index') }}"> <i class="dripicons-store"></i><span>Wholesale</span></a></li>
            <li class="{{ $isActive('digital-items.index') ? 'active' : '' }}"><a href="{{ route('digital-items.index') }}"> <i class="dripicons-cart"></i><span>Digital Items</span></a></li>
            <li class="{{ $staffHrActive ? 'active' : '' }}"><a href="#staff-hr" aria-expanded="{{ $staffHrActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-user-group"></i><span>Staff & HR</span></a>
            <ul id="staff-hr" class="collapse {{ $staffHrActive ? 'show' : '' }} list-unstyled ">
                <li id="employee-menu" class="{{ $isActive('employees.index') ? 'active' : '' }}"><a href="{{route('employees.index')}}">Employees</a></li>
                <li id="dept-menu" class="{{ $isActive('departments.index') ? 'active' : '' }}"><a href="{{route('departments.index')}}">Departments</a></li>
                <li id="payroll-menu" class="{{ $isActive('payroll.index') ? 'active' : '' }}"><a href="{{route('payroll.index')}}">Payroll</a></li>
            </ul>
            </li>
            <?php
                $customer_index_permission_active = $role_has_permissions_list->where('name', 'customers-index')->first();
                $supplier_index_permission_active = $role_has_permissions_list->where('name', 'suppliers-index')->first();
            ?>
            @if($customer_index_permission_active || $supplier_index_permission_active)
            <li class="{{ $businessContactsActive ? 'active' : '' }}"><a href="#business-contacts" aria-expanded="{{ $businessContactsActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-briefcase"></i><span>Business Contacts</span></a>
            <ul id="business-contacts" class="collapse {{ $businessContactsActive ? 'show' : '' }} list-unstyled ">
                @if($customer_index_permission_active)
                <li id="customer-list-menu" class="{{ $isActive('customer.index') ? 'active' : '' }}"><a href="{{route('customer.index')}}">Customers</a></li>
                @endif
                @if($supplier_index_permission_active)
                <li id="supplier-list-menu" class="{{ $isActive('supplier.index') ? 'active' : '' }}"><a href="{{route('supplier.index')}}">Suppliers</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
                $index_permission_active = $role_has_permissions_list->where('name', 'products-index')->first();
                $category_permission_active = $role_has_permissions_list->where('name', 'category')->first();
            ?>
            @if($category_permission_active || $index_permission_active)
            <li class="{{ $productsMenuActive ? 'active' : '' }}"><a href="#products-menu" aria-expanded="{{ $productsMenuActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-list"></i><span>Products</span></a>
            <ul id="products-menu" class="collapse {{ $productsMenuActive ? 'show' : '' }} list-unstyled ">
                @if($index_permission_active)
                <li id="product-list-menu" class="{{ $isActive('products.index') ? 'active' : '' }}"><a href="{{route('products.index')}}">Product List</a></li>
                @endif
                @if($category_permission_active)
                <li id="category-menu" class="{{ $isActive('category.index') ? 'active' : '' }}"><a href="{{route('category.index')}}">Product Categories</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
                $transfer_index_permission_active = $role_has_permissions_list->where('name', 'transfers-index')->first();
                $adjustment_active = $role_has_permissions_list->where('name', 'adjustment')->first();
                $product_qty_alert_active = $role_has_permissions_list->where('name', 'product-qty-alert')->first();
            ?>
            @if($transfer_index_permission_active || $adjustment_active || $product_qty_alert_active)
            <li class="{{ $inventoryActive ? 'active' : '' }}"><a href="#inventory-menu" aria-expanded="{{ $inventoryActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-archive"></i><span>Inventory</span></a>
            <ul id="inventory-menu" class="collapse {{ $inventoryActive ? 'show' : '' }} list-unstyled ">
                @if($transfer_index_permission_active)
                <li id="transfer-list-menu" class="{{ $isActive('transfers.index') ? 'active' : '' }}"><a href="{{route('transfers.index')}}">Stock Transfer</a></li>
                @endif
                @if($adjustment_active)
                <li id="adjustment-list-menu" class="{{ $isActive('qty_adjustment.index') ? 'active' : '' }}"><a href="{{route('qty_adjustment.index')}}">Stock Adjustment</a></li>
                @endif
                @if($product_qty_alert_active)
                <li id="qtyAlert-menu" class="{{ $isPathActive('report/qtyAlert') ? 'active' : '' }}"><a href="{{route('report.qtyAlert')}}">Inventory Alerts</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
                $sale_index_permission_active = $role_has_permissions_list->where('name', 'sales-index')->first();
                $coupon_permission_active = $role_has_permissions_list->where('name', 'coupon')->first();
                $sale_return_index_permission_active = $role_has_permissions_list->where('name', 'returns-index')->first();
            ?>
            @if($sale_index_permission_active || $coupon_permission_active || $sale_return_index_permission_active)
            <li class="{{ $salesActive ? 'active' : '' }}"><a href="#sales-menu" aria-expanded="{{ $salesActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-cart"></i><span>Sales</span></a>
            <ul id="sales-menu" class="collapse {{ $salesActive ? 'show' : '' }} list-unstyled ">
                @if($sale_index_permission_active)
                <li id="sale-list-menu" class="{{ $isActive('sales.index') ? 'active' : '' }}"><a href="{{route('sales.index')}}">Sales List</a></li>
                @endif
                @if($coupon_permission_active)
                <li id="coupon-menu" class="{{ $isActive('coupons.index') ? 'active' : '' }}"><a href="{{route('coupons.index')}}">Coupons</a></li>
                @endif
                @if($sale_return_index_permission_active)
                <li id="sale-return-menu" class="{{ $isActive('return-sale.index') ? 'active' : '' }}"><a href="{{route('return-sale.index')}}">Sales Refunds</a></li>
                @endif
            </ul>
            </li>
            @endif
            <li class="{{ $digitalWalletActive ? 'active' : '' }}"><a href="#digital-wallet" aria-expanded="{{ $digitalWalletActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-wallet"></i><span>Digital Wallet</span></a>
            <ul id="digital-wallet" class="collapse {{ $digitalWalletActive ? 'show' : '' }} list-unstyled ">
                <li id="wallet-overview-menu" class="{{ $isActive('wallet.index') ? 'active' : '' }}"><a href="{{route('wallet.index')}}">Wallet Overview</a></li>
                <li id="wallet-transactions-menu" class="{{ $isActive('wallet.transactions') ? 'active' : '' }}"><a href="{{route('wallet.transactions')}}">Wallet Transaction</a></li>
            </ul>
            </li>
            <?php
                $purchase_index_permission_active = $role_has_permissions_list->where('name', 'purchases-index')->first();
                $purchase_return_index_permission_active = $role_has_permissions_list->where('name', 'purchase-return-index')->first();
            ?>
            @if($purchase_index_permission_active || $purchase_return_index_permission_active)
            <li class="{{ $purchasesMenuActive ? 'active' : '' }}"><a href="#purchases-menu" aria-expanded="{{ $purchasesMenuActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-card"></i><span>Purchases</span></a>
            <ul id="purchases-menu" class="collapse {{ $purchasesMenuActive ? 'show' : '' }} list-unstyled ">
                @if($purchase_index_permission_active)
                <li id="purchase-list-menu" class="{{ $isActive('purchases.index') ? 'active' : '' }}"><a href="{{route('purchases.index')}}">Purchases List</a></li>
                @endif
                @if($purchase_return_index_permission_active)
                <li id="purchase-refund-menu" class="{{ $isActive('return-purchase.index') ? 'active' : '' }}"><a href="{{route('return-purchase.index')}}">Purchase Refunds</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
                $expense_index_permission_active = $role_has_permissions_list->where('name', 'expenses-index')->first();
                $income_index_permission_active = $role_has_permissions_list->where('name', 'incomes-index')->first();
            ?>
            @if($expense_index_permission_active || $income_index_permission_active)
            <li class="{{ $transactionsActive ? 'active' : '' }}"><a href="#transactions-menu" aria-expanded="{{ $transactionsActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-swap"></i><span>Transactions</span></a>
            <ul id="transactions-menu" class="collapse {{ $transactionsActive ? 'show' : '' }} list-unstyled ">
                @if($income_index_permission_active)
                <li id="income-list-menu" class="{{ $isActive('incomes.index') ? 'active' : '' }}"><a href="{{route('incomes.index')}}">Income List</a></li>
                @endif
                @if($expense_index_permission_active)
                <li id="expense-list-menu" class="{{ $isActive('expenses.index') ? 'active' : '' }}"><a href="{{route('expenses.index')}}">Expense List</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
                $money_transfer_permission_active = $role_has_permissions_list->where('name', 'money-transfer')->first();
                $tax_permission_active = $role_has_permissions_list->where('name', 'tax')->first();
                $balance_sheet_permission_active = $role_has_permissions_list->where('name', 'balance-sheet')->first();
            ?>
            @if($money_transfer_permission_active || $tax_permission_active || $balance_sheet_permission_active)
            <li class="{{ $financeActive ? 'active' : '' }}"><a href="#finance-menu" aria-expanded="{{ $financeActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-briefcase"></i><span>Finance</span></a>
            <ul id="finance-menu" class="collapse {{ $financeActive ? 'show' : '' }} list-unstyled ">
                @if($money_transfer_permission_active)
                <li id="money-transfer-menu" class="{{ $isActive('money-transfers.index') ? 'active' : '' }}"><a href="{{route('money-transfers.index')}}">Money Transfer</a></li>
                @endif
                @if($tax_permission_active)
                <li id="tax-menu" class="{{ $isActive('tax.index') ? 'active' : '' }}"><a href="{{route('tax.index')}}">Tax Management</a></li>
                @endif
                @if($balance_sheet_permission_active)
                <li id="balance-sheet-menu" class="{{ $isActive('accounts.balancesheet') ? 'active' : '' }}"><a href="{{route('accounts.balancesheet')}}">Account Charts</a></li>
                @endif
            </ul>
            </li>
            @endif


            <?php

                $profit_loss_active = $role_has_permissions_list->where('name', 'profit-loss')->first();

                $best_seller_active = $role_has_permissions_list->where('name', 'best-seller')->first();

                $warehouse_report_active = $role_has_permissions_list->where('name', 'warehouse-report')->first();

                $warehouse_stock_report_active = $role_has_permissions_list->where('name', 'warehouse-stock-report')->first();

                $product_report_active = $role_has_permissions_list->where('name', 'product-report')->first();

                $daily_sale_active = $role_has_permissions_list->where('name', 'daily-sale')->first();

                $monthly_sale_active = $role_has_permissions_list->where('name', 'monthly-sale')->first();

                $daily_purchase_active = $role_has_permissions_list->where('name', 'daily-purchase')->first();

                $monthly_purchase_active = $role_has_permissions_list->where('name', 'monthly-purchase')->first();

                $purchase_report_active = $role_has_permissions_list->where('name', 'purchase-report')->first();

                $sale_report_active = $role_has_permissions_list->where('name', 'sale-report')->first();

                $sale_report_chart_active = $role_has_permissions_list->where('name', 'sale-report-chart')->first();

                $payment_report_active = $role_has_permissions_list->where('name', 'payment-report')->first();

                $product_expiry_report_active = $role_has_permissions_list->where('name', 'product-expiry-report')->first();

                $product_qty_alert_active = $role_has_permissions_list->where('name', 'product-qty-alert')->first();

                $dso_report_active = $role_has_permissions_list->where('name', 'dso-report')->first();

                $user_report_active = $role_has_permissions_list->where('name', 'user-report')->first();

                $biller_report_active = $role_has_permissions_list->where('name', 'biller-report')->first();

                $customer_report_active = $role_has_permissions_list->where('name', 'customer-report')->first();

                $supplier_report_active = $role_has_permissions_list->where('name', 'supplier-report')->first();

                $due_report_active = $role_has_permissions_list->where('name', 'due-report')->first();

                $supplier_due_report_active = $role_has_permissions_list->where('name', 'supplier-due-report')->first();

            ?>
            <li class="menu-section-title">Insights</li>
            @if($profit_loss_active || $best_seller_active || $warehouse_report_active || $warehouse_stock_report_active || $product_report_active || $daily_sale_active || $monthly_sale_active || $daily_purchase_active || $monthly_purchase_active || $purchase_report_active || $sale_report_active || $sale_report_chart_active || $payment_report_active || $product_expiry_report_active || $product_qty_alert_active || $dso_report_active || $user_report_active || $biller_report_active || $customer_report_active || $supplier_report_active || $due_report_active || $supplier_due_report_active)
            <li class="{{ $reportActive ? 'active' : '' }}"><a href="#report" aria-expanded="{{ $reportActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-document-remove"></i><span>Reports</span></a>
            <ul id="report" class="collapse {{ $reportActive ? 'show' : '' }} list-unstyled ">
                @if($profit_loss_active)
                <li id="profit-loss-report-menu">
                {!! Form::open(['route' => 'report.profitLoss', 'method' => 'post', 'id' => 'profitLoss-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <a id="profitLoss-link" href="">Summary Report</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($daily_sale_active || $monthly_sale_active || $sale_report_active || $sale_report_chart_active)
                <li id="sales-report-menu">
                <a href="{{url('report/sales-reports')}}">Sales Report</a>
                </li>
                @endif
                @if($daily_purchase_active || $monthly_purchase_active || $purchase_report_active)
                <li id="purchase-reports-menu">
                <a href="{{url('report/purchase-reports')}}">Purchases Report</a>
                </li>
                @endif
                @if($payment_report_active)
                <li id="payment-report-menu">
                {!! Form::open(['route' => 'report.paymentByDate', 'method' => 'post', 'id' => 'payment-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <a id="payment-report-link" href="">Payment Report</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($product_report_active)
                <li id="product-report-menu">
                {!! Form::open(['route' => 'report.product', 'method' => 'get', 'id' => 'product-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <input type="hidden" name="warehouse_id" value="0" />
                <a id="report-link" href="">Product Report</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($customer_report_active)
                <li id="customer-report-menu">
                <a id="customer-report-link" href="">Customer Report</a>
                </li>
                @endif
                @if($supplier_report_active)
                <li id="supplier-report-menu">
                    <a id="supplier-report-link" href="">Supplier Report</a>
                </li>
                @endif
                @if($warehouse_stock_report_active)
                <li id="warehouse-stock-report-menu">
                <a href="{{route('report.warehouseStock')}}">Location & Stock</a>
                </li>
                @endif
                @if($user_report_active)
                <li id="user-report-menu">
                <a id="user-report-link" href="">Staff Performances</a>
                </li>
                @endif
                @if($dso_report_active)
                <li id="daily-sale-objective-menu">
                    <a href="{{route('report.dailySaleObjective')}}">Daily Objectives</a>
                </li>
                @endif
            </ul>
            </li>
            @endif

            <?php
                $addons_permission = $role_has_permissions_list->where('name', 'addons')->first();
            ?>
            @if ($addons_permission)
                @if(\Auth::user()->role_id != 5)
                    @if(!config('database.connections.saleprosaas_landlord'))
                        <li><a href="{{url('addon-list')}}" id="addon-list"> <i class="dripicons-flag"></i><span>{{__('db.Addons')}}</span></a></li>
                    @endif
                    @if(in_array('manufacturing',explode(',',$general_setting->modules)))
                    <li>
                        <a href="#manufacturing" aria-expanded="false" data-toggle="collapse"> <i class="fa fa-industry"></i><span>{{__('db.Manufacturing')}}</span></a>
                        <ul id="manufacturing" class="collapse list-unstyled ">
                            <li id="production-list-menu"><a href="{{route('productions.index')}}">{{__('db.Production List')}}</a></li>
                            <li id="production-create-menu"><a href="{{route('productions.create')}}">{{__('db.Add Production')}}</a></li>
                        </ul>
                    </li>
                    @endif
                    @if (in_array('woocommerce',explode(',',$general_setting->modules)))
                        <li><a href="{{route('woocommerce.index')}}"> <i class="fa fa-wordpress"></i><span>WooCommerce</span></a></li>
                    @endif
                    @if(in_array('ecommerce',explode(',',$general_setting->modules)))
                    <li><a href="#ecommerce" aria-expanded="false" data-toggle="collapse"> <i class="dripicons-shopping-bag"></i><span>eCommerce</span></a>
                        <ul id="ecommerce" class="collapse list-unstyled ">
                            @include('ecommerce::backend.layout.sidebar-menu')
                        </ul>
                    </li>
                    @endif
                    @if(in_array('restaurant',explode(',',$general_setting->modules)))
                        @include('restaurant::backend.layout.sidebar-menu')
                    @endif
                @endif
            @endif

            <li class="menu-section-title">System</li>
            <li class="{{ $settingActive ? 'active' : '' }}"><a href="#setting" aria-expanded="{{ $settingActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-gear"></i><span>Settings</span></a>
                <ul id="setting" class="collapse {{ $settingActive ? 'show' : '' }} list-unstyled ">
                    <?php
                        $general_setting_permission_active = $role_has_permissions_list->where('name', 'general_setting')->first();
                        $backup_database_permission_active = $role_has_permissions_list->where('name', 'backup_database')->first();
                        $mail_setting_permission_active = $role_has_permissions_list->where('name', 'mail_setting')->first();
                        $payment_gateway_setting_permission_active = $role_has_permissions_list->where('name', 'payment_gateway_setting')->first();
                        $pos_setting_permission_active = $role_has_permissions_list->where('name', 'pos_setting')->first();
                        $invoice_setting_permission_active = $role_has_permissions_list->where('name', 'invoice_setting')->first();
                    ?>
                    <li id="account-setting-menu"><a href="{{route('setting.account')}}">Account Settings</a></li>
                    <li id="business-setting-menu"><a href="{{route('setting.business')}}">Business Settings</a></li>
                    <!-- @if($general_setting_permission_active)
                    <li id="general-setting-menu"><a href="{{route('setting.general')}}">General Settings</a></li>
                    @endif -->
                    @if($invoice_setting_permission_active || $pos_setting_permission_active)
                    <li id="invoice-pos-menu">
                        @if($invoice_setting_permission_active && $pos_setting_permission_active)
                        <a href="{{route('settings.invoice.index')}}">Invoice & POS Settings</a>
                        @elseif($invoice_setting_permission_active)
                        <a href="{{route('settings.invoice.index')}}">Invoice Settings</a>
                        @elseif($pos_setting_permission_active)
                        <a href="{{route('setting.pos')}}">POS Settings</a>
                        @endif
                    </li>
                    @endif
                    <!-- @if($payment_gateway_setting_permission_active)
                    <li id="payment-gateway-setting-menu"><a href="{{route('setting.gateway')}}">Payment & Wallet</a></li>
                    @endif -->
                    <li id="shipping-logistics-menu" style="display:none;"><a href="#">Shipping & Logistics</a></li>
                    @if($mail_setting_permission_active)
                    <li id="mail-setting-menu"><a href="{{route('setting.mail')}}">Mail Settings</a></li>
                    @endif
                    @if($backup_database_permission_active)
                    <li><a href="{{route('setting.backup')}}">Backup Database</a></li>
                    @endif
                </ul>
            </li>
            <li><a target="_blank" href="https://www.notion.so/20ce6c72156e808c9cedd32f40e11807?v=20ce6c72156e8007b29d000cf7e770cc"> <i class="dripicons-information"></i><span>Help Center</span></a></li>
        </ul>
