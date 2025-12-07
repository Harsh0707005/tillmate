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
            $productsMenuActive = $hasActiveChild(['products.index', 'category.index', 'products.create', 'product.printBarcode', 'qty_adjustment.index', 'qty_adjustment.create', 'stock-count.index']);
            $purchasesMenuActive = $hasActiveChild(['purchases.index', 'return-purchase.index', 'purchases.create', ['path' => 'purchases/purchase_by_csv']]);
            $ppnPortalActive = $hasActiveChild(['ppn.portal', 'ppn.giftcards', 'ppn.topups', 'ppn.sims']);
            $purchaseActive = $hasActiveChild(['purchases.index', 'purchases.create', ['path' => 'purchases/purchase_by_csv']]);
            $saleActive = $hasActiveChild(['sales.index', 'sale.pos', 'sales.create', ['path' => 'sales/sale_by_csv'], 'coupons.index', 'couriers.index']);
            $expenseActive = $hasActiveChild(['expense_categories.index', 'expenses.index']);
            $incomeActive = $hasActiveChild(['income_categories.index', 'incomes.index']);
            $transferActive = $hasActiveChild(['transfers.index', 'transfers.create', ['path' => 'transfers/transfer_by_csv']]);
            $returnActive = $hasActiveChild(['return-sale.index', 'return-purchase.index']);
            $accountActive = $hasActiveChild(['accounts.index', 'money-transfers.index', 'accounts.balancesheet']);
            $hrmActive = $hasActiveChild(['departments.index', 'employees.index', 'payroll.index']);
            $peopleActive = $hasActiveChild(['user.index', 'user.create', 'customer.index', 'customer.create', 'biller.index', 'biller.create', 'supplier.index', 'supplier.create']);
            // Reports can be accessed via various paths, check if we're in report section
            $reportActive = $isPathActive('report') || $hasActiveChild(['profit-loss', 'best-seller', 'warehouse-report', 'warehouse-stock-report', 'product-report', 'daily-sale', 'monthly-sale', 'daily-purchase', 'monthly-purchase', 'purchase-report', 'sale-report', 'sale-report-chart', 'payment-report', 'product-expiry-report', 'product-qty-alert', 'dso-report']);
            // Settings can be accessed via various paths, check if we're in setting section
            $settingActive = $isPathActive('setting') || $isPathActive('general_setting') || $isPathActive('pos_setting') || $isPathActive('email_setting') || $isPathActive('sms_setting') || $isPathActive('payment_gateway_setting') || $isPathActive('backup') || $isPathActive('account_setting') || $hasActiveChild(['general_setting.index', 'pos_setting.index', 'email_setting.index', 'sms_setting.index', 'payment_gateway_setting.index', 'backup.index', 'currency.index', 'tax.index', 'unit.index', 'brand.index', 'warehouse.index', 'customer_group.index', 'discount-plans.index', 'role.index', 'user.profile', 'setting.account']);
            $productActive = $hasActiveChild(['category.index', 'products.index', 'products.create', 'product.printBarcode', 'qty_adjustment.index', 'qty_adjustment.create', 'stock-count.index']);
        ?>
        <ul id="side-main-menu" class="side-menu list-unstyled d-print-none">
            <li class="{{ request()->is('dashboard') ? 'active' : '' }}"><a href="{{url('/dashboard')}}"> <i class="dripicons-meter"></i><span>Dashboard</span></a></li>
            <li class="{{ $isActive('wholesale.index') ? 'active' : '' }}"><a href="{{ route('wholesale.index') }}"> <i class="dripicons-store"></i><span>Wholesale</span></a></li>
            <li class="{{ $isActive('digital-items.index') ? 'active' : '' }}"><a href="{{ route('digital-items.index') }}"> <i class="dripicons-cart"></i><span>Digital Items</span></a></li>
            <li class="menu-section-title">Core Modules</li>
            <li class="{{ $staffHrActive ? 'active' : '' }}"><a href="#staff-hr" aria-expanded="{{ $staffHrActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-user-group"></i><span>Staff & HR</span></a>
            <ul id="staff-hr" class="collapse {{ $staffHrActive ? 'show' : '' }} list-unstyled ">
                <li id="employee-menu" class="{{ $isActive('employees.index') ? 'active' : '' }}"><a href="{{route('employees.index')}}">Employees</a></li>
                <li id="dept-menu" class="{{ $isActive('departments.index') ? 'active' : '' }}"><a href="{{route('departments.index')}}">Departments</a></li>
                <li id="payroll-menu" class="{{ $isActive('payroll.index') ? 'active' : '' }}"><a href="{{route('payroll.index')}}">Payroll</a></li>
            </ul>
            </li>
            <li class="{{ $productsMenuActive ? 'active' : '' }}"><a href="#products-menu" aria-expanded="{{ $productsMenuActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-list"></i><span>Products</span></a>
            <ul id="products-menu" class="collapse {{ $productsMenuActive ? 'show' : '' }} list-unstyled ">
                <li id="product-list-menu" class="{{ $isActive('products.index') ? 'active' : '' }}"><a href="{{route('products.index')}}">Product List</a></li>
                <li id="category-menu" class="{{ $isActive('category.index') ? 'active' : '' }}"><a href="{{route('category.index')}}">Product Categories</a></li>
            </ul>
            </li>
            <li class="{{ $isActive('coupons.index') ? 'active' : '' }}"><a href="{{route('coupons.index')}}"> <i class="dripicons-tag"></i><span>Coupon</span></a></li>
            <li class="{{ $digitalWalletActive ? 'active' : '' }}"><a href="#digital-wallet" aria-expanded="{{ $digitalWalletActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-wallet"></i><span>Digital Wallet</span></a>
            <ul id="digital-wallet" class="collapse {{ $digitalWalletActive ? 'show' : '' }} list-unstyled ">
                <li id="wallet-overview-menu" class="{{ $isActive('wallet.index') ? 'active' : '' }}"><a href="{{route('wallet.index')}}">Wallet Overview</a></li>
                <li id="wallet-transactions-menu" class="{{ $isActive('wallet.transactions') ? 'active' : '' }}"><a href="{{route('wallet.transactions')}}">Wallet Transactions</a></li>
            </ul>
            </li>
            <li class="{{ $purchasesMenuActive ? 'active' : '' }}"><a href="#purchases-menu" aria-expanded="{{ $purchasesMenuActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-card"></i><span>Purchases</span></a>
            <ul id="purchases-menu" class="collapse {{ $purchasesMenuActive ? 'show' : '' }} list-unstyled ">
                <li id="purchase-list-menu" class="{{ $isActive('purchases.index') ? 'active' : '' }}"><a href="{{route('purchases.index')}}">Purchase List</a></li>
                <li id="purchase-refund-menu" class="{{ $isActive('return-purchase.index') ? 'active' : '' }}"><a href="{{route('return-purchase.index')}}">Purchase Refunds</a></li>
            </ul>
            </li>
            <li class="menu-section-title">Core Modules</li>
            <li class="{{ request()->is('dashboard') ? 'active' : '' }}"><a href="{{url('/dashboard')}}"> <i class="dripicons-meter"></i><span>{{__('db.dashboard')}}</span></a></li>

            <?php

                 $index_permission_active = $role_has_permissions_list->where('name', 'products-index')->first();
                $category_permission_active = $role_has_permissions_list->where('name', 'category')->first();

                $print_barcode_active = $role_has_permissions_list->where('name', 'print_barcode')->first();

                $stock_count_active = $role_has_permissions_list->where('name', 'stock_count')->first();

                $adjustment_active = $role_has_permissions_list->where('name', 'adjustment')->first();
            ?>
            @if($category_permission_active || $index_permission_active || $print_barcode_active || $stock_count_active || $adjustment_active)
            <li class="{{ $productActive ? 'active' : '' }}"><a href="#product" aria-expanded="{{ $productActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-list"></i><span>{{__('db.product')}}</span><span></a>

            <ul id="product" class="collapse {{ $productActive ? 'show' : '' }} list-unstyled ">
                @if($category_permission_active)
                <li id="category-menu" class="{{ $isActive('category.index') ? 'active' : '' }}"><a href="{{route('category.index')}}">{{__('db.category')}}</a></li>
                @endif
                @if($index_permission_active)
                <li id="product-list-menu" class="{{ $isActive('products.index') ? 'active' : '' }}"><a href="{{route('products.index')}}">{{__('db.product_list')}}</a></li>
                <?php
                    $add_permission_active = $role_has_permissions_list->where('name', 'products-add')->first();
                ?>
                @if($add_permission_active)
                <li id="product-create-menu" class="{{ $isActive('products.create') ? 'active' : '' }}"><a href="{{route('products.create')}}">{{__('db.add_product')}}</a></li>
                @endif
                @endif
                @if($print_barcode_active)
                <li id="printBarcode-menu" class="{{ $isActive('product.printBarcode') ? 'active' : '' }}"><a href="{{route('product.printBarcode')}}">{{__('db.print_barcode')}}</a></li>
                @endif
                @if($adjustment_active)
                <li id="adjustment-list-menu" class="{{ $isActive('qty_adjustment.index') ? 'active' : '' }}"><a href="{{route('qty_adjustment.index')}}">{{__('db.Adjustment List')}}</a></li>
                <li id="adjustment-create-menu" class="{{ $isActive('qty_adjustment.create') ? 'active' : '' }}"><a href="{{route('qty_adjustment.create')}}">{{__('db.Add Adjustment')}}</a></li>
                @endif
                @if($stock_count_active)
                <li id="stock-count-menu" class="{{ $isActive('stock-count.index') ? 'active' : '' }}"><a href="{{route('stock-count.index')}}">{{__('db.Stock Count')}}</a></li>
                @endif
            </ul>
            </li>
            @endif
            <li class="{{ $isActive('digital-items.index') ? 'active' : '' }}"><a href="{{ route('digital-items.index') }}"> <i class="dripicons-cart"></i><span>Digital Items</span></a></li>
            <li class="{{ $isActive('wholesale.index') ? 'active' : '' }}"><a href="{{ route('wholesale.index') }}"> <i class="dripicons-store"></i><span>Wholesale</span></a></li>
            <li class="{{ $isActive('wallet.index') ? 'active' : '' }}"><a href="{{ route('wallet.index') }}"> <i class="dripicons-wallet"></i><span>Wallet</span></a></li>
            <li class="{{ $ppnPortalActive ? 'active' : '' }}">
                <a href="#ppn-portal" aria-expanded="{{ $ppnPortalActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-rocket"></i><span>PPN Portal</span></a>
                <ul id="ppn-portal" class="collapse {{ $ppnPortalActive ? 'show' : '' }} list-unstyled ">
                    {{-- Temporarily hidden
                    <li class="{{ $isActive('ppn.giftcards') ? 'active' : '' }}"><a href="{{ route('ppn.giftcards') }}">Gift Cards</a></li>
                    <li class="{{ $isActive('ppn.topups') ? 'active' : '' }}"><a href="{{ route('ppn.topups') }}">Mobile Topups</a></li>
                    <li class="{{ $isActive('ppn.sims') ? 'active' : '' }}"><a href="{{ route('ppn.sims') }}">SIM</a></li>
                    --}}
                    <li class="{{ $isActive('ppn.portal') ? 'active' : '' }}"><a href="{{ route('ppn.portal') }}"><i class="fa fa-history"></i> Transaction History</a></li>
                </ul>
            </li>
            <?php
                $index_permission_active = $role_has_permissions_list->where('name', 'purchases-index')->first();
            ?>
            @if($index_permission_active)
            <li class="{{ $purchaseActive ? 'active' : '' }}"><a href="#purchase" aria-expanded="{{ $purchaseActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-card"></i><span>{{__('db.Purchase')}}</span></a>
            <ul id="purchase" class="collapse {{ $purchaseActive ? 'show' : '' }} list-unstyled ">
                <li id="purchase-list-menu" class="{{ $isActive('purchases.index') ? 'active' : '' }}"><a href="{{route('purchases.index')}}">{{__('db.Purchase List')}}</a></li>
                <?php
                $add_permission_active = $role_has_permissions_list->where('name', 'purchases-add')->first();
                ?>
                @if($add_permission_active)
                <li id="purchase-create-menu" class="{{ $isActive('purchases.create') ? 'active' : '' }}"><a href="{{route('purchases.create')}}">{{ __('db.Add Purchase') }}</a></li>
                <li id="purchase-import-menu" class="{{ $isPathActive('purchases/purchase_by_csv') ? 'active' : '' }}"><a href="{{url('purchases/purchase_by_csv')}}">{{__('db.Import Purchase By CSV')}}</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
                $sale_index_permission_active = $role_has_permissions_list->where('name', 'sales-index')->first();

                $packing_slip_challan_active = $role_has_permissions_list->where('name', 'packing_slip_challan')->first();

                $gift_card_permission_active = $role_has_permissions_list->where('name', 'gift_card')->first();

                $coupon_permission_active = $role_has_permissions_list->where('name', 'coupon')->first();

                $delivery_permission_active = $role_has_permissions_list->where('name', 'delivery')->first();

                $sale_add_permission_active = $role_has_permissions_list->where('name', 'sales-add')->first();
            ?>
            @if($sale_index_permission_active || $packing_slip_challan_active || $gift_card_permission_active || $coupon_permission_active || $delivery_permission_active)
            <li class="{{ $saleActive ? 'active' : '' }}"><a href="#sale" aria-expanded="{{ $saleActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-cart"></i><span>{{__('db.Sale')}}</span></a>
            <ul id="sale" class="collapse {{ $saleActive ? 'show' : '' }} list-unstyled ">
                @if($sale_index_permission_active)
                <li id="sale-list-menu" class="{{ $isActive('sales.index') ? 'active' : '' }}"><a href="{{route('sales.index')}}">{{__('db.Sale List')}}</a></li>
                @endif
                @if($sale_add_permission_active)
                <li class="{{ $isActive('sale.pos') ? 'active' : '' }}"><a href="{{route('sale.pos')}}">POS</a></li>
                <li id="sale-create-menu" class="{{ $isActive('sales.create') ? 'active' : '' }}"><a href="{{route('sales.create')}}">{{__('db.Add Sale')}}</a></li>
                <li id="sale-import-menu" class="{{ $isPathActive('sales/sale_by_csv') ? 'active' : '' }}"><a href="{{url('sales/sale_by_csv')}}">{{__('db.Import Sale By CSV')}}</a></li>
                @endif
                <!-- @if($packing_slip_challan_active) -->
                <!-- <li id="packing-list-menu"><a href="{{route('packingSlip.index')}}">{{__('db.Packing Slip List')}}</a></li> -->
                <!-- <li id="challan-list-menu"><a href="{{route('challan.index')}}">{{__('db.Challan List')}}</a></li>
                @endif -->
                <!-- @if($delivery_permission_active)
                <li id="delivery-menu"><a href="{{route('delivery.index')}}">{{__('db.Delivery List')}}</a></li>
                @endif -->
                <!-- @if($gift_card_permission_active)
                <li id="gift-card-menu"><a href="{{route('gift_cards.index')}}">Gift Cards</a> </li>
                @endif -->
                @if($coupon_permission_active)
                <li id="coupon-menu" class="{{ $isActive('coupons.index') ? 'active' : '' }}"><a href="{{route('coupons.index')}}">Coupons</a> </li>
                @endif
                <li id="courier-menu" class="{{ $isActive('couriers.index') ? 'active' : '' }}"><a href="{{route('couriers.index')}}">{{__('db.Courier List')}}</a> </li>
            </ul>
            </li>
            @endif
            <?php
            $index_permission_active = $role_has_permissions_list->where('name', 'expenses-index')->first();
            $income_index_permission_active = $role_has_permissions_list->where('name', 'incomes-index')->first();
            ?>
            @if($index_permission_active)
            <li class="{{ $expenseActive ? 'active' : '' }}"><a href="#expense" aria-expanded="{{ $expenseActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-wallet"></i><span>{{__('db.Expense')}}</span></a>
            <ul id="expense" class="collapse {{ $expenseActive ? 'show' : '' }} list-unstyled ">
                <li id="exp-cat-menu" class="{{ $isActive('expense_categories.index') ? 'active' : '' }}"><a href="{{route('expense_categories.index')}}">{{__('db.Expense Category')}}</a></li>
                <li id="exp-list-menu" class="{{ $isActive('expenses.index') ? 'active' : '' }}"><a href="{{route('expenses.index')}}">{{__('db.Expense List')}}</a></li>
                <?php
                $add_permission_active = $role_has_permissions_list->where('name', 'expenses-add')->first();
                ?>
                @if($add_permission_active)
                <li><a id="add-expense" href=""> {{__('db.Add Expense')}}</a></li>
                @endif
            </ul>
            </li>
            @endif
            @if($income_index_permission_active)
            <li class="{{ $incomeActive ? 'active' : '' }}"><a href="#income" aria-expanded="{{ $incomeActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-rocket"></i><span>{{__('db.Income')}}</span></a>
            <ul id="income" class="collapse {{ $incomeActive ? 'show' : '' }} list-unstyled ">
                <li id="income-cat-menu" class="{{ $isActive('income_categories.index') ? 'active' : '' }}"><a href="{{route('income_categories.index')}}">{{__('db.Income Category')}}</a></li>
                <li id="income-list-menu" class="{{ $isActive('incomes.index') ? 'active' : '' }}"><a href="{{route('incomes.index')}}">{{__('db.Income List')}}</a></li>
                <?php
                $income_add_permission_active = $role_has_permissions_list->where('name', 'incomes-add')->first();
                ?>
                @if($income_add_permission_active)
                <li><a id="add-income" href=""> {{__('db.Add Income')}}</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
            $index_permission_active = $role_has_permissions_list->where('name', 'quotes-index')->first();
            ?>
            <!-- @if($index_permission_active)
            <li><a href="#quotation" aria-expanded="false" data-toggle="collapse"> <i class="dripicons-document"></i><span>{{__('db.Quotation')}}</span><span></a>
            <ul id="quotation" class="collapse list-unstyled ">
                <li id="quotation-list-menu"><a href="{{route('quotations.index')}}">{{__('db.Quotation List')}}</a></li>
                <?php
                $add_permission_active = $role_has_permissions_list->where('name', 'quotes-add')->first();
                ?>
                @if($add_permission_active)
                <li id="quotation-create-menu"><a href="{{route('quotations.create')}}">{{__('db.Add Quotation')}}</a></li>
                @endif
            </ul>
            </li>
            @endif -->
            <?php
            $index_permission_active = $role_has_permissions_list->where('name', 'transfers-index')->first();
            ?>
            @if($index_permission_active)
            <li class="{{ $transferActive ? 'active' : '' }}"><a href="#transfer" aria-expanded="{{ $transferActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-export"></i><span>{{__('db.Transfer')}}</span></a>
            <ul id="transfer" class="collapse {{ $transferActive ? 'show' : '' }} list-unstyled ">
                <li id="transfer-list-menu" class="{{ $isActive('transfers.index') ? 'active' : '' }}"><a href="{{route('transfers.index')}}">{{__('db.Transfer List')}}</a></li>
                <?php
                $add_permission_active = $role_has_permissions_list->where('name', 'transfers-add')->first();
                ?>
                @if($add_permission_active)
                <li id="transfer-create-menu" class="{{ $isActive('transfers.create') ? 'active' : '' }}"><a href="{{route('transfers.create')}}">{{__('db.Add Transfer')}}</a></li>
                <li id="transfer-import-menu" class="{{ $isPathActive('transfers/transfer_by_csv') ? 'active' : '' }}"><a href="{{url('transfers/transfer_by_csv')}}">{{__('db.Import Transfer By CSV')}}</a></li>
                @endif
            </ul>
            </li>
            @endif

            <?php
                $sale_return_index_permission_active = $role_has_permissions_list->where('name', 'returns-index')->first();

                $purchase_return_index_permission_active = $role_has_permissions_list->where('name', 'purchase-return-index')->first();
            ?>
            @if($sale_return_index_permission_active || $purchase_return_index_permission_active)
            <li class="{{ $returnActive ? 'active' : '' }}"><a href="#return" aria-expanded="{{ $returnActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-return"></i><span>{{__('db.return')}}</span></a>
            <ul id="return" class="collapse {{ $returnActive ? 'show' : '' }} list-unstyled ">
                @if($sale_return_index_permission_active)
                <li id="sale-return-menu" class="{{ $isActive('return-sale.index') ? 'active' : '' }}"><a href="{{route('return-sale.index')}}">{{__('db.Sale')}}</a></li>
                @endif
                @if($purchase_return_index_permission_active)
                <li id="purchase-return-menu" class="{{ $isActive('return-purchase.index') ? 'active' : '' }}"><a href="{{route('return-purchase.index')}}">{{__('db.Purchase')}}</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
            $index_permission_active = $role_has_permissions_list->where('name', 'account-index')->first();

            $money_transfer_permission_active = $role_has_permissions_list->where('name', 'money-transfer')->first();

            $balance_sheet_permission_active = $role_has_permissions_list->where('name', 'balance-sheet')->first();

            $account_statement_permission_active = $role_has_permissions_list->where('name', 'account-statement')->first();

            ?>
            @if($index_permission_active || $balance_sheet_permission_active || $account_statement_permission_active || $money_transfer_permission_active)
            <li class="{{ $accountActive ? 'active' : '' }}"><a href="#account" aria-expanded="{{ $accountActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-briefcase"></i><span>Accounts</span></a>
            <ul id="account" class="collapse {{ $accountActive ? 'show' : '' }} list-unstyled ">
                @if($index_permission_active)
                <li id="account-list-menu" class="{{ $isActive('accounts.index') ? 'active' : '' }}"><a href="{{route('accounts.index')}}">{{__('db.Account List')}}</a></li>
                <li><a id="add-account" href="">{{__('db.Add Account')}}</a></li>
                @endif
                @if($money_transfer_permission_active)
                <li id="money-transfer-menu" class="{{ $isActive('money-transfers.index') ? 'active' : '' }}"><a href="{{route('money-transfers.index')}}">{{__('db.Money Transfer')}}</a></li>
                @endif
                @if($balance_sheet_permission_active)
                <li id="balance-sheet-menu" class="{{ $isActive('accounts.balancesheet') ? 'active' : '' }}"><a href="{{route('accounts.balancesheet')}}">{{__('db.Balance Sheet')}}</a></li>
                @endif
                @if($account_statement_permission_active)
                <li id="account-statement-menu"><a id="account-statement" href="">{{__('db.Account Statement')}}</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
                $department_active = $role_has_permissions_list->where('name', 'department')->first();

                $index_employee_active = $role_has_permissions_list->where('name', 'employees-index')->first();

                $attendance_active = $role_has_permissions_list->where('name', 'attendance')->first();

                $payroll_active = $role_has_permissions_list->where('name', 'payroll')->first();

                $holiday_active = $role_has_permissions_list->where('name', 'holiday')->first();
            ?>

            @if($department_active || $index_employee_active || $attendance_active || $payroll_active || $holiday_active)
            <li class="{{ $hrmActive ? 'active' : '' }}"><a href="#hrm" aria-expanded="{{ $hrmActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-user-group"></i><span>{{__('db.HRM')}}</span></a>
            <ul id="hrm" class="collapse {{ $hrmActive ? 'show' : '' }} list-unstyled ">
                @if($department_active)
                <li id="dept-menu" class="{{ $isActive('departments.index') ? 'active' : '' }}"><a href="{{route('departments.index')}}">{{__('db.Department')}}</a></li>
                @endif
                @if($index_employee_active)
                <li id="employee-menu" class="{{ $isActive('employees.index') ? 'active' : '' }}"><a href="{{route('employees.index')}}">{{__('db.Employee')}}</a></li>
                @endif
                <!-- @if($attendance_active)
                <li id="attendance-menu"><a href="{{route('attendance.index')}}">{{__('db.Attendance')}}</a></li>
                @endif -->
                @if($payroll_active)
                <li id="payroll-menu" class="{{ $isActive('payroll.index') ? 'active' : '' }}"><a href="{{route('payroll.index')}}">{{__('db.Payroll')}}</a></li>
                @endif
                <!-- @if($holiday_active)
                <li id="holiday-menu"><a href="{{route('holidays.index')}}">{{__('db.Holiday')}}</a></li>
                @endif -->
            </ul>
            </li>
            @endif
            <?php

                $user_index_permission_active = $role_has_permissions_list->where('name', 'users-index')->first();

                $customer_index_permission_active = $role_has_permissions_list->where('name', 'customers-index')->first();

                $biller_index_permission_active = $role_has_permissions_list->where('name', 'billers-index')->first();

                $supplier_index_permission_active = $role_has_permissions_list->where('name', 'suppliers-index')->first();

            ?>
            @if($user_index_permission_active || $customer_index_permission_active || $biller_index_permission_active || $supplier_index_permission_active)
            <li class="{{ $peopleActive ? 'active' : '' }}"><a href="#people" aria-expanded="{{ $peopleActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-user"></i><span>{{__('db.People')}}</span></a>
            <ul id="people" class="collapse {{ $peopleActive ? 'show' : '' }} list-unstyled ">

                @if($user_index_permission_active)
                <li id="user-list-menu" class="{{ $isActive('user.index') ? 'active' : '' }}"><a href="{{route('user.index')}}">{{__('db.User List')}}</a></li>
                <?php
                    $user_add_permission_active = $role_has_permissions_list->where('name', 'users-add')->first();
                ?>
                @if($user_add_permission_active)
                <li id="user-create-menu" class="{{ $isActive('user.create') ? 'active' : '' }}"><a href="{{route('user.create')}}">{{__('db.Add User')}}</a></li>
                @endif
                @endif

                @if($customer_index_permission_active)
                <li id="customer-list-menu" class="{{ $isActive('customer.index') ? 'active' : '' }}"><a href="{{route('customer.index')}}">{{__('db.Customer List')}}</a></li>
                <?php
                    $customer_add_permission_active = $role_has_permissions_list->where('name', 'customers-add')->first();
                ?>
                @if($customer_add_permission_active)
                <li id="customer-create-menu" class="{{ $isActive('customer.create') ? 'active' : '' }}"><a href="{{route('customer.create')}}">{{__('db.Add Customer')}}</a></li>
                @endif
                @endif

                @if($biller_index_permission_active)
                <li id="biller-list-menu" class="{{ $isActive('biller.index') ? 'active' : '' }}"><a href="{{route('biller.index')}}">Cashier List</a></li>
                <?php
                    $biller_add_permission_active = $role_has_permissions_list->where('name', 'billers-add')->first();
                ?>
                @if($biller_add_permission_active)
                <li id="biller-create-menu" class="{{ $isActive('biller.create') ? 'active' : '' }}"><a href="{{route('biller.create')}}">Add Cashier</a></li>
                @endif
                @endif

                @if($supplier_index_permission_active)
                <li id="supplier-list-menu" class="{{ $isActive('supplier.index') ? 'active' : '' }}"><a href="{{route('supplier.index')}}">{{__('db.Supplier List')}}</a></li>
                <?php
                    $supplier_add_permission_active = $role_has_permissions_list->where('name', 'suppliers-add')->first();
                ?>
                @if($supplier_add_permission_active)
                <li id="supplier-create-menu" class="{{ $isActive('supplier.create') ? 'active' : '' }}"><a href="{{route('supplier.create')}}">{{__('db.Add Supplier')}}</a></li>
                @endif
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
            <li class="{{ $reportActive ? 'active' : '' }}"><a href="#report" aria-expanded="{{ $reportActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-document-remove"></i><span>{{__('db.Reports')}}</span></a>
            <ul id="report" class="collapse {{ $reportActive ? 'show' : '' }} list-unstyled ">
                @if($profit_loss_active)
                <li id="profit-loss-report-menu">
                {!! Form::open(['route' => 'report.profitLoss', 'method' => 'post', 'id' => 'profitLoss-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <a id="profitLoss-link" href="">{{__('db.Summary Report')}}</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($best_seller_active)
                <li id="best-seller-report-menu">
                <a href="{{url('report/best_seller')}}">{{__('db.Best Seller')}}</a>
                </li>
                @endif
                @if($product_report_active)
                <li id="product-report-menu">
                {!! Form::open(['route' => 'report.product', 'method' => 'get', 'id' => 'product-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <input type="hidden" name="warehouse_id" value="0" />
                <a id="report-link" href="">{{__('db.Product Report')}}</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($daily_sale_active || $monthly_sale_active || $sale_report_active || $sale_report_chart_active)
                <li id="sales-report-menu">
                <a href="{{url('report/sales-reports')}}">{{__('db.Sales Reports')}}</a>
                </li>
                @endif
                @if($daily_sale_active)
                <li id="daily-sale-report-menu" style="display:none;">
                <a href="{{url('report/daily_sale/'.date('Y').'/'.date('m'))}}">{{__('db.Daily Sale')}}</a>
                </li>
                @endif
                @if($monthly_sale_active)
                <li id="monthly-sale-report-menu" style="display:none;">
                <a href="{{url('report/monthly_sale/'.date('Y'))}}">{{__('db.Monthly Sale')}}</a>
                </li>
                @endif
                @if($daily_purchase_active || $monthly_purchase_active || $purchase_report_active)
                <li id="purchase-reports-menu">
                <a href="{{url('report/purchase-reports')}}">{{__('db.Purchase Reports')}}</a>
                </li>
                @endif
                @if($daily_purchase_active)
                <li id="daily-purchase-report-menu" style="display:none;">
                <a href="{{url('report/daily_purchase/'.date('Y').'/'.date('m'))}}">{{__('db.Daily Purchase')}}</a>
                </li>
                @endif
                @if($monthly_purchase_active)
                <li id="monthly-purchase-report-menu" style="display:none;">
                <a href="{{url('report/monthly_purchase/'.date('Y'))}}">{{__('db.Monthly Purchase')}}</a>
                </li>
                @endif
                @if($sale_report_active)
                <li id="sale-report-menu" style="display:none;">
                {!! Form::open(['route' => 'report.sale', 'method' => 'post', 'id' => 'sale-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <input type="hidden" name="warehouse_id" value="0" />
                <a id="sale-report-link" href="">{{__('db.Sale Report')}}</a>
                {!! Form::close() !!}
                </li>
                @endif
                <!-- <li id="challan-report-menu"><a href="{{route('report.challan')}}"> {{__('db.Challan Report')}}</a></li> -->
                @if($sale_report_chart_active)
                <li id="sale-report-chart-menu" style="display:none;">
                    {!! Form::open(['route' => 'report.saleChart', 'method' => 'post', 'id' => 'sale-report-chart-form']) !!}
                    <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                    <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                    <input type="hidden" name="warehouse_id" value="0" />
                    <input type="hidden" name="time_period" value="weekly" />
                    <a id="sale-report-chart-link" href="">{{__('db.Sale Report Chart')}}</a>
                    {!! Form::close() !!}
                </li>
                @endif
                @if($payment_report_active)
                <li id="payment-report-menu">
                {!! Form::open(['route' => 'report.paymentByDate', 'method' => 'post', 'id' => 'payment-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <a id="payment-report-link" href="">{{__('db.Payment Report')}}</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($purchase_report_active)
                <li id="purchase-report-menu" style="display:none;">
                {!! Form::open(['route' => 'report.purchase', 'method' => 'post', 'id' => 'purchase-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <input type="hidden" name="warehouse_id" value="0" />
                <a id="purchase-report-link" href="">{{__('db.Purchase Report')}}</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($customer_report_active)
                <li id="customer-report-menu">
                <a id="customer-report-link" href="">{{__('db.Customer Report')}}</a>
                </li>
                @endif
                <!-- @if($customer_report_active)
                <li id="customer-report-menu">
                    <a id="customer-group-report-link" href="">{{__('db.Customer Group Report')}}</a>
                </li>
                @endif -->
                @if($due_report_active)
                <li id="due-report-menu">
                    {!! Form::open(['route' => 'report.customerDueByDate', 'method' => 'post', 'id' => 'customer-due-report-form']) !!}
                    <input type="hidden" name="start_date" value="{{date('Y-m-d', strtotime('-1 year'))}}" />
                    <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                    <a id="due-report-link" href="">{{__('db.Customer Due Report')}}</a>
                    {!! Form::close() !!}
                </li>
                @endif
                @if($supplier_report_active)
                <li id="supplier-report-menu">
                    <a id="supplier-report-link" href="">{{__('db.Supplier Report')}}</a>
                </li>
                @endif
                @if($supplier_due_report_active)
                <li id="supplier-due-report-menu">
                    {!! Form::open(['route' => 'report.supplierDueByDate', 'method' => 'post', 'id' => 'supplier-due-report-form']) !!}
                    <input type="hidden" name="start_date" value="{{date('Y-m-d', strtotime('-1 year'))}}" />
                    <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                    <a id="supplier-due-report-link" href="">{{__('db.Supplier Due Report')}}</a>
                    {!! Form::close() !!}
                </li>
                @endif
                @if($warehouse_report_active)
                <li id="warehouse-report-menu">
                <a id="warehouse-report-link" href="">{{__('db.Warehouse Report')}}</a>
                </li>
                @endif
                @if($warehouse_stock_report_active)
                <li id="warehouse-stock-report-menu">
                <a href="{{route('report.warehouseStock')}}">{{__('db.Warehouse Stock Chart')}}</a>
                </li>
                @endif
                @if($product_expiry_report_active)
                <li id="productExpiry-report-menu">
                <a href="{{route('report.productExpiry')}}">{{__('db.Product Expiry Report')}}</a>
                </li>
                @endif
                @if($product_qty_alert_active)
                <li id="qtyAlert-report-menu">
                <a href="{{route('report.qtyAlert')}}">{{__('db.Product Quantity Alert')}}</a>
                </li>
                @endif
                @if($dso_report_active)
                <li id="daily-sale-objective-menu">
                    <a href="{{route('report.dailySaleObjective')}}">{{__('db.Daily Sale Objective Report')}}</a>
                </li>
                @endif
                @if($user_report_active)
                <li id="user-report-menu">
                <a id="user-report-link" href="">{{__('db.User Report')}}</a>
                </li>
                @endif
                @if($biller_report_active)
                <li id="biller-report-menu">
                    <a id="biller-report-link" href="">Cashier Report</a>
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
            <li class="{{ $settingActive ? 'active' : '' }}"><a href="#setting" aria-expanded="{{ $settingActive ? 'true' : 'false' }}" data-toggle="collapse"> <i class="dripicons-gear"></i><span>{{__('db.settings')}}</span></a>
                <ul id="setting" class="collapse {{ $settingActive ? 'show' : '' }} list-unstyled ">
                    <?php
                        $all_notification_permission_active = $role_has_permissions_list->where('name', 'all_notification')->first();

                        $send_notification_permission_active = $role_has_permissions_list->where('name', 'send_notification')->first();

                        $warehouse_permission_active = $role_has_permissions_list->where('name', 'warehouse')->first();

                        $customer_group_permission_active = $role_has_permissions_list->where('name', 'customer_group')->first();

                        $brand_permission_active = $role_has_permissions_list->where('name', 'brand')->first();

                        $unit_permission_active = $role_has_permissions_list->where('name', 'unit')->first();

                        $currency_permission_active = $role_has_permissions_list->where('name', 'currency')->first();

                        $tax_permission_active = $role_has_permissions_list->where('name', 'tax')->first();

                        $general_setting_permission_active = $role_has_permissions_list->where('name', 'general_setting')->first();

                        $backup_database_permission_active = $role_has_permissions_list->where('name', 'backup_database')->first();

                        $mail_setting_permission_active = $role_has_permissions_list->where('name', 'mail_setting')->first();

                        $payment_gateway_setting_permission_active = $role_has_permissions_list->where('name', 'payment_gateway_setting')->first();

                        $sms_setting_permission_active = $role_has_permissions_list->where('name', 'sms_setting')->first();

                        $create_sms_permission_active = $role_has_permissions_list->where('name', 'create_sms')->first();

                        $pos_setting_permission_active = $role_has_permissions_list->where('name', 'pos_setting')->first();

                        $hrm_setting_permission_active = $role_has_permissions_list->where('name', 'hrm_setting')->first();

                        $barcode_setting_active = $role_has_permissions_list->where('name', 'barcode_setting')->first();

                        $language_setting_active = $role_has_permissions_list->where('name', 'language_setting')->first();

                        $reward_point_setting_permission_active = $role_has_permissions_list->where('name', 'reward_point_setting')->first();

                        $invoice_setting_permission_active = $role_has_permissions_list->where('name', 'invoice_setting')->first();

                        $invoice_create_edit_delete_permission_active = $role_has_permissions_list->where('name', 'invoice_create_edit_delete')->first();

                        $discount_plan_permission_active = $role_has_permissions_list->where('name', 'discount_plan')->first();

                        $discount_permission_active = $role_has_permissions_list->where('name', 'discount')->first();

                        $custom_field_permission_active = $role_has_permissions_list->where('name', 'custom_field')->first();
                    ?>
                    @if ($invoice_setting_permission_active)
                        <li id="invoice-menu"><a href="{{route('settings.invoice.index')}}">{{__('db.Invoice Settings')}}</a></li>
                    @endif
                    <!-- @if(\Auth::user()->role_id <= 2)
                    <li id="role-menu"><a href="{{route('role.index')}}">{{__('db.Role Permission')}}</a></li>
                    <li><a href="{{route('smstemplates.index')}}">{{__('db.SMS Template')}}</a></li>
                    @endif -->
                    <!-- @if($discount_plan_permission_active)
                    <li id="discount-plan-list-menu"><a href="{{route('discount-plans.index')}}">{{__('db.Discount Plan')}}</a></li>
                    @endif -->
                    @if($all_notification_permission_active)
                    <li id="notification-list-menu">
                        <a href="{{route('notifications.index')}}">{{__('db.All Notification')}}</a>
                    </li>
                    @endif
                    @if($warehouse_permission_active)
                    <li id="warehouse-menu"><a href="{{route('warehouse.index')}}">{{__('db.Warehouse')}}</a></li>
                    @endif
                    <!-- @if(\Auth::user()->role_id <= 2)
                    <li id="table-menu"><a href="{{route('tables.index')}}">{{__('db.Tables')}}</a></li>
                    @endif -->
                    <!-- @if($customer_group_permission_active)
                    <li id="customer-group-menu"><a href="{{route('customer_group.index')}}">{{__('db.Customer Group')}}</a></li>
                    @endif -->
                    @if($brand_permission_active)
                    <li id="brand-menu"><a href="{{route('brand.index')}}">{{__('db.Brand')}}</a></li>
                    @endif
                    @if($unit_permission_active)
                    <li id="unit-menu"><a href="{{route('unit.index')}}">{{__('db.Unit')}}</a></li>
                    @endif
                    @if($currency_permission_active)
                    <li id="currency-menu"><a href="{{route('currency.index')}}">{{__('db.Currency')}}</a></li>
                    @endif
                    @if($tax_permission_active)
                    <li id="tax-menu"><a href="{{route('tax.index')}}">{{__('db.Tax')}}</a></li>
                    @endif
                    <li id="user-menu"><a href="{{route('user.profile', ['id' => Auth::id()])}}">{{__('db.User Profile')}}</a></li>
                    <li id="account-setting-menu"><a href="{{route('setting.account')}}">Account Settings</a></li>
                    <!-- @if($create_sms_permission_active)
                    <li id="create-sms-menu"><a href="{{route('setting.createSms')}}">{{__('db.Create SMS')}}</a></li>
                    @endif -->
                    @if($backup_database_permission_active)
                    <li><a href="{{route('setting.backup')}}">{{__('db.Backup Database')}}</a></li>
                    @endif
                    @if($general_setting_permission_active)
                    <li id="general-setting-menu"><a href="{{route('setting.general')}}">{{__('db.General Setting')}}</a></li>
                    @endif
                    @if($mail_setting_permission_active)
                    <li id="mail-setting-menu"><a href="{{route('setting.mail')}}">{{__('db.Mail Setting')}}</a></li>
                    @endif
                    <!-- @if($sms_setting_permission_active)
                    <li id="sms-setting-menu"><a href="{{route('setting.sms')}}">{{__('db.SMS Setting')}}</a></li>
                    @endif -->

                    <!-- @if($payment_gateway_setting_permission_active)
                    <li id="payment-gateway-setting-menu"><a href="{{route('setting.gateway')}}">{{__('db.Payment Gateways')}}</a></li>
                    @endif -->

                    @if($pos_setting_permission_active)
                    <li id="pos-setting-menu"><a href="{{route('setting.pos')}}">POS {{__('db.settings')}}</a></li>
                    @endif

                    @if ($language_setting_active)
                        <li id="languages"><a href="{{route('languages')}}"> {{__('db.Languages')}}</a></li>
                    @endif
                </ul>
            </li>
            <li><a target="_blank" href="https://www.notion.so/20ce6c72156e808c9cedd32f40e11807?v=20ce6c72156e8007b29d000cf7e770cc"> <i class="dripicons-information"></i><span>Help Center</span></a></li>
        </ul>
