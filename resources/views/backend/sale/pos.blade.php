
@extends('backend.layout.top-head')

@php
    $posHomeUrl = \App\Support\CashierAccess::isPosOnlyCashier() ? url('/pos') : url('/dashboard');
@endphp

@push('css')
<style type="text/css">
    /* Cash Register Modals - ensure they appear on top */
    #cash-register-modal,
    #register-details-modal,
    #close-register-confirm-modal {
        z-index: 99999 !important;
    }
    
    /* Markup Input Modal */
    #markup-input-modal {
        z-index: 1050 !important;
    }
    #markup-input-modal .modal-dialog {
        z-index: 1051 !important;
    }
    #markup-input-modal input:focus {
        border-color: #2D71F8 !important;
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1) !important;
        outline: none;
    }
    #markup-input-modal .modal-footer button:first-child:hover {
        background: #F3F4F6 !important;
    }
    #markup-input-modal .modal-footer button:last-child:hover {
        background: #1D5FE0 !important;
    }
    /* Edit / Note Modal - match markup modal UI */
    #editModal {
        z-index: 1050 !important;
    }
    #editModal .modal-dialog {
        z-index: 1051 !important;
    }
    #editModal .modal-content {
        border-radius: 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: #FFF;
        overflow: hidden;
    }
    #editModal .modal-header {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    #editModal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, sans-serif;
        font-size: 18px;
        font-weight: 500;
        line-height: 120%;
        margin: 0;
    }
    #editModal .modal-header .close {
        width: 20px;
        height: 20px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1;
    }
    #editModal .modal-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    #editModal .modal-element .form-group label {
        color: var(--Greyscale-600, #4B5563);
        font-size: 14px;
        font-weight: 400;
        margin-bottom: 8px;
    }
    #editModal .modal-element .form-control {
        padding: 12px 16px;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-200, #E5E7EB);
        font-size: 16px;
        color: var(--Greyscale-900, #030712);
    }
    #editModal .modal-element .form-control:focus {
        border-color: #2D71F8;
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
        outline: none;
    }
    #editModal .modal-element #product-cost {
        color: var(--Greyscale-700, #374151);
        font-size: 14px;
        margin: 0;
    }
    #editModal .modal-footer {
        padding: 16px 24px 24px;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    #editModal .modal-footer .btn-secondary {
        padding: 10px 20px;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-200, #E5E7EB);
        background: #FFF;
        color: var(--Greyscale-700, #374151);
        font-size: 14px;
        font-weight: 500;
    }
    #editModal .modal-footer .btn-primary {
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        background: #2D71F8;
        color: #FFF;
        font-size: 14px;
        font-weight: 500;
    }
    #cash-register-modal .modal-dialog,
    #register-details-modal .modal-dialog-custom,
    #close-register-confirm-modal .modal-dialog {
        z-index: 99999 !important;
    }
    #cash-register-modal .modal-content,
    #register-details-modal .modal-content-custom,
    #close-register-confirm-modal .modal-content {
        pointer-events: auto !important;
    }
    #cash-register-modal input:focus {
        border-color: #2D71F8 !important;
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1) !important;
    }
    #cash-register-modal .modal-footer button:first-child:hover {
        background: #F3F4F6 !important;
    }
    #cash-register-modal .modal-footer button:last-child:hover {
        background: #1D5FE0 !important;
    }
    /* Hide Bootstrap backdrop for register modals - we use custom backdrop */
    body.modal-open .modal-backdrop {
        z-index: 1040 !important;
    }
    
    /* Card/QR modal specific styling to fix backdrop issues */
    #card-qr-modal {
        z-index: 1050 !important;
    }
    #card-qr-modal .modal-dialog {
        z-index: 1051 !important;
    }
    #qr-payment-modal {
        z-index: 1050 !important;
    }
    #qr-payment-modal .modal-dialog {
        z-index: 1051 !important;
    }
    
    body{font-family:'Inter',sans-serif}
    .bootstrap-select-sm .btn {font-size: 13px;padding: 3px 25px 3px 10px;height: 30px !important}
    .minus,.plus {padding: .35rem .75rem}
    .numkey.qty {font-size: 13px;padding: 0 0;max-width: 50px;text-align: center}
    .sub-total{font-weight:500;}
    .pos-page .container-fluid {padding: 0 15px}
    #pos-layout .container-fluid {padding-left: 16px; padding-right: 16px; width: 100%; max-width: 100%;}
    #pos-layout .row {margin-left: 0 !important; margin-right: 0 !important; width: 100% !important; flex-wrap: nowrap !important;}
    #pos-layout .row > div {flex-shrink: 0;}
    #pos-layout .row > .pos-form {flex-shrink: 1; height: 100%;}
    .pos-form {height: 100%; display: flex; flex-direction: column; overflow: hidden;}
    .payment-form {height: 100%; display: flex; flex-direction: column; overflow: hidden;}
    .pos-page .side-navbar {top: 0}
    section.pos-section {padding: 15px 0}
    .pos-page .table-fixed {margin-bottom: 0}
    .pos-text {line-height: 1.8}
    .pos-page section header {padding: 0 0 10px}
    .pos .bootstrap-select button {padding-right: 21px !important}
    .pos .bootstrap-select.form-control:not([class*=col-]) {width: 100px}
    .pos-page .order-list .btn {padding: 2px 5px}
    .pos-page [class=row] {margin-left:-10px;margin-right:-10px}
    .pos-page [class*=col-] {padding: 0 10px}
    .pos-page #myTable [class*=col-] {padding: .5rem}
    .pos-page #myTable tr th {background: #f5f6f7;color:#5e5873}
    /* Reduce spacing in payment section */
    .payment-amount {margin: 0 !important; padding: 0 !important;}
    .payment-options {padding: 0 !important; margin-top: 0 !important;}
    .totals {margin-bottom: 0 !important;}
    /* PPN Section Styling */
    .ppn-section {max-height: 80vh; overflow-y: auto;}
    .ppn-section .card {border: 1px solid #e9ecef; border-radius: 8px;}
    .ppn-section .card-header {background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-bottom: 2px solid #dee2e6;}
    .ppn-section .nav-tabs .nav-link {border: none; border-bottom: 2px solid transparent; color: #6c757d;}
    .ppn-section .nav-tabs .nav-link.active {border-bottom: 2px solid #007bff; color: #007bff; font-weight: 500;}
    .ppn-section .nav-tabs .nav-link:hover {border-bottom: 2px solid #007bff;}
    
    /* PPN Cart Item Styling */
    .ppn-cart-item {background-color: #f8f9fa; border-left: 4px solid #007bff;}
    .ppn-cart-item .product-title {padding-left: 15px;}
    .ppn-cart-item .qty {background-color: #e9ecef !important; color: #6c757d;}
    .ppn-cart-item .ibtnDel {background-color: #dc3545; border-color: #dc3545;}
    .ppn-cart-item .ibtnDel:hover {background-color: #c82333; border-color: #bd2130;}
    /* Disabled QR Payment button styles */
    #qr-payment-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed !important;
        background: #6c757d !important;
    }
    #qr-payment-btn:disabled:hover {
        background: #6c757d !important;
        transform: none !important;
    }
    .product-btns{margin:5px -5px}
    .edit-product{white-space: break-spaces;font-size:13px;font-weight:500;text-align:left;padding:0 0!important}
    .edit-product i{color:#00cec9}
    .product-title span{font-size:12px}
    .more-options{box-shadow: -5px 0px 10px 0px rgba(44,44,44,0.3);font-size:12px;margin:10px 0;padding-left:3px;padding-right:3px}
    label{font-size:13px}
    #tbody-id tr td {font-size:13px;padding: 0}
    table,tr,td {border-collapse: collapse;}
    .top-fields{margin-top:10px;position: relative;}
    .top-fields label {background:#FFF;font-size:11px;margin-left:10px;padding:0 3px;position:absolute;top:-8px;z-index:9;}
    .top-fields input,.top-fields .btn{font-size:13px;height:37px}
    .product-grid{display: flex;flex-wrap: wrap;padding: 0;margin: 0;width: 100%; gap: 12px;}
    .product-grid > div {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        flex: 0 0 calc(50% - 6px);
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(20, 20, 20, 0.07);
        overflow: hidden;
        position: relative;
        width: calc(50% - 6px);
        min-width: 0;
    }
    
    /* Product Image */
    .product-grid > div img {
        height: 158px;
        align-self: stretch;
        width: 100%;
        object-fit: contain;
        background: lightgray;
        background-position: 50%;
        background-repeat: no-repeat;
        display: block;
    }
    
    /* Product Content Section */
    .product-grid > div .product-content {
        display: flex;
        padding: 8px 16px;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        gap: 8px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        text-align: left;
    }
    
    /* Category Label */
    .product-grid > div .product-category {
        align-self: stretch;
        color: var(--Primary-500---Base, #2D71F8);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        text-align: left;
        min-height: 16px;
    }
    
    /* Product Name */
    .product-grid > div p {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        align-self: stretch;
        overflow: hidden;
        color: var(--Greyscale-900, #030712);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.32px;
        margin: 0;
        text-align: left;
    }
    
    /* Product ID */
    .product-grid > div span {
        align-self: stretch;
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        text-align: left;
    }
    
    /* Ensure category div always takes space even when empty */
    .product-grid > div .product-category:empty {
        min-height: 16px;
    }
    
    /* Category card styling - same as product card with hover effect */
    .product-grid > div.category-card {
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .product-grid > div.category-card:hover {
        box-shadow: 0 4px 12px 0 rgba(20, 20, 20, 0.12);
        transform: translateY(-2px);
    }
    
    /* Ensure category div always takes space even when empty */
    .product-grid > div .product-category:empty {
        min-height: 16px;
    }
    .more-payment-options.column-5{margin:0;padding:0}
    .ui-helper-hidden-accessible{display: none;}
    #print-layout{padding: 0 0;margin: 0 0;}
    .category-img p,.brand-img p{color: #5e5873;font-size:12px;font-weight:500}
    .brand-img,.category-img{display:flex;flex-direction:column;justify-content:center;align-items:center;}
    .brand-img img{max-width:70%}
    .load-more{margin-top:15px}
    .load-more:disabled{opacity:0.5}
    .ui-helper-hidden-accessible{display:none!important}
    .btn-custom{font-size:13px;}
    @media (max-width: 500px) {
        .product-grid > div {width: calc(100%/3);}
    }
    @media (max-width: 375px) {
        .product-grid > div {width: calc(100%/2);}
    }
    @media all and (max-width:767px){
        section.pos-section {padding: 0 5px}
        nav.navbar{margin: 0 -10px}
        .pos-form{padding:0 0 !important}
        .payment-options {padding: 3px 0 !important}
        .payment-options .column-5{margin:3px 0;}
        .payment-options .btn-sm{font-size:12px;}
        .more-payment-options, .more-payment-options .btn-group{width:100%}
        .more-payment-options.column-5{padding:0 5px;}
        .product-btns{margin:0 -15px 10px -15px}
        .product-btns .btn{font-size: 12px;}
        .more-options{margin-top: 0;}
        .transaction-list {height: 35vh;}
        .filter-window{position:fixed;}
        .ppn-section .card-body .form-inline .form-control {margin-bottom: 8px; width: 120px;}
        .ppn-section .card-body .form-inline .btn {margin-bottom: 8px; margin-top: 5px;}
        .ppn-section .table-responsive {font-size: 12px;}
        .ppn-section .card-body {padding: 1rem;}
        .ppn-section .tab-content {padding-top: 1rem;}
        .ppn-section .card-header {padding: 1rem 1.25rem;}
    }

    /* ========================================
       MOBILE OPTIMIZED POS STYLES
       ======================================== */
    
    /* DESKTOP: Hide all mobile-only elements by default */
    .mobile-pos-header,
    .mobile-cart-bar,
    .mobile-cart-drawer,
    .mobile-checkout-drawer,
    .mobile-sidebar-menu,
    .mobile-confirm-drawer,
    .mobile-drawer-backdrop,
    .mobile-sidebar-backdrop {
        display: none !important;
    }
    
    /* Global hide for mobile components - ensure they never show on desktop */
    .mobile-pos-header,
    .mobile-cart-bar,
    .mobile-drawer-backdrop,
    .mobile-cart-drawer,
    .mobile-checkout-drawer,
    .mobile-card-qr-drawer,
    .mobile-qr-payment-drawer,
    .mobile-sidebar-menu,
    .mobile-sidebar-backdrop,
    .mobile-confirm-drawer,
    .mobile-pos-header-placeholder {
        display: none !important;
    }
    
    @media (max-width: 768px) {
        /* Reset mobile elements visibility - will be controlled by JS class */
        .mobile-pos-header,
        .mobile-cart-bar,
        .mobile-cart-drawer,
        .mobile-checkout-drawer,
        .mobile-sidebar-menu,
        .mobile-confirm-drawer,
        .mobile-drawer-backdrop,
        .mobile-sidebar-backdrop {
            display: none; /* Remove !important, let body class control */
        }
        
        /* Hide desktop elements on mobile */
        body.mobile-pos-active .pos-header-modern { padding: 12px 16px; }
        body.mobile-pos-active .pos-header-controls { display: none; }
        body.mobile-pos-active .pos-header-logo img { height: 32px !important; }
        
        /* Main container mobile layout */
        body.mobile-pos-active #pos-layout .row {
            flex-direction: column !important;
            flex-wrap: wrap !important;
            padding-bottom: 180px !important;
        }
        
        /* Hide cart column and order details column on mobile */
        body.mobile-pos-active .pos-form.order-2,
        body.mobile-pos-active .order-3 {
            display: none !important;
        }
        
        /* Make product list full width on mobile */
        body.mobile-pos-active .order-first {
            flex: 1 1 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            height: calc(100vh - 64px) !important;
            padding-bottom: 160px !important;
            /* margin-top: 64px !important; */
        }
        
        body.mobile-pos-active .pos-item-list-container {
            border-radius: 0;
            border: none;
            height: 100% !important;
        }
        
        /* Mobile header with hamburger and icons */
        body.mobile-pos-active .mobile-pos-header {
            display: flex !important;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: #FFFFFF;
            border-bottom: 1px solid #E5E7EB;
            z-index: 1000;
            padding: 0 16px;
            align-items: center;
            justify-content: space-between;
        }
        
        body.mobile-pos-active .pos-header-modern {
            display: none !important;
        }
        
        .mobile-pos-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .mobile-hamburger-btn {
            width: 40px;
            height: 40px;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        .mobile-pos-logo {
            height: 28px;
        }
        
        .mobile-pos-header-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .mobile-header-btn {
            width: 40px;
            height: 40px;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        /* Mobile Bottom Cart Bar */
        body.mobile-pos-active .mobile-cart-bar {
            display: flex !important;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 160px;
            background: #FFFFFF;
            border-top: 1px solid #E5E7EB;
            z-index: 1001;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
            padding-bottom: env(safe-area-inset-bottom);
            overflow: hidden;
        }
        
        .mobile-cart-bar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            border-bottom: 1px solid #E5E7EB;
            cursor: pointer;
        }
        
        .mobile-cart-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        
        .mobile-cart-label {
            font-family: 'Geist', sans-serif;
            font-size: 12px;
            font-weight: 500;
            color: #6A7282;
            letter-spacing: -0.12px;
        }
        
        .mobile-cart-total {
            font-family: 'Geist', sans-serif;
            font-size: 24px;
            font-weight: 600;
            color: #2D71F8;
            letter-spacing: -0.48px;
        }
        
        .mobile-cart-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
        }
        
        .mobile-action-btn {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }
        
        .mobile-action-btn.cancel {
            background: #FEF2F2;
            border-color: #FECACA;
        }
        
        .mobile-action-btn.cancel svg path {
            stroke: #DC2626;
        }
        
        .mobile-action-btn.hold {
            background: #FFFBEB;
            border-color: #FDE68A;
        }
        
        .mobile-action-btn.hold svg path {
            stroke: #D97706;
        }
        
        .mobile-checkout-btn {
            flex: 1;
            height: 56px;
            border-radius: 12px;
            background: #2D71F8;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        }
        
        /* Mobile Cart Drawer */
        body.mobile-pos-active .mobile-cart-drawer {
            display: none !important;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 85vh;
            background: #FFFFFF;
            border-radius: 20px 20px 0 0;
            z-index: 2000;
            transform: translateY(100%);
            transition: transform 0.3s ease;
            flex-direction: column;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.15);
        }
        
        body.mobile-pos-active .mobile-cart-drawer.active {
            display: flex !important;
            transform: translateY(0);
        }
        
        body.mobile-pos-active .mobile-pos-header {
            display: flex !important;
        }

        body.mobile-pos-active .mobile-cart-bar {
            display: flex !important;
        }
        
        body.mobile-pos-active .mobile-drawer-backdrop {
            display: none !important;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        body.mobile-pos-active .mobile-drawer-backdrop.active {
            display: block !important;
            opacity: 1;
        }
        
        .mobile-drawer-handle {
            width: 40px;
            height: 4px;
            background: #D1D5DB;
            border-radius: 2px;
            margin: 12px auto;
            flex-shrink: 0;
        }
        
        .mobile-drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px 16px 20px;
            border-bottom: 1px solid #E5E7EB;
            flex-shrink: 0;
        }
        
        .mobile-drawer-title {
            font-family: 'Geist', sans-serif;
            font-size: 18px;
            font-weight: 600;
            color: #030712;
            letter-spacing: -0.36px;
        }
        
        .mobile-drawer-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        .mobile-drawer-content {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
        }
        
        .mobile-drawer-footer {
            padding: 16px 20px;
            border-top: 1px solid #E5E7EB;
            background: #FFFFFF;
            flex-shrink: 0;
        }
        
        /* Mobile Cart Item */
        .mobile-cart-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #E5E7EB;
        }
        
        .mobile-cart-item-img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            background: #F3F4F6;
            flex-shrink: 0;
        }
        
        .mobile-cart-item-details {
            flex: 1;
            min-width: 0;
        }
        
        .mobile-cart-item-name {
            font-family: 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #030712;
            letter-spacing: -0.14px;
            margin-bottom: 4px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .mobile-cart-item-price {
            font-family: 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: #2D71F8;
            letter-spacing: -0.14px;
            margin-bottom: 8px;
        }
        
        .mobile-cart-item-qty {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .mobile-qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
            font-weight: 500;
            color: #030712;
        }
        
        .mobile-qty-value {
            font-family: 'Geist', sans-serif;
            font-size: 16px;
            font-weight: 500;
            color: #030712;
            min-width: 30px;
            text-align: center;
        }
        
        .mobile-cart-item-delete {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            background: #FEF2F2;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            align-self: center;
        }
        
        /* Mobile Drawer Summary */
        .mobile-drawer-summary {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 16px;
        }
        
        .mobile-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .mobile-summary-label {
            font-family: 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 400;
            color: #6A7282;
        }
        
        .mobile-summary-value {
            font-family: 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #030712;
        }
        
        .mobile-summary-row.total {
            padding-top: 12px;
            border-top: 1px solid #E5E7EB;
        }
        
        .mobile-summary-row.total .mobile-summary-label {
            font-size: 16px;
            font-weight: 600;
            color: #030712;
        }
        
        .mobile-summary-row.total .mobile-summary-value {
            font-size: 20px;
            font-weight: 700;
            color: #2D71F8;
        }
        
        .mobile-proceed-btn {
            width: 100%;
            height: 52px;
            border-radius: 12px;
            background: #2D71F8;
            border: none;
            font-family: 'Geist', sans-serif;
            font-size: 16px;
            font-weight: 500;
            color: #FFFFFF;
            letter-spacing: -0.16px;
            cursor: pointer;
            box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        }
        
        /* Mobile Checkout Drawer */
        body.mobile-pos-active .mobile-checkout-drawer {
            display: none !important;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 90vh;
            background: #FFFFFF;
            border-radius: 20px 20px 0 0;
            z-index: 2001;
            transform: translateY(100%);
            transition: transform 0.3s ease;
            flex-direction: column;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.15);
        }
        
        body.mobile-pos-active .mobile-checkout-drawer.active {
            display: flex !important;
            transform: translateY(0);
        }

        /* Mobile Card/QR Drawer */
        body.mobile-pos-active .mobile-card-qr-drawer {
            display: none !important;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: auto;
            max-height: 90vh;
            background: #FFFFFF;
            border-radius: 20px 20px 0 0;
            z-index: 2020;
            transform: translateY(100%);
            transition: transform 0.3s ease;
            flex-direction: column;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.15);
            padding-bottom: env(safe-area-inset-bottom);
        }

        body.mobile-pos-active .mobile-card-qr-drawer.active {
            display: flex !important;
            transform: translateY(0);
        }

        /* Mobile QR Payment Drawer */
        body.mobile-pos-active .mobile-qr-payment-drawer {
            display: none !important;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: auto;
            max-height: 95vh;
            background: #FFFFFF;
            border-radius: 20px 20px 0 0;
            z-index: 2030;
            transform: translateY(100%);
            transition: transform 0.3s ease;
            flex-direction: column;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.15);
            padding-bottom: env(safe-area-inset-bottom);
            overflow: hidden;
        }

        body.mobile-pos-active .mobile-qr-payment-drawer.active {
            display: flex !important;
            transform: translateY(0);
        }

        .mobile-payment-option-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            padding: 24px;
        }

        .mobile-qr-payment-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 24px;
            text-align: center;
            gap: 20px;
        }
        
        /* Customer section in checkout drawer */
        .mobile-checkout-section {
            padding: 16px 0;
            border-bottom: 1px solid #E5E7EB;
        }
        
        .mobile-checkout-section:last-child {
            border-bottom: none;
        }
        
        .mobile-checkout-section-title {
            font-family: 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #6A7282;
            margin-bottom: 8px;
        }
        
        .mobile-checkout-input {
            width: 100%;
            height: 48px;
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            padding: 0 16px;
            font-family: 'Geist', sans-serif;
            font-size: 16px;
            color: #030712;
            outline: none;
        }
        
        .mobile-checkout-input:focus {
            border-color: #2D71F8;
            box-shadow: 0 0 0 2px rgba(45, 113, 248, 0.1);
        }
        
        /* Payment method buttons in checkout */
        .mobile-payment-methods {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .mobile-payment-method-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 16px;
            border-radius: 12px;
            border: 2px solid #E5E7EB;
            background: #FFFFFF;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .mobile-payment-method-btn.active {
            border-color: #2D71F8;
            background: #EBF2FE;
        }
        
        .mobile-payment-method-btn svg {
            width: 32px;
            height: 32px;
        }
        
        .mobile-payment-method-label {
            font-family: 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #030712;
        }
        
        /* Mobile empty cart state */
        .mobile-cart-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            text-align: center;
        }
        
        .mobile-cart-empty svg {
            width: 64px;
            height: 64px;
            color: #D1D5DB;
            margin-bottom: 16px;
        }
        
        .mobile-cart-empty-title {
            font-family: 'Geist', sans-serif;
            font-size: 16px;
            font-weight: 500;
            color: #6A7282;
            margin-bottom: 4px;
        }
        
        .mobile-cart-empty-subtitle {
            font-family: 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 400;
            color: #9CA3AF;
        }
        
        /* Adjust main content when mobile view is active */
        body.mobile-pos-active #pos-layout {
            padding-top: 64px;
        }
        
        body.mobile-pos-active .container-fluid {
            padding: 0 !important;
        }
        
        body.mobile-pos-active .pos-item-list-container {
            background: #F3F4F6;
        }
        
        body.mobile-pos-active .pos-search-container {
            padding: 12px;
            background: #FFFFFF;
            border-bottom: 1px solid #E5E7EB;
        }
        
        body.mobile-pos-active .pos-tabs-container {
            padding: 8px 12px 12px;
            background: #FFFFFF;
        }
        
        body.mobile-pos-active .pos-product-grid {
            background: #FFFFFF;
            padding: 12px;
        }
        
        /* Ensure product containers are visible on mobile */
        body.mobile-pos-active #product-grid-container {
            display: flex;
            flex-direction: column;
        }
        
        body.mobile-pos-active .table-container.main {
            display: contents;
        }
        
        body.mobile-pos-active .table-container.main .product-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            width: 100%;
        }

        /* When Digital (PPN) tab is active, force-hide product layouts on mobile */
        body.mobile-pos-active.ppn-active #product-grid-container,
        body.mobile-pos-active.ppn-active .table-container.main {
            display: none !important;
        }
        
        /* PPN Section mobile styles */
        body.mobile-pos-active .ppn-section {
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            background: #FFFFFF;
        }

        /* Ensure Bootstrap d-none always hides PPN section on mobile */
        body.mobile-pos-active .ppn-section.d-none {
            display: none !important;
        }
        
        body.mobile-pos-active .ppn-container {
            padding: 12px;
            height: 100%;
            overflow: hidden;
        }
        
        body.mobile-pos-active .ppn-tab-content {
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Mobile sidebar menu */
        body.mobile-pos-active .mobile-sidebar-menu {
            display: none !important;
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: #FFFFFF;
            z-index: 3000;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        }
        
        body.mobile-pos-active .mobile-sidebar-menu.active {
            display: flex !important;
            transform: translateX(0);
        }
        
        body.mobile-pos-active .mobile-sidebar-backdrop {
            display: none !important;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 2999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        body.mobile-pos-active .mobile-sidebar-backdrop.active {
            display: block !important;
            opacity: 1;
        }
        
        .mobile-sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            border-bottom: 1px solid #E5E7EB;
        }
        
        .mobile-sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
        }
        
        .mobile-sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s ease;
            font-family: 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #030712;
            text-decoration: none;
        }
        
        .mobile-sidebar-item:hover {
            background: #F3F4F6;
        }
        
        .mobile-sidebar-item svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }
        
        .mobile-sidebar-footer {
            padding: 16px;
            border-top: 1px solid #E5E7EB;
        }
        
        .mobile-exit-btn {
            width: 100%;
            height: 48px;
            border-radius: 10px;
            background: #030712;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #FFFFFF;
            cursor: pointer;
        }
        
        /* Cart badge on bottom bar */
        .mobile-cart-badge {
            position: absolute;
            top: -10px;
            right: -12px;
            min-width: 22px;
            height: 22px;
            border-radius: 11px;
            background: #DC2626;
            font-family: 'Geist', sans-serif;
            font-size: 11px;
            font-weight: 600;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 6px;
        }
        
        .mobile-cart-icon-wrapper {
            position: relative;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Mobile Confirmation Drawers */
        body.mobile-pos-active .mobile-confirm-drawer {
            display: none !important;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #FFFFFF;
            border-radius: 20px 20px 0 0;
            z-index: 4000;
            max-height: 90vh;
            flex-direction: column;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        body.mobile-pos-active .mobile-confirm-drawer.active {
            display: flex !important;
            transform: translateY(0);
        }
        
        body.mobile-pos-active #mobile-confirm-backdrop.active {
            z-index: 3999;
        }
    }

    @media print {
        .hidden-print {display: none !important;}
    }

    #print-layout * {font-size: 10px;line-height: 20px;font-family: 'Ubuntu', sans-serif;text-transform: capitalize;}
    #print-layout .btn {padding: 7px 10px;text-decoration: none;border: none;display: block;text-align: center;margin: 7px;cursor:pointer;}

    #print-layout .btn-info {background-color: #999;color: #FFF;}

    #print-layout .btn-primary {background-color: #6449e7;color: #FFF;width: 100%;}
    #print-layout td,
    #print-layout th,
    #print-layout tr,
    #print-layout table {border-collapse: collapse;}
    #print-layout tr {border-bottom: 1px dotted #ddd;}
    #print-layout td,#print-layout th {padding: 7px 0;width: 50%;}

    #print-layout table {width: 100%;}

    #print-layout .centered {display: block;text-align: center;align-content: center;}
    #print-layout small{font-size:10px;}

    @media print {
        #print-layout * {font-size:10px!important;line-height: 20px;}
        #print-layout table {width: 100%;margin: 0 0;}
        #print-layout td,#print-layout th {padding: 5px 0;}
        #print-layout .hidden-print {display: none !important;}
    }

    /* Recent Transaction Modal */
    .recent-transaction-modal {
        z-index: 1050;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: none;
        pointer-events: none;
    }
    .recent-transaction-modal.show {
        display: block;
        pointer-events: auto;
    }
    .modal-backdrop-recent {
        display: none;
        pointer-events: none;
    }
    .recent-transaction-modal.show .modal-backdrop-recent {
        display: block;
        pointer-events: auto;
    }
    .recent-transaction-modal:not(.show) .modal-backdrop-recent {
        display: none !important;
        pointer-events: none !important;
    }
    .modal-dialog-recent {
        display: none;
        pointer-events: none;
    }
    .recent-transaction-modal.show .modal-dialog-recent {
        display: flex;
        pointer-events: auto;
    }
    .recent-transaction-modal:not(.show) .modal-dialog-recent {
        display: none !important;
        pointer-events: none !important;
    }
    .recent-action-btn:hover {
        opacity: 0.8;
    }
    .tab-pane-recent {
        display: none;
    }
    .tab-pane-recent.show {
        display: flex !important;
        flex-direction: column;
    }
    
    /* Modern Custom Modals */
    .modern-modal-custom {
        z-index: 1050;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: none;
        pointer-events: none;
    }
    .modern-modal-custom.show {
        display: block;
        pointer-events: auto;
    }
    .modern-modal-custom .modal-backdrop-custom {
        display: none;
        pointer-events: none;
    }
    .modern-modal-custom.show .modal-backdrop-custom {
        display: block !important;
        pointer-events: auto;
    }
    .modern-modal-custom .modal-dialog-custom {
        display: none !important;
        pointer-events: none;
    }
    .modern-modal-custom.show .modal-dialog-custom {
        display: flex !important;
        pointer-events: auto;
    }
    
    
    /* Payment Modal Modern Layout (no color change) */
    #add-payment .modal-content {
        border-radius: 0.7rem;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.10);
        border: none;
    }
    #add-payment .modal-header {
        border-bottom: none;
        border-radius: 0.7rem 0.7rem 0 0;
        padding-bottom: 0.5rem;
    }
    #add-payment .modal-title {
        font-weight: 600;
        font-size: 1.3rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    #add-payment .modal-body {
        background: #f8fafd;
        border-radius: 0 0 0.7rem 0.7rem;
        padding: 2rem 1.5rem 1.5rem 1.5rem;
    }
    #add-payment .form-control, #add-payment .selectpicker {
        border-radius: 0.4rem;
        border: 1px solid #e0e7ef;
        font-size: 1rem;
        box-shadow: none;
    }
    #add-payment label {
        font-weight: 500;
        margin-bottom: 0.3rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    #add-payment .add-more-row .btn-info {
        border-radius: 0.4rem;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    #add-payment .col-md-2.bg-info {
        border-radius: 0.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        min-height: 340px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    #add-payment .col-md-2.bg-info h2 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.2rem;
        color: #fff;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    #add-payment .col-md-2.bg-info p {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 1.2rem;
        color: #fff;
        background: rgba(255,255,255,0.10);
        border-radius: 0.3rem;
        padding: 0.3rem 0.7rem;
        box-shadow: 0 1px 4px rgba(0,0,0,0.03);
    }
    #add-payment .btn-primary {
        font-weight: 600;
        border-radius: 0.4rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    #add-payment textarea.form-control {
        min-height: 60px;
        resize: vertical;
    }
    #add-payment .modal-header .close span {
        font-size: 1.5rem;
    }
    @media (max-width: 767px) {
        #add-payment .modal-body { padding: 1rem 0.5rem; }
        #add-payment .col-md-2.bg-info { min-height: 220px; }
    }
    .modal-content form{
        width: 100%;
    }
    /* Ensure grand total sits flush with payment options */
    .payment-amount { margin-bottom: 0 !important; }
    .payment-options { margin-top: 0 !important; }
    /* POS Calculator */
    .pos-calculator{width:100%;max-width:320px;margin:0 auto;background:#fff;border-radius:14px;box-shadow:0 10px 25px rgba(0,0,0,.08);padding:14px}
    .pos-calculator .calc-display{height:56px;border:1px solid #e0e7ef;border-radius:10px;font-size:26px;font-weight:600;text-align:right;padding:8px 12px;outline:0;width:100%;max-width:100%;box-sizing:border-box;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block}
    .pos-calculator .keys{display:grid;grid-template-columns:repeat(4,1fr);grid-gap:10px;margin-top:14px}
    .pos-calculator .keys .btn{border-radius:10px;font-weight:600;padding:10px 0}
    .pos-calculator .btn-op{background:#f3f4f6;color:#5e5873}
    .pos-calculator .btn-ac{background:#e74c3c;color:#fff}
    .pos-calculator .btn-ce{background:#f39c12;color:#fff}
    .pos-calculator .btn-eq{background:#6f42c1;color:#fff}
    .pos-calculator .btn-num{background:#ffffff;border:1px solid #e9ecef}
    .pos-calculator-float{position:fixed;top:80px;right:20px;z-index:1065;display:none;width:320px}
    .pos-calculator .pos-calculator-header{display:flex;align-items:center;justify-content:space-between;cursor:move;padding:6px 8px;margin-bottom:8px;background:#f8f9fa;border:1px solid #e0e7ef;border-radius:10px}
    .pos-calculator .pos-calculator-header .close-calc{border:none;background:transparent;font-size:18px;line-height:1;padding:0 6px;color:#6c757d}

    /* Figma Design System Styles */
    body { font-family: 'Geist', 'Inter', sans-serif; background: #F3F4F6 !important; margin: 0; padding: 0; height: 100vh; overflow: hidden; }
    html { height: 100%; overflow: hidden; background: #F3F4F6 !important; }
    #pos-layout { height: 100vh; margin: 0; padding: 0; }
    
    /* Header Section - Modern Design */
    .pos-header-modern {
        /* background: #FFFFFF; */
        /* border-bottom: 1px solid #E5E7EB; */
        padding-top: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        /* box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03); */
    }
    .pos-header-logo {
        height: 28px;
        display: flex;
        align-items: center;
    }
    .pos-header-controls {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .pos-dropdown-modern {
        position: relative;
        width: 240px;
    }
    .pos-dropdown-modern.small { width: 160px; }
    .pos-dropdown-input {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        height: 48px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03);
        cursor: pointer;
        position: relative;
    }
    .pos-dropdown-modern .dropdown-menu {
        width: 100%;
        margin-top: 4px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, 0.1);
        max-height: 300px;
        overflow-y: auto;
    }
    .pos-dropdown-modern .dropdown-menu.show {
        display: block;
    }
    .pos-dropdown-input i {
        font-size: 16.667px;
        color: #6A7282;
    }
    .pos-dropdown-input span {
        flex: 1;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 400;
        color: #030712;
        letter-spacing: -0.16px;
    }
    .pos-dropdown-arrow {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pos-header-btn {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
    }
    .pos-header-btn i {
        font-size: 16.667px;
        color: #030712;
    }
    .pos-exit-btn {
        background: #030712;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        height: 48px;
        padding: 0 24px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #FFFFFF;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 500;
        letter-spacing: -0.16px;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
    }
    .pos-exit-btn i {
        font-size: 16.667px;
    }

    /* Left Column - Item List */
    .pos-item-list-container {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .pos-item-list-header {
        border-bottom: 1px solid #E5E7EB;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }
    .pos-item-list-title {
        font-family: 'Geist', sans-serif;
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        letter-spacing: -0.36px;
        line-height: 1.2;
    }
    .pos-item-list-manage {
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        color: #2D71F8;
        letter-spacing: -0.12px;
        cursor: pointer;
    }
    .pos-search-container {
        padding: 16px;
        display: flex;
        gap: 8px;
        align-items: center;
        flex-shrink: 0;
    }
    .pos-scan-btn {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        height: 32px;
        padding: 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: 'Public Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #030712;
        letter-spacing: -0.14px;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
        white-space: nowrap;
    }
    .pos-search-input {
        flex: 1;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        height: 32px;
        padding: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0px 1px 1.5px 0.1px rgba(22, 25, 36, 0.03);
    }
    .pos-search-input i {
        font-size: 16px;
        color: #A2A3A7;
    }
    .pos-search-input {
        position: relative;
    }
    .pos-search-input input {
        flex: 1;
        border: none;
        outline: none;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        font-weight: 400;
        color: #A2A3A7;
        letter-spacing: -0.14px;
    }
    .product-search-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        margin-top: 4px;
        max-height: 400px;
        overflow-y: auto;
        z-index: 1000;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        display: none;
    }
    .product-search-results.show {
        display: block;
    }
    .product-search-item {
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        border-bottom: 1px solid #F3F4F6;
    }
    .product-search-item:last-child {
        border-bottom: none;
    }
    .product-search-item:hover {
        background: #F9FAFB;
    }
    .product-search-item img {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 4px;
    }
    .product-search-item-info {
        flex: 1;
    }
    .product-search-item-name {
        font-size: 14px;
        font-weight: 500;
        color: #030712;
        margin-bottom: 2px;
    }
    .product-search-item-code {
        font-size: 12px;
        color: #6B7280;
    }
    .product-search-item.no-products {
        cursor: default;
        padding: 16px;
        text-align: center;
        color: #6B7280;
        font-size: 14px;
        pointer-events: none;
    }
    .product-search-item.no-products:hover {
        background: #FFFFFF;
    }
    .product-search-item.error-message {
        cursor: default;
        padding: 16px;
        text-align: center;
        color: #EF4444;
        font-size: 14px;
        pointer-events: none;
    }
    .product-search-item.error-message:hover {
        background: #FFFFFF;
    }

    /* Mobile Scanner Improvements */
    @media (max-width: 768px) {
        .pos-scan-btn {
            padding: 0px !important;
        }

        #closeScannerBtn {
            position: relative !important;
            z-index: 10000 !important;
            margin-bottom: 10px !important;
            width: 100% !important;
            height: 40px !important;
            font-size: 16px !important;
            border-radius: 8px !important;
        }

        #reader {
            border-radius: 8px !important;
            overflow: hidden !important;
        }
    }
    .pos-tabs-container {
        padding: 0 16px 12px 16px;
        display: flex;
        gap: 8px;
        flex-shrink: 0;
    }
    .pos-tabs-wrapper {
        background: #F3F4F6;
        border-radius: 8px;
        padding: 4px;
        display: flex;
        gap: 4px;
        flex: 1;
    }
    .pos-tab-btn {
        flex: 1;
        padding: 8px 12px;
        border-radius: 6px;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        font-weight: 400;
        color: #303030;
        letter-spacing: -0.14px;
        text-align: center;
        background: transparent;
        border: none;
        opacity: 0.8;
    }
    .pos-tab-btn.active {
        background: #FFFFFF;
        border: 1px solid #F5F5F5;
        box-shadow: 0px 1px 2px 0px rgba(0, 0, 0, 0.1);
        opacity: 1;
        color: #030712;
    }
    .pos-breadcrumb-container {
        margin-top: 12px;
        margin-bottom: 16px;
        padding: 0;
        flex-shrink: 0;
        width: 100%;
    }
    .pos-breadcrumb {
        display: flex;
        height: 32px;
        padding: 4px 16px;
        flex-direction: row;
        justify-content: flex-start;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-50, #F3F4F6);
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
        width: 100%;
    }
    .breadcrumb-text {
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .breadcrumb-text:hover {
        color: var(--Greyscale-900, #030712);
    }
    .breadcrumb-chevron {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    .breadcrumb-category-badge {
        display: flex;
        height: 20px;
        padding: 6px 8px;
        align-items: center;
        gap: 2px;
        border-radius: 4px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .breadcrumb-category-badge:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }
    .pos-loading-spinner {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 300px;
        width: 100%;
        padding: 40px;
        z-index: 10;
    }
    
    /* PPN Custom Tabs Styles */
    .ppn-container {
        display: flex;
        padding: 16px;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        flex: 1 0 0;
        align-self: stretch;
        background: #fff;
        height: 100%;
        overflow: hidden;
        min-height: 0;
    }
    
    .ppn-tabs-header {
        display: flex;
        height: 40px;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }
    
    .ppn-custom-tab {
        display: flex;
        padding: 12px 16px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        cursor: pointer;
        border-bottom: 1px solid transparent;
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        transition: all 0.2s ease;
        background: transparent;
        border: none;
        outline: none;
    }
    
    .ppn-custom-tab:hover {
        background-color: var(--Greyscale-50, #F3F4F6);
    }
    
    .ppn-custom-tab.active {
        border-bottom: 1px solid var(--Greyscale-900, #030712);
        color: var(--Greyscale-900, #030712);
    }
    
    .ppn-custom-tab svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    
    .ppn-custom-tab svg path {
        stroke: currentColor;
    }
    
    .ppn-tab-content {
        width: 100%;
        flex: 1;
        overflow-y: auto;
        position: relative;
    }
    
    .ppn-topups-content .card,
    .ppn-giftcards-content .card {
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .ppn-topups-content .card-body,
    .ppn-giftcards-content .card-body {
        position: relative;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .ppn-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        z-index: 1;
        width: 100%;
        flex: 1;
        min-height: 0;
    }
    
    .ppn-empty-state svg {
        width: 24px;
        height: 24px;
        aspect-ratio: 1/1;
        margin-bottom: 16px;
    }
    
    .ppn-empty-title {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }
    
    .ppn-empty-subtitle {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.12px;
    }
    
    /* PPN Search Box Styling */
    .ppn-search-box {
        display: flex;
        width: 100%;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    
    .ppn-search-box > div {
        display: flex;
        align-items: center;
        width: 100%;
        gap: 8px;
        padding: 12px 12px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        background: #fff;
    }
    
    .ppn-search-input {
        flex: 1 0 0;
        border: none;
        outline: none;
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        background: transparent;
    }
    
    .ppn-search-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
        opacity: 1;
    }
    
    /* Remove outer border from PPN products container */
    .ppn-giftcards-content .card,
    .ppn-topups-content .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    /* Expandable Tabs Styling */
    .ppn-expandable-list {
        display: flex;
        flex-direction: column;
        width: 100%;
        padding: 0 16px;
    }
    
    .ppn-expandable-item {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 12px;
        margin-bottom: 12px;
        overflow: hidden;
        background: #fff;
    }
    
    .ppn-expandable-header {
        display: flex;
        padding: 16px;
        align-items: center;
        gap: 16px;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: pointer;
        transition: background-color 0.2s ease;
    }
    
    .ppn-giftcard-image-container {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 8px;
        overflow: hidden;
        background: var(--Greyscale-50, #F3F4F6);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .ppn-giftcard-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .ppn-giftcard-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--Greyscale-400, #6A7282);
    }
    
    .ppn-giftcard-image-placeholder svg {
        width: 24px;
        height: 24px;
    }
    
    .ppn-expandable-header:hover {
        background-color: var(--Greyscale-50, #F3F4F6);
    }
    
    .ppn-expandable-title-group {
        flex: 1 0 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
        align-items: flex-start;
    }
    
    .ppn-expandable-title {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        align-self: stretch;
        overflow: hidden;
        color: var(--Greyscale-900, #030712);
        text-overflow: ellipsis;
        font-family: Geist, sans-serif;
        font-size: 20px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.4px;
    }
    
    .ppn-expandable-subtitle {
        align-self: stretch;
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }
    
    .ppn-expandable-arrow {
        display: flex;
        width: 24px;
        height: 24px;
        transform: rotate(-90deg);
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }
    
    .ppn-expandable-item.expanded .ppn-expandable-arrow {
        transform: rotate(90deg);
    }
    
    .ppn-expandable-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background: var(--Greyscale-50, #F3F4F6);
    }
    
    .ppn-expandable-item.expanded .ppn-expandable-content {
        max-height: 1000px;
    }
    
    .ppn-expandable-form {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 16px;
    }
    
    .ppn-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        align-items: flex-start;
    }
    
    .ppn-form-label {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }
    
    .ppn-input-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        height: 48px;
        padding: 8px 12px;
        background: #fff;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 10px;
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03);
    }
    
    .ppn-input-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        color: var(--Greyscale-400, #6A7282);
    }
    
    .ppn-input {
        flex: 1 0 0;
        border: none;
        outline: none;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        background: transparent;
    }
    
    .ppn-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }
    
    .ppn-input-hint {
        display: flex;
        align-items: center;
        gap: 6px;
        width: 100%;
    }
    
    .ppn-hint-icon {
        width: 10.667px;
        height: 10.667px;
        flex-shrink: 0;
    }
    
    .ppn-input-hint span {
        flex: 1 0 0;
        color: var(--Greyscale-500, #4A5565);
        font-family: Geist, sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.14px;
    }
    
    .ppn-submit-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 20px;
        background: #2d71f8;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-top: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        box-shadow: 0px 0px 0px 1px #1f75f6, 0px 0px 0px 2px #105ac9, 0px 5px 2px 0px rgba(16, 24, 40, 0.05);
        color: #fff;
        font-family: "Public Sans", sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .ppn-submit-btn:hover {
        background: #1f75f6;
        box-shadow: 0px 0px 0px 1px #105ac9, 0px 0px 0px 2px #0d4a9f, 0px 5px 2px 0px rgba(16, 24, 40, 0.05);
    }
    
    /* Ensure inactive tab panes are completely hidden and don't take space */
    .ppn-section .tab-pane:not(.show) {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
        overflow: hidden !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    
    .ppn-section .tab-pane.show {
        display: block !important;
        visibility: visible !important;
        height: auto !important;
    }
    
    .ppn-product-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        width: 100%;
        padding: 16px 0;
    }
    
    .pos-product-grid {
        position: relative;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        overflow-y: auto;
        overflow-x: hidden;
        flex: 1;
        min-height: 0;
    }
    .pos-product-row {
        display: flex;
        gap: 12px;
    }
    .pos-product-card {
        flex: 1;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0px 1px 1.5px 0px rgba(20, 20, 20, 0.07);
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .pos-product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0px 4px 8px 0px rgba(20, 20, 20, 0.12);
    }
    /* Ensure existing product grid items get modern styling */
    .product-grid > div {
        border: 1px solid #E5E7EB !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        box-shadow: 0px 1px 1.5px 0px rgba(20, 20, 20, 0.07) !important;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .product-grid > div:hover {
        transform: translateY(-2px);
        box-shadow: 0px 4px 8px 0px rgba(20, 20, 20, 0.12) !important;
    }
    .product-grid > div img {
        width: 100%;
        height: 158px;
        object-fit: cover;
        background: #F3F4F6;
    }
    .pos-product-image {
        height: 158px;
        width: 100%;
        object-fit: cover;
        background: #F3F4F6;
    }
    .pos-product-info {
        border-top: 1px solid #E5E7EB;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .pos-product-category {
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #2D71F8;
        letter-spacing: -0.12px;
    }
    .pos-product-name {
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 500;
        color: #030712;
        letter-spacing: -0.32px;
        line-height: 1.2;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .pos-product-id {
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #6A7282;
        letter-spacing: -0.12px;
    }

    /* Middle Column - Purchased Items */
    .pos-cart-container {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        /* height: 100%; */
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .pos-cart-header {
        border-bottom: 1px solid #E5E7EB;
        padding: 24px;
        flex-shrink: 0;
    }
    .pos-cart-title {
        font-family: 'Geist', sans-serif;
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        letter-spacing: -0.36px;
        line-height: 1.2;
    }
    .pos-cart-table-header {
        border-bottom: 1px solid #E5E7EB;
        display: flex;
        align-items: start;
        flex-shrink: 0;
    }
    .pos-cart-table-header-col {
        padding: 12px 16px;
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #99A1AF;
        letter-spacing: -0.12px;
    }
    .pos-cart-table-header-col.name {
        flex: 1;
    }
    .pos-cart-table-header-col.price,
    .pos-cart-table-header-col.qty,
    .pos-cart-table-header-col.subtotal {
        width: 120px;
        text-align: center;
    }
    .pos-cart-items {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        min-height: 0;
        position: relative;
    }
    
    /* Empty cart state */
    .pos-cart-empty {
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
    }
    .pos-cart-empty.show {
        display: flex;
    }
    .pos-cart-empty-icon {
        width: 24px;
        height: 24px;
        aspect-ratio: 1/1;
        flex-shrink: 0;
    }
    .pos-cart-empty-title {
        margin-top: 16px;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }
    .pos-cart-empty-subtitle {
        margin-top: 8px;
        color: var(--Greyscale-400, #6A7282);
        font-family: "Geist", sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.12px;
    }
    .pos-cart-item {
        display: flex;
        align-items: flex-start;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }
    .pos-cart-item-info {
        display: flex;
        padding: 16px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 4px;
        flex: 1 0 0;
        align-self: stretch;
    }
    .pos-cart-item-name {
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }
    .pos-cart-item-stock {
        align-self: stretch;
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }
    .pos-cart-item-note {
        display: flex;
        align-items: center;
        gap: 4px;
        align-self: stretch;
        color: var(--Primary-500---Base, #2D71F8);
        font-family: Geist, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
        cursor: pointer;
        user-select: none;
        -webkit-user-select: none;
        -webkit-touch-callout: none;
    }
    .pos-cart-item-note svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    .pos-cart-item-note-display {
        align-self: stretch;
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, sans-serif;
        font-size: 11px;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.11px;
        margin-top: 2px;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .pos-cart-item-price {
        display: flex;
        padding: 12px 16px;
        align-items: center;
        gap: 10px;
        min-width: 100px;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        text-align: right;
        font-family: "Public Sans", sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        justify-content: flex-end;
    }
    .pos-cart-item-qty {
        display: flex;
        padding: 12px 16px;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        gap: 4px;
        min-width: 140px;
        align-self: stretch;
    }
    .pos-qty-controls {
        display: flex;
        align-items: flex-start;
    }
    .pos-qty-btn {
        display: flex;
        height: 32px;
        padding: 0 8px;
        justify-content: center;
        align-items: center;
        gap: 4px;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(20, 20, 20, 0.07);
        cursor: pointer;
    }
    .pos-qty-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    .pos-qty-value {
        display: flex;
        width: 32px;
        flex-direction: column;
        justify-content: center;
        align-self: stretch;
        color: #1C1B1F;
        text-align: center;
        font-family: Geist, sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
    }
    .pos-cart-item-remove {
        color: var(--Alert-Error-100, #D54033);
        font-family: Geist, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
        cursor: pointer;
    }
    .pos-cart-item-price-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
    }
    .pos-cart-item-markup {
        color: var(--Primary-500---Base, #2D71F8);
        font-family: Geist, sans-serif;
        font-size: 11px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.11px;
        cursor: pointer;
    }
    .pos-cart-item-markup:hover {
        text-decoration: underline;
    }
    .pos-cart-item-markup.has-markup {
        color: var(--Success-500, #22C55E);
    }
    .pos-cart-item-subtotal {
        display: flex;
        padding: 12px 16px;
        align-items: center;
        gap: 10px;
        min-width: 100px;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        text-align: right;
        font-family: "Public Sans", sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        justify-content: flex-end;
    }
    .pos-cart-summary {
        border-top: 1px solid #E5E7EB;
        padding: 8px;
        display: flex;
        gap: 8px;
        flex-shrink: 0;
    }
    .pos-summary-box {
        flex: 1;
        background: #F5F5F5;
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .pos-summary-label {
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #99A1AF;
        letter-spacing: -0.12px;
    }
    .pos-summary-value {
        font-family: 'Public Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #030712;
        letter-spacing: -0.14px;
    }
    .pos-add-coupon-btn {
        flex: 1;
        background: #030712;
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        cursor: pointer;
    }
    .pos-add-coupon-btn i {
        font-size: 16px;
        color: #FFFFFF;
    }
    .pos-add-coupon-btn span {
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #FFFFFF;
        letter-spacing: -0.12px;
        text-align: center;
    }

    /* Right Column - Order Details */
    .pos-order-container {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .pos-order-header {
        border-bottom: 1px solid #E5E7EB;
        padding: 24px;
        flex-shrink: 0;
    }
    .pos-order-title {
        font-family: 'Geist', sans-serif;
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        letter-spacing: -0.36px;
        line-height: 1.2;
    }
    .pos-order-form {
        padding: 12px 24px 24px 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        overflow-y: auto;
        overflow-x: hidden;
        flex: 1;
        min-height: 0;
    }
    .pos-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin: 5px 0px 5px 0px;
    }
    .pos-form-label {
        font-family: 'Public Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #030712;
        letter-spacing: -0.14px;
    }
    .pos-form-input-wrapper {
        display: flex;
        gap: 8px;
        align-items: flex-end;
    }
    .pos-form-input {
        flex: 1;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        height: 48px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03);
    }
    .pos-form-input i {
        font-size: 16.667px;
        color: #6A7282;
    }
    .pos-form-input input {
        flex: 1;
        border: none;
        outline: none;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 400;
        color: #6A7282;
        letter-spacing: -0.16px;
    }
    .pos-form-input input::placeholder {
        color: #6A7282;
    }
    .pos-form-add-btn {
        display: flex;
        width: 48px;
        height: 48px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        cursor: pointer;
        flex-shrink: 0;
    }
    .pos-payment-methods {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
    }
    .pos-payment-row {
        display: contents;
    }
    .pos-payment-card {
        flex: 0 0 auto;
        display: flex;
        flex-direction: column;
        gap: 6px;
        align-items: center;
    }
    .pos-payment-card-btn {
        aspect-ratio: 130/80;
        width: 130px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
        z-index: 1;
        pointer-events: auto !important;
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }
    
    /* Default state for all payment buttons */
    .pos-payment-card-btn.cash,
    .pos-payment-card-btn.inactive {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
    }
    
    /* Hover effects for all payment methods */
    .pos-payment-card-btn.cash:hover,
    .pos-payment-card-btn[data-payment="card"]:hover,
    .pos-payment-card-btn[data-payment="credit"]:hover,
    .pos-payment-card-btn[data-payment="wallet"]:hover {
        background: #DBE8FE;
        border: 1px solid #92C0FE;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
    }
    
    /* Active state - same as default */
    .pos-payment-card-btn.cash.active,
    .pos-payment-card-btn.active {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
    }
    
    /* Active state hover */
    .pos-payment-card-btn.cash.active:hover,
    .pos-payment-card-btn.active:hover {
        background: #DBE8FE;
        border: 1px solid #92C0FE;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
    }
    
    /* Icon and SVG styling - centered */
    .pos-payment-card-btn i,
    .pos-payment-card-btn svg {
        font-size: 40px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 0;
    }
    
    /* Default icon color */
    .pos-payment-card-btn i,
    .pos-payment-card-btn svg {
        color: #030712;
    }
    
    /* Hover icon color for all payment methods */
    .pos-payment-card-btn.cash:hover i,
    .pos-payment-card-btn.cash:hover svg,
    .pos-payment-card-btn[data-payment="card"]:hover i,
    .pos-payment-card-btn[data-payment="card"]:hover svg,
    .pos-payment-card-btn[data-payment="credit"]:hover i,
    .pos-payment-card-btn[data-payment="credit"]:hover svg,
    .pos-payment-card-btn[data-payment="wallet"]:hover i,
    .pos-payment-card-btn[data-payment="wallet"]:hover svg {
        color: #2D71F8;
    }
    
    /* Label styling */
    .pos-payment-card-label {
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: -0.14px;
        line-height: 1.5;
    }
    
    /* Default label color */
    .pos-payment-card-btn + .pos-payment-card-label {
        color: #030712;
    }
    
    /* Hover label color for all payment methods */
    .pos-payment-card-btn.cash:hover + .pos-payment-card-label,
    .pos-payment-card-btn[data-payment="card"]:hover + .pos-payment-card-label,
    .pos-payment-card-btn[data-payment="credit"]:hover + .pos-payment-card-label,
    .pos-payment-card-btn[data-payment="wallet"]:hover + .pos-payment-card-label {
        color: #2D71F8;
    }
    .pos-grand-total {
        /* border-top: 1px solid #E5E7EB; */
        padding: 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .pos-grand-total-label {
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 500;
        color: #6A7282;
        letter-spacing: -0.16px;
    }
    .pos-grand-total-value {
        font-family: 'Geist', sans-serif;
        font-size: 36px;
        font-weight: 600;
        color: #2D71F8;
        letter-spacing: -0.72px;
        line-height: 1.2;
    }
    .pos-process-payment-btn {
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        padding: 24px;
        flex-shrink: 0;
    }
    .pos-process-payment-btn button {
        width: 100%;
        background: #2D71F8;
        border: none;
        border-radius: 12px;
        height: 48px;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 500;
        color: #FFFFFF;
        letter-spacing: -0.16px;
        box-shadow: 0px 0px 0px 1px #1F75F6, 0px 0px 0px 2px #105AC9, 0px 5px 2px 0px rgba(16, 24, 40, 0.05);
        cursor: pointer;
        transition: all 0.2s;
    }
    .pos-process-payment-btn button:hover {
        background: #1F75F6;
        transform: translateY(-1px);
    }

    /* Action Buttons Section */
    .pos-action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 16px;
        flex-shrink: 0;
    }
    .pos-action-card {
        aspect-ratio: 157/157;
        flex: 1;
        min-width: 120px;
        background: #DBE8FE;
        border: 1px solid #92C0FE;
        border-radius: 12px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
        cursor: pointer;
        transition: all 0.2s;
    }
    .pos-action-card:hover {
        transform: translateY(-2px);
        box-shadow: 0px 4px 8px 0px rgba(45, 113, 248, 0.15);
    }
    .pos-action-card i {
        font-size: 20px;
        color: #2D71F8;
    }
    .pos-action-card-title {
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 500;
        color: #2D71F8;
        letter-spacing: -0.16px;
        text-align: center;
    }
    .pos-action-card-subtitle {
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: #1D348B;
        letter-spacing: -0.12px;
        text-align: center;
    }
    .pos-action-buttons-row {
        display: flex;
        gap: 12px;
        margin-top: 12px;
        flex-shrink: 1;
        min-height: 0;
    }
    .pos-hold-btn {
        flex: 1;
        background: #F4DFB2;
        border: 1px solid #E99F00;
        border-radius: 12px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0px 0.5px 1px 0px rgba(0, 0, 0, 0.05);
        cursor: pointer;
    }
    .pos-hold-btn i {
        font-size: 16.667px;
        color: #CA8A04;
    }
    .pos-hold-btn span {
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 500;
        color: #CA8A04;
        letter-spacing: -0.16px;
    }
    .pos-cancel-btn {
        flex: 1;
        background: #FCD0CC;
        border: 1px solid #D54033;
        border-radius: 12px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0px 0.5px 1px 0px rgba(0, 0, 0, 0.05);
        cursor: pointer;
    }
    .pos-cancel-btn i {
        font-size: 16.667px;
        color: #B22E23;
    }
    .pos-cancel-btn span {
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 500;
        color: #B22E23;
        letter-spacing: -0.16px;
    }
    
    /* Toggle button for action buttons */
    .pos-action-toggle-btn {
        display: none;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #2D71F8;
        border: 2px solid #1F75F6;
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        align-items: center;
        justify-content: center;
        margin: 8px auto 8px;
        transition: all 0.2s;
        flex-shrink: 0;
    }
    .pos-action-toggle-btn:hover {
        background: #1F75F6;
        transform: translateY(-1px);
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
    }
    .pos-action-toggle-btn svg {
        width: 20px;
        height: 20px;
        transition: transform 0.3s;
    }
    .pos-action-toggle-btn.expanded svg {
        transform: rotate(180deg);
    }
    
    /* Hide action buttons when height < 750px */
    @media (max-height: 750px) {
        .pos-action-buttons {
            display: none !important;
        }
        .pos-action-buttons.show {
            display: flex !important;
        }
        .pos-action-toggle-btn {
            display: flex !important;
        }
    }
    
    /* Ensure toggle button is hidden on larger screens */
    @media (min-height: 751px) {
        .pos-action-toggle-btn {
            display: none !important;
        }
        .pos-action-buttons {
            display: flex !important;
        }
    }
    
    /* Responsive sizing for action buttons based on viewport height */
    @media (max-height: 900px) {
        .pos-action-buttons {
            gap: 8px;
            margin-top: 12px;
            max-height: 200px;
            overflow-y: auto;
        }
        .pos-action-card {
            aspect-ratio: 157/140;
            min-width: 100px;
            padding: 16px 12px;
            gap: 6px;
        }
        .pos-action-card svg {
            width: 18px !important;
            height: 18px !important;
        }
        .pos-action-card-title {
            font-size: 14px;
        }
        .pos-action-card-subtitle {
            font-size: 11px;
        }
        .pos-action-buttons-row {
            gap: 8px;
            margin-top: 8px;
        }
        .pos-hold-btn,
        .pos-cancel-btn {
            height: 42px;
            gap: 6px;
        }
        .pos-hold-btn svg,
        .pos-cancel-btn svg {
            width: 18px !important;
            height: 18px !important;
        }
        .pos-hold-btn span,
        .pos-cancel-btn span {
            font-size: 14px;
        }
    }
    
    @media (max-height: 800px) {
        .pos-action-buttons {
            gap: 6px;
            margin-top: 10px;
        }
        .pos-action-card {
            aspect-ratio: 157/130;
            min-width: 90px;
            padding: 12px 10px;
            gap: 4px;
        }
        .pos-action-card svg {
            width: 16px !important;
            height: 16px !important;
        }
        .pos-action-card-title {
            font-size: 12px;
        }
        .pos-action-card-subtitle {
            font-size: 10px;
        }
        .pos-action-buttons-row {
            gap: 6px;
            margin-top: 6px;
        }
        .pos-hold-btn,
        .pos-cancel-btn {
            height: 38px;
            gap: 5px;
        }
        .pos-hold-btn svg,
        .pos-cancel-btn svg {
            width: 16px !important;
            height: 16px !important;
        }
        .pos-hold-btn span,
        .pos-cancel-btn span {
            font-size: 13px;
        }
    }
    
    @media (max-height: 700px) {
        .pos-action-buttons {
            gap: 4px;
            margin-top: 8px;
            max-height: 160px;
            overflow-y: auto;
        }
        .pos-action-card {
            aspect-ratio: 157/120;
            min-width: 80px;
            padding: 10px 8px;
            gap: 3px;
        }
        .pos-action-card svg {
            width: 14px !important;
            height: 14px !important;
        }
        .pos-action-card-title {
            font-size: 11px;
        }
        .pos-action-card-subtitle {
            font-size: 9px;
        }
        .pos-action-buttons-row {
            gap: 4px;
            margin-top: 4px;
        }
        .pos-hold-btn,
        .pos-cancel-btn {
            height: 34px;
            gap: 4px;
        }
        .pos-hold-btn svg,
        .pos-cancel-btn svg {
            width: 14px !important;
            height: 14px !important;
        }
        .pos-hold-btn span,
        .pos-cancel-btn span {
            font-size: 12px;
        }
    }
    
    /* Responsive sizing for pos-order-container based on viewport height */
    @media (max-height: 900px) {
        .pos-order-header {
            padding: 18px 20px;
        }
        .pos-order-title {
            font-size: 16px;
        }
        .pos-order-form {
            padding: 10px 20px 18px 20px;
            gap: 12px;
        }
        .pos-form-group {
            gap: 5px;
        }
        .pos-form-label {
            font-size: 13px;
        }
        .pos-form-input {
            height: 42px;
            padding: 6px 10px;
            gap: 10px;
        }
        .pos-form-input input {
            font-size: 14px;
        }
        .pos-form-input svg {
            width: 18px !important;
            height: 18px !important;
        }
        .pos-form-add-btn {
            width: 42px;
            height: 42px;
        }
        .pos-form-add-btn svg {
            width: 18px !important;
            height: 18px !important;
        }
        .pos-payment-methods {
            gap: 10px;
        }
        .pos-payment-row {
            gap: 10px;
        }
        .pos-payment-card-btn {
            aspect-ratio: 130/75;
            width: 120px;
        }
        .pos-payment-card-btn svg,
        .pos-payment-card-btn i {
            font-size: 36px;
            width: 36px;
            height: 36px;
        }
        .pos-payment-card-label {
            font-size: 13px;
        }
        .pos-grand-total {
            padding: 18px 20px;
            gap: 6px;
        }
        .pos-grand-total-label {
            font-size: 14px;
        }
        .pos-grand-total-value {
            font-size: 32px;
        }
        .pos-process-payment-btn {
            padding: 18px 20px;
        }
        .pos-process-payment-btn button {
            height: 42px;
            font-size: 14px;
        }
    }
    
    @media (max-height: 800px) {
        .pos-order-header {
            padding: 14px 16px;
        }
        .pos-order-title {
            font-size: 15px;
        }
        .pos-order-form {
            padding: 8px 16px 14px 16px;
            gap: 10px;
        }
        .pos-form-group {
            gap: 4px;
        }
        .pos-form-label {
            font-size: 12px;
        }
        .pos-form-input {
            height: 38px;
            padding: 5px 8px;
            gap: 8px;
        }
        .pos-form-input input {
            font-size: 13px;
        }
        .pos-form-input svg {
            width: 16px !important;
            height: 16px !important;
        }
        .pos-form-add-btn {
            width: 38px;
            height: 38px;
        }
        .pos-form-add-btn svg {
            width: 16px !important;
            height: 16px !important;
        }
        .pos-payment-methods {
            gap: 8px;
        }
        .pos-payment-row {
            gap: 8px;
        }
        .pos-payment-card-btn {
            aspect-ratio: 130/70;
            width: 110px;
        }
        .pos-payment-card-btn svg,
        .pos-payment-card-btn i {
            font-size: 32px;
            width: 32px;
            height: 32px;
        }
        .pos-payment-card-label {
            font-size: 12px;
        }
        .pos-grand-total {
            padding: 14px 16px;
            gap: 5px;
        }
        .pos-grand-total-label {
            font-size: 13px;
        }
        .pos-grand-total-value {
            font-size: 28px;
        }
        .pos-process-payment-btn {
            padding: 14px 16px;
        }
        .pos-process-payment-btn button {
            height: 38px;
            font-size: 13px;
        }
    }
    
    @media (max-height: 700px) {
        .pos-order-header {
            padding: 10px 12px;
        }
        .pos-order-title {
            font-size: 14px;
        }
        .pos-order-form {
            padding: 6px 12px 10px 12px;
            gap: 8px;
        }
        .pos-form-group {
            gap: 3px;
        }
        .pos-form-label {
            font-size: 11px;
        }
        .pos-form-input {
            height: 34px;
            padding: 4px 6px;
            gap: 6px;
        }
        .pos-form-input input {
            font-size: 12px;
        }
        .pos-form-input svg {
            width: 14px !important;
            height: 14px !important;
        }
        .pos-form-add-btn {
            width: 34px;
            height: 34px;
        }
        .pos-form-add-btn svg {
            width: 14px !important;
            height: 14px !important;
        }
        .pos-payment-methods {
            gap: 6px;
        }
        .pos-payment-row {
            gap: 6px;
        }
        .pos-payment-card-btn {
            aspect-ratio: 130/65;
            width: 100px;
        }
        .pos-payment-card-btn svg,
        .pos-payment-card-btn i {
            font-size: 28px;
            width: 28px;
            height: 28px;
        }
        .pos-payment-card-label {
            font-size: 11px;
        }
        .pos-grand-total {
            padding: 10px 12px;
            gap: 4px;
        }
        .pos-grand-total-label {
            font-size: 12px;
        }
        .pos-grand-total-value {
            font-size: 24px;
        }
        .pos-process-payment-btn {
            padding: 10px 12px;
        }
        .pos-process-payment-btn button {
            height: 34px;
            font-size: 12px;
        }
    }
    
    /* Customer Modal Modern UI - Matching Category Modal */
    #addCustomer .modal-dialog {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: calc(100% - 1rem);
        margin: 0.5rem auto;
    }
    
    #addCustomer .modal-content {
        display: flex;
        width: 656px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #addCustomer .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #addCustomer .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #addCustomer .close {
        width: 20px;
        height: 20px;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        opacity: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #addCustomer .close:hover {
        opacity: 0.7;
    }

    #addCustomer .close svg {
        width: 20px;
        height: 20px;
    }

    #addCustomer .modal-body {
        padding: 24px;
        width: 100%;
    }

    #addCustomer .edit-modal-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        margin-bottom: 24px;
        width: 100%;
    }

    #addCustomer .edit-modal-form-row:last-of-type {
        margin-bottom: 0;
    }

    #addCustomer .edit-modal-form-row .form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        flex: 1 0 0;
        margin-bottom: 0;
    }

    #addCustomer .category-modal-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    #addCustomer .category-modal-input {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        width: 100%;
    }

    #addCustomer .category-modal-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #addCustomer .category-modal-select {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #addCustomer .category-submit-btn-container {
        display: flex;
        padding: 24px 0 0 0;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
    }

    #addCustomer .category-submit-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        border-radius: 12px;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    #addCustomer .category-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #addCustomer .category-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #addCustomer .category-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }
    
    /* Autocomplete styling - Clean white design matching modal */
    .ui-autocomplete {
        background: #FFFFFF !important;
        background-color: #FFFFFF !important;
        border: 1px solid #E5E7EB !important;
        border-radius: 12px !important;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20) !important;
        max-height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
        z-index: 99999 !important;
        padding: 8px !important;
        margin-top: 4px;
        width: auto !important;
        min-width: 200px;
        max-width: 400px;
    }
    
    /* Ensure autocomplete is positioned correctly */
    .ui-autocomplete.ui-widget-content {
        position: absolute;
        background: #FFFFFF !important;
        background-color: #FFFFFF !important;
        color: #030712 !important;
    }
    
    /* Override jQuery UI default dark styles */
    .ui-autocomplete.ui-widget,
    .ui-autocomplete.ui-widget-content,
    .ui-autocomplete.ui-widget-header {
        background: #FFFFFF !important;
        background-color: #FFFFFF !important;
        color: #030712 !important;
        border-color: #E5E7EB !important;
    }
    
    .ui-autocomplete .ui-menu-item {
        padding: 0;
        margin: 0;
        background: transparent !important;
    }
    
    .ui-autocomplete .ui-menu-item-wrapper {
        padding: 12px 16px !important;
        font-family: 'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        font-size: 14px !important;
        font-weight: 400 !important;
        color: #030712 !important;
        background: #FFFFFF !important;
        background-color: #FFFFFF !important;
        border-bottom: 1px solid #E5E7EB !important;
        cursor: pointer;
        border-radius: 8px;
        margin-bottom: 4px;
        transition: background 0.2s ease;
    }
    
    .ui-autocomplete .ui-menu-item:last-child .ui-menu-item-wrapper {
        border-bottom: none !important;
        margin-bottom: 0;
    }
    
    .ui-autocomplete .ui-menu-item-wrapper:hover,
    .ui-autocomplete .ui-menu-item-wrapper.ui-state-active,
    .ui-autocomplete .ui-menu-item-wrapper.ui-state-hover {
        background: #F3F4F6 !important;
        background-color: #F3F4F6 !important;
        color: #030712 !important;
        border-color: transparent !important;
    }
    
    .ui-autocomplete .ui-menu-item-wrapper.ui-state-focus {
        background: #F3F4F6 !important;
        background-color: #F3F4F6 !important;
        color: #030712 !important;
        border-color: transparent !important;
    }
    
    /* Override any dark theme styles */
    .ui-autocomplete * {
        color: #030712 !important;
    }
    
    .ui-autocomplete .ui-menu-item-wrapper * {
        color: #030712 !important;
    }
    
    /* Hide browser autocomplete dropdown - Safari specific */
    input#customer-name-input::-webkit-contacts-auto-fill-button,
    input#customer-name-input::-webkit-credentials-auto-fill-button {
        visibility: hidden !important;
        display: none !important;
        pointer-events: none !important;
        height: 0 !important;
        width: 0 !important;
        margin: 0 !important;
        opacity: 0 !important;
    }
    
    /* Prevent Safari autocomplete dropdown from appearing */
    input#customer-name-input::-webkit-autofill-preview {
        display: none !important;
        visibility: hidden !important;
    }
    
    /* Hide Safari's autocomplete suggestions */
    input#customer-name-input::-webkit-list-button {
        display: none !important;
    }
    
    /* Prevent browser autocomplete styling */
    input#customer-name-input:-webkit-autofill,
    input#customer-name-input:-webkit-autofill:hover,
    input#customer-name-input:-webkit-autofill:focus,
    input#customer-name-input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 30px white inset !important;
        box-shadow: 0 0 0 30px white inset !important;
        -webkit-text-fill-color: #030712 !important;
        background-color: #FFFFFF !important;
    }
    
    /* Additional Safari autocomplete prevention */
    input#customer-name-input[autocomplete="off"],
    input#customer-name-input[autocomplete="new-password"] {
        -webkit-appearance: none !important;
    }
</style>
@endpush
@section('content')

<style>
/* Critical loader styles - must load immediately */
#pos-page-loader {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    background: #F3F4F6 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    z-index: 999999 !important;
    margin: 0 !important;
    padding: 0 !important;
}
#pos-page-loader .pos-page-loader-spinner {
    width: 50px !important;
    height: 50px !important;
    border: 4px solid #E5E7EB !important;
    border-top-color: #2D71F8 !important;
    border-radius: 50% !important;
    animation: pos-loader-spin 0.8s linear infinite !important;
    box-sizing: border-box !important;
}
@keyframes pos-loader-spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
body, html {
    background: #F3F4F6 !important;
    margin: 0 !important;
    padding: 0 !important;
}
</style>

<!-- Page Loader -->
<div id="pos-page-loader" style="position: fixed !important; top: 0 !important; left: 0 !important; width: 100% !important; height: 100% !important; background: #F3F4F6 !important; display: flex !important; align-items: center !important; justify-content: center !important; z-index: 999999 !important; margin: 0 !important; padding: 0 !important;">
    <div style="width: 50px !important; height: 50px !important; border: 4px solid #E5E7EB !important; border-top-color: #2D71F8 !important; border-radius: 50% !important; animation: pos-loader-spin 0.8s linear infinite !important; box-sizing: border-box !important;"></div>
</div>

<script>
// Set background immediately to prevent white flash
(function() {
    if (document.body) {
        document.body.style.backgroundColor = '#F3F4F6';
    }
    if (document.documentElement) {
        document.documentElement.style.backgroundColor = '#F3F4F6';
    }
    
    // Hide layout immediately
    function hideLayout() {
        var layout = document.getElementById('pos-layout');
        if (layout) {
            layout.style.display = 'none';
        }
    }
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', hideLayout);
    } else {
        hideLayout();
    }
})();
</script>

<x-success-message key="message" />
<x-error-message key="phone_number" />
<x-error-message key="not_permitted" />
<x-error-message key="error" />

<section id="pos-layout" class="forms pos-section hidden-print" style="width: 100%; height: 100dvh; display: none !important; flex-direction: column; overflow: hidden;">
    
    <!-- ========================================
         MOBILE POS COMPONENTS
         ======================================== -->
    
    <!-- Mobile Header -->
    <div class="mobile-pos-header">
        <div class="mobile-pos-header-left">
            <button class="mobile-hamburger-btn" id="mobile-menu-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M3.33337 5H16.6667" stroke="#030712" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M3.33337 10H16.6667" stroke="#030712" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M3.33337 15H16.6667" stroke="#030712" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </button>
            @if(isset($general_setting) && $general_setting->site_logo)
                <img src="{{url('logo', $general_setting->site_logo)}}" alt="Logo" class="mobile-pos-logo" style="height: 28px;">
            @else
                <span style="font-family: 'Geist', sans-serif; font-size: 18px; font-weight: 600; color: #030712;">Tillmate</span>
            @endif
        </div>
        <div class="mobile-pos-header-right">
            <button class="mobile-header-btn" id="mobile-fullscreen-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M14.1667 2.5H17.5001V5.83333" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12.5 7.5L17.5 2.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5.83333 17.4998H2.5V14.1665" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7.5 12.5L2.5 17.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <button class="mobile-header-btn" id="mobile-notifications-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M11.3334 16.6667H8.66675" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.1667 8.35984V8.33317V8.33317C14.1667 6.03234 12.3009 4.1665 10.0001 4.1665V4.1665C7.69925 4.1665 5.83341 6.03234 5.83341 8.33317V8.33317V8.35984V10.4198C5.83341 10.6898 5.68091 10.9357 5.44008 11.0565L5.02091 11.2657C4.49758 11.5282 4.16675 12.0632 4.16675 12.6482V12.6482C4.16675 13.5015 4.85841 14.1932 5.71175 14.1932H14.2884C15.1417 14.1932 15.8334 13.5015 15.8334 12.6482V12.6482C15.8334 12.0632 15.5026 11.5282 14.9792 11.2665L14.5601 11.0573C14.3192 10.9357 14.1667 10.6898 14.1667 10.4198V8.35984Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Bottom Cart Bar -->
    <div class="mobile-cart-bar">
        <div class="mobile-cart-bar-top" id="mobile-cart-bar-top">
            <div class="mobile-cart-info">
                <div class="mobile-cart-label">GRAND TOTAL</div>
                <div class="mobile-cart-total" id="mobile-grand-total">$0.00</div>
            </div>
            <div class="mobile-cart-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M5 12L12 5L19 12" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="mobile-cart-badge" id="mobile-cart-count" style="display: none;">0</div>
            </div>
        </div>
        <div class="mobile-cart-actions">
            <button class="mobile-action-btn cancel" id="mobile-cancel-btn" title="Cancel">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6 6L18 18" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <button class="mobile-action-btn hold" id="mobile-hold-btn" title="Hold">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M6 4H10V20H6V4Z" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14 4H18V20H14V4Z" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <button class="mobile-checkout-btn" id="mobile-checkout-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M5 12H19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 5L19 12L12 19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Mobile Cart Drawer Backdrop -->
    <div class="mobile-drawer-backdrop" id="mobile-cart-backdrop"></div>
    
    <!-- Mobile Cart Drawer -->
    <div class="mobile-cart-drawer" id="mobile-cart-drawer">
        <div class="mobile-drawer-handle"></div>
        <div class="mobile-drawer-header">
            <div class="mobile-drawer-title">{{ trans('file.Purchased Items') }} <span id="mobile-cart-item-count">(0)</span></div>
            <button class="mobile-drawer-close" id="mobile-cart-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-drawer-content" id="mobile-cart-items">
            <!-- Cart items will be rendered here by JavaScript -->
            <div class="mobile-cart-empty" id="mobile-cart-empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="m1 1 4 4m0 0 3 13h13l3-11H7"/>
                </svg>
                <div class="mobile-cart-empty-title">Your cart is empty</div>
                <div class="mobile-cart-empty-subtitle">Add items to get started</div>
            </div>
        </div>
        <div class="mobile-drawer-footer">
            <div class="mobile-drawer-summary">
                <div class="mobile-summary-row">
                    <span class="mobile-summary-label">Subtotal</span>
                    <span class="mobile-summary-value" id="mobile-subtotal">$0.00</span>
                </div>
                <div class="mobile-summary-row">
                    <span class="mobile-summary-label">Discount</span>
                    <span class="mobile-summary-value" id="mobile-discount">-$0.00</span>
                </div>
                <div class="mobile-summary-row">
                    <span class="mobile-summary-label">Tax</span>
                    <span class="mobile-summary-value" id="mobile-tax">$0.00</span>
                </div>
                <div class="mobile-summary-row total">
                    <span class="mobile-summary-label">Total</span>
                    <span class="mobile-summary-value" id="mobile-total">$0.00</span>
                </div>
            </div>
            <button class="mobile-proceed-btn" id="mobile-proceed-checkout">Proceed to Checkout</button>
        </div>
    </div>
    
    <!-- Mobile Checkout Drawer Backdrop -->
    <div class="mobile-drawer-backdrop" id="mobile-checkout-backdrop"></div>
    
    <!-- Mobile Checkout Drawer -->
    <div class="mobile-checkout-drawer" id="mobile-checkout-drawer">
        <div class="mobile-drawer-handle"></div>
        <div class="mobile-drawer-header">
            <div class="mobile-drawer-title">Checkout</div>
            <button class="mobile-drawer-close" id="mobile-checkout-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-drawer-content">
            <!-- Customer Section -->
            <div class="mobile-checkout-section">
                <div class="mobile-checkout-section-title">{{ trans('file.Customer Name') }}</div>
                <input type="text" class="mobile-checkout-input" id="mobile-customer-input" placeholder="Enter customer name" autocomplete="off">
            </div>
            
            <!-- Reference Section -->
            <div class="mobile-checkout-section">
                <div class="mobile-checkout-section-title">{{ trans('file.Sales Reference Number') }}</div>
                <input type="text" class="mobile-checkout-input" id="mobile-reference-input" placeholder="Enter reference number">
            </div>
            
            <!-- Payment Method Section -->
            <div class="mobile-checkout-section">
                <div class="mobile-checkout-section-title">{{ trans('file.Payment Method') }}</div>
                <div class="mobile-payment-methods">
                    @if(in_array("cash", $options))
                    <button class="mobile-payment-method-btn {{ in_array("cash", $options) ? 'active' : '' }}" data-payment="cash" id="mobile-pay-cash">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                            <path d="M23.3333 21.3335H25.3333C27.1742 21.3335 28.6666 19.8411 28.6666 18.0002V8.66683C28.6666 6.82588 27.1742 5.3335 25.3333 5.3335H10.6666C8.82571 5.3335 7.33329 6.82588 7.33329 8.66683V10.6668" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="3.33329" y="10.6665" width="20" height="16" rx="2.3" stroke="#030712" stroke-width="2"/>
                            <circle cx="13.3333" cy="18.6665" r="2" stroke="#030712" stroke-width="2"/>
                        </svg>
                        <span class="mobile-payment-method-label">Cash</span>
                    </button>
                    @endif
                    @if(in_array("card", $options))
                    <button class="mobile-payment-method-btn {{ !in_array("cash", $options) && in_array("card", $options) ? 'active' : '' }}" data-payment="card" id="mobile-pay-card">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                            <path d="M4 10.6667L28 10.6667" stroke="#030712" stroke-width="2" stroke-linecap="round"/>
                            <path d="M17.3334 24.0002H8.00004C5.79088 24.0002 4 22.2094 4 20.0002V9.3335C4 7.12436 5.79088 5.3335 8.00004 5.3335H24C26.2091 5.3335 28 7.12436 28 9.3335V16.0002" stroke="#030712" stroke-width="2" stroke-linecap="round"/>
                            <path d="M25.3334 21.3335C25.3334 22.806 24.1393 24.0002 22.6667 24.0002" stroke="#030712" stroke-width="2" stroke-linecap="round"/>
                            <path d="M29.3334 21.3335C29.3334 25.0154 26.3486 28.0002 22.6667 28.0002" stroke="#030712" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span class="mobile-payment-method-label">Card/QR</span>
                    </button>
                    @endif
                    @if(in_array("credit_sale", $options))
                    <button class="mobile-payment-method-btn {{ !in_array("cash", $options) && !in_array("card", $options) && in_array("credit_sale", $options) ? 'active' : '' }}" data-payment="credit" id="mobile-pay-credit">
                        <i class="dripicons-clock" style="font-size: 24px;"></i>
                        <span class="mobile-payment-method-label">Credit Sale</span>
                    </button>
                    @endif
                    @if(in_array("wallet", $options))
                    <button class="mobile-payment-method-btn {{ !in_array("cash", $options) && !in_array("card", $options) && !in_array("credit_sale", $options) && in_array("wallet", $options) ? 'active' : '' }}" data-payment="wallet" id="mobile-pay-wallet">
                        <i class="dripicons-wallet" style="font-size: 24px;"></i>
                        <span class="mobile-payment-method-label">Wallet</span>
                    </button>
                    @endif
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="mobile-checkout-section">
                <div class="mobile-checkout-section-title">Order Summary</div>
                <div class="mobile-drawer-summary" style="margin-bottom: 0;">
                    <div class="mobile-summary-row">
                        <span class="mobile-summary-label">Subtotal</span>
                        <span class="mobile-summary-value" id="mobile-checkout-subtotal">$0.00</span>
                    </div>
                    <div class="mobile-summary-row">
                        <span class="mobile-summary-label">Discount</span>
                        <span class="mobile-summary-value" id="mobile-checkout-discount">-$0.00</span>
                    </div>
                    <div class="mobile-summary-row">
                        <span class="mobile-summary-label">Tax</span>
                        <span class="mobile-summary-value" id="mobile-checkout-tax">$0.00</span>
                    </div>
                    <div class="mobile-summary-row total">
                        <span class="mobile-summary-label">{{ trans('file.grand total') }}</span>
                        <span class="mobile-summary-value" id="mobile-checkout-total">$0.00</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="mobile-drawer-footer">
            <button class="mobile-proceed-btn" id="mobile-process-payment">{{ trans('file.Process Payment') }}</button>
        </div>
    </div>

    <!-- Mobile Card/QR Drawer Backdrop -->
    <div class="mobile-drawer-backdrop" id="mobile-card-qr-backdrop"></div>
    
    <!-- Mobile Card/QR Selection Drawer -->
    <div class="mobile-card-qr-drawer" id="mobile-card-qr-drawer">
        <div class="mobile-drawer-handle"></div>
        <div class="mobile-drawer-header">
            <div class="mobile-drawer-title">Select Payment Type</div>
            <button class="mobile-drawer-close" id="mobile-card-qr-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-drawer-content">
            <div class="mobile-payment-option-grid">
                <!-- QR Option -->
                <button type="button" class="mobile-payment-method-btn" id="mobile-choose-qr">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 40 40" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10 9.99805H16.6667V16.6647H10V9.99805Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10 23.334H16.6667V30.0007H10V23.334Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M30 16.668H23.3333V10.0013H30V16.668Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M35.8336 13.296V7.49935C35.8336 5.65768 34.3419 4.16602 32.5003 4.16602H26.7036" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13.2967 4.16602L7.50008 4.16602C5.65841 4.16602 4.16675 5.65768 4.16675 7.49935L4.16675 13.296" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M4.16675 26.7051V32.5017C4.16675 34.3434 5.65841 35.8351 7.50008 35.8351H13.2967" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M26.7036 35.8351H32.5003C34.3419 35.8351 35.8336 34.3434 35.8336 32.5017V26.7051" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="mobile-payment-method-label">QR</span>
                </button>
                
                <!-- Card Option -->
                <button type="button" class="mobile-payment-method-btn" id="mobile-choose-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 41 41" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.8589 18.3418H23.1582C24.9999 18.3418 26.4929 19.8348 26.4929 21.6765V33.348C26.4929 35.1898 24.9999 36.6828 23.1582 36.6828H16.8589C15.0172 36.6828 13.5242 35.1898 13.5242 33.348V21.6765C13.5242 19.8348 15.0172 18.3418 16.8589 18.3418Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M18.7576 32.9294H21.2586" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13.5238 22.5103H11.6714C9.82968 22.5103 8.33667 21.0173 8.33667 19.1756L8.33667 5.83668C8.33667 3.99496 9.82968 2.50195 11.6714 2.50195L28.345 2.50195C30.1867 2.50195 31.6797 3.99496 31.6797 5.83668V19.1756C31.6797 21.0173 30.1867 22.5103 28.345 22.5103H26.4926" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="mobile-payment-method-label">Tap-to-Pay</span>
                </button>
            </div>
            
            <div class="mobile-drawer-summary" style="padding: 24px; border-top: 1px solid #E5E7EB; margin-bottom: 0;">
                <div class="mobile-summary-row total">
                    <span class="mobile-summary-label">Grand Total</span>
                    <span class="mobile-summary-value" id="mobile-card-qr-total">$0.00</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile QR Payment Drawer Backdrop -->
    <div class="mobile-drawer-backdrop" id="mobile-qr-payment-backdrop"></div>
    
    <!-- Mobile QR Payment Drawer -->
    <div class="mobile-qr-payment-drawer" id="mobile-qr-payment-drawer">
        <div class="mobile-drawer-handle"></div>
        <div class="mobile-drawer-header">
            <div class="mobile-drawer-title">Scan QR Code</div>
            <button class="mobile-drawer-close" id="mobile-qr-payment-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-drawer-content" style="padding: 0;">
            <!-- Mobile QR Confirm Section -->
            <div id="mobile-qr-confirm-section" class="mobile-qr-payment-content">
                <div class="mobile-cart-empty-subtitle">Proceed with QR payment for amount</div>
                <div class="mobile-cart-total" id="mobile-qr-confirm-amount">$0.00</div>
                <div style="display: flex; gap: 12px; width: 100%;">
                    <button type="button" class="mobile-proceed-btn" id="mobile-qr-confirm-yes" style="flex: 1; background: #22C55E;">Yes, Generate</button>
                    <button type="button" class="mobile-action-btn" id="mobile-qr-confirm-no" style="flex: 1; height: 56px; border-radius: 12px; border: 1px solid #E5E7EB;">Cancel</button>
                </div>
            </div>

            <!-- Mobile QR Display Section -->
            <div id="mobile-qr-display-section" class="mobile-qr-payment-content" style="display: none;">
                <div class="mobile-drawer-title" style="font-size: 24px;">Waiting for Payment</div>
                <div style="background: #F9FAFB; padding: 20px; border-radius: 16px;">
                    <img id="mobile-qr-payment-img" src="" alt="QR Payment" style="max-width: 250px; height: auto; display: block;"/>
                </div>
                <div id="mobile-qr-timer" style="font-size: 32px; font-weight: 600; color: #2D71F8;">02:00</div>
                <p class="mobile-cart-empty-subtitle">Scan this QR Code with your banking app to complete payment</p>
                <button type="button" class="btn btn-link" id="mobile-qr-back-to-methods" style="color: #6A7282;">Back to Methods</button>
            </div>
        </div>
    </div>
    
    <!-- Mobile Sidebar Menu Backdrop -->
    <div class="mobile-sidebar-backdrop" id="mobile-sidebar-backdrop"></div>
    
    <!-- Mobile Sidebar Menu -->
    <div class="mobile-sidebar-menu" id="mobile-sidebar">
        <div class="mobile-sidebar-header">
            @if(isset($general_setting) && $general_setting->site_logo)
                <img src="{{url('logo', $general_setting->site_logo)}}" alt="Logo" style="height: 28px;">
            @else
                <span style="font-family: 'Geist', sans-serif; font-size: 18px; font-weight: 600; color: #030712;">Tillmate</span>
            @endif
            <button class="mobile-drawer-close" id="mobile-sidebar-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-sidebar-content">
            <a href="#" class="mobile-sidebar-item" id="mobile-recent-transactions">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M13.3333 5.83317H6.66663" stroke="#030712" stroke-width="1.25" stroke-linecap="round"/>
                    <path d="M13.4416 9.16667H6.66663" stroke="#030712" stroke-width="1.25" stroke-linecap="round"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M3.33337 15.9925V3.33333C3.33337 2.87333 3.70671 2.5 4.16671 2.5H15.8334C16.2934 2.5 16.6667 2.87333 16.6667 3.33333V15.9925C16.6667 16.3025 16.3409 16.5033 16.0634 16.365L14.4442 15.555L12.4084 16.5733C12.2909 16.6317 12.1534 16.6317 12.0359 16.5733L10 15.5558L7.96421 16.5742C7.84671 16.6325 7.70921 16.6325 7.59171 16.5742L5.55587 15.5558L3.93671 16.3658C3.65921 16.5033 3.33337 16.3025 3.33337 15.9925Z" stroke="#030712" stroke-width="1.25"/>
                    <path d="M10.8333 12.5002H6.66663" stroke="#030712" stroke-width="1.25" stroke-linecap="round"/>
                </svg>
                <span>Recent Transactions</span>
            </a>
            <a href="{{route('sales.printLastReciept')}}" class="mobile-sidebar-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M5.83545 6.66938V3.33466C5.83545 2.87423 6.2087 2.50098 6.66913 2.50098H13.3386C13.799 2.50098 14.1723 2.87423 14.1723 3.33466V6.66938" stroke="#030712" stroke-width="1.25"/>
                    <path d="M5.8357 14.1721H4.16834C3.24748 14.1721 2.50098 13.4256 2.50098 12.5047V8.33631C2.50098 7.41545 3.24748 6.66895 4.16834 6.66895H15.8399C16.7607 6.66895 17.5072 7.41545 17.5072 8.33631V12.5047C17.5072 13.4256 16.7607 14.1721 15.8399 14.1721H14.1725" stroke="#030712" stroke-width="1.25"/>
                    <path d="M5.83545 11.6709H14.1723V16.673C14.1723 17.1334 13.799 17.5067 13.3386 17.5067H6.66913C6.2087 17.5067 5.83545 17.1334 5.83545 16.673V11.6709Z" stroke="#030712" stroke-width="1.25"/>
                </svg>
                <span>Print Last Receipt</span>
            </a>
            <a href="#" class="mobile-sidebar-item" id="mobile-register-details">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <rect x="2.5" y="10" width="8.33333" height="7.5" rx="2.08333" stroke="#030712" stroke-width="1.25"/>
                    <path d="M5 12.5C5 13.4205 5.74619 14.1667 6.66667 14.1667C7.58714 14.1667 8.33333 13.4205 8.33333 12.5" stroke="#030712" stroke-width="1.25"/>
                    <rect x="9.16675" y="2.5" width="8.33333" height="7.5" rx="2.08333" stroke="#030712" stroke-width="1.25"/>
                    <path d="M11.6667 5C11.6667 5.92047 12.4129 6.66667 13.3334 6.66667C14.2539 6.66667 15.0001 5.92047 15.0001 5" stroke="#030712" stroke-width="1.25"/>
                </svg>
                <span>Cash Register Details</span>
            </a>
            <a href="#" class="mobile-sidebar-item" id="mobile-today-sales">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M5.83325 9.16667H9.16659" stroke="#030712" stroke-width="1.25" stroke-linecap="round"/>
                    <path d="M6.24992 2.5V5" stroke="#030712" stroke-width="1.25" stroke-linecap="round"/>
                    <path d="M13.7499 2.5V5" stroke="#030712" stroke-width="1.25" stroke-linecap="round"/>
                    <path d="M7.5 17.5H5C3.61929 17.5 2.5 16.3807 2.5 15V6.25C2.5 4.86929 3.61929 3.75 5 3.75H15C16.3807 3.75 17.5 4.86929 17.5 6.25V9.16667" stroke="#030712" stroke-width="1.25"/>
                    <rect x="10" y="14.1665" width="2.5" height="3.3333" stroke="#030712" stroke-width="1.25"/>
                    <rect x="12.5" y="10.8335" width="2.5" height="6.6667" stroke="#030712" stroke-width="1.25"/>
                    <rect x="15" y="12.5" width="2.5" height="5" stroke="#030712" stroke-width="1.25"/>
                </svg>
                <span>Today's Sale & Profit</span>
            </a>
            <a href="{{route('user.profile', ['id' => Auth::id()])}}" class="mobile-sidebar-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <circle cx="10" cy="6.66667" r="3.33333" stroke="#030712" stroke-width="1.25"/>
                    <path d="M16.6667 17.5C16.6667 13.8181 13.6819 10.8333 10 10.8333C6.31814 10.8333 3.33337 13.8181 3.33337 17.5" stroke="#030712" stroke-width="1.25" stroke-linecap="round"/>
                </svg>
                <span>Profile</span>
            </a>
        </div>
        <div class="mobile-sidebar-footer">
            <button class="mobile-exit-btn" onclick="window.location.href='{{ $posHomeUrl }}'">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15 5L5 15" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 5L15 15" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>{{ trans('file.Exit POS Mode') }}</span>
            </button>
        </div>
    </div>
    
    <!-- Mobile Cancel Transaction Confirmation Drawer -->
    <div class="mobile-confirm-drawer" id="mobile-cancel-confirm-drawer">
        <div class="mobile-drawer-handle"></div>
        <div class="mobile-drawer-header">
            <div class="mobile-drawer-title">Cancel Transaction</div>
            <button class="mobile-drawer-close" id="mobile-cancel-confirm-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-drawer-content" style="padding: 24px; display: flex; flex-direction: column; align-items: center; gap: 24px;">
            <!-- Delete Icon -->
            <div style="display: flex; width: 80px; height: 80px; aspect-ratio: 1/1; justify-content: center; align-items: center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                    <path d="M47.5 4.42578C49.6415 4.42578 51.6957 5.27576 53.21 6.79004C54.7242 8.30431 55.5742 10.3585 55.5742 12.5V14.4258L67.5 14.4258C68.3154 14.4258 69.0972 14.7496 69.6738 15.3262C70.2504 15.9028 70.5742 16.6846 70.5742 17.5C70.5742 18.3154 70.2504 19.0972 69.6738 19.6738C69.0972 20.2504 68.3154 20.5742 67.5 20.5742H65.5742V65C65.5742 66.4785 64.9868 67.896 63.9414 68.9414C62.896 69.9868 61.4785 70.5742 60 70.5742H20C18.5215 70.5742 17.104 69.9868 16.0586 68.9414C15.0132 67.896 14.4258 66.4785 14.4258 65L14.4258 20.5742H12.5C11.6846 20.5742 10.9028 20.2504 10.3262 19.6738C9.74958 19.0972 9.42578 18.3154 9.42578 17.5L9.42969 17.3477C9.46737 16.5877 9.78559 15.8668 10.3262 15.3262C10.9028 14.7496 11.6846 14.4258 12.5 14.4258H24.4258V12.5C24.4258 10.3585 25.2758 8.30432 26.79 6.79004C28.3043 5.27576 30.3585 4.42578 32.5 4.42578L47.5 4.42578ZM32.5 30.5742C31.9893 30.5742 31.4998 30.7776 31.1387 31.1387C30.7776 31.4998 30.5742 31.9893 30.5742 32.5L30.5742 55C30.5742 55.5107 30.7776 56.0002 31.1387 56.3613C31.4998 56.7224 31.9893 56.9258 32.5 56.9258C33.0107 56.9258 33.5002 56.7224 33.8613 56.3613C34.2224 56.0002 34.4258 55.5107 34.4258 55L34.4258 32.5C34.4258 31.9893 34.2224 31.4998 33.8613 31.1387C33.5002 30.7776 33.0107 30.5742 32.5 30.5742ZM47.5 30.5742C46.9893 30.5742 46.4998 30.7776 46.1387 31.1387C45.7776 31.4998 45.5742 31.9893 45.5742 32.5L45.5742 55C45.5742 55.5107 45.7776 56.0002 46.1387 56.3613C46.4998 56.7224 46.9893 56.9258 47.5 56.9258C48.0107 56.9258 48.5002 56.7224 48.8613 56.3613C49.2224 56.0002 49.4258 55.5107 49.4258 55L49.4258 32.5C49.4258 31.9893 49.2224 31.4998 48.8613 31.1387C48.5002 30.7776 48.0107 30.5742 47.5 30.5742Z" fill="#D54033"/>
                </svg>
            </div>
            
            <!-- Message -->
            <div style="text-align: center;">
                <div style="color: #030712; font-family: 'Geist', sans-serif; font-size: 20px; font-weight: 600; line-height: 28px; margin-bottom: 8px;">
                    Are you sure you want to cancel this transaction?
                </div>
                <div style="color: #6A7282; font-family: 'Geist', sans-serif; font-size: 14px; line-height: 20px;">
                    This action cannot be undone. All items in this order will be removed.
                </div>
            </div>
            
            <!-- Order Details -->
            <div style="width: 100%; padding: 16px; background: #F9FAFB; border-radius: 12px; display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #6A7282; font-family: 'Geist', sans-serif; font-size: 14px;">Order ID:</span>
                    <span style="color: #030712; font-family: 'Geist', sans-serif; font-size: 14px; font-weight: 500;" id="mobile-cancel-order-id">-</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #6A7282; font-family: 'Geist', sans-serif; font-size: 14px;">Customer:</span>
                    <span style="color: #030712; font-family: 'Geist', sans-serif; font-size: 14px; font-weight: 500;" id="mobile-cancel-customer-name">-</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #6A7282; font-family: 'Geist', sans-serif; font-size: 14px;">Total:</span>
                    <span style="color: #030712; font-family: 'Geist', sans-serif; font-size: 14px; font-weight: 500;" id="mobile-cancel-grand-total">-</span>
                </div>
            </div>
        </div>
        <div class="mobile-drawer-footer" style="padding: 16px; gap: 12px; display: flex;">
            <button type="button" class="mobile-cancel-btn" id="mobile-cancel-confirm-cancel" style="flex: 1; height: 48px; padding: 0 24px; border-radius: 12px; border: 1px solid #E5E7EB; background: #FFF; color: #030712; font-family: 'Geist', sans-serif; font-size: 16px; font-weight: 500; cursor: pointer;">
                Cancel
            </button>
            <button type="button" class="mobile-confirm-btn" id="mobile-cancel-confirm-action" style="flex: 1; height: 48px; padding: 0 24px; border-radius: 12px; background: #D54033; color: #FFF; font-family: 'Geist', sans-serif; font-size: 16px; font-weight: 500; border: none; cursor: pointer; box-shadow: 0 0 0 1px #B22E23, 0 0 0 2px #8B1E1E, 0 5px 2px 0 rgba(16, 24, 40, 0.05);">
                Cancel Transaction
            </button>
        </div>
    </div>
    
    <!-- Mobile Hold Transaction Confirmation Drawer -->
    <div class="mobile-confirm-drawer" id="mobile-hold-confirm-drawer">
        <div class="mobile-drawer-handle"></div>
        <div class="mobile-drawer-header">
            <div class="mobile-drawer-title">Hold Transaction</div>
            <button class="mobile-drawer-close" id="mobile-hold-confirm-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-drawer-content" style="padding: 24px; display: flex; flex-direction: column; align-items: center; gap: 24px;">
            <!-- Hold Icon -->
            <div style="display: flex; width: 80px; height: 80px; aspect-ratio: 1/1; justify-content: center; align-items: center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                    <path d="M40 4.42578C20.1172 4.42578 4.42578 20.1172 4.42578 40C4.42578 59.8828 20.1172 75.5742 40 75.5742C59.8828 75.5742 75.5742 59.8828 75.5742 40C75.5742 20.1172 59.8828 4.42578 40 4.42578ZM40 10.5742C55.4648 10.5742 68.0742 23.1836 68.0742 38.6484C68.0742 54.1133 55.4648 66.7227 40 66.7227C24.5352 66.7227 11.9258 54.1133 11.9258 38.6484C11.9258 23.1836 24.5352 10.5742 40 10.5742ZM35.5742 25.5742V38.6484H22.5C21.6846 38.6484 20.9028 38.9722 20.3262 39.5488C19.7496 40.1254 19.4258 40.9072 19.4258 41.7227C19.4258 42.5381 19.7496 43.3199 20.3262 43.8965C20.9028 44.4731 21.6846 44.7969 22.5 44.7969H35.5742V57.8711C35.5742 58.6865 35.898 59.4683 36.4746 60.0449C37.0512 60.6215 37.833 60.9453 38.6484 60.9453C39.4639 60.9453 40.2457 60.6215 40.8223 60.0449C41.3989 59.4683 41.7227 58.6865 41.7227 57.8711V44.7969H54.7969C55.6123 44.7969 56.3941 44.4731 56.9707 43.8965C57.5473 43.3199 57.8711 42.5381 57.8711 41.7227C57.8711 40.9072 57.5473 40.1254 56.9707 39.5488C56.3941 38.9722 55.6123 38.6484 54.7969 38.6484H41.7227V25.5742C41.7227 24.7588 41.3989 23.977 40.8223 23.4004C40.2457 22.8238 39.4639 22.5 38.6484 22.5C37.833 22.5 37.0512 22.8238 36.4746 23.4004C35.898 23.977 35.5742 24.7588 35.5742 25.5742Z" fill="#CA8A04"/>
                </svg>
            </div>
            
            <!-- Message -->
            <div style="text-align: center;">
                <div style="color: #030712; font-family: 'Geist', sans-serif; font-size: 20px; font-weight: 600; line-height: 28px; margin-bottom: 8px;">
                    Hold this transaction?
                </div>
                <div style="color: #6A7282; font-family: 'Geist', sans-serif; font-size: 14px; line-height: 20px;">
                    This order will be saved as a draft and can be resumed later.
                </div>
            </div>
            
            <!-- Order Details -->
            <div style="width: 100%; padding: 16px; background: #F9FAFB; border-radius: 12px; display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #6A7282; font-family: 'Geist', sans-serif; font-size: 14px;">Order ID:</span>
                    <span style="color: #030712; font-family: 'Geist', sans-serif; font-size: 14px; font-weight: 500;" id="mobile-hold-order-id">-</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #6A7282; font-family: 'Geist', sans-serif; font-size: 14px;">Customer:</span>
                    <span style="color: #030712; font-family: 'Geist', sans-serif; font-size: 14px; font-weight: 500;" id="mobile-hold-customer-name">-</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #6A7282; font-family: 'Geist', sans-serif; font-size: 14px;">Total:</span>
                    <span style="color: #030712; font-family: 'Geist', sans-serif; font-size: 14px; font-weight: 500;" id="mobile-hold-grand-total">-</span>
                </div>
            </div>
        </div>
        <div class="mobile-drawer-footer" style="padding: 16px; gap: 12px; display: flex;">
            <button type="button" class="mobile-cancel-btn" id="mobile-hold-confirm-cancel" style="flex: 1; height: 48px; padding: 0 24px; border-radius: 12px; border: 1px solid #E5E7EB; background: #FFF; color: #030712; font-family: 'Geist', sans-serif; font-size: 16px; font-weight: 500; cursor: pointer;">
                Cancel
            </button>
            <button type="button" class="mobile-confirm-btn" id="mobile-hold-confirm-action" style="flex: 1; height: 48px; padding: 0 24px; border-radius: 12px; background: #CA8A04; color: #FFF; font-family: 'Geist', sans-serif; font-size: 16px; font-weight: 500; border: none; cursor: pointer; box-shadow: 0 0 0 1px #A16207, 0 0 0 2px #854D0E, 0 5px 2px 0 rgba(16, 24, 40, 0.05);">
                Hold Transaction
            </button>
        </div>
    </div>
    
    <!-- Mobile Confirmation Drawer Backdrop -->
    <div class="mobile-drawer-backdrop" id="mobile-confirm-backdrop"></div>
    
    <!-- END MOBILE POS COMPONENTS -->
    
    <div class="container-fluid" style="padding-left: 16px; padding-right: 16px; max-width: 100%; width: 100%; height: 100%; display: flex; flex-direction: column; overflow: hidden;">
        <!-- Modern Header Section -->
        <div class="pos-header-modern" style="flex-shrink: 0;">
            <div class="pos-header-logo">
                @if(isset($general_setting) && $general_setting->site_logo)
                    <img src="{{url('logo', $general_setting->site_logo)}}" alt="Logo" style="height: 60px;">
                @else
                    <span style="font-family: 'Geist', sans-serif; font-size: 18px; font-weight: 600; color: #030712;">Tillmate</span>
                @endif
            </div>
            <div class="pos-header-controls">
                <!-- Location Dropdown -->
                <div class="pos-dropdown-modern">
                    <div class="pos-dropdown-input" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.27246 8.37083V8.2275C4.27246 5.06417 6.83663 2.5 9.99996 2.5V2.5C13.1633 2.5 15.7275 5.06417 15.7275 8.2275V8.37083C15.7275 11.255 12.0758 15.5967 10.6041 17.23C10.28 17.59 9.71996 17.59 9.39579 17.23C7.92413 15.5967 4.27246 11.255 4.27246 8.37083Z" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8.33337 8.29564C8.33337 9.21648 9.07921 9.96231 10 9.96231V9.96231C10.9209 9.96231 11.6667 9.21648 11.6667 8.29564V8.26481C11.6667 7.34398 10.9209 6.59814 10 6.59814V6.59814C9.07921 6.59814 8.33337 7.34398 8.33337 8.26481" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span id="selected-location">
                            @if(isset(auth()->user()->warehouse_id))
                                @php
                                    $warehouse = \App\Models\Warehouse::find(auth()->user()->warehouse_id);
                                @endphp
                                {{ $warehouse ? $warehouse->name : 'Select Location' }}
                            @else
                                @if(isset($lims_warehouse_list) && count($lims_warehouse_list) > 0)
                                    {{ $lims_warehouse_list[0]->name }}
                                @else
                                    Select Location
                                @endif
                            @endif
                        </span>
                        <div class="pos-dropdown-arrow">
                            <i class="fa fa-angle-down"></i>
                        </div>
                    </div>
                    <div class="dropdown-menu" style="width: 100%;">
                        @if(isset($lims_warehouse_list))
                            @foreach($lims_warehouse_list as $warehouse)
                                <a class="dropdown-item location-item" href="#" data-warehouse-id="{{$warehouse->id}}" data-warehouse-name="{{$warehouse->name}}">{{$warehouse->name}}</a>
                            @endforeach
                        @endif
                    </div>
                </div>
                <!-- User Dropdown -->
                <div class="pos-dropdown-modern">
                    <div class="pos-dropdown-input" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.08643 6.25251H4.58539C4.12503 6.25234 3.75187 5.87919 3.75171 5.41883V4.58515C3.75187 4.12478 4.12503 3.75163 4.58539 3.75146H7.08643C7.54679 3.75163 7.91995 4.12478 7.92011 4.58515V5.41883C7.91995 5.87919 7.54679 6.25234 7.08643 6.25251Z" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.1684 8.33643H9.17048C9.63091 8.33643 10.0042 8.70968 10.0042 9.17011V12.088H3.33472V9.17011C3.33472 8.70968 3.70797 8.33643 4.1684 8.33643Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.83579 6.25244V8.33664" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12.5054 8.33643H15.0064C15.9262 8.33905 16.6711 9.08402 16.6738 10.0038" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6665 6.25228C13.1106 6.26007 12.5949 5.96316 12.3226 5.47847C11.9132 4.81868 12.0103 3.9641 12.5574 3.41302C13.1044 2.86193 13.9583 2.75852 14.621 3.16308C15.2838 3.56763 15.5822 4.37431 15.3421 5.11277C15.0894 5.81548 14.4129 6.27551 13.6665 6.25228Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2.50122 17.5073H17.5075V12.9221C17.5075 12.4616 17.1342 12.0884 16.6738 12.0884H3.3349C2.87447 12.0884 2.50122 12.4616 2.50122 12.9221V17.5073Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>{{ucfirst(Auth::user()->name)}}</span>
                        <div class="pos-dropdown-arrow">
                            <i class="fa fa-angle-down"></i>
                        </div>
                    </div>
                    <div class="dropdown-menu" style="width: 100%;">
                        <a class="dropdown-item" href="{{route('user.profile', ['id' => Auth::id()])}}"><i class="dripicons-user"></i> {{__('db.profile')}}</a>
                        @if(isset($general_setting_permission_active) && $general_setting_permission_active)
                            <a class="dropdown-item" href="{{route('setting.general')}}"><i class="dripicons-gear"></i> {{__('db.settings')}}</a>
                        @endif
                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="dripicons-power"></i> {{__('db.logout')}}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                    </div>
                </div>
                <!-- Currency Dropdown -->
                <div class="pos-dropdown-modern small">
                    <div class="pos-dropdown-input" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M16.6667 15.8332H3.33341C2.41258 15.8332 1.66675 15.0873 1.66675 14.1665V5.83317C1.66675 4.91234 2.41258 4.1665 3.33341 4.1665H16.6667C17.5876 4.1665 18.3334 4.91234 18.3334 5.83317V14.1665C18.3334 15.0873 17.5876 15.8332 16.6667 15.8332Z" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M11.4732 8.5267C12.2868 9.34029 12.2868 10.6594 11.4732 11.473C10.6596 12.2866 9.34053 12.2866 8.52694 11.473C7.71335 10.6594 7.71335 9.34029 8.52694 8.5267C9.34053 7.71311 10.6596 7.71311 11.4732 8.5267" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.9991 9.68766C14.8266 9.68849 14.6874 9.82849 14.6874 10.001C14.6874 10.1735 14.8274 10.3135 14.9999 10.3127C15.1724 10.3127 15.3124 10.1727 15.3124 10.0002C15.3124 9.82766 15.1724 9.68766 14.9991 9.68766" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.99909 9.68766C4.82659 9.68849 4.68742 9.82849 4.68742 10.001C4.68742 10.1735 4.82742 10.3135 4.99992 10.3127C5.17242 10.3127 5.31242 10.1727 5.31242 10.0002C5.31242 9.82766 5.17242 9.68766 4.99909 9.68766" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span id="selected-currency">
                            @if(isset($currency))
                                {{ $currency->code }}
                            @else
                                JMD
                            @endif
                        </span>
                        <div class="pos-dropdown-arrow">
                            <i class="fa fa-angle-down"></i>
                        </div>
                    </div>
                    <div class="dropdown-menu" style="width: 100%;">
                        @if(isset($currency_list))
                            @foreach($currency_list as $currency_data)
                                <a class="dropdown-item currency-item" href="#" data-currency-id="{{$currency_data->id}}" data-currency-code="{{$currency_data->code}}" data-currency-rate="{{$currency_data->exchange_rate}}">{{$currency_data->code}}</a>
                            @endforeach
                        @endif
                    </div>
                </div>
                <!-- Fullscreen Button -->
                <div class="pos-header-btn" id="btnFullscreen" data-toggle="tooltip" title="Full Screen">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                        <path d="M14.1667 2.5H17.5001V5.83333" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12.5 7.5L17.5 2.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5.83333 17.4998H2.5V14.1665" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7.5 12.5L2.5 17.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.33325 9.16683V5.00016C3.33325 4.07933 4.07909 3.3335 4.99992 3.3335H9.16659" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16.6667 10.8335V15.0002C16.6667 15.921 15.9208 16.6668 15 16.6668H10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <!-- Notifications Button -->
                @if(($alert_product + count(\Auth::user()->unreadNotifications)) > 0)
                <div class="pos-header-btn" data-toggle="tooltip" title="{{__('Notifications')}}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M11.3334 16.6667H8.66675" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.1667 8.35984V8.33317V8.33317C14.1667 6.03234 12.3009 4.1665 10.0001 4.1665V4.1665C7.69925 4.1665 5.83341 6.03234 5.83341 8.33317V8.33317V8.35984V10.4198C5.83341 10.6898 5.68091 10.9357 5.44008 11.0565L5.02091 11.2657C4.49758 11.5282 4.16675 12.0632 4.16675 12.6482V12.6482C4.16675 13.5015 4.85841 14.1932 5.71175 14.1932H14.2884C15.1417 14.1932 15.8334 13.5015 15.8334 12.6482V12.6482C15.8334 12.0632 15.5026 11.5282 14.9792 11.2665L14.5601 11.0573C14.3192 10.9357 14.1667 10.6898 14.1667 10.4198V8.35984Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                    <!-- <span class="badge badge-danger notification-number" style="position: absolute; top: -5px; right: -5px;">{{$alert_product + count(\Auth::user()->unreadNotifications)}}</span> -->
                </div>
                @endif
                <!-- Exit POS Mode Button -->
                <button type="button" class="pos-exit-btn" onclick="window.location.href='{{ $posHomeUrl }}'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                        <path d="M16.0668 15.1827C16.1249 15.2407 16.1709 15.3097 16.2024 15.3855C16.2338 15.4614 16.25 15.5427 16.25 15.6249C16.25 15.707 16.2338 15.7883 16.2024 15.8642C16.1709 15.94 16.1249 16.009 16.0668 16.067C16.0087 16.1251 15.9398 16.1712 15.8639 16.2026C15.7881 16.234 15.7067 16.2502 15.6246 16.2502C15.5425 16.2502 15.4612 16.234 15.3853 16.2026C15.3094 16.1712 15.2405 16.1251 15.1824 16.067L9.99962 10.8835L4.8168 16.067C4.69953 16.1843 4.54047 16.2502 4.37462 16.2502C4.20876 16.2502 4.0497 16.1843 3.93243 16.067C3.81515 15.9498 3.74927 15.7907 3.74927 15.6249C3.74927 15.459 3.81515 15.2999 3.93243 15.1827L9.11602 9.99986L3.93243 4.81705C3.81515 4.69977 3.74927 4.54071 3.74927 4.37486C3.74927 4.20901 3.81515 4.04995 3.93243 3.93267C4.0497 3.8154 4.20876 3.74951 4.37462 3.74951C4.54047 3.74951 4.69953 3.8154 4.8168 3.93267L9.99962 9.11627L15.1824 3.93267C15.2997 3.8154 15.4588 3.74951 15.6246 3.74951C15.7905 3.74951 15.9495 3.8154 16.0668 3.93267C16.1841 4.04995 16.25 4.20901 16.25 4.37486C16.25 4.54071 16.1841 4.69977 16.0668 4.81705L10.8832 9.99986L16.0668 15.1827Z" fill="white"/>
                    </svg>
                    <span>{{ trans('file.Exit POS Mode') }}</span>
                </button>
            </div>
        </div>
        
        <div class="row" style="margin-top: 0; margin-left: 0; margin-right: 0; display: flex; gap: 16px; width: 100%; flex-wrap: nowrap; align-items: stretch; flex: 1; min-height: 0; overflow: hidden; padding: 15px 0">
            <audio id="mysoundclip1" preload="auto">
                <source src="{{url('beep/beep-timber.mp3')}}">
                </source>
            </audio>
            <audio id="mysoundclip2" preload="auto">
                <source src="{{url('beep/beep-07.mp3')}}">
                </source>
            </audio>
            <!-- product list - Leftmost Column -->
            <div class="order-first" style="flex: 0 0 400px; min-width: 400px; max-width: 400px; padding: 0; height: 100%; display: flex; flex-direction: column;">
                <!-- navbar-->
                <header style="display: none;">
                    <nav class="navbar">

                        <a class="menu-btn" href="{{ $posHomeUrl }}"><i class="dripicons-home"></i></a>
                        <ul class="nav-menu list-unstyled d-flex flex-md-row align-items-md-center">
                            <li class="nav-item ml-4 d-md-none"><a  data-toggle="collapse" href="#collapseProducts" role="button" aria-expanded="false" aria-controls="collapseProducts"><i class="fa fa-cubes"></i></a></li>
                            <li class="nav-item ml-4 d-none d-lg-block"><a id="btnFullscreen" data-toggle="tooltip" title="Full Screen"><i class="dripicons-expand"></i></a></li>
                            <?php
                            $general_setting_permission = $permission_list->where('name', 'general_setting')->first();
                            $general_setting_permission_active = DB::table('role_has_permissions')->where([
                                ['permission_id', $general_setting_permission->id],
                                ['role_id', Auth::user()->role_id]
                            ])->first();

                            $pos_setting_permission = $permission_list->where('name', 'pos_setting')->first();

                            $pos_setting_permission_active = DB::table('role_has_permissions')->where([
                                ['permission_id', $pos_setting_permission->id],
                                ['role_id', Auth::user()->role_id]
                            ])->first();

                            $authUser = Auth::user()->role_id;
                            ?>
                            <!-- @if($pos_setting_permission_active)
                            <li class="nav-item"><a class="dropdown-item" data-toggle="tooltip" href="{{route('setting.pos')}}" title="{{__('db.POS Setting')}}"><i class="dripicons-gear"></i></a> </li>
                            @endif -->
                            <li class="nav-item d-none d-lg-block">
                                <a href="#" id="pos-calculator-btn" title="Calculator"><i class="fa fa-calculator"></i></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('sales.printLastReciept')}}" data-toggle="tooltip" title="{{__('db.Print Last Reciept')}}"><i class="dripicons-print"></i></a>
                            </li>
                            <li class="nav-item d-none d-lg-block">
                                <a href="" id="register-details-btn" data-toggle="tooltip" title="{{__('db.Cash Register Details')}}"><i class="dripicons-briefcase"></i></a>
                            </li>
                            <?php
                            $today_sale_permission = $permission_list->where('name', 'today_sale')->first();
                            $today_sale_permission_active = DB::table('role_has_permissions')->where([
                                ['permission_id', $today_sale_permission->id],
                                ['role_id', Auth::user()->role_id]
                            ])->first();

                            $today_profit_permission = $permission_list->where('name', 'today_profit')->first();
                            $today_profit_permission_active = DB::table('role_has_permissions')->where([
                                ['permission_id', $today_profit_permission->id],
                                ['role_id', Auth::user()->role_id]
                            ])->first();
                            ?>

                            @if($today_sale_permission_active)
                            <li class="nav-item d-none d-lg-block">
                                <a href="" id="today-sale-btn" data-toggle="tooltip" title="{{__('db.Today Sale')}}"><i class="dripicons-shopping-bag"></i></a>
                            </li>
                            @endif
                            @if($today_profit_permission_active)
                            <li class="nav-item d-none d-lg-block">
                                <a href="" id="today-profit-btn" data-toggle="tooltip" title="{{__('db.Today Profit')}}"><i class="dripicons-graph-line"></i></a>
                            </li>
                            @endif
                            @if(($alert_product + count(\Auth::user()->unreadNotifications)) > 0)
                            <li class="nav-item d-none d-lg-block" id="notification-icon">
                                <a rel="nofollow" data-toggle="tooltip" title="{{__('Notifications')}}" class="nav-link dropdown-item"><i class="dripicons-bell"></i><span class="badge badge-danger notification-number">{{$alert_product + count(\Auth::user()->unreadNotifications)}}</span>
                                    <span class="caret"></span>
                                    <span class="sr-only">Toggle Dropdown</span>
                                </a>
                                <ul class="right-sidebar" user="menu">
                                    <li class="notifications">
                                        <a href="{{route('report.qtyAlert')}}" class="btn btn-link">{{$alert_product}} product exceeds alert quantity</a>
                                    </li>
                                    @foreach(\Auth::user()->unreadNotifications as $key => $notification)
                                    <li class="notifications">
                                        <a href="#" class="btn btn-link">{{ $notification->data['message'] }}</a>
                                    </li>
                                    @endforeach
                                </ul>
                            </li>
                            @endif
                            <li class="nav-item">
                                <a rel="nofollow" data-toggle="tooltip" class="nav-link dropdown-item"><i class="dripicons-user"></i> <span>{{ucfirst(Auth::user()->name)}}</span> <i class="fa fa-angle-down"></i>
                                </a>
                                <ul class="right-sidebar">
                                    <li>
                                        <a href="{{route('user.profile', ['id' => Auth::id()])}}"><i class="dripicons-user"></i> {{__('db.profile')}}</a>
                                    </li>
                                    @if($general_setting_permission_active)
                                    <li>
                                        <a href="{{route('setting.general')}}"><i class="dripicons-gear"></i> {{__('db.settings')}}</a>
                                    </li>
                                    @endif
                                    <!-- <li>
                                        <a href="{{url('my-transactions/'.date('Y').'/'.date('m'))}}"><i class="dripicons-swap"></i> {{__('db.My Transaction')}}</a>
                                    </li>
                                    @if(Auth::user()->role_id != 5)
                                    <li>
                                        <a href="{{url('holidays/my-holiday/'.date('Y').'/'.date('m'))}}"><i class="dripicons-vibrate"></i> {{__('db.My Holiday')}}</a>
                                    </li>
                                    @endif -->
                                    <li>
                                        <a href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                        document.getElementById('logout-form').submit();"><i class="dripicons-power"></i>
                                            {{__('db.logout')}}
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                </header>
                <div class="filter-window">
                    <div class="category mt-3">
                        <div class="row ml-2 mr-2 px-2">
                            <div class="col-7">Choose category</div>
                            <div class="col-5 text-right">
                                <span class="btn btn-default btn-sm btn-close">
                                    <i class="dripicons-cross"></i>
                                </span>
                            </div>
                        </div>
                        <div class="row ml-2 mt-3">
                            @foreach($lims_category_list as $category)
                            <div class="col-md-3 col-6 category-img text-center" data-category="{{$category->id}}">
                                @if($category->image)
                                <img src="{{url('images/category', $category->image)}}" />
                                @else
                                <img src="{{url('images/tillmate_placeholder_v2.svg')}}" />
                                @endif
                                <p class="text-center">{{$category->name}}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="brand mt-3">
                        <div class="row ml-2 mr-2 px-2">
                            <div class="col-7">Choose brand</div>
                            <div class="col-5 text-right">
                                <span class="btn btn-default btn-sm btn-close">
                                    <i class="dripicons-cross"></i>
                                </span>
                            </div>
                        </div>
                        <div class="row ml-2 mt-3">
                            @foreach($lims_brand_list as $brand)
                            <div class="col-md-3 col-6 brand-img text-center" data-brand="{{$brand->id}}">
                                @if($brand->image)
                                <img src="{{url('images/brand',$brand->image)}}" />
                                @else
                                <img src="{{url('images/tillmate_placeholder_v2.svg')}}" />
                                @endif
                                <p class="text-center">{{$brand->title}}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="products-m mt-3">
                        <div class="row ml-2 mr-2 px-2">
                            <div class="col-7"></div>
                            <div class="col-5 text-right">
                                <span class="btn btn-default btn-sm btn-close">
                                    <i class="dripicons-cross"></i>
                                </span>
                            </div>
                        </div>
                        <div class="product_list_mobile table-container row mt-3" data-cat="" data-brand="">

                        </div>
                    </div>
                </div>
                <!-- Modern Item List Container -->
                <div class="pos-item-list-container" style="height: 100%;">
                    <!-- <div class="pos-item-list-header">
                        <div class="pos-item-list-title">Item List</div>
                        <div class="pos-item-list-manage" id="manage-items-btn">Manage</div>
                    </div> -->
                    <div class="pos-search-container">
                        <button type="button" class="pos-scan-btn" id="scan-barcode-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px;">
                                <path d="M4.66863 14.0057H4.00169C2.89666 14.0057 2.00085 13.1099 2.00085 12.0048V11.3379" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.338 2.00049H12.005C13.11 2.00049 14.0058 2.89629 14.0058 4.00132V4.66827" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.00085 4.66827V4.00132C2.00085 2.89629 2.89666 2.00049 4.00169 2.00049H4.66863" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.0058 11.3379V12.0048C14.0058 13.1099 13.11 14.0057 12.005 14.0057H11.338" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4.00159 8.00313V6.0023C4.00159 4.89727 4.89739 4.00146 6.00242 4.00146H10.0041C11.1091 4.00146 12.0049 4.89727 12.0049 6.0023V8.00313" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12.0049 10.0039C12.0049 11.1089 11.1091 12.0047 10.0041 12.0047H6.00242C4.89739 12.0047 4.00159 11.1089 4.00159 10.0039" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.66772 8.00339H14.0058" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>{{ trans('file.Scan Barcode') }}</span>
                        </button>
                        <div class="pos-search-input">
                            <i class="dripicons-search"></i>
                            <input type="text" id="product-search" placeholder="{{ trans('file.Search by name or ID') }}" autocomplete="off">
                            <div id="product-search-results" class="product-search-results"></div>
                </div>
                        </div>
                    <div class="pos-tabs-container">
                        <div class="pos-tabs-wrapper">
                            <button type="button" class="pos-tab-btn active" id="featured-filter">{{__('db.Featured')}}</button>
                            <button type="button" class="pos-tab-btn" id="category-filter">{{__('db.category')}}</button>
                            <button type="button" class="pos-tab-btn" id="ppn-filter">Digital</button>
                        </div>
                    </div>
                    <!-- Breadcrumb Navigation -->
                    <div class="pos-breadcrumb-container" id="breadcrumb-container" style="display: none;">
                        <div class="pos-breadcrumb">
                            <span class="breadcrumb-text">CATEGORIES</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" class="breadcrumb-chevron">
                                <path d="M6.66663 10.6668L9.33329 8.00016L6.66663 5.3335" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="breadcrumb-category-badge" id="breadcrumb-category-name">
                                <span id="breadcrumb-category-text"></span>
                            </div>
                        </div>
                    </div>
                    <div class="pos-product-grid" id="product-grid-container">
                        <!-- Loading Spinner -->
                        <div class="pos-loading-spinner" id="pos-loading-spinner" style="display: none;">
                            <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem; border-width: 0.3rem;">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>
                        <div class="table-container main" data-cat="" data-brand="" style="display: contents;">
                            <div class="product-grid" style="display: flex; flex-wrap: wrap; gap: 12px; width: 100%;">
                                <!-- Products will be loaded here dynamically -->
                            </div>
                        </div>
                    </div>
                    
                    <!-- PPN Portal Section -->
                    <div class="ppn-section d-none" style="height: 100%; width: 100%; flex: 1; display: flex; flex-direction: column; overflow: hidden;">
                        <div class="ppn-container">
                            <!-- Custom Tabs Header -->
                            <div class="ppn-tabs-header">
                                <button class="ppn-custom-tab active" data-target="#topups">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 13 13" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.37924 6.90483C4.59924 6.12483 4.01124 5.2515 3.62057 4.3655C3.5379 4.17817 3.58657 3.95883 3.73124 3.81417L4.27724 3.26883C4.72457 2.8215 4.72457 2.18883 4.3339 1.79817L3.55124 1.0155C3.03057 0.494833 2.18657 0.494833 1.6659 1.0155L1.23124 1.45017C0.737236 1.94417 0.531236 2.65683 0.664569 3.3635C0.993902 5.1055 2.0059 7.01283 3.63857 8.6455C5.27124 10.2782 7.17857 11.2902 8.92057 11.6195C9.62724 11.7528 10.3399 11.5468 10.8339 11.0528L11.2679 10.6188C11.7886 10.0982 11.7886 9.25417 11.2679 8.7335L10.4859 7.9515C10.0952 7.56083 9.4619 7.56083 9.0719 7.9515L8.4699 8.55417C8.32524 8.69883 8.1059 8.7475 7.91857 8.66483C7.03257 8.2735 6.15924 7.68483 5.37924 6.90483Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>Mobile Top Ups</span>
                                </button>
                                <button class="ppn-custom-tab" data-target="#giftcards">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.3333 5.3335H2.66667C2.29867 5.3335 2 5.63216 2 6.00016V7.3335C2 7.7015 2.29867 8.00016 2.66667 8.00016H13.3333C13.7013 8.00016 14 7.7015 14 7.3335V6.00016C14 5.63216 13.7013 5.3335 13.3333 5.3335Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M7.99996 14.0002V5.3335" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.4639 4.40771C9.74525 5.15571 8.61392 5.33305 8.06592 5.33305" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.06582 5.33357C8.06582 5.33357 7.73648 3.25624 8.54648 2.41357" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.4638 4.40816C10.9931 3.85749 10.9931 2.96415 10.4638 2.41349C9.93445 1.86282 9.07645 1.86282 8.54712 2.41349" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.53601 4.40771C6.25468 5.15571 7.38601 5.33305 7.93401 5.33305" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M7.93398 5.33357C7.93398 5.33357 8.26331 3.25624 7.45331 2.41357" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.53592 4.40816C5.00658 3.85749 5.00658 2.96415 5.53592 2.41349C6.06525 1.86282 6.92325 1.86282 7.45258 2.41349" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12.6666 8V13.3333C12.6666 13.7013 12.3679 14 11.9999 14H3.99992C3.63192 14 3.33325 13.7013 3.33325 13.3333V8" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>Gift Cards</span>
                                </button>
                            </div>

                            <!-- Tab Content -->
                            <div class="ppn-tab-content" id="ppnTabContent">
                                <div class="tab-pane fade show active" id="topups" role="tabpanel">
                                    <div class="ppn-loading text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                        <p class="mt-2">Loading Mobile Topups...</p>
                                    </div>
                                    <div class="ppn-topups-content d-none">
                                        <!-- Mobile Topups will be loaded here -->
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="giftcards" role="tabpanel">
                                    <div class="ppn-loading text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                        <p class="mt-2">Loading Gift Cards...</p>
                                    </div>
                                    <div class="ppn-giftcards-content d-none">
                                        <!-- Gift Cards will be loaded here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Legacy filter buttons (hidden, kept for functionality) -->
                <div id="collapseProducts" class="" style="display: none;">
                    <div class="d-flex justify-content-between product-btns">
                        <button class="btn btn-block btn-danger mt-0 ml-1 mr-1" id="featured-filter-legacy">{{__('db.Featured')}}</button>
                        <button class="btn btn-block btn-primary mt-0 ml-1 mr-1" id="category-filter-legacy">{{__('db.category')}}</button>
                        <button class="btn btn-block btn-warning mt-0 ml-1 mr-1" id="ppn-filter-legacy">{{__('db.Top ups & Gift Cards')}}</button>
                    </div>
                </div>
            </div>

            <!-- Middle Column: Purchased Items -->
            <div class="pos-form order-2" style="flex: 1 1 0; min-width: 300px; padding: 0; height: 100%; display: flex; flex-direction: column; overflow: hidden;">
                {!! Form::open(['route' => 'sales.store', 'method' => 'post', 'files' => true, 'class' => 'payment-form']) !!}

                @php
                if($lims_pos_setting_data)
                $keybord_active = $lims_pos_setting_data->keybord_active;
                else
                $keybord_active = 0;

                $customer_active = DB::table('permissions')
                ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                ->where([
                ['permissions.name', 'customers-add'],
                ['role_id', \Auth::user()->role_id] ])->first();
                
                // Initialize deposit and points arrays for JavaScript
                $deposit = [];
                $points = [];
                if(isset($lims_sale_data) && !empty($lims_sale_data) && $lims_sale_data->customer_id) {
                    $customer_id = $lims_sale_data->customer_id;
                }
                elseif($lims_pos_setting_data) {
                    $customer_id = $lims_pos_setting_data->customer_id;
                }
                else{
                    $customer_id = $lims_customer_list[0]->id ?? null;
                }
                
                foreach($lims_customer_list as $customer) {
                    $deposit[$customer->id] = $customer->deposit - $customer->expense;
                    $points[$customer->id] = $customer->points;
                }
                @endphp
                
                <!-- Hidden form fields for backend processing -->
                <div style="display: none;">
                                        <input type="text" name="created_at" class="form-control date" value="{{date($general_setting->date_format,strtotime('now'))}}"  />
                            @if(isset(auth()->user()->warehouse_id))
                            <input type="hidden" id="warehouse_id" name="warehouse_id" value="{{auth()->user()->warehouse_id}}" />
                            @else
                                    @php
                                    if(isset($lims_sale_data) && !empty($lims_sale_data) && $lims_sale_data->warehouse_id) {
                                        $warehouse_id = $lims_sale_data->warehouse_id;
                                    }
                                    elseif($lims_pos_setting_data) {
                                        $warehouse_id = $lims_pos_setting_data->warehouse_id;
                                    }
                                    else{
                                        $warehouse_id = $lims_warehouse_list[0]->id;
                                    }
                                    @endphp
                                    <select required id="warehouse_id" name="warehouse_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select warehouse...">
                                        @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                        @endforeach
                                    </select>
                            @endif
                            <x-validation-error fieldName="warehouse_id" />
                            @if(isset(auth()->user()->biller_id))
                            <input type="hidden" id="biller_id" name="biller_id" value="{{auth()->user()->biller_id}}" />
                            @else
                                    @php
                                    if(isset($lims_sale_data) && !empty($lims_sale_data) && $lims_sale_data->biller_id) {
                                        $biller_id = $lims_sale_data->biller_id;
                                    }
                                    elseif($lims_pos_setting_data) {
                                        $biller_id = $lims_pos_setting_data->biller_id;
                                    }
                                    else{
                                        $biller_id = $lims_biller_list[0]->id;
                                    }
                                    @endphp
                                    <select required id="biller_id" name="biller_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select Cashier...">
                                        @foreach($lims_biller_list as $biller)
                                        <option value="{{$biller->id}}" @if($biller->id == $biller_id) selected @endif>{{$biller->name . ' (' . $biller->company_name . ')'}}</option>
                                        @endforeach
                                    </select>
                            @endif
                    <select required name="customer_id" id="customer_id" class="selectpicker form-control" data-live-search="true" title="Select customer...">
                                            @foreach($lims_customer_list as $customer)
                                                <option value="{{$customer->id}}" @if($customer->id == $customer_id) selected @endif>{{$customer->name}} @if($customer->phone_number)({{$customer->phone_number}})@endif</option>
                                            @endforeach
                                        </select>
                                        <x-validation-error fieldName="customer_id" />
                            @if(in_array('restaurant',explode(',',$general_setting->modules)))
                                    @php
                                    if(isset($lims_sale_data) && !empty($lims_sale_data) && $lims_sale_data->service_id) {
                                        $service_id = $lims_sale_data->service_id;
                                    }
                                    @endphp
                                        <select required id="service_id" name="service_id" class="selectpicker form-control" title="Select service...">
                        <option value="1" @if(!empty($service_id) && $service_id == 1) selected @endif>{{__('db.Dine In')}}</option>
                        <option value="2" @if(!empty($service_id) && $service_id == 2) selected @endif>{{__('db.Take Away')}}</option>
                        <option value="3" @if(!empty($service_id) && $service_id == 3) selected @endif>{{__('db.Delivery')}}</option>
                                        </select>
                                        @php
                                        if(isset($lims_sale_data) && !empty($lims_sale_data) && !empty($lims_sale_data->table_id)) {
                                            $table_id = $lims_sale_data->table_id;
                                        }
                                        @endphp
                                        <select required id="table_id" name="table_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select table...">
                                            @foreach($lims_table_list as $table)
                                            <option value="{{$table->id}}" @if(!empty($table_id) && $table->id == $table_id) selected @endif>
                                                {{$table->name}} at {{$table->floor}} ( 👤 {{$table->number_of_person}})
                                            </option>
                                            @endforeach
                                        </select>
                                        @php
                                        if(isset($lims_sale_data) && !empty($lims_sale_data) && !empty($lims_sale_data->waiter_id)) {
                                            $waiter_id = $lims_sale_data->waiter_id;
                                        }
                                        @endphp
                                        <select required id="waiter_id" name="waiter_id" class="selectpicker form-control" title="Select waiter...">
                                            @if(auth()->user()->service_staff == 1)
                                            <option value="{{auth()->user()->id}}" selected >{{auth()->user()->name}}</option>
                                            @else
                                                @foreach($waiter_list as $waiter)
                                                <option value="{{$waiter->id}}" @if(!empty($waiter_id) && $waiter->id == $waiter_id) selected @endif>
                                                    {{$waiter->name}}
                                                </option>
                                                @endforeach
                                            @endif
                                        </select>
                            @endif
                    <input type="hidden" name="total_qty" value="0" />
                    <input type="hidden" name="total_discount" value="{{number_format(0, $general_setting->decimal, '.', '')}}" />
                    <input type="hidden" name="total_tax" value="{{number_format(0, $general_setting->decimal, '.', '')}}" />
                    <input type="hidden" name="total_price" value="{{number_format(0, $general_setting->decimal, '.', '')}}" />
                    <input type="hidden" name="item" value="0" />
                    <input type="hidden" name="order_tax" value="{{number_format(0, $general_setting->decimal, '.', '')}}" />
                    <input type="hidden" name="grand_total" value="{{number_format(0, $general_setting->decimal, '.', '')}}"/>
                    <input type="hidden" name="used_points" />
                    @if(in_array('restaurant',explode(',',$general_setting->modules)))
                    <input type="hidden" name="sale_status" value="5" />
                    @else
                    <input type="hidden" name="sale_status" value="1" />
                    @endif
                    <x-validation-error fieldName="sale_status" />
                    <input type="hidden" name="coupon_active">
                    <input type="hidden" name="coupon_id" value="">
                    <input type="hidden" name="coupon_discount" value="0"/>
                    <input type="hidden" name="pos" value="1" />
                    @if(isset($lims_sale_data) && !empty($lims_sale_data))
                    <input type="hidden" name="sale_id" value="{{$lims_sale_data->id}}" />
                    <input type="hidden" name="draft" value="1" />
                    @else
                    <input type="hidden" name="draft" value="0" />
                    @endif
                    <!-- Hidden totals for backend calculations -->
                    <div id="item" style="display: none;">0 (0)</div>
                    <div id="subtotal" style="display: none;">${{number_format(0, $general_setting->decimal, '.', '')}}</div>
                    <div id="coupon-text" style="display: none;">${{number_format(0, $general_setting->decimal, '.', '')}}</div>
                    <div id="tax" style="display: none;">${{number_format(0, $general_setting->decimal, '.', '')}}</div>
                    <div id="discount" style="display: none;">${{number_format(0, $general_setting->decimal, '.', '')}}</div>
                    <div id="grand-total" style="display: none;">${{number_format(0, $general_setting->decimal, '.', '')}}</div>
                    <div id="grand-total-m" style="display: none;">${{number_format(0, $general_setting->decimal, '.', '')}}</div>
                </div>
                <div style="height: 100%;">
                    <div class="collapse" id="moreOptions">
                        <div class="card card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <label>{{__('db.Sale Reference No')}}</label>
                                    <div class="form-group">
                                        <input type="text" id="reference-no" name="reference_no" class="form-control" placeholder="Type reference number"  />
                                    </div>
                                    <x-validation-error fieldName="reference_no" />
                                </div>
                                <div class="col-md-4">
                                    <label>{{__('db.Currency')}} & {{__('db.Exchange Rate')}}</label>
                                    <div class="form-group d-flex">
                                        <div class="input-group-prepend">
                                            <select name="currency_id" id="currency" class="form-control selectpicker" data-toggle="tooltip" title="" data-original-title="Sale currency">
                                                @foreach($currency_list as $currency_data)
                                                <option value="{{$currency_data->id}}" data-rate="{{$currency_data->exchange_rate}}">{{$currency_data->code}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <input class="form-control" type="text" id="exchange_rate" name="exchange_rate" value="{{$currency ? $currency->exchange_rate : '1.00'}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" data-toggle="tooltip" title="" data-original-title="currency exchange rate">i</span>
                                        </div>
                                    </div>
                                </div>
                                @foreach($custom_fields as $field)
                                @if(!$field->is_admin || \Auth::user()->role_id == 1)
                                <div class="{{'col-md-'.$field->grid_value}}">
                                    <div class="form-group">
                                        <label>{{$field->name}}</label>
                                        @if($field->type == 'text')
                                        <input type="text" name="{{str_replace(' ', '_', strtolower($field->name))}}" value="{{$field->default_value}}" class="form-control" @if($field->is_required){{'required'}}@endif>
                                        @elseif($field->type == 'number')
                                        <input type="number" name="{{str_replace(' ', '_', strtolower($field->name))}}" value="{{$field->default_value}}" class="form-control" @if($field->is_required){{'required'}}@endif>
                                        @elseif($field->type == 'textarea')
                                        <textarea rows="5" name="{{str_replace(' ', '_', strtolower($field->name))}}" value="{{$field->default_value}}" class="form-control" @if($field->is_required){{'required'}}@endif></textarea>
                                        @elseif($field->type == 'checkbox')
                                        <br>
                                        <?php $option_values = explode(",", $field->option_value); ?>
                                        @foreach($option_values as $value)
                                        <label>
                                            <input type="checkbox" name="{{str_replace(' ', '_', strtolower($field->name))}}[]" value="{{$value}}" @if($value==$field->default_value){{'checked'}}@endif @if($field->is_required){{'required'}}@endif> {{$value}}
                                        </label>
                                        &nbsp;
                                        @endforeach
                                        @elseif($field->type == 'radio_button')
                                        <br>
                                        <?php $option_values = explode(",", $field->option_value); ?>
                                        @foreach($option_values as $value)
                                        <label class="radio-inline">
                                            <input type="radio" name="{{str_replace(' ', '_', strtolower($field->name))}}" value="{{$value}}" @if($value==$field->default_value){{'checked'}}@endif @if($field->is_required){{'required'}}@endif> {{$value}}
                                        </label>
                                        &nbsp;
                                        @endforeach
                                        @elseif($field->type == 'select')
                                        <?php $option_values = explode(",", $field->option_value); ?>
                                        <select class="form-control" name="{{str_replace(' ', '_', strtolower($field->name))}}" @if($field->is_required){{'required'}}@endif>
                                            @foreach($option_values as $value)
                                            <option value="{{$value}}" @if($value==$field->default_value){{'selected'}}@endif>{{$value}}</option>
                                            @endforeach
                                        </select>
                                        @elseif($field->type == 'multi_select')
                                        <?php $option_values = explode(",", $field->option_value); ?>
                                        <select class="form-control" name="{{str_replace(' ', '_', strtolower($field->name))}}[]" @if($field->is_required){{'required'}}@endif multiple>
                                            @foreach($option_values as $value)
                                            <option value="{{$value}}" @if($value==$field->default_value){{'selected'}}@endif>{{$value}}</option>
                                            @endforeach
                                        </select>
                                        @elseif($field->type == 'date_picker')
                                        <input type="text" name="{{str_replace(' ', '_', strtolower($field->name))}}" value="{{$field->default_value}}" class="form-control date" @if($field->is_required){{'required'}}@endif>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @if($lims_pos_setting_data->is_table && !in_array('restaurant',explode(',',$general_setting->modules)))
                    <div class="col-12 pl-0 pr-0">
                        <div class="form-group">
                            <select required id="table_id" name="table_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select table...">
                                @foreach($lims_table_list as $table)
                                <option value="{{$table->id}}">{{$table->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif
                    <!-- Modern Cart Container -->
                     <div style="height:100%; display: flex; flex-direction: column; justify-content: space-between; margin-bottom: 10px">
                    <div class="pos-cart-container" style = "height:100%;">
                        <div class="pos-cart-header">
                            <div class="pos-cart-title">{{ trans('file.Purchased Items') }}</div>
                            </div>
                        <div class="pos-cart-table-header">
                            <div class="pos-cart-table-header-col name">{{ trans('file.Product Name') }} / ID</div>
                            <div class="pos-cart-table-header-col price">{{ trans('file.Price') }}</div>
                            <div class="pos-cart-table-header-col qty">{{ trans('file.Quantity') }}</div>
                            <div class="pos-cart-table-header-col subtotal">{{ trans('file.Subtotal') }}</div>
                        </div>
                        <div class="pos-cart-items" id="pos-cart-items">
                            <!-- Empty cart message -->
                            <div class="pos-cart-empty" id="pos-cart-empty">
                                <svg class="pos-cart-empty-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M3 6C3 5.80109 3.07902 5.61032 3.21967 5.46967C3.36032 5.32902 3.55109 5.25 3.75 5.25H20.25C20.4489 5.25 20.6397 5.32902 20.7803 5.46967C20.921 5.61032 21 5.80109 21 6C21 6.19891 20.921 6.38968 20.7803 6.53033C20.6397 6.67098 20.4489 6.75 20.25 6.75H3.75C3.55109 6.75 3.36032 6.67098 3.21967 6.53033C3.07902 6.38968 3 6.19891 3 6ZM3.75 12.75H10.5C10.6989 12.75 10.8897 12.671 11.0303 12.5303C11.171 12.3897 11.25 12.1989 11.25 12C11.25 11.8011 11.171 11.6103 11.0303 11.4697C10.8897 11.329 10.6989 11.25 10.5 11.25H3.75C3.55109 11.25 3.36032 11.329 3.21967 11.4697C3.07902 11.6103 3 11.8011 3 12C3 12.1989 3.07902 12.3897 3.21967 12.5303C3.36032 12.671 3.55109 12.75 3.75 12.75ZM12 17.25H3.75C3.55109 17.25 3.36032 17.329 3.21967 17.4697C3.07902 17.6103 3 17.8011 3 18C3 18.1989 3.07902 18.3897 3.21967 18.5303C3.36032 18.671 3.55109 18.75 3.75 18.75H12C12.1989 18.75 12.3897 18.671 12.5303 18.5303C12.671 18.3897 12.75 18.1989 12.75 18C12.75 17.8011 12.671 17.6103 12.5303 17.4697C12.3897 17.329 12.1989 17.25 12 17.25ZM22.2806 17.4694L20.3775 15.5625C20.8891 14.787 21.0947 13.8493 20.9543 12.9309C20.814 12.0125 20.3377 11.1789 19.6179 10.5916C18.898 10.0044 17.9857 9.70522 17.0579 9.75216C16.13 9.7991 15.2526 10.1888 14.5957 10.8457C13.9388 11.5026 13.5491 12.38 13.5022 13.3079C13.4552 14.2357 13.7544 15.148 14.3416 15.8679C14.9289 16.5877 15.7625 17.064 16.6809 17.2043C17.5993 17.3447 18.537 17.1391 19.3125 16.6275L21.2156 18.5306C21.3564 18.6714 21.5472 18.7504 21.7463 18.7504C21.9453 18.7504 22.1361 18.6714 22.2769 18.5306C22.4176 18.3899 22.4967 18.199 22.4967 18C22.4967 17.801 22.4176 17.6101 22.2769 17.4694H22.2806Z" fill="#049228"/>
                                </svg>
                                <div class="pos-cart-empty-title">{{ trans('file.Start adding items to the cart') }}</div>
                                <div class="pos-cart-empty-subtitle">{{ trans('file.Purchased items will appear here') }}</div>
                            </div>
                            <!-- Legacy table for functionality (hidden) -->
                            <div class="table-responsive transaction-list" style="display: none;">
                        <table id="myTable" class="table table-hover table-striped order-list table-fixed">
                            <thead class="d-none d-md-block">
                                <tr>
                                    <th class="col-sm-5 col-6">{{__('db.product')}}</th>
                                    <th class="col-sm-2">{{__('db.Price')}}</th>
                                    <th class="col-sm-3">{{__('db.Quantity')}}</th>
                                    <th class="col-sm-2">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-id">
                                @if(isset($lims_sale_data) && !empty($lims_sale_data))

                                @endif
                            </tbody>
                        </table>
                            </div>
                            <!-- Modern cart items will be rendered here via JavaScript -->
                        </div>
                        <div class="pos-cart-summary">
                            <div class="pos-summary-box">
                                <div class="pos-summary-label">Total</div>
                                <div class="pos-summary-value" id="pos-total-value">$0.00</div>
                            </div>
                            <div class="pos-summary-box">
                                <div class="pos-summary-label">Discount</div>
                                <div class="pos-summary-value" id="pos-discount-value">-$0.00</div>
                            </div>
                            <div class="pos-add-coupon-btn" id="add-coupon-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                                    <path d="M4.16675 10H15.8334" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10 4.1665V15.8332" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Add Coupon</span>
                            </div>
                            <div class="pos-summary-box">
                                <div class="pos-summary-label">Tax</div>
                                <div class="pos-summary-value" id="pos-tax-value">$0.00</div>
                            </div>
                        </div>
                    </div>
                    <div>
                    <div class="pos-action-buttons">
                        <div class="pos-action-card" id="recent-transactions-btn" data-toggle="modal" data-target="#recentTransaction">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                                <path d="M13.3333 5.83317H6.66663" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.4416 9.16667H6.66663" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.33337 15.9925V3.33333C3.33337 2.87333 3.70671 2.5 4.16671 2.5H15.8334C16.2934 2.5 16.6667 2.87333 16.6667 3.33333V15.9925C16.6667 16.3025 16.3409 16.5033 16.0634 16.365L14.4442 15.555L12.4084 16.5733C12.2909 16.6317 12.1534 16.6317 12.0359 16.5733L10 15.5558L7.96421 16.5742C7.84671 16.6325 7.70921 16.6325 7.59171 16.5742L5.55587 15.5558L3.93671 16.3658C3.65921 16.5033 3.33337 16.3025 3.33337 15.9925Z" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10.8333 12.5002H6.66663" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="pos-action-card-title">{{ trans('file.See Recent Transactions') }}</div>
                            <div class="pos-action-card-subtitle" id="held-transactions-count">0 {{ trans('file.Held Transaction') }}</div>
                        </div>
                        <div class="pos-action-card" id="print-last-receipt-btn" href="{{route('sales.printLastReciept')}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                                <path d="M5.83569 6.66938V3.33466C5.83569 2.87423 6.20894 2.50098 6.66937 2.50098H13.3388C13.7992 2.50098 14.1725 2.87423 14.1725 3.33466V6.66938" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.8357 14.1726H4.16834C3.24748 14.1726 2.50098 13.4261 2.50098 12.5052V8.33679C2.50098 7.41594 3.24748 6.66943 4.16834 6.66943H15.8399C16.7607 6.66943 17.5072 7.41594 17.5072 8.33679V9.17048" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.83569 9.17026H6.66937" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9.17042 17.5072H6.66937C6.20894 17.5072 5.83569 17.1339 5.83569 16.6735V11.6714H9.17042" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M17.2422 17.2422C15.7771 18.7073 13.4018 18.7073 11.9367 17.2422C10.4716 15.7771 10.4716 13.4018 11.9367 11.9367C13.4018 10.4716 15.7771 10.4716 17.2422 11.9367C17.9458 12.6402 18.341 13.5945 18.341 14.5895C18.341 15.5844 17.9458 16.5387 17.2422 17.2422V17.2422" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.5056 13.5174H15.5898" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.5032 15.6615H15.5874" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="pos-action-card-title">{{ trans('file.Print Last Receipt') }}</div>
                            <div class="pos-action-card-subtitle" id="last-order-number">#ORD-0000</div>
                        </div>
                        <div class="pos-action-card" id="register-details-btn-modern">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                                <path d="M14.5833 17.0835L13.3333 15.8335L14.5833 14.5835" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.3333 15.8335H15.8333C16.7537 15.8335 17.4999 15.0873 17.4999 14.1668V13.3335" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.41675 2.9165L6.66675 4.1665L5.41675 5.4165" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.66667 4.1665H4.16667C3.24619 4.1665 2.5 4.9127 2.5 5.83317V6.6665" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5 12.5C5 13.4205 5.74619 14.1667 6.66667 14.1667C7.58714 14.1667 8.33333 13.4205 8.33333 12.5" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="2.5" y="10" width="8.33333" height="7.5" rx="2.08333" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.6667 5C11.6667 5.92047 12.4129 6.66667 13.3334 6.66667C14.2539 6.66667 15.0001 5.92047 15.0001 5" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9.16675 7.5V4.58333C9.16675 3.43274 10.0995 2.5 11.2501 2.5H15.4167C16.5673 2.5 17.5001 3.43274 17.5001 4.58333V7.91667C17.5001 8.4692 17.2806 8.9991 16.8899 9.38981C16.4992 9.78051 15.9693 10 15.4167 10H13.3334" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="pos-action-card-title">{{ trans('file.See Cash Register Details') }}</div>
                        </div>
                        <div class="pos-action-card" id="today-sale-profit-btn-modern">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                                <path d="M5.83325 9.16667H9.16659" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.24992 2.5V5" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.7499 2.5V5" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M7.5 17.5H5C3.61929 17.5 2.5 16.3807 2.5 15V6.25C2.5 4.86929 3.61929 3.75 5 3.75H15C16.3807 3.75 17.5 4.86929 17.5 6.25V9.16667" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10.4167 14.1665H12.0833C12.3135 14.1665 12.5 14.3531 12.5 14.5832V17.4998H10V14.5832C10 14.3531 10.1865 14.1665 10.4167 14.1665Z" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12.9167 10.8335H14.5833C14.8135 10.8335 15 11.02 15 11.2502V17.5002H12.5V11.2502C12.5 11.02 12.6865 10.8335 12.9167 10.8335Z" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M15.4167 12.5H17.0833C17.3135 12.5 17.5 12.6865 17.5 12.9167V17.5H15V12.9167C15 12.6865 15.1865 12.5 15.4167 12.5Z" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.83325 12.5002H6.66659" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="pos-action-card-title">{{ trans('file.See Today\'s Sale & Profit') }}</div>
                        </div>
                    </div>
                    <button type="button" class="pos-action-toggle-btn" id="pos-action-toggle-btn" aria-label="Toggle action buttons">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 12.5L10 7.5L15 12.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="pos-action-buttons-row">
                        <div class="pos-hold-btn" id="draft-btn-modern">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                                <path d="M5 4.99984C5 4.77882 5.0878 4.56686 5.24408 4.41058C5.40036 4.2543 5.61232 4.1665 5.83333 4.1665H7.5C7.72101 4.1665 7.93298 4.2543 8.08926 4.41058C8.24554 4.56686 8.33333 4.77882 8.33333 4.99984V14.9998C8.33333 15.2209 8.24554 15.4328 8.08926 15.5891C7.93298 15.7454 7.72101 15.8332 7.5 15.8332H5.83333C5.61232 15.8332 5.40036 15.7454 5.24408 15.5891C5.0878 15.4328 5 15.2209 5 14.9998V4.99984Z" stroke="#CA8A04" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.6667 4.99984C11.6667 4.77882 11.7545 4.56686 11.9107 4.41058C12.067 4.2543 12.279 4.1665 12.5 4.1665H14.1667C14.3877 4.1665 14.5996 4.2543 14.7559 4.41058C14.9122 4.56686 15 4.77882 15 4.99984V14.9998C15 15.2209 14.9122 15.4328 14.7559 15.5891C14.5996 15.7454 14.3877 15.8332 14.1667 15.8332H12.5C12.279 15.8332 12.067 15.7454 11.9107 15.5891C11.7545 15.4328 11.6667 15.2209 11.6667 14.9998V4.99984Z" stroke="#CA8A04" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>{{ trans('file.Hold') }}</span>
                        </div>
                        <div class="pos-cancel-btn" id="cancel-btn-modern" onclick="return confirmCancel()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                                <path d="M16.0668 15.1827C16.1249 15.2407 16.1709 15.3097 16.2024 15.3855C16.2338 15.4614 16.25 15.5427 16.25 15.6249C16.25 15.707 16.2338 15.7883 16.2024 15.8642C16.1709 15.94 16.1249 16.009 16.0668 16.067C16.0087 16.1251 15.9398 16.1712 15.8639 16.2026C15.7881 16.234 15.7067 16.2502 15.6246 16.2502C15.5425 16.2502 15.4612 16.234 15.3853 16.2026C15.3094 16.1712 15.2405 16.1251 15.1824 16.067L9.99962 10.8835L4.8168 16.067C4.69953 16.1843 4.54047 16.2502 4.37462 16.2502C4.20876 16.2502 4.0497 16.1843 3.93243 16.067C3.81515 15.9498 3.74927 15.7907 3.74927 15.6249C3.74927 15.459 3.81515 15.2999 3.93243 15.1827L9.11602 9.99986L3.93243 4.81705C3.81515 4.69977 3.74927 4.54071 3.74927 4.37486C3.74927 4.20901 3.81515 4.04995 3.93243 3.93267C4.0497 3.8154 4.20876 3.74951 4.37462 3.74951C4.54047 3.74951 4.69953 3.8154 4.8168 3.93267L9.99962 9.11627L15.1824 3.93267C15.2997 3.8154 15.4588 3.74951 15.6246 3.74951C15.7905 3.74951 15.9495 3.8154 16.0668 3.93267C16.1841 4.04995 16.25 4.20901 16.25 4.37486C16.25 4.54071 16.1841 4.69977 16.0668 4.81705L10.8832 9.99986L16.0668 15.1827Z" fill="#B22E23"/>
                            </svg>
                            <span>{{ trans('file.Cancel') }}</span>
                        </div>
                    </div>
                                    </div>
                                    </div>
                    <div class="row" style="display: none;">
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="hidden" name="total_qty" value="0" />
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="hidden" name="total_discount" value="{{number_format(0, $general_setting->decimal, '.', '')}}" />
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="hidden" name="total_tax" value="{{number_format(0, $general_setting->decimal, '.', '')}}" />
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="hidden" name="total_price" value="{{number_format(0, $general_setting->decimal, '.', '')}}" />
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="hidden" name="item" value="0" />
                                <input type="hidden" name="order_tax" value="{{number_format(0, $general_setting->decimal, '.', '')}}" />
                            </div>
                            <x-validation-error fieldName="item" />
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="hidden" name="grand_total" value="{{number_format(0, $general_setting->decimal, '.', '')}}"/>
                                <input type="hidden" name="used_points" />

                                @if(in_array('restaurant',explode(',',$general_setting->modules)))
                                <input type="hidden" name="sale_status" value="5" />
                                @else
                                <input type="hidden" name="sale_status" value="1" />
                                @endif
                                <x-validation-error fieldName="sale_status" />

                                <input type="hidden" name="coupon_active">
                                <input type="hidden" name="coupon_id" value="">
                                <input type="hidden" name="coupon_discount" value="0"/>

                                <input type="hidden" name="pos" value="1" />

                                @if(isset($lims_sale_data) && !empty($lims_sale_data))
                                <input type="hidden" name="sale_id" value="{{$lims_sale_data->id}}" />
                                <input type="hidden" name="draft" value="1" />
                                @else
                                <input type="hidden" name="draft" value="0" />
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <style>
                    /* Ensure grand total sits flush with payment options */
                    .payment-amount { margin-bottom: 0 !important; }
                    .payment-options { margin-top: 0 !important; }
                </style>
                <!-- <div class="payment-options">
                    <div class="column-5 more-payment-options">
                        <div class="btn-group dropup">
                            <button type="button" class="btn btn-primary btn-custom  dropdown-toggle d-md-none" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-cube"></i> Pay <span id="grand-total-m"></span>
                            </button>
                            <div class="">
                                @if(in_array("cash",$options))
                                <div class="column-5">
                                    <button style="background: #4CAF50" type="button" class="btn btn-sm btn-custom payment-btn" data-toggle="modal" data-target="#add-payment" id="cash-btn"><i class="fa fa-money"></i> {{__('db.Cash')}}</button>
                                </div>
                                @endif
                                <div class="column-5">
                                    <button style="background: #2196F3" type="button" class="btn btn-sm btn-custom" id="card-qr-btn"><i class="fa fa-credit-card"></i> Card/QR</button>
                                </div>
                                @if(in_array("card",$options))
                                <button style="display:none;" type="button" class="btn btn-sm btn-custom payment-btn" data-toggle="modal" data-target="#add-payment" id="credit-card-btn"></button>
                                @endif
                                @if($powertranz_config['is_configured'])
                                <button style="display:none;" type="button" class="btn btn-sm btn-custom payment-btn" id="qr-payment-btn"></button>
                                @else
                                <button style="display:none;" type="button" class="btn btn-sm btn-custom payment-btn" id="qr-payment-btn" title="Click to configure Powertranz settings in General Settings"></button>
                                @endif
                                {{-- @if(in_array("paypal",$options) && $lims_pos_setting_data && (strlen($lims_pos_setting_data->paypal_live_api_username)>0) && (strlen($lims_pos_setting_data->paypal_live_api_password)>0) && (strlen($lims_pos_setting_data->paypal_live_api_secret)>0))
                                <div class="column-5">
                                    <button style="background-color: #213170" type="button" class="btn btn-sm btn-block btn-custom payment-btn" data-toggle="modal" data-target="#add-payment" id="paypal-btn"><i class="fa fa-paypal"></i> {{__('db.PayPal')}}</button>
                                </div>
                                @endif --}}
                                </div>
                                </div>
                    </div>
                    <div class="column-5">
                        <button style="background-color: #FFA000" type="button" class="btn btn-sm btn-custom" id="draft-btn"><i class="dripicons-flag"></i>&nbsp;Hold</button>
                    </div>
                    <div class="column-5">
                        <button style="background-color: #D32F2F;" type="button" class="btn btn-sm btn-custom" id="cancel-btn" onclick="return confirmCancel()"><i class="fa fa-close"></i> {{__('db.Cancel')}}</button>
                    </div>
                    <div class="column-5">
                        <button style="background-color: #FBC02D;" type="button" class="btn btn-sm btn-custom" data-toggle="modal" data-target="#recentTransaction"><i class="dripicons-clock"></i> Latest Transactions</button>
                    </div>
                    <?php
                        $fixed_methods = ['cash', 'card', 'cheque', 'gift_card', 'deposit', 'pesapal'];
                        $payment_methods = explode(',', $lims_pos_setting_data->payment_options);

                        $payment_methods = array_diff($payment_methods, $fixed_methods);
                        $payment_methods = array_values($payment_methods);
                    ?>
                </div> -->

                <!-- Hidden Legacy Payment Buttons (triggered by modern UI) -->
                <div style="display: none;">
                    @if(in_array("cash",$options))
                    <button type="button" class="btn btn-sm btn-custom payment-btn" data-toggle="modal" data-target="#add-payment" id="cash-btn"></button>
                    @endif
                    <button type="button" class="btn btn-sm btn-custom" id="card-qr-btn"></button>
                    @if(in_array("card",$options))
                    <button type="button" class="btn btn-sm btn-custom payment-btn" data-toggle="modal" data-target="#add-payment" id="credit-card-btn"></button>
                    @endif
                    @if($powertranz_config['is_configured'])
                    <button type="button" class="btn btn-sm btn-custom payment-btn" id="qr-payment-btn"></button>
                    @else
                    <button type="button" class="btn btn-sm btn-custom payment-btn" id="qr-payment-btn" title="Click to configure Powertranz settings in General Settings"></button>
                    @endif
                    @if(in_array("deposit",$options))
                    <button type="button" class="btn btn-sm btn-custom payment-btn" data-toggle="modal" data-target="#add-payment" id="deposit-btn"></button>
                    @endif
                    @if(in_array("gift_card",$options))
                    <button type="button" class="btn btn-sm btn-custom payment-btn" data-toggle="modal" data-target="#add-payment" id="gift-card-btn"></button>
                    @endif
                    @if(in_array("cheque",$options))
                    <button type="button" class="btn btn-sm btn-custom payment-btn" data-toggle="modal" data-target="#add-payment" id="cheque-btn"></button>
                    @endif
                    @if($lims_reward_point_setting_data && $lims_reward_point_setting_data->is_active)
                    <button type="button" class="btn btn-sm btn-custom payment-btn" data-toggle="modal" data-target="#add-payment" id="point-btn"></button>
                    @endif
                    <button type="button" class="btn btn-sm btn-custom" id="draft-btn"></button>
                    <button type="button" class="btn btn-sm btn-custom" id="cancel-btn" onclick="return confirmCancel()"></button>
                </div>

                <!-- Powertranz Configuration Modal -->
                <div id="powertranz-config-modal" tabindex="-1" role="dialog" aria-labelledby="powertranzConfigModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="powertranzConfigModalLabel">
                                    <i class="fa fa-cog"></i> {{__('db.Powertranz Configuration Required')}}
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <i class="fa fa-info-circle"></i> 
                                    <strong>{{__('db.QR Payment is not available')}}</strong> {{__('db.because Powertranz payment gateway is not configured')}}.
                                </div>
                                <p><strong>{{__('db.Please configure the following Powertranz settings in General Settings')}}:</strong></p>
                                <ul class="list-unstyled">
                                    <li><i class="fa fa-check-circle text-muted"></i> {{__('db.Powertranz ID')}}</li>
                                    <li><i class="fa fa-check-circle text-muted"></i> {{__('db.Powertranz Password')}}</li>
                                    <li><i class="fa fa-check-circle text-muted"></i> {{__('db.Hosted Page PageSet')}}</li>
                                    <li><i class="fa fa-check-circle text-muted"></i> {{__('db.Page Name')}}</li>
                                    <li><i class="fa fa-check-circle text-muted"></i> {{__('db.Additional Details')}}</li>
                                </ul>
                                <p class="text-muted">{{__('db.Once configured, the QR Payment option will be enabled for processing payments')}}.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="fa fa-times"></i> {{__('db.Cancel')}}
                                </button>
                                <a href="{{ route('setting.general') }}" target="_blank" class="btn btn-primary">
                                    <i class="fa fa-cog"></i> {{__('db.Go to General Settings')}}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Markup Input Modal -->
                <div id="markup-input-modal" tabindex="-1" role="dialog" aria-labelledby="markupModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog" style="max-width: 450px;">
                        <div class="modal-content" style="display: flex; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 16px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); overflow: hidden;">
                            <!-- Header -->
                            <div class="modal-header align-items-center" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <h5 id="markupModalLabel" class="modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">
                                    Add Markup
                                </h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; opacity: 1;">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                            <!-- Body -->
                            <div class="modal-body" style="display: flex; padding: 24px; flex-direction: column; align-items: flex-start; gap: 16px; align-self: stretch;">
                                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch;">
                                    <label for="markup-product-name" style="color: var(--Greyscale-600, #4B5563); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.14px;">
                                        Product
                                    </label>
                                    <div id="markup-product-name" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: 150%; letter-spacing: -0.16px;">
                                        <!-- Product name will be inserted here -->
                                    </div>
                                </div>
                                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch;">
                                    <label for="markup-amount-input" style="color: var(--Greyscale-600, #4B5563); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.14px;">
                                        Markup Amount ($)
                                    </label>
                                    <input type="number" id="markup-amount-input" step="0.01" min="0" class="form-control" placeholder="0.00" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); background: var(--Greyscale-0, #FFF); font-family: Geist, sans-serif; font-size: 16px; color: var(--Greyscale-900, #030712);">
                                    <div id="markup-current-info" style="color: var(--Greyscale-500, #6B7280); font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px; margin-top: 4px;">
                                        <!-- Current markup info will be inserted here -->
                                    </div>
                                </div>
                                <div style="color: var(--Greyscale-500, #6B7280); font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">
                                    Enter 0 to remove markup.
                                </div>
                            </div>
                            <!-- Footer -->
                            <div class="modal-footer" style="display: flex; padding: 16px 24px 24px 24px; justify-content: flex-end; align-items: center; gap: 12px; align-self: stretch; border-top: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="padding: 10px 20px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); background: var(--Greyscale-0, #FFF); color: var(--Greyscale-700, #374151); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; cursor: pointer;">
                                    Cancel
                                </button>
                                <button type="button" id="markup-save-btn" class="btn btn-primary" style="padding: 10px 20px; border-radius: 8px; border: none; background: var(--Primary-500---Base, #2D71F8); color: var(--Greyscale-0, #FFF); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; cursor: pointer;">
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- payment modal - redesigned for Cash (Figma: Pop Up Modal / Payment - Cash) -->
                <div id="add-payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog" style="max-width: 520px;">
                        <div class="modal-content" style="display: flex; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 16px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); overflow: hidden;">
                            <!-- Header -->
                            <div class="modal-header align-items-center" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <h5 id="exampleModalLabel" class="modal-title payment-modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">
                                    Complete Payment - Cash
                                </h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; opacity: 1;">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>

                            <!-- Body -->
                            <div class="modal-body" style="display: flex; flex-direction: column; align-items: stretch; align-self: stretch; padding: 0;">
                                <!-- TOTAL row -->
                                <div style="display: flex; padding: 24px 24px 16px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; text-transform: uppercase;">
                                        TOTAL
                                    </span>
                                    <span class="total_payable" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.4px;">
                                        $0.00
                                    </span>
                                </div>

                                <!-- Cash received & keypad section -->
                                <div style="display: flex; flex-direction: column; gap: 20px; padding: 24px; align-self: stretch;">
                                    <!-- Keep existing fields for compatibility but visually adapt -->
                                    <div id="payment-select-row">
                                        <div class="row">
                                            <!-- Hidden by default; used for non-cash/payment options logic -->
                                            <div class="col-md-3 col-6 mt-1 paying-amount-container d-none">
                                                <label style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">
                                                    <i class="fa fa-money-bill-wave mr-1"></i> {{__('db.Paying Amount')}} *
                                                </label>
                                                <input type="text" name="paid_amount[]" value="0" class="form-control paid_amount numkey" step="any">
                                            </div>
                                            <div class="col-md-3 col-6 mt-1 d-none">
                                                <input type="hidden" name="paid_by_id[]">
                                                <label style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">
                                                    <i class="fa fa-wallet mr-1"></i> {{__('db.Paid By')}}
                                                </label>
                                                <select name="paid_by_id_select[]" class="form-control selectpicker">
                                                    @if(in_array("cash",$options))
                                                    <option value="1">Cash</option>
                                                    @endif
                                                    @if(in_array("gift_card",$options))
                                                    <option value="2">Gift Card</option>
                                                    @endif
                                                    @if(in_array("card",$options))
                                                    <option value="3">Credit Card</option>
                                                    @endif
                                                    @if(in_array("cheque",$options))
                                                    <option value="4">Cheque</option>
                                                    @endif
                                                    @if(in_array("deposit",$options))
                                                    <option value="6">Deposit</option>
                                                    @endif
                                                    @if($lims_reward_point_setting_data && $lims_reward_point_setting_data->is_active)
                                                    <option value="7">Points</option>
                                                    @endif
                                                </select>
                                            </div>
                                            <!-- Cash Received main field -->
                                            <div class="col-12 mt-1 cash-received-container">
                                                <label id="received-paying" style="display: block; margin-bottom: 8px; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">
                                                    {{__('db.Cash Received')}} *
                                                </label>
                                                <input type="text" name="paying_amount[]" class="form-control paying_amount numkey" required step="any" style="height: 68px; padding: 16px 24px; text-align: right; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03); font-family: Geist, sans-serif; font-size: 24px; font-weight: 500; letter-spacing: -0.48px; color: var(--Greyscale-900, #030712);">
                                            </div>
                                        </div>

                                        <!-- Numeric keypad -->
                                        <div class="payment-keypad mt-3" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: flex-start;">
                                            @php
                                                $keys = ['1','2','3','4','5','6','7','8','9','00','0','back'];
                                            @endphp
                                            @foreach($keys as $key)
                                                <button type="button"
                                                        class="btn btn-light payment-key-btn"
                                                        data-key="{{$key}}"
                                                        style="flex: 0 0 calc(33.333% - 8px); height: 68px; padding: 20px; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: #FFFFFF; display: flex; align-items: center; justify-content: center; font-family: Geist, sans-serif; font-size: 24px; font-weight: 500; letter-spacing: -0.48px; color: #00081D;">
                                                    @if($key === 'back')
                                                        <i class="fa fa-long-arrow-left" aria-hidden="true"></i>
                                                    @else
                                                        {{$key}}
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Notes (kept for compatibility, visually de-emphasized) -->
                                    <div class="row mt-3">
                                        <div class="form-group col-md-12">
                                            <label style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">
                                                <i class="fa fa-sticky-note mr-1"></i> Notes
                                            </label>
                                            <textarea id="payment_note" rows="2" class="form-control" name="payment_note" style="border-radius: 8px; border: 1px solid var(--Greyscale-100, #E5E7EB);"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden legacy summary (values still updated in JS) -->
                                <div class="d-none">
                                    <p class="total_paying">$0.00</p>
                                    <p class="change">$0.00</p>
                                    <p class="due">$0.00</p>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="modal-footer" style="display: flex; padding: 24px; align-items: center; align-self: stretch; border-top: 1px solid var(--Greyscale-100, #E5E7EB); margin-top: 0;">
                                <button id="submit-btn" type="button" class="btn payment-submit-btn" style="display: flex; height: 48px; padding: 12px 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid var(--Primary-500---Base, #2D71F8); background: var(--Primary-500---Base, #2D71F8); color: var(--Greyscale-0, #FFF); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; cursor: pointer; box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.30), 0px 5px 2px 0px rgba(16, 24, 40, 0.05);">
                                    Complete Order
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card/QR selection modal - redesigned (Figma) -->
                <div id="card-qr-modal" tabindex="-1" role="dialog" aria-labelledby="cardQrLabel" aria-hidden="true" data-backdrop="true" data-keyboard="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog" style="max-width: 519px;">
                        <div class="modal-content" style="display: flex; flex-direction: column; align-items: center; flex-shrink: 0; border-radius: 16px; background: var(--Greyscale-0, #FFF);">
                            <!-- Header -->
                            <div class="modal-header align-items-center" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <h5 id="cardQrLabel" class="modal-title" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">
                                    Complete Payment - QR/Card
                                </h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; opacity: 1;">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>

                            <!-- Body with payment options -->
                            <div class="modal-body" style="display: flex; padding: 24px; flex-direction: row; align-items: flex-start; gap: 16px; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <!-- QR Option -->
                                <button type="button" class="btn payment-option-btn" id="choose-qr" style="display: flex; height: 149px; padding: 20px; flex-direction: column; justify-content: center; align-items: center; gap: 8px; flex: 1 1 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); cursor: pointer; transition: all 0.2s ease;">
                                    <div style="display: flex; width: 40px; height: 40px; justify-content: center; align-items: center; flex-shrink: 0;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10 9.99805H16.6667V16.6647H10V9.99805Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10 23.334H16.6667V30.0007H10V23.334Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M30 16.668H23.3333V10.0013H30V16.668Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M26.7255 26.6084C26.7581 26.6409 26.7581 26.6937 26.7255 26.7262C26.693 26.7588 26.6402 26.7588 26.6077 26.7262C26.5751 26.6937 26.5751 26.6409 26.6077 26.6084C26.6402 26.5758 26.693 26.5758 26.7255 26.6084" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M23.3925 23.2744C23.425 23.307 23.425 23.3597 23.3925 23.3923C23.36 23.4248 23.3072 23.4248 23.2747 23.3923C23.2421 23.3597 23.2421 23.307 23.2747 23.2744C23.3072 23.2419 23.36 23.2419 23.3925 23.2744" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M23.3925 29.9404C23.425 29.973 23.425 30.0257 23.3925 30.0583C23.36 30.0908 23.3072 30.0908 23.2747 30.0583C23.2421 30.0257 23.2421 29.973 23.2747 29.9404C23.3072 29.9079 23.36 29.9079 23.3925 29.9404" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M30.059 29.9404C30.0916 29.973 30.0916 30.0257 30.059 30.0583C30.0265 30.0908 29.9737 30.0908 29.9412 30.0583C29.9086 30.0257 29.9086 29.973 29.9412 29.9404C29.9737 29.9079 30.0265 29.9079 30.059 29.9404" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M35.8336 13.296V7.49935C35.8336 5.65768 34.3419 4.16602 32.5003 4.16602H26.7036" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M13.2967 4.16602L7.50008 4.16602C5.65841 4.16602 4.16675 5.65768 4.16675 7.49935L4.16675 13.296" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M4.16675 26.7051V32.5017C4.16675 34.3434 5.65841 35.8351 7.50008 35.8351H13.2967" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M26.7036 35.8351H32.5003C34.3419 35.8351 35.8336 34.3434 35.8336 32.5017V26.7051" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M30.059 23.2744C30.0916 23.307 30.0916 23.3597 30.059 23.3923C30.0265 23.4248 29.9737 23.4248 29.9412 23.3923C29.9086 23.3597 29.9086 23.307 29.9412 23.2744C29.9737 23.2419 30.0265 23.2419 30.059 23.2744" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <span style="align-self: stretch; color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.14px;">
                                        QR
                                    </span>
                                </button>

                                <!-- Tap-to-Pay Option -->
                                <!-- <button type="button" class="btn payment-option-btn" id="choose-card" style="display: flex; height: 149px; padding: 20px; flex-direction: column; justify-content: center; align-items: center; gap: 8px; align-self: stretch; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); cursor: pointer; transition: all 0.2s ease;">
                                    <div style="display: flex; width: 40px; height: 40px; justify-content: center; align-items: center; flex-shrink: 0;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="41" height="41" viewBox="0 0 41 41" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M16.8589 18.3418H23.1582C24.9999 18.3418 26.4929 19.8348 26.4929 21.6765V33.348C26.4929 35.1898 24.9999 36.6828 23.1582 36.6828H16.8589C15.0172 36.6828 13.5242 35.1898 13.5242 33.348V21.6765C13.5242 19.8348 15.0172 18.3418 16.8589 18.3418Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M18.7576 32.9294H21.2586" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M15.0061 10.4083C16.3326 9.08141 18.132 8.33594 20.0082 8.33594C21.8844 8.33594 23.6838 9.08141 25.0103 10.4083" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M17.5076 13.744C18.8891 12.3633 21.1281 12.3633 22.5097 13.744" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M13.5238 22.5103H11.6714C9.82968 22.5103 8.33667 21.0173 8.33667 19.1756L8.33667 5.83668C8.33667 3.99496 9.82968 2.50195 11.6714 2.50195L28.345 2.50195C30.1867 2.50195 31.6797 3.99496 31.6797 5.83668V19.1756C31.6797 21.0173 30.1867 22.5103 28.345 22.5103H26.4926" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <span style="align-self: stretch; color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.14px;">
                                        Tap-to-Pay
                                    </span>
                                </button> -->

                                <!-- Offline Terminal Option -->
                                <button type="button" class="btn payment-option-btn" id="choose-offline-terminal" style="display: flex; height: 149px; padding: 20px; flex-direction: column; justify-content: center; align-items: center; gap: 8px; flex: 1 1 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); cursor: pointer; transition: all 0.2s ease;">
                                    <div style="display: flex; width: 40px; height: 40px; justify-content: center; align-items: center; flex-shrink: 0;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                            <path d="M25 14.9993L5 14.9993" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M11.6667 6.66602H8.33333C6.49167 6.66602 5 8.15768 5 9.99935L5 33.3327C5 35.1744 6.49167 36.666 8.33333 36.666H21.6667C23.5083 36.666 25 35.1744 25 33.3327V9.99935C25 8.15768 23.5083 6.66602 21.6667 6.66602H18.3333" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M25 21.7181H5" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.6665 3.33203L18.3332 3.33203V9.9987H11.6665V3.33203Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M9.99867 26.389C9.84533 26.389 9.72033 26.514 9.722 26.6673C9.722 26.8207 9.847 26.9457 10.0003 26.9457C10.1537 26.9457 10.2787 26.8207 10.2787 26.6673C10.2787 26.514 10.1537 26.389 9.99867 26.389" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M14.9987 26.389C14.8453 26.389 14.7203 26.514 14.722 26.6673C14.722 26.8207 14.847 26.9457 15.0003 26.9457C15.1537 26.9457 15.2787 26.8207 15.2787 26.6673C15.2787 26.514 15.1537 26.389 14.9987 26.389" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M19.9987 31.389C19.8453 31.389 19.7203 31.514 19.722 31.6673C19.722 31.8207 19.847 31.9457 20.0003 31.9457C20.1537 31.9457 20.2787 31.8207 20.2787 31.6673C20.2787 31.514 20.1537 31.389 19.9987 31.389" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M9.99867 31.389C9.84533 31.389 9.72033 31.514 9.722 31.6673C9.722 31.8207 9.847 31.9457 10.0003 31.9457C10.1537 31.9457 10.2787 31.8207 10.2787 31.6673C10.2787 31.514 10.1537 31.389 9.99867 31.389" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M14.9987 31.389C14.8453 31.389 14.7203 31.514 14.722 31.6673C14.722 31.8207 14.847 31.9457 15.0003 31.9457C15.1537 31.9457 15.2787 31.8207 15.2787 31.6673C15.2787 31.514 15.1537 31.389 14.9987 31.389" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M25 15H33.3333C34.2533 15 35 15.7467 35 16.6667V25C35 25.92 34.2533 26.6667 33.3333 26.6667H25" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M25 20.0013H35" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M19.9987 26.389C19.8453 26.389 19.7203 26.514 19.722 26.6673C19.722 26.8207 19.847 26.9457 20.0003 26.9457C20.1537 26.9457 20.2787 26.8207 20.2787 26.6673C20.2787 26.514 20.1537 26.389 19.9987 26.389" stroke="black" stroke-width="1.72372" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <span style="align-self: stretch; color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.14px;">
                                        Offline Terminal
                                    </span>
                                </button>
                            </div>

                            <!-- Footer with Grand Total -->
                            <div class="modal-footer" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-radius: 8px; border: 1px solid var(--Greyscale-100, #E5E7EB); margin: 0; border-top: none;">
                                <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                    GRAND TOTAL
                                </span>
                                <span id="card-qr-grand-total" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.4px;">
                                    $0.00
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    .payment-option-btn:hover {
                        background: var(--Greyscale-50, #F3F4F6) !important;
                        border-color: var(--Greyscale-200, #E5E7EB) !important;
                    }
                    .payment-option-btn:active {
                        transform: scale(0.98);
                    }
                    
                    /* Responsive calculator/keypad container for desktop */
                    @media (min-width: 768px) {
                        #add-payment .modal-dialog {
                            max-height: calc(100vh - 40px);
                            display: flex;
                            flex-direction: column;
                        }
                        
                        #add-payment .modal-content {
                            max-height: calc(100vh - 40px);
                            display: flex;
                            flex-direction: column;
                            overflow: hidden;
                        }
                        
                        #add-payment .modal-body {
                            overflow-y: auto;
                            overflow-x: hidden;
                            flex: 1 1 auto;
                            max-height: calc(100vh - 200px);
                        }
                        
                        /* Adjust keypad container to fit within available space */
                        #add-payment .payment-keypad {
                            max-height: calc(100vh - 450px);
                            overflow-y: auto;
                            overflow-x: hidden;
                        }
                        
                        /* Reduce all elements if viewport is small - 900px and below */
                        @media (max-height: 900px) {
                            #add-payment .modal-dialog {
                                max-width: 460px !important;
                            }
                            
                            #add-payment .modal-header {
                                padding: 16px 20px !important;
                            }
                            
                            #add-payment .modal-title {
                                font-size: 16px !important;
                            }
                            
                            #add-payment .modal-body > div:first-child {
                                padding: 16px 20px 12px !important;
                            }
                            
                            #add-payment .modal-body > div:first-child span {
                                font-size: 14px !important;
                            }
                            
                            #add-payment .total_payable {
                                font-size: 18px !important;
                            }
                            
                            #add-payment .modal-body > div:nth-child(2) {
                                padding: 16px 20px !important;
                                gap: 12px !important;
                            }
                            
                            #add-payment .cash-received-container label {
                                font-size: 13px !important;
                                margin-bottom: 6px !important;
                            }
                            
                            #add-payment .cash-received-container input {
                                height: 56px !important;
                                font-size: 20px !important;
                                padding: 12px 20px !important;
                            }
                            
                            #add-payment .payment-keypad {
                                gap: 10px !important;
                                margin-top: 12px !important;
                            }
                            
                            #add-payment .payment-keypad .payment-key-btn {
                                height: 60px !important;
                                font-size: 22px !important;
                                padding: 18px !important;
                                flex: 0 0 calc(33.333% - 7px) !important;
                            }
                            
                            #add-payment .row.mt-3 {
                                margin-top: 12px !important;
                            }
                            
                            #add-payment .row.mt-3 label {
                                font-size: 13px !important;
                            }
                            
                            #add-payment .row.mt-3 textarea {
                                min-height: 50px !important;
                                padding: 8px 12px !important;
                                font-size: 13px !important;
                            }
                            
                            #add-payment .modal-footer {
                                padding: 16px 20px !important;
                            }
                            
                            #add-payment .payment-submit-btn {
                                height: 44px !important;
                                font-size: 15px !important;
                                padding: 10px 20px !important;
                            }
                        }
                        
                        /* More aggressive reduction for 800px and below */
                        @media (max-height: 800px) {
                            #add-payment .modal-dialog {
                                max-width: 420px !important;
                            }
                            
                            #add-payment .modal-header {
                                padding: 12px 16px !important;
                            }
                            
                            #add-payment .modal-title {
                                font-size: 15px !important;
                            }
                            
                            #add-payment .modal-body > div:first-child {
                                padding: 12px 16px 10px !important;
                            }
                            
                            #add-payment .modal-body > div:first-child span {
                                font-size: 13px !important;
                            }
                            
                            #add-payment .total_payable {
                                font-size: 17px !important;
                            }
                            
                            #add-payment .modal-body > div:nth-child(2) {
                                padding: 12px 16px !important;
                                gap: 10px !important;
                            }
                            
                            #add-payment .cash-received-container label {
                                font-size: 12px !important;
                                margin-bottom: 5px !important;
                            }
                            
                            #add-payment .cash-received-container input {
                                height: 50px !important;
                                font-size: 18px !important;
                                padding: 10px 16px !important;
                            }
                            
                            #add-payment .payment-keypad {
                                gap: 8px !important;
                                margin-top: 10px !important;
                            }
                            
                            #add-payment .payment-keypad .payment-key-btn {
                                height: 52px !important;
                                font-size: 20px !important;
                                padding: 14px !important;
                                flex: 0 0 calc(33.333% - 6px) !important;
                            }
                            
                            #add-payment .row.mt-3 {
                                margin-top: 10px !important;
                            }
                            
                            #add-payment .row.mt-3 label {
                                font-size: 12px !important;
                            }
                            
                            #add-payment .row.mt-3 textarea {
                                min-height: 45px !important;
                                padding: 6px 10px !important;
                                font-size: 12px !important;
                            }
                            
                            #add-payment .modal-footer {
                                padding: 12px 16px !important;
                            }
                            
                            #add-payment .payment-submit-btn {
                                height: 40px !important;
                                font-size: 14px !important;
                                padding: 8px 16px !important;
                            }
                        }
                        
                        /* Maximum reduction for 700px and below */
                        @media (max-height: 700px) {
                            #add-payment .modal-dialog {
                                max-width: 380px !important;
                            }
                            
                            #add-payment .modal-header {
                                padding: 10px 14px !important;
                            }
                            
                            #add-payment .modal-title {
                                font-size: 14px !important;
                            }
                            
                            #add-payment .modal-body > div:first-child {
                                padding: 10px 14px 8px !important;
                            }
                            
                            #add-payment .modal-body > div:first-child span {
                                font-size: 12px !important;
                            }
                            
                            #add-payment .total_payable {
                                font-size: 16px !important;
                            }
                            
                            #add-payment .modal-body > div:nth-child(2) {
                                padding: 10px 14px !important;
                                gap: 8px !important;
                            }
                            
                            #add-payment .cash-received-container label {
                                font-size: 11px !important;
                                margin-bottom: 4px !important;
                            }
                            
                            #add-payment .cash-received-container input {
                                height: 44px !important;
                                font-size: 16px !important;
                                padding: 8px 14px !important;
                            }
                            
                            #add-payment .payment-keypad {
                                gap: 6px !important;
                                margin-top: 8px !important;
                            }
                            
                            #add-payment .payment-keypad .payment-key-btn {
                                height: 44px !important;
                                font-size: 18px !important;
                                padding: 10px !important;
                                flex: 0 0 calc(33.333% - 5px) !important;
                            }
                            
                            #add-payment .row.mt-3 {
                                margin-top: 8px !important;
                            }
                            
                            #add-payment .row.mt-3 label {
                                font-size: 11px !important;
                            }
                            
                            #add-payment .row.mt-3 textarea {
                                min-height: 40px !important;
                                padding: 5px 8px !important;
                                font-size: 11px !important;
                            }
                            
                            #add-payment .modal-footer {
                                padding: 10px 14px !important;
                            }
                            
                            #add-payment .payment-submit-btn {
                                height: 36px !important;
                                font-size: 13px !important;
                                padding: 6px 14px !important;
                            }
                        }
                        
                        /* Extreme reduction for 600px and below */
                        @media (max-height: 600px) {
                            #add-payment .modal-dialog {
                                max-width: 340px !important;
                            }
                            
                            #add-payment .modal-header {
                                padding: 8px 12px !important;
                            }
                            
                            #add-payment .modal-title {
                                font-size: 13px !important;
                            }
                            
                            #add-payment .modal-body > div:first-child {
                                padding: 8px 12px 6px !important;
                            }
                            
                            #add-payment .modal-body > div:first-child span {
                                font-size: 11px !important;
                            }
                            
                            #add-payment .total_payable {
                                font-size: 15px !important;
                            }
                            
                            #add-payment .modal-body > div:nth-child(2) {
                                padding: 8px 12px !important;
                                gap: 6px !important;
                            }
                            
                            #add-payment .cash-received-container label {
                                font-size: 10px !important;
                                margin-bottom: 3px !important;
                            }
                            
                            #add-payment .cash-received-container input {
                                height: 38px !important;
                                font-size: 14px !important;
                                padding: 6px 12px !important;
                            }
                            
                            #add-payment .payment-keypad {
                                gap: 5px !important;
                                margin-top: 6px !important;
                            }
                            
                            #add-payment .payment-keypad .payment-key-btn {
                                height: 36px !important;
                                font-size: 16px !important;
                                padding: 8px !important;
                                flex: 0 0 calc(33.333% - 4px) !important;
                            }
                            
                            #add-payment .row.mt-3 {
                                margin-top: 6px !important;
                            }
                            
                            #add-payment .row.mt-3 label {
                                font-size: 10px !important;
                            }
                            
                            #add-payment .row.mt-3 textarea {
                                min-height: 35px !important;
                                padding: 4px 6px !important;
                                font-size: 10px !important;
                            }
                            
                            #add-payment .modal-footer {
                                padding: 8px 12px !important;
                            }
                            
                            #add-payment .payment-submit-btn {
                                height: 32px !important;
                                font-size: 12px !important;
                                padding: 5px 12px !important;
                            }
                        }
                    }

                    /* Offline Terminal mode: show only total + notes in payment modal */
                    #add-payment.offline-terminal-mode .cash-received-container {
                        display: none !important;
                    }
                    #add-payment.offline-terminal-mode .payment-keypad {
                        display: none !important;
                    }
                    #add-payment.offline-terminal-mode .modal-body > div:nth-child(2) {
                        gap: 8px !important;
                    }
                </style>

                <!-- QR Payment Modal - redesigned (Figma) -->
                <div id="qr-payment-modal" tabindex="-1" role="dialog" aria-labelledby="qrPaymentLabel" aria-hidden="true" data-backdrop="true" data-keyboard="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog" style="max-width: 519px;">
                        <div class="modal-content" style="display: flex; flex-direction: column; align-items: center; flex-shrink: 0; border-radius: 16px; background: var(--Greyscale-0, #FFF);">
                            <!-- Header -->
                            <div class="modal-header align-items-center" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <h5 id="qrPaymentLabel" class="modal-title" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">
                                    Complete Payment - QR
                                </h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; opacity: 1;">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>

                            <!-- Body -->
                            <div class="modal-body" style="display: flex; padding: 24px; flex-direction: column; justify-content: center; align-items: center; gap: 16px; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <!-- Confirm section (visible by default, hidden when QR is shown) -->
                                <div id="qr-confirm-section" class="text-center">
                                    <p class="mb-3" style="color: var(--Greyscale-600, #364153); font-family: Geist, sans-serif; font-size: 16px;">{{__('db.Proceed with QR payment for amount')}}</p>
                                    <h3 class="mb-4" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 28px; font-weight: 600;"><span id="qr-confirm-amount">$0.00</span></h3>
                                    <div style="display: flex; gap: 12px; justify-content: center;">
                                        <button type="button" class="btn" id="qr-confirm-yes" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; border-radius: 12px; border: none; background: #22C55E; color: white; font-family: Geist, sans-serif; font-size: 16px; font-weight: 500; cursor: pointer;"><i class="fa fa-check mr-1"></i> {{__('db.Yes')}}</button>
                                        <button type="button" class="btn" id="qr-confirm-no" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; border-radius: 12px; border: 1px solid var(--Greyscale-200, #E5E7EB); background: var(--Greyscale-0, #FFF); color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 16px; font-weight: 500; cursor: pointer;"><i class="fa fa-times mr-1"></i> {{__('db.No')}}</button>
                                    </div>
                                </div>

                                <!-- QR display section (hidden by default, shown when QR is generated) -->
                                <div id="qr-display-section" style="display: none; width: 100%; flex-direction: column; align-items: center; gap: 16px;">
                                    <!-- Waiting for Payment -->
                                    <span style="align-self: stretch; color: var(--Greyscale-600, #364153); text-align: center; font-family: Geist, sans-serif; font-size: 28px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.56px;">
                                        Waiting for Payment
                                    </span>

                                    <!-- QR Code Image -->
                                    <div style="display: flex; justify-content: center; align-items: center;">
                                        <img id="qr-payment-img" src="" alt="QR Payment" style="max-width: 100%; height: auto; display: block;"/>
                                    </div>

                                    <!-- Supported by Powertranz -->
                                    <div style="display: flex; justify-content: center; align-items: center; gap: 4px;">
                                        <span style="color: var(--Greyscale-600, #364153); text-align: center; font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: 150%; letter-spacing: -0.14px;">
                                            Supported by
                                        </span>
                                        <span style="color: var(--Greyscale-600, #364153); text-align: center; font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: 150%; letter-spacing: -0.14px;">
                                            Powertranz
                                        </span>
                                    </div>

                                    <!-- Timer -->
                                    <div id="qr-timer" style="align-self: stretch; color: var(--Primary-500---Base, #2D71F8); text-align: center; font-family: Geist, sans-serif; font-size: 36px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.72px;">
                                        02:00
                                    </div>

                                    <!-- Scan instruction -->
                                    <p style="width: 362px; max-width: 100%; color: var(--Greyscale-600, #364153); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.16px; margin: 0;">
                                        Scan or share this QR Code to complete payment
                                    </p>

                                    <!-- Status and Order ID (hidden by default, shown when needed) -->
                                    <div id="qr-status" style="display: none;"></div>
                                    <p id="qr-order-id" style="display: none; font-size: 12px;"></p>
                                    <button type="button" id="qr-retry-btn" class="btn btn-warning" style="display:none;"><i class="fa fa-refresh mr-1"></i> {{__('db.Retry')}}</button>
                                </div>

                                <!-- Empty amount section -->
                                <div id="qr-empty-section" class="text-center" style="display:none;">
                                    <p class="mb-3">{{__('db.Nothing found to pay')}}.</p>
                                    <button type="button" class="btn btn-secondary" id="qr-empty-close-btn">{{__('db.Close')}}</button>
                                </div>
                            </div>

                            <!-- Footer with Grand Total -->
                            <div class="modal-footer" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-radius: 8px; border: 1px solid var(--border-normal-100, #EFEFEF); background: var(--bg-normal-50, #F5F5F5); margin: 0; border-top: none;">
                                <span style="color: var(--text-normal-600, #707070); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                    GRAND TOTAL
                                </span>
                                <span id="qr-payment-grand-total" style="color: var(--text-black-900, #000); font-family: Geist, sans-serif; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.4px;">
                                    $0.00
                                </span>
                            </div>

                            <!-- Back Button -->
                            <div style="padding: 24px; width: 100%;">
                                <button type="button" id="qr-back-to-methods" class="btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; align-self: stretch; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                                        <path d="M4.1665 10.0007H15.8332" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.33317 5.83398L4.1665 10.0007" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.33317 14.1667L4.1665 10" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span style="color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                        Choose Other Methods
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- order_discount modal -->
                <div id="order-discount-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{__('db.Order Discount')}}</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>{{__('db.Order Discount Type')}}</label>
                                        <select id="order-discount-type" name="order_discount_type_select" class="form-control">
                                            <option value="Flat">{{__('db.Flat')}}</option>
                                            <option value="Percentage">{{__('db.Percentage')}}</option>
                                        </select>
                                        <input type="hidden" name="order_discount_type">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>{{__('db.Value')}}</label>
                                        <input type="text" name="order_discount_value" class="form-control numkey" id="order-discount-val" >
                                        <input type="hidden" name="order_discount" class="form-control" id="order-discount" >
                                    </div>
                                </div>
                                <button type="button" name="order_discount_btn" class="btn btn-primary" data-dismiss="modal">{{__('db.submit')}}</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- coupon modal -->
                <div id="coupon-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left modern-modal-custom" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; display: none; pointer-events: none; z-index: 1050;">
                    <div class="modal-backdrop-custom" style="backdrop-filter: blur(8px); background: rgba(10, 10, 10, 0.2); position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1040; display: none; pointer-events: none;"></div>
                    <div role="document" class="modal-dialog-custom" style="display: none; align-items: center; justify-content: center; padding: 12px; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1050; width: 100%; height: 100%; pointer-events: none;">
                        <div class="modal-content-custom" style="display: flex; width: 480px; max-width: 90vw; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF);">
                            <!-- Header -->
                            <div class="modal-header-custom" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <h5 class="modal-title-custom" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">Add Coupon</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="modal-close-custom" style="width: 20px; height: 20px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                            <!-- Body -->
                            <div class="modal-body-custom" style="display: flex; padding: 24px; flex-direction: column; align-items: flex-start; gap: 20px; align-self: stretch;">
                                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch;">
                                    <label style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">Coupon Code</label>
                                    <input type="text" id="coupon-code" class="form-control" placeholder="Enter coupon code" style="display: flex; height: 48px; padding: 12px 16px; align-items: center; gap: 8px; align-self: stretch; border-radius: 8px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); font-family: Geist, sans-serif; font-size: 14px; color: var(--Greyscale-900, #030712);">
                                </div>
                                <div style="display: flex; align-items: flex-start; gap: 12px; align-self: stretch;">
                                    <button type="button" data-dismiss="modal" class="btn-cancel-custom" style="display: flex; height: 48px; padding: 12px 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; cursor: pointer;">Cancel</button>
                                    <button type="button" class="btn-primary-custom coupon-check" data-dismiss="modal" style="display: flex; height: 48px; padding: 12px 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid var(--Primary-500---Base, #2D71F8); background: var(--Primary-500---Base, #2D71F8); color: var(--Greyscale-0, #FFF); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; cursor: pointer; box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.30);">Add Coupon</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- order_tax modal -->
                <div id="order-tax" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{__('db.Order Tax')}}</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <input type="hidden" name="order_tax_rate">
                                    <select class="form-control" name="order_tax_rate_select" id="order-tax-rate-select">
                                        <option value="0">No Tax</option>
                                        @foreach($lims_tax_list as $tax)
                                        <option value="{{$tax->rate}}">{{$tax->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="button" name="order_tax_btn" class="btn btn-primary" data-dismiss="modal">{{__('db.submit')}}</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- shipping_cost modal -->
                <div id="shipping-cost-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{__('db.Shipping Cost')}}</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <input type="text" name="shipping_cost" class="form-control numkey" id="shipping-cost-val" step="any" >
                                </div>
                                <button type="button" name="shipping_cost_btn" class="btn btn-primary" data-dismiss="modal">{{__('db.submit')}}</button>
                            </div>
                        </div>
                    </div>
                </div>

                {!! Form::close() !!}

                {{-- invoice modal start --}}
                <div id="invoice-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                            </div>
                            <div id="invoice-modal-content" class="modal-body">
                            </div>
                        </div>
                    </div>
                </div>
                {{-- invoice modal end --}}

                <!-- product edit modal (styled like Add Markup modal) -->
                <div id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog" style="max-width: 450px;">
                        <div class="modal-content" style="display: flex; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 16px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); overflow: hidden;">
                            <div class="modal-header align-items-center" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <h5 id="modal_header" class="modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;"></h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; opacity: 1;">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                            <div class="modal-body" style="display: flex; padding: 24px; flex-direction: column; align-items: flex-start; gap: 16px; align-self: stretch;">
                                <form style="width: 100%;">
                                    <div id="edit-modal-note-fields" style="width: 100%; display: none;">
                                        <div class="form-group" style="display: flex; flex-direction: column; gap: 8px; width: 100%; margin: 0;">
                                            <label style="color: var(--Greyscale-600, #4B5563); font-size: 14px; margin: 0;">{{ __('db.Note') }}</label>
                                            <textarea name="edit_product_note" id="edit_product_note" rows="5" class="form-control" placeholder="Add a note for this item..." style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); font-size: 14px; resize: vertical; min-height: 120px;"></textarea>
                                        </div>
                                    </div>
                                    {{-- Price/qty/discount fields (hidden when adding item note from cart) --}}
                                    <div id="edit-modal-price-fields" class="modal-element" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; width: 100%; align-items: start;">
                                        <div class="form-group" style="display: flex; flex-direction: column; gap: 8px; width: fit-content; min-width: 120px;">
                                            <label style="color: var(--Greyscale-600, #4B5563); font-size: 14px; margin: 0;">{{__('db.Quantity')}}</label>
                                            <input type="text" name="edit_qty" class="form-control numkey" style="width: 100%; min-width: 100px; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); font-size: 16px;">
                                        </div>
                                        <div class="form-group" style="display: flex; flex-direction: column; gap: 8px; width: fit-content; min-width: 120px;">
                                            <label style="color: var(--Greyscale-600, #4B5563); font-size: 14px; margin: 0;">{{__('db.Unit Discount')}}</label>
                                            <input type="text" name="edit_discount" class="form-control numkey" style="width: 100%; min-width: 100px; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); font-size: 16px;">
                                        </div>
                                        <div class="form-group" style="display: flex; flex-direction: column; gap: 8px; width: fit-content; min-width: 120px;">
                                            <label style="color: var(--Greyscale-600, #4B5563); font-size: 14px; margin: 0;">{{__('db.Price Option')}}</label>
                                            <div class="input-group">
                                                <select class="form-control selectpicker price-option" name="price_option" style="width: 100%; min-width: 100px; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); font-size: 16px;">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group" style="display: flex; flex-direction: column; gap: 8px; width: fit-content; min-width: 120px;">
                                            <label style="color: var(--Greyscale-600, #4B5563); font-size: 14px; margin: 0;">{{__('db.Unit Price')}}</label>
                                            <input type="text" name="edit_unit_price" class="form-control numkey" step="any" style="width: 100%; min-width: 100px; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); font-size: 16px;">
                                        </div>
                                        <?php
                                        $tax_name_all[] = 'No Tax';
                                        $tax_rate_all[] = 0;
                                        foreach ($lims_tax_list as $tax) {
                                            $tax_name_all[] = $tax->name;
                                            $tax_rate_all[] = $tax->rate;
                                        }
                                        ?>
                                        <div class="form-group" style="display: flex; flex-direction: column; gap: 8px; width: fit-content; min-width: 120px;">
                                            <label style="color: var(--Greyscale-600, #4B5563); font-size: 14px; margin: 0;">{{__('db.Tax Rate')}}</label>
                                            <select name="edit_tax_rate" class="form-control selectpicker" style="width: 100%; min-width: 100px; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); font-size: 16px;">
                                                @foreach($tax_name_all as $key => $name)
                                                <option value="{{$key}}">{{$name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div id="edit_unit" class="form-group" style="display: flex; flex-direction: column; gap: 8px; width: fit-content; min-width: 120px;">
                                            <label style="color: var(--Greyscale-600, #4B5563); font-size: 14px; margin: 0;">{{__('db.Product Unit')}}</label>
                                            <select name="edit_unit" class="form-control selectpicker" style="width: 100%; min-width: 100px; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); font-size: 16px;">
                                            </select>
                                        </div>
                                        <div class="form-group" style="display: flex; flex-direction: column; gap: 8px; width: fit-content; min-width: 120px;">
                                            <label style="color: var(--Greyscale-600, #4B5563); font-size: 14px; margin: 0;">{{__('db.Cost')}}</label>
                                            <p id="product-cost" style="color: var(--Greyscale-700, #374151); font-size: 14px; margin: 0; padding: 0;"></p>
                                        </div>
                                    </div>
                                    {{-- end edit-modal-price-fields --}}
                                </form>
                            </div>
                            <div class="modal-footer" style="display: flex; padding: 16px 24px 24px 24px; justify-content: flex-end; align-items: center; gap: 12px; align-self: stretch; border-top: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="padding: 10px 20px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #E5E7EB); background: var(--Greyscale-0, #FFF); color: var(--Greyscale-700, #374151); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; cursor: pointer;">{{__('db.Cancel')}}</button>
                                <button type="button" name="update_btn" class="btn btn-primary" style="padding: 10px 20px; border-radius: 8px; border: none; background: var(--Primary-500---Base, #2D71F8); color: var(--Greyscale-0, #FFF); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; cursor: pointer;">{{__('db.update')}}</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- add customer modal -->
                <div id="addCustomer" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog">
                        <div class="modal-content">
                            {!! Form::open(['route' => 'customer.store', 'method' => 'post', 'files' => true, 'id' => 'customer-form']) !!}
                            <div class="modal-header">
                                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Customer')}}</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="edit-modal-form-row">
                                    <div class="col-md-12 form-group">
                                        <label class="category-modal-label">{{__('db.Customer Group')}} *</label>
                                        <select required class="form-control selectpicker category-modal-select" name="customer_group_id">
                                        @foreach($lims_customer_group_all as $customer_group)
                                        <option value="{{$customer_group->id}}">{{$customer_group->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                </div>
                                <div class="edit-modal-form-row">
                                    <div class="col-md-12 form-group">
                                        <label class="category-modal-label">{{__('db.name')}} *</label>
                                        <input type="text" name="customer_name" required class="form-control category-modal-input" placeholder="Enter customer name">
                                </div>
                                </div>
                                <div class="edit-modal-form-row">
                                    <div class="col-md-6 form-group">
                                        <label class="category-modal-label">{{__('db.Email')}}</label>
                                        <input type="text" name="email" placeholder="example@example.com" class="form-control category-modal-input">
                                </div>
                                    <div class="col-md-6 form-group">
                                        <label class="category-modal-label">{{__('db.Phone Number')}} *</label>
                                        <input type="text" name="phone_number" required class="form-control category-modal-input" placeholder="Enter phone number">
                                </div>
                                </div>
                                <div class="edit-modal-form-row">
                                    <div class="col-md-6 form-group">
                                        <label class="category-modal-label">{{__('db.Address')}}</label>
                                        <input type="text" name="address" class="form-control category-modal-input" placeholder="Enter address">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="category-modal-label">{{__('db.City')}}</label>
                                        <input type="text" name="city" class="form-control category-modal-input" placeholder="Enter city">
                                    </div>
                                </div>
                                    <input type="hidden" name="pos" value="1">
                                <div class="category-submit-btn-container">
                                    <button type="button" class="category-submit-btn customer-submit-btn">{{__('db.Add Customer')}}</button>
                                </div>
                            </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
                <!-- recent transaction modal -->
                <div id="recentTransaction" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left recent-transaction-modal">
                    <div class="modal-backdrop-recent" style="backdrop-filter: blur(8px); background: rgba(10, 10, 10, 0.2); position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1040; display: none;"></div>
                    <div role="document" class="modal-dialog-recent" style="display: flex; align-items: center; justify-content: center; padding: 12px; position: relative; z-index: 1050; width: 100%; height: 100%;">
                        <div class="modal-content-recent" style="display: flex; width: 656px; height: 680px; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF);">
                            <!-- Header -->
                            <div class="recent-modal-header" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <h5 id="exampleModalLabel" class="recent-modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">Recent Transactions</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="recent-modal-close" style="width: 20px; height: 20px; aspect-ratio: 1/1; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                            <!-- Tabs -->
                            <div class="recent-modal-tabs" style="display: flex; height: 40px; align-items: center; flex-shrink: 0; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <button class="recent-tab-btn active" data-tab="sale-latest" style="display: flex; padding: 12px 16px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px; background: none; border: none; border-bottom: 2px solid var(--Greyscale-900, #030712); cursor: pointer;">Sales</button>
                                <button class="recent-tab-btn" data-tab="draft-latest" style="display: flex; padding: 12px 16px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px; background: none; border: none; border-bottom: 2px solid transparent; cursor: pointer;">Hold (<span id="hold-count">0</span>)</button>
                            </div>
                            <!-- Table Header -->
                            <div class="recent-table-header" style="display: flex; align-items: flex-start; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <div class="recent-table-header-cell" style="display: flex; padding: 12px 16px; justify-content: center; align-items: center; gap: 10px; flex: 1 0 0; color: var(--Greyscale-300, #99A1AF); font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">Date</div>
                                <div class="recent-table-header-cell" style="display: flex; padding: 12px 16px; justify-content: center; align-items: center; gap: 10px; flex: 1 0 0; color: var(--Greyscale-300, #99A1AF); font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">Reference</div>
                                <div class="recent-table-header-cell" style="display: flex; padding: 12px 16px; justify-content: center; align-items: center; gap: 10px; flex: 1 0 0; color: var(--Greyscale-300, #99A1AF); font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">{{ trans('file.Customer') }}</div>
                                <div class="recent-table-header-cell" style="display: flex; padding: 12px 16px; justify-content: center; align-items: center; gap: 10px; flex: 1 0 0; color: var(--Greyscale-300, #99A1AF); font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">{{ trans('file.grand total') }}</div>
                                <div class="recent-table-header-cell" style="display: flex; padding: 12px 16px; justify-content: center; align-items: center; gap: 10px; width: 148px; color: var(--Greyscale-300, #99A1AF); font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">Actions</div>
                            </div>
                            <!-- Table Content -->
                            <div class="recent-modal-body" style="flex: 1; overflow-y: auto; display: flex; flex-direction: column; align-items: flex-start; padding: 0; width: 100%;">
                                <div role="tabpanel" class="tab-pane-recent show active" id="sale-latest" style="width: 100%;">
                                    <div id="sale-latest-tbody" style="display: flex; flex-direction: column; width: 100%;"></div>
                                </div>
                                <div role="tabpanel" class="tab-pane-recent fade" id="draft-latest" style="width: 100%; display: none;">
                                    <div id="draft-latest-tbody" style="display: flex; flex-direction: column; width: 100%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sale detaisl -->
                <div id="get-sale-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog">
                        <div class="modal-content">
                            <div class="container mt-3 pb-2 border-bottom">
                                <div class="row">
                                    <div class="col-md-6 d-print-none">
                                        <button id="print-btn" type="button" class="btn btn-default btn-sm"><i class="dripicons-print"></i> {{__('db.Print')}}</button>

                                        {{ Form::open(['route' => 'sale.sendmail', 'method' => 'post', 'class' => 'sendmail-form'] ) }}
                                            <input type="hidden" name="sale_id">
                                            <button class="btn btn-default btn-sm d-print-none"><i class="dripicons-mail"></i> {{__('db.Email')}}</button>
                                        {{ Form::close() }}
                                    </div>
                                    <div class="col-md-6 d-print-none">
                                        <button type="button" id="close-btn" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                    </div>
                                    <div class="col-md-4 text-left">
                                        <img src="{{url('logo', $general_setting->site_logo)}}" width="90px;">
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <h3 id="exampleModalLabel" class="modal-title container-fluid">{{$general_setting->site_title}}</h3>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <i style="font-size: 15px;">{{__('db.Sale Details')}}</i>
                                    </div>
                                </div>
                            </div>
                            <div id="sale-content" class="modal-body">
                            </div>
                            <br>
                            <table class="table table-bordered product-sale-list">
                                <thead>
                                    <th>#</th>
                                    <th>{{__('db.product')}}</th>
                                    <th>{{__('db.Batch No')}}</th>
                                    <th>{{__('db.Qty')}}</th>
                                    <th>{{__('db.Returned')}}</th>
                                    <th>{{__('db.Unit Price')}}</th>
                                    <th>{{__('db.Tax')}}</th>
                                    <th>{{__('db.Discount')}}</th>
                                    <th>{{__('db.Subtotal')}}</th>
                                    <th>{{__('db.Delivered')}}</th>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                            <div id="sale-footer" class="modal-body"></div>
                        </div>
                    </div>
                </div>
                <!-- add cash register modal -->
                <div id="cash-register-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" class="modal fade text-left" style="z-index: 99999 !important;">
                    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
                        <div class="modal-content" style="border-radius: 12px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
                            {!! Form::open(['route' => 'cashRegister.store', 'method' => 'post', 'style' => 'width: 100%;']) !!}
                            <!-- Header -->
                            <div class="modal-header" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; border-bottom: 1px solid #E5E7EB;">
                                <h5 class="modal-title" style="flex: 1 0 0; color: #030712; font-family: Geist, sans-serif; font-size: 18px; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">{{__('db.Add Cash Register')}}</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" style="width: 32px; height: 32px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 8px; transition: background 0.2s;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='none'">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                            <!-- Body -->
                            <div class="modal-body" style="display: flex; padding: 24px; flex-direction: column; gap: 20px;">
                                <!-- Warehouse Field -->
                                <div class="form-field-custom warehouse-section" style="display: flex; flex-direction: column; gap: 8px; width: 100%;">
                                    <label style="color: #030712; font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">{{__('db.Warehouse')}} <span style="color: #EF4444;">*</span></label>
                                    <select required name="warehouse_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select warehouse..." style="width: 100%; height: 48px; border-radius: 12px; border: 1px solid #E5E7EB; background: #FFF; font-family: Geist, sans-serif; font-size: 14px;">
                                        @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                        @endforeach
                                    </select>
                                    <x-validation-error fieldName="warehouse_id" />
                                </div>
                                <!-- Cash in Hand Field -->
                                <div class="form-field-custom" style="display: flex; flex-direction: column; gap: 8px; width: 100%;">
                                    <label style="color: #030712; font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">{{__('db.Cash in Hand')}} <span style="color: #EF4444;">*</span></label>
                                    <input type="number" step="any" name="cash_in_hand" required placeholder="0.00" style="height: 48px; padding: 12px 16px; border-radius: 12px; border: 1px solid #E5E7EB; background: #FFF; font-family: Geist, sans-serif; font-size: 14px; color: #030712; outline: none; width: 100%; box-sizing: border-box;">
                                </div>
                            </div>
                            <!-- Footer -->
                            <div class="modal-footer" style="display: flex; padding: 24px; gap: 12px; border-top: 1px solid #E5E7EB;">
                                <button type="button" data-dismiss="modal" style="display: flex; height: 48px; padding: 12px 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid #E5E7EB; background: #FFF; color: #030712; font-family: Geist, sans-serif; font-size: 16px; font-weight: 500; letter-spacing: -0.16px; cursor: pointer;">Cancel</button>
                                <button type="submit" style="display: flex; height: 48px; padding: 12px 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid #2D71F8; background: #2D71F8; color: #FFF; font-family: Geist, sans-serif; font-size: 16px; font-weight: 500; letter-spacing: -0.16px; cursor: pointer; box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.30);">Open Register</button>
                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
                <!-- cash register details modal -->
                <div id="register-details-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" class="modal fade text-left modern-modal-custom" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; display: none; pointer-events: none; z-index: 99999 !important;">
                    <div class="modal-backdrop-custom" style="backdrop-filter: blur(8px); background: rgba(10, 10, 10, 0.2); position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 99998; display: none; pointer-events: none;"></div>
                    <div role="document" class="modal-dialog-custom" style="display: none; align-items: center; justify-content: center; padding: 12px; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 99999; width: 100%; height: 100%; pointer-events: none;">
                        <div class="modal-content-custom" style="display: flex; width: 656px; max-width: 90vw; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); pointer-events: auto;">
                            <!-- Header -->
                            <div class="modal-header-custom" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <h5 class="modal-title-custom" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">Cash Register Details</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="modal-close-custom" style="width: 20px; height: 20px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                            <!-- Body -->
                            <div class="modal-body-custom" style="display: flex; padding: 24px; flex-direction: column; align-items: flex-start; gap: 0; align-self: stretch; max-height: 60vh; overflow-y: auto;">
                                <!-- Data Row -->
                                <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Cash in Hand</span>
                                    <span id="cash_in_hand" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">0</span>
                                </div>
                                <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Total Sale Amount</span>
                                    <span id="total_sale_amount" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                </div>
                                <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Total Payment</span>
                                    <span id="total_payment" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                </div>
                                @if(in_array("cash",$options))
                                <div class="register-data-row register-data-row-indent" style="display: flex; padding: 16px 0 16px 32px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-50, #F3F4F6);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Cash Payment</span>
                                    <span id="cash_payment" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                </div>
                                @endif
                                @if(in_array("card",$options))
                                <div class="register-data-row register-data-row-indent" style="display: flex; padding: 16px 0 16px 32px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-50, #F3F4F6);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Credit Card Payment</span>
                                    <span id="credit_card_payment" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                </div>
                                @endif
                                @if(in_array("deposit",$options))
                                <div class="register-data-row register-data-row-indent" style="display: flex; padding: 16px 0 16px 32px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-50, #F3F4F6);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Deposit Payment</span>
                                    <span id="deposit_payment" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                </div>
                                @endif
                                @if(in_array("paypal",$options) && (strlen(env('PAYPAL_LIVE_API_USERNAME'))>0) && (strlen(env('PAYPAL_LIVE_API_PASSWORD'))>0) && (strlen(env('PAYPAL_LIVE_API_SECRET'))>0))
                                <div class="register-data-row register-data-row-indent" style="display: flex; padding: 16px 0 16px 32px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-50, #F3F4F6);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Paypal Payment</span>
                                    <span id="paypal_payment" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                </div>
                                @endif
                                <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Total Sale Return</span>
                                    <span id="total_sale_return" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                </div>
                                <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                    <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Total Expense</span>
                                    <span id="total_expense" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                </div>
                                <div class="register-data-row" style="display: flex; padding: 16px; justify-content: space-between; align-items: center; align-self: stretch; background: var(--Primary-50, #EBF2FE); border-radius: 8px; margin-top: 8px;">
                                    <span style="color: var(--Primary-500---Base, #2D71F8); font-family: Geist, sans-serif; font-size: 14px; font-weight: 600; letter-spacing: -0.14px;">Total Cash</span>
                                    <span id="total_cash" style="color: var(--Primary-500---Base, #2D71F8); font-family: Geist, sans-serif; font-size: 14px; font-weight: 600; letter-spacing: -0.14px;"></span>
                                </div>
                            </div>
                            <!-- Hidden input to store cash register ID -->
                            <input type="hidden" name="cash_register_id" id="register-details-cash-register-id">
                            <!-- Footer -->
                            <div class="modal-footer-custom" style="display: flex; padding: 24px; align-items: flex-start; gap: 12px; align-self: stretch; border-top: 1px solid var(--Greyscale-100, #E5E7EB);" id="closing-section">
                                <button type="button" data-dismiss="modal" class="btn-cancel-custom" style="display: flex; height: 48px; padding: 12px 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; cursor: pointer;">Cancel</button>
                                <button type="button" id="trigger-close-register-confirm" class="btn-primary-custom" style="display: flex; height: 48px; padding: 12px 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid var(--Primary-500---Base, #2D71F8); background: var(--Primary-500---Base, #2D71F8); color: var(--Greyscale-0, #FFF); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; cursor: pointer; box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.30);">Close Cash Register</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Close Cash Register Confirmation Modal -->
                <div id="close-register-confirm-modal" tabindex="-1" role="dialog" aria-labelledby="closeRegisterLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" class="modal fade text-left" style="z-index: 99999 !important;">
                    <div role="document" class="modal-dialog modal-dialog-centered" style="max-width: 620px; z-index: 99999;">
                        <div class="modal-content" style="display: flex; flex-direction: column; align-items: center; flex-shrink: 0; border-radius: 16px; background: var(--Greyscale-0, #FFF); pointer-events: auto; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
                            <!-- Header -->
                            <div class="modal-header" style="display: flex; padding: 24px; justify-content: flex-end; align-items: center; gap: 10px; align-self: stretch;">
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; opacity: 1;">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>

                            <!-- Main Content -->
                            <div class="modal-body" style="display: flex; padding: 0 48px 40px 48px; flex-direction: column; justify-content: center; align-items: center; gap: 32px; align-self: stretch;">
                                <!-- Success Icon -->
                                <div style="display: flex; width: 80px; height: 80px; aspect-ratio: 1/1; justify-content: center; align-items: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                                        <path d="M3.65186 18.8779C19.0895 11.3414 30.2829 14.9254 40.9526 18.3213H40.9536C46.0281 19.9465 50.8894 21.502 56.146 21.8506C61.3829 22.1978 67.0323 21.3469 73.6509 18.1094C74.1196 17.8802 74.6396 17.7739 75.1606 17.8008C75.6815 17.8277 76.1869 17.9866 76.6294 18.2627L76.6333 18.2646C77.075 18.5444 77.4379 18.9325 77.688 19.3916C77.9374 19.8495 78.0668 20.3634 78.063 20.8848V58.3633C78.0623 58.9386 77.9002 59.5024 77.5952 59.9902C77.2902 60.478 76.8543 60.8706 76.3374 61.123C69.643 64.3912 63.7314 65.5752 58.3003 65.5752C52.1511 65.5752 46.63 64.051 41.3247 62.3848L39.063 61.666C33.9805 60.0408 29.1155 58.4853 23.8569 58.1367C18.618 57.7895 12.9687 58.6413 6.3501 61.8789H6.34912C5.88042 62.1077 5.36119 62.2137 4.84033 62.1865C4.38465 62.1628 3.94068 62.0381 3.54053 61.8223L3.37158 61.7236C2.92917 61.4473 2.56393 61.0627 2.31104 60.6064C2.05826 60.1503 1.9262 59.6368 1.92627 59.1152L1.92627 21.6367C1.92696 21.0615 2.08904 20.4975 2.39404 20.0098C2.69908 19.5222 3.13503 19.1303 3.65186 18.8779ZM67.5005 30.5752C66.9899 30.5752 66.5002 30.7776 66.1392 31.1387C65.7781 31.4997 65.5747 31.9894 65.5747 32.5V52.5C65.5747 53.0106 65.7781 53.5003 66.1392 53.8613C66.5002 54.2224 66.9898 54.4258 67.5005 54.4258C68.0111 54.4258 68.5007 54.2224 68.8618 53.8613C69.2229 53.5003 69.4263 53.0106 69.4263 52.5V32.5C69.4262 31.9894 69.2229 31.4997 68.8618 31.1387C68.5007 30.7776 68.0111 30.5752 67.5005 30.5752ZM12.5005 25.5752C11.9899 25.5752 11.5002 25.7776 11.1392 26.1387C10.7781 26.4997 10.5747 26.9894 10.5747 27.5L10.5747 47.5C10.5747 48.0106 10.7781 48.5003 11.1392 48.8613C11.5002 49.2224 11.9898 49.4258 12.5005 49.4258C13.0111 49.4258 13.5007 49.2224 13.8618 48.8613C14.2229 48.5003 14.4263 48.0106 14.4263 47.5L14.4263 27.5C14.4262 26.9894 14.2229 26.4997 13.8618 26.1387C13.5007 25.7776 13.0111 25.5752 12.5005 25.5752ZM43.6079 31.292C41.8856 30.5786 39.99 30.3922 38.1616 30.7559C36.3333 31.1195 34.6536 32.0168 33.3354 33.335C32.0173 34.6531 31.1201 36.3329 30.7563 38.1611C30.3927 39.9895 30.5791 41.8852 31.2925 43.6074C32.0059 45.3296 33.2142 46.8013 34.7642 47.8369C36.3142 48.8726 38.1363 49.4258 40.0005 49.4258C42.5003 49.4258 44.8979 48.4326 46.6655 46.665C48.4331 44.8974 49.4263 42.4997 49.4263 40C49.4262 38.1359 48.8731 36.3136 47.8374 34.7637C46.8018 33.2138 45.33 32.0054 43.6079 31.292Z" fill="#049228" stroke="white" stroke-width="1.14914"/>
                                    </svg>
                                </div>

                                <!-- Title -->
                                <h3 style="width: 342px; max-width: 100%; color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 28px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.56px; margin: 0;">
                                    Close Cash Register
                                </h3>

                                <!-- Description -->
                                <p style="width: 362px; max-width: 100%; color: var(--Greyscale-600, #364153); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.16px; margin: 0;">
                                    Are you sure you want to close the register?<br>
                                    This will finalize all transactions for your shift
                                </p>

                                <!-- Summary Section -->
                                <div style="display: flex; padding: 24px 0; flex-direction: column; align-items: flex-start; gap: 20px; align-self: stretch; border-top: 1px solid var(--Greyscale-100, #E5E7EB);">
                                    <!-- Total Sale Amount -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            Total Sale Amount
                                        </span>
                                        <span id="close-register-total-sale" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.18px;">
                                            $0.00
                                        </span>
                                    </div>
                                    <!-- Total Sale Return -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            Total Sale Return
                                        </span>
                                        <span id="close-register-total-return" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.18px;">
                                            $0.00
                                        </span>
                                    </div>
                                    <!-- Total Cash -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            Total Cash
                                        </span>
                                        <span id="close-register-total-cash" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.18px;">
                                            $0.00
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Buttons -->
                            <div class="modal-footer" style="display: flex; padding: 24px; align-items: flex-start; gap: 12px; align-self: stretch;">
                                <button type="button" data-dismiss="modal" class="btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;">
                                    <span style="color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                        Cancel
                                    </span>
                                </button>
                                <form action="{{route('cashRegister.close')}}" method="POST" style="display: flex; flex: 1 0 0;">
                                    @csrf
                                    <input type="hidden" name="cash_register_id" id="close-register-cash-register-id">
                                    <button type="submit" class="btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--Primary-500---Base, #2D71F8); box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05); cursor: pointer;">
                                        <span style="color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            Close Cash Register
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cancel Transaction Confirmation Modal -->
                <div id="cancel-transaction-confirm-modal" tabindex="-1" role="dialog" aria-labelledby="cancelTransactionLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog" style="max-width: 620px;">
                        <div class="modal-content" style="display: flex; flex-direction: column; align-items: center; flex-shrink: 0; border-radius: 16px; background: var(--Greyscale-0, #FFF);">
                            <!-- Header -->
                            <div class="modal-header" style="display: flex; padding: 24px; justify-content: flex-end; align-items: center; gap: 10px; align-self: stretch;">
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; opacity: 1;">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>

                            <!-- Main Content -->
                            <div class="modal-body" style="display: flex; padding: 0 48px 40px 48px; flex-direction: column; justify-content: center; align-items: center; gap: 32px; align-self: stretch;">
                                <!-- Delete Icon -->
                                <div style="display: flex; width: 80px; height: 80px; aspect-ratio: 1/1; justify-content: center; align-items: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                                        <path d="M47.5 4.42578C49.6415 4.42578 51.6957 5.27576 53.21 6.79004C54.7242 8.30431 55.5742 10.3585 55.5742 12.5V14.4258L67.5 14.4258C68.3154 14.4258 69.0972 14.7496 69.6738 15.3262C70.2504 15.9028 70.5742 16.6846 70.5742 17.5C70.5742 18.3154 70.2504 19.0972 69.6738 19.6738C69.0972 20.2504 68.3154 20.5742 67.5 20.5742H65.5742V65C65.5742 66.4785 64.9868 67.896 63.9414 68.9414C62.896 69.9868 61.4785 70.5742 60 70.5742H20C18.5215 70.5742 17.104 69.9868 16.0586 68.9414C15.0132 67.896 14.4258 66.4785 14.4258 65L14.4258 20.5742H12.5C11.6846 20.5742 10.9028 20.2504 10.3262 19.6738C9.74958 19.0972 9.42578 18.3154 9.42578 17.5L9.42969 17.3477C9.46737 16.5877 9.78559 15.8668 10.3262 15.3262C10.9028 14.7496 11.6846 14.4258 12.5 14.4258H24.4258V12.5C24.4258 10.3585 25.2758 8.30432 26.79 6.79004C28.3043 5.27576 30.3585 4.42578 32.5 4.42578L47.5 4.42578ZM32.5 30.5742C31.9893 30.5742 31.4998 30.7776 31.1387 31.1387C30.7776 31.4998 30.5742 31.9893 30.5742 32.5L30.5742 52.5C30.5742 53.0107 30.7776 53.5002 31.1387 53.8613C31.4998 54.2224 31.9893 54.4258 32.5 54.4258C33.0107 54.4258 33.5002 54.2224 33.8613 53.8613C34.2224 53.5002 34.4258 53.0107 34.4258 52.5V32.5C34.4258 31.9893 34.2224 31.4998 33.8613 31.1387C33.5002 30.7776 33.0107 30.5742 32.5 30.5742ZM47.5 30.5742C46.9893 30.5742 46.4998 30.7776 46.1387 31.1387C45.7776 31.4998 45.5742 31.9893 45.5742 32.5V52.5C45.5742 53.0107 45.7776 53.5002 46.1387 53.8613C46.4998 54.2224 46.9893 54.4258 47.5 54.4258C48.0107 54.4258 48.5002 54.2224 48.8613 53.8613C49.2224 53.5002 49.4258 53.0107 49.4258 52.5V32.5C49.4258 31.9893 49.2224 31.4998 48.8613 31.1387C48.5002 30.7776 48.0107 30.5742 47.5 30.5742ZM32.5 10.5742C31.9893 10.5742 31.4998 10.7776 31.1387 11.1387C30.7776 11.4998 30.5742 11.9893 30.5742 12.5V14.4258H49.4258V12.5C49.4258 11.9893 49.2224 11.4998 48.8613 11.1387C48.5002 10.7776 48.0107 10.5742 47.5 10.5742L32.5 10.5742Z" fill="#D54033" stroke="white" stroke-width="1.14914"/>
                                    </svg>
                                </div>

                                <!-- Title -->
                                <h3 style="width: 342px; max-width: 100%; color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 28px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.56px; margin: 0;">
                                    Cancel Transaction
                                </h3>

                                <!-- Description -->
                                <p style="width: 362px; max-width: 100%; color: var(--Greyscale-600, #364153); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.16px; margin: 0;">
                                    This will void the sale and reset the cart.<br>
                                    Cancel this transaction?
                                </p>

                                <!-- Summary Section -->
                                <div style="display: flex; padding: 24px 0; flex-direction: column; align-items: flex-start; gap: 20px; align-self: stretch; border-top: 1px solid var(--Greyscale-100, #E5E7EB);">
                                    <!-- Order ID -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            Order ID
                                        </span>
                                        <span id="cancel-transaction-order-id" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.18px;">
                                            -
                                        </span>
                                    </div>
                                    <!-- Customer Name -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            {{ trans('file.Customer Name') }}
                                        </span>
                                        <span id="cancel-transaction-customer-name" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.18px;">
                                            -
                                        </span>
                                    </div>
                                    <!-- Grand Total -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            {{ trans('file.grand total') }}
                                        </span>
                                        <span id="cancel-transaction-grand-total" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.18px;">
                                            $0.00
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Buttons -->
                            <div class="modal-footer" style="display: flex; padding: 24px; align-items: flex-start; gap: 12px; align-self: stretch;">
                                <button type="button" data-dismiss="modal" class="btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;">
                                    <span style="color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                        Cancel
                                    </span>
                                </button>
                                <button type="button" id="confirm-cancel-transaction" class="btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border-top: 1px solid rgba(255, 255, 255, 0.30); background: #D54033; box-shadow: 0 0 0 1px #B22E23, 0 0 0 2px #8B1E1E, 0 5px 2px 0 rgba(16, 24, 40, 0.05); cursor: pointer;">
                                    <span style="color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                        Cancel Transaction
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hold Transaction Confirmation Modal -->
                <div id="hold-transaction-confirm-modal" tabindex="-1" role="dialog" aria-labelledby="holdTransactionLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog" style="max-width: 620px;">
                        <div class="modal-content" style="display: flex; flex-direction: column; align-items: center; flex-shrink: 0; border-radius: 16px; background: var(--Greyscale-0, #FFF);">
                            <!-- Header -->
                            <div class="modal-header" style="display: flex; padding: 24px; justify-content: flex-end; align-items: center; gap: 10px; align-self: stretch;">
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; opacity: 1;">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>

                            <!-- Main Content -->
                            <div class="modal-body" style="display: flex; padding: 0 48px 40px 48px; flex-direction: column; justify-content: center; align-items: center; gap: 32px; align-self: stretch;">
                                <!-- Hold Icon -->
                                <div style="display: flex; width: 80px; height: 80px; aspect-ratio: 1/1; justify-content: center; align-items: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                                        <path d="M29.9998 9.96387C31.3354 9.96387 32.6159 10.495 33.5603 11.4395C34.5047 12.3839 35.0359 13.6644 35.0359 15V65C35.0359 66.3356 34.5047 67.6161 33.5603 68.5605C32.6159 69.505 31.3354 70.0361 29.9998 70.0361H17.4998C16.1641 70.0361 14.8836 69.505 13.9392 68.5605C12.9948 67.6161 12.4636 66.3356 12.4636 65L12.4636 15C12.4636 13.6644 12.9948 12.3839 13.9392 11.4395C14.8836 10.495 16.1641 9.96387 17.4998 9.96387L29.9998 9.96387ZM62.4998 9.96387C63.8354 9.96387 65.1159 10.495 66.0603 11.4395C67.0047 12.3839 67.5359 13.6644 67.5359 15V65C67.5359 66.3356 67.0047 67.6161 66.0603 68.5605C65.1159 69.505 63.8354 70.0361 62.4998 70.0361H49.9998C48.6641 70.0361 47.3836 69.505 46.4392 68.5605C45.4948 67.6161 44.9636 66.3356 44.9636 65V15C44.9636 13.6644 45.4948 12.3839 46.4392 11.4395C47.3836 10.495 48.6641 9.96387 49.9998 9.96387L62.4998 9.96387Z" fill="#E99F00" stroke="white" stroke-width="0.0718215"/>
                                    </svg>
                                </div>

                                <!-- Title -->
                                <h3 style="width: 342px; max-width: 100%; color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 28px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.56px; margin: 0;">
                                    Hold Transaction
                                </h3>

                                <!-- Description -->
                                <div style="width: 362px; max-width: 100%; text-align: center;">
                                    <p style="color: var(--Greyscale-600, #364153); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.16px; margin: 0 0 8px 0;">
                                        <span style="color: var(--Greyscale-600, #364153); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 700; line-height: 150%; letter-spacing: -0.16px;">This transaction will be on hold.</span> You can resume it from the Recent Transaction menu.
                                    </p>
                                    <p style="color: var(--Greyscale-600, #364153); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.16px; margin: 0;">
                                        Hold this transaction?
                                    </p>
                                </div>

                                <!-- Summary Section -->
                                <div style="display: flex; padding: 24px 0; flex-direction: column; align-items: flex-start; gap: 20px; align-self: stretch; border-top: 1px solid var(--Greyscale-100, #E5E7EB);">
                                    <!-- Order ID -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            Order ID
                                        </span>
                                        <span id="hold-transaction-order-id" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.18px;">
                                            -
                                        </span>
                                    </div>
                                    <!-- Customer Name -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            {{ trans('file.Customer Name') }}
                                        </span>
                                        <span id="hold-transaction-customer-name" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.18px;">
                                            -
                                        </span>
                                    </div>
                                    <!-- Grand Total -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                            {{ trans('file.grand total') }}
                                        </span>
                                        <span id="hold-transaction-grand-total" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.18px;">
                                            $0.00
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Buttons -->
                            <div class="modal-footer" style="display: flex; padding: 24px; align-items: flex-start; gap: 12px; align-self: stretch;">
                                <button type="button" data-dismiss="modal" class="btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;">
                                    <span style="color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                        Cancel
                                    </span>
                                </button>
                                <button type="button" id="confirm-hold-transaction" class="btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--Primary-500---Base, #2D71F8); box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05); cursor: pointer;">
                                    <span style="color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">
                                        Hold Transaction
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Success Modal -->
                <div id="order-success-modal" tabindex="-1" role="dialog" aria-labelledby="orderSuccessLabel" aria-hidden="true" class="modal fade text-left">
                    <div role="document" class="modal-dialog" style="max-width: 500px; margin: 1rem auto;">
                        <div class="modal-content" style="display: flex; flex-direction: column; align-items: center; flex-shrink: 0; border-radius: 12px; background: var(--Greyscale-0, #FFF); max-height: calc(100vh - 2rem); overflow: hidden;">
                            <!-- Header -->
                            <div class="modal-header" style="display: flex; padding: 16px 20px 12px 20px; justify-content: flex-end; align-items: center; gap: 10px; align-self: stretch; flex-shrink: 0;">
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; opacity: 1;">
                                    <span aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>

                            <!-- Main Content -->
                            <div class="modal-body" style="display: flex; padding: 0 32px 20px 32px; flex-direction: column; justify-content: center; align-items: center; gap: 16px; align-self: stretch; flex-shrink: 1; overflow-y: auto;">
                                <!-- Success Icon -->
                                <div style="display: flex; width: 60px; height: 60px; aspect-ratio: 1/1; justify-content: center; align-items: center; flex-shrink: 0;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 80 80" fill="none">
                                        <path d="M39.9995 4.42676C43.5321 4.42676 46.1477 6.97033 48.2651 9.00488L49.187 9.87695C49.4912 10.1589 49.792 10.4287 50.0884 10.6758C50.6863 11.1743 51.2293 11.5493 51.7036 11.7451H51.7046C52.1301 11.9221 52.7357 12.0295 53.4771 12.0908C54.2104 12.1514 55.0242 12.1642 55.8491 12.1768C58.8472 12.2228 62.5606 12.2495 65.1558 14.8447C67.7509 17.4399 67.7777 21.1533 67.8237 24.1514C67.8363 24.9763 67.8491 25.7901 67.9097 26.5234C67.9633 27.1721 68.052 27.7168 68.1919 28.1279L68.2554 28.2959V28.2979C68.4512 28.7734 68.8263 29.3157 69.3247 29.9131C69.8188 30.5053 70.4025 31.1155 70.9946 31.7344C73.0288 33.8545 75.5737 36.4678 75.5737 40.001C75.5737 43.5336 73.0292 46.1482 70.9946 48.2656L70.9956 48.2666C70.4034 48.8855 69.8191 49.4969 69.3247 50.0898C68.8262 50.6877 68.4512 51.2307 68.2554 51.7051V51.7061C68.0784 52.1316 67.971 52.7371 67.9097 53.4785C67.8491 54.2119 67.8363 55.0256 67.8237 55.8506C67.7777 58.8486 67.7509 62.562 65.1558 65.1572C62.5606 67.7524 58.8472 67.7791 55.8491 67.8252C55.0242 67.8378 54.2104 67.8505 53.4771 67.9111C52.7357 67.9724 52.1301 68.0799 51.7046 68.2568H51.7026C51.2271 68.4527 50.6848 68.8278 50.0874 69.3262C49.495 69.8204 48.8841 70.4038 48.2651 70.9961C46.1451 73.0303 43.5326 75.5752 39.9995 75.5752C36.4669 75.5752 33.8513 73.0316 31.7339 70.9971L30.812 70.125C30.5079 69.8431 30.207 69.5733 29.9106 69.3262C29.3127 68.8277 28.7697 68.4527 28.2954 68.2568H28.2944C27.8689 68.0799 27.2633 67.9724 26.522 67.9111C25.7886 67.8505 24.9749 67.8378 24.1499 67.8252C21.1519 67.7791 17.4384 67.7524 14.8433 65.1572C12.2481 62.562 12.2214 58.8486 12.1753 55.8506C12.1627 55.0256 12.15 54.2119 12.0894 53.4785C12.0281 52.7371 11.9206 52.1316 11.7437 51.7061V51.7041C11.5478 51.2285 11.1727 50.6863 10.6743 50.0889C10.18 49.4963 9.59587 48.8858 9.00342 48.2666C6.96932 46.1466 4.42529 43.5338 4.42529 40.001C4.42529 36.4678 6.9697 33.8519 9.00439 31.7344C9.59629 31.1158 10.1802 30.5047 10.6743 29.9121C11.1728 29.3142 11.5478 28.7712 11.7437 28.2969V28.2959C11.9206 27.8704 12.0281 27.2648 12.0894 26.5234C12.15 25.7901 12.1627 24.9763 12.1753 24.1514V24.1484C12.2366 21.1561 12.248 17.44 14.8433 14.8447C17.4384 12.2495 21.1519 12.2228 24.1499 12.1768C24.9748 12.1642 25.7898 12.1514 26.5239 12.0908C27.2666 12.0295 27.8718 11.9225 28.2935 11.7461L28.2964 11.7451C28.7719 11.5493 29.3142 11.1742 29.9116 10.6758C30.504 10.1816 31.1139 9.59718 31.7329 9.00488C33.853 6.9707 36.4664 4.42676 39.9995 4.42676ZM52.4995 30.5742C52.2465 30.5742 51.996 30.6239 51.7622 30.7207C51.5284 30.8175 51.3161 30.9598 51.1372 31.1387L35.4058 46.873L34.9995 47.2793L34.5933 46.873L28.8618 41.1387C28.5005 40.7773 28.0105 40.5742 27.4995 40.5742C26.9885 40.5742 26.4986 40.7773 26.1372 41.1387C25.7759 41.5 25.5728 41.99 25.5728 42.501C25.5728 43.012 25.7759 43.5019 26.1372 43.8633L33.6372 51.3633L33.7778 51.4912C33.9238 51.6111 34.0871 51.7086 34.2622 51.7812C34.4959 51.8781 34.7465 51.9287 34.9995 51.9287C35.2525 51.9287 35.5031 51.8781 35.7368 51.7812C35.9705 51.6844 36.183 51.5423 36.3618 51.3633L53.8618 33.8633C54.0407 33.6844 54.183 33.4721 54.2798 33.2383C54.3766 33.0045 54.4263 32.754 54.4263 32.501C54.4263 32.248 54.3766 31.9974 54.2798 31.7637C54.183 31.5299 54.0407 31.3176 53.8618 31.1387C53.6829 30.9598 53.4706 30.8175 53.2368 30.7207C53.0031 30.6239 52.7525 30.5742 52.4995 30.5742Z" fill="#2D71F8" stroke="white" stroke-width="1.14914"/>
                                    </svg>
                                </div>

                                <!-- Title -->
                                <h3 style="width: 100%; max-width: 100%; color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 22px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.44px; margin: 0; flex-shrink: 0;">
                                    Order success
                                </h3>

                                <!-- Description -->
                                <p style="width: 100%; max-width: 100%; color: var(--Greyscale-600, #364153); text-align: center; font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 140%; letter-spacing: -0.14px; margin: 0; flex-shrink: 0;">
                                    The order has been successfully processed.
                                </p>

                                <!-- Summary Section -->
                                <div style="display: flex; padding: 16px 0; flex-direction: column; align-items: flex-start; gap: 12px; align-self: stretch; border-top: 1px solid var(--Greyscale-100, #E5E7EB); flex-shrink: 0;">
                                    <!-- Order ID -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">
                                            Order ID
                                        </span>
                                        <span id="success-order-id" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 15px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.15px;">
                                            -
                                        </span>
                                    </div>
                                    <!-- Payment Method -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch; height:100%;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">
                                            Payment Method
                                        </span>
                                        <span id="success-payment-method" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 15px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.15px;">
                                            -
                                        </span>
                                    </div>
                                    <!-- Payment Time -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">
                                            Payment Time
                                        </span>
                                        <span id="success-payment-time" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 15px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.15px;">
                                            -
                                        </span>
                                    </div>
                                    <!-- Change (if applicable) -->
                                    <div id="success-change-row" style="display: none; justify-content: space-between; align-items: center; align-self: stretch;">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">
                                            Change
                                        </span>
                                        <span id="success-change" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 15px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.15px;">
                                            $0.00
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Buttons -->
                            <div class="modal-footer" style="display: flex; padding: 16px 20px; flex-direction: column; align-items: flex-start; gap: 10px; align-self: stretch; flex-shrink: 0; border-top: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <button type="button" id="print-receipt-btn" class="btn" style="display: flex; height: 44px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: none; background: var(--Primary-500---Base, #2D71F8); box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05); cursor: pointer;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="none" style="width: 18px; height: 18px; flex-shrink: 0;">
                                        <path d="M5.83545 6.66938V3.33466C5.83545 2.87423 6.2087 2.50098 6.66913 2.50098H13.3386C13.799 2.50098 14.1723 2.87423 14.1723 3.33466V6.66938" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.8357 14.1721H4.16834C3.24748 14.1721 2.50098 13.4256 2.50098 12.5047V8.33631C2.50098 7.41545 3.24748 6.66895 4.16834 6.66895H15.8399C16.7607 6.66895 17.5072 7.41545 17.5072 8.33631V9.16999" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.83545 9.17075H6.66913" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M9.17017 17.5067H6.66913C6.2087 17.5067 5.83545 17.1334 5.83545 16.673V11.6709H9.17017" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M17.2422 17.2422C15.7771 18.7073 13.4018 18.7073 11.9367 17.2422C10.4716 15.7771 10.4716 13.4018 11.9367 11.9367C13.4018 10.4716 15.7771 10.4716 17.2422 11.9367C17.9458 12.6402 18.341 13.5945 18.341 14.5895C18.341 15.5844 17.9458 16.5387 17.2422 17.2422V17.2422" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M13.5054 13.5174H15.5896" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M13.5029 15.661H15.5871" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span style="color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist, sans-serif; font-size: 15px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.15px;">
                                        Print Receipt
                                    </span>
                                </button>
                                <button type="button" id="email-receipt-btn" class="btn" style="display: flex; height: 44px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="none" style="width: 18px; height: 18px; flex-shrink: 0;">
                                        <path d="M2.5 5.83333C2.5 5.39131 2.67559 4.96738 2.98816 4.65482C3.30072 4.34226 3.72464 4.16667 4.16667 4.16667H15.8333C16.2754 4.16667 16.6993 4.34226 17.0118 4.65482C17.3244 4.96738 17.5 5.39131 17.5 5.83333V14.1667C17.5 14.6087 17.3244 15.0326 17.0118 15.3452C16.6993 15.6577 16.2754 15.8333 15.8333 15.8333H4.16667C3.72464 15.8333 3.30072 15.6577 2.98816 15.3452C2.67559 15.0326 2.5 14.6087 2.5 14.1667V5.83333Z" stroke="#364153" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M2.5 5.83333L10 10.8333L17.5 5.83333" stroke="#364153" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span id="email-receipt-btn-text" style="color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 15px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.15px;">
                                        Email Receipt
                                    </span>
                                </button>
                                <!-- Inline email input (shown when no email on file) -->
                                <div id="email-receipt-input-row" style="display: none; width: 100%; gap: 8px; align-items: center; flex-direction: row; flex-wrap: nowrap;">
                                    <input type="email" id="email-receipt-manual-input" placeholder="Enter email address" style="flex: 1; height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--Greyscale-200, #D1D5DC); font-family: Geist, sans-serif; font-size: 14px; outline: none; min-width: 0;" />
                                    <button type="button" id="email-receipt-send-btn" style="height: 40px; padding: 0 16px; border-radius: 8px; border: none; background: var(--Primary-500---Base, #2D71F8); color: #fff; font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; cursor: pointer; white-space: nowrap; flex-shrink: 0;">Send</button>
                                </div>
                                <!-- Email receipt feedback message -->
                                <div id="email-receipt-feedback" style="display: none; width: 100%; padding: 8px 12px; border-radius: 8px; font-family: Geist, sans-serif; font-size: 13px; font-weight: 500; text-align: center;"></div>
                                <button type="button" id="new-order-btn" class="btn" style="display: flex; height: 44px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;">
                                    <span style="color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist, sans-serif; font-size: 15px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.15px;">
                                        New Order
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- today sale & profit modal (combined with tabs) -->
                <div id="today-sale-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left modern-modal-custom" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; display: none; pointer-events: none; z-index: 1050;">
                    <div class="modal-backdrop-custom" style="backdrop-filter: blur(8px); background: rgba(10, 10, 10, 0.2); position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1040; display: none; pointer-events: none;"></div>
                    <div role="document" class="modal-dialog-custom" style="display: none; align-items: center; justify-content: center; padding: 12px; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1050; width: 100%; height: 100%; pointer-events: none;">
                        <div class="modal-content-custom" style="display: flex; width: 656px; max-width: 90vw; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF);">
                            <!-- Header -->
                            <div class="modal-header-custom" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <h5 class="modal-title-custom" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">Today's Sale & Profit</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="modal-close-custom" style="width: 20px; height: 20px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                            <!-- Tabs -->
                            <div class="sale-profit-tabs" style="display: flex; height: 40px; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                <button class="sale-profit-tab active" data-tab="sales" style="display: flex; padding: 12px 16px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 12px; font-weight: 500; letter-spacing: -0.12px; background: none; border: none; border-bottom: 2px solid var(--Greyscale-900, #030712); cursor: pointer;">Sales</button>
                                <button class="sale-profit-tab" data-tab="profit" style="display: flex; padding: 12px 16px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 12px; font-weight: 500; letter-spacing: -0.12px; background: none; border: none; border-bottom: 2px solid transparent; cursor: pointer;">Profit</button>
                            </div>
                            <!-- Body -->
                            <div class="modal-body-custom" style="display: flex; padding: 24px; flex-direction: column; align-items: flex-start; gap: 16px; align-self: stretch; max-height: 60vh; overflow-y: auto;">
                                <!-- Sales Tab Content -->
                                <div class="sale-profit-tab-content active" id="sales-content" style="display: flex; flex-direction: column; align-items: flex-start; gap: 0; align-self: stretch; width: 100%;">
                                    <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Cash in Hand</span>
                                        <span class="cash_in_hand_sale" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                    </div>
                                    <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Total Sale Amount</span>
                                        <span class="total_sale_amount" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                    </div>
                                    <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Total Payment</span>
                                        <span class="total_payment" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                    </div>
                                    <div class="register-data-row register-data-row-indent" style="display: flex; padding: 16px 0 16px 32px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-50, #F3F4F6);">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Cash Payment</span>
                                        <span class="cash_payment" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                    </div>
                                    <div class="register-data-row register-data-row-indent" style="display: flex; padding: 16px 0 16px 32px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-50, #F3F4F6);">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Credit Card Payment</span>
                                        <span class="credit_card_payment" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                    </div>
                                    <div class="register-data-row register-data-row-indent" style="display: flex; padding: 16px 0 16px 32px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-50, #F3F4F6);">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Deposit Payment</span>
                                        <span class="deposit_payment" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                    </div>
                                    <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Total Sale Return</span>
                                        <span class="total_sale_return" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                    </div>
                                    <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                        <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Total Expense</span>
                                        <span class="total_expense" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                    </div>
                                    <div class="register-data-row" style="display: flex; padding: 16px; justify-content: space-between; align-items: center; align-self: stretch; background: var(--Primary-50, #EBF2FE); border-radius: 8px; margin-top: 8px;">
                                        <span style="color: var(--Primary-500---Base, #2D71F8); font-family: Geist, sans-serif; font-size: 14px; font-weight: 600; letter-spacing: -0.14px;">Total Cash</span>
                                        <span class="total_cash" style="color: var(--Primary-500---Base, #2D71F8); font-family: Geist, sans-serif; font-size: 14px; font-weight: 600; letter-spacing: -0.14px;"></span>
                                    </div>
                                </div>
                                <!-- Profit Tab Content -->
                                <div class="sale-profit-tab-content" id="profit-content" style="display: none; flex-direction: column; align-items: flex-start; gap: 16px; align-self: stretch; width: 100%;">
                                    <!-- Location Dropdown -->
                                    <div style="display: flex; align-items: center; gap: 8px; align-self: stretch;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink: 0;">
                                            <path d="M8 8.66667C9.28866 8.66667 10.3333 7.62201 10.3333 6.33333C10.3333 5.04467 9.28866 4 8 4C6.71134 4 5.66667 5.04467 5.66667 6.33333C5.66667 7.62201 6.71134 8.66667 8 8.66667Z" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8 14C10 11.3333 13.3333 9.13807 13.3333 6.33333C13.3333 3.52858 10.9455 1.33333 8 1.33333C5.05448 1.33333 2.66667 3.52858 2.66667 6.33333C2.66667 9.13807 6 11.3333 8 14Z" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <select required name="warehouseId" class="form-control" style="flex: 1; height: 40px; padding: 8px 12px; border-radius: 8px; border: 1px solid var(--Greyscale-100, #E5E7EB); font-family: Geist, sans-serif; font-size: 14px; color: var(--Greyscale-900, #030712);">
                                            <option value="0">All Locations</option>
                                            @foreach($lims_warehouse_list as $warehouse)
                                            <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Profit Data -->
                                    <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 0; align-self: stretch;">
                                        <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                            <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Product Revenue</span>
                                            <span class="product_revenue" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                        </div>
                                        <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                            <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Product Cost</span>
                                            <span class="product_cost" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                        </div>
                                        <div class="register-data-row" style="display: flex; padding: 16px 0; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);">
                                            <span style="color: var(--Greyscale-400, #6A7282); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;">Expense</span>
                                            <span class="expense_amount" style="color: var(--Greyscale-900, #030712); font-family: Geist, sans-serif; font-size: 14px; font-weight: 500; letter-spacing: -0.14px;"></span>
                                        </div>
                                        <div class="register-data-row" style="display: flex; padding: 16px; justify-content: space-between; align-items: center; align-self: stretch; background: var(--Primary-50, #EBF2FE); border-radius: 8px; margin-top: 8px;">
                                            <span style="color: var(--Primary-500---Base, #2D71F8); font-family: Geist, sans-serif; font-size: 14px; font-weight: 600; letter-spacing: -0.14px;">Profit</span>
                                            <span class="profit" style="color: var(--Primary-500---Base, #2D71F8); font-family: Geist, sans-serif; font-size: 14px; font-weight: 600; letter-spacing: -0.14px;"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- today profit modal (kept for compatibility but hidden) -->
                <div id="today-profit-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left" style="display: none;">
                    <div role="document" class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Today Profit')}}</h5>
                                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <select required name="warehouseId" class="form-control">
                                            <option value="0">{{__('db.All Warehouse')}}</option>
                                            @foreach($lims_warehouse_list as $warehouse)
                                            <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12 mt-2">
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <td>{{__('db.Product Revenue')}}:</td>
                                                    <td class="product_revenue text-right"></td>
                                                </tr>
                                                <tr>
                                                    <td>{{__('db.Product Cost')}}:</td>
                                                    <td class="product_cost text-right"></td>
                                                </tr>
                                                <tr>
                                                    <td>{{__('db.Expense')}}:</td>
                                                    <td class="expense_amount text-right"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>{{__('db.Profit')}}:</strong></td>
                                                    <td class="profit text-right"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Order Details -->
            <div class="order-3" style="flex: 0 0 320px; min-width: 320px; max-width: 320px; padding: 0; height: 100%; display: flex; flex-direction: column; overflow: hidden;">
                <div class="pos-order-container" style="height: 100%;">
                    <div class="pos-order-header">
                        <div class="pos-order-title">{{ trans('file.Order Details') }} <span id="order-number">#ORD-2110</span></div>
                    </div>
                    <div class="pos-order-form">
                        <div class="pos-form-group">
                            <div class="pos-form-label">{{ trans('file.Customer Name') }}</div>
                            <div class="pos-form-input-wrapper">
                                <div class="pos-form-input">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20.008px; height: 20.008px; flex-shrink: 0;">
                                        <circle cx="10.0043" cy="10.0041" r="7.50312" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M13.3389 13.3388C13.2419 13.0949 13.0915 12.8758 12.8987 12.6977V12.6977C12.5738 12.3958 12.1468 12.2278 11.7032 12.2275H8.30595C7.86215 12.2278 7.43484 12.3958 7.10962 12.6977V12.6977C6.91724 12.8762 6.76689 13.0952 6.66943 13.3388" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="10.0042" cy="8.54521" r="1.87578" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <input type="text" id="customer-name-input" placeholder="{{ trans('file.Enter customer name') }}" value="" autocomplete="off" autocomplete="new-password" data-1p-ignore="true" data-lpignore="true" data-form-type="other" name="customer-search" spellcheck="false">
                                </div>
                                <button type="button" class="pos-form-add-btn" data-toggle="modal" data-target="#addCustomer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                                        <path d="M4.16675 10H15.8334" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10 4.1665V15.8332" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="pos-form-group">
                            <div class="pos-form-label">{{ trans('file.Sales Reference Number') }}</div>
                            <div class="pos-form-input">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20.008px; height: 20.008px; flex-shrink: 0;">
                                    <path d="M11.184 8.8662C11.2246 8.90692 11.2245 8.97285 11.1839 9.01351C11.1432 9.05416 11.0772 9.05416 11.0365 9.01351C10.9959 8.97285 10.9958 8.90692 11.0364 8.8662C11.056 8.84659 11.0825 8.83558 11.1102 8.83558C11.1379 8.83558 11.1644 8.84659 11.184 8.8662" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9.97267 6.53613H12.3387C12.9648 6.53613 13.4725 7.04375 13.4725 7.66994V10.0351C13.4721 10.3361 13.3521 10.6246 13.139 10.8371L10.1377 13.8383C9.69471 14.281 8.97677 14.281 8.53374 13.8383L6.16942 11.4749C5.72673 11.0318 5.72673 10.3139 6.16942 9.87086L9.17067 6.86961C9.38319 6.65648 9.67169 6.53652 9.97267 6.53613V6.53613Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.91808 11.2246L3.9185 12.5293L4.13359 14.1516C4.25218 15.0503 4.9571 15.7586 5.85514 15.8815L7.48248 16.0983L8.78469 17.0904C9.50563 17.6416 10.5064 17.6416 11.2274 17.0904L12.5313 16.095L14.1553 15.8799C15.0557 15.7602 15.7642 15.052 15.8843 14.1516L16.1011 12.5243L17.1015 11.2213C17.6518 10.5006 17.6518 9.50085 17.1015 8.78024L16.1011 7.47553L15.886 5.85319C15.765 4.95293 15.0558 4.24541 14.1553 4.12664L12.5279 3.90988L11.2257 2.9178C10.5048 2.36659 9.50397 2.36659 8.78302 2.9178L7.47915 3.90988L5.85514 4.12497C4.95536 4.2453 4.24765 4.95335 4.12775 5.85319L3.911 7.48053L2.91808 8.78358C2.36715 9.50399 2.36715 10.5042 2.91808 11.2246Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <input type="text" id="reference-no-modern" name="reference_no" placeholder="{{ trans('file.Enter reference number') }}" value="">
                            </div>
                        </div>
                        <div class="pos-form-group" style="height:100%;">
                            <div class="pos-form-label">{{ trans('file.Payment Method') }}</div>
                            <div class="pos-payment-methods" style="height: 100%; justify-content: space-evenly; align-items: center;">
                                <div class="pos-payment-row">
                                    @if(in_array("cash", $options))
                                    <div class="pos-payment-card">
                                        <div class="pos-payment-card-btn cash active" data-payment="cash">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                                <path d="M29.1666 26.6665H31.6666C33.9678 26.6665 35.8333 24.801 35.8333 22.4998V10.8332C35.8333 8.53198 33.9678 6.6665 31.6666 6.6665L13.3333 6.6665C11.0321 6.6665 9.16663 8.53198 9.16663 10.8332V13.3332" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <rect x="4.16663" y="13.3335" width="25" height="20" rx="2.87286" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <circle cx="16.6666" cy="23.3335" r="2.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M24.1667 21.6665V24.9998" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M9.16671 21.6665V24.9998" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div class="pos-payment-card-label">{{ trans('file.Cash') }}</div>
                                    </div>
                                    @endif
                                    @if(in_array("card", $options))
                                    <div class="pos-payment-card">
                                        <div class="pos-payment-card-btn {{ !in_array("cash", $options) && in_array("card", $options) ? 'active' : 'inactive' }}" data-payment="card">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none" style="width: 40px; height: 40px; flex-shrink: 0;">
                                                <path d="M5 13.3333L35 13.3333" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M15.0001 19.9998H11.6667" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M21.6667 29.9998H10C7.23858 29.9998 5 27.7613 5 24.9998L5 11.6665C5 8.90508 7.23858 6.6665 10 6.6665L30 6.6665C32.7614 6.6665 35 8.90508 35 11.6665V19.9998" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M31.6666 26.6665C31.6666 28.5075 30.1742 29.9998 28.3333 29.9998" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M36.6666 26.6665C36.6666 31.2689 32.9356 34.9998 28.3333 34.9998" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div class="pos-payment-card-label">{{ trans('file.Card/QR') }}</div>
                                    </div>
                                    @endif
                                </div>
                                <div class="pos-payment-row">
                                    @if(in_array("credit_sale", $options))
                                    <div class="pos-payment-card">
                                        <div class="pos-payment-card-btn {{ !in_array("cash", $options) && !in_array("card", $options) && in_array("credit_sale", $options) ? 'active' : 'inactive' }}" data-payment="credit">
                                            <i class="dripicons-clock"></i>
                                        </div>
                                        <div class="pos-payment-card-label">Credit Sale</div>
                                    </div>
                                    @endif
                                    @if(in_array("wallet", $options))
                                    <div class="pos-payment-card">
                                        <div class="pos-payment-card-btn {{ !in_array("cash", $options) && !in_array("card", $options) && !in_array("credit_sale", $options) && in_array("wallet", $options) ? 'active' : 'inactive' }}" data-payment="wallet">
                                            <i class="dripicons-wallet"></i>
                                        </div>
                                        <div class="pos-payment-card-label">Wallet</div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pos-grand-total">
                        <div class="pos-grand-total-label">{{ trans('file.grand total') }}</div>
                        <div class="pos-grand-total-value" id="pos-grand-total-display">$0.00</div>
                    </div>
                    <div class="pos-process-payment-btn">
                        <button type="button" id="process-payment-btn-modern" class="btn btn-primary" style="width: 100%; background: #2D71F8; border: none; border-radius: 12px; height: 48px; font-family: 'Geist', sans-serif; font-size: 16px; font-weight: 500; color: #FFFFFF; letter-spacing: -0.16px; box-shadow: 0px 0px 0px 1px #1F75F6, 0px 0px 0px 2px #105AC9, 0px 5px 2px 0px rgba(16, 24, 40, 0.05);">
                            {{ trans('file.Process Payment') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
<section id="print-layout" class="">
</section>
<div style="width:100%;max-width:350px;position:fixed;top:5%;left:50%;transform:translateX(-50%);z-index:9999">
    <button type="button" class="btn btn-danger" id="closeScannerBtn" style="display:none"><i class="fa fa-close"></i></button>
    <div id="reader" style="width:100%;"></div>
</div>

<!-- Floating POS Calculator (draggable) -->
<div id="pos-calculator-float" class="pos-calculator-float">
    <div class="pos-calculator">
        <div class="pos-calculator-header">
            <span><i class="fa fa-calculator mr-1"></i>Calculator</span>
            <button type="button" class="close-calc" aria-label="Close">&times;</button>
        </div>
        <input id="calc-display" type="text" class="calc-display" value="0" readonly>
        <div class="keys">
            <button class="btn btn-ac calc-btn" data-value="AC">AC</button>
            <button class="btn btn-ce calc-btn" data-value="CE">CE</button>
            <button class="btn btn-op calc-btn" data-value="%">%</button>
            <button class="btn btn-op calc-btn" data-value="÷">÷</button>

            <button class="btn btn-num calc-btn" data-value="7">7</button>
            <button class="btn btn-num calc-btn" data-value="8">8</button>
            <button class="btn btn-num calc-btn" data-value="9">9</button>
            <button class="btn btn-op calc-btn" data-value="x">x</button>

            <button class="btn btn-num calc-btn" data-value="4">4</button>
            <button class="btn btn-num calc-btn" data-value="5">5</button>
            <button class="btn btn-num calc-btn" data-value="6">6</button>
            <button class="btn btn-op calc-btn" data-value="-">-</button>

            <button class="btn btn-num calc-btn" data-value="1">1</button>
            <button class="btn btn-num calc-btn" data-value="2">2</button>
            <button class="btn btn-num calc-btn" data-value="3">3</button>
            <button class="btn btn-op calc-btn" data-value="+">+</button>

            <button class="btn btn-num calc-btn" data-value="0">0</button>
            <button class="btn btn-num calc-btn" data-value=".">.</button>
            <div></div>
            <button class="btn btn-eq calc-btn" data-value="=">=</button>
        </div>
    </div>
    
</div>

@endsection


@push('scripts')
<script>
// Translation variables for JavaScript
var translations = {
    'QR expires in': '{{__('db.QR expires in')}}',
    'Expired': '{{__('db.Expired')}}',
    'Payment Completed': '{{__('db.Payment Completed')}}',
    'Payment Failed': '{{__('db.Payment Failed')}}',
    'Awaiting Payment': '{{__('db.Awaiting Payment')}}',
    'Order': '{{__('db.Order')}}',
    'Processing': '{{__('db.Processing')}}',
    'Unexpected response format': '{{__('db.Unexpected response format')}}',
    'Error': '{{__('db.Error')}}',
    'PPN Service': '{{__('db.PPN Service')}}',
    'Gift Card': '{{__('db.Gift Card')}}',
    'Digital Gift Card': '{{__('db.Digital Gift Card')}}',
    'Mobile Topup': '{{__('db.Mobile Topup')}}',
    'Mobile Recharge': '{{__('db.Mobile Recharge')}}',
    'SIM Service': '{{__('db.SIM Service')}}',
    'SIM Activation': '{{__('db.SIM Activation')}}',
    'Ready': '{{__('db.Ready')}}',
    'added to cart successfully': '{{__('db.added to cart successfully')}}',
    'Success': '{{__('db.Success')}}',
    'Close': '{{__('db.Close')}}',
    'Transaction Details': '{{__('db.Transaction Details')}}',
    'Transaction ID': '{{__('db.Transaction ID')}}',
    'Transaction Date': '{{__('db.Transaction Date')}}',
    'Face Value': '{{__('db.Face Value')}}',
    'Product Information': '{{__('db.Product Information')}}',
    'SKU ID': '{{__('db.SKU ID')}}',
    'Product Name': '{{__('db.Product Name')}}',
    'Gift Card Details': '{{__('db.Gift Card Details')}}',
    'Card Number': '{{__('db.Card Number')}}',
    'PIN': '{{__('db.PIN')}}',
    'Expiration Date': '{{__('db.Expiration Date')}}',
    'Certificate': '{{__('db.Certificate')}}',
    'Download Certificate': '{{__('db.Download Certificate')}}',
    'Topup Details': '{{__('db.Topup Details')}}',
    'Operator Transaction ID': '{{__('db.Operator Transaction ID')}}',
    'Local Currency Amount': '{{__('db.Local Currency Amount')}}',
    'SIM Information': '{{__('db.SIM Information')}}',
    'SIM Number': '{{__('db.SIM Number')}}',
    'Mobile Number': '{{__('db.Mobile Number')}}',
    'Default Tax': '{{__('db.Default Tax')}}'
};

// ========================================
// MOBILE POS FUNCTIONALITY
// ========================================

// Detect mobile device
function isMobileDevice() {
    return window.innerWidth <= 768 || /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

function isIosSafari() {
    return /iPad|iPhone|iPod/.test(navigator.userAgent) ||
        (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
}

// Load full invoice in a hidden iframe and print after content is rendered (iOS-safe).
function printPosReceipt(url, onComplete) {
    var existing = document.getElementById('pos-print-iframe');
    if (existing && existing.parentNode) {
        existing.parentNode.removeChild(existing);
    }

    var iframe = document.createElement('iframe');
    iframe.id = 'pos-print-iframe';
    iframe.setAttribute('aria-hidden', 'true');
    iframe.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden';
    document.body.appendChild(iframe);

    var cleanedUp = false;
    var cleanup = function() {
        if (cleanedUp) return;
        cleanedUp = true;
        if (iframe.parentNode) {
            iframe.parentNode.removeChild(iframe);
        }
        if (typeof onComplete === 'function') {
            onComplete();
        }
    };

    var triggerPrint = function() {
        var delay = isIosSafari() ? 750 : 250;
        setTimeout(function() {
            try {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            } catch (e) {
                console.error('POS receipt print failed, opening invoice page:', e);
                window.open(url, '_blank');
                cleanup();
                return;
            }

            try {
                iframe.contentWindow.onafterprint = cleanup;
            } catch (e) {}

            setTimeout(cleanup, isIosSafari() ? 120000 : 30000);
        }, delay);
    };

    var waitForImages = function(doc) {
        if (!doc) {
            triggerPrint();
            return;
        }

        var images = doc.querySelectorAll('img');
        if (!images.length) {
            triggerPrint();
            return;
        }

        var pending = 0;
        var finished = false;
        var finish = function() {
            if (finished) return;
            finished = true;
            triggerPrint();
        };

        Array.prototype.forEach.call(images, function(img) {
            if (img.complete) {
                return;
            }
            pending++;
            img.addEventListener('load', function() {
                pending--;
                if (pending <= 0) {
                    finish();
                }
            });
            img.addEventListener('error', function() {
                pending--;
                if (pending <= 0) {
                    finish();
                }
            });
        });

        if (pending === 0) {
            finish();
        } else {
            setTimeout(finish, 3000);
        }
    };

    iframe.onload = function() {
        var doc = iframe.contentDocument || iframe.contentWindow.document;
        waitForImages(doc);
    };

    iframe.onerror = function() {
        window.open(url, '_blank');
        cleanup();
    };

    iframe.src = url;
}

// Initialize mobile POS
function initMobilePOS() {
    if (isMobileDevice()) {
        document.body.classList.add('mobile-pos-active');
    } else {
        document.body.classList.remove('mobile-pos-active');
    }
}

// Mobile drawer functions
function openMobileCartDrawer() {
    document.getElementById('mobile-cart-drawer').classList.add('active');
    document.getElementById('mobile-cart-backdrop').classList.add('active');
    document.body.style.overflow = 'hidden';
    updateMobileCartItems();
}

function closeMobileCartDrawer() {
    document.getElementById('mobile-cart-drawer').classList.remove('active');
    document.getElementById('mobile-cart-backdrop').classList.remove('active');
    document.body.style.overflow = '';
}

function openMobileCheckoutDrawer() {
    closeMobileCartDrawer();
    setTimeout(function() {
        document.getElementById('mobile-checkout-drawer').classList.add('active');
        document.getElementById('mobile-checkout-backdrop').classList.add('active');
        document.body.style.overflow = 'hidden';
        updateMobileCheckoutSummary();
    }, 100);
}

function closeMobileCheckoutDrawer() {
    document.getElementById('mobile-checkout-drawer').classList.remove('active');
    document.getElementById('mobile-checkout-backdrop').classList.remove('active');
    document.body.style.overflow = '';
}

function openMobileSidebar() {
    document.getElementById('mobile-sidebar').classList.add('active');
    document.getElementById('mobile-sidebar-backdrop').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeMobileSidebar() {
    document.getElementById('mobile-sidebar').classList.remove('active');
    document.getElementById('mobile-sidebar-backdrop').classList.remove('active');
    document.body.style.overflow = '';
}

// Mobile confirmation drawer functions
function openMobileCancelConfirmDrawer() {
    document.getElementById('mobile-cancel-confirm-drawer').classList.add('active');
    document.getElementById('mobile-confirm-backdrop').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeMobileCancelConfirmDrawer() {
    document.getElementById('mobile-cancel-confirm-drawer').classList.remove('active');
    document.getElementById('mobile-confirm-backdrop').classList.remove('active');
    document.body.style.overflow = '';
}

function openMobileHoldConfirmDrawer() {
    document.getElementById('mobile-hold-confirm-drawer').classList.add('active');
    document.getElementById('mobile-confirm-backdrop').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeMobileHoldConfirmDrawer() {
    document.getElementById('mobile-hold-confirm-drawer').classList.remove('active');
    document.getElementById('mobile-confirm-backdrop').classList.remove('active');
    document.body.style.overflow = '';
}

function openMobileCardQrDrawer() {
    document.getElementById('mobile-card-qr-drawer').classList.add('active');
    document.getElementById('mobile-card-qr-backdrop').classList.add('active');
    document.body.style.overflow = 'hidden';
    var grandTotal = $("#pos-grand-total-display").text() || "$0.00";
    $('#mobile-card-qr-total').text(grandTotal);
}

function closeMobileCardQrDrawer() {
    document.getElementById('mobile-card-qr-drawer').classList.remove('active');
    document.getElementById('mobile-card-qr-backdrop').classList.remove('active');
    document.body.style.overflow = '';
}

function openMobileQrPaymentDrawer() {
    document.getElementById('mobile-qr-payment-drawer').classList.add('active');
    document.getElementById('mobile-qr-payment-backdrop').classList.add('active');
    document.body.style.overflow = 'hidden';
    var grandTotal = $("#pos-grand-total-display").text() || "$0.00";
    $('#mobile-qr-confirm-amount').text(grandTotal);
    
    // Reset mobile QR view
    $('#mobile-qr-confirm-section').show();
    $('#mobile-qr-display-section').hide();
}

function closeMobileQrPaymentDrawer() {
    document.getElementById('mobile-qr-payment-drawer').classList.remove('active');
    document.getElementById('mobile-qr-payment-backdrop').classList.remove('active');
    document.body.style.overflow = '';
}

// Update mobile cart display
function updateMobileCartDisplay() {
    var grandTotalText = $('#pos-grand-total-display').text() || '$0.00';
    $('#mobile-grand-total').text(grandTotalText);
    
    var itemCount = $('#tbody-id tr').length;
    var cartBadge = document.getElementById('mobile-cart-count');
    var cartItemCountLabel = document.getElementById('mobile-cart-item-count');
    
    if (itemCount > 0) {
        cartBadge.textContent = itemCount;
        cartBadge.style.display = 'flex';
    } else {
        cartBadge.style.display = 'none';
    }
    
    if (cartItemCountLabel) {
        cartItemCountLabel.textContent = '(' + itemCount + ')';
    }
    
    // Update summary values
    var subtotal = $('#pos-total-value').text() || '$0.00';
    var discount = $('#pos-discount-value').text() || '-$0.00';
    var tax = $('#pos-tax-value').text() || '$0.00';
    
    $('#mobile-subtotal').text(subtotal);
    $('#mobile-discount').text(discount);
    $('#mobile-tax').text(tax);
    $('#mobile-total').text(grandTotalText);
    
    // Update checkout drawer values too
    $('#mobile-checkout-subtotal').text(subtotal);
    $('#mobile-checkout-discount').text(discount);
    $('#mobile-checkout-tax').text(tax);
    $('#mobile-checkout-total').text(grandTotalText);
}

// Update mobile cart items in drawer
function updateMobileCartItems() {
    var cartContainer = document.getElementById('mobile-cart-items');
    var emptyState = document.getElementById('mobile-cart-empty-state');
    var rows = $('#tbody-id tr');
    
    // Clear existing items except empty state
    $(cartContainer).find('.mobile-cart-item').remove();
    
    if (rows.length === 0) {
        emptyState.style.display = 'flex';
        return;
    }
    
    emptyState.style.display = 'none';
    
    rows.each(function(index) {
        var $row = $(this);
        var productName = $row.find('.product-title').text().trim() || $row.find('td:first').text().trim();
        var price = $row.find('.product-price').val() || $row.find('td:eq(1) input').val() || '0';
        var qty = $row.find('.qty').val() || '1';
        var productId = $row.data('product-id') || index;
        var imgSrc = $row.data('image') || $row.attr('data-image') || '{{url("images/tillmate_placeholder_v2.svg")}}';
        
        var itemHtml = '<div class="mobile-cart-item" data-row-index="' + index + '">' +
            '<img src="' + imgSrc + '" alt="" class="mobile-cart-item-img">' +
            '<div class="mobile-cart-item-details">' +
                '<div class="mobile-cart-item-name">' + productName + '</div>' +
                '<div class="mobile-cart-item-price">$' + parseFloat(price).toFixed(2) + '</div>' +
                '<div class="mobile-cart-item-qty">' +
                    '<button class="mobile-qty-btn mobile-qty-minus" data-index="' + index + '">−</button>' +
                    '<span class="mobile-qty-value">' + qty + '</span>' +
                    '<button class="mobile-qty-btn mobile-qty-plus" data-index="' + index + '">+</button>' +
                '</div>' +
            '</div>' +
            '<button class="mobile-cart-item-delete" data-index="' + index + '">' +
                '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">' +
                    '<path d="M2 4H14" stroke="#DC2626" stroke-width="1.5" stroke-linecap="round"/>' +
                    '<path d="M5.33337 4V2.66667C5.33337 2.29848 5.63185 2 6.00004 2H10C10.3682 2 10.6667 2.29848 10.6667 2.66667V4" stroke="#DC2626" stroke-width="1.5" stroke-linecap="round"/>' +
                    '<path d="M12.6667 4V13.3333C12.6667 13.7015 12.3682 14 12 14H4.00004C3.63185 14 3.33337 13.7015 3.33337 13.3333V4" stroke="#DC2626" stroke-width="1.5" stroke-linecap="round"/>' +
                '</svg>' +
            '</button>' +
        '</div>';
        
        $(cartContainer).append(itemHtml);
    });
}

// Update mobile checkout summary
function updateMobileCheckoutSummary() {
    updateMobileCartDisplay();
    
    // Sync customer input
    var customerName = $('#customer-name-input').val() || '';
    $('#mobile-customer-input').val(customerName);
    
    // Sync reference input
    var refNo = $('#reference-no-modern').val() || '';
    $('#mobile-reference-input').val(refNo);
}

$(document).ready(function(){
    // Set POS context flag for digital items integration
    localStorage.setItem('pos_context', 'true');
    // ========================================
    // INITIALIZE MOBILE POS
    // ========================================
    initMobilePOS();
    
    // Listen for window resize to toggle mobile mode
    $(window).on('resize', function() {
        initMobilePOS();
    });
    
    // Mobile cart bar click - open cart drawer
    $('#mobile-cart-bar-top').on('click', function() {
        openMobileCartDrawer();
    });
    
    // Mobile cart drawer close
    $('#mobile-cart-close, #mobile-cart-backdrop').on('click', function() {
        closeMobileCartDrawer();
    });
    
    // Mobile checkout drawer close
    $('#mobile-checkout-close, #mobile-checkout-backdrop').on('click', function() {
        closeMobileCheckoutDrawer();
    });
    
    // Mobile sidebar toggle
    $('#mobile-menu-btn').on('click', function() {
        openMobileSidebar();
    });
    
    $('#mobile-sidebar-close, #mobile-sidebar-backdrop').on('click', function() {
        closeMobileSidebar();
    });
    
    // Mobile proceed to checkout
    $('#mobile-proceed-checkout').on('click', function() {
        openMobileCheckoutDrawer();
    });
    
    // Mobile checkout button (arrow button)
    $('#mobile-checkout-btn').on('click', function() {
        var itemCount = $('#tbody-id tr').length;
        if (itemCount > 0) {
            openMobileCheckoutDrawer();
        } else {
            openMobileCartDrawer();
        }
    });
    
    // Mobile cancel button
    $('#mobile-cancel-btn').on('click', function() {
        if (typeof confirmCancel === 'function') {
            confirmCancel();
        } else {
            $('#cancel-btn').click();
        }
    });
    
    // Mobile hold button
    $('#mobile-hold-btn').on('click', function() {
        $('#draft-btn').click();
    });
    
    // Mobile process payment
    $('#mobile-process-payment').on('click', function() {
        // Sync customer input
        var mobileCustomer = $('#mobile-customer-input').val();
        if (mobileCustomer) {
            $('#customer-name-input').val(mobileCustomer).trigger('change');
        }
        
        // Sync reference input
        var mobileRef = $('#mobile-reference-input').val();
        if (mobileRef) {
            $('#reference-no-modern').val(mobileRef);
            $('input[name="reference_no"]').val(mobileRef);
        }
        
        // Get selected payment method
        var paymentMethod = $('.mobile-payment-method-btn.active').data('payment');
        
        closeMobileCheckoutDrawer();
        
        setTimeout(function() {
            if (paymentMethod === 'card') {
                if (document.body.classList.contains('mobile-pos-active')) {
                    openMobileCardQrDrawer();
                } else {
                    $('#card-qr-btn').click();
                }
            } else {
                // Default to cash
                $('#cash-btn').click();
            }
        }, 200);
    });

    // Mobile Card/QR Drawer handlers
    $('#mobile-card-qr-close, #mobile-card-qr-backdrop').on('click', function() {
        closeMobileCardQrDrawer();
    });

    $('#mobile-choose-qr').on('click', function() {
        closeMobileCardQrDrawer();
        setTimeout(function() {
            openMobileQrPaymentDrawer();
        }, 300);
    });

    $('#mobile-choose-card').on('click', function() {
        closeMobileCardQrDrawer();
        // Trigger desktop card flow
        $('#credit-card-btn').click();
    });

    // Mobile QR Payment Drawer handlers
    $('#mobile-qr-payment-close, #mobile-qr-payment-backdrop').on('click', function() {
        closeMobileQrPaymentDrawer();
        clearQrTimers();
        $('#mobile-qr-payment-img').attr('src', '');
    });

    $('#mobile-qr-confirm-yes').on('click', function() {
        // Prepare data
        var amountText = $('#pos-grand-total-display').text() || '0';
        var cleanedAmount = amountText.toString().replace(/[^\d.-]/g, '');
        var orderId = 'POS-' + Date.now();
        var subdomain = '{{ $subdomain ?? "" }}';

        // Show loading/waiting state in mobile drawer
        $('#mobile-qr-confirm-section').hide();
        $('#mobile-qr-display-section').css('display', 'flex');
        $('#mobile-qr-payment-img').attr('src', ''); // loading...
        $('#mobile-qr-timer').text('02:00');

        // Create transaction (re-use polling logic)
        $.ajax({
            url: '/create-powertranz-transaction',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: { order_id: orderId, amount: cleanedAmount },
            success: function(response) {
                if (response.success) {
                    var qrUrl = '/qr-cash.php?' + $.param({
                        amount: cleanedAmount,
                        order_id: orderId,
                        subdomain: subdomain
                    });
                    $('#mobile-qr-payment-img').attr('src', qrUrl);
                    
                    // Start global polling and timers
                    startQrCountdown(function() { 
                        // re-generate logic if needed - for now simple
                    });
                    startPolling(orderId);
                }
            }
        });
    });

    $('#mobile-qr-confirm-no').on('click', function() {
        closeMobileQrPaymentDrawer();
    });

    $('#mobile-qr-back-to-methods').on('click', function() {
        closeMobileQrPaymentDrawer();
        clearQrTimers();
        setTimeout(function() {
            openMobileCardQrDrawer();
        }, 300);
    });
    
    // Mobile payment method selection
    $('.mobile-payment-methods .mobile-payment-method-btn').on('click', function() {
        $('.mobile-payment-methods .mobile-payment-method-btn').removeClass('active');
        $(this).addClass('active');
    });
    
    // Mobile cart quantity buttons (delegated)
    $(document).on('click', '.mobile-qty-plus', function() {
        var index = $(this).data('index');
        var $row = $('#tbody-id tr').eq(index);
        $row.find('.plus').click();
        setTimeout(function() {
            updateMobileCartItems();
            updateMobileCartDisplay();
        }, 100);
    });
    
    $(document).on('click', '.mobile-qty-minus', function() {
        var index = $(this).data('index');
        var $row = $('#tbody-id tr').eq(index);
        $row.find('.minus').click();
        setTimeout(function() {
            updateMobileCartItems();
            updateMobileCartDisplay();
        }, 100);
    });
    
    // Mobile cart delete button (delegated)
    $(document).on('click', '.mobile-cart-item-delete', function() {
        var index = $(this).data('index');
        var $row = $('#tbody-id tr').eq(index);
        $row.find('.ibtnDel').click();
        setTimeout(function() {
            updateMobileCartItems();
            updateMobileCartDisplay();
        }, 100);
    });
    
    // Mobile sidebar links
    $('#mobile-recent-transactions').on('click', function(e) {
        e.preventDefault();
        closeMobileSidebar();
        setTimeout(function() {
            $('#recentTransaction').modal('show');
        }, 300);
    });
    
    $('#mobile-register-details').on('click', function(e) {
        e.preventDefault();
        closeMobileSidebar();
        setTimeout(function() {
            $('#register-details-btn-modern').click();
        }, 300);
    });
    
    // Mobile confirmation drawer event listeners
    $('#mobile-cancel-confirm-close, #mobile-cancel-confirm-cancel').on('click', function() {
        closeMobileCancelConfirmDrawer();
    });
    
    $('#mobile-confirm-backdrop').on('click', function(e) {
        if ($(e.target).is('#mobile-confirm-backdrop')) {
            closeMobileCancelConfirmDrawer();
            closeMobileHoldConfirmDrawer();
        }
    });
    
    $('#mobile-cancel-confirm-action').on('click', function() {
        closeMobileCancelConfirmDrawer();
        setTimeout(function() {
            cancel($('table.order-list tbody tr:last').index());
        }, 200);
    });
    
    $('#mobile-hold-confirm-close, #mobile-hold-confirm-cancel').on('click', function() {
        closeMobileHoldConfirmDrawer();
    });
    
    $('#mobile-hold-confirm-action').on('click', function() {
        closeMobileHoldConfirmDrawer();
        setTimeout(function() {
            $('#confirm-hold-transaction').click();
        }, 200);
    });
    
    $('#mobile-today-sales').on('click', function(e) {
        e.preventDefault();
        closeMobileSidebar();
        setTimeout(function() {
            $('#today-sale-profit-btn-modern').click();
        }, 300);
    });
    
    // Mobile fullscreen button
    $('#mobile-fullscreen-btn').on('click', function() {
        $('#btnFullscreen').click();
    });
    
    // Mobile customer input sync
    $('#mobile-customer-input').on('input', function() {
        var val = $(this).val();
        $('#customer-name-input').val(val);
    });
    
    // Keep mobile cart display in sync when cart changes
    // Override or hook into the existing cart update function
    var originalUpdateGrandTotal = window.updateGrandTotal;
    if (typeof window.updateGrandTotal === 'undefined') {
        // Create a MutationObserver to watch for cart changes
        var cartObserver = new MutationObserver(function(mutations) {
            updateMobileCartDisplay();
        });
        
        var tbodyElement = document.getElementById('tbody-id');
        if (tbodyElement) {
            cartObserver.observe(tbodyElement, { childList: true, subtree: true });
        }
        
        // Also observe the grand total display
        var grandTotalElement = document.getElementById('pos-grand-total-display');
        if (grandTotalElement) {
            var grandTotalObserver = new MutationObserver(function(mutations) {
                updateMobileCartDisplay();
            });
            grandTotalObserver.observe(grandTotalElement, { characterData: true, childList: true, subtree: true });
        }
    }
    
    // Initial update of mobile cart display
    setTimeout(function() {
        updateMobileCartDisplay();
    }, 1000);
    
    // ========================================
    // END MOBILE POS INITIALIZATION
    // ========================================
    
    // Log tenant name and database to console
    console.log('Tenant: {{ $subdomain }}.usetillmate.com');
    console.log('Database: {{ env("DB_PREFIX") }}{{ $subdomain }}');
    
    // Get and log database entry count
    $.ajax({
        url: '/database-count',
        type: 'GET',
        success: function(response) {
            if (response.success) {
                console.log('Total Database Entries:', response.total_entries);
                console.log('Database Name:', response.database_name);
                console.log('Table Counts:', response.table_counts);
            } else {
                console.log('Error getting database count:', response.error);
            }
        },
        error: function(xhr, status, error) {
            console.log('Failed to get database count:', error);
        }
    });
    
    // Note: Powertranz transaction will be created when QR code is generated
    
    // Configurable QR/poll timeout duration in seconds
    var QR_TIMEOUT_SECONDS = 180; // 3 minutes

    // Track active QR polling so retry can cancel it
    var qrPollInterval = null;
    var qrPollStopTimer = null;
    var lastQrOrderId = null;
    var qrCountdownTimer = null;
    var qrTimeLeft = QR_TIMEOUT_SECONDS;

    function clearQrTimers() {
        if (qrPollInterval) { clearInterval(qrPollInterval); qrPollInterval = null; }
        if (qrPollStopTimer) { clearTimeout(qrPollStopTimer); qrPollStopTimer = null; }
        if (qrCountdownTimer) { clearInterval(qrCountdownTimer); qrCountdownTimer = null; }
    }

    // Clear only polling-related timers, keep countdown running
    function clearPollingTimers() {
        if (qrPollInterval) { clearInterval(qrPollInterval); qrPollInterval = null; }
        if (qrPollStopTimer) { clearTimeout(qrPollStopTimer); qrPollStopTimer = null; }
    }

    function startQrCountdown(onExpire) {
        qrTimeLeft = QR_TIMEOUT_SECONDS;
        if (qrCountdownTimer) { clearInterval(qrCountdownTimer); }

        function formatTime(sec) {
            var m = Math.floor(sec / 60);
            var s = sec % 60;
            return (m < 10 ? '0' + m : '' + m) + ':' + (s < 10 ? '0' + s : '' + s);
        }

        // Update timer display in new format (MM:SS)
        $('#qr-timer').text(formatTime(qrTimeLeft));
        $('#mobile-qr-timer').text(formatTime(qrTimeLeft));
        qrCountdownTimer = setInterval(function() {
            qrTimeLeft -= 1;
            if (qrTimeLeft <= 0) {
                clearInterval(qrCountdownTimer);
                qrCountdownTimer = null;
                $('#qr-timer').text('00:00');
                $('#mobile-qr-timer').text('00:00');
                if (typeof onExpire === 'function') onExpire();
                return;
            }
            // Update timer display in new format (MM:SS)
            $('#qr-timer').text(formatTime(qrTimeLeft));
            $('#mobile-qr-timer').text(formatTime(qrTimeLeft));
        }, 1000);
    }

    // Function to start polling for transaction status
    function startPolling(orderId) {
        // Cancel any previous polling but DO NOT stop countdown
        clearPollingTimers();

        lastQrOrderId = orderId;

        qrPollInterval = setInterval(function() {
            $.ajax({
                url: '/powertranz-transaction-status/' + orderId,
                type: 'GET',
                success: function(statusResponse) {
                    if (statusResponse.success) {
                        console.log('Polling - Transaction Status:', statusResponse.transaction.status, '| Order ID:', statusResponse.transaction.order_id, '| Amount:', statusResponse.transaction.amount);

                        // Handle UI for QR flow if modal or mobile drawer is open
                        var isQrVisible = $('#qr-display-section').is(':visible');
                        var isMobileQrVisible = $('#mobile-qr-display-section').is(':visible');
                        
                        if (isQrVisible || isMobileQrVisible) {
                            var $status = $('#qr-status');
                            var $retry = $('#qr-retry-btn');
                            
                            if (statusResponse.transaction.status === 'completed') {
                                // Success tick and continue sale
                                if (isQrVisible) $status.html('<span class="text-success"><i class="fa fa-check-circle mr-1"></i> ' + translations['Payment Completed'] + '</span>');
                                if (isQrVisible) $retry.hide();
                                
                                // Stop polling and finalize sale
                                clearPollingTimers();
                                
                                // Optionally auto-close QR modal and submit sale
                                setTimeout(function() {
                                    if (isQrVisible) $('#qr-payment-modal').modal('hide');
                                    if (isMobileQrVisible) closeMobileQrPaymentDrawer();
                                    
                                    // Trigger existing submit flow (only if not already submitting)
                                    if (!isPaymentFormSubmitting) {
                                        $('.payment-form').submit();
                                    } else {
                                        console.log('QR payment: Form already submitting, skipping duplicate');
                                    }
                                }, 1200);
                            } else if (statusResponse.transaction.status === 'failed' || statusResponse.transaction.status === 'declined' || statusResponse.transaction.status === 'error') {
                                if (isQrVisible) $status.html('<span class="text-danger"><i class="fa fa-times-circle mr-1"></i> ' + translations['Payment Failed'] + '</span>');
                                if (isQrVisible) $retry.show();
                            } else {
                                // pending/in-progress
                                if (isQrVisible) $status.html('<span class="text-info"><i class="fa fa-spinner fa-spin mr-1"></i> ' + translations['Awaiting Payment'] + '...</span>');
                                if (isQrVisible) $retry.hide();
                            }
                        }
                    } else {
                        console.log('Polling - Error getting transaction status:', statusResponse.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Polling - Failed to get transaction status:', error);
                }
            });
        }, 2000); // Poll every 2 seconds
        
        // Tie polling lifetime to the same timeout as the QR countdown
        qrPollStopTimer = setTimeout(function() {
            if (qrPollInterval) { clearInterval(qrPollInterval); qrPollInterval = null; }
            console.log('Polling stopped by timeout');
        }, QR_TIMEOUT_SECONDS * 1000);
    }
    
    // QR Payment separate flow
    $('#qr-payment-btn').on('click', function() {
        // Check if Powertranz is configured
        @if(!$powertranz_config['is_configured'])
            // Show Powertranz configuration modal
            $('#powertranz-config-modal').modal('show');
            return false;
        @endif
        
        // Prepare confirmation modal
        var amountText = $('#grand-total').text() || $('input[name="grand_total"]').val() || '0';
        var cleanedAmount = amountText.toString().replace(/[^\d.-]/g, '');
        if (!cleanedAmount || cleanedAmount === '' || isNaN(parseFloat(cleanedAmount))) {
            cleanedAmount = '0.00';
        }

        // Handle zero amount -> show empty section
        if (parseFloat(cleanedAmount) <= 0) {
            $('#qr-display-section').hide();
            $('#qr-confirm-section').hide();
            $('#qr-empty-section').show();
            $('#qr-payment-modal').modal('show');
            // close button on empty
            $('#qr-empty-close-btn').off('click').on('click', function() {
                $('#qr-payment-modal').modal('hide');
            });
            return;
        }

        // Display in confirm section
        $('#qr-confirm-amount').text(amountText);
        $('#qr-display-section').hide();
        $('#qr-empty-section').hide();
        $('#qr-confirm-section').show();
        $('#qr-payment-modal').modal('show');

        // Wire up confirm buttons
        $('#qr-confirm-yes').off('click').on('click', function() {
            // Proceed to generate QR
            var amount = cleanedAmount;
            var orderId = 'POS-' + Date.now();
            // var description = 'POS QR Payment';
            var subdomain = '{{ $subdomain ?? "" }}';

            // Show QR section
            $('#qr-display-section').css('display', 'flex');
            $('#qr-confirm-section').hide();
            $('#qr-payment-img').attr('src', ''); // clear existing QR first
            $('#qr-order-id').text(translations['Order'] + ': ' + orderId);
            $('#qr-status').html('<span class="text-info"><i class="fa fa-spinner fa-spin mr-1"></i> ' + translations['Awaiting Payment'] + '...</span>').hide();
            $('#qr-retry-btn').hide();
            $('#qr-timer').text('02:00'); // Initialize timer display

            // Create Powertranz transaction for polling
            $.ajax({
                url: '/create-powertranz-transaction',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                // data: { order_id: orderId, amount: amount, description: description },
                data: { order_id: orderId, amount: amount },
                success: function(response) {
                    if (response.success) {
                        // After successful initiate, generate fresh QR
                        var qrUrl = '/qr-cash.php?' + $.param({
                            amount: amount,
                            order_id: orderId,
                            subdomain: subdomain
                        });
                        $('#qr-payment-img').attr('src', qrUrl);
                        // Start countdown and on expire regenerate
                        startQrCountdown(function() { regenerateQr(cleanedAmount); });
                        startPolling(orderId);
                    } else {
                        console.log('Error creating QR Powertranz transaction:', response.error);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Failed to create QR Powertranz transaction:', error);
                }
            });
        });

        $('#qr-confirm-no').off('click').on('click', function() {
            $('#qr-payment-modal').modal('hide');
        });

        // Helper to regenerate QR with a new order ID
        function regenerateQr(amountValue) {
            var amount = amountValue;
            var orderId = 'POS-' + Date.now();
            // var description = f 'POS QR Payment';
            var subdomain = '{{ $subdomain ?? "" }}';

            // Clear any current polling & QR
            clearQrTimers();
            $('#qr-payment-img').attr('src', '');
            $('#qr-order-id').text(translations['Order'] + ': ' + orderId);
            $('#qr-status').html('<span class="text-info"><i class="fa fa-spinner fa-spin mr-1"></i> ' + translations['Awaiting Payment'] + '...</span>').hide();
            $('#qr-retry-btn').hide();
            $('#qr-timer').text('02:00'); // Reset timer display
            $.ajax({
                url: '/create-powertranz-transaction',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                // data: { order_id: orderId, amount: amount, description: description },
                data: { order_id: orderId, amount: amount },
                success: function(response) {
                    if (response.success) {
                        var qrUrl = '/qr-cash.php?' + $.param({
                            amount: amount,
                            order_id: orderId,
                            subdomain: subdomain
                        });
                        $('#qr-payment-img').attr('src', qrUrl);
                        startQrCountdown(function() { regenerateQr(amountValue); });
                        startPolling(orderId);
                    } else {
                        console.log('Error creating QR Powertranz transaction:', response.error);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Failed to create QR Powertranz transaction:', error);
                }
            });
        }

        // Retry: clear current QR, regenerate a fresh one, initiate PTZ and restart polling
        $('#qr-retry-btn').off('click').on('click', function() {
            regenerateQr(cleanedAmount);
        });

        // When QR modal closes, clear QR image, statuses, countdown and stop all timers
        $('#qr-payment-modal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
            clearQrTimers();
            $('#qr-payment-img').attr('src', '');
            $('#qr-order-id').text('').hide();
            $('#qr-status').html('').hide();
            $('#qr-timer').text('02:00');
            $('#qr-retry-btn').hide();
            $('#qr-display-section').hide();
            $('#qr-empty-section').hide();
            $('#qr-confirm-section').show();
        });
    });
});
</script>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    const closeScannerBtn = document.getElementById("closeScannerBtn");
    const scanner = document.getElementById("reader");
    const html5Qrcode = new Html5Qrcode('reader');

    function barcode() {
        const qrCodeSuccessCallback = (decodedText, decodedResult) => {
            if (decodedText) {
                document.getElementById('lims_productcodeSearch').value = decodedText;
                html5Qrcode.stop();
                closeScannerBtn.style.display = "none";
            }
        };

        const config = {
            fps: 30,
            qrbox: { width: 300, height: 100 },
            // 👇 Add this line to support Code128
            // formatsToSupport: [ Html5QrcodeSupportedFormats.CODE_128 ]
        };

        html5Qrcode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback);
        closeScannerBtn.style.display = "inline-block";
    }

    closeScannerBtn.addEventListener("click", function () {
        closeScannerBtn.style.display = "none";
        html5Qrcode.stop();
    });
</script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    ////Start the code is for SaleproSaas///
    // Invoice limit check disabled - no limit enforced for now
    ////End the code is for SaleproSaas///

    ///NOT NEEDED - Check///
    $("ul#sale").siblings('a').attr('aria-expanded','true');
    $("ul#sale").addClass("show");
    $("ul#sale #sale-pos-menu").addClass("active");
    ///NOT NEEDED - Check///

    ///start code for mobile////
    var isMobile = false;
    if (($(window).width() < 767)) {
        isMobile = true;
    }

    // Initialize new mobile POS class synchronously before legacy mobile check
    // This ensures the new mobile view takes precedence over legacy mobile behavior
    if (window.innerWidth <= 768 || /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
        document.body.classList.add('mobile-pos-active');
    }

    // Check if new mobile POS view is active - don't use legacy mobile hiding
    var isNewMobilePOS = document.body.classList.contains('mobile-pos-active');

    if(isMobile ==  true && !isNewMobilePOS){
        $('.table-container').hide();
        $('.more-payment-options > div > div').addClass('dropdown-menu');
        $('#collapseProducts').addClass('collapse');
        $('#grand-total-m').html($('input[name="grand_total"]').val());
    }


    @if($lims_pos_setting_data)
    var public_key = <?php echo json_encode($lims_pos_setting_data->stripe_public_key) ?>;
    @endif
    var without_stock = <?php echo json_encode($general_setting->without_stock) ?>;
    var alert_product = <?php echo json_encode($alert_product) ?>;
    var currency = <?php echo json_encode($currency) ?>;
    // Default to JMD if currency is null
    if (!currency || currency === null) {
        currency = {
            id: 1,
            code: 'JMD',
            name: 'Jamaican Dollar',
            exchange_rate: 1.0
        };
    }
    var valid;
    var authUser = <?php echo json_encode($authUser) ?>;
    // array data depend on warehouse
    var lims_product_array = [];
    var product_code = [];
    var product_name = [];
    var product_qty = [];
    var product_type = [];
    var product_id = [];
    var product_list = [];
    var qty_list = [];

    // array data with selection
    var product_price = [];
    var wholesale_price = [];
    var cost = [];
    var product_discount = [];
    var tax_rate = [];
    var tax_name = [];
    var tax_method = [];
    var unit_name = [];
    var unit_operator = [];
    var unit_operation_value = [];
    var is_imei = [];
    var is_variant = [];
    var gift_card_amount = [];
    var gift_card_expense = [];

    // temporary array
    var temp_unit_name = [];
    var temp_unit_operator = [];
    var temp_unit_operation_value = [];

    var deposit = <?php echo json_encode($deposit) ?>;
    var points = <?php echo json_encode($points) ?>;
    var reward_point_setting = <?php echo json_encode($lims_reward_point_setting_data) ?>;

    @if($lims_pos_setting_data)
    var product_row_number = <?php echo json_encode($lims_pos_setting_data->product_number) ?>;
    @endif
    var rowindex;
    var customer_group_rate;
    var row_product_price;
    var pos;
    var keyboard_active = <?php echo json_encode($keybord_active); ?>;
    var role_id = <?php echo json_encode(\Auth::user()->role_id) ?>;
    var warehouse_id = $('#warehouse_id').val();
    var coupon_list = <?php echo json_encode($lims_coupon_list) ?>;
    // Currency is already defined above, ensure it's not null
    if (!currency || currency === null) {
        currency = {
            id: 1,
            code: 'JMD',
            name: 'Jamaican Dollar',
            exchange_rate: 1.0
        };
    }
    var currencyChange = false;
    var all_permission = '<?php echo json_encode($all_permission) ?>';
    var next_page_url;
    
    // Function to convert USD to JMD - simple backend call
    function convertUsdToJmd(usdAmount, callback) {
        if (!usdAmount || isNaN(usdAmount) || usdAmount <= 0) {
            callback(0);
            return;
        }
        
        $.ajax({
            url: '{{ route("sales.convert-usd-to-jmd") }}',
            method: 'GET',
            data: { usd_amount: usdAmount },
            dataType: 'json',
            timeout: 10000,
            success: function(response) {
                if (response && response.success && response.jmd_amount) {
                    var jmdAmount = parseFloat(response.jmd_amount);
                    callback(jmdAmount);
                } else {
                    // Fallback conversion
                    var fallbackRate = 157.49;
                    var jmdAmount = parseFloat((usdAmount * fallbackRate).toFixed(2));
                    callback(jmdAmount);
                }
            },
            error: function(xhr, status, error) {
                // Fallback conversion
                var fallbackRate = 157.49;
                var jmdAmount = parseFloat((usdAmount * fallbackRate).toFixed(2));
                callback(jmdAmount);
            }
        });
    }

    // Global handler for unhandled promise rejections (for debugging)
    window.addEventListener('unhandledrejection', function(event) {
        console.warn('Unhandled promise rejection:', event.reason);
        // Prevent default browser error logging if needed
        // event.preventDefault();
    });

    $(window).on('load', async function () {
        console.log('POS page loaded', {initial_warehouse_id: warehouse_id});
        
        await getProduct(warehouse_id);

        var customer_id = $('#customer_id').val();
        var cus_gr_rt = await $.get('{{ url("sales/getcustomergroup") }}/' + customer_id);
        customer_group_rate = (cus_gr_rt / 100);

        isCashRegisterAvailable(warehouse_id);

        //Get featured product data on right section
        // Show loading spinner
        $('#pos-loading-spinner').show();
        
        $.get('{{ url("sales/getproducts") }}/' + warehouse_id + '/featured/1', function(response) {
            console.log('initial featured products loaded', {product_count: response.data && response.data.name ? response.data.name.length : 0});
            populateProduct(response);
        }).fail(function() {
            // Hide spinner on error
            $('#pos-loading-spinner').hide();
        });


        //Get recents sale when clicking recent transaction button
        $.get('{{url("sales/recent-sale")}}', function(data) {
            populateRecentSale(data);
        });
        //Get recents draft when clicking recent transaction button
        $.get('{{url("/sales/recent-draft")}}', function(data) {
            populateRecentDraft(data);
        });
        processDraftData();

        // Apply default Tax & Discount from General Settings on POS load
        var defaultTaxRate = parseFloat('{{ $general_setting->default_tax_rate ?? 0 }}') || 0;
        var defaultDiscountType = '{{ $general_setting->default_discount_type ?? 'Flat' }}';
        var defaultDiscountValue = parseFloat('{{ $general_setting->default_discount_value ?? 0 }}') || 0;

        // Ensure tax select has the default option and select it
        var $taxSelect = $('#order-tax-rate-select');
        if ($taxSelect.length) {
            if ($taxSelect.find('option[value="' + defaultTaxRate + '"]').length === 0) {
                $taxSelect.append('<option value="' + defaultTaxRate + '">' + translations['Default Tax'] + ' (' + defaultTaxRate + '%)</option>');
            }
            $taxSelect.val(defaultTaxRate);
        }
        // Set discount type and value
        var $discountType = $('#order-discount-type');
        var $discountValue = $('#order-discount-val');
        if ($discountType.length) { $discountType.val(defaultDiscountType); }
        if ($discountValue.length) { $discountValue.val(defaultDiscountValue); }

        // Recalculate totals to reflect defaults immediately
        calculateGrandTotal();

    })

    ///category button (legacy - disabled to prevent modal)
    // $('#category-filter').on('click', function(e){
    //     e.stopPropagation();
    //     // Ensure PPN section is hidden and table container is shown
    //     $('.ppn-section').addClass('d-none');
    //     $('.table-container').removeClass('d-none');
    //     
    //     $('.filter-window').show('slide', {direction: 'right'}, 'fast');
    //     $('.category').show();
    //     $('.brand').hide();
    //     $('.products-m').hide();
    //     $(".table-container").removeClass('brand').removeClass('featured').addClass('category');
    // });

    //click on category image on the filter window shown after clicking the category button
    $(document).on('click','.category-img', function(e){
        e.preventDefault();
        e.stopPropagation();
        
        // Cancel any pending PPN requests and hide PPN section
        cancelPpnRequests();
        $('.ppn-section').addClass('d-none');
        $('.ppn-loading').removeClass('d-none');
        $('.ppn-giftcards-content').addClass('d-none');
        $('.ppn-topups-content').addClass('d-none');
        $('.ppn-sims-content').addClass('d-none');
        $('#product-grid-container').show();
        $('.table-container').removeClass('d-none');
        
        // Get fresh warehouse_id from DOM
        var current_warehouse_id = $('#warehouse_id').val();
        var category_id = $(this).data('category');
        
        console.log('category-img clicked', {category_id: category_id, warehouse_id: current_warehouse_id});
        
        $('.filter-window').hide('slide', {direction: 'right'}, 'fast');
        $(".table-container").children().remove();
        // Show loading spinner
        $('#pos-loading-spinner').show();
        
        $.get('{{ url("sales/getproducts") }}/' + current_warehouse_id + '/category/'+ category_id, function(response) {
            populateProduct(response);
        }).fail(function() {
            // Hide spinner on error
            $('#pos-loading-spinner').hide();
        });

        if(isMobile == true){
            $('.filter-window').show('slide', {direction: 'right'}, 'fast');
        }
    });

    ///brand button
    $('#brand-filter').on('click', function(e){
        e.stopPropagation();
        // Ensure PPN section is hidden and table container is shown
        $('.ppn-section').addClass('d-none');
        $('.table-container').removeClass('d-none');
        
        $('.filter-window').show('slide', {direction: 'right'}, 'fast');
        $('.brand').show();
        $('.category').hide();
        $('.products-m').hide();
        $(".table-container").removeClass('category').removeClass('featured').addClass('brand');
    });

    //click on brand image on the filter window shown after clicking the brand button
    $(document).on('click','.brand-img', function(e){
        e.preventDefault();
        e.stopPropagation();
        
        // Get fresh warehouse_id from DOM
        var current_warehouse_id = $('#warehouse_id').val();
        var brand_id = $(this).data('brand');
        
        console.log('brand-img clicked', {brand_id: brand_id, warehouse_id: current_warehouse_id});
        
        $('.filter-window').hide('slide', {direction: 'right'}, 'fast');
        $(".table-container").children().remove();
        // Show loading spinner
        $('#pos-loading-spinner').show();
        
        $.get('{{ url("sales/getproducts") }}/' + current_warehouse_id + '/brand/'+ brand_id, function(response) {
            populateProduct(response);
        }).fail(function() {
            // Hide spinner on error
            $('#pos-loading-spinner').hide();
        });

        if(isMobile == true){
            $('.filter-window').show('slide', {direction: 'right'}, 'fast');
        }
    });

    ///featured button
    $('#featured-filter').on('click', function(e){
        // Get fresh warehouse_id from DOM
        var current_warehouse_id = $('#warehouse_id').val();
        
        console.log('featured-filter clicked', {warehouse_id: current_warehouse_id});
        
        // Leaving PPN view (Digital)
        document.body.classList.remove('ppn-active');

        // Cancel any pending PPN requests and hide PPN section
        cancelPpnRequests();
        $('.ppn-section').addClass('d-none');
        $('.ppn-loading').removeClass('d-none');
        $('.ppn-giftcards-content').addClass('d-none');
        $('.ppn-topups-content').addClass('d-none');
        $('.ppn-sims-content').addClass('d-none');
        
        // Ensure PPN section is hidden and product grid container and table container are shown
        $('#product-grid-container').show();
        $('.table-container').removeClass('d-none');
        
        // Hide breadcrumb when viewing featured products
        $('#breadcrumb-container').hide();
        
        $(".table-container").removeClass('category').removeClass('brand').addClass('featured');

        // Show loading spinner
        $('#pos-loading-spinner').show();
        
        $.get('{{ url("sales/getproducts") }}/' + current_warehouse_id + '/featured/1', function(response) {
            console.log('featured products response', {product_count: response.data && response.data.name ? response.data.name.length : 0});
            populateProduct(response);
        }).fail(function(xhr, status, error) {
            console.error('featured products fetch failed', {error: error});
            // Hide spinner on error
            $('#pos-loading-spinner').hide();
        });

        // Only use legacy mobile behavior if new mobile POS is not active
        if(isMobile == true && !document.body.classList.contains('mobile-pos-active')){
            e.stopPropagation();
            $(".product_list_mobile.table-container").show();
            $('.product_list_mobile').html('');
            let featured_products = $(".table-container .product-grid").clone();
            $('.product_list_mobile').html(featured_products);
            $('.filter-window').show('slide', {direction: 'right'}, 'fast');
            $('.brand').hide();
            $('.category').hide();
        }
    });

    ///ppn button
    $('#ppn-filter').on('click', function(e){
        $(".table-container").removeClass('featured').removeClass('category').removeClass('brand');

        // Entering PPN view (Digital)
        document.body.classList.add('ppn-active');
        
        // Hide product grid container and show PPN section
        $('#product-grid-container').hide();
        $('.ppn-section').removeClass('d-none');
        $('.table-container').addClass('d-none');

        // Reset loading states before loading
        $('.ppn-loading').removeClass('d-none');
        $('.ppn-giftcards-content').addClass('d-none');
        $('.ppn-topups-content').addClass('d-none');
        $('.ppn-sims-content').addClass('d-none');

        // Load PPN content via AJAX
        loadPpnContent();

        // Only use legacy mobile behavior if new mobile POS is not active
        if(isMobile == true && !document.body.classList.contains('mobile-pos-active')){
            e.stopPropagation();
            $('.filter-window').show('slide', {direction: 'right'}, 'fast');
        }
    });

    // Add back button functionality for PPN section
    $(document).on('click', '#ppn-back-btn', function(e){
        e.preventDefault();
        
        // Leaving PPN view (Digital)
        document.body.classList.remove('ppn-active');

        // Cancel any pending PPN requests
        cancelPpnRequests();
        
        // Hide PPN section and show product grid container and table container
        $('.ppn-section').addClass('d-none');
        $('.ppn-loading').removeClass('d-none');
        $('.ppn-giftcards-content').addClass('d-none');
        $('.ppn-topups-content').addClass('d-none');
        $('.ppn-sims-content').addClass('d-none');
        $('#product-grid-container').show();
        $('.table-container').removeClass('d-none');
        
        // Switch to featured tab
        $('.pos-tab-btn').removeClass('active');
        $('#featured-filter').addClass('active');
        
        // Hide breadcrumb
        $('#breadcrumb-container').hide();
        
        // Load featured products
        $('#featured-filter-legacy').trigger('click');
    });

    // Track pending PPN AJAX requests
    var ppnAjaxRequests = {
        giftcards: null,
        topups: null,
        sims: null
    };

    function cancelPpnRequests() {
        // Cancel any pending AJAX requests
        if (ppnAjaxRequests.giftcards && typeof ppnAjaxRequests.giftcards.abort === 'function') {
            ppnAjaxRequests.giftcards.abort();
            ppnAjaxRequests.giftcards = null;
        }
        if (ppnAjaxRequests.topups && typeof ppnAjaxRequests.topups.abort === 'function') {
            ppnAjaxRequests.topups.abort();
            ppnAjaxRequests.topups = null;
        }
        if (ppnAjaxRequests.sims && typeof ppnAjaxRequests.sims.abort === 'function') {
            ppnAjaxRequests.sims.abort();
            ppnAjaxRequests.sims = null;
        }
    }

    function loadPpnContent() {
        // Only load if ppn-section is visible
        if ($('.ppn-section').hasClass('d-none')) {
            return;
        }

        // Cancel any pending requests first
        cancelPpnRequests();

        // Reset loading states
        $('.ppn-loading').removeClass('d-none');
        $('.ppn-giftcards-content').addClass('d-none');
        $('.ppn-topups-content').addClass('d-none');
        $('.ppn-sims-content').addClass('d-none');

        // Load Gift Cards - Store XHR object, not promise
        var giftcardsXhr = $.ajax({
            url: '{{ route("ppn.giftcards") }}',
            method: 'GET'
        });
        ppnAjaxRequests.giftcards = giftcardsXhr;
        giftcardsXhr.done(function(response) {
            // Only update if ppn-section is still visible
            if (!$('.ppn-section').hasClass('d-none')) {
                $('.ppn-giftcards-content').html($(response).find('.ppn-giftcards-content').html() || response);
                $('.ppn-giftcards-content').removeClass('d-none');
                $('.ppn-loading').addClass('d-none');
            }
            ppnAjaxRequests.giftcards = null;
        }).fail(function() {
            ppnAjaxRequests.giftcards = null;
        });

        // Load Mobile Topups - Store XHR object, not promise
        var topupsXhr = $.ajax({
            url: '{{ route("ppn.topups") }}',
            method: 'GET'
        });
        ppnAjaxRequests.topups = topupsXhr;
        topupsXhr.done(function(response) {
            // Only update if ppn-section is still visible
            if (!$('.ppn-section').hasClass('d-none')) {
                $('.ppn-topups-content').html($(response).find('.ppn-topups-content').html() || response);
                $('.ppn-topups-content').removeClass('d-none');
            }
            ppnAjaxRequests.topups = null;
        }).fail(function() {
            ppnAjaxRequests.topups = null;
        });

        // Load SIM Services - Store XHR object, not promise
        var simsXhr = $.ajax({
            url: '{{ route("ppn.sims") }}',
            method: 'GET'
        });
        ppnAjaxRequests.sims = simsXhr;
        simsXhr.done(function(response) {
            // Only update if ppn-section is still visible
            if (!$('.ppn-section').hasClass('d-none')) {
                $('.ppn-sims-content').html($(response).find('.ppn-sims-content').html() || response);
                $('.ppn-sims-content').removeClass('d-none');
            }
            ppnAjaxRequests.sims = null;
        }).fail(function() {
            ppnAjaxRequests.sims = null;
        });
    }

    // Handle PPN form submissions - Store in cart instead of calling API immediately
    $(document).on('submit', '.ppn-section form', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var originalText = $btn.text();

        $btn.prop('disabled', true).text(translations['Processing'] + '...');

        // Get form data
        var formData = $form.serializeArray();
        var formObj = {};
        formData.forEach(function(item) {
            formObj[item.name] = item.value;
        });
        
        // Determine item type from form action or form data
        var formAction = $form.attr('action') || '';
        var itemType = 'PPN';
        var productName = translations['PPN Service'];
        var usdAmount = parseFloat(formObj.amount || formObj.faceValue || 0);
        
        // Check if this is a digital item (giftcard or topup) that needs USD to JMD conversion
        var isDigitalItem = formAction.includes('giftcard') || formAction.includes('topup') || formObj.recipientEmail || formObj.mobile;
        var originalUsdAmount = usdAmount;
        
        // Helper function to add item to cart (defined inside to access closure variables)
        function addItemToCart(amount) {
            // Determine item type again (in case it wasn't set)
            if (formAction.includes('giftcard') || formObj.recipientEmail) {
                itemType = translations['Gift Card'];
                productName = translations['Gift Card'] + ' - ' + (formObj.productName || translations['Digital Gift Card']);
            } else if (formAction.includes('topup') || formObj.mobile) {
                itemType = translations['Mobile Topup'];
                productName = translations['Mobile Topup'] + ' - ' + (formObj.productName || translations['Mobile Recharge']);
            } else if (formAction.includes('sim')) {
                itemType = translations['SIM Service'];
                productName = translations['SIM Service'] + ' - ' + (formObj.productName || translations['SIM Activation']);
            }
            
            // Create cart item with form data (not API response)
            var ppnItem = {
                type: itemType,
                name: productName,
                code: 'PPN-PENDING-' + Date.now(),
                amount: amount, // Use converted JMD amount for digital items
                originalUsdAmount: isDigitalItem ? originalUsdAmount : null, // Store original USD amount for digital items
                transactionId: null,
                transactionDate: null,
                productDetails: {
                    productId: formObj.productId,
                    productName: formObj.productName,
                    skuId: formObj.skuId
                },
                giftCardDetails: formObj.recipientEmail ? {
                    recipientEmail: formObj.recipientEmail,
                    recipientName: formObj.recipientName,
                    skuId: formObj.skuId,
                    amount: amount // Use converted JMD amount
                } : null,
                topupDetails: formObj.mobile ? {
                    mobile: formObj.mobile,
                    email: formObj.email,
                    skuId: formObj.skuId,
                    productId: formObj.productId,
                    amount: amount, // Use converted JMD amount
                    countryCode: formObj.countryCode
                } : null,
                formData: formObj,
                isPendingPpnItem: true, // Flag to indicate this needs to be processed after payment
                formAction: formAction,
                formMethod: $form.attr('method') || 'POST'
            };
            
            // Add to cart
            addPpnProductToCart(ppnItem);
            
            // Show success message
            showCartNotification(itemType + ' ' + translations['added to cart successfully'] + '!');
            
            // Reset form
            $form[0].reset();
            $btn.prop('disabled', false).text(originalText);
        }
        
        if (isDigitalItem) {
            // Convert USD to JMD for digital items
            convertUsdToJmd(usdAmount, function(jmdAmount) {
                addItemToCart(jmdAmount);
            });
        } else {
            // Not a digital item, proceed normally
            addItemToCart(usdAmount);
        }
    });

    // Function to show PPN result modal
    function showPpnResultModal(title, message, ppnResponse) {
        var modalHtml = `
            <div class="modal fade" id="ppnResultModal" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">
                                <i class="fa fa-check-circle mr-2"></i>${title}
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-success">
                                <strong>${message}</strong>
                            </div>
                            ${ppnResponse ? formatPpnResponse(ppnResponse) : ''}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success" data-dismiss="modal">${translations['Close']}</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal if any
        $('#ppnResultModal').remove();
        
        // Add modal to body and show
        $('body').append(modalHtml);
        $('#ppnResultModal').modal('show');
        
        // Remove modal from DOM when hidden
        $('#ppnResultModal').on('hidden.bs.modal', function() {
            $(this).remove();
        });
    }

    // Function to add PPN item to cart
    function addPpnItemToCart(ppnResponse, $form) {
        if (!ppnResponse || !ppnResponse.payLoad) return;
        
        var payload = ppnResponse.payLoad;
        var formData = $form.serializeArray();
        var formObj = {};
        formData.forEach(function(item) {
            formObj[item.name] = item.value;
        });
        
        // Determine PPN item type and create appropriate cart item
        var ppnItem = createPpnCartItem(payload, formObj);
        
        // Add to cart using the existing addNewProduct structure
        addPpnProductToCart(ppnItem);
    }

    // Function to create PPN cart item structure
    function createPpnCartItem(payload, formData) {
        var itemType = 'PPN';
        var productName = translations['PPN Service'];
        var productCode = 'PPN-' + (payload.transactionId || Date.now());
        var amount = parseFloat(payload.faceValue || payload.invoiceAmount || 0);
        
        // Determine specific type and details
        if (payload.giftCardDetail) {
            itemType = translations['Gift Card'];
            productName = translations['Gift Card'] + ' - ' + (payload.product?.productName || translations['Digital Gift Card']);
        } else if (payload.topupDetail) {
            itemType = translations['Mobile Topup'];
            productName = translations['Mobile Topup'] + ' - ' + (payload.product?.productName || translations['Mobile Recharge']);
        } else if (payload.simInfo) {
            itemType = translations['SIM Service'];
            productName = translations['SIM Service'] + ' - ' + (payload.product?.productName || translations['SIM Activation']);
        }
        
        return {
            type: itemType,
            name: productName,
            code: productCode,
            amount: amount,
            transactionId: payload.transactionId,
            transactionDate: payload.transactionDate,
            productDetails: payload.product,
            giftCardDetails: payload.giftCardDetail,
            topupDetails: payload.topupDetail,
            simDetails: payload.simInfo,
            formData: formData
        };
    }

    // Function to add PPN product to cart (similar to addNewProduct)
    function addPpnProductToCart(ppnItem) {
        var newRow = $("<tr class='ppn-cart-item'>");
        var cols = '';
        
        // Product title with PPN-specific styling
        cols += '<td class="col-sm-5 col-6 product-title">';
        cols += '<strong style="color: #007bff;">' + ppnItem.name + '</strong><br>';
        cols += '<span style="font-size: 12px; color: #6c757d;">' + ppnItem.code + '</span><br>';
        cols += '<small style="color: #28a745;">✓ ' + ppnItem.type + ' ' + translations['Ready'] + '</small>';
        cols += '</td>';
        
        // Price column
        cols += '<td class="col-sm-2 product-price d-none d-md-block">$' + ppnItem.amount.toFixed(2) + '</td>';
        
        // Quantity column (fixed at 1 for PPN items)
        cols += '<td class="col-sm-3">';
        cols += '<div class="input-group">';
        cols += '<span class="input-group-btn">';
        cols += '<button type="button" class="ibtnDel btn btn-danger btn-sm mr-3"><i class="dripicons-cross"></i></button>';
        cols += '</span>';
        cols += '<input type="text" name="qty[]" class="form-control qty" value="1" readonly style="background-color: #f8f9fa;">';
        cols += '</div>';
        cols += '</td>';
        
        // Subtotal column
        cols += '<td class="col-sm-2 sub-total">$' + ppnItem.amount.toFixed(2) + '</td>';
        
        // Hidden fields for PPN item
        cols += '<input type="hidden" class="product-code" name="product_code[]" value="' + ppnItem.code + '"/>';
        cols += '<input type="hidden" class="product-id" name="product_id[]" value="0"/>'; // PPN items don't have product_id
        cols += '<input type="hidden" class="product_price" value="' + ppnItem.amount + '"/>';
        cols += '<input type="hidden" class="sale-unit" name="sale_unit[]" value="piece"/>';
        cols += '<input type="hidden" class="net_unit_price" name="net_unit_price[]" value="' + ppnItem.amount + '"/>';
        cols += '<input type="hidden" class="discount-value" name="discount[]" value="0"/>';
        cols += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="0"/>';
        cols += '<input type="hidden" class="tax-value" name="tax[]" value="0"/>';
        cols += '<input type="hidden" class="tax-name" value="No Tax"/>';
        cols += '<input type="hidden" class="tax-method" value="1"/>';
        cols += '<input type="hidden" class="sale-unit-operator" value="*"/>';
        cols += '<input type="hidden" class="sale-unit-operation-value" value="1"/>';
        cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" value="' + ppnItem.amount + '"/>';
        cols += '<input type="hidden" class="imei-number" name="imei_number[]" value=""/>';
        
        // PPN-specific hidden fields
        cols += '<input type="hidden" class="ppn-type" name="ppn_type[]" value="' + ppnItem.type + '"/>';
        cols += '<input type="hidden" class="ppn-transaction-id" name="ppn_transaction_id[]" value="' + (ppnItem.transactionId || '') + '"/>';
        cols += '<input type="hidden" class="ppn-response" name="ppn_response[]" value="' + encodeURIComponent(JSON.stringify(ppnItem)) + '"/>';
        
        newRow.append(cols);
        $("table.order-list tbody").prepend(newRow);
        
        // Update cart arrays for calculations
        rowindex = newRow.index();
        product_price.splice(rowindex, 0, ppnItem.amount);
        wholesale_price.splice(rowindex, 0, 0);
        cost.splice(rowindex, 0, 0);
        product_discount.splice(rowindex, 0, 0);
        tax_rate.splice(rowindex, 0, 0);
        tax_name.splice(rowindex, 0, 'No Tax');
        tax_method.splice(rowindex, 0, 1);
        unit_name.splice(rowindex, 0, 'piece');
        unit_operator.splice(rowindex, 0, '*');
        unit_operation_value.splice(rowindex, 0, 1);
        is_imei.splice(rowindex, 0, false);
        is_variant.splice(rowindex, 0, false);
        
        // Calculate totals
        calculateTotal();
        
        // Show success message
        showCartNotification(ppnItem.type + ' ' + translations['added to cart successfully'] + '!');
    }

    // Function to show cart notification
    function showCartNotification(message) {
        var notification = $('<div class="alert alert-success alert-dismissible" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">' +
            '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
            '<strong>' + message + '</strong>' +
            '</div>');
        
        $('body').append(notification);
        
        // Auto-remove after 3 seconds
        setTimeout(function() {
            notification.fadeOut(function() {
                notification.remove();
            });
        }, 3000);
    }

    // Function to add digital item to cart (called from digital items page)
    window.addDigitalItemToCart = function(cartItem) {
        // Convert USD amount to JMD for digital items
        var usdAmount = parseFloat(cartItem.amount) || 0;
        var originalUsdAmount = usdAmount;
        
        convertUsdToJmd(usdAmount, function(jmdAmount) {
            // Convert digital item to PPN cart item format
            var ppnItem = {
                type: cartItem.type === 'giftcard' ? translations['Gift Card'] : translations['Mobile Topup'],
                name: (cartItem.type === 'giftcard' ? translations['Gift Card'] : translations['Mobile Topup']) + ' - ' + (cartItem.payload.productName || 'Digital Item'),
                code: 'DIGITAL-' + Date.now(),
                amount: jmdAmount, // Use converted JMD amount
                originalUsdAmount: originalUsdAmount, // Store original USD amount
                transactionId: null,
                transactionDate: null,
                productDetails: cartItem.payload,
                giftCardDetails: cartItem.type === 'giftcard' ? cartItem.payload : null,
                topupDetails: cartItem.type === 'topup' ? cartItem.payload : null,
                formData: cartItem.payload,
                isDigitalItem: true,
                digitalItemType: cartItem.type,
                digitalItemPayload: cartItem.payload
            };
            
            addPpnProductToCart(ppnItem);
        });
    };

    // Function to process digital items after payment is completed
    function processDigitalItemsAfterPayment(saleId) {
        // Get digital items from localStorage
        var digitalItems = JSON.parse(localStorage.getItem('pos_digital_items') || '[]');
        
        // Check cart for digital items (items added via addDigitalItemToCart or PPN forms)
        var cartDigitalItems = [];
        var cartPpnItems = [];
        
        $('table.order-list tbody tr').each(function() {
            var $row = $(this);
            var $ppnResponse = $row.find('.ppn-response');
            if ($ppnResponse.length) {
                try {
                    var ppnItem = JSON.parse(decodeURIComponent($ppnResponse.val()));
                    
                    // Check if it's a digital item from digital items page
                    if (ppnItem.isDigitalItem && ppnItem.digitalItemType) {
                        cartDigitalItems.push({
                            type: ppnItem.digitalItemType,
                            payload: ppnItem.digitalItemPayload,
                            amount: ppnItem.amount
                        });
                    }
                    // Check if it's a pending PPN item (from PPN forms in POS)
                    else if (ppnItem.isPendingPpnItem && ppnItem.formData) {
                        cartPpnItems.push({
                            type: ppnItem.type.toLowerCase().includes('gift') ? 'giftcard' : 
                                  (ppnItem.type.toLowerCase().includes('topup') ? 'topup' : 'ppn'),
                            formData: ppnItem.formData,
                            formAction: ppnItem.formAction,
                            formMethod: ppnItem.formMethod,
                            amount: ppnItem.amount
                        });
                    }
                } catch (e) {
                    console.error('Error parsing PPN response:', e);
                }
            }
        });
        
        // Combine all sources
        var allDigitalItems = digitalItems.concat(cartDigitalItems).concat(cartPpnItems);
        
        if (allDigitalItems.length === 0) {
            return; // No digital items to process
        }
        
        // Show processing message
        var processingMessage = 'Processing ' + allDigitalItems.length + ' digital item(s)...';
        if (typeof toastr !== 'undefined') {
            toastr.info(processingMessage);
        }
        
        // Process each digital item
        var processedCount = 0;
        var successCount = 0;
        var errorCount = 0;
        var errorMessages = [];
        
        function processNextItem() {
            if (processedCount >= allDigitalItems.length) {
                // All items processed
                localStorage.removeItem('pos_digital_items'); // Clear localStorage
                
                var resultMessage = '';
                if (successCount > 0 && errorCount === 0) {
                    resultMessage = 'All ' + successCount + ' digital item(s) sent successfully! Confirmation emails have been sent to recipients.';
                    if (typeof toastr !== 'undefined') {
                        toastr.success(resultMessage, 'Success', {timeOut: 5000});
                    }
                } else if (successCount > 0 && errorCount > 0) {
                    resultMessage = successCount + ' item(s) sent successfully with emails sent, ' + errorCount + ' failed.';
                    if (typeof toastr !== 'undefined') {
                        toastr.warning(resultMessage, 'Partial Success', {timeOut: 5000});
                        if (errorMessages.length > 0) {
                            console.error('Digital item errors:', errorMessages);
                        }
                    }
                } else {
                    resultMessage = 'Failed to send ' + errorCount + ' digital item(s).';
                    if (typeof toastr !== 'undefined') {
                        toastr.error(resultMessage, 'Error', {timeOut: 5000});
                    }
                    if (errorMessages.length > 0) {
                        console.error('Digital item errors:', errorMessages);
                    }
                }
                
                return;
            }
            
            var item = allDigitalItems[processedCount];
            processedCount++;
            
            // Determine endpoint and payload based on item type
            var endpoint, payload, method, itemType;
            
            if (item.formAction && item.formData) {
                // PPN form item - convert to DigitalItemsController format to ensure emails are sent
                var formData = item.formData;
                
                if (item.formAction.includes('giftcard')) {
                    // Convert PPN gift card form to digital items format
                    itemType = 'giftcard';
                    endpoint = '{{ route("digital-items.purchase-gift-card") }}';
                    method = 'POST';
                    
                    // Extract recipient email and name from form data
                    // PPN forms use 'recipient' field for email
                    var recipientEmail = formData.recipient || formData.recipientEmail || '';
                    var recipientName = (formData.firstName || '') + ' ' + (formData.lastName || '');
                    recipientName = recipientName.trim() || (formData.recipientName || 'Customer');
                    
                    // Get product name from cart item if available
                    var productName = item.productName || formData.productName || 'Digital Gift Card';
                    
                    payload = {
                        skuId: parseInt(formData.skuId || 0),
                        skuName: productName,
                        amount: parseFloat(formData.amount || item.amount || 0),
                        recipientName: recipientName,
                        recipientEmail: recipientEmail,
                        minValue: parseFloat(formData.minValue || 0),
                        maxValue: parseFloat(formData.maxValue || 0),
                        allowDecimal: true,
                        currency: formData.transactionCurrencyCode || 'USD'
                    };
                } else if (item.formAction.includes('topup')) {
                    // Convert PPN topup form to digital items format
                    itemType = 'topup';
                    endpoint = '{{ route("digital-items.topups-send") }}';
                    method = 'POST';
                    
                    // PPN topup forms use 'recipient' field for email
                    var recipientEmail = formData.recipient || formData.email || formData.recipientEmail || '';
                    
                    // Get product name from cart item if available
                    var productName = item.productName || formData.productName || 'Mobile Topup';
                    
                    payload = {
                        skuId: parseInt(formData.skuId || 0),
                        productId: parseInt(formData.productId || 0),
                        productName: productName,
                        mobile: formData.mobile || '',
                        email: recipientEmail,
                        amount: parseFloat(formData.amount || item.amount || 0),
                        countryCode: formData.countryCode || null,
                        minValue: parseFloat(formData.minValue || 0) || null,
                        maxValue: parseFloat(formData.maxValue || 0) || null,
                        currency: formData.transactionCurrencyCode || 'USD'
                    };
                } else {
                    // Unknown PPN form type, skip
                    processNextItem();
                    return;
                }
            } else if (item.type === 'giftcard') {
                // Digital items page gift card
                itemType = 'giftcard';
                endpoint = '{{ route("digital-items.purchase-gift-card") }}';
                method = 'POST';
                payload = item.payload;
            } else if (item.type === 'topup') {
                // Digital items page topup
                itemType = 'topup';
                endpoint = '{{ route("digital-items.topups-send") }}';
                method = 'POST';
                payload = item.payload;
            } else {
                // Unknown type, skip
                processNextItem();
                return;
            }
            
            // Send to backend to process (this will automatically send emails)
            $.ajax({
                url: endpoint,
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: JSON.stringify(payload),
                success: function(response) {
                    if (response.success) {
                        successCount++;
                        // Log that email was sent (services automatically send emails)
                        var emailSent = itemType === 'giftcard' 
                            ? (payload.recipientEmail || 'recipient')
                            : (payload.email || 'recipient');
                        console.log(itemType + ' processed successfully. Email sent to: ' + emailSent);
                    } else {
                        errorCount++;
                        errorMessages.push(itemType + ': ' + (response.error || response.message || 'Unknown error'));
                    }
                    processNextItem();
                },
                error: function(xhr, status, error) {
                    errorCount++;
                    var errorMsg = 'Network error';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.error) {
                            errorMsg = xhr.responseJSON.error;
                        } else if (xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).join(', ');
                        }
                    }
                    errorMessages.push(itemType + ': ' + errorMsg);
                    processNextItem();
                }
            });
        }
        
        // Start processing
        processNextItem();
    }

    // Function to format PPN API response for display
    function formatPpnResponse(response) {
        if (!response || !response.payLoad) return '';
        
        var payload = response.payLoad;
        var html = '<div class="card mt-3"><div class="card-header"><h6>' + translations['Transaction Details'] + '</h6></div><div class="card-body">';
        
        // Basic transaction info
        if (payload.transactionId) {
            html += '<p><strong>' + translations['Transaction ID'] + ':</strong> ' + payload.transactionId + '</p>';
        }
        if (payload.transactionDate) {
            html += '<p><strong>' + translations['Transaction Date'] + ':</strong> ' + payload.transactionDate + '</p>';
        }
        if (payload.faceValue) {
            html += '<p><strong>' + translations['Face Value'] + ':</strong> $' + parseFloat(payload.faceValue).toFixed(2) + '</p>';
        }
        
        // Product info
        if (payload.product) {
            html += '<hr><h6>' + translations['Product Information'] + '</h6>';
            if (payload.product.skuId) {
                html += '<p><strong>' + translations['SKU ID'] + ':</strong> ' + payload.product.skuId + '</p>';
            }
            if (payload.product.productName) {
                html += '<p><strong>' + translations['Product Name'] + ':</strong> ' + payload.product.productName + '</p>';
            }
        }
        
        // Gift card details
        if (payload.giftCardDetail) {
            html += '<hr><h6>' + translations['Gift Card Details'] + '</h6>';
            if (payload.giftCardDetail.cardNumber) {
                html += '<p><strong>' + translations['Card Number'] + ':</strong> ' + payload.giftCardDetail.cardNumber + '</p>';
            }
            if (payload.giftCardDetail.pin) {
                html += '<p><strong>' + translations['PIN'] + ':</strong> ' + payload.giftCardDetail.pin + '</p>';
            }
            if (payload.giftCardDetail.expirationDate) {
                html += '<p><strong>' + translations['Expiration Date'] + ':</strong> ' + payload.giftCardDetail.expirationDate + '</p>';
            }
            if (payload.giftCardDetail.certificateLink) {
                html += '<p><strong>' + translations['Certificate'] + ':</strong> <a href="' + payload.giftCardDetail.certificateLink + '" target="_blank">' + translations['Download Certificate'] + '</a></p>';
            }
        }
        
        // Topup details
        if (payload.topupDetail) {
            html += '<hr><h6>' + translations['Topup Details'] + '</h6>';
            if (payload.topupDetail.operatorTransactionId) {
                html += '<p><strong>' + translations['Operator Transaction ID'] + ':</strong> ' + payload.topupDetail.operatorTransactionId + '</p>';
            }
            if (payload.topupDetail.localCurrencyAmount) {
                html += '<p><strong>' + translations['Local Currency Amount'] + ':</strong> ' + payload.topupDetail.localCurrencyAmount + '</p>';
            }
        }
        
        // SIM details
        if (payload.simInfo) {
            html += '<hr><h6>' + translations['SIM Information'] + '</h6>';
            if (payload.simInfo.simNumber) {
                html += '<p><strong>' + translations['SIM Number'] + ':</strong> ' + payload.simInfo.simNumber + '</p>';
            }
            if (payload.simInfo.mobileNumber) {
                html += '<p><strong>' + translations['Mobile Number'] + ':</strong> ' + payload.simInfo.mobileNumber + '</p>';
            }
        }
        
        html += '</div></div>';
        return html;
    }

    //close button on filter-window
    $(document).on('click','.btn-close', function(e){
        $('.filter-window').hide('slide', {direction: 'right'}, 'fast');
        $(".table-container").removeClass('category').removeClass('brand').removeClass('featured');
        // Only hide table-container for legacy mobile, not new mobile POS
        if(isMobile == true && !document.body.classList.contains('mobile-pos-active')){
            $(".table-container").hide();
        }
    });

    /// Start Load more button function///
    $(document).on('click', '.load-more', function() {
        $.ajax({
            url: next_page_url,
            type: "get",
        }).done(function(response) {
            appendProduct(response);
        });
    });

    $('#warehouse_id').on('change', function() {
        warehouse_id = $(this).val();
        console.log('warehouse changed', {new_warehouse_id: warehouse_id});
        getProduct(warehouse_id);
        isCashRegisterAvailable(warehouse_id);
        $('#featured-filter').trigger('click');
    });

    $('#customer_id').on('change', function() {
        var customer_id = $(this).val();
        $.get('{{url("sales/getcustomergroup")}}/' + customer_id, function(data) {
            customer_group_rate = (data / 100);
        });
    });

    ////////Start click product-img on right side to add product on left side//////

    ////////End click product-img on right side to add product on left side//////

    function isCashRegisterAvailable(warehouse_id) {
        $.ajax({
            url: '{{url("cash-register/check-availability")}}/'+warehouse_id,
            type: "GET",
            success:function(data) {
                if(data == 'false') {
                $("#register-details-btn").addClass('d-none');
                $('#cash-register-modal select[name=warehouse_id]').val(warehouse_id);

                if(role_id <= 2)
                    $("#cash-register-modal .warehouse-section").removeClass('d-none');
                else
                    $("#cash-register-modal .warehouse-section").addClass('d-none');

                $('.selectpicker').selectpicker('refresh');
                $("#cash-register-modal").modal('show');
                }
                else
                $("#register-details-btn").removeClass('d-none');
            }
        });
    }

    function populateProduct(response) {
        // Hide loading spinner
        $('#pos-loading-spinner').hide();
        
        var tableData = '<div class="product-grid">';
        $.each(response.data['name'], function(index) {
            var product_info = response.data['code'][index]+'|' + response.data['name'][index] + '|null|0';
            var imageUrl;
            if(response.data['image'][index]) {
                imageUrl = '{{url("/images/product")}}/' + response.data['image'][index];
            } else {
                imageUrl = '{{url("/images/tillmate_placeholder_v2.svg")}}';
            }
            var category = response.data['category'] && response.data['category'][index] ? response.data['category'][index] : '';
            tableData += '<div class="product-img sound-btn" title="'+response.data['name'][index]+'" data-product = "'+product_info+'"><img src="'+imageUrl+'" /><div class="product-content"><div class="product-category">'+(category || '')+'</div><p>'+response.data['name'][index]+'</p><span>'+response.data['code'][index]+'</span></div></div>';
        });

        tableData += '</div>';

        next_page_url = response.next_page_url;
        if (next_page_url) {
            tableData += '<button class="btn btn-primary btn-block load-more"><i class="dripicons-arrow-thin-down"</button>';
        }
        $(".table-container").html(tableData);

        // Check if new mobile POS view is active
        var isNewMobilePOS = document.body.classList.contains('mobile-pos-active');

        if(isMobile && !isNewMobilePOS){
            // Legacy mobile view
            $('.brand').hide();
            $('.category').hide();
            $('.products-m').show();
            $(".product_list_mobile.table-container").show();
        }else{
            // Desktop view OR new mobile POS view
            $(".table-container").show();
        }
    }

    function appendProduct(response) {
        var tableData = '';
        $.each(response.data['name'], function(index) {
            var product_info = response.data['code'][index]+'|' + response.data['name'][index] + '|null|0';
            var imageUrl;
            if(response.data['image'][index]) {
                imageUrl = '{{url("/images/product")}}/' + response.data['image'][index];
            } else {
                imageUrl = '{{url("/images/tillmate_placeholder_v2.svg")}}';
            }
            var category = response.data['category'] && response.data['category'][index] ? response.data['category'][index] : '';
            tableData += '<div class="product-img sound-btn" title="'+response.data['name'][index]+'" data-product = "'+product_info+'"><img src="'+imageUrl+'" /><div class="product-content"><div class="product-category">'+(category || '')+'</div><p>'+response.data['name'][index]+'</p><span>'+response.data['code'][index]+'</span></div></div>';
        });
        $(".table-container .product-grid").append(tableData);

        next_page_url = response.next_page_url;
        if (!next_page_url) {
            $('.load-more').remove();
        }
    }

    function getProduct(warehouse_id) {
        return $.get('{{ url("sales/getproduct") }}/' + warehouse_id).then(function(data) {
            lims_product_array = [];
            product_code = data[0];
            product_name = data[1];
            product_qty = data[2];
            product_type = data[3];
            product_id = data[4];
            product_list = data[5];
            qty_list = data[6];
            product_warehouse_price = data[7];
            batch_no = data[8];
            expired_date = data[10];
            product_batch_id = data[9];
            is_embeded = data[11];
            imei_number = data[12];

            $.each(product_code, function(index) {
                lims_product_array.push(
                    product_code[index] + '|' + product_name[index] + '|' + imei_number[index] + '|' + is_embeded[index]
                );
            });

        });
    }

    $(document).on('click', '.product-img', function() {
        // Skip if this is a category card (category cards are handled separately)
        if($(this).hasClass('category-card')) {
            return;
        }
        
        var customer_id = $('#customer_id').val();
        var warehouse_id = $('#warehouse_id').val();

        @if(in_array('restaurant',explode(',',$general_setting->modules)))
        var table_id = $('#table_id').val();
        var waiter_id = $('#waiter_id').val();
        var service_id = $('#service_id').val();
        @endif

        if(isMobile){
            $('.filter-window').hide('slide', {direction: 'right'}, 'fast');
        }
        if(!customer_id)
            alert('Please select Customer!');
        else if(!warehouse_id)
            alert('Please select Warehouse!');
        @if(in_array('restaurant',explode(',',$general_setting->modules)))
        else if(!table_id && service_id == 1){
            alert('Please select Table!');
        }
        else if(!waiter_id && service_id == 1){
            alert('Please select Waiter!');
        }
        @endif
        else{
            var data = $(this).data('product');
            if(!data) {
                return;
            }
            product_info = data.split("|");

            pos = product_code.indexOf(product_info[0]);
            if(pos < 0)
                alert('Product is not avaialable in the selected warehouse');
            else{
                productSearch(data);
            }
        }
    });

    let draftProductQty = null;
    function processDraftData() {
        @if(isset($lims_sale_data))
            let draft_product_data = @json($draft_product_data);
            draft_product_data.forEach(function(data) {
                product_info = data.split("|");
                pos = product_code.indexOf(product_info[0]);
                draftProductQty = product_info[4];
                productSearch(data);
            });
        @endif
    }

    function productSearch(data) {
        // console.log(product_price);
        var product_info = data.split("|");
        // ['61170981', 'Hello', 'bello1', '0']
        var item_code = product_info[0];
        // console.log(data, 'productSearch');
        var pre_qty = 0;
        var flag = true;
        $(".product-code").each(function(i) {
            console.log($(this).val(), item_code);
            if ($(this).val() == item_code) {
                rowindex = i;
                // console.log(product_info[2], 'hello');
                if(product_info[2] != 'null') {
                    imeiNumbers = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .imei-number').val();
                    imeiNumbersArray = imeiNumbers.split(",");
                    // console.log('arra '+ rowindex);


                    if(imeiNumbersArray.includes(product_info[2])) {
                        alert('Same imei or serial number is not allowed!');
                        flag = false;
                        $('#lims_productcodeSearch').val('');
                    }
                }
                pre_qty = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val();
            }
        });
        if(flag)
        {
            data += '?'+$('#customer_id').val()+'?'+(parseFloat(pre_qty) + 1);
            $.ajax({
                type: 'GET',
                async: false,
                url: '{{url("sales/lims_product_search")}}',
                data: {
                    data: data
                },
                success: function(data) {

                    if (draftProductQty !== null) {
                        data[15] = draftProductQty;
                    }

                    if(data[19]) {
                        data[15] = 1;
                        pre_qty = 0;
                    }
                    var flag = 1;
                    if (pre_qty > 0) {
                        var qty = data[15];
                        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);
                        pos = product_code.indexOf(data[1]);
                        // Ensure currency is not null, default to JMD
                        if (!currency || currency === null || !currency['exchange_rate']) {
                            currency = {
                                id: 1,
                                code: 'JMD',
                                name: 'Jamaican Dollar',
                                exchange_rate: 1.0
                            };
                        }
                        var exchangeRate = currency['exchange_rate'] || 1.0;
                        if(!data[11] && product_warehouse_price[pos]) {
                            product_price[rowindex] = parseFloat(product_warehouse_price[pos] * exchangeRate) + parseFloat(product_warehouse_price[pos] * exchangeRate * customer_group_rate);
                        }
                        else{
                            product_price[rowindex] = parseFloat(data[2] * exchangeRate) + parseFloat(data[2] * exchangeRate * customer_group_rate);
                        }
                        checkDiscount(String(qty), true);
                        flag = 0;
                    }
                    $("input[name='product_code_name']").val('');

                    if(flag){
                        addNewProduct(data);
                    }
                    else if(data[18]) {
                        var imeiNumbers = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.imei-number').val();
                        if(imeiNumbers)
                            imeiNumbers += ','+data[18];
                        else
                            imeiNumbers = data[18];
                        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.imei-number').val(imeiNumbers);
                    }
                }
            });
        }

    }

    @if(!empty($lims_product_sale_data))
    const productSale = @json($lims_product_sale_data);
    @else
    const productSale = null;
    @endif

    function addNewProduct(data){
        var newRow = $("<tr>");
        var cols = '';
        temp_unit_name = (data[6]).split(',');
        pos = product_code.indexOf(data[1]);

        if(authUser > 2){
            cols += '<td class="col-sm-5 col-6 product-title"><strong>' + data[0] + '<br><span>' + data[1] + '</span> | In Stock: <span class="in-stock"></span> <strong class="product-price d-md-none"></strong>';
        }else{
            cols += '<td class="col-sm-5 col-6 product-title"><strong class="edit-product btn btn-link" data-toggle="modal" data-target="#editModal">' + data[0] + ' <i class="fa fa-edit"></i></strong><br><span>' + data[1] + '</span> | In Stock: <span class="in-stock"></span> <strong class="product-price d-md-none"></strong>';
        }

        if(data[12]) {
            cols += '<br><input style="font-size:13px;padding:3px 25px 3px 10px;height:30px !important" type="text" class="form-control batch-no" value="'+batch_no[pos]+'" required/> <input type="hidden" class="product-batch-id" name="product_batch_id[]" value="'+product_batch_id[pos]+'"/>';
        }
        else {
            cols += '<input type="text" class="form-control batch-no d-none" disabled/> <input type="hidden" class="product-batch-id" name="product_batch_id[]"/>';
        }

        cols += '</td>';
        cols += '<td class="col-sm-2 product-price d-none d-md-block"></td>';
        cols += '<td class="col-sm-3"><div class="input-group"><span class="input-group-btn"><button type="button" class="ibtnDel btn btn-danger btn-sm mr-3"><i class="dripicons-cross"></i></button><button type="button" class="btn btn-default minus"><span class="dripicons-minus"></span></button></span><input type="text" name="qty[]" class="form-control qty numkey input-number" step="any" value="'+data[15]+'" required><span class="input-group-btn"><button type="button" class="btn btn-default plus"><span class="dripicons-plus"></span></button></span></div></td>';
        cols += '<td class="col-sm-2 sub-total"></td>';
        cols += '<input type="hidden" class="product-code" name="product_code[]" value="' + data[1] + '"/>';
        cols += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[9] + '"/>';
        cols += '<input type="hidden" class="product_price" />';
        cols += '<input type="hidden" class="sale-unit" name="sale_unit[]" value="' + temp_unit_name[0] + '"/>';
        cols += '<input type="hidden" class="net_unit_price" name="net_unit_price[]" />';
        cols += '<input type="hidden" class="discount-value" name="discount[]" />';
        cols += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="' + data[3] + '"/>';
        cols += '<input type="hidden" class="tax-value" name="tax[]" />';
        cols += '<input type="hidden" class="tax-name" value="'+data[4]+'" />';
        cols += '<input type="hidden" class="tax-method" value="'+data[5]+'" />';
        cols += '<input type="hidden" class="sale-unit-operator" value="'+data[7]+'" />';
        cols += '<input type="hidden" class="sale-unit-operation-value" value="'+data[8]+'" />';
        cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" />';
        cols += '<input type="hidden" class="product-line-note" name="product_note[]" value="" />';
        if(data[18])
            cols += '<input type="hidden" class="imei-number" name="imei_number[]" value="'+data[18]+'" />';
        else
            cols += '<input type="hidden" class="imei-number" name="imei_number[]" value="" />';
        if(data[19]){
            cols += '<input type="hidden" class="topping_product" name="topping_product[]" value="" />';
            cols += '<input type="hidden" class="topping-price" name="topping-price" value="" />';
        }

        newRow.append(cols);
        
        // Add image data for mobile view
        var imageUrl = '{{url("images/tillmate_placeholder_v2.svg")}}';
        if(data[20]) {
            imageUrl = '{{url("/images/product")}}/' + data[20];
        }
        newRow.attr('data-image', imageUrl);
        if(keyboard_active==1) {
            $("table.order-list tbody").prepend(newRow).find('.qty').keyboard({usePreview: false, layout: 'custom', display: { 'accept'  : '&#10004;', 'cancel'  : '&#10006;' }, customLayout : {
            'normal' : ['1 2 3', '4 5 6', '7 8 9','0 {dec} {bksp}','{clear} {cancel} {accept}']}, restrictInput : true, preventPaste : true, autoAccept : true, css: { container: 'center-block dropdown-menu', buttonDefault: 'btn btn-default', buttonHover: 'btn-primary',buttonAction: 'active', buttonDisabled: 'disabled'},});
        }
        else
            $("table.order-list tbody").prepend(newRow);

        rowindex = newRow.index();

        // Ensure currency is not null, default to JMD
        if (!currency || currency === null || !currency['exchange_rate']) {
            currency = {
                id: 1,
                code: 'JMD',
                name: 'Jamaican Dollar',
                exchange_rate: 1.0
            };
        }
        var exchangeRate = currency['exchange_rate'] || 1.0;

        if(!data[11] && product_warehouse_price[pos]) {
            product_price.splice(rowindex, 0, parseFloat(product_warehouse_price[pos] * exchangeRate) + parseFloat(product_warehouse_price[pos] * exchangeRate * customer_group_rate));
        }
        else {
            product_price.splice(rowindex, 0, parseFloat(data[2] * exchangeRate) + parseFloat(data[2] * exchangeRate * customer_group_rate));
        }
        if(data[16])
            wholesale_price.splice(rowindex, 0, parseFloat(data[16] * exchangeRate) + parseFloat(data[16] * exchangeRate * customer_group_rate));
        else
            wholesale_price.splice(rowindex, 0, '{{number_format(0, $general_setting->decimal, '.', '')}}');
        cost.splice(rowindex, 0, parseFloat(data[17] * exchangeRate));
        product_discount.splice(rowindex, 0, '{{number_format(0, $general_setting->decimal, '.', '')}}');
        tax_rate.splice(rowindex, 0, parseFloat(data[3]));
        tax_name.splice(rowindex, 0, data[4]);
        tax_method.splice(rowindex, 0, data[5]);
        unit_name.splice(rowindex, 0, data[6]);
        unit_operator.splice(rowindex, 0, data[7]);
        unit_operation_value.splice(rowindex, 0, data[8]);
        is_imei.splice(rowindex, 0, data[13]);
        is_variant.splice(rowindex, 0, data[14]);

        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product_price').val(product_price[rowindex]);

        checkQuantity(data[15], true);
        checkDiscount(data[15], true);

        if(data[16]) {
            populatePriceOption();
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.edit-product').click();
        }

        if(data[18]) {
            var imeiNumbers = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.imei-number').val();
            if(imeiNumbers)
                imeiNumbers += ','+data[18];
            else
                imeiNumbers = data[18];
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.imei-number').val(imeiNumbers);
        }

        if (data[19] && Array.isArray(data[19]) && data[19].length > 0) {
            if(productSale && productSale.length > 0) {

                console.log(productSale, 'productSale');

                // Find a match for current data[9] (product_id)
                let matchedIndex = productSale.findIndex(p => parseInt(p.product_id) === parseInt(data[9]));

                if (matchedIndex !== -1) {
                    let matchedProduct = productSale[matchedIndex];

                    // Parse toppings
                    let toppings = JSON.parse(matchedProduct.topping_id || '[]');

                    let toppingNames = toppings.map(t => t.name).join(", ");
                    let totalToppingPrice = toppings.reduce((sum, t) => sum + parseFloat(t.price), 0);

                    newRow.find('.product-title').append(`<br><small>Includes: ${toppingNames}</small>`);
                    newRow.find('.topping_product').val(matchedProduct.topping_id);
                    newRow.find('.topping-price').val(totalToppingPrice.toFixed({{$general_setting->decimal}}));

                    const currentPrice = parseFloat(newRow.find('.product-price').text().replace('$', '')) || 0;
                    const newPrice = currentPrice + totalToppingPrice;
                    newRow.find('.product-price').text('$' + formatPriceWithCommas(newPrice, {{$general_setting->decimal}}));
                    newRow.find('.sub-total').text('$' + formatPriceWithCommas(newPrice, {{$general_setting->decimal}}));

                    // Remove used item from array
                    productSale.splice(matchedIndex, 1);

                    calculateTotal();
                }

            }else{

                // Create modal content
                let modalContent = '<form id="product-selection-form">';
                data[19].forEach(product => {
                    modalContent += `
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="productOption" id="product_${product.id}" value="${product.id}" data-name="${product.name}" data-price="${product.price}">
                            <label class="form-check-label" for="product_${product.id}">
                                ${product.name} (${product.code}) - ${product.price}
                            </label>
                        </div>`;
                });
                modalContent += '</form>';

                // Show modal
                const modalHTML = `
                    <div class="modal fade" id="productSelectionModal" tabindex="-1" role="dialog" aria-labelledby="productSelectionModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="productSelectionModalLabel">Select Additional Products</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    ${modalContent}
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-primary" id="confirmSelection">Confirm</button>
                                </div>
                            </div>
                        </div>
                    </div>`;

                // Append modal to the body and show it
                $("body").append(modalHTML);
                $("#productSelectionModal").modal('show');

                // Handle selection confirmation
                $("#confirmSelection").on('click', function () {
                    let selectedToppings = [];
                    let totalAdditionalPrice = 0;

                    $("input[name='productOption']:checked").each(function () {
                        const topping = {
                            id: $(this).val(),
                            name: $(this).data('name'),
                            price: parseFloat($(this).data('price'))
                        };

                        selectedToppings.push(topping);
                        totalAdditionalPrice += topping.price;
                    });

                    if (selectedToppings.length > 0) {
                        // Convert the selected toppings array to JSON
                        const selectedToppingsJson = JSON.stringify(selectedToppings);

                        // Append toppings to the main product row
                        const selectedProductNames = selectedToppings.map(t => t.name).join(', ');
                        newRow.find('.product-title').append(`<br><small>Includes: ${selectedProductNames}</small>`);

                        newRow.find('.topping_product').val(selectedToppingsJson); // Store JSON in hidden field

                        // Update the total price
                        const currentPrice = parseFloat(newRow.find('.product-price').text().replace('$', '')) || 0;
                        const newPrice = currentPrice + totalAdditionalPrice;
                        newRow.find('.product-price').text('$' + formatPriceWithCommas(newPrice, {{$general_setting->decimal}}));
                        newRow.find('.sub-total').text('$' + formatPriceWithCommas(newPrice, {{$general_setting->decimal}}));
                        newRow.find('.topping-price').val(totalAdditionalPrice.toFixed({{$general_setting->decimal}}));
                    }

                    $("#productSelectionModal").modal('hide');
                    $(".modal-backdrop").remove();
                    $("#productSelectionModal").remove();
                    calculateTotal();
                });

                // Stop further processing until the modal is resolved
                return;
            }
        }
    }

    $('#currency').val(currency['id']);

    $('#currency').change(function(){
        var rate = $(this).find(':selected').data('rate');
        var currency_id = $(this).val();
        $('#exchange_rate').val(rate);
        //$('input[name="currency_id"]').val(currency_id);
        currency['exchange_rate'] = rate;
        $("table.order-list tbody .qty").each(function(index) {
            rowindex = index;
            currencyChange = true;
            checkDiscount($(this).val(), true);
            couponDiscount();
        });
    });

    // Add More Button of Multiple Payment Modal
    $('.add-more').on("click", function(e) {
        e.preventDefault();

        var htmlText = `<div class="row new-row">
                            <div class="col-md-3 col-6 mt-2 paying-amount-container">
                                <label>{{__('db.Paying Amount')}} *</label>
                                <input type="text" name="paid_amount[]" value="0" class="form-control paid_amount numkey" step="any">
                            </div>
                            <div class="col-md-3 col-6 mt-2">
                                <input type="hidden" name="paid_by_id[]">
                                <label>{{__('db.Paid By')}}</label>
                                <select name="paid_by_id_select[]" class="form-control selectpicker">
                                    @if(in_array("cash",$options))
                                    <option value="1">Cash</option>
                                    @endif
                                    @if(in_array("gift_card",$options))
                                    <option value="2">Gift Card</option>
                                    @endif
                                    @if(in_array("card",$options))
                                    <option value="3">Credit Card</option>
                                    @endif
                                    @if(in_array("cheque",$options))
                                    <option value="4">Cheque</option>
                                    @endif
                                    @if(in_array("paypal",$options) && (strlen(env('PAYPAL_LIVE_API_USERNAME'))>0) && (strlen(env('PAYPAL_LIVE_API_PASSWORD'))>0) && (strlen(env('PAYPAL_LIVE_API_SECRET'))>0))
                                    <option value="5">Paypal</option>
                                    @endif
                                    @if(in_array("deposit",$options))
                                    <option value="6">Deposit</option>
                                    @endif
                                    @if($lims_reward_point_setting_data && $lims_reward_point_setting_data->is_active)
                                    <option value="7">Points</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-3 col-5 mt-2 cash-received-container">
                                <label>{{__('db.Cash Received')}} *</label>
                                <input type="text" name="paying_amount[]" class="form-control paying_amount numkey" required step="any">
                            </div>
                            <div class="col-1 mt-2">
                                <button class="btn btn-danger remove-row mt-4">X</button>
                            </div></div>`;
        $('.add-more-row').before(htmlText);
        var total_paid_amount = 0;
        $('.paid_amount').each(function(){
            var value = parseFloat($(this).val()) || 0;
            total_paid_amount += value;

        });
        var more_to_pay = ($("#grand-total").text() - total_paid_amount).toFixed({{$general_setting->decimal}});
        $('.paid_amount:last').val(more_to_pay);
        $('.paying_amount:last').val(more_to_pay);
        $('.selectpicker').selectpicker('refresh');
        if ($('.qc').length) {
            $('.qc').data('initial', 1); // Update the data attribute
        }
        calculatePayingAmount();
    });

    $(document).on("click", ".remove-row", function() {
        $(this).parent().parent().remove();
        calculatePayingAmount();
        updateChange();
    });

    // Customer submit handler with double-submission prevention
    $(document).off('click', '.customer-submit-btn').on("click", '.customer-submit-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $btn = $(this);
        
        // Prevent double submission
        if ($btn.data('submitting')) {
            return false;
        }
        $btn.data('submitting', true);
        $btn.prop('disabled', true);
        
        // Get form values
        var customerGroupId = $('#customer-form select[name="customer_group_id"]').val();
        var customerName = $('#customer-form input[name="customer_name"]').val().trim();
        var phoneNumber = $('#customer-form input[name="phone_number"]').val().trim();
        
        if (!customerGroupId || !customerName || !phoneNumber) {
            alert('Please fill in all required fields: Customer Group, Name, and Phone Number');
            $btn.data('submitting', false);
            $btn.prop('disabled', false);
            return false;
        }
        
        // Build form data
        var formData = {
            customer_group_id: customerGroupId,
            customer_name: customerName,
            phone_number: phoneNumber,
            email: $('#customer-form input[name="email"]').val().trim(),
            address: $('#customer-form input[name="address"]').val().trim(),
            city: $('#customer-form input[name="city"]').val().trim(),
            pos: 1,
            _token: $('meta[name="csrf-token"]').attr('content')
        };
        
        $.ajax({
            type:'POST',
            url:'{{route('customer.store')}}',
            data: formData,
            success:function(response) {
                key = response['id'];
                value = response['name']+' ['+response['phone_number']+']';
                $('select[name="customer_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                $('select[name="customer_id"]').val(key);
                $('.selectpicker').selectpicker('refresh');
                
                // Update autocomplete arrays
                var customerName = response['name'];
                if (typeof customerArray !== 'undefined' && typeof customerDataMap !== 'undefined') {
                    customerArray.push(customerName);
                    customerDataMap[customerName] = {
                        id: key,
                        fullText: value
                    };
                    
                    // Update datalist if using fallback
                    if ($('#customer-autocomplete-list').length) {
                        $('#customer-autocomplete-list').append('<option value="' + customerName + '">');
                    }
                }
                
                // Update customer name input
                $('#customer-name-input').val(customerName);
                
                // Reset customer form
                $("#customer-form")[0].reset();
                $('.selectpicker').selectpicker('refresh');
                
                $("#addCustomer").modal('hide');
                
                // Re-enable button
                $btn.data('submitting', false);
                $btn.prop('disabled', false);
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                var errors = '';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        errors += value[0] + '\n';
                    });
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else {
                    errors = 'An error occurred while creating the customer. Please check all required fields.';
                }
                alert(errors);
                
                // Re-enable button on error
                $btn.data('submitting', false);
                $btn.prop('disabled', false);
            }
        });
        
        return false;
    });

    $("li#notification-icon").on("click", function (argument) {
        $.get('{{ url("notifications/mark-as-read") }}', function(data) {
            $("span.notification-number").text(alert_product);
        });
    });

    $("#register-details-btn").on("click", function (e) {
        e.preventDefault();
        $.ajax({
            url: '{{url("cash-register/showDetails")}}/'+warehouse_id,
            type: "GET",
            success:function(data) {
                if(data.error || !data.id) {
                    // No open cash register found, show the create modal
                    $('#cash-register-modal select[name=warehouse_id]').val(warehouse_id);
                    $('.selectpicker').selectpicker('refresh');
                    $("#cash-register-modal").modal('show');
                    return;
                }
                $('#register-details-modal #cash_in_hand').text(data['cash_in_hand']);
                $('#register-details-modal #total_sale_amount').text(data['total_sale_amount']);
                $('#register-details-modal #total_payment').text(data['total_payment']);
                $('#register-details-modal #cash_payment').text(data['cash_payment']);
                $('#register-details-modal #credit_card_payment').text(data['credit_card_payment']);
                $('#register-details-modal #cheque_payment').text(data['cheque_payment']);
                $('#register-details-modal #gift_card_payment').text(data['gift_card_payment']);
                $('#register-details-modal #deposit_payment').text(data['deposit_payment']);
                $('#register-details-modal #paypal_payment').text(data['paypal_payment']);
                $('#register-details-modal #total_sale_return').text(data['total_sale_return']);
                $('#register-details-modal #total_expense').text(data['total_expense']);
                $('#register-details-modal #total_cash').text(data['total_cash']);
                $('#register-details-modal input[name=cash_register_id]').val(data['id']);
                $('#register-details-modal').modal('show');
            },
            error: function(xhr) {
                // No open cash register found, show the create modal
                $('#cash-register-modal select[name=warehouse_id]').val(warehouse_id);
                $('.selectpicker').selectpicker('refresh');
                $("#cash-register-modal").modal('show');
            }
        });
    });

    // Trigger Close Register Confirmation Modal
    $(document).on('click', '#trigger-close-register-confirm', function() {
        // Get data from register-details-modal
        var totalSaleAmount = $('#register-details-modal #total_sale_amount').text();
        var totalSaleReturn = $('#register-details-modal #total_sale_return').text();
        var totalCash = $('#register-details-modal #total_cash').text();
        var cashRegisterId = $('#register-details-modal input[name=cash_register_id]').val();

        // Populate close register confirm modal
        $('#close-register-total-sale').text(totalSaleAmount);
        $('#close-register-total-return').text(totalSaleReturn);
        $('#close-register-total-cash').text(totalCash);
        $('#close-register-cash-register-id').val(cashRegisterId);

        // Hide register details modal and show confirmation modal
        $('#register-details-modal').modal('hide');
        setTimeout(function() {
            $('#close-register-confirm-modal').modal('show');
        }, 300);
    });

    $("#today-sale-btn").on("click", function (e) {
        e.preventDefault();
        $.ajax({
            url: '{{url("sales/today-sale")}}',
            type: "GET",
            success:function(data) {
                $('#today-sale-modal .total_sale_amount').text(data['total_sale_amount']);
                $('#today-sale-modal .total_payment').text(data['total_payment']);
                $('#today-sale-modal .cash_payment').text(data['cash_payment']);
                $('#today-sale-modal .credit_card_payment').text(data['credit_card_payment']);
                $('#today-sale-modal .cheque_payment').text(data['cheque_payment']);
                $('#today-sale-modal .gift_card_payment').text(data['gift_card_payment']);
                $('#today-sale-modal .deposit_payment').text(data['deposit_payment']);
                $('#today-sale-modal .paypal_payment').text(data['paypal_payment']);
                $('#today-sale-modal .total_sale_return').text(data['total_sale_return']);
                $('#today-sale-modal .total_expense').text(data['total_expense']);
                $('#today-sale-modal .total_cash').text(data['total_cash']);
            }
        });
        $('#today-sale-modal').modal('show');
    });

    $("#today-profit-btn").on("click", function (e) {
        e.preventDefault();
        calculateTodayProfit(0);
    });

    $("#today-profit-modal select[name=warehouseId]").on("change", function() {
        calculateTodayProfit($(this).val());
    });

    function calculateTodayProfit(warehouse_id) {
        $.ajax({
                url: '{{url("sales/today-profit")}}/' + warehouse_id,
                type: "GET",
                success:function(data) {
                    $('#today-profit-modal .product_revenue').text(data['product_revenue']);
                    $('#today-profit-modal .product_cost').text(data['product_cost']);
                    $('#today-profit-modal .expense_amount').text(data['expense_amount']);
                    $('#today-profit-modal .profit').text(data['profit']);
                }
            });
        $('#today-profit-modal').modal('show');
    }

    $("#print-btn").on("click", function(){
        var divToPrint=document.getElementById('sale-details');
        var newWin=window.open('','Print-Window');
        newWin.document.open();
        newWin.document.write('<link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css"><style type="text/css">@media print {.modal-dialog { max-width: 1000px;} }</style><body onload="window.print()">'+divToPrint.innerHTML+'</body>');
        //   newWin.document.close();
        //   setTimeout(function(){newWin.close();},10);
    });

    function convertDate(isoDate) {
        var date = new Date(isoDate);
        var day = String(date.getDate()).padStart(2, '0');
        var month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-based
        var year = date.getFullYear();

        if('{{$general_setting->date_format}}' == 'd-m-Y') {
            return day + '-' + month + '-' + year;
        } else if('{{$general_setting->date_format}}' == 'd/m/Y') {
            return day + '/' + month + '/' + year;
        } else if('{{$general_setting->date_format}}' == 'd.m.Y') {
            return day + '.' + month + '.' + year;
        } else if('{{$general_setting->date_format}}' == 'm-d-Y') {
            return month + '-' + day + '-' + year;
        } else if('{{$general_setting->date_format}}' == 'm/d/Y') {
            return month + '/' + day + '/' + year;
        } else if('{{$general_setting->date_format}}' == 'm.d.Y') {
            return month + '.' + day + '.' + year;
        } else if('{{$general_setting->date_format}}' == 'Y-m-d') {
            return year + '-' + month + '-' + day;
        } else if('{{$general_setting->date_format}}' == 'Y/m/d') {
            return year + '/' + month + '/' + day;
        } else if('{{$general_setting->date_format}}' == 'Y.m.d') {
            return year + '.' + month + '.' + day;
        }

    }

    $('#currency').val(currency['id']);

    $('#currency').change(function(){
        var rate = $(this).find(':selected').data('rate');
        var currency_id = $(this).val();
        $('#exchange_rate').val(rate);
        //$('input[name="currency_id"]').val(currency_id);
        currency['exchange_rate'] = rate;
        $("table.order-list tbody .qty").each(function(index) {
            rowindex = index;
            currencyChange = true;
            checkDiscount($(this).val(), true);
            couponDiscount();
        });
    });

    if(keyboard_active==1){

        $("input.numkey:text").keyboard({
            usePreview: false,
            layout: 'custom',
            display: {
            'accept'  : '&#10004;',
            'cancel'  : '&#10006;'
            },
            customLayout : {
            'normal' : ['1 2 3', '4 5 6', '7 8 9','0 {dec} {bksp}','{clear} {cancel} {accept}']
            },
            restrictInput : true, // Prevent keys not in the displayed keyboard from being typed in
            preventPaste : true,  // prevent ctrl-v and right click
            autoAccept : true,
            css: {
                // input & preview
                // keyboard container
                container: 'center-block dropdown-menu', // jumbotron
                // default state
                buttonDefault: 'btn btn-default',
                // hovered button
                buttonHover: 'btn-primary',
                // Action keys (e.g. Accept, Cancel, Tab, etc);
                // this replaces "actionClass" option
                buttonAction: 'active'
            },
        });

        $('input[type="text"]').keyboard({
            usePreview: false,
            autoAccept: true,
            autoAcceptOnEsc: true,
            css: {
                // input & preview
                // keyboard container
                container: 'center-block dropdown-menu', // jumbotron
                // default state
                buttonDefault: 'btn btn-default',
                // hovered button
                buttonHover: 'btn-primary',
                // Action keys (e.g. Accept, Cancel, Tab, etc);
                // this replaces "actionClass" option
                buttonAction: 'active',
                // used when disabling the decimal button {dec}
                // when a decimal exists in the input area
                buttonDisabled: 'disabled'
            },
            change: function(e, keyboard) {
                    keyboard.$el.val(keyboard.$preview.val())
                    keyboard.$el.trigger('propertychange')
                }
        });

        $('textarea').keyboard({
            usePreview: false,
            autoAccept: true,
            autoAcceptOnEsc: true,
            css: {
                // input & preview
                // keyboard container
                container: 'center-block dropdown-menu', // jumbotron
                // default state
                buttonDefault: 'btn btn-default',
                // hovered button
                buttonHover: 'btn-primary',
                // Action keys (e.g. Accept, Cancel, Tab, etc);
                // this replaces "actionClass" option
                buttonAction: 'active',
                // used when disabling the decimal button {dec}
                // when a decimal exists in the input area
                buttonDisabled: 'disabled'
            },
            change: function(e, keyboard) {
                    keyboard.$el.val(keyboard.$preview.val())
                    keyboard.$el.trigger('propertychange')
                }
        });

        $('#lims_productcodeSearch').keyboard().autocomplete().addAutocomplete({
            // add autocomplete window positioning
            // options here (using position utility)
            position: {
            of: '#lims_productcodeSearch',
            my: 'top+18px',
            at: 'center',
            collision: 'flip'
            }
        });
    }
    // Add More Button of Multiple Payment Modal
    $('.add-more').on("click", function(e) {
        e.preventDefault();

        var htmlText = `<div class="row new-row">
                            <div class="col-md-3 col-6 mt-2 paying-amount-container">
                                <label>{{__('db.Paying Amount')}} *</label>
                                <input type="text" name="paid_amount[]" value="0" class="form-control paid_amount numkey" step="any">
                            </div>
                            <div class="col-md-3 col-6 mt-2">
                                <input type="hidden" name="paid_by_id[]">
                                <label>{{__('db.Paid By')}}</label>
                                <select name="paid_by_id_select[]" class="form-control selectpicker">
                                    @if(in_array("cash",$options))
                                    <option value="1">Cash</option>
                                    @endif
                                    @if(in_array("gift_card",$options))
                                    <option value="2">Gift Card</option>
                                    @endif
                                    @if(in_array("card",$options))
                                    <option value="3">Credit Card</option>
                                    @endif
                                    @if(in_array("cheque",$options))
                                    <option value="4">Cheque</option>
                                    @endif
                                    @if(in_array("paypal",$options) && (strlen(env('PAYPAL_LIVE_API_USERNAME'))>0) && (strlen(env('PAYPAL_LIVE_API_PASSWORD'))>0) && (strlen(env('PAYPAL_LIVE_API_SECRET'))>0))
                                    <option value="5">Paypal</option>
                                    @endif
                                    @if(in_array("deposit",$options))
                                    <option value="6">Deposit</option>
                                    @endif
                                    @if($lims_reward_point_setting_data && $lims_reward_point_setting_data->is_active)
                                    <option value="7">Points</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-3 col-5 mt-2 cash-received-container">
                                <label>{{__('db.Cash Received')}} *</label>
                                <input type="text" name="paying_amount[]" class="form-control paying_amount numkey" required step="any">
                            </div>
                            <div class="col-1 mt-2">
                                <button class="btn btn-danger remove-row mt-4">X</button>
                            </div></div>`;
        $('.add-more-row').before(htmlText);
        var total_paid_amount = 0;
        $('.paid_amount').each(function(){
            var value = parseFloat($(this).val()) || 0;
            total_paid_amount += value;

        });
        var more_to_pay = ($("#grand-total").text() - total_paid_amount).toFixed({{$general_setting->decimal}});
        $('.paid_amount:last').val(more_to_pay);
        $('.paying_amount:last').val(more_to_pay);
        $('.selectpicker').selectpicker('refresh');
        if ($('.qc').length) {
            $('.qc').data('initial', 1); // Update the data attribute
        }
        calculatePayingAmount();
    });

    $(document).on("click", ".remove-row", function() {
        $(this).parent().parent().remove();
        calculatePayingAmount();
        updateChange();
    });

    // Customer submit handler with double-submission prevention
    $(document).off('click', '.customer-submit-btn').on("click", '.customer-submit-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $btn = $(this);
        
        // Prevent double submission
        if ($btn.data('submitting')) {
            return false;
        }
        $btn.data('submitting', true);
        $btn.prop('disabled', true);
        
        // Get form values
        var customerGroupId = $('#customer-form select[name="customer_group_id"]').val();
        var customerName = $('#customer-form input[name="customer_name"]').val().trim();
        var phoneNumber = $('#customer-form input[name="phone_number"]').val().trim();
        
        if (!customerGroupId || !customerName || !phoneNumber) {
            alert('Please fill in all required fields: Customer Group, Name, and Phone Number');
            $btn.data('submitting', false);
            $btn.prop('disabled', false);
            return false;
        }
        
        // Build form data
        var formData = {
            customer_group_id: customerGroupId,
            customer_name: customerName,
            phone_number: phoneNumber,
            email: $('#customer-form input[name="email"]').val().trim(),
            address: $('#customer-form input[name="address"]').val().trim(),
            city: $('#customer-form input[name="city"]').val().trim(),
            pos: 1,
            _token: $('meta[name="csrf-token"]').attr('content')
        };
        
        $.ajax({
            type:'POST',
            url:'{{route('customer.store')}}',
            data: formData,
            success:function(response) {
                key = response['id'];
                value = response['name']+' ['+response['phone_number']+']';
                $('select[name="customer_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                $('select[name="customer_id"]').val(key);
                $('.selectpicker').selectpicker('refresh');
                
                // Update autocomplete arrays
                var customerName = response['name'];
                if (typeof customerArray !== 'undefined' && typeof customerDataMap !== 'undefined') {
                    customerArray.push(customerName);
                    customerDataMap[customerName] = {
                        id: key,
                        fullText: value
                    };
                    
                    // Update datalist if using fallback
                    if ($('#customer-autocomplete-list').length) {
                        $('#customer-autocomplete-list').append('<option value="' + customerName + '">');
                    }
                }
                
                // Update customer name input
                $('#customer-name-input').val(customerName);
                
                // Reset customer form
                $("#customer-form")[0].reset();
                $('.selectpicker').selectpicker('refresh');
                
                $("#addCustomer").modal('hide');
                
                // Re-enable button
                $btn.data('submitting', false);
                $btn.prop('disabled', false);
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                var errors = '';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        errors += value[0] + '\n';
                    });
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else {
                    errors = 'An error occurred while creating the customer. Please check all required fields.';
                }
                alert(errors);
                
                // Re-enable button on error
                $btn.data('submitting', false);
                $btn.prop('disabled', false);
            }
        });
        
        return false;
    });

    $("li#notification-icon").on("click", function (argument) {
        $.get('{{ url("notifications/mark-as-read") }}', function(data) {
            $("span.notification-number").text(alert_product);
        });
    });

    $("#register-details-btn").on("click", function (e) {
        e.preventDefault();
        $.ajax({
            url: '{{url("cash-register/showDetails")}}/'+warehouse_id,
            type: "GET",
            success:function(data) {
                if(data.error || !data.id) {
                    // No open cash register found, show the create modal
                    $('#cash-register-modal select[name=warehouse_id]').val(warehouse_id);
                    $('.selectpicker').selectpicker('refresh');
                    $("#cash-register-modal").modal('show');
                    return;
                }
                $('#register-details-modal #cash_in_hand').text(data['cash_in_hand']);
                $('#register-details-modal #total_sale_amount').text(data['total_sale_amount']);
                $('#register-details-modal #total_payment').text(data['total_payment']);
                $('#register-details-modal #cash_payment').text(data['cash_payment']);
                $('#register-details-modal #credit_card_payment').text(data['credit_card_payment']);
                $('#register-details-modal #cheque_payment').text(data['cheque_payment']);
                $('#register-details-modal #gift_card_payment').text(data['gift_card_payment']);
                $('#register-details-modal #deposit_payment').text(data['deposit_payment']);
                $('#register-details-modal #paypal_payment').text(data['paypal_payment']);
                $('#register-details-modal #total_sale_return').text(data['total_sale_return']);
                $('#register-details-modal #total_expense').text(data['total_expense']);
                $('#register-details-modal #total_cash').text(data['total_cash']);
                $('#register-details-modal input[name=cash_register_id]').val(data['id']);
                $('#register-details-modal').modal('show');
            },
            error: function(xhr) {
                // No open cash register found, show the create modal
                $('#cash-register-modal select[name=warehouse_id]').val(warehouse_id);
                $('.selectpicker').selectpicker('refresh');
                $("#cash-register-modal").modal('show');
            }
        });
    });

    // Trigger Close Register Confirmation Modal
    $(document).on('click', '#trigger-close-register-confirm', function() {
        // Get data from register-details-modal
        var totalSaleAmount = $('#register-details-modal #total_sale_amount').text();
        var totalSaleReturn = $('#register-details-modal #total_sale_return').text();
        var totalCash = $('#register-details-modal #total_cash').text();
        var cashRegisterId = $('#register-details-modal input[name=cash_register_id]').val();

        // Populate close register confirm modal
        $('#close-register-total-sale').text(totalSaleAmount);
        $('#close-register-total-return').text(totalSaleReturn);
        $('#close-register-total-cash').text(totalCash);
        $('#close-register-cash-register-id').val(cashRegisterId);

        // Hide register details modal and show confirmation modal
        $('#register-details-modal').modal('hide');
        setTimeout(function() {
            $('#close-register-confirm-modal').modal('show');
        }, 300);
    });

    $("#today-sale-btn").on("click", function (e) {
        e.preventDefault();
        $.ajax({
            url: '{{url("sales/today-sale")}}',
            type: "GET",
            success:function(data) {
                $('#today-sale-modal .total_sale_amount').text(data['total_sale_amount']);
                $('#today-sale-modal .total_payment').text(data['total_payment']);
                $('#today-sale-modal .cash_payment').text(data['cash_payment']);
                $('#today-sale-modal .credit_card_payment').text(data['credit_card_payment']);
                $('#today-sale-modal .cheque_payment').text(data['cheque_payment']);
                $('#today-sale-modal .gift_card_payment').text(data['gift_card_payment']);
                $('#today-sale-modal .deposit_payment').text(data['deposit_payment']);
                $('#today-sale-modal .paypal_payment').text(data['paypal_payment']);
                $('#today-sale-modal .total_sale_return').text(data['total_sale_return']);
                $('#today-sale-modal .total_expense').text(data['total_expense']);
                $('#today-sale-modal .total_cash').text(data['total_cash']);
            }
        });
        $('#today-sale-modal').modal('show');
    });

    $("#today-profit-btn").on("click", function (e) {
        e.preventDefault();
        calculateTodayProfit(0);
    });

    $("#today-profit-modal select[name=warehouseId]").on("change", function() {
        calculateTodayProfit($(this).val());
    });

    function calculateTodayProfit(warehouse_id) {
        $.ajax({
                url: '{{url("sales/today-profit")}}/' + warehouse_id,
                type: "GET",
                success:function(data) {
                    $('#today-profit-modal .product_revenue').text(data['product_revenue']);
                    $('#today-profit-modal .product_cost').text(data['product_cost']);
                    $('#today-profit-modal .expense_amount').text(data['expense_amount']);
                    $('#today-profit-modal .profit').text(data['profit']);
                }
            });
        $('#today-profit-modal').modal('show');
    }

    if(keyboard_active==1){
        $('#lims_productcodeSearch').bind('keyboardChange', function (e, keyboard, el) {
            var customer_id = $('#customer_id').val();
            var warehouse_id = $('#warehouse_id').val();
            var biller_id = $('#biller_id').val();

            @if(in_array('restaurant',explode(',',$general_setting->modules)))
            var table_id = $('#table_id').val();
            var waiter_id = $('#waiter_id').val();
            var service_id = $('#service_id').val();
            @endif

            temp_data = $('#lims_productcodeSearch').val();
            if(!customer_id){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Customer!');
            }
            else if(!warehouse_id){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Warehouse!');
            }
            else if(!biller_id){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Cashier!');
            }
            @if(in_array('restaurant',explode(',',$general_setting->modules)))
            else if(!table_id && service_id == 1){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Table!');
            }
            else if(!waiter_id && service_id == 1){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Waiter!');
            }
            @endif
        });
    }
    else{
        $('#lims_productcodeSearch').on('input', function(){
            var customer_id = $('#customer_id').val();
            var warehouse_id = $('#warehouse_id').val();
            var biller_id = $('#biller_id').val();

            @if(in_array('restaurant',explode(',',$general_setting->modules)))
            var table_id = $('#table_id').val();
            var waiter_id = $('#waiter_id').val();
            var service_id = $('#service_id').val();
            @endif

            temp_data = $('#lims_productcodeSearch').val();
            if(!customer_id){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Customer!');
            }
            else if(!warehouse_id){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Warehouse!');
            }
            else if(!biller_id){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Warehouse!');
            }
            @if(in_array('restaurant',explode(',',$general_setting->modules)))
            else if(!table_id && service_id == 1){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Table!');
            }
            else if(!waiter_id && service_id == 1){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Waiter!');
            }
            @endif
        });
    }

    $("#print-btn").on("click", function(){
        var divToPrint=document.getElementById('sale-details');
        var newWin=window.open('','Print-Window');
        newWin.document.open();
        newWin.document.write('<link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css"><style type="text/css">@media print {.modal-dialog { max-width: 1000px;} }</style><body onload="window.print()">'+divToPrint.innerHTML+'</body>');
        //   newWin.document.close();
        //   setTimeout(function(){newWin.close();},10);
    });

    function convertDate(isoDate) {
        var date = new Date(isoDate);
        var day = String(date.getDate()).padStart(2, '0');
        var month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-based
        var year = date.getFullYear();

        if('{{$general_setting->date_format}}' == 'd-m-Y') {
            return day + '-' + month + '-' + year;
        } else if('{{$general_setting->date_format}}' == 'd/m/Y') {
            return day + '/' + month + '/' + year;
        } else if('{{$general_setting->date_format}}' == 'd.m.Y') {
            return day + '.' + month + '.' + year;
        } else if('{{$general_setting->date_format}}' == 'm-d-Y') {
            return month + '-' + day + '-' + year;
        } else if('{{$general_setting->date_format}}' == 'm/d/Y') {
            return month + '/' + day + '/' + year;
        } else if('{{$general_setting->date_format}}' == 'm.d.Y') {
            return month + '.' + day + '.' + year;
        } else if('{{$general_setting->date_format}}' == 'Y-m-d') {
            return year + '-' + month + '-' + day;
        } else if('{{$general_setting->date_format}}' == 'Y/m/d') {
            return year + '/' + month + '/' + day;
        } else if('{{$general_setting->date_format}}' == 'Y.m.d') {
            return year + '.' + month + '.' + day;
        }

    }


    $(document).on('click', '.view-sale', function() {
        sale_id = $(this).val();

        $.ajax({
            url: '{{url("sales/get-sale")}}/' + sale_id,
            type: 'GET',
            success: function(sale) {
                // console.log(sale, 'sale details from pos');
                saleDetails(sale);
            },
            error: function(xhr, status, error) {
                alert('Error: ' + error);
            }
        });
        closeRecentTransactionModal();
    });

    $(document).on('click', '#close-btn', function () {
        openRecentTransactionModal();
    });

    function saleDetails(sale){

        var htmltext = '<strong>{{__("db.date")}}: </strong>'+sale[0]+
            '<br><strong>{{__("db.reference")}}: </strong>'+sale[1]+
            '<br><strong>{{__("db.Warehouse")}}: </strong>'+sale[27]+
            '<br><strong>{{__("db.Sale Status")}}: </strong>'+sale[2]+
            '<br><strong>{{__("db.Currency")}}: </strong>'+sale[31];

        if(sale[32])
            htmltext += '<br><strong>{{__("db.Exchange Rate")}}: </strong>'+sale[32]+'<br>';
        else
            htmltext += '<br><strong>{{__("db.Exchange Rate")}}: </strong>N/A<br>';
        if(sale[33])
            htmltext += '<strong>{{__("db.Table")}}: </strong>'+sale[33]+'<br>';
        if(sale[30])
            htmltext += '<strong>{{__("db.Attach Document")}}: </strong><a href="documents/sale/'+sale[30]+'">Download</a><br>';

        htmltext += '<br><div class="row"><div class="col-md-6"><strong>{{__("db.From")}}:</strong><br>'+sale[3]+'<br>'+sale[4]+'<br>'+sale[5]+'<br>'+sale[6]+'<br>'+sale[7]+'<br>'+sale[8]+
        '</div><div class="col-md-6"><div class="float-right"><strong>{{__("db.To")}}:</strong><br>'+sale[9]+'<br>'+sale[10]+'<br>'+sale[11]+'<br>'+sale[12]+'</div></div></div>';

        $.get('{{ url("sales/product_sale") }}/' + sale[13], function(data){
            // console.log(data, 'sales/product_sale/');
            $(".product-sale-list tbody").remove();
            var name_code = data[0];
            var qty = data[1];
            var unit_code = data[2];
            var tax = data[3];
            var tax_rate = data[4];
            var discount = data[5];
            var subtotal = data[6];
            var batch_no = data[7];
            var return_qty = data[8];
            var is_delivered = data[9];
            // Check if data[10] exists
            var toppings = data[10] ? data[10] : [];
            var total_qty = 0;
            var newBody = $("<tbody>");

            var line_notes = data[11] || [];
            if (line_notes && typeof line_notes === 'object' && !Array.isArray(line_notes)) {
                line_notes = Object.keys(line_notes).sort(function(a, b) {
                    return Number(a) - Number(b);
                }).map(function(key) {
                    return line_notes[key];
                });
            }

            $.each(name_code, function(index){
                var newRow = $("<tr>");
                var cols = '';
                cols += '<td><strong>' + (index+1) + '</strong></td>';
                cols += '<td>' + name_code[index];
                if (line_notes[index]) {
                    cols += '<br><span class="text-muted"><strong>{{ __("db.Note") }}:</strong> ' + $('<div>').text(line_notes[index]).html() + '</span>';
                }

                // Append topping names if toppings[index] exists
                if (toppings[index]) {
                    try {
                        // Parse and extract topping names
                        var toppingData = JSON.parse(toppings[index]);
                        var toppingNames = toppingData.map(topping => topping.name).join(', ');
                        cols += ' (' + toppingNames + ')';
                    } catch (error) {
                        console.error('Error parsing toppings for index', index, toppings[index], error);
                    }
                }

                cols += '</td>';
                cols += '<td>' + batch_no[index] + '</td>';
                cols += '<td>' + qty[index] + ' ' + unit_code[index] + '</td>';
                cols += '<td>' + return_qty[index] + '</td>';
                // Calculate unit price
                var unitPrice = parseFloat(subtotal[index] / qty[index]).toFixed({{$general_setting->decimal}});

                // Calculate topping prices if toppings[index] exists
                var toppingPrices = '';
                if (toppings[index]) {
                    try {
                        var toppingData = JSON.parse(toppings[index]); // Parse topping data
                        toppingPrices = toppingData
                            .map(topping => parseFloat(topping.price).toFixed({{$general_setting->decimal}})) // Extract and format each topping price
                            .join(' + '); // Join prices with '+'
                    } catch (error) {
                        console.error('Error calculating topping prices for index', index, toppings[index], error);
                    }
                }

                cols += '<td>' + unitPrice + ' (' + toppingPrices + ')</td>';
                cols += '<td>' + tax[index] + '(' + tax_rate[index] + '%)' + '</td>';
                cols += '<td>' + discount[index] + '</td>';
                // Update subtotal to include topping prices
                var toppingPricesRowTotal = 0;
                if (toppings[index]) {
                    try {
                        var toppingData = JSON.parse(toppings[index]);
                        toppingPricesRowTotal = toppingData.reduce((sum, topping) => sum + parseFloat(topping.price), 0);
                    } catch (error) {
                        console.error('Error calculating topping prices for index', index, toppings[index], error);
                    }
                }
                subtotal[index] = parseFloat(subtotal[index]) + toppingPricesRowTotal;
                cols += '<td>' + subtotal[index].toFixed({{$general_setting->decimal}}) + '</td>';
                cols += '<td>' + is_delivered[index] + '</td>';
                total_qty += parseFloat(qty[index]);
                newRow.append(cols);
                newBody.append(newRow);
            });

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=3><strong>{{__("db.Total")}}:</strong></td>';
            cols += '<td>' + total_qty + '</td>';
            cols += '<td colspan=2></td>';
            cols += '<td>' + sale[14] + '</td>';
            cols += '<td>' + sale[15] + '</td>';
            cols += '<td>' + sale[16] + '</td>';
            cols += '<td></td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=9><strong>{{__("db.Order Tax")}}:</strong></td>';
            cols += '<td>' + sale[17] + '(' + sale[18] + '%)' + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=9><strong>{{__("db.Order Discount")}}:</strong></td>';
            cols += '<td>' + sale[19] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);
            if(sale[28]) {
                var newRow = $("<tr>");
                cols = '';
                cols += '<td colspan=9><strong>{{__("db.Coupon Discount")}} ['+sale[28]+']:</strong></td>';
                cols += '<td>' + sale[29] + '</td>';
                newRow.append(cols);
                newBody.append(newRow);
            }

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=9><strong>{{__("db.Shipping Cost")}}:</strong></td>';
            cols += '<td>' + sale[20] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=9><strong>{{__("db.grand total")}}:</strong></td>';
            cols += '<td>' + sale[21] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=9><strong>{{__("db.Paid Amount")}}:</strong></td>';
            cols += '<td>' + sale[22] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=9><strong>{{__("db.Due")}}:</strong></td>';
            cols += '<td>' + parseFloat(sale[21] - sale[22]).toFixed({{$general_setting->decimal}}) + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            $("table.product-sale-list").append(newBody);
        });
        var htmlfooter = '<p><strong>{{__("db.Sale Note")}}:</strong> '+sale[23]+'</p><p><strong>{{__("db.Staff Note")}}:</strong> '+sale[24]+'</p><strong>{{__("db.Created By")}}:</strong><br>'+sale[25]+'<br>'+sale[26];
        $('#sale-content').html(htmltext);
        $('#sale-footer').html(htmlfooter);
        $('#sale-details').modal('show');
    }


    function populateRecentSale(data) {
        // console.log(data, '2521');
        var tableData = '';
        $.each(data, function(index,sale) {
            var dateStr = convertDate(sale.created_at);
            var formattedDate = dateStr.split(' ')[0]; // Get date part only (DD/MM/YYYY)
            
            tableData += '<div class="recent-table-row" style="border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); display: flex; align-items: center; width: 100%;">';
            
            // Date column
            tableData += '<div class="recent-table-cell" style="display: flex; flex: 1 0 0; flex-direction: column; gap: 4px; align-items: center; justify-content: center; padding: 16px; color: var(--Greyscale-900, #030712); font-family: \'Public Sans\', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">' + formattedDate + '</div>';
            
            // Reference column
            tableData += '<div class="recent-table-cell" style="display: flex; flex: 1 0 0; align-items: center; justify-content: center; padding: 16px; color: var(--Greyscale-900, #030712); font-family: \'Public Sans\', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">' + (sale.reference_no || '') + '</div>';
            
            // Customer column
            tableData += '<div class="recent-table-cell" style="display: flex; flex: 1 0 0; align-items: center; justify-content: center; padding: 16px; color: var(--Greyscale-900, #030712); font-family: \'Public Sans\', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">' + (sale.name || '') + '</div>';
            
            // Grand Total column
            tableData += '<div class="recent-table-cell" style="display: flex; flex: 1 0 0; align-items: center; justify-content: center; padding: 16px; color: var(--Greyscale-900, #030712); font-family: \'Public Sans\', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">' + (sale.grand_total || '$0.00') + '</div>';
            
            // Actions column
            tableData += '<div class="recent-table-cell" style="display: flex; gap: 4px; align-items: center; padding: 16px; width: 148px;">';
            
            // View button
            tableData += '<button type="button" class="recent-action-btn view-sale" title="View" data-toggle="modal" data-target="#get-sale-details" value="' + sale.id + '" style="background: white; border: 1px solid var(--Greyscale-100, #E5E7EB); border-radius: 9px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0;">';
            tableData += '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px; flex-shrink: 0;">';
            tableData += '<path d="M9.41452 6.5865C10.1952 7.36717 10.1952 8.6345 9.41452 9.4165C8.63386 10.1972 7.36652 10.1972 6.58452 9.4165C5.80386 8.63583 5.80386 7.3685 6.58452 6.5865C7.36652 5.8045 8.63319 5.8045 9.41452 6.5865" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
            tableData += '<path fill-rule="evenodd" clip-rule="evenodd" d="M2 8.00016C2 7.56083 2.10133 7.12616 2.29733 6.7255V6.7255C3.30733 4.66083 5.53933 3.3335 8 3.3335C10.4607 3.3335 12.6927 4.66083 13.7027 6.7255V6.7255C13.8987 7.12616 14 7.56083 14 8.00016C14 8.4395 13.8987 8.87416 13.7027 9.27483V9.27483C12.6927 11.3395 10.4607 12.6668 8 12.6668C5.53933 12.6668 3.30733 11.3395 2.29733 9.27483V9.27483C2.10133 8.87416 2 8.4395 2 8.00016Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
            tableData += '</svg>';
            tableData += '</button>';
            
            // Edit button
            if (all_permission.includes("sales-edit")) {
                tableData += '<a href="sales/' + sale.id + '/edit" class="recent-action-btn" title="Edit" style="background: white; border: 1px solid var(--Greyscale-100, #E5E7EB); border-radius: 9px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">';
                tableData += '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="width: 16.007px; height: 16.007px; flex-shrink: 0;">';
                tableData += '<path fill-rule="evenodd" clip-rule="evenodd" d="M6.00293 10.0042L8.1038 9.74477C8.25141 9.72668 8.38874 9.65978 8.49397 9.55469L13.5834 4.46857C14.147 3.90474 14.147 2.99089 13.5834 2.42706V2.42706C13.0196 1.86351 12.1057 1.86351 11.5419 2.42706L6.4998 7.46916C6.39768 7.57124 6.33145 7.7037 6.31106 7.84665L6.00293 10.0042Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M8.67042 2.66797H4.66875C3.19538 2.66797 2.00098 3.86237 2.00098 5.33575V11.3382C2.00098 12.8116 3.19538 14.006 4.66875 14.006H10.6713C12.1446 14.006 13.339 12.8116 13.339 11.3382V7.33658" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '</svg>';
                tableData += '</a>';
            }
            
            // Delete button
            if (all_permission.includes("sales-delete")) {
                tableData += '<form class="d-inline" action="{{ url("/sales")}}/'+ sale.id +'" method ="POST" style="margin: 0; display: inline;"><input name="_method" type="hidden" value="DELETE">@csrf';
                tableData += '<button type="submit" class="recent-action-btn delete-sale" onclick="return confirmDelete()" title="Delete" style="background: #FCD0CC; border: 1px solid #D54033; border-radius: 9px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0px 0.5px 1px 0px rgba(0, 0, 0, 0.05);">';
                tableData += '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">';
                tableData += '<path fill-rule="evenodd" clip-rule="evenodd" d="M13.4482 17.5002H6.54818C5.67568 17.5002 4.95068 16.8268 4.88568 15.956L4.13818 5.8335H15.8332L15.1107 15.9518C15.0482 16.8243 14.3224 17.5002 13.4482 17.5002V17.5002Z" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M10.0002 9.1665V14.1665" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M3.3335 5.83317H16.6668" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M14.1668 5.83333L13.3227 3.58167C13.0785 2.93083 12.4568 2.5 11.7618 2.5H8.2385C7.5435 2.5 6.92183 2.93083 6.67766 3.58167L5.8335 5.83333" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M12.8585 9.1665L12.5002 14.1665" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M7.1418 9.1665L7.50013 14.1665" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '</svg>';
                tableData += '</button></form>';
            }
            
            tableData += '</div>';
            tableData += '</div>';
        });

        $("#sale-latest-tbody").html(tableData);
    }

    function populateRecentDraft(data) {
        var tableData = '';
        var holdCount = data.length;
        $('#hold-count').text(holdCount);

        $.each(data, function(index,draft) {
            var dateStr = convertDate(draft.created_at);
            var formattedDate = dateStr.split(' ')[0]; // Get date part only (DD/MM/YYYY)
            
            tableData += '<div class="recent-table-row" style="border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); display: flex; align-items: center; width: 100%;">';
            
            // Date column
            tableData += '<div class="recent-table-cell" style="display: flex; flex: 1 0 0; flex-direction: column; gap: 4px; align-items: center; justify-content: center; padding: 16px; color: var(--Greyscale-900, #030712); font-family: \'Public Sans\', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">' + formattedDate + '</div>';
            
            // Reference column
            tableData += '<div class="recent-table-cell" style="display: flex; flex: 1 0 0; align-items: center; justify-content: center; padding: 16px; color: var(--Greyscale-900, #030712); font-family: \'Public Sans\', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">' + (draft.reference_no || '') + '</div>';
            
            // Customer column
            tableData += '<div class="recent-table-cell" style="display: flex; flex: 1 0 0; align-items: center; justify-content: center; padding: 16px; color: var(--Greyscale-900, #030712); font-family: \'Public Sans\', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">' + (draft.name || '') + '</div>';
            
            // Grand Total column
            tableData += '<div class="recent-table-cell" style="display: flex; flex: 1 0 0; align-items: center; justify-content: center; padding: 16px; color: var(--Greyscale-900, #030712); font-family: \'Public Sans\', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">' + (draft.grand_total || '$0.00') + '</div>';
            
            // Actions column
            tableData += '<div class="recent-table-cell" style="display: flex; gap: 4px; align-items: center; padding: 16px; width: 148px;">';
            
            // Edit button
            if (all_permission.includes("sales-edit")) {
                tableData += '<a href="{{url('/pos')}}/' + draft.id + '" class="recent-action-btn" title="Edit" style="background: white; border: 1px solid var(--Greyscale-100, #E5E7EB); border-radius: 9px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">';
                tableData += '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="width: 16.007px; height: 16.007px; flex-shrink: 0;">';
                tableData += '<path fill-rule="evenodd" clip-rule="evenodd" d="M6.00293 10.0042L8.1038 9.74477C8.25141 9.72668 8.38874 9.65978 8.49397 9.55469L13.5834 4.46857C14.147 3.90474 14.147 2.99089 13.5834 2.42706V2.42706C13.0196 1.86351 12.1057 1.86351 11.5419 2.42706L6.4998 7.46916C6.39768 7.57124 6.33145 7.7037 6.31106 7.84665L6.00293 10.0042Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M8.67042 2.66797H4.66875C3.19538 2.66797 2.00098 3.86237 2.00098 5.33575V11.3382C2.00098 12.8116 3.19538 14.006 4.66875 14.006H10.6713C12.1446 14.006 13.339 12.8116 13.339 11.3382V7.33658" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '</svg>';
                tableData += '</a>';
            }
            
            // Delete button
            if (all_permission.includes("sales-delete")) {
                tableData += '<form class="d-inline" action="{{ url("/sales")}}/'+ draft.id +'" method ="POST" style="margin: 0; display: inline;"><input name="_method" type="hidden" value="DELETE">@csrf';
                tableData += '<button type="submit" class="recent-action-btn delete-draft" onclick="return confirmDelete()" title="Delete" style="background: #FCD0CC; border: 1px solid #D54033; border-radius: 9px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0px 0.5px 1px 0px rgba(0, 0, 0, 0.05);">';
                tableData += '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">';
                tableData += '<path fill-rule="evenodd" clip-rule="evenodd" d="M13.4482 17.5002H6.54818C5.67568 17.5002 4.95068 16.8268 4.88568 15.956L4.13818 5.8335H15.8332L15.1107 15.9518C15.0482 16.8243 14.3224 17.5002 13.4482 17.5002V17.5002Z" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M10.0002 9.1665V14.1665" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M3.3335 5.83317H16.6668" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M14.1668 5.83333L13.3227 3.58167C13.0785 2.93083 12.4568 2.5 11.7618 2.5H8.2385C7.5435 2.5 6.92183 2.93083 6.67766 3.58167L5.8335 5.83333" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M12.8585 9.1665L12.5002 14.1665" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '<path d="M7.1418 9.1665L7.50013 14.1665" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                tableData += '</svg>';
                tableData += '</button></form>';
            }
            
            tableData += '</div>';
            tableData += '</div>';
        });

        $("#draft-latest-tbody").html(tableData);
    }

    var lims_productcodeSearch = $('#lims_productcodeSearch');

    lims_productcodeSearch.autocomplete({
        source: function(request, response) {
            var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
            response($.grep(lims_product_array, function(item) {
                // return Object.keys(item).some(function(key) {
                //     return matcher.test(item[key]);
                // });
                return matcher.test(item);
            }));
        },
        response: function(event, ui) {
            if (ui.content.length == 1) {
                var data = ui.content[0].value;
                $(this).autocomplete( "close" );
                productSearch(data);
            }
            else if(ui.content.length == 0 && $('#lims_productcodeSearch').val().length == 13) {
                productSearch($('#lims_productcodeSearch').val()+'|'+1);
            }
        },
        select: function(event, ui) {
            var data = ui.item.value;
            ui.item.value = '';
            productSearch(data);
        },
    });

    $('#myTable').keyboard({
        accepted : function(event, keyboard, el) {
        checkQuantity(el.value, true);
    }
    });

    $("#myTable").on('click', '.plus', function() {
        rowindex = $(this).closest('tr').index();
        var qty = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val();
        if(!qty)
        qty = 1;
        else
        qty = parseFloat(qty) + 1;
        if(is_variant[rowindex])
            checkQuantity(String(qty), true);
        else
            checkDiscount(qty, true);
    });

    $("#myTable").on('click', '.minus', function() {
        rowindex = $(this).closest('tr').index();
        var qty = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val()) - 1;
        if (qty > 0) {
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);

            if(is_variant[rowindex])
                checkQuantity(String(qty), true);
            else
                checkDiscount(qty, '3');
        }
        else {
            qty = 1;
        }

    });

    $("select[name=price_option]").on("change", function () {
        $("#editModal input[name=edit_unit_price]").val($(this).val());
    });

    $("#myTable").on("change", ".batch-no", function () {
        rowindex = $(this).closest('tr').index();
        var product_id = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-id').val();
        var warehouse_id = $('#warehouse_id').val();
        $.get('{{ url("check-batch-availability") }}/' + product_id + '/' + $(this).val() + '/' + warehouse_id, function(data) {
            if(data['message'] != 'ok') {
                alert(data['message']);
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.batch-no').val('');
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-batch-id').val('');
            }
            else {
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-batch-id').val(data['product_batch_id']);
                code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-code').val();
                pos = product_code.indexOf(code);
                product_qty[pos] = data['qty'];
            }
        });
    });

    let previousqty = '';

    $("#myTable").on('focus', '.qty', function() {
        previousqty = $(this).val();
    });

    //Change quantity
    $("#myTable").on('input', '.qty', function() {
        rowindex = $(this).closest('tr').index();
        if($(this).val() < 0 && $(this).val() != '') {
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(1);
            alert("Quantity can't be less than 0");
        }
        if(is_variant[rowindex]){
            checkQuantity($(this).val(), true);
        }else{
            checkDiscount($(this).val(), 'input');
        }
    });

    $("#myTable").on('click', '.qty', function() {
        rowindex = $(this).closest('tr').index();
    });

    $(document).on('click', '.sound-btn', function() {
        var audio = $("#mysoundclip1")[0];
        audio.play();
    });

    //Delete product
    $("table.order-list tbody").on("click", ".ibtnDel", function(event) {
        var audio = $("#mysoundclip2")[0];
        audio.play();
        rowindex = $(this).closest('tr').index();
        var $row = $(this).closest('tr');
        var qty = $row.find('.qty').val();
        var rindex = rowindex;
        checkDiscount(qty, false, function() {
            product_price.splice(rindex, 1);
            wholesale_price.splice(rindex, 1);
            product_discount.splice(rindex, 1);
            tax_rate.splice(rindex, 1);
            tax_name.splice(rindex, 1);
            tax_method.splice(rindex, 1);
            unit_name.splice(rindex, 1);
            unit_operator.splice(rindex, 1);
            unit_operation_value.splice(rindex, 1);
            if (window.item_markups) window.item_markups.splice(rindex, 1);
            $row.remove();
            calculateTotal();
        });
    });

    window.posItemNoteOnly = false;

    function setEditModalMode(noteOnly) {
        window.posItemNoteOnly = !!noteOnly;
        if (noteOnly) {
            $('#edit-modal-price-fields').hide();
            $('#edit-modal-note-fields').show();
            $('#editModal .modal-footer button[name="update_btn"]').text('{{ __('db.Save') }}');
        } else {
            $('#edit-modal-price-fields').show();
            $('#edit-modal-note-fields').hide();
            $('#editModal .modal-footer button[name="update_btn"]').text('{{ __('db.update') }}');
        }
    }

    //Edit product (full edit: qty, price, discount, etc.)
    $("table.order-list").on("click", ".edit-product", function() {
        rowindex = $(this).closest('tr').index();
        setEditModalMode(false);
        edit();
    });

    //Update product
    $('button[name="update_btn"]').on("click", function() {
        if (window.posItemNoteOnly) {
            var note = ($('textarea[name="edit_product_note"]').val() || '').trim();
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-line-note').val(note);
            window.posItemNoteOnly = false;
            setEditModalMode(false);
            $('#editModal').modal('hide');
            if (typeof updateModernCartDisplay === 'function') {
                updateModernCartDisplay();
            }
            return;
        }

        // console.log('hi');
        if(is_imei[rowindex]) {
            var imeiNumbers = '';
            $("#editModal .imei-numbers").each(function(i) {
                if (i)
                    imeiNumbers += ','+ $(this).val();
                else
                    imeiNumbers = $(this).val();
            });
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.imei-number').val(imeiNumbers);
        }

        var edit_discount = $('input[name="edit_discount"]').val();
        var edit_qty = $('input[name="edit_qty"]').val();
        var edit_unit_price = $('input[name="edit_unit_price"]').val();

        if (parseFloat(edit_discount) > parseFloat(edit_unit_price)) {
            alert('Invalid Discount Input!');
            return;
        }

        if(edit_qty < 0) {
            $('input[name="edit_qty"]').val(1);
            edit_qty = 1;
            alert("Quantity can't be less than 0");
        }

        var tax_rate_all = <?php echo json_encode($tax_rate_all) ?>;

        tax_rate[rowindex]  = parseFloat(tax_rate_all[$('select[name="edit_tax_rate"]').val()]);
        tax_name[rowindex]  = $('select[name="edit_tax_rate"] option:selected').text();

        product_discount[rowindex] = $('input[name="edit_discount"]').val();
        if(product_type[pos] == 'standard'){
            var row_unit_operator = unit_operator[rowindex].slice(0, unit_operator[rowindex].indexOf(","));
            var row_unit_operation_value = unit_operation_value[rowindex].slice(0, unit_operation_value[rowindex].indexOf(","));
            if (row_unit_operator == '*') {
                product_price[rowindex] = $('input[name="edit_unit_price"]').val() / row_unit_operation_value;
            } else {
                product_price[rowindex] = $('input[name="edit_unit_price"]').val() * row_unit_operation_value;
            }
            var position = $('select[name="edit_unit"]').val();
            var temp_operator = temp_unit_operator[position];
            var temp_operation_value = temp_unit_operation_value[position];
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.sale-unit').val(temp_unit_name[position]);
            temp_unit_name.splice(position, 1);
            temp_unit_operator.splice(position, 1);
            temp_unit_operation_value.splice(position, 1);

            temp_unit_name.unshift($('select[name="edit_unit"] option:selected').text());
            temp_unit_operator.unshift(temp_operator);
            temp_unit_operation_value.unshift(temp_operation_value);

            unit_name[rowindex] = temp_unit_name.toString() + ',';
            unit_operator[rowindex] = temp_unit_operator.toString() + ',';
            unit_operation_value[rowindex] = temp_unit_operation_value.toString() + ',';

        }
        else {
            product_price[rowindex] = $('input[name="edit_unit_price"]').val();
        }
        checkDiscount(edit_qty, false);

        $('#editModal').modal('hide');
    });

    $('button[name="order_discount_btn"]').on("click", function() {
        calculateGrandTotal();
    });

    $('button[name="shipping_cost_btn"]').on("click", function() {
        calculateGrandTotal();
    });

    $('button[name="order_tax_btn"]').on("click", function() {
        calculateGrandTotal();
    });

    $(".coupon-check").on("click",function() {
        couponDiscount();
    });

    $(".payment-btn").on("click", function() {
        var audio = $("#mysoundclip2")[0];
        audio.play();
        setPosPaymentAmounts(getPosGrandTotalAmount());
        $('.qc').data('initial', 1);
    });

    $("#draft-btn").on("click", function(e){
        e.preventDefault();
        var audio = $("#mysoundclip2")[0];
        audio.play();
        
        var rownumber = $('table.order-list tbody tr:last').index();
        if (rownumber < 0) {
            alert("Please insert product to order table!");
            return;
        }

        // Get order details
        var referenceNo = $('#reference-no').val() || $('#reference-no-modern').val() || 'AUTO-' + Date.now();
        var customerId = $('#customer_id').val();
        var customerName = $('#customer_id option:selected').text().split(' [')[0] || 'Walk-in Customer';
        var grandTotal = $('#grand-total').text() || '$0.00';

        // Check if mobile view is active
        var isMobileView = document.body.classList.contains('mobile-pos-active');
        
        if (isMobileView) {
            // Use mobile drawer
            $('#mobile-hold-order-id').text(referenceNo);
            $('#mobile-hold-customer-name').text(customerName);
            $('#mobile-hold-grand-total').text(grandTotal);
            openMobileHoldConfirmDrawer();
        } else {
            // Use desktop modal
            $('#hold-transaction-order-id').text(referenceNo);
            $('#hold-transaction-customer-name').text(customerName);
            $('#hold-transaction-grand-total').text(grandTotal);
            $('#hold-transaction-confirm-modal').modal('show');
        }
    });

    // Confirm Hold Transaction
    $(document).on('click', '#confirm-hold-transaction', function() {
        // Prevent double submission
        if (isPaymentFormSubmitting) {
            console.log('Hold transaction: Already submitting, ignoring');
            return false;
        }
        
        // Set draft status and submit
        $('input[name="sale_status"]').val(3);
        $('input[name="paying_amount"]').prop('required', false);
        $('input[name="paid_amount"]').prop('required', false);
        
        // Hide modal and submit form
        $('#hold-transaction-confirm-modal').modal('hide');
        $('.payment-form').submit();
    });

    $("#submit-btn").on("click", function(e) {
        // Prevent click if button is disabled or already submitting
        if ($(this).prop('disabled') || isPaymentFormSubmitting) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Submit button click prevented - already processing');
            return false;
        }
        $('.payment-form').submit();
    });

    $("#gift-card-btn").on("click",function() {
        appendRemoveElement('gift-card');
    });

    $("#credit-card-btn").on("click",function() {
        appendRemoveElement('credit-card');
    });

    $("#cheque-btn").on("click",function() {
        appendRemoveElement('cheque');
    });

    $("#cash-btn").on("click",function() {
        appendRemoveElement('cash');
    });

    $("#moneipoint-btn").on("click",function() {
        appendRemoveElement('moneipoint');
    });

    $("#deposit-btn").on("click",function() {
        appendRemoveElement('deposit');
    });

    $("#point-btn").on("click",function() {
        appendRemoveElement('points');
    });

    $(".pay-options").on("click", function () {
        appendRemoveElement($(this).val(), true);
    });

    function changeLabelText(labelText) {
        $("#received-paying").text(labelText);
    }

    // Offline terminal mode toggle for add-payment modal
    window.isOfflineTerminalPaymentMode = false;

    function setOfflineTerminalPaymentMode(isEnabled) {
        window.isOfflineTerminalPaymentMode = !!isEnabled;
        var $modal = $('#add-payment');
        var $payingAmountInput = $modal.find('input[name="paying_amount[]"]').first();

        if (window.isOfflineTerminalPaymentMode) {
            var grandTotalValue = parseFloat($("#grand-total").text().replace(/[^0-9.-]+/g, '')) || 0;
            var normalizedGrandTotal = grandTotalValue.toFixed({{ $general_setting->decimal }});

            // Keep payment amounts synchronized to avoid validation/submission issues.
            $modal.find('input[name="paid_amount[]"]').val(normalizedGrandTotal);
            $payingAmountInput.val(normalizedGrandTotal);

            $payingAmountInput.prop('readonly', true).prop('required', false);
            $modal.addClass('offline-terminal-mode');
            $('.payment-modal-title').text('Complete Payment - Offline Terminal');
        } else {
            $payingAmountInput.prop('readonly', false).prop('required', true);
            $modal.removeClass('offline-terminal-mode');
        }
    }

    // Numeric keypad for cash payment modal
    $(document).on('click', '.payment-key-btn', function () {
        var key = $(this).data('key');
        var $input = $('#add-payment').find('.cash_paying_amount').first();

        if ($input.length === 0) {
            $input = $('#add-payment').find('.paying_amount').first();
        }

        if ($input.length === 0) {
            return;
        }

        var current = $input.val().toString().replace(/[^0-9.]/g, '');
        
        // If empty or just "0", treat as starting fresh
        if (current === '' || current === '0') {
            current = '0';
        }

        if (key === 'back') {
            // Backspace: remove last character
            current = current.slice(0, -1);
            if (current === '') {
                current = '0';
            }
        } else if (key === '00') {
            // Double zero: if current is "0", replace with "00", otherwise append
            if (current === '0') {
                current = '00';
            } else {
                current = current + '00';
            }
        } else {
            // Number key: if current is "0", replace it, otherwise append
            if (current === '0') {
                current = key;
            } else {
                current = current + key;
            }
        }

        $input.val(current);
        $input.trigger('keyup').trigger('change');
    });

    // Make appendRemoveElement globally accessible
    window.appendRemoveElement = function(className, payOption = false){
        // Reset offline-terminal mode unless explicitly set for credit-card flow.
        if (className !== 'credit-card') {
            setOfflineTerminalPaymentMode(false);
        }

        $('.remove-element').remove();
        $('.selectpicker').selectpicker('refresh');
        $('select[name="paid_by_id_select[]"]').parent().parent().addClass('d-none');
        $('.paid_amount').parent().addClass('d-none');
        $('.paying_amount').parent().addClass('d-none');
        $('.add-more').parent().addClass('d-none');
        $('.total_payable').text('$' + $('#grand-total').text().replace('$', ''));
        $('.total_paying').text('$' + $('#grand-total').text().replace('$', ''));
        $('.due').text('$0');
        $('.new-row').remove();
        $('#submit-btn').prop('disabled',false);
        updateChange();

        $("#received-paying").text("Cash Received");
        if (payOption) {
            $("#received-paying").text("Paying Amount");

            let $select = $('select[name="paid_by_id_select[]"]');
            if ($select.find(`option[value="${className}"]`).length === 0) {
                $select.append(`<option value="${className}">${className}</option>`);
            }
            $select.val(className);

            $('.paying_amount').parent().addClass('col-md-12').removeClass('col-md-3 d-none');
            $('.paying_amount').addClass('cash_paying_amount');
        }

        var appendElement = '';
        if (className == 'cash') {
            $('.payment-modal-title').text('Complete Payment - Cash');
            $('select[name="paid_by_id_select[]"]').val(1);
            $('.paying_amount').parent().addClass('col-md-12').removeClass('col-md-3 d-none');
            $('.paying_amount').addClass('cash_paying_amount');
        }
        else if (className == 'gift-card') {
            $('select[name="paid_by_id_select[]"]').val(2);
            appendElement = `<div class="form-group col-md-12 gift-card remove-element">
                                <label> {{__('db.Gift Card')}} *</label>
                                <input type="hidden" name="gift_card_id">
                                <select id="gift_card_id_select" name="gift_card_id_select" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select Gift Card..."></select>
                            </div>`;
            $.ajax({
                url: '{{url("sales/get_gift_card")}}',
                type: "GET",
                dataType: "json",
                success:function(data) {
                    $('#add-payment select[name="gift_card_id_select"]').empty();
                    $.each(data, function(index) {
                        gift_card_amount[data[index]['id']] = data[index]['amount'];
                        gift_card_expense[data[index]['id']] = data[index]['expense'];
                        $('#add-payment select[name="gift_card_id_select"]').append('<option value="'+ data[index]['id'] +'">'+ data[index]['card_no'] +'</option>');
                    });
                    $('.selectpicker').selectpicker('refresh');
                    $('.selectpicker').selectpicker();
                }
            });
        }
        else if (className == 'credit-card') {
            $('select[name="paid_by_id_select[]"]').val(3);
            if (window.isOfflineTerminalPaymentMode) {
                setOfflineTerminalPaymentMode(true);
                $('.payment-modal-title').text('Complete Payment - Offline Terminal');
            } else {
                setOfflineTerminalPaymentMode(false);
                $('.payment-modal-title').text('Complete Payment - Card');
            }
            if (window.isOfflineTerminalPaymentMode) {
                appendElement = `<div class="form-group col-md-12 credit-card remove-element">
                                    <!-- Offline terminal: card detail fields are hidden; only total + notes are shown in modal -->
                                    <!--
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label>Card Number</label>
                                            <input class="form-control" name="card_number" class="card_name">
                                        </div>
                                        <div class="col-md-5">
                                            <label>Card Holder Name</label>
                                            <input class="form-control" name="card_holder_name">
                                        </div>
                                        <div class="col-md-2">
                                            <label>Card Type</label>
                                            <select class="form-control" name="card_type">
                                                <option>Visa</option>
                                                <option>Master Card</option>
                                            </select>
                                        </div>
                                    </div>
                                    -->
                                    <input type="hidden" name="card_number" value="">
                                    <input type="hidden" name="card_holder_name" value="">
                                    <input type="hidden" name="card_type" value="">
                                </div>`;
            } else {
                appendElement = `<div class="form-group col-md-12 credit-card remove-element">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label>Card Number</label>
                                            <input class="form-control" name="card_number" class="card_name">
                                        </div>
                                        <div class="col-md-5">
                                            <label>Card Holder Name</label>
                                            <input class="form-control" name="card_holder_name">
                                        </div>
                                        <div class="col-md-2">
                                            <label>Card Type</label>
                                            <select class="form-control" name="card_type">
                                                <option>Visa</option>
                                                <option>Master Card</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>`;
            }
        }
        else if (className == 'cheque') {
            $('select[name="paid_by_id_select[]"]').val(4);
            appendElement = `<div class="form-group col-md-12 cheque remove-element">
                            <label>{{__('db.Cheque Number')}} *</label>
                            <input type="text" name="cheque_no" class="form-control" value="" required>
                        </div>`;

        }
        else if (className == 'deposit') {
            $('select[name="paid_by_id_select[]"]').val(6);
            if($('input[name="paid_amount[]"]').val() > deposit[$('#customer_id').val()]){
                alert('Amount exceeds customer deposit! Customer deposit : '+ deposit[$('#customer_id').val()]);

            }
            else {
                $('#add-payment').modal('show');
            }
        }
        else if (className == 'points') {
            $('select[name="paid_by_id_select[]"]').val(7);
            pointCalculation();
        }
        $("#payment-select-row .row:eq(0)").append(appendElement);

    }

    function pointCalculation() {
        paid_amount = $('input[name="paid_amount[]"]').val();
        required_point = Math.ceil(paid_amount / reward_point_setting['per_point_amount']);
        if(required_point > points[$('#customer_id').val()]) {
            alert('Customer does not have sufficient points. Available points: '+points[$('#customer_id').val()]);
        }
        else {
            $("input[name='used_points']").val(required_point);
        }
    }

    $(document).on("change", 'select[name="paid_by_id_select[]"]', function() {
        updateChange();
        var id = $(this).val();
        var appendElement = '';
        $(".payment-form").off("submit");
        $(this).parent().parent().siblings('.cash-received-container').addClass('d-none');
        $(this).parent().parent().siblings('.gift-card').remove();
        $(this).parent().parent().siblings('.credit-card').remove();
        $(this).parent().parent().siblings('.cheque').remove();
        //cash
        if(id == 1){
            $(this).parent().parent().siblings('.cash-received-container').removeClass('d-none');
        }
        //gift
        else if(id == 2) {
            appendElement = `<div class="form-group col-md-10 gift-card remove-element">
                                <label> {{__('db.Gift Card')}} *</label>
                                <input type="hidden" name="gift_card_id">
                                <select id="gift_card_id_select" name="gift_card_id_select" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select Gift Card..."></select>
                            </div>`;
            $(this).closest('.col-md-3').after(appendElement);

            $.ajax({
                url: '{{url("sales/get_gift_card")}}',
                type: "GET",
                dataType: "json",
                success:function(data) {
                    $('#add-payment select[name="gift_card_id_select"]').empty();
                    $.each(data, function(index) {
                        gift_card_amount[data[index]['id']] = data[index]['amount'];
                        gift_card_expense[data[index]['id']] = data[index]['expense'];
                        $('#add-payment select[name="gift_card_id_select"]').append('<option value="'+ data[index]['id'] +'">'+ data[index]['card_no'] +'</option>');
                    });
                    $('.selectpicker').selectpicker('refresh');
                    $('.selectpicker').selectpicker();
                }
            });
        }
        //credit
        else if (id == 3) {
            if (!window.isOfflineTerminalPaymentMode) {
                setOfflineTerminalPaymentMode(false);
            }
            if (window.isOfflineTerminalPaymentMode) {
                appendElement = `<div class="form-group col-md-10 credit-card remove-element">
                                    <!-- Offline terminal: card detail fields are hidden -->
                                    <!--
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label>Card Number</label>
                                            <input class="form-control" name="card_number" class="card_name">
                                        </div>
                                        <div class="col-md-5">
                                            <label>Card Holder Name</label>
                                            <input class="form-control" name="card_holder_name">
                                        </div>
                                        <div class="col-md-2">
                                            <label>Card Type</label>
                                            <select class="form-control" name="card_type">
                                                <option>Visa</option>
                                                <option>Master Card</option>
                                            </select>
                                        </div>
                                    </div>
                                    -->
                                    <input type="hidden" name="card_number" value="">
                                    <input type="hidden" name="card_holder_name" value="">
                                    <input type="hidden" name="card_type" value="">
                                </div>`;
            } else {
                appendElement = `<div class="form-group col-md-10 credit-card remove-element">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label>Card Number</label>
                                            <input class="form-control" name="card_number" class="card_name">
                                        </div>
                                        <div class="col-md-5">
                                            <label>Card Holder Name</label>
                                            <input class="form-control" name="card_holder_name">
                                        </div>
                                        <div class="col-md-2">
                                            <label>Card Type</label>
                                            <select class="form-control" name="card_type">
                                                <option>Visa</option>
                                                <option>Master Card</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>`;
            }
            $(this).closest('.col-md-3').after(appendElement);
        }
        //cheque
        else if (id == 4) {
            appendElement = `<div class="form-group col-md-10 cheque remove-element">
                            <label>{{__('db.Cheque Number')}} *</label>
                            <input type="text" name="cheque_no" class="form-control" value="" required>
                        </div>`;
            $(this).closest('.col-md-3').after(appendElement);
        }

        //deposit
        else if(id == 6) {

        }
        //point
        else if(id == 7) {
            pointCalculation();
        }
    });

    $(document).on("change", '#add-payment select[name="gift_card_id_select"]', function() {
        var balance = gift_card_amount[$(this).val()] - gift_card_expense[$(this).val()];
        $('#add-payment input[name="gift_card_id"]').val($(this).val());
        if($('input[name="paid_amount[]"]').val() > balance){
            $('#submit-btn').prop('disabled',true);
            alert('Amount exceeds card balance! Gift Card balance: '+ balance);
        }else{
            $('#submit-btn').prop('disabled',false);
        }
    });

    function change(paying_amount, paid_amount) {
        $("#change").text('$' + parseFloat(paying_amount - paid_amount).toFixed({{$general_setting->decimal}}));
    }

    // Event listener for changes to paid_amount
    $(document).on("keyup", '.paid_amount', function() {
        let paid_amount = parseFloat($(this).val()) || 0;
        if(paid_amount < 0){
            $(this).val(0);
        }
        // Call the change function to update the change amount for this specific row
        calculatePayingAmount();
        updateChange();
    });
    // Event listener for changes to paid_amount
    $(document).on("keyup", '.paying_amount', function() {
        let paying_amount = parseFloat($(this).val()) || 0;
        if(paying_amount < 0){
            $(this).val(0);
        }
        updateChange();
    });

    $(document).on("keyup", '.cash_paying_amount', function() {
        let paying_amount = parseFloat($(this).val()) || 0;
        let grandTotal = parseFloat($("#grand-total").text().replace(/[^0-9.-]+/g, '')) || 0;
        let paid_amount = 0;
        if(paying_amount < grandTotal){
            // console.log(1);
            $('.paid_amount').val(paying_amount);
            $('.total_paying').text('$' + paying_amount);
            $('.due').text('$' + (grandTotal - paying_amount));

            paid_amount = $('.paid_amount').val();
        }else if(paying_amount > grandTotal){
            // console.log(2);
            $('.paid_amount').val(grandTotal);
            $('.total_paying').text('$' + grandTotal);
            $('.due').text('$0');

            paid_amount = $('.paid_amount').val();
        }else if(paying_amount == grandTotal){
            // console.log(3);
            $('.paid_amount').val(grandTotal);
            $('.total_paying').text('$' + grandTotal);
            $('.due').text('$0');
            paid_amount = $('.paid_amount').val();
        }

        if(paying_amount < 0){
            $(this).val(0);
        }
        updateChange();
    });

    // Update the change text for the specific row
    function updateChange() {
        let change = 0;
        $('select[name="paid_by_id_select[]"]').each(function() {
            if ($(this).val() == '1') {
                let $row = $(this).closest('.row');
                let paying_amount = parseFloat($row.find('.paying_amount').val()) || 0;
                let paid_amount = parseFloat($row.find('.paid_amount').val()) || 0;
                change += paying_amount - paid_amount;
            }
        });
        $('.change').text('$' + (change).toFixed({{$general_setting->decimal}}));
    }

    // Function to calculate the total and update the total_payable
    function calculatePayingAmount() {

        let total = 0;
        let due = 0;
        let grandTotal = parseFloat($("#grand-total").text().replace('$', '')) || 0;

        // Loop through each paying_amount field and sum their values
        $('.paid_amount').each(function() {
            let value = $(this).val();

            // Check if the value is a valid number
            if ($.isNumeric(value)) {
                total += parseFloat(value);
                due = grandTotal - total;
            }
        });
        // Update the total_payable with the total
        $('.total_paying').text('$' + total);
        $('.due').text('$' + due);
    }

    function confirmDelete() {
        if (confirm("Are you sure want to delete?")) {
            return true;
        }
        return false;
    }

    $('.transaction-btn-plus').on("click", function() {
        $(this).addClass('d-none');
        $('.transaction-btn-close').removeClass('d-none');
    });

    $('.transaction-btn-close').on("click", function() {
        $(this).addClass('d-none');
        $('.transaction-btn-plus').removeClass('d-none');
    });

    $('.coupon-btn-plus').on("click", function() {
        $(this).addClass('d-none');
        $('.coupon-btn-close').removeClass('d-none');
    });

    $('.coupon-btn-close').on("click", function() {
        $(this).addClass('d-none');
        $('.coupon-btn-plus').removeClass('d-none');
    });

    $(document).on('click', '.qc-btn', function(e) {
        if($(this).data('amount')) {
            if($('.qc').data('initial')) {
                $('input[name="paying_amount"]').val($(this).data('amount').toFixed({{ $general_setting->decimal }}));
                $('.qc').data('initial', 0);
            }else {
                $('input[name="paying_amount"]').val( (parseFloat($('input[name="paying_amount"]').val()) + $(this).data('amount')).toFixed({{$general_setting->decimal}}));
            }

        }
        else
            $('input[name="paying_amount"]').val('{{number_format(0, $general_setting->decimal, '.','')}}');
        change( $('input[name="paying_amount"]').val(), $('input[name="paid_amount"]').val() );
    });

    function confirmDelete() {
        if (confirm("Are you sure want to delete?")) {
            return true;
        }

        return false;
    }

    function populatePriceOption() {
        $('#editModal select[name=price_option]').empty();
        $('#editModal select[name=price_option]').append('<option value="'+ product_price[rowindex] +'">'+ product_price[rowindex] +'</option>');
        if(wholesale_price[rowindex] > 0)
            $('#editModal select[name=price_option]').append('<option value="'+ wholesale_price[rowindex] +'">'+ wholesale_price[rowindex] +'</option>');
        $('.selectpicker').selectpicker('refresh');
    }

    function edit(){
        if (window.posItemNoteOnly) {
            $(".imei-section").remove();
            var row_product_name_code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(1) > strong:nth-child(1)').text().replace(/\s*$/,'').trim();
            $('#modal_header').text(row_product_name_code ? ('{{ __('db.Note') }} — ' + row_product_name_code) : '{{ __('db.Note') }}');
            var note = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-line-note').val() || '';
            $('textarea[name="edit_product_note"]').val(note);
            setEditModalMode(true);
            return;
        }

        setEditModalMode(false);
        $(".imei-section").remove();
        if(is_imei[rowindex]) {

            var imeiNumbers = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.imei-number').val();

            if(imeiNumbers.length) {
                imeiArrays = [...new Set(imeiNumbers.split(","))];
                // imeiArrays = imeiNumbers.split(",");
                htmlText = `<div class="col-md-8 form-group imei-section">
                            <label>IMEI or Serial Numbers</label>
                            <div class="table-responsive ml-2">
                                <table id="imei-table" class="table table-hover">
                                    <tbody>`;
                for (var i = 0; i < imeiArrays.length; i++) {
                    htmlText += `<tr>
                                    <td>
                                        <input type="text" class="form-control imei-numbers" name="imei_numbers[]" value="`+imeiArrays[i]+`" />
                                    </td>
                                    <td>
                                        <button type="button" class="imei-del btn btn-sm btn-danger">X</button>
                                    </td>
                                </tr>`;
                }
                htmlText += `</tbody>
                                </table>
                            </div>
                        </div>`;
                $("#editModal .modal-element").append(htmlText);
            }
        }
        populatePriceOption();
        $("#product-cost").text(cost[rowindex]);
        var row_product_name_code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(1) > strong:nth-child(1)').text();
        $('#modal_header').text(row_product_name_code);

        var qty = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val();
        $('input[name="edit_qty"]').val(qty);

        $('input[name="edit_discount"]').val(parseFloat(product_discount[rowindex]).toFixed({{$general_setting->decimal}}));

        var tax_name_all = <?php echo json_encode($tax_name_all) ?>;
        pos = tax_name_all.indexOf(tax_name[rowindex]);
        $('select[name="edit_tax_rate"]').val(pos);

        var row_product_code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-code').val();
        pos = product_code.indexOf(row_product_code);
        if(product_type[pos] == 'standard'){
            unitConversion();
            temp_unit_name = (unit_name[rowindex]).split(',');
            temp_unit_name.pop();
            temp_unit_operator = (unit_operator[rowindex]).split(',');
            temp_unit_operator.pop();
            temp_unit_operation_value = (unit_operation_value[rowindex]).split(',');
            temp_unit_operation_value.pop();
            $('select[name="edit_unit"]').empty();
            $.each(temp_unit_name, function(key, value) {
                $('select[name="edit_unit"]').append('<option value="' + key + '">' + value + '</option>');
            });
            $("#edit_unit").show();
        }
        else{
            row_product_price = product_price[rowindex];
            $("#edit_unit").hide();
        }
        $('input[name="edit_unit_price"]').val(row_product_price.toFixed({{$general_setting->decimal}}));
        $('.selectpicker').selectpicker('refresh');
    }

    //Delete imei
    $(document).on("click", "table#imei-table tbody .imei-del", function() {
        $(this).closest("tr").remove();
        //decreaing qty
        var edit_qty = parseFloat($('input[name="edit_qty"]').val());
        $('input[name="edit_qty"]').val(edit_qty-1);
    });

    function couponDiscount() {
        var rownumber = $('table.order-list tbody tr:last').index();
        if (rownumber < 0) {
            alert("Please insert product to order table!")
        }
        else if($("#coupon-code").val() != ''){
            valid = 0;
            $.each(coupon_list, function(key, value) {
                if($("#coupon-code").val() == value['code']){
                    valid = 1;
                    todyDate = <?php echo json_encode(date('Y-m-d'))?>;
                    if(parseFloat(value['quantity']) <= parseFloat(value['used']))
                        alert('This Coupon is no longer available');
                    else if(todyDate > value['expired_date'])
                        alert('This Coupon has expired!');
                    else if(value['type'] == 'fixed'){
                        if(parseFloat($('input[name="grand_total"]').val()) >= value['minimum_amount']) {
                            $('input[name="grand_total"]').val($('input[name="grand_total"]').val() - (value['amount'] * currency['exchange_rate']));
                            $('#grand-total').text('$' + formatPriceWithCommas(parseFloat($('input[name="grand_total"]').val()), {{$general_setting->decimal}}));
                            $('#grand-total-m').text('$' + formatPriceWithCommas(parseFloat($('input[name="grand_total"]').val()), {{$general_setting->decimal}}));
                            if(!$('input[name="coupon_active"]').val())
                                alert('Congratulation! You got '+(value['amount'] * currency['exchange_rate'])+' '+currency['code']+' discount');
                            $(".coupon-check").prop("disabled",true);
                            $("#coupon-code").prop("disabled",true);
                            $('input[name="coupon_active"]').val(1);
                            $("#coupon-modal").modal('hide');
                            $('input[name="coupon_id"]').val(value['id']);
                            $('input[name="coupon_discount"]').val(value['amount'] * currency['exchange_rate']);
                            $("#discount").text('$' + formatPriceWithCommas(order_discount, {{$general_setting->decimal}}));
                            $('input[name="order_discount"]').val(order_discount);
                            $('input[name="order_discount_type"]').val(order_discount_type);
                        }
                        else
                            alert('Grand Total is not sufficient for discount! Required '+value['minimum_amount']+' '+currency['code']);
                    }
                    else{
                        var grand_total = $('input[name="grand_total"]').val();
                        var coupon_discount = grand_total * (value['amount'] / 100);
                        grand_total = grand_total - coupon_discount;
                        $('input[name="grand_total"]').val(grand_total);
                        $('#grand-total').text('$' + formatPriceWithCommas(parseFloat(grand_total), {{$general_setting->decimal}}));
                        $('#grand-total-m').text('$' + formatPriceWithCommas(parseFloat(grand_total), {{$general_setting->decimal}}));
                        if(!$('input[name="coupon_active"]').val())
                                alert('Congratulation! You got '+value['amount']+'% discount');
                        $(".coupon-check").prop("disabled",true);
                        $("#coupon-code").prop("disabled",true);
                        $('input[name="coupon_active"]').val(1);
                        $("#coupon-modal").modal('hide');
                        $('input[name="coupon_id"]').val(value['id']);
                        $('input[name="coupon_discount"]').val(coupon_discount);
                        $("#discount").text('$' + formatPriceWithCommas(parseFloat(coupon_discount), {{$general_setting->decimal}}));
                    }
                }
            });
            if(!valid)
                alert('Invalid coupon code!');
        }
    }

    function checkDiscount(qty, flag, doneCallback) {
        var customer_id = $('#customer_id').val();
        var warehouse_id = $('#warehouse_id').val();
        var product_id = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .product-id').val();
        var rindex = rowindex;

        if (flag !== false) {
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);
        }

        $.ajax({
            type: 'GET',
            async: true,
            url: '{{url("/")}}/sales/check-discount?qty='+qty+'&customer_id='+customer_id+'&product_id='+product_id+'&warehouse_id='+warehouse_id,
            success: function(data) {
                rowindex = rindex;
                pos = product_code.indexOf($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .product-code').val());
                // Ensure currency is not null, default to JMD
                if (!currency || currency === null || !currency['exchange_rate']) {
                    currency = {
                        id: 1,
                        code: 'JMD',
                        name: 'Jamaican Dollar',
                        exchange_rate: 1.0
                    };
                }
                var exchangeRate = currency['exchange_rate'] || 1.0;
                product_price[rowindex] = parseFloat(product_price[rowindex] * exchangeRate) + parseFloat(product_price[rowindex] * exchangeRate * customer_group_rate);

                var productDiscount = parseFloat($('#discount').text().replace('$', ''));

                if(flag == true)
                    $('#discount').text(productDiscount+data[2]);
                else if(flag == false)
                    $('#discount').text(productDiscount-data[2]*qty);
                else if(flag == 'input')
                    $('#discount').text(productDiscount-data[2]*previousqty+data[2]*qty);
                else
                    $('#discount').text(productDiscount-data[2]);

                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);
                if (flag !== false) {
                    checkQuantity(String(qty), true);
                }
                if (typeof doneCallback === 'function') {
                    doneCallback();
                }
            },
            error: function() {
                if (typeof doneCallback === 'function') {
                    doneCallback();
                }
            }
        });
    }

    function checkQuantity(sale_qty, flag) {
        var row_product_code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-code').val();
        pos = product_code.indexOf(row_product_code);
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.in-stock').text(product_qty[pos]);
        if(without_stock == 'no') {
            if(product_type[pos] == 'standard' || product_type[pos] == 'combo') {
                var operator = unit_operator[rowindex].split(',');
                var operation_value = unit_operation_value[rowindex].split(',');
                if(operator[0] == '*')
                    total_qty = sale_qty * operation_value[0];
                else if(operator[0] == '/')
                    total_qty = sale_qty / operation_value[0];
                if (total_qty > parseFloat(product_qty[pos])) {
                    alert('Quantity exceeds stock quantity!');
                    if (flag) {
                        sale_qty = sale_qty.substring(0, sale_qty.length - 1);
                        checkQuantity(sale_qty, true);
                    }
                    else {
                        edit();
                        return;
                    }
                }
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val(sale_qty);
            }
        }
        else
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val(sale_qty);
        if(!flag) {
            $('#editModal').modal('hide');
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val(sale_qty);
        }
        calculateRowProductData(sale_qty);
    }

    function unitConversion() {
        var row_unit_operator = unit_operator[rowindex].slice(0, unit_operator[rowindex].indexOf(","));
        var row_unit_operation_value = unit_operation_value[rowindex].slice(0, unit_operation_value[rowindex].indexOf(","));

        if (row_unit_operator == '*') {
            row_product_price = product_price[rowindex] * row_unit_operation_value;
        } else {
            row_product_price = product_price[rowindex] / row_unit_operation_value;
        }
    }

    function calculateRowProductData(quantity) {
        if(product_type[pos] == 'standard')
            unitConversion();
        else
            row_product_price = product_price[rowindex];
        if (tax_method[rowindex] == 1) {
            var net_unit_price = row_product_price - product_discount[rowindex];
            var tax = net_unit_price * quantity * (tax_rate[rowindex] / 100);
            var sub_total = (net_unit_price * quantity) + tax;

            if(parseFloat(quantity))
                var sub_total_unit = sub_total / quantity;
            else
                var sub_total_unit = sub_total;
        }
        else {
            var sub_total_unit = row_product_price - product_discount[rowindex];
            var net_unit_price = (100 / (100 + tax_rate[rowindex])) * sub_total_unit;
            var tax = (sub_total_unit - net_unit_price) * quantity;
            var sub_total = sub_total_unit * quantity;
        }

        var topping_price = ($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.topping-price').val() * quantity) || 0;

        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.discount-value').val((product_discount[rowindex] * quantity).toFixed({{$general_setting->decimal}}));
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax-rate').val(tax_rate[rowindex].toFixed({{$general_setting->decimal}}));
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.net_unit_price').val(net_unit_price.toFixed({{$general_setting->decimal}}));
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax-value').val(tax.toFixed({{$general_setting->decimal}}));
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-price').text('$' + formatPriceWithCommas(sub_total_unit, {{$general_setting->decimal}}));
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.sub-total').text('$' + formatPriceWithCommas(sub_total+topping_price, {{$general_setting->decimal}}));
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.subtotal-value').val((sub_total+topping_price).toFixed({{$general_setting->decimal}}));

        calculateTotal();
    }

    function calculateTotal() {
        //Sum of quantity
        var total_qty = 0;
        $("table.order-list tbody .qty").each(function(index) {
            if ($(this).val() == '') {
                total_qty += 0;
            } else {
                total_qty += parseFloat($(this).val());
            }
        });
        $('input[name="total_qty"]').val(total_qty);

        //Sum of discount
        var total_discount = 0;
        $("table.order-list tbody .discount-value").each(function() {
            total_discount += parseFloat($(this).val());
        });

        $('input[name="total_discount"]').val(total_discount.toFixed({{$general_setting->decimal}}));

        //Sum of tax
        var total_tax = 0;
        $(".tax-value").each(function() {
            total_tax += parseFloat($(this).val());
        });

        $('input[name="total_tax"]').val(total_tax.toFixed({{$general_setting->decimal}}));

        //Sum of subtotal
        var total = 0;
        $(".sub-total").each(function() {
            total += unformatPrice($(this).text());
        });
        $('input[name="total_price"]').val(total.toFixed({{$general_setting->decimal}}));

        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        var item = $('table.order-list tbody tr:last').index();
        var defaultTaxRatePOS = parseFloat('{{ $general_setting->default_tax_rate ?? 0 }}') || 0;
        var defaultDiscountTypePOS = '{{ $general_setting->default_discount_type ?? 'Flat' }}';
        var defaultDiscountValuePOS = parseFloat('{{ $general_setting->default_discount_value ?? 0 }}') || 0;
        if (item == -1) {
            // No items: don't force reset user-configured defaults; leave as-is
        }
        var total_qty = parseFloat($('input[name="total_qty"]').val());
        var subtotal = parseFloat($('input[name="total_price"]').val());
        var order_tax = parseFloat($('select[name="order_tax_rate_select"]').val());
        var order_discount_type = $('select[name="order_discount_type_select"]').val();
        var order_discount_value = parseFloat($('input[name="order_discount_value"]').val());

        // If discount not set and we have items, apply defaults from settings
        if (item > -1) {
            if (!order_discount_type) {
                $('select[name="order_discount_type_select"]').val(defaultDiscountTypePOS);
                order_discount_type = defaultDiscountTypePOS;
            }
            if (!order_discount_value || isNaN(order_discount_value)) {
                $('input[name="order_discount_value"]').val(defaultDiscountValuePOS);
                order_discount_value = defaultDiscountValuePOS;
            }
            // Ensure tax reflects default too if current is NaN
            if (isNaN(order_tax)) {
                $('#order-tax-rate-select').val(defaultTaxRatePOS);
                order_tax = defaultTaxRatePOS;
            }
        }

        if (!order_discount_value)
            order_discount_value = {{number_format(0, $general_setting->decimal, '.', '')}};

        // 1) Calculate tax on subtotal first
        var preDiscountTax = (subtotal) * (order_tax / 100);
        // 2) Calculate discount on (subtotal + tax)
        var discountBase = subtotal + preDiscountTax;
        var order_discount = 0;
        if(order_discount_type == 'Flat') {
            if(!currencyChange) {
                order_discount = parseFloat(order_discount_value || 0);
            } else {
                order_discount = parseFloat((order_discount_value || 0) * currency['exchange_rate']);
            }
        } else { // Percentage
            order_discount = parseFloat(discountBase * ((order_discount_value || 0) / 100));
        }
 
        $("#discount").text('$' + formatPriceWithCommas(order_discount, {{$general_setting->decimal}}));
        $('input[name="order_discount"]').val(order_discount);
        $('input[name="order_discount_type"]').val(order_discount_type);
        if(!currencyChange)
            var shipping_cost = parseFloat($('input[name="shipping_cost"]').val());
        else
            var shipping_cost = parseFloat($('input[name="shipping_cost"]').val() * currency['exchange_rate']);
        if (!shipping_cost)
            shipping_cost = {{number_format(0, $general_setting->decimal, '.', '')}};
 
        item = ++item + '(' + total_qty + ')';
        // Use tax computed on subtotal (preDiscountTax)
        order_tax = preDiscountTax;
        var grand_total = (subtotal + preDiscountTax + shipping_cost) - order_discount;
        $('input[name="grand_total"]').val(grand_total.toFixed({{$general_setting->decimal}}));

        if($("#coupon-code").val() != '')
            couponDiscount();
        if(!currencyChange)
            var coupon_discount = parseFloat($('input[name="coupon_discount"]').val());
        else
            var coupon_discount = parseFloat($('input[name="coupon_discount"]').val() * currency['exchange_rate']);
        if (!coupon_discount)
            coupon_discount = {{number_format(0, $general_setting->decimal, '.', '')}};
        grand_total -= coupon_discount;

        $('#item').text(item);
        $('input[name="item"]').val($('table.order-list tbody tr:last').index() + 1);
        $('#subtotal').text('$' + formatPriceWithCommas(subtotal, {{$general_setting->decimal}}));
        $('#tax').text('$' + formatPriceWithCommas(order_tax, {{$general_setting->decimal}}));
        $('input[name="order_tax"]').val(order_tax.toFixed({{$general_setting->decimal}}));
        $('input[name="shipping_cost"]').val(shipping_cost);
        $('#grand-total').text('$' + formatPriceWithCommas(grand_total, {{$general_setting->decimal}}));
        $('#grand-total-m').text('$' + formatPriceWithCommas(grand_total, {{$general_setting->decimal}}));
        $('input[name="grand_total"]').val(grand_total.toFixed({{$general_setting->decimal}}));
        currencyChange = false;
        
        // Update mobile cart display
        if (typeof updateMobileCartDisplay === 'function') {
            updateMobileCartDisplay();
        }
    }

    function parsePosMoneyAmount(value) {
        if (value === null || value === undefined) {
            return 0;
        }
        var cleaned = String(value).replace(/[^0-9.\-]+/g, '');
        if (cleaned === '' || cleaned === '-' || cleaned === '.') {
            return 0;
        }
        var num = parseFloat(cleaned);
        return isNaN(num) ? 0 : num;
    }

    function getPosGrandTotalAmount() {
        var hidden = $('input[name="grand_total"]').val();
        if (hidden !== undefined && hidden !== null && String(hidden).trim() !== '') {
            return parsePosMoneyAmount(hidden);
        }
        return parsePosMoneyAmount($('#grand-total').text() || $('#grand-total-m').text() || '0');
    }

    function setPosPaymentAmounts(amount) {
        var numeric = parsePosMoneyAmount(amount);
        var formatted = numeric.toFixed({{ $general_setting->decimal }});
        $('.paid_amount').val(formatted);
        $('.paying_amount, .cash_paying_amount').val(formatted);
    }



    function cancel(rownumber) {
        while(rownumber >= 0) {
            product_price.pop();
            wholesale_price.pop();
            product_discount.pop();
            tax_rate.pop();
            tax_name.pop();
            tax_method.pop();
            unit_name.pop();
            unit_operator.pop();
            unit_operation_value.pop();
            $('table.order-list tbody tr:last').remove();
            rownumber--;
        }
        $('input[name="shipping_cost"]').val('');
        $('input[name="order_discount_value"]').val('');
        $('select[name="order_tax_rate_select"]').val(0);
        calculateTotal();
    }

    function confirmCancel() {
        var audio = $("#mysoundclip2")[0];
        audio.play();
        
        // Get order details
        var referenceNo = $('#reference-no').val() || $('#reference-no-modern').val() || 'AUTO-' + Date.now();
        var customerId = $('#customer_id').val();
        var customerName = $('#customer_id option:selected').text().split(' [')[0] || 'Walk-in Customer';
        var grandTotal = $('#grand-total').text() || '$0.00';

        // Check if mobile view is active
        var isMobileView = document.body.classList.contains('mobile-pos-active');
        
        if (isMobileView) {
            // Use mobile drawer
            $('#mobile-cancel-order-id').text(referenceNo);
            $('#mobile-cancel-customer-name').text(customerName);
            $('#mobile-cancel-grand-total').text(grandTotal);
            openMobileCancelConfirmDrawer();
        } else {
            // Use desktop modal
            $('#cancel-transaction-order-id').text(referenceNo);
            $('#cancel-transaction-customer-name').text(customerName);
            $('#cancel-transaction-grand-total').text(grandTotal);
            $('#cancel-transaction-confirm-modal').modal('show');
        }
        
        return false;
    }

    // Confirm Cancel Transaction
    $(document).on('click', '#confirm-cancel-transaction', function() {
        // Hide modal and execute cancel
        $('#cancel-transaction-confirm-modal').modal('hide');
        cancel($('table.order-list tbody tr:last').index());
    });

    // ========== Payment Form Submission with Failsafes ==========
    // Track submission state to prevent double submissions
    var isPaymentFormSubmitting = false;
    var paymentFormFailsafeTimeout = null;
    var submitBtnOriginalText = 'Complete Order';
    
    // Function to reset submit button to normal state
    function resetSubmitButton() {
        isPaymentFormSubmitting = false;
        if (paymentFormFailsafeTimeout) {
            clearTimeout(paymentFormFailsafeTimeout);
            paymentFormFailsafeTimeout = null;
        }
        $("#submit-btn").prop('disabled', false).html(submitBtnOriginalText);
    }
    
    // Function to show submit button loading state
    function showSubmitButtonLoading() {
        submitBtnOriginalText = $("#submit-btn").html() || 'Complete Order';
        $("#submit-btn").prop('disabled', true).html('<span class="spinner-border spinner-border-sm text-light mr-2" role="status"></span> Processing...');
    }
    
    // Function to display error message to user
    function showPaymentError(message) {
        // Try to show error in a user-friendly way
        var errorHtml = '<div class="alert alert-danger alert-dismissible fade show" style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 99999; min-width: 300px; max-width: 500px;">' +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' +
            '<strong>Error!</strong> ' + message +
            '</div>';
        $('body').append(errorHtml);
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            $('.alert-danger').alert('close');
        }, 5000);
    }

    $(document).on('submit', '.payment-form', function(e) {
        // Prevent double submission
        if (isPaymentFormSubmitting) {
            console.log('Payment form already submitting, ignoring duplicate submission');
            e.preventDefault();
            return false;
        }
        
        // Validate form before submission
        var hasValidationError = false;
        
        $("table.order-list tbody .qty").each(function(index) {
            if ($(this).val() == '') {
                alert('One of products has no quantity!');
                hasValidationError = true;
            }
        });
        
        if (hasValidationError) {
            e.preventDefault();
            return false;
        }
        
        var rownumber = $('table.order-list tbody tr:last').index();
        if (rownumber < 0) {
            alert("Please insert product to order table!");
            e.preventDefault();
            return false;
        }
        else if(parseFloat($('input[name="total_qty"]').val()) <= 0) {
            alert('Product quantity is 0');
            e.preventDefault();
            return false;
        }
        else if( parsePosMoneyAmount($('input[name="paying_amount[]"]').first().val()) < parsePosMoneyAmount($('input[name="paid_amount[]"]').first().val()) ){
            alert('Paying amount cannot be bigger than recieved amount');
            e.preventDefault();
            return false;
        }

        var grandTotalNum = getPosGrandTotalAmount();
        $('.paid_amount').each(function() {
            var parsed = parsePosMoneyAmount($(this).val());
            $(this).val((parsed > 0 ? parsed : grandTotalNum).toFixed({{ $general_setting->decimal }}));
        });
        $('.paying_amount, .cash_paying_amount').each(function() {
            var parsed = parsePosMoneyAmount($(this).val());
            var paidVal = parsePosMoneyAmount($('.paid_amount').first().val()) || grandTotalNum;
            $(this).val((parsed > 0 ? parsed : paidVal).toFixed({{ $general_setting->decimal }}));
        });
        
        // Mark as submitting
        isPaymentFormSubmitting = true;
        
        // Show loading state
        if ($('input[name="sale_status"]').val() == 1) {
            showSubmitButtonLoading();
        }
        
        // Set a failsafe timeout to reset button after 35 seconds (in case everything fails)
        paymentFormFailsafeTimeout = setTimeout(function() {
            console.log('Payment form failsafe timeout triggered - resetting button');
            resetSubmitButton();
            showPaymentError('Request timed out. Please check your connection and try again.');
        }, 35000);
        
        $('input[name="paid_by_id"]').val($('select[name="paid_by_id_select"]').val());
        $('select[name="paid_by_id_select[]"]').each(function(index) {
            $('input[name="paid_by_id[]"]').eq(index).val($(this).val());
        });
        $('input[name="order_tax_rate"]').val($('select[name="order_tax_rate_select"]').val());

        e.preventDefault(); // Prevents the default form submission behavior

        $.ajax({
            url: $('.payment-form').attr('action'), // The form's action URL
            type: $('.payment-form').attr('method'), // The form's method (GET or POST)
            data: $('.payment-form').serialize(), // Serialize the form data
            timeout: 30000, // 30 second timeout
            success: function(response) {
                console.log('Payment form submission successful:', response);
                
                // Clear the failsafe timeout
                if (paymentFormFailsafeTimeout) {
                    clearTimeout(paymentFormFailsafeTimeout);
                    paymentFormFailsafeTimeout = null;
                }

                @if(in_array('restaurant',explode(',',$general_setting->modules)))
                if ($('input[name="sale_status"]').val() == 1 || $('input[name="sale_status"]').val() == 5) {
                @else
                if ($('input[name="sale_status"]').val() == 1) {
                @endif
                    // Store sale ID for printing (response may be a JSON object or a plain integer)
                    var saleId = (response && typeof response === 'object' && response.sale_id) ? response.sale_id : response;
                    window.lastSaleId = saleId;

                    // Get order details
                    var referenceNo = $('#reference-no').val() || $('#reference-no-modern').val() || 'AUTO-' + Date.now();
                    var paymentMethod = 'Cash';
                    var paidBySelect = $('select[name="paid_by_id_select[]"]').first().val();
                    if (paidBySelect == '1') paymentMethod = 'Cash';
                    else if (paidBySelect == '2') paymentMethod = 'Gift Card';
                    else if (paidBySelect == '3') paymentMethod = 'Credit Card';
                    else if (paidBySelect == '4') paymentMethod = 'Cheque';
                    else if (paidBySelect == '6') paymentMethod = 'Deposit';
                    else if (paidBySelect == '7') paymentMethod = 'Points';
                    
                    // Check if card/QR was used
                    if ($('.pos-payment-card-btn[data-payment="card"]').hasClass('active')) {
                        paymentMethod = 'Card/QR';
                    } else if ($('.pos-payment-card-btn[data-payment="credit"]').hasClass('active')) {
                        paymentMethod = 'Credit Sale';
                    } else if ($('.pos-payment-card-btn[data-payment="wallet"]').hasClass('active')) {
                        paymentMethod = 'Wallet';
                    }

                    var paymentTime = new Date().toLocaleString();
                    // Calculate change: paying_amount - paid_amount
                    // Get paying amount (amount given by customer)
                    var payingAmount = parseFloat($('input[name="paying_amount[]"]').first().val()) || 0;
                    // Get paid amount (actual amount to be paid - should equal grand total for cash)
                    var paidAmount = parseFloat($('input[name="paid_amount[]"]').first().val()) || 0;
                    // If paid_amount is not set or invalid, use grand total as fallback
                    if (!paidAmount || isNaN(paidAmount)) {
                        paidAmount = parseFloat($('#grand-total').text().replace(/[^0-9.-]+/g, '')) || 0;
                    }
                    // Change = amount given - amount to be paid
                    var changeAmount = payingAmount - paidAmount;

                    // Populate success modal
                    $('#success-order-id').text(referenceNo);
                    $('#success-payment-method').text(paymentMethod);
                    $('#success-payment-time').text(paymentTime);
                    
                    // Show change row only if there's change
                    if (changeAmount > 0) {
                        $('#success-change').text('$' + changeAmount.toFixed(2));
                        $('#success-change-row').show();
                    } else {
                        $('#success-change-row').hide();
                    }

                    // Hide payment modal and show success modal
                    resetSubmitButton();
                    $('#add-payment').modal('hide');
                    $('#card-qr-modal').modal('hide');
                    $('#qr-payment-modal').modal('hide');
                    
                    // Process digital items from cart after payment success
                    processDigitalItemsAfterPayment(saleId);
                    
                    // Show success modal
                    setTimeout(function() {
                        $('#order-success-modal').modal('show');
                    }, 300);


                    $.get('{{url("sales/recent-sale")}}', function(data) {
                        populateRecentSale(data);
                    });
                }
                else if ($('input[name="sale_status"]').val() == 3) {
                    $('#pos-layout').prepend('<div class="alert alert-success alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{__("db.Sale successfully added to draft")}}</div>');
                    $('input[name="sale_status"]').val(1);
                    resetSubmitButton();
                    cancel($('table.order-list tbody tr:last').index());
                    $.get('{{url("sales/recent-draft")}}', function(data) {
                        populateRecentDraft(data);
                    });
                }
                else {
                    // Unknown status - still reset button
                    resetSubmitButton();
                }

            },
            error: function(xhr, status, error) {
                console.log('Payment form submission failed:', status, error);
                console.log('XHR response:', xhr.responseText);
                
                // Always reset button state on error
                resetSubmitButton();
                
                // Handle different error types
                var errorMessage = 'An error occurred while processing your payment. Please try again.';
                
                if (status === 'timeout') {
                    errorMessage = 'The request timed out. Please check your connection and try again.';
                } else if (xhr.status === 422) {
                    // Validation error from server
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (response.errors) {
                            var errors = [];
                            for (var field in response.errors) {
                                if (response.errors.hasOwnProperty(field)) {
                                    errors.push(response.errors[field].join(', '));
                                }
                            }
                            errorMessage = errors.join('<br>');
                        } else if (response.message) {
                            errorMessage = response.message;
                        }
                    } catch (e) {
                        errorMessage = 'Validation failed. Please check your inputs and try again.';
                    }
                } else if (xhr.status === 419) {
                    errorMessage = 'Session expired. Please refresh the page and try again.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error occurred. Please contact support if this persists.';
                } else if (xhr.status === 0) {
                    errorMessage = 'Network error. Please check your internet connection.';
                }
                
                showPaymentError(errorMessage);
            },
            complete: function() {
                // This fires after success or error - extra safety net
                // Only reset if still marked as submitting after a short delay
                // (in case success handler hasn't finished yet)
                setTimeout(function() {
                    if (isPaymentFormSubmitting) {
                        console.log('Complete callback - still submitting, resetting as safety');
                        resetSubmitButton();
                    }
                }, 1000);
            }
        });
    });

    // Function to adjust calculator/keypad and all modal elements based on viewport (desktop only)
    function adjustPaymentModalHeight() {
        if (window.innerWidth >= 768 && $('#add-payment').hasClass('show')) {
            var viewportHeight = window.innerHeight;
            var $modal = $('#add-payment');
            var $modalDialog = $modal.find('.modal-dialog');
            var $header = $modal.find('.modal-header');
            var $footer = $modal.find('.modal-footer');
            var $title = $modal.find('.modal-title');
            var $totalSection = $modal.find('.modal-body > div:first-child');
            var $totalLabel = $totalSection.find('span:first-child');
            var $totalAmount = $modal.find('.total_payable');
            var $bodySection = $modal.find('.modal-body > div:nth-child(2)');
            var $cashLabel = $modal.find('.cash-received-container label');
            var $cashInput = $modal.find('.cash-received-container input');
            var $keypad = $modal.find('.payment-keypad');
            var $keypadButtons = $keypad.find('.payment-key-btn');
            var $notesLabel = $modal.find('.row.mt-3 label');
            var $notesTextarea = $modal.find('.row.mt-3 textarea');
            var $submitBtn = $modal.find('.payment-submit-btn');
            
            // Apply size reductions based on viewport height
            if (viewportHeight <= 600) {
                // Extreme reduction for 600px and below
                $modalDialog.css({'max-width': '340px'});
                $header.css({'padding': '8px 12px'});
                $title.css({'font-size': '13px'});
                $totalSection.css({'padding': '8px 12px 6px'});
                $totalLabel.css({'font-size': '11px'});
                $totalAmount.css({'font-size': '15px'});
                $bodySection.css({'padding': '8px 12px', 'gap': '6px'});
                $cashLabel.css({'font-size': '10px', 'margin-bottom': '3px'});
                $cashInput.css({'height': '38px', 'font-size': '14px', 'padding': '6px 12px'});
                $keypad.css({'gap': '5px', 'margin-top': '6px'});
                $keypadButtons.css({'height': '36px', 'font-size': '16px', 'padding': '8px', 'flex': '0 0 calc(33.333% - 4px)'});
                $notesLabel.css({'font-size': '10px'});
                $notesTextarea.css({'min-height': '35px', 'padding': '4px 6px', 'font-size': '10px'});
                $footer.css({'padding': '8px 12px'});
                $submitBtn.css({'height': '32px', 'font-size': '12px', 'padding': '5px 12px'});
            } else if (viewportHeight <= 700) {
                // Maximum reduction for 700px and below
                $modalDialog.css({'max-width': '380px'});
                $header.css({'padding': '10px 14px'});
                $title.css({'font-size': '14px'});
                $totalSection.css({'padding': '10px 14px 8px'});
                $totalLabel.css({'font-size': '12px'});
                $totalAmount.css({'font-size': '16px'});
                $bodySection.css({'padding': '10px 14px', 'gap': '8px'});
                $cashLabel.css({'font-size': '11px', 'margin-bottom': '4px'});
                $cashInput.css({'height': '44px', 'font-size': '16px', 'padding': '8px 14px'});
                $keypad.css({'gap': '6px', 'margin-top': '8px'});
                $keypadButtons.css({'height': '44px', 'font-size': '18px', 'padding': '10px', 'flex': '0 0 calc(33.333% - 5px)'});
                $notesLabel.css({'font-size': '11px'});
                $notesTextarea.css({'min-height': '40px', 'padding': '5px 8px', 'font-size': '11px'});
                $footer.css({'padding': '10px 14px'});
                $submitBtn.css({'height': '36px', 'font-size': '13px', 'padding': '6px 14px'});
            } else if (viewportHeight <= 800) {
                // More aggressive reduction for 800px and below
                $modalDialog.css({'max-width': '420px'});
                $header.css({'padding': '12px 16px'});
                $title.css({'font-size': '15px'});
                $totalSection.css({'padding': '12px 16px 10px'});
                $totalLabel.css({'font-size': '13px'});
                $totalAmount.css({'font-size': '17px'});
                $bodySection.css({'padding': '12px 16px', 'gap': '10px'});
                $cashLabel.css({'font-size': '12px', 'margin-bottom': '5px'});
                $cashInput.css({'height': '50px', 'font-size': '18px', 'padding': '10px 16px'});
                $keypad.css({'gap': '8px', 'margin-top': '10px'});
                $keypadButtons.css({'height': '52px', 'font-size': '20px', 'padding': '14px', 'flex': '0 0 calc(33.333% - 6px)'});
                $notesLabel.css({'font-size': '12px'});
                $notesTextarea.css({'min-height': '45px', 'padding': '6px 10px', 'font-size': '12px'});
                $footer.css({'padding': '12px 16px'});
                $submitBtn.css({'height': '40px', 'font-size': '14px', 'padding': '8px 16px'});
            } else if (viewportHeight <= 900) {
                // Moderate reduction for 900px and below
                $modalDialog.css({'max-width': '460px'});
                $header.css({'padding': '16px 20px'});
                $title.css({'font-size': '16px'});
                $totalSection.css({'padding': '16px 20px 12px'});
                $totalLabel.css({'font-size': '14px'});
                $totalAmount.css({'font-size': '18px'});
                $bodySection.css({'padding': '16px 20px', 'gap': '12px'});
                $cashLabel.css({'font-size': '13px', 'margin-bottom': '6px'});
                $cashInput.css({'height': '56px', 'font-size': '20px', 'padding': '12px 20px'});
                $keypad.css({'gap': '10px', 'margin-top': '12px'});
                $keypadButtons.css({'height': '60px', 'font-size': '22px', 'padding': '18px', 'flex': '0 0 calc(33.333% - 7px)'});
                $notesLabel.css({'font-size': '13px'});
                $notesTextarea.css({'min-height': '50px', 'padding': '8px 12px', 'font-size': '13px'});
                $footer.css({'padding': '16px 20px'});
                $submitBtn.css({'height': '44px', 'font-size': '15px', 'padding': '10px 20px'});
            } else {
                // Reset to default for larger screens
                $modalDialog.css({'max-width': '520px'});
                $header.css({'padding': '24px'});
                $title.css({'font-size': '18px'});
                $totalSection.css({'padding': '24px 24px 16px'});
                $totalLabel.css({'font-size': '16px'});
                $totalAmount.css({'font-size': '20px'});
                $bodySection.css({'padding': '24px', 'gap': '20px'});
                $cashLabel.css({'font-size': '14px', 'margin-bottom': '8px'});
                $cashInput.css({'height': '68px', 'font-size': '24px', 'padding': '16px 24px'});
                $keypad.css({'gap': '12px', 'margin-top': '12px'});
                $keypadButtons.css({'height': '68px', 'font-size': '24px', 'padding': '20px', 'flex': '0 0 calc(33.333% - 8px)'});
                $notesLabel.css({'font-size': '14px'});
                $notesTextarea.css({'min-height': '60px', 'padding': '12px 16px', 'font-size': '14px'});
                $footer.css({'padding': '24px'});
                $submitBtn.css({'height': '48px', 'font-size': '16px', 'padding': '12px 24px'});
            }
            
            // Calculate and set keypad max-height
            var modalHeader = $header.outerHeight(true) || 0;
            var modalFooter = $footer.outerHeight(true) || 0;
            var totalSection = $totalSection.outerHeight(true) || 0;
            var cashInputSection = $cashInput.closest('.cash-received-container').outerHeight(true) || 0;
            var notesSection = $modal.find('.row.mt-3').outerHeight(true) || 0;
            var padding = parseInt($bodySection.css('padding-top')) + parseInt($bodySection.css('padding-bottom')) || 24;
            
            var availableHeight = viewportHeight - modalHeader - modalFooter - totalSection - cashInputSection - notesSection - padding - 80;
            
            if ($keypad.length && availableHeight > 0) {
                $keypad.css('max-height', Math.max(150, availableHeight) + 'px');
            }
        }
    }
    
    // Adjust calculator/keypad height based on viewport when modal is shown (desktop only)
    $('#add-payment').on('shown.bs.modal', function() {
        adjustPaymentModalHeight();
    });
    
    // Adjust on window resize (only when modal is open)
    $(window).on('resize', function() {
        adjustPaymentModalHeight();
    });
    
    // Reset button state when payment modal is closed (in case user closes it manually)
    $('#add-payment').on('hidden.bs.modal', function() {
        // Only reset if not successfully completed (check if success modal is showing)
        if (!$('#order-success-modal').hasClass('show') && isPaymentFormSubmitting) {
            console.log('Payment modal closed while processing - resetting button');
            resetSubmitButton();
        }
    });

    @if(in_array('restaurant',explode(',',$general_setting->modules)))
    $('#service_id').change(function() {
        if($(this).val() == 1) {
            $('#table_id').prop('disabled', false);
            $('#table_id').selectpicker('refresh');


            $('#waiter_id').prop('disabled', false);
            $('#waiter_id').selectpicker('refresh');

            $('#table_id').prop('required', true);
            $('#waiter_id').prop('required', true);
        }
        else {
            $('#table_id').prop('disabled', true);
            $('#table_id').selectpicker('refresh');

            $('#waiter_id').prop('disabled', true);
            $('#waiter_id').selectpicker('refresh');

            $('#table_id').prop('required', false);
            $('#waiter_id').prop('required', false);
        }
    });

    @endif

    // Helper to format numbers with commas and decimals
    function formatPriceWithCommas(value, decimals) {
        if (isNaN(value) || value === null || value === undefined) return '0';
        return parseFloat(value).toLocaleString('en-US', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        });
    }
    // Helper to remove commas and $ from price string and return float
    function unformatPrice(str) {
        if (!str) return 0;
        return parseFloat(str.replace(/[$,]/g, '')) || 0;
    }

    // Unified Card/QR flow
    $('#card-qr-btn').on('click', function() {
        var audio = $("#mysoundclip2")[0];
        audio.play();
        setPosPaymentAmounts(getPosGrandTotalAmount());
        $('.qc').data('initial', 1);
        $('#card-qr-modal').modal('show');
    });
    
    // Update grand total when modal opens
    $('#card-qr-modal').on('show.bs.modal', function() {
        var grandTotal = $("#grand-total").text();
        $('#card-qr-grand-total').text(grandTotal);
    });
    
    $(document).on('click', '#choose-card', function() {
        $('#card-qr-modal').modal('hide');
        setOfflineTerminalPaymentMode(false);
        // Trigger existing card flow
        $('#credit-card-btn').trigger('click');
    });
    $(document).on('click', '#choose-qr', function() {
        $('#card-qr-modal').modal('hide');
        // Show QR payment modal (will trigger QR flow internally)
        $('#qr-payment-btn').trigger('click');
    });
    
    // Back button handler - go back to payment method selection
    $(document).on('click', '#qr-back-to-methods', function() {
        $('#qr-payment-modal').modal('hide');
        clearQrTimers();
        $('#qr-payment-img').attr('src', '');
        $('#qr-display-section').hide();
        $('#qr-confirm-section').hide();
        // Show the card-qr-modal again
        setTimeout(function() {
            $('#card-qr-modal').modal('show');
        }, 300);
    });
    
    // Update grand total when QR modal opens
    $('#qr-payment-modal').on('show.bs.modal', function() {
        var grandTotal = $("#grand-total").text();
        $('#qr-payment-grand-total').text(grandTotal);
    });
    
    // Offline Terminal - triggers credit card flow (offline card payment)
    $(document).on('click', '#choose-offline-terminal', function() {
        $('#card-qr-modal').modal('hide');
        setOfflineTerminalPaymentMode(true);
        // Trigger credit card flow for offline terminal
        $('#credit-card-btn').trigger('click');
    });

    // Clear offline-terminal mode whenever payment modal closes.
    $('#add-payment').on('hidden.bs.modal', function() {
        setOfflineTerminalPaymentMode(false);
    });

    // Fix for card-qr-modal backdrop issue - clean up on modal show/hide
    $('#card-qr-modal').on('show.bs.modal', function() {
        // Remove any existing backdrops before showing new modal
        $('.modal-backdrop').remove();
    });
    
    $('#card-qr-modal').on('hidden.bs.modal', function() {
        // Remove any lingering backdrops
        $('.modal-backdrop').remove();
        // Reset body state if no other modals are open
        if ($('.modal.show').length === 0) {
            $('body').removeClass('modal-open');
            $('body').css('padding-right', '');
        }
    });
    
    // Also fix for qr-payment-modal
    $('#qr-payment-modal').on('show.bs.modal', function() {
        // Remove any existing backdrops before showing new modal
        $('.modal-backdrop').remove();
    });
    
    $('#qr-payment-modal').on('hidden.bs.modal', function() {
        // Remove any lingering backdrops
        $('.modal-backdrop').remove();
        // Reset body state if no other modals are open
        if ($('.modal.show').length === 0) {
            $('body').removeClass('modal-open');
            $('body').css('padding-right', '');
        }
    });

</script>

<script>
// Floating, draggable POS calculator
$(function(){
    var expr = '0';
    var lastWasEquals = false;

    function updateDisplay(){ $('#calc-display').val(expr); }
    function isOperator(ch){ return ['+','-','x','÷','*','/'].indexOf(ch) !== -1; }
    function appendNumber(num){ expr = (lastWasEquals || expr === '0') ? (''+num) : (expr + num); lastWasEquals=false; }
    function appendDot(){ var parts = expr.split(/([+\-x÷*/])/); var last = parts[parts.length-1]||''; if(last.indexOf('.')===-1){ expr += '.'; } }
    function appendOperator(op){ lastWasEquals=false; if(!expr) return; var lastChar = expr.slice(-1); expr = isOperator(lastChar) ? expr.slice(0,-1)+op : expr+op; }
    function toPercent(){ var parts = expr.split(/([+\-x÷*/])/); var last = parts.pop(); var op = parts.pop()||''; var head = parts.join(''); var n = parseFloat(last||'0'); expr = head + op + (n/100); }
    function evaluate(){ if(!expr) return; var sanitized = expr.replace(/x/g,'*').replace(/÷/g,'/'); if(!/^[-+*/.0-9\s]+$/.test(sanitized)) return; try{ var result = Function('"use strict";return ('+sanitized+')')(); if(typeof result==='number'&&isFinite(result)){ expr=(Math.round(result*1e12)/1e12).toString(); lastWasEquals=true; } }catch(e){} }

    // Toggle open/close
    $(document).on('click', '#pos-calculator-btn', function(e){ e.preventDefault(); $('#pos-calculator-float').toggle(); updateDisplay(); });
    $(document).on('click', '#pos-calculator-float .close-calc', function(){ $('#pos-calculator-float').hide(); });

    // Handle PPN Custom Tab Switching
    $(document).on('click', '.ppn-custom-tab', function() {
        // Toggle active state
        $('.ppn-custom-tab').removeClass('active');
        $(this).addClass('active');
        
        // Get target tab pane
        var target = $(this).data('target');
        
        // Hide all tab panes and their loading states
        $('.ppn-section .tab-pane').removeClass('show active');
        $('.ppn-section .tab-pane .ppn-loading').addClass('d-none');
        
        // Show target tab pane
        $(target).addClass('show active');
        
        // Show loading state if content is not loaded yet
        var $targetPane = $(target);
        var $content = $targetPane.find('.ppn-giftcards-content, .ppn-topups-content, .ppn-sims-content');
        if ($content.hasClass('d-none') || $content.is(':empty')) {
            $targetPane.find('.ppn-loading').removeClass('d-none');
        }
    });

    // Dragging logic
    (function(){
        var $box = $('#pos-calculator-float');
        var $handle = $box.find('.pos-calculator-header');
        var dragging = false, startX=0, startY=0, startLeft=0, startTop=0;
        $handle.on('mousedown', function(ev){
            dragging = true;
            startX = ev.clientX; startY = ev.clientY;
            var rect = $box[0].getBoundingClientRect();
            startLeft = rect.left; startTop = rect.top;
            $box.css({left: startLeft+'px', top: startTop+'px', right: 'auto'});
            $(document).on('mousemove.calcdrag', onMove).on('mouseup.calcdrag', onUp);
            ev.preventDefault();
        });
        function onMove(ev){ if(!dragging) return; var dx = ev.clientX - startX; var dy = ev.clientY - startY; $box.css({left: (startLeft+dx)+'px', top: (startTop+dy)+'px'}); }
        function onUp(){ dragging = false; $(document).off('mousemove.calcdrag mouseup.calcdrag'); }
    })();

    // Calculator buttons
    $(document).on('click','.calc-btn',function(){
        var v = $(this).data('value');
        switch(v){
            case 'AC': expr='0'; lastWasEquals=false; break;
            case 'CE': expr = expr.length>1 ? expr.slice(0,-1) : '0'; break;
            case '%': toPercent(); break;
            case '+': case '-': case 'x': case '÷': appendOperator(v); break;
            case '.': appendDot(); break;
            case '=': evaluate(); break;
            default: appendNumber(String(v));
        }
        updateDisplay();
    });
});
</script>

<script>
// Modern UI Integration - Connect new UI elements to existing functionality
$(document).ready(function() {
    
    // ========== Filter Buttons ==========
    // Connect new filter buttons to legacy functionality
    $('#featured-filter').on('click', function(e) {
        e.preventDefault();
        $('.pos-tab-btn').removeClass('active');
        $(this).addClass('active');
        
        // Leaving PPN view (Digital)
        document.body.classList.remove('ppn-active');

        // Cancel any pending PPN requests and hide PPN section
        cancelPpnRequests();
        $('.ppn-section').addClass('d-none');
        $('.ppn-loading').removeClass('d-none');
        $('.ppn-giftcards-content').addClass('d-none');
        $('.ppn-topups-content').addClass('d-none');
        $('.ppn-sims-content').addClass('d-none');
        
        // Hide breadcrumb when viewing featured products
        $('#breadcrumb-container').hide();
        
        // Show product grid container and hide PPN section
        $('#product-grid-container').show();
        $('.table-container').removeClass('d-none');
        
        $('#featured-filter-legacy').trigger('click');
    });
    
    // Function to load and display categories in card format
    function loadCategories() {
        // Show loading spinner
        $('#pos-loading-spinner').show();

        // Use setTimeout to allow spinner to render before processing
        setTimeout(function() {
            var categories = @json($lims_category_list);
            
            console.log('loadCategories called', {
                total_categories: categories.length,
                categories: categories.map(function(c) { return {id: c.id, name: c.name, product_count: c.product_count}; })
            });
            
            var categoryHtml = '<div class="product-grid" style="display: flex; flex-wrap: wrap; gap: 12px; width: 100%;">';

            $.each(categories, function(index, category) {
                var categoryImage = category.image ? '{{url("images/category")}}/' + category.image : '{{url("/images/tillmate_placeholder_v2.svg")}}';
                // Use same class structure as product cards for identical dimensions and layout
                // Ensure category.id is an integer for consistent data handling
                var categoryId = parseInt(category.id, 10);
                categoryHtml += '<div class="product-img category-card sound-btn" data-category="' + categoryId + '" title="' + category.name + '">';
                categoryHtml += '<img src="' + categoryImage + '" />';
                categoryHtml += '<div class="product-content">';
                categoryHtml += '<div class="product-category"></div>';
                categoryHtml += '<p>' + category.name + '</p>';
                categoryHtml += '<span>' + (category.product_count || 0) + ' items</span>';
                categoryHtml += '</div></div>';
            });

            categoryHtml += '</div>';
            $('.table-container').html(categoryHtml);

            // Hide loading spinner
            $('#pos-loading-spinner').hide();
        }, 50);
    }
    
    // Handle category card click to load products
    $(document).on('click', '.category-card', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Leaving PPN view (Digital)
        document.body.classList.remove('ppn-active');

        // Cancel any pending PPN requests and hide PPN section
        cancelPpnRequests();
        $('.ppn-section').addClass('d-none');
        $('.ppn-loading').removeClass('d-none');
        $('.ppn-giftcards-content').addClass('d-none');
        $('.ppn-topups-content').addClass('d-none');
        $('.ppn-sims-content').addClass('d-none');
        $('#product-grid-container').show();
        $('.table-container').removeClass('d-none');
        
        // Get fresh warehouse_id from DOM
        var current_warehouse_id = $('#warehouse_id').val();
        var category_id = $(this).data('category');
        var category_name = $(this).find('p').text().trim(); // Get category name from the card
        
        console.log('category-card clicked', {
            category_id: category_id, 
            category_name: category_name,
            warehouse_id: current_warehouse_id,
            element_data: $(this).data()
        });
        
        // Clear the table container to remove category cards
        $(".table-container").html('');
        
        // Show breadcrumb and set category name
        $('#breadcrumb-container').show();
        $('#breadcrumb-category-text').text(category_name);
        
        // Show loading spinner
        $('#pos-loading-spinner').show();
        
        // Fetch and display products for this category
        $.get('{{ url("sales/getproducts") }}/' + current_warehouse_id + '/category/'+ category_id, function(response) {
            console.log('category products response', {
                category_id: category_id,
                product_count: response.data && response.data.name ? response.data.name.length : 0
            });
            populateProduct(response);
        }).fail(function(xhr, status, error) {
            console.error('category products fetch failed', {category_id: category_id, error: error});
            // Hide spinner on error
            $('#pos-loading-spinner').hide();
        });
    });
    
    // Handle breadcrumb category badge click to go back to categories
    $(document).on('click', '.breadcrumb-category-badge', function(e) {
        e.preventDefault();
        e.stopPropagation();
        // Trigger category filter click to show categories
        $('#category-filter').trigger('click');
    });
    
    // Handle breadcrumb "CATEGORIES" text click to go back to categories
    $(document).on('click', '.breadcrumb-text', function(e) {
        e.preventDefault();
        e.stopPropagation();
        // Trigger category filter click to show categories
        $('#category-filter').trigger('click');
    });
    
    $('#category-filter').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('category-filter button clicked');
        
        $('.pos-tab-btn').removeClass('active');
        $(this).addClass('active');
        
        // Leaving PPN view (Digital)
        document.body.classList.remove('ppn-active');

        // Cancel any pending PPN requests and hide PPN section
        cancelPpnRequests();
        $('.ppn-section').addClass('d-none');
        $('.ppn-loading').removeClass('d-none');
        $('.ppn-giftcards-content').addClass('d-none');
        $('.ppn-topups-content').addClass('d-none');
        $('.ppn-sims-content').addClass('d-none');
        
        // Hide the filter window modal
        $('.filter-window').hide();
        
        // Hide breadcrumb when viewing categories
        $('#breadcrumb-container').hide();
        
        // Show product grid container and hide PPN section
        $('#product-grid-container').show();
        $('.table-container').removeClass('d-none');
        
        // Load categories in card format directly in the grid
        loadCategories();
    });
    
    $('#ppn-filter').on('click', function(e) {
        e.preventDefault();
        $('.pos-tab-btn').removeClass('active');
        $(this).addClass('active');

        // Entering PPN view (Digital)
        document.body.classList.add('ppn-active');
        
        // Hide breadcrumb when viewing PPN
        $('#breadcrumb-container').hide();
        
        // Hide product grid container and table container, show PPN section
        $('#product-grid-container').hide();
        $('.table-container').addClass('d-none');
        $('.ppn-section').removeClass('d-none');
        
        // Reset loading states before loading
        $('.ppn-loading').removeClass('d-none');
        $('.ppn-giftcards-content').addClass('d-none');
        $('.ppn-topups-content').addClass('d-none');
        $('.ppn-sims-content').addClass('d-none');
        
        // Load PPN content
        loadPpnContent();
        
        $('#ppn-filter-legacy').trigger('click');
    });
    
    // Also sync legacy buttons back to modern UI
    $('#featured-filter-legacy').on('click', function() {
        $('.pos-tab-btn').removeClass('active');
        $('#featured-filter').addClass('active');
    });
    
    $('#category-filter-legacy').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('.pos-tab-btn').removeClass('active');
        $('#category-filter').addClass('active');
        
        // Hide the filter window modal
        $('.filter-window').hide();
        
        // Hide breadcrumb when viewing categories
        $('#breadcrumb-container').hide();
        
        // Load categories in card format directly in the grid
        loadCategories();
    });
    
    $('#ppn-filter-legacy').on('click', function() {
        $('.pos-tab-btn').removeClass('active');
        $('#ppn-filter').addClass('active');
    });
    
    // ========== Scan Barcode Button ==========
    $('#scan-barcode-btn').on('click', function() {
        // Trigger existing barcode scanner
        if (typeof barcode === 'function') {
            barcode();
        } else {
            // Fallback to existing barcode button
            $('button[onclick="barcode()"]').trigger('click');
        }
    });
    
    // ========== Product Search ==========
    var searchTimeout;
    
    function getCurrentWarehouseId() {
        // Try hidden input first, then select element
        var hiddenWarehouse = $('#warehouse_id[type="hidden"]').val();
        var selectWarehouse = $('select[name="warehouse_id"]').val() || $('#warehouse_id.selectpicker').val();
        return hiddenWarehouse || selectWarehouse || null;
    }
    
    $('#product-search').on('input', function() {
        var searchTerm = $(this).val().trim();
        var $results = $('#product-search-results');
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        if (searchTerm.length < 2) {
            $results.removeClass('show').empty();
            return;
        }
        
        // Debounce search
        searchTimeout = setTimeout(function() {
            var currentWarehouseId = getCurrentWarehouseId();
            $.ajax({
                url: '{{ url("sales/search-products") }}',
                method: 'GET',
                data: {
                    term: searchTerm,
                    warehouse_id: currentWarehouseId
                },
                success: function(products) {
                    $results.empty();

                    if (products.length === 0) {
                        $results.html('<div class="product-search-item no-products">No products found matching "' + searchTerm + '"</div>');
                        $results.addClass('show');
                    } else if (products.length === 1) {
                        // Auto-add single product to cart
                        var product = products[0];
                        if (typeof productSearch === 'function') {
                            productSearch(product.value);
                        } else {
                            // Fallback: try to trigger the lims_productcodeSearch if it exists
                            var $limsSearch = $('#lims_productcodeSearch');
                            if ($limsSearch.length) {
                                $limsSearch.val(product.code).trigger('keyup');
                            }
                        }
                        $('#product-search').val('');
                        $results.removeClass('show').empty();
                        // Don't show dropdown for single result - already added to cart
                    } else {
                        products.forEach(function(product) {
                            var imageUrl = product.image ? '{{ url("/images/product") }}/' + product.image : '{{ url("/images/product/zummxd2hpmkgts2w87y.jpg") }}';
                            var item = $('<div class="product-search-item" data-value="' + product.value + '">' +
                                '<img src="' + imageUrl + '" alt="' + product.name + '" onerror="this.src=\'{{ url("/images/product/zummxd2hpmkgts2w87y.jpg") }}\'">' +
                                '<div class="product-search-item-info">' +
                                '<div class="product-search-item-name">' + product.name + '</div>' +
                                '<div class="product-search-item-code">Code: ' + product.code + '</div>' +
                                '</div>' +
                                '</div>');

                            item.on('click', function() {
                                var productValue = $(this).data('value');
                                // Use the existing productSearch function
                                if (typeof productSearch === 'function') {
                                    productSearch(productValue);
                                } else {
                                    // Fallback: try to trigger the lims_productcodeSearch if it exists
                                    var $limsSearch = $('#lims_productcodeSearch');
                                    if ($limsSearch.length) {
                                        $limsSearch.val(product.code).trigger('keyup');
                                    }
                                }
                                $('#product-search').val('');
                                $results.removeClass('show').empty();
                            });

                            $results.append(item);
                        });
                        $results.addClass('show');
                    }
                },
                error: function() {
                    $results.empty();
                    $results.html('<div class="product-search-item error-message">Error searching products. Please try again.</div>');
                    $results.addClass('show');
                }
            });
        }, 300);
    });
    
    // Close search results when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.pos-search-input').length) {
            $('#product-search-results').removeClass('show');
        }
    });
    
    // Handle Enter key to select first result
    $('#product-search').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            var $firstItem = $('#product-search-results .product-search-item').first();
            if ($firstItem.length && !$firstItem.hasClass('no-products')) {
                $firstItem.click();
            }
        }
    });
    
    // ========== Sync Totals ==========
    function updateModernTotals() {
        // Get values from existing totals
        var subtotalText = $('#subtotal').text() || '$0.00';
        var discountText = $('#discount').text() || '$0.00';
        var taxText = $('#tax').text() || '$0.00';
        var grandTotalText = $('#grand-total').text() || $('#grand-total-m').text() || '$0.00';

        // Extract numeric values
        var subtotal = parseFloat(subtotalText.replace(/[$,]/g, '')) || 0;
        var discount = parseFloat(discountText.replace(/[$,]/g, '')) || 0;
        var tax = parseFloat(taxText.replace(/[$,]/g, '')) || 0;
        var grandTotal = parseFloat(grandTotalText.replace(/[$,]/g, '')) || 0;

        // Fallback: If subtotal is 0 but there are items in cart, calculate from cart items
        var cartItemCount = $('#tbody-id tr').length;
        if (subtotal === 0 && cartItemCount > 0) {
            // Calculate subtotal directly from cart item subtotals
            var calculatedSubtotal = 0;
            $("table.order-list tbody .sub-total").each(function() {
                var itemSubtotal = parseFloat($(this).text().replace(/[$,]/g, '')) || 0;
                calculatedSubtotal += itemSubtotal;
            });

            // Also try from subtotal-value hidden inputs
            if (calculatedSubtotal === 0) {
                $("table.order-list tbody .subtotal-value").each(function() {
                    var itemSubtotal = parseFloat($(this).val()) || 0;
                    calculatedSubtotal += itemSubtotal;
                });
            }

            if (calculatedSubtotal > 0) {
                subtotal = calculatedSubtotal;
                grandTotal = calculatedSubtotal - discount + tax;

                // Update the hidden totals so they're in sync
                $('#subtotal').text('$' + subtotal.toFixed({{ $general_setting->decimal ?? 2 }}));
                $('input[name="total_price"]').val(subtotal.toFixed({{ $general_setting->decimal ?? 2 }}));
                $('#grand-total').text('$' + grandTotal.toFixed({{ $general_setting->decimal ?? 2 }}));
                $('#grand-total-m').text('$' + grandTotal.toFixed({{ $general_setting->decimal ?? 2 }}));
                $('input[name="grand_total"]').val(grandTotal.toFixed({{ $general_setting->decimal ?? 2 }}));
            }
        }
        
        // Format function (use existing if available, otherwise create simple one)
        var formatPrice = typeof formatPriceWithCommas === 'function' ? formatPriceWithCommas : function(val, dec) {
            return parseFloat(val).toFixed(dec || 2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        };
        
        var decimal = {{ $general_setting->decimal ?? 2 }};
        
        // Update modern UI totals
        $('#pos-total-value').text('$' + formatPrice(subtotal, decimal));
        $('#pos-discount-value').text('-$' + formatPrice(discount, decimal));
        $('#pos-tax-value').text('$' + formatPrice(tax, decimal));
        $('#pos-grand-total-display').text('$' + formatPrice(grandTotal, decimal));
    }
    
    // Watch for changes in totals and update modern UI
    var totalsObserver = new MutationObserver(function(mutations) {
        updateModernTotals();
    });
    
    // Observe the totals elements
    var subtotalEl = document.getElementById('subtotal');
    var discountEl = document.getElementById('discount');
    var taxEl = document.getElementById('tax');
    var grandTotalEl = document.getElementById('grand-total');
    
    if (subtotalEl) {
        totalsObserver.observe(subtotalEl, { childList: true, characterData: true, subtree: true });
    }
    if (discountEl) {
        totalsObserver.observe(discountEl, { childList: true, characterData: true, subtree: true });
    }
    if (taxEl) {
        totalsObserver.observe(taxEl, { childList: true, characterData: true, subtree: true });
    }
    if (grandTotalEl) {
        totalsObserver.observe(grandTotalEl, { childList: true, characterData: true, subtree: true });
    }
    
    // Initial update
    setTimeout(updateModernTotals, 500);
    // Also update on interval to catch any missed updates
    setInterval(updateModernTotals, 2000);
    
    // ========== Payment Method Selection ==========
    // Use event delegation to ensure clicks work even if elements are added dynamically
    $(document).on('click', '.pos-payment-card-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var paymentMethod = $(this).data('payment');
        var $btn = $(this);
        
        // Play sound effect (like original)
        var audio = $("#mysoundclip2")[0];
        if (audio) audio.play();
        
        // Update UI - highlight selected payment method
        $('.pos-payment-card-btn').removeClass('active cash').addClass('inactive');
        $btn.removeClass('inactive').addClass('active cash');
        
        // Set payment amounts (like original .payment-btn handler)
        setPosPaymentAmounts(getPosGrandTotalAmount());
        if ($('.qc').length) {
            $('.qc').data('initial', 1);
        }
        
        // Trigger appropriate payment flow
        if (paymentMethod === 'cash') {
            // Cash: call appendRemoveElement and open payment modal
            if (typeof appendRemoveElement === 'function') {
                appendRemoveElement('cash');
            }
            $('#add-payment').modal('show');
        } else if (paymentMethod === 'card') {
            // Card/QR: open selection modal
            $('#card-qr-modal').modal('show');
        } else if (paymentMethod === 'credit') {
            // Credit Sale: call appendRemoveElement with credit-card and open payment modal
            if (typeof appendRemoveElement === 'function') {
                appendRemoveElement('credit-card');
            }
            $('#add-payment').modal('show');
        } else if (paymentMethod === 'wallet') {
            // Wallet/Deposit: call appendRemoveElement with deposit
            // The appendRemoveElement function handles deposit validation internally
            if (typeof appendRemoveElement === 'function') {
                appendRemoveElement('deposit');
            }
            // Note: appendRemoveElement('deposit') opens the modal after validation
        }
    });
    
    // ========== Process Payment Button ==========
    $('#process-payment-btn-modern').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Play sound effect
        var audio = $("#mysoundclip2")[0];
        if (audio) audio.play();
        
        // Set payment amounts
        setPosPaymentAmounts(getPosGrandTotalAmount());
        if ($('.qc').length) {
            $('.qc').data('initial', 1);
        }
        
        // Trigger payment based on selected payment method
        var selectedPayment = $('.pos-payment-card-btn.active').data('payment');
        
        if (selectedPayment === 'cash') {
            // Cash payment
            if (typeof appendRemoveElement === 'function') {
                appendRemoveElement('cash');
            }
            $('#add-payment').modal('show');
        } else if (selectedPayment === 'card') {
            // Card/QR selection
            $('#card-qr-modal').modal('show');
        } else if (selectedPayment === 'credit') {
            // Credit sale
            if (typeof appendRemoveElement === 'function') {
                appendRemoveElement('credit-card');
            }
            $('#add-payment').modal('show');
        } else if (selectedPayment === 'wallet') {
            // Wallet/Deposit
            if (typeof appendRemoveElement === 'function') {
                appendRemoveElement('deposit');
            }
        } else {
            // Default to cash
            if (typeof appendRemoveElement === 'function') {
                appendRemoveElement('cash');
            }
            $('#add-payment').modal('show');
        }
    });
    
    // ========== Action Buttons ==========
    // Hold Button
    $('#draft-btn-modern').on('click', function() {
        $('#draft-btn').trigger('click');
    });
    
    // Cancel Button
    $('#cancel-btn-modern').on('click', function() {
        confirmCancel();
    });
    
    // Function to close recent transaction modal
    window.closeRecentTransactionModal = function() {
        var $modal = $('#recentTransaction');
        // Remove show class
        $modal.removeClass('show');
        // Force hide the entire modal container
        $modal.css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden',
            'z-index': '-1'
        });
        // Only target backdrop and dialog within this specific modal
        $modal.find('.modal-backdrop-recent').css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden'
        });
        $modal.find('.modal-dialog-recent').css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden'
        });
        // Always clean up Bootstrap backdrop and body state when closing this modal
        // Remove Bootstrap's auto-generated backdrop (but keep our custom one hidden)
        $('.modal-backdrop').not('.modal-backdrop-recent').remove();
        // Check if any other modals are open
        var otherModalsOpen = $('.modal.show').length > 0 || 
                             $('#register-details-modal.show').length > 0 || 
                             $('#today-sale-modal.show').length > 0 ||
                             $('#today-profit-modal.show').length > 0;
        // Only restore body overflow if no other modals are open
        if (!otherModalsOpen) {
            $('body').removeClass('modal-open').css('overflow', '');
        }
    };
    
    // Function to open recent transaction modal
    window.openRecentTransactionModal = function() {
        var $modal = $('#recentTransaction');
        // Show the modal container
        $modal.css({
            'display': 'block',
            'pointer-events': 'auto',
            'visibility': 'visible',
            'z-index': '1050'
        });
        $modal.addClass('show');
        // Only target backdrop and dialog within this specific modal
        $modal.find('.modal-backdrop-recent').css({
            'display': 'block',
            'pointer-events': 'auto',
            'visibility': 'visible'
        });
        $modal.find('.modal-dialog-recent').css({
            'display': 'flex',
            'pointer-events': 'auto',
            'visibility': 'visible'
        });
        $('body').addClass('modal-open').css('overflow', 'hidden');
    };
    
    // Recent Transactions
    $('#recent-transactions-btn').on('click', function() {
        openRecentTransactionModal();
    });
    
    // Close button handler for Recent Transactions modal
    $(document).on('click', '.recent-modal-close', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeRecentTransactionModal();
    });
    
    // Click outside modal to close (on backdrop)
    $(document).on('click', '.modal-backdrop-recent', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeRecentTransactionModal();
    });
    
    // Click on dialog wrapper (but not content) to close
    $(document).on('click', '.modal-dialog-recent', function(e) {
        // Only close if clicking directly on the dialog wrapper, not on the content
        if (e.target === this) {
            e.preventDefault();
            e.stopPropagation();
            closeRecentTransactionModal();
        }
    });
    
    // Prevent closing when clicking inside modal content
    $(document).on('click', '.modal-content-recent', function(e) {
        e.stopPropagation();
    });
    
    // Tab switching for Recent Transactions modal
    $(document).on('click', '.recent-tab-btn', function() {
        var tabId = $(this).data('tab');
        
        // Update tab buttons
        $('.recent-tab-btn').removeClass('active').css({
            'color': 'var(--Greyscale-400, #6A7282)',
            'border-bottom': '2px solid transparent'
        });
        $(this).addClass('active').css({
            'color': 'var(--Greyscale-900, #030712)',
            'border-bottom': '2px solid var(--Greyscale-900, #030712)'
        });
        
        // Update tab panes
        $('.tab-pane-recent').removeClass('show active').css('display', 'none');
        $('#' + tabId).addClass('show active').css('display', 'flex');
    });
    
    // Print Last Receipt
    $('#print-last-receipt-btn').on('click', function(e) {
        e.preventDefault();
        window.location.href = '{{route("sales.printLastReciept")}}';
    });

    // Print Receipt from Success Modal
    $(document).on('click', '#print-receipt-btn', function() {
        if (!window.lastSaleId) {
            return;
        }

        var link = "{{url('sales/gen_invoice/')}}" + '/' + window.lastSaleId;
        $('#order-success-modal').modal('hide');

        printPosReceipt(link, function() {
            $('#order-success-modal').modal('show');
        });
    });

    // New Order from Success Modal
    $(document).on('click', '#new-order-btn', function() {
        // Clear the cart
        cancel($('table.order-list tbody tr:last').index());
        
        // Reset form
        $('input[name="sale_id"]').val('');
        $('input[name="draft"]').val('');
        history.replaceState('', '', '{{url("/pos")}}');
        
        // Hide success modal
        $('#order-success-modal').modal('hide');
        
        // Clear stored sale ID
        window.lastSaleId = null;
        
        // Reset payment method selection - activate first available payment option
        $('.pos-payment-card-btn').removeClass('active cash').addClass('inactive');
        var $firstPayment = $('.pos-payment-card-btn').first();
        if ($firstPayment.length) {
            $firstPayment.removeClass('inactive').addClass('active');
            if ($firstPayment.data('payment') === 'cash') {
                $firstPayment.addClass('cash');
            }
        }
    });
    
    // Actually send the receipt to a confirmed email address
    function sendReceiptEmail(email) {
        if (!window.lastSaleId || !email) return;

        var $sendBtn = $('#email-receipt-send-btn');
        var $feedback = $('#email-receipt-feedback');

        $sendBtn.prop('disabled', true).text('Sending...');
        $feedback.hide();

        $.ajax({
            type: 'POST',
            url: '{{route("sale.sendmail")}}',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                sale_id: window.lastSaleId,
                email: email
            },
            success: function(response) {
                $('#email-receipt-input-row').hide();
                $feedback.css({ 'background': '#ECFDF3', 'color': '#027A48' })
                    .text(response.success_message || 'Receipt sent successfully.').show();
            },
            error: function(xhr) {
                var msg = 'Failed to send email.';
                if (xhr.responseJSON && xhr.responseJSON.error_message) {
                    msg = xhr.responseJSON.error_message;
                }
                $feedback.css({ 'background': '#FEF3F2', 'color': '#B42318' }).text(msg).show();
            },
            complete: function() {
                $sendBtn.prop('disabled', false).text('Send');
            }
        });
    }

    // Email Receipt button: show blank input immediately, no auto-send
    $(document).on('click', '#email-receipt-btn', function() {
        if (!window.lastSaleId) return;

        var $inputRow = $('#email-receipt-input-row');
        var $input = $('#email-receipt-manual-input');

        if ($inputRow.is(':visible')) {
            $input.focus();
            return;
        }

        $input.val('');
        $inputRow.css('display', 'flex');
        $input.focus();
    });

    // Send button inside email input row
    $(document).on('click', '#email-receipt-send-btn', function() {
        var email = $('#email-receipt-manual-input').val().trim();
        if (!email) {
            $('#email-receipt-manual-input').focus();
            return;
        }
        sendReceiptEmail(email);
    });

    // Allow pressing Enter in the email input
    $(document).on('keydown', '#email-receipt-manual-input', function(e) {
        if (e.key === 'Enter') {
            $('#email-receipt-send-btn').trigger('click');
        }
    });

    // Reset email receipt state when success modal is hidden
    $(document).on('hidden.bs.modal', '#order-success-modal', function() {
        $('#email-receipt-feedback').hide();
        $('#email-receipt-input-row').hide();
        $('#email-receipt-manual-input').val('');
        $('#email-receipt-btn-text').text('Email Receipt');
        $('#email-receipt-btn').prop('disabled', false);
        $('#email-receipt-send-btn').prop('disabled', false).text('Send');
    });

    // Cash Register Details
    $('#register-details-btn-modern').on('click', function() {
        $('#register-details-btn').trigger('click');
    });
    
    // Today's Sale & Profit
    $('#today-sale-profit-btn-modern').on('click', function() {
        if ($('#today-sale-btn').length) {
            $('#today-sale-btn').trigger('click');
        } else if ($('#today-profit-btn').length) {
            $('#today-profit-btn').trigger('click');
        }
    });
    
    // ========== Customer Name Autocomplete ==========
    // Aggressively prevent Safari autocomplete
    var preventAutocomplete = function() {
        var $input = $('#customer-name-input');
        // Set multiple autocomplete attributes
        $input.attr('autocomplete', 'off');
        $input.attr('autocomplete', 'new-password');
        $input.attr('autocomplete', 'chrome-off');
        $input.attr('data-1p-ignore', 'true');
        $input.attr('data-lpignore', 'true');
        $input.attr('data-form-type', 'other');
        $input.attr('readonly', false);
        
        // Remove readonly after a brief moment to prevent autocomplete
        $input.on('focus', function() {
            $(this).attr('readonly', true);
            var self = this;
            setTimeout(function() {
                $(self).attr('readonly', false);
            }, 50);
        });
    };
    
    // Apply immediately and on various events
    preventAutocomplete();
    $('#customer-name-input').on('focus mouseenter click mousedown touchstart', preventAutocomplete);
    
    // Prevent autocomplete on any interaction
    $('#customer-name-input').on('input focus blur keydown keyup', function() {
        $(this).attr('autocomplete', 'off');
        $(this).attr('autocomplete', 'new-password');
    });
    
    // Additional Safari-specific prevention
    if (navigator.userAgent.indexOf('Safari') !== -1 && navigator.userAgent.indexOf('Chrome') === -1) {
        $('#customer-name-input').on('focus', function() {
            var $input = $(this);
            $input.attr('readonly', true);
            setTimeout(function() {
                $input.attr('readonly', false);
            }, 100);
        });
    }
    
    // Build customer array for autocomplete
    var customerArray = [];
    var customerDataMap = {};
    $('#customer_id option').each(function() {
        var customerId = $(this).val();
        var customerText = $(this).text();
        var customerName = customerText.split('(')[0].trim();
        if (customerId && customerName) {
            customerArray.push(customerName);
            customerDataMap[customerName] = {
                id: customerId,
                fullText: customerText
            };
        }
    });
    
    // Initialize autocomplete for customer name input (using jQuery UI if available)
    if ($.ui && $.ui.autocomplete) {
        $('#customer-name-input').autocomplete({
            source: function(request, response) {
                var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
                var matches = $.grep(customerArray, function(item) {
                    return matcher.test(item);
                });
                response(matches);
            },
            minLength: 1,
            delay: 100,
            appendTo: 'body',
            position: {
                my: "left top",
                at: "left bottom",
                of: $('#customer-name-input'),
                collision: "flip"
            },
            select: function(event, ui) {
                var customerName = ui.item.value;
                var customerData = customerDataMap[customerName];
                if (customerData) {
                    $('#customer_id').val(customerData.id).trigger('change');
                    if ($('#customer_id').hasClass('selectpicker')) {
                        $('#customer_id').selectpicker('refresh');
                    }
                    $(this).val(customerName);
                }
                return false;
            },
            focus: function(event, ui) {
                $(this).val(ui.item.value);
                return false;
            }
        });
        
        // Prevent browser autocomplete from interfering
        $('#customer-name-input').attr('autocomplete', 'off');
        $('#customer-name-input').attr('data-lpignore', 'true');
        $('#customer-name-input').attr('data-form-type', 'other');
    } else {
        // Fallback: Simple autocomplete using datalist
        // Note: datalist will use browser's native autocomplete, but we'll style it
        var customerDatalist = $('<datalist id="customer-autocomplete-list"></datalist>');
        customerArray.forEach(function(customerName) {
            customerDatalist.append('<option value="' + customerName + '">');
        });
        $('#customer-name-input').after(customerDatalist);
        $('#customer-name-input').attr('list', 'customer-autocomplete-list');
        $('#customer-name-input').attr('autocomplete', 'off');
        $('#customer-name-input').attr('data-lpignore', 'true');
        $('#customer-name-input').attr('data-form-type', 'other');
        
        // Handle selection from datalist
        $('#customer-name-input').on('change', function() {
            var inputValue = $(this).val();
            if (inputValue && customerDataMap[inputValue]) {
                var customerData = customerDataMap[inputValue];
                $('#customer_id').val(customerData.id).trigger('change');
                if ($('#customer_id').hasClass('selectpicker')) {
                    $('#customer_id').selectpicker('refresh');
                }
            }
        });
    }
    
    // Sync from customer dropdown to input (when changed via dropdown)
    $('#customer_id').on('change', function() {
        var selectedText = $(this).find('option:selected').text();
        var customerName = selectedText.split('(')[0].trim();
        $('#customer-name-input').val(customerName);
    });
    
    // Keep customer name input empty by default
    $('#customer-name-input').val('');
    
    // ========== Reference Number Sync ==========
    $('#reference-no-modern').on('change blur', function() {
        $('#reference-no').val($(this).val());
    });
    
    $('#reference-no').on('change', function() {
        $('#reference-no-modern').val($(this).val());
    });
    
    // ========== Expandable Tabs Toggle ==========
    window.toggleExpandable = function(id) {
        var $item = $('.ppn-expandable-item[data-id="' + id + '"]');
        $item.toggleClass('expanded');
    };
    
    // ========== Location Dropdown ==========
    $('.location-item').on('click', function(e) {
        e.preventDefault();
        var warehouseId = $(this).data('warehouse-id');
        var warehouseName = $(this).data('warehouse-name');
        
        $('#selected-location').text(warehouseName);
        $('#warehouse_id').val(warehouseId).trigger('change');
        $('#warehouse_id').selectpicker('refresh');
    });
    
    // ========== Currency Dropdown ==========
    $('.currency-item').on('click', function(e) {
        e.preventDefault();
        var currencyId = $(this).data('currency-id');
        var currencyCode = $(this).data('currency-code');
        var currencyRate = $(this).data('currency-rate');
        
        $('#selected-currency').text(currencyCode);
        $('#currency').val(currencyId).trigger('change');
        $('#currency').selectpicker('refresh');
    });
    
    
    // ========== Add Coupon Button ==========
    $('#add-coupon-btn').on('click', function() {
        openCouponModal();
    });
    
    // Coupon Modal Functions
    window.openCouponModal = function() {
        var $modal = $('#coupon-modal');
        // Show the modal container and reset all inline styles
        $modal.css({
            'display': 'block',
            'pointer-events': 'auto',
            'visibility': 'visible',
            'z-index': '1050'
        });
        $modal.addClass('show');
        // Only target backdrop and dialog within this specific modal
        $modal.find('.modal-backdrop-custom').css({
            'display': 'block',
            'pointer-events': 'auto',
            'visibility': 'visible'
        });
        $modal.find('.modal-dialog-custom').css({
            'display': 'flex',
            'pointer-events': 'auto',
            'visibility': 'visible'
        });
        $('body').addClass('modal-open').css('overflow', 'hidden');
    };
    
    window.closeCouponModal = function() {
        var $modal = $('#coupon-modal');
        // Remove show class
        $modal.removeClass('show');
        // Force hide the entire modal container
        $modal.css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden',
            'z-index': '-1'
        });
        // Only target backdrop and dialog within this specific modal
        $modal.find('.modal-backdrop-custom').css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden'
        });
        $modal.find('.modal-dialog-custom').css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden'
        });
        // Remove Bootstrap's auto-generated backdrop
        $('.modal-backdrop').not('.modal-backdrop-custom').not('.modal-backdrop-recent').remove();
        // Check if any other modals are open
        var otherModalsOpen = $('.modal.show').length > 0 || 
                             $('#recentTransaction.show').length > 0 || 
                             $('#register-details-modal.show').length > 0 ||
                             $('#today-sale-modal.show').length > 0;
        // Only restore body overflow if no other modals are open
        if (!otherModalsOpen) {
            $('body').removeClass('modal-open').css('overflow', '');
        }
    };
    
    // Close button handler for Coupon modal
    $(document).on('click', '#coupon-modal .modal-close-custom', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeCouponModal();
    });
    
    // Cancel button handler for Coupon modal
    $(document).on('click', '#coupon-modal .btn-cancel-custom', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeCouponModal();
    });
    
    // Click outside modal to close (on backdrop)
    $(document).on('click', '#coupon-modal .modal-backdrop-custom', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeCouponModal();
    });
    
    // Click on dialog wrapper (but not content) to close
    $(document).on('click', '#coupon-modal .modal-dialog-custom', function(e) {
        if (e.target === this) {
            e.preventDefault();
            e.stopPropagation();
            closeCouponModal();
        }
    });
    
    // Prevent closing when clicking inside modal content
    $(document).on('click', '#coupon-modal .modal-content-custom', function(e) {
        e.stopPropagation();
    });
    
    // Intercept Bootstrap modal events for Coupon modal
    $('#coupon-modal').on('show.bs.modal', function (e) {
        e.preventDefault();
        e.stopPropagation();
        openCouponModal();
    });
    
    $('#coupon-modal').on('hide.bs.modal', function (e) {
        e.preventDefault();
        e.stopPropagation();
        closeCouponModal();
    });
    
    // Register Details Modal Functions
    window.openRegisterDetailsModal = function() {
        var $modal = $('#register-details-modal');
        // Show the modal container
        $modal.css({
            'display': 'block',
            'pointer-events': 'auto',
            'visibility': 'visible',
            'z-index': '1050'
        });
        $modal.addClass('show');
        // Only target backdrop and dialog within this specific modal
        $modal.find('.modal-backdrop-custom').css({
            'display': 'block',
            'pointer-events': 'auto',
            'visibility': 'visible'
        });
        $modal.find('.modal-dialog-custom').css({
            'display': 'flex',
            'pointer-events': 'auto',
            'visibility': 'visible'
        });
        $('body').addClass('modal-open').css('overflow', 'hidden');
    };
    
    window.closeRegisterDetailsModal = function() {
        var $modal = $('#register-details-modal');
        // Remove show class
        $modal.removeClass('show');
        // Force hide the entire modal container
        $modal.css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden',
            'z-index': '-1'
        });
        // Only target backdrop and dialog within this specific modal
        $modal.find('.modal-backdrop-custom').css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden'
        });
        $modal.find('.modal-dialog-custom').css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden'
        });
        // Always clean up Bootstrap backdrop and body state when closing this modal
        // Remove Bootstrap's auto-generated backdrop (but keep our custom one hidden)
        $('.modal-backdrop').not('.modal-backdrop-custom').not('.modal-backdrop-recent').remove();
        // Check if any other modals are open
        var otherModalsOpen = $('.modal.show').length > 0 || 
                             $('#recentTransaction.show').length > 0 || 
                             $('#today-sale-modal.show').length > 0 ||
                             $('#today-profit-modal.show').length > 0;
        // Only restore body overflow if no other modals are open
        if (!otherModalsOpen) {
            $('body').removeClass('modal-open').css('overflow', '');
        }
    };
    
    // Close button handler for Register Details modal
    $(document).on('click', '#register-details-modal .modal-close-custom', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeRegisterDetailsModal();
    });
    
    // Cancel button handler for Register Details modal
    $(document).on('click', '#register-details-modal .btn-cancel-custom', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeRegisterDetailsModal();
    });
    
    // Click outside modal to close (on backdrop)
    $(document).on('click', '#register-details-modal .modal-backdrop-custom', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeRegisterDetailsModal();
    });
    
    // Click on dialog wrapper (but not content) to close
    $(document).on('click', '#register-details-modal .modal-dialog-custom', function(e) {
        if (e.target === this) {
            e.preventDefault();
            e.stopPropagation();
            closeRegisterDetailsModal();
        }
    });
    
    // Prevent closing when clicking inside modal content
    $(document).on('click', '#register-details-modal .modal-content-custom', function(e) {
        e.stopPropagation();
    });
    
    // Intercept Bootstrap modal events for Register Details modal
    $('#register-details-modal').on('show.bs.modal', function (e) {
        e.preventDefault();
        e.stopPropagation();
        openRegisterDetailsModal();
    });
    
    $('#register-details-modal').on('hide.bs.modal', function (e) {
        e.preventDefault();
        e.stopPropagation();
        closeRegisterDetailsModal();
    });
    
    // Today Sale Modal Functions
    window.openTodaySaleModal = function() {
        var $modal = $('#today-sale-modal');
        // Show the modal container
        $modal.css({
            'display': 'block',
            'pointer-events': 'auto',
            'visibility': 'visible',
            'z-index': '1050'
        });
        $modal.addClass('show');
        // Only target backdrop and dialog within this specific modal
        $modal.find('.modal-backdrop-custom').css({
            'display': 'block',
            'pointer-events': 'auto',
            'visibility': 'visible'
        });
        $modal.find('.modal-dialog-custom').css({
            'display': 'flex',
            'pointer-events': 'auto',
            'visibility': 'visible'
        });
        $('body').addClass('modal-open').css('overflow', 'hidden');
    };
    
    window.closeTodaySaleModal = function() {
        var $modal = $('#today-sale-modal');
        // Remove show class
        $modal.removeClass('show');
        // Force hide the entire modal container
        $modal.css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden',
            'z-index': '-1'
        });
        // Only target backdrop and dialog within this specific modal
        $modal.find('.modal-backdrop-custom').css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden'
        });
        $modal.find('.modal-dialog-custom').css({
            'display': 'none',
            'pointer-events': 'none',
            'visibility': 'hidden'
        });
        // Always clean up Bootstrap backdrop and body state when closing this modal
        // Remove Bootstrap's auto-generated backdrop (but keep our custom one hidden)
        $('.modal-backdrop').not('.modal-backdrop-custom').not('.modal-backdrop-recent').remove();
        // Check if any other modals are open
        var otherModalsOpen = $('.modal.show').length > 0 || 
                             $('#recentTransaction.show').length > 0 || 
                             $('#register-details-modal.show').length > 0 ||
                             $('#today-profit-modal.show').length > 0;
        // Only restore body overflow if no other modals are open
        if (!otherModalsOpen) {
            $('body').removeClass('modal-open').css('overflow', '');
        }
    };
    
    // Close button handler for Today Sale modal
    $(document).on('click', '#today-sale-modal .modal-close-custom', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeTodaySaleModal();
    });
    
    // Click outside modal to close (on backdrop)
    $(document).on('click', '#today-sale-modal .modal-backdrop-custom', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeTodaySaleModal();
    });
    
    // Click on dialog wrapper (but not content) to close
    $(document).on('click', '#today-sale-modal .modal-dialog-custom', function(e) {
        // Only close if clicking directly on the dialog wrapper, not on the content
        if (e.target === this) {
            e.preventDefault();
            e.stopPropagation();
            closeTodaySaleModal();
        }
    });
    
    // Prevent closing when clicking inside modal content
    $(document).on('click', '#today-sale-modal .modal-content-custom', function(e) {
        e.stopPropagation();
    });
    
    // Intercept Bootstrap modal events for Today Sale modal
    $('#today-sale-modal').on('show.bs.modal', function (e) {
        e.preventDefault();
        e.stopPropagation();
        openTodaySaleModal();
    });
    
    $('#today-sale-modal').on('hide.bs.modal', function (e) {
        e.preventDefault();
        e.stopPropagation();
        closeTodaySaleModal();
    });
    
    // Tab switching for Sale/Profit modal
    $(document).on('click', '.sale-profit-tab', function() {
        var tabId = $(this).data('tab');
        
        // Update tab buttons
        $('.sale-profit-tab').removeClass('active').css({
            'color': 'var(--Greyscale-400, #6A7282)',
            'border-bottom': '2px solid transparent'
        });
        $(this).addClass('active').css({
            'color': 'var(--Greyscale-900, #030712)',
            'border-bottom': '2px solid var(--Greyscale-900, #030712)'
        });
        
        // Update tab content
        $('.sale-profit-tab-content').removeClass('active').css('display', 'none');
        $('#' + tabId + '-content').addClass('active').css('display', 'flex');
    });
    
    
    
    
    
    // ========== Update Cart Display ==========
    function updateModernCartDisplay() {
        var $cartItems = $('#tbody-id tr');
        var $modernCart = $('#pos-cart-items');
        var $emptyCart = $('#pos-cart-empty');
        var $cartSummary = $('.pos-cart-summary');
        
        // Clear existing modern cart items (except the hidden legacy table)
        $modernCart.find('.pos-cart-item-modern').remove();
        
        if ($cartItems.length === 0) {
            // Show empty cart message
            $emptyCart.addClass('show');
            // Hide cart summary
            $cartSummary.hide();
            return;
        }
        
        // Hide empty cart message
        $emptyCart.removeClass('show');
        // Show cart summary
        $cartSummary.show();
        
        $cartItems.each(function(index) {
            var $row = $(this);
            // Get the actual DOM index of the row within tbody
            var rowIndex = $row.index();
            var productName = $row.find('.product-title strong').first().text().trim() || $row.find('.product-title').text().trim() || $row.find('td:first').text().trim();
            var price = $row.find('td.product-price').text().trim() || $row.find('td').eq(1).text().trim();
            var qty = $row.find('.qty').val() || '1';
            var subtotal = $row.find('.sub-total').text().trim() || $row.find('td').last().text().trim();
            
            // Try to get stock from in-stock span
            var stock = $row.find('.in-stock').text().trim() || '';
            
            // Escape HTML to prevent XSS
            var escapeHtml = function(text) {
                var map = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };
                return text.replace(/[&<>"']/g, function(m) { return map[m]; });
            };

            // Check if this item has a markup
            var itemMarkup = (window.item_markups && window.item_markups[rowIndex]) || 0;
            var markupClass = itemMarkup > 0 ? 'pos-cart-item-markup add-markup-btn has-markup' : 'pos-cart-item-markup add-markup-btn';
            var markupText = itemMarkup > 0 ? 'Markup: $' + itemMarkup.toFixed(2) : 'Add Markup';
            var lineNote = ($row.find('.product-line-note').val() || '').trim();
            var noteLabel = lineNote ? 'Edit Note' : 'Add Note';
            var noteBlock = lineNote
                ? '<div class="pos-cart-item-note-display">' + escapeHtml(lineNote) + '</div>'
                : '';

            var cartItemHtml = '<div class="pos-cart-item pos-cart-item-modern">' +
                '<div class="pos-cart-item-info">' +
                    '<div class="pos-cart-item-name">' + escapeHtml(productName) + '</div>' +
                    (stock ? '<div class="pos-cart-item-stock">Stock: ' + escapeHtml(stock) + '</div>' : '') +
                    noteBlock +
                    '<div class="pos-cart-item-note" data-row="' + rowIndex + '">' +
                        '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">' +
                            '<path d="M3.33337 8H12.6667" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>' +
                            '<path d="M8.00012 3.3335V12.6668" stroke="#2D71F8" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>' +
                        '</svg>' +
                        '<span>' + noteLabel + '</span>' +
                    '</div>' +
                '</div>' +
                '<div style="display: flex; align-items: center; flex: 0 0 auto;">' +
                    '<div class="pos-cart-item-price-wrapper">' +
                        '<div class="pos-cart-item-price">' + escapeHtml(price) + '</div>' +
                        '<div class="' + markupClass + '" data-row="' + rowIndex + '">' + markupText + '</div>' +
                    '</div>' +
                    '<div class="pos-cart-item-qty">' +
                        '<div class="pos-qty-controls">' +
                            '<div class="pos-qty-btn minus-btn" data-row="' + rowIndex + '">' +
                                '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="1" viewBox="0 0 12 1" fill="none">' +
                                    '<path d="M12 0.5C12 0.632609 11.9473 0.759786 11.8536 0.853554C11.7598 0.947323 11.6326 1 11.5 1H0.5C0.367392 1 0.240215 0.947323 0.146447 0.853554C0.0526785 0.759786 0 0.632609 0 0.5C0 0.367392 0.0526785 0.240215 0.146447 0.146447C0.240215 0.0526786 0.367392 0 0.5 0H11.5C11.6326 0 11.7598 0.0526786 11.8536 0.146447C11.9473 0.240215 12 0.367392 12 0.5Z" fill="#030712"/>' +
                                '</svg>' +
                            '</div>' +
                            '<div class="pos-qty-value">' + escapeHtml(qty) + '</div>' +
                            '<div class="pos-qty-btn plus-btn" data-row="' + rowIndex + '">' +
                                '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">' +
                                    '<path d="M3.33325 8H12.6666" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>' +
                                    '<path d="M8 3.3335V12.6668" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>' +
                                '</svg>' +
                            '</div>' +
                        '</div>' +
                        '<div class="pos-cart-item-remove remove-btn" data-row="' + rowIndex + '">Remove</div>' +
                    '</div>' +
                    '<div class="pos-cart-item-subtotal">' + escapeHtml(subtotal) + '</div>' +
                '</div>' +
            '</div>';
            
            $modernCart.append(cartItemHtml);
        });
    }
    
    // Watch for cart changes (debounced to avoid re-rendering during clicks)
    var cartUpdateTimer;
    function scheduleCartDisplayUpdate() {
        clearTimeout(cartUpdateTimer);
        cartUpdateTimer = setTimeout(function() {
            if (typeof updateModernCartDisplay === 'function') updateModernCartDisplay();
        }, 80);
    }
    function cancelPendingCartDisplayUpdate() {
        clearTimeout(cartUpdateTimer);
    }
    var cartObserver = new MutationObserver(function(mutations) {
        scheduleCartDisplayUpdate();
    });
    
    var tbodyEl = document.getElementById('tbody-id');
    if (tbodyEl) {
        cartObserver.observe(tbodyEl, { childList: true, subtree: true, attributes: true });
    }
    
    $(document).on('DOMNodeInserted DOMNodeRemoved', '#tbody-id', function() {
        scheduleCartDisplayUpdate();
    });
    
    // Initial cart update
    setTimeout(updateModernCartDisplay, 1000);
    // Periodic update to catch any missed changes
    setInterval(updateModernCartDisplay, 3000);
    
    // ========== Action Buttons Toggle ==========
    function checkActionButtonsVisibility() {
        var windowHeight = window.innerHeight;
        var $toggleBtn = $('#pos-action-toggle-btn');
        var $actionButtons = $('.pos-action-buttons');
        
        if (windowHeight < 750) {
            // On small screens, toggle button should be visible
            // Action buttons hidden by default via CSS
            $toggleBtn.css('display', 'flex');
        } else {
            // On larger screens, hide toggle button and show action buttons
            $toggleBtn.css('display', 'none');
            $actionButtons.css('display', 'flex').addClass('show');
        }
    }
    
    // Toggle action buttons visibility
    $(document).on('click', '#pos-action-toggle-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $actionButtons = $('.pos-action-buttons');
        var $toggleBtn = $(this);
        
        if ($actionButtons.hasClass('show')) {
            $actionButtons.removeClass('show').slideUp(200);
            $toggleBtn.removeClass('expanded');
        } else {
            $actionButtons.addClass('show').slideDown(200);
            $toggleBtn.addClass('expanded');
        }
    });
    
    // Check on window resize with debounce
    var resizeTimer;
    $(window).on('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            checkActionButtonsVisibility();
        }, 100);
    });
    
    // Initial check
    $(document).ready(function() {
        checkActionButtonsVisibility();
    });
    
    // Helper function to find row by cart item
    function findRowByCartItem($cartItem) {
        // Method 1: Match by position/index (cart items and table rows should be in same order)
        // Get all cart items from the container
        var $cartContainer = $('#pos-cart-items');
        var $allCartItems = $cartContainer.find('.pos-cart-item-modern, .pos-cart-item');
        var itemIndex = $allCartItems.index($cartItem);
        
        if (itemIndex >= 0) {
            var $rows = $('#tbody-id tr');
            if (itemIndex < $rows.length) {
                var $row = $rows.eq(itemIndex);
                if ($row.length > 0) {
                    return $row;
                }
            }
        }
        
        // Method 2: Match by product name (fallback)
        var productName = $cartItem.find('.pos-cart-item-name').text().trim();
        if (productName) {
            var $rows = $('#tbody-id tr');
            var $matchedRow = null;
            
            $rows.each(function() {
                var $row = $(this);
                var rowProductName = $row.find('.product-title strong').first().text().trim() || 
                                    $row.find('.product-title').text().trim() || 
                                    $row.find('td:first').text().trim();
                // Use includes for partial match in case of whitespace differences
                if (rowProductName && (rowProductName === productName || rowProductName.includes(productName) || productName.includes(rowProductName))) {
                    $matchedRow = $row;
                    return false; // break
                }
            });
            
            if ($matchedRow) {
                return $matchedRow;
            }
        }
        
        return null;
    }
    
    // ========== Quantity Controls ==========
    // Helper to find legacy table row from modern cart item
    function findCartRow(el) {
        var $el = $(el);
        var $row = null;

        // Prefer data-row first (most reliable for Remove / Add Markup – works on first click)
        var $dataRowEl = $el.closest('[data-row]');
        if ($dataRowEl.length) {
            var idx = parseInt($dataRowEl.data('row'), 10);
            if (!isNaN(idx) && idx >= 0) {
                $row = $('#tbody-id tr').eq(idx);
                if (!$row.length) {
                    $row = $('table.order-list tbody tr').eq(idx);
                }
            }
        }

        // Fallback: find by cart item position
        if (!$row || $row.length === 0) {
            var $cartItem = $el.closest('.pos-cart-item-modern, .pos-cart-item');
            if ($cartItem.length > 0) {
                $row = findRowByCartItem($cartItem);
            }
        }

        return ($row && $row.length > 0) ? $row : null;
    }

    // Helper to delete a cart row (shared by minus-at-1 and remove)
    function deleteCartRow($row) {
        var actualRowIndex = $row.index();

        try {
            var audio = $("#mysoundclip2")[0];
            if (audio) audio.play();
        } catch(e) {}

        var qty = $row.find('.qty').val();
        if (typeof rowindex !== 'undefined') rowindex = actualRowIndex;

        function doRemove() {
            var arrays = ['product_price','wholesale_price','product_discount','tax_rate','tax_name','tax_method','unit_name','unit_operator','unit_operation_value','is_imei','is_variant','gift_card_amount','gift_card_expense'];
            arrays.forEach(function(name) {
                if (typeof window[name] !== 'undefined' && Array.isArray(window[name])) {
                    window[name].splice(actualRowIndex, 1);
                }
            });
            if (window.item_markups) {
                window.item_markups.splice(actualRowIndex, 1);
            }
            $row.remove();
            if (typeof calculateTotal === 'function') {
                calculateTotal();
            }
            if (typeof updateModernCartDisplay === 'function') {
                updateModernCartDisplay();
            }
        }

        if (typeof checkDiscount === 'function') {
            try {
                checkDiscount(qty, false, doRemove);
            } catch(e) {
                doRemove();
            }
        } else {
            doRemove();
        }
    }

    function handleMinusBtn(e) {
        e.preventDefault();
        e.stopPropagation();
        var $row = findCartRow(this);
        if (!$row) return;
        var $qtyInput = $row.find('.qty');
        if ($qtyInput.length === 0) return;
        var currentQty = parseFloat($qtyInput.val()) || 1;
        if (currentQty <= 1) {
            deleteCartRow($row);
            return;
        }
        var ri = $row.index();
        if (typeof rowindex !== 'undefined') rowindex = ri;
        var newQty = currentQty - 1;
        $qtyInput.val(newQty);
        if (typeof requestAnimationFrame !== 'undefined') {
            requestAnimationFrame(function() { if (typeof updateModernCartDisplay === 'function') updateModernCartDisplay(); });
        } else {
            setTimeout(function() { if (typeof updateModernCartDisplay === 'function') updateModernCartDisplay(); }, 0);
        }
        if (typeof is_variant !== 'undefined' && is_variant[ri]) {
            if (typeof checkQuantity === 'function') checkQuantity(String(newQty), true);
            if (typeof updateModernCartDisplay === 'function') updateModernCartDisplay();
            if (typeof updateModernTotals === 'function') updateModernTotals();
        } else {
            if (typeof checkDiscount === 'function') {
                checkDiscount(newQty, '3', function() {
                    if (typeof updateModernCartDisplay === 'function') updateModernCartDisplay();
                    if (typeof updateModernTotals === 'function') updateModernTotals();
                });
            }
        }
    }
    $(document).on('mousedown touchstart', '.pos-qty-btn.minus-btn', handleMinusBtn);

    function handlePlusBtn(e) {
        e.preventDefault();
        e.stopPropagation();

        var $row = findCartRow(this);
        if (!$row) return;

        var $qtyInput = $row.find('.qty');
        if ($qtyInput.length === 0) return;

        var ri = $row.index();
        if (typeof rowindex !== 'undefined') rowindex = ri;

        var currentQty = parseFloat($qtyInput.val()) || 0;
        var newQty = currentQty + 1;
        $qtyInput.val(newQty);
        if (typeof requestAnimationFrame !== 'undefined') {
            requestAnimationFrame(function() { if (typeof updateModernCartDisplay === 'function') updateModernCartDisplay(); });
        } else {
            setTimeout(function() { if (typeof updateModernCartDisplay === 'function') updateModernCartDisplay(); }, 0);
        }
        if (typeof is_variant !== 'undefined' && is_variant[ri]) {
            if (typeof checkQuantity === 'function') checkQuantity(String(newQty), true);
            if (typeof updateModernCartDisplay === 'function') updateModernCartDisplay();
            if (typeof updateModernTotals === 'function') updateModernTotals();
        } else {
            if (typeof checkDiscount === 'function') {
                checkDiscount(newQty, true, function() {
                    if (typeof updateModernCartDisplay === 'function') updateModernCartDisplay();
                    if (typeof updateModernTotals === 'function') updateModernTotals();
                });
            }
        }
    }
    $(document).on('mousedown touchstart', '.pos-qty-btn.plus-btn', handlePlusBtn);

    // ========== Remove Item ==========
    $(document).on('mousedown', '.pos-cart-item-remove, .remove-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (typeof cancelPendingCartDisplayUpdate === 'function') cancelPendingCartDisplayUpdate();

        var $row = findCartRow(this);
        if (!$row) return;

        deleteCartRow($row);
    });

    // ========== Add Note (note-only modal for this line) ==========
    $(document).on('mousedown touchstart', '.pos-cart-item-note', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (typeof cancelPendingCartDisplayUpdate === 'function') cancelPendingCartDisplayUpdate();

        var $row = findCartRow(this);
        if (!$row) return;

        rowindex = $row.index();
        setEditModalMode(true);
        edit();
        $('#editModal').modal('show');
    });

    $('#editModal').on('hidden.bs.modal', function() {
        window.posItemNoteOnly = false;
        setEditModalMode(false);
    });

    // ========== Markup Functionality ==========
    // Store markup amounts per row
    window.item_markups = window.item_markups || [];

    // Add Markup button (mousedown so first press works without needing double-click)
    $(document).on('mousedown', '.pos-cart-item-markup, .add-markup-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (typeof cancelPendingCartDisplayUpdate === 'function') cancelPendingCartDisplayUpdate();

        var $row = findCartRow(this);
        if (!$row) return;

        var actualRowIndex = $row.index();
        var currentMarkup = window.item_markups[actualRowIndex] || 0;
        var productName = $row.find('.product-title strong').first().text().trim() ||
                         $row.find('.product-title').text().trim() ||
                         'this item';

        // Populate modal with current data
        $('#markup-product-name').text(productName);
        $('#markup-amount-input').val(currentMarkup.toFixed(2));
        $('#markup-current-info').text('Current markup: $' + currentMarkup.toFixed(2));

        // Store the row index and row element for later use
        $('#markup-input-modal').data('rowIndex', actualRowIndex);
        $('#markup-input-modal').data('rowElement', $row);

        // Show the modal
        $('#markup-input-modal').modal('show');

        // Focus on input after modal is shown
        $('#markup-input-modal').on('shown.bs.modal', function() {
            $('#markup-amount-input').focus().select();
        });
    });
    
    // Handle markup modal save button
    $(document).on('click', '#markup-save-btn', function() {
        var $modal = $('#markup-input-modal');
        var actualRowIndex = $modal.data('rowIndex');
        var $row = $modal.data('rowElement');
        
        if (actualRowIndex === undefined || !$row || $row.length === 0) {
            $modal.modal('hide');
            return;
        }
        
        var markupInput = $('#markup-amount-input').val();
        var markupAmount = parseFloat(markupInput) || 0;
        if (markupAmount < 0) markupAmount = 0;

        // Store markup for this row
        window.item_markups[actualRowIndex] = markupAmount;

        // Update the row's subtotal to include markup
        applyMarkupToRow($row, actualRowIndex);

        // Recalculate totals with markups
        recalculateWithMarkups();

        // Update the modern cart display
        setTimeout(updateModernCartDisplay, 100);
        
        // Hide the modal
        $modal.modal('hide');
    });
    
    // Handle Enter key in markup input
    $(document).on('keypress', '#markup-amount-input', function(e) {
        if (e.which === 13) { // Enter key
            e.preventDefault();
            $('#markup-save-btn').click();
        }
    });
    
    // Clear modal data when hidden
    $(document).on('hidden.bs.modal', '#markup-input-modal', function() {
        $('#markup-input-modal').removeData('rowIndex');
        $('#markup-input-modal').removeData('rowElement');
        $('#markup-amount-input').val('');
        $('#markup-product-name').text('');
        $('#markup-current-info').text('');
    });

    // Function to apply markup to a row's subtotal
    function applyMarkupToRow($row, rowIndex) {
        var markup = window.item_markups[rowIndex] || 0;
        var qty = parseFloat($row.find('.qty').val()) || 1;
        var decimal = {{ $general_setting->decimal ?? 2 }};

        // Get the subtotal from the display (this is the base subtotal from the product)
        var $subtotalDisplay = $row.find('.sub-total');
        var $subtotalInput = $row.find('.subtotal-value');

        // Get or calculate the original subtotal (without any markup)
        var originalSubtotal = parseFloat($row.attr('data-original-subtotal'));

        // If no original stored yet, calculate from current display minus any previous markup
        if (isNaN(originalSubtotal)) {
            // Get current subtotal from display
            var currentSubtotalText = $subtotalDisplay.text().replace(/[$,]/g, '') || '0';
            var currentSubtotal = parseFloat(currentSubtotalText) || 0;

            // Get any previous markup that might be included
            var previousMarkup = parseFloat($row.attr('data-current-markup')) || 0;

            // Original = current - (previous markup * qty)
            originalSubtotal = currentSubtotal - (previousMarkup * qty);
            $row.attr('data-original-subtotal', originalSubtotal.toFixed(decimal));
        }

        // Calculate new subtotal with new markup
        var totalMarkupForItem = markup * qty;
        var newSubtotal = originalSubtotal + totalMarkupForItem;

        // Update display and hidden input
        var formattedSubtotal = '$' + newSubtotal.toFixed(decimal).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        $subtotalDisplay.text(formattedSubtotal);
        $subtotalInput.val(newSubtotal.toFixed(decimal));

        // Store current markup on row for reference
        $row.attr('data-current-markup', markup);

        // Store markup in a hidden input on the row for submission
        var $markupInput = $row.find('.markup-value');
        if ($markupInput.length === 0) {
            $row.append('<input type="hidden" class="markup-value" name="markup[]" value="' + markup + '"/>');
        } else {
            $markupInput.val(markup);
        }
    }

    // Recalculate grand total including markups - call this after markup changes
    function recalculateWithMarkups() {
        // Sum all subtotals from display (which now include markups)
        var total = 0;
        $("table.order-list tbody .sub-total").each(function() {
            var text = $(this).text().replace(/[$,]/g, '') || '0';
            total += parseFloat(text) || 0;
        });

        // Update the total price input
        var decimal = {{ $general_setting->decimal ?? 2 }};
        $('input[name="total_price"]').val(total.toFixed(decimal));

        // Now trigger the grand total calculation
        if (typeof calculateGrandTotal === 'function') {
            calculateGrandTotal();
        }

        // Update modern UI
        setTimeout(updateModernTotals, 50);
    }

    // Clean up markups when items are removed
    $(document).on('click', '.ibtnDel', function() {
        var rowIndex = $(this).closest('tr').index();
        if (rowIndex >= 0 && window.item_markups) {
            window.item_markups.splice(rowIndex, 1);
        }
    });

    // ========== Order Number Update ==========
    function updateOrderNumber() {
        // Get order number from reference or generate
        var refNo = $('#reference-no-modern').val() || $('#reference-no').val();
        if (refNo) {
            $('#order-number').text('#' + refNo);
        } else {
            // Generate or use existing order number
            var orderNum = 'ORD-' + Date.now().toString().slice(-4);
            $('#order-number').text('#' + orderNum);
        }
    }
    
    $('#reference-no-modern, #reference-no').on('change blur', updateOrderNumber);
    updateOrderNumber();
    
    // Customer name input should remain empty by default - no auto-sync on page load
    
    // ========== Product Grid Styling ==========
    // Ensure product cards in grid use modern styling
    $(document).on('DOMNodeInserted', '.product-grid', function() {
        setTimeout(function() {
            $('.product-grid > div').each(function() {
                if (!$(this).hasClass('pos-product-card')) {
                    $(this).addClass('pos-product-card');
                    // Wrap content if needed
                    var $img = $(this).find('img').first();
                    if ($img.length && !$img.parent().hasClass('pos-product-image')) {
                        $img.wrap('<div class="pos-product-image"></div>');
                    }
                }
            });
        }, 100);
    });
    
    // ========== Ensure all existing functionality still works ==========
    // Make sure legacy buttons trigger modern UI updates
    var originalAddProduct = window.addProduct;
    if (typeof addProduct === 'function') {
        window.addProduct = function() {
            var result = originalAddProduct.apply(this, arguments);
            setTimeout(function() {
                updateModernCartDisplay();
                updateModernTotals();
            }, 200);
            return result;
        };
    }
    
    // Update totals when any input changes
    $(document).on('change keyup', '.qty, .discount-value, .tax-value', function() {
        setTimeout(updateModernTotals, 100);
        setTimeout(updateModernCartDisplay, 200);
    });
    
    // ========== Header Dropdown Functionality ==========
    // Make header dropdowns work properly
    $('.pos-dropdown-input').on('click', function(e) {
        e.stopPropagation();
        var $dropdown = $(this).next('.dropdown-menu');
        if ($dropdown.length) {
            $('.dropdown-menu').not($dropdown).removeClass('show');
            $dropdown.toggleClass('show');
        }
    });
    
    // Close dropdowns when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.pos-dropdown-modern').length) {
            $('.dropdown-menu').removeClass('show');
        }
    });
    
    // ========== Fullscreen Button ==========
    $('#btnFullscreen').on('click', function(e) {
        e.preventDefault();
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(err => {
                console.log('Error attempting to enable fullscreen:', err);
            });
        } else {
            document.exitFullscreen();
        }
    });
    
    // ========== Page Loader ==========
    var pageLoaderHidden = false;
    
    function hidePageLoader() {
        if (pageLoaderHidden) return;
        pageLoaderHidden = true;
        
        var $loader = $('#pos-page-loader');
        var $layout = $('#pos-layout');
        
        // Ensure layout is still hidden
        $layout.css('display', 'none');
        
        // Wait for all scripts and initializations to complete
        setTimeout(function() {
            // Add loaded class to layout and show it
            $layout.addClass('loaded').css('display', 'flex');
            
            // Hide loader after a short delay to ensure smooth transition
            setTimeout(function() {
                $loader.addClass('hidden');
                // Remove loader from DOM after animation
                setTimeout(function() {
                    $loader.remove();
                }, 300);
            }, 100);
        }, 1200);
    }
    
    // Wait for all resources to load
    function initPageLoader() {
        // Always wait for window load event to ensure everything is loaded
        if (document.readyState === 'complete') {
            // Page already loaded, but wait for all scripts and async operations
            setTimeout(hidePageLoader, 1500);
        } else {
            // Wait for window load event (includes images, stylesheets, etc.)
            $(window).on('load', function() {
                setTimeout(hidePageLoader, 1500);
            });
        }
    }
    
    // Initialize loader hide logic - wait for document ready
    $(document).ready(function() {
        // Ensure layout is hidden
        $('#pos-layout').css('display', 'none');
        // Initialize loader
        initPageLoader();
    });
    
});
</script>

@endpush
