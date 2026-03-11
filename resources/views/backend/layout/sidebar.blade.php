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
        height: 40px;
        padding: 8px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        justify-content: space-between;
        border-radius: 8px;
        color: #707070;
        font-weight: 500;
        font-size: 0.875rem;
        letter-spacing: 0.01em;
        text-decoration: none;
        border: 1px solid transparent;
        transition: background 0.16s ease, color 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    }

    /* Group icon and title together */
    #side-main-menu > li > a .menu-item-content {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* For items with arrows, allow content to flex */
    #side-main-menu > li > a[data-toggle="collapse"] .menu-item-content {
        flex: 1;
    }

    #side-main-menu > li > a i,
    #side-main-menu > li > a svg {
        font-size: 1rem;
        color: #707070;
        transition: color 0.16s ease;
        flex-shrink: 0;
    }

    #side-main-menu > li > a span:not(.collapse-arrow) {
        flex-shrink: 0;
    }

    /* Expanded state */
    #side-main-menu > li > a[aria-expanded="true"] {
        display: flex;
        height: 40px;
        padding: 8px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 8px;
        border: 1px solid #EFEFEF;
        background: #FFF;
        position: relative;
    }

    /* Active / current tab */
    #side-main-menu > li.active > a {
        display: flex;
        height: 40px;
        padding: 8px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        background: #ffffff;
        color: #000000;
        border-color: #efefef;
        box-shadow: 0 1px 1.5px rgba(44, 54, 53, 0.03);
    }

    /* Hover state */
    #side-main-menu > li > a:hover,
    #side-main-menu > li > a:focus {
        display: flex;
        flex-direction: row;
        height: 40px;
        padding: 8px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        background: #ffffff;
        color: #000000;
        border-color: #efefef;
        box-shadow: 0 1px 1.5px rgba(44, 54, 53, 0.03);
    }

    #side-main-menu > li.active > a i,
    #side-main-menu > li > a:hover i,
    #side-main-menu > li > a:focus i,
    #side-main-menu > li.active > a svg,
    #side-main-menu > li > a:hover svg,
    #side-main-menu > li > a:focus svg {
        color: #111827;
    }

    /* Collapse arrow */
    #side-main-menu li > a[data-toggle="collapse"] .collapse-arrow {
        display: inline-flex;
        align-items: center;
        transition: color 0.16s ease;
        color: #9ca3af;
        flex-shrink: 0;
        margin-left: 0.5rem;
    }

    #side-main-menu li > a[data-toggle="collapse"] .collapse-arrow svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    #side-main-menu li > a[data-toggle="collapse"] .collapse-arrow-down {
        display: inline-flex;
    }

    #side-main-menu li > a[data-toggle="collapse"] .collapse-arrow-up {
        display: none;
    }

    #side-main-menu li > a[aria-expanded="true"][data-toggle="collapse"] .collapse-arrow-down {
        display: none;
    }

    #side-main-menu li > a[aria-expanded="true"][data-toggle="collapse"] .collapse-arrow-up {
        display: inline-flex;
    }

    /* Ensure only one arrow shows - hide any duplicates */
    #side-main-menu li > a[data-toggle="collapse"] .collapse-arrow {
        position: relative;
    }

    /* Remove any potential duplicate arrows */
    #side-main-menu li > a[data-toggle="collapse"]::after,
    #side-main-menu li > a[data-toggle="collapse"]::before {
        display: none !important;
        content: none !important;
    }


    #side-main-menu li > a[data-toggle="collapse"]:hover .collapse-arrow svg,
    #side-main-menu li.active > a[data-toggle="collapse"] .collapse-arrow svg {
        stroke: #111827;
    }

    /* Submenus - base styles */
    #side-main-menu ul.collapse,
    #side-main-menu ul.collapsing {
        padding: 0;
        margin: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    /* Only apply flex when shown */
    #side-main-menu ul.collapse.show {
        display: flex;
        flex-direction: column;
    }

    #side-main-menu ul.collapse.show li,
    #side-main-menu ul.collapsing li {
        position: relative;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    #side-main-menu ul.collapse li a,
    #side-main-menu ul.collapsing li a {
        display: flex;
        height: 40px;
        padding: 8px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        flex: 1;
        padding-left: 2.1rem;
        font-size: 0.85rem;
        color: #6a7282;
        border-radius: 0;
        transition: color 0.16s ease, background 0.16s ease;
    }

    #side-main-menu ul.collapse li a:hover {
        color: #111827;
        background: transparent;
        text-decoration: none;
    }

    #side-main-menu ul.collapse li.active,
    #side-main-menu ul.collapsing li.active {
        background: var(--bg-hover-100, #EFEFEF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        border-radius: 6px;
    }

    #side-main-menu ul.collapse li.active > a {
        color: #111827;
        font-weight: 500;
        text-decoration: none;
    }

    #side-main-menu>li.active>ul>li{
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }

    #side-main-menu li a{
        margin:0;
        border-bottom: 0;
        /* border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important; */
    }

    #side-main-menu>li.active{
        background: var(--bg-disabled-25, #FAFAFA);
        border-radius: 10px;
        border: 1px solid var(--border-normal-100, #EFEFEF);
        border-top: 0px !important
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
            <li class="{{ request()->is('dashboard') ? 'active' : '' }}"><a href="{{url('/dashboard')}}"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink: 0;">
  <path fill-rule="evenodd" clip-rule="evenodd" d="M3.95833 5.29167H1.95833C1.22167 5.29167 0.625 4.695 0.625 3.95833V1.95833C0.625 1.22167 1.22167 0.625 1.95833 0.625H3.95833C4.695 0.625 5.29167 1.22167 5.29167 1.95833V3.95833C5.29167 4.695 4.695 5.29167 3.95833 5.29167Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path fill-rule="evenodd" clip-rule="evenodd" d="M11.2917 5.29167H9.29167C8.555 5.29167 7.95833 4.695 7.95833 3.95833V1.95833C7.95833 1.22167 8.555 0.625 9.29167 0.625H11.2917C12.0283 0.625 12.625 1.22167 12.625 1.95833V3.95833C12.625 4.695 12.0283 5.29167 11.2917 5.29167Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path fill-rule="evenodd" clip-rule="evenodd" d="M3.95833 12.6237H1.95833C1.22167 12.6237 0.625 12.027 0.625 11.2904V9.29036C0.625 8.5537 1.22167 7.95703 1.95833 7.95703H3.95833C4.695 7.95703 5.29167 8.5537 5.29167 9.29036V11.2904C5.29167 12.027 4.695 12.6237 3.95833 12.6237Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M11.9583 8.99349H8.625" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M8.625 11.5911H11.9583" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Dashboard')}}</span></div></a></li>
            {{-- <li class="{{ $isActive('wholesale.index') ? 'active' : '' }}"><a href="{{ route('wholesale.index') }}"><div class="menu-item-content"><i class="dripicons-store" style="margin-right:0px !important;"></i><span>Wholesale</span></div></a></li> --}}
            <li class="{{ $isActive('digital-items.index') ? 'active' : '' }}"><a href="{{ route('digital-items.index', ['tab' => 'topups']) }}"><div class="menu-item-content"><i class="dripicons-cart" style="margin-right:0px !important;"></i><span>{{__('custom.Digital Items')}}</span></div></a></li>
            <li class="menu-section-title">{{__('custom.Core Modules')}}</li>
            <li class="{{ $staffHrActive ? 'active' : '' }}"><a href="#staff-hr" aria-expanded="{{ $staffHrActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="11" viewBox="0 0 16 11" fill="none" style="flex-shrink: 0;">
  <path d="M13.82 3.64111C14.3467 4.1678 14.3467 5.02172 13.82 5.54841C13.2933 6.0751 12.4394 6.0751 11.9127 5.54841C11.386 5.02172 11.386 4.1678 11.9127 3.64111C12.4394 3.11442 13.2933 3.11442 13.82 3.64111" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M9.42673 1.23324C10.2377 2.04423 10.2377 3.3591 9.42673 4.17009C8.61575 4.98108 7.30087 4.98108 6.48988 4.17009C5.67889 3.35911 5.67889 2.04423 6.48988 1.23324C7.30087 0.422253 8.61574 0.422253 9.42673 1.23324" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M4.00399 3.64111C4.53067 4.1678 4.53067 5.02172 4.00399 5.54841C3.4773 6.0751 2.62337 6.0751 2.09669 5.54841C1.57 5.02172 1.57 4.1678 2.09669 3.64111C2.62337 3.11442 3.4773 3.11442 4.00399 3.64111" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M15.2917 9.95983V9.22917C15.2917 8.3085 14.5457 7.5625 13.625 7.5625H13.091" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M0.625 9.95983V9.22917C0.625 8.3085 1.371 7.5625 2.29167 7.5625H2.82567" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M11.5177 9.95926V8.89193C11.5177 7.60326 10.473 6.55859 9.18433 6.55859H6.73167C5.443 6.55859 4.39833 7.60326 4.39833 8.89193V9.95926" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Staff')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="staff-hr" class="collapse {{ $staffHrActive ? 'show' : '' }} list-unstyled ">
                <li id="employee-menu" class="{{ $isActive('employees.index') ? 'active' : '' }}"><a href="{{route('employees.index')}}">{{__('custom.Employees')}}</a></li>
                <li id="dept-menu" class="{{ $isActive('departments.index') ? 'active' : '' }}"><a href="{{route('departments.index')}}">{{__('custom.Departments')}}</a></li>
                <li id="payroll-menu" class="{{ $isActive('payroll.index') ? 'active' : '' }}"><a href="{{route('payroll.index')}}">{{__('custom.Payroll')}}</a></li>
            </ul>
            </li>
            <?php
                $customer_index_permission_active = $role_has_permissions_list->where('name', 'customers-index')->first();
                $supplier_index_permission_active = $role_has_permissions_list->where('name', 'suppliers-index')->first();
            ?>
            @if($customer_index_permission_active || $supplier_index_permission_active)
            <li class="{{ $businessContactsActive ? 'active' : '' }}"><a href="#business-contacts" aria-expanded="{{ $businessContactsActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none" style="flex-shrink: 0;">
  <path fill-rule="evenodd" clip-rule="evenodd" d="M11.2961 11.9632H1.95889C1.2222 11.9632 0.625 11.366 0.625 10.6294V4.62686C0.625 3.89017 1.2222 3.29297 1.95889 3.29297H11.2961C12.0328 3.29297 12.63 3.89017 12.63 4.62686V10.6294C12.63 11.366 12.0328 11.9632 11.2961 11.9632Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M9.29528 11.9631V1.95889C9.29528 1.2222 8.69808 0.625 7.96139 0.625H5.29361C4.55692 0.625 3.95972 1.2222 3.95972 1.95889V11.9631" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Contacts')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="business-contacts" class="collapse {{ $businessContactsActive ? 'show' : '' }} list-unstyled ">
                @if($customer_index_permission_active)
                <li id="customer-list-menu" class="{{ $isActive('customer.index') ? 'active' : '' }}"><a href="{{route('customer.index')}}">{{__('custom.Customers')}}</a></li>
                @endif
                @if($supplier_index_permission_active)
                <li id="supplier-list-menu" class="{{ $isActive('supplier.index') ? 'active' : '' }}"><a href="{{route('supplier.index')}}">{{__('custom.Suppliers')}}</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
                $index_permission_active = $role_has_permissions_list->where('name', 'products-index')->first();
                $category_permission_active = $role_has_permissions_list->where('name', 'category')->first();
            ?>
            @if($category_permission_active || $index_permission_active)
            <li class="{{ $productsMenuActive ? 'active' : '' }}"><a href="#products-menu" aria-expanded="{{ $productsMenuActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink: 0;">
  <path d="M2.66667 4.66797V3.33464C2.66667 2.96645 2.96514 2.66797 3.33333 2.66797H12.6667C13.0349 2.66797 13.3333 2.96645 13.3333 3.33464V4.66797" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path fill-rule="evenodd" clip-rule="evenodd" d="M13.3333 4.66797H2.66667C2.29848 4.66797 2 4.96645 2 5.33464V12.668C2 13.4043 2.59695 14.0013 3.33333 14.0013H12.6667C13.403 14.0013 14 13.4043 14 12.668V5.33464C14 4.96645 13.7015 4.66797 13.3333 4.66797Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M10.6667 7.33203C10.6667 8.80479 9.47276 9.9987 8 9.9987C6.52724 9.9987 5.33333 8.80479 5.33333 7.33203" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Products')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="products-menu" class="collapse {{ $productsMenuActive ? 'show' : '' }} list-unstyled ">
                @if($index_permission_active)
                <li id="product-list-menu" class="{{ $isActive('products.index') ? 'active' : '' }}"><a href="{{route('products.index')}}">{{__('custom.Product List')}}</a></li>
                @endif
                @if($category_permission_active)
                <li id="category-menu" class="{{ $isActive('category.index') ? 'active' : '' }}"><a href="{{route('category.index')}}">{{__('custom.Product Categories')}}</a></li>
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
            <li class="{{ $inventoryActive ? 'active' : '' }}"><a href="#inventory-menu" aria-expanded="{{ $inventoryActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink: 0;">
  <path fill-rule="evenodd" clip-rule="evenodd" d="M6.09787 2.15237L14.1392 6.30277C14.3595 6.41647 14.4986 6.643 14.5003 6.89093C14.502 7.13886 14.366 7.36725 14.1472 7.48393L11.146 9.08459C10.7594 9.29082 10.2962 9.29407 9.90679 9.09326L1.86744 4.94153C1.64712 4.82784 1.50805 4.6013 1.50635 4.35338C1.50469 4.10545 1.64068 3.87705 1.85944 3.76038L4.86069 2.15971C5.24695 1.9546 5.70921 1.95186 6.09787 2.15237Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path fill-rule="evenodd" clip-rule="evenodd" d="M9.90879 2.15237L1.86744 6.30277C1.64712 6.41647 1.50805 6.643 1.50635 6.89093C1.50469 7.13886 1.64068 7.36725 1.85944 7.48393L4.86069 9.08459C5.24726 9.29082 5.71046 9.29407 6.09987 9.09326L14.1392 4.94153C14.3595 4.82784 14.4986 4.6013 14.5003 4.35338C14.502 4.10545 14.366 3.87705 14.1472 3.76038L11.146 2.15971C10.7597 1.9546 10.2975 1.95186 9.90879 2.15237Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M12.742 8.23438V10.8595C12.742 11.3522 12.4705 11.8048 12.0357 12.0366L8.63426 13.8527C8.24201 14.0619 7.77133 14.0619 7.37907 13.8527L3.97766 12.0366C3.54288 11.8048 3.27136 11.3522 3.27136 10.8595V8.23438" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M8.00333 14.0092V8.10938" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Inventory')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="inventory-menu" class="collapse {{ $inventoryActive ? 'show' : '' }} list-unstyled ">
                @if($transfer_index_permission_active)
                <li id="transfer-list-menu" class="{{ $isActive('transfers.index') ? 'active' : '' }}"><a href="{{route('transfers.index')}}">{{__('custom.Stock Transfer')}}</a></li>
                @endif
                @if($adjustment_active)
                <li id="adjustment-list-menu" class="{{ $isActive('qty_adjustment.index') ? 'active' : '' }}"><a href="{{route('qty_adjustment.index')}}">{{__('custom.Stock Adjustment')}}</a></li>
                @endif
                @if($product_qty_alert_active)
                <li id="qtyAlert-menu" class="{{ $isPathActive('report/qtyAlert') ? 'active' : '' }}"><a href="{{route('report.qtyAlert')}}">{{__('custom.Inventory Alerts')}}</a></li>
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
            <li class="{{ $salesActive ? 'active' : '' }}"><a href="#sales-menu" aria-expanded="{{ $salesActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="14" viewBox="0 0 12 14" fill="none" style="flex-shrink: 0;">
  <path d="M3.95972 11.9631H1.89219C1.55607 11.9632 1.23367 11.8297 0.995989 11.5921C0.758311 11.3544 0.624852 11.032 0.625 10.6959V1.89219C0.624852 1.55607 0.758311 1.23367 0.995989 0.995989C1.23367 0.758311 1.55607 0.624852 1.89219 0.625H7.96139C8.29751 0.624852 8.61992 0.758311 8.85759 0.995989C9.09527 1.23367 9.22873 1.55607 9.22858 1.89219V4.62667" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M3.94038 7.41127C3.32175 6.79264 3.32175 5.78964 3.94038 5.17101C4.55901 4.55237 5.56201 4.55237 6.18065 5.17101" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M3.29278 9.96238H2.62583" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M7.29444 2.62253H6.6275" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M5.96056 7.69141V12.2266C5.96132 12.8158 7.15496 13.2937 8.62833 13.2937C10.1017 13.2937 11.2954 12.8158 11.2961 12.2266V7.69141" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M11.2954 7.69211C11.2954 8.28131 10.1009 8.75922 8.62757 8.75922C7.1542 8.75922 5.96056 8.28131 5.96056 7.69211C5.96056 7.10215 7.15572 6.625 8.62833 6.625C10.1009 6.625 11.2954 7.10291 11.2961 7.69211" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M5.96094 9.96094C5.96094 10.5501 7.15458 11.028 8.62795 11.028C10.1013 11.028 11.2957 10.5501 11.2957 9.96094" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Sales')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="sales-menu" class="collapse {{ $salesActive ? 'show' : '' }} list-unstyled ">
                @if($sale_index_permission_active)
                <li id="sale-list-menu" class="{{ $isActive('sales.index') ? 'active' : '' }}"><a href="{{route('sales.index')}}">{{__('custom.Sales List')}}</a></li>
                @endif
                @if($coupon_permission_active)
                <li id="coupon-menu" class="{{ $isActive('coupons.index') ? 'active' : '' }}"><a href="{{route('coupons.index')}}">{{__('custom.Coupons')}}</a></li>
                @endif
                @if($sale_return_index_permission_active)
                <li id="sale-return-menu" class="{{ $isActive('return-sale.index') ? 'active' : '' }}"><a href="{{route('return-sale.index')}}">{{__('custom.Sales Refunds')}}</a></li>
                @endif
            </ul>
            </li>
            @endif
            <li class="{{ $digitalWalletActive ? 'active' : '' }}"><a href="#digital-wallet" aria-expanded="{{ $digitalWalletActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none" style="flex-shrink: 0;">
  <path d="M9.96222 2.62583V1.95889C9.96222 1.2222 9.36502 0.625 8.62833 0.625H2.29236C1.3715 0.625 0.625 1.3715 0.625 2.29236V10.2957C0.625 11.2166 1.3715 11.9631 2.29236 11.9631H10.9626C11.8835 11.9631 12.63 11.2166 12.63 10.2957V3.95972C12.63 3.22304 12.0328 2.62583 11.2961 2.62583H0.625" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M9.96222 7.29441H8.62833" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Digital Wallet')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="digital-wallet" class="collapse {{ $digitalWalletActive ? 'show' : '' }} list-unstyled ">
                <li id="wallet-overview-menu" class="{{ $isActive('wallet.index') ? 'active' : '' }}"><a href="{{route('wallet.index')}}">{{__('custom.Wallet Overview')}}</a></li>
                <li id="wallet-transactions-menu" class="{{ $isActive('wallet.transactions') ? 'active' : '' }}"><a href="{{route('wallet.transactions')}}">{{__('custom.Wallet Transaction')}}</a></li>
            </ul>
            </li>
            <?php
                $purchase_index_permission_active = $role_has_permissions_list->where('name', 'purchases-index')->first();
                $purchase_return_index_permission_active = $role_has_permissions_list->where('name', 'purchase-return-index')->first();
            ?>
            @if($purchase_index_permission_active || $purchase_return_index_permission_active)
            <li class="{{ $purchasesMenuActive ? 'active' : '' }}"><a href="#purchases-menu" aria-expanded="{{ $purchasesMenuActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink: 0;">
  <path d="M8.46667 4.33333V3C8.46667 2.44772 8.01895 2 7.46667 2H5.2C4.64772 2 4.2 2.44772 4.2 3V4.33333" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <circle cx="4" cy="13.3333" r="1.33333" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <circle cx="11.3333" cy="13.3333" r="1.33333" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M14.6667 3.33203H14C13.2636 3.33203 12.6667 3.92898 12.6667 4.66536V10.6654C12.6667 11.4017 12.0697 11.9987 11.3333 11.9987H2" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <rect x="2" y="4.33203" width="8.66667" height="5.66667" rx="2" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Purchases')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="purchases-menu" class="collapse {{ $purchasesMenuActive ? 'show' : '' }} list-unstyled ">
                @if($purchase_index_permission_active)
                <li id="purchase-list-menu" class="{{ $isActive('purchases.index') ? 'active' : '' }}"><a href="{{route('purchases.index')}}">{{__('custom.Purchases List')}}</a></li>
                @endif
                @if($purchase_return_index_permission_active)
                <li id="purchase-refund-menu" class="{{ $isActive('return-purchase.index') ? 'active' : '' }}"><a href="{{route('return-purchase.index')}}">{{__('custom.Purchase Refunds')}}</a></li>
                @endif
            </ul>
            </li>
            @endif
            <?php
                $expense_index_permission_active = $role_has_permissions_list->where('name', 'expenses-index')->first();
                $income_index_permission_active = $role_has_permissions_list->where('name', 'incomes-index')->first();
            ?>
            @if($expense_index_permission_active || $income_index_permission_active)
            <li class="{{ $transactionsActive ? 'active' : '' }}"><a href="#transactions-menu" aria-expanded="{{ $transactionsActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink: 0;">
  <path d="M7.83333 11.3333V10.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M9.49133 6.66667C9.448 6.016 8.91133 5.5 8.25 5.5H7.33667C6.69 5.5 6.16667 6.024 6.16667 6.67C6.16667 7.20667 6.532 7.67467 7.052 7.80533L8.614 8.19733C9.13467 8.328 9.49933 8.796 9.49933 9.33267C9.49933 9.97933 8.97533 10.5027 8.32933 10.5027H7.416C6.75333 10.5027 6.21667 9.98533 6.174 9.33333" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M3.91333 3.91337C4.95933 2.86737 6.40467 2.2207 8.00133 2.2207C11.194 2.2207 13.7827 4.80804 13.7827 7.99937C13.7827 8.4447 13.7273 8.8767 13.632 9.29337" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M12.738 8.40039L13.7827 9.44506L14.8273 8.40039" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M12.0867 12.0851C11.0407 13.1311 9.59533 13.7777 7.99867 13.7777C4.806 13.7777 2.21733 11.1904 2.21733 7.99908C2.21733 7.55374 2.27267 7.12174 2.368 6.70508" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M3.262 7.5974L2.21733 6.55273L1.17267 7.5974" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Transactions')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="transactions-menu" class="collapse {{ $transactionsActive ? 'show' : '' }} list-unstyled ">
                @if($income_index_permission_active)
                <li id="income-list-menu" class="{{ $isActive('incomes.index') ? 'active' : '' }}"><a href="{{route('incomes.index')}}">{{__('custom.Income List')}}</a></li>
                @endif
                @if($expense_index_permission_active)
                <li id="expense-list-menu" class="{{ $isActive('expenses.index') ? 'active' : '' }}"><a href="{{route('expenses.index')}}">{{__('custom.Expense List')}}</a></li>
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
            <li class="{{ $financeActive ? 'active' : '' }}"><a href="#finance-menu" aria-expanded="{{ $financeActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink: 0;">
  <path d="M1.83567 10.217C2.933 11.6743 4.671 12.625 6.625 12.625C9.925 12.625 12.625 9.925 12.625 6.625C12.625 3.325 9.925 0.625 6.625 0.625" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M1.83567 10.217C1.07967 9.213 0.625 7.971 0.625 6.625C0.625 3.325 3.325 0.625 6.625 0.625" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M6.45833 3.29297V4.1263" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M6.45833 9.95833V9.125" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M8.11633 5.29167C8.073 4.641 7.53633 4.125 6.875 4.125H5.96167C5.315 4.125 4.79167 4.649 4.79167 5.295C4.79167 5.83167 5.157 6.29967 5.677 6.43033L7.239 6.82233C7.75967 6.953 8.12433 7.421 8.12433 7.95767C8.12433 8.60433 7.60033 9.12767 6.95433 9.12767H6.041C5.37833 9.12767 4.84167 8.61033 4.799 7.95833" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Finance')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="finance-menu" class="collapse {{ $financeActive ? 'show' : '' }} list-unstyled ">
                @if($money_transfer_permission_active)
                <li id="money-transfer-menu" class="{{ $isActive('money-transfers.index') ? 'active' : '' }}"><a href="{{route('money-transfers.index')}}">{{__('custom.Money Transfer')}}</a></li>
                @endif
                @if($tax_permission_active)
                <li id="tax-menu" class="{{ $isActive('tax.index') ? 'active' : '' }}"><a href="{{route('tax.index')}}">{{__('custom.Tax Management')}}</a></li>
                @endif
                @if($balance_sheet_permission_active)
                <li id="balance-sheet-menu" class="{{ $isActive('accounts.balancesheet') ? 'active' : '' }}"><a href="{{route('accounts.balancesheet')}}">{{__('custom.Account Charts')}}</a></li>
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
            <li class="menu-section-title">{{__('custom.Insights')}}</li>
            @if($profit_loss_active || $best_seller_active || $warehouse_report_active || $warehouse_stock_report_active || $product_report_active || $daily_sale_active || $monthly_sale_active || $daily_purchase_active || $monthly_purchase_active || $purchase_report_active || $sale_report_active || $sale_report_chart_active || $payment_report_active || $product_expiry_report_active || $product_qty_alert_active || $dso_report_active || $user_report_active || $biller_report_active || $customer_report_active || $supplier_report_active || $due_report_active || $supplier_due_report_active)
            <li class="{{ $reportActive ? 'active' : '' }}"><a href="#report" aria-expanded="{{ $reportActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink: 0;">
  <path fill-rule="evenodd" clip-rule="evenodd" d="M4.66667 14H11.3333C12.4379 14 13.3333 13.1046 13.3333 12V5.58111C13.3333 5.05068 13.1226 4.54197 12.7475 4.1669L11.1664 2.58579C10.7914 2.21071 10.2827 2 9.75222 2H4.66667C3.5621 2 2.66667 2.89543 2.66667 4V12C2.66667 13.1046 3.5621 14 4.66667 14Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M10.6667 11.3333H5.33333" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M10.6667 9.0013H5.33333" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M7.33333 6.66536H5.33333" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M13.3333 5.66667H11C10.2636 5.66667 9.66667 5.06971 9.66667 4.33333V2" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Reports')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
            <ul id="report" class="collapse {{ $reportActive ? 'show' : '' }} list-unstyled ">
                @if($profit_loss_active)
                <li id="profit-loss-report-menu">
                {!! Form::open(['route' => 'report.profitLoss', 'method' => 'post', 'id' => 'profitLoss-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <a id="profitLoss-link" href="">{{__('custom.Summary Report')}}</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($daily_sale_active || $monthly_sale_active || $sale_report_active || $sale_report_chart_active)
                <li id="sales-report-menu">
                <a href="{{url('report/sales-reports')}}">{{__('custom.Sales Report')}}</a>
                </li>
                @endif
                @if($daily_purchase_active || $monthly_purchase_active || $purchase_report_active)
                <li id="purchase-reports-menu">
                <a href="{{url('report/purchase-reports')}}">{{__('custom.Purchases Report')}}</a>
                </li>
                @endif
                @if($payment_report_active)
                <li id="payment-report-menu">
                {!! Form::open(['route' => 'report.paymentByDate', 'method' => 'post', 'id' => 'payment-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <a id="payment-report-link" href="">{{__('custom.Payment Report')}}</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($product_report_active)
                <li id="product-report-menu">
                {!! Form::open(['route' => 'report.product', 'method' => 'get', 'id' => 'product-report-form']) !!}
                <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
                <input type="hidden" name="end_date" value="{{date('Y-m-d')}}" />
                <input type="hidden" name="warehouse_id" value="0" />
                <a id="report-link" href="">{{__('custom.Product Report')}}</a>
                {!! Form::close() !!}
                </li>
                @endif
                @if($customer_report_active)
                <li id="customer-report-menu">
                <a href="{{route('report.customer')}}">{{__('custom.Customer Report')}}</a>
                </li>
                @endif
                @if($supplier_report_active)
                <li id="supplier-report-menu">
                    <a href="{{route('report.supplier')}}">{{__('custom.Supplier Report')}}</a>
                </li>
                @endif
                @if($warehouse_stock_report_active)
                <li id="warehouse-stock-report-menu">
                <a href="{{route('report.warehouseStock')}}">{{__('custom.Location & Stock')}}</a>
                </li>
                @endif
                @if($user_report_active)
                <li id="user-report-menu">
                <a href="{{route('report.user')}}">{{__('custom.Staff Performances')}}</a>
                </li>
                @endif
                @if($dso_report_active)
                <li id="daily-sale-objective-menu">
                    <a href="{{route('report.dailySaleObjective')}}">{{__('custom.Daily Objectives')}}</a>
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
                        <li><a href="{{url('addon-list')}}" id="addon-list"><div class="menu-item-content"><i class="dripicons-flag"></i><span>{{__('db.Addons')}}</span></div></a></li>
                    @endif
                    @if(in_array('manufacturing',explode(',',$general_setting->modules)))
                    <li>
                        <a href="#manufacturing" aria-expanded="false" data-toggle="collapse"><div class="menu-item-content"><i class="fa fa-industry"></i><span>{{__('db.Manufacturing')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
                        <ul id="manufacturing" class="collapse list-unstyled ">
                            <li id="production-list-menu"><a href="{{route('productions.index')}}">{{__('db.Production List')}}</a></li>
                            <li id="production-create-menu"><a href="{{route('productions.create')}}">{{__('db.Add Production')}}</a></li>
                        </ul>
                    </li>
                    @endif
                    @if (in_array('woocommerce',explode(',',$general_setting->modules)))
                        <li><a href="{{route('woocommerce.index')}}"><div class="menu-item-content"><i class="fa fa-wordpress"></i><span>WooCommerce</span></div></a></li>
                    @endif
                    @if(in_array('ecommerce',explode(',',$general_setting->modules)))
                    <li><a href="#ecommerce" aria-expanded="false" data-toggle="collapse"><div class="menu-item-content"><i class="dripicons-shopping-bag"></i><span>{{__('custom.eCommerce')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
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

            <li class="menu-section-title">{{__('custom.System')}}</li>
            <li class="{{ $settingActive ? 'active' : '' }}"><a href="#setting" aria-expanded="{{ $settingActive ? 'true' : 'false' }}" data-toggle="collapse"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink: 0;">
  <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2155 9.20448L13.2481 9.19633C13.6934 9.08497 14.0058 8.68482 14.0058 8.22578V7.7868C14.0058 7.32775 13.6934 6.9276 13.2481 6.81625L13.2154 6.80807C12.8759 6.723 12.5967 6.48212 12.4629 6.15871C12.329 5.83529 12.3563 5.46759 12.5364 5.16746L12.5501 5.14457C12.7893 4.75028 12.7285 4.24365 12.4029 3.91712L12.0925 3.60671C11.7679 3.2821 11.264 3.22007 10.8704 3.45624L10.8415 3.47358C10.5414 3.65363 10.1737 3.68083 9.85037 3.54691C9.52704 3.41298 9.28629 3.13376 9.2014 2.79424L9.19325 2.76164C9.08189 2.31631 8.68175 2.00391 8.2227 2.00391H7.78372C7.32466 2.00391 6.92452 2.31631 6.81316 2.76166L6.80499 2.79434C6.71992 3.13386 6.47904 3.41301 6.15563 3.54687C5.83221 3.68073 5.46451 3.65346 5.16438 3.47337L5.14148 3.45963C4.74718 3.22043 4.24055 3.28121 3.91402 3.60688L3.60362 3.91728C3.279 4.24183 3.21694 4.74566 3.45309 5.13928L3.47017 5.16776C3.65027 5.46789 3.67754 5.83559 3.54369 6.15901C3.40984 6.48242 3.13069 6.72331 2.79116 6.80838L2.75859 6.81653C2.31326 6.92787 2.00083 7.328 2.00083 7.78704V8.22608C2.00083 8.68504 2.31309 9.08515 2.75834 9.19648L2.7907 9.20458C3.13027 9.28945 3.40956 9.53018 3.54361 9.85351C3.67765 10.1768 3.65059 10.5446 3.47067 10.8448L3.45337 10.8736C3.21721 11.2672 3.27923 11.7711 3.60381 12.0957L3.91424 12.4061C4.23872 12.7307 4.74248 12.7928 5.13605 12.5567L5.16465 12.5395C5.46478 12.3594 5.83249 12.3321 6.15591 12.466C6.47933 12.5998 6.72021 12.879 6.80529 13.2185L6.81344 13.2511C6.92478 13.6965 7.3249 14.0089 7.78395 14.0089H8.22299C8.68196 14.0089 9.08205 13.6966 9.19339 13.2514L9.20148 13.219C9.28634 12.8794 9.52707 12.6001 9.8504 12.4661C10.1737 12.3321 10.5415 12.3591 10.8417 12.5391L10.8705 12.5564C11.2641 12.7925 11.768 12.7305 12.0926 12.4059L12.403 12.0955C12.7276 11.771 12.7897 11.2672 12.5536 10.8737L12.5364 10.8451C12.3563 10.5449 12.3291 10.1772 12.4629 9.85383C12.5968 9.53041 12.876 9.28954 13.2155 9.20448Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <circle cx="8.00324" cy="8.00628" r="1.38519" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Settings')}}</span></div><span class="collapse-arrow"><span class="collapse-arrow-down"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="collapse-arrow-up"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span></a>
                <ul id="setting" class="collapse {{ $settingActive ? 'show' : '' }} list-unstyled ">
                    <?php
                        $general_setting_permission_active = $role_has_permissions_list->where('name', 'general_setting')->first();
                        $backup_database_permission_active = $role_has_permissions_list->where('name', 'backup_database')->first();
                        $mail_setting_permission_active = $role_has_permissions_list->where('name', 'mail_setting')->first();
                        $payment_gateway_setting_permission_active = $role_has_permissions_list->where('name', 'payment_gateway_setting')->first();
                        $pos_setting_permission_active = $role_has_permissions_list->where('name', 'pos_setting')->first();
                        $invoice_setting_permission_active = $role_has_permissions_list->where('name', 'invoice_setting')->first();
                    ?>
                    <li id="account-setting-menu"><a href="{{route('setting.account')}}">{{__('custom.Account Settings')}}</a></li>
                    <li id="business-setting-menu"><a href="{{route('setting.business')}}">{{__('custom.Business Settings')}}</a></li>
                    <!-- @if($general_setting_permission_active)
                    <li id="general-setting-menu"><a href="{{route('setting.general')}}">General Settings</a></li>
                    @endif -->
                    @if($invoice_setting_permission_active || $pos_setting_permission_active)
                    <li id="invoice-pos-menu">
                        @if($invoice_setting_permission_active && $pos_setting_permission_active)
                        <a href="{{route('settings.invoice.index')}}">{{__('custom.Invoice & POS Settings')}}</a>
                        @elseif($invoice_setting_permission_active)
                        <a href="{{route('settings.invoice.index')}}">{{__('custom.Invoice Settings')}}</a>
                        @elseif($pos_setting_permission_active)
                        <a href="{{route('setting.pos')}}">{{__('custom.POS Settings')}}</a>
                        @endif
                    </li>
                    @endif
                    <!-- @if($payment_gateway_setting_permission_active)
                    <li id="payment-gateway-setting-menu"><a href="{{route('setting.gateway')}}">Payment & Wallet</a></li>
                    @endif -->
                    <li id="shipping-logistics-menu" style="display:none;"><a href="#">Shipping & Logistics</a></li>
                    @if($mail_setting_permission_active)
                    <li id="mail-setting-menu"><a href="{{route('setting.mail')}}">{{__('custom.Mail Settings')}}</a></li>
                    @endif
                    <li id="role-menu"><a href="{{route('role.index')}}">{{__('custom.Role Permission')}}</a></li>
                    @if($backup_database_permission_active)
                    <li><a href="{{route('setting.backup')}}">{{__('custom.Backup Database')}}</a></li>
                    @endif
                </ul>
            </li>
            <li class="{{ $isPathActive('help-center') ? 'active' : '' }}"><a href="{{ route('help-center.index') }}"><div class="menu-item-content"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink: 0;">
  <path d="M8 14C11.3137 14 14 11.3137 14 8C14 4.68629 11.3137 2 8 2C4.68629 2 2 4.68629 2 8C2 11.3137 4.68629 14 8 14Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M6.25402 6.19878C6.39508 5.79778 6.67351 5.45964 7.03999 5.24426C7.40647 5.02887 7.83735 4.95014 8.25632 5.02201C8.67529 5.09387 9.05531 5.31169 9.32906 5.6369C9.60282 5.9621 9.75265 6.37369 9.75202 6.79878C9.75202 7.99878 7.95202 8.59878 7.95202 8.59878" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M8 11H8.006" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
</svg><span>{{__('custom.Help Center')}}</span></div></a></li>
        </ul>
