<!DOCTYPE html>
<html dir="ltr" lang="en-US">

<head>
    <!-- Metas -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <meta name="author" content="{{$general_setting->developed_by}}" /> -->
    <meta name="csrf-token" content="CmSeExxpkZmScDB9ArBZKMGKAyzPqnxEriplXWrS">
    <link rel="icon" type="image/png" href="{{url('landlord/images/logo', $general_setting->site_logo)}}" />
    <!-- Document Title -->
    <title>Tillmate</title>
    <!-- Links -->
    <meta name="description" content="Tillmate" />
    <meta property="og:url" content="{{url()->full()}}" />
    <meta property="og:title" content="Tillmate" />
    <meta property="og:description" content="Tillmate" />
    <meta property="og:image" content="{{url('/landlord/images/og-image')}}/tillmate-icon.png" />

    <!-- Bootstrap CSS -->
    <link href="{{url('/')}}/landlord/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS-->
    <link rel="preload" href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet"></noscript>

    <!-- Plugins CSS -->
    <link rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'" href="{{url('/')}}/landlord/css/plugins.css">
    <noscript>
        <link rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'" href="{{url('/')}}/landlord/css/plugins.css">
    </noscript>

    <!-- common style CSS -->
    <link id="switch-style" href="{{url('/')}}/landlord/css/common-style-light.css" rel="stylesheet">

    <!-- google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;700&family=Poppins:wght@400;500;700&family=Instrument+Sans:wght@400;500&family=Plus+Jakarta+Sans:wght@500&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @if(isset($general_setting->fb_pixel_script))
    {!!$general_setting->fb_pixel_script!!}
    @endif

    <style>
    /* Smooth scrolling for anchor links */
    html {
        scroll-behavior: smooth;
    }
    
    @media (max-width: 767px) {
        .logo img {
            width: 300px !important;
            height: auto !important;
        }
        
        /* ===== HERO SECTION MOBILE OPTIMIZATION ===== */
        .hero {
            min-height: auto !important;
            padding-top: 40px !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
            padding-bottom: 40px !important;
            border-radius: 16px !important;
        }
        
        /* Hero container - make responsive */
        .hero > div[style*="width: 1392px"] {
            width: 100% !important;
            max-width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        /* Hero text container - make responsive */
        .hero-text {
            height: auto !important;
            margin-top: 20px !important;
            gap: 24px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        /* Hero text inner container */
        .hero-text > div[style*="width: 1200px"] {
            width: 100% !important;
            max-width: 100% !important;
            gap: 20px !important;
        }
        
        /* Hero badge - scale down */
        .hero-text div[style*="padding-left: 16px"][style*="padding-right: 16px"] {
            padding-left: 12px !important;
            padding-right: 12px !important;
            padding-top: 6px !important;
            padding-bottom: 6px !important;
            font-size: 12px !important;
            line-height: 18px !important;
        }
        
        /* Hero heading - scale down from 70px */
        .hero-text div[style*="font-size: 70px"] {
            font-size: 32px !important;
            line-height: 38px !important;
            letter-spacing: -0.5px !important;
        }
        
        /* Hero description - scale down */
        .hero-text div[style*="width: 912px"][style*="font-size: 20px"] {
            width: 100% !important;
            max-width: 100% !important;
            font-size: 16px !important;
            line-height: 24px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        /* Hero CTA button */
        .hero-text .button {
            padding: 12px 24px !important;
            font-size: 14px !important;
            line-height: 20px !important;
            width: 100% !important;
            max-width: 280px !important;
        }
        
        /* Hero image container - make responsive */
        .hero-text > div[style*="margin-top: 110px"] {
            margin-top: 40px !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        
        /* Hero image wrapper */
        .hero-text > div[style*="margin-top: 110px"] > div[style*="width: 1128px"] {
            width: 100% !important;
            max-width: 100% !important;
            height: auto !important;
            border-radius: 8px !important;
            border: 6px solid rgba(255, 255, 255, 0.14) !important;
        }
        
        /* Hero image inner container */
        .hero-text > div[style*="margin-top: 110px"] > div > div[style*="padding: 8px"] {
            padding: 4px !important;
        }
        
        /* Hero image browser bar */
        .hero-text > div[style*="margin-top: 110px"] > div > div > div[style*="width: 1128.09px"] {
            width: 100% !important;
            height: 35px !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
        }
        
        /* Browser bar icons */
        .hero-text svg[width="46"][height="11"] {
            width: 35px !important;
            height: 8px !important;
        }
        
        .hero-text svg[width="22"][height="22"] {
            width: 16px !important;
            height: 16px !important;
        }
        
        /* Browser URL bar */
        .hero-text div[style*="width: 437.66px"] {
            width: 180px !important;
            height: 20px !important;
        }
        
        .hero-text div[style*="width: 437.66px"] span {
            font-size: 9px !important;
        }
        
        /* Hero image itself */
        .hero-text div[style*="width: 1120px"][style*="height: 700px"] {
            width: 100% !important;
            height: auto !important;
            min-height: 200px !important;
            aspect-ratio: 8/5 !important;
            object-fit: cover !important;
            background-size: cover !important;
            background-position: center center !important;
            background-repeat: no-repeat !important;
        }
        
        /* Hero blur effects - reduce size and opacity for mobile */
        .hero > div[style*="position: absolute"][style*="filter: blur(100px)"] {
            opacity: 0.5 !important;
        }
        
        .hero > div[style*="width: 1847.928px"] {
            width: 400px !important;
            height: 200px !important;
            top: 50px !important;
            left: -100px !important;
        }
        
        .hero > div[style*="width: 2072.799px"]:first-of-type {
            width: 300px !important;
            height: 200px !important;
            bottom: 50px !important;
            right: -100px !important;
        }
        
        .hero > div[style*="width: 2072.799px"]:last-of-type {
            width: 300px !important;
            height: 150px !important;
            bottom: 100px !important;
        }
        
        /* Hero gradient fade */
        .hero > div[style*="bottom: -50px"][style*="height: 350px"] {
            height: 200px !important;
            bottom: -30px !important;
        }
        
        /* ===== FEATURES SECTION MOBILE OPTIMIZATION ===== */
        section[style*="padding-top: 100px"][style*="margin-top: -200px"] {
            padding-top: 60px !important;
            margin-top: -100px !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
        
        /* Features header */
        section[style*="padding-top: 100px"] > div[style*="width: 537px"] {
            width: 100% !important;
            max-width: 100% !important;
            margin-bottom: 40px !important;
            gap: 12px !important;
        }
        
        /* Features badge */
        section[style*="padding-top: 100px"] > div > div[style*="padding-left: 16px"] {
            padding-left: 12px !important;
            padding-right: 12px !important;
            padding-top: 6px !important;
            padding-bottom: 6px !important;
            font-size: 12px !important;
        }
        
        /* Features heading */
        section[style*="padding-top: 100px"] > div > div[style*="font-size: 34px"] {
            font-size: 24px !important;
            line-height: 30px !important;
        }
        
        /* Features description */
        section[style*="padding-top: 100px"] > div > div[style*="font-size: 20px"][style*="opacity: 0.75"] {
            font-size: 16px !important;
            line-height: 24px !important;
        }
        
        /* Features cards grid */
        section[style*="padding-top: 100px"] > div[style*="max-width: 1200px"] {
            gap: 16px !important;
        }
        
        /* Feature cards row - stack vertically */
        section[style*="padding-top: 100px"] > div > div[style*="justify-content: flex-start"] {
            flex-direction: column !important;
            gap: 16px !important;
        }
        
        /* Feature cards - full width on mobile */
        section[style*="padding-top: 100px"] > div > div > div[style*="flex: 1 1 0"],
        section[style*="padding-top: 100px"] > div > div > div[style*="width: 373px"] {
            width: 100% !important;
            flex: none !important;
            padding: 24px !important;
            gap: 24px !important;
        }
        
        /* Feature card icons */
        section[style*="padding-top: 100px"] > div > div > div > div[style*="width: 120px"] {
            width: 80px !important;
            height: 80px !important;
        }
        
        /* Feature card titles */
        section[style*="padding-top: 100px"] > div > div > div > div[style*="width: 270px"] {
            width: 100% !important;
            gap: 12px !important;
        }
        
        section[style*="padding-top: 100px"] > div > div > div > div > div[style*="font-size: 28px"] {
            font-size: 20px !important;
            line-height: 26px !important;
        }
        
        section[style*="padding-top: 100px"] > div > div > div > div > div[style*="font-size: 16px"][style*="color: #7C7C7C"] {
            font-size: 14px !important;
            line-height: 20px !important;
        }
        
        /* ===== TESTIMONIALS SECTION MOBILE OPTIMIZATION ===== */
        div[style*="padding-left: 120px"][style*="padding-right: 120px"][style*="padding-top: 100px"] {
            padding-left: 20px !important;
            padding-right: 20px !important;
            padding-top: 60px !important;
            padding-bottom: 60px !important;
            gap: 40px !important;
        }
        
        /* Testimonials header row */
        div[style*="padding-left: 120px"] > div[style*="justify-content: space-between"] {
            flex-direction: column !important;
            gap: 24px !important;
        }
        
        /* Testimonials heading */
        div[style*="padding-left: 120px"] > div > div[style*="width: 549px"] {
            width: 100% !important;
            font-size: 24px !important;
            line-height: 30px !important;
        }
        
        /* Testimonials description */
        div[style*="padding-left: 120px"] > div > div[style*="width: 464px"] {
            width: 100% !important;
            font-size: 16px !important;
            line-height: 24px !important;
        }
        
        /* Testimonials cards container */
        div[style*="padding-left: 120px"] > div[style*="width: 1072px"] {
            width: 100% !important;
            height: auto !important;
            position: relative !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 16px !important;
        }
        
        /* Testimonials cards - stack vertically */
        div[style*="padding-left: 120px"] > div > div[style*="position: absolute"] {
            position: relative !important;
            width: 100% !important;
            height: auto !important;
            left: auto !important;
            top: auto !important;
            margin-bottom: 0 !important;
        }
        
        /* Testimonials card content */
        div[style*="padding-left: 120px"] > div > div > div[style*="width: 272px"] {
            width: calc(100% - 64px) !important;
        }
        
        div[style*="padding-left: 120px"] > div > div > div > div[style*="font-size: 16.17px"] {
            font-size: 14px !important;
        }
        
        div[style*="padding-left: 120px"] > div > div > div > div[style*="font-size: 14px"][style*="color: #363D4F"] {
            font-size: 13px !important;
            line-height: 20px !important;
        }
        
        /* ===== GENERAL MOBILE OPTIMIZATIONS ===== */
        /* Reduce all large font sizes */
        div[style*="font-size: 34px"]:not(.hero-text):not([style*="padding-top: 100px"]) {
            font-size: 24px !important;
            line-height: 30px !important;
        }
        
        div[style*="font-size: 28px"]:not(.hero-text):not([style*="padding-top: 100px"]) {
            font-size: 20px !important;
            line-height: 26px !important;
        }
        
        div[style*="font-size: 20px"]:not(.hero-text):not([style*="padding-top: 100px"]) {
            font-size: 16px !important;
            line-height: 24px !important;
        }
        
        /* Make all fixed widths responsive */
        div[style*="width: 1200px"],
        div[style*="width: 1128px"],
        div[style*="width: 912px"],
        div[style*="width: 804px"],
        div[style*="width: 537px"],
        div[style*="width: 549px"],
        div[style*="width: 464px"],
        div[style*="width: 1072px"],
        div[style*="width: 373px"],
        div[style*="width: 336px"],
        div[style*="width: 272px"],
        div[style*="width: 270px"] {
            max-width: 100% !important;
        }
        
        /* Reduce padding on mobile */
        div[style*="padding: 40px"] {
            padding: 24px !important;
        }
        
        /* Reduce gaps */
        div[style*="gap: 40px"] {
            gap: 24px !important;
        }
        
        div[style*="gap: 80px"] {
            gap: 40px !important;
        }
        
        /* Mobile Pricing Section - Horizontal Scrollable */
        .pricing-section {
            padding-left: 20px !important;
            padding-right: 20px !important;
            padding-top: 40px !important;
            padding-bottom: 40px !important;
            gap: 40px !important;
            overflow-x: hidden !important;
        }
        
        /* Pricing container - single scroll container for both cards and table */
        .pricing-container {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            margin-left: -20px !important;
            margin-right: -20px !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
            -webkit-overflow-scrolling: touch !important;
            scroll-snap-type: x proximity !important;
            scrollbar-width: thin !important;
        }
        
        .pricing-container::-webkit-scrollbar {
            height: 6px !important;
        }
        
        .pricing-container::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05) !important;
            border-radius: 10px !important;
        }
        
        .pricing-container::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2) !important;
            border-radius: 10px !important;
        }
        
        /* Pricing cards wrapper - no individual scroll */
        .pricing-cards-wrapper {
            width: fit-content !important;
            min-width: 100% !important;
            overflow-x: visible !important;
        }
        
        /* Pricing cards row - no individual scroll, part of container scroll */
        .pricing-cards-row {
            display: flex !important;
            flex-wrap: nowrap !important;
            overflow-x: visible !important;
            overflow-y: visible !important;
            gap: 16px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            padding-bottom: 0 !important;
            width: fit-content !important;
            min-width: 100% !important;
        }
        
        /* "What You Get" column - fixed width, no wrap */
        .pricing-cards-row > div:first-child {
            width: 200px !important;
            min-width: 200px !important;
            max-width: 200px !important;
            flex-shrink: 0 !important;
            margin-bottom: 0 !important;
        }
        
        /* Pricing cards - fixed width, no wrap */
        .pricing-card-wrapper {
            width: 220px !important;
            min-width: 220px !important;
            max-width: 220px !important;
            flex-shrink: 0 !important;
            height: auto !important;
            min-height: 180px !important;
            scroll-snap-align: start !important;
        }
        
        .pricing-card-wrapper > div[style*="width: 270px"] {
            width: 220px !important;
        }
        
        /* Reduce font sizes for mobile */
        .pricing-card-wrapper div[style*="font-size: 28px"] {
            font-size: 20px !important;
            line-height: 24px !important;
        }
        
        .pricing-card-wrapper div[style*="font-size: 14px"] {
            font-size: 12px !important;
            line-height: 18px !important;
        }
        
        .pricing-card-wrapper div[style*="font-size: 12px"] {
            font-size: 11px !important;
        }
        
        .pricing-card-wrapper > div[style*="padding: 32px"] {
            padding: 20px !important;
        }
        
        /* Feature comparison table - no individual scroll, part of container scroll */
        .pricing-features-table {
            overflow-x: visible !important;
            overflow-y: visible !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            width: fit-content !important;
            min-width: 100% !important;
        }
        
        /* Feature table rows - no wrap, part of unified scroll */
        .pricing-features-table > div[style*="gap: 40px"] {
            display: flex !important;
            flex-wrap: nowrap !important;
            gap: 12px !important;
            width: fit-content !important;
            min-width: 100% !important;
        }
        
        /* Feature name column - fixed width */
        .pricing-features-table > div > div[style*="width: 240px"] {
            width: 200px !important;
            min-width: 200px !important;
            max-width: 200px !important;
            flex-shrink: 0 !important;
        }
        
        /* Feature value columns - fixed width */
        .pricing-features-table > div > div[style*="width: 270px"] {
            width: 220px !important;
            min-width: 220px !important;
            max-width: 220px !important;
            flex-shrink: 0 !important;
            scroll-snap-align: start !important;
        }
        
        /* Reduce font sizes in feature table for mobile */
        .pricing-features-table div[style*="font-size: 20px"] {
            font-size: 16px !important;
            line-height: 20px !important;
        }
        
        /* Header section adjustments */
        .pricing-section > div:first-of-type > div[style*="flex-direction: column"] {
            gap: 12px !important;
        }
        
        .pricing-section > div:first-of-type div[style*="font-size: 34px"] {
            font-size: 24px !important;
            line-height: 30px !important;
        }
        
        .pricing-section > div:first-of-type div[style*="width: 804px"] {
            width: 100% !important;
            max-width: 100% !important;
        }
        
        /* Ensure images are responsive */
        img {
            max-width: 100% !important;
            height: auto !important;
        }
        
        /* Make sure all containers respect mobile width */
        .container,
        .container-fluid {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
        
        /* Bootstrap grid adjustments for mobile */
        .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        
        [class*="col-"] {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        .col-md-8.offset-md-2 {
            margin-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        
        /* Ensure text alignment is centered on mobile */
        .text-center {
            text-align: center !important;
        }
    }
    
    /* Tablet Optimizations (768px - 1024px) */
    @media (min-width: 768px) and (max-width: 1024px) {
        /* Hero section tablet */
        .hero {
            min-height: auto !important;
            padding-top: 60px !important;
            padding-left: 40px !important;
            padding-right: 40px !important;
        }
        
        .hero > div[style*="width: 1392px"] {
            width: 100% !important;
            max-width: 100% !important;
        }
        
        .hero-text {
            height: auto !important;
            margin-top: 40px !important;
            gap: 32px !important;
        }
        
        .hero-text > div[style*="width: 1200px"] {
            width: 100% !important;
            max-width: 100% !important;
            gap: 24px !important;
        }
        
        .hero-text div[style*="font-size: 70px"] {
            font-size: 48px !important;
            line-height: 56px !important;
        }
        
        .hero-text div[style*="width: 912px"][style*="font-size: 20px"] {
            width: 100% !important;
            max-width: 600px !important;
            font-size: 18px !important;
        }
        
        .hero-text > div[style*="margin-top: 110px"] {
            margin-top: 60px !important;
            width: 100% !important;
        }
        
        .hero-text > div[style*="margin-top: 110px"] > div[style*="width: 1128px"] {
            width: 100% !important;
            max-width: 100% !important;
            height: auto !important;
        }
        
        .hero-text div[style*="width: 1120px"][style*="height: 700px"] {
            width: 100% !important;
            height: auto !important;
            aspect-ratio: 8/5 !important;
            background-size: cover !important;
            background-position: center center !important;
            background-repeat: no-repeat !important;
        }
        
        /* Features section tablet */
        section[style*="padding-top: 100px"][style*="margin-top: -200px"] {
            padding-top: 80px !important;
            margin-top: -120px !important;
            padding-left: 40px !important;
            padding-right: 40px !important;
        }
        
        section[style*="padding-top: 100px"] > div[style*="width: 537px"] {
            width: 100% !important;
            max-width: 600px !important;
        }
        
        section[style*="padding-top: 100px"] > div > div[style*="font-size: 34px"] {
            font-size: 28px !important;
            line-height: 34px !important;
        }
        
        /* Feature cards - 2 columns on tablet */
        section[style*="padding-top: 100px"] > div > div[style*="justify-content: flex-start"] {
            flex-wrap: wrap !important;
        }
        
        section[style*="padding-top: 100px"] > div > div > div[style*="flex: 1 1 0"] {
            flex: 1 1 calc(50% - 12px) !important;
            min-width: calc(50% - 12px) !important;
            max-width: calc(50% - 12px) !important;
        }
        
        section[style*="padding-top: 100px"] > div > div > div[style*="width: 373px"] {
            width: calc(50% - 12px) !important;
            flex: 1 1 calc(50% - 12px) !important;
        }
        
        /* Testimonials tablet */
        div[style*="padding-left: 120px"][style*="padding-right: 120px"][style*="padding-top: 100px"] {
            padding-left: 40px !important;
            padding-right: 40px !important;
            padding-top: 80px !important;
        }
        
        div[style*="padding-left: 120px"] > div[style*="width: 1072px"] {
            width: 100% !important;
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 20px !important;
            height: auto !important;
        }
        
        div[style*="padding-left: 120px"] > div > div[style*="position: absolute"] {
            position: relative !important;
            width: 100% !important;
            height: auto !important;
            left: auto !important;
            top: auto !important;
        }
    }
    
    /* Responsive Pricing Section for Smaller Desktop Screens */
    @media (min-width: 768px) and (max-width: 1440px) {
        /* Reduce section padding on smaller desktops */
        .pricing-section {
            padding-left: 60px !important;
            padding-right: 60px !important;
            padding-top: 60px !important;
            padding-bottom: 60px !important;
            gap: 60px !important;
        }
        
        /* Scale down pricing cards container */
        .pricing-cards-row {
            gap: 20px !important;
        }
        
        /* Scale down pricing cards */
        .pricing-card-wrapper {
            width: calc(33.333% - 14px) !important;
            min-width: 200px !important;
            max-width: 240px !important;
            height: auto !important;
            min-height: 170px !important;
            flex-shrink: 1 !important;
        }
        
        /* Scale down card inner content */
        .pricing-card-wrapper > div {
            width: 100% !important;
        }
        
        .pricing-card-wrapper > div[style*="padding: 32px"] {
            padding: 20px !important;
        }
        
        /* Scale down decorative gradient circles */
        .pricing-card-wrapper > div[style*="position: absolute"][style*="background: linear-gradient"] {
            width: 140px !important;
            height: 140px !important;
        }
        
        /* Reduce font sizes in cards - price */
        .pricing-card-wrapper .package-price,
        .pricing-card-wrapper div[style*="font-size: 28px"] {
            font-size: 22px !important;
            line-height: 26px !important;
        }
        
        /* Reduce font sizes in cards - description */
        .pricing-card-wrapper div[style*="font-size: 14px"] {
            font-size: 12px !important;
            line-height: 18px !important;
        }
        
        /* Reduce font sizes in cards - badge */
        .pricing-card-wrapper div[style*="font-size: 12px"] {
            font-size: 11px !important;
        }
        
        /* Scale down "What You Get" column */
        .pricing-cards-row > div:first-child {
            width: calc(33.333% - 14px) !important;
            min-width: 200px !important;
            max-width: 240px !important;
            flex-shrink: 1 !important;
        }
        
        .pricing-cards-row > div:first-child div[style*="font-size: 28px"] {
            font-size: 22px !important;
            line-height: 26px !important;
        }
        
        /* Scale down feature comparison table */
        .pricing-features-table {
            padding-left: 16px !important;
            padding-right: 16px !important;
            gap: 24px !important;
        }
        
        /* Feature table rows */
        .pricing-features-table > div[style*="gap: 40px"] {
            gap: 12px !important;
            flex-wrap: wrap !important;
        }
        
        /* Feature name column */
        .pricing-features-table > div > div[style*="width: 240px"] {
            width: 160px !important;
            min-width: 140px !important;
            flex-shrink: 0 !important;
        }
        
        /* Feature value columns */
        .pricing-features-table > div > div[style*="width: 270px"] {
            width: calc(33.333% - 8px) !important;
            min-width: 150px !important;
            max-width: 200px !important;
            flex-shrink: 1 !important;
        }
        
        /* Reduce font sizes in feature table */
        .pricing-features-table div[style*="font-size: 20px"] {
            font-size: 16px !important;
            line-height: 20px !important;
        }
        
        /* Scale down header section */
        .pricing-section > div:first-of-type > div[style*="flex-direction: column"] {
            gap: 12px !important;
        }
        
        .pricing-section > div:first-of-type div[style*="font-size: 34px"] {
            font-size: 28px !important;
            line-height: 34px !important;
        }
        
        .pricing-section > div:first-of-type div[style*="width: 804px"] {
            width: 100% !important;
            max-width: 700px !important;
        }
    }
    
    /* Extra small desktop screens (1024px - 1280px) */
    @media (min-width: 1024px) and (max-width: 1280px) {
        .pricing-section {
            padding-left: 40px !important;
            padding-right: 40px !important;
        }
        
        .pricing-card-wrapper {
            width: calc(33.333% - 12px) !important;
            min-width: 180px !important;
            max-width: 210px !important;
        }
        
        .pricing-cards-row > div:first-child {
            width: calc(33.333% - 12px) !important;
            min-width: 180px !important;
            max-width: 210px !important;
        }
        
        .pricing-features-table > div > div[style*="width: 240px"] {
            width: 140px !important;
            min-width: 120px !important;
        }
        
        .pricing-features-table > div > div[style*="width: 270px"] {
            width: calc(33.333% - 7px) !important;
            min-width: 140px !important;
            max-width: 180px !important;
        }
        
        .pricing-card-wrapper .package-price,
        .pricing-card-wrapper div[style*="font-size: 28px"] {
            font-size: 20px !important;
            line-height: 24px !important;
        }
    }
    
    /* Very small desktop screens (768px - 1024px) */
    @media (min-width: 768px) and (max-width: 1024px) {
        .pricing-section {
            padding-left: 30px !important;
            padding-right: 30px !important;
        }
        
        .pricing-cards-row {
            gap: 16px !important;
        }
        
        .pricing-card-wrapper {
            width: calc(50% - 8px) !important;
            min-width: 160px !important;
            max-width: 200px !important;
        }
        
        .pricing-cards-row > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            margin-bottom: 16px !important;
        }
    }
    
    /* Specific fix for 979px width - wrap cards to next line with right alignment */
    @media (min-width: 900px) and (max-width: 1050px) {
        .pricing-section {
            padding-left: 24px !important;
            padding-right: 24px !important;
        }
        
        .pricing-cards-row {
            gap: 10px !important;
            padding-left: 24px !important;
            padding-right: 24px !important;
            box-sizing: border-box !important;
            justify-content: flex-end !important;
        }
        
        /* "What You Get" column - full width on first line, left aligned */
        .pricing-cards-row > div:first-child {
            width: 100% !important;
            max-width: 100% !important;
            margin-bottom: 16px !important;
            flex-shrink: 0 !important;
            align-self: flex-start !important;
            margin-right: auto !important;
        }
        
        /* Make all pricing cards wrap to next line and right-align them */
        .pricing-card-wrapper {
            width: 220px !important;
            min-width: 220px !important;
            max-width: 220px !important;
            flex-shrink: 0 !important;
        }
        
        .pricing-card-wrapper > div[style*="width: 270px"] {
            width: 220px !important;
        }
        
        /* Ensure feature table has same padding as cards row */
        .pricing-features-table {
            padding-left: 24px !important;
            padding-right: 24px !important;
            box-sizing: border-box !important;
        }
        
        /* Feature name column - match "What You Get" width concept */
        .pricing-features-table > div > div[style*="width: 240px"] {
            width: 200px !important;
            min-width: 200px !important;
            max-width: 200px !important;
            flex-shrink: 0 !important;
        }
        
        /* Feature value columns - match pricing cards width */
        .pricing-features-table > div > div[style*="width: 270px"] {
            width: 220px !important;
            /* min-width: 220px !important;
            max-width: 220px !important; */
            flex-shrink: 0 !important;
        }
        
        /* Match gaps in feature table with cards row */
        .pricing-features-table > div[style*="gap: 40px"] {
            gap: 10px !important;
        }
    }
    
    /* Background color white */
    body {
        background-color: white !important;
    }
    
    /* Menu hover - make bold instead of white */
    .main-menu ul li a:hover,
    .main-menu ul li a:focus {
        font-weight: 700 !important;
    }
    
    /* Hero section text color */
    .hero-text .sub-heading {
        color: #0d141d !important;
    }
    
    /* Make Tillmate bold in hero section */
    .hero-text .heading strong,
    .hero-text .heading b {
        font-weight: bold !important;
    }
    
    /* Modern Modal Styles */
    .modern-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(5px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }
    
    .modern-modal-content {
        background: #fff;
        padding: 40px;
        border-radius: 16px;
        max-width: 480px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.3s ease;
    }
    
    .modern-modal h4 {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 12px;
        text-align: center;
    }
    
    .modern-modal p {
        font-size: 14px;
        color: #666;
        line-height: 1.6;
        margin-bottom: 24px;
        text-align: center;
    }
    
    #card-element {
        padding: 14px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        transition: border-color 0.3s;
        background: #fafafa;
    }
    
    #card-element:focus,
    #card-element.StripeElement--focus {
        border-color: #9ca3af;
        background: #fff;
        outline: none;
    }
    
    .modern-btn {
        width: 100%;
        padding: 14px 24px;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        text-transform: none;
    }
    
    .modern-btn-primary {
        background: #404eed;
        color: white;
    }
    
    .modern-btn-primary:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(64, 78, 237, 0.4);
    }
    
    .modern-btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 14px;
        margin-top: 12px;
        text-align: center;
        display: none;
    }
    
    .error-message.show {
        display: block;
    }
    
    /* Loading Spinner */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(8px);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }
    
    .spinner {
        width: 60px;
        height: 60px;
        border: 4px solid rgba(255, 255, 255, 0.3);
        border-top-color: #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    .loading-text {
        color: white;
        font-size: 18px;
        font-weight: 500;
        margin-top: 20px;
        text-align: center;
    }
    
    .loading-subtext {
        color: rgba(255, 255, 255, 0.7);
        font-size: 14px;
        margin-top: 8px;
        text-align: center;
    }
    
    /* Account Details Modal */
    .account-modal .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }
    
    .account-modal .modal-header {
        border-bottom: 1px solid #e5e7eb;
        padding: 28px 32px;
        background: #ffffff;
        border-radius: 16px 16px 0 0;
    }
    
    .account-modal .modal-title {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        color: #1f2937;
    }
    
    .account-modal .modal-body {
        padding: 32px;
        background: #fafafa;
    }
    
    .account-detail-item {
        background: #ffffff;
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 12px;
        border: 1px solid #e5e7eb;
    }
    
    .account-detail-item strong {
        display: block;
        color: #6b7280;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        font-weight: 600;
    }
    
    .account-detail-item span,
    .account-detail-item a {
        color: #1f2937;
        font-size: 15px;
        font-weight: 500;
    }
    
    .account-detail-item a {
        color: #1f2937;
        text-decoration: none;
        word-break: break-all;
    }
    
    .account-detail-item a:hover {
        text-decoration: underline;
    }
    
    .account-modal .modal-footer {
        border-top: 1px solid #e5e7eb;
        padding: 20px 32px;
        background: #ffffff;
        border-radius: 0 0 16px 16px;
    }
    
    .account-modal .close {
        color: #6b7280;
        opacity: 0.6;
    }
    
    .account-modal .close:hover {
        opacity: 1;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideUp {
        from { 
            opacity: 0;
            transform: translateY(30px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Registration Modal Form Inputs */
    #signupModal .form-control:focus {
        border-color: #9ca3af;
        box-shadow: 0 0 0 3px rgba(156, 163, 175, 0.1);
        outline: none;
    }
    
    /* Username Status Messages */
    #username-status {
        min-height: 20px;
        transition: all 0.3s;
    }
    
    #username-status.available {
        color: #10b981;
        font-weight: 500;
    }
    
    #username-status.unavailable {
        color: #ef4444;
        font-weight: 500;
    }
    
    #username-status.checking {
        color: #667eea;
        font-style: italic;
    }
    
    #username-status.error {
        color: #ef4444;
    }
    
    #username_input.available {
        border-color: #10b981 !important;
    }
    
    #username_input.unavailable {
        border-color: #ef4444 !important;
    }
    
    #check-username-btn:disabled,
    #auto-generate-username-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    #submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        background-color: #9ca3af !important;
    }
    
    /* Username input with inline actions */
    .username-group {
        display: flex;
        align-items: stretch;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
    }
    .username-group.available { border-color: #10b981; }
    .username-group.unavailable { border-color: #ef4444; }
    .username-group .form-control {
        border: 0 !important;
        border-radius: 0 !important;
        padding: 12px 16px;
        box-shadow: none !important;
    }
    .username-group .btn {
        border: 0;
        border-left: 1px solid #e5e7eb;
        background: #f9fafb;
        color: #667eea;
        font-weight: 500;
        white-space: nowrap;
        padding: 0 10px; /* reduce padding so buttons are slimmer */
        display: flex; /* ensure content is centered vertically */
        align-items: center;
        align-self: stretch; /* match input height within the group */
        line-height: 1;
        font-size: 13px;
    }
    @media (max-width: 576px) {
        .username-group .btn { font-size: 12px; padding: 0 8px; }
    }
    
    /* Features Deep-dives Accordion Styles */
    .feature-accordion-item {
        transition: all 0.3s ease;
    }
    
    .feature-accordion-item:hover {
        outline-color: #0064EB !important;
        box-shadow: 0 4px 12px rgba(0, 100, 235, 0.1);
    }
    
    .feature-accordion-item.active {
        outline-color: #0064EB !important;
        box-shadow: 0 4px 16px rgba(0, 100, 235, 0.15);
    }
    
    .feature-accordion-item .feature-content {
        display: none !important;
    }
    
    .feature-accordion-item.active .feature-content {
        display: flex !important;
    }
    
    .feature-icon {
        flex-shrink: 0;
    }
    
    @media (max-width: 1024px) {
        section[style*="padding-left: 120px"] {
            padding-left: 40px !important;
            padding-right: 40px !important;
        }
    }
    
    @media (max-width: 768px) {
        .feature-accordion-item {
            padding: 16px !important;
        }
        
        #feature-image-container {
            display: none;
        }
        
        section[style*="padding-left: 120px"] {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
        
        .feature-overlay {
            top: 60px !important;
            left: 20px !important;
            right: 20px !important;
        }
        
        .feature-overlay div[style*="font-size: 48px"] {
            font-size: 32px !important;
            line-height: 38px !important;
        }
        
        .feature-overlay div[style*="font-size: 28px"] {
            font-size: 20px !important;
            line-height: 28px !important;
        }
    }
    
    .feature-overlay {
        pointer-events: none;
    }
    
    /* Why Choose Tillmate Card Hover Effects */
    .why-choose-card {
        cursor: pointer;
        border: 10px solid transparent !important;
        transition: border-color 0.3s ease, box-shadow 0.3s ease !important;
    }
    
    .why-choose-card:hover {
        border: 10px solid white !important;
        box-shadow: 0px 4.147058963775635px 9.33088207244873px rgba(39, 44, 48, 0.07) !important;
    }
    
            .why-choose-card:hover .card-decorative-bg {
                opacity: 1 !important;
            }
            
            /* Pricing Card Selection Styles */
            .pricing-card-wrapper {
                transition: all 0.3s ease;
            }
            
            .pricing-card-wrapper.selected-package {
                border: 1px solid rgba(255, 255, 255, 0.25) !important;
                box-shadow: 0px 4px 16px rgba(0, 100, 235, 0.2) !important;
            }
            
            .pricing-card-wrapper:hover {
                transform: translateY(-4px);
                box-shadow: 0px 8px 24px rgba(0, 100, 235, 0.15);
            }
            
            @media (max-width: 1024px) {
                section[id="packages"] {
                    padding-left: 40px !important;
                    padding-right: 40px !important;
                }
            }
            
            @media (max-width: 768px) {
                section[id="packages"] {
                    padding-left: 20px !important;
                    padding-right: 20px !important;
                }
            }
            
            /* Monthly/Yearly Toggle Styles */
            #pricingTab .nav-link {
                transition: all 0.3s ease;
            }
            
            #pricingTab .nav-link.active {
                background: #042F2F !important;
                color: white !important;
            }
            
            #pricingTab .nav-link:not(.active) {
                background: transparent !important;
                color: #042F2F !important;
            }
            
            /* Sticky Navbar Styles */
            #header-middle {
                position: sticky;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                z-index: 1000;
                background: white;
                transition: box-shadow 0.3s ease-in-out;
            }
            
            #header-middle.sticky {
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }
            
            /* Add padding to body when navbar is sticky to prevent content jump */
            body.navbar-sticky {
                padding-top: 0;
            }
    </style>
</head>

<body class="home">
    @if(session()->has('not_permitted'))
      <div class="alert alert-danger alert-dismissible text-center">{{ session()->get('not_permitted') }}</div>
    @endif
    <!--Header-->
    <!--Header Area starts-->
    <!-- @if(!env('USER_VERIFIED'))
    <div class="notice">
        <a target="_blank" href="https://lion-coders.com/software/salepro-saas">Buy Salepro SAAS with full source code</a>
    </div>
    @endif -->

    <!-- @if(env('USER_VERIFIED')==1)
    <div style="position:fixed;right:0;top:200px;z-index:99">
        <span id="light-theme" class="btn btn-light d-block"><i class="fa fa-sun-o"></i></span>
        <span id="dark-theme" class="btn btn-dark d-block"><i class="fa fa-moon-o"></i></span>
    </div>
    @endif -->

    <header id="header-middle" class="header-middle">

        <div class="container" style="display: flex; width: 1440px; padding: 24px 120px; justify-content: space-between; align-items: center; max-width: 1440px;">
                    <div class="mobile-menu-icon d-lg-none"><i class="ti-menu"></i></div>
                    <div class="logo">
                        <a href="{{url('/')}}">
                            <img class="lazy" src="landlord/images/logo/tillmate.png" alt="Brand logo" width="160">
                        </a>
                    </div>
            <div id="main-menu" class="main-menu d-none d-lg-flex d-xl-flex">
                <ul class="pl-0" style="display: flex; list-style: none; margin: 0; padding: 0; gap: 32px;">
                    <li><a href="{{url('/')}}#product" style="color: #042F2F; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none;">Product</a></li>

                    <li><a href="{{url('/')}}#customers" style="color: #042F2F; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none;">Customers</a></li>

                    <li><a href="{{url('/')}}#integrations" style="color: #042F2F; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none;">Integrations</a></li>

                    <li><a href="{{url('/')}}#packages" style="color: #042F2F; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none;">Pricing</a></li>


                            <li class="d-lg-none dropdown">
                                <a class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                {{trans('file.language')}}
                                </a>
                                <div class="dropdown-menu">
                                @foreach($languages as $language)
                                    <a class="dropdown-item" href="{{url('switch-landing-page-language/'.$language->id)}}">{{$language->name}}</a>
                                @endforeach
                                </div>
                            </li>
                        </ul>
                    </div>
            <div class="d-none d-lg-flex d-xl-flex">
                            <a class="button style2" href="#packages" style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; border: none; cursor: pointer; text-decoration: none; color: white; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px;">{{trans('file.Try Now')}}</a>
            </div>
                    <a class="button style2 d-lg-none" href="#packages" style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; border: none; cursor: pointer; text-decoration: none; color: white; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px;">{{trans('file.Try Now')}}</a>
        </div>
        <nav id="mobile-nav">
            <div class="mobile-menu-close-icon d-lg-none" styel="line-height:50px"><i class="ti-close"></i></div>
            <div class="container"></div>
        </nav>
    </header>

    <section class="hero mt-0" style="position: relative; overflow: hidden; min-height: 1200px; align-self: stretch; border-radius: 24px; background: #F9FBFC; padding-top: 80px;">
        <!-- Blur effect cutting through title -->
        <div style="position: absolute; width: 1847.928px; height: 364.555px; transform: rotate(-15.952deg); flex-shrink: 0; border-radius: 1847.928px; background: #F4F8F9; filter: blur(100px); top: 150px; left: -200px; z-index: 0;"></div>
        <!-- Blur effect from mid of image to bottom -->
        <div style="position: absolute; width: 2072.799px; height: 533.992px; transform: rotate(-19.669deg); flex-shrink: 0; border-radius: 2072.799px; background: #EAFEFF; filter: blur(100px); bottom: 100px; right: -300px; z-index: 0;"></div>
        <!-- Blur effect cutting image in half at bottom -->
        <div style="position: absolute; width: 2072.799px; height: 533.992px; flex-shrink: 0; border-radius: 2072.799px; background: #D1E3EB; filter: blur(100px); bottom: 250px; left: 50%; transform: translateX(-50%) rotate(-19.669deg); z-index: 2;"></div>
        <div style="width: 1392px; flex-shrink: 0; position: relative; z-index: 3; margin: 0 auto;">
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center hero-text mb-5" style="display: flex; flex-direction: column; align-items: center; gap: 40px; height: 1029px; margin-top:80px">
                    <div style="display: flex; width: 1200px; flex-direction: column; align-items: center; gap: 32px;">
                        <div style="padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; background: rgba(255, 255, 255, 0.60); border-radius: 26px; outline: 4px rgba(224.74, 224.74, 224.74, 0.28) solid; backdrop-filter: blur(6.95px); justify-content: center; align-items: flex-start; gap: 10px; display: inline-flex">
                            <div style="color: #185953; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px;">Secure • Fast setup • Cancel anytime</div>
                </div>
                        <div style="text-align: center; font-family: Poppins; font-size: 70px; font-style: normal; font-weight: 500; line-height: 68px; letter-spacing: -1.4px; background: linear-gradient(274deg, #021A3A 25.19%, #2C93D3 73.23%, #47CBFF 77.42%); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            Run Your Shop<br/>Smarter With AI
            </div>
                        <div style="width: 912px; color: #656565; text-align: center; text-shadow: 0 4px 10px rgba(0, 0, 0, 0.10); font-family: Poppins; font-size: 20px; font-style: normal; font-weight: 400; line-height: 28px; letter-spacing: -0.28px;">
                            Tillmate unifies POS, payments, inventory, digital products, and AI support into one operating system for small and growing businesses across the Caribbean + Central America.
        </div>
                        <a href="#packages" class="button lg style2" style="display: flex; padding: 16px 32px; justify-content: center; align-items: center; gap: 10px; border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.25); background: #0064EB; color: #FFF; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px; text-decoration: none;">Start Your Free Trial</a>
                </div>
                    <div style="margin-top: 110px; width: 1128px; height: 756px; flex-shrink: 0; border-radius: 12.441px; border: 10px solid rgba(255, 255, 255, 0.14); background: #FFF; box-shadow: 0 21.772px 45.618px -41.471px rgba(63, 70, 75, 0.50), 0 26.956px 31.103px -23.846px rgba(39, 44, 48, 0.10), 0 14.515px 41.471px 0 rgba(39, 44, 48, 0.05), 0 0 0 1.037px rgba(39, 44, 48, 0.10), 0 4.147px 9.331px 0 rgba(39, 44, 48, 0.07);">
                            <div style="display: flex; width: 100%; height: 100%; padding: 8px; justify-content: center; align-items: center; flex-shrink: 0; background: rgba(123, 142, 149, 0.06);">
                                <div style="display: flex; flex-direction: column; align-items: center;">
                                    <div style="width: 1128.09px; height: 45.552px; flex-shrink: 0; border-radius: 8.76px 8.76px 0 0; border: 0.876px solid rgba(227, 232, 234, 0.30); background: #FDFDFD; display: flex; align-items: center; justify-content: space-between; padding-left: 16px; padding-right: 16px;">
                                        <div style="display: flex; align-items: center; gap: 21px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="46" height="11" viewBox="0 0 46 11" fill="none" style="width: 45.552px; height: 10.512px; flex-shrink: 0;">
                                                <g clip-path="url(#clip0_4_11356)">
                                                    <circle cx="5.25595" cy="5.25595" r="5.25595" fill="#ED6A5E"/>
                                                    <circle cx="5.25595" cy="5.25595" r="4.81795" stroke="black" stroke-opacity="0.1" stroke-width="0.875991"/>
                                                    <circle cx="22.7757" cy="5.25595" r="5.25595" fill="#F4BF4E"/>
                                                    <circle cx="22.7757" cy="5.25595" r="4.81795" stroke="black" stroke-opacity="0.1" stroke-width="0.875991"/>
                                                    <circle cx="40.2956" cy="5.25595" r="5.25595" fill="#60C654"/>
                                                    <circle cx="40.2956" cy="5.25595" r="4.81795" stroke="black" stroke-opacity="0.1" stroke-width="0.875991"/>
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_4_11356">
                                                        <rect width="45.5515" height="10.5119" fill="white"/>
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            <div style="display: flex; align-items: center; gap: 14px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                                    <path d="M4.14425 17.9702H16.5856C18.1635 17.9702 18.9852 17.1558 18.9852 15.5997V6.75042C18.9852 5.19434 18.1635 4.37994 16.5856 4.37994H4.14425C2.57362 4.37994 1.75195 5.18707 1.75195 6.75042V15.5997C1.75195 17.1558 2.57362 17.9702 4.14425 17.9702ZM4.23878 16.5232C3.56981 16.5232 3.19896 16.1742 3.19896 15.4688V6.88131C3.19896 6.17598 3.56981 5.82695 4.23878 5.82695H7.55454V16.5232H4.23878ZM16.4911 5.82695C17.1601 5.82695 17.5309 6.17598 17.5309 6.88131V15.4688C17.5309 16.1742 17.1601 16.5232 16.4911 16.5232H8.92883V5.82695H16.4911ZM6.12934 8.48829C6.39111 8.48829 6.60925 8.26288 6.60925 8.01565C6.60925 7.76842 6.39111 7.55028 6.12934 7.55028H4.6387C4.37693 7.55028 4.15879 7.76842 4.15879 8.01565C4.15879 8.26288 4.37693 8.48829 4.6387 8.48829H6.12934ZM6.12934 10.4443C6.39111 10.4443 6.60925 10.2262 6.60925 9.97166C6.60925 9.72443 6.39111 9.50629 6.12934 9.50629H4.6387C4.37693 9.50629 4.15879 9.72443 4.15879 9.97166C4.15879 10.2262 4.37693 10.4443 4.6387 10.4443H6.12934ZM6.12934 12.393C6.39111 12.393 6.60925 12.1822 6.60925 11.9277C6.60925 11.6804 6.39111 11.4696 6.12934 11.4696H4.6387C4.37693 11.4696 4.15879 11.6804 4.15879 11.9277C4.15879 12.1822 4.37693 12.393 4.6387 12.393H6.12934Z" fill="#717171"/>
                                                </svg>
                                                <div style="display: flex; align-items: center; gap: 8.76px;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="width: 21.024px; height: 21.024px; flex-shrink: 0;">
                                                        <path d="M11.7369 16.7259L6.41255 11.5179C6.22777 11.3331 6.13196 11.1278 6.13196 10.8883C6.13196 10.6487 6.22777 10.4297 6.41939 10.2518L11.7438 5.05062C11.8943 4.90006 12.086 4.81793 12.305 4.81793C12.7635 4.81793 13.1194 5.1738 13.1194 5.62549C13.1194 5.84448 13.0304 6.05664 12.873 6.21404L8.08241 10.8814L12.873 15.5625C13.0304 15.7199 13.1194 15.9252 13.1194 16.1511C13.1194 16.6027 12.7635 16.9586 12.305 16.9586C12.086 16.9586 11.8943 16.8765 11.7369 16.7259Z" fill="#717171"/>
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="width: 21.024px; height: 21.024px; flex-shrink: 0;">
                                                        <path d="M8.26008 16.9586C8.48592 16.9586 8.6707 16.8765 8.8281 16.7259L14.1525 11.5247C14.3373 11.3331 14.4331 11.1346 14.4331 10.8883C14.4331 10.6487 14.3441 10.4366 14.1525 10.2587L8.8281 5.05062C8.6707 4.90006 8.48592 4.81793 8.26008 4.81793C7.80155 4.81793 7.44568 5.1738 7.44568 5.62549C7.44568 5.84448 7.54149 6.05664 7.69205 6.21404L12.4895 10.8951L7.69205 15.5625C7.53465 15.7268 7.44568 15.9252 7.44568 16.1511C7.44568 16.6027 7.80155 16.9586 8.26008 16.9586Z" fill="#BDBCBC"/>
                                                    </svg>
        </div>
                                            </div>
                                        </div>
                                        <div style="position: absolute; left: 50%; transform: translateX(-50%); display: flex; align-items: center; gap: 9.64px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="width: 21.024px; height: 21.024px; flex-shrink: 0;">
                                                <path d="M10.5118 18.3959C10.6423 18.3959 10.838 18.352 11.0192 18.2495C15.1941 15.959 16.6438 14.8979 16.6438 12.2342V6.70925C16.6438 5.83111 16.3031 5.51644 15.5783 5.20177C14.7737 4.85783 12.0702 3.90651 11.2801 3.63575C11.0409 3.55525 10.7583 3.50403 10.5118 3.50403C10.2654 3.50403 9.98271 3.56989 9.74352 3.63575C8.95347 3.8626 6.24991 4.86515 5.44536 5.20177C4.72055 5.50912 4.37988 5.83111 4.37988 6.70925V12.2342C4.37988 14.8979 5.83676 15.9444 9.9972 18.2495C10.1857 18.352 10.3814 18.3959 10.5118 18.3959ZM10.9032 4.98224C11.8527 5.36277 13.9185 6.10187 15.0057 6.48972C15.2086 6.57021 15.2594 6.67998 15.2594 6.94342V11.9635C15.2594 14.1076 14.1939 14.6857 10.925 16.6762C10.722 16.8006 10.6205 16.8445 10.5191 16.8445V4.90174C10.6205 4.90174 10.7293 4.92369 10.9032 4.98224Z" fill="#717171"/>
                                            </svg>
                                            <div style="position: relative; width: 437.66px; height: 24.528px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="438" height="25" viewBox="0 0 438 25" fill="none" style="position: absolute; width: 100%; height: 100%;">
                                                    <path d="M0 8.40951C0 5.46591 0 3.99411 0.572864 2.8698C1.07677 1.88083 1.88083 1.07677 2.8698 0.572864C3.99411 0 5.46591 0 8.40951 0H429.251C432.195 0 433.666 0 434.791 0.572864C435.78 1.07677 436.584 1.88083 437.088 2.8698C437.66 3.99411 437.66 5.46591 437.66 8.40951V16.1182C437.66 19.0618 437.66 20.5336 437.088 21.658C436.584 22.6469 435.78 23.451 434.791 23.9549C433.666 24.5278 432.195 24.5278 429.251 24.5278H8.40951C5.46591 24.5278 3.99411 24.5278 2.8698 23.9549C1.88083 23.451 1.07677 22.6469 0.572864 21.658C0 20.5336 0 19.0618 0 16.1182V8.40951Z" fill="#F0F0F0"/>
                                                </svg>
                                                <span style="position: relative; z-index: 1; color: #4C4C4C; text-align: center; font-family: 'Plus Jakarta Sans'; font-size: 12.264px; font-style: normal; font-weight: 500; line-height: normal;">usetillmate.com</span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none" style="position: absolute; right: 7px; width: 11.388px; height: 12.264px; flex-shrink: 0;">
                                                    <g clip-path="url(#clip0_4_11365)">
                                                        <path d="M5.54506 5.89761C5.69391 5.89761 5.81197 5.85142 5.90436 5.75389L8.00879 3.63406C8.12171 3.52114 8.17304 3.39796 8.17304 3.25424C8.17304 3.11566 8.11657 2.9822 8.00879 2.87955L5.90436 0.739188C5.81197 0.636533 5.69391 0.585205 5.54506 0.585205C5.26789 0.585205 5.04718 0.816179 5.04718 1.09848C5.04718 1.23707 5.09851 1.34999 5.18577 1.44751L6.4125 2.64857C6.17126 2.61265 5.92489 2.59211 5.67851 2.59211C3.1378 2.59211 1.10522 4.62469 1.10522 7.17054C1.10522 9.71638 3.1532 11.7644 5.69391 11.7644C8.23976 11.7644 10.2826 9.71638 10.2826 7.17054C10.2826 6.86257 10.067 6.64186 9.75906 6.64186C9.46136 6.64186 9.26118 6.86257 9.26118 7.17054C9.26118 9.15178 7.67516 10.7429 5.69391 10.7429C3.7178 10.7429 2.12664 9.15178 2.12664 7.17054C2.12664 5.17389 3.7024 3.593 5.67851 3.593C6.01214 3.593 6.32011 3.61867 6.59214 3.66486L5.1909 5.05071C5.09851 5.1431 5.04718 5.25602 5.04718 5.3946C5.04718 5.6769 5.26789 5.89761 5.54506 5.89761Z" fill="#787878"/>
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_4_11365">
                                                            <rect width="11.3879" height="12.2639" fill="white"/>
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </div>
                                        </div>
                                        <div style="display: flex; width: 84.095px; height: 21.024px; justify-content: center; align-items: flex-start; gap: 9.636px; flex-shrink: 0;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="width: 21.024px; height: 21.024px; flex-shrink: 0;">
                                                <path d="M10.5193 12.5912C10.8896 12.5912 11.1945 12.2861 11.1945 11.9228V4.61438L11.1437 3.53917L11.5865 4.06951L12.6028 5.15198C12.719 5.28274 12.886 5.34813 13.0529 5.34813C13.3869 5.34813 13.6627 5.10839 13.6627 4.76694C13.6627 4.58532 13.5901 4.45455 13.4667 4.33104L11.0348 1.98449C10.8605 1.81013 10.6936 1.75201 10.5193 1.75201C10.3378 1.75201 10.1781 1.81013 10.0039 1.98449L7.56468 4.33104C7.44126 4.45455 7.36867 4.58532 7.36867 4.76694C7.36867 5.10839 7.63727 5.34813 7.97121 5.34813C8.13818 5.34813 8.31241 5.28274 8.42857 5.15198L9.44491 4.06951L9.89501 3.53191L9.83693 4.61438V11.9228C9.83693 12.2861 10.1418 12.5912 10.5193 12.5912ZM6.33055 18.3958H14.6936C16.2689 18.3958 17.082 17.5822 17.082 16.0275V8.88612C17.082 7.33144 16.2689 6.51777 14.6936 6.51777H12.7335V7.96348H14.5992C15.2598 7.96348 15.6373 8.3122 15.6373 9.00962V15.8967C15.6373 16.5942 15.2598 16.9429 14.5992 16.9429H6.42492C5.75704 16.9429 5.3868 16.5942 5.3868 15.8967V9.00962C5.3868 8.3122 5.75704 7.96348 6.42492 7.96348H8.31241V6.51777H6.33055C4.76247 6.51777 3.94214 7.32417 3.94214 8.88612V16.0275C3.94214 17.5822 4.76247 18.3958 6.33055 18.3958Z" fill="#717171"/>
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="width: 21.024px; height: 21.024px; flex-shrink: 0;">
                                                <path d="M10.5116 16.6439C10.9731 16.6439 11.3468 16.2692 11.3468 15.8441V11.3334H15.8157C16.2626 11.3334 16.6435 10.9659 16.6435 10.5119C16.6435 10.0652 16.2626 9.69051 15.8157 9.69051H11.3468V5.17982C11.3468 4.74749 10.9731 4.38 10.5116 4.38C10.0574 4.38 9.6764 4.74749 9.6764 5.17982V9.69051H5.20749C4.77525 9.69051 4.37964 10.0652 4.37964 10.5119C4.37964 10.9659 4.77525 11.3334 5.20749 11.3334H9.6764V15.8441C9.6764 16.2692 10.0574 16.6439 10.5116 16.6439Z" fill="#717171"/>
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="width: 21.024px; height: 21.024px; flex-shrink: 0;">
                                                <path d="M5.01744 14.9224H6.25214V16.0191C6.25214 17.5734 7.07285 18.3868 8.64164 18.3868H16.0063C17.5751 18.3868 18.3958 17.5734 18.3958 16.0191V8.60362C18.3958 7.04936 17.5751 6.23591 16.0063 6.23591H14.7716V5.14647C14.7716 3.5922 13.9509 2.77875 12.3821 2.77875H5.01744C3.44138 2.77875 2.62793 3.5922 2.62793 5.14647V12.5547C2.62793 14.1162 3.44138 14.9224 5.01744 14.9224ZM5.11185 13.4771C4.44366 13.4771 4.07325 13.1284 4.07325 12.4239V5.2772C4.07325 4.57269 4.44366 4.23134 5.11185 4.23134H12.2876C12.9486 4.23134 13.3262 4.57269 13.3262 5.2772V6.23591H8.64164C7.07285 6.23591 6.25214 7.04936 6.25214 8.60362V13.4771H5.11185ZM8.73606 16.9342C8.06787 16.9342 7.70472 16.5856 7.70472 15.8884V8.73436C7.70472 8.03712 8.06787 7.68849 8.73606 7.68849H15.9118C16.58 7.68849 16.9504 8.03712 16.9504 8.73436V15.8884C16.9504 16.5856 16.58 16.9342 15.9118 16.9342H8.73606Z" fill="#717171"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div style="width: 1120px; height: 700px; flex-shrink: 0; aspect-ratio: 8/5; background: url('/landlord/images/bd28609cb2d1de2c3d29f9a7b7f8cfdc22a8734b.png') lightgray 0px -2.33px / 100% 200.333% no-repeat;"></div>
        </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Smooth gradient fade at bottom of hero section -->
        <div style="position: absolute; bottom: -50px; left: 0; right: 0; height: 350px; background: linear-gradient(180deg, transparent 0%, rgba(249, 251, 252, 0.3) 20%, rgba(249, 251, 252, 0.7) 50%, rgba(255, 255, 255, 0.95) 80%, #FFFFFF 100%); pointer-events: none; z-index: 10;"></div>
    </section>
    <section style="padding-top: 100px; margin-top: -200px; position: relative; z-index: 6; background: white; display: flex; flex-direction: column; align-items: center;">
        <!-- Features Header -->
        <div style="width: 537px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex; margin-bottom: 80px;">
            <div style="padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; border-radius: 26px; outline: 1px #042F2F solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                <div style="color: #042F2F; font-size: 16px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Features</div>
            </div>
            <div style="align-self: stretch; text-align: center; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">A modern commercial engine built for real operators</div>
            <div style="opacity: 0.75; text-align: center; color: #393939; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">Sell faster. Track smarter. Restock on time. Capture new revenue streams.</div>
        </div>
        
        <!-- Feature Cards Grid -->
        <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: inline-flex; max-width: 1200px; margin: 0 auto;">
            <!-- First Row -->
            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 24px; display: inline-flex">
                <!-- Card 1 -->
                <div style="flex: 1 1 0; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120" fill="none">
  <rect x="35.5476" y="36.0093" width="75.1924" height="75.1924" rx="14.1539" fill="url(#paint0_linear_19_1619)"/>
  <foreignObject x="-9.79818" y="-13.4557" width="125.596" height="132.422"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_19_1619_clip_path);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="21.2308" d="M11.8755 32.4124C11.8755 28.4184 14.2119 24.7936 17.85 23.1455L48.8018 9.12416C51.4699 7.91548 54.5299 7.91481 57.198 9.12347L88.1498 23.1461C91.7878 24.7943 94.125 28.4185 94.125 32.4124V73.5047C94.125 77.539 91.7411 81.1928 88.0483 82.8173L57.0965 96.4325C54.4864 97.5806 51.514 97.5806 48.904 96.4325L17.9522 82.8173C14.2594 81.1929 11.8749 77.5396 11.8748 73.5054L11.8755 32.4124Z" fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_19_1619)" stroke-width="0.884617"/>
  <defs>
    <clipPath id="bgblur_0_19_1619_clip_path" transform="translate(9.79818 13.4557)"><path d="M11.8755 32.4124C11.8755 28.4184 14.2119 24.7936 17.85 23.1455L48.8018 9.12416C51.4699 7.91548 54.5299 7.91481 57.198 9.12347L88.1498 23.1461C91.7878 24.7943 94.125 28.4185 94.125 32.4124V73.5047C94.125 77.539 91.7411 81.1928 88.0483 82.8173L57.0965 96.4325C54.4864 97.5806 51.514 97.5806 48.904 96.4325L17.9522 82.8173C14.2594 81.1929 11.8749 77.5396 11.8748 73.5054L11.8755 32.4124Z"/>
  </clipPath><linearGradient id="paint0_linear_19_1619" x1="35.5476" y1="73.6055" x2="110.74" y2="73.6055" gradientUnits="userSpaceOnUse">
  <stop stop-color="#0E4185"/>
  <stop offset="1" stop-color="#0064EB"/>
</linearGradient>
<linearGradient id="paint1_linear_19_1619" x1="3.02226" y1="50.0549" x2="101.55" y2="60.5535" gradientUnits="userSpaceOnUse">
  <stop stop-color="white" stop-opacity="0.25"/>
  <stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
</defs>
</svg>
                    </div>
                    <div style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">Prevent stock-outs + waste</div>
                        <div style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Stay stocked and cut losses with smart inventory tracking.</div>
                    </div>
                </div>
                <!-- Card 2 -->
                <div style="flex: 1 1 0; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120" fill="none">
  <rect x="35.5476" y="36.0093" width="75.1924" height="75.1924" rx="14.1539" fill="url(#paint0_linear_19_1636)"/>
  <foreignObject x="-9.79818" y="-13.4557" width="125.596" height="132.422"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_19_1636_clip_path);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="21.2308" d="M11.8755 32.4124C11.8755 28.4184 14.2119 24.7936 17.85 23.1455L48.8018 9.12416C51.4699 7.91548 54.5299 7.91482 57.198 9.12347L88.1498 23.1461C91.7878 24.7943 94.125 28.4185 94.125 32.4124V73.5047C94.125 77.5391 91.7411 81.1928 88.0483 82.8173L57.0965 96.4325C54.4864 97.5806 51.514 97.5806 48.904 96.4325L17.9522 82.8173C14.2594 81.1929 11.8749 77.5396 11.8748 73.5054L11.8755 32.4124Z" fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_19_1636)" stroke-width="0.884617"/>
  <foreignObject x="15.5715" y="14.5004" width="75.1836" height="75.4996"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(7.5px);clip-path:url(#bgblur_1_19_1636_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter1_d_19_1636)" data-figma-bg-blur-radius="15">
    <path d="M51.0419 30.8791C52.2134 29.7076 54.1125 29.7074 55.2841 30.8787L74.3768 49.971C75.548 51.1426 75.5478 53.0415 74.3763 54.213C73.2048 55.3844 71.3057 55.3847 70.1341 54.2134L56.1623 40.2423L56.1631 71.5001C56.163 73.1568 54.8204 74.4998 53.1638 74.5C51.507 74.5 50.1631 73.157 50.163 71.5003L50.1641 40.243L36.1922 54.2136C35.0206 55.3848 33.1217 55.3845 31.9503 54.2131C30.7788 53.0416 30.7786 51.1425 31.9499 49.9709L51.0419 30.8791Z" fill="url(#paint2_linear_19_1636)"/>
    <path d="M51.0419 30.8791C52.2134 29.7076 54.1125 29.7074 55.2841 30.8787L74.3768 49.971C75.548 51.1426 75.5478 53.0415 74.3763 54.213C73.2048 55.3844 71.3057 55.3847 70.1341 54.2134L56.1623 40.2423L56.1631 71.5001C56.163 73.1568 54.8204 74.4998 53.1638 74.5C51.507 74.5 50.1631 73.157 50.163 71.5003L50.1641 40.243L36.1922 54.2136C35.0206 55.3848 33.1217 55.3845 31.9503 54.2131C30.7788 53.0416 30.7786 51.1425 31.9499 49.9709L51.0419 30.8791Z" stroke="url(#paint3_linear_19_1636)"/>
  </g>
  <defs>
    <clipPath id="bgblur_0_19_1636_clip_path" transform="translate(9.79818 13.4557)"><path d="M11.8755 32.4124C11.8755 28.4184 14.2119 24.7936 17.85 23.1455L48.8018 9.12416C51.4699 7.91548 54.5299 7.91482 57.198 9.12347L88.1498 23.1461C91.7878 24.7943 94.125 28.4185 94.125 32.4124V73.5047C94.125 77.5391 91.7411 81.1928 88.0483 82.8173L57.0965 96.4325C54.4864 97.5806 51.514 97.5806 48.904 96.4325L17.9522 82.8173C14.2594 81.1929 11.8749 77.5396 11.8748 73.5054L11.8755 32.4124Z"/>
  </clipPath><filter id="filter1_d_19_1636" x="15.5715" y="14.5004" width="75.1836" height="75.4996" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
  <feFlood flood-opacity="0" result="BackgroundImageFix"/>
  <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
  <feOffset dx="5" dy="5"/>
  <feGaussianBlur stdDeviation="5"/>
  <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
  <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_19_1636"/>
  <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_19_1636" result="shape"/>
</filter>
<clipPath id="bgblur_1_19_1636_clip_path" transform="translate(-15.5715 -14.5004)"><path d="M51.0419 30.8791C52.2134 29.7076 54.1125 29.7074 55.2841 30.8787L74.3768 49.971C75.548 51.1426 75.5478 53.0415 74.3763 54.213C73.2048 55.3844 71.3057 55.3847 70.1341 54.2134L56.1623 40.2423L56.1631 71.5001C56.163 73.1568 54.8204 74.4998 53.1638 74.5C51.507 74.5 50.1631 73.157 50.163 71.5003L50.1641 40.243L36.1922 54.2136C35.0206 55.3848 33.1217 55.3845 31.9503 54.2131C30.7788 53.0416 30.7786 51.1425 31.9499 49.9709L51.0419 30.8791Z"/>
</clipPath><linearGradient id="paint0_linear_19_1636" x1="35.5476" y1="73.6055" x2="110.74" y2="73.6055" gradientUnits="userSpaceOnUse">
<stop stop-color="#0E4185"/>
<stop offset="1" stop-color="#0064EB"/>
</linearGradient>
<linearGradient id="paint1_linear_19_1636" x1="3.02226" y1="50.0549" x2="101.55" y2="60.5535" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint2_linear_19_1636" x1="74.5199" y1="44.0565" x2="28.3413" y2="32.4745" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint3_linear_19_1636" x1="43.6515" y1="32.3766" x2="60.8003" y2="72.4216" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
</defs>
</svg>
                    </div>
                    <div style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">Sell 10,000+ digital products</div>
                        <div style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Unlock instant access to a massive digital catalog.</div>
                    </div>
                </div>
                <!-- Card 3 -->
                <div style="flex: 1 1 0; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120" fill="none">
  <path d="M98.5872 27.7313L43.4491 14.8414C39.1169 13.8286 34.7436 16.5446 33.7309 20.8769L20.841 76.015C19.8282 80.3473 22.5441 84.7205 26.8764 85.7333L82.0145 98.6232C86.3468 99.6359 90.72 96.92 91.7328 92.5877L104.623 37.4496C105.635 33.1173 102.92 28.7441 98.5872 27.7313Z" fill="url(#paint0_linear_19_1529)"/>
  <foreignObject x="-11" y="10" width="120" height="99"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(12px);clip-path:url(#bgblur_0_19_1529_clip_path);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="24" d="M21 34.5H77C81.1239 34.5 84.5 37.8761 84.5 42V77C84.5 81.1239 81.1239 84.5 77 84.5H21C16.8761 84.5 13.5 81.1239 13.5 77V42C13.5 37.8761 16.8761 34.5 21 34.5Z" fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_19_1529)"/>
  <foreignObject x="-1.19995" y="29.8" width="100.4" height="38.3999"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(7.5px);clip-path:url(#bgblur_1_19_1529_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter1_d_19_1529)" data-figma-bg-blur-radius="15">
    <path d="M84 49C84 51.2 82.2 53 80 53L18 53C15.8 53 14 51.2 14 49C14 46.8 15.8 45 18 45L35 45L80 45C82.2 45 84 46.8 84 49Z" fill="url(#paint2_linear_19_1529)"/>
    <path d="M84 49C84 51.2 82.2 53 80 53L18 53C15.8 53 14 51.2 14 49C14 46.8 15.8 45 18 45L35 45L80 45C82.2 45 84 46.8 84 49Z" stroke="url(#paint3_linear_19_1529)" stroke-width="0.4"/>
  </g>
  <foreignObject x="2.80005" y="56.8" width="54.3999" height="38.3999"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(7.5px);clip-path:url(#bgblur_2_19_1529_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter2_d_19_1529)" data-figma-bg-blur-radius="15">
    <path d="M42 76C42 78.2 40.2 80 38 80L22 80C19.8 80 18 78.2 18 76C18 73.8 19.8 72 22 72L38 72C40.2 72 42 73.8 42 76Z" fill="url(#paint4_linear_19_1529)"/>
    <path d="M42 76C42 78.2 40.2 80 38 80L22 80C19.8 80 18 78.2 18 76C18 73.8 19.8 72 22 72L38 72C40.2 72 42 73.8 42 76Z" stroke="url(#paint5_linear_19_1529)" stroke-width="0.4"/>
  </g>
  <defs>
    <clipPath id="bgblur_0_19_1529_clip_path" transform="translate(11 -10)"><path d="M21 34.5H77C81.1239 34.5 84.5 37.8761 84.5 42V77C84.5 81.1239 81.1239 84.5 77 84.5H21C16.8761 84.5 13.5 81.1239 13.5 77V42C13.5 37.8761 16.8761 34.5 21 34.5Z"/>
  </clipPath><filter id="filter1_d_19_1529" x="-1.19995" y="29.8" width="100.4" height="38.3999" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
  <feFlood flood-opacity="0" result="BackgroundImageFix"/>
  <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
  <feOffset dx="5" dy="5"/>
  <feGaussianBlur stdDeviation="5"/>
  <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
  <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_19_1529"/>
  <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_19_1529" result="shape"/>
</filter>
<clipPath id="bgblur_1_19_1529_clip_path" transform="translate(1.19995 -29.8)"><path d="M84 49C84 51.2 82.2 53 80 53L18 53C15.8 53 14 51.2 14 49C14 46.8 15.8 45 18 45L35 45L80 45C82.2 45 84 46.8 84 49Z"/>
</clipPath><filter id="filter2_d_19_1529" x="2.80005" y="56.8" width="54.3999" height="38.3999" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
<feOffset dx="5" dy="5"/>
<feGaussianBlur stdDeviation="5"/>
<feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_19_1529"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_19_1529" result="shape"/>
</filter>
<clipPath id="bgblur_2_19_1529_clip_path" transform="translate(-2.80005 -56.8)"><path d="M42 76C42 78.2 40.2 80 38 80L22 80C19.8 80 18 78.2 18 76C18 73.8 19.8 72 22 72L38 72C40.2 72 42 73.8 42 76Z"/>
</clipPath><linearGradient id="paint0_linear_19_1529" x1="27.2859" y1="48.4459" x2="98.1778" y2="65.0187" gradientUnits="userSpaceOnUse">
<stop stop-color="#0E4185"/>
<stop offset="1" stop-color="#0064EB"/>
</linearGradient>
<linearGradient id="paint1_linear_19_1529" x1="24.4612" y1="39.9416" x2="53.1455" y2="90.0961" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint2_linear_19_1529" x1="26.6406" y1="45.5672" x2="26.6738" y2="54.4878" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint3_linear_19_1529" x1="22.1551" y1="51.7265" x2="23.9495" y2="39.0494" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint4_linear_19_1529" x1="22.3339" y1="72.5672" x2="22.4309" y2="81.4869" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint5_linear_19_1529" x1="20.796" y1="78.7265" x2="25.3571" y2="67.6785" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
</defs>
</svg>
                    </div>
                    <div style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">Accept in-store + remote payments</div>
                        <div style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Take payments anywhere—fast and secure.</div>
                    </div>
                </div>
            </div>
            <!-- Second Row -->
            <div style="align-self: stretch; justify-content: center; align-items: flex-start; gap: 24px; display: inline-flex">
                <!-- Card 4 -->
                <div style="width: 373px; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120" fill="none">
  <path fill-rule="evenodd" clip-rule="evenodd" d="M23.2729 39.5353C23.2729 30.3975 30.6806 22.9899 39.8184 22.9899H89.4548C98.5925 22.9899 106 30.3975 106 39.5353V78.1414C106 87.2792 98.5925 94.6868 89.4548 94.6868H75.5394L66.7119 104.775C66.1883 105.374 65.4317 105.717 64.6366 105.717C63.8414 105.717 63.0849 105.374 62.5612 104.775L53.7338 94.6868H39.8184C30.6806 94.6868 23.2729 87.2792 23.2729 78.1414V39.5353Z" fill="url(#paint0_linear_19_1576)"/>
  <path fill-rule="evenodd" clip-rule="evenodd" d="M23.2729 39.5353C23.2729 30.3975 30.6806 22.9899 39.8184 22.9899H89.4548C98.5925 22.9899 106 30.3975 106 39.5353V78.1414C106 87.2792 98.5925 94.6868 89.4548 94.6868H75.5394L66.7119 104.775C66.1883 105.374 65.4317 105.717 64.6366 105.717C63.8414 105.717 63.0849 105.374 62.5612 104.775L53.7338 94.6868H39.8184C30.6806 94.6868 23.2729 87.2792 23.2729 78.1414V39.5353Z" fill="url(#paint1_linear_19_1576)"/>
  <foreignObject x="-19.2728" y="-19.8283" width="141.273" height="141.273"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(14.64px);clip-path:url(#bgblur_0_19_1576_clip_path);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="29.2728" d="M26.5459 10.1339H76.1816C84.9387 10.1339 92.0381 17.2333 92.0381 25.9904V64.5958C92.0381 73.3529 84.9387 80.4523 76.1816 80.4523H61.9531L61.748 80.6876L52.9199 90.7765C52.5272 91.2251 51.9594 91.4825 51.3633 91.4825C50.7671 91.4824 50.1993 91.2252 49.8066 90.7765L40.9795 80.6876L40.7734 80.4523H26.5459C17.7888 80.4523 10.6895 73.3529 10.6895 64.5958V25.9904C10.6895 17.2333 17.7888 10.1339 26.5459 10.1339Z" fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint2_linear_19_1576)" stroke-width="1.37879"/>
  <foreignObject x="11.3787" y="5.30805" width="79.9696" height="79.9696"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_1_19_1576_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter1_d_19_1576)" data-figma-bg-blur-radius="20.6818">
    <path d="M54.0525 28.136C53.7671 26.8807 52.651 25.9899 51.3636 25.9899C50.0762 25.9899 48.9601 26.8807 48.6747 28.136L47.1489 34.8457C46.4432 37.9492 44.0199 40.3726 40.9164 41.0782L34.2066 42.604C32.9514 42.8894 32.0605 44.0055 32.0605 45.2929C32.0605 46.5803 32.9514 47.6964 34.2066 47.9818L40.9164 49.5076C44.0199 50.2132 46.4432 52.6366 47.1489 55.7401L48.6747 62.4498C48.9601 63.7051 50.0762 64.5959 51.3636 64.5959C52.651 64.5959 53.7671 63.7051 54.0525 62.4498L55.5783 55.7401C56.2839 52.6366 58.7073 50.2132 61.8108 49.5076L68.5205 47.9818C69.7758 47.6964 70.6666 46.5803 70.6666 45.2929C70.6666 44.0055 69.7758 42.8894 68.5205 42.604L61.8108 41.0782C58.7073 40.3726 56.2839 37.9492 55.5783 34.8457L54.0525 28.136Z" fill="url(#paint3_linear_19_1576)"/>
    <path d="M51.3633 26.6793C52.3288 26.6793 53.1658 27.3474 53.3799 28.2887L54.9062 34.9987C55.6708 38.3607 58.2961 40.9862 61.6582 41.7506L68.3672 43.276C69.3085 43.49 69.9774 44.3272 69.9775 45.2926C69.9775 46.2581 69.3086 47.0952 68.3672 47.3092L61.6582 48.8356C58.2961 49.6 55.6707 52.2254 54.9062 55.5875L53.3799 62.2965C53.1658 63.2379 52.3288 63.9069 51.3633 63.9069C50.3979 63.9067 49.5607 63.2378 49.3467 62.2965L47.8213 55.5875C47.0568 52.2254 44.4314 49.6001 41.0693 48.8356L34.3594 47.3092C33.4181 47.0951 32.75 46.2581 32.75 45.2926C32.7501 44.3272 33.4181 43.49 34.3594 43.276L41.0693 41.7506C44.4314 40.9861 47.0568 38.3607 47.8213 34.9987L49.3467 28.2887C49.5607 27.3474 50.3979 26.6795 51.3633 26.6793Z" stroke="url(#paint4_linear_19_1576)" stroke-width="1.37879"/>
  </g>
  <defs>
    <clipPath id="bgblur_0_19_1576_clip_path" transform="translate(19.2728 19.8283)"><path d="M26.5459 10.1339H76.1816C84.9387 10.1339 92.0381 17.2333 92.0381 25.9904V64.5958C92.0381 73.3529 84.9387 80.4523 76.1816 80.4523H61.9531L61.748 80.6876L52.9199 90.7765C52.5272 91.2251 51.9594 91.4825 51.3633 91.4825C50.7671 91.4824 50.1993 91.2252 49.8066 90.7765L40.9795 80.6876L40.7734 80.4523H26.5459C17.7888 80.4523 10.6895 73.3529 10.6895 64.5958V25.9904C10.6895 17.2333 17.7888 10.1339 26.5459 10.1339Z"/>
  </clipPath><filter id="filter1_d_19_1576" x="11.3787" y="5.30805" width="79.9696" height="79.9696" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
  <feFlood flood-opacity="0" result="BackgroundImageFix"/>
  <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
  <feOffset dx="6.89394" dy="6.89394"/>
  <feGaussianBlur stdDeviation="6.89394"/>
  <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
  <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_19_1576"/>
  <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_19_1576" result="shape"/>
</filter>
<clipPath id="bgblur_1_19_1576_clip_path" transform="translate(-11.3787 -5.30805)"><path d="M54.0525 28.136C53.7671 26.8807 52.651 25.9899 51.3636 25.9899C50.0762 25.9899 48.9601 26.8807 48.6747 28.136L47.1489 34.8457C46.4432 37.9492 44.0199 40.3726 40.9164 41.0782L34.2066 42.604C32.9514 42.8894 32.0605 44.0055 32.0605 45.2929C32.0605 46.5803 32.9514 47.6964 34.2066 47.9818L40.9164 49.5076C44.0199 50.2132 46.4432 52.6366 47.1489 55.7401L48.6747 62.4498C48.9601 63.7051 50.0762 64.5959 51.3636 64.5959C52.651 64.5959 53.7671 63.7051 54.0525 62.4498L55.5783 55.7401C56.2839 52.6366 58.7073 50.2132 61.8108 49.5076L68.5205 47.9818C69.7758 47.6964 70.6666 46.5803 70.6666 45.2929C70.6666 44.0055 69.7758 42.8894 68.5205 42.604L61.8108 41.0782C58.7073 40.3726 56.2839 37.9492 55.5783 34.8457L54.0525 28.136Z"/>
</clipPath><linearGradient id="paint0_linear_19_1576" x1="128.949" y1="122.432" x2="55.5711" y2="36.5889" gradientUnits="userSpaceOnUse">
<stop offset="0.00265844" stop-color="#FF37DF"/>
<stop offset="1" stop-color="#6E00FF"/>
</linearGradient>
<linearGradient id="paint1_linear_19_1576" x1="23.2729" y1="64.3535" x2="106" y2="64.3535" gradientUnits="userSpaceOnUse">
<stop stop-color="#0E4185"/>
<stop offset="1" stop-color="#0064EB"/>
</linearGradient>
<linearGradient id="paint2_linear_19_1576" x1="23.1688" y1="19.0823" x2="75.94" y2="84.4407" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint3_linear_19_1576" x1="67.9295" y1="32.9613" x2="24.926" y2="34.3635" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint4_linear_19_1576" x1="38.206" y1="30.4875" x2="62.8326" y2="60.9881" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
</defs>
</svg>
                    </div>
                    <div style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">Use AI to drive daily decisions</div>
                        <div style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Let AI guide smarter, faster business moves.</div>
                    </div>
                </div>
                <!-- Card 5 -->
                <div style="width: 373px; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div style="width: 120px; height: 122px; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="120" height="122" viewBox="0 0 120 122" fill="none">
  <rect x="39.4133" y="25.649" width="69.1268" height="79.3083" rx="8" transform="rotate(12.2589 39.4133 25.649)" fill="url(#paint0_linear_19_1585)"/>
  <foreignObject x="-15.2728" y="-11.1257" width="127.672" height="137.854"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(14.64px);clip-path:url(#bgblur_0_19_1585_clip_path);height:100%;width:100%"></div></foreignObject><g data-figma-bg-blur-radius="29.2728">
    <mask id="path-2-inside-1_19_1585" fill="white">
      <rect x="14" y="18.1471" width="69.1268" height="79.3083" rx="8"/>
    </mask>
    <rect x="14" y="18.1471" width="69.1268" height="79.3083" rx="8" fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_19_1585)" stroke-width="24" mask="url(#path-2-inside-1_19_1585)"/>
  </g>
  <foreignObject x="1.89216" y="21.5793" width="93.3426" height="78.8744"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_1_19_1585_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter1_d_19_1585)" data-figma-bg-blur-radius="20.6818">
    <path d="M26.2868 79.7718H55.9891C58.0685 79.7718 59.7019 78.1211 59.7019 76.0207C59.7019 73.9199 58.0685 72.2697 55.9891 72.2697H26.2868C24.2074 72.2697 22.574 73.9199 22.574 76.0207C22.574 78.1211 24.2074 79.7718 26.2868 79.7718Z" fill="url(#paint2_linear_19_1585)"/>
    <path d="M26.2868 64.7675H70.8403C72.9197 64.7675 74.5531 63.1168 74.5531 61.0165C74.5531 58.9156 72.9197 57.2654 70.8403 57.2654H26.2868C24.2074 57.2654 22.574 58.9156 22.574 61.0165C22.574 63.1168 24.2074 64.7675 26.2868 64.7675Z" fill="url(#paint3_linear_19_1585)"/>
    <path d="M26.2868 49.7632H70.8403C72.9197 49.7632 74.5531 48.1125 74.5531 46.0122C74.5531 43.9113 72.9197 42.2611 70.8403 42.2611H26.2868C24.2074 42.2611 22.574 43.9113 22.574 46.0122C22.574 48.1125 24.2074 49.7632 26.2868 49.7632Z" fill="url(#paint4_linear_19_1585)"/>
    <path d="M26.2869 72.7689H55.989C57.7879 72.7689 59.2029 74.1909 59.2029 76.0209C59.2028 77.8503 57.7878 79.2728 55.989 79.2728H26.2869C24.4881 79.2728 23.0731 77.8503 23.073 76.0209C23.073 74.1909 24.488 72.7689 26.2869 72.7689ZM26.2869 57.765H70.8406C72.6391 57.7652 74.0532 59.1864 74.0535 61.016C74.0535 62.8454 72.6392 64.2678 70.8406 64.2679H26.2869C24.4881 64.2679 23.073 62.8455 23.073 61.016C23.0732 59.1863 24.4882 57.765 26.2869 57.765ZM26.2869 42.7601H70.8406C72.6393 42.7603 74.0534 44.1823 74.0535 46.0121C74.0535 47.8415 72.6392 49.2639 70.8406 49.264H26.2869C24.4881 49.264 23.073 47.8416 23.073 46.0121C23.073 44.1822 24.488 42.7601 26.2869 42.7601Z" stroke="url(#paint5_linear_19_1585)" stroke-width="0.998557"/>
  </g>
  <foreignObject x="16.8966" y="-13.7879" width="63.87" height="63.87"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_2_19_1585_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter2_d_19_1585)" data-figma-bg-blur-radius="20.6818">
    <circle cx="48.8316" cy="18.1471" r="11.2532" fill="url(#paint6_linear_19_1585)"/>
    <circle cx="48.8316" cy="18.1471" r="10.7532" stroke="url(#paint7_linear_19_1585)"/>
  </g>
  <defs>
    <clipPath id="bgblur_0_19_1585_clip_path" transform="translate(15.2728 11.1257)"><rect x="14" y="18.1471" width="69.1268" height="79.3083" rx="8"/>
  </clipPath><filter id="filter1_d_19_1585" x="1.89216" y="21.5793" width="93.3426" height="78.8744" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
  <feFlood flood-opacity="0" result="BackgroundImageFix"/>
  <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
  <feOffset dx="6.89394" dy="6.89394"/>
  <feGaussianBlur stdDeviation="6.89394"/>
  <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
  <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_19_1585"/>
  <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_19_1585" result="shape"/>
</filter>
<clipPath id="bgblur_1_19_1585_clip_path" transform="translate(-1.89216 -21.5793)"><path d="M26.2868 79.7718H55.9891C58.0685 79.7718 59.7019 78.1211 59.7019 76.0207C59.7019 73.9199 58.0685 72.2697 55.9891 72.2697H26.2868C24.2074 72.2697 22.574 73.9199 22.574 76.0207C22.574 78.1211 24.2074 79.7718 26.2868 79.7718Z"/>
<path d="M26.2868 64.7675H70.8403C72.9197 64.7675 74.5531 63.1168 74.5531 61.0165C74.5531 58.9156 72.9197 57.2654 70.8403 57.2654H26.2868C24.2074 57.2654 22.574 58.9156 22.574 61.0165C22.574 63.1168 24.2074 64.7675 26.2868 64.7675Z"/>
<path d="M26.2868 49.7632H70.8403C72.9197 49.7632 74.5531 48.1125 74.5531 46.0122C74.5531 43.9113 72.9197 42.2611 70.8403 42.2611H26.2868C24.2074 42.2611 22.574 43.9113 22.574 46.0122C22.574 48.1125 24.2074 49.7632 26.2868 49.7632Z"/>
</clipPath><filter id="filter2_d_19_1585" x="16.8966" y="-13.7879" width="63.87" height="63.87" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
<feOffset dx="6.89394" dy="6.89394"/>
<feGaussianBlur stdDeviation="6.89394"/>
<feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_19_1585"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_19_1585" result="shape"/>
</filter>
<clipPath id="bgblur_2_19_1585_clip_path" transform="translate(-16.8966 13.7879)"><circle cx="48.8316" cy="18.1471" r="11.2532"/>
</clipPath><linearGradient id="paint0_linear_19_1585" x1="39.4133" y1="65.3032" x2="108.54" y2="65.3032" gradientUnits="userSpaceOnUse">
<stop stop-color="#0E4185"/>
<stop offset="1" stop-color="#0064EB"/>
</linearGradient>
<linearGradient id="paint1_linear_19_1585" x1="25.0039" y1="27.3866" x2="76.6049" y2="83.0912" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint2_linear_19_1585" x1="70.8678" y1="49.0348" x2="13.0245" y2="51.6482" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint3_linear_19_1585" x1="70.8678" y1="49.0348" x2="13.0245" y2="51.6482" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint4_linear_19_1585" x1="70.8678" y1="49.0348" x2="13.0245" y2="51.6482" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint5_linear_19_1585" x1="30.8482" y1="46.6312" x2="52.143" y2="83.1782" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint6_linear_19_1585" x1="58.4891" y1="10.9581" x2="33.4191" y2="11.7755" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint7_linear_19_1585" x1="41.161" y1="9.51595" x2="55.5177" y2="27.2971" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
</defs>
</svg>
                    </div>
                    <div style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">Sync finances to QuickBooks</div>
                        <div style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Keep books clean with automatic syncing.</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonials Section -->
        <div id="customers" style="align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 100px; padding-bottom: 100px; position: relative; background: var(--Base-Color-Secondary-BG, #F9FBFC); overflow: hidden; flex-direction: column; justify-content: center; align-items: center; gap: 80px; display: inline-flex">
            <div style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                <div style="width: 549px; color: var(--Text-Color-Primary-Text, #111111); font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 37.40px; word-wrap: break-word">What People Are Saying About Tillmate</div>
                <div style="width: 464px; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">Tillmate helped us cut response times in half while keeping our engineers looped in—without endless Slack messages.</div>
            </div>
            
            <div style="width: 1072px; height: 576.17px; position: relative">
                <!-- Card 1 - Top Left -->
                <div style="width: 336px; height: 283.99px; left: 0px; top: 0px; position: absolute; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px">
                    <div style="width: 272px; height: 108.19px; left: 32px; top: 32px; position: absolute; overflow: hidden">
                        <div style="left: 0px; top: 0px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word">Super Easy to Use</div>
                        <div style="width: 260.59px; height: 64.59px; left: 0px; top: 39.80px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Tillmate makes our daily operations fast and stress-free.</div>
                    </div>
                    <div style="width: 272px; height: 48px; left: 32px; top: 180.19px; position: absolute; overflow: hidden">
                        <div style="width: 200px; height: 48px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                            <div style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute; background: #E8E4F7; overflow: hidden; border-radius: 999px">
                                <img style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute" src="https://placehold.co/48x48" />
                            </div>
                            <div style="left: 64px; top: -0.09px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Omar</div>
                            <div style="left: 64px; top: 25.70px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word">Fenntech</div>
                        </div>
                        <div style="width: 48px; height: 48px; left: 224px; top: 0px; position: absolute; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" style="flex-shrink: 0;">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" fill="#0077B5"/>
                            </svg>
                        </div>
                    </div>
                    <div style="width: 336px; height: 283.99px; left: 0px; top: 0px; position: absolute; border-radius: 12px; border: 1px #E9EBF1 solid"></div>
                </div>
                
                <!-- Card 2 - Bottom Left -->
                <div style="width: 336px; height: 283.99px; left: 0px; top: 292.19px; position: absolute; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px">
                    <div style="width: 272px; height: 108.19px; left: 32px; top: 32px; position: absolute; overflow: hidden">
                        <div style="left: 0px; top: 0px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word">All-in-One Tool</div>
                        <div style="width: 254.42px; height: 64.59px; left: 0px; top: 39.80px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Everything we need—sales, inventory, and digital products—is finally in one place.</div>
                    </div>
                    <div style="width: 272px; height: 48px; left: 32px; top: 180.19px; position: absolute; overflow: hidden">
                        <div style="width: 200px; height: 48px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                            <div style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute; background: #E8E4F7; overflow: hidden; border-radius: 999px">
                                <img style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute" src="https://placehold.co/48x48" />
                            </div>
                            <div style="left: 64px; top: -0.10px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Dean</div>
                            <div style="left: 64px; top: 25.70px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word">Hardware Express</div>
                        </div>
                        <div style="width: 48px; height: 48px; left: 224px; top: 0px; position: absolute; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" style="flex-shrink: 0;">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.98-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.98-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" fill="#E4405F"/>
                            </svg>
                        </div>
                    </div>
                    <div style="width: 336px; height: 283.99px; left: 0px; top: 0px; position: absolute; border-radius: 12px; border: 1px #E9EBF1 solid"></div>
                </div>
                
                <!-- Card 3 - Top Middle -->
                <div style="width: 336px; height: 283.99px; left: 368px; top: 0px; position: absolute; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px">
                    <div style="width: 272px; height: 131.99px; left: 32px; top: 32px; position: absolute; overflow: hidden">
                        <div style="left: 0px; top: 0px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word">Fast Setup</div>
                        <div style="width: 273.14px; height: 88.39px; left: 0px; top: 39.80px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">We were fully up and selling digital goods within minutes.</div>
                    </div>
                    <div style="width: 272px; height: 48px; left: 32px; top: 203.99px; position: absolute; overflow: hidden">
                        <div style="width: 200px; height: 48px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                            <div style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute; background: #E8E4F7; overflow: hidden; border-radius: 999px">
                                <img style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute" src="https://placehold.co/48x48" />
                            </div>
                            <div style="left: 64px; top: -0.10px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Adrian</div>
                            <div style="left: 64px; top: 25.70px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word">Lagooona</div>
                        </div>
                        <div style="width: 48px; height: 48px; left: 224px; top: 0px; position: absolute; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" style="flex-shrink: 0;">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" fill="#0077B5"/>
                            </svg>
                        </div>
                    </div>
                    <div style="width: 336px; height: 283.99px; left: 0px; top: 0px; position: absolute; border-radius: 12px; border: 1px #E9EBF1 solid"></div>
                </div>
                
                <!-- Card 4 - Bottom Middle -->
                <div style="width: 336px; height: 283.99px; left: 368px; top: 292.19px; position: absolute; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px">
                    <div style="width: 272px; height: 108.18px; left: 32px; top: 32px; position: absolute; overflow: hidden">
                        <div style="left: 0px; top: 0px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word">Wholesale Made Simple</div>
                        <div style="width: 260.59px; height: 64.60px; left: 0px; top: 39.79px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Reordering stock inside the app saves us hours every week.</div>
                    </div>
                    <div style="width: 272px; height: 48px; left: 32px; top: 180.18px; position: absolute; overflow: hidden">
                        <div style="width: 200px; height: 48px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                            <div style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute; background: #E8E4F7; overflow: hidden; border-radius: 999px">
                                <img style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute" src="https://placehold.co/48x48" />
                            </div>
                            <div style="left: 64px; top: -0.09px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Dale</div>
                            <div style="left: 64px; top: 25.71px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word">Merchandiser</div>
                        </div>
                        <div style="width: 48px; height: 48px; left: 224px; top: 0px; position: absolute; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" style="flex-shrink: 0;">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" fill="#0077B5"/>
                            </svg>
                        </div>
                    </div>
                    <div style="width: 336px; height: 283.99px; left: 0px; top: 0px; position: absolute; border-radius: 12px; border: 1px #E9EBF1 solid"></div>
                </div>
                
                <!-- Card 5 - Top Right -->
                <div style="width: 336px; height: 283.99px; left: 736px; top: 0px; position: absolute; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px">
                    <div style="width: 272px; height: 108.19px; left: 32px; top: 32px; position: absolute; overflow: hidden">
                        <div style="left: 0px; top: 0px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word">Smooth Checkout</div>
                        <div style="width: 254.42px; height: 64.59px; left: 0px; top: 39.80px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">QR payments and instant receipts made our checkout process faster.</div>
                    </div>
                    <div style="width: 272px; height: 48px; left: 32px; top: 180.19px; position: absolute; overflow: hidden">
                        <div style="width: 200px; height: 48px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                            <div style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute; background: #E8E4F7; overflow: hidden; border-radius: 999px">
                                <img style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute" src="https://placehold.co/48x48" />
                            </div>
                            <div style="left: 64px; top: -0.09px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Cynara</div>
                            <div style="left: 64px; top: 25.70px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word">Freelancer</div>
                        </div>
                        <div style="width: 48px; height: 48px; left: 224px; top: 0px; position: absolute; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" style="flex-shrink: 0;">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.98-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.98-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" fill="#E4405F"/>
                            </svg>
                        </div>
                    </div>
                    <div style="width: 336px; height: 283.99px; left: 0px; top: 0px; position: absolute; border-radius: 12px; border: 1px #E9EBF1 solid"></div>
                </div>
                
                <!-- Card 6 - Bottom Right -->
                <div style="width: 336px; height: 283.99px; left: 736px; top: 292.19px; position: absolute; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px">
                    <div style="width: 272px; height: 108.19px; left: 32px; top: 32px; position: absolute; overflow: hidden">
                        <div style="left: 0px; top: 0px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word">Helpful AI Assistant</div>
                        <div style="width: 260.59px; height: 64.59px; left: 0px; top: 39.80px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Tilly gives smart reminders that actually improve how we run the business.</div>
                    </div>
                    <div style="width: 272px; height: 48px; left: 32px; top: 180.19px; position: absolute; overflow: hidden">
                        <div style="width: 200px; height: 48px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                            <div style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute; background: #E8E4F7; overflow: hidden; border-radius: 999px">
                                <img style="width: 48px; height: 48px; left: 0px; top: 0px; position: absolute" src="https://placehold.co/48x48" />
                            </div>
                            <div style="left: 64px; top: -0.10px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word">Matthew Lewis</div>
                            <div style="left: 64px; top: 25.70px; position: absolute; justify-content: center; display: flex; flex-direction: column; color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word">Lewis Farms</div>
                        </div>
                        <div style="width: 48px; height: 48px; left: 224px; top: 0px; position: absolute; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" style="flex-shrink: 0;">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.98-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.98-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" fill="#E4405F"/>
                            </svg>
                        </div>
                    </div>
                    <div style="width: 336px; height: 283.99px; left: 0px; top: 0px; position: absolute; border-radius: 12px; border: 1px #E9EBF1 solid"></div>
                </div>
            </div>
            
            <div style="width: 1440px; height: 268px; left: 0px; top: 813.89px; position: absolute; background: linear-gradient(180deg, rgba(233, 235, 241, 0) 0%, #E9EBF1 100%)"></div>
            
            <div style="z-index:100; padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                <div style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Follow us on Social Media</div>
            </div>
        </div>
    </section>

    <!-- Features Deep-dives Section -->
    <section id="product" style="align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 100px; padding-bottom: 100px; background: white; overflow: hidden;">
        <div style="max-width: 1440px; margin: 0 auto; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 80px; display: flex">
            <div style="display: flex; width: 1240px; justify-content: center; align-items: center; margin: 0 auto;">
                <div style="color: var(--Text-Color-Primary-Text, #111); font-family: Poppins; font-size: 34px; font-style: normal; font-weight: 500; line-height: 110%; letter-spacing: -0.68px; word-wrap: break-word">Features Deep-dives</div>
            </div>

            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex">
                <!-- Left side - Accordion Items -->
                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                    
                    <!-- Point-of-Sale (Expanded by default) -->
                    <div class="feature-accordion-item active" data-feature="pos" style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px; word-wrap: break-word">Point-of-Sale</div>
                            <div class="feature-icon" style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path opacity="0.8" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="feature-content" style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Fast checkout</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Discounts + coupons</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Customer profiles</div>
                                    </div>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Offline mode</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Multi-staff roles + permissions</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Cash drawer management</div>
                                    </div>
                                </div>
                            </div>
                            <div style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> Shorter lines, easier training.</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Payments -->
                    <div class="feature-accordion-item" data-feature="payments" style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">Payments</div>
                            <div class="feature-icon" style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="feature-content" style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">In-store card acceptance</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">QR + remote pay links</div>
                                    </div>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Tap-to-Pay where supported</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Unified settlement + reporting</div>
                                    </div>
                                </div>
                            </div>
                            <div style="align-self: stretch; color: #969696; font-size: 16px; font-family: Poppins; font-weight: 400;">Your shop gets one payment layer — simple, seamless, regional.</div>
                        </div>
                    </div>

                    <!-- Digital Products Marketplace -->
                    <div class="feature-accordion-item" data-feature="digital-products" style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">Digital Products Marketplace</div>
                            <div class="feature-icon" style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="feature-content" style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div style="align-self: stretch; color: #111111; font-size: 16px; font-family: Poppins; font-weight: 400;">Offer 10,000+ SKUs across:</div>
                            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Telecom top-ups + data</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Streaming & entertainment</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Gaming + gift cards</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Fintech + utility credit</div>
                                    </div>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Always in stock</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Automatic delivery</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Merchant earns commissions</div>
                                    </div>
                                </div>
                            </div>
                            <div style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> New revenue lines without cash investment.</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Inventory Intelligence -->
                    <div class="feature-accordion-item" data-feature="inventory" style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">Inventory Intelligence</div>
                            <div class="feature-icon" style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="feature-content" style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Product + variant tracking</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Purchase + vendor logging</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Expiration tracking</div>
                                    </div>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Price + margin controls</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">COGS visibility</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Low-stock automation + smart reorders</div>
                                    </div>
                                </div>
                            </div>
                            <div style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> Less spoilage. More margin. Zero blind spots.</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- AI Assistant — Tilly -->
                    <div class="feature-accordion-item" data-feature="tilly" style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">AI Assistant — Tilly</div>
                            <div class="feature-icon" style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="feature-content" style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Sales coaching</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Growth insights</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">No-code campaigns</div>
                                    </div>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Visual + voice input</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Reporting</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Training + onboarding</div>
                                    </div>
                                </div>
                            </div>
                            <div style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> An AI partner that grows your business without replacing your team.</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Staff & Permissions -->
                    <div class="feature-accordion-item" data-feature="staff" style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">Staff & Permissions</div>
                            <div class="feature-icon" style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="feature-content" style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Granular role controls</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Clock-in + commission tracking</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Activity logs</div>
                                    </div>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Pin + biometrics security</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Personal staff performance stats</div>
                                    </div>
                                </div>
                            </div>
                            <div style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> Run your team with trust, transparency, and accountability.</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Reporting & Insights -->
                    <div class="feature-accordion-item" data-feature="reporting" style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">Reporting & Insights</div>
                            <div class="feature-icon" style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="feature-content" style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Sales + tax breakdowns</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Top performing products</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Hour-by-hour breakdown</div>
                                    </div>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Payment method analytics</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Export CSV for taxes/accounting</div>
                                    </div>
                                </div>
                            </div>
                            <div style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> Real data. Real decisions. Real growth.</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Accounting Sync — QuickBooks -->
                    <div class="feature-accordion-item" data-feature="quickbooks" style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">Accounting Sync — QuickBooks</div>
                            <div class="feature-icon" style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="feature-content" style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Direct QuickBooks Online integration</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Auto-sync sales, expenses & taxes</div>
                                    </div>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Tax-ready in real-time</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Reduce bookkeeping costs</div>
                                    </div>
                                </div>
                            </div>
                            <div style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> Stop double-entering your sales. Tax prep is done for you.</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Wholesale Marketplace (Beta) -->
                    <div class="feature-accordion-item" data-feature="wholesale" style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">Wholesale Marketplace (Beta)</div>
                            <div class="feature-icon" style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="feature-content" style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Browse 20,000+ wholesale brands</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Order directly in Till</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Auto-sync new products to inventory</div>
                                    </div>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Pay 60 days later</div>
                                    </div>
                                    <div style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: center; align-items: center; gap: 7px; display: flex">
                                        <div style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">Better pricing on trending products</div>
                                    </div>
                                </div>
                            </div>
                            <div style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> Fresher catalog. Better margins. Zero upfront risk.</span></div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right side - Feature Image -->
                <div id="feature-image-container" style="width: 580px; height: 1028px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 20px; border: 10px solid rgba(255, 255, 255, 0.14); box-shadow: 0 26.956px 31.103px -23.846px rgba(39, 44, 48, 0.10), 0 14.515px 41.471px 0 rgba(39, 44, 48, 0.05), 0 0 0 1.037px rgba(39, 44, 48, 0.10), 0 4.147px 9.331px 0 rgba(39, 44, 48, 0.07);">
                    <img id="feature-image" src="{{url('/')}}/landlord/images/features_deepdive_pos.jpg" alt="Point-of-Sale" style="width: 100%; height: 100%; object-fit: cover; transition: opacity 0.3s ease;">
                    
                    <!-- Gradient Overlay -->
                    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div>
                    
                    <!-- Text Overlays for Each Feature -->
                    <!-- Point-of-Sale -->
                    <div class="feature-overlay" data-feature="pos" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 1;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Point-of-Sale</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">An intuitive checkout built to handle real-world retail.</div>
                        </div>
                    </div>
                    
                    <!-- Payments -->
                    <div class="feature-overlay" data-feature="payments" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: inline-flex">
                            <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                                <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Payments</div>
                                <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Accept payments anywhere—fast and secure.</div>
                            </div>
                            <div style="padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; background: linear-gradient(90deg, #185953 0%, #708729 82%, #A7D711 100%); border-radius: 26px; outline: 4px #DCE4F0 solid; backdrop-filter: blur(6.95px); justify-content: center; align-items: flex-start; gap: 10px; display: inline-flex">
                                <div style="color: white; font-size: 14px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Supports 24+ markets across Central America + the Caribbean</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Digital Products Marketplace -->
                    <div class="feature-overlay" data-feature="digital-products" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Digital Products Marketplace</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Unlock new profit streams — no inventory required.</div>
                        </div>
                    </div>
                    
                    <!-- Inventory Intelligence -->
                    <div class="feature-overlay" data-feature="inventory" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Inventory Intelligence</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Keep shelves productive and costs tight.</div>
                        </div>
                    </div>
                    
                    <!-- AI Assistant — Tilly -->
                    <div class="feature-overlay" data-feature="tilly" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">AI Assistant — Tilly</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Your everyday business co-pilot</div>
                        </div>
                    </div>
                    
                    <!-- Staff & Permissions -->
                    <div class="feature-overlay" data-feature="staff" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Staff & Permissions</div>
                        </div>
                    </div>
                    
                    <!-- Reporting & Insights -->
                    <div class="feature-overlay" data-feature="reporting" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Reporting & Insights</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Clear answers in seconds.</div>
                        </div>
                    </div>
                    
                    <!-- Accounting Sync — QuickBooks -->
                    <div class="feature-overlay" data-feature="quickbooks" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Accounting Sync — QuickBooks</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Automated accounting that just works.</div>
                        </div>
                    </div>
                    
                    <!-- Wholesale Marketplace (Beta) -->
                    <div class="feature-overlay" data-feature="wholesale" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Wholesale Marketplace (Beta)</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Source goods and reorder directly from approved suppliers.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Features Deep-dives Section -->

    <!-- Integration Section -->
    <section id="integrations" style="width: 100%; height: 589px; position: relative; background: #F9FBFC; overflow: hidden;">
        <!-- Background gradient circles -->
        <div style="width: 1896.34px; height: 832.28px; left: calc(50% - 948.17px); top: -316px; position: absolute;">
            <div style="width: 1896.34px; height: 832.28px; left: 0px; top: 0px; position: absolute; background: radial-gradient(ellipse 50.00% 50.00% at 50.00% 50.00%, white 0%, rgba(255, 255, 255, 0) 91%)"></div>
            <div style="width: 1896.34px; height: 1896.34px; left: 0px; top: -532.03px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px"></div>
            <div style="width: 1632.96px; height: 1632.96px; left: 131.69px; top: -400.34px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px"></div>
            <div style="width: 1369.58px; height: 1369.58px; left: 263.38px; top: -268.65px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px"></div>
            <div style="width: 1106.20px; height: 1106.20px; left: 395.07px; top: -136.96px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px"></div>
            <div style="width: 842.82px; height: 842.82px; left: 526.76px; top: -5.27px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px"></div>
        </div>
        
        <!-- Header Container -->
        <div style="width: 533px; left: calc(50% - 266.5px); top: 100.28px; position: absolute; flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex">
            <div style="align-self: stretch; text-align: center; color: var(--Text-Color-Primary-Text, #111111); font-size: 50px; font-family: Poppins; font-weight: 500; line-height: 55px; word-wrap: break-word">Integrate effortlessly.<br/>Collaborate better.</div>
            <div style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">Tillmate integrates with leading providers to enable payments, digital product fulfillment, and accounting — while keeping operators inside one seamless workflow.</div>
        </div>
        
        <!-- Integration Icons - Centered Container: PrepayNation, PowerTranz, QuickBooks -->
        <div style="left: 50%; top: 411.72px; position: absolute; transform: translateX(-50%); display: flex; gap: 40px; align-items: center; justify-content: center;">
            <!-- PrepayNation Logo -->
            <div style="width: 160px; height: 160px; padding: 16px; background: transparent; overflow: hidden; justify-content: center; align-items: center; display: inline-flex">
                <img style="width: 100%; height: 100%; object-fit: contain;" src="{{ url('/') }}/images/integrations/prepaynation_logo.png" alt="PrepayNation" />
            </div>
            
            <!-- PowerTranz Logo -->
            <div style="width: 160px; height: 160px; padding: 16px; background: transparent; overflow: hidden; justify-content: center; align-items: center; display: inline-flex">
                <img style="width: 100%; height: 100%; object-fit: contain;" src="{{ url('/') }}/images/integrations/powertranz_logo.png" alt="PowerTranz" />
            </div>
            
            <!-- QuickBooks Logo -->
            <div style="width: 160px; height: 160px; padding: 16px; background: transparent; overflow: hidden; justify-content: center; align-items: center; display: inline-flex">
                <img style="width: 100%; height: 100%; object-fit: contain;" src="{{ url('/') }}/images/integrations/quickbooks_logo.png" alt="QuickBooks" />
            </div>
        </div>
    </section>
    <!-- End Integration Section -->

    <!-- Get Started in Minutes Section -->
    <section style="width:100%; align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 100px; padding-bottom: 100px; background: white; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: center; gap: 69px; display: inline-flex">
        <div style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
            <div style="align-self: stretch; text-align: center; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">Get Started in Minutes</div>
            <div style="width: 756px; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">Setting up your store is quick and effortless—just three simple steps to start selling and managing your business with ease.</div>
        </div>
        
        <div style="align-self: stretch; justify-content: flex-start; align-items: stretch; display: flex; flex-direction: row;">
            <!-- Step 1: Create Account -->
            <div style="flex: 1 1 0; background: #F9FBFC; overflow: hidden; border-radius: 24px; outline: 1px #E1E1E1 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                <div style="flex: 1 1 auto; align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 40px; padding-bottom: 40px; box-shadow: 0px 1px 3px rgba(47, 43, 67, 0.10); overflow: hidden; flex-direction: column; justify-content: flex-end; align-items: flex-start; gap: 24px; display: flex">
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                        <div style="align-self: stretch; color: var(--Text-Color-Primary-Text, #111111); font-size: 32px; font-family: Poppins; font-weight: 500; line-height: 35.20px; word-wrap: break-word">Create Account</div>
                        <div style="align-self: stretch; height: 36px; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Enter basic business details.</div>
                    </div>
                    <div style="align-self: stretch; height: 168px; position: relative">
                        <div style="padding: 20px; left: 47px; top: 10.72px; position: absolute; background: white; box-shadow: 0px 0px 30.54693031311035px 33.61151123046875px rgba(75.94, 127.96, 152.07, 0.07); border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                                <div style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                                    <div style="width: 39px; height: 39px; position: relative; overflow: hidden; border-radius: 50px">
                                        <div style="width: 39px; height: 39px; left: 0px; top: 0px; position: absolute">
                                            <div style="width: 39px; height: 39px; left: 0px; top: 0px; position: absolute; background: #E8F0F3"></div>
                                            <div style="width: 22.50px; height: 22.50px; left: 8.50px; top: 8px; position: absolute">
                                                <div style="width: 16.88px; height: 16.88px; left: 2.81px; top: 2.81px; position: absolute; border-radius: 9999px; outline: 1.50px #6F97AC solid; outline-offset: -0.75px"></div>
                                                <div style="width: 7.50px; height: 1.25px; left: 7.50px; top: 13.75px; position: absolute; outline: 1.50px #6F97AC solid; outline-offset: -0.75px"></div>
                                                <div style="width: 4.22px; height: 4.22px; left: 9.14px; top: 7.50px; position: absolute; border-radius: 9999px; outline: 1.50px #6F97AC solid; outline-offset: -0.75px"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="width: 203px; height: 19px; position: relative; overflow: hidden">
                                        <div style="width: 180px; height: 19px; left: 11.50px; top: 0px; position: absolute; background: #E8F0F3; border-radius: 25px"></div>
                                    </div>
                                </div>
                                <div style="width: 203px; height: 24px; position: relative; overflow: hidden">
                                    <div style="width: 135px; height: 6.50px; left: 34px; top: 4px; position: absolute; background: #E8F0F3; border-radius: 25px"></div>
                                    <div style="width: 115px; height: 6.50px; left: 44px; top: 13.50px; position: absolute; background: #E8F0F3; border-radius: 25px"></div>
                                </div>
                            </div>
                        </div>
                        <div style="width: 143px; height: 167px; left: 26px; top: 0.72px; position: absolute; background: linear-gradient(270deg, rgba(0, 100, 235, 0.16) 0%, rgba(249, 251, 252, 0) 100%); border-right: 2px #0064EB solid"></div>
                    </div>
                </div>
                <div style="align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; background: #F1F6F8; justify-content: flex-start; align-items: flex-start; gap: 162px; display: inline-flex">
                    <div style="padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; background: white; overflow: hidden; border-radius: 50px; justify-content: center; align-items: center; gap: 7px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M9.55006 15.15L18.0251 6.675C18.2251 6.475 18.4584 6.375 18.7251 6.375C18.9917 6.375 19.2251 6.475 19.4251 6.675C19.6251 6.875 19.7251 7.11267 19.7251 7.388C19.7251 7.66333 19.6251 7.90067 19.4251 8.1L10.2501 17.3C10.0501 17.5 9.81673 17.6 9.55006 17.6C9.28339 17.6 9.05006 17.5 8.85006 17.3L4.55006 13C4.35006 12.8 4.25406 12.5627 4.26206 12.288C4.27006 12.0133 4.37439 11.7757 4.57506 11.575C4.77572 11.3743 5.01339 11.2743 5.28806 11.275C5.56272 11.2757 5.80006 11.3757 6.00006 11.575L9.55006 15.15Z" fill="#696A6A"/>
                        </svg>
                        <div style="opacity: 0.75; color: black; font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Step 1</div>
                    </div>
                </div>
            </div>
            
            <!-- Arrow Connector 1 -->
            <div style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; align-self: center; z-index: 10; margin-left: -10px; margin-right: -10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                    <rect width="42" height="42" rx="21" fill="#6F97AC"/>
                    <path d="M14 21H28M28 21L21 14M28 21L21 28" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            
            <!-- Step 2: Configure Shop -->
            <div style="flex: 1 1 0; background: #F9FBFC; overflow: hidden; border-radius: 24px; outline: 1px #E1E1E1 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                <div style="flex: 1 1 auto; align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 40px; padding-bottom: 40px; box-shadow: 0px 1px 3px rgba(47, 43, 67, 0.10); overflow: hidden; flex-direction: column; justify-content: flex-end; align-items: flex-start; gap: 24px; display: flex">
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                        <div style="align-self: stretch; color: var(--Text-Color-Primary-Text, #111111); font-size: 32px; font-family: Poppins; font-weight: 500; line-height: 35.20px; word-wrap: break-word">Configure Shop</div>
                        <div style="align-self: stretch; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Add inventory, staff, and payment preferences.</div>
                    </div>
                    <div style="align-self: stretch; height: 168px; position: relative">
                        <div style="width: 256.44px; padding: 14.06px; left: 44.45px; top: 76.27px; position: absolute; background: white; box-shadow: 0px 0px 30.54693031311035px 33.61151123046875px rgba(75.94, 127.96, 152.07, 0.07); overflow: hidden; border-radius: 14.06px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 14.06px; display: inline-flex">
                            <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 10.54px; display: inline-flex">
                                <div style="justify-content: flex-start; align-items: flex-start; gap: 10.54px; display: flex">
                                    <div style="width: 35.15px; height: 35.15px; position: relative; overflow: hidden; border-radius: 5.27px">
                                        <div style="width: 35.15px; height: 35.15px; left: -0.06px; top: 0.98px; position: absolute; background: #E8F0F3; border-radius: 43.94px"></div>
                                    </div>
                                    <div style="width: 112.27px; align-self: stretch; flex-direction: column; justify-content: center; align-items: flex-start; gap: 3.51px; display: inline-flex">
                                        <div style="width: 152.90px; height: 14.06px; position: relative; overflow: hidden">
                                            <div style="width: 105.18px; height: 9.45px; left: -0.06px; top: 3.51px; position: absolute; background: #E8F0F3; border-radius: 3.51px"></div>
                                        </div>
                                        <div style="width: 113.36px; height: 14.06px; position: relative; overflow: hidden">
                                            <div style="width: 78px; height: 8.27px; left: -0.06px; top: 3.67px; position: absolute; background: #E8F0F3; border-radius: 3.51px"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="width: 291.89px; padding: 15.82px; left: 22px; top: 29px; position: absolute; background: white; box-shadow: 0px 6.920017242431641px 12.851459503173828px rgba(0, 0, 0, 0.07); overflow: hidden; border-radius: 15.82px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 15.82px; display: inline-flex">
                            <div style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                                <div style="justify-content: flex-start; align-items: flex-start; gap: 11.86px; display: flex">
                                    <div style="width: 39.54px; height: 39.54px; position: relative; overflow: hidden; border-radius: 5.93px">
                                        <div style="width: 39.54px; height: 39.54px; left: 0px; top: 0.49px; position: absolute; background: #E8F0F3; border-radius: 49.43px"></div>
                                    </div>
                                    <div style="align-self: stretch; flex-direction: column; justify-content: center; align-items: flex-start; gap: 3.95px; display: inline-flex">
                                        <div style="width: 113.45px; height: 15.36px; position: relative; overflow: hidden">
                                            <div style="width: 111.08px; height: 10.64px; left: 0px; top: 2.36px; position: absolute; background: #E8F0F3; border-radius: 3.95px"></div>
                                        </div>
                                        <div style="width: 83.90px; height: 15.36px; position: relative; overflow: hidden">
                                            <div style="width: 82.72px; height: 9.45px; left: 0px; top: 2.36px; position: absolute; background: #E8F0F3; border-radius: 3.95px"></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-property-1="Success" style="width: 24px; height: 24px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <g clip-path="url(#clip0_48_8775)">
                                            <path d="M11.8628 0.914551C13.0974 0.914551 13.9881 1.80558 14.5894 2.3833L14.8579 2.63721C14.9444 2.71737 15.0281 2.79268 15.1099 2.86084C15.278 3.00104 15.4019 3.08106 15.4858 3.11572H15.4868C15.554 3.14365 15.6834 3.17163 15.8931 3.18896C16.0946 3.20561 16.322 3.2096 16.5698 3.21338C17.423 3.22649 18.7025 3.21907 19.605 4.12158C20.5072 5.02417 20.4991 6.30364 20.5122 7.15674C20.516 7.40448 20.52 7.63196 20.5366 7.8335C20.5453 7.93807 20.5562 8.02262 20.5688 8.08936L20.6099 8.23877L20.6108 8.24072C20.6455 8.32483 20.7246 8.44871 20.8647 8.6167C21.001 8.78003 21.1651 8.95006 21.3433 9.13623H21.3423C21.9195 9.7378 22.811 10.6278 22.811 11.8628C22.811 13.0972 21.92 13.9872 21.3423 14.5884C21.1644 14.7742 21.002 14.9465 20.8657 15.1099C20.7254 15.2782 20.6455 15.4018 20.6108 15.4858L20.6099 15.4868C20.5819 15.554 20.554 15.6834 20.5366 15.8931C20.52 16.0946 20.516 16.322 20.5122 16.5698C20.4991 17.423 20.5075 18.7025 19.605 19.605C18.7025 20.5075 17.423 20.4991 16.5698 20.5122C16.322 20.516 16.0946 20.52 15.8931 20.5366C15.6834 20.554 15.554 20.5819 15.4868 20.6099L15.4849 20.6108C15.4008 20.6455 15.2775 20.7249 15.1099 20.8647C14.9465 21.001 14.7755 21.1651 14.5894 21.3433L14.5884 21.3423C13.9868 21.9195 13.0974 22.811 11.8628 22.811C10.6283 22.811 9.73743 21.921 9.13623 21.3433L8.86768 21.0884C8.78132 21.0083 8.69738 20.9338 8.61572 20.8657C8.44746 20.7254 8.32373 20.6455 8.23975 20.6108L8.23877 20.6099C8.17165 20.582 8.04284 20.5539 7.8335 20.5366C7.63196 20.52 7.40448 20.516 7.15674 20.5122C6.30364 20.4991 5.02417 20.5072 4.12158 19.605C3.21907 18.7025 3.22649 17.423 3.21338 16.5698C3.2096 16.322 3.20561 16.0946 3.18896 15.8931C3.17163 15.6834 3.14365 15.554 3.11572 15.4868V15.4849C3.08109 15.4008 3.00085 15.2777 2.86084 15.1099C2.79266 15.0281 2.7174 14.9443 2.63721 14.8579L2.3833 14.5894C1.80608 13.9878 0.914551 13.0977 0.914551 11.8628C0.91462 10.6278 1.80659 9.73647 2.38428 9.13525C2.56167 8.94986 2.72489 8.77878 2.86084 8.61572C3.00095 8.44763 3.08107 8.32367 3.11572 8.23975V8.23877C3.14363 8.17167 3.17163 8.04291 3.18896 7.8335C3.20562 7.63196 3.2096 7.40448 3.21338 7.15674V7.15381C3.23075 6.30622 3.21891 5.02425 4.12158 4.12158C5.02419 3.21898 6.30353 3.22649 7.15674 3.21338C7.40439 3.20961 7.63177 3.20561 7.8335 3.18896C8.04383 3.1716 8.17236 3.14408 8.23779 3.1167L8.24072 3.11572C8.32484 3.08109 8.44864 3.00105 8.6167 2.86084C8.7799 2.72468 8.95024 2.56127 9.13623 2.3833L9.37549 2.15479C9.96575 1.59751 10.7822 0.914611 11.8628 0.914551ZM15.5034 9.47803C15.4824 9.48676 15.4629 9.5 15.4468 9.51611L10.7817 14.1821L10.3804 14.5835L9.97803 14.1821L8.27881 12.4819C8.24621 12.4493 8.20187 12.4302 8.15576 12.4302C8.10967 12.4302 8.06531 12.4493 8.03271 12.4819C8.0004 12.5144 7.98203 12.5582 7.98193 12.604C7.98193 12.65 8.00024 12.6945 8.03271 12.7271L10.2573 14.9517L10.314 14.9897C10.3349 14.9984 10.3577 15.0024 10.3804 15.0024C10.4031 15.0024 10.4258 14.9984 10.4468 14.9897C10.4677 14.981 10.4864 14.9677 10.5024 14.9517H10.5034L15.6929 9.76123C15.7089 9.74517 15.7222 9.72652 15.731 9.70557C15.7397 9.68447 15.7437 9.66101 15.7437 9.63818C15.7436 9.61552 15.7396 9.59273 15.731 9.57178C15.7222 9.55082 15.7089 9.53217 15.6929 9.51611C15.6767 9.49997 15.6573 9.48676 15.6362 9.47803C15.6152 9.46938 15.5925 9.46436 15.5698 9.46436C15.5471 9.46439 15.5244 9.46933 15.5034 9.47803Z" fill="#0064EB" stroke="white" stroke-width="1.13601"/>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_48_8775">
                                                <rect width="23.7258" height="23.7258" fill="white"/>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; background: #F1F6F8; justify-content: flex-start; align-items: flex-start; gap: 162px; display: inline-flex">
                    <div style="padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; background: white; overflow: hidden; border-radius: 50px; justify-content: center; align-items: center; gap: 7px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M9.55006 15.15L18.0251 6.675C18.2251 6.475 18.4584 6.375 18.7251 6.375C18.9917 6.375 19.2251 6.475 19.4251 6.675C19.6251 6.875 19.7251 7.11267 19.7251 7.388C19.7251 7.66333 19.6251 7.90067 19.4251 8.1L10.2501 17.3C10.0501 17.5 9.81673 17.6 9.55006 17.6C9.28339 17.6 9.05006 17.5 8.85006 17.3L4.55006 13C4.35006 12.8 4.25406 12.5627 4.26206 12.288C4.27006 12.0133 4.37439 11.7757 4.57506 11.575C4.77572 11.3743 5.01339 11.2743 5.28806 11.275C5.56272 11.2757 5.80006 11.3757 6.00006 11.575L9.55006 15.15Z" fill="#696A6A"/>
                        </svg>
                        <div style="opacity: 0.75; color: black; font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Step 2</div>
                    </div>
                </div>
            </div>
            
            <!-- Arrow Connector 2 -->
            <div style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; align-self: center; z-index: 10; margin-left: -10px; margin-right: -10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                    <rect width="42" height="42" rx="21" fill="#6F97AC"/>
                    <path d="M14 21H28M28 21L21 14M28 21L21 28" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            
            <!-- Step 3: Start Selling -->
            <div style="flex: 1 1 0; background: #F9FBFC; overflow: hidden; border-radius: 24px; outline: 1px #E1E1E1 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                <div style="flex: 1 1 auto; align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 40px; padding-bottom: 40px; box-shadow: 0px 1px 3px rgba(47, 43, 67, 0.10); overflow: hidden; flex-direction: column; justify-content: flex-end; align-items: flex-start; gap: 24px; display: flex">
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                        <div style="align-self: stretch; color: var(--Text-Color-Primary-Text, #111111); font-size: 32px; font-family: Poppins; font-weight: 500; line-height: 35.20px; word-wrap: break-word">Start Selling</div>
                        <div style="align-self: stretch; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Run POS, sell digital goods, accept payments, track stock.</div>
                    </div>
                    <div style="align-self: stretch; height: 168px; position: relative">
                        <div style="width: 119px; height: 137px; left: 108px; top: 11.13px; position: absolute; background: white; box-shadow: 0px 6.920017242431641px 12.851459503173828px rgba(0, 0, 0, 0.07); border-radius: 16px"></div>
                        <div style="width: 39px; height: 39px; left: 148px; top: 27.13px; position: absolute; overflow: hidden; border-radius: 50px">
                            <div style="width: 39px; height: 39px; left: 0px; top: 0px; position: absolute">
                                <div style="width: 39px; height: 39px; left: 0px; top: 0px; position: absolute; background: #E8F0F3"></div>
                                <div style="width: 24px; height: 24px; left: 8px; top: 8px; position: absolute; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <g clip-path="url(#clip0_49_8888_dollar)">
                                            <path d="M13 4C13 3.73478 12.8946 3.48043 12.7071 3.29289C12.5196 3.10536 12.2652 3 12 3C11.7348 3 11.4804 3.10536 11.2929 3.29289C11.1054 3.48043 11 3.73478 11 4V5H9.5C8.43913 5 7.42172 5.42143 6.67157 6.17157C5.92143 6.92172 5.5 7.93913 5.5 9C5.5 10.0609 5.92143 11.0783 6.67157 11.8284C7.42172 12.5786 8.43913 13 9.5 13H14.5C15.0304 13 15.5391 13.2107 15.9142 13.5858C16.2893 13.9609 16.5 14.4696 16.5 15C16.5 15.5304 16.2893 16.0391 15.9142 16.4142C15.5391 16.7893 15.0304 17 14.5 17H7C6.73478 17 6.48043 17.1054 6.29289 17.2929C6.10536 17.4804 6 17.7348 6 18C6 18.2652 6.10536 18.5196 6.29289 18.7071C6.48043 18.8946 6.73478 19 7 19H11V20C11 20.2652 11.1054 20.5196 11.2929 20.7071C11.4804 20.8946 11.7348 21 12 21C12.2652 21 12.5196 20.8946 12.7071 20.7071C12.8946 20.5196 13 20.2652 13 20V19H14.5C15.5609 19 16.5783 18.5786 17.3284 17.8284C18.0786 17.0783 18.5 16.0609 18.5 15C18.5 13.9391 18.0786 12.9217 17.3284 12.1716C16.5783 11.4214 15.5609 11 14.5 11H9.5C8.96957 11 8.46086 10.7893 8.08579 10.4142C7.71071 10.0391 7.5 9.53043 7.5 9C7.5 8.46957 7.71071 7.96086 8.08579 7.58579C8.46086 7.21071 8.96957 7 9.5 7H17C17.2652 7 17.5196 6.89464 17.7071 6.70711C17.8946 6.51957 18 6.26522 18 6C18 5.73478 17.8946 5.48043 17.7071 5.29289C17.5196 5.10536 17.2652 5 17 5H13V4Z" fill="#6F97AC"/>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_49_8888_dollar">
                                                <rect width="24" height="24" fill="white"/>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div style="width: 203px; height: 19px; left: 66px; top: 82.13px; position: absolute; overflow: hidden">
                            <div style="width: 91px; height: 15px; left: 56px; top: 2px; position: absolute; background: #E8F0F3; border-radius: 50px"></div>
                        </div>
                        <div style="width: 91px; height: 7px; left: 122px; top: 113.13px; position: absolute; background: #E8F0F3; border-radius: 25px"></div>
                        <div style="width: 77px; height: 6px; left: 129px; top: 123.13px; position: absolute; background: #E8F0F3; border-radius: 25px"></div>
                        <div style="width: 24px; height: 24px; left: 217px; top: 56.13px; position: absolute; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <g clip-path="url(#clip0_49_8893)">
                                    <path d="M10.0769 2.61415C10.4149 1.85415 11.4559 1.81715 11.8639 2.50015L11.9229 2.61415L12.9649 4.95915C13.8748 7.00606 15.3879 8.72641 17.3019 9.89015L17.6239 10.0791L19.4739 11.1191C19.621 11.2015 19.7451 11.3193 19.835 11.4619C19.9248 11.6045 19.9776 11.7673 19.9884 11.9355C19.9993 12.1037 19.9678 12.2719 19.897 12.4249C19.8262 12.5778 19.7182 12.7106 19.5829 12.8111L19.4749 12.8811L17.6239 13.9211C15.6713 15.0195 14.1006 16.6879 13.1219 18.7031L12.9649 19.0411L11.9229 21.3861C11.5849 22.1461 10.5439 22.1831 10.1359 21.5001L10.0769 21.3861L9.0349 19.0411C8.12503 16.9942 6.61192 15.2739 4.6979 14.1101L4.3759 13.9211L2.5259 12.8811C2.37883 12.7988 2.2547 12.681 2.16483 12.5384C2.07496 12.3958 2.0222 12.233 2.01137 12.0648C2.00053 11.8966 2.03196 11.7283 2.10279 11.5754C2.17363 11.4225 2.28161 11.2897 2.4169 11.1891L2.5249 11.1191L4.3759 10.0791C6.32852 8.98079 7.89922 7.31241 8.8779 5.29715L9.0349 4.95915L10.0769 2.61415ZM19.2209 2.12115C19.7173 3.24875 20.5638 4.18641 21.6349 4.79515C21.7949 4.88515 21.7949 5.11515 21.6349 5.20515C20.5632 5.81398 19.7164 6.75203 19.2199 7.88015C19.2009 7.92262 19.17 7.95868 19.131 7.98398C19.092 8.00929 19.0464 8.02275 18.9999 8.02275C18.9534 8.02275 18.9079 8.00929 18.8688 7.98398C18.8298 7.95868 18.7989 7.92262 18.7799 7.88015C18.2833 6.7524 17.4364 5.81472 16.3649 5.20615C16.3287 5.18552 16.2987 5.15569 16.2778 5.11968C16.2568 5.08368 16.2458 5.04278 16.2458 5.00115C16.2458 4.95951 16.2568 4.91861 16.2778 4.88261C16.2987 4.84661 16.3287 4.81678 16.3649 4.79615C17.4367 4.18706 18.2836 3.24864 18.7799 2.12015C18.7989 2.07768 18.8298 2.04161 18.8688 2.01631C18.9079 1.991 18.9534 1.97754 18.9999 1.97754C19.0464 1.97754 19.092 1.991 19.131 2.01631C19.17 2.04161 19.2009 2.07768 19.2199 2.12015L19.2209 2.12115Z" fill="#0064EB"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_49_8893">
                                        <rect width="24" height="24" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </div>
                    </div>
                </div>
                <div style="align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; background: #F1F6F8; justify-content: flex-start; align-items: flex-start; gap: 162px; display: inline-flex">
                    <div style="padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; background: white; overflow: hidden; border-radius: 50px; justify-content: center; align-items: center; gap: 7px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M9.55006 15.15L18.0251 6.675C18.2251 6.475 18.4584 6.375 18.7251 6.375C18.9917 6.375 19.2251 6.475 19.4251 6.675C19.6251 6.875 19.7251 7.11267 19.7251 7.388C19.7251 7.66333 19.6251 7.90067 19.4251 8.1L10.2501 17.3C10.0501 17.5 9.81673 17.6 9.55006 17.6C9.28339 17.6 9.05006 17.5 8.85006 17.3L4.55006 13C4.35006 12.8 4.25406 12.5627 4.26206 12.288C4.27006 12.0133 4.37439 11.7757 4.57506 11.575C4.77572 11.3743 5.01339 11.2743 5.28806 11.275C5.56272 11.2757 5.80006 11.3757 6.00006 11.575L9.55006 15.15Z" fill="#696A6A"/>
                        </svg>
                        <div style="opacity: 0.75; color: black; font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Step 3</div>
                    </div>
                </div>
            </div>
        </div>
        
        @if($general_setting->disable_frontend_signup)
            <a href="{{ url('/') }}#contact" style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; text-decoration: none; cursor: pointer;">
                <div style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">{{ trans('file.Contact') }}</div>
            </a>
        @else
            <a href="{{ route('onboarding', ['package_id' => $packages->first()->id ?? 1]) }}" class="signup-btn" style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; border: none; cursor: pointer; text-decoration: none;">
                <div style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Start Your Free Trial</div>
            </a>
        @endif
    </section>
    <!-- End Get Started in Minutes Section -->

    <!-- Built for Businesses Like Yours Section -->
    <section style="width: 100%; padding-left: 120px; padding-right: 120px; padding-top: 80px; padding-bottom: 80px; background: white; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 80px; display: flex;">
        <div style="width: 100%; display: flex; align-items: flex-end; justify-content: space-between;">
            <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 537px;">
                <div style="color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.34px; word-wrap: break-word; white-space: pre-wrap;">Built for Businesses Like Yours</div>
                <div style="color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; letter-spacing: -0.4px; opacity: 0.75; word-wrap: break-word;">Sell faster. Track smarter. Restock on time. Capture new revenue streams.</div>
            </div>
            <div style="padding-left: 24px; padding-right: 24px; padding-top: 12px; padding-bottom: 12px; background: #C3F427; border: 1px solid rgba(255, 255, 255, 0.25); border-radius: 16px; display: flex; align-items: center; justify-content: center; gap: 8px; opacity: 0;">
                <div style="color: #042F2F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 1.6; word-wrap: break-word;">Customer Stories</div>
                <div style="width: 22px; height: 22px; position: relative; overflow: hidden;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                        <path d="M5.5 16.5L16.5 5.5M16.5 5.5H5.5M16.5 5.5V16.5" stroke="#042F2F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div style="width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex;">
            <!-- First Row -->
            <div style="width: 100%; display: flex; gap: 24px; align-items: flex-start;">
                <!-- Mini-mart / Grocery (wider) -->
                <div style="width: 578px; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/mini-mart-image.png" alt="Mini-mart / Grocery" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;"></div>
                    <div style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">Mini-mart / Grocery</div>
                    </div>
                </div>
                
                <!-- Pharmacy -->
                <div style="flex: 1 1 0; min-width: 0; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/pharmacy-image.png" alt="Pharmacy" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;"></div>
                    <div style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">Pharmacy</div>
                    </div>
                </div>
                
                <!-- Restaurant -->
                <div style="flex: 1 1 0; min-width: 0; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/restaurant-image.png" alt="Restaurant" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;"></div>
                    <div style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">Restaurant</div>
                    </div>
                </div>
            </div>
            
            <!-- Second Row -->
            <div style="width: 100%; display: flex; gap: 24px; align-items: flex-start;">
                <!-- Hardware -->
                <div style="flex: 1 1 0; min-width: 0; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/hardware-image.png" alt="Hardware" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;"></div>
                    <div style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">Hardware</div>
                    </div>
                </div>
                
                <!-- Clothing (wider) -->
                <div style="width: 578px; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/clothing-image.png" alt="Clothing" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;"></div>
                    <div style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">Clothing</div>
                    </div>
                </div>
                
                <!-- Electronics -->
                <div style="flex: 1 1 0; min-width: 0; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/electronics-image.png" alt="Electronics" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;"></div>
                    <div style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">Electronics</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Built for Businesses Like Yours Section -->

    <!-- Why Choose Tillmate Section -->
    <section style="width: 100%; padding-left: 120px; padding-right: 120px; padding-top: 80px; padding-bottom: 80px; background: white; flex-direction: column; justify-content: flex-start; align-items: center; gap: 80px; display: flex">
        <div style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
            <div style="align-self: stretch; text-align: center; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">Why Choose Tillmate</div>
            <div style="opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">Built for real-world retail — flexible, reliable, and ready for how business actually runs.</div>
        </div>
        
        <div style="width: 1200px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex">
            <!-- First Row -->
            <div style="align-self: stretch; justify-content: center; align-items: center; gap: 24px; display: flex; flex-wrap: wrap;">
                <!-- Works online + offline -->
                <div class="why-choose-card" style="flex: 1 1 0; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg" style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)"></div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96" fill="none">
  <rect x="33.7999" y="34.625" width="43" height="43" rx="14.1539" fill="url(#paint0_linear_33_1888)"/>
  <foreignObject x="-6.28476" y="-9.04477" width="108.969" height="114.296"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1888_clip_path);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="21.2308" d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z" fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_33_1888)" stroke-width="0.884617"/>
  <foreignObject x="10.6184" y="11.9432" width="75.3635" height="72.8641"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_1_33_1888_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter1_d_33_1888)" data-figma-bg-blur-radius="20.6818">
    <path d="M57.5274 34.8253C58.7977 33.018 61.2923 32.5825 63.0997 33.8527C64.907 35.1229 65.3425 37.6175 64.0723 39.4249L48.2589 61.9249C47.5838 62.8854 46.5207 63.5012 45.3516 63.6085C44.1828 63.7157 43.0261 63.3038 42.1876 62.4825L33.001 53.4825C31.4231 51.9367 31.3968 49.4044 32.9425 47.8263C34.4884 46.2484 37.0206 46.222 38.5987 47.7677L44.421 53.4718L57.5274 34.8253Z" fill="url(#paint2_linear_33_1888)"/>
    <path d="M57.5274 34.8253C58.7977 33.018 61.2923 32.5825 63.0997 33.8527C64.907 35.1229 65.3425 37.6175 64.0723 39.4249L48.2589 61.9249C47.5838 62.8854 46.5207 63.5012 45.3516 63.6085C44.1828 63.7157 43.0261 63.3038 42.1876 62.4825L33.001 53.4825C31.4231 51.9367 31.3968 49.4044 32.9425 47.8263C34.4884 46.2484 37.0206 46.222 38.5987 47.7677L44.421 53.4718L57.5274 34.8253Z" stroke="url(#paint3_linear_33_1888)" stroke-linecap="round" stroke-linejoin="round"/>
  </g>
  <defs>
    <clipPath id="bgblur_0_33_1888_clip_path" transform="translate(6.28476 9.04477)"><path d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z"/>
  </clipPath><filter id="filter1_d_33_1888" x="10.6184" y="11.9432" width="75.3635" height="72.8641" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
  <feFlood flood-opacity="0" result="BackgroundImageFix"/>
  <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
  <feOffset dx="6.89394" dy="6.89394"/>
  <feGaussianBlur stdDeviation="6.89394"/>
  <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
  <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_33_1888"/>
  <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_1888" result="shape"/>
</filter>
<clipPath id="bgblur_1_33_1888_clip_path" transform="translate(-10.6184 -11.9432)"><path d="M57.5274 34.8253C58.7977 33.018 61.2923 32.5825 63.0997 33.8527C64.907 35.1229 65.3425 37.6175 64.0723 39.4249L48.2589 61.9249C47.5838 62.8854 46.5207 63.5012 45.3516 63.6085C44.1828 63.7157 43.0261 63.3038 42.1876 62.4825L33.001 53.4825C31.4231 51.9367 31.3968 49.4044 32.9425 47.8263C34.4884 46.2484 37.0206 46.222 38.5987 47.7677L44.421 53.4718L57.5274 34.8253Z"/>
</clipPath><linearGradient id="paint0_linear_33_1888" x1="33.7999" y1="56.125" x2="76.7999" y2="56.125" gradientUnits="userSpaceOnUse">
<stop stop-color="#0E4185"/>
<stop offset="1" stop-color="#0064EB"/>
</linearGradient>
<linearGradient id="paint1_linear_33_1888" x1="8.21781" y1="45.9291" x2="87.0466" y2="54.2976" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint2_linear_33_1888" x1="62.4603" y1="38.6327" x2="25.7083" y2="39.9292" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.41"/>
</linearGradient>
<linearGradient id="paint3_linear_33_1888" x1="37.0532" y1="36.6783" x2="56.1329" y2="62.2456" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
</defs>
</svg>
                    </div>
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Works<br/>online + offline</div>
                        <div style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Keep selling even without an internet connection.</div>
                    </div>
                </div>
                
                <!-- Unified payments -->
                <div class="why-choose-card" style="flex: 1 1 0; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg" style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)"></div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1; display: flex; align-items: center; justify-content: center;">
                        <div style="width: 78.21px; height: 78.21px; position: relative; transform: rotate(-45deg);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="67" height="72" viewBox="0 0 67 72" fill="none" style="width: 100%; height: 100%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(45deg);">
                                <foreignObject x="-21.2308" y="-21.2308" width="108.969" height="114.296"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1897_clip_path);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="21.2308" d="M0.441538 20.9385C0.441537 16.9371 2.77431 13.3048 6.40563 11.6537L29.0641 1.35118C31.7271 0.140396 34.781 0.140328 37.444 1.35118L60.1025 11.6537C63.7338 13.3048 66.0659 16.9364 66.0659 20.9378L66.0666 51.1957C66.0664 55.2373 63.6863 58.8974 60.0005 60.5248L37.3427 70.5291C34.7375 71.6793 31.7706 71.6793 29.1654 70.5291L6.50695 60.5241C2.82124 58.8966 0.441706 55.2372 0.441538 51.1957V20.9385Z" fill="rgba(127, 184, 245, 0.34)" stroke="rgba(255, 255, 255, 0.25)" stroke-width="0.885"/>
                                <defs>
                                    <clipPath id="bgblur_0_33_1897_clip_path" transform="translate(21.2308 21.2308)"><path d="M0.441538 20.9385C0.441537 16.9371 2.77431 13.3048 6.40563 11.6537L29.0641 1.35118C31.7271 0.140396 34.781 0.140328 37.444 1.35118L60.1025 11.6537C63.7338 13.3048 66.0659 16.9364 66.0659 20.9378L66.0666 51.1957C66.0664 55.2373 63.6863 58.8974 60.0005 60.5248L37.3427 70.5291C34.7375 71.6793 31.7706 71.6793 29.1654 70.5291L6.50695 60.5241C2.82124 58.8966 0.441706 55.2372 0.441538 51.1957V20.9385Z"/>
                                    </clipPath><linearGradient id="paint0_linear_33_1897" x1="-6.72824" y1="33.7431" x2="72.1006" y2="42.1115" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25"/>
                                    <stop offset="1" stop-color="white" stop-opacity="0"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                            <div style="width: 44px; height: 44px; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(45deg);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="65" height="65" viewBox="0 0 65 65" fill="none" style="width: 100%; height: 100%;">
                                    <foreignObject x="-13.7878" y="-13.7878" width="78.0304" height="78.0301"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_0_33_2039_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter0_d_33_2039)" data-figma-bg-blur-radius="20.6818">
                                        <path d="M25.2274 43.5607C21.6014 43.5607 18.0568 42.4855 15.0419 40.471C12.027 38.4565 9.6772 35.5932 8.28959 32.2432C6.90199 28.8933 6.53893 25.207 7.24632 21.6507C7.95372 18.0944 9.6998 14.8277 12.2638 12.2638C14.8277 9.6998 18.0944 7.95372 21.6507 7.24632C25.207 6.53893 28.8933 6.90199 32.2432 8.28959C35.5932 9.6772 38.4565 12.027 40.471 15.0419C42.4855 18.0568 43.5607 21.6014 43.5607 25.2274C43.5554 30.088 41.6221 34.7481 38.1851 38.1851C34.7481 41.6221 30.088 43.5554 25.2274 43.5607Z" fill="url(#paint0_linear_33_2039)"/>
                                        <path d="M21.7485 7.73682C25.2078 7.04878 28.7937 7.40173 32.0522 8.75146C35.3107 10.1012 38.0957 12.3872 40.0552 15.3198C42.0146 18.2524 43.061 21.7001 43.061 25.2271L43.0552 25.6694C42.937 30.2372 41.0705 34.5926 37.8315 37.8315C34.4882 41.1749 29.9552 43.0558 25.2271 43.061L24.5669 43.0483C21.2712 42.9262 18.0691 41.8922 15.3198 40.0552C12.3872 38.0957 10.1012 35.3107 8.75146 32.0522C7.40173 28.7937 7.04878 25.2078 7.73682 21.7485C8.42492 18.2892 10.1236 15.1117 12.6177 12.6177C15.1117 10.1236 18.2892 8.42492 21.7485 7.73682Z" stroke="url(#paint1_linear_33_2039)"/>
                                    </g>
                                    <foreignObject x="-0.954521" y="-4.62127" width="52.3636" height="59.6971"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_1_33_2039_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter1_dd_33_2039)" data-figma-bg-blur-radius="20.6818">
                                        <path d="M26.144 23.3939H24.3106C24.0675 23.3939 23.8344 23.2973 23.6624 23.1254C23.4905 22.9535 23.394 22.7203 23.394 22.4772C23.394 22.2341 23.4905 22.0009 23.6624 21.829C23.8344 21.6571 24.0675 21.5605 24.3106 21.5605H28.894C29.3802 21.5605 29.8465 21.3674 30.1903 21.0236C30.5341 20.6798 30.7273 20.2134 30.7273 19.7272C30.7273 19.241 30.5341 18.7747 30.1903 18.4309C29.8465 18.087 29.3802 17.8939 28.894 17.8939H27.0606C27.0606 17.4076 26.8675 16.9413 26.5237 16.5975C26.1798 16.2537 25.7135 16.0605 25.2273 16.0605C24.7411 16.0605 24.2747 16.2537 23.9309 16.5975C23.5871 16.9413 23.394 17.4076 23.394 17.8939V17.9874C22.2821 18.2155 21.2943 18.848 20.6221 19.7626C19.9498 20.6771 19.6408 21.8086 19.7549 22.9379C19.869 24.0672 20.3981 25.114 21.2397 25.8756C22.0813 26.6372 23.1756 27.0595 24.3106 27.0605H26.144C26.3871 27.0605 26.6202 27.1571 26.7921 27.329C26.9641 27.5009 27.0606 27.7341 27.0606 27.9772C27.0606 28.2203 26.9641 28.4535 26.7921 28.6254C26.6202 28.7973 26.3871 28.8939 26.144 28.8939H21.5606C21.0744 28.8939 20.6081 29.087 20.2643 29.4309C19.9204 29.7747 19.7273 30.241 19.7273 30.7272C19.7273 31.2134 19.9204 31.6798 20.2643 32.0236C20.6081 32.3674 21.0744 32.5605 21.5606 32.5605H23.394C23.394 33.0468 23.5871 33.5131 23.9309 33.8569C24.2747 34.2007 24.7411 34.3939 25.2273 34.3939C25.7135 34.3939 26.1798 34.2007 26.5237 33.8569C26.8675 33.5131 27.0606 33.0468 27.0606 32.5605V32.467C28.1725 32.239 29.1602 31.6064 29.8325 30.6918C30.5048 29.7773 30.8138 28.6458 30.6997 27.5165C30.5856 26.3872 30.0565 25.3404 29.2149 24.5788C28.3733 23.8172 27.279 23.395 26.144 23.3939Z" fill="url(#paint2_linear_33_2039)"/>
                                    </g>
                                    <defs>
                                        <filter id="filter0_d_33_2039" x="-13.7878" y="-13.7878" width="78.0304" height="78.0301" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                            <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                            <feOffset dx="6.89394" dy="6.89394"/>
                                            <feGaussianBlur stdDeviation="6.89394"/>
                                            <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
                                            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_33_2039"/>
                                            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_2039" result="shape"/>
                                        </filter>
                                        <clipPath id="bgblur_0_33_2039_clip_path" transform="translate(13.7878 13.7878)"><path d="M25.2274 43.5607C21.6014 43.5607 18.0568 42.4855 15.0419 40.471C12.027 38.4565 9.6772 35.5932 8.28959 32.2432C6.90199 28.8933 6.53893 25.207 7.24632 21.6507C7.95372 18.0944 9.6998 14.8277 12.2638 12.2638C14.8277 9.6998 18.0944 7.95372 21.6507 7.24632C25.207 6.53893 28.8933 6.90199 32.2432 8.28959C35.5932 9.6772 38.4565 12.027 40.471 15.0419C42.4855 18.0568 43.5607 21.6014 43.5607 25.2274C43.5554 30.088 41.6221 34.7481 38.1851 38.1851C34.7481 41.6221 30.088 43.5554 25.2274 43.5607Z"/>
                                        </clipPath><filter id="filter1_dd_33_2039" x="-0.954521" y="-4.62127" width="52.3636" height="59.6971" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                        <feOffset dx="6.89394" dy="6.89394"/>
                                        <feGaussianBlur stdDeviation="6.89394"/>
                                        <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
                                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_33_2039"/>
                                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                        <feOffset dx="6.89394" dy="6.89394"/>
                                        <feGaussianBlur stdDeviation="6.89394"/>
                                        <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
                                        <feBlend mode="normal" in2="effect1_dropShadow_33_2039" result="effect2_dropShadow_33_2039"/>
                                        <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_33_2039" result="shape"/>
                                    </filter>
                                    <clipPath id="bgblur_1_33_2039_clip_path" transform="translate(0.954521 4.62127)"><path d="M26.144 23.3939H24.3106C24.0675 23.3939 23.8344 23.2973 23.6624 23.1254C23.4905 22.9535 23.394 22.7203 23.394 22.4772C23.394 22.2341 23.4905 22.0009 23.6624 21.829C23.8344 21.6571 24.0675 21.5605 24.3106 21.5605H28.894C29.3802 21.5605 29.8465 21.3674 30.1903 21.0236C30.5341 20.6798 30.7273 20.2134 30.7273 19.7272C30.7273 19.241 30.5341 18.7747 30.1903 18.4309C29.8465 18.087 29.3802 17.8939 28.894 17.8939H27.0606C27.0606 17.4076 26.8675 16.9413 26.5237 16.5975C26.1798 16.2537 25.7135 16.0605 25.2273 16.0605C24.7411 16.0605 24.2747 16.2537 23.9309 16.5975C23.5871 16.9413 23.394 17.4076 23.394 17.8939V17.9874C22.2821 18.2155 21.2943 18.848 20.6221 19.7626C19.9498 20.6771 19.6408 21.8086 19.7549 22.9379C19.869 24.0672 20.3981 25.114 21.2397 25.8756C22.0813 26.6372 23.1756 27.0595 24.3106 27.0605H26.144C26.3871 27.0605 26.6202 27.1571 26.7921 27.329C26.9641 27.5009 27.0606 27.7341 27.0606 27.9772C27.0606 28.2203 26.9641 28.4535 26.7921 28.6254C26.6202 28.7973 26.3871 28.8939 26.144 28.8939H21.5606C21.0744 28.8939 20.6081 29.087 20.2643 29.4309C19.9204 29.7747 19.7273 30.241 19.7273 30.7272C19.7273 31.2134 19.9204 31.6798 20.2643 32.0236C20.6081 32.3674 21.0744 32.5605 21.5606 32.5605H23.394C23.394 33.0468 23.5871 33.5131 23.9309 33.8569C24.2747 34.2007 24.7411 34.3939 25.2273 34.3939C25.7135 34.3939 26.1798 34.2007 26.5237 33.8569C26.8675 33.5131 27.0606 33.0468 27.0606 32.5605V32.467C28.1725 32.239 29.1602 31.6064 29.8325 30.6918C30.5048 29.7773 30.8138 28.6458 30.6997 27.5165C30.5856 26.3872 30.0565 25.3404 29.2149 24.5788C28.3733 23.8172 27.279 23.395 26.144 23.3939Z"/>
                                    </clipPath><linearGradient id="paint0_linear_33_2039" x1="40.9611" y1="13.5153" x2="0.55297" y2="-8.09109" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white"/>
                                    <stop offset="1" stop-color="white" stop-opacity="0.2"/>
                                    </linearGradient>
                                    <linearGradient id="paint1_linear_33_2039" x1="12.7308" y1="11.1658" x2="36.1202" y2="40.1341" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25"/>
                                    <stop offset="1" stop-color="white" stop-opacity="0"/>
                                    </linearGradient>
                                    <linearGradient id="paint2_linear_33_2039" x1="29.9474" y1="19.3712" x2="17.6861" y2="19.611" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white"/>
                                    <stop offset="1" stop-color="white" stop-opacity="0.85"/>
                                    </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Unified payments across 24+ markets</div>
                        <div style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Quickly accept multiple payment methods globally.</div>
                    </div>
                </div>
                
                <!-- Digital goods -->
                <div class="why-choose-card" style="flex: 1 1 0; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg" style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)"></div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96" fill="none">
  <rect x="35" y="36.8887" width="39" height="39" rx="14.1539" fill="url(#paint0_linear_33_1902)"/>
  <foreignObject x="-6.28476" y="-9.04477" width="108.969" height="114.296"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1902_clip_path);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="21.2308" d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z" fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_33_1902)" stroke-width="0.884617"/>
  <foreignObject x="7.56876" y="5.78287" width="81.2624" height="84.7878"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_1_33_1902_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter1_d_33_1902)" data-figma-bg-blur-radius="21.2308">
    <path d="M28.7997 38.027C28.7997 36.4537 29.7169 35.0259 31.1447 34.3767L46.5525 27.3708C47.5996 26.8947 48.8004 26.8947 49.8475 27.3708L65.2553 34.3767C66.6831 35.0259 67.6003 36.4537 67.6003 38.027L67.6003 58.5297C67.6003 60.1189 66.6647 61.558 65.2153 62.1979L49.8076 69.0007C48.7832 69.453 47.6167 69.453 46.5924 69.0007L31.1846 62.1979C29.7353 61.558 28.7997 60.1189 28.7997 58.5297L28.7997 38.027Z" fill="url(#paint2_linear_33_1902)"/>
    <path d="M29.241 38.0274C29.241 36.6281 30.0568 35.3575 31.3267 34.7801L46.7349 27.7741C47.6662 27.3507 48.7344 27.3506 49.6656 27.7741L65.0731 34.7807C66.3429 35.3582 67.1587 36.6276 67.1588 38.0267V58.5293C67.1588 59.9428 66.3263 61.2228 65.0373 61.7919L49.6298 68.5952C48.7187 68.9975 47.6811 68.9968 46.77 68.5945L31.3625 61.7926C30.0736 61.2235 29.2411 59.9434 29.241 58.53V38.0274Z" stroke="url(#paint3_linear_33_1902)" stroke-width="0.884617"/>
  </g>
  <foreignObject x="16.005" y="15.2072" width="64.3901" height="66.0505"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_2_33_1902_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter2_d_33_1902)" data-figma-bg-blur-radius="21.2308">
    <path d="M37.2359 43.6152C37.2359 42.0419 38.1531 40.6141 39.5809 39.9649L46.5525 36.7949C47.5997 36.3187 48.8004 36.3187 49.8476 36.7949L56.8192 39.9649C58.247 40.6141 59.1642 42.0419 59.1642 43.6152L59.1642 52.9415C59.1642 54.5308 58.2286 55.9698 56.7793 56.6097L49.8077 59.6878C48.7833 60.1401 47.6168 60.1401 46.5924 59.6878L39.6208 56.6097C38.1715 55.9698 37.2359 54.5308 37.2359 52.9415L37.2359 43.6152Z" fill="url(#paint4_linear_33_1902)"/>
    <path d="M37.6776 43.6152C37.6776 42.216 38.4929 40.9461 39.7626 40.3685L46.735 37.1986C47.6663 36.7753 48.7345 36.7752 49.6657 37.1986L56.6368 40.3685C57.9068 40.946 58.7232 42.2159 58.7232 43.6152L58.7225 52.9416C58.7225 54.355 57.89 55.635 56.601 56.2041L49.6299 59.2827C48.7188 59.6849 47.6812 59.6843 46.7702 59.282L39.7984 56.2041C38.5094 55.635 37.6769 54.355 37.6769 52.9416L37.6776 43.6152Z" stroke="url(#paint5_linear_33_1902)" stroke-width="0.884617"/>
  </g>
  <defs>
    <clipPath id="bgblur_0_33_1902_clip_path" transform="translate(6.28476 9.04477)"><path d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z"/>
  </clipPath><filter id="filter1_d_33_1902" x="7.56876" y="5.78287" width="81.2624" height="84.7878" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
  <feFlood flood-opacity="0" result="BackgroundImageFix"/>
  <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
  <feOffset dx="6.89394" dy="6.89394"/>
  <feGaussianBlur stdDeviation="6.89394"/>
  <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
  <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_33_1902"/>
  <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_1902" result="shape"/>
</filter>
<clipPath id="bgblur_1_33_1902_clip_path" transform="translate(-7.56876 -5.78287)"><path d="M28.7997 38.027C28.7997 36.4537 29.7169 35.0259 31.1447 34.3767L46.5525 27.3708C47.5996 26.8947 48.8004 26.8947 49.8475 27.3708L65.2553 34.3767C66.6831 35.0259 67.6003 36.4537 67.6003 38.027L67.6003 58.5297C67.6003 60.1189 66.6647 61.558 65.2153 62.1979L49.8076 69.0007C48.7832 69.453 47.6167 69.453 46.5924 69.0007L31.1846 62.1979C29.7353 61.558 28.7997 60.1189 28.7997 58.5297L28.7997 38.027Z"/>
</clipPath><filter id="filter2_d_33_1902" x="16.005" y="15.2072" width="64.3901" height="66.0505" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
<feOffset dx="6.89394" dy="6.89394"/>
<feGaussianBlur stdDeviation="6.89394"/>
<feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_33_1902"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_1902" result="shape"/>
</filter>
<clipPath id="bgblur_2_33_1902_clip_path" transform="translate(-16.005 -15.2072)"><path d="M37.2359 43.6152C37.2359 42.0419 38.1531 40.6141 39.5809 39.9649L46.5525 36.7949C47.5997 36.3187 48.8004 36.3187 49.8476 36.7949L56.8192 39.9649C58.247 40.6141 59.1642 42.0419 59.1642 43.6152L59.1642 52.9415C59.1642 54.5308 58.2286 55.9698 56.7793 56.6097L49.8077 59.6878C48.7833 60.1401 47.6168 60.1401 46.5924 59.6878L39.6208 56.6097C38.1715 55.9698 37.2359 54.5308 37.2359 52.9415L37.2359 43.6152Z"/>
</clipPath><linearGradient id="paint0_linear_33_1902" x1="35" y1="56.3887" x2="74" y2="56.3887" gradientUnits="userSpaceOnUse">
<stop stop-color="#0E4185"/>
<stop offset="1" stop-color="#0064EB"/>
</linearGradient>
<linearGradient id="paint1_linear_33_1902" x1="8.21781" y1="45.9291" x2="87.0466" y2="54.2976" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint2_linear_33_1902" x1="51.7321" y1="24.0992" x2="16.8927" y2="61.1493" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint3_linear_33_1902" x1="24.8744" y1="46.9143" x2="70.8631" y2="51.7965" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint4_linear_33_1902" x1="50.1963" y1="34.6202" x2="30.5066" y2="55.5592" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint5_linear_33_1902" x1="35.0175" y1="47.5142" x2="61.0082" y2="50.2734" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
</defs>
</svg>
                    </div>
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Digital goods<br/>built in</div>
                        <div style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Quickly sell mobile top-ups, vouchers, and digital goods.</div>
                    </div>
                </div>
                
                <!-- Smart inventory -->
                <div class="why-choose-card" style="flex: 1 1 0; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg" style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)"></div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <div style="width: 42px; height: 42px; left: 33.80px; top: 34.62px; position: absolute; background: linear-gradient(90deg, #0E4185 0%, #0064EB 100%); border-radius: 14.15px"></div>
                        <div style="width: 36px; height: 36px; left: 31.80px; top: 28.62px; position: absolute">
                            <div style="width: 31.71px; height: 31.71px; left: 0px; top: 4.29px; position: absolute; background: linear-gradient(242deg, white 0%, rgba(255, 255, 255, 0.20) 100%); box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.50); border: 1px white solid; backdrop-filter: blur(10.62px)"></div>
                            <div style="width: 16.95px; height: 16.95px; left: 19.05px; top: 0px; position: absolute; background: linear-gradient(229deg, white 0%, rgba(255, 255, 255, 0.20) 100%); border: 1px white solid"></div>
                        </div>
                    </div>
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Smart inventory + expiry tracking</div>
                        <div style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Avoid stockouts and expired items with automated alerts.</div>
                    </div>
                </div>
            </div>
            
            <!-- Second Row -->
            <div style="align-self: stretch; overflow: hidden; justify-content: center; align-items: flex-start; gap: 24px; display: flex; flex-wrap: wrap;">
                <!-- Multi staff permissions -->
                <div class="why-choose-card" style="width: 282px; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg" style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)"></div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <div style="width: 39px; height: 39px; left: 33.80px; top: 34.62px; position: absolute; background: linear-gradient(90deg, #0E4185 0%, #0064EB 100%); border-radius: 14.15px"></div>
                        <div style="width: 42px; height: 42px; left: 26.80px; top: 27.62px; position: absolute">
                            <div style="width: 31.67px; height: 39.90px; left: 5.17px; top: 1.05px; position: absolute; background: linear-gradient(252deg, white 0%, rgba(255, 255, 255, 0.20) 100%); box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.50); border: 1px white solid; backdrop-filter: blur(10.34px)"></div>
                        </div>
                    </div>
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Multi<br/>staff permissions</div>
                        <div style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Oversee access and track your team's performance.</div>
                    </div>
                </div>
                
                <!-- AI-coached operations -->
                <div class="why-choose-card" style="width: 282px; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg" style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)"></div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96" fill="none">
  <rect x="33.8" y="34.625" width="40" height="40" rx="14.1539" fill="url(#paint0_linear_33_1952)"/>
  <foreignObject x="-6.28476" y="-9.04477" width="108.969" height="114.296"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1952_clip_path);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="21.2308" d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z" fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_33_1952)" stroke-width="0.884617"/>
  <foreignObject x="11.1182" y="10.9432" width="73.3636" height="74.3636"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_1_33_1952_clip_path);height:100%;width:100%"></div></foreignObject><g filter="url(#filter1_d_33_1952)" data-figma-bg-blur-radius="20.6818">
    <path d="M50.0288 33.4594C49.7923 32.3865 48.8671 31.625 47.8 31.625C46.733 31.625 45.8078 32.3865 45.5713 33.4594L44.3066 39.1948C43.7216 41.8477 41.713 43.9191 39.1405 44.5223L33.5789 45.8266C32.5384 46.0705 31.8 47.0246 31.8 48.125C31.8 49.2254 32.5384 50.1795 33.5789 50.4234L39.1405 51.7277C41.713 52.3309 43.7216 54.4023 44.3066 57.0552L45.5713 62.7906C45.8078 63.8635 46.733 64.625 47.8 64.625C48.8671 64.625 49.7923 63.8635 50.0288 62.7906L51.2935 57.0552C51.8785 54.4023 53.8871 52.3309 56.4596 51.7277L62.0212 50.4234C63.0617 50.1795 63.8 49.2254 63.8 48.125C63.8 47.0246 63.0617 46.0705 62.0212 45.8266L56.4596 44.5223C53.8871 43.9191 51.8785 41.8477 51.2935 39.1948L50.0288 33.4594Z" fill="url(#paint2_linear_33_1952)"/>
    <path d="M47.8 32.3145C48.5297 32.3145 49.1857 32.837 49.3557 33.6074L50.6204 39.3438C51.2604 42.2459 53.4625 44.5274 56.302 45.1934L61.8635 46.498C62.5792 46.6659 63.1106 47.331 63.1106 48.125C63.1106 48.919 62.5792 49.5841 61.8635 49.752L56.302 51.0566C53.4625 51.7226 51.2604 54.0041 50.6204 56.9062L49.3557 62.6426C49.1857 63.413 48.5297 63.9355 47.8 63.9355C47.0704 63.9355 46.4144 63.413 46.2444 62.6426L44.9797 56.9062C44.3397 54.0041 42.1376 51.7226 39.2981 51.0566L33.7366 49.752C33.0209 49.5841 32.4895 48.919 32.4895 48.125C32.4895 47.331 33.0209 46.6659 33.7366 46.498L39.2981 45.1934C42.1376 44.5274 44.3397 42.2459 44.9797 39.3438L46.2444 33.6074C46.4144 32.837 47.0704 32.3145 47.8 32.3145Z" stroke="url(#paint3_linear_33_1952)" stroke-width="1.37879"/>
  </g>
  <defs>
    <clipPath id="bgblur_0_33_1952_clip_path" transform="translate(6.28476 9.04477)"><path d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z"/>
  </clipPath><filter id="filter1_d_33_1952" x="11.1182" y="10.9432" width="73.3636" height="74.3636" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
  <feFlood flood-opacity="0" result="BackgroundImageFix"/>
  <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
  <feOffset dx="6.89394" dy="6.89394"/>
  <feGaussianBlur stdDeviation="6.89394"/>
  <feColorMatrix type="matrix" values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0"/>
  <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_33_1952"/>
  <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_1952" result="shape"/>
</filter>
<clipPath id="bgblur_1_33_1952_clip_path" transform="translate(-11.1182 -10.9432)"><path d="M50.0288 33.4594C49.7923 32.3865 48.8671 31.625 47.8 31.625C46.733 31.625 45.8078 32.3865 45.5713 33.4594L44.3066 39.1948C43.7216 41.8477 41.713 43.9191 39.1405 44.5223L33.5789 45.8266C32.5384 46.0705 31.8 47.0246 31.8 48.125C31.8 49.2254 32.5384 50.1795 33.5789 50.4234L39.1405 51.7277C41.713 52.3309 43.7216 54.4023 44.3066 57.0552L45.5713 62.7906C45.8078 63.8635 46.733 64.625 47.8 64.625C48.8671 64.625 49.7923 63.8635 50.0288 62.7906L51.2935 57.0552C51.8785 54.4023 53.8871 52.3309 56.4596 51.7277L62.0212 50.4234C63.0617 50.1795 63.8 49.2254 63.8 48.125C63.8 47.0246 63.0617 46.0705 62.0212 45.8266L56.4596 44.5223C53.8871 43.9191 51.8785 41.8477 51.2935 39.1948L50.0288 33.4594Z"/>
</clipPath><linearGradient id="paint0_linear_33_1952" x1="33.8" y1="54.625" x2="73.8" y2="54.625" gradientUnits="userSpaceOnUse">
<stop stop-color="#0E4185"/>
<stop offset="1" stop-color="#0064EB"/>
</linearGradient>
<linearGradient id="paint1_linear_33_1952" x1="8.21781" y1="45.9291" x2="87.0466" y2="54.2976" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
<linearGradient id="paint2_linear_33_1952" x1="61.5313" y1="37.5841" x2="27.6535" y2="25.2683" gradientUnits="userSpaceOnUse">
<stop stop-color="white"/>
<stop offset="1" stop-color="white" stop-opacity="0.2"/>
</linearGradient>
<linearGradient id="paint3_linear_33_1952" x1="36.8939" y1="35.4695" x2="58.0717" y2="60.9039" gradientUnits="userSpaceOnUse">
<stop stop-color="white" stop-opacity="0.25"/>
<stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
</defs>
</svg>
                    </div>
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">AI-coached<br/>operations</div>
                        <div style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Receive daily AI-driven insights and tips.</div>
                    </div>
                </div>
                
                <!-- Financial visibility -->
                <div class="why-choose-card" style="width: 282px; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg" style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)"></div>
                        <div style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)"></div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96" fill="none">
  <rect x="33.8" y="34.625" width="42" height="42" rx="14.1539" fill="url(#paint0_linear_33_1973)"/>
  <foreignObject x="-6.28476" y="-9.04477" width="108.969" height="114.296"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1973_clip_path);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="21.2308" d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z" fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_33_1973)" stroke-width="0.884617"/>
  <path d="M23.82 48.0893C23.8225 55.0416 29.4631 60.6949 36.4575 60.7564H38.247V56.1092H36.4575C32.1213 57.2852 27.6489 54.7439 26.4683 50.4338C26.4584 50.3994 26.451 50.3649 26.4411 50.3305C25.2258 45.9638 27.7702 41.4397 32.1485 40.1826H33.042C34.1632 39.939 35.324 39.939 36.4451 40.1826H40.7913V64.8549C40.769 67.465 42.8802 69.6004 45.5062 69.625V35.2968H36.4847C29.4408 35.3337 23.7631 41.0387 23.8002 48.0401V48.0426L23.82 48.0893ZM58.161 35.3018H56.3716V40.1949H58.161C62.4874 39.0214 66.9498 41.5553 68.1304 45.8531C68.1403 45.8851 68.1478 45.9195 68.1577 45.9515C69.3655 50.3034 66.8286 54.8103 62.4676 56.065H61.5741C60.4529 56.3085 59.2921 56.3085 58.1709 56.065H53.8248V31.3951C53.847 28.785 51.7359 26.6496 49.1098 26.625V61.0024H58.1313C65.2371 60.8917 70.9074 55.0785 70.7985 48.0155C70.6896 41.1076 65.0837 35.533 58.1313 35.4248L58.161 35.3018Z" fill="white"/>
  <defs>
    <clipPath id="bgblur_0_33_1973_clip_path" transform="translate(6.28476 9.04477)"><path d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z"/>
  </clipPath><linearGradient id="paint0_linear_33_1973" x1="33.8" y1="55.625" x2="75.8" y2="55.625" gradientUnits="userSpaceOnUse">
  <stop stop-color="#0E4185"/>
  <stop offset="1" stop-color="#0064EB"/>
</linearGradient>
<linearGradient id="paint1_linear_33_1973" x1="8.21781" y1="45.9291" x2="87.0466" y2="54.2976" gradientUnits="userSpaceOnUse">
  <stop stop-color="white" stop-opacity="0.25"/>
  <stop offset="1" stop-color="white" stop-opacity="0"/>
</linearGradient>
</defs>
</svg>
                    </div>
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Financial visibility via QuickBooks</div>
                        <div style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Sync transactions for accurate financial reporting.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Why Choose Tillmate Section -->

    <section id="packages" class="pricing-section" style="width: 100%; padding-left: 120px; padding-right: 120px; padding-top: 80px; padding-bottom: 80px; position: relative; background: #EAF1FF; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: center; gap: 80px; display: flex;">
        <!-- Background decorative elements -->
        <div style="width: 1440px; height: 1546px; left: 0px; top: 0px; position: absolute; overflow: hidden; pointer-events: none;">
            <svg xmlns="http://www.w3.org/2000/svg" width="1440" height="1546" viewBox="0 0 1440 1546" fill="none" style="position: absolute; left: 0px; top: 0px;">
                <g opacity="0.5" filter="url(#filter0_f_33_2299)">
                    <path d="M1578.25 1116.39C1578.25 1280.69 1180.43 734.389 713.75 734.389C247.069 734.389 -138.25 1308.69 -138.25 1144.39C-138.25 980.084 247.069 371.889 713.75 371.889C1180.43 371.889 1578.25 952.084 1578.25 1116.39Z" fill="#0064EB"/>
                </g>
                <defs>
                    <filter id="filter0_f_33_2299" x="-938.25" y="-428.111" width="3316.5" height="2402.06" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                        <feGaussianBlur stdDeviation="400" result="effect1_foregroundBlur_33_2299"/>
                    </filter>
                </defs>
            </svg>
        </div>
        
        <!-- Header Section -->
        <div style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex; z-index: 1;">
            <div style="padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; border-radius: 26px; outline: 1px #042F2F solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                <div style="color: #042F2F; font-size: 16px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Pricing</div>
            </div>
            <div style="text-align: center; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">Choose the Perfect Plan for Your Team</div>
            <div style="width: 804px; max-width: 100%; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Choose the perfect plan to suit your needs, whether you're a small team starting out or a large organization requiring advanced tools. All plans feature transparent pricing with no hidden fees.</div>
            
            <!-- Monthly/Yearly Toggle -->
            <div style="margin-top: 16px;">
                <ul class="nav nav-tabs pricing-tab" id="pricingTab" role="tablist" style="border: none; gap: 8px; display: flex; background: transparent;">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly-tab-pane" type="button" role="tab" aria-controls="monthly-tab-pane" aria-selected="true" style="padding: 8px 16px; border-radius: 26px; border: 1px solid #042F2F; background: #042F2F; color: white; cursor: pointer;">{{ trans('file.Monthly') }}</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="yearly-tab" data-bs-toggle="tab" data-bs-target="#yearly-tab-pane" type="button" role="tab" aria-controls="yearly-tab-pane" aria-selected="false" style="padding: 8px 16px; border-radius: 26px; border: 1px solid #042F2F; background: transparent; color: #042F2F; cursor: pointer;">{{ trans('file.Yearly') }} <span class="badge" style="background: #0064EB; color: white; padding: 2px 6px; border-radius: 4px; font-size: 11px; margin-left: 4px;">Save 20%</span></button>
                    </li>
                </ul>
            </div>
                            </div>
        
        <div class="pricing-container" style="width: 100%; max-width: 1440px; position: relative; z-index: 1;">
            <!-- Pricing Cards Row -->
            <div class="pricing-cards-wrapper" style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex;">
                <div class="pricing-cards-row" style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 40px; display: flex; flex-wrap: wrap;">
                    <!-- "What You Get" Column -->
                    <div style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex;">
                        <div style="align-self: stretch; color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">What You Get</div>
                        <div style="align-self: stretch; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Choose the perfect plan to suit your needs.</div>
                            </div>
                    
                    <!-- Package Cards -->
                    @php
                        // Store the first 3 packages in a variable to ensure consistency between cards and table
                        $display_packages = $packages->take(3)->values();
                    @endphp
                    @foreach($display_packages as $index => $package)
                    <?php 
                        $package_features = json_decode($package->features);
                        $is_plus = stripos(strtolower($package->name), 'plus') !== false || stripos(strtolower($package->name), 'pro') !== false;
                        $is_premium = stripos(strtolower($package->name), 'premium') !== false || stripos(strtolower($package->name), 'max') !== false;
                    ?>
                    <div class="pricing-card-wrapper" data-package-id="{{ $package->id }}" data-free="{{ $package->is_free_trial ? 1 : 0 }}" style="width: 270px; height: 197px; position: relative; overflow: hidden; border-radius: 20px; border: 1px solid transparent; cursor: pointer; transition: all 0.3s ease;">
                        @if($is_plus)
                        <!-- Plus Plan - Light Background (Same as Basic/Premium) -->
                        <div style="width: 199px; height: 199px; left: 124px; top: -78px; position: absolute; background: linear-gradient(90deg, #0F3834 0%, #11B1BB 100%); pointer-events: none;"></div>
                        <div style="width: 270px; padding: 32px; left: 0px; top: 0px; position: absolute; background: white; border-radius: 20px; outline: 1px white solid; outline-offset: -1px; backdrop-filter: blur(36px); flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex;">
                            <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                                <div style="padding-left: 12px; padding-right: 12px; padding-top: 6px; padding-bottom: 6px; background: #EEEEEE; border-radius: 26px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                                    <div style="color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word">{{ $package->name }}</div>
                                </div>
                                <div style="align-self: stretch; color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word"><span class="currency-code">$</span> <span class="package-price" data-monthly="{{ $package->monthly_fee }}" data-yearly="{{ $package->yearly_fee }}">{{ $package->monthly_fee }}/month</span></div>
                            </div>
                            <div style="align-self: stretch; color: #042F2F; font-size: 14px; font-family: Instrument Sans; font-weight: 400; line-height: 22.40px; word-wrap: break-word">{{ $package->description ?? 'Best for growing teams that require advanced features.' }}</div>
                        </div>
                        @else
                        <!-- Basic/Premium Plan - Light Background -->
                        <div style="width: 199px; height: 199px; left: 124px; top: -78px; position: absolute; background: linear-gradient(90deg, #0F3834 0%, #11B1BB 100%); pointer-events: none;"></div>
                        <div style="width: 270px; padding: 32px; left: 0px; top: 0px; position: absolute; background: white; border-radius: 20px; outline: 1px white solid; outline-offset: -1px; backdrop-filter: blur(36px); flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex;">
                            <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                                <div style="padding-left: 12px; padding-right: 12px; padding-top: 6px; padding-bottom: 6px; background: #EEEEEE; border-radius: 26px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                                    <div style="color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word">{{ $package->name }}</div>
                                </div>
                                <div style="align-self: stretch; color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word"><span class="currency-code">$</span> <span class="package-price" data-monthly="{{ $package->monthly_fee }}" data-yearly="{{ $package->yearly_fee }}">{{ $package->monthly_fee }}/month</span></div>
                            </div>
                            <div style="align-self: stretch; color: #042F2F; font-size: 14px; font-family: Instrument Sans; font-weight: 400; line-height: 22.40px; word-wrap: break-word">{{ $package->description ?? ($is_premium ? 'Tailored for large organizations with specific needs.' : 'Ideal for small teams looking to manage limited projects.') }}</div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                
                <!-- Feature Comparison Table -->
                <div class="pricing-features-table" style="align-self: stretch; padding-left: 24px; padding-right: 24px; background: white; box-shadow: 0px 4.147058963775635px 9.33088207244873px rgba(39, 44, 48, 0.07); border-radius: 16px; outline: 10px rgba(255, 255, 255, 0.14) solid; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 40px; display: flex;">
                    <div style="align-self: stretch; height: 0px; opacity: 0; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    @php
                        // Use the same packages as the cards above, in the same order
                        $packages_list = $display_packages;
                        $feature_mapping = [
                            'POS' => ['pos', 'point of sale'],
                            'Inventory' => ['inventory', 'warehouse'],
                            'Staff' => ['employee', 'user'],
                            'Report' => ['report'],
                            'Digital Product' => ['digital', 'product delivery'],
                            'Support' => ['support', 'ticketing'],
                            'AI Insight' => ['ai', 'insight', 'tilly'],
                            'QuickBooks' => ['quickbooks', 'accounting']
                        ];
                                        @endphp
                    
                    <!-- Free Trial Row - First Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">{{ trans('file.Free Trial') }}</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            7 days
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- POS & Sales Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">POS & Sales</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        <div style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex;">
                            <div style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z" fill="white"/>
                                </svg>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Inventory Management Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Inventory Management</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            Full
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Staff Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Staff</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            @if($pkg->number_of_employee == 1)
                                1
                            @elseif($pkg->number_of_employee && $pkg->number_of_employee > 1)
                                >1
                            @else
                                Unlimited
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Report Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Report</div>
                        </div>
                        @foreach($packages_list as $index => $pkg)
                        <?php $pkg_features = json_decode($pkg->features); ?>
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            @php
                                $has_reports = false;
                                foreach($all_features as $key => $feature) {
                                    if(in_array($key, $pkg_features) && stripos($feature['name'], 'report') !== false) {
                                        $has_reports = true;
                                        break;
                                    }
                                }
                                $is_premium = stripos(strtolower($pkg->name), 'premium') !== false || stripos(strtolower($pkg->name), 'max') !== false;
                            @endphp
                            @if($is_premium && $has_reports)
                                Unlimited
                            @elseif($has_reports)
                                Limited
                            @else
                                Limited
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Digital Product Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Digital Product</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        <div style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex;">
                            <div style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z" fill="white"/>
                                </svg>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Wholesale Ordering Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Wholesale Ordering</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        <div style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex;">
                            <div style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z" fill="white"/>
                                </svg>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Support Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Support</div>
                        </div>
                        @foreach($packages_list as $index => $pkg)
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            @if($index == 0)
                                Email
                            @elseif($index == 1)
                                Email + WhatsApp
                            @else
                                Priority + WhatsApp
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- AI Insight Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">AI Insight</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        @php
                            $is_premium = stripos(strtolower($pkg->name), 'premium') !== false || stripos(strtolower($pkg->name), 'max') !== false;
                        @endphp
                        <div style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex;">
                            @if($is_premium)
                            <div style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z" fill="white"/>
                                </svg>
                            </div>
                            @else
                            <div style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z" fill="#6D6D6D"/>
                                </svg>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- QuickBooks Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">QuickBooks</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        <?php $pkg_features = json_decode($pkg->features); ?>
                        @php
                            $has_quickbooks = false;
                            foreach($all_features as $key => $feature) {
                                if(in_array($key, $pkg_features) && (stripos($feature['name'], 'quickbooks') !== false || stripos($feature['name'], 'accounting') !== false)) {
                                    $has_quickbooks = true;
                                    break;
                                }
                            }
                            $is_premium = stripos(strtolower($pkg->name), 'premium') !== false || stripos(strtolower($pkg->name), 'max') !== false;
                        @endphp
                        <div style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex;">
                            @if($has_quickbooks || $is_premium)
                            <div style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z" fill="white"/>
                                </svg>
                            </div>
                            @else
                            <div style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z" fill="#6D6D6D"/>
                                </svg>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- All Features from $all_features -->
                            @foreach ($all_features as $key => $feature)
                                @if($feature['name'] !== 'Product Delivery' && $feature['name'] !== 'Manufacturing')
                        @php
                            $featureName = $feature['name'];
                            $featureName = str_replace('Number of ', '', $featureName);
                            $featureName = str_replace('Report', 'Reports', $featureName);
                            $featureName = str_replace('Accounting', 'Accounts', $featureName);
                        @endphp
                        <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                            <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                                <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">{!! $featureName !!}</div>
                            </div>
                            @foreach($packages_list as $pkg)
                            <?php $pkg_features = json_decode($pkg->features); ?>
                            <div style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex;">
                                @if(in_array($key, $pkg_features))
                                <div style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z" fill="white"/>
                                    </svg>
                                </div>
                                    @else
                                <div style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z" fill="#6D6D6D"/>
                                    </svg>
                                </div>
                                    @endif
                            </div>
                            @endforeach
                        </div>
                        <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                                @endif
                            @endforeach
                    
                    <!-- Locations Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Locations</div>
                        </div>
                        @foreach($packages_list as $index => $pkg)
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            @if($index == 0)
                                1
                            @elseif($index == 1)
                                3
                            @else
                                10
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Products Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">{{ __('Products') }}</div>
                        </div>
                        @foreach($packages_list as $index => $pkg)
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            @if($index == 0)
                                Up to 50
                            @elseif($index == 1)
                                Up to 500
                            @else
                                Up to 5000
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Invoices Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">{{ __('Invoices') }}</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            @if($pkg->number_of_invoice)
                                {{ $pkg->number_of_invoice }}
                            @else
                                {{ trans('file.Unlimited') }}
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Users Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">{{ __('Users') }}</div>
                        </div>
                        @foreach($packages_list as $index => $pkg)
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            @if($index == 0)
                                3
                            @elseif($index == 1)
                                10
                            @else
                                35
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Staff Profiles Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Staff Profiles</div>
                        </div>
                        @foreach($packages_list as $index => $pkg)
                        <div style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            @if($index == 0)
                                20
                            @elseif($index == 1)
                                50
                            @else
                                100
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Ticketing Support Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Ticketing Support</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        <div style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex;">
                            <div style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z" fill="white"/>
                                </svg>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- WhatsApp Support Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">WhatsApp Support</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        @php
                            $is_pro_or_max = stripos(strtolower($pkg->name), 'pro') !== false || stripos(strtolower($pkg->name), 'max') !== false;
                        @endphp
                        <div style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex;">
                            @if($is_pro_or_max)
                            <div style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z" fill="white"/>
                                </svg>
                            </div>
                            @else
                            <div style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z" fill="#6D6D6D"/>
                                </svg>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                    
                    <!-- Priority Support Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex; flex-wrap: wrap;">
                        <div style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                            <div style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Priority Support</div>
                        </div>
                        @foreach($packages_list as $pkg)
                        @php
                            $is_max = stripos(strtolower($pkg->name), 'max') !== false;
                        @endphp
                        <div style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex;">
                            @if($is_max)
                            <div style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z" fill="white"/>
                                </svg>
                            </div>
                            @else
                            <div style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z" fill="#6D6D6D"/>
                                </svg>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <div style="align-self: stretch; height: 0px; opacity: 0; outline: 1px #DCDCDC solid; outline-offset: -0.50px"></div>
                </div>
            </div>
            
            <!-- Start Your Free Trial Button -->
            <div style="width: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; margin-top: 40px; z-index: 1; gap: 12px;">
                @if($general_setting->disable_frontend_signup)
                    <a href="{{ url('/') }}#contact" style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; text-decoration: none; cursor: pointer;">
                        <div style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">{{ trans('file.Contact') }}</div>
                    </a>
                @else
                    <a href="{{ route('onboarding', ['package_id' => $packages->first()->id ?? 1]) }}" class="signup-btn" style="z-index:100; padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; border: none; cursor: pointer; text-decoration: none;">
                        <div style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Start Your Free Trial</div>
                    </a>
                @endif
                <div style="color: var(--Text-Color-Secondary-Text, #393939); font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 20px; word-wrap: break-word; opacity: 0.75; text-align: center;">No card required</div>
            </div>
            
            <!-- Gradient Overlay at Bottom -->
            <div style="width: 100%; height: 322px; left: 0px; bottom: 0px; position: absolute; background: linear-gradient(180deg, rgba(249, 251, 252, 0) 0%, #F9FBFC 100%); pointer-events: none;"></div>
            </div>

            @foreach($packages as $package)
            <?php $package_features = json_decode($package->features); ?>
            <div class="pricing-m d-block d-lg-none d-xl-none mb-5">
                <div class="d-flex justify-content-between">
                    <div class="pricing-header">
                        <span class="h3">{{ $package->name }}</span>
                    </div>
                    <div class="price">
                        <span class="h4"><span class="currency-code">$</span> <span class="package-price" data-monthly="{{ $package->monthly_fee }}" data-yearly="{{ $package->yearly_fee }}">{{ $package->monthly_fee }}/month USD</span></span>
                    </div>
                </div>
                <div class="price">
                    @if($general_setting->disable_frontend_signup)
                        <a class="button style2 mt-2" href="{{ url('/') }}#contact">{{ trans('file.Contact') }}</a>
                    @else
                        <a href="{{ route('onboarding', ['package_id' => $package->id]) }}" class="button style2 d-block w-100 signup-btn mt-2" style="text-decoration: none; display: inline-block;">Sign Up</a>
                    @endif
                </div>
                <div class="d-flex justify-content-between">
                    <div class="pricing-details">
                        <p>{{ trans('file.Free Trial') }}</p>
                        @foreach ($all_features as $feature)
                            @if($feature['name'] !== 'Product Delivery' && $feature['name'] !== 'Manufacturing')
                                <p>
                                    @php
                                        $name = $feature['name'];
                                        $name = str_replace('Number of ', '', $name);
                                        $name = str_replace('Report', 'Reports', $name);
                                        $name = str_replace('Accounting', 'Accounts', $name);
                                        // Prevent line break for Stock Count and Adjustment
                                        if (trim($name) === 'Stock Count') $name = '<span style="white-space:nowrap">Stock&nbsp;Count</span>';
                                        if (trim($name) === 'Adjustment') $name = '<span style="white-space:nowrap">Adjustment</span>';
                                    @endphp
                                    {!! $name !!}
                                </p>
                            @endif
                        @endforeach
                        <p>Locations</p>
                        <p>{{ __('Products') }}</p>
                        <p>{{ __('Invoices') }}</p>
                        <p>{{ __('Users') }}</p>
                        <p>{{ __('Employees') }}</p>
                        <p>Ticketing Support</p>
                        <p>WhatsApp Support</p>
                        <p>Priority Support</p>
                    </div>
                    <div class="pricing-details">
                        @if($package->is_free_trial && $package->trial_days > 0)
                            <p>{{ $package->trial_days }} days</p>
                        @else
                            <p><i class="ti-check"></i></p>
                        @endif
                        @foreach ($all_features as $key => $feature)
                            @if($feature['name'] !== 'Product Delivery' && $feature['name'] !== 'Manufacturing')
                                @if(in_array($key, $package_features))
                                    <p><i class="ti-check"></i></p>
                                @else
                                    <p><i class="ti-close"></i></p>
                                @endif
                            @endif
                        @endforeach
                        @if($package->number_of_warehouse)
                            <p>{{ $package->number_of_warehouse }}</p>
                        @else
                            <p>{{ trans('file.Unlimited') }}</p>
                        @endif
                        @if($package->number_of_product)
                            <p>{{ $package->number_of_product }}</p>
                        @else
                            <p>{{ trans('file.Unlimited') }}</p>
                        @endif
                        @if($package->number_of_invoice)
                            <p>{{ $package->number_of_invoice }}</p>
                        @else
                            <p>{{ trans('file.Unlimited') }}</p>
                        @endif
                        @if($package->number_of_user_account)
                            <p>{{ $package->number_of_user_account }}</p>
                        @else
                            <p>{{ trans('file.Unlimited') }}</p>
                        @endif
                        @if($package->number_of_employee)
                            <p>{{ $package->number_of_employee }}</p>
                        @else
                            <p>{{ trans('file.Unlimited') }}</p>
                        @endif
                        <p><i class="ti-check"></i></p>
                        @if(stripos(strtolower($package->name), 'pro') !== false || stripos(strtolower($package->name), 'max') !== false)
                            <p><i class="ti-check"></i></p>
                        @else
                            <p><i class="ti-close"></i></p>
                        @endif
                        @if(stripos(strtolower($package->name), 'max') !== false)
                            <p><i class="ti-check"></i></p>
                        @else
                            <p><i class="ti-close"></i></p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Meet Tilly AI Section -->
    <section style="width: 100%; padding-left: 120px; padding-right: 120px; padding-top: 80px; padding-bottom: 80px; position: relative; background: white; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: center; gap: 80px; display: flex;">
        <div style="width: 1440px; height: 192px; left: 1440px; top: 191.72px; position: absolute; transform: rotate(180deg); transform-origin: top left; overflow: hidden">
            <div style="width: 1440px; height: 192px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                <div style="width: 1440px; height: 192px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                    <div style="width: 1458px; height: 519.16px; left: -9px; top: -364px; position: absolute; outline: 1.01px #CED2DF solid; outline-offset: -0.51px"></div>
                </div>
            </div>
        </div>

        <div style="width: 1202px; max-width: 100%; padding-left: 80px; padding-right: 80px; padding-top: 72px; padding-bottom: 72px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; outline: 1px #CFBF57 solid; outline-offset: -1px; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 40px;">
            <div style="width: 1392px; height: 1029px; left: 275px; top: -283.28px; position: absolute">
                <div style="width: 2072.799px; height: 533.992px; left: -446px; top: 835.69px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 2072.799px; background: #EAF1FF; filter: blur(100px)"></div>
                <div style="width: 2072.80px; height: 533.99px; left: -354px; top: 1254.69px; position: absolute; transform: rotate(-20deg); transform-origin: top left; background: #D1E3EB; box-shadow: 200px 200px 200px; border-radius: 9999px; filter: blur(100px)"></div>
                <div style="width: 1847.928px; height: 364.555px; left: -461.04px; top: 507.39px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 1847.928px; background: #F4F8F9; filter: blur(100px)"></div>
            </div>
            
            <!-- Left Content -->
            <div style="width: 429px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 40px; display: flex; z-index: 1;">
                <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                    <div style="align-self: stretch; color: #042F2F; font-size: 18px; font-family: DM Sans; font-weight: 400; line-height: 21.60px; word-wrap: break-word">AI-coached operations</div>
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                        <div style="color: #042F2F; font-size: 40px; font-family: DM Sans; font-weight: 600; line-height: 48px; word-wrap: break-word">Meet Tilly AI</div>
                        <div style="align-self: stretch; color: #7C7C7C; font-size: 16px; font-family: DM Sans; font-weight: 400; line-height: 22.40px; word-wrap: break-word">Your built-in business coach that helps you make smarter moves every day — from managing stock to setting the right prices.</div>
                    </div>
                </div>
                <a href="https://wa.me/message/XP2SA44JQU44L1" target="_blank" style="display: inline-flex; padding: 4px; border-radius: 16px; background: linear-gradient(0deg, #BD79E5 0%, #ADE8FF 50%, rgba(229, 214, 121, 0.25) 100%); cursor: pointer; text-decoration: none;">
                    <div style="display: flex; padding: 16px; justify-content: center; align-items: center; gap: 10px; border-radius: 12px; background: linear-gradient(0deg, #FFF 0%, #FFF 100%);">
                        <div style="color: var(--Plantation-950, #042F2F); font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px; word-wrap: break-word">Meet Tilly AI</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" fill="#25D366"/>
                        </svg>
                    </div>
                </a>
            </div>
            
            <!-- Right Feature List -->
            <div style="width: 444px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 20px; display: flex; z-index: 1;">
                <!-- Reorder prompts -->
                <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                    <div style="padding: 12px; background: white; box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.05); border-radius: 999px; backdrop-filter: blur(10px); justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M9 7H1C0.448 7 0 6.552 0 6C0 5.448 0.448 5 1 5H9C9.552 5 10 5.448 10 6C10 6.552 9.552 7 9 7Z" fill="#0064EB"/>
                            <path d="M9 19H1C0.448 19 0 18.552 0 18C0 17.448 0.448 17 1 17H9C9.552 17 10 17.448 10 18C10 18.552 9.552 19 9 19Z" fill="#0064EB"/>
                            <path d="M9 13H1C0.448 13 0 12.552 0 12C0 11.448 0.448 11 1 11H9C9.552 11 10 11.448 10 12C10 12.552 9.552 13 9 13Z" fill="#0064EB"/>
                            <path d="M17 5H13C12.448 5 12 5.448 12 6C12 6.552 12.448 7 13 7H17C19.757 7 22 9.243 22 12C22 14.757 19.757 17 17 17V14.75C17 14.452 16.823 14.182 16.55 14.062C16.277 13.944 15.958 13.997 15.739 14.2L12.239 17.45C12.087 17.592 12 17.791 12 18C12 18.209 12.087 18.408 12.239 18.55L15.739 21.8C15.881 21.931 16.064 22 16.25 22C16.352 22 16.453 21.979 16.55 21.938C16.823 21.818 17 21.548 17 21.25V19C20.86 19 24 15.86 24 12C24 8.14 20.86 5 17 5Z" fill="#0064EB"/>
                        </svg>
                    </div>
                    <div style="color: #042F2F; font-size: 20px; font-family: DM Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Reorder prompts</div>
                </div>
                <div style="align-self: stretch; height: 0px; outline: 1px rgba(77.37, 77.37, 77.37, 0.10) solid; outline-offset: -0.50px"></div>
                
                <!-- Pricing advice -->
                <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                    <div style="padding: 12px; background: white; box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.05); border-radius: 999px; backdrop-filter: blur(10px); justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_41_2951)">
                                <path d="M12 2C17.523 2 22 6.477 22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2ZM12 4C9.87827 4 7.84344 4.84285 6.34315 6.34315C4.84285 7.84344 4 9.87827 4 12C4 14.1217 4.84285 16.1566 6.34315 17.6569C7.84344 19.1571 9.87827 20 12 20C14.1217 20 16.1566 19.1571 17.6569 17.6569C19.1571 16.1566 20 14.1217 20 12C20 9.87827 19.1571 7.84344 17.6569 6.34315C16.1566 4.84285 14.1217 4 12 4ZM12 6C12.2449 6.00003 12.4813 6.08996 12.6644 6.25272C12.8474 6.41547 12.9643 6.63975 12.993 6.883L13 7V8H15C15.2549 8.00028 15.5 8.09788 15.6854 8.27285C15.8707 8.44782 15.9822 8.68695 15.9972 8.94139C16.0121 9.19584 15.9293 9.44638 15.7657 9.64183C15.6021 9.83729 15.3701 9.9629 15.117 9.993L15 10H10C9.87505 9.99977 9.75455 10.0463 9.66222 10.1305C9.56988 10.2147 9.51241 10.3304 9.50112 10.4548C9.48983 10.5793 9.52554 10.7034 9.60122 10.8028C9.6769 10.9023 9.78705 10.9697 9.91 10.992L10 11H14C14.6499 10.9984 15.2748 11.25 15.7424 11.7013C16.21 12.1527 16.4834 12.7684 16.5047 13.418C16.5261 14.0675 16.2936 14.6998 15.8567 15.1809C15.4197 15.6619 14.8126 15.9539 14.164 15.995L14 16H13V17C12.9997 17.2549 12.9021 17.5 12.7272 17.6854C12.5522 17.8707 12.313 17.9822 12.0586 17.9972C11.8042 18.0121 11.5536 17.9293 11.3582 17.7657C11.1627 17.6021 11.0371 17.3701 11.007 17.117L11 17V16H9C8.74512 15.9997 8.49997 15.9021 8.31463 15.7272C8.1293 15.5522 8.01776 15.313 8.00283 15.0586C7.98789 14.8042 8.07067 14.5536 8.23426 14.3582C8.39785 14.1627 8.6299 14.0371 8.883 14.007L9 14H14C14.1249 14.0002 14.2455 13.9537 14.3378 13.8695C14.4301 13.7853 14.4876 13.6696 14.4989 13.5452C14.5102 13.4207 14.4745 13.2966 14.3988 13.1972C14.3231 13.0977 14.2129 13.0303 14.09 13.008L14 13H10C9.35011 13.0016 8.72515 12.75 8.25758 12.2987C7.79002 11.8473 7.51659 11.2316 7.49526 10.582C7.47394 9.93251 7.70639 9.30019 8.14334 8.81913C8.5803 8.33806 9.18741 8.04605 9.836 8.005L10 8H11V7C11 6.73478 11.1054 6.48043 11.2929 6.29289C11.4804 6.10536 11.7348 6 12 6Z" fill="#0064EB"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_41_2951">
                                    <rect width="24" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div style="color: #042F2F; font-size: 20px; font-family: DM Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Pricing advice</div>
                </div>
                <div style="align-self: stretch; height: 0px; outline: 1px rgba(77.37, 77.37, 77.37, 0.10) solid; outline-offset: -0.50px"></div>
                
                <!-- Expense tips -->
                <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                    <div style="padding: 12px; background: white; box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.05); border-radius: 999px; backdrop-filter: blur(10px); justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_41_2956)">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.65494 3.40013C10.471 3.66512 11.257 4.01504 11.9999 4.44413C12.7429 4.01504 13.5289 3.66512 14.3449 3.40013C16.3889 2.75413 18.4249 2.86913 19.7779 4.22213C21.1309 5.57513 21.2459 7.61213 20.5999 9.65513C20.3349 10.4712 19.985 11.2571 19.5559 12.0001C20.0119 12.8031 20.3609 13.5901 20.5999 14.3451C21.2459 16.3881 21.1309 18.4251 19.7779 19.7781C18.4259 21.1311 16.3879 21.2461 14.3449 20.6001C13.5289 20.3351 12.7429 19.9852 11.9999 19.5561C11.257 19.9852 10.471 20.3351 9.65494 20.6001C7.61194 21.2451 5.57494 21.1311 4.22194 19.7781C2.86894 18.4251 2.75494 16.3881 3.39994 14.3451C3.63894 13.5891 3.98794 12.8031 4.44394 12.0001C4.01484 11.2572 3.66493 10.4712 3.39994 9.65513C2.75494 7.61113 2.86994 5.57513 4.22194 4.22213C5.57494 2.86913 7.61194 2.75413 9.65494 3.40013ZM18.2899 13.9091C17.6999 14.6871 17.0159 15.4691 16.2429 16.2431C15.5124 16.9774 14.7326 17.661 13.9089 18.2891C14.2679 18.4531 14.6149 18.5881 14.9479 18.6931C16.6459 19.2291 17.7639 18.9631 18.3639 18.3631C18.9639 17.7641 19.2299 16.6451 18.6939 14.9481C18.5807 14.5935 18.4458 14.2462 18.2899 13.9081V13.9091ZM5.70994 13.9091C5.55455 14.2469 5.41996 14.5939 5.30694 14.9481C4.77094 16.6461 5.03694 17.7641 5.63694 18.3641C6.23594 18.9641 7.35494 19.2291 9.05194 18.6931C9.38594 18.5881 9.73194 18.4531 10.0919 18.2891C9.26831 17.661 8.48849 16.9774 7.75794 16.2431C7.02331 15.5126 6.33838 14.7328 5.70994 13.9091ZM11.9999 6.80013C10.9853 7.50079 10.0385 8.29492 9.17194 9.17213C8.29473 10.0387 7.50059 10.9855 6.79994 12.0001C7.49998 13.0147 8.29344 13.9615 9.16994 14.8281C10.1329 15.7911 11.0859 16.5781 11.9999 17.2001C13.0146 16.4995 13.9614 15.7053 14.8279 14.8281C15.7048 13.9615 16.4986 13.0147 17.1989 12.0001C16.4989 10.9856 15.7055 10.0388 14.8289 9.17213C13.9621 8.29489 13.0149 7.50075 11.9999 6.80013ZM11.9999 10.5001C12.3978 10.5001 12.7793 10.6582 13.0606 10.9395C13.3419 11.2208 13.4999 11.6023 13.4999 12.0001C13.4999 12.398 13.3419 12.7795 13.0606 13.0608C12.7793 13.3421 12.3978 13.5001 11.9999 13.5001C11.6021 13.5001 11.2206 13.3421 10.9393 13.0608C10.658 12.7795 10.4999 12.398 10.4999 12.0001C10.4999 11.6023 10.658 11.2208 10.9393 10.9395C11.2206 10.6582 11.6021 10.5001 11.9999 10.5001ZM5.63594 5.63613C5.03594 6.23613 4.77094 7.35413 5.30694 9.05213C5.41194 9.38513 5.54694 9.73213 5.71094 10.0921C6.30094 9.31213 6.98394 8.53113 7.75794 7.75713C8.48818 7.02288 9.26766 6.33929 10.0909 5.71113C9.75317 5.55539 9.40619 5.42047 9.05194 5.30713C7.35494 4.77113 6.23594 5.03713 5.63594 5.63613ZM14.9479 5.30713C14.6149 5.41213 14.2679 5.54713 13.9089 5.71113C14.6869 6.30113 15.4689 6.98413 16.2429 7.75713C16.9776 8.48766 17.6615 9.26747 18.2899 10.0911C18.4539 9.73213 18.5879 9.38513 18.6929 9.05213C19.2299 7.35413 18.9639 6.23613 18.3639 5.63613C17.7639 5.03613 16.6459 4.77113 14.9479 5.30713Z" fill="#0064EB"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_41_2956">
                                    <rect width="24" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div style="color: #042F2F; font-size: 20px; font-family: DM Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Expense tips</div>
                </div>
                <div style="align-self: stretch; height: 0px; outline: 1px rgba(77.37, 77.37, 77.37, 0.10) solid; outline-offset: -0.50px"></div>
                
                <!-- Business questions answered -->
                <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                    <div style="padding: 12px; background: white; box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.05); border-radius: 999px; backdrop-filter: blur(10px); justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_41_2961)">
                                <path d="M12 2C17.523 2 22 6.477 22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2ZM12 4C9.87827 4 7.84344 4.84285 6.34315 6.34315C4.84285 7.84344 4 9.87827 4 12C4 14.1217 4.84285 16.1566 6.34315 17.6569C7.84344 19.1571 9.87827 20 12 20C14.1217 20 16.1566 19.1571 17.6569 17.6569C19.1571 16.1566 20 14.1217 20 12C20 9.87827 19.1571 7.84344 17.6569 6.34315C16.1566 4.84285 14.1217 4 12 4ZM12 16C12.2652 16 12.5196 16.1054 12.7071 16.2929C12.8946 16.4804 13 16.7348 13 17C13 17.2652 12.8946 17.5196 12.7071 17.7071C12.5196 17.8946 12.2652 18 12 18C11.7348 18 11.4804 17.8946 11.2929 17.7071C11.1054 17.5196 11 17.2652 11 17C11 16.7348 11.1054 16.4804 11.2929 16.2929C11.4804 16.1054 11.7348 16 12 16ZM12 6.5C12.8423 6.50003 13.6583 6.79335 14.3078 7.3296C14.9573 7.86585 15.3998 8.61154 15.5593 9.43858C15.7188 10.2656 15.5853 11.1224 15.1818 11.8617C14.7783 12.601 14.1299 13.1768 13.348 13.49C13.2328 13.5337 13.1286 13.6024 13.043 13.691C12.999 13.741 12.992 13.805 12.993 13.871L13 14C12.9997 14.2549 12.9021 14.5 12.7272 14.6854C12.5522 14.8707 12.313 14.9822 12.0586 14.9972C11.8042 15.0121 11.5536 14.9293 11.3582 14.7657C11.1627 14.6021 11.0371 14.3701 11.007 14.117L11 14V13.75C11 12.597 11.93 11.905 12.604 11.634C12.8783 11.5245 13.1176 11.3423 13.2962 11.107C13.4748 10.8717 13.5859 10.5922 13.6176 10.2986C13.6493 10.0049 13.6004 9.70813 13.4762 9.44014C13.352 9.17215 13.1571 8.94307 12.9125 8.77748C12.6679 8.61189 12.3829 8.51606 12.0879 8.50027C11.793 8.48448 11.4993 8.54934 11.2384 8.68787C10.9775 8.8264 10.7593 9.03338 10.6072 9.28658C10.4551 9.53978 10.3748 9.82962 10.375 10.125C10.375 10.3902 10.2696 10.6446 10.0821 10.8321C9.89457 11.0196 9.64022 11.125 9.375 11.125C9.10978 11.125 8.85543 11.0196 8.66789 10.8321C8.48036 10.6446 8.375 10.3902 8.375 10.125C8.375 9.16359 8.75692 8.24156 9.43674 7.56174C10.1166 6.88192 11.0386 6.5 12 6.5Z" fill="#0064EB"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_41_2961">
                                    <rect width="24" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div style="color: #042F2F; font-size: 20px; font-family: DM Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">Business questions answered</div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Meet Tilly AI Section -->

    <!-- CTA Section -->
    <section style="align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 100px; padding-bottom: 100px; position: relative; background: white; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: flex; width: 100%;">
        <div style="width: 1440px; height: 192px; left: 0px; top: 207.72px; position: absolute; overflow: hidden">
            <div style="width: 1440px; height: 192px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                <div style="width: 1440px; height: 192px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                    <div style="width: 1458px; height: 519.16px; left: -9px; top: 36.84px; position: absolute; outline: 1.01px #CED2DF solid; outline-offset: -0.51px"></div>
                </div>
            </div>
        </div>
        
        <div style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex; z-index: 1;">
            <div style="align-self: stretch; text-align: center; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Be the first to use Tillmate!</div>
            <div style="width: 756px; max-width: 100%; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">Want a guided tour? Talk with our team.</div>
                            </div>
        
        <div id="bookMeetingBtn" style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; cursor: pointer; z-index: 1;">
            <div style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Book a Meeting</div>
                        </div>
    </section>
    <!-- End CTA Section -->

    <!-- FAQ Section -->
    <section style="align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 96px; padding-bottom: 96px; background: var(--Base-Color-Secondary-BG, #F9FBFC); overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 50px; display: flex; width: 100%;">
        <div style="width: 1240px; max-width: 100%; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 24px;">
            <div style="width: 518px; color: var(--Text-Color-Primary-Text, #111111); font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 37.40px; word-wrap: break-word">Frequently Asked Questions</div>
            <div style="width: 464px; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">From setup to security, here's everything you need to know before getting started.</div>
                            </div>
        
        <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex;">
            <!-- FAQ Item 1 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">How does the free trial work?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                    </svg>
                            </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">You get 7 days of full access—no credit card needed.</div>
                        </div>
            
            <!-- FAQ Item 2 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">Do I need special hardware?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                    <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                </svg>
                </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">No. Any phone, tablet, or computer works, plus most printers and scanners.</div>
                    </div>
            
            <!-- FAQ Item 3 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">Can I sell digital products?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                    <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                </svg>
                </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">Yes. You can sell mobile top-ups, gift cards, and more with your own markups.</div>
                </div>
            
            <!-- FAQ Item 4 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">Does Tillmate work offline?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                    <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                </svg>
                </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">Yes. You can keep selling during outages and sync once you're back online.</div>
            </div>
            
            <!-- FAQ Item 5 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">Can I accept payments through Tillmate?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                    <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                </svg>
                </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">Yes. QR payments work today, with Tap-to-Pay and more options coming.</div>
            </div>
            
            <!-- FAQ Item 6 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">Does Tillmate manage inventory?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                    <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                </svg>
                </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">Yes. Real-time stock tracking, low-stock alerts, and purchase orders are included.</div>
            </div>
            
            <!-- FAQ Item 7 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">Can I order wholesale items inside Tillmate?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                    <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                </svg>
                </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">Yes. Browse distributors, place B2B orders, and get payouts handled through Tillmate.</div>
            </div>
            
            <!-- FAQ Item 8 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">Can Tillmate help me get funding?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                    </svg>
                </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">Yes. Use "Fund My Business" to share a funding link or unlock financing based on your Tillmate activity.</div>
            </div>
            
            <!-- FAQ Item 9 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">Does Tillmate support multiple staff or locations?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                    </svg>
                </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">Yes. Add staff with permissions and manage multiple branches with unified reporting.</div>
            </div>
            
            <!-- FAQ Item 10 -->
            <div class="faq-item" style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header" style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">What kind of support do you offer?</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>
                    </svg>
                </div>
                <div class="faq-answer" style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">You get in-app help, WhatsApp support, and Tilly—your AI business assistant available 24/7.</div>
            </div>
        </div>
    </section>
    <!-- End FAQ Section -->

    @if(count($blogs) > 0)
    <section id="blog" style="align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 100px; padding-bottom: 100px; background: white; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 70px; display: flex; width: 100%;">
        <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; flex-wrap: wrap;">
            <div style="flex: 1 1 0; min-width: 300px; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">Helpful Articles for You!</div>
            <a href="{{url('blog')}}" style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: flex; text-decoration: none; cursor: pointer;">
                <div style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">See More Articles</div>
            </a>
                </div>
        
        <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; flex-wrap: wrap;">
            @foreach($blogs->take(4) as $blog)
            <div style="flex: 1 1 0; min-width: 250px; background: #F9FBFC; overflow: hidden; border-radius: 24px; outline: 1px #E1E1E1 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex;">
                <a href="{{url('/blog')}}/{{$blog->slug}}" style="text-decoration: none; width: 100%;">
                    <div style="align-self: stretch; padding: 24px; box-shadow: 0px 1px 3px rgba(47, 43, 67, 0.10); overflow: hidden; flex-direction: column; justify-content: flex-end; align-items: flex-start; gap: 24px; display: flex;">
                        <img style="align-self: stretch; height: 213px; width: 100%; object-fit: cover; position: relative; border-radius: 12px" src="{{asset('landlord/images/blog')}}/{{$blog->featured_image}}" alt="{{$blog->title}}" />
                        <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                            <div style="align-self: stretch; color: var(--Text-Color-Primary-Text, #111111); font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 22px; word-wrap: break-word">{{$blog->title}}</div>
                            <div style="align-self: stretch; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                                @if(isset($blog->created_at))
                                    {{ \Carbon\Carbon::parse($blog->created_at)->format('d F Y') }}
                                @elseif(isset($blog->date))
                                    {{ \Carbon\Carbon::parse($blog->date)->format('d F Y') }}
                                @else
                                    {{ __('file.Blog') }}
                                @endif
                            </div>
                        </div>
                        </div>
                    </a>
                <div style="align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; background: #F1F6F8; justify-content: flex-start; align-items: flex-start; gap: 162px; display: flex;">
                    <a href="{{url('/blog')}}/{{$blog->slug}}" style="padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; background: white; overflow: hidden; border-radius: 50px; justify-content: center; align-items: center; gap: 7px; display: flex; text-decoration: none;">
                        <div style="color: #111111; font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">Read Articles</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M5 11.7188H19M19 11.7188L12 4.71875M19 11.7188L12 18.7188" stroke="#111111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
                </div>
                @endforeach
        </div>
    </section>
    @endif

    <!-- Footer section Starts-->
    <footer style="align-self: stretch; padding-top: 80px; padding-bottom: 40px; padding-left: 120px; padding-right: 120px; background: white; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 80px; display: flex; width: 100%;">
        <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 248px; display: flex; flex-wrap: wrap;">
            <!-- Logo and Description Section -->
            <div style="width: 372px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex;">
                <img style="width: 157.76px; height: 41px" src="{{url('/')}}/landlord/images/logo/tillmate.png" alt="Tillmate Logo" />
                <div style="align-self: stretch; color: #042F2F; font-size: 14px; font-family: Instrument Sans; font-weight: 400; line-height: 22.40px; word-wrap: break-word">Tillmate is the all-in-one POS and inventory system built for small businesses. Sell, track stock, and manage staff all from your phone, tablet, or computer.</div>
                <div style="justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex;">
                    <!-- Social Media Icons -->
                    <a href="#" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M22 12.0607C22 6.504 17.5233 2 12 2C6.47667 2 2 6.504 2 12.0607C2 17.0833 5.656 21.2453 10.4373 22V14.9693H7.89867V12.06H10.4373V9.844C10.4373 7.32267 11.93 5.92933 14.2147 5.92933C15.308 5.92933 16.4533 6.126 16.4533 6.126V8.602H15.1913C13.9493 8.602 13.5627 9.378 13.5627 10.174V12.0607H16.336L15.8927 14.9687H13.5627V22C18.344 21.2453 22 17.0833 22 12.0607Z" fill="#042F2F"/>
                        </svg>
                    </a>
                    <a href="#" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 3C9.5556 3 9.2496 3.0102 8.2896 3.054C7.3314 3.0978 6.6768 3.2502 6.1044 3.4728C5.5044 3.6984 4.9602 4.0524 4.5102 4.5108C4.05253 4.96028 3.69831 5.5041 3.4722 6.1044C3.2508 6.6768 3.0978 7.332 3.054 8.2902C3.0108 9.2496 3 9.555 3 12C3 14.445 3.0102 14.7504 3.054 15.7104C3.0978 16.6686 3.2502 17.3232 3.4728 17.8956C3.6984 18.4956 4.0524 19.0398 4.5108 19.4898C4.96029 19.9475 5.50411 20.3017 6.1044 20.5278C6.6768 20.7498 7.3314 20.9022 8.2896 20.946C9.2496 20.9898 9.5556 21 12 21C14.4444 21 14.7504 20.9898 15.7104 20.946C16.6686 20.9022 17.3232 20.7498 17.8956 20.5272C18.4956 20.3016 19.0398 19.9476 19.4898 19.4892C19.9475 19.0397 20.3017 18.4959 20.5278 17.8956C20.7498 17.3232 20.9022 16.6686 20.946 15.7104C20.9898 14.7504 21 14.4444 21 12C21 9.5556 20.9898 9.2496 20.946 8.2896C20.9022 7.3314 20.7498 6.6768 20.5272 6.1044C20.3012 5.50384 19.947 4.95979 19.4892 4.5102C19.0397 4.05253 18.4959 3.69831 17.8956 3.4722C17.3232 3.2508 16.668 3.0978 15.7098 3.054C14.7504 3.0108 14.445 3 12 3ZM12 4.6218C14.403 4.6218 14.688 4.6308 15.6372 4.674C16.5144 4.7142 16.9908 4.86 17.3082 4.9842C17.7282 5.1468 18.0282 5.3424 18.3432 5.6568C18.6582 5.9718 18.8532 6.2718 19.0158 6.6918C19.1394 7.0092 19.2858 7.4856 19.326 8.3628C19.3692 9.312 19.3782 9.597 19.3782 12C19.3782 14.403 19.3692 14.688 19.326 15.6372C19.2858 16.5144 19.14 16.9908 19.0158 17.3082C18.8718 17.6991 18.6419 18.0528 18.3432 18.3432C18.0528 18.642 17.6992 18.8718 17.3082 19.0158C16.9908 19.1394 16.5144 19.2858 15.6372 19.326C14.688 19.3692 14.4036 19.3782 12 19.3782C9.5964 19.3782 9.312 19.3692 8.3628 19.326C7.4856 19.2858 7.0092 19.14 6.6918 19.0158C6.30087 18.8718 5.9472 18.6419 5.6568 18.3432C5.35811 18.0528 5.12828 17.6991 4.9842 17.3082C4.8606 16.9908 4.7142 16.5144 4.674 15.6372C4.6308 14.688 4.6218 14.403 4.6218 12C4.6218 9.597 4.6308 9.312 4.674 8.3628C4.7142 7.4856 4.86 7.0092 4.9842 6.6918C5.1468 6.2718 5.3424 5.9718 5.6568 5.6568C5.94716 5.35803 6.30085 5.12819 6.6918 4.9842C7.0092 4.8606 7.4856 4.7142 8.3628 4.674C9.312 4.6308 9.597 4.6218 12 4.6218Z" fill="#042F2F"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 15.0028C11.6057 15.0028 11.2152 14.9251 10.8508 14.7742C10.4865 14.6233 10.1554 14.4021 9.87658 14.1232C9.59773 13.8444 9.37653 13.5133 9.22561 13.149C9.0747 12.7846 8.99702 12.3941 8.99702 11.9998C8.99702 11.6054 9.0747 11.2149 9.22561 10.8506C9.37653 10.4862 9.59773 10.1552 9.87658 9.87635C10.1554 9.59749 10.4865 9.37629 10.8508 9.22538C11.2152 9.07446 11.6057 8.99679 12 8.99679C12.7965 8.99679 13.5603 9.31318 14.1235 9.87635C14.6866 10.4395 15.003 11.2033 15.003 11.9998C15.003 12.7962 14.6866 13.5601 14.1235 14.1232C13.5603 14.6864 12.7965 15.0028 12 15.0028ZM12 7.37379C10.7731 7.37379 9.59649 7.86117 8.72895 8.72871C7.8614 9.59626 7.37402 10.7729 7.37402 11.9998C7.37402 13.2267 7.8614 14.4033 8.72895 15.2709C9.59649 16.1384 10.7731 16.6258 12 16.6258C13.2269 16.6258 14.4036 16.1384 15.2711 15.2709C16.1386 14.4033 16.626 13.2267 16.626 11.9998C16.626 10.7729 16.1386 9.59626 15.2711 8.72871C14.4036 7.86117 13.2269 7.37379 12 7.37379ZM17.9718 7.28979C17.9718 7.5798 17.8566 7.85794 17.6515 8.06301C17.4465 8.26808 17.1683 8.38329 16.8783 8.38329C16.5883 8.38329 16.3102 8.26808 16.1051 8.06301C15.9 7.85794 15.7848 7.5798 15.7848 7.28979C15.7848 6.99977 15.9 6.72164 16.1051 6.51657C16.3102 6.3115 16.5883 6.19629 16.8783 6.19629C17.1683 6.19629 17.4465 6.3115 17.6515 6.51657C17.8566 6.72164 17.9718 6.99977 17.9718 7.28979Z" fill="#042F2F"/>
                        </svg>
                    </a>
                    <a href="#" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M18.1155 6.00894C17.0382 5.30651 16.2606 4.18262 16.0181 2.87246C15.9657 2.5894 15.9369 2.29807 15.9369 2H12.4985L12.493 15.78C12.4352 17.3231 11.1651 18.5616 9.60816 18.5616C9.12425 18.5616 8.6686 18.4406 8.26741 18.2295C7.34742 17.7454 6.71783 16.781 6.71783 15.6713C6.71783 14.0775 8.0145 12.7808 9.60816 12.7808C9.90565 12.7808 10.191 12.8299 10.461 12.9145V9.40424C10.1816 9.3662 9.89778 9.34242 9.60816 9.34242C6.11842 9.34242 3.27942 12.1816 3.27942 15.6713C3.27942 17.8124 4.34917 19.7072 5.9812 20.853C7.00918 21.5747 8.2596 22 9.60816 22C13.0979 22 15.9369 19.161 15.9369 15.6713V8.68367C17.2855 9.65161 18.9377 10.222 20.7206 10.222V6.7836C19.7602 6.7836 18.8657 6.49808 18.1155 6.00894Z" fill="#042F2F"/>
                        </svg>
                    </a>
                    <a href="#" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M19.792 5.41483C20.6521 5.64589 21.3325 6.32626 21.5635 7.18633C21.9872 8.75244 22 12.0002 22 12.0002C22 12.0002 22 15.2608 21.5764 16.8141C21.3453 17.6741 20.665 18.3545 19.8049 18.5856C18.2516 19.0092 12 19.0092 12 19.0092C12 19.0092 5.74839 19.0092 4.19512 18.5856C3.33504 18.3545 2.65469 17.6741 2.42362 16.8141C2 15.248 2 12.0002 2 12.0002C2 12.0002 2 8.75244 2.41078 7.19917C2.64185 6.33909 3.32221 5.65873 4.18229 5.42767C5.73556 5.00404 11.9872 4.99121 11.9872 4.99121C11.9872 4.99121 18.2388 4.99121 19.792 5.41483ZM15.1836 12.0002L9.99743 15.004V8.99635L15.1836 12.0002Z" fill="#042F2F"/>
                        </svg>
                    </a>
            </div>
                </div>
            
            <!-- Navigation and Newsletter Section -->
            <div style="justify-content: flex-start; align-items: flex-start; gap: 96px; display: flex; flex-wrap: wrap;">
                <!-- Navigation Links -->
                <div style="flex-direction: column; justify-content: center; align-items: flex-start; gap: 24px; display: flex;">
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#home" style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">Home</a>
                </div>
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#features" style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">Features</a>
            </div>
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#demo" style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">Demo</a>
        </div>
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#testimonials" style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">Testimonials</a>
    </div>
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#packages" style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">Pricing</a>
                    </div>
                </div>
                
                <!-- Newsletter Subscription -->
                <div style="width: 373px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 40px; display: flex;">
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 15px; display: flex;">
                        <div style="align-self: stretch; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">Subscribe</div>
                        <div style="align-self: stretch; color: #042F2F; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Sign up to our newsletter for feature updates an our undying love.</div>
                    </div>
                    <form style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex;" method="POST" action="{{url('newsletter/subscribe')}}">
                        @csrf
                        <input type="email" name="email" placeholder="youremail@domain.com" required style="flex: 1 1 0; padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; border-radius: 12px; outline: 1px #EFEFEF solid; outline-offset: -1px; border: none; color: #989898; font-size: 16px; font-family: Instrument Sans; font-weight: 500; line-height: 24px;">
                        <button type="submit" style="padding: 16px; background: #0064EB; border-radius: 12px; border: none; cursor: pointer; justify-content: center; align-items: center; gap: 10px; display: flex;">
                            <div data-style="Round" style="width: 24px; height: 24px; position: relative; overflow: hidden">
                                <div style="width: 14.59px; height: 14.59px; left: 4.70px; top: 4.70px; position: absolute; background: white"></div>
                            </div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 20px;">
            <div style="text-align: center; color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word">© {{date('Y')}} Tillmate. All Rights Reserved.</div>
            <div style="justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                <a href="{{url('page/privacy-policy')}}" style="text-align: center; color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word; text-decoration: none;">Privacy policy</a>
                <a href="{{url('page/terms-of-service')}}" style="text-align: center; color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word; text-decoration: none;">Terms of service</a>
            </div>
        </div>
    </footer>
    <!-- Footer section Ends-->

    <!--Scroll to top starts-->
    <a href="#" id="scrolltotop"><i class="ti-arrow-up"></i></a>
    <!--Scroll to top ends-->

    <div class="body__overlay"></div>

    <div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <button type="button" class="close position-absolute" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" style="right: 20px; top: 20px; z-index: 10; font-size: 2rem; line-height: 1; padding: 0 0.5rem; opacity: 0.6;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body" style="padding: 40px;">
                    <div class="col-md-10 offset-md-1">
                        <div class="text-center mb-4">
                            @if($tenant_signup_description)
                                <h2 class="heading" style="font-weight: 700; margin-bottom: 12px;">{{$tenant_signup_description->heading}}</h2>
                                <p class="lead mb-4" style="color: #6b7280; font-size: 16px;">{{$tenant_signup_description->sub_heading}}</p>
                            @endif
                        </div>
                        <form action="{{route('tenant.checkout')}}" method="POST"  class="form row customer-signup-form">
                            @csrf
                            <div class="col-12 mb-3">
                                <input type="hidden" name="package_id" value="1">
                                <input type="hidden" name="subscription_type" value="monthly">
                                <input type="hidden" name="price" value="">
                                <input type="hidden" name="phone_number" value="">
                                <input type="hidden" name="name" id="auto-username">
                                <input type="hidden" name="tenant" id="auto-subdomain">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Company Name <span style="color: #ef4444;">*</span></label>
                                <input class="form-control" type="text" name="company_name" id="company_name" placeholder="Enter your company name" required style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb; transition: border-color 0.3s;">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Username <span style="color: #ef4444;">*</span></label>
                                <div class="username-group">
                                    <input class="form-control" type="text" name="username_input" id="username_input" placeholder="Choose a username" required>
                                    <button type="button" id="check-username-btn" class="btn">Check</button>
                                    <button type="button" id="auto-generate-username-btn" class="btn">Auto Generate</button>
                                </div>
                                <small id="username-status" class="d-block mt-2" style="font-size: 13px;"></small>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Email <span style="color: #ef4444;">*</span></label>
                                <div class="input-group">
                                    <input class="form-control mt-0" type="email" name="email" id="email" placeholder="your@email.com" required style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb; transition: border-color 0.3s;">
                                    <!-- <button type="button" id="send-otp-btn" class="btn btn-primary">Verify</button> -->
                                </div>
                                <small id="email-error" class="text-danger d-none"></small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Password <span style="color: #ef4444;">*</span></label>
                                <input class="form-control" type="password" name="password" id="password" placeholder="Create a password" required style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb; transition: border-color 0.3s;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Confirm Password <span style="color: #ef4444;">*</span></label>
                                <input class="form-control" type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb; transition: border-color 0.3s;">
                                <small id="confirm-password-error" class="text-danger d-none">{{trans('file.Passwords do not match!')}}</small>
                            </div>
                            @if($general_setting->dedicated_ip)
                            <div class="col-md-12 mb-3">
                                <input class="form-control" type="text" name="custom_domain"  placeholder="Set custom domain if you have any..." style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb;">
                                <p style="font-size: 13px; color: #6b7280; margin-top: 8px;">You have to put {{$general_setting->dedicated_ip}} as an A record on your domain control panel. It may take 24 hours to propagate. <a id="custom-domain-details" href="" style="color:#ef4444">{{trans('file.Click here for details')}}</a></p>
                            </div>
                            @endif
                            <div class="col-12">
                                <div class="form-check mb-3" style="padding-left: 1.5rem;">
                                    <input class="form-check-input" type="checkbox" id="termsCheck" required style="margin-top: 0.3rem;">
                                    <label class="form-check-label" for="termsCheck" style="font-size: 14px; color: #6b7280;">
                                        I agree to the <a href="https://usetillmate.com/page/terms-conditions" target="_blank" style="color: #667eea;">Terms of Service</a> and <a href="https://usetillmate.com/page/privacy-policy" target="_blank" style="color: #667eea;">Privacy Policy</a>
                                    </label>
                                </div>
                                <p id="waiting-msg" class="text-danger mb-3"></p>
                                <input id="submit-btn" type="submit" class="button lg style2 d-block w-100" value="Get Started" style="border-radius: 10px; padding: 14px; font-weight: 600; font-size: 16px;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- supplier modal -->
    <div id="custom-domain-details-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title">{{trans('file.Setting up Dedicated IP')}}</h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                </div>
                <div class="modal-body">
                    <img src="landlord/images/setup_custom_domain.png">
                </div>
            </div>
        </div>
    </div>
    <!-- end supplier modal -->

    <!-- Account Details modal -->
    <div id="accountDetailsModal" class="modal fade account-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Your Account is Ready!</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="text-center mb-4" style="color: #6b7280; font-size: 15px;">
                        Save these details to access your account
                    </p>
                    <div class="account-detail-item">
                        <strong>Company Name</strong>
                        <span id="acc-company"></span>
                    </div>
                    <div class="account-detail-item">
                        <strong>Username</strong>
                        <span id="acc-username"></span>
                    </div>
                    <div class="account-detail-item">
                        <strong>Email</strong>
                        <span id="acc-email"></span>
                    </div>
                    <div class="account-detail-item">
                        <strong>Password</strong>
                        <span id="acc-password"></span>
                    </div>
                    <div class="account-detail-item">
                        <strong>Login URL</strong>
                        <a id="acc-login-url" href="#" target="_blank"></a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="modern-btn modern-btn-primary" id="account-continue">
                        Continue to Login →
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- end account details modal -->

    <!-- Calendly Meeting Modal -->
    <div id="calendlyModal" class="modal fade" tabindex="-1" aria-labelledby="calendlyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header" style="border-bottom: none; padding: 20px 20px 0 20px;">
                    <button type="button" class="close position-absolute" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" style="right: 20px; top: 20px; z-index: 10; font-size: 2rem; line-height: 1; padding: 0 0.5rem; opacity: 0.6; background: none; border: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 20px;">
                    <!-- Calendly inline widget begin -->
                    <div class="calendly-inline-widget" data-url="https://calendly.com/hello-usetillmate" style="min-width:320px;height:700px;"></div>
                    <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
                    <!-- Calendly inline widget end -->
                </div>
            </div>
        </div>
    </div>
    <!-- end Calendly Meeting Modal -->

    <!--Plugin js -->
    <script src="{{ asset('landlord/js/plugin.js')}}"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.min.js"></script>
    <script src="{{ asset('vendor/jquery/jquery-ui.min.js') }}"></script>
    <!-- Sweetalert2 -->
    <script src="{{ asset('landlord/js/sweetalert2@11.js')}}"></script>
    <!-- Main js -->
    <script src="{{ asset('landlord/js/main.js')}}"></script>
    <!--Payment gateway js -->
    <script src="https://js.stripe.com/v3/"></script>
    <script src="{{ asset('js/payment/razorpay.js') }}"></script>

    <script>
        let targetURL = "{{ url('/payment/razorpay/pay/confirm')}}";
        let cancelURL = "{{ url('payment/razorpay/pay/cancel')}}";
        let redirectURL = "{{ url('/payment_success')}}";
        let redirectURLAfterCancel = "{{ url('/payment_cancel')}}";

        $("div.alert").delay(3000).slideUp(800);
        var public_key = <?php echo json_encode($general_setting->stripe_public_key)?>;
        var active_payment_gateway = <?php echo json_encode($general_setting->active_payment_gateway)?>;
        (function ($) {
            "use strict";

            $('.banner-slide-up').on('click', function () {
                $(this).parent().slideUp();
            });

            $('[data-bs-toggle="tooltip"]').tooltip();

            $(document).ready(function () {
                $('#newsletter-modal').modal('toggle');
            });

            // Username availability check - variables and functions
            let usernameChecked = false;
            let usernameAvailable = false;

            function generateUsername(companyName) {
                var username = companyName.toLowerCase()
                    .replace(/[^a-z0-9]/g, '')
                    .trim();
                
                if (username) {
                    var randomSuffix = Math.floor(Math.random() * 9000) + 1000;
                    username = username + randomSuffix;
                } else {
                    username = 'user' + Math.floor(Math.random() * 90000) + 10000;
                }
                
                return username;
            }

            function updateUsernameFields(username) {
                $('#username_input').val(username);
                $('#auto-username').val(username);
                $('#auto-subdomain').val(username);
                usernameChecked = false;
                usernameAvailable = false;
                $('#username-status').removeClass('available unavailable checking error').text('');
                $('#username_input').removeClass('available unavailable');
                $('#username_input').closest('.username-group').removeClass('available unavailable');
                updateSubmitButtonState();
            }
            
            function setUsernameGroupState(state) {
                var input = $('#username_input');
                var group = input.closest('.username-group');
                input.removeClass('available unavailable');
                group.removeClass('available unavailable');
                if (state === 'available') { input.addClass('available'); group.addClass('available'); }
                if (state === 'unavailable') { input.addClass('unavailable'); group.addClass('unavailable'); }
            }

            function isEmailValid(email) {
                // Simple robust email regex
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }

            function areRequiredFieldsFilled() {
                var company = ($('#company_name').val() || '').trim();
                var username = ($('#username_input').val() || '').trim();
                var email = ($('#email').val() || '').trim();
                var password = $('#password').val() || '';
                var confirm = $('#confirm_password').val() || '';
                var termsOk = $('#termsCheck').is(':checked');
                var usernameFormatOk = /^[a-zA-Z0-9]+$/.test(username);
                var emailOk = isEmailValid(email);
                var passOk = password.length > 0 && confirm.length > 0 && password === confirm;
                return company && username && usernameFormatOk && emailOk && passOk && termsOk;
            }

            function updateSubmitButtonState() {
                var submitBtn = $('#submit-btn');
                var allFieldsOk = areRequiredFieldsFilled();
                var canSubmit = allFieldsOk && usernameChecked && usernameAvailable;
                submitBtn.prop('disabled', !canSubmit);
            }

            // Initialize submit button as disabled on page load
            $(document).ready(function() {
                updateSubmitButtonState();
            });

            function checkUsernameAvailability(username) {
                if (!username || !username.trim()) {
                    $('#username-status').removeClass('available unavailable checking').addClass('error').text('Please enter a username');
                    setUsernameGroupState('');
                    usernameChecked = false;
                    usernameAvailable = false;
                    updateSubmitButtonState();
                    return;
                }

                // Validate format
                if (!/^[a-zA-Z0-9]+$/.test(username)) {
                    $('#username-status').removeClass('available unavailable checking').addClass('error').text('Username must contain only letters and numbers');
                    setUsernameGroupState('unavailable');
                    usernameChecked = true;
                    usernameAvailable = false;
                    updateSubmitButtonState();
                    return;
                }

                $('#username-status').removeClass('available unavailable error').addClass('checking').text('Checking availability...');
                setUsernameGroupState('');
                $('#check-username-btn').prop('disabled', true);

                $.ajax({
                    url: '{{ route("check.username.availability") }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: {
                        username: username
                    },
                    success: function(response) {
                        usernameChecked = true;
                        usernameAvailable = response.available;
                        
                        if (response.available) {
                            $('#username-status').removeClass('unavailable checking error').addClass('available').text(response.message);
                            setUsernameGroupState('available');
                            // Update hidden fields
                            $('#auto-username').val(username);
                            $('#auto-subdomain').val(username);
                        } else {
                            $('#username-status').removeClass('available checking error').addClass('unavailable').text(response.message);
                            setUsernameGroupState('unavailable');
                        }
                        updateSubmitButtonState();
                    },
                    error: function(xhr) {
                        $('#username-status').removeClass('available unavailable checking').addClass('error').text('Error checking availability. Please try again.');
                        setUsernameGroupState('');
                        usernameChecked = false;
                        usernameAvailable = false;
                        updateSubmitButtonState();
                    },
                    complete: function() {
                        $('#check-username-btn').prop('disabled', false);
                    }
                });
            }

            $(".signup-btn").on("click", function () {
                var packageId = $(this).data('package_id');
                var isFreeTrial = $(this).data('free');
                
                if(!packageId && selectedPackageId) {
                    packageId = selectedPackageId;
                    // Get free trial data from selected card
                    var $selectedCard = $('.pricing-card-wrapper[data-package-id="' + selectedPackageId + '"]');
                    if($selectedCard.length > 0) {
                        isFreeTrial = $selectedCard.data('free') || 1;
                    }
                }
                
                $('input[name=package_id]').val(packageId);
                
                var subscriptionType = $('input[name=subscription_type]').val() || 'monthly';
                var $priceElement = null;
                
                // Try to find price element in new pricing card structure
                if(selectedPackageId) {
                    $priceElement = $('.pricing-card-wrapper[data-package-id="' + selectedPackageId + '"]').find('.package-price');
                }
                
                // Fallback to old structure
                if(!$priceElement || $priceElement.length === 0) {
                    $priceElement = $(this).closest('.pricing, .pricing-m').find('.package-price');
                }
                
                if($priceElement && $priceElement.length > 0) {
                    if(subscriptionType == 'monthly') {
                        $('input[name=price]').val($priceElement.data('monthly'));
                } else {
                        $('input[name=price]').val($priceElement.data('yearly'));
                    }
                }
                
                // Reset username fields when modal opens
                $('#username_input').val('');
                $('#username-status').removeClass('available unavailable checking error').text('');
                setUsernameGroupState('');
                usernameChecked = false;
                usernameAvailable = false;
                updateSubmitButtonState();
                
                // Auto-generate username if company name is already filled
                setTimeout(function() {
                    var companyName = $('#company_name').val().trim();
                    if (companyName && !$('#username_input').val()) {
                        var newUsername = generateUsername(companyName);
                        updateUsernameFields(newUsername);
                        checkUsernameAvailability(newUsername);
                    }
                }, 100);
            });

            // Pricing card selection
            var selectedPackageId = null;
            $('.pricing-card-wrapper').on('click', function() {
                selectedPackageId = $(this).data('package-id');
                $('.pricing-card-wrapper').removeClass('selected-package');
                $(this).addClass('selected-package');
                
                // Update the "Start Your Free Trial" button with selected package
                var $signupBtn = $('.signup-btn').not('.pricing-m .signup-btn');
                if($signupBtn.length > 0) {
                    var $selectedCard = $(this);
                    var packageId = $selectedCard.data('package-id');
                    var isFreeTrial = $selectedCard.data('free') || 1;
                    
                    $signupBtn.attr('data-package_id', packageId);
                    $signupBtn.attr('data-free', isFreeTrial);
                    // Update href to include selected package ID
                    var currentHref = $signupBtn.attr('href');
                    if(currentHref && currentHref.includes('onboarding')) {
                        var newHref;
                        // Handle route parameter format: /onboarding/123
                        if(currentHref.match(/\/onboarding\/\d+/)) {
                            newHref = currentHref.replace(/\/onboarding\/\d+/, '/onboarding/' + packageId);
                        }
                        // Handle query parameter format: /onboarding?package_id=123
                        else if(currentHref.includes('package_id=')) {
                            newHref = currentHref.replace(/package_id=\d+/, 'package_id=' + packageId);
                        }
                        // Add package_id if it doesn't exist
                        else {
                            newHref = currentHref + (currentHref.includes('?') ? '&' : '?') + 'package_id=' + packageId;
                        }
                        $signupBtn.attr('href', newHref);
                    }
                }
            });
            
            // Set first package as selected by default
            if($('.pricing-card-wrapper').length > 0) {
                $('.pricing-card-wrapper').first().trigger('click');
            }

            $("#yearly-tab").on('click', function(){
                $('input[name=subscription_type]').val('yearly');
                $(this).addClass('active').attr('aria-selected', 'true');
                $('#monthly-tab').removeClass('active').attr('aria-selected', 'false');

                $(".package-price").each(function(){
                    var plan = $(this).data('yearly')+'/year';
                    $(this).html(plan);
                })
            })
            $("#monthly-tab").on('click', function(){
                $('input[name=subscription_type]').val('monthly');
                $(this).addClass('active').attr('aria-selected', 'true');
                $('#yearly-tab').removeClass('active').attr('aria-selected', 'false');

                $(".package-price").each(function(){
                    var plan = $(this).data('monthly')+'/month';
                    $(this).html(plan);
                })
            })

            // Username input validation (alphanumeric only)
            $('#username_input').on('input', function() {
                var username = $(this).val();
                var letters = /^[a-zA-Z0-9]*$/;
                if(!letters.test(username)) {
                    // Remove invalid characters
                    username = username.replace(/[^a-zA-Z0-9]/g, '');
                    $(this).val(username);
                }
            });

            $('#password, #confirm_password').on('input', function() {
                $('#confirm-password-error').addClass('d-none');
            });

            // Re-evaluate submit state when any required field changes
            $('#company_name, #username_input, #email, #password, #confirm_password').on('input', function() {
                updateSubmitButtonState();
            });
            $('#termsCheck').on('change', function() {
                updateSubmitButtonState();
            });

            // Auto-generate username button
            $('#auto-generate-username-btn').on('click', function() {
                var companyName = $('#company_name').val().trim();
                if (!companyName) {
                    $('#username-status').removeClass('available unavailable checking').addClass('error').text('Please enter a company name first');
                    return;
                }
                
                var newUsername = generateUsername(companyName);
                updateUsernameFields(newUsername);
                
                // Auto-check the generated username
                checkUsernameAvailability(newUsername);
            });

            // Auto-generate when company name changes (optional)
            $('#company_name').on('blur', function() {
                if (!$('#username_input').val() && $(this).val().trim()) {
                    var newUsername = generateUsername($(this).val().trim());
                    updateUsernameFields(newUsername);
                    checkUsernameAvailability(newUsername);
                }
            });

            // Check button click
            $('#check-username-btn').on('click', function() {
                var username = $('#username_input').val().trim();
                checkUsernameAvailability(username);
            });

            // Check on Enter key in username input
            $('#username_input').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    checkUsernameAvailability($(this).val().trim());
                }
            });

            // Clear status when user types
            $('#username_input').on('input', function() {
                if (usernameChecked) {
                    usernameChecked = false;
                    usernameAvailable = false;
                    $('#username-status').removeClass('available unavailable checking error').text('');
                    setUsernameGroupState('');
                    updateSubmitButtonState();
                }
            });

            // Helper functions for loading overlay
            function showLoading(message, subtext = '') {
                if ($('#loading-overlay').length === 0) {
                    $('body').append(
                        '<div id="loading-overlay" class="loading-overlay">' +
                        '<div class="spinner"></div>' +
                        '<div class="loading-text"></div>' +
                        '<div class="loading-subtext"></div>' +
                        '</div>'
                    );
                }
                $('#loading-overlay .loading-text').text(message);
                $('#loading-overlay .loading-subtext').text(subtext);
                $('#loading-overlay').show();
            }
            
            function hideLoading() {
                $('#loading-overlay').fadeOut(300);
            }
            
            function updateLoading(message, subtext = '') {
                $('#loading-overlay .loading-text').text(message);
                $('#loading-overlay .loading-subtext').text(subtext);
            }

            $(document).on('submit', '.customer-signup-form', async function(e) {
                e.preventDefault();
                var password = $('#password').val();
                var confirmPassword = $('#confirm_password').val();
                if (password !== confirmPassword) {
                    $('#confirm-password-error').removeClass('d-none');
                    return;
                }
                
                // Get username from input field
                var username = $('#username_input').val().trim();
                
                // Validate username is provided
                if (!username) {
                    $('#username-status').removeClass('available unavailable checking').addClass('error').text('Please enter a username');
                    $('#username_input').focus();
                    return;
                }
                
                // Validate username format
                if (!/^[a-zA-Z0-9]+$/.test(username)) {
                    $('#username-status').removeClass('available unavailable checking').addClass('error').text('Username must contain only letters and numbers');
                    $('#username_input').focus();
                    return;
                }
                
                // Check if username has been verified as available
                if (!usernameChecked) {
                    $('#username-status').removeClass('available unavailable checking').addClass('error').text('Please check username availability first');
                    $('#username_input').focus();
                    return;
                }
                
                if (!usernameAvailable) {
                    $('#username-status').removeClass('available checking').addClass('unavailable').text('Please choose an available username');
                    $('#username_input').focus();
                    return;
                }
                
                // Set the hidden fields with the username from input
                $('#auto-username').val(username);
                $('#auto-subdomain').val(username);
                
                $('#submit-btn').prop('disabled', true);
                showLoading('Initializing subscription...', 'Please wait while we set things up');

                // Stripe Subscriptions Integration
                const stripePublicKey = '{{ env("STRIPE_PUBLIC_KEY") }}';
                if (!stripePublicKey || stripePublicKey === '') {
                    hideLoading();
                    alert('Stripe is not configured. Please contact support.');
                    $('#submit-btn').prop('disabled', false);
                    return;
                }
                
                const stripe = Stripe(stripePublicKey);
                let formData = $(this).serializeArray();
                let data = {};
                formData.forEach(function(item) { data[item.name] = item.value; });
                
                // Step 1: Create subscription on backend
                updateLoading('Creating your subscription...', 'Connecting to payment gateway');
                let subscriptionData;
                try {
                    let resp = await fetch('{{ route("stripe.create.subscription") }}', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            package_id: data.package_id,
                            subscription_type: data.subscription_type,
                            email: data.email
                        })
                    });
                    
                    if (!resp.ok) {
                        let errorData = await resp.json();
                        throw new Error(errorData.error || 'Failed to create subscription');
                    }
                    
                    subscriptionData = await resp.json();
                } catch (err) {
                    hideLoading();
                    alert('Failed to create subscription: ' + err.message);
                    $('#submit-btn').prop('disabled', false);
                    return;
                }
                
                // Always collect card details (even for trial subscriptions)
                // This ensures card is on file for when trial ends
                // Fetch package to get trial_days and compute trial end date
                hideLoading();
                let trialDays = 0;
                try {
                    var pkgUrl = '{{ route("package.fetchData", ["id" => 0]) }}'.replace('/0', '/' + data.package_id);
                    let pkgResp = await fetch(pkgUrl);
                    if (pkgResp.ok) {
                        let pkg = await pkgResp.json();
                        trialDays = parseInt(pkg.trial_days || 0, 10);
                    }
                } catch (e) {}

                const isTrialFlow = (subscriptionData.intent_type === 'setup') && trialDays > 0;
                let headline = isTrialFlow ? ('Start your ' + trialDays + '-day free trial') : 'Enter Payment Details';
                let subtext;
                if (isTrialFlow) {
                    let d = new Date();
                    d.setDate(d.getDate() + trialDays);
                    let trialEndFormatted = d.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
                    subtext = 'Enter your card to activate the trial. You won\u2019t be charged until the trial ends\u2014cancel anytime before ' + trialEndFormatted + ' to avoid payment.';
                } else {
                    subtext = 'Your card will be charged immediately.';
                }
                let buttonLabel = isTrialFlow ? 'Start Free Trial' : 'Subscribe';

                let stripeModal = $(
                    '<div id="stripe-modal" class="modern-modal">' +
                    '<div class="modern-modal-content">' +
                    '<h4>' + headline + '</h4>' +
                    '<p>' + subtext + '</p>' +
                    '<form id="stripe-card-form">' +
                    '<div id="card-element"></div>' +
                    '<button type="submit" class="modern-btn modern-btn-primary mt-3">' + buttonLabel + '</button>' +
                    '</form>' +
                    '<div id="stripe-card-errors" class="error-message"></div>' +
                    '</div></div>'
                );
                $('body').append(stripeModal);
                
                const elements = stripe.elements();
                const card = elements.create('card');
                card.mount('#card-element');
                
                $('#stripe-card-form').on('submit', async function(ev) {
                    ev.preventDefault();
                    $('#stripe-card-errors').removeClass('show').text('');
                    
                    // Disable the button to prevent double submission
                    $('#stripe-card-form button').prop('disabled', true);
                    
                    // Show loading based on flow type
                    if (subscriptionData.intent_type === 'setup') {
                        showLoading('Verifying payment method...', 'Your card will not be charged during the trial');
                    } else {
                        showLoading('Processing payment...', 'Please do not close this window');
                    }
                    
                    let result;
                    let paymentMethodId = null;
                    
                    // Check if this is a payment (no trial) or setup (with trial)
                    if (subscriptionData.intent_type === 'setup') {
                        // Trial subscription - just saving card
                        result = await stripe.confirmCardSetup(subscriptionData.client_secret, {
                            payment_method: {
                                card: card,
                                billing_details: {
                                    email: data.email,
                                }
                            }
                        });
                        
                        if (result.setupIntent && result.setupIntent.payment_method) {
                            paymentMethodId = result.setupIntent.payment_method;
                        }
                    } else {
                        // No trial - processing payment
                        result = await stripe.confirmCardPayment(subscriptionData.client_secret, {
                            payment_method: {
                                card: card,
                                billing_details: {
                                    email: data.email,
                                }
                            }
                        });
                        
                        if (result.paymentIntent && result.paymentIntent.payment_method) {
                            paymentMethodId = result.paymentIntent.payment_method;
                        }
                    }
                    
                    if (result.error) {
                        hideLoading();
                        $('#stripe-card-errors').text(result.error.message).addClass('show');
                        $('#stripe-card-form button').prop('disabled', false);
                        return;
                    }
                    
                    // Step 3: Set default payment method immediately (especially for trials)
                    if (paymentMethodId && subscriptionData.intent_type === 'setup') {
                        try {
                            await fetch('{{ route("stripe.set.default.payment") }}', {
                                method: 'POST',
                                headers: { 
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    subscription_id: subscriptionData.subscription_id,
                                    payment_method_id: paymentMethodId
                                })
                            });
                            console.log('Default payment method set successfully');
                        } catch (err) {
                            console.error('Failed to set default payment method:', err);
                            // Continue anyway - webhook will handle it
                        }
                    }
                    
                    // Step 4: Card saved/payment successful, create tenant
                    $('#stripe-modal').remove();
                    
                    if (subscriptionData.intent_type === 'setup') {
                        updateLoading('Starting your trial...', 'Creating your account');
                    } else {
                        updateLoading('Payment successful!', 'Setting up your account');
                    }
                    
                    let formDataWithStripe = $('.customer-signup-form').serializeArray();
                    formDataWithStripe.push(
                        { name: 'stripe_customer_id', value: subscriptionData.customer_id },
                        { name: 'stripe_subscription_id', value: subscriptionData.subscription_id },
                        { name: 'stripe_status', value: subscriptionData.status }
                    );
                    
                    $.ajax({
                        url: $('.customer-signup-form').attr('action'),
                        method: 'POST',
                        data: $.param(formDataWithStripe),
                        success: function(resp) {
                            hideLoading();
                            
                            // Prepare and show account details modal
                            var tenant = $('#username_input').val().trim() || $('#auto-subdomain').val();
                            var company = $('#company_name').val();
                            var username = $('#username_input').val().trim() || $('#auto-username').val();
                            var email = $('#email').val();
                            var password = $('#password').val();
                            var loginUrl = resp.redirect_url || ('https://' + tenant + '.{{ env('CENTRAL_DOMAIN') }}');

                            $('#acc-company').text(company);
                            $('#acc-username').text(username);
                            $('#acc-email').text(email);
                            $('#acc-password').text(password);
                            $('#acc-login-url').attr('href', loginUrl).text(loginUrl);

                            $('#accountDetailsModal').modal('show');
                            $('#account-continue').off('click').on('click', function() {
                                window.location.href = loginUrl;
                            });
                        },
                        error: function(xhr) {
                            hideLoading();
                            alert('Account creation failed. Please contact support.');
                            $('#submit-btn').prop('disabled', false);
                        }
                    });
                });
            });

            $('a#custom-domain-details').click(function(e) {
                e.preventDefault();
                $('#custom-domain-details-modal').modal('show');
            });

            //Search field
            $('#search_field').hide();

            $(document).ready(function () {
                $('#searchText').keyup(function () {
                    var txt = $(this).val();
                    if (txt != '') {
                        $('#search_field').show();
                        $('#result').html('<li>loading...</li>');
                        $.ajax({
                            url: "data_ajax_search",
                            type: "GET",
                            data: {
                                search_txt: txt
                            },
                            success: function (data) {
                                $('#search_field').show();
                                $('#result').empty().html(data);
                            }
                        })
                    } else if (txt.length === 0) {
                        $('#search_field').hide();
                    } else {
                        $('#search_field').hide();
                        $('#result').empty();
                    }
                })
            });

            $('#stripeContent').hide();

            $(window).on('load', function () {

                $('.lazy').Lazy();
            });

            // Features Deep-dives Accordion functionality
            $('.feature-accordion-item').on('click', function() {
                var $item = $(this);
                var feature = $item.data('feature');
                var isActive = $item.hasClass('active');
                
                // If clicking on active item, collapse it
                if (isActive) {
                    $item.removeClass('active');
                    $item.find('.feature-content').slideUp(300);
                    // Show plus, hide cross
                    $item.find('.icon-plus').css('opacity', '1');
                    $item.find('.icon-cross').css('opacity', '0');
                    return;
                }
                
                // Remove active class from all items
                $('.feature-accordion-item').removeClass('active');
                
                // Hide all content sections
                $('.feature-accordion-item .feature-content').slideUp(300);
                
                // Reset all icons to plus (show plus, hide cross)
                $('.feature-accordion-item .icon-plus').css('opacity', '1');
                $('.feature-accordion-item .icon-cross').css('opacity', '0');
                
                // Add active class to clicked item
                $item.addClass('active');
                
                // Show content if it exists
                var $content = $item.find('.feature-content');
                if ($content.length > 0) {
                    $content.slideDown(300);
                }
                
                // Change icon to cross (hide plus, show cross)
                $item.find('.icon-plus').css('opacity', '0');
                $item.find('.icon-cross').css('opacity', '1');
                
                // Change the image based on feature
                var imageMap = {
                    'pos': 'features_deepdive_pos.jpg',
                    'payments': 'features_deepdive_payments.jpg',
                    'digital-products': 'features_deepdive_digital_products_marketplace.jpg',
                    'inventory': 'features_deepdive_inventory_intelligence.jpg',
                    'tilly': 'features_deepdive_tilly.jpg',
                    'staff': 'features_deepdive_staff.jpg',
                    'reporting': 'features_deepdive_reporting.jpg',
                    'quickbooks': 'features_deepdive_quickbooks.png',
                    'wholesale': 'features_deepdive_wholesale.jpg'
                };
                
                var newImage = imageMap[feature];
                if (newImage) {
                    var $img = $('#feature-image');
                    var baseUrl = '{{url("/")}}/landlord/images/';
                    
                    // Fade out image, change src, fade in
                    $img.css('opacity', '0');
                    setTimeout(function() {
                        $img.attr('src', baseUrl + newImage);
                        $img.css('opacity', '1');
                    }, 300);
                }
                
                // Switch text overlays
                $('.feature-overlay').css('opacity', '0');
                $('.feature-overlay[data-feature="' + feature + '"]').css('opacity', '1');
            });

        })(jQuery);
    </script>
    <script>
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
        }
    </script>
    @if(isset($general_setting->ga_script))
    {!!$general_setting->ga_script!!}
    @endif

    @if(isset($general_setting->chat_script))
    {!!$general_setting->chat_script!!}
    @endif

    @if(env('USER_VERIFIED')==1)
    <script>
        $('#light-theme').on('click',function(){
            var css = $('#switch-style').attr('href');
            css = css.replace('dark','light');
            $('#switch-style').attr("href", css);
        })

        $('#dark-theme').on('click',function(){
            var css = $('#switch-style').attr('href');
            css = css.replace('light','dark');
            $('#switch-style').attr("href", css);
        })
    </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('p').forEach(function(p) {
                if (p.textContent.includes('Stock Count and Adjustment')) {
                    p.textContent = p.textContent.replace(' and Adjustment', '');
                }
            });
            
            // No sync needed - cards and table scroll together as one unit in pricing-container

            // Book a Meeting button click handler
            const bookMeetingBtn = document.getElementById('bookMeetingBtn');
            if (bookMeetingBtn) {
                bookMeetingBtn.addEventListener('click', function() {
                    $('#calendlyModal').modal('show');
                });
            }
        });

        // Sticky Navbar Scroll Behavior
        (function() {
            const header = document.getElementById('header-middle');
            if (!header) return;
            
            window.addEventListener('scroll', function() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                // Add shadow when scrolled, remove when at top
                if (scrollTop > 50) {
                    header.classList.add('sticky');
                    document.body.classList.add('navbar-sticky');
                } else {
                    header.classList.remove('sticky');
                    document.body.classList.remove('navbar-sticky');
                }
            });
        })();

        // FAQ Expand/Collapse Functionality
        (function() {
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(function(item) {
                const header = item.querySelector('.faq-header');
                const answer = item.querySelector('.faq-answer');
                const icon = item.querySelector('.faq-icon');
                
                if (!header || !answer || !icon) return;
                
                header.addEventListener('click', function() {
                    const isExpanded = answer.style.display === 'block';
                    
                    if (isExpanded) {
                        // Collapse
                        answer.style.display = 'none';
                        icon.innerHTML = '<path opacity="0.5" d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z" fill="#0064EB"/>';
                    } else {
                        // Expand
                        answer.style.display = 'block';
                        icon.innerHTML = '<path opacity="0.5" d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z" fill="#0064EB"/>';
                    }
                });
            });
        })();
    </script>
</body>
</html>
