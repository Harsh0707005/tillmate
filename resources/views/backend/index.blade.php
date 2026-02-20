@extends('backend.layout.main')
@section('content')

    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section"
        style="align-self: stretch; height: 32px; padding-left: 20px; padding-right: 20px; padding-top: 4px; padding-bottom: 4px; background: #F3F4F6; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex; width: 100%; margin: 0; margin-top: 0; border-bottom: 1px solid #e5e7eb;">
        <div style="justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex">
            <div
                style="justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">
                MENU</div>
            <div
                style="width: 16px; height: 16px; position: relative; display: flex; align-items: center; justify-content: center">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 4L10 8L6 12" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div
                style="height: 20px; padding-left: 8px; padding-right: 8px; padding-top: 6px; padding-bottom: 6px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); overflow: hidden; border-radius: 4px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; gap: 2px; display: flex">
                <div
                    style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">
                    OVERVIEW</div>
            </div>
        </div>
    </div>

    <style>
        /* Font mapping for Geist - map 'Geist' to 'Geist Sans Variable' for compatibility */
        *[style*="font-family: 'Geist'"],
        *[style*="font-family: Geist"] {
            font-family: 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        }

        /* Enhanced Dashboard Styling */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .bg-gradient-danger {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .text-purple {
            color: #19202a !important;
        }

        .chart-container {
            position: relative;
            margin: auto;
        }

        .line-chart-example {
            transition: all 0.3s ease;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .line-chart-example:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
        }

        .card-header.bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            border-bottom: none;
            border-radius: 20px 20px 0 0 !important;
        }

        .badge.badge-light {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 25px;
            font-weight: 600;
        }

        .rounded.bg-light {
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            background: linear-gradient(145deg, #ffffff, #f8f9fa) !important;
        }

        .rounded.bg-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            border-color: #dee2e6;
        }

        .text-center.p-3.rounded.bg-light i {
            transition: all 0.3s ease;
        }

        .text-center.p-3.rounded.bg-light:hover i {
            transform: scale(1.1);
        }

        /* Enhanced Report Icon Styles */
        .report-icon {
            font-size: 2rem;
            margin-bottom: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            width: 4rem;
            height: 4rem;
            color: #fff;
            padding: 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .report-icon:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .report-icon i {
            font-size: 2.5rem;
        }

        .icon-purchase {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .icon-sale {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .icon-sale-return {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: #fff;
        }

        .icon-purchase-return {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .icon-profit {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .icon-expense {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .icon-income {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .icon-payroll {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        /* Enhanced Dashboard Counts - Figma-style clean cards */
        .dashboard-counts {
            /* margin-top: 2rem; */
        }

        .wrapper.count-title {
            display: flex;
            padding: 20px;
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
            flex: 1 0 0;
            border-radius: 12px;
            border: 1px solid #E8E8E9;
            background: #FFF;
            height: 100%;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: box-shadow 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
        }

        .wrapper.count-title:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(15, 23, 42, 0.08);
            border-color: #d4d4d8;
        }

        .wrapper.count-title .count-number {
            align-self: stretch;
            color: #030712;
            font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif;
            font-size: 28px;
            font-style: normal;
            font-weight: 500;
            line-height: 120%;
            /* 33.6px */
            letter-spacing: -0.56px;
            margin-bottom: 0;
        }

        .wrapper.count-title .name {
            color: #161924;
            text-align: left;
            font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 120%;
            /* 19.2px */
            letter-spacing: -0.32px;
        }

        .wrapper.count-title img {
            display: none;
        }

        .metric-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 8px;
        }

        .metric-header .name {
            margin-bottom: 0;
            flex: 1;
        }

        .metric-details-btn {
            display: flex;
            height: 24px;
            padding: 0 10.667px;
            justify-content: center;
            align-items: center;
            gap: 5.333px;
            border-radius: 6px;
            border: 0.667px solid #E5E7EB;
            background: #FFF;
            box-shadow: 0 1px 0.333px 0 rgba(255, 255, 255, 0.30) inset;
            color: #030712;
            text-align: center;
            font-family: 'Geist', sans-serif;
            font-size: 8px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.08px;
            cursor: pointer;
            white-space: nowrap;
        }

        .metric-details-btn:hover {
            background: #f9fafb;
        }

        /* Top Physical/Digital Products - icon overflow fix, 2-line clamp, top align */
        .top-products-icon-badge {
            width: 40px;
            height: 40px;
            min-width: 40px;
            flex-shrink: 0;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }
        .top-products-icon-badge img {
            max-width: 32px;
            max-height: 32px;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        .top-products-name {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
        }
        .top-products-list {
            justify-content: flex-start !important;
        }
        .top-products-list-item {
            align-items: flex-start !important;
            flex: 0 0 auto !important;
            min-height: 48px;
        }
        .top-products-list-item .top-products-product-cell {
            align-items: flex-start !important;
        }

        /* Chart layout fix - prevent full width when timeframe changes */
        .dashboard-charts-row {
            flex-wrap: wrap;
        }
        .dashboard-chart-card {
            min-width: 0;
        }

        /* Chart overflow - horizontally scrollable, padding for scrollbar */
        .chart-area-wrapper {
            overflow: hidden;
            max-width: 100%;
            min-width: 0;
        }
        .chart-scroll-zone {
            overflow-x: auto;
            overflow-y: hidden;
            padding-bottom: 16px; /* space for horizontal scrollbar so it doesn't overlap bars */
            min-width: 0;
        }
        #cashflow-chart-container,
        #profit-chart-container {
            overflow: visible;
        }
        #cashflow-chart-bars,
        #profit-chart-bars {
            overflow: visible;
            max-width: none;
        }
        .cashflow-bar-group,
        .profit-bar-group {
            flex: 1 0 28px; /* grow to fill when space available, min 28px for scroll */
        }
        .dashboard-chart-card > div:first-of-type {
            overflow: visible;
            min-width: 0;
        }

        /* Figma-inspired generic cards */
        .card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e8e8e9;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: box-shadow 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
            border-color: #d4d4d8;
        }

        .card-header {
            background: #ffffff;
            border-bottom: 1px solid #e8e8e9;
            padding: 20px;
            font-weight: 500;
            font-size: 16px;
            color: #161924;
        }

        /* Enhanced Buttons */
        .btn {
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        /* Enhanced Tables */
        .table {
            border-radius: 15px;
            overflow: hidden;
        }

        .table thead th {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: none;
            font-weight: 600;
            color: #495057;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: linear-gradient(145deg, #f8f9fa, #ffffff);
            transform: scale(1.01);
        }

        /* Enhanced Badges */
        .badge {
            border-radius: 15px;
            font-weight: 600;
            padding: 0.5rem 1rem;
        }

        .badge-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .badge-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .badge-danger {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .badge-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        /* Enhanced Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .chart-container {
            animation: fadeInUp 0.8s ease-out;
        }

        .row.mt-4>div:nth-child(1) {
            animation: slideInLeft 0.8s ease-out;
        }

        .row.mt-4>div:nth-child(2) {
            animation: slideInRight 0.8s ease-out;
        }

        .dashboard-counts .col-sm-3:nth-child(1) {
            animation: fadeInUp 0.6s ease-out;
        }

        .dashboard-counts .col-sm-3:nth-child(2) {
            animation: fadeInUp 0.8s ease-out;
        }

        .dashboard-counts .col-sm-3:nth-child(3) {
            animation: fadeInUp 1.0s ease-out;
        }

        .dashboard-counts .col-sm-3:nth-child(4) {
            animation: fadeInUp 1.2s ease-out;
        }

        .dashboard-counts .col-sm-3:nth-child(5) {
            animation: fadeInUp 1.4s ease-out;
        }

        /* Enhanced Welcome Section */
        .brand-text h3 {
            color: #0D141D !important;
            background: unset !important;
            -webkit-background-clip: unset !important;
            -webkit-text-fill-color: unset !important;
            font-size: 1.3rem !important;
            font-weight: 500 !important;
        }

        .brand-text h3 span {
            color: #667eea;
            font-weight: 800;
        }

        /* Enhanced Alert */
        .alert {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
        }

        /* Enhanced Filter Toggle */
        .filter-toggle {
            /* background: linear-gradient(145deg, #ffffff, #f8f9fa); */
            border-radius: 25px;
            padding: 0.5rem;
            /* box-shadow: 0 5px 15px rgba(0,0,0,0.08); */
        }

        .filter-toggle .btn {
            border-radius: 20px;
            margin: 0 0.25rem;
        }

        /* Enhanced Dropdown */
        .dropdown-menu {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 0.5rem;
        }

        .dropdown-menu .btn {
            border-radius: 10px;
            margin: 0.25rem 0;
            transition: all 0.3s ease;
        }

        .dropdown-menu .btn:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateX(5px);
        }

        /* Enhanced Nav Tabs */
        .nav-tabs {
            border-bottom: 2px solid #e9ecef;
            border-radius: 15px 15px 0 0;
        }

        .nav-tabs .nav-link {
            border-radius: 15px 15px 0 0;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }

        .nav-tabs .nav-link:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: none;
        }

        /* Desktop View: Filter Toggle Styles */
        @media (min-width: 769px) {
            .welcome-section-container {
                flex-wrap: nowrap !important;
                align-items: center !important;
            }

            .filter-toggle {
                flex-direction: row !important;
                justify-content: flex-end !important;
                align-items: center !important;
                gap: 12px !important;
                width: auto !important;
                flex-shrink: 0 !important;
            }

            .filter-dropdown {
                width: auto !important;
                min-width: 200px !important;
            }

            #warehouse-selector,
            #date-range-selector {
                width: auto !important;
                min-width: 200px !important;
                white-space: nowrap !important;
            }

            .custom-dropdown-menu {
                width: auto !important;
                min-width: 200px !important;
            }
        }

        /* Enhanced Responsive Design */
        @media (max-width: 768px) {

            /* Global Container Standard - Fixed side gutters at 15px */
            .container-fluid {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }

            /* Welcome Section Mobile Styles - Match Figma Design */
            .welcome-section-container {
                padding: 20px !important;
                gap: 20px !important;
            }

            .welcome-text-section {
                gap: 8px !important;
            }

            .welcome-heading {
                font-size: 28px !important;
                font-weight: 500 !important;
                line-height: 1.2 !important;
                letter-spacing: -0.56px !important;
                color: #030712 !important;
                font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif !important;
            }

            .welcome-subtitle {
                font-size: 16px !important;
                font-weight: 500 !important;
                line-height: normal !important;
                letter-spacing: -0.16px !important;
                color: #707070 !important;
                font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif !important;
            }

            .filter-toggle {
                padding: 0 !important;
                gap: 6px !important;
            }

            #date-range-selector,
            #warehouse-selector {
                height: 48px !important;
                padding: 8px 12px !important;
                border-radius: 10px !important;
                border: 1px solid #E5E7EB !important;
                box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03) !important;
                gap: 8px !important;
            }

            #main-date-display,
            #main-warehouse-display {
                font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif !important;
                font-size: 16px !important;
                font-weight: 400 !important;
                letter-spacing: -0.16px !important;
                color: #030712 !important;
            }

            /* Mobile: Ensure left alignment for text */
            .welcome-text-section,
            .welcome-heading,
            .welcome-subtitle {
                text-align: left !important;
                align-items: flex-start !important;
            }

            /* Standardize all main rows and flex section containers */
            .row,
            .dashboard-counts .row,
            .dashboard-flex-row,
            .status-grid-container,
            .row.mt-4,
            #quickSetupSection,
            #quickSetupContent {
                margin-left: 0 !important;
                margin-right: 0 !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                width: 100% !important;
                display: flex !important;
                flex-wrap: wrap !important;
                justify-content: center !important;
            }

            /* Consolidate all section containers that should be full width with consistent side alignment */
            .dashboard-metrics-column,
            .dashboard-sales-channel-column,
            .row.mt-4>div,
            .dashboard-flex-row>div:not(.status-grid-container > div),
            .dashboard-counts .col-12 {
                padding-left: 0 !important;
                padding-right: 0 !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                flex: 1 1 100% !important;
                width: 100% !important;
                margin-bottom: 15px !important;
            }

            /* Specific Metric/Status Card 2-Column Grid alignment */
            .dashboard-counts .col-6,
            .status-grid-container>div {
                width: calc(50% - 8px) !important;
                flex: 0 0 calc(50% - 8px) !important;
                padding: 0 !important;
                margin: 0 0 15px 0 !important;
            }

            /* Ensure the 2-column rows use space-between for consistent edge alignment */
            .dashboard-counts .row,
            .status-grid-container {
                justify-content: space-between !important;
            }

            /* Section-specific internal tweaks */
            #quickSetupSection [style*="padding: 20px"] {
                padding: 15px !important;
            }

            .dashboard-counts .wrapper.count-title {
                padding: 12px 10px !important;
            }

            .count-number {
                font-size: 20px !important;
            }

            .outstanding-credit-row {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 15px !important;
                padding: 15px !important;
            }

            /* Layout Resilience: allow headers to wrap to avoid squashing */
            [style*="justify-content: space-between; align-items: center; display: flex"] {
                flex-wrap: wrap !important;
                gap: 8px !important;
            }

            /* Chart specific padding */
            .chart-container {
                padding: 10px !important;
            }

            /* General responsive utility for chart bars */
            .cashflow-bar-group div,
            .profit-bar-group div {
                min-width: 10px !important;
            }

            /* Quick Setup Section Optimizations - Mobile */
            #quickSetupContent {
                padding: 12px !important;
                margin-top: 8px !important;
            }

            /* Title - was 24px on desktop, now 18px on mobile */
            #quickSetupContent [style*="font-size: 24px"] {
                font-size: 18px !important;
                line-height: 1.2 !important;
                margin-bottom: 4px !important;
            }

            /* Subtitle - was 14px on desktop, now 12px on mobile */
            #quickSetupContent [style*="font-size: 14px"] {
                font-size: 12px !important;
                line-height: 1.3 !important;
            }

            /* Reduce margins */
            #quickSetupContent [style*="margin-bottom: 16px"] {
                margin-bottom: 10px !important;
            }

            /* Main setup card and action cards - was 14px padding, now 10px on mobile */
            #quickSetupCards [style*="padding: 14px"] {
                padding: 10px !important;
            }

            /* Card titles - was 15px/16px on desktop, now 13px on mobile */
            #quickSetupCards [style*="font-size: 15px"],
            #quickSetupCards [style*="font-size: 16px"] {
                font-size: 13px !important;
                line-height: 1.2 !important;
            }

            /* Card descriptions - was 12px/13px on desktop, now 11px on mobile */
            #quickSetupCards [style*="font-size: 12px"],
            #quickSetupCards [style*="font-size: 13px"] {
                font-size: 11px !important;
                line-height: 1.3 !important;
            }

            /* Icon containers - was 36px/40px on desktop, now 32px on mobile */
            #quickSetupCards [style*="width: 36px"],
            #quickSetupCards [style*="width: 40px"] {
                width: 32px !important;
                height: 32px !important;
            }

            /* SVG icons - scale to fit container */
            #quickSetupCards svg {
                width: 100% !important;
                height: 100% !important;
            }

            /* Buttons - was 34px/36px height, now 32px on mobile */
            #quickSetupCards [style*="height: 34px"],
            #quickSetupCards [style*="height: 36px"] {
                height: 32px !important;
                padding: 0 12px !important;
                font-size: 12px !important;
            }

            /* Grid - 2 columns per row on mobile, wraps when filled */
            #quickSetupCards>div[style*="grid-template-columns"] {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
            }

            /* Mobile: Stack welcome section elements vertically and full width */
            .welcome-section-container {
                flex-direction: column !important;
                align-items: flex-start !important;
            }

            .welcome-text-section {
                width: 100% !important;
                flex: 1 1 100% !important;
            }

            /* Book Setup Button Mobile Styles */
            .book-setup-button-container {
                width: 100% !important;
                justify-content: flex-start !important;
                margin-top: 12px !important;
            }

            #bookSetupBtn {
                width: 100% !important;
                justify-content: center !important;
            }

            /* Filter Toggle Mobile Styles */
            .filter-toggle {
                flex-direction: column !important;
                width: 100% !important;
                margin-top: 12px !important;
            }

            .filter-dropdown {
                width: 100% !important;
                min-width: 100% !important;
            }

            #warehouse-selector,
            #date-range-selector {
                width: 100% !important;
            }

            .custom-dropdown-menu {
                width: 100% !important;
                min-width: 100% !important;
            }
        }

        /* Desktop: Book Setup Button Styles */
        @media (min-width: 769px) {
            .book-setup-button-container {
                flex-shrink: 0;
            }

            #bookSetupBtn:hover {
                background: #1d5fd6 !important;
                transform: translateY(-1px);
                box-shadow: 0 4px 8px rgba(45, 113, 248, 0.3);
            }
        }

        /* Calendly Modal Mobile Optimization */
        @media (max-width: 768px) {

            /* Full screen modal on mobile */
            .calendly-modal-dialog {
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
                height: 100vh !important;
                max-height: 100vh !important;
            }

            .calendly-modal-content {
                border-radius: 0 !important;
                height: 100vh !important;
                max-height: 100vh !important;
                display: flex !important;
                flex-direction: column !important;
                margin: 0 !important;
            }

            .calendly-modal-header {
                padding: 15px 15px 0 15px !important;
                flex-shrink: 0 !important;
                position: relative !important;
            }

            .calendly-close-btn {
                right: 10px !important;
                top: 10px !important;
                font-size: 2rem !important;
                padding: 0.5rem !important;
                opacity: 0.9 !important;
                z-index: 1051 !important;
                width: 44px !important;
                height: 44px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                background: rgba(255, 255, 255, 0.9) !important;
                border-radius: 50% !important;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15) !important;
            }

            .calendly-close-btn:hover,
            .calendly-close-btn:focus {
                opacity: 1 !important;
                background: rgba(255, 255, 255, 1) !important;
            }

            .calendly-modal-body {
                padding: 5px !important;
                flex: 1 1 auto !important;
                overflow: hidden !important;
                display: flex !important;
                flex-direction: column !important;
                min-height: 0 !important;
            }

            .calendly-inline-widget {
                min-width: 100% !important;
                width: 100% !important;
                height: 100% !important;
                flex: 1 1 auto !important;
                min-height: 0 !important;
            }

            /* Ensure Calendly iframe is responsive */
            .calendly-inline-widget iframe {
                height: 100% !important;
                width: 100% !important;
                min-height: 500px !important;
            }

            /* Prevent body scroll when modal is open */
            body.modal-open {
                overflow: hidden !important;
                position: fixed !important;
                width: 100% !important;
            }

            /* Modal backdrop optimization */
            .modal-backdrop {
                background-color: rgba(0, 0, 0, 0.5) !important;
            }
        }

        /* Desktop Calendly Modal Styles */
        @media (min-width: 769px) {
            .calendly-modal-dialog {
                max-width: 900px !important;
            }

            .calendly-modal-content {
                max-height: 90vh !important;
            }

            .calendly-modal-body {
                max-height: calc(90vh - 80px) !important;
                overflow-y: auto !important;
            }

            .calendly-inline-widget {
                height: 700px !important;
            }
        }

        /* Glassmorphism Effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        /* Enhanced Loading States */
        .loading-shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        /* Fix Notification Badge Circle */
        nav.navbar .badge.notification-number {
            border-radius: 50% !important;
            min-width: 20px !important;
            height: 20px !important;
            width: auto !important;
            padding: 0.25em 0.6em !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 11px !important;
            line-height: 1.2 !important;
            position: absolute !important;
            top: 7px !important;
            right: 0 !important;
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
            color: white !important;
            font-weight: 600 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15) !important;
        }

        /* Dashboard Numbers, Welcome User */
        .count-number {
            color: #000 !important;
        }

        /* .dashboard-counts .col-sm-3:nth-child(1) .name strong { color: #11998e !important; }
    .dashboard-counts .col-sm-3:nth-child(2) .name strong { color: #6c757d !important; }
    .dashboard-counts .col-sm-3:nth-child(3) .name strong { color: #11998e !important; }
    .dashboard-counts .col-sm-3:nth-child(4) .name strong { color: #fa709a !important; }
    .dashboard-counts .col-sm-3:nth-child(5) .name strong { color: #fa709a !important; } */
        /* Solid Icon Colors (Custom Mapping) */
        .fa-shopping-cart,
        .fa-money-bill-wave,
        .fa-dollar-sign,
        .icon-sale,
        .icon-profit {
            color: #11998e !important;
            /* Green for Sales/Net Profit */
        }

        .fa-arrow-circle-down,
        .fa-users-cog,
        .icon-expense,
        .icon-payroll {
            color: #6c757d !important;
            /* Grey for Expenses/Payroll */
        }

        .fa-truck,
        .fa-boxes,
        .icon-purchase,
        .icon-stockcount {
            color: #19202a !important;
            /* Dark theme for Purchases/Stock Count */
        }

        .fa-undo,
        .fa-undo-alt,
        .dripicons-media-loop,
        .icon-sale-return,
        .icon-purchase-return {
            color: #fa709a !important;
            /* Red for Returns */
        }

        /* Remove gradients from icons */
        .wrapper.count-title .icon i,
        .fa-shopping-cart,
        .fa-arrow-circle-down,
        .fa-money-bill-wave,
        .fa-undo,
        .fa-undo-alt,
        .fa-truck,
        .fa-box,
        .fa-credit-card,
        .fa-dollar-sign,
        .fa-users-cog,
        .fa-boxes {
            background: unset !important;
            -webkit-background-clip: unset !important;
            -webkit-text-fill-color: unset !important;
        }
    </style>

    <x-success-message key="message" />
    <x-error-message key="not_permitted" />

    @php
        if ($general_setting->theme == 'default.css') {
            $color = '#19202a';
            $color_rgba = 'rgba(25, 32, 42, 0.8)';
        } elseif ($general_setting->theme == 'green.css') {
            $color = '#2ecc71';
            $color_rgba = 'rgba(46, 204, 113, 0.8)';
        } elseif ($general_setting->theme == 'blue.css') {
            $color = '#3498db';
            $color_rgba = 'rgba(52, 152, 219, 0.8)';
        } elseif ($general_setting->theme == 'dark.css') {
            $color = '#34495e';
            $color_rgba = 'rgba(52, 73, 94, 0.8)';
        }
      @endphp

    {{-- Debug Info (remove in production) --}}
    @if(config('app.debug'))
        <div style="background: #f0f0f0; padding: 10px; margin-bottom: 10px; font-size: 12px; border: 1px solid #ddd;">
            <strong>Debug Info:</strong><br>
            isOnTrial: {{ isset($isOnTrial) && $isOnTrial ? 'true' : 'false' }}<br>
            trialDaysRemaining: {{ isset($trialDaysRemaining) ? $trialDaysRemaining : 'null' }}<br>
            trialExpired: {{ isset($trialExpired) && $trialExpired ? 'true' : 'false' }}<br>
            @if(function_exists('tenant') && tenant())
                Tenant ID: {{ tenant()->id ?? 'none' }}<br>
            @else
                Tenant: Not available<br>
            @endif
        </div>
    @endif

    {{-- Trial Expired Message - Blocks all content --}}
    @if(isset($trialExpired) && $trialExpired)
        <div
            style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255, 255, 255, 0.95); z-index: 9999; display: flex; align-items: center; justify-content: center; flex-direction: column; padding: 20px;">
            <div
                style="background: white; border: 2px solid #fcc; padding: 40px; border-radius: 12px; max-width: 600px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                <div style="font-size: 48px; margin-bottom: 20px;">⏰</div>
                <h2 style="color: #c00; margin: 0 0 15px 0; font-size: 28px;">Your Trial Has Expired</h2>
                <p style="color: #666; font-size: 18px; margin: 0 0 25px 0; line-height: 1.6;">Your free trial period has ended.
                    To continue using Tillmate and access all features, please set up a subscription.</p>
                <a href="https://{{ env('CENTRAL_DOMAIN') }}/setup-subscription?id={{ function_exists('tenant') && tenant() ? tenant()->id : '' }}"
                    style="display: inline-block; background: #2d71f8; color: white; padding: 14px 32px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 16px; transition: background 0.3s;">Set
                    Up Subscription</a>
            </div>
        </div>
    @else
        {{-- Normal Dashboard Content (shown when trial is active or not on trial) --}}


        <div class="row">

            <div class="container-fluid">
                @php
                    $lims_warehouse_list = App\Models\Warehouse::where('is_active', true)->get();
                  @endphp

                @if(!config('database.connections.saleprosaas_landlord') && \Auth::user()->role_id <= 2)
                    @if(isset($versionUpgradeData['alert_version_upgrade_enable']) && $versionUpgradeData['alert_version_upgrade_enable'] == true)
                        <div id="alertSection" class="alert not-slide alert-primary alert-dismissible fade show" role="alert">
                            <p id="announce"><strong>Announce !!!</strong> A new version {{$versionUpgradeData['demo_version']}} has
                                been released. Please <i><b><a href="{{route('new-release')}}">Click here</a></b></i> to check upgrade
                                details.</p>
                            <button type="button" id="closeButtonUpgrade" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                @endif

                @if(isset($showQuickSetup) && $showQuickSetup && !isset($_COOKIE['quickSetupHidden']))
                    <!-- Quick Setup Section -->
                    <div class="col-md-12 mb-4" id="quickSetupSection">
                        <div class="quick-setup-header"
                            style="padding: 20px; display: flex; justify-content: flex-start; align-items: center; gap: 20px; flex-wrap: wrap;">
                            <div style="flex: 1 1 0; min-width: 300px; display: flex; flex-direction: column; gap: 8px;">
                                <div
                                    style="color: black; font-size: 28px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 33.60px;">
                                    Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!
                                </div>
                                <div style="color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500;">
                                    Let's take a moment to assess the current state of your business
                                </div>
                            </div>
                            <div style="width: 300px; min-width: 250px; position: relative;">
                                <div id="timeframe-dropdown"
                                    style="height: 48px; padding: 8px 12px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border-radius: 10px; outline: 1px #E5E7EB solid; display: flex; justify-content: flex-start; align-items: center; gap: 8px; cursor: pointer; position: relative;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M6.25278 2.50098V5.00202" stroke="black" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M13.7567 2.50098V5.00202" stroke="black" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M2.5 7.91977H17.5062" stroke="black" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <rect x="2.5" y="3.75146" width="15.0062" height="13.7557" rx="3" stroke="black"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div id="timeframe-display"
                                        style="flex: 1; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 400;">
                                        Last 7 days
                                    </div>
                                    <i class="fa fa-chevron-down" style="width: 24px; height: 24px; color: #030712;"></i>
                                </div>
                                <div id="timeframe-options"
                                    style="display: none; position: absolute; top: 100%; left: 0; right: 0; margin-top: 4px; background: white; border-radius: 10px; outline: 1px #E5E7EB solid; box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1); z-index: 1000; overflow: hidden;">
                                    <div class="timeframe-option" data-days="7"
                                        style="padding: 12px 16px; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 400; cursor: pointer; border-bottom: 1px solid #F5F5F5; transition: background-color 0.2s;">
                                        Last 7 days
                                    </div>
                                    <div class="timeframe-option" data-days="30"
                                        style="padding: 12px 16px; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 400; cursor: pointer; border-bottom: 1px solid #F5F5F5; transition: background-color 0.2s;">
                                        Last 30 days
                                    </div>
                                    <div class="timeframe-option" data-days="all"
                                        style="padding: 12px 16px; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 400; cursor: pointer; transition: background-color 0.2s;">
                                        All time
                                    </div>
                                </div>
                                <style>
                                    .timeframe-option:hover {
                                        background-color: #F5F5F5 !important;
                                    }

                                    .timeframe-option.active,
                                    .cashflow-timeframe-option.active,
                                    .profit-timeframe-option.active {
                                        background-color: #E8F2FF !important;
                                        color: #2D71F8 !important;
                                        font-weight: 500 !important;
                                    }

                                    .cashflow-timeframe-option:hover,
                                    .profit-timeframe-option:hover {
                                        background-color: #F5F5F5 !important;
                                    }
                                </style>
                            </div>
                        </div>

                        <div id="quickSetupContent"
                            style="padding: 16px; background: #303030; border-radius: 12px; margin-top: 16px;">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
                                <div style="flex: 1;">
                                    <div
                                        style="color: white; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.8px; margin-bottom: 4px;">
                                        Quick-start your store setup process
                                    </div>
                                    <div
                                        style="color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 20px;">
                                        Follow these actionable steps to get your store up and running
                                    </div>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <a href="javascript:void(0);" onclick="dontShowTutorial()"
                                        style="height: 40px; padding: 0 20px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: underline; cursor: pointer;">
                                        Don't show me this tutorial again
                                    </a>
                                    <button id="toggleTutorialBtn" onclick="toggleQuickSetup()"
                                        style="height: 40px; padding: 0 20px; background: white; border: 1px solid #E5E7EB; border-radius: 10px; color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; cursor: pointer; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset;">
                                        Hide Tutorial
                                    </button>
                                </div>
                            </div>

                            <div id="quickSetupCards">
                                <!-- Main Setup Card -->
                                <div
                                    style="background: white; border: 1px solid #e8e8e9; border-radius: 10px; padding: 14px; margin-bottom: 14px;">
                                    <div
                                        style="display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                                        <div style="display: flex; gap: 8px; align-items: center; flex: 1;">
                                            <div
                                                style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 48 48"
                                                    fill="none">
                                                    <mask id="path-1-inside-1_379_100874" fill="white">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M28 10H36C38.21 10 40 11.79 40 14V40C40 42.21 38.21 44 36 44H12C9.79 44 8 42.21 8 40V14C8 11.79 9.79 10 12 10H20" />
                                                    </mask>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M28 10H36C38.21 10 40 11.79 40 14V40C40 42.21 38.21 44 36 44H12C9.79 44 8 42.21 8 40V14C8 11.79 9.79 10 12 10H20"
                                                        fill="#92C0FE" />
                                                    <path
                                                        d="M28 7C26.3431 7 25 8.34315 25 10C25 11.6569 26.3431 13 28 13V10V7ZM20 13C21.6569 13 23 11.6569 23 10C23 8.34315 21.6569 7 20 7V10V13ZM28 10V13H36V10V7H28V10ZM36 10V13C36.5531 13 37 13.4469 37 14H40H43C43 10.1331 39.8669 7 36 7V10ZM40 14H37V40H40H43V14H40ZM40 40H37C37 40.5531 36.5531 41 36 41V44V47C39.8669 47 43 43.8669 43 40H40ZM36 44V41H12V44V47H36V44ZM12 44V41C11.4469 41 11 40.5531 11 40H8H5C5 43.8669 8.13315 47 12 47V44ZM8 40H11V14H8H5V40H8ZM8 14H11C11 13.4469 11.4469 13 12 13V10V7C8.13315 7 5 10.1331 5 14H8ZM12 10V13H20V10V7H12V10Z"
                                                        fill="#2D71F8" mask="url(#path-1-inside-1_379_100874)" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M28.2426 21.7574C30.5858 24.1005 30.5858 27.8995 28.2426 30.2426C25.8995 32.5858 22.1005 32.5858 19.7574 30.2426C17.4142 27.8995 17.4142 24.1005 19.7574 21.7574C22.1005 19.4142 25.8995 19.4142 28.2426 21.7574Z"
                                                        fill="#2D71F8" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M33 41C32.5619 39.683 31.886 38.501 31.0172 37.538C29.5477 35.906 27.62 35 25.6172 35H22.3828C20.38 35 18.4523 35.906 16.9828 37.538C16.114 38.501 15.4381 39.683 15 41"
                                                        fill="#2D71F8" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M26 16H22C20.896 16 20 14.9248 20 13.6V6.4C20 5.0752 20.896 4 22 4H26C27.104 4 28 5.0752 28 6.4V13.6C28 14.9248 27.104 16 26 16Z"
                                                        fill="#BED8FF" />
                                                </svg>
                                            </div>
                                            <div>
                                                <div
                                                    style="color: #161924; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 19.2px; margin-bottom: 4px;">
                                                    Setup Your Store and POS
                                                </div>
                                                <div
                                                    style="color: #707070; font-size: 13px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 18px;">
                                                    You're just 3 steps away from launching your POS dashboard
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{ route('setting.account') }}"
                                            style="height: 36px; padding: 0 16px; background: #2D71F8; border-radius: 8px; color: white; font-size: 13px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 3px 1px rgba(16, 24, 40, 0.05);">
                                            Setup Store
                                        </a>
                                    </div>
                                </div>

                                <!-- Action Cards -->
                                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;">
                                    <!-- Add Product Card -->
                                    <div
                                        style="background: white; border: 1px solid #e8e8e9; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 12px;">
                                        <div style="display: flex; flex-direction: column; gap: 6px;">
                                            <div
                                                style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; margin-bottom: 4px;">
                                                @if((isset($hasProducts) && $hasProducts) || !(isset($companyNameFilled) && $companyNameFilled))
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 48 48"
                                                        fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M8 14V10C8 8.89543 8.89543 8 10 8H38C39.1046 8 40 8.89543 40 10V14"
                                                            fill="#99A1AF" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M40 14H8C6.89543 14 6 14.8954 6 16V38C6 40.2091 7.79086 42 10 42H38C40.2091 42 42 40.2091 42 38V16C42 14.8954 41.1046 14 40 14Z"
                                                            fill="#D1D5DC" />
                                                        <g filter="url(#filter0_d_1475_73750)">
                                                            <path d="M32 22C32 26.4183 28.4183 30 24 30C19.5817 30 16 26.4183 16 22"
                                                                stroke="white" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" shape-rendering="crispEdges" />
                                                        </g>
                                                        <defs>
                                                            <filter id="filter0_d_1475_73750" x="15" y="21" width="18" height="11.5"
                                                                filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                                                <feColorMatrix in="SourceAlpha" type="matrix"
                                                                    values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0"
                                                                    result="hardAlpha" />
                                                                <feOffset dy="1.5" />
                                                                <feComposite in2="hardAlpha" operator="out" />
                                                                <feColorMatrix type="matrix"
                                                                    values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0" />
                                                                <feBlend mode="normal" in2="BackgroundImageFix"
                                                                    result="effect1_dropShadow_1475_73750" />
                                                                <feBlend mode="normal" in="SourceGraphic"
                                                                    in2="effect1_dropShadow_1475_73750" result="shape" />
                                                            </filter>
                                                        </defs>
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 48 48"
                                                        fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M8 14V10C8 8.89543 8.89543 8 10 8H38C39.1046 8 40 8.89543 40 10V14"
                                                            fill="#1B44DA" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M40 14H8C6.89543 14 6 14.8954 6 16V38C6 40.2091 7.79086 42 10 42H38C40.2091 42 42 40.2091 42 38V16C42 14.8954 41.1046 14 40 14Z"
                                                            fill="#2D71F8" />
                                                        <g filter="url(#filter0_d_1475_71676)">
                                                            <path d="M32 22C32 26.4183 28.4183 30 24 30C19.5817 30 16 26.4183 16 22"
                                                                stroke="white" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" shape-rendering="crispEdges" />
                                                        </g>
                                                        <defs>
                                                            <filter id="filter0_d_1475_71676" x="15" y="21" width="18" height="11.5"
                                                                filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                                                <feColorMatrix in="SourceAlpha" type="matrix"
                                                                    values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0"
                                                                    result="hardAlpha" />
                                                                <feOffset dy="1.5" />
                                                                <feComposite in2="hardAlpha" operator="out" />
                                                                <feColorMatrix type="matrix"
                                                                    values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0" />
                                                                <feBlend mode="normal" in2="BackgroundImageFix"
                                                                    result="effect1_dropShadow_1475_71676" />
                                                                <feBlend mode="normal" in="SourceGraphic"
                                                                    in2="effect1_dropShadow_1475_71676" result="shape" />
                                                            </filter>
                                                        </defs>
                                                    </svg>
                                                @endif
                                            </div>
                                            <div
                                                style="color: #161924; font-size: 15px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 18px;">
                                                Add Your First Product
                                            </div>
                                            <div
                                                style="color: #707070; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 16px;">
                                                Add the main items you sell so you can start using the POS
                                            </div>
                                        </div>
                                        @if(isset($hasProducts) && $hasProducts)
                                            <div
                                                style="height: 34px; padding: 0 14px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                                                Completed
                                            </div>
                                        @elseif(isset($companyNameFilled) && $companyNameFilled)
                                            <a href="{{ url('products') }}"
                                                style="height: 34px; padding: 0 14px; background: #2D71F8; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);">
                                                Add Product
                                            </a>
                                        @else
                                            <div
                                                style="height: 34px; padding: 0 14px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                                                Finish Setup to Continue
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Add Stock Card -->
                                    <div
                                        style="background: white; border: 1px solid #e8e8e9; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 12px;">
                                        <div style="display: flex; flex-direction: column; gap: 6px;">
                                            <div
                                                style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; margin-bottom: 4px;">
                                                @if((isset($hasStock) && $hasStock) || !(isset($companyNameFilled) && $companyNameFilled))
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 48 48"
                                                        fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M38.2126 21.6821V32.5574C38.2126 34.0356 37.3981 35.3934 36.0937 36.0889L25.8895 41.5372C24.7127 42.1646 23.3007 42.1646 22.1239 41.5372L11.9197 36.0889C10.6153 35.3934 9.80078 34.0356 9.80078 32.5574V21.6821"
                                                            fill="#D1D5DC" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M18.2824 6.43905L42.4065 18.8902C43.0674 19.2313 43.4847 19.9109 43.4897 20.6547C43.4947 21.3985 43.0868 22.0837 42.4305 22.4337L33.4267 27.2357C32.267 27.8544 30.8774 27.8641 29.7092 27.2617L5.59113 14.8065C4.93015 14.4654 4.51294 13.7858 4.50786 13.0421C4.50286 12.2983 4.91083 11.6131 5.56712 11.2631L14.5709 6.46106C15.7296 5.84572 17.1164 5.8375 18.2824 6.43905Z"
                                                            fill="#D1D5DC" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M29.7152 6.43905L5.59113 18.8902C4.93015 19.2313 4.51294 19.9109 4.50786 20.6547C4.50286 21.3985 4.91083 22.0837 5.56712 22.4337L14.5709 27.2357C15.7306 27.8544 17.1202 27.8641 18.2884 27.2617L42.4065 14.8065C43.0674 14.4654 43.4847 13.7858 43.4897 13.0421C43.4947 12.2983 43.0868 11.6131 42.4305 11.2631L33.4267 6.46106C32.268 5.84572 30.8812 5.8375 29.7152 6.43905Z"
                                                            fill="#D1D5DC" />
                                                        <path
                                                            d="M38.4502 16.8486L23.998 24.3125L9.54688 16.8486L23.998 9.38965L38.4502 16.8486Z"
                                                            fill="#99A1AF" />
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 48 48"
                                                        fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M38.2126 21.6821V32.5574C38.2126 34.0356 37.3981 35.3934 36.0937 36.0889L25.8895 41.5372C24.7127 42.1646 23.3007 42.1646 22.1239 41.5372L11.9197 36.0889C10.6153 35.3934 9.80078 34.0356 9.80078 32.5574V21.6821"
                                                            fill="#2D71F8" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M18.2824 6.43905L42.4065 18.8902C43.0674 19.2313 43.4847 19.9109 43.4897 20.6547C43.4947 21.3985 43.0868 22.0837 42.4305 22.4337L33.4267 27.2357C32.267 27.8544 30.8774 27.8641 29.7092 27.2617L5.59113 14.8065C4.93015 14.4654 4.51294 13.7858 4.50786 13.0421C4.50286 12.2983 4.91083 11.6131 5.56712 11.2631L14.5709 6.46106C15.7296 5.84572 17.1164 5.8375 18.2824 6.43905Z"
                                                            fill="#5E9EFC" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M29.7152 6.43905L5.59113 18.8902C4.93015 19.2313 4.51294 19.9109 4.50786 20.6547C4.50286 21.3985 4.91083 22.0837 5.56712 22.4337L14.5709 27.2357C15.7306 27.8544 17.1202 27.8641 18.2884 27.2617L42.4065 14.8065C43.0674 14.4654 43.4847 13.7858 43.4897 13.0421C43.4947 12.2983 43.0868 11.6131 42.4305 11.2631L33.4267 6.46106C32.268 5.84572 30.8812 5.8375 29.7152 6.43905Z"
                                                            fill="#5E9EFC" />
                                                        <path
                                                            d="M38.4502 16.8486L23.998 24.3125L9.54688 16.8486L23.998 9.38965L38.4502 16.8486Z"
                                                            fill="#2259EE" />
                                                    </svg>
                                                @endif
                                            </div>
                                            <div
                                                style="color: #161924; font-size: 15px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 18px;">
                                                Add Opening Stock
                                            </div>
                                            <div
                                                style="color: #707070; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 16px;">
                                                Record current quantities so stock and reports stay accurate
                                            </div>
                                        </div>
                                        @if(isset($hasStock) && $hasStock)
                                            <div
                                                style="height: 34px; padding: 0 14px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                                                Completed
                                            </div>
                                        @elseif(isset($companyNameFilled) && $companyNameFilled)
                                            <a href="{{ route('purchases.index') }}"
                                                style="height: 34px; padding: 0 14px; background: #2D71F8; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);">
                                                Add Stock
                                            </a>
                                        @else
                                            <div
                                                style="height: 34px; padding: 0 14px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                                                Finish Setup to Continue
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Add Staff Card -->
                                    <div
                                        style="background: white; border: 1px solid #e8e8e9; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 12px;">
                                        <div style="display: flex; flex-direction: column; gap: 6px;">
                                            <div
                                                style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; margin-bottom: 4px;">
                                                @if((isset($hasStaff) && $hasStaff) || !(isset($companyNameFilled) && $companyNameFilled))
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 48 48"
                                                        fill="none">
                                                        <mask id="path-1-inside-1_379_101301_gray" fill="white">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M28 10H36C38.21 10 40 11.79 40 14V40C40 42.21 38.21 44 36 44H12C9.79 44 8 42.21 8 40V14C8 11.79 9.79 10 12 10H20" />
                                                        </mask>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M28 10H36C38.21 10 40 11.79 40 14V40C40 42.21 38.21 44 36 44H12C9.79 44 8 42.21 8 40V14C8 11.79 9.79 10 12 10H20"
                                                            fill="#D1D5DC" />
                                                        <path
                                                            d="M28 7C26.3431 7 25 8.34315 25 10C25 11.6569 26.3431 13 28 13V10V7ZM20 13C21.6569 13 23 11.6569 23 10C23 8.34315 21.6569 7 20 7V10V13ZM28 10V13H36V10V7H28V10ZM36 10V13C36.5531 13 37 13.4469 37 14H40H43C43 10.1331 39.8669 7 36 7V10ZM40 14H37V40H40H43V14H40ZM40 40H37C37 40.5531 36.5531 41 36 41V44V47C39.8669 47 43 43.8669 43 40H40ZM36 44V41H12V44V47H36V44ZM12 44V41C11.4469 41 11 40.5531 11 40H8H5C5 43.8669 8.13315 47 12 47V44ZM8 40H11V14H8H5V40H8ZM8 14H11C11 13.4469 11.4469 13 12 13V10V7C8.13315 7 5 10.1331 5 14H8ZM12 10V13H20V10V7H12V10Z"
                                                            fill="#99A1AF" mask="url(#path-1-inside-1_379_101301_gray)" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M28.2426 21.7574C30.5858 24.1005 30.5858 27.8995 28.2426 30.2426C25.8995 32.5858 22.1005 32.5858 19.7574 30.2426C17.4142 27.8995 17.4142 24.1005 19.7574 21.7574C22.1005 19.4142 25.8995 19.4142 28.2426 21.7574Z"
                                                            fill="#99A1AF" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M33 41C32.5619 39.683 31.886 38.501 31.0172 37.538C29.5477 35.906 27.62 35 25.6172 35H22.3828C20.38 35 18.4523 35.906 16.9828 37.538C16.114 38.501 15.4381 39.683 15 41"
                                                            fill="#99A1AF" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M26 16H22C20.896 16 20 14.9248 20 13.6V6.4C20 5.0752 20.896 4 22 4H26C27.104 4 28 5.0752 28 6.4V13.6C28 14.9248 27.104 16 26 16Z"
                                                            fill="#D1D5DC" />
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 48 48"
                                                        fill="none">
                                                        <mask id="path-1-inside-1_379_101301" fill="white">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M28 10H36C38.21 10 40 11.79 40 14V40C40 42.21 38.21 44 36 44H12C9.79 44 8 42.21 8 40V14C8 11.79 9.79 10 12 10H20" />
                                                        </mask>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M28 10H36C38.21 10 40 11.79 40 14V40C40 42.21 38.21 44 36 44H12C9.79 44 8 42.21 8 40V14C8 11.79 9.79 10 12 10H20"
                                                            fill="#92C0FE" />
                                                        <path
                                                            d="M28 7C26.3431 7 25 8.34315 25 10C25 11.6569 26.3431 13 28 13V10V7ZM20 13C21.6569 13 23 11.6569 23 10C23 8.34315 21.6569 7 20 7V10V13ZM28 10V13H36V10V7H28V10ZM36 10V13C36.5531 13 37 13.4469 37 14H40H43C43 10.1331 39.8669 7 36 7V10ZM40 14H37V40H40H43V14H40ZM40 40H37C37 40.5531 36.5531 41 36 41V44V47C39.8669 47 43 43.8669 43 40H40ZM36 44V41H12V44V47H36V44ZM12 44V41C11.4469 41 11 40.5531 11 40H8H5C5 43.8669 8.13315 47 12 47V44ZM8 40H11V14H8H5V40H8ZM8 14H11C11 13.4469 11.4469 13 12 13V10V7C8.13315 7 5 10.1331 5 14H8ZM12 10V13H20V10V7H12V10Z"
                                                            fill="#2D71F8" mask="url(#path-1-inside-1_379_101301)" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M28.2426 21.7574C30.5858 24.1005 30.5858 27.8995 28.2426 30.2426C25.8995 32.5858 22.1005 32.5858 19.7574 30.2426C17.4142 27.8995 17.4142 24.1005 19.7574 21.7574C22.1005 19.4142 25.8995 19.4142 28.2426 21.7574Z"
                                                            fill="#2D71F8" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M33 41C32.5619 39.683 31.886 38.501 31.0172 37.538C29.5477 35.906 27.62 35 25.6172 35H22.3828C20.38 35 18.4523 35.906 16.9828 37.538C16.114 38.501 15.4381 39.683 15 41"
                                                            fill="#2D71F8" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M26 16H22C20.896 16 20 14.9248 20 13.6V6.4C20 5.0752 20.896 4 22 4H26C27.104 4 28 5.0752 28 6.4V13.6C28 14.9248 27.104 16 26 16Z"
                                                            fill="#BED8FF" />
                                                    </svg>
                                                @endif
                                            </div>
                                            <div
                                                style="color: #161924; font-size: 15px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 18px;">
                                                Add Staff Member
                                            </div>
                                            <div
                                                style="color: #707070; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 16px;">
                                                Give each staff member their own PIN, role for security, and tracking
                                            </div>
                                        </div>
                                        @if(isset($hasStaff) && $hasStaff)
                                            <div
                                                style="height: 34px; padding: 0 14px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                                                Completed
                                            </div>
                                        @elseif(isset($companyNameFilled) && $companyNameFilled)
                                            <a href="{{ url('user') }}"
                                                style="height: 34px; padding: 0 14px; background: #2D71F8; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);">
                                                Add Staff
                                            </a>
                                        @else
                                            <div
                                                style="height: 34px; padding: 0 14px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                                                Finish Setup to Continue
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Integrate Tools Card -->
                                    <div
                                        style="background: white; border: 1px solid #e8e8e9; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 12px;">
                                        <div style="display: flex; flex-direction: column; gap: 6px;">
                                            <div
                                                style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; margin-bottom: 4px;">
                                                @if((isset($hasIntegrations) && $hasIntegrations) || !(isset($companyNameFilled) && $companyNameFilled))
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 48 48"
                                                        fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M40.0975 14.4992L38.648 14.8876C35.9796 15.6026 34.396 18.3455 35.111 21.0139C35.4544 22.2953 36.2927 23.3879 37.4416 24.0512C38.5905 24.7145 39.9558 24.8943 41.2373 24.5509L42.6868 24.1625L43.9814 28.9942C44.5534 31.1289 43.2866 33.3232 41.1518 33.8952L35.3538 35.4488L35.6128 36.4151C36.3278 39.0835 34.7442 41.8263 32.0758 42.5414C29.4073 43.2564 26.6645 41.6728 25.9495 39.0043L25.6905 38.038L19.8926 39.5916C17.7578 40.1636 15.5636 38.8967 14.9916 36.762L13.6969 31.9303L12.7306 32.1893C10.0622 32.9043 7.31933 31.3207 6.60432 28.6523C5.88931 25.9838 7.47288 23.241 10.1413 22.526L11.1077 22.267L9.81302 17.4354C9.24101 15.3007 10.5079 13.1064 12.6426 12.5344L18.4406 10.9808L18.1817 10.0145C17.4667 7.34605 19.0502 4.60323 21.7187 3.88822C24.3871 3.17321 27.1299 4.75678 27.845 7.42523L28.1039 8.39156L33.9018 6.83799C36.0366 6.26599 38.2309 7.53285 38.8029 9.6676L40.0975 14.4992Z"
                                                            fill="#D1D5DC" />
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 48 48"
                                                        fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M40.0975 14.4992L38.648 14.8876C35.9796 15.6026 34.396 18.3455 35.111 21.0139C35.4544 22.2953 36.2927 23.3879 37.4416 24.0512C38.5905 24.7145 39.9558 24.8943 41.2373 24.5509L42.6868 24.1625L43.9814 28.9942C44.5534 31.1289 43.2866 33.3232 41.1518 33.8952L35.3538 35.4488L35.6128 36.4151C36.3278 39.0835 34.7442 41.8263 32.0758 42.5414C29.4073 43.2564 26.6645 41.6728 25.9495 39.0043L25.6905 38.038L19.8926 39.5916C17.7578 40.1636 15.5636 38.8967 14.9916 36.762L13.6969 31.9303L12.7306 32.1893C10.0622 32.9043 7.31933 31.3207 6.60432 28.6523C5.88931 25.9838 7.47288 23.241 10.1413 22.526L11.1077 22.267L9.81302 17.4354C9.24101 15.3007 10.5079 13.1064 12.6426 12.5344L18.4406 10.9808L18.1817 10.0145C17.4667 7.34605 19.0502 4.60323 21.7187 3.88822C24.3871 3.17321 27.1299 4.75678 27.845 7.42523L28.1039 8.39156L33.9018 6.83799C36.0366 6.26599 38.2309 7.53285 38.8029 9.6676L40.0975 14.4992Z"
                                                            fill="#2D71F8" />
                                                    </svg>
                                                @endif
                                            </div>
                                            <div
                                                style="color: #161924; font-size: 15px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 18px;">
                                                Integrate Tools (Optional)
                                            </div>
                                            <div
                                                style="color: #707070; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 16px;">
                                                Connect payments and accounting to reduce manual work
                                            </div>
                                        </div>
                                        @if(isset($hasIntegrations) && $hasIntegrations)
                                            <div
                                                style="height: 34px; padding: 0 14px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                                                Completed
                                            </div>
                                        @elseif(isset($companyNameFilled) && $companyNameFilled)
                                            <a href="{{ url('addon-list') }}"
                                                style="height: 34px; padding: 0 14px; background: #2D71F8; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);">
                                                Add Integrations
                                            </a>
                                        @else
                                            <div
                                                style="height: 34px; padding: 0 14px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                                                Finish Setup to Continue
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="col-md-12" id="welcomeSection" @if(isset($showQuickSetup) && $showQuickSetup && !isset($_COOKIE['quickSetupHidden'])) style="display: none;" @endif>
                    <div class="welcome-section-container"
                        style="display: flex; flex-direction: row; gap: 20px; padding: 20px; align-items: center; justify-content: flex-start; flex-wrap: wrap;">
                        <div class="welcome-text-section"
                            style="display: flex; flex-direction: column; gap: 8px; align-items: flex-start; flex: 1 1 0; min-width: 200px;">
                            <h3 class="welcome-heading"
                                style="color: #030712; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 28px; font-weight: 500; line-height: 1.2; letter-spacing: -0.56px; margin: 0; text-transform: capitalize;">
                                Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!
                            </h3>
                            <div class="welcome-subtitle"
                                style="color: #707070; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 16px; font-weight: 500; line-height: normal; letter-spacing: -0.16px; margin: 0;">
                                Let's take a moment to assess the current state of your business
                            </div>
                        </div>

                        <!-- Book a Setup Button -->
                        <div class="book-setup-button-container" style="display: flex; align-items: center; flex-shrink: 0;">
                            <div id="bookSetupBtn"
                                style="padding-left: 24px; padding-right: 24px; padding-top: 12px; padding-bottom: 12px; background: #2D71F8; border-radius: 10px; border: none; justify-content: center; align-items: center; gap: 8px; display: inline-flex; cursor: pointer; transition: all 0.2s ease; white-space: nowrap;">
                                <div
                                    style="color: white; font-size: 14px; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-weight: 500; line-height: 20px; word-wrap: break-word;">
                                    Book a Setup</div>
                            </div>
                        </div>

                        @php
                            $revenue_profit_summary = $role_has_permissions_list->where('name', 'revenue_profit_summary')->first();
                          @endphp
                        @if($revenue_profit_summary)
                            <div class="filter-toggle"
                                style="display: flex; flex-direction: row; gap: 12px; align-items: center; background: transparent; border-radius: 0px !important; flex-shrink: 0;">
                                @if (\Auth::user()->role_id <= 2)
                                    <!-- Custom Warehouse Selector -->
                                    <div class="dropdown filter-dropdown" style="width: auto; min-width: 200px;">
                                        <div id="warehouse-selector" data-toggle="dropdown"
                                            style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03); cursor: pointer; white-space: nowrap;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                                fill="none" stroke="black" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 1 1 18 0z"></path>
                                                <circle cx="12" cy="10" r="3"></circle>
                                            </svg>
                                            <div id="main-warehouse-display"
                                                style="flex: 1 0 0; color: #030712; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 16px; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
                                                {{__('db.All Warehouse')}}
                                            </div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                                fill="none">
                                                <path d="M8 10L12 14L16 10" stroke="#030712" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div class="dropdown-menu custom-dropdown-menu"
                                            style="border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.08); padding: 8px; width: auto; min-width: 200px; margin-top: 8px;">
                                            <button class="dropdown-item warehouse-option active"
                                                style="border-radius: 8px; padding: 10px 16px; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 14px; font-weight: 500; background-color: #F3F4F6; color: #2D71F8; transition: all 0.2s;"
                                                data-value="0">
                                                {{__('db.All Warehouse')}}
                                            </button>
                                            @foreach($lims_warehouse_list as $warehouse)
                                                <button class="dropdown-item warehouse-option"
                                                    style="border-radius: 8px; padding: 10px 16px; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 14px; font-weight: 400; color: #030712; transition: all 0.2s;"
                                                    data-value="{{$warehouse->id}}">
                                                    {{$warehouse->name}}
                                                </button>
                                            @endforeach
                                        </div>
                                        <!-- Hidden real select for existing JS compatibility -->
                                    </div>
                                @endif

                                <!-- Custom Date Range Selector -->
                                <div class="dropdown filter-dropdown" style="width: auto; min-width: 200px;">
                                    <div id="date-range-selector" data-toggle="dropdown"
                                        style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03); cursor: pointer; white-space: nowrap;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                            fill="none">
                                            <path d="M6.25278 2.50098V5.00202" stroke="black" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M13.7567 2.50098V5.00202" stroke="black" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M2.5 7.91977H17.5062" stroke="black" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <rect x="2.5" y="3.75146" width="15.0062" height="13.7557" rx="3" stroke="black"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div id="main-date-display"
                                            style="flex: 1 0 0; color: #030712; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 16px; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
                                            {{__('db.Last 7 Days')}}
                                        </div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none">
                                            <path d="M8 10L12 14L16 10" stroke="#030712" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <div class="dropdown-menu custom-dropdown-menu"
                                        style="border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.08); padding: 8px; width: auto; min-width: 200px; margin-top: 8px;">
                                        <button class="dropdown-item date-btn"
                                            style="border-radius: 8px; padding: 10px 16px; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 14px; font-weight: 400; color: #030712; transition: all 0.2s;"
                                            data-start_date="{{date('Y-m-d')}}" data-end_date="{{date('Y-m-d')}}">
                                            {{__('db.Today')}}
                                        </button>
                                        <button class="dropdown-item date-btn active"
                                            style="border-radius: 8px; padding: 10px 16px; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 14px; font-weight: 500; background-color: #F3F4F6; color: #2D71F8; transition: all 0.2s;"
                                            data-start_date="{{date('Y-m-d', strtotime(' -7 day'))}}"
                                            data-end_date="{{date('Y-m-d')}}">
                                            {{__('db.Last 7 Days')}}
                                        </button>
                                        <button class="dropdown-item date-btn"
                                            style="border-radius: 8px; padding: 10px 16px; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 14px; font-weight: 400; color: #030712; transition: all 0.2s;"
                                            data-start_date="{{date('Y') . '-' . date('m') . '-' . '01'}}"
                                            data-end_date="{{date('Y-m-d')}}">
                                            {{__('db.This Month')}}
                                        </button>
                                        <button class="dropdown-item date-btn"
                                            style="border-radius: 8px; padding: 10px 16px; font-family: 'Geist Sans Variable', 'Geist Sans', 'Geist', sans-serif; font-size: 14px; font-weight: 400; color: #030712; transition: all 0.2s;"
                                            data-start_date="{{date('Y') . '-01' . '-01'}}" data-end_date="{{date('Y') . '-12' . '-31'}}">
                                            {{__('db.This Year')}}
                                        </button>
                                    </div>
                                    <style>
                                        .custom-dropdown-menu .dropdown-item:hover {
                                            background-color: #F9FAFB !important;
                                            color: #030712 !important;
                                        }

                                        .custom-dropdown-menu .dropdown-item.active {
                                            background-color: #E8F2FF !important;
                                            color: #2D71F8 !important;
                                        }
                                    </style>
                                </div>
                            </div>
                        @endif

                        @if(in_array('restaurant', explode(',', cache()->get('general_setting')->modules)))
                            @if(Auth::user()->role_id > 2 && isset(Auth::user()->service_staff))
                                @php
                                    $cooked = DB::table('sales')->where('waiter_id', Auth::user()->id)->where('sale_status', 5)->orWhere('sale_status', 6)->where('sales.created_at', '>=', now()->subDay())->count();
                                  @endphp
                            @elseif(Auth::user()->role_id <= 2)
                                @php
                                    $cooked = DB::table('sales')->where('sale_status', 6)->where('sales.created_at', '>=', now()->subDay())->count();
                                  @endphp
                            @endif
                        @endif
                        @if(in_array('restaurant', explode(',', cache()->get('general_setting')->modules)))
                            <a href="{{route('kitchen.dashboard')}}">
                                <div class="alert alert-warning alert-dismissible text-center mb-2">
                                    <i class="fa fa-bell mr-2"></i>
                                    <strong>{{$cooked}} {{__('db.Orders to serve')}}</strong>
                                </div>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- Counts Section -->
        <section class="dashboard-counts" style="margin-top: 0px !important; padding: 0px !important;">
            <div class="container-fluid">
                <div class="row dashboard-cards-row" style="align-items: stretch; margin-left: -8px; margin-right: -8px;">
                    @if($revenue_profit_summary)
                        <!-- All 8 cards in uniform grid: 4 per row on lg, 2 per row on smaller screens -->
                        <div class="col-6 col-lg-3 dashboard-card-col" style="display: flex; padding: 0 8px 8px 8px;">
                            <div class="wrapper count-title" style="flex: 1; min-height: 100px;">
                                <div class="metric-header">
                                    <div class="name"><strong style="color:#161924">Today's Sales</strong></div>
                                </div>
                                <div class="count-number todays-sales-data" style="color:#0D141D;">
                                    ${{number_format((float) ($todays_sales ?? 0), $general_setting->decimal, '.', ',')}}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 dashboard-card-col" style="display: flex; padding: 0 8px 8px 8px;">
                            <div class="wrapper count-title" style="flex: 1; min-height: 100px;">
                                <div class="metric-header">
                                    <div class="name"><strong style="color:#161924">MTD Sales</strong></div>
                                </div>
                                <div class="count-number mtd-sales-data" style="color:#0D141D;">
                                    ${{number_format((float) ($mtd_sales ?? 0), $general_setting->decimal, '.', ',')}}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 dashboard-card-col" style="display: flex; padding: 0 8px 8px 8px;">
                            <div class="wrapper count-title" style="flex: 1; min-height: 100px;">
                                <div class="metric-header">
                                    <div class="name"><strong style="color:#161924">Wallet Balance</strong></div>
                                </div>
                                <div class="count-number wallet-balance-data" style="color:#0D141D;">
                                    ${{number_format((float) ($wallet_balance ?? 0), $general_setting->decimal, '.', ',')}}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 dashboard-card-col" style="display: flex; padding: 0 8px 8px 8px;">
                            <div class="wrapper count-title" style="flex: 1; min-height: 100px;">
                                <div class="metric-header">
                                    <div class="name"><strong style="color:#161924">Total Expenses</strong></div>
                                </div>
                                <div class="count-number expense-data" style="color:#0D141D;">
                                    ${{number_format((float) $expense, $general_setting->decimal, '.', ',')}}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 dashboard-card-col" style="display: flex; padding: 0 8px 8px 8px;">
                            <div class="wrapper count-title" style="flex: 1; min-height: 100px;">
                                <div class="metric-header">
                                    <div class="name"><strong style="color:#161924">Net Profit</strong></div>
                                </div>
                                <div class="count-number profit-data" style="color:#0D141D;">
                                    ${{number_format((float) $profit, $general_setting->decimal, '.', ',')}}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 dashboard-card-col" style="display: flex; padding: 0 8px 8px 8px;">
                            <div class="wrapper count-title" style="flex: 1; min-height: 100px;">
                                <div class="metric-header">
                                    <div class="name"><strong style="color:#161924">Stock Value</strong></div>
                                </div>
                                <div class="count-number stock-value-data" style="color:#0D141D;">
                                    ${{number_format((float) ($stock_value ?? 0), $general_setting->decimal, '.', ',')}}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 dashboard-card-col" style="display: flex; padding: 0 8px 8px 8px;">
                            <div class="wrapper count-title" style="flex: 1; min-height: 100px;">
                                <div class="metric-header">
                                    <div class="name"><strong style="color:#161924">Stock Count</strong></div>
                                </div>
                                <div class="count-number stock-count-data" style="color:#0D141D;">
                                    {{number_format((float) ($stock_count ?? 0), 0, '.', ',')}}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 dashboard-card-col" style="display: flex; padding: 0 8px 8px 8px;">
                            <div class="wrapper count-title" style="flex: 1; min-height: 100px;">
                                <div class="metric-header">
                                    <div class="name"><strong style="color:#161924">Out of Stock SKU</strong></div>
                                </div>
                                <div class="count-number out-of-stock-count-data" style="color:#0D141D;">
                                    {{number_format((float) ($out_of_stock_count ?? 0), 0, '.', ',')}} SKUs
                                </div>
                            </div>
                        </div>

                        {{-- Sales Channel Card - COMMENTED OUT (not deleted) --}}
                        @if(false)
                            <div class="col-lg-4 col-md-6 col-12 form-group dashboard-sales-channel-column"
                                style="display: flex; align-items: stretch; flex: 1 1 320px;">
                                <div
                                    style="width: 100%; align-self: stretch; background: white; overflow: hidden; border-radius: 12px; outline: 1px solid #E5E7EB; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex;">
                                    <div
                                        style="align-self: stretch; padding: 20px; justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                                        <div
                                            style="text-align: center; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                            Sales Channel</div>
                                        <div class="timeframe-label"
                                            style="flex: 1 1 0; color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                            Last 7 days</div>
                                        <button type="button"
                                            style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1px 0.333px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px solid #E5E7EB; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex; border: none; cursor: pointer;">
                                            <!-- <div style="text-align: center; color: #030712; font-size: 8px; font-family: 'Geist', sans-serif; font-weight: 500; word-wrap: break-word;">See Details</div> -->
                                        </button>
                                    </div>
                                    <div
                                        style="align-self: stretch; flex: 1 1 0; padding: 20px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex; gap: 22px;">
                                        @php
                                            $total_channel_sales = ($pos_sales ?? 0) + ($digital_items_sales ?? 0) + ($invoice_payments ?? 0) + ($subscription_sales ?? 0);
                                            $max_channel_sales = max($pos_sales ?? 0, $digital_items_sales ?? 0, $invoice_payments ?? 0, $subscription_sales ?? 0);
                                            $pos_width = $max_channel_sales > 0 ? (($pos_sales ?? 0) / $max_channel_sales * 100) : 0;
                                            $digital_width = $max_channel_sales > 0 ? (($digital_items_sales ?? 0) / $max_channel_sales * 100) : 0;
                                            $invoice_width = $max_channel_sales > 0 ? (($invoice_payments ?? 0) / $max_channel_sales * 100) : 0;
                                            $subscription_width = $max_channel_sales > 0 ? (($subscription_sales ?? 0) / $max_channel_sales * 100) : 0;
                                          @endphp

                                        <!-- POS (In-Store) -->
                                        <div
                                            style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                                            <div
                                                style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                                                <div
                                                    style="text-align: center; color: #161924; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                    Retail</div>
                                                <div
                                                    style="text-align: center; color: #161924; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word;">
                                                    ${{number_format((float) ($pos_sales ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                            </div>
                                            <div
                                                style="align-self: stretch; height: 8px; position: relative; background: #F5F5F5; overflow: hidden; border-radius: 999px;">
                                                <div
                                                    style="width: {{$pos_width}}%; height: 8px; left: 0px; top: 0px; position: absolute; background: #2D71F8; border-radius: 999px;">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Digital Items -->
                                        <div
                                            style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                                            <div
                                                style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                                                <div
                                                    style="text-align: center; color: #161924; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                    Digital Items</div>
                                                <div
                                                    style="text-align: center; color: #161924; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word;">
                                                    ${{number_format((float) ($digital_items_sales ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                            </div>
                                            <div
                                                style="align-self: stretch; height: 8px; position: relative; background: #F5F5F5; overflow: hidden; border-radius: 999px;">
                                                <div
                                                    style="width: {{$digital_width}}%; height: 8px; left: 0px; top: 0px; position: absolute; background: #2D71F8; border-radius: 999px;">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Invoice Payments -->
                                        <div
                                            style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                                            <div
                                                style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                                                <div
                                                    style="text-align: center; color: #161924; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                    One Time Payments</div>
                                                <div
                                                    style="text-align: center; color: #161924; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word;">
                                                    ${{number_format((float) ($invoice_payments ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                            </div>
                                            <div
                                                style="align-self: stretch; height: 8px; position: relative; background: #F5F5F5; overflow: hidden; border-radius: 999px;">
                                                <div
                                                    style="width: {{$invoice_width}}%; height: 8px; left: 0px; top: 0px; position: absolute; background: #2D71F8; border-radius: 999px;">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Subscription -->
                                        <div
                                            style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                                            <div
                                                style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                                                <div
                                                    style="text-align: center; color: #161924; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                    Recurring Payments</div>
                                                <div
                                                    style="text-align: center; color: #161924; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word;">
                                                    ${{number_format((float) ($subscription_sales ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                            </div>
                                            <div
                                                style="align-self: stretch; height: 8px; position: relative; background: #F5F5F5; overflow: hidden; border-radius: 999px;">
                                                <div
                                                    style="width: {{$subscription_width}}%; height: 8px; left: 0px; top: 0px; position: absolute; background: #2D71F8; border-radius: 999px;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif

                    <!-- Payment Methods and Sales Summary Cards Row -->
                    <!-- Payment Methods and Sales Summary Cards Row -->
                    <div class="row mt-4"
                        style="width: 100%; padding: 20px; justify-content: flex-start; align-items: stretch; gap: 20px; display: flex; flex-wrap: wrap;">
                        <!-- Payment Methods Card -->
                        <div
                            style="flex: 1 1 340px; min-width: 280px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex;">
                            <!-- Header -->
                            <div
                                style="align-self: stretch; padding: 20px; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                <div
                                    style="text-align: center; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                    Payment Methods</div>
                                <div class="timeframe-label"
                                    style="flex: 1 1 0; color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                    Last 7 days</div>
                                <div
                                    style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1px 0.333px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex;">
                                    <!-- <div style="text-align: center; color: #030712; font-size: 8px; font-family: 'Geist', sans-serif; font-weight: 500; word-wrap: break-word;">See Details</div> -->
                                </div>
                            </div>

                            <!-- Tabs -->
                            <div
                                style="align-self: stretch; padding-bottom: 12px; padding-left: 16px; padding-right: 16px; border-bottom: 1px #E5E7EB solid; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                <div
                                    style="flex: 1 1 0; padding: 4px; background: #F3F4F6; overflow: hidden; border-radius: 8px; justify-content: flex-start; align-items: center; gap: 4px; display: flex;">
                                    <div id="pm-tab-all" onclick="switchPaymentMethodTab('combined')"
                                        style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.10); overflow: hidden; border-radius: 6px; outline: 1px #F5F5F5 solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer; transition: all 0.2s;">
                                        <div
                                            style="color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;">
                                            All</div>
                                    </div>
                                    <div id="pm-tab-retail" onclick="switchPaymentMethodTab('retail')"
                                        style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; opacity: 0.80; overflow: hidden; border-radius: 6px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer; transition: all 0.2s;">
                                        <div
                                            style="align-self: stretch; padding-left: 4px; padding-right: 4px; justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                                            <div
                                                style="color: #303030; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;">
                                                Retail</div>
                                        </div>
                                    </div>
                                    <div id="pm-tab-digital" onclick="switchPaymentMethodTab('digital')"
                                        style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; opacity: 0.80; overflow: hidden; border-radius: 6px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer; transition: all 0.2s;">
                                        <div
                                            style="flex: 1 1 0; align-self: stretch; padding-left: 4px; padding-right: 4px; justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                                            <div
                                                style="flex: 1 1 0; text-align: center; color: #303030; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;">
                                                Digital</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Content -->
                            <div
                                style="align-self: stretch; padding: 20px; position: relative; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 20px; display: flex;">
                                <!-- Total Amount and Transactions -->
                                <div
                                    style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex;">
                                    <div
                                        style="align-self: stretch; justify-content: flex-start; align-items: flex-end; gap: 8px; display: inline-flex;">
                                        @php
                                            // Keep Payment Methods totals aligned to active methods only (Cash + Cards).
                                            $pm_total_active_methods = ($combined_cash_amount ?? $cash_amount ?? 0) + ($combined_cards_amount ?? $cards_amount ?? 0);
                                        @endphp
                                        <div id="pm-total-amount"
                                            style="color: #030712; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; word-wrap: break-word;">
                                            {{-- Original (includes QR/Wallet/Credit-IOU/Others):
                                                ${{number_format((float) ($combined_payment_methods_amount ?? $total_payment_methods_amount ?? 0), $general_setting->decimal, '.', ',')}} --}}
                                            ${{number_format((float) ($pm_total_active_methods ?? 0), $general_setting->decimal, '.', ',')}}
                                        </div>
                                        <div id="pm-transactions-count"
                                            style="flex: 1 1 0; color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word;">
                                            {{number_format((float) ($combined_payment_methods_transactions ?? $total_payment_methods_transactions ?? 0), 0, '.', ',')}}
                                            transactions</div>
                                    </div>

                                    <!-- Progress Bar -->
                                    @php
                                        // Original (included removed methods):
                                        // $max_payment = max($cash_amount ?? 0, $cards_amount ?? 0, $qr_amount ?? 0, $credit_iou_amount ?? 0, $wallet_amount ?? 0, $others_amount ?? 0);
                                        $max_payment = max($cash_amount ?? 0, $cards_amount ?? 0);
                                        $cash_width = $max_payment > 0 ? (($cash_amount ?? 0) / $max_payment * 100) : 0;
                                        $cards_width = $max_payment > 0 ? (($cards_amount ?? 0) / $max_payment * 100) : 0;
                                        // $qr_width = $max_payment > 0 ? (($qr_amount ?? 0) / $max_payment * 100) : 0;
                                        // $credit_iou_width = $max_payment > 0 ? (($credit_iou_amount ?? 0) / $max_payment * 100) : 0;
                                        // $wallet_width = $max_payment > 0 ? (($wallet_amount ?? 0) / $max_payment * 100) : 0;
                                        // $others_width = $max_payment > 0 ? (($others_amount ?? 0) / $max_payment * 100) : 0;
                                    @endphp
                                    <div
                                        style="align-self: stretch; height: 16px; border-radius: 4px; justify-content: flex-start; align-items: center; gap: 2px; display: inline-flex;">
                                        <div id="pm-bar-cash"
                                            style="width: {{$cash_width}}%; align-self: stretch; opacity: 0.25; background: #2D71F8; border-radius: 4px; transition: width 0.3s;">
                                        </div>
                                        <div id="pm-bar-cards"
                                            style="width: {{$cards_width}}%; align-self: stretch; background: #049228; border-radius: 4px; transition: width 0.3s;">
                                        </div>
                                        {{-- <div id="pm-bar-qr"
                                            style="width: {{$qr_width}}%; align-self: stretch; opacity: 0.25; background: #E99F00; border-radius: 4px; transition: width 0.3s;">
                                        </div>
                                        <div id="pm-bar-wallet"
                                            style="width: {{$wallet_width}}%; align-self: stretch; opacity: 0.25; background: #D54033; border-radius: 4px; transition: width 0.3s;">
                                        </div>
                                        <div id="pm-bar-credit"
                                            style="width: {{$credit_iou_width}}%; align-self: stretch; opacity: 0.25; background: #A5DA08; border-radius: 4px; transition: width 0.3s; display: none;">
                                        </div>
                                        <div id="pm-bar-others"
                                            style="width: {{$others_width}}%; align-self: stretch; opacity: 0.25; background: #4A5565; border-radius: 4px; transition: width 0.3s; display: none;">
                                        </div> --}}
                                    </div>
                                </div>

                                <!-- Payment Method Items -->
                                <div
                                    style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: flex; flex-wrap: wrap;">
                                    <!-- Left Column -->
                                    <div
                                        style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex;">
                                        <!-- Cash -->
                                        <div
                                            style="align-self: stretch; opacity: 0.25; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                            <div
                                                style="width: 2px; align-self: stretch; background: #2D71F8; border-radius: 4px;">
                                            </div>
                                            <div
                                                style="flex: 1 1 0; align-self: stretch; flex-direction: column; justify-content: flex-end; align-items: flex-start; display: inline-flex;">
                                                <div id="pm-val-cash"
                                                    style="align-self: stretch; color: #030712; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 27px; word-wrap: break-word;">
                                                    ${{number_format((float) ($combined_cash_amount ?? $cash_amount ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                                <div
                                                    style="align-self: stretch; color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word;">
                                                    Cash</div>
                                            </div>
                                        </div>

                                        {{-- <!-- QR -->
                                        <div
                                            style="align-self: stretch; opacity: 0.25; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                            <div
                                                style="width: 2px; align-self: stretch; background: #E99F00; border-radius: 4px;">
                                            </div>
                                            <div
                                                style="flex: 1 1 0; align-self: stretch; flex-direction: column; justify-content: flex-end; align-items: flex-start; display: inline-flex;">
                                                <div id="pm-val-qr"
                                                    style="align-self: stretch; color: #030712; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 27px; word-wrap: break-word;">
                                                    ${{number_format((float) ($combined_qr_amount ?? $qr_amount ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                                <div
                                                    style="align-self: stretch; color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word;">
                                                    QR</div>
                                            </div>
                                        </div> --}}

                                        {{-- <!-- Credit/IOU -->
                                        <div
                                            style="align-self: stretch; opacity: 0.25; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                            <div
                                                style="width: 2px; align-self: stretch; background: #A5DA08; border-radius: 4px;">
                                            </div>
                                            <div
                                                style="flex: 1 1 0; align-self: stretch; flex-direction: column; justify-content: flex-end; align-items: flex-start; display: inline-flex;">
                                                <div id="pm-val-credit"
                                                    style="align-self: stretch; color: #030712; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 27px; word-wrap: break-word;">
                                                    ${{number_format((float) ($combined_credit_iou_amount ?? $credit_iou_amount ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                                <div
                                                    style="align-self: stretch; color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word;">
                                                    Credit/IOU</div>
                                            </div>
                                        </div> --}}
                                    </div>

                                    <!-- Right Column -->
                                    <div
                                        style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex;">
                                        <!-- Cards -->
                                        <div
                                            style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                            <div
                                                style="width: 2px; align-self: stretch; background: #049228; border-radius: 4px;">
                                            </div>
                                            <div
                                                style="flex: 1 1 0; align-self: stretch; flex-direction: column; justify-content: flex-end; align-items: flex-start; display: inline-flex;">
                                                <div id="pm-val-cards"
                                                    style="align-self: stretch; color: #030712; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 27px; word-wrap: break-word;">
                                                    ${{number_format((float) ($combined_cards_amount ?? $cards_amount ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                                <div
                                                    style="align-self: stretch; color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word;">
                                                    Cards</div>
                                            </div>
                                        </div>

                                        {{-- <!-- Wallet -->
                                        <div
                                            style="align-self: stretch; opacity: 0.25; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                            <div
                                                style="width: 2px; align-self: stretch; background: #D54033; border-radius: 4px;">
                                            </div>
                                            <div
                                                style="flex: 1 1 0; align-self: stretch; flex-direction: column; justify-content: flex-end; align-items: flex-start; display: inline-flex;">
                                                <div id="pm-val-wallet"
                                                    style="align-self: stretch; color: #030712; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 27px; word-wrap: break-word;">
                                                    ${{number_format((float) ($combined_wallet_amount ?? $wallet_amount ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                                <div
                                                    style="align-self: stretch; color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word;">
                                                    Wallet</div>
                                            </div>
                                        </div> --}}

                                        {{-- <!-- Others -->
                                        <div
                                            style="align-self: stretch; opacity: 0.25; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                            <div
                                                style="width: 2px; align-self: stretch; background: #4A5565; border-radius: 4px;">
                                            </div>
                                            <div
                                                style="flex: 1 1 0; align-self: stretch; flex-direction: column; justify-content: flex-end; align-items: flex-start; display: inline-flex;">
                                                <div id="pm-val-others"
                                                    style="align-self: stretch; color: #030712; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 27px; word-wrap: break-word;">
                                                    ${{number_format((float) ($combined_others_amount ?? $others_amount ?? 0), $general_setting->decimal, '.', ',')}}
                                                </div>
                                                <div
                                                    style="align-self: stretch; color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word;">
                                                    Others</div>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sales Summary Card -->
                        <div
                            style="flex: 1 1 340px; min-width: 280px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex;">
                            <!-- Header -->
                            <div
                                style="align-self: stretch; padding: 20px; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                <div
                                    style="text-align: center; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                    Sales Summary</div>
                                <div class="timeframe-label"
                                    style="flex: 1 1 0; color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                    Last 7 days</div>
                                <div
                                    style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1px 0.333px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex;">
                                    <!-- <div style="text-align: center; color: #030712; font-size: 8px; font-family: 'Geist', sans-serif; font-weight: 500; word-wrap: break-word;">See Details</div> -->
                                </div>
                            </div>

                            <!-- Tabs -->
                            <div
                                style="align-self: stretch; padding-bottom: 12px; padding-left: 16px; padding-right: 16px; border-bottom: 1px #E5E7EB solid; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex;">
                                <div
                                    style="flex: 1 1 0; padding: 4px; background: #F3F4F6; overflow: hidden; border-radius: 8px; justify-content: flex-start; align-items: center; gap: 4px; display: flex;">
                                    <div id="ss-tab-retail" onclick="switchSalesSummaryTab('retail')"
                                        style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.10); overflow: hidden; border-radius: 6px; outline: 1px #F5F5F5 solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer; transition: all 0.2s;">
                                        <div
                                            style="color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;">
                                            Retail</div>
                                    </div>
                                    <div id="ss-tab-digital" onclick="switchSalesSummaryTab('digital')"
                                        style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; opacity: 0.80; overflow: hidden; border-radius: 6px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer; transition: all 0.2s;">
                                        <div
                                            style="align-self: stretch; padding-left: 4px; padding-right: 4px; justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                                            <div
                                                style="color: #303030; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;">
                                                Digital Items</div>
                                        </div>
                                    </div>
                                    <div id="ss-tab-combined" onclick="switchSalesSummaryTab('combined')"
                                        style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; opacity: 0.80; overflow: hidden; border-radius: 6px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer; transition: all 0.2s;">
                                        <div
                                            style="flex: 1 1 0; align-self: stretch; padding-left: 4px; padding-right: 4px; justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                                            <div
                                                style="flex: 1 1 0; text-align: center; color: #303030; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;">
                                                Combined</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Content -->
                            <div
                                style="align-self: stretch; flex: 1 1 0; padding: 20px; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex; flex-wrap: wrap;">
                                <div
                                    style="flex: 1 1 0; align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: inline-flex;">
                                    <!-- Sales Card -->
                                    <div
                                        style="align-self: stretch; flex: 1 1 0; padding: 16px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: flex; min-height: 100px;">
                                        <div
                                            style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex;">
                                            <div
                                                style="flex: 1 1 0; color: #161924; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                                Sales</div>
                                        </div>
                                        <div id="ss-sales"
                                            style="align-self: stretch; color: #030712; font-size: 28px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 33.60px; word-wrap: break-word;">
                                            ${{number_format((float) ($pos_sales_summary ?? 0), $general_setting->decimal, '.', ',')}}
                                        </div>
                                    </div>

                                    <!-- Transactions and Margin Row -->
                                    <div
                                        style="align-self: stretch; flex: 1 1 0; justify-content: center; align-items: center; gap: 12px; display: flex; flex-wrap: wrap;">
                                        <!-- Transactions Card -->
                                        <div
                                            style="flex: 1 1 0; align-self: stretch; padding: 16px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex;">
                                            <div
                                                style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex;">
                                                <div
                                                    style="flex: 1 1 0; color: #161924; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                                    Transactions</div>
                                            </div>
                                            <div id="ss-transactions"
                                                style="align-self: stretch; color: #030712; font-size: 28px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 33.60px; word-wrap: break-word;">
                                                {{number_format((float) ($pos_transactions_count ?? 0), 0, '.', ',')}}</div>
                                        </div>

                                        <!-- Margin Card -->
                                        <div
                                            style="flex: 1 1 0; align-self: stretch; padding: 16px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex;">
                                            <div
                                                style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex;">
                                                <div
                                                    style="flex: 1 1 0; color: #161924; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                                    Net Profit</div>
                                            </div>
                                            <div id="ss-margin"
                                                style="align-self: stretch; color: #030712; font-size: 28px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 33.60px; word-wrap: break-word;">
                                                ${{number_format((float) ($pos_margin ?? 0), $general_setting->decimal, '.', ',')}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $cash_flow = $role_has_permissions_list->where('name', 'cash_flow')->first();
                    @endphp
                    @if($cash_flow)
                        <div class="row mt-4 dashboard-charts-row" style="width: 100%; margin: 0; display: flex; flex-wrap: wrap; gap: 20px; align-items: stretch;">
                            <div class="col-md-6 dashboard-chart-card" style="padding: 0; display: flex; align-items: stretch; flex: 1 1 calc(50% - 10px); min-width: 340px; max-width: 100%;">
                                <div
                                    style="align-self: stretch; padding: 20px; background: white; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-end; gap: 20px; display: inline-flex; width: 100%; flex: 1;">
                                    <!-- Header -->
                                    <div
                                        style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex;">
                                        <div
                                            style="color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                            Cashflow Chart</div>
                                        <div style="position: relative;">
                                            <div id="cashflow-timeframe-dropdown"
                                                style="height: 36px; padding-left: 16px; padding-right: 12px; background: white; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 8px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 8px; display: flex; cursor: pointer;">
                                                <div id="cashflow-timeframe-display" class="timeframe-label"
                                                    style="text-align: center; color: #030712; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word;">
                                                    Last 7 days</div>
                                                <div style="width: 16px; height: 16px; position: relative;">
                                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        style="position: absolute; left: 0px; top: 0px;">
                                                        <path d="M5.33333 6.66667L8 9.33333L10.6667 6.66667" stroke="#030712"
                                                            stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="cashflow-timeframe-options"
                                                style="display: none; position: absolute; top: 100%; right: 0; margin-top: 4px; background: white; border-radius: 10px; outline: 1px #E5E7EB solid; box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1); z-index: 1000; overflow: hidden; min-width: 150px;">
                                                <div class="cashflow-timeframe-option" data-days="7"
                                                    style="padding: 12px 16px; color: #030712; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 400; cursor: pointer; border-bottom: 1px solid #F5F5F5; transition: background-color 0.2s;">
                                                    Last 7 days
                                                </div>
                                                <div class="cashflow-timeframe-option" data-days="30"
                                                    style="padding: 12px 16px; color: #030712; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 400; cursor: pointer; border-bottom: 1px solid #F5F5F5; transition: background-color 0.2s;">
                                                    Last 30 days
                                                </div>
                                                <div class="cashflow-timeframe-option" data-days="all"
                                                    style="padding: 12px 16px; color: #030712; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 400; cursor: pointer; transition: background-color 0.2s;">
                                                    All time
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Chart -->
                                    <div class="chart-area-wrapper" style="position: relative; align-self: stretch; height: 237px; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; overflow: hidden; max-width: 100%; min-width: 0;">
                                        <div class="chart-loading-overlay" id="cashflow-chart-loading" style="display: none; position: absolute; inset: 0; background: rgba(255,255,255,0.85); z-index: 100; align-items: center; justify-content: center; border-radius: 8px;">
                                            <div style="display: flex; flex-direction: column; align-items: center; gap: 12px;">
                                                <div class="spinner-border text-primary" role="status" style="width: 2rem; height: 2rem;"></div>
                                                <span style="color: #6A7282; font-size: 14px;">Loading chart...</span>
                                            </div>
                                        </div>
                                        <!-- Y-Axis Labels -->
                                        <div id="cashflow-chart-ylabels"
                                            style="width: 32px; align-self: stretch; padding-bottom: 40px; flex-direction: column; justify-content: space-between; align-items: flex-start; display: inline-flex;">
                                            @php
                                                $y_axis_labels = [];
                                                $y_steps = 4;
                                                for ($i = $y_steps; $i >= 0; $i--) {
                                                    $value = ($cashflow_chart_max_value / $y_steps) * $i;
                                                    if ($value >= 1000) {
                                                        $y_axis_labels[] = number_format($value / 1000, 0) . 'k';
                                                    } else {
                                                        $y_axis_labels[] = number_format($value, 0);
                                                    }
                                                }
                                            @endphp
                                            @foreach($y_axis_labels as $label)
                                                <div style="width: 21px; height: 9px; position: relative;">
                                                    <div
                                                        style="left: 0px; top: 0px; position: absolute; color: #030712; font-size: 12px; font-family: 'Inter', sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word;">
                                                        {{$label}}</div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Chart Bars -->
                                        <div class="chart-scroll-zone"
                                            style="flex: 1 1 0; align-self: stretch; flex-direction: column; justify-content: flex-end; align-items: stretch; gap: 16px; display: flex; min-width: 0;">
                                            <div class="chart-bars-and-labels" style="display: inline-flex; flex-direction: column; align-items: stretch; min-width: min-content; width: 100%;">
                                            <div style="height: 197px; position: relative; flex-shrink: 0; align-self: stretch;"
                                                id="cashflow-chart-container">
                                                <div id="cashflow-chart-bars"
                                                    style="width: 100%; min-width: min-content; height: 197px; justify-content: flex-start; align-items: flex-end; display: flex; gap: 0;">
                                                    @php
                                                        $chart_height = 197;
                                                        $cashflow_count = count($cashflow_chart_dates);
                                                        $bar_groups = [];
                                                        for ($i = 0; $i < $cashflow_count; $i++) {
                                                            $sales_val = $cashflow_chart_sales[$i] ?? 0;
                                                            $purchases_val = $cashflow_chart_purchases[$i] ?? 0;
                                                            $expenses_val = $cashflow_chart_expenses[$i] ?? 0;
                                                            $effective_max = $cashflow_chart_max_value > 0 ? $cashflow_chart_max_value : 1;
                                                            $sales_height = ($sales_val / $effective_max) * $chart_height;
                                                            $purchases_height = ($purchases_val / $effective_max) * $chart_height;
                                                            $expenses_height = ($expenses_val / $effective_max) * $chart_height;
                                                            $d = $cashflow_chart_dates[$i] ?? '';
                                                            $full_date = $d ? ($d . '/' . date('Y')) : '';
                                                            $bar_groups[] = [
                                                                'sales_height' => max(0, round($sales_height)),
                                                                'purchases_height' => max(0, round($purchases_height)),
                                                                'expenses_height' => max(0, round($expenses_height)),
                                                                'sales_value' => $sales_val,
                                                                'purchases_value' => $purchases_val,
                                                                'expenses_value' => $expenses_val,
                                                                'date' => $cashflow_chart_dates[$i] ?? '',
                                                                'full_date' => $full_date ?: (isset($cashflow_chart_dates[$i]) ? $cashflow_chart_dates[$i] : '')
                                                            ];
                                                        }
                                                    @endphp
                                                    @foreach($bar_groups as $index => $bar)
                                                        <div class="cashflow-bar-group" data-index="{{$index}}"
                                                            data-sales="{{$bar['sales_value']}}"
                                                            data-purchases="{{$bar['purchases_value']}}"
                                                            data-expenses="{{$bar['expenses_value']}}" data-date="{{$bar['full_date']}}"
                                                            style="flex: 1 0 28px; align-self: stretch; padding-left: 2px; padding-right: 2px; justify-content: center; align-items: flex-end; display: flex; position: relative; cursor: pointer; gap: 4px;">
                                                            <div
                                                                style="width: 100%; min-width: 6px; max-width: 20px; height: {{$bar['sales_height']}}px; min-height: {{$bar['sales_height'] > 0 ? 2 : 0}}px; background: #2D71F8; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                                                            </div>
                                                            <div
                                                                style="width: 100%; min-width: 6px; max-width: 20px; height: {{$bar['purchases_height']}}px; min-height: {{$bar['purchases_height'] > 0 ? 2 : 0}}px; background: #049228; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                                                            </div>
                                                            <div
                                                                style="width: 100%; min-width: 6px; max-width: 20px; height: {{$bar['expenses_height']}}px; min-height: {{$bar['expenses_height'] > 0 ? 2 : 0}}px; background: #FF8C42; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <!-- Tooltip (hidden by default) -->
                                                <div id="cashflow-tooltip"
                                                    style="padding-left: 16px; padding-right: 16px; padding-top: 12px; padding-bottom: 12px; position: absolute; background: #030712; box-shadow: 0px 2.56px 5.11px rgba(0, 0, 0, 0.04); border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: none; z-index: 1000; pointer-events: none;">
                                                    <div style="color: white; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;"
                                                        id="tooltip-date">Wednesday, 17/11/2025</div>
                                                    <div
                                                        style="justify-content: center; align-items: center; gap: 8px; display: inline-flex;">
                                                        <div
                                                            style="text-align: center; justify-content: flex-end; display: flex; flex-direction: column; color: #99A1AF; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word;">
                                                            Sales</div>
                                                        <div style="color: white; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word;"
                                                            id="tooltip-sales">$10,200</div>
                                                    </div>
                                                    <div
                                                        style="opacity: 0.50; justify-content: center; align-items: center; gap: 8px; display: inline-flex;">
                                                        <div
                                                            style="text-align: center; justify-content: flex-end; display: flex; flex-direction: column; color: #99A1AF; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word;">
                                                            Stock in</div>
                                                        <div style="color: white; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word;"
                                                            id="tooltip-purchases">$4,800</div>
                                                    </div>
                                                    <div
                                                        style="opacity: 0.50; justify-content: center; align-items: center; gap: 8px; display: inline-flex;">
                                                        <div
                                                            style="justify-content: flex-end; display: flex; flex-direction: column; color: #99A1AF; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word;">
                                                            Expenses</div>
                                                        <div style="color: white; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word;"
                                                            id="tooltip-expenses">$4,100</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- X-Axis Labels -->
                                            <div id="cashflow-chart-xlabels"
                                                style="justify-content: flex-start; align-items: center; display: flex; align-self: stretch; min-width: min-content;">
                                                @foreach($cashflow_chart_dates as $date)
                                                    <div class="chart-x-label-item"
                                                        style="flex: 1 0 28px; height: 24px; padding-left: 4px; padding-right: 4px; padding-top: 8px; padding-bottom: 8px; justify-content: center; align-items: center; gap: 4px; display: flex;">
                                                        <div
                                                            style="text-align: center; color: #4A5565; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;">
                                                            {{$date}}</div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Legend -->
                                    <div
                                        style="align-self: stretch; justify-content: center; align-items: center; gap: 16px; display: inline-flex;">
                                        <div style="justify-content: flex-start; align-items: center; gap: 6px; display: flex;">
                                            <div style="width: 12px; height: 12px; background: #2D71F8; border-radius: 4px;"></div>
                                            <div
                                                style="color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                Sales</div>
                                        </div>
                                        <div style="justify-content: flex-start; align-items: center; gap: 6px; display: flex;">
                                            <div style="width: 12px; height: 12px; background: #049228; border-radius: 4px;"></div>
                                            <div
                                                style="color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                Stock in</div>
                                        </div>
                                        <div style="justify-content: flex-start; align-items: center; gap: 6px; display: flex;">
                                            <div style="width: 12px; height: 12px; background: #FF8C42; border-radius: 4px;"></div>
                                            <div
                                                style="color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                Expenses</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Profit Overview Chart -->
                            <div class="col-md-6 dashboard-chart-card" style="padding: 0; display: flex; align-items: stretch; flex: 1 1 calc(50% - 10px); min-width: 340px; max-width: 100%;">
                                <div
                                    style="align-self: stretch; padding: 20px; background: white; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-end; gap: 20px; display: inline-flex; width: 100%; flex: 1;">
                                    <!-- Header -->
                                    <div
                                        style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex;">
                                        <div
                                            style="color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word;">
                                            Profit Overview</div>
                                        <div style="position: relative;">
                                            <div id="profit-timeframe-dropdown"
                                                style="height: 36px; padding-left: 16px; padding-right: 12px; background: white; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 8px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 8px; display: flex; cursor: pointer;">
                                                <div id="profit-timeframe-display" class="timeframe-label"
                                                    style="text-align: center; color: #030712; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word;">
                                                    Last 7 days</div>
                                                <div style="width: 16px; height: 16px; position: relative;">
                                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        style="position: absolute; left: 0px; top: 0px;">
                                                        <path d="M5.33333 6.66667L8 9.33333L10.6667 6.66667" stroke="#030712"
                                                            stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="profit-timeframe-options"
                                                style="display: none; position: absolute; top: 100%; right: 0; margin-top: 4px; background: white; border-radius: 10px; outline: 1px #E5E7EB solid; box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1); z-index: 1000; overflow: hidden; min-width: 150px;">
                                                <div class="profit-timeframe-option" data-days="7"
                                                    style="padding: 12px 16px; color: #030712; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 400; cursor: pointer; border-bottom: 1px solid #F5F5F5; transition: background-color 0.2s;">
                                                    Last 7 days
                                                </div>
                                                <div class="profit-timeframe-option" data-days="30"
                                                    style="padding: 12px 16px; color: #030712; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 400; cursor: pointer; border-bottom: 1px solid #F5F5F5; transition: background-color 0.2s;">
                                                    Last 30 days
                                                </div>
                                                <div class="profit-timeframe-option" data-days="all"
                                                    style="padding: 12px 16px; color: #030712; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 400; cursor: pointer; transition: background-color 0.2s;">
                                                    All time
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Chart -->
                                    <div class="chart-area-wrapper" style="position: relative; align-self: stretch; flex: 1 1 0; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; min-height: 237px; overflow: hidden; max-width: 100%; min-width: 0;">
                                        <div class="chart-loading-overlay" id="profit-chart-loading" style="display: none; position: absolute; inset: 0; background: rgba(255,255,255,0.85); z-index: 100; align-items: center; justify-content: center; border-radius: 8px;">
                                            <div style="display: flex; flex-direction: column; align-items: center; gap: 12px;">
                                                <div class="spinner-border text-primary" role="status" style="width: 2rem; height: 2rem;"></div>
                                                <span style="color: #6A7282; font-size: 14px;">Loading chart...</span>
                                            </div>
                                        </div>
                                        <!-- Y-Axis Labels (0 to max, all bars go up) -->
                                        <div id="profit-chart-ylabels"
                                            style="width: 32px; align-self: stretch; padding-bottom: 40px; flex-direction: column; justify-content: space-between; align-items: flex-start; display: inline-flex;">
                                            @php
                                                $profit_y_labels = [];
                                                $profit_y_steps = 4;
                                                $profit_effective_max = $profit_chart_max_abs_value > 0 ? $profit_chart_max_abs_value : 1;
                                                for ($i = $profit_y_steps; $i >= 0; $i--) {
                                                    $value = ($profit_effective_max / $profit_y_steps) * $i;
                                                    if ($value >= 1000) {
                                                        $profit_y_labels[] = number_format($value / 1000, 1) . 'k';
                                                    } else {
                                                        $profit_y_labels[] = number_format($value, 0);
                                                    }
                                                }
                                            @endphp
                                            @foreach($profit_y_labels as $label)
                                                <div style="width: 21px; height: 9px; position: relative;">
                                                    <div
                                                        style="left: 0px; top: 0px; position: absolute; color: #030712; font-size: 12px; font-family: 'Inter', sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word;">
                                                        {{$label}}</div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Chart Bars -->
                                        <div class="chart-scroll-zone"
                                            style="flex: 1 1 0; align-self: stretch; flex-direction: column; justify-content: flex-end; align-items: stretch; gap: 16px; display: flex; min-width: 0;">
                                            <div class="chart-bars-and-labels" style="display: inline-flex; flex-direction: column; align-items: stretch; min-width: min-content; width: 100%;">
                                            <div style="height: 197px; position: relative; flex-shrink: 0; align-self: stretch;"
                                                id="profit-chart-container">
                                                <div id="profit-chart-bars"
                                                    style="width: 100%; min-width: min-content; height: 197px; justify-content: flex-start; align-items: flex-end; display: flex; gap: 0;">
                                                    @php
                                                        $profit_chart_height = 197;
                                                        $profit_count = count($profit_chart_dates);
                                                        $profit_effective_max = $profit_chart_max_abs_value > 0 ? $profit_chart_max_abs_value : 1;
                                                        $profit_bar_groups = [];
                                                        for ($i = 0; $i < $profit_count; $i++) {
                                                            $sales_val = $profit_chart_sales[$i] ?? 0;
                                                            $expenses_val = $profit_chart_expenses[$i] ?? 0;
                                                            $profit_val = $profit_chart_profits[$i] ?? 0;
                                                            $profit_abs = abs($profit_val);
                                                            $sales_height = ($sales_val / $profit_effective_max) * $profit_chart_height;
                                                            $expenses_height = ($expenses_val / $profit_effective_max) * $profit_chart_height;
                                                            $profit_height = ($profit_abs / $profit_effective_max) * $profit_chart_height;
                                                            $profit_color = $profit_val >= 0 ? '#22C55E' : '#EF4444';
                                                            $d_p = $profit_chart_dates[$i] ?? '';
                                                            $full_date_p = $d_p ? ($d_p . '/' . date('Y')) : '';
                                                            $profit_bar_groups[] = [
                                                                'sales_height' => max(0, round($sales_height)),
                                                                'expenses_height' => max(0, round($expenses_height)),
                                                                'profit_height' => max(0, round($profit_height)),
                                                                'profit_color' => $profit_color,
                                                                'sales_value' => $sales_val,
                                                                'expenses_value' => $expenses_val,
                                                                'profit_value' => $profit_val,
                                                                'date' => $profit_chart_dates[$i] ?? '',
                                                                'full_date' => $full_date_p ?: ($profit_chart_dates[$i] ?? '')
                                                            ];
                                                        }
                                                    @endphp
                                                    @foreach($profit_bar_groups as $index => $bar)
                                                        <div class="profit-bar-group" data-index="{{$index}}"
                                                            data-sales="{{$bar['sales_value']}}"
                                                            data-expenses="{{$bar['expenses_value']}}"
                                                            data-profit="{{$bar['profit_value']}}" data-date="{{$bar['full_date']}}"
                                                            style="flex: 1 0 28px; align-self: stretch; padding-left: 2px; padding-right: 2px; justify-content: center; align-items: flex-end; display: flex; position: relative; cursor: pointer; gap: 4px;">
                                                            <div
                                                                style="width: 100%; min-width: 6px; max-width: 20px; height: {{$bar['sales_height']}}px; min-height: {{$bar['sales_height'] > 0 ? 2 : 0}}px; background: #2D71F8; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                                                            </div>
                                                            <div
                                                                style="width: 100%; min-width: 6px; max-width: 20px; height: {{$bar['expenses_height']}}px; min-height: {{$bar['expenses_height'] > 0 ? 2 : 0}}px; background: #FF8075; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                                                            </div>
                                                            <div
                                                                style="width: 100%; min-width: 6px; max-width: 20px; height: {{$bar['profit_height']}}px; min-height: {{$bar['profit_height'] > 0 ? 2 : 0}}px; background: {{$bar['profit_color']}}; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <!-- Tooltip (hidden by default) -->
                                                <div id="profit-tooltip"
                                                    style="padding-left: 16px; padding-right: 16px; padding-top: 12px; padding-bottom: 12px; position: absolute; background: #030712; box-shadow: 0px 2.56px 5.11px rgba(0, 0, 0, 0.04); border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: none; z-index: 1000; pointer-events: none;">
                                                    <div style="color: white; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;"
                                                        id="profit-tooltip-date">Sunday, 14/11/2025</div>
                                                    <div
                                                        style="justify-content: center; align-items: center; gap: 8px; display: inline-flex;">
                                                        <div
                                                            style="text-align: center; justify-content: flex-end; display: flex; flex-direction: column; color: #99A1AF; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word;">
                                                            Sales</div>
                                                        <div style="color: white; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word;"
                                                            id="profit-tooltip-sales">$20,700</div>
                                                    </div>
                                                    <div
                                                        style="opacity: 0.50; justify-content: center; align-items: center; gap: 8px; display: inline-flex;">
                                                        <div
                                                            style="text-align: center; justify-content: flex-end; display: flex; flex-direction: column; color: #99A1AF; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word;">
                                                            Expenses</div>
                                                        <div style="color: white; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word;"
                                                            id="profit-tooltip-expenses">$10,200</div>
                                                    </div>
                                                    <div
                                                        style="width: 100%; height: 1px; background: white; opacity: 0.20; border-radius: 2px;">
                                                    </div>
                                                    <div
                                                        style="opacity: 0.50; justify-content: center; align-items: center; gap: 8px; display: inline-flex;">
                                                        <div
                                                            style="justify-content: flex-end; display: flex; flex-direction: column; color: #99A1AF; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word;">
                                                            Profit</div>
                                                        <div style="color: white; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word;"
                                                            id="profit-tooltip-profit">$10,500</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- X-Axis Labels -->
                                            <div id="profit-chart-xlabels"
                                                style="justify-content: flex-start; align-items: center; display: flex; align-self: stretch; min-width: min-content;">
                                                @foreach($profit_chart_dates as $date)
                                                    <div class="chart-x-label-item"
                                                        style="flex: 1 0 28px; height: 24px; padding-left: 4px; padding-right: 4px; padding-top: 8px; padding-bottom: 8px; justify-content: center; align-items: center; gap: 4px; display: flex;">
                                                        <div
                                                            style="text-align: center; color: #4A5565; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word;">
                                                            {{$date}}</div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Legend -->
                                    <div
                                        style="align-self: stretch; justify-content: center; align-items: center; gap: 16px; display: inline-flex;">
                                        <div style="justify-content: flex-start; align-items: center; gap: 6px; display: flex;">
                                            <div style="width: 12px; height: 12px; background: #2D71F8; border-radius: 4px;"></div>
                                            <div
                                                style="color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                Sales</div>
                                        </div>
                                        <div style="justify-content: flex-start; align-items: center; gap: 6px; display: flex;">
                                            <div style="width: 12px; height: 12px; background: #FF8075; border-radius: 4px;"></div>
                                            <div
                                                style="color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                Expenses</div>
                                        </div>
                                        <div style="justify-content: flex-start; align-items: center; gap: 6px; display: flex;">
                                            <div style="width: 12px; height: 12px; background: #22C55E; border-radius: 4px;"></div>
                                            <div
                                                style="color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word;">
                                                Profit</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    @endif

                        <!-- Top Products Section (Below Cashflow/Profit Charts) -->
                        <div class="dashboard-flex-row"
                            style="width: 100%; padding: 20px; justify-content: center; align-items: stretch; gap: 20px; display: flex; flex-wrap: wrap;">
                            <!-- Top Physical Products -->
                            <div
                                style="flex: 1 1 340px; align-self: stretch; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                                <div
                                    style="align-self: stretch; padding: 20px; justify-content: flex-start; align-items: center; gap: 8px; display: flex; flex-wrap: wrap;">
                                    <div
                                        style="text-align: center; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                        Top Retail Products</div>
                                    <div
                                        style="flex: 1 1 0; color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                        Last 7 days</div>
                                    <div
                                        style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex">
                                        <!-- <div style="text-align: center; color: #030712; font-size: 8px; font-family: 'Geist', sans-serif; font-weight: 500; word-wrap: break-word">See Details</div> -->
                                    </div>
                                </div>
                                <div
                                    style="align-self: stretch; flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                                    <div
                                        style="align-self: stretch; background: #F9FAFB; overflow: hidden; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; display: inline-flex">
                                        <div
                                            style="width: 184px; padding-left: 20px; padding-right: 20px; padding-top: 10px; padding-bottom: 10px; justify-content: flex-start; align-items: center; gap: 10px; display: flex">
                                            <div
                                                style="color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word">
                                                Product</div>
                                        </div>
                                        <div
                                            style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; padding-top: 10px; padding-bottom: 10px; justify-content: center; align-items: center; gap: 10px; display: flex">
                                            <div
                                                style="color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word">
                                                Items sold</div>
                                        </div>
                                        <div
                                            style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; padding-top: 10px; padding-bottom: 10px; justify-content: center; align-items: center; gap: 10px; display: flex">
                                            <div
                                                style="text-align: right; color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word">
                                                Revenue</div>
                                        </div>
                                    </div>
                                    <div class="top-products-list"
                                        style="align-self: stretch; flex: 1 1 0; padding-top: 8px; padding-bottom: 8px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                                        @php
                                            $rank_colors = ['#E99F00', '#2D71F8', '#6A7282', '#6A7282', '#6A7282'];
                                        @endphp
                                        @foreach($top_physical_products as $index => $product)
                                            <div class="top-products-list-item"
                                                style="align-self: stretch; justify-content: flex-start; display: inline-flex; padding: 4px 0;">
                                                <div class="top-products-product-cell"
                                                    style="width: 184px; padding-left: 20px; padding-right: 20px; justify-content: flex-start; gap: 12px; display: flex; min-height: 48px;">
                                                    <div class="top-products-icon-badge"
                                                        style="background: #F9FAFB; border: 1px {{$rank_colors[$index] ?? '#6A7282'}} solid;">
                                                        @if($product->image)
                                                            <img src="{{url('/images/product')}}/{{$product->image}}"
                                                                alt="{{$product->name}}" />
                                                        @else
                                                            <span style="color: #6A7282; font-size: 8px;">No Img</span>
                                                        @endif
                                                        <div style="position: absolute; bottom: 2px; right: 2px; width: 16px; height: 16px; background: {{$rank_colors[$index] ?? '#6A7282'}}; border-radius: 3px; color: white; font-size: 9px; font-weight: 600; display: flex; align-items: center; justify-content: center;">{{$index + 1}}</div>
                                                    </div>
                                                    <div class="top-products-name"
                                                        style="flex: 1; min-width: 0; color: #030712; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 1.4;">
                                                        {{$product->name}}</div>
                                                </div>
                                                <div
                                                    style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; justify-content: center; align-items: flex-start; gap: 10px; display: flex; padding-top: 12px;">
                                                    <div
                                                        style="width: 37px; text-align: center; color: #030712; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">
                                                        {{number_format((float) $product->items_sold, 0, '.', ',')}}</div>
                                                </div>
                                                <div
                                                    style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; justify-content: center; align-items: flex-start; gap: 10px; display: flex; padding-top: 12px;">
                                                    <div
                                                        style="text-align: center; color: #030712; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">
                                                        ${{number_format((float) $product->revenue, $general_setting->decimal, '.', ',')}}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if($top_physical_products->count() == 0)
                                            <div
                                                style="align-self: stretch; padding: 20px; text-align: center; color: #6A7282; font-size: 12px;">
                                                No physical products sold in the last 7 days</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Top Digital Products -->
                            <div
                                style="flex: 1 1 340px; align-self: stretch; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                                <div
                                    style="align-self: stretch; padding: 20px; justify-content: flex-start; align-items: center; gap: 8px; display: flex; flex-wrap: wrap;">
                                    <div
                                        style="text-align: center; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                        Top Digital Products</div>
                                    <div
                                        style="flex: 1 1 0; color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                        Last 7 days</div>
                                    <div
                                        style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex">
                                        <!-- <div style="text-align: center; color: #030712; font-size: 8px; font-family: 'Geist', sans-serif; font-weight: 500; word-wrap: break-word">See Details</div> -->
                                    </div>
                                </div>
                                <div
                                    style="align-self: stretch; flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                                    <div
                                        style="align-self: stretch; background: #F9FAFB; overflow: hidden; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; display: inline-flex">
                                        <div
                                            style="width: 184px; padding-left: 20px; padding-right: 20px; padding-top: 10px; padding-bottom: 10px; justify-content: flex-start; align-items: center; gap: 10px; display: flex">
                                            <div
                                                style="color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word">
                                                Product</div>
                                        </div>
                                        <div
                                            style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; padding-top: 10px; padding-bottom: 10px; justify-content: center; align-items: center; gap: 10px; display: flex">
                                            <div
                                                style="color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word">
                                                Items sold</div>
                                        </div>
                                        <div
                                            style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; padding-top: 10px; padding-bottom: 10px; justify-content: center; align-items: center; gap: 10px; display: flex">
                                            <div
                                                style="text-align: right; color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; word-wrap: break-word">
                                                Revenue</div>
                                        </div>
                                    </div>
                                    <div class="top-products-list"
                                        style="align-self: stretch; flex: 1 1 0; padding-top: 8px; padding-bottom: 8px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                                        @php
                                            $rank_colors = ['#E99F00', '#2D71F8', '#6A7282', '#6A7282', '#6A7282'];
                                        @endphp
                                        @foreach($top_digital_products as $index => $product)
                                            <div class="top-products-list-item"
                                                style="align-self: stretch; justify-content: flex-start; display: inline-flex; padding: 4px 0;">
                                                <div class="top-products-product-cell"
                                                    style="width: 184px; padding-left: 20px; padding-right: 20px; justify-content: flex-start; gap: 12px; display: flex; min-height: 48px;">
                                                    <div class="top-products-icon-badge"
                                                        style="background: #F9FAFB; border: 1px {{$rank_colors[$index] ?? '#6A7282'}} solid;">
                                                        @if(isset($product->image) && $product->image)
                                                            <img src="{{url('/images/product')}}/{{$product->image}}"
                                                                alt="{{$product->name}}" />
                                                        @else
                                                            <span style="color: #6A7282; font-size: 8px;">{{substr($product->name ?? 'Digital', 0, 2)}}</span>
                                                        @endif
                                                        <div style="position: absolute; bottom: 2px; right: 2px; width: 16px; height: 16px; background: {{$rank_colors[$index] ?? '#6A7282'}}; border-radius: 3px; color: white; font-size: 9px; font-weight: 600; display: flex; align-items: center; justify-content: center;">{{$index + 1}}</div>
                                                    </div>
                                                    <div class="top-products-name"
                                                        style="flex: 1; min-width: 0; color: #030712; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 1.4;">
                                                        {{$product->name ?? 'Digital Product'}}</div>
                                                </div>
                                                <div
                                                    style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; justify-content: center; align-items: flex-start; gap: 10px; display: flex; padding-top: 12px;">
                                                    <div
                                                        style="width: 37px; text-align: center; color: #030712; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">
                                                        {{number_format((float) ($product->items_sold ?? 0), 0, '.', ',')}}</div>
                                                </div>
                                                <div
                                                    style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; justify-content: center; align-items: flex-start; gap: 10px; display: flex; padding-top: 12px;">
                                                    <div
                                                        style="text-align: center; color: #030712; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">
                                                        ${{number_format((float) ($product->revenue ?? 0), $general_setting->decimal, '.', ',')}}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if($top_digital_products->count() == 0)
                                            <div
                                                style="align-self: stretch; padding: 20px; text-align: center; color: #6A7282; font-size: 12px;">
                                                No digital products sold in the last 7 days</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Cart Section -->
                            <!-- <div
                                style="flex: 1 1 340px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 20px; display: flex">
                                <div
                                    style="align-self: stretch; padding: 20px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 20px; display: flex">
                                    <div
                                        style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                                        <div
                                            style="flex: 1 1 0; color: #161924; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word">
                                            Slow Moving Items</div>
                                    </div>
                                    <div
                                        style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex">
                                        <div
                                            style="flex: 1 1 0; color: #030712; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; word-wrap: break-word">
                                            {{number_format((float) ($slow_moving_count ?? 0), 0, '.', ',')}} items</div>
                                        <div
                                            style="height: 32px; padding-left: 12px; padding-right: 12px; background: white; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 8px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 8px; display: flex">
                                        </div>
                                    </div>
                                </div>
                                <div
                                    style="align-self: stretch; padding: 20px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 20px; display: flex">
                                    <div
                                        style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                                        <div
                                            style="flex: 1 1 0; color: #161924; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word">
                                            Low Stock SKUs</div>
                                    </div>
                                    <div
                                        style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex">
                                        <div
                                            style="flex: 1 1 0; color: #030712; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; word-wrap: break-word">
                                            {{number_format((float) ($low_stock_count ?? 0), 0, '.', ',')}} SKUs</div>
                                        <div
                                            style="height: 32px; padding-left: 12px; padding-right: 12px; background: white; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 8px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 8px; display: flex">
                                        </div>
                                    </div>
                                </div>
                                @if(false)
                                    <div
                                        style="align-self: stretch; padding: 20px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 20px; display: flex">
                                        <div
                                            style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                                            <div
                                                style="flex: 1 1 0; color: #161924; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; word-wrap: break-word">
                                                Out of Stock SKUs</div>
                                        </div>
                                        <div
                                            style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex">
                                            <div
                                                style="flex: 1 1 0; color: #030712; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; word-wrap: break-word">
                                                {{number_format((float) ($out_of_stock_count ?? 0), 0, '.', ',')}} SKUs</div>
                                            <div
                                                style="height: 32px; padding-left: 12px; padding-right: 12px; background: white; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 8px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 8px; display: flex">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div> -->
                        </div>

                        <!-- Status Cards Section -->
                        <div class="dashboard-flex-row status-grid-container"
                            style="width: 100%; padding: 16px; justify-content: center; align-items: stretch; gap: 16px; display: flex; flex-wrap: wrap;">
                            <!-- Open Purchase Orders -->
                            <!-- <div style="flex: 1 1 240px; align-self: stretch; background: white; border: 1px #E8E8E9 solid; border-radius: 12px; padding: 20px; flex-direction: column; gap: 48px; display: flex">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap;">
                          <div style="color: #161924; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">Open Purchase Orders</div>
                          <div style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1px 0.333px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex">
                              </div>
                          </div>
                        <div style="align-self: stretch; flex-direction: column; gap: 12px; display: flex">
                          <div style="color: #030712; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; letter-spacing: -0.48px;">{{number_format((float)($open_purchase_orders ?? 0), 0, '.', ',')}} Orders</div>
                        </div>
                      </div> -->

                            <!-- Pending Refunds -->
                            <!-- <div
                                style="flex: 1 1 240px; align-self: stretch; background: white; border: 1px #E8E8E9 solid; border-radius: 12px; padding: 20px; flex-direction: column; gap: 48px; display: flex">
                                <div
                                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap;">
                                    <div
                                        style="color: #161924; font-size: 14px; font-family: 'Public Sans', sans-serif; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">
                                        Pending Refunds</div>
                                    <div
                                        style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1px 0.333px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex">
                                    </div>
                                </div>
                                <div style="align-self: stretch; flex-direction: column; gap: 12px; display: flex">
                                    <div
                                        style="color: #030712; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; letter-spacing: -0.48px;">
                                        {{number_format((float) ($pending_refunds ?? 0), 0, '.', ',')}} Refunds</div>
                                </div>
                            </div> -->

                            <!-- Unpaid Invoices -->
                            <!-- <div
                                style="flex: 1 1 240px; align-self: stretch; background: white; border: 1px #E8E8E9 solid; border-radius: 12px; padding: 20px; flex-direction: column; gap: 48px; display: flex">
                                <div
                                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap;">
                                    <div
                                        style="color: #161924; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; letter-spacing: -0.14px;">
                                        Unpaid Invoices</div>
                                    <div
                                        style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1px 0.333px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex">
                                    </div>
                                </div>
                                <div style="align-self: stretch; flex-direction: column; gap: 12px; display: flex">
                                    <div
                                        style="color: #030712; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; letter-spacing: -0.48px;">
                                        {{number_format((float) ($unpaid_invoices ?? 0), 0, '.', ',')}} Invoices</div>
                                </div>
                            </div> -->

                            <!-- Register Status -->
                            <!-- <div
                                style="flex: 1 1 240px; align-self: stretch; background: white; border: 1px #E8E8E9 solid; border-radius: 12px; padding: 20px; flex-direction: column; gap: 48px; display: flex">
                                <div
                                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap;">
                                    <div
                                        style="color: #161924; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; letter-spacing: -0.14px;">
                                        Register Status</div>
                                    <div
                                        style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1px 0.333px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex">
                                    </div>
                                </div>
                                <div style="align-self: stretch; gap: 8px; align-items: center; display: flex">
                                    <div
                                        style="width: 8px; height: 8px; position: relative; background: #049228; border-radius: 50%;">
                                    </div>
                                    <div
                                        style="flex: 1 1 0; color: #049228; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; letter-spacing: -0.48px;">
                                        {{$register_status_text ?? 'Register Closed'}}</div>
                                </div>
                            </div> -->
                        </div>

                        <!-- Customer Insights and Top Spenders Section -->
                        <!-- <div class="dashboard-flex-row"
                            style="width: 100%; padding: 20px; justify-content: center; align-items: stretch; gap: 20px; display: flex; flex-wrap: wrap;">
                            <div
                                style="flex: 1 1 340px; background: white; border: 1px #E5E7EB solid; border-radius: 12px; flex-direction: column; display: flex">
                                <div
                                    style="align-self: stretch; padding: 20px; justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                                    <div
                                        style="text-align: center; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                        Customer Insights</div>
                                    <div
                                        style="flex: 1 1 0; color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                        Last 7 days</div>
                                    <div
                                        style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1px 0.333px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex">
                                    </div>
                                </div>
                                <div
                                    style="align-self: stretch; flex: 1 1 0; padding: 20px; flex-direction: column; gap: 20px; justify-content: center; display: flex">
                                    <div style="align-self: stretch; flex-direction: column; gap: 24px; display: flex">
                                        <div style="align-self: stretch; gap: 8px; align-items: flex-end; display: flex">
                                            <div
                                                style="color: #030712; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; letter-spacing: -0.48px;">
                                                {{number_format((float) ($total_customers ?? 0), 0, '.', ',')}} total customers
                                            </div>
                                        </div>
                                        @php
                                            $total_active_customers = ($new_customers ?? 0) + ($returning_customers ?? 0);
                                            $new_customers_pct = $total_active_customers > 0 ? (($new_customers ?? 0) / $total_active_customers * 100) : 0;
                                            $returning_customers_pct = $total_active_customers > 0 ? (($returning_customers ?? 0) / $total_active_customers * 100) : 0;
                                            $new_customers_width = min(100, max(0, $new_customers_pct));
                                            $returning_customers_width = min(100, max(0, $returning_customers_pct));
                                        @endphp
                                        <div
                                            style="align-self: stretch; height: 16px; border-radius: 4px; gap: 2px; display: flex">
                                            <div
                                                style="width: {{$new_customers_width}}%; height: 100%; background: #2D71F8; border-radius: 4px;">
                                            </div>
                                            <div
                                                style="flex: {{$returning_customers_width}}%; height: 100%; background: #E99F00; border-radius: 4px;">
                                            </div>
                                        </div>
                                    </div>
                                    <div style="align-self: stretch; gap: 16px; display: flex">
                                        <div style="flex: 1 1 0; gap: 8px; align-items: center; display: flex">
                                            <div style="width: 2px; height: 100%; background: #2D71F8; border-radius: 4px;">
                                            </div>
                                            <div
                                                style="flex: 1 1 0; flex-direction: column; justify-content: flex-end; display: flex">
                                                <div
                                                    style="color: #030712; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 27px; letter-spacing: -0.18px;">
                                                    {{number_format((float) ($new_customers ?? 0), 0, '.', ',')}}</div>
                                                <div
                                                    style="color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; letter-spacing: -0.12px;">
                                                    New Customers</div>
                                            </div>
                                        </div>
                                        <div style="flex: 1 1 0; gap: 8px; align-items: center; display: flex">
                                            <div style="width: 2px; height: 100%; background: #E99F00; border-radius: 4px;">
                                            </div>
                                            <div
                                                style="flex: 1 1 0; flex-direction: column; justify-content: flex-end; display: flex">
                                                <div
                                                    style="color: #030712; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 27px; letter-spacing: -0.18px;">
                                                    {{number_format((float) ($returning_customers ?? 0), 0, '.', ',')}}</div>
                                                <div
                                                    style="color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 18px; letter-spacing: -0.12px;">
                                                    Returning Customers</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="outstanding-credit-row"
                                        style="align-self: stretch; background: #F5F5F5; border-radius: 6px; padding: 20px; gap: 20px; display: flex">
                                        <div style="flex: 1 1 0; flex-direction: column; gap: 4px; display: flex">
                                            <div
                                                style="color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 24px; letter-spacing: -0.16px;">
                                                Outstanding Credit</div>
                                            <div style="gap: 8px; display: flex">
                                                <div
                                                    style="color: #707070; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; letter-spacing: -0.14px;">
                                                    {{number_format((float) ($outstanding_credit_customers ?? 0), 0, '.', ',')}}
                                                    customers with credit</div>
                                                <div
                                                    style="color: #2D71F8; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; letter-spacing: -0.14px;">
                                                    See all</div>
                                            </div>
                                        </div>
                                        <div
                                            style="color: #000000; font-size: 24px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 28.80px; letter-spacing: -0.48px;">
                                            ${{number_format((float) ($outstanding_credit_amount ?? 0), $general_setting->decimal, '.', ',')}}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                style="flex: 1 1 340px; background: white; border: 1px #E5E7EB solid; border-radius: 12px; flex-direction: column; display: flex">
                                <div
                                    style="align-self: stretch; padding: 20px; justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                                    <div
                                        style="text-align: center; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                        Top Spenders</div>
                                    <div
                                        style="flex: 1 1 0; color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                        Last 7 days</div>
                                    <div
                                        style="height: 24px; padding-left: 10.67px; padding-right: 10.67px; background: white; box-shadow: 0px 1px 0.333px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 6px; outline: 0.67px #E5E7EB solid; outline-offset: -0.67px; justify-content: center; align-items: center; gap: 5.33px; display: flex">
                                    </div>
                                </div>
                                <div style="align-self: stretch; flex-direction: column; display: flex">
                                    <div
                                        style="align-self: stretch; background: #F9FAFB; border: 1px #E5E7EB solid; display: flex">
                                        <div
                                            style="width: 184px; padding: 10px 20px; gap: 10px; align-items: center; display: flex">
                                            <div
                                                style="color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: normal; letter-spacing: -0.12px;">
                                                Customer Name</div>
                                        </div>
                                        <div
                                            style="flex: 1 1 0; padding: 10px 20px; gap: 10px; align-items: center; justify-content: center; display: flex">
                                            <div
                                                style="text-align: right; color: #6A7282; font-size: 12px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: normal; letter-spacing: -0.12px;">
                                                Spent</div>
                                        </div>
                                    </div>
                                    <div
                                        style="align-self: stretch; padding: 8px 0; flex-direction: column; gap: 8px; display: flex">
                                        @foreach($top_spenders as $spender)
                                            <div style="align-self: stretch; padding: 8px 0; display: flex">
                                                <div
                                                    style="width: 184px; padding: 0 20px; gap: 12px; align-items: center; display: flex">
                                                    <div
                                                        style="color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 21px; letter-spacing: -0.14px;">
                                                        {{$spender->name}}</div>
                                                </div>
                                                <div
                                                    style="flex: 1 1 0; padding: 0 20px; gap: 10px; align-items: center; justify-content: center; display: flex">
                                                    <div
                                                        style="text-align: center; color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 21px; letter-spacing: -0.14px;">
                                                        ${{number_format((float) $spender->total_spent, $general_setting->decimal, '.', ',')}}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if($top_spenders->count() == 0)
                                            <div
                                                style="align-self: stretch; padding: 20px; text-align: center; color: #6A7282; font-size: 12px;">
                                                No spending data available</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
        </section>
    @endif {{-- End trial expired check - closes @else from trial expired message --}}

    <!-- Calendly Meeting Modal -->
    <div id="calendlyModal" class="modal fade" tabindex="-1" aria-labelledby="calendlyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered calendly-modal-dialog">
            <div class="modal-content calendly-modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header calendly-modal-header" style="border-bottom: none; padding: 20px 20px 0 20px;">
                    <button type="button" class="close position-absolute calendly-close-btn" data-bs-dismiss="modal"
                        data-dismiss="modal" aria-label="Close"
                        style="right: 20px; top: 20px; z-index: 10; font-size: 2rem; line-height: 1; padding: 0 0.5rem; opacity: 0.6; background: none; border: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body calendly-modal-body" style="padding: 20px;">
                    <!-- Calendly inline widget begin -->
                    <div class="calendly-inline-widget" data-url="https://calendly.com/hello-usetillmate"
                        style="min-width:320px;height:700px;"></div>
                    <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js"
                        async></script>
                    <!-- Calendly inline widget end -->
                </div>
            </div>
        </div>
    </div>
    <!-- end Calendly Meeting Modal -->

@endsection

@push('scripts')
    <script type="text/javascript">
        // Helper to format numbers with commas and decimals
        function formatPriceWithCommas(value, decimals, showCurrency = true) {
            if (isNaN(value) || value === null || value === undefined) return showCurrency ? '$0' : '0';
            var num = parseFloat(value);
            var absNum = Math.abs(num);
            var formatted = Number.isInteger(absNum)
                ? absNum.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 })
                : absNum.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
            return (num < 0 ? '-' : '') + (showCurrency ? '$' : '') + formatted;
        }


        function dateFormat(inputDate, format) {
            const date = new Date(inputDate);
            //extract the parts of the date
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            //replace the month
            format = format.replace("m", month.toString().padStart(2, "0"));
            //replace the year
            format = format.replace("Y", year.toString());
            //replace the day
            format = format.replace("d", day.toString().padStart(2, "0"));
            return format;
        }


        $(document).ready(function () {
            $.ajax({
                url: '{{url("/")}}',
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#userShowModal').modal('show');
                    $('#user-id').text(data.id);
                    $('#user-name').text(data.name);
                    $('#user-email').text(data.email);
                }
            });
        })
        // Show and hide color-switcher
        $(".color-switcher .switcher-button").on('click', function () {
            $(".color-switcher").toggleClass("show-color-switcher", "hide-color-switcher", 300);
        });

        // Color Skins
        $('a.color').on('click', function () {
            /*var title = $(this).attr('title');
            $('#style-colors').attr('href', 'css/skin-' + title + '.css');
            return false;*/
            $.get('setting/general_setting/change-theme/' + $(this).data('color'), function (data) {
            });
            var style_link = $('#custom-style').attr('href').replace(/([^-]*)$/, $(this).data('color'));
            $('#custom-style').attr('href', style_link);
        });

        // Location selection functionality
        $(".warehouse-option").on("click", function () {
            $(".warehouse-option").removeClass("active");
            $(this).addClass("active");
            var text = $(this).text().trim();
            var value = $(this).data('value');
            $("#main-warehouse-display").text(text);
            $("#warehouse_btn").val(value).trigger('change');
        });

        $(".date-btn").on("click", function () {
            $(".date-btn").removeClass("active");
            $(this).addClass("active");
            $("#main-date-display").text($(this).text().trim());
            var start_date = $(this).data('start_date');
            var end_date = $(this).data('end_date');
            var warehouse_id = $("#warehouse_btn").val();
            $.get('dashboard-filter/' + start_date + '/' + end_date + '/' + warehouse_id, function (data) {
                dashboardFilter(data);
            });
        });

        $("#warehouse_btn").on("change", function () {
            var warehouse_id = $(this).val();
            // Use timeframe dropdown if available, otherwise fall back to date-btn
            if (currentTimeframe !== undefined) {
                var dateRange = getDateRange(currentTimeframe);
                var start_date = dateRange.start;
                var end_date = dateRange.end;
            } else {
                var start_date = $('.date-btn.active').data('start_date');
                var end_date = $('.date-btn.active').data('end_date');
            }
            $.get('dashboard-filter/' + start_date + '/' + end_date + '/' + warehouse_id, function (data) {
                dashboardFilter(data);
            });
        });

        // Timeframe dropdown functionality - default to 7 days
        var urlParams = new URLSearchParams(window.location.search);
        var initialTimeframe = urlParams.get('timeframe') || '7';
        var currentTimeframe = (initialTimeframe === 'all') ? 'all' : (parseInt(initialTimeframe) || 7);
        var currentTimeframeText = (currentTimeframe === 'all') ? 'All time' : (currentTimeframe === 30 ? 'Last 30 days' : 'Last 7 days');

        // Set initial active state and display for timeframe dropdown
        $('.timeframe-option').removeClass('active');
        var daysValue = (currentTimeframe === 'all') ? 'all' : String(currentTimeframe);
        $('.timeframe-option[data-days="' + daysValue + '"]').addClass('active');
        $('#timeframe-display').text(currentTimeframeText);
        $('.timeframe-label').text(currentTimeframeText);
        $('#cashflow-timeframe-display').text(currentTimeframeText);
        $('#profit-timeframe-display').text(currentTimeframeText);
        $('.cashflow-timeframe-option').removeClass('active');
        $('.profit-timeframe-option').removeClass('active');
        $('.cashflow-timeframe-option[data-days="' + daysValue + '"]').addClass('active');
        $('.profit-timeframe-option[data-days="' + daysValue + '"]').addClass('active');

        function getDateRange(days) {
            var end_date = new Date();
            var start_date = new Date();

            if (days === 'all') {
                // All time - use a very early date
                start_date = new Date('2000-01-01');
                end_date = new Date();
            } else {
                start_date.setDate(end_date.getDate() - days);
            }

            return {
                start: start_date.toISOString().split('T')[0],
                end: end_date.toISOString().split('T')[0]
            };
        }

        function updateTimeframeLabels(text) {
            $('.timeframe-label').text(text);
        }

        function applyTimeframe(days) {
            currentTimeframe = days;
            var dateRange = getDateRange(days);
            var warehouse_id = $("#warehouse_btn").val() || 0;

            // Update display text
            if (days === 7 || days === '7') {
                currentTimeframeText = 'Last 7 days';
            } else if (days === 30 || days === '30') {
                currentTimeframeText = 'Last 30 days';
            } else {
                currentTimeframeText = 'All time';
            }

            $('#timeframe-display').text(currentTimeframeText);
            updateTimeframeLabels(currentTimeframeText);

            // Update chart dropdowns
            updateChartDropdowns();

            // Close dropdown
            $('#timeframe-options').hide();

            // Update active state in dropdown options
            $('.timeframe-option').removeClass('active');
            var daysValue = (days === 'all') ? 'all' : String(days);
            $('.timeframe-option[data-days="' + daysValue + '"]').addClass('active');

            // Reload page with timeframe parameter to update all metrics
            var url = new URL(window.location.href);
            url.searchParams.set('timeframe', daysValue);
            window.location.href = url.toString();
        }

        // Toggle dropdown
        $('#timeframe-dropdown').on('click', function (e) {
            e.stopPropagation();
            $('#timeframe-options').toggle();
        });

        // Handle option selection
        $('.timeframe-option').on('click', function (e) {
            e.stopPropagation();
            var days = $(this).data('days');
            if (days === 'all') {
                applyTimeframe('all');
            } else {
                applyTimeframe(parseInt(days));
            }
        });

        // Close dropdown when clicking outside
        $(document).on('click', function (e) {
            if (!$(e.target).closest('#timeframe-dropdown, #timeframe-options').length) {
                $('#timeframe-options').hide();
            }
            if (!$(e.target).closest('#cashflow-timeframe-dropdown, #cashflow-timeframe-options').length) {
                $('#cashflow-timeframe-options').hide();
            }
            if (!$(e.target).closest('#profit-timeframe-dropdown, #profit-timeframe-options').length) {
                $('#profit-timeframe-options').hide();
            }
        });

        // Dynamic chart loading - no page reload
        var decimalPlaces = {{ $general_setting->decimal }};
        var rankColors = ['#E99F00', '#2D71F8', '#6A7282', '#6A7282', '#6A7282'];

        function buildCashflowBarsHtml(cf) {
            var chartHeight = 197;
            var effectiveMax = cf.max_value > 0 ? cf.max_value : 1;
            var html = '';
            for (var i = 0; i < (cf.dates || []).length; i++) {
                var salesVal = cf.sales[i] || 0, purchVal = cf.purchases[i] || 0, expVal = cf.expenses[i] || 0;
                var salesH = Math.max(0, Math.round((salesVal / effectiveMax) * chartHeight));
                var purchH = Math.max(0, Math.round((purchVal / effectiveMax) * chartHeight));
                var expH = Math.max(0, Math.round((expVal / effectiveMax) * chartHeight));
                var d = cf.dates[i] || '';
                var fullDate = d ? (d + '/' + new Date().getFullYear()) : '';
                html += '<div class="cashflow-bar-group" data-index="' + i + '" data-sales="' + salesVal + '" data-purchases="' + purchVal + '" data-expenses="' + expVal + '" data-date="' + fullDate + '" style="flex: 1 0 28px; align-self: stretch; padding-left: 2px; padding-right: 2px; justify-content: center; align-items: flex-end; display: flex; position: relative; cursor: pointer; gap: 4px;">' +
                    '<div style="width: 100%; min-width: 6px; max-width: 20px; height: ' + salesH + 'px; min-height: ' + (salesH > 0 ? 2 : 0) + 'px; background: #2D71F8; border-top-left-radius: 4px; border-top-right-radius: 4px;"></div>' +
                    '<div style="width: 100%; min-width: 6px; max-width: 20px; height: ' + purchH + 'px; min-height: ' + (purchH > 0 ? 2 : 0) + 'px; background: #049228; border-top-left-radius: 4px; border-top-right-radius: 4px;"></div>' +
                    '<div style="width: 100%; min-width: 6px; max-width: 20px; height: ' + expH + 'px; min-height: ' + (expH > 0 ? 2 : 0) + 'px; background: #FF8C42; border-top-left-radius: 4px; border-top-right-radius: 4px;"></div></div>';
            }
            return html;
        }

        function buildProfitBarsHtml(pf) {
            var chartHeight = 197;
            var effectiveMax = pf.max_abs_value > 0 ? pf.max_abs_value : 1;
            var html = '';
            for (var i = 0; i < (pf.dates || []).length; i++) {
                var salesVal = pf.sales[i] || 0, expVal = pf.expenses[i] || 0, profitVal = pf.profits[i] || 0;
                var salesH = Math.max(0, Math.round((salesVal / effectiveMax) * chartHeight));
                var expH = Math.max(0, Math.round((Math.abs(expVal) / effectiveMax) * chartHeight));
                var profitH = Math.max(0, Math.round((Math.abs(profitVal) / effectiveMax) * chartHeight));
                var profitColor = profitVal >= 0 ? '#22C55E' : '#EF4444';
                var d = pf.dates[i] || '';
                var fullDate = d ? (d + '/' + new Date().getFullYear()) : '';
                html += '<div class="profit-bar-group" data-index="' + i + '" data-sales="' + salesVal + '" data-expenses="' + expVal + '" data-profit="' + profitVal + '" data-date="' + fullDate + '" style="flex: 1 0 28px; align-self: stretch; padding-left: 2px; padding-right: 2px; justify-content: center; align-items: flex-end; display: flex; position: relative; cursor: pointer; gap: 4px;">' +
                    '<div style="width: 100%; min-width: 6px; max-width: 20px; height: ' + salesH + 'px; min-height: ' + (salesH > 0 ? 2 : 0) + 'px; background: #2D71F8; border-top-left-radius: 4px; border-top-right-radius: 4px;"></div>' +
                    '<div style="width: 100%; min-width: 6px; max-width: 20px; height: ' + expH + 'px; min-height: ' + (expH > 0 ? 2 : 0) + 'px; background: #FF8075; border-top-left-radius: 4px; border-top-right-radius: 4px;"></div>' +
                    '<div style="width: 100%; min-width: 6px; max-width: 20px; height: ' + profitH + 'px; min-height: ' + (profitH > 0 ? 2 : 0) + 'px; background: ' + profitColor + '; border-top-left-radius: 4px; border-top-right-radius: 4px;"></div></div>';
            }
            return html;
        }

        function buildYLabelsHtml(maxVal, steps) {
            steps = steps || 4;
            var html = '';
            for (var i = steps; i >= 0; i--) {
                var val = (maxVal / steps) * i;
                var label = val >= 1000 ? (Math.round(val / 1000) + 'k') : Math.round(val);
                html += '<div style="width: 21px; height: 9px; position: relative;"><div style="left: 0px; top: 0px; position: absolute; color: #030712; font-size: 12px; font-family: \'Inter\', sans-serif; font-weight: 400; line-height: 18px;">' + label + '</div></div>';
            }
            return html;
        }

        function buildProfitYLabelsHtml(maxVal) {
            var steps = 4;
            var html = '';
            for (var i = steps; i >= 0; i--) {
                var val = (maxVal / steps) * i;
                var label = val >= 1000 ? (val / 1000).toFixed(1) + 'k' : Math.round(val);
                html += '<div style="width: 21px; height: 9px; position: relative;"><div style="left: 0px; top: 0px; position: absolute; color: #030712; font-size: 12px; font-family: \'Inter\', sans-serif; font-weight: 400; line-height: 18px;">' + label + '</div></div>';
            }
            return html;
        }

        function buildXLabelsHtml(dates) {
            var html = '';
            for (var i = 0; i < (dates || []).length; i++) {
                html += '<div class="chart-x-label-item" style="flex: 1 0 28px; height: 24px; padding-left: 4px; padding-right: 4px; padding-top: 8px; padding-bottom: 8px; justify-content: center; align-items: center; gap: 4px; display: flex;"><div style="text-align: center; color: #4A5565; font-size: 12px; font-family: \'Geist\', sans-serif; font-weight: 400;">' + (dates[i] || '') + '</div></div>';
            }
            return html;
        }

        function loadChartsDynamic(days) {
            var dateRange = getDateRange(days);
            var warehouse_id = $("#warehouse_btn").val() || 0;
            var daysVal = (days === 'all') ? 'all' : String(days);
            var labelText = days === 7 || days === '7' ? 'Last 7 days' : (days === 30 || days === '30' ? 'Last 30 days' : 'All time');

            // Update dropdown displays and active state
            $('#cashflow-timeframe-display').text(labelText);
            $('#profit-timeframe-display').text(labelText);
            $('.cashflow-timeframe-option, .profit-timeframe-option').removeClass('active');
            $('.cashflow-timeframe-option[data-days="' + daysVal + '"]').addClass('active');
            $('.profit-timeframe-option[data-days="' + daysVal + '"]').addClass('active');
            $('#cashflow-timeframe-options').hide();
            $('#profit-timeframe-options').hide();

            // Show loading overlays (they cover the chart with semi-transparent background)
            $('#cashflow-chart-loading').css({ display: 'flex', alignItems: 'center', justifyContent: 'center' }).show();
            $('#profit-chart-loading').css({ display: 'flex', alignItems: 'center', justifyContent: 'center' }).show();

            $.get('dashboard-charts/' + dateRange.start + '/' + dateRange.end + '/' + warehouse_id)
                .done(function (data) {
                    var cf = data.cashflow_chart || {};
                    var pf = data.profit_chart || {};

                    $('#cashflow-chart-bars').html(buildCashflowBarsHtml(cf));
                    $('#cashflow-chart-ylabels').html(buildYLabelsHtml(cf.max_value || 200000));
                    $('#cashflow-chart-xlabels').html(buildXLabelsHtml(cf.dates || []));

                    $('#profit-chart-bars').html(buildProfitBarsHtml(pf));
                    $('#profit-chart-ylabels').html(buildProfitYLabelsHtml(pf.max_abs_value || 25000));
                    $('#profit-chart-xlabels').html(buildXLabelsHtml(pf.dates || []));
                })
                .fail(function () {
                    alert('Failed to load chart data. Please try again.');
                })
                .always(function () {
                    $('#cashflow-chart-loading').hide();
                    $('#profit-chart-loading').hide();
                    bindChartTooltips();
                });
        }

        function bindChartTooltips() {
            var tooltip = $('#cashflow-tooltip');
            var chartContainer = $('#cashflow-chart-container');
            $('.cashflow-bar-group').off('mouseenter mouseleave').on('mouseenter', function (e) {
                var $bar = $(this);
                var salesVal = parseFloat($bar.data('sales')) || 0;
                var purchVal = parseFloat($bar.data('purchases')) || 0;
                var expVal = parseFloat($bar.data('expenses')) || 0;
                var dateStr = $bar.data('date') || '';
                $('#tooltip-date').text(dateStr);
                $('#tooltip-sales').text('$' + formatPriceWithCommas(salesVal, decimalPlaces));
                $('#tooltip-purchases').text('$' + formatPriceWithCommas(purchVal, decimalPlaces));
                $('#tooltip-expenses').text('$' + formatPriceWithCommas(expVal, decimalPlaces));
                tooltip.show();
                var barGroupOffset = $bar.offset();
                var barGroupWidth = $bar.outerWidth();
                var tooltipWidth = tooltip.outerWidth();
                var leftPosition = barGroupOffset.left - chartContainer.offset().left + (barGroupWidth / 2) - (tooltipWidth / 2);
                if (leftPosition + tooltipWidth > chartContainer.width()) leftPosition = chartContainer.width() - tooltipWidth - 10;
                if (leftPosition < 0) leftPosition = 10;
                tooltip.css({ left: leftPosition + 'px', top: '0', display: 'flex' });
            }).on('mouseleave', function () { tooltip.hide(); });

            var profitTooltip = $('#profit-tooltip');
            var profitChartContainer = $('#profit-chart-container');
            $('.profit-bar-group').off('mouseenter mouseleave').on('mouseenter', function (e) {
                var $bar = $(this);
                var salesVal = parseFloat($bar.data('sales')) || 0;
                var expVal = parseFloat($bar.data('expenses')) || 0;
                var profitVal = parseFloat($bar.data('profit')) || 0;
                var dateStr = $bar.data('date') || '';
                $('#profit-tooltip-date').text(dateStr);
                $('#profit-tooltip-sales').text('$' + formatPriceWithCommas(salesVal, decimalPlaces));
                $('#profit-tooltip-expenses').text('$' + formatPriceWithCommas(expVal, decimalPlaces));
                $('#profit-tooltip-profit').text('$' + formatPriceWithCommas(profitVal, decimalPlaces));
                profitTooltip.show();
                var barGroupOffset = $bar.offset();
                var barGroupWidth = $bar.outerWidth();
                var tooltipWidth = profitTooltip.outerWidth();
                var leftPosition = barGroupOffset.left - profitChartContainer.offset().left + (barGroupWidth / 2) - (tooltipWidth / 2);
                if (leftPosition + tooltipWidth > profitChartContainer.width()) leftPosition = profitChartContainer.width() - tooltipWidth - 10;
                if (leftPosition < 0) leftPosition = 10;
                profitTooltip.css({ left: leftPosition + 'px', top: '0', display: 'flex' });
            }).on('mouseleave', function () { profitTooltip.hide(); });
        }

        // Cashflow Chart Timeframe Dropdown - Dynamic load, no page reload
        $('#cashflow-timeframe-dropdown').on('click', function (e) {
            e.stopPropagation();
            $('#cashflow-timeframe-options').toggle();
        });

        $('.cashflow-timeframe-option').on('click', function (e) {
            e.stopPropagation();
            var days = $(this).data('days');
            if (days === 'all') {
                loadChartsDynamic('all');
            } else {
                loadChartsDynamic(parseInt(days));
            }
        });

        // Profit Overview Chart Timeframe Dropdown - Dynamic load, no page reload
        $('#profit-timeframe-dropdown').on('click', function (e) {
            e.stopPropagation();
            $('#profit-timeframe-options').toggle();
        });

        $('.profit-timeframe-option').on('click', function (e) {
            e.stopPropagation();
            var days = $(this).data('days');
            if (days === 'all') {
                loadChartsDynamic('all');
            } else {
                loadChartsDynamic(parseInt(days));
            }
        });

        // Initial tooltip bind for charts (bindChartTooltips also called after dynamic load)
        $(document).ready(function() {
            if (typeof bindChartTooltips === 'function') bindChartTooltips();
        });

        // Dashboard Data Object
        const dashboardData = {
            paymentMethods: {
                retail: {
                    // total: {{ $total_payment_methods_amount ?? 0 }},
                    total: {{ ($cash_amount ?? 0) + ($cards_amount ?? 0) }},
                    transactions: {{ $total_payment_methods_transactions ?? 0 }},
                    cash: {{ $cash_amount ?? 0 }},
                    cards: {{ $cards_amount ?? 0 }},
                    // qr: {{ $qr_amount ?? 0 }},
                    // credit: {{ $credit_iou_amount ?? 0 }},
                    // wallet: {{ $wallet_amount ?? 0 }},
                    // others: {{ $others_amount ?? 0 }}
                    qr: 0,
                    credit: 0,
                    wallet: 0,
                    others: 0
                },
                digital: {
                    // total: {{ $digital_items_sales ?? 0 }},
                    // transactions: {{ $digital_transactions_count ?? 0 }},
                    total: 0,
                    transactions: 0,
                    cash: 0,
                    cards: 0,
                    qr: 0,
                    credit: 0,
                    // wallet: {{ $digital_items_sales ?? 0 }},
                    wallet: 0,
                    others: 0
                },
                combined: {
                    // total: {{ $combined_payment_methods_amount ?? (($total_payment_methods_amount ?? 0) + ($digital_items_sales ?? 0)) }},
                    total: {{ ($combined_cash_amount ?? ($cash_amount ?? 0)) + ($combined_cards_amount ?? ($cards_amount ?? 0)) }},
                    transactions: {{ $combined_payment_methods_transactions ?? (($total_payment_methods_transactions ?? 0) + ($digital_transactions_count ?? 0)) }},
                    cash: {{ $combined_cash_amount ?? ($cash_amount ?? 0) }},
                    cards: {{ $combined_cards_amount ?? ($cards_amount ?? 0) }},
                    // qr: {{ $combined_qr_amount ?? ($qr_amount ?? 0) }},
                    // credit: {{ $combined_credit_iou_amount ?? ($credit_iou_amount ?? 0) }},
                    // wallet: {{ $combined_wallet_amount ?? (($wallet_amount ?? 0) + ($digital_items_sales ?? 0)) }},
                    // others: {{ $combined_others_amount ?? ($others_amount ?? 0) }}
                    qr: 0,
                    credit: 0,
                    wallet: 0,
                    others: 0
                }
            },
            salesSummary: {
                retail: {
                    sales: {{ $pos_sales_summary ?? 0 }},
                    transactions: {{ $pos_transactions_count ?? 0 }},
                    margin: {{ $pos_margin ?? 0 }}
                },
                digital: {
                    sales: {{ $digital_sales_summary ?? 0 }},
                    transactions: {{ $digital_transactions_count ?? 0 }},
                    margin: {{ $digital_margin ?? 0 }}
                },
                combined: {
                    sales: {{ $combined_sales_summary ?? (($pos_sales_summary ?? 0) + ($digital_sales_summary ?? 0)) }},
                    transactions: {{ $combined_transactions_count ?? (($pos_transactions_count ?? 0) + ($digital_transactions_count ?? 0)) }},
                    margin: {{ $combined_margin ?? (($pos_margin ?? 0) + ($digital_margin ?? 0)) }}
                }
            }
        };

        // Helper to format currency
        function formatCurrency(value) {
            return formatPriceWithCommas(value, {{ $general_setting->decimal }}, true);
        }

        // Helper to format number
        function formatNumber(value) {
            return new Intl.NumberFormat('en-US').format(value);
        }

        // Tab Styling Helper
        function updateTabStyles(activeTabId, allTabIds) {
            allTabIds.forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;

                if (id === activeTabId) {
                    // Active Style
                    el.style.background = 'white';
                    el.style.boxShadow = '0px 1px 2px rgba(0, 0, 0, 0.10)';
                    el.style.opacity = '1';
                    el.style.outline = '1px #F5F5F5 solid';
                    el.style.outlineOffset = '-1px';
                } else {
                    // Inactive Style
                    el.style.background = 'transparent';
                    el.style.boxShadow = 'none';
                    el.style.opacity = '0.80';
                    el.style.outline = 'none';
                }
            });
        }

        // Payment Method Tab Switcher
        window.switchPaymentMethodTab = function (tabName) {
            const data = dashboardData.paymentMethods[tabName];
            if (!data) return;

            // Update Total & Transactions
            $('#pm-total-amount').text(formatCurrency(data.total));
            $('#pm-transactions-count').text(formatNumber(data.transactions) + ' transactions');

            // Update Breakdown Values
            $('#pm-val-cash').text(formatCurrency(data.cash));
            $('#pm-val-cards').text(formatCurrency(data.cards));
            // $('#pm-val-qr').text(formatCurrency(data.qr));
            // $('#pm-val-credit').text(formatCurrency(data.credit));
            // $('#pm-val-wallet').text(formatCurrency(data.wallet));
            // $('#pm-val-others').text(formatCurrency(data.others));

            // Update Progress Bars
            // const maxVal = Math.max(data.cash, data.cards, data.qr, data.credit, data.wallet, data.others);
            const maxVal = Math.max(data.cash, data.cards);
            if (maxVal > 0) {
                $('#pm-bar-cash').css('width', (data.cash / maxVal * 100) + '%');
                $('#pm-bar-cards').css('width', (data.cards / maxVal * 100) + '%');
                // $('#pm-bar-qr').css('width', (data.qr / maxVal * 100) + '%');
                // $('#pm-bar-wallet').css('width', (data.wallet / maxVal * 100) + '%');
                // Check if others/credit bars exist/are visible (initially hidden/small)
                // They are using same class logic, just updating widths
                // $('#pm-bar-credit').css('width', (data.credit / maxVal * 100) + '%');
                // $('#pm-bar-others').css('width', (data.others / maxVal * 100) + '%');
            } else {
                // $('#pm-bar-cash, #pm-bar-cards, #pm-bar-qr, #pm-bar-wallet, #pm-bar-credit, #pm-bar-others').css('width', '0%');
                $('#pm-bar-cash, #pm-bar-cards').css('width', '0%');
            }

            // Update Tab Styles
            let activeId = 'pm-tab-all';
            if (tabName === 'retail') activeId = 'pm-tab-retail';
            if (tabName === 'digital') activeId = 'pm-tab-digital';

            updateTabStyles(activeId, ['pm-tab-all', 'pm-tab-retail', 'pm-tab-digital']);
        };

        // Sales Summary Tab Switcher
        window.switchSalesSummaryTab = function (tabName) {
            const data = dashboardData.salesSummary[tabName];
            if (!data) return;

            // Update Content
            $('#ss-sales').text(formatCurrency(data.sales));
            $('#ss-transactions').text(formatNumber(data.transactions));
            $('#ss-margin').text(formatCurrency(data.margin));

            // Update Tab Styles
            let activeId = 'ss-tab-retail';
            if (tabName === 'digital') activeId = 'ss-tab-digital';
            if (tabName === 'combined') activeId = 'ss-tab-combined';

            updateTabStyles(activeId, ['ss-tab-retail', 'ss-tab-digital', 'ss-tab-combined']);
        };

        // Initialize Default States
        // Payment Methods: All (Combined) is default in HTML structure but let's ensure
        // Sales Summary: Retail is default in HTML structure (I think I made Retail default style-wise)
        // Actually in my HTML replacement I gave 'All' the active style for PM, and 'Retail' the active style for SS.
        // So logic matches.


        // Update chart dropdowns when main timeframe changes
        function updateChartDropdowns() {
            $('#cashflow-timeframe-display').text(currentTimeframeText);
            $('#profit-timeframe-display').text(currentTimeframeText);

            // Update active states
            $('.cashflow-timeframe-option, .profit-timeframe-option').removeClass('active');
            var daysValue = (currentTimeframe === 'all') ? 'all' : String(currentTimeframe);
            $('.cashflow-timeframe-option[data-days="' + daysValue + '"]').addClass('active');
            $('.profit-timeframe-option[data-days="' + daysValue + '"]').addClass('active');
        }

        // Initialize: Set timeframe based on URL parameter or default to 7 days
        $(document).ready(function () {
            // Get timeframe from URL parameter
            var urlParams = new URLSearchParams(window.location.search);
            var timeframeParam = urlParams.get('timeframe');

            if (timeframeParam) {
                if (timeframeParam === 'all') {
                    currentTimeframe = 'all';
                    currentTimeframeText = 'All time';
                } else {
                    currentTimeframe = parseInt(timeframeParam);
                    if (currentTimeframe === 30) {
                        currentTimeframeText = 'Last 30 days';
                    } else {
                        currentTimeframeText = 'Last 7 days';
                        currentTimeframe = 7;
                    }
                }
            } else {
                currentTimeframe = 7;
                currentTimeframeText = 'Last 7 days';
            }

            // Set active state based on current timeframe
            $('.timeframe-option, .cashflow-timeframe-option, .profit-timeframe-option').removeClass('active');
            var daysValue = (currentTimeframe === 'all') ? 'all' : String(currentTimeframe);
            $('.timeframe-option[data-days="' + daysValue + '"]').addClass('active');
            $('.cashflow-timeframe-option[data-days="' + daysValue + '"]').addClass('active');
            $('.profit-timeframe-option[data-days="' + daysValue + '"]').addClass('active');

            // Update display text
            $('#timeframe-display').text(currentTimeframeText);
            updateChartDropdowns();

            // Add timeframe-label class to all "Last 7 days" text elements that don't already have it
            $('div:contains("Last 7 days"), div:contains("Last 30 days"), div:contains("All time")').each(function () {
                var text = $(this).text().trim();
                if ((text === 'Last 7 days' || text === 'Last 30 days' || text === 'All time') && !$(this).hasClass('timeframe-label')) {
                    $(this).addClass('timeframe-label');
                }
            });
        });

        function dashboardFilter(data) {
            $('.todays-sales-data').hide();
            $('.todays-sales-data').html(formatPriceWithCommas(parseFloat(data[0]), {{$general_setting->decimal}}));
            $('.todays-sales-data').show(500);

            $('.mtd-sales-data').hide();
            $('.mtd-sales-data').html(formatPriceWithCommas(parseFloat(data[1]), {{$general_setting->decimal}}));
            $('.mtd-sales-data').show(500);

            $('.wallet-balance-data').hide();
            $('.wallet-balance-data').html(formatPriceWithCommas(parseFloat(data[2]), {{$general_setting->decimal}}));
            $('.wallet-balance-data').show(500);

            $('.expense-data').hide();
            $('.expense-data').html(formatPriceWithCommas(parseFloat(data[3]), {{$general_setting->decimal}}));
            $('.expense-data').show(500);

            $('.profit-data').hide();
            $('.profit-data').html(formatPriceWithCommas(parseFloat(data[4]), {{$general_setting->decimal}}));
            $('.profit-data').show(500);

            $('.stock-value-data').hide();
            $('.stock-value-data').html(formatPriceWithCommas(parseFloat(data[5]), {{$general_setting->decimal}}));
            $('.stock-value-data').show(500);

            if (data[6] !== undefined) {
                $('.stock-count-data').hide();
                $('.stock-count-data').html(parseInt(data[6]).toLocaleString());
                $('.stock-count-data').show(500);
            }
            if (data[7] !== undefined) {
                $('.out-of-stock-count-data').hide();
                $('.out-of-stock-count-data').html(parseInt(data[7]).toLocaleString() + ' SKUs');
                $('.out-of-stock-count-data').show(500);
            }
        }

        $(document).ready(function () {
            // Format static PHP-rendered values with commas and $ on page load
            $('.todays-sales-data, .mtd-sales-data, .wallet-balance-data, .profit-data, .expense-data, .stock-value-data').each(function () {
                var val = $(this).text().replace(/,/g, '').replace('$', '');
                if (!isNaN(val) && val !== '') {
                    $(this).text(formatPriceWithCommas(parseFloat(val), {{$general_setting->decimal}}));
                }
            });
        });

        var isQuickSetupCollapsed = false;

        function toggleQuickSetup() {
            var quickSetupContent = document.getElementById('quickSetupContent');
            var quickSetupCards = document.getElementById('quickSetupCards');
            var toggleBtn = document.getElementById('toggleTutorialBtn');

            if (quickSetupContent && quickSetupCards && toggleBtn) {
                if (isQuickSetupCollapsed) {
                    // Expand
                    quickSetupCards.style.display = 'block';
                    toggleBtn.textContent = 'Hide Tutorial';
                    isQuickSetupCollapsed = false;
                    localStorage.removeItem('quickSetupCollapsed');
                } else {
                    // Collapse
                    quickSetupCards.style.display = 'none';
                    toggleBtn.textContent = 'Show Tutorial';
                    isQuickSetupCollapsed = true;
                    localStorage.setItem('quickSetupCollapsed', 'true');
                }
            }
        }

        function dontShowTutorial() {
            var quickSetupSection = document.getElementById('quickSetupSection');
            if (quickSetupSection) {
                quickSetupSection.style.display = 'none';
            }
            // Show the welcome message
            var welcomeSection = document.getElementById('welcomeSection');
            if (welcomeSection) {
                welcomeSection.style.display = 'block';
            }
            // Store in localStorage to persist across page loads
            localStorage.setItem('quickSetupHidden', 'true');

            // Also set a COOKIE so the server knows (30 days expiry)
            let date = new Date();
            date.setTime(date.getTime() + (30 * 24 * 60 * 60 * 1000));
            document.cookie = "quickSetupHidden=true; expires=" + date.toUTCString() + "; path=/";
        }

        // Check if quick setup was previously hidden or collapsed
        $(document).ready(function () {
            if (localStorage.getItem('quickSetupHidden') === 'true' || document.cookie.indexOf('quickSetupHidden=true') !== -1) {
                var quickSetupSection = document.getElementById('quickSetupSection');
                if (quickSetupSection) {
                    quickSetupSection.style.display = 'none';
                }
                // Show the welcome message
                var welcomeSection = document.getElementById('welcomeSection');
                if (welcomeSection) {
                    welcomeSection.style.display = 'block';
                }
            } else if (localStorage.getItem('quickSetupCollapsed') === 'true') {
                var quickSetupCards = document.getElementById('quickSetupCards');
                var toggleBtn = document.getElementById('toggleTutorialBtn');
                if (quickSetupCards && toggleBtn) {
                    quickSetupCards.style.display = 'none';
                    toggleBtn.textContent = 'Show Tutorial';
                    isQuickSetupCollapsed = true;
                }
            }
        });

        // Cashflow Chart Tooltip
        $(document).ready(function () {
            var tooltip = $('#cashflow-tooltip');
            var chartContainer = $('#cashflow-chart-container');

            $('.cashflow-bar-group').on('mouseenter', function (e) {
                var sales = parseFloat($(this).data('sales')) || 0;
                var purchases = parseFloat($(this).data('purchases')) || 0;
                var expenses = parseFloat($(this).data('expenses')) || 0;
                var date = $(this).data('date');

                // Format values with commas
                var formatValue = function (val) {
                    return '$' + val.toLocaleString('en-US', { minimumFractionDigits: {{$general_setting->decimal}}, maximumFractionDigits: {{$general_setting->decimal}}});
                };

                $('#tooltip-date').text(date);
                $('#tooltip-sales').text(formatValue(sales));
                $('#tooltip-purchases').text(formatValue(purchases));
                $('#tooltip-expenses').text(formatValue(expenses));

                // Position tooltip
                var barGroup = $(this);
                var barGroupOffset = barGroup.offset();
                var barGroupWidth = barGroup.outerWidth();
                var tooltipWidth = tooltip.outerWidth();
                var leftPosition = barGroupOffset.left - chartContainer.offset().left + (barGroupWidth / 2) - (tooltipWidth / 2);

                // Ensure tooltip stays within container
                if (leftPosition < 0) leftPosition = 10;
                if (leftPosition + tooltipWidth > chartContainer.width()) {
                    leftPosition = chartContainer.width() - tooltipWidth - 10;
                }

                tooltip.css({
                    'left': leftPosition + 'px',
                    'top': '-12px',
                    'display': 'inline-flex'
                });

                // Highlight the bar group
                $(this).css('background', '#DBE8FE');
            });

            $('.cashflow-bar-group').on('mouseleave', function () {
                tooltip.hide();
                $(this).css('background', 'transparent');
            });
        });

        // Profit Overview Chart Tooltip
        $(document).ready(function () {
            var profitTooltip = $('#profit-tooltip');
            var profitChartContainer = $('#profit-chart-container');

            $('.profit-bar-group').on('mouseenter', function (e) {
                var sales = parseFloat($(this).data('sales')) || 0;
                var expenses = parseFloat($(this).data('expenses')) || 0;
                var profit = parseFloat($(this).data('profit')) || 0;
                var date = $(this).data('date');

                // Format values with commas
                var formatValue = function (val) {
                    return '$' + val.toLocaleString('en-US', { minimumFractionDigits: {{$general_setting->decimal}}, maximumFractionDigits: {{$general_setting->decimal}}});
                };

                $('#profit-tooltip-date').text(date);
                $('#profit-tooltip-sales').text(formatValue(sales));
                $('#profit-tooltip-expenses').text(formatValue(expenses));
                $('#profit-tooltip-profit').text(formatValue(profit));

                // Position tooltip
                var barGroup = $(this);
                var barGroupOffset = barGroup.offset();
                var barGroupWidth = barGroup.outerWidth();
                var tooltipWidth = profitTooltip.outerWidth();
                var leftPosition = barGroupOffset.left - profitChartContainer.offset().left + (barGroupWidth / 2) - (tooltipWidth / 2);

                // Ensure tooltip stays within container
                if (leftPosition < 0) leftPosition = 10;
                if (leftPosition + tooltipWidth > profitChartContainer.width()) {
                    leftPosition = profitChartContainer.width() - tooltipWidth - 10;
                }

                profitTooltip.css({
                    'left': leftPosition + 'px',
                    'top': '-72px',
                    'display': 'inline-flex'
                });

                // Highlight the bar group
                $(this).css('background', '#DBE8FE');
            });

            $('.profit-bar-group').on('mouseleave', function () {
                profitTooltip.hide();
                $(this).css('background', 'transparent');
            });
        });

        // Trial Banner Dismissal
        function dismissTrialBanner() {
            var banner = document.getElementById('trialBanner');
            if (banner) {
                banner.style.display = 'none';
                localStorage.setItem('trialBannerDismissed', 'true');
            }
        }

        // Check if banner was previously dismissed
        $(document).ready(function () {
            var banner = document.getElementById('trialBanner');
            if (banner && localStorage.getItem('trialBannerDismissed') === 'true') {
                banner.style.display = 'none';
            }
        });

        // Book a Setup button click handler
        $(document).ready(function () {
            const bookSetupBtn = document.getElementById('bookSetupBtn');
            if (bookSetupBtn) {
                bookSetupBtn.addEventListener('click', function () {
                    $('#calendlyModal').modal('show');
                });
            }

            // Mobile modal optimization - prevent body scroll when modal is open
            $('#calendlyModal').on('show.bs.modal', function () {
                if (window.innerWidth <= 768) {
                    $('body').addClass('modal-open-mobile');
                    // Store current scroll position
                    var scrollY = window.scrollY;
                    document.body.style.position = 'fixed';
                    document.body.style.top = `-${scrollY}px`;
                    document.body.style.width = '100%';
                }
            });

            $('#calendlyModal').on('hidden.bs.modal', function () {
                if (window.innerWidth <= 768) {
                    $('body').removeClass('modal-open-mobile');
                    // Restore scroll position
                    var scrollY = document.body.style.top;
                    document.body.style.position = '';
                    document.body.style.top = '';
                    document.body.style.width = '';
                    if (scrollY) {
                        window.scrollTo(0, parseInt(scrollY || '0') * -1);
                    }
                }
            });

            // Handle window resize
            $(window).on('resize', function () {
                if (window.innerWidth > 768) {
                    $('body').removeClass('modal-open-mobile');
                    document.body.style.position = '';
                    document.body.style.top = '';
                    document.body.style.width = '';
                }
            });
        });
    </script>
@endpush
