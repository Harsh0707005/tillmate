<!DOCTYPE html>
<html dir="@if( Config::get('app.locale') == 'ar' || $general_setting->is_rtl){{'rtl'}}@endif">

<head>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-W0Q6JVQBLD"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-W0Q6JVQBLD');
  </script>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  @if(!config('database.connections.saleprosaas_landlord'))
  <link rel="icon" type="image/png" href="{{url('logo', $general_setting->site_logo)}}" />
  <title>{{$general_setting->site_title}}</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="all,follow">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Bootstrap CSS-->
  <link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css">
  <link rel="preload" href="<?php echo asset('vendor/bootstrap-toggle/css/bootstrap-toggle.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/bootstrap-toggle/css/bootstrap-toggle.min.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="<?php echo asset('vendor/bootstrap/css/bootstrap-datepicker.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <link rel="preload" href="<?php echo asset('vendor/jquery-timepicker/jquery.timepicker.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/jquery-timepicker/jquery.timepicker.min.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="<?php echo asset('vendor/bootstrap/css/awesome-bootstrap-checkbox.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/bootstrap/css/awesome-bootstrap-checkbox.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="<?php echo asset('vendor/bootstrap/css/bootstrap-select.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/bootstrap/css/bootstrap-select.min.css') ?>" rel="stylesheet">
  </noscript>

  <!-- Font Awesome CSS-->
  <link rel="preload" href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet">
  </noscript>
  <!-- Drip icon font-->
  <link rel="preload" href="<?php echo asset('vendor/dripicons/webfont.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/dripicons/webfont.css') ?>" rel="stylesheet">
  </noscript>

  <!-- jQuery Circle-->
  <link rel="preload" href="<?php echo asset('css/grasp_mobile_progress_circle-1.0.0.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('css/grasp_mobile_progress_circle-1.0.0.min.css') ?>" rel="stylesheet">
  </noscript>
  <!-- Custom Scrollbar-->
  <link rel="preload" href="<?php echo asset('vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css') ?>" rel="stylesheet">
  </noscript>

  @if(Route::current()->getName() != '/')
  <!-- date range stylesheet-->
  <link rel="preload" href="<?php echo asset('vendor/daterange/css/daterangepicker.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/daterange/css/daterangepicker.min.css') ?>" rel="stylesheet">
  </noscript>
  <!-- table sorter stylesheet-->
  <link rel="preload" href="<?php echo asset('vendor/datatable/dataTables.bootstrap4.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/datatable/dataTables.bootstrap4.min.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="https://cdn.datatables.net/fixedheader/3.1.6/css/fixedHeader.bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="https://cdn.datatables.net/fixedheader/3.1.6/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
  </noscript>
  <link rel="preload" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css" rel="stylesheet">
  </noscript>
  @endif

  <link rel="stylesheet" href="<?php echo asset('css/style.default.css') ?>" id="theme-stylesheet" type="text/css">
  <link rel="stylesheet" href="<?php echo asset('css/dropzone.css') ?>">
  <link rel="stylesheet" href="<?php echo asset('css/table-action-menu.css') ?>">
  <!-- Custom stylesheet - for your changes-->
  <link rel="stylesheet" href="<?php echo asset('css/custom-' . $general_setting->theme) ?>" type="text/css" id="custom-style">

  @if( Config::get('app.locale') == 'ar' || $general_setting->is_rtl)
  <!-- RTL css -->
  <link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap-rtl.min.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?php echo asset('css/custom-rtl.css') ?>" type="text/css" id="custom-style">
  @endif
  @else
  <link rel="icon" type="image/png" href="{{url('../../logo', $general_setting->site_logo)}}" />
  <title>{{$general_setting->site_title}}</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="all,follow">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Bootstrap CSS-->
  <link rel="stylesheet" href="<?php echo asset('../../vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css">
  <link rel="preload" href="<?php echo asset('../../vendor/bootstrap-toggle/css/bootstrap-toggle.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/bootstrap-toggle/css/bootstrap-toggle.min.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="<?php echo asset('../../vendor/bootstrap/css/bootstrap-datepicker.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/bootstrap/css/bootstrap-datepicker.min.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="<?php echo asset('../../vendor/jquery-timepicker/jquery.timepicker.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/jquery-timepicker/jquery.timepicker.min.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="<?php echo asset('../../vendor/bootstrap/css/awesome-bootstrap-checkbox.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/bootstrap/css/awesome-bootstrap-checkbox.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="<?php echo asset('../../vendor/bootstrap/css/bootstrap-select.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/bootstrap/css/bootstrap-select.min.css') ?>" rel="stylesheet">
  </noscript>
  <!-- Font Awesome CSS-->
  <link rel="preload" href="<?php echo asset('../../vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet">
  </noscript>
  <!-- Drip icon font-->
  <link rel="preload" href="<?php echo asset('../../vendor/dripicons/webfont.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/dripicons/webfont.css') ?>" rel="stylesheet">
  </noscript>

  <!-- jQuery Circle-->
  <link rel="preload" href="<?php echo asset('../../css/grasp_mobile_progress_circle-1.0.0.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../css/grasp_mobile_progress_circle-1.0.0.min.css') ?>" rel="stylesheet">
  </noscript>
  <!-- Custom Scrollbar-->
  <link rel="preload" href="<?php echo asset('../../vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css') ?>" rel="stylesheet">
  </noscript>

  @if(Route::current()->getName() != '/')
  <!-- date range stylesheet-->
  <link rel="preload" href="<?php echo asset('../../vendor/daterange/css/daterangepicker.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/daterange/css/daterangepicker.min.css') ?>" rel="stylesheet">
  </noscript>
  <!-- table sorter stylesheet-->
  <link rel="preload" href="<?php echo asset('../../vendor/datatable/dataTables.bootstrap4.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('../../vendor/datatable/dataTables.bootstrap4.min.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="https://cdn.datatables.net/fixedheader/3.1.6/css/fixedHeader.bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="https://cdn.datatables.net/fixedheader/3.1.6/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
  </noscript>
  <link rel="preload" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css" rel="stylesheet">
  </noscript>
  @endif

  <link rel="stylesheet" href="<?php echo asset('../../css/style.default.css') ?>" id="theme-stylesheet" type="text/css">
  <link rel="stylesheet" href="<?php echo asset('../../css/dropzone.css') ?>">
  <!-- Custom stylesheet - for your changes-->
  <link rel="stylesheet" href="<?php echo asset('../../css/custom-' . $general_setting->theme) ?>" type="text/css" id="custom-style">

  @if( Config::get('app.locale') == 'ar' || $general_setting->is_rtl)
  <!-- RTL css -->
  <link rel="stylesheet" href="<?php echo asset('../../vendor/bootstrap/css/bootstrap-rtl.min.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?php echo asset('../../css/custom-rtl.css') ?>" type="text/css" id="custom-style">
  @endif
  @endif
  <!-- Google fonts - Inter, Public Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,100..900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Geist font via jsDelivr CDN (Geist is not available on Google Fonts, it's a Vercel font) -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net">
  <link href="https://cdn.jsdelivr.net/npm/@fontsource-variable/geist-sans@5.0.3/index.css" rel="stylesheet">

  @stack('css')
  <style>
    /* Page Background and Layout */
    .page {
      background: var(--Greyscale-50, #F3F4F6);
      padding-top: 12px;
    }

    /* Mobile app embedded - no navbar/sidebar/breadcrumb, full-width content */
    body.mobile-app-embedded .page {
      margin-left: 0 !important;
      width: 100% !important;
      padding-top: 0;
    }
    body.mobile-app-embedded .breadcrumb-section {
      display: none !important;
    }
    
    /* Container Fluid - White Background */
    .container-fluid {
      background: #fff;
      border-radius: 10px 10px 0 0;
    }

    /* Full Page Loader */
    .full-page-loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: #ffffff;
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    .full-page-loader.hidden {
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
    }

    .full-page-loader-content {
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 20px;
    }

    .full-page-loader-spinner {
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .full-page-loader-text {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    }
    
    /* Logo Container Background */
    .brand-big {
      background: var(--bg-normal-50, #F5F5F5);
    }
    
    /* Sidebar - Borderless */
    .side-navbar {
      border: none !important;
      border-right: none !important;
      box-shadow: none !important;
    }
    
    /* Remove border from sidebar menu */
    #side-main-menu {
      border-right: none !important;
    }
    
    
    /* Breadcrumb Section - Full Width, No Top Margin */
    .breadcrumb-section {
      width: 100% !important;
      margin: 0 !important;
      margin-top: 0 !important;
      position: relative;
      z-index: 1;
    }
    
    /* New Navbar Design - Figma Style */
    header.container-fluid {
      display: flex;
      height: 56px;
      padding: 16px 20px;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      max-width: 100%;
      margin: 0;
      background: #fff;
      border-bottom: 1px solid #e8e8e9;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
      position: relative;
      z-index: 1030;
      overflow: visible;
    }
    
    nav.navbar {
      padding: 0;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      overflow: visible;
    }

    nav.navbar .nav-menu {
      overflow: visible;
    }

    /* Mobile sidebar - auto-hide below 1210px (tablet size) */
    @media (max-width: 1210px) {
      .side-navbar {
        position: fixed;
        top: 0;
        left: -270px;
        width: 270px;
        max-width: 85vw;
        height: 100vh;
        min-height: 100vh;
        max-height: 100vh;
        z-index: 1100;
        transition: left 0.25s ease, box-shadow 0.25s ease;
        background: #fff;
        box-shadow: none;
        overflow: hidden;
        display: flex;
        flex-direction: column;
      }

      .side-navbar.mobile-open {
        left: 0;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      }

      /* Ensure sidebar content can scroll */
      .side-navbar #side-main-menu {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 20px;
      }

      /* Make sure brand area doesn't interfere with scrolling */
      .side-navbar .brand-big {
        flex-shrink: 0;
      }
      
      /* Ensure close button stays at top right of sidebar - always visible */
      .side-navbar .close.mobile-sidebar-close {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 1101;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      }
      
      /* Adjust sidebar content padding to account for close button */
      .side-navbar.mobile-open #side-main-menu {
        padding-top: 60px;
      }

      .sidebar-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 1090;
        display: none;
      }

      body.sidebar-open .sidebar-backdrop {
        display: block;
      }

      /* Page full width when sidebar is hidden - prevent empty space on right */
      .page {
        margin-left: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
      }
    }
    
    nav.navbar a.menu-btn {
      background: #fff;
      border: 1px solid #e8e8e9;
      border-radius: 8px;
      width: 32px;
      height: 32px;
      line-height: 32px;
      padding: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
    }
    
    nav.navbar a.menu-btn:hover {
      background: #f8f9fa;
      border-color: #d1d5db;
    }
    
    nav.navbar a.menu-btn i {
      color: #030712;
      font-size: 16px;
    }
    
    nav.navbar a.menu-btn svg {
      width: 16px;
      height: 16px;
      flex-shrink: 0;
      color: #030712;
    }
    
    .nav-menu {
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 0;
      overflow: visible;
    }
    
    .nav-menu .nav-item {
      margin: 8px;
    }
    
    .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) {
      display: flex;
      width: 32px;
      height: 32px;
      padding: 0;
      justify-content: center;
      align-items: center;
      gap: 8px;
      border-radius: 8px;
      border: 1px solid var(--Greyscale-100, #E5E7EB);
      background: var(--Greyscale-0, #FFF);
      box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.08);
      transition: all 0.2s ease;
    }
    
    .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item):hover {
      background: #f8f9fa;
      border-color: #d1d5db;
    }
    
    .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) svg {
      width: 16px;
      height: 16px;
      flex-shrink: 0;
    }
    
    .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) i {
      color: #030712;
      font-size: 16px;
      margin: 0;
    }
    
    .nav-menu .btn-pos {
      display: flex;
      height: 32px;
      padding: 0 12px;
      justify-content: center;
      align-items: center;
      gap: 8px;
      border-radius: 8px;
      border: 1px solid var(--Greyscale-600, #364153);
      background: var(--text-loud-800, #303030);
      box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
      color: var(--text-white-0, #FFF);
      text-align: center;
      font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      font-size: 14px;
      font-style: normal;
      font-weight: 500;
      line-height: normal;
      letter-spacing: -0.14px;
      transition: all 0.2s ease;
    }
    
    .nav-menu .btn-pos:hover {
      background: #404040 !important;
      text-decoration: none !important;
      color: #fff !important;
    }
    
    .nav-menu .btn-pos svg {
      width: 16px;
      height: 16px;
      flex-shrink: 0;
    }
    
    .nav-menu .btn-pos span {
      color: #fff !important;
    }
    
    .nav-menu .dropdown > a {
      display: flex;
      height: 32px;
      padding: 0 16px;
      justify-content: center;
      align-items: center;
      gap: 4px;
      border-radius: 9px;
      border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
      background: var(--Primary-500---Base, #2D71F8);
      box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
      color: var(--Greyscale-0, #FFF);
      text-align: center;
      font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      font-size: 12px;
      font-style: normal;
      font-weight: 500;
      line-height: normal;
      letter-spacing: -0.12px;
      transition: all 0.2s ease;
    }
    
    .nav-menu .dropdown > a:hover {
      background: #1e5fd8;
      text-decoration: none;
    }
    
    .nav-menu .dropdown > a svg {
      width: 16px;
      height: 16px;
      flex-shrink: 0;
    }
    
    nav.navbar .badge.notification-number {
      background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
      border-radius: 50%;
      min-width: 18px;
      height: 18px;
      padding: 0.2em 0.5em;
      font-size: 10px;
      line-height: 1.2;
      position: absolute;
      top: -5px;
      right: -5px;
    }
    
    .nav-menu .nav-item {
      position: relative;
    }

    /* Language / profile / Add New menus: above page content, below modals (1050+) */
    nav.navbar .nav-menu .nav-item.dropdown,
    nav.navbar .nav-menu > .dropdown {
      position: relative;
    }

    nav.navbar .dropdown-menu {
      border: 1px solid #e8e8e9;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      padding: 8px;
      margin-top: 8px;
      z-index: 1035;
    }
    
    nav.navbar .dropdown-menu li {
      line-height: normal;
      margin: 0;
    }
    
    nav.navbar .dropdown-menu a {
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 13px;
      transition: all 0.2s ease;
    }
    
    nav.navbar .dropdown-menu a:hover {
      background: #f8f9fa;
    }
    
    /* Dark mode adjustments */
    .dark-mode header.container-fluid {
      background: #283046;
      border-bottom-color: #3b4253;
    }
    
    .dark-mode nav.navbar a.menu-btn,
    .dark-mode .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) {
      background: #283046;
      border-color: #3b4253;
    }
    
    .dark-mode nav.navbar a.menu-btn:hover,
    .dark-mode .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item):hover {
      background: #1f2937;
    }
    
    .dark-mode nav.navbar a.menu-btn i,
    .dark-mode .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) i {
      color: #d0d2d6;
    }
    
    .dark-mode nav.navbar a.menu-btn svg {
      color: #d0d2d6;
    }
    
    .dark-mode nav.navbar .dropdown-menu {
      background: #283046;
      border-color: #3b4253;
    }
    
    .dark-mode nav.navbar .dropdown-menu a:hover {
      background: #1f2937;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .nav-menu .btn-pos span {
        display: none;
      }
      
      .nav-menu .btn-pos {
        padding: 0;
        width: 32px;
        justify-content: center;
      }
    }
    
    /* Notification Icon and Dropdown Styles */
    #notification-icon {
      position: relative;
      cursor: pointer;
      z-index: 1035;
    }
    
    #notification-icon > a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 32px;
      height: 32px;
      border-radius: 8px;
      border: 1px solid var(--Greyscale-100, #E5E7EB);
      background: var(--Greyscale-0, #FFF);
      box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.08);
      transition: all 0.2s ease;
      cursor: pointer;
      position: relative;
    }
    
    #notification-icon > a:hover {
      background: #f8f9fa;
      border-color: #d1d5db;
    }
    
    #notification-icon > a i {
      color: #030712;
      font-size: 16px;
      pointer-events: none;
    }
    
    #notification-icon > a svg {
      pointer-events: none;
    }
    
    #notification-icon > a svg path {
      pointer-events: none;
    }
    
    #notification-icon .badge.notification-number {
      position: absolute;
      top: -5px;
      right: -5px;
      background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
      border-radius: 50%;
      min-width: 18px;
      height: 18px;
      padding: 0.2em 0.5em;
      font-size: 10px;
      line-height: 1.2;
      pointer-events: none;
    }
    
    #notification-icon .right-sidebar {
      display: none;
      position: absolute;
      top: 100%;
      right: 0;
      min-width: 300px;
      max-width: 350px;
      width: max-content;
      min-height: 60px;
      height: auto !important;
      max-height: 400px;
      background: #fff;
      border: 1px solid #e8e8e9;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      padding: 0;
      margin-top: 8px;
      z-index: 1035;
      list-style: none;
      overflow: visible !important;
    }
    
    #notification-icon.active .right-sidebar {
      display: block !important;
      visibility: visible !important;
      opacity: 1 !important;
    }
    
    #notification-icon .right-sidebar li {
      padding: 0;
      margin: 0;
      border-bottom: 1px solid #F3F4F6;
    }
    
    #notification-icon .right-sidebar li:last-child {
      border-bottom: none;
    }
    
    #notification-icon .right-sidebar li a {
      display: flex !important;
      align-items: center;
      padding: 12px 16px !important;
      color: #364153 !important;
      font-size: 13px !important;
      font-weight: 500 !important;
      text-decoration: none !important;
      transition: all 0.2s ease;
      white-space: normal;
      word-wrap: break-word;
      line-height: 1.4 !important;
      text-align: left !important;
      width: 100%;
    }
    
    #notification-icon .right-sidebar li a:hover {
      background: #F9FAFB !important;
      color: #2D71F8 !important;
    }

    #notification-icon .right-sidebar .mCSB_container {
        padding: 0 !important;
        margin-right: 0 !important;
        height: auto !important;
        min-height: 100% !important;
    }

    #notification-icon .right-sidebar .mCustomScrollBox {
        height: auto !important;
        max-height: 400px !important;
    }

    /* Force visibility of content inside mCustomScrollbar if present */
    #notification-icon .right-sidebar.mCustomScrollbar {
        height: auto !important;
        max-height: 400px !important;
        overflow: visible !important;
    }
    
    /* Dark mode notification styles */
    .dark-mode #notification-icon > a {
      background: #283046;
      border-color: #3b4253;
    }
    
    .dark-mode #notification-icon > a:hover {
      background: #1f2937;
    }
    
    .dark-mode #notification-icon > a i {
      color: #d0d2d6;
    }
    
    .dark-mode #notification-icon > a svg path {
      stroke: #d0d2d6;
    }
    
    .dark-mode #notification-icon .right-sidebar {
      background: #283046;
      border-color: #3b4253;
    }
    
    .dark-mode #notification-icon .right-sidebar li {
      border-bottom-color: #3b4253;
    }
    
    .dark-mode #notification-icon .right-sidebar li a {
      color: #d0d2d6;
    }
    
    .dark-mode #notification-icon .right-sidebar li a:hover {
      background: #1f2937;
    }

    /* Mobile View Styles - Navbar (Applied to all pages) */
    @media (max-width: 768px) {
        /* Main Navbar - Mobile Fixes - Single Row */
        header.container-fluid {
            height: 56px;
            min-height: 56px;
            padding: 8px 12px;
            flex-wrap: nowrap;
            overflow: visible;
        }
        
        nav.navbar {
            width: 100%;
            flex-wrap: nowrap;
            gap: 6px;
            align-items: center;
            overflow: visible;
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
            z-index: 1035;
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
    
    /* Shared Mobile Bottom Sheet Styles */
    .mobile-bottom-sheet {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 99999;
    }
    
    .mobile-bottom-sheet.show {
        display: block;
    }
    
    .mobile-bottom-sheet-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .mobile-bottom-sheet.show .mobile-bottom-sheet-overlay {
        opacity: 1;
    }
    
    .mobile-bottom-sheet-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: #FFF;
        border-radius: 20px 20px 0 0;
        max-height: 90vh;
        overflow-y: auto;
        overflow-x: hidden;
        transform: translateY(100%);
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
        box-shadow: 0 -4px 24px rgba(0,0,0,0.15);
        -webkit-overflow-scrolling: touch;
    }
    
    .mobile-bottom-sheet.show .mobile-bottom-sheet-content {
        transform: translateY(0);
    }
    
    .mobile-bottom-sheet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        flex-shrink: 0;
    }
    
    .mobile-bottom-sheet-title {
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        margin: 0;
        letter-spacing: -0.36px;
    }
    
    .mobile-bottom-sheet-close {
        width: 24px;
        height: 24px;
        border: none;
        background: transparent;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #030712;
    }
    
    .mobile-bottom-sheet-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        min-height: 0;
    }
    
    .mobile-bottom-sheet-footer {
        display: flex;
        gap: 12px;
        padding: 20px;
        border-top: 1px solid #e5e7eb;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
        background: #fff;
    }
    
    .mobile-bottom-sheet-btn-secondary {
        flex: 1;
        height: 48px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        color: #030712;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .mobile-bottom-sheet-btn-secondary:hover {
        background: #f9fafb;
    }
    
    .mobile-bottom-sheet-btn-primary {
        flex: 1;
        height: 48px;
        background: #2d71f8;
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05), 0px 0px 0px 2px #105AC9, 0px 0px 0px 1px #1F75F6;
        position: relative;
        z-index: 2;
        pointer-events: auto;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
        -webkit-user-select: none;
        user-select: none;
    }
    
    .mobile-bottom-sheet-btn-primary:active {
        background: #1e5ae6;
        transform: scale(0.98);
    }
    
    .mobile-bottom-sheet-btn-primary:hover:not(:disabled) {
        background: #2563eb;
    }
    
    .mobile-bottom-sheet-btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Hide mobile bottom sheets on desktop */
    @media (min-width: 769px) {
        .mobile-bottom-sheet {
            display: none !important;
        }
    }
    
    /* Hide desktop modals on mobile */
    @media (max-width: 768px) {
        .desktop-modal-only {
            display: none !important;
        }
    }
  </style>

  @if(isset($subscriptionExpired) && $subscriptionExpired)
  <style>
    body.subscription-locked .side-navbar,
    body.subscription-locked .sidebar-backdrop {
        filter: grayscale(100%) brightness(0.7);
        pointer-events: none !important;
        opacity: 0.4;
    }
    body.subscription-locked .page > header {
        filter: grayscale(100%) brightness(0.7);
        pointer-events: none !important;
        opacity: 0.4;
    }
    body.subscription-locked .trial-banner {
        display: none !important;
    }
    #subscription-expired-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.55);
        z-index: 9998;
        pointer-events: none;
    }
    body.subscription-locked #tab-content-subscriptions,
    body.subscription-locked #tab-content-subscriptions * {
        pointer-events: auto !important;
    }
    body.subscription-locked #tab-content-subscriptions {
        position: relative;
        z-index: 9999;
    }
    body.subscription-locked .subscription-expired-banner-wrap {
        position: relative;
        z-index: 9999;
    }
    body.subscription-locked .account-settings-container {
        position: relative;
        z-index: 9999;
        background: white;
    }
    body.subscription-locked .breadcrumb-section {
        position: relative;
        z-index: 9999;
        pointer-events: none !important;
    }
    body.subscription-locked .account-tab {
        pointer-events: none !important;
        opacity: 0.4;
    }
    body.subscription-locked .account-tab[data-allow-expired="1"] {
        pointer-events: auto !important;
        opacity: 1;
    }
    body.subscription-locked .modal {
        z-index: 10001 !important;
    }
    body.subscription-locked .modal-backdrop {
        z-index: 10000 !important;
    }
  </style>
  @endif
</head>

<body class="@if($theme == 'dark')dark-mode dripicons-brightness-low @endif  @if(Route::current()->getName() == 'sale.pos') pos-page @endif @if(request()->get('mobile_app')) mobile-app-embedded @endif @if(isset($subscriptionExpired) && $subscriptionExpired) subscription-locked @endif" onload="myFunction()">
  <!-- Full Page Loading Overlay -->
  <div id="full-page-loader" class="full-page-loader">
    <div class="full-page-loader-content">
      <div class="full-page-loader-spinner">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
          <span class="sr-only">Loading...</span>
        </div>
      </div>
      <div class="full-page-loader-text">
        <h5 style="margin: 0; color: #030712; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-weight: 500;">Loading...</h5>
        <!-- <p style="margin: 8px 0 0 0; color: #6B7280; font-size: 14px;">Preparing your data</p> -->
      </div>
    </div>
  </div>
  <!-- Side Navbar (hidden when embedded in mobile app) -->
  @if(!request()->get('mobile_app'))
  <nav class="side-navbar shrink d-print-none" style="background: var(--Greyscale-50, #F3F4F6);">
    <span class="brand-big" style="padding-top: 20px; padding-left: 16px; text-align: left; display: block; width: 110px">
      <a href="{{url('/dashboard') }}">
      @if($general_setting->site_logo)
      <img src="{{url('logo', $general_setting->site_logo)}}" width="90" style="display: block; margin: 0;">
      @else
        <h1 class="d-inline">{{$general_setting->site_title}}</h1>      
      @endif
      </a>
    </span>
    @include('backend.layout.sidebar')
  </nav>
  <div class="sidebar-backdrop"></div>
  @endif

  <div class="page">
    <!-- Trial Banner - Above Navbar (hidden when embedded in mobile app) -->
    @if(!request()->get('mobile_app') && isset($isOnTrial) && $isOnTrial && isset($trialDaysRemaining) && $trialDaysRemaining !== null && (!isset($trialExpired) || !$trialExpired))
    <div id="trialBanner" class="trial-banner" style="background: #F4DFB2; box-sizing: border-box; display: flex; gap: 4px; align-items: center; justify-content: center; padding: 12px 16px; width: 100%; border-radius: 0; position: relative; z-index: 1000;">
        <div style="opacity: 0; width: 20px; height: 20px; flex-shrink: 0;"></div>
        <p style="flex: 1 0 0; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-weight: 500; line-height: 1.2; text-align: center; font-size: 18px; color: #707070; letter-spacing: -0.36px; margin: 0;">
            <span>{{ $trialDaysRemaining }} {{ $trialDaysRemaining == 1 ? __('custom.day') : __('custom.days') }} {{__('custom.left in your trial!')}} </span>
            <a href="{{ route('setting.account') }}?tab=subscriptions" style="color: #2d71f8; text-decoration: none; cursor: pointer;">{{__('custom.Set up payment')}}</a>
            <span> {{__('custom.now to ensure uninterrupted access')}}</span>
        </p>
        <button type="button" onclick="dismissTrialBanner()" style="background: none; border: none; cursor: pointer; width: 20px; height: 20px; flex-shrink: 0; padding: 0; display: flex; align-items: center; justify-content: center;">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 4L4 12M4 4L12 12" stroke="#707070" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
    @endif
    
    <!-- navbar (hidden when embedded in mobile app) -->
    @if(Route::current()->getName() != 'sale.pos' && !request()->get('mobile_app'))
    <header class="container-fluid">
      <nav class="navbar">
        <div class="d-flex align-items-center">
        <a id="toggle-btn" href="#" class="menu-btn">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M13.3337 4H2.66699M11.3337 8H2.66699M9.33366 12H2.66699" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
          <a href="{{url('/dashboard') }}" class="navbar-logo-mobile d-md-none" style="display: none;">
            @if($general_setting->site_logo)
            <img src="{{url('logo', $general_setting->site_logo)}}" alt="{{$general_setting->site_title}}">
            @else
            <span style="font-size: 14px; font-weight: 600; color: #030712;">{{$general_setting->site_title}}</span>
            @endif
          </a>
          <span class="ml-3" style="font-size: 16px; font-weight: 500; color: #030712;">{{__('custom.Overview')}}</span>
        </div>

        <ul class="nav-menu list-unstyled d-flex flex-md-row align-items-md-center">
          <!-- <li class="nav-item d-none d-lg-block">
            <a id="switch-theme" data-toggle="tooltip" title="{{ __('Switch Theme') }}">
              <i class="dripicons-brightness-max"></i>
            </a>
          </li> -->
          @if(config('database.connections.saleprosaas_landlord'))
          <li class="nav-item">
            <a href="{{ route('setting.account') }}?tab=subscriptions" data-toggle="tooltip" title="{{ __('Renew Subscription') }}">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M8.0031 2.66797C5.3128 2.66838 3.04364 4.67163 2.70964 7.34111C2.37564 10.0106 4.08129 12.5112 6.68855 13.1744C9.29581 13.8376 11.989 12.456 12.9712 9.95144C13.9534 7.44684 12.9172 4.60279 10.5542 3.31691" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10.5547 5.36808V3.00977H12.913" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </li>
          @endif
          <li class="nav-item d-none d-lg-block">
            <a id="btnFullscreen" data-toggle="tooltip" title="{{ __('Full Screen') }}">
              <i class="dripicons-expand"></i>
            </a>
          </li>
          @if(\Auth::user()->role_id <= 2)
          <li class="nav-item d-none d-lg-block">
            <a href="{{route('cashRegister.index') }}" data-toggle="tooltip" title="{{ __('Cash Register List') }}">
              <i class="dripicons-archive"></i>
            </a>
          </li>
          @endif
          
          <?php
          $empty_database_permission_active = $role_has_permissions_list->where('name', 'empty_database')->first();

          $sale_add_permission_active = $role_has_permissions_list->where('name', 'sales-add')->first();

          $product_qty_alert_active = $role_has_permissions_list->where('name', 'product-qty-alert')->first();

          $general_setting_permission_active = $role_has_permissions_list->where('name', 'general_setting')->first();

          $language_setting_active = $role_has_permissions_list->where('name', 'language_setting')->first();

          ?>
          @php
            $unread_notification_count = \Auth::user()->unreadNotifications->where('data.reminder_date', date('Y-m-d'))->count();
            $total_notification_count = $unread_notification_count;
            if($product_qty_alert_active) {
                $total_notification_count += ($alert_product + $dso_alert_product_no);
            }
          @endphp
          <li class="nav-item" id="notification-icon">
            <a rel="nofollow" data-toggle="tooltip" title="{{__('Notifications') }}">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 5.33333C12 4.27247 11.5786 3.25505 10.8284 2.50491C10.0783 1.75476 9.06087 1.33333 8 1.33333C6.93913 1.33333 5.92172 1.75476 5.17157 2.50491C4.42143 3.25505 4 4.27247 4 5.33333C4 9.33333 2.66667 10.6667 2.66667 10.6667H13.3333C13.3333 10.6667 12 9.33333 12 5.33333Z" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9.15332 12.6667C9.05777 12.8315 8.92082 12.9681 8.756 13.0633C8.59117 13.1584 8.40424 13.2087 8.21366 13.2091C8.02307 13.2094 7.83574 13.1598 7.67049 13.0652C7.50523 12.9705 7.36785 12.8344 7.27214 12.6701" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span class="badge badge-danger notification-number">{{$total_notification_count}}</span>
            </a>
            <ul class="right-sidebar">
              @if($product_qty_alert_active && $alert_product > 0)
              <li class="notifications" style="width: 100%;">
                <a href="{{route('report.qtyAlert') }}"> {{$alert_product}} product exceeds alert quantity</a>
              </li>
              @endif
              @if($product_qty_alert_active && $dso_alert_product_no > 0)
              <li class="notifications" style="width: 100%;">
                <a href="{{route('report.dailySaleObjective') }}"> {{$dso_alert_product_no}} product could not fulfill daily sale objective</a>
              </li>
              @endif
              @foreach(\Auth::user()->unreadNotifications->where('data.reminder_date', date('Y-m-d')) as $key => $notification)
              <li class="notifications" style="width: 100%;">
                @if($notification->data['document_name'])
                <a target="_blank" href="{{url('documents/notification', $notification->data['document_name'])}}">{{ $notification->data['message'] }}</a>
                @else
                <a href="#">{{ $notification->data['message'] }}</a>
                @endif
              </li>
              @endforeach
            </ul>
          </li>
          @if($sale_add_permission_active)
          <li class="nav-item">
            <a class="btn-pos btn-sm" href="{{route('sale.pos') }}">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M10 5.99984H2" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M4.66667 2.66699H3.33333C2.59667 2.66699 2 3.26366 2 4.00033V13.3337C2 14.0703 2.59667 14.667 3.33333 14.667H8.66667C9.40333 14.667 10 14.0703 10 13.3337V4.00033C10 3.26366 9.40333 2.66699 8.66667 2.66699H7.33333" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10 8.68685H2" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M4.66797 1.3335H7.33464V4.00016H4.66797V1.3335Z" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M4.00064 10.5555C3.93931 10.5555 3.88931 10.6055 3.88997 10.6668C3.88997 10.7282 3.93997 10.7782 4.00131 10.7782C4.06264 10.7782 4.11264 10.7282 4.11264 10.6668C4.11264 10.6055 4.06264 10.5555 4.00064 10.5555" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M6.00064 10.5555C5.93931 10.5555 5.88931 10.6055 5.88997 10.6668C5.88997 10.7282 5.93997 10.7782 6.00131 10.7782C6.06264 10.7782 6.11264 10.7282 6.11264 10.6668C6.11264 10.6055 6.06264 10.5555 6.00064 10.5555" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M8.00064 12.555C7.93931 12.555 7.88931 12.605 7.88997 12.6663C7.88997 12.7277 7.93997 12.7777 8.00131 12.7777C8.06264 12.7777 8.11264 12.7277 8.11264 12.6663C8.11264 12.605 8.06264 12.555 8.00064 12.555" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M4.00064 12.555C3.93931 12.555 3.88931 12.605 3.88997 12.6663C3.88997 12.7277 3.93997 12.7777 4.00131 12.7777C4.06264 12.7777 4.11264 12.7277 4.11264 12.6663C4.11264 12.605 4.06264 12.555 4.00064 12.555" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M6.00064 12.555C5.93931 12.555 5.88931 12.605 5.88997 12.6663C5.88997 12.7277 5.93997 12.7777 6.00131 12.7777C6.06264 12.7777 6.11264 12.7277 6.11264 12.6663C6.11264 12.605 6.06264 12.555 6.00064 12.555" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10 6H13.3333C13.7013 6 14 6.29867 14 6.66667V10C14 10.368 13.7013 10.6667 13.3333 10.6667H10" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10 8.00033H14" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M8.00064 10.5555C7.93931 10.5555 7.88931 10.6055 7.88997 10.6668C7.88997 10.7282 7.93997 10.7782 8.00131 10.7782C8.06264 10.7782 8.11264 10.6668C8.11264 10.6055 8.06264 10.5555 8.00064 10.5555" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span>POS</span>
            </a>
          </li>
          @endif
            
            <div class="dropdown">
              <a href="#" data-toggle="dropdown" aria-expanded="false">
                {{__('custom.Add New')}}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-left: 4px;">
                  <path d="M8 10.2668L4 6.26683L4.93333 5.3335L8 8.40016L11.0667 5.3335L12 6.26683L8 10.2668Z" fill="#FEF7FF"/>
                </svg>
              </a>
              <ul class="dropdown-menu dropdown-menu-right">
              <?php
              $category_permission_active = $role_has_permissions_list->where('name', 'category')->first();
              ?>
              @if($category_permission_active)
                <li><a data-toggle="modal" data-target="#category-modal">{{__('db.Add Category') }}</a></li>
              @endif
              <?php
              $add_permission_active = $role_has_permissions_list->where('name', 'products-add')->first();
              ?>
              @if($add_permission_active)
                <li><a href="{{route('products.create') }}">{{__('db.add_product') }}</a></li>
              @endif
              <?php
              $add_permission_active = $role_has_permissions_list->where('name', 'purchases-add')->first();
              ?>
              @if($add_permission_active)
                <li><a href="{{route('purchases.create') }}">{{ __('db.Add Purchase') }}</a></li>
              @endif
              <?php
              $sale_add_permission_active = $role_has_permissions_list->where('name', 'sales-add')->first();
              ?>
              @if($sale_add_permission_active)
                <li><a href="{{route('sales.create') }}">{{ __('db.Add Sale') }}</a></li>
              @endif
              <?php
              $expense_add_permission_active = $role_has_permissions_list->where('name', 'expenses-add')->first();
              ?>
              @if($expense_add_permission_active)
                <li><a data-toggle="modal" data-target="#expense-modal"> {{ __('db.Add Expense') }}</a></li>
              @endif
              <?php
              $quotation_add_permission_active = $role_has_permissions_list->where('name', 'quotes-add')->first();
              ?>
              @if($quotation_add_permission_active)
                <li><a href="{{route('quotations.create') }}">{{ __('db.Add Quotation') }}</a></li>
              @endif
              <?php
              $transfer_add_permission_active = $role_has_permissions_list->where('name', 'transfers-add')->first();
              ?>
              @if($transfer_add_permission_active)
                <li><a href="{{route('transfers.create') }}">{{ __('db.Add Transfer') }}</a></li>
              @endif
              <?php
              $return_add_permission_active = $role_has_permissions_list->where('name', 'returns-add')->first();
              ?>
              @if($return_add_permission_active)
                <li><a href="#" data-toggle="modal" data-target="#add-sale-return"> {{ __('db.Add Return') }}</a></li>
              @endif
              <?php
              $purchase_return_add_permission_active = $role_has_permissions_list->where('name', 'purchase-return-add')->first();
              ?>
              @if($purchase_return_add_permission_active)
                <li><a href="#" data-toggle="modal" data-target="#add-purchase-return"> {{ __('db.Add Purchase Return') }}</a></li>
              @endif
              <?php
              $user_add_permission_active = $role_has_permissions_list->where('name', 'users-add')->first();
              ?>
              @if($user_add_permission_active)
                  <li><a href="{{route('user.create') }}">{{ __('db.Add User') }}</a></li>
              @endif
              <?php
              $customer_add_permission_active = $role_has_permissions_list->where('name', 'customers-add')->first();
              ?>
              @if($customer_add_permission_active)
                <li><a href="{{route('customer.create') }}">{{ __('db.Add Customer') }}</a></li>
              @endif
              <?php
              $biller_add_permission_active = $role_has_permissions_list->where('name', 'billers-add')->first();
              ?>
              @if($biller_add_permission_active)
                <li><a href="{{route('biller.create') }}">{{ __('db.Add Biller') }}</a></li>
              @endif
              <?php
              $supplier_add_permission_active = $role_has_permissions_list->where('name', 'suppliers-add')->first();
              ?>
              @if($supplier_add_permission_active)
                <li><a href="{{route('supplier.create') }}">{{ __('db.Add Supplier') }}</a></li>
              @endif
            </ul>
          </div>
            
            <li class="nav-item dropdown">
              <a rel="nofollow" data-toggle="dropdown" style="background: transparent; border: none; width: auto; padding: 0 8px; color: #030712;">
                <i class="dripicons-web" style="margin-right: 4px;"></i>
                <span>{{ Config::get('app.locale') == 'es' ? 'Español' : 'English' }}</span>
                <i class="fa fa-angle-down" style="margin-left: 4px;"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-right">
                <li><a href="{{ url('language_switch_locale/en') }}"{{ Config::get('app.locale') == 'en' ? ' style="font-weight:bold;"' : '' }}> English</a></li>
                <li><a href="{{ url('language_switch_locale/es') }}"{{ Config::get('app.locale') == 'es' ? ' style="font-weight:bold;"' : '' }}> Español</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a rel="nofollow" data-toggle="dropdown" style="background: transparent; border: none; width: auto; padding: 0 8px; color: #030712;">
                <i class="dripicons-user" style="margin-right: 8px;"></i>
                <span>{{ucfirst(Auth::user()->name)}}</span>
                <i class="fa fa-angle-down" style="margin-left: 4px;"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-right">
                <li>
                  <a href="{{route('user.profile', ['id' => Auth::id()])}}"><i class="dripicons-user"></i> {{ __('db.profile') }}</a>
                </li>
                @if($general_setting_permission_active)
                <li>
                  <a href="{{ url('setting/account_setting') }}"><i class="dripicons-gear"></i> {{ __('db.settings') }}</a>
                </li>
                @endif
                <li>
                  <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();"><i class="dripicons-power"></i>
                    {{ __('db.logout') }}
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
    @endif


    <div style="display:none" id="content" class="animate-bottom">
      @yield('content')
    </div>

    <!-- <footer class="main-footer">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-12">
            <p>&copy; {{$general_setting->site_title}} | {{ __('Developed') }} {{ __('By') }} <span class="external">{{$general_setting->developed_by}}</span> | V {{env('VERSION') }}</p>
          </div>
        </div>
      </div>
    </footer> -->

    <!-- notification modal -->
    <div id="notification-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">{{ __('Send Notification') }}</h5>
            <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
          </div>
          <div class="modal-body">
            <p class="italic"><small>{{ __('The field labels marked with * are required input fields') }}.</small></p>
            {!! Form::open(['route' => 'notifications.store', 'method' => 'post', 'files'=> true]) !!}
            <div class="row">
              <?php
              $lims_user_list = DB::table('users')->where([
                ['is_active', true],
                ['id', '!=', \Auth::user()->id]
              ])->get();
              ?>
              <div class="col-md-4 form-group">
                <input type="hidden" name="sender_id" value="{{\Auth::id()}}">
                <label>{{ __('User') }} *</label>
                <select name="receiver_id" class="selectpicker form-control" required data-live-search="true" data-live-search-style="begins" title="Select user...">
                  @foreach($lims_user_list as $user)
                  <option value="{{$user->id}}">{{$user->name . ' (' . $user->email. ')'}}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 form-group">
                <label>{{ __('Reminder Date') }}</label>
                <input type="text" name="reminder_date" class="form-control date" value="{{date('d-m-Y') }}">
              </div>
              <div class="col-md-4 form-group">
                <label>{{ __('Attach Document') }}</label>
                <input type="file" name="document" class="form-control">
              </div>
              <div class="col-md-12 form-group">
                <label>{{ __('Message') }} *</label>
                <textarea rows="5" name="message" class="form-control" required></textarea>
              </div>
            </div>
            <div class="form-group">
              <button type="submit" class="btn btn-primary ">{{ __('submit') }}</button>
            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
    <!-- end notification modal -->

    <!-- Category Modal -->
    <div id="category-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          {!! Form::open(['route' => 'category.store', 'method' => 'post', 'files' => true, 'id' => 'category-form', 'style' => 'width: 100%']) !!}
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">{{ __('Add Category') }}</h5>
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
                <label class="category-modal-label">{{ __('name') }} *</label>
                {{Form::text('name',null,array('required' => 'required', 'class' => 'form-control category-modal-input', 'placeholder' => __('db.Type category name')))}}
                <x-validation-error fieldName="name" />
              </div>
            </div>
            <div class="edit-modal-form-row">
              <div class="col-md-12 form-group">
                <label class="category-modal-label">{{ __('Image') }}</label>
                <input type="file" name="image" class="form-control category-modal-input">
                <x-validation-error fieldName="image" />
              </div>
            </div>
            <div class="edit-modal-form-row">
              <div class="col-md-12 form-group">
                <label class="category-modal-label">{{ __('Parent Category') }}</label>
                <select name="parent_id" class="form-control selectpicker category-modal-select" id="parent">
                  <option value="">No {{ __('parent') }}</option>
                  @foreach($categories_list as $category)
                  <option value="{{$category->id}}">{{$category->name}}</option>
                  @endforeach
                </select>
                <x-validation-error fieldName="parent_id" />
              </div>
            </div>
            @if (\Schema::hasColumn('categories', 'woocommerce_category_id'))
            <div class="edit-modal-form-row">
              <div class="col-md-12 form-group">
                <label class="category-modal-checkbox-label">
                  <input class="category-modal-checkbox" name="is_sync_disable" type="checkbox" id="is_sync_disable" value="1">
                  <span>{{ __('Disable Woocommerce Sync') }}</span>
                </label>
                <x-validation-error fieldName="is_sync_disable" />
              </div>
            </div>
            @endif

            @if(in_array('ecommerce',explode(',',$general_setting->modules)))
            <div class="edit-modal-form-row">
              <div class="col-md-12">
                <h6 class="category-modal-section-title">{{ __('For Website') }}</h6>
              </div>
            </div>
            <div class="edit-modal-form-row">
              <div class="col-md-12 form-group">
                <label class="category-modal-label">{{ __('Icon') }}</label>
                <input type="file" name="icon" class="form-control category-modal-input">
              </div>
            </div>
            <div class="edit-modal-form-row">
              <div class="col-md-12 form-group">
                <label class="category-modal-checkbox-label">
                  <input class="category-modal-checkbox" type="checkbox" name="featured" id="featured" value="1">
                  <span>{{ __('List on category dropdown') }}</span>
                </label>
              </div>
            </div>
            @endif

            @if(in_array('ecommerce',explode(',',$general_setting->modules)))
            <div class="edit-modal-form-row">
              <div class="col-md-12">
                <h6 class="category-modal-section-title">{{ __('For SEO') }}</h6>
              </div>
            </div>
            <div class="edit-modal-form-row">
              <div class="col-md-12 form-group">
                <label class="category-modal-label">{{ __('Meta Title') }}</label>
                {{Form::text('page_title',null,array('class' => 'form-control category-modal-input', 'placeholder' => __('db.Meta Title')))}}
              </div>
            </div>
            <div class="edit-modal-form-row">
              <div class="col-md-12 form-group">
                <label class="category-modal-label">{{ __('Meta Description') }}</label>
                {{Form::text('short_description',null,array('class' => 'form-control category-modal-input', 'placeholder' => __('db.Meta Description')))}}
              </div>
            </div>
            @endif

            <input type="hidden" class="category-ajax-check" name="ajax" value="0">
            <div class="category-submit-btn-container">
              <button type="submit" class="category-submit-btn">{{ __('submit') }}</button>
            </div>
          </div>
          {{ Form::close() }}
        </div>
      </div>
    </div>
    <!-- Category Modal -->

    <!-- expense modal -->
    <div id="expense-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">{{ __('Add Expense') }}</h5>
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
            {!! Form::open(['route' => 'expenses.store', 'method' => 'post']) !!}
            <?php
            $lims_expense_category_list = DB::table('expense_categories')->where('is_active', true)->get();
            if (Auth::user()->role_id > 2)
              $lims_warehouse_list = DB::table('warehouses')->where([
                ['is_active', true],
                ['id', Auth::user()->warehouse_id]
              ])->get();
            else
              $lims_warehouse_list = DB::table('warehouses')->where('is_active', true)->get();
            $lims_account_list = \App\Models\Account::where('is_active', true)->get();
            ?>
            <div class="row">
              <div class="col-md-6 form-group">
                <label class="expense-date-label">{{ __('Date') }}</label>
                <div class="expense-date-input-wrapper">
                  <input type="text" name="created_at" class="form-control date expense-date-input" placeholder="{{__('db.Choose date')}}" />
                  <span class="expense-date-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6.25278 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M13.756 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M2.50122 7.92075H17.5075" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      <rect x="2.50122" y="3.75195" width="15.0062" height="13.7557" rx="3" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="col-md-6 form-group">
                <label class="expense-category-label">{{ __('Expense Category') }} *</label>
                <div class="expense-category-wrapper">
                  <select name="expense_category_id" class="selectpicker form-control expense-category-select" required data-live-search="true" data-live-search-style="begins" title="Select category ...">
                    @foreach($lims_expense_category_list as $expense_category)
                    <option value="{{$expense_category->id}}">{{$expense_category->name . ' (' . $expense_category->code. ')'}}</option>
                    @endforeach
                  </select>
                  <span class="expense-category-arrow">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="col-md-6 form-group">
                <label class="expense-warehouse-label">{{ __('Warehouse') }} *</label>
                <div class="expense-warehouse-wrapper">
                  <select name="warehouse_id" class="selectpicker form-control expense-warehouse-select" required data-live-search="true" data-live-search-style="begins" title="Select warehouse ...">
                    @foreach($lims_warehouse_list as $warehouse)
                    <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                    @endforeach
                  </select>
                  <span class="expense-warehouse-arrow">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="col-md-6 form-group">
                <label class="expense-amount-label">{{ __('Expense Amount') }} *</label>
                <input type="number" name="amount" step="any" required class="form-control expense-amount-input">
              </div>
              <div class="col-md-6 form-group">
                <label class="expense-account-label"> {{ __('Account') }}</label>
                <div class="expense-account-wrapper">
                  <select class="form-control selectpicker expense-account-select" name="account_id" title="Select account ...">
                    @foreach($lims_account_list as $account)
                    @if($account->is_default)
                    <option selected value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                    @else
                    <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                    @endif
                    @endforeach
                  </select>
                  <span class="expense-account-arrow">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="expense-note-label">{{ __('Note') }}</label>
              <textarea name="note" rows="3" class="form-control expense-note-input"></textarea>
            </div>
            <div class="expense-submit-btn-container">
              <button type="submit" class="expense-submit-btn">{{ __('Add New Expense') }}</button>
            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
    <!-- end expense modal -->
    <!-- income modal start -->
    <div id="income-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">{{ __('Add Income') }}</h5>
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
            {!! Form::open(['route' => 'incomes.store', 'method' => 'post']) !!}
            <?php
            $lims_income_category_list = DB::table('income_categories')->where('is_active', true)->get();
            if (Auth::user()->role_id > 2)
              $lims_warehouse_list = DB::table('warehouses')->where([
                ['is_active', true],
                ['id', Auth::user()->warehouse_id]
              ])->get();
            else
              $lims_warehouse_list = DB::table('warehouses')->where('is_active', true)->get();
            $lims_account_list = \App\Models\Account::where('is_active', true)->get();
            ?>
            <div class="row">
              <div class="col-md-6 form-group">
                <label class="income-date-label">{{ __('Date') }}</label>
                <div class="income-date-input-wrapper">
                  <input type="text" name="created_at" class="form-control date income-date-input" placeholder="{{__('db.Choose date')}}" />
                  <span class="income-date-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6.25278 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M13.756 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M2.50122 7.92075H17.5075" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      <rect x="2.50122" y="3.75195" width="15.0062" height="13.7557" rx="3" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="col-md-6 form-group">
                <label class="income-category-label">{{ __('Income Category') }} *</label>
                <div class="income-category-wrapper">
                  <select name="income_category_id" class="selectpicker form-control income-category-select" required data-live-search="true" data-live-search-style="begins" title="Select category ...">
                    @foreach($lims_income_category_list as $income_category)
                    <option value="{{$income_category->id}}">{{$income_category->name . ' (' . $income_category->code. ')'}}</option>
                    @endforeach
                  </select>
                  <span class="income-category-arrow">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="col-md-6 form-group">
                <label class="income-warehouse-label">{{ __('Warehouse') }} *</label>
                <div class="income-warehouse-wrapper">
                  <select name="warehouse_id" class="selectpicker form-control income-warehouse-select" required data-live-search="true" data-live-search-style="begins" title="Select warehouse ...">
                    @foreach($lims_warehouse_list as $warehouse)
                    <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                    @endforeach
                  </select>
                  <span class="income-warehouse-arrow">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="col-md-6 form-group">
                <label class="income-amount-label">{{ __('Income Amount') }} *</label>
                <input type="number" name="amount" step="any" required class="form-control income-amount-input">
              </div>
              <div class="col-md-6 form-group">
                <label class="income-account-label"> {{ __('Account') }}</label>
                <div class="income-account-wrapper">
                  <select class="form-control selectpicker income-account-select" name="account_id" title="Select account ...">
                    @foreach($lims_account_list as $account)
                    @if($account->is_default)
                    <option selected value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                    @else
                    <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                    @endif
                    @endforeach
                  </select>
                  <span class="income-account-arrow">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="income-note-label">{{ __('Note') }}</label>
              <textarea name="note" rows="3" class="form-control income-note-input"></textarea>
            </div>
            <div class="form-group income-submit-container">
              <button type="submit" class="btn btn-primary income-submit-btn">{{ __('Add New Income') }}</button>
            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
    <!-- income modal end -->

    <!-- sale return modal -->
    <div id="add-sale-return" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          {!! Form::open(['route' => 'return-sale.create', 'method' => 'get']) !!}
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">Add Sale Return</h5>
            <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
          </div>
          <div class="modal-body">
            <p class="italic"><small>{{ __('The field labels marked with * are required input fields') }}.</small></p>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>{{ __('Sale Reference') }} *</label>
                  <input type="text" name="reference_no" class="form-control">
                </div>
              </div>
            </div>
            {{Form::submit('Submit', ['class' => 'btn btn-primary'])}}
          </div>
          {!! Form::close() !!}
        </div>
      </div>
    </div>
    <!-- end sale return modal -->

    <!-- purchase return modal -->
    <div id="add-purchase-return" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          {!! Form::open(['route' => 'return-purchase.create', 'method' => 'get']) !!}
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">Add Purchase Return</h5>
            <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
          </div>
          <div class="modal-body">
            <p class="italic"><small>{{ __('The field labels marked with * are required input fields') }}.</small></p>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>{{ __('Purchase Reference') }} *</label>
                  <input type="text" name="reference_no" class="form-control">
                </div>
              </div>
            </div>
            {{Form::submit('Submit', ['class' => 'btn btn-primary'])}}
          </div>
          {!! Form::close() !!}
        </div>
      </div>
    </div>
    <!-- end purchase return modal -->

    <!-- account modal -->
    <div id="account-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">{{ __('Add Account') }}</h5>
            <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
          </div>
          <div class="modal-body">
            <p class="italic"><small>{{ __('The field labels marked with * are required input fields') }}.</small></p>
            {!! Form::open(['route' => 'accounts.store', 'method' => 'post']) !!}
            <div class="form-group">
              <label>{{ __('Account No') }} *</label>
              <input type="text" name="account_no" required class="form-control">
            </div>
            <div class="form-group">
              <label>{{ __('name') }} *</label>
              <input type="text" name="name" required class="form-control">
            </div>
            <div class="form-group">
              <label>{{ __('Initial Balance') }}</label>
              <input type="number" name="initial_balance" step="any" class="form-control">
            </div>
            <div class="form-group">
              <label>{{ __('Note') }}</label>
              <textarea name="note" rows="3" class="form-control"></textarea>
            </div>
            <div class="form-group">
              <button type="submit" class="btn btn-primary">{{ __('submit') }}</button>
            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
    <!-- end account modal -->

    <!-- account statement modal -->
    <div id="account-statement-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">{{ __('Account Statement') }}</h5>
            <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
          </div>
          <div class="modal-body">
            <p class="italic"><small>{{ __('The field labels marked with * are required input fields') }}.</small></p>
            {!! Form::open(['route' => 'accounts.statement', 'method' => 'post']) !!}
            <div class="row">
              <div class="col-md-6 form-group">
                <label> {{ __('Account') }}</label>
                <select class="form-control selectpicker" name="account_id">
                  @foreach($lims_account_list as $account)
                  <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6 form-group">
                <label> {{ __('Type') }}</label>
                <select class="form-control selectpicker" name="type">
                  <option value="0">{{ __('All') }}</option>
                  <option value="1">{{ __('Debit') }}</option>
                  <option value="2">{{ __('Credit') }}</option>
                </select>
              </div>
              <div class="col-md-12 form-group">
                <label>{{ __('Choose Your Date') }}</label>
                <div class="input-group">
                  <input type="text" class="account-statement-daterangepicker-field form-control" required />
                  <input type="hidden" name="start_date" />
                  <input type="hidden" name="end_date" />
                </div>
              </div>
            </div>
            <div class="form-group">
              <button type="submit" class="btn btn-primary">{{ __('submit') }}</button>
            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
    <!-- end account statement modal -->

    <!-- warehouse modal -->
    <div id="warehouse-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">{{ __('Warehouse Report') }}</h5>
            <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
          </div>
          <div class="modal-body">
            <p class="italic"><small>{{ __('The field labels marked with * are required input fields') }}.</small></p>
            {!! Form::open(['route' => 'report.warehouse', 'method' => 'post']) !!}

            <div class="form-group">
              <label>{{ __('Warehouse') }} *</label>
              <select name="warehouse_id" class="selectpicker form-control" required data-live-search="true" id="warehouse-id" data-live-search-style="begins" title="Select warehouse...">
                @foreach($lims_warehouse_list as $warehouse)
                <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                @endforeach
              </select>
            </div>

            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
            <input type="hidden" name="end_date" value="{{date('Y-m-d') }}" />

            <div class="form-group">
              <button type="submit" class="btn btn-primary">{{ __('submit') }}</button>
            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
    <!-- end warehouse modal -->



    <!-- biller modal -->
    <div id="biller-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">{{ __('Biller Report') }}</h5>
            <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
          </div>
          <div class="modal-body">
            <p class="italic"><small>{{ __('The field labels marked with * are required input fields') }}.</small></p>
            {!! Form::open(['route' => 'report.biller', 'method' => 'post']) !!}
            <?php
            $lims_biller_list = DB::table('billers')->where('is_active', true)->get();
            ?>
            <div class="form-group">
              <label>{{ __('Biller') }} *</label>
              <select name="biller_id" class="selectpicker form-control" required data-live-search="true" id="user-id" data-live-search-style="begins" title="Select biller...">
                @foreach($lims_biller_list as $biller)
                <option value="{{$biller->id}}">{{$biller->name . ' (' . $biller->phone_number. ')'}}</option>
                @endforeach
              </select>
            </div>

            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
            <input type="hidden" name="end_date" value="{{date('Y-m-d') }}" />

            <div class="form-group">
              <button type="submit" class="btn btn-primary">{{ __('submit') }}</button>
            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
    <!-- end biller modal -->



    <!-- customer group modal -->
    <div id="customer-group-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
      <div role="document" class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="exampleModalLabel" class="modal-title">{{ __('Customer Group Report') }}</h5>
            <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
          </div>
          <div class="modal-body">
            <p class="italic"><small>{{ __('The field labels marked with * are required input fields') }}.</small></p>
            {!! Form::open(['route' => 'report.customer_group', 'method' => 'post']) !!}
            <?php
            $lims_customer_group_list = DB::table('customer_groups')->where('is_active', true)->get();
            ?>
            <div class="form-group">
              <label>{{ __('Customer Group') }} *</label>
              <select name="customer_group_id" class="selectpicker form-control" required data-live-search="true" id="customer-group-id" data-live-search-style="begins" title="Select customer group...">
                @foreach($lims_customer_group_list as $customer_group)
                <option value="{{$customer_group->id}}">{{$customer_group->name}}</option>
                @endforeach
              </select>
            </div>

            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}" />
            <input type="hidden" name="end_date" value="{{date('Y-m-d') }}" />

            <div class="form-group">
              <button type="submit" class="btn btn-primary">{{ __('submit') }}</button>
            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
    <!-- end customer group modal -->


  </div>
  @if(!config('database.connections.saleprosaas_landlord'))
  <script type="text/javascript" src="<?php echo asset('vendor/jquery/jquery.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/jquery/jquery-ui.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/jquery/bootstrap-datepicker.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/jquery/jquery.timepicker.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/popper.js/umd/popper.min.js') ?>">
  </script>
  <script type="text/javascript" src="<?php echo asset('vendor/bootstrap/js/bootstrap.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/bootstrap-toggle/js/bootstrap-toggle.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/bootstrap/js/bootstrap-select.min.js') ?>"></script>
  @if(Route::current()->getName() == 'sale.pos')
  <script type="text/javascript" src="<?php echo asset('vendor/keyboard/js/jquery.keyboard.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/keyboard/js/jquery.keyboard.extension-autocomplete.js') ?>"></script>
  @endif
  <script type="text/javascript" src="<?php echo asset('js/grasp_mobile_progress_circle-1.0.0.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/jquery.cookie/jquery.cookie.js') ?>">
  </script>
  <script type="text/javascript" src="<?php echo asset('vendor/chart.js/Chart.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('js/charts-custom.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/jquery-validation/jquery.validate.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js') ?>"></script>
  @if( Config::get('app.locale') == 'ar' || $general_setting->is_rtl)
  <script type="text/javascript" src="<?php echo asset('js/front_rtl.js') ?>"></script>
  @else
  <script type="text/javascript" src="<?php echo asset('js/front.js') ?>"></script>
  @endif
  <script type="text/javascript" src="<?php echo asset('js/table-action-menu.js') ?>"></script>

  @if(Route::current()->getName() != '/')
  <script type="text/javascript" src="<?php echo asset('vendor/daterange/js/moment.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/daterange/js/knockout-3.4.2.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/daterange/js/daterangepicker.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/tinymce/js/tinymce/tinymce.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('js/dropzone.js') ?>"></script>

  <!-- table sorter js-->
  @if( Config::get('app.locale') == 'ar')
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/pdfmake_arabic.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/vfs_fonts_arabic.js') ?>"></script>
  @else
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/pdfmake.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/vfs_fonts.js') ?>"></script>
  @endif
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/jquery.dataTables.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/dataTables.bootstrap4.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/dataTables.buttons.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/jszip.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/buttons.bootstrap4.min.js') ?>">
    ">
  </script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/buttons.colVis.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/buttons.html5.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/buttons.printnew.js') ?>"></script>

  <script type="text/javascript" src="<?php echo asset('vendor/datatable/sum().js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/datatable/dataTables.checkboxes.min.js') ?>"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.1.6/js/dataTables.fixedHeader.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>
  @endif
  @else
  <script type="text/javascript" src="<?php echo asset('../../vendor/jquery/jquery.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/jquery/jquery-ui.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/jquery/bootstrap-datepicker.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/jquery/jquery.timepicker.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/popper.js/umd/popper.min.js') ?>">
  </script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/bootstrap/js/bootstrap.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/bootstrap-toggle/js/bootstrap-toggle.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/bootstrap/js/bootstrap-select.min.js') ?>"></script>

  <script type="text/javascript" src="<?php echo asset('../../js/grasp_mobile_progress_circle-1.0.0.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/jquery.cookie/jquery.cookie.js') ?>">
  </script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/chart.js/Chart.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../js/charts-custom.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/jquery-validation/jquery.validate.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js') ?>"></script>
  @if( Config::get('app.locale') == 'ar' || $general_setting->is_rtl)
  <script type="text/javascript" src="<?php echo asset('../../js/front_rtl.js') ?>"></script>
  @else
  <script type="text/javascript" src="<?php echo asset('../../js/front.js') ?>"></script>
  @endif
  <script type="text/javascript" src="<?php echo asset('../../js/table-action-menu.js') ?>"></script>

  @if(Route::current()->getName() != '/')
  <script type="text/javascript" src="<?php echo asset('../../vendor/daterange/js/moment.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/daterange/js/knockout-3.4.2.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/daterange/js/daterangepicker.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/tinymce/js/tinymce/tinymce.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../js/dropzone.js') ?>"></script>

  <!-- table sorter js-->
  @if( Config::get('app.locale') == 'ar')
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/pdfmake_arabic.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/vfs_fonts_arabic.js') ?>"></script>
  @else
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/pdfmake.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/vfs_fonts.js') ?>"></script>
  @endif
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/jquery.dataTables.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/dataTables.bootstrap4.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/dataTables.buttons.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/jszip.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/buttons.bootstrap4.min.js') ?>">
    ">
  </script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/buttons.colVis.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/buttons.html5.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/buttons.printnew.js') ?>"></script>

  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/sum().js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('../../vendor/datatable/dataTables.checkboxes.min.js') ?>"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.1.6/js/dataTables.fixedHeader.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>

  <script type="text/javascript" src="{{ asset('js/barcode-qrcode-scanner_plugin.js') }}"></script>
  
  @endif
  @endif
  @stack('scripts')

  <script type="text/javascript">
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    var theme = <?php echo json_encode($theme); ?>;
    if (theme == 'dark') {
      $('body').addClass('dark-mode');
      $('#switch-theme i').addClass('dripicons-brightness-low');
    } else {
      $('body').removeClass('dark-mode');
      $('#switch-theme i').addClass('dripicons-brightness-max');
    }
    $('#switch-theme').click(function() {
      if (theme == 'light') {
        theme = 'dark';
        var url = <?php echo json_encode(route('switchTheme', 'dark')); ?>;
        $('body').addClass('dark-mode');
        $('#switch-theme i').addClass('dripicons-brightness-low');
      } else {
        theme = 'light';
        var url = <?php echo json_encode(route('switchTheme', 'light')); ?>;
        $('body').removeClass('dark-mode');
        $('#switch-theme i').addClass('dripicons-brightness-max');
      }

      $.get(url, function(data) {
        console.log('theme changed to ' + theme);
      });
    });

    var alert_product = <?php echo json_encode($alert_product) ?>;

    @if(request()->get('mobile_app'))
    // Preserve mobile_app param when navigating within wallet pages (embedded in mobile app)
    $(document).on('click', 'a[href]', function(e) {
      var href = $(this).attr('href');
      if (href && href.indexOf('javascript:') !== 0 && href.indexOf('#') !== 0) {
        try {
          var url = new URL(href, window.location.origin);
          if (url.origin === window.location.origin && !url.searchParams.has('mobile_app')) {
            url.searchParams.set('mobile_app', '1');
            e.preventDefault();
            window.location.href = url.pathname + (url.searchParams.toString() ? '?' + url.searchParams.toString() : '');
          }
        } catch (err) {}
      }
    });
    // Add mobile_app to form submissions (GET forms)
    $(document).on('submit', 'form[method="get"]', function() {
      if (!$(this).find('input[name="mobile_app"]').length) {
        $(this).append('<input type="hidden" name="mobile_app" value="1">');
      }
    });
    @endif

    if ($(window).outerWidth() > 1210) {
      $('nav.side-navbar').removeClass('shrink');
    }

    /**
     * Global Page Loading System
     *
     * This system shows a full-page loading overlay until all required components are ready.
     * Usage:
     *
     * 1. In your page's document ready:
     *    PageLoader.requireComponents(['component-name-1', 'component-name-2']);
     *    PageLoader.pageReady();
     *
     * 2. When each component is ready (e.g., DataTable loaded):
     *    PageLoader.componentReady('component-name-1');
     *
     * 3. For AJAX operations that should show loading:
     *    PageLoader.showLoader();
     *    // ... do AJAX ...
     *    PageLoader.hideLoader();
     */
    window.PageLoader = {
      isReady: false,
      componentsReady: [],
      requiredComponents: [],

      // Register required components for this page
      requireComponents: function(components) {
        this.requiredComponents = components;
        this.checkAllReady();
      },

      // Register a component as ready
      componentReady: function(componentName) {
        if (this.componentsReady.indexOf(componentName) === -1) {
          this.componentsReady.push(componentName);
        }
        this.checkAllReady();
      },

      // Check if all components are ready
      checkAllReady: function() {
        if (this.isReady) {
          // If no specific components are required, just show the page
          if (this.requiredComponents.length === 0) {
            this.hideLoader();
            return;
          }

          // Check if all required components are ready
          const allReady = this.requiredComponents.every(component =>
            this.componentsReady.indexOf(component) !== -1
          );

          if (allReady) {
            // Add a small delay to ensure smooth transition
            setTimeout(() => {
              this.hideLoader();
            }, 300);
          }
        }
      },

      // Mark the page as ready to be shown
      pageReady: function() {
        this.isReady = true;
        this.checkAllReady();
      },

      // Hide the loader and show content
      hideLoader: function() {
        const loader = document.getElementById("full-page-loader");
        const content = document.getElementById("content");

        if (loader) {
          loader.classList.add('hidden');
        }

        if (content) {
          content.style.display = "block";
        }

        // Trigger a custom event for pages to listen to
        document.dispatchEvent(new CustomEvent('pageLoaderHidden'));
      },

      // Show loader again (useful for AJAX operations)
      showLoader: function() {
        const loader = document.getElementById("full-page-loader");
        if (loader) {
          loader.classList.remove('hidden');
        }
      },

      // Utility function to initialize DataTable with loading integration
      initDataTable: function(selector, options, componentName) {
        // Add initComplete callback if not already present
        if (!options.initComplete) {
          options.initComplete = function() {
            // Signal that this DataTable is ready
            PageLoader.componentReady(componentName);
          };
        } else {
          // Wrap existing initComplete
          const originalInitComplete = options.initComplete;
          options.initComplete = function() {
            originalInitComplete.call(this);
            PageLoader.componentReady(componentName);
          };
        }

        return $(selector).DataTable(options);
      }
    };

    // Legacy function for backward compatibility
    function myFunction() {
      // Initialize the page loader
      setTimeout(() => {
        PageLoader.pageReady();
      }, 100);
    }

    // Legacy showPage function for backward compatibility
    function showPage() {
      PageLoader.hideLoader();
    }

    $("div.alert").delay(4000);

    function confirmDelete() {
      if (confirm("Are you sure want to delete?")) {
        return true;
      }
      return false;
    }

    // Notification icon click handler - wrapped in document ready
    $(document).ready(function() {
      $(document).on("click", "#notification-icon > a", function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const $notificationIcon = $('#notification-icon');
        const $dropdown = $notificationIcon.find('.right-sidebar');
        const wasActive = $notificationIcon.hasClass("active");
        
        $notificationIcon.toggleClass("active");
        
        const $badge = $notificationIcon.find(".notification-number");
        if ($notificationIcon.hasClass("active") && !wasActive && $badge.length && parseInt($badge.text()) > 0) {
          $.get('notifications/mark-as-read', function(data) {
            // After marking user notifications as read, the badge should only show alert_product count
            if (alert_product > 0) {
              $badge.text(alert_product);
            } else {
              $badge.hide();
            }
          });
        }
      });

      // Close notification dropdown when clicking outside
      $(document).on("click", function(e) {
        if (!$(e.target).closest("#notification-icon").length) {
          $("#notification-icon").removeClass("active");
        }
      });
      
      // Prevent dropdown from closing when clicking inside it
      $(document).on("click", "#notification-icon .right-sidebar", function(e) {
        e.stopPropagation();
      });
    });

    $("a#add-expense").click(function(e) {
      e.preventDefault();
      $('#expense-modal').modal();
    });

    $("a#add-income").click(function(e) {
      e.preventDefault();
      $('#income-modal').modal();
    });

    $("a#send-notification").click(function(e) {
      e.preventDefault();
      $('#notification-modal').modal();
    });

    $("a#add-account").click(function(e) {
      e.preventDefault();
      $('#account-modal').modal();
    });

    $("a#account-statement").click(function(e) {
      e.preventDefault();
      $('#account-statement-modal').modal();
    });

    $("a#profitLoss-link").click(function(e) {
      e.preventDefault();
      $("#profitLoss-report-form").submit();
    });

    $("a#report-link").click(function(e) {
      e.preventDefault();
      $("#product-report-form").submit();
    });

    $("a#purchase-report-link").click(function(e) {
      e.preventDefault();
      $("#purchase-report-form").submit();
    });

    $("a#sale-report-link").click(function(e) {
      e.preventDefault();
      $("#sale-report-form").submit();
    });
    $("a#sale-report-chart-link").click(function(e) {
      e.preventDefault();
      $("#sale-report-chart-form").submit();
    });

    $("a#payment-report-link").click(function(e) {
      e.preventDefault();
      $("#payment-report-form").submit();
    });

    $("a#warehouse-report-link").click(function(e) {
      e.preventDefault();
      $('#warehouse-modal').modal();
    });



    $("a#biller-report-link").click(function(e) {
      e.preventDefault();
      $('#biller-modal').modal();
    });


    $("a#customer-group-report-link").click(function(e) {
      e.preventDefault();
      $('#customer-group-modal').modal();
    });



    $("a#due-report-link").click(function(e) {
      e.preventDefault();
      $("#customer-due-report-form").submit();
    });

    $("a#supplier-due-report-link").click(function(e) {
      e.preventDefault();
      $("#supplier-due-report-form").submit();
    });

    $(".account-statement-daterangepicker-field").daterangepicker({
      callback: function(startDate, endDate, period) {
        var start_date = startDate.format('YYYY-MM-DD');
        var end_date = endDate.format('YYYY-MM-DD');
        var title = start_date + ' To ' + end_date;
        $(this).val(title);
        $('#account-statement-modal input[name="start_date"]').val(start_date);
        $('#account-statement-modal input[name="end_date"]').val(end_date);
      }
    });

    // Global Image Error Handler for Tillmate Placeholder
    document.addEventListener('error', function (event) {
        if (event.target.tagName.toLowerCase() === 'img') {
            const placeholder = '{{url("images/tillmate_placeholder_v2.svg")}}';
            // Check if we already tried setting the placeholder to avoid infinite loop
            if (event.target.src !== placeholder) {
                event.target.src = placeholder;
            }
        }
    }, true);

    $('.date').datepicker({
      format: "dd-mm-yyyy",
      autoclose: true,
      todayHighlight: true
    });

    $('.selectpicker').selectpicker({
      style: 'btn-link',
    });


    setInterval(function() {
      $.ajax({
        url: "{{route('session') }}",
        type: "POST",
        success: function(response) {
          //alert('session alive');
        },
      });
    }, 5000);
    
    // Trial Banner Dismissal
    function dismissTrialBanner() {
        var banner = document.getElementById('trialBanner');
        if (banner) {
            banner.style.display = 'none';
            localStorage.setItem('trialBannerDismissed', 'true');
        }
    }

    // Check if banner was previously dismissed
    $(document).ready(function() {
        var banner = document.getElementById('trialBanner');
        if (banner && localStorage.getItem('trialBannerDismissed') === 'true') {
            banner.style.display = 'none';
        }
    });

    // Mobile sidebar toggle (sidebar auto-hides below 1210px)
    $(function() {
      // Initialize: ensure sidebar is closed on page load
      if ($(window).width() <= 1210) {
        $('nav.side-navbar').removeClass('mobile-open');
        $('body').removeClass('sidebar-open');
      }

      function closeMobileSidebar() {
        $('nav.side-navbar').removeClass('mobile-open');
        $('body').removeClass('sidebar-open');
        // Also remove shrink class if it exists (from front.js)
        $('nav.side-navbar').removeClass('shrink');
      }

      function openMobileSidebar() {
        $('nav.side-navbar').addClass('mobile-open');
        $('body').addClass('sidebar-open');
        // Remove shrink class to ensure sidebar is visible
        $('nav.side-navbar').removeClass('shrink');
      }

      // Add close button to sidebar on mobile if it doesn't exist
      function ensureCloseButton() {
        if ($(window).width() <= 1210) {
          // Remove any existing close buttons first to avoid duplicates
          $('nav.side-navbar .close').remove();
          // Add our close button at the top of the sidebar
          $('nav.side-navbar').prepend('<span class="close mobile-sidebar-close" style="position: absolute; top: 16px; right: 16px; z-index: 10; cursor: pointer; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; background: #fff; border: 1px solid #e8e8e9; border-radius: 8px; color: #030712; transition: all 0.2s ease;"><i class="dripicons-cross" style="margin: auto"></i></span>');
        }
      }

      // Initial check after a short delay to ensure DOM is ready
      setTimeout(function() {
        ensureCloseButton();
      }, 100);

      $('#toggle-btn').on('click.mobileSidebar', function(e) {
        if ($(window).width() <= 1210) {
          e.preventDefault();
          e.stopImmediatePropagation();
          
          // Toggle sidebar
          if ($('nav.side-navbar').hasClass('mobile-open')) {
            closeMobileSidebar();
          } else {
            openMobileSidebar();
            // Ensure close button exists when opening
            setTimeout(function() {
              ensureCloseButton();
            }, 50);
          }
        }
      });

      // Handle close button click - use higher priority with namespace
      $(document).off('click', 'nav.side-navbar .close.mobile-sidebar-close');
      $(document).on('click.mobileSidebarClose', 'nav.side-navbar .close.mobile-sidebar-close', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        closeMobileSidebar();
        return false;
      });

      // Also handle any close button (for compatibility)
      $(document).on('click.mobileSidebarClose', 'nav.side-navbar .close', function(e) {
        if ($(window).width() <= 1210) {
          e.preventDefault();
          e.stopPropagation();
          e.stopImmediatePropagation();
          closeMobileSidebar();
          return false;
        }
      });

      $('.sidebar-backdrop').on('click', function() {
        closeMobileSidebar();
      });

      $(window).on('resize.mobileSidebar', function() {
        if ($(window).width() > 1210) {
          closeMobileSidebar();
          $('nav.side-navbar .close.mobile-sidebar-close').remove();
        } else {
          ensureCloseButton();
        }
      });
    });
    
    // Shared Mobile Bottom Sheet Functions
    function openMobileBottomSheet(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeMobileBottomSheet(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }
    
    function isMobile() {
        return window.innerWidth <= 768;
    }
    
    // Initialize mobile bottom sheet event handlers
    $(document).ready(function() {
        // Close mobile bottom sheets when clicking overlay or close button
        $(document).on('click', '.mobile-bottom-sheet-overlay, .mobile-bottom-sheet-close', function() {
            const modal = $(this).closest('.mobile-bottom-sheet');
            if (modal.length) {
                closeMobileBottomSheet(modal.attr('id'));
            }
        });
        
        // Prevent closing when clicking on content (but allow button clicks)
        $(document).on('click', '.mobile-bottom-sheet-content', function(e) {
            if (!$(e.target).closest('button').length) {
                e.stopPropagation();
            }
        });
    });
  </script>

  @if(isset($subscriptionExpired) && $subscriptionExpired)
  <div id="subscription-expired-overlay"></div>
  <script>
    $(document).ready(function() {
        $('a:not(#tab-content-subscriptions a):not(.subscription-expired-banner-wrap a)').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        });

        $(document).on('submit', 'form:not(#tab-content-subscriptions form)', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        });

        history.pushState(null, '', location.href);
        $(window).on('popstate', function() {
            history.pushState(null, '', location.href);
        });
    });
  </script>
  @endif
</body>

</html>
