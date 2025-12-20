@extends('backend.layout.main')
@section('content')
<style>
    .report-section-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        letter-spacing: 1px;
        color: #4a4a4a;
        text-align: center;
    }
    .report-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 24px rgba(44,62,80,0.08), 0 1.5px 4px rgba(44,62,80,0.03);
        transition: box-shadow 0.2s;
        margin-bottom: 2rem;
    }
    .report-card:hover {
        box-shadow: 0 8px 32px rgba(44,62,80,0.16), 0 3px 8px rgba(44,62,80,0.06);
    }
    .report-card .card-body {
        padding: 2rem 1.5rem 1.5rem 1.5rem;
    }
    .report-icon {
        font-size: 2.2rem;
        margin-bottom: 0.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        width: 3.5rem;
        height: 3.5rem;
        color: #fff;
        padding: 0;
    }
    .icon-purchase { background: #6c63ff; }
    .icon-sale { background: #00b894; }
    .icon-sale-return { background: #fdcb6e; color: #fff; }
    .icon-purchase-return { background: #0984e3; }
    .icon-profit { background: #00b894; }
    .icon-expense { background: #d63031; }
    .icon-income { background: #00b894; }
    .icon-payroll { background: #636e72; }
    .report-metric-label {
        font-size: 1.1rem;
        font-weight: 500;
        color: #636e72;
    }
    .report-metric-value {
        font-size: 1.4rem;
        font-weight: 700;
        color: #222f3e;
    }
    .net-profit {
        color: #00b894;
    }
    .net-loss {
        color: #d63031;
    }
    
    /* Mobile View Styles - Navbar */
    @media (max-width: 768px) {
        /* Main Navbar - Mobile Fixes - Single Row */
        header.container-fluid {
            height: 56px;
            min-height: 56px;
            padding: 8px 12px;
            flex-wrap: nowrap;
            overflow: hidden;
        }
        
        nav.navbar {
            width: 100%;
            flex-wrap: nowrap;
            gap: 6px;
            align-items: center;
            overflow: hidden;
        }
        
        nav.navbar > .d-flex {
            flex: 0 0 auto;
            min-width: 0;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        
        nav.navbar > .d-flex .menu-btn {
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            padding: 0;
        }
        
        nav.navbar > .d-flex .menu-btn i {
            font-size: 14px;
        }
        
        /* Mobile Logo - appears beside hamburger */
        nav.navbar > .d-flex .navbar-logo-mobile {
            display: block !important;
            flex-shrink: 0;
            height: 32px;
            width: auto;
            max-width: 100px;
            margin-left: 0;
            text-decoration: none;
        }
        
        nav.navbar > .d-flex .navbar-logo-mobile img {
            height: 100%;
            width: auto;
            max-height: 32px;
            object-fit: contain;
            display: block;
        }
        
        nav.navbar > .d-flex .navbar-logo-mobile span {
            display: block;
            line-height: 32px;
        }
        
        nav.navbar > .d-flex .ml-3 {
            display: none !important;
        }
        
        nav.navbar .nav-menu {
            flex: 0 0 auto;
            width: auto;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 0;
            flex-wrap: nowrap;
            margin-left: auto;
            overflow: visible;
        }
        
        nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            padding: 0;
        }
        
        nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) i {
            font-size: 13px;
        }
        
        nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) svg {
            width: 14px;
            height: 14px;
        }
        
        nav.navbar .nav-menu .btn-pos {
            height: 28px;
            padding: 0 8px;
            font-size: 11px;
            flex-shrink: 0;
        }
        
        nav.navbar .nav-menu .btn-pos span {
            display: none;
        }
        
        nav.navbar .nav-menu .btn-pos svg {
            width: 14px;
            height: 14px;
        }
        
        nav.navbar .nav-menu .dropdown > a {
            height: 28px;
            padding: 0 8px;
            font-size: 11px;
            flex-shrink: 0;
            white-space: nowrap;
        }
        
        nav.navbar .nav-menu .dropdown > a svg {
            width: 12px;
            height: 12px;
            margin-left: 2px;
        }
        
        nav.navbar .nav-menu .nav-item.dropdown > a {
            padding: 0 6px;
            font-size: 11px;
            height: 28px;
            flex-shrink: 0;
            white-space: nowrap;
        }
        
        nav.navbar .nav-menu .nav-item.dropdown > a i {
            font-size: 12px;
            margin-right: 4px;
        }
        
        nav.navbar .nav-menu .nav-item.dropdown > a span {
            display: none;
        }
        
        nav.navbar .nav-menu .nav-item.dropdown > a .fa-angle-down {
            font-size: 10px;
            margin-left: 2px;
        }
        
        /* Hide "Add New" dropdown on mobile - it's a div.dropdown, not nav-item */
        nav.navbar .nav-menu > .dropdown {
            display: none !important;
        }
        
        /* Hide user profile dropdown on mobile - it's the last nav-item.dropdown */
        nav.navbar .nav-menu .nav-item.dropdown:last-child {
            display: none !important;
        }
        
        nav.navbar .dropdown-menu {
            position: absolute;
            right: 0;
            left: auto;
            margin-top: 8px;
            min-width: 180px;
            z-index: 1000;
        }
        
        /* Breadcrumb Section - Mobile */
        .breadcrumb-section {
            padding: 8px 16px !important;
            font-size: 11px !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            position: relative !important;
            z-index: 1 !important;
            width: 100% !important;
        }
        
        /* Ensure navbar doesn't overlap with breadcrumb */
        .page {
            padding-top: 0;
        }
        
        section {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
        
        header.container-fluid {
            position: relative;
            z-index: 100;
        }
        
        /* Prevent any overflow issues */
        nav.navbar * {
            box-sizing: border-box;
        }
        
        /* Ensure all navbar content fits in one row */
        @media (max-width: 480px) {
            nav.navbar > .d-flex .ml-3 {
                max-width: 60px;
                font-size: 11px;
            }
            
            nav.navbar .nav-menu {
                gap: 3px;
            }
            
            nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) {
                width: 26px;
                height: 26px;
            }
            
            nav.navbar .nav-menu .dropdown > a,
            nav.navbar .nav-menu .btn-pos,
            nav.navbar .nav-menu .nav-item.dropdown > a {
                height: 26px;
                padding: 0 6px;
                font-size: 10px;
            }
        }
    }
    
    @media (max-width: 767.98px) {
        .report-card .card-body { padding: 1.2rem 0.7rem; }
        .report-section-title { font-size: 1.2rem; }
        
        /* Mobile Header */
        .report-header {
            flex-direction: column !important;
            align-items: flex-start !important;
        }
        
        .report-header-title {
            width: 100% !important;
            margin-bottom: 16px !important;
        }
        
        .report-date-form {
            width: 100% !important;
        }
        
        .report-date-btn {
            width: 100% !important;
        }
        
        /* Mobile Cards - Stack vertically */
        .card-row {
            flex-direction: column !important;
        }
        
        .card-row > div {
            width: 100% !important;
            flex: none !important;
        }
    }
</style>
<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span style="color: #6a7282; font-weight: 500;">REPORTS</span>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">SUMMARY REPORT</span>
    </div>
    
    <!-- Report Header -->
    <div class="report-header" style="display: flex; padding: 20px; align-items: center; gap: 20px; align-self: stretch; background: #fff;">
        <h3 class="report-header-title" style="align-self: stretch; color: var(--text-black-900, #000); font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 28px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.56px; margin: 0; flex: 1 0 0;">{{__('db.Summary Report')}}</h3>
        {!! Form::open(['route' => 'report.profitLoss', 'method' => 'post', 'class' => 'report-date-form', 'style' => 'display: flex; align-items: center;']) !!}
        <button type="button" class="report-date-btn" id="report-date-btn" style="display: flex; height: 40px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; color: #030712; text-align: center; font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; cursor: pointer;">
            <span style="display: flex; width: 20px; height: 20px; justify-content: center; align-items: center; flex-shrink: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M6.25253 2.50195V5.00299" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M13.7557 2.50195V5.00299" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2.50098 7.92075H17.5072" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="2.50098" y="3.75195" width="15.0062" height="13.7557" rx="3" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="report-date-text">All Time</span>
        </button>
        <input type="text" class="daterangepicker-field form-control" value="{{$start_date}} To {{$end_date}}" required style="display: none;" />
                            <input type="hidden" name="start_date" value="{{$start_date}}" />
                            <input type="hidden" name="end_date" value="{{$end_date}}" />
        {{Form::close()}}
    </div>
    
    <div class="container-fluid" style="display: flex; padding: 20px; flex-direction: column; align-items: flex-start; gap: 20px; align-self: stretch; border-radius: 0px; border: 1px solid #EFEFEF;">
        @php
            // Set default values to prevent errors when arrays are empty
            $purchase_data = isset($purchase[0]) ? $purchase[0] : (object)['grand_total' => 0, 'paid_amount' => 0, 'tax' => 0, 'discount' => 0, 'shipping_cost' => 0];
            $sale_data = isset($sale[0]) ? $sale[0] : (object)['grand_total' => 0, 'paid_amount' => 0, 'tax' => 0, 'discount' => 0, 'shipping_cost' => 0];
            $return_data = isset($return[0]) ? $return[0] : (object)['grand_total' => 0, 'tax' => 0];
            $purchase_return_data = isset($purchase_return[0]) ? $purchase_return[0] : (object)['grand_total' => 0, 'tax' => 0];
            $expense = $expense ?? 0;
            $income = $income ?? 0;
            $payroll = $payroll ?? 0;
            $product_cost = $product_cost ?? 0;
            $product_tax = $product_tax ?? 0;
        @endphp

        <!-- Net Profit/Loss Card Section -->
        <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; align-self: stretch; border-radius: 16px; border: 1px solid #EFEFEF; background: #FFF;">
            <!-- Top Section -->
            <div style="display: flex; padding: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; align-self: stretch; border-bottom: 1px solid #E8E8E9; background: #F4FFF8;">
                <div style="display: flex; align-items: center; gap: 12px; width: 100%;">
                    <!-- Icon -->
                    <div style="width: 48px; height: 48px; aspect-ratio: 1/1; flex-shrink: 0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 52 52" fill="none" style="width: 100%; height: 100%; filter: drop-shadow(0 1px 1.5px rgba(22, 25, 36, 0.15));">
                            <g filter="url(#filter0_d_1617_133823)">
                                <rect x="1.60001" y="0.599609" width="48" height="48" rx="12" fill="white"/>
                                <path d="M42.5873 18.7296C42.5256 18.3456 42.2461 18.0327 41.8716 17.9282C36.8346 16.5057 31.6626 17.8886 28.2018 21.5836C28.9656 24.149 29.1169 26.8861 28.5872 29.5603V32.6621C39.1058 30.8935 37.0049 23.5281 42.1585 19.7147C42.4816 19.4982 42.649 19.1135 42.5873 18.7296Z" fill="#3DB365"/>
                                <path d="M9.45012 11.7025C9.06545 11.7594 8.74904 12.0351 8.64007 12.4084C8.53097 12.7816 8.6491 13.1842 8.94254 13.4394C14.5097 18.7612 10.4349 27.4862 24.6031 30.3276V36.7233C24.6558 38.0449 26.5431 38.0439 26.5952 36.7233V29.3578C28.8056 19.2725 19.7482 9.93687 9.45012 11.7025Z" fill="#3DB365"/>
                            </g>
                            <defs>
                                <filter id="filter0_d_1617_133823" x="6.10203e-06" y="-0.000390626" width="51.2" height="51.2" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                    <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                    <feMorphology radius="0.1" operator="dilate" in="SourceAlpha" result="effect1_dropShadow_1617_133823"/>
                                    <feOffset dy="1"/>
                                    <feGaussianBlur stdDeviation="0.75"/>
                                    <feComposite in2="hardAlpha" operator="out"/>
                                    <feColorMatrix type="matrix" values="0 0 0 0 0.0862745 0 0 0 0 0.0980392 0 0 0 0 0.141176 0 0 0 0.15 0"/>
                                    <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1617_133823"/>
                                    <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1617_133823" result="shape"/>
                                </filter>
                            </defs>
                        </svg>
                    </div>
                    <!-- Text Section -->
                    <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                        <div style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Net / Profit Loss</div>
                        <div style="align-self: stretch; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">
                            @php
                                $net_profit_loss = (($sale_data->grand_total-$sale_data->shipping_cost-$sale_data->tax) - ($product_cost-$product_tax) - ($return_data->grand_total-$return_data->tax) + ($purchase_return_data->grand_total-$purchase_return_data->tax) - $expense + $income);
                            @endphp
                            {{number_format((float)$net_profit_loss, $general_setting->decimal, '.', '')}}
                        </div>
                    </div>
                </div>
            </div>
            <!-- Bottom Section -->
            <div style="display: flex; padding: 16px; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch; background: #FAFAFA;">
                <div style="display: flex; align-items: flex-start; color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">
                    ({{__('db.Sale')}} {{number_format((float)($sale_data->grand_total), $general_setting->decimal, '.', '')}} - {{__('db.Shipping Cost')}} {{number_format((float)($sale_data->shipping_cost), $general_setting->decimal, '.', '')}}) - {{__('db.Tax')}} {{number_format((float)($sale_data->tax), $general_setting->decimal, '.', '')}}) - ({{__('db.Product Cost')}} {{number_format((float)($product_cost), $general_setting->decimal, '.', '')}} - {{__('db.Tax')}} {{number_format((float)($product_tax), $general_setting->decimal, '.', '')}}) - ("Returns" {{number_format((float)($return_data->grand_total), $general_setting->decimal, '.', '')}} - {{__('db.Tax')}} {{number_format((float)($return_data->tax), $general_setting->decimal, '.', '')}}) + ({{__('db.Purchase Return')}} {{number_format((float)($purchase_return_data->grand_total), $general_setting->decimal, '.', '')}} - {{__('db.Tax')}} {{number_format((float)($purchase_return_data->tax), $general_setting->decimal, '.', '')}}) - ({{__('db.Expense')}} {{number_format((float)($expense), $general_setting->decimal, '.', '')}}) + ({{__('db.Income')}} {{number_format((float)($income), $general_setting->decimal, '.', '')}})
                </div>
            </div>
        </div>
        
        <!-- Expenses Card Row -->
        <div class="card-row" style="display: flex; align-items: flex-start; gap: 20px; align-self: stretch;">
            <!-- Expenses Card -->
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; flex: 1 0 0; border-radius: 16px; border: 1px solid #EFEFEF; background: #FFF;">
                <!-- Top Section -->
                <div style="display: flex; padding: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; align-self: stretch; border-bottom: 1px solid #E8E8E9; background: #FFF;">
                    <div style="display: flex; align-items: center; gap: 12px; width: 100%;">
                        <!-- Icon -->
                        <div style="width: 40px; height: 40px; aspect-ratio: 1/1; flex-shrink: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                <rect width="40" height="40" rx="12" fill="#FEE9E9"/>
                                <path d="M31.7941 28.9247C31.5196 28.6501 31.0744 28.6501 30.7998 28.9247L30.1251 29.5994V25.6719C30.1251 25.2836 29.8102 24.9688 29.4219 24.9688C29.0336 24.9688 28.7188 25.2836 28.7188 25.6719V29.5994L28.0441 28.9247C27.7695 28.6501 27.3243 28.6501 27.0497 28.9247C26.7751 29.1993 26.7751 29.6445 27.0497 29.919L28.9247 31.7941C29.1993 32.0686 29.6445 32.0686 29.9191 31.7941L31.7941 29.919C32.0687 29.6445 32.0687 29.1993 31.7941 28.9247Z" fill="#E34E4E"/>
                                <path d="M11.9559 28.9247L11.2813 29.5994V25.6719C11.2813 25.2836 10.9664 24.9688 10.5781 24.9688C10.1898 24.9688 9.875 25.2836 9.875 25.6719V29.5994L9.20028 28.9247C8.92568 28.6501 8.48051 28.6501 8.20592 28.9247C7.93132 29.1993 7.93132 29.6445 8.20592 29.919L10.0809 31.7941C10.3555 32.0686 10.8007 32.0686 11.0753 31.7941L12.9503 29.919C13.2249 29.6445 13.2249 29.1993 12.9503 28.9247C12.6757 28.6501 12.2305 28.6501 11.9559 28.9247Z" fill="#E34E4E"/>
                                <path d="M20.5443 18.6152V20.606C20.9035 20.4121 21.1169 20.0542 21.174 19.7149C21.2148 19.4725 21.2314 18.8907 20.5443 18.6152Z" fill="#E34E4E"/>
                                <path d="M20 11.75C16.5106 11.75 13.6718 14.5888 13.6718 18.0781C13.6718 21.5675 16.5106 24.4063 20 24.4063C23.4893 24.4063 26.3281 21.5675 26.3281 18.0781C26.3281 14.5888 23.4893 11.75 20 11.75ZM22.3296 19.9096C22.2401 20.4416 21.9725 20.9352 21.576 21.2995C21.2795 21.5719 20.9293 21.7584 20.5443 21.8527V22.2969C20.5443 22.6205 20.2819 22.8828 19.9584 22.8828C19.6348 22.8828 19.3724 22.6205 19.3724 22.2969V21.9075C18.8815 21.8669 18.4776 21.7374 17.903 21.3616C17.6322 21.1844 17.5563 20.8213 17.7334 20.5504C17.9106 20.2796 18.2737 20.2036 18.5446 20.3808C18.8765 20.598 19.0892 20.6911 19.3724 20.7288V18.1545C18.9837 17.977 18.6943 17.8066 18.4573 17.6207C17.9621 17.2323 17.7361 16.5579 17.8674 15.8608C18.0107 15.1004 18.5398 14.4956 19.2481 14.2822C19.29 14.2696 19.3314 14.2581 19.3724 14.2474V13.8594C19.3724 13.5358 19.6348 13.2734 19.9584 13.2734C20.2819 13.2734 20.5443 13.5358 20.5443 13.8594V14.1824C21.1322 14.2807 21.5472 14.5689 21.7474 14.7987C21.96 15.0426 21.9345 15.4128 21.6905 15.6254C21.4477 15.8369 21.0799 15.8127 20.8669 15.5719C20.853 15.5577 20.7477 15.4557 20.5443 15.3856V17.3685C20.655 17.4097 20.7656 17.4495 20.8743 17.4879C21.9422 17.8654 22.5135 18.816 22.3296 19.9096Z" fill="#E34E4E"/>
                                <path d="M19.0191 16.0775C18.9698 16.339 19.0332 16.5827 19.1806 16.6983C19.2382 16.7435 19.3031 16.7878 19.3725 16.8312V15.5078C19.1678 15.651 19.0563 15.8801 19.0191 16.0775Z" fill="#E34E4E"/>
                                <path d="M30.0782 18.0782C30.0782 12.5122 25.566 8 20 8C14.434 8 9.92184 12.5122 9.92184 18.0782C9.92184 23.6442 14.434 28.1563 20 28.1563C25.566 28.1563 30.0782 23.6442 30.0782 18.0782ZM20 25.8126C15.7353 25.8126 12.2656 22.3429 12.2656 18.0782C12.2656 13.8134 15.7353 10.3438 20 10.3438C24.2647 10.3438 27.7344 13.8134 27.7344 18.0782C27.7344 22.3429 24.2647 25.8126 20 25.8126Z" fill="#E34E4E"/>
                            </svg>
                        </div>
                        <!-- Text Section -->
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                            <div style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Expenses</div>
                            <div style="align-self: stretch; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">
                                {{number_format((float)$expense, $general_setting->decimal, '.', '')}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom Section -->
                <div style="display: flex; height: 154px; padding: 16px; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch; background: #FAFAFA;">
                    <!-- Purchases Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Purchases</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_data->grand_total, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Paid Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Paid')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_data->paid_amount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Tax Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Tax')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_data->tax, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Discount Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Discount')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_data->discount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                </div>
            </div>
            
            <!-- Income Card -->
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; flex: 1 0 0; border-radius: 16px; border: 1px solid #EFEFEF; background: #FFF;">
                <!-- Top Section -->
                <div style="display: flex; padding: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; align-self: stretch; border-bottom: 1px solid #E8E8E9; background: #FFF;">
                    <div style="display: flex; align-items: center; gap: 12px; width: 100%;">
                        <!-- Icon -->
                        <div style="width: 40px; height: 40px; aspect-ratio: 1/1; flex-shrink: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                <rect width="40" height="40" rx="12" fill="#D8F9E0"/>
                                <path d="M11.1667 15.1342C10.6884 14.8579 10.077 15.022 9.80095 15.5C9.52467 15.9784 9.68872 16.5898 10.1668 16.8658C10.6449 17.1421 11.2565 16.978 11.5325 16.5C11.8088 16.0216 11.6448 15.4102 11.1667 15.1342Z" fill="#25BA48"/>
                                <path d="M30.6665 12.6667H29.8332V11.8333C29.8332 11.3728 29.4606 11 28.9999 11C28.5394 11 28.1665 11.3728 28.1665 11.8333V12.6667H27.3332C26.8727 12.6667 26.4999 13.0395 26.4999 13.5C26.4999 13.9607 26.8727 14.3333 27.3332 14.3333H28.1665V15.1667C28.1665 15.6272 28.5394 16 28.9999 16C29.4606 16 29.8332 15.6272 29.8332 15.1667V14.3333H30.6665C31.127 14.3333 31.4999 13.9607 31.4999 13.5C31.4999 13.0395 31.127 12.6667 30.6665 12.6667Z" fill="#25BA48"/>
                                <path d="M9.83321 10.3333C9.83321 10.7019 10.1313 11 10.4999 11C10.8683 11 11.1665 10.7019 11.1665 10.3333V9.66667H11.8332C12.2016 9.66667 12.4999 9.36858 12.4999 9C12.4999 8.6316 12.2016 8.33333 11.8332 8.33333H11.1665V7.66667C11.1665 7.29826 10.8683 7 10.4999 7C10.1313 7 9.83321 7.29826 9.83321 7.66667V8.33333H9.16654C8.79814 8.33333 8.49988 8.6316 8.49988 9C8.49988 9.36858 8.79814 9.66667 9.16654 9.66667H9.83321V10.3333Z" fill="#25BA48"/>
                                <path d="M14.7486 8.40208C15.4965 9.83016 15.9118 11.4067 16.0164 13H23.9836C24.0879 11.4069 24.5033 9.83016 25.2512 8.40208L25.4169 8.08568C25.5681 7.79721 25.509 7.44859 25.2696 7.22008C25.031 6.99157 24.6658 6.93512 24.3627 7.07946L21.7263 8.33762L20.5553 7.22008C20.2484 6.92712 19.7512 6.92712 19.4443 7.22008L18.2735 8.33762L15.637 7.07926C15.3332 6.93512 14.9704 6.99079 14.7302 7.22008C14.4908 7.44839 14.4316 7.79701 14.5829 8.08568L14.7486 8.40208Z" fill="#25BA48"/>
                                <path d="M24.2096 15H14.79L11.7866 18.5344C10.312 20.2706 9.49988 22.5181 9.49988 24.773C9.49988 29.7708 13.425 33 19.4998 33C25.5748 33 29.4999 29.7708 29.4999 24.773C29.4999 22.5181 28.6878 20.3204 27.2124 18.5842L24.2096 15ZM19.4916 22.7483C20.7642 22.7483 21.7993 23.7547 21.7993 24.9921C21.7993 25.9628 21.1582 26.7834 20.269 27.0954V27.7647C20.269 28.178 19.9251 28.5126 19.4998 28.5126C19.0747 28.5126 18.7307 28.178 18.7307 27.7647V27.1005C17.8329 26.793 17.1838 25.9687 17.1838 24.9921C17.1838 24.5786 17.528 24.2441 17.9531 24.2441C18.3784 24.2441 18.7223 24.5786 18.7223 24.9921C18.7223 25.4048 19.0673 25.74 19.4916 25.74C19.916 25.74 20.2608 25.4048 20.2608 24.9921C20.2608 24.5794 19.916 24.2441 19.4916 24.2441C18.2191 24.2441 17.1838 23.2376 17.1838 22.0004C17.1838 21.0236 17.8329 20.1995 18.7307 19.8919V18.7895C18.7307 18.3762 19.0747 18.0416 19.4998 18.0416C19.9251 18.0416 20.269 18.3762 20.269 18.7895V19.897C21.1582 20.209 21.7993 21.0296 21.7993 22.0004C21.7993 22.4139 21.4553 22.7483 21.03 22.7483C20.605 22.7483 20.2608 22.4139 20.2608 22.0004C20.2608 21.5878 19.916 21.2524 19.4916 21.2524C19.0673 21.2524 18.7223 21.5878 18.7223 22.0004C18.7223 22.4131 19.0671 22.7483 19.4916 22.7483Z" fill="#25BA48"/>
                            </svg>
                        </div>
                        <!-- Text Section -->
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                            <div style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Income</div>
                            <div style="align-self: stretch; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">
                                {{number_format((float)$income, $general_setting->decimal, '.', '')}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom Section -->
                <div style="display: flex; height: 154px; padding: 16px; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch; background: #FAFAFA;">
                    <!-- Sales Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Sale')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->grand_total, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Paid Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Paid')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->paid_amount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Tax Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Tax')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->tax, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Discount Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Discount')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->discount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Shipping Cost Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Shipping Cost')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->shipping_cost, $general_setting->decimal, '.', '')}}</span>
                    </div>
                </div>
            </div>
            
            <!-- Payroll Card -->
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; flex: 1 0 0; border-radius: 16px; border: 1px solid #EFEFEF; background: #FFF;">
                <!-- Top Section -->
                <div style="display: flex; padding: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; align-self: stretch; border-bottom: 1px solid #E8E8E9; background: #FFF;">
                    <div style="display: flex; align-items: center; gap: 12px; width: 100%;">
                        <!-- Icon -->
                        <div style="width: 40px; height: 40px; aspect-ratio: 1/1; flex-shrink: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                <rect width="40" height="40" rx="12" fill="#FBF2D4"/>
                                <path d="M19.9949 28.8426L8 21.2773V29.6009C8 30.9264 9.07452 32.0009 10.4 32.0009H29.6C30.9255 32.0009 32 30.9264 32 29.6009V21.4702L19.9949 28.8426Z" fill="#F3C10C"/>
                                <path d="M14.6469 8C12.6587 8 11.0469 9.61178 11.0469 11.6V21.3542L20.0061 27.0045L28.9531 21.5098V11.6C28.9531 9.61177 27.3414 8 25.3531 8L14.6469 8ZM19.9864 16.5781C21.5764 16.5781 22.8692 17.7509 22.8692 19.1923C22.8692 20.4139 21.9406 21.4419 20.6895 21.7273V22.8125H19.2833V21.7273C18.0327 21.4419 17.1036 20.4139 17.1036 19.1923H18.5098C18.5098 19.858 19.1727 20.3998 19.9864 20.3998C20.8006 20.3998 21.463 19.858 21.463 19.1923C21.463 18.5262 20.8006 17.9844 19.9864 17.9844C18.3969 17.9844 17.1036 16.8116 17.1036 15.3702C17.1036 14.1486 18.0327 13.1206 19.2833 12.8352V11.75H20.6895V12.8352C21.9406 13.1206 22.8692 14.1486 22.8692 15.3702H21.463C21.463 14.7045 20.8006 14.1627 19.9864 14.1627C19.1727 14.1627 18.5098 14.7045 18.5098 15.3702C18.5098 16.0362 19.1727 16.5781 19.9864 16.5781Z" fill="#F3C10C"/>
                                <path d="M9.64063 16.3301L8.68826 17.0627C8.2543 17.3965 8 17.9129 8 18.4604C8 19.0659 8.3106 19.629 8.82271 19.952L9.64063 20.4679V16.3301Z" fill="#F3C10C"/>
                                <path d="M30.3594 16.3301V20.6471L31.072 20.2095C31.6486 19.8554 32 19.2273 32 18.5506C32 17.9463 31.7193 17.3762 31.2402 17.0077L30.3594 16.3301Z" fill="#F3C10C"/>
                            </svg>
                        </div>
                        <!-- Text Section -->
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                            <div style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Payroll</div>
                            <div style="align-self: stretch; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">
                                {{number_format((float)$payroll, $general_setting->decimal, '.', '')}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom Section -->
                <div style="display: flex; height: 154px; padding: 16px; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch; background: #FAFAFA;">
                    <!-- Returns Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Returns</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$return_data->grand_total, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Tax Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Tax')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$return_data->tax, $general_setting->decimal, '.', '')}}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Purchases, Sales, Returns, Purchase Returns Row -->
        <div class="card-row" style="display: flex; align-items: flex-start; gap: 20px; align-self: stretch;">
            <!-- Purchases Card -->
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; flex: 1 0 0; border-radius: 16px; border: 1px solid #EFEFEF; background: #FFF;">
                <!-- Top Section -->
                <div style="display: flex; padding: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; align-self: stretch; border-bottom: 1px solid #E8E8E9; background: #FFF;">
                    <div style="display: flex; align-items: center; gap: 12px; width: 100%;">
                        <!-- Icon -->
                        <div style="width: 40px; height: 40px; aspect-ratio: 1/1; flex-shrink: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                <rect width="40" height="40" rx="12" fill="#EDECFF"/>
                                <path d="M30.4822 16.1359C30.0265 15.5623 29.3429 15.2323 28.6121 15.2323H28.1713L28.4078 13.8973C28.4448 13.6914 28.3976 13.48 28.2774 13.3088C28.158 13.1375 27.9749 13.0212 27.769 12.9858L21.8798 11.9573C21.4524 11.8818 21.0462 12.1671 20.9707 12.5937L20.5001 15.2323H19.6994L20.1968 12.4586C20.3461 11.6021 21.1632 11.0285 22.0118 11.1857L25.147 11.7357L24.7777 9.65346C24.6991 9.2213 24.2905 8.93843 23.8662 9.017L15.9773 10.3921C15.7652 10.4313 15.5844 10.5414 15.4666 10.7142C15.3487 10.8871 15.3016 11.0992 15.333 11.3035L16.0205 15.2323H14.453L13.7772 12.3014C13.6986 11.9478 13.3843 11.6964 13.015 11.6964H9.78562C9.35346 11.6964 8.99988 12.05 8.99988 12.4821C8.99988 12.9143 9.35346 13.2679 9.78562 13.2679H12.3864L14.8537 23.9541C15.1051 25.0462 16.0637 25.8006 17.1874 25.8006H27.2685C28.3921 25.8006 29.3507 25.0462 29.6022 23.9541L30.9379 18.1474C31.1029 17.4402 30.9379 16.7016 30.4822 16.1359ZM25.8699 22.7833H18.8139C18.3817 22.7833 18.0281 22.4297 18.0281 21.9975C18.0281 21.5575 18.3817 21.2118 18.8139 21.2118H25.8699C26.3099 21.2118 26.6556 21.5575 26.6556 21.9975C26.6556 22.4297 26.3099 22.7833 25.8699 22.7833ZM27.6378 19.5932H17.0459C16.6138 19.5932 16.2602 19.2396 16.2602 18.8074C16.2602 18.3674 16.6138 18.0217 17.0459 18.0217H27.6378C28.07 18.0217 28.4235 18.3674 28.4235 18.8074C28.4235 19.2396 28.07 19.5932 27.6378 19.5932Z" fill="#6D63FF"/>
                                <path d="M17.5211 27.0371C16.425 27.0371 15.5331 27.9266 15.5331 29.0188C15.5331 30.1125 16.425 31.0012 17.5211 31.0012C18.6172 31.0012 19.509 30.1117 19.509 29.0188C19.509 27.9266 18.6172 27.0371 17.5211 27.0371Z" fill="#6D63FF"/>
                                <path d="M26.9323 27.0371C25.8354 27.0371 24.9444 27.9266 24.9444 29.0188C24.9444 30.1125 25.8362 31.0012 26.9323 31.0012C28.0285 31.0012 28.9203 30.1117 28.9203 29.0188C28.9211 27.9266 28.0292 27.0371 26.9323 27.0371Z" fill="#6D63FF"/>
                            </svg>
                        </div>
                        <!-- Text Section -->
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                            <div style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Purchases</div>
                            <div style="align-self: stretch; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">
                                {{number_format((float)$purchase_data->grand_total, $general_setting->decimal, '.', '')}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom Section -->
                <div style="display: flex; height: 154px; padding: 16px; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch; background: #FAFAFA;">
                    <!-- Purchases Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; flex: 1 0 0;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Purchases</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_data->grand_total, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Paid Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; flex: 1 0 0;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Paid')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_data->paid_amount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Tax Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; flex: 1 0 0;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Tax')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_data->tax, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Discount Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; flex: 1 0 0;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Discount')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_data->discount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                </div>
            </div>
            
            <!-- Sales Card -->
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; flex: 1 0 0; border-radius: 16px; border: 1px solid #EFEFEF; background: #FFF;">
                <!-- Top Section -->
                <div style="display: flex; padding: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; align-self: stretch; border-bottom: 1px solid #E8E8E9; background: #FFF;">
                    <div style="display: flex; align-items: center; gap: 12px; width: 100%;">
                        <!-- Icon -->
                        <div style="width: 40px; height: 40px; aspect-ratio: 1/1; flex-shrink: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                <rect width="40" height="40" rx="12" fill="#E0F5EB"/>
                                <path d="M29.4338 28.8086H28.7698V15.918H29.3557C29.5685 15.918 29.7648 15.8024 29.8684 15.6158C29.9713 15.4299 29.9656 15.2023 29.8523 15.0214L26.9226 10.2372C26.7086 9.8949 26.1434 9.8949 25.9293 10.2372L22.9996 15.0214C22.8864 15.2023 22.8806 15.4299 22.9836 15.6158C23.0872 15.8024 23.2834 15.918 23.4963 15.918H24.0823V28.8086H22.9104V18.8477C22.9104 18.5239 22.6482 18.2617 22.3245 18.2617H18.8088C18.485 18.2617 18.2229 18.5239 18.2229 18.8477V28.8086H17.051V22.3633C17.051 22.0396 16.7888 21.7773 16.4651 21.7773H12.9495C12.6256 21.7773 12.3635 22.0396 12.3635 22.3633V28.8086H10.6057C10.2819 28.8086 10.0198 29.0708 10.0198 29.3945C10.0198 29.7184 10.2819 29.9805 10.6057 29.9805H29.4338C29.7576 29.9805 30.0198 29.7184 30.0198 29.3945C30.0198 29.0708 29.7576 28.8086 29.4338 28.8086Z" fill="#4DC289"/>
                                <path d="M11.5198 14.6105C11.7956 14.6105 12.0198 14.8657 12.0198 15.1798C12.0198 15.494 11.7956 15.7491 11.5198 15.7491C11.3414 15.7491 11.1755 15.6402 11.0861 15.4638C10.9484 15.192 10.6423 15.097 10.4031 15.2565C10.1643 15.4139 10.0823 15.7619 10.2209 16.0343C10.4008 16.3889 10.6898 16.6419 11.0198 16.7765V17.4112C11.0198 17.726 11.2434 17.9805 11.5198 17.9805C11.796 17.9805 12.0198 17.726 12.0198 17.4112V16.7826C12.6005 16.547 13.0198 15.921 13.0198 15.1798C13.0198 14.2381 12.3469 13.472 11.5198 13.472C11.2438 13.472 11.0198 13.2169 11.0198 12.9027C11.0198 12.5887 11.2438 12.3334 11.5198 12.3334C11.698 12.3334 11.864 12.4424 11.9533 12.6187C12.0906 12.89 12.3953 12.9834 12.6364 12.8261C12.8752 12.6687 12.9573 12.3208 12.8185 12.0482C12.6386 11.6936 12.3497 11.4406 12.0198 11.3062V10.5497C12.0198 10.2352 11.796 9.98047 11.5198 9.98047C11.2434 9.98047 11.0198 10.2352 11.0198 10.5497V11.2997C10.439 11.5356 10.0198 12.1615 10.0198 12.9027C10.0198 13.8444 10.6927 14.6105 11.5198 14.6105Z" fill="#4DC289"/>
                            </svg>
                        </div>
                        <!-- Text Section -->
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                            <div style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Sales</div>
                            <div style="align-self: stretch; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">
                                {{number_format((float)$sale_data->grand_total, $general_setting->decimal, '.', '')}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom Section -->
                <div style="display: flex; height: 154px; padding: 16px; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch; background: #FAFAFA;">
                    <!-- Sales Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; flex: 1 0 0;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Sale')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->grand_total, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Paid Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; flex: 1 0 0;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Paid')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->paid_amount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Tax Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; flex: 1 0 0;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Tax')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->tax, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Discount Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; flex: 1 0 0;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Discount')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->discount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Shipping Cost Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; flex: 1 0 0;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Shipping Cost')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$sale_data->shipping_cost, $general_setting->decimal, '.', '')}}</span>
                    </div>
                </div>
            </div>
            
            <!-- Returned Sales Card -->
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; flex: 1 0 0; border-radius: 16px; border: 1px solid #EFEFEF; background: #FFF;">
                <!-- Top Section -->
                <div style="display: flex; padding: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; align-self: stretch; border-bottom: 1px solid #E8E8E9; background: #FFF;">
                    <div style="display: flex; align-items: center; gap: 12px; width: 100%;">
                        <!-- Icon -->
                        <div style="width: 40px; height: 40px; aspect-ratio: 1/1; flex-shrink: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                <rect width="40" height="40" rx="12" fill="#F9E9DE"/>
                                <mask id="mask0_1617_134034" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="9" y="9" width="22" height="22">
                                    <path d="M9 9H31V31H9V9Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask0_1617_134034)">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M20.9167 13.1258V11.3998C20.9167 10.8145 21.6014 10.4969 22.0483 10.8749L26.2548 14.4343C26.5793 14.7089 26.5793 15.2093 26.2548 15.4839L22.0483 19.0433C21.6014 19.4213 20.9167 19.1037 20.9167 18.5184V16.7924C17.5173 16.7924 15.6938 16.7924 12.5242 19.3489C12.2177 19.5962 11.7583 19.38 11.7932 18.9879C12.3143 13.1258 17.4398 13.1258 20.9167 13.1258ZM19.0834 26.8758V28.6018C19.0834 29.1871 18.3986 29.5047 17.9518 29.1266L13.7453 25.5672C13.4207 25.2927 13.4207 24.7922 13.7453 24.5176L17.9518 20.9582C18.3986 20.5802 19.0834 20.8978 19.0834 21.4831V23.2091C22.4827 23.2091 24.3063 23.2091 27.4759 20.6526C27.7823 20.4054 28.2418 20.6215 28.2069 21.0137C27.6857 26.8758 22.5603 26.8758 19.0834 26.8758Z" fill="#FF6600"/>
                                </g>
                            </svg>
                        </div>
                        <!-- Text Section -->
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                            <div style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Returned Sales</div>
                            <div style="align-self: stretch; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">
                                {{number_format((float)$return_data->grand_total, $general_setting->decimal, '.', '')}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom Section -->
                <div style="display: flex; height: 154px; padding: 16px; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch; background: #FAFAFA;">
                    <!-- Returns Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Returns</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$return_data->grand_total, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Tax Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Tax')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$return_data->tax, $general_setting->decimal, '.', '')}}</span>
                    </div>
                </div>
            </div>
            
            <!-- Returned Stock Card -->
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; flex: 1 0 0; border-radius: 16px; border: 1px solid #EFEFEF; background: #FFF;">
                <!-- Top Section -->
                <div style="display: flex; padding: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; align-self: stretch; border-bottom: 1px solid #E8E8E9; background: #FFF;">
                    <div style="display: flex; align-items: center; gap: 12px; width: 100%;">
                        <!-- Icon -->
                        <div style="width: 40px; height: 40px; aspect-ratio: 1/1; flex-shrink: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                <rect width="40" height="40" rx="12" fill="#DEF2FF"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M18.6258 8.13488L21.7574 10.0083L11.6044 16.0823V20.5831C11.6044 20.7629 11.6904 20.9174 11.8407 21.0073L14.1942 22.4152C14.2693 22.4602 14.3554 22.4602 14.4306 22.4152C14.5057 22.3703 14.5487 22.2931 14.5487 22.2032V17.8437L24.7018 11.7698L27.8335 13.6432C28.1341 13.8231 28.3062 14.1319 28.3062 14.4916V20.1216C27.456 19.8244 26.5564 19.6641 25.6578 19.6073V19.2299C25.6578 18.8187 25.4313 18.4499 25.0717 18.2759C24.7122 18.102 24.2938 18.1586 23.9895 18.4225L20.3847 21.5487C20.0857 21.808 19.9223 22.1862 19.9348 22.59C19.9473 22.9955 20.1323 23.3594 20.448 23.5994L24.0407 26.3306C24.3509 26.5664 24.7577 26.601 25.101 26.4209C25.4446 26.2405 25.6579 25.8808 25.6579 25.4817V25.0649C26.4056 25.1573 27.1458 25.3955 27.7536 25.8515C27.8715 25.9399 27.9833 26.0362 28.0873 26.1398C28.0177 26.2243 27.9326 26.2975 27.8336 26.3568L18.6258 31.8651C18.3252 32.045 17.981 32.045 17.6804 31.8651L8.47274 26.3568C8.17207 26.1769 8 25.8681 8 25.5083V14.4917C8 14.1319 8.17207 13.8231 8.47274 13.6433L17.6804 8.13488C17.981 7.95504 18.3252 7.95504 18.6258 8.13488ZM24.8836 24.2162C29.9396 24.2162 31.3725 29.22 27.2195 31.469C27.1967 31.4813 27.187 31.5095 27.1975 31.5338C27.2072 31.5564 27.2304 31.5684 27.2535 31.5623C34.1534 29.8038 33.671 20.3854 24.8836 20.3854V19.2299C24.8836 19.1302 24.8312 19.0449 24.7441 19.0028C24.6569 18.9606 24.5602 18.9737 24.4864 19.0377L20.8816 22.1639C20.7637 22.2662 20.7036 22.4053 20.7085 22.5645C20.7135 22.7236 20.782 22.8585 20.906 22.9527L24.4986 25.6838C24.574 25.7411 24.6677 25.7491 24.7511 25.7053C24.8344 25.6616 24.8836 25.5785 24.8836 25.4817V24.2162Z" fill="#13A1FF"/>
                            </svg>
                        </div>
                        <!-- Text Section -->
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                            <div style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Returned Stock</div>
                            <div style="align-self: stretch; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">
                                {{number_format((float)$purchase_return_data->grand_total, $general_setting->decimal, '.', '')}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom Section -->
                <div style="display: flex; height: 154px; padding: 16px; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch; background: #FAFAFA;">
                    <!-- Returns Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Returns</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_return_data->grand_total, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <!-- Tax Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                        <span style="color: #5A5C66; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">{{__('db.Tax')}}</span>
                        <span style="color: #000; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.12px;">{{number_format((float)$purchase_return_data->tax, $general_setting->decimal, '.', '')}}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-purchase"><i class="fa fa-heart"></i></span>
                        <div class="report-metric-label">Purchases</div>
                        <div class="report-metric-value">{{number_format((float)$purchase_data->grand_total, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Purchase')}}: {{$total_purchase}}</div>
                        <div class="small text-muted">{{__('db.Paid')}}: {{number_format((float)$purchase_data->paid_amount, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Tax')}}: {{number_format((float)$purchase_data->tax, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Discount')}}: {{number_format((float)$purchase_data->discount, $general_setting->decimal, '.', '')}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-sale"><i class="fa fa-shopping-cart"></i></span>
                        <div class="report-metric-label">Sales</div>
                        <div class="report-metric-value">{{number_format((float)$sale_data->grand_total, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Sale')}}: {{$total_sale}}</div>
                        <div class="small text-muted">{{__('db.Paid')}}: {{number_format((float)$sale_data->paid_amount, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Tax')}}: {{number_format((float)$sale_data->tax, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Discount')}}: {{number_format((float)$sale_data->discount, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Shipping Cost')}}: {{number_format((float)$sale_data->shipping_cost, $general_setting->decimal, '.', '')}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-sale-return"><i class="fa fa-undo"></i></span>
                        <div class="report-metric-label">Returned Sales</div>
                        <div class="report-metric-value">{{number_format((float)$return_data->grand_total, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">Returns: {{$total_return}}</div>
                        <div class="small text-muted">{{__('db.Tax')}}: {{number_format((float)$return_data->tax, $general_setting->decimal, '.', '')}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-purchase-return"><i class="fa fa-undo-alt dripicons-media-loop"></i></span>
                        <div class="report-metric-label">Returned Stock</div>
                        <div class="report-metric-value">{{number_format((float)$purchase_return_data->grand_total, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">Returns: {{$total_purchase_return}}</div>
                        <div class="small text-muted">{{__('db.Tax')}}: {{number_format((float)$purchase_return_data->tax, $general_setting->decimal, '.', '')}}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-lg-6 mx-auto">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-profit"><i class="fa fa-money-bill-wave fa-dollar"></i></span>
                        <div class="report-metric-label">Net Profit / Loss</div>
                        <div class="report-metric-value {{(($sale_data->grand_total-$sale_data->shipping_cost-$sale_data->tax) - ($product_cost-$product_tax) - ($return_data->grand_total-$return_data->tax) + ($purchase_return_data->grand_total-$purchase_return_data->tax) - $expense + $income) >= 0 ? 'net-profit' : 'net-loss'}}">
                            {{number_format((float)(($sale_data->grand_total-$sale_data->shipping_cost-$sale_data->tax) - ($product_cost-$product_tax) - ($return_data->grand_total-$return_data->tax) + ($purchase_return_data->grand_total-$purchase_return_data->tax) - $expense + $income), $general_setting->decimal, '.', '')}}
                        </div>
                        <div class="small text-muted mt-2">
                            ({{__('db.Sale')}} {{number_format((float)($sale_data->grand_total), $general_setting->decimal, '.', '')}} - {{__('db.Shipping Cost')}} {{number_format((float)($sale_data->shipping_cost), $general_setting->decimal, '.', '')}}) - {{__('db.Tax')}} {{number_format((float)($sale_data->tax), $general_setting->decimal, '.', '')}}) - ({{__('db.Product Cost')}} {{number_format((float)($product_cost), $general_setting->decimal, '.', '')}} - {{__('db.Tax')}} {{number_format((float)($product_tax), $general_setting->decimal, '.', '')}}) - ("Returns" {{number_format((float)($return_data->grand_total), $general_setting->decimal, '.', '')}} - {{__('db.Tax')}} {{number_format((float)($return_data->tax), $general_setting->decimal, '.', '')}}) + ({{__('db.Purchase Return')}} {{number_format((float)($purchase_return_data->grand_total), $general_setting->decimal, '.', '')}} - {{__('db.Tax')}} {{number_format((float)($purchase_return_data->tax), $general_setting->decimal, '.', '')}}) - ({{__('db.Expense')}} {{number_format((float)($expense), $general_setting->decimal, '.', '')}}) + ({{__('db.Income')}} {{number_format((float)($income), $general_setting->decimal, '.', '')}})
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-expense"><i class="fa fa-arrow-circle-down"></i></span>
                        <div class="report-metric-label">Expenses</div>
                        <div class="report-metric-value">{{number_format((float)$expense, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Expense')}}: {{$total_expense}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-income"><i class="fa fa-arrow-circle-up"></i></span>
                        <div class="report-metric-label">Income</div>
                        <div class="report-metric-value">{{number_format((float)$income, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Income')}}: {{$total_income}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-payroll"><i class="fa fa-users"></i></span>
                        <div class="report-metric-label">Payroll</div>
                        <div class="report-metric-value">{{number_format((float)$payroll, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Payroll')}}: {{$total_payroll}}</div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
</section>
@endsection

@push('scripts')
<script type="text/javascript">
    $("ul#report").siblings('a').attr('aria-expanded','true');
    $("ul#report").addClass("show");
    $("ul#report #profit-loss-report-menu").addClass("active");
    
    // Initialize date range picker
    var $dateField = $(".daterangepicker-field");
    var $dateBtn = $("#report-date-btn");
    var $dateText = $(".report-date-text");
    var $dateForm = $(".report-date-form");
    
    // Update button text on page load
    var initialDateRange = "{{$start_date}} To {{$end_date}}";
    if (initialDateRange && initialDateRange !== ' To ') {
        $dateText.text(initialDateRange);
    }
    
    // Initialize daterangepicker
    $dateField.daterangepicker({
      callback: function(startDate, endDate, period){
        var start_date = startDate.format('YYYY-MM-DD');
        var end_date = endDate.format('YYYY-MM-DD');
        var title = start_date + ' To ' + end_date;
            $dateField.val(title);
        $('input[name="start_date"]').val(start_date);
        $('input[name="end_date"]').val(end_date);
            $dateText.text(title);
            // Auto-submit form when date is selected
            $dateForm.submit();
        }
    });
    
    // Open date picker when button is clicked
    $dateBtn.on('click', function(e) {
        e.preventDefault();
        $dateField.click();
    });
</script>
@endpush
