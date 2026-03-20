<!DOCTYPE html>
<html dir="ltr" lang="{{ Config::get('app.locale', 'en') == 'es' ? 'es' : 'en-US' }}">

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
    <link rel="preload" href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet">
    </noscript>

    <!-- Plugins CSS -->
    <link rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'"
        href="{{url('/')}}/landlord/css/plugins.css">
    <noscript>
        <link rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'"
            href="{{url('/')}}/landlord/css/plugins.css">
    </noscript>

    <!-- common style CSS -->
    <link id="switch-style" href="{{url('/')}}/landlord/css/common-style-light.css" rel="stylesheet">

    <!-- google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;700&family=Poppins:wght@400;500;700&family=Instrument+Sans:wght@400;500&family=Plus+Jakarta+Sans:wght@500&family=DM+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">

    @if(isset($general_setting->fb_pixel_script))
        {!!$general_setting->fb_pixel_script!!}
    @endif

    <style>
        /* CSS Variables for Pricing Column Alignment */
        :root {
            --pricing-label-width: 240px;
            --pricing-card-width: 270px;
            --pricing-gap: 40px;
            --pricing-padding: 24px;
        }

        /* Smooth scrolling for anchor links */
        html {
            scroll-behavior: smooth;
        }

        /* ===== PRICING ALIGNMENT FIX ===== */
        /* Ensure cards and table share the same scroll container and column widths */
        .pricing-unified-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .pricing-unified-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .pricing-unified-scroll::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .pricing-unified-scroll::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.15);
            border-radius: 10px;
        }

        .pricing-unified-content {
            display: flex;
            flex-direction: column;
            gap: 24px;
            min-width: max-content;
        }

        /* Grid-based alignment for cards and table rows */
        .pricing-grid-row {
            display: grid;
            grid-template-columns: var(--pricing-label-width) repeat(3, var(--pricing-card-width));
            gap: var(--pricing-gap);
            padding-left: var(--pricing-padding);
            padding-right: var(--pricing-padding);
            align-items: start;
        }

        .pricing-grid-row.align-center {
            align-items: center;
        }

        /* Responsive adjustments for pricing grid */
        @media (min-width: 1281px) {
            :root {
                --pricing-label-width: 240px;
                --pricing-card-width: 270px;
                --pricing-gap: 40px;
            }
        }

        @media (min-width: 1024px) and (max-width: 1280px) {
            :root {
                --pricing-label-width: 200px;
                --pricing-card-width: 220px;
                --pricing-gap: 20px;
            }
        }

        @media (min-width: 900px) and (max-width: 1023px) {
            :root {
                --pricing-label-width: 180px;
                --pricing-card-width: 200px;
                --pricing-gap: 16px;
            }
        }

        /* Override inline styles for table rows to use grid alignment */
        .pricing-features-table>div>div[style*="gap: 40px"][style*="display: flex"] {
            display: grid !important;
            grid-template-columns: var(--pricing-label-width) repeat(3, var(--pricing-card-width)) !important;
            gap: var(--pricing-gap) !important;
            padding-left: var(--pricing-padding) !important;
            padding-right: var(--pricing-padding) !important;
        }

        /* Remove fixed widths from table cells - grid handles sizing */
        .pricing-features-table>div>div[style*="gap: 40px"]>div[style*="width: 240px"] {
            width: auto !important;
            min-width: 0 !important;
            max-width: none !important;
        }

        .pricing-features-table>div>div[style*="gap: 40px"]>div[style*="width: 270px"] {
            width: auto !important;
            min-width: 0 !important;
            max-width: none !important;
        }

        /* Ensure dividers span full width */
        .pricing-features-table>div>div[style*="outline: 1px #DCDCDC"] {
            margin-left: var(--pricing-padding) !important;
            margin-right: var(--pricing-padding) !important;
        }

        /* Make pricing cards also use grid for alignment with table */
        .pricing-cards-row.pricing-grid-row {
            display: grid !important;
            grid-template-columns: var(--pricing-label-width) repeat(3, var(--pricing-card-width)) !important;
            gap: var(--pricing-gap) !important;
            padding-left: var(--pricing-padding) !important;
            padding-right: var(--pricing-padding) !important;
            align-items: start !important;
        }

        /* Ensure pricing plan containers fill their grid cell */
        .pricing-cards-row .pricing-plan-container {
            /* width: 100% !important; */
        }

        /* Ensure pricing card wrapper fills grid cell and has equal height */
        .pricing-cards-row .pricing-card-wrapper {
            width: 100% !important;
            height: 197px !important;
            min-height: 197px !important;
            max-height: 197px !important;
        }

        /* Ensure all pricing cards have equal height using flexbox alignment */
        .pricing-cards-row {
            align-items: stretch !important;
        }

        /* Ensure card inner content matches width and fills height */
        .pricing-cards-row .pricing-card-wrapper>div[style*="width: 270px"] {
            width: 100% !important;
            height: 100% !important;
            min-height: 100% !important;
        }

        /* Ensure inner content divs respect the card height */
        .pricing-card-wrapper>div[style*="position: absolute"] {
            height: 100% !important;
            min-height: 100% !important;
        }

        /* Ensure label column doesn't shrink */
        .pricing-cards-row .pricing-label-col {
            width: 100% !important;
        }

        /* ===== HERO SECTION RESPONSIVE (768px - 1300px) ===== */
        @media (min-width: 768px) and (max-width: 1300px) {
            .hero {
                min-height: auto !important;
                padding: 60px 40px !important;
            }

            /* Hero main container - responsive width */
            .hero>div[style*="width: 100%"][style*="max-width: 1392px"],
            .hero>div[style*="margin: 0 auto"] {
                width: 100% !important;
                max-width: min(1100px, 90vw) !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            /* Hero text container */
            .hero-text {
                height: auto !important;
                margin-top: 40px !important;
                gap: 32px !important;
            }

            /* Hero text inner container */
            .hero-text>div[style*="width: 100%"][style*="max-width: 1200px"],
            .hero-text>div[style*="flex-direction: column"][style*="align-items: center"] {
                width: 100% !important;
                max-width: min(900px, 85vw) !important;
                gap: 24px !important;
            }

            /* Hero badge - scale proportionally */
            .hero-text div[style*="padding-left: 16px"][style*="padding-right: 16px"][style*="padding-top: 8px"] {
                padding-left: 14px !important;
                padding-right: 14px !important;
                padding-top: 7px !important;
                padding-bottom: 7px !important;
                font-size: 14px !important;
                line-height: 22px !important;
            }

            /* Hero heading - scale down proportionally */
            .hero-text div[style*="font-size: 70px"][style*="line-height: 68px"] {
                font-size: clamp(42px, 5.5vw, 60px) !important;
                line-height: clamp(48px, 6vw, 64px) !important;
                letter-spacing: -1px !important;
                padding: 0 10px !important;
            }

            /* Hero description - scale and center */
            .hero-text div[style*="max-width: 912px"][style*="font-size: 20px"],
            .hero-text div[style*="color: #656565"][style*="text-align: center"] {
                width: 100% !important;
                max-width: min(700px, 80vw) !important;
                font-size: 18px !important;
                line-height: 26px !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            /* Hero CTA buttons container */
            .hero-text .d-none.d-md-flex {
                gap: 16px !important;
                flex-wrap: wrap !important;
            }

            /* Hero CTA buttons */
            .hero-text .button,
            .hero-text a[style*="padding: 16px 32px"] {
                padding: 14px 28px !important;
                font-size: 15px !important;
                line-height: 22px !important;
            }

            /* Hero image container */
            .hero-text>div[style*="margin-top: 110px"] {
                margin-top: 60px !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            /* Hero image wrapper */
            .hero-text>div[style*="margin-top: 110px"]>div[style*="max-width: 1128px"],
            .hero-text>div[style*="margin-top: 110px"]>div {
                width: 100% !important;
                max-width: min(950px, 85vw) !important;
                margin: 0 auto !important;
                height: auto !important;
                border-radius: 10px !important;
                border-width: 8px !important;
            }

            /* Hero image padding */
            .hero-text>div[style*="margin-top: 110px"]>div>div[style*="padding: 8px"] {
                padding: 6px !important;
            }

            /* Hero image browser bar */
            .hero-text>div[style*="margin-top: 110px"]>div>div>div[style*="max-width: 1128.09px"],
            .hero-text>div[style*="margin-top: 110px"]>div>div>div[style*="height: 45.552px"] {
                width: 100% !important;
                max-width: none !important;
                height: 40px !important;
                padding-left: 14px !important;
                padding-right: 14px !important;
            }

            /* Screenshot image - match browser bar width */
            .hero-text>div[style*="margin-top: 110px"]>div>div>div[style*="aspect-ratio"] {
                width: 100% !important;
                max-width: none !important;
            }

            /* Browser bar icons - scale */
            .hero-text svg[width="46"][height="11"] {
                width: 40px !important;
                height: 9px !important;
            }

            .hero-text svg[width="22"][height="22"] {
                width: 19px !important;
                height: 19px !important;
            }

            /* Browser URL bar */
            .hero-text div[style*="width: 437.66px"] {
                width: auto !important;
                max-width: 350px !important;
                flex: 1 !important;
                min-width: 0 !important;
            }

            .hero-text div[style*="width: 437.66px"] span {
                font-size: 11px !important;
            }

            /* Hero section blur effects - scale appropriately */
            .hero>div[style*="position: absolute"][style*="blur"] {
                transform: scale(0.85) rotate(-15.952deg) !important;
            }
        }

        /* Additional responsive for narrower tablets (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991px) {
            .hero {
                padding: 50px 30px !important;
            }

            .hero-text div[style*="font-size: 70px"] {
                font-size: clamp(38px, 5vw, 50px) !important;
                line-height: clamp(44px, 5.5vw, 56px) !important;
            }

            .hero-text div[style*="color: #656565"] {
                font-size: 17px !important;
                line-height: 25px !important;
            }
        }

        @media (max-width: 767px) {
            .logo img {
                width: 300px !important;
                height: auto !important;
            }

            /* ===== HERO SECTION MOBILE OPTIMIZATION ===== */
            .hero {
                min-height: auto !important;
                padding-top: 100px !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
                padding-bottom: 40px !important;
                border-radius: 16px !important;
            }

            /* Hero container - make responsive */
            .hero>div[style*="width: 1392px"] {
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
            .hero-text>div[style*="width: 1200px"] {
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
            .hero-text>div[style*="margin-top: 110px"] {
                margin-top: 40px !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            /* Hero image wrapper */
            .hero-text>div[style*="margin-top: 110px"]>div[style*="max-width: 1128px"] {
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
                border-radius: 8px !important;
                border-width: 4px !important;
            }

            /* Hero video wrapper */
            #hero-video-wrapper {
                padding: 4px !important;
                height: auto !important;
            }

            /* Hero thumbnail container */
            #hero-thumbnail-container {
                width: 100% !important;
                height: auto !important;
            }

            /* Hero thumbnail image */
            #hero-thumbnail-container img {
                width: 100% !important;
                height: auto !important;
                display: block !important;
            }

            /* Hero play button - scale down on mobile and ensure centering */
            #hero-play-button {
                width: 60px !important;
                height: 60px !important;
                position: absolute !important;
                top: 50% !important;
                left: 50% !important;
                transform: translate(-50%, -50%) !important;
            }

            #hero-play-button svg {
                width: 18px !important;
                height: 21px !important;
            }

            /* Hero iframe container for video */
            #hero-iframe-container {
                width: 100% !important;
                aspect-ratio: 16/9 !important;
            }

            #hero-iframe-container iframe {
                width: 100% !important;
                height: 100% !important;
            }

            /* Hero image inner column container - make width 100% on mobile */
            .hero-text>div[style*="margin-top: 110px"]>div>div>div[style*="flex-direction: column"] {
                width: 100% !important;
            }

            /* Hero image browser bar */
            .hero-text>div[style*="margin-top: 110px"]>div>div>div[style*="width: 1128.09px"] {
                width: 100% !important;
                max-width: none !important;
                height: 35px !important;
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            /* Screenshot image - match browser bar width */
            .hero-text>div[style*="margin-top: 110px"]>div>div>div[style*="aspect-ratio"] {
                width: 100% !important;
                max-width: none !important;
                height: auto !important;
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

            /* Browser URL bar - make dynamic in mobile */
            .hero-text div[style*="width: 437.66px"] {
                width: auto !important;
                max-width: 100% !important;
                flex: 1 !important;
                min-width: 0 !important;
                height: 20px !important;
            }

            .hero-text div[style*="width: 437.66px"] span {
                font-size: 9px !important;
            }

            /* Make search bar container flexible */
            .hero-text div[style*="position: absolute"][style*="left: 50%"] {
                position: relative !important;
                left: auto !important;
                transform: none !important;
                flex: 1 !important;
                min-width: 0 !important;
                max-width: 100% !important;
                margin-left: 8px !important;
                margin-right: 8px !important;
            }

            /* Hide sidebar button in mobile view */
            .hero-text div[style*="display: flex"][style*="align-items: center"][style*="gap: 14px"]>svg[width="22"][height="22"]:first-of-type {
                display: none !important;
            }

            /* Hide back and forward buttons container in mobile view */
            .hero-text div[style*="display: flex"][style*="align-items: center"][style*="gap: 8.76px"] {
                display: none !important;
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
            .hero>div[style*="position: absolute"][style*="filter: blur(100px)"] {
                opacity: 0.5 !important;
            }

            .hero>div[style*="width: 1847.928px"] {
                width: 400px !important;
                height: 200px !important;
                top: 50px !important;
                left: -100px !important;
            }

            .hero>div[style*="width: 2072.799px"]:first-of-type {
                width: 300px !important;
                height: 200px !important;
                bottom: 50px !important;
                right: -100px !important;
            }

            .hero>div[style*="width: 2072.799px"]:last-of-type {
                width: 300px !important;
                height: 150px !important;
                bottom: 100px !important;
            }

            /* Hero gradient fade - cover ~20% of image bottom on mobile */
            #hero-gradient-fade {
                height: 250px !important;
                bottom: 0px !important;
                background: linear-gradient(180deg, transparent 0%, rgba(249, 251, 252, 0.4) 30%, rgba(249, 251, 252, 0.75) 50%, rgba(255, 255, 255, 0.95) 70%, #FFFFFF 100%) !important;
                display: block !important;
                opacity: 1 !important;
            }

            /* ===== FEATURES SECTION MOBILE OPTIMIZATION ===== */
            section[style*="padding-top: 100px"][style*="margin-top: -200px"] {
                padding-top: 60px !important;
                margin-top: -100px !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            /* Features header */
            section[style*="padding-top: 100px"]>div[style*="width: 537px"] {
                width: 100% !important;
                max-width: 100% !important;
                margin-bottom: 40px !important;
                gap: 12px !important;
            }

            /* Features badge */
            section[style*="padding-top: 100px"]>div>div[style*="padding-left: 16px"] {
                padding-left: 12px !important;
                padding-right: 12px !important;
                padding-top: 6px !important;
                padding-bottom: 6px !important;
                font-size: 12px !important;
            }

            /* Features heading */
            section[style*="padding-top: 100px"]>div>div[style*="font-size: 34px"] {
                font-size: 24px !important;
                line-height: 30px !important;
            }

            /* Features description */
            section[style*="padding-top: 100px"]>div>div[style*="font-size: 20px"][style*="opacity: 0.75"] {
                font-size: 16px !important;
                line-height: 24px !important;
            }

            /* Features cards grid */
            section[style*="padding-top: 100px"]>div[style*="max-width: 1200px"] {
                gap: 16px !important;
            }

            /* Feature cards row - stack vertically */
            section[style*="padding-top: 100px"]>div>div[style*="justify-content: flex-start"] {
                flex-direction: column !important;
                gap: 16px !important;
            }

            /* Feature cards - full width on mobile */
            section[style*="padding-top: 100px"]>div>div>div[style*="flex: 1 1 0"],
            section[style*="padding-top: 100px"]>div>div>div[style*="width: 373px"] {
                width: 100% !important;
                flex: none !important;
                padding: 24px !important;
                gap: 24px !important;
            }

            /* Feature card icons - keep exact same size on mobile */
            /* Removed mobile resize to keep icons at 120px x 120px */

            /* Feature card titles */
            section[style*="padding-top: 100px"]>div>div>div>div[style*="width: 270px"] {
                width: 100% !important;
                gap: 12px !important;
            }

            section[style*="padding-top: 100px"]>div>div>div>div>div[style*="font-size: 28px"] {
                font-size: 20px !important;
                line-height: 26px !important;
            }

            section[style*="padding-top: 100px"]>div>div>div>div>div[style*="font-size: 16px"][style*="color: #7C7C7C"] {
                font-size: 14px !important;
                line-height: 20px !important;
            }

            /* Feature cards second row - column on mobile */
            .feature-cards-second-row {
                flex-direction: column !important;
            }

            .feature-card-second-row {
                width: 100% !important;
                flex: none !important;
            }

            /* ===== TESTIMONIALS SECTION MOBILE OPTIMIZATION ===== */
            #customers {
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-top: 60px !important;
                padding-bottom: 60px !important;
                gap: 40px !important;
            }

            /* Testimonials header row */
            #customers>div[style*="justify-content: space-between"] {
                flex-direction: column !important;
                gap: 24px !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            /* Testimonials heading */
            #customers>div>div[style*="width: 549px"] {
                width: 100% !important;
                font-size: 24px !important;
                line-height: 30px !important;
            }

            /* Testimonials cards container padding - mobile */
            .testimonials-cards-container {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            /* Ensure #customers is full width with no margins */
            #customers {
                margin-left: 0 !important;
                margin-right: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            /* Testimonials cards container - column on mobile */
            .testimonials-cards-container {
                flex-direction: column !important;
                align-items: stretch !important;
            }

            /* Testimonial cards - full width on mobile */
            .testimonial-card {
                width: 100% !important;
                max-width: 100% !important;
            }

            /* Testimonials description */
            div[style*="padding-left: 120px"]>div>div[style*="width: 464px"] {
                width: 100% !important;
                font-size: 16px !important;
                line-height: 24px !important;
            }

            /* Testimonials cards container */
            div[style*="padding-left: 120px"]>div[style*="width: 1072px"] {
                width: 100% !important;
                height: auto !important;
                position: relative !important;
                display: flex !important;
                flex-direction: column !important;
                gap: 16px !important;
            }

            /* Testimonials cards - stack vertically */
            div[style*="padding-left: 120px"]>div>div[style*="position: absolute"] {
                position: relative !important;
                width: 100% !important;
                height: auto !important;
                left: auto !important;
                top: auto !important;
                margin-bottom: 0 !important;
            }

            /* Testimonials card content */
            div[style*="padding-left: 120px"]>div>div>div[style*="width: 272px"] {
                width: calc(100% - 64px) !important;
            }

            div[style*="padding-left: 120px"]>div>div>div>div[style*="font-size: 16.17px"] {
                font-size: 14px !important;
            }

            div[style*="padding-left: 120px"]>div>div>div>div[style*="font-size: 14px"][style*="color: #363D4F"] {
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

            /* Mobile Pricing Section - Uses CSS Grid with Variables */
            .pricing-section {
                padding-left: 20px !important;
                padding-right: 20px !important;
                padding-top: 40px !important;
                padding-bottom: 40px !important;
                gap: 40px !important;
                overflow-x: hidden !important;
            }

            /* Mobile CSS variables for pricing grid */
            :root {
                --pricing-label-width: 200px;
                --pricing-card-width: 220px;
                --pricing-gap: 16px;
                --pricing-padding: 20px;
            }

            /* Pricing container - single scroll container for both cards and table */
            .pricing-container {
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: visible !important;
                overflow-y: hidden !important;
            }

            /* Unified scroll container for cards and table */
            .pricing-unified-scroll {
                margin-left: -20px !important;
                margin-right: -20px !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
                -webkit-overflow-scrolling: touch !important;
                scroll-snap-type: x proximity !important;
                scrollbar-width: thin !important;
            }

            .pricing-unified-scroll::-webkit-scrollbar {
                height: 6px !important;
            }

            .pricing-unified-scroll::-webkit-scrollbar-track {
                background: rgba(0, 0, 0, 0.05) !important;
                border-radius: 10px !important;
            }

            .pricing-unified-scroll::-webkit-scrollbar-thumb {
                background: rgba(0, 0, 0, 0.2) !important;
                border-radius: 10px !important;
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

            .pricing-card-wrapper>div[style*="padding: 32px"] {
                padding: 20px !important;
            }

            /* Feature comparison table - uses grid from unified scroll */
            .pricing-features-table {
                overflow-x: visible !important;
                overflow-y: visible !important;
                width: fit-content !important;
                min-width: 100% !important;
            }

            /* Reduce font sizes in feature table for mobile */
            .pricing-features-table div[style*="font-size: 20px"] {
                font-size: 16px !important;
                line-height: 20px !important;
            }

            /* Feature name column - fixed width */
            /* Header section adjustments */
            .pricing-section>div:first-of-type>div[style*="flex-direction: column"] {
                gap: 12px !important;
            }

            .pricing-section>div:first-of-type div[style*="font-size: 34px"] {
                font-size: 24px !important;
                line-height: 30px !important;
            }

            .pricing-section>div:first-of-type div[style*="width: 804px"] {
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

            /* ===== INTEGRATION SECTION MOBILE OPTIMIZATION ===== */
            section[id="integrations"] {
                height: auto !important;
                min-height: 500px !important;
                padding-top: 60px !important;
                padding-bottom: 60px !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: flex-start !important;
            }

            /* Integration header container - mobile */
            .integration-header-container {
                width: 100% !important;
                max-width: 100% !important;
                left: 0 !important;
                top: 0 !important;
                position: relative !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
                margin-bottom: 40px !important;
            }

            .integration-header-container>div:first-child {
                font-size: 28px !important;
                line-height: 34px !important;
            }

            .integration-header-container>div:last-child {
                font-size: 16px !important;
                line-height: 24px !important;
            }

            /* Integration logos container - mobile */
            .integration-logos-container {
                position: relative !important;
                left: 0 !important;
                top: 0 !important;
                transform: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 20px !important;
                margin-top: 0 !important;
                justify-content: center !important;
                align-items: center !important;
                gap: 24px !important;
                flex-wrap: wrap !important;
            }

            .integration-logos-container>div {
                width: 120px !important;
                height: 120px !important;
                flex: 0 0 auto !important;
                min-width: 120px !important;
            }

            /* Ensure gradient background is visible on mobile - scale and position appropriately */
            .integration-gradient-bg {
                width: 100vw !important;
                max-width: 100vw !important;
                height: 500px !important;
                left: 50% !important;
                transform: translateX(-50%) !important;
                top: -150px !important;
                overflow: visible !important;
            }

            /* Scale gradient circles for mobile - maintain semi-circular appearance */
            .integration-gradient-bg>div:first-child {
                width: 100vw !important;
                height: 400px !important;
                left: 0 !important;
            }

            .integration-gradient-bg>div:nth-child(2) {
                width: 120vw !important;
                height: 120vw !important;
                left: -10vw !important;
                top: -300px !important;
            }

            .integration-gradient-bg>div:nth-child(3) {
                width: 110vw !important;
                height: 110vw !important;
                left: -5vw !important;
                top: -250px !important;
            }

            .integration-gradient-bg>div:nth-child(4) {
                width: 100vw !important;
                height: 100vw !important;
                left: 0 !important;
                top: -200px !important;
            }

            .integration-gradient-bg>div:nth-child(5) {
                width: 90vw !important;
                height: 90vw !important;
                left: 5vw !important;
                top: -150px !important;
            }

            .integration-gradient-bg>div:nth-child(6) {
                width: 80vw !important;
                height: 80vw !important;
                left: 10vw !important;
                top: -100px !important;
            }

            /* ===== GET STARTED IN MINUTES SECTION MOBILE OPTIMIZATION ===== */
            .get-started-section {
                padding-left: 20px !important;
                padding-right: 20px !important;
                padding-top: 60px !important;
                padding-bottom: 60px !important;
                gap: 40px !important;
            }

            /* Get started header - mobile */
            .get-started-header {
                width: 100% !important;
            }

            .get-started-header>div:first-child {
                font-size: 24px !important;
                line-height: 30px !important;
            }

            .get-started-description {
                width: 100% !important;
                max-width: 100% !important;
                font-size: 16px !important;
                line-height: 24px !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            /* Get started cards container - stack vertically on mobile */
            .get-started-cards-container {
                flex-direction: column !important;
                width: 100% !important;
                max-width: 100% !important;
                gap: 24px !important;
                align-items: stretch !important;
                overflow-x: hidden !important;
            }

            /* Get started cards - full width on mobile */
            .get-started-card {
                width: 100% !important;
                flex: 1 1 auto !important;
                min-width: 0 !important;
                max-width: 100% !important;
            }

            /* Hide arrow connectors on mobile (or make them vertical) */
            .get-started-arrow {
                display: none !important;
            }

            /* Ensure no horizontal scroll */
            .get-started-section,
            .get-started-cards-container,
            .get-started-card {
                overflow-x: hidden !important;
            }

            /* Fix any internal elements that might cause overflow */
            .get-started-card>div {
                max-width: 100% !important;
                overflow-x: hidden !important;
            }

            /* Fix absolute positioned elements inside cards */
            .get-started-card div[style*="position: absolute"] {
                max-width: calc(100% - 48px) !important;
            }

            /* Ensure step cards content doesn't overflow */
            .get-started-card div[style*="padding-left: 24px"] {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            /* Fix step badge container */
            .get-started-card div[style*="background: #F1F6F8"] {
                padding-left: 20px !important;
                padding-right: 20px !important;
                gap: 0 !important;
                justify-content: center !important;
            }

            /* ===== BUILT FOR BUSINESSES LIKE YOURS SECTION MOBILE OPTIMIZATION ===== */
            .businesses-section {
                padding-left: 20px !important;
                padding-right: 20px !important;
                padding-top: 60px !important;
                padding-bottom: 60px !important;
                gap: 40px !important;
            }

            /* Businesses header - mobile */
            .businesses-header {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 24px !important;
            }

            .businesses-header-text {
                width: 100% !important;
            }

            .businesses-header-text>div:first-child {
                font-size: 24px !important;
                line-height: 30px !important;
            }

            .businesses-header-text>div:last-child {
                font-size: 16px !important;
                line-height: 24px !important;
            }

            /* Businesses cards wrapper - convert to flex grid */
            .businesses-cards-wrapper {
                flex-direction: row !important;
                flex-wrap: wrap !important;
                gap: 16px !important;
            }

            /* Make rows disappear (display: contents) so cards become direct children of wrapper */
            .businesses-row {
                display: contents !important;
            }

            /* Business cards - 2 per row on mobile */
            .business-card {
                width: calc(50% - 8px) !important;
                flex: 0 0 calc(50% - 8px) !important;
                min-width: 0 !important;
                max-width: calc(50% - 8px) !important;
                height: 180px !important;
                padding: 0 !important;
                border-radius: 16px !important;
                overflow: hidden !important;
            }

            /* Make images full width and height */
            .business-card>img {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
                border-radius: 16px !important;
            }

            /* Ensure overlay covers full area */
            .business-card>div[style*="background: rgba(64, 64, 64, 0.58)"] {
                width: 100% !important;
                height: 100% !important;
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
                border-radius: 16px !important;
            }

            /* Text container - full width, positioned at bottom */
            .business-card>div[style*="z-index: 1"] {
                width: 100% !important;
                padding: 20px 16px !important;
                position: absolute !important;
                bottom: 0 !important;
                left: 0 !important;
                z-index: 2 !important;
            }

            /* Scale text on image containers - pure white color */
            .business-card>div[style*="z-index: 1"]>div {
                font-size: 18px !important;
                line-height: 22px !important;
                letter-spacing: -0.18px !important;
                color: #FFFFFF !important;
                font-weight: 500 !important;
            }

            /* On very small screens (below 360px), 1 per row */
            @media (max-width: 360px) {
                .business-card {
                    width: 100% !important;
                    flex: 0 0 100% !important;
                    max-width: 100% !important;
                }
            }

            /* ===== WHY CHOOSE TILLMATE SECTION MOBILE OPTIMIZATION ===== */
            .why-choose-section {
                padding-left: 20px !important;
                padding-right: 20px !important;
                padding-top: 60px !important;
                padding-bottom: 60px !important;
                gap: 40px !important;
            }

            /* Why Choose Tillmate header - mobile */
            .why-choose-section>div:first-child>div:first-child {
                font-size: 24px !important;
                line-height: 30px !important;
            }

            .why-choose-section>div:first-child>div:last-child {
                font-size: 30px !important;
                line-height: 24px !important;
            }

            /* Why Choose cards container - mobile */
            .why-choose-section>div:last-child {
                width: 100% !important;
                max-width: 100% !important;
                gap: 16px !important;
            }

            /* Why Choose cards - horizontal layout on mobile */
            .why-choose-card {
                display: flex !important;
                flex-direction: row !important;
                padding: 24px 16px !important;
                align-items: center !important;
                gap: 30px !important;
                align-self: stretch !important;
                border-radius: 16px !important;
                background: #F9FBFC !important;
                min-width: 0 !important;
                width: 100% !important;
                flex: 1 1 auto !important;
                justify-content: flex-start !important;
            }

            /* Hide decorative background on mobile */
            .why-choose-card .card-decorative-bg {
                display: none !important;
            }

            /* Icon container - left side, smaller on mobile */
            .why-choose-card>div[style*="width: 96px"][style*="height: 96px"] {
                width: 64px !important;
                height: 64px !important;
                min-width: 64px !important;
                flex-shrink: 0 !important;
                position: relative !important;
                z-index: 1 !important;
            }

            /* Icon SVG - scale down */
            .why-choose-card>div[style*="width: 96px"] svg,
            .why-choose-card>div[style*="width: 96px"]>div svg {
                width: 64px !important;
                height: 64px !important;
            }

            /* Text container - right side */
            .why-choose-text-content {
                display: flex !important;
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 16px !important;
                flex: 1 0 0 !important;
                align-self: stretch !important;
                text-align: left !important;
                min-width: 0 !important;
            }

            /* Title - right side */
            .why-choose-title {
                align-self: stretch !important;
                color: var(--Wild-Sand-950, #292929) !important;
                font-family: Poppins !important;
                font-size: 20px !important;
                font-style: normal !important;
                font-weight: 500 !important;
                line-height: 120% !important;
                /* 24px */
                letter-spacing: -0.2px !important;
                text-align: left !important;
            }

            /* Subtitle - right side */
            .why-choose-subtitle {
                align-self: stretch !important;
                color: var(--Text-Color-Secondary-Text, #393939) !important;
                font-family: Poppins !important;
                font-size: 16px !important;
                font-style: normal !important;
                font-weight: 400 !important;
                line-height: 110% !important;
                /* 17.6px */
                letter-spacing: -0.32px !important;
                opacity: 0.75 !important;
                text-align: left !important;
            }

            /* ===== PRICING SECTION MOBILE OPTIMIZATION ===== */
            .pricing-section {
                padding-left: 20px !important;
                padding-right: 20px !important;
                padding-top: 60px !important;
                padding-bottom: 60px !important;
                gap: 40px !important;
            }

            /* Pricing header */
            .pricing-section>div:nth-child(3)>div:nth-child(2) {
                font-size: 24px !important;
                line-height: 30px !important;
            }

            .pricing-section>div:nth-child(3)>div:nth-child(3) {
                font-size: 14px !important;
                line-height: 22px !important;
                width: 100% !important;
            }

            /* Pricing container - enable horizontal scroll */
            .pricing-container {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
                width: 100% !important;
                padding-bottom: 20px !important;
            }

            /* Unified scroll container - mobile adjustments */
            .pricing-unified-scroll {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
                padding-bottom: 20px !important;
            }

            /* Unified content - proper gap for mobile */
            .pricing-unified-content {
                gap: 0 !important;
            }

            /* Hide "What You Get" column on mobile */
            .pricing-cards-row>div:first-child,
            .pricing-cards-row>.pricing-label-col {
                display: none !important;
            }

            /* Pricing cards row - horizontal layout on mobile with equal heights */
            .pricing-cards-row {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                gap: 16px !important;
                padding: 20px !important;
                width: max-content !important;
                align-items: stretch !important;
            }

            /* Individual pricing card - mobile layout - match details card width (270px) with equal height */
            .pricing-card-wrapper {
                width: 270px !important;
                min-width: 270px !important;
                max-width: 270px !important;
                height: 100% !important;
                min-height: 197px !important;
                flex-shrink: 0 !important;
                transition: none !important;
                display: flex !important;
                flex-direction: column !important;
            }

            /* Disable hover effects on mobile */
            .pricing-card-wrapper:hover {
                transform: none !important;
                box-shadow: none !important;
            }

            /* Card inner content - 270px width to match wrapper and details card, fill height */
            .pricing-card-wrapper>div,
            .pricing-card-wrapper>div[style*="padding: 32px"],
            .pricing-card-wrapper>div[style*="width: 270px"] {
                width: 270px !important;
                min-width: 270px !important;
                max-width: 270px !important;
                height: 100% !important;
                min-height: 100% !important;
                padding: 20px !important;
                gap: 12px !important;
                position: relative !important;
                left: 0 !important;
                top: 0 !important;
                box-sizing: border-box !important;
                display: flex !important;
                flex-direction: column !important;
            }

            /* Plan name pill */
            .pricing-card-wrapper div[style*="padding-left: 12px"][style*="padding-right: 12px"] {
                padding: 6px 12px !important;
                border-radius: 26px !important;
                background: #EEE !important;
            }

            /* Plan price */
            .pricing-card-wrapper div[style*="font-size: 28px"] {
                color: var(--Plantation-950, #042F2F) !important;
                font-family: Poppins !important;
                font-size: 28px !important;
                font-style: normal !important;
                font-weight: 500 !important;
                line-height: 120% !important;
                letter-spacing: -0.28px !important;
            }

            /* Plan description */
            .pricing-card-wrapper div[style*="font-size: 14px"] {
                align-self: stretch !important;
                color: var(--Plantation-950, #042F2F) !important;
                font-family: "Instrument Sans" !important;
                font-size: 14px !important;
                font-style: normal !important;
                font-weight: 400 !important;
                line-height: 160% !important;
            }

            /* Hide desktop feature comparison table on mobile */
            .pricing-features-table {
                display: none !important;
            }

            /* Show mobile plan details */
            .mobile-plan-details {
                display: flex !important;
                width: 270px !important;
                min-width: 270px !important;
                margin-top: 0 !important;
                padding: 16px !important;
                gap: 16px !important;
            }

            /* Mobile plan details spacing - reduce margins */
            .mobile-plan-details>div:nth-child(odd):not([style*="background: #DCDCDC"]) {
                margin-top: 8px !important;
                margin-bottom: 8px !important;
            }

            /* Plan container for mobile - 20px gap between card and details */
            .pricing-plan-container {
                width: 270px !important;
                min-width: 270px !important;
                flex-shrink: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                gap: 20px !important;
            }

            /* Override grid layout on mobile - use flex instead */
            .pricing-cards-row.pricing-grid-row {
                display: flex !important;
                grid-template-columns: unset !important;
            }

            /* Card inner content positioning fix - ensure relative positioning on mobile */
            .pricing-card-wrapper>div[style*="position: absolute"] {
                position: relative !important;
            }
        }

        /* ===== RESPONSIVE FIXES FOR 870-900px SCREEN WIDTH ===== */
        @media (min-width: 870px) and (max-width: 1024px) {

            /* Why Choose Tillmate Section - ensure consistent card widths and wrapping */
            .why-choose-section>div:last-child {
                width: 100% !important;
                max-width: 100% !important;
            }

            .why-choose-section>div:last-child>div {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 24px !important;
                justify-content: center !important;
                align-items: flex-start !important;
                width: 100% !important;
            }

            /* Why Choose cards - ensure 3 per row with fixed width */
            .why-choose-section .why-choose-card {
                flex: 0 0 calc((100% - 48px) / 3) !important;
                /* 48px = 2 gaps of 24px each for 3 cards */
                min-width: calc((100% - 48px) / 3) !important;
                max-width: calc((100% - 48px) / 3) !important;
                width: calc((100% - 48px) / 3) !important;
                box-sizing: border-box !important;
            }

            /* A modern commercial engine section - first row container */
            section[style*="padding-top: 100px"]>div[style*="max-width: 1200px"] {
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            section[style*="padding-top: 100px"]>div[style*="max-width: 1200px"]>div:first-child {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 24px !important;
                justify-content: center !important;
                align-items: flex-start !important;
                width: 100% !important;
            }

            /* First row feature cards - ensure 3 per row */
            section[style*="padding-top: 100px"]>div[style*="max-width: 1200px"]>div:first-child>div[style*="flex: 1 1 0"] {
                flex: 0 0 calc((100% - 48px) / 3) !important;
                min-width: calc((100% - 48px) / 3) !important;
                max-width: calc((100% - 48px) / 3) !important;
                width: calc((100% - 48px) / 3) !important;
                box-sizing: border-box !important;
            }
        }

        /* When container is wide enough for 3 cards (around 900px+), ensure proper wrapping */
        @media (min-width: 900px) and (max-width: 1024px) {

            /* Second row feature cards - consistent sizing (always 2 per row at this breakpoint) */
            .feature-cards-second-row {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 24px !important;
                justify-content: center !important;
                width: 100% !important;
            }

            .feature-card-second-row {
                flex: 0 0 calc((100% - 24px) / 2) !important;
                min-width: calc((100% - 24px) / 2) !important;
                max-width: calc((100% - 24px) / 2) !important;
                width: calc((100% - 24px) / 2) !important;
                box-sizing: border-box !important;
            }
        }

        /* Desktop: Feature cards second row - responsive row layout */
        @media (min-width: 768px) {
            .feature-cards-second-row {
                flex-direction: row !important;
                flex-wrap: wrap !important;
                justify-content: center !important;
            }

            .feature-card-second-row {
                flex: 0 1 calc(50% - 12px) !important;
                min-width: 300px !important;
                max-width: 373px !important;
                width: auto !important;
            }

            /* On medium screens (768px - 1024px), allow wrapping */
            @media (max-width: 1024px) {
                .feature-card-second-row {
                    flex: 0 1 calc(50% - 12px) !important;
                    min-width: 280px !important;
                }
            }

            /* On larger screens, keep side by side */
            @media (min-width: 1025px) {
                .feature-card-second-row {
                    flex: 0 1 373px !important;
                }
            }

            /* Testimonials cards - row layout with wrap on desktop */
            .testimonials-cards-container {
                flex-direction: row !important;
                flex-wrap: wrap !important;
                justify-content: center !important;
            }

            /* Testimonials header row - desktop padding */
            #customers>div[style*="justify-content: space-between"] {
                padding-left: 40px !important;
                padding-right: 40px !important;
            }

            @media (min-width: 768px) {
                .testimonials-cards-container {
                    padding-left: 40px !important;
                    padding-right: 40px !important;
                }
            }

            @media (min-width: 1024px) {
                #customers>div[style*="justify-content: space-between"] {
                    padding-left: 60px !important;
                    padding-right: 60px !important;
                }

                .testimonials-cards-container {
                    padding-left: 60px !important;
                    padding-right: 60px !important;
                }
            }

            /* Ensure #customers is full width on desktop too */
            #customers {
                width: 100% !important;
                max-width: 100% !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            .testimonial-card {
                flex: 0 1 calc(33.333% - 16px) !important;
                min-width: 300px !important;
                max-width: 336px !important;
            }

            /* On medium screens, 2 columns */
            @media (max-width: 1024px) {
                .testimonial-card {
                    flex: 0 1 calc(50% - 12px) !important;
                    min-width: 280px !important;
                }
            }

            /* On larger screens, 3 columns */
            @media (min-width: 1025px) {
                .testimonial-card {
                    flex: 0 1 calc(33.333% - 16px) !important;
                    max-width: 336px !important;
                }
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

            .hero>div[style*="width: 1392px"] {
                width: 100% !important;
                max-width: 100% !important;
            }

            .hero-text {
                height: auto !important;
                margin-top: 40px !important;
                gap: 32px !important;
            }

            .hero-text>div[style*="width: 1200px"] {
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

            .hero-text>div[style*="margin-top: 110px"] {
                margin-top: 60px !important;
                width: 100% !important;
            }

            .hero-text>div[style*="margin-top: 110px"]>div[style*="width: 1128px"] {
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

            section[style*="padding-top: 100px"]>div[style*="width: 537px"] {
                width: 100% !important;
                max-width: 600px !important;
            }

            section[style*="padding-top: 100px"]>div>div[style*="font-size: 34px"] {
                font-size: 28px !important;
                line-height: 34px !important;
            }

            /* Feature cards - 2 columns on tablet */
            section[style*="padding-top: 100px"]>div>div[style*="justify-content: flex-start"] {
                flex-wrap: wrap !important;
            }

            section[style*="padding-top: 100px"]>div>div>div[style*="flex: 1 1 0"] {
                flex: 1 1 calc(50% - 12px) !important;
                min-width: calc(50% - 12px) !important;
                max-width: calc(50% - 12px) !important;
            }

            section[style*="padding-top: 100px"]>div>div>div[style*="width: 373px"] {
                width: calc(50% - 12px) !important;
                flex: 1 1 calc(50% - 12px) !important;
            }

            /* Testimonials tablet */
            div[style*="padding-left: 120px"][style*="padding-right: 120px"][style*="padding-top: 100px"] {
                padding-left: 40px !important;
                padding-right: 40px !important;
                padding-top: 80px !important;
            }

            div[style*="padding-left: 120px"]>div[style*="width: 1072px"] {
                width: 100% !important;
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 20px !important;
                height: auto !important;
            }

            div[style*="padding-left: 120px"]>div>div[style*="position: absolute"] {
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
                padding-left: 40px !important;
                padding-right: 40px !important;
                padding-top: 60px !important;
                padding-bottom: 60px !important;
                gap: 60px !important;
            }

            /* Scale down card padding */
            .pricing-card-wrapper>div[style*="padding: 32px"] {
                padding: 24px !important;
            }

            /* Reduce font sizes in cards - price */
            .pricing-card-wrapper .package-price,
            .pricing-card-wrapper div[style*="font-size: 28px"] {
                font-size: 22px !important;
                line-height: 26px !important;
            }

            /* Reduce font sizes in cards - description */
            .pricing-card-wrapper div[style*="font-size: 14px"] {
                font-size: 13px !important;
                line-height: 18px !important;
            }

            .pricing-cards-row>div:first-child div[style*="font-size: 28px"] {
                font-size: 22px !important;
                line-height: 26px !important;
            }

            /* Reduce font sizes in feature table */
            .pricing-features-table div[style*="font-size: 20px"] {
                font-size: 16px !important;
                line-height: 22px !important;
            }

            /* Scale down header section */
            .pricing-section>div:first-of-type>div[style*="flex-direction: column"] {
                gap: 12px !important;
            }

            .pricing-section>div:first-of-type div[style*="font-size: 34px"] {
                font-size: 28px !important;
                line-height: 34px !important;
            }

            .pricing-section>div:first-of-type div[style*="width: 804px"] {
                width: 100% !important;
                max-width: 700px !important;
            }
        }

        /* Responsive CSS Variables for Pricing Grid */
        /* Large Desktop (1281px+) - use default variables from :root */

        /* Medium Desktop (1024px - 1280px) */
        @media (min-width: 1024px) and (max-width: 1280px) {
            :root {
                --pricing-label-width: 200px;
                --pricing-card-width: 220px;
                --pricing-gap: 24px;
                --pricing-padding: 24px;
            }

            .pricing-section {
                padding-left: 40px !important;
                padding-right: 40px !important;
            }

            .pricing-card-wrapper .package-price,
            .pricing-card-wrapper div[style*="font-size: 28px"] {
                font-size: 20px !important;
                line-height: 24px !important;
            }
        }

        /* Small Desktop / Tablet Landscape (900px - 1024px) */
        @media (min-width: 900px) and (max-width: 1024px) {
            :root {
                --pricing-label-width: 180px;
                --pricing-card-width: 200px;
                --pricing-gap: 16px;
                --pricing-padding: 20px;
            }

            .pricing-section {
                padding-left: 30px !important;
                padding-right: 30px !important;
            }

            .pricing-card-wrapper .package-price,
            .pricing-card-wrapper div[style*="font-size: 28px"] {
                font-size: 18px !important;
                line-height: 22px !important;
            }

            .pricing-features-table div[style*="font-size: 20px"] {
                font-size: 14px !important;
                line-height: 18px !important;
            }
        }

        /* Tablet (768px - 900px) */
        @media (min-width: 768px) and (max-width: 899px) {
            :root {
                --pricing-label-width: 160px;
                --pricing-card-width: 180px;
                --pricing-gap: 12px;
                --pricing-padding: 16px;
            }

            .pricing-section {
                padding-left: 24px !important;
                padding-right: 24px !important;
            }

            .pricing-card-wrapper .package-price,
            .pricing-card-wrapper div[style*="font-size: 28px"] {
                font-size: 16px !important;
                line-height: 20px !important;
            }

            .pricing-features-table div[style*="font-size: 20px"] {
                font-size: 13px !important;
                line-height: 16px !important;
            }

            .pricing-card-wrapper>div[style*="padding: 32px"] {
                padding: 16px !important;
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
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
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
            to {
                transform: rotate(360deg);
            }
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

        .username-group.available {
            border-color: #10b981;
        }

        .username-group.unavailable {
            border-color: #ef4444;
        }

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
            padding: 0 10px;
            /* reduce padding so buttons are slimmer */
            display: flex;
            /* ensure content is centered vertically */
            align-items: center;
            align-self: stretch;
            /* match input height within the group */
            line-height: 1;
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .username-group .btn {
                font-size: 12px;
                padding: 0 8px;
            }
        }

        /* Features Deep-dives Accordion Styles */
        /* Fix alignment for all feature list items - ensure checkmark and text start on same line */
        .feature-accordion-item div[style*="padding: 4px 8px"][style*="background: white"][style*="border-radius: 8px"] {
            align-items: flex-start !important;
            justify-content: flex-start !important;
            flex-wrap: nowrap !important;
            flex-direction: row !important;
            display: flex !important;
        }

        /* Ensure checkmark icon stays on same line as text start */
        .feature-accordion-item div[style*="padding: 4px 8px"][style*="background: white"][style*="border-radius: 8px"]>div[style*="width: 20px"][style*="height: 20px"][style*="border-radius: 50%"] {
            flex-shrink: 0 !important;
            flex-grow: 0 !important;
            align-self: flex-start !important;
            margin-top: 0 !important;
            display: inline-flex !important;
            vertical-align: top !important;
        }

        /* Ensure text container starts on same line as checkmark and wraps below if needed */
        .feature-accordion-item div[style*="padding: 4px 8px"][style*="background: white"][style*="border-radius: 8px"]>div[style*="opacity: 0.75"][style*="color: #0F0F0F"][style*="font-size: 16px"] {
            flex: 1 1 auto !important;
            min-width: 0 !important;
            line-height: 17.60px !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
            white-space: normal !important;
            align-self: flex-start !important;
            display: block !important;
        }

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

        /* Fix tick icons to be perfectly circular on all screens */
        .feature-accordion-item div[style*="width: 20px"][style*="height: 20px"][style*="border-radius: 50%"] {
            width: 20px !important;
            height: 20px !important;
            min-width: 20px !important;
            min-height: 20px !important;
            max-width: 20px !important;
            max-height: 20px !important;
            border-radius: 50% !important;
            aspect-ratio: 1 / 1 !important;
            flex-shrink: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        /* Fix Outcome div to be rectangle with 16px border-radius on all screens */
        .feature-accordion-item div[style*="background: #EDF7F5"][style*="border-radius: 50px"] {
            border-radius: 16px !important;
        }

        @media (max-width: 1024px) {
            section[style*="padding-left: 120px"] {
                padding-left: 40px !important;
                padding-right: 40px !important;
            }
        }

        @media (max-width: 768px) {

            /* Features Deep-dives title visibility */
            .features-deepdive-title {
                width: 100% !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            .features-deepdive-title>div {
                font-size: 24px !important;
                text-align: center !important;
            }

            .feature-accordion-item {
                padding: 16px !important;
            }

            /* Hide desktop image container on mobile */
            #feature-image-container {
                display: none !important;
            }

            /* Show mobile image containers */
            .feature-mobile-image {
                display: block !important;
                width: 100% !important;
                margin-top: 24px !important;
                border-radius: 16px !important;
                overflow: hidden !important;
                background: #F9FBFC !important;
            }

            .feature-accordion-item:not(.active) .feature-mobile-image {
                display: none !important;
            }

            section[style*="padding-left: 120px"] {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            /* Stack layout on mobile */
            section[id="product"]>div>div[style*="justify-content: flex-start"] {
                flex-direction: column !important;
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

            /* Fix tick icons to be perfectly circular */
            .feature-accordion-item div[style*="width: 20px"][style*="height: 20px"][style*="border-radius: 50%"] {
                width: 20px !important;
                height: 20px !important;
                min-width: 20px !important;
                min-height: 20px !important;
                max-width: 20px !important;
                max-height: 20px !important;
                border-radius: 50% !important;
                aspect-ratio: 1 / 1 !important;
                flex-shrink: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            /* Fix Outcome div to be rectangle with 16px border-radius */
            .feature-accordion-item div[style*="background: #EDF7F5"][style*="border-radius: 50px"] {
                border-radius: 16px !important;
            }

            /* Show mobile image for active card on page load */
            .feature-accordion-item.active .feature-mobile-image {
                display: block !important;
            }

            /* Fix feature content container to prevent overflow */
            .feature-content {
                overflow: visible !important;
                max-width: 100% !important;
            }

            /* Fix feature content two-column layout to stack on mobile */
            .feature-content>div[style*="justify-content: flex-start"][style*="align-items: flex-start"][style*="gap: 12px"] {
                flex-direction: column !important;
                gap: 12px !important;
                flex-wrap: wrap !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            /* Make feature item columns full width on mobile */
            .feature-content>div>div[style*="flex: 1 1 0"] {
                flex: none !important;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
            }

            /* Ensure feature items wrap and don't overflow */
            .feature-content div[style*="padding: 4px 8px"][style*="background: white"][style*="border-radius: 8px"] {
                flex-wrap: nowrap !important;
                flex-direction: row !important;
                align-items: flex-start !important;
                min-width: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                word-wrap: break-word !important;
                overflow-wrap: break-word !important;
                box-sizing: border-box !important;
            }

            /* Ensure checkmark and text stay on same line on mobile */
            .feature-content div[style*="padding: 4px 8px"][style*="background: white"][style*="border-radius: 8px"]>div[style*="width: 20px"][style*="height: 20px"][style*="border-radius: 50%"] {
                flex-shrink: 0 !important;
                flex-grow: 0 !important;
                align-self: flex-start !important;
            }

            /* Ensure text starts on same line as checkmark on mobile */
            .feature-content div[style*="padding: 4px 8px"][style*="background: white"][style*="border-radius: 8px"]>div[style*="opacity: 0.75"][style*="color: #0F0F0F"][style*="font-size: 16px"] {
                flex: 1 1 auto !important;
                min-width: 0 !important;
                align-self: flex-start !important;
            }

            /* Ensure text inside feature items wraps */
            .feature-content div[style*="opacity: 0.75"][style*="color: #0F0F0F"][style*="font-size: 16px"] {
                word-wrap: break-word !important;
                overflow-wrap: break-word !important;
                white-space: normal !important;
                flex: 1 1 auto !important;
                min-width: 0 !important;
                max-width: 100% !important;
            }

            /* Fix Outcome div text wrapping */
            .feature-content div[style*="background: #EDF7F5"][style*="border-radius: 50px"] {
                flex-wrap: wrap !important;
                word-wrap: break-word !important;
                overflow-wrap: break-word !important;
            }

            .feature-content div[style*="background: #EDF7F5"][style*="border-radius: 50px"]>div {
                word-wrap: break-word !important;
                overflow-wrap: break-word !important;
                white-space: normal !important;
                max-width: 100% !important;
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

        /* Ensure all pricing cards have equal height */
        .pricing-card-wrapper[style*="height"] {
            height: 197px !important;
            min-height: 197px !important;
            max-height: 197px !important;
        }

        /* Ensure plan containers align properly for equal heights */
        .pricing-plan-container {
            display: flex !important;
            flex-direction: column !important;
        }

        .pricing-card-wrapper:hover {
            transform: translateY(-4px);
            box-shadow: 0px 8px 24px rgba(0, 100, 235, 0.15);
        }

        /* Unified scroll container - uses visible scrollbar defined in main CSS */
        .pricing-unified-scroll {
            box-sizing: border-box;
        }

        /* Ensure all pricing elements have consistent box sizing */
        .pricing-features-table,
        .pricing-cards-row,
        .pricing-features-table>div {
            box-sizing: border-box;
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

        /* Mobile styles for Meet Tilly AI section */
        @media (max-width: 768px) {
            .meet-tilly-section {
                align-items: flex-start !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            /* Left align the main content container */
            .meet-tilly-section>div[style*="width: 1202px"] {
                justify-content: flex-start !important;
                align-items: flex-start !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            /* Left align text content */
            .meet-tilly-section div[style*="width: 429px"],
            .meet-tilly-section div[style*="width: 444px"] {
                text-align: left !important;
                align-items: flex-start !important;
                width: 100% !important;
            }

            /* Ensure feature list items are left-aligned */
            .meet-tilly-section div[style*="width: 444px"]>div {
                justify-content: flex-start !important;
            }

            /* Left align headings and text */
            .meet-tilly-section div[style*="color: #042F2F"] {
                text-align: left !important;
            }

            /* Left align button container */
            .meet-tilly-section a[href*="wa.me"] {
                align-self: flex-start !important;
            }

            /* Ensure all flex containers are left-aligned */
            .meet-tilly-section>div {
                align-items: flex-start !important;
            }
        }

        /* Mobile styles for CTA section */
        @media (max-width: 768px) {
            .cta-section {
                align-items: center !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
                padding-top: 60px !important;
                padding-bottom: 60px !important;
            }

            /* Fix content container */
            .cta-content-container {
                align-items: center !important;
                width: 100% !important;
            }

            /* Fix heading - prevent overflow and center align */
            .cta-heading {
                text-align: center !important;
                font-size: 32px !important;
                line-height: 38px !important;
                word-wrap: break-word !important;
                overflow-wrap: break-word !important;
                width: 100% !important;
                max-width: 100% !important;
                align-self: center !important;
            }

            /* Fix description text */
            .cta-description {
                text-align: center !important;
                width: 100% !important;
                max-width: 100% !important;
                font-size: 18px !important;
                line-height: 26px !important;
                word-wrap: break-word !important;
                overflow-wrap: break-word !important;
                align-self: center !important;
            }

            /* Center align button */
            .cta-section #bookMeetingBtn {
                align-self: center !important;
            }
        }

        /* Mobile styles for Blog/Articles section */
        @media (max-width: 768px) {
            .blog-section {
                padding-left: 20px !important;
                padding-right: 20px !important;
                padding-top: 60px !important;
                padding-bottom: 60px !important;
            }

            /* Enable horizontal scrolling for articles container */
            .blog-articles-container {
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                overflow-y: hidden !important;
                -webkit-overflow-scrolling: touch !important;
                scrollbar-width: thin !important;
                scrollbar-color: #0064EB #F9FBFC !important;
            }

            /* Style scrollbar for webkit browsers */
            .blog-articles-container::-webkit-scrollbar {
                height: 8px !important;
            }

            .blog-articles-container::-webkit-scrollbar-track {
                background: #F9FBFC !important;
                border-radius: 4px !important;
            }

            .blog-articles-container::-webkit-scrollbar-thumb {
                background: #0064EB !important;
                border-radius: 4px !important;
            }

            /* Set fixed width for article cards on mobile */
            .blog-article-card {
                flex: 0 0 auto !important;
                min-width: 280px !important;
                max-width: 280px !important;
                width: 280px !important;
            }
        }

        /* Footer responsive styles */

        /* Ensure footer stays horizontal on all screens above mobile */
        @media (min-width: 871px) {
            .footer-top-section {
                flex-direction: row !important;
                flex-wrap: wrap !important;
            }

            .footer-nav-section {
                flex-direction: row !important;
            }

            .footer-bottom-bar {
                flex-direction: row !important;
            }
        }

        @media (max-width: 1350px) {
            .main-footer {
                padding-left: 60px !important;
                padding-right: 60px !important;
                padding-top: 60px !important;
                padding-bottom: 30px !important;
                gap: 60px !important;
            }

            .footer-top-section {
                gap: 60px !important;
                justify-content: space-between !important;
            }

            .footer-logo-section {
                width: 320px !important;
                max-width: 320px !important;
            }

            .footer-nav-section {
                gap: 60px !important;
                width: auto !important;
            }

            .footer-newsletter-section {
                width: 350px !important;
                max-width: 350px !important;
            }
        }

        @media (max-width: 1024px) {
            .main-footer {
                padding-left: 40px !important;
                padding-right: 40px !important;
                gap: 50px !important;
            }

            .footer-top-section {
                gap: 40px !important;
                justify-content: space-between !important;
            }

            .footer-logo-section {
                width: 280px !important;
                max-width: 280px !important;
            }

            .footer-nav-section {
                gap: 30px !important;
                width: auto !important;
            }

            .footer-nav-links {
                width: auto !important;
                gap: 16px !important;
            }

            .footer-newsletter-section {
                width: 300px !important;
            }

            .footer-newsletter-form {
                flex-direction: column !important;
            }

            .footer-newsletter-form input {
                width: 100% !important;
            }

            .footer-newsletter-form button {
                width: 100% !important;
            }
        }

        @media (max-width: 870px) {
            .main-footer {
                padding-left: 20px !important;
                padding-right: 20px !important;
                padding-top: 40px !important;
                padding-bottom: 30px !important;
                gap: 40px !important;
            }

            .footer-top-section {
                flex-direction: column !important;
                gap: 40px !important;
                justify-content: flex-start !important;
            }

            .footer-logo-section {
                width: 100% !important;
                max-width: 100% !important;
                gap: 20px !important;
            }

            .footer-logo-section img {
                width: 120px !important;
                height: auto !important;
            }

            .footer-logo-section>div {
                font-size: 13px !important;
                line-height: 20px !important;
            }

            .footer-nav-section {
                flex-direction: column !important;
                gap: 40px !important;
                width: 100% !important;
            }

            .footer-nav-links {
                width: 100% !important;
                gap: 16px !important;
            }

            .footer-nav-links a {
                font-size: 14px !important;
            }

            .footer-newsletter-section {
                width: 100% !important;
                max-width: 100% !important;
                gap: 24px !important;
            }

            .footer-newsletter-section>div:first-child>div:first-child {
                font-size: 28px !important;
                line-height: 34px !important;
            }

            .footer-newsletter-section>div:first-child>div:last-child {
                font-size: 14px !important;
                line-height: 20px !important;
            }

            .footer-newsletter-form {
                flex-direction: column !important;
                gap: 12px !important;
            }

            .footer-newsletter-form input {
                width: 100% !important;
                padding-left: 16px !important;
                padding-right: 16px !important;
                font-size: 14px !important;
            }

            .footer-newsletter-form button {
                width: 100% !important;
                padding: 14px !important;
            }

            .footer-bottom-bar {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 16px !important;
            }

            .footer-copyright {
                text-align: left !important;
                width: 100% !important;
            }

            .footer-bottom-links {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 16px !important;
                width: 100% !important;
            }

            .footer-bottom-links a {
                font-size: 12px !important;
            }

            .footer-social-icons {
                gap: 12px !important;
            }

            .footer-social-icons a {
                width: 32px !important;
                height: 32px !important;
            }
        }

        /* Tablet styles (768px - 1024px) */
        @media (min-width: 769px) and (max-width: 1024px) {
            .footer-newsletter-form {
                flex-wrap: wrap !important;
            }

            .footer-newsletter-form input {
                flex: 1 1 auto !important;
                min-width: 200px !important;
            }

            .footer-newsletter-form button {
                flex-shrink: 0 !important;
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

        /* Package 2 featured card: revert to white when NOT monthly */
        .pricing-card-wrapper[data-package-id="2"].pkg2-white .pkg2-card-inner {
            background: white !important;
            outline: 1px white solid !important;
        }
        .pricing-card-wrapper[data-package-id="2"].pkg2-white .pkg2-name-badge {
            background: #EEEEEE !important;
        }
        .pricing-card-wrapper[data-package-id="2"].pkg2-white .pkg2-name-text {
            color: #042F2F !important;
        }
        .pricing-card-wrapper[data-package-id="2"].pkg2-white .pkg2-popular {
            display: none !important;
        }
        .pricing-card-wrapper[data-package-id="2"].pkg2-white .pkg2-price {
            color: #042F2F !important;
        }
        .pricing-card-wrapper[data-package-id="2"].pkg2-white .pkg2-desc {
            color: #042F2F !important;
        }

        /* Smooth scrolling for anchor links */
        html {
            scroll-behavior: smooth;
        }

        /* Mobile Navbar Styles */
        @media (max-width: 991px) {
            #header-middle .container {
                padding: 0px 20px !important;
            }

            #mobile-nav {
                display: none !important;
            }

            #mobile-nav.active {
                display: block !important;
            }

            body.mobile-menu-open {
                overflow: hidden;
            }

            .mobile-menu-icon {
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
            }

            #mobile-nav {
                padding: 24px 20px !important;
            }

            #mobile-nav .mobile-nav-link {
                border-bottom: 1px solid #EFEFEF;
            }

            #mobile-nav .mobile-nav-link:last-of-type {
                border-bottom: none;
            }
        }

        /* Language Switcher Dropdown */
        .landing-lang-dropdown {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .landing-lang-toggle {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            background: transparent;
            border: 1px solid #E0E0E0;
            border-radius: 10px;
            cursor: pointer;
            color: #042F2F;
            font-family: Poppins, sans-serif;
            font-size: 14px;
            font-weight: 500;
            line-height: normal;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
            white-space: nowrap;
        }
        .landing-lang-toggle:hover {
            background: #F5F5F5;
            border-color: #C0C0C0;
        }
        .landing-lang-toggle .lang-globe-icon {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }
        .landing-lang-toggle .lang-arrow-icon {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
            transition: transform 0.2s;
        }
        .landing-lang-dropdown.open .landing-lang-toggle .lang-arrow-icon {
            transform: rotate(180deg);
        }
        .landing-lang-menu {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            width: 100%;
            min-width: 100%;
            box-sizing: border-box;
            background: #fff;
            border: 1px solid #E0E0E0;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            padding: 6px 0;
            z-index: 1000;
            list-style: none;
            margin: 0;
        }
        .landing-lang-dropdown.open .landing-lang-menu {
            display: block;
        }
        .landing-lang-menu li a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            color: #042F2F;
            font-family: Poppins, sans-serif;
            font-size: 14px;
            font-weight: 400;
            text-decoration: none;
            transition: background 0.15s;
            text-align: center;
        }
        .landing-lang-menu li a:hover {
            background: #F5F5F5;
        }
        .landing-lang-menu li a.active-lang {
            font-weight: 600;
            color: #0064EB;
        }
        /* Mobile lang switcher in mobile nav */
        .mobile-lang-switcher {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 12px 0;
        }
        .mobile-lang-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: 10px;
            font-family: Poppins, sans-serif;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
            border: 1px solid #E0E0E0;
            color: #042F2F;
            background: transparent;
        }
        .mobile-lang-btn:hover {
            background: #F5F5F5;
        }
        .mobile-lang-btn.active-lang {
            background: #0064EB;
            color: #fff;
            border-color: #0064EB;
        }

        /* Desktop Navbar Styles */
        @media (min-width: 992px) {
            #header-middle .container {
                padding: 0px 120px !important;
            }

            #header-middle .d-lg-flex {
                display: flex !important;
            }

            #header-middle .main-menu {
                flex: 1;
                display: flex;
                justify-content: center;
            }

            #header-middle .main-menu ul {
                margin: 0;
                padding: 0;
            }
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
        <div class="container"
            style="display: flex; width: 100%; max-width: 1440px; padding: 0px 120px; justify-content: space-between; align-items: center;">
            <!-- Mobile: Logo on left, Hamburger on right -->
            <div class="d-lg-none"
                style="display: flex; width: 100%; justify-content: space-between; align-items: center;">
                <div class="logo">
                    <a href="{{url('/')}}">
                        <img class="lazy" src="landlord/images/logo/tillmate.png" alt="Brand logo" width="160">
                    </a>
                </div>
                <div class="mobile-menu-icon" style="cursor: pointer; font-size: 24px; color: #042F2F;"><i
                        class="ti-menu"></i></div>
            </div>

            <!-- Desktop: Normal layout -->
            <div class="d-none d-lg-flex" style="width: 100%; justify-content: space-between; align-items: center;">
                <div class="logo">
                    <a href="{{url('/')}}">
                        <img class="lazy" src="landlord/images/logo/tillmate.png" alt="Brand logo" width="160">
                    </a>
                </div>
                <div id="main-menu" class="main-menu">
                    <ul class="pl-0" style="display: flex; list-style: none; margin: 0; padding: 0; gap: 32px;">
                        <li><a href="{{url('/')}}#product"
                                style="color: #042F2F; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none;">{{ __('landing.nav_product') }}</a>
                        </li>
                        <li><a href="{{url('/')}}#customers"
                                style="color: #042F2F; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none;">{{ __('landing.nav_customers') }}</a>
                        </li>
                        <li><a href="{{url('/')}}#integrations"
                                style="color: #042F2F; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none;">{{ __('landing.nav_integrations') }}</a>
                        </li>
                        <li><a href="{{url('/')}}#packages"
                                style="color: #042F2F; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none;">{{ __('landing.nav_pricing') }}</a>
                        </li>
                    </ul>
                </div>
                <div style="display: flex; align-items: center; gap: 16px;">
                    <!-- Language Switcher -->
                    <div class="landing-lang-dropdown" id="desktopLangDropdown">
                        <a href="javascript:void(0);" class="landing-lang-toggle">
                            <svg class="lang-globe-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            <span>{{ Config::get('app.locale', 'en') == 'es' ? 'Español' : 'English' }}</span>
                            <svg class="lang-arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </a>
                        <ul class="landing-lang-menu">
                            <li><a href="{{ url('language_switch/en') }}"{{ Config::get('app.locale', 'en') == 'en' ? ' class=active-lang' : '' }}>English</a></li>
                            <li><a href="{{ url('language_switch/es') }}"{{ Config::get('app.locale', 'en') == 'es' ? ' class=active-lang' : '' }}>Español</a></li>
                        </ul>
                    </div>
                    <a class="button style2" href="#packages"
                        style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; border: none; cursor: pointer; text-decoration: none; color: white; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px;">{{ __('landing.try_now') }}</a>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <nav id="mobile-nav" class="mobile-nav"
            style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: white; z-index: 9999; overflow-y: auto; padding: 24px;">
            <div
                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; padding: 0 4px;">
                <div class="logo">
                    <a href="{{url('/')}}">
                        <img class="lazy" src="landlord/images/logo/tillmate.png" alt="Brand logo" width="160">
                    </a>
                </div>
                <div class="mobile-menu-close-icon"
                    style="cursor: pointer; font-size: 24px; color: #042F2F; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px;">
                    <i class="ti-close"></i></div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <a href="{{url('/')}}#product" class="mobile-nav-link"
                    style="color: #042F2F; font-family: Poppins; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none; padding: 12px 0;">{{ __('landing.nav_product') }}</a>
                <a href="{{url('/')}}#customers" class="mobile-nav-link"
                    style="color: #042F2F; font-family: Poppins; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none; padding: 12px 0;">{{ __('landing.nav_customers') }}</a>
                <a href="{{url('/')}}#integrations" class="mobile-nav-link"
                    style="color: #042F2F; font-family: Poppins; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none; padding: 12px 0;">{{ __('landing.nav_integrations') }}</a>
                <a href="{{url('/')}}#packages" class="mobile-nav-link"
                    style="color: #042F2F; font-family: Poppins; font-size: 18px; font-style: normal; font-weight: 500; line-height: normal; text-decoration: none; padding: 12px 0;">{{ __('landing.nav_pricing') }}</a>
                <!-- Mobile Language Switcher -->
                <div class="mobile-lang-switcher mobile-nav-link">
                    <a href="{{ url('language_switch/en') }}" class="mobile-lang-btn{{ Config::get('app.locale', 'en') == 'en' ? ' active-lang' : '' }}">
                        🇺🇸 English
                    </a>
                    <a href="{{ url('language_switch/es') }}" class="mobile-lang-btn{{ Config::get('app.locale', 'en') == 'es' ? ' active-lang' : '' }}">
                        🇪🇸 Español
                    </a>
                </div>
                <a class="button style2 mobile-nav-link" href="#packages"
                    style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; border: none; cursor: pointer; text-decoration: none; color: white; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px; margin-top: 8px;">{{ __('landing.try_now') }}</a>
            </div>
        </nav>
    </header>

    <section class="hero mt-0"
        style="position: relative; overflow: hidden; min-height: 1200px; align-self: stretch; border-radius: 24px; background: #F9FBFC; padding-top: 80px; display: flex; justify-content: center;">
        <!-- Blur effect cutting through title -->
        <div
            style="position: absolute; width: 1847.928px; height: 364.555px; transform: rotate(-15.952deg); flex-shrink: 0; border-radius: 1847.928px; background: #F4F8F9; filter: blur(100px); top: 150px; left: -200px; z-index: 0;">
        </div>
        <!-- Blur effect from mid of image to bottom -->
        <div
            style="position: absolute; width: 2072.799px; height: 533.992px; transform: rotate(-19.669deg); flex-shrink: 0; border-radius: 2072.799px; background: #EAFEFF; filter: blur(100px); bottom: 100px; right: -300px; z-index: 0;">
        </div>
        <!-- Blur effect cutting image in half at bottom -->
        <div
            style="position: absolute; width: 2072.799px; height: 533.992px; flex-shrink: 0; border-radius: 2072.799px; background: #D1E3EB; filter: blur(100px); bottom: 250px; left: 50%; transform: translateX(-50%) rotate(-19.669deg); z-index: 2;">
        </div>
        <div
            style="width: 100%; max-width: 1392px; flex-shrink: 0; position: relative; z-index: 3; margin: 0 auto; padding: 0 20px;">
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center hero-text mb-5"
                    style="display: flex; flex-direction: column; align-items: center; gap: 40px; height: 1029px; margin-top:80px">
                    <div
                        style="display: flex; width: 100%; max-width: 1200px; flex-direction: column; align-items: center; gap: 32px;">
                        <div
                            style="padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; background: rgba(255, 255, 255, 0.60); border-radius: 26px; outline: 4px rgba(224.74, 224.74, 224.74, 0.28) solid; backdrop-filter: blur(6.95px); justify-content: center; align-items: flex-start; gap: 10px; display: inline-flex">
                            <div
                                style="color: #185953; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px;">
                                {{ __('landing.hero_badge') }}</div>
                        </div>
                        <div
                            style="text-align: center; font-family: Poppins; font-size: 70px; font-style: normal; font-weight: 500; line-height: 68px; letter-spacing: -1.4px; background: linear-gradient(274deg, #021A3A 25.19%, #2C93D3 73.23%, #47CBFF 77.42%); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            {{ __('landing.hero_title') }}
                        </div>
                        <div
                            style="width: 100%; max-width: 912px; color: #656565; text-align: center; text-shadow: 0 4px 10px rgba(0, 0, 0, 0.10); font-family: Poppins; font-size: 20px; font-style: normal; font-weight: 400; line-height: 28px; letter-spacing: -0.28px;">
                            {{ __('landing.hero_description') }}
                        </div>
                        <!-- Desktop Buttons Container -->
                        <div class="d-none d-md-flex"
                            style="display: flex; flex-direction: row; flex-wrap: wrap; justify-content: center; gap: 20px;">
                            <a href="#packages" class="button lg style2"
                                style="display: flex; padding: 16px 32px; justify-content: center; align-items: center; gap: 10px; border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.25); background: #0064EB; color: #FFF; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px; text-decoration: none;">{{ __('landing.hero_start_trial') }}</a>
                            {{-- <!-- <a href="javascript:void(0);" class="book-demo-btn" style="display: flex; padding: 16px 32px; justify-content: center; align-items: center; gap: 10px; border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.25); background: white; color: #042F2F; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px; text-decoration: none; cursor: pointer;">
                                Book a Demo
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" style="width: 24px; height: 24px;">
                                    <path d="M9.29636 5.70374C9.29636 6.26374 9.74636 6.70374 10.2964 6.70374H15.8864L4.99636 17.5937C4.60636 17.9837 4.60636 18.6137 4.99636 19.0037C5.38636 19.3937 6.01636 19.3937 6.40636 19.0037L17.2964 8.11374V13.7037C17.2964 14.2537 17.7464 14.7037 18.2964 14.7037C18.8464 14.7037 19.2964 14.2537 19.2964 13.7037V5.70374C19.2964 5.15374 18.8464 4.70374 18.2964 4.70374H10.2964C9.74636 4.70374 9.29636 5.15374 9.29636 5.70374Z" fill="#042F2F"/>
                                </svg>
                            </a> --> --}}
                            <!-- WhatsApp Community Button (Desktop) -->
                            <a href="https://chat.whatsapp.com/JrSgWukioAGCVuyoYZpa3b" target="_blank"
                                rel="noopener noreferrer"
                                style="display: flex; padding: 16px 32px; justify-content: center; align-items: center; gap: 10px; border-radius: 16px; background: #25D366; color: #FFF; font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px; text-decoration: none; cursor: pointer; transition: all 0.2s ease;">
                                <i class="fa fa-whatsapp" aria-hidden="true"
                                    style="color: white; font-size: 18px; line-height: 1;"></i>
                                {{ __('landing.hero_whatsapp') }}
                            </a>
                        </div>
                        <!-- Mobile Buttons Container -->
                        <div class="d-md-none"
                            style="display: flex; flex-direction: row; flex-wrap: wrap; justify-content: center; gap: 20px;">
                            <a href="#packages"
                                style="display: flex; height: 40px; padding: 12px 16px; justify-content: center; align-items: center; gap: 8px; border-radius: 12px; background: var(--Base-Color-Primary-Blue, #0064EB); box-shadow: 0 1px 3px 0 rgba(47, 43, 67, 0.10), 0 -1px 0 0 rgba(47, 43, 67, 0.10) inset; color: var(--Base-Color-White, #FFF); text-align: center; font-family: Poppins; font-size: 14px; font-style: normal; font-weight: 500; line-height: 24px; letter-spacing: -0.14px; text-decoration: none; white-space: nowrap;">{{ __('landing.hero_start_trial') }}</a>
                            {{--
                            <!-- <a href="javascript:void(0);" class="book-demo-btn" style="display: flex; height: 40px; padding: 12px 16px; justify-content: center; align-items: center; gap: 8px; border-radius: 12px; border: 1px solid var(--Base-Color-Stroke, #E3E1E1); background: var(--Base-Color-White, #FFF); box-shadow: 0 1px 3px 0 rgba(47, 43, 67, 0.10), 0 -1px 0 0 rgba(47, 43, 67, 0.10) inset; color: var(--Text-Color-Primary-Text, #111); text-align: center; font-family: Poppins; font-size: 14px; font-style: normal; font-weight: 500; line-height: 24px; letter-spacing: -0.14px; text-decoration: none; white-space: nowrap; cursor: pointer;">Book a Demo</a> -->
                            --}}
                            <!-- WhatsApp Community Button (Mobile) -->
                            <a href="https://chat.whatsapp.com/JrSgWukioAGCVuyoYZpa3b" target="_blank"
                                rel="noopener noreferrer"
                                style="display: flex; height: 40px; padding: 12px 16px; justify-content: center; align-items: center; gap: 8px; border-radius: 12px; background: #25D366; color: #FFF; text-align: center; font-family: Poppins; font-size: 14px; font-style: normal; font-weight: 500; line-height: 24px; letter-spacing: -0.14px; text-decoration: none; white-space: nowrap; cursor: pointer; transition: all 0.2s ease;"><i
                                    class="fa fa-whatsapp" aria-hidden="true"
                                    style="color: white; font-size: 16px; line-height: 1;"></i> {{ __('landing.hero_whatsapp') }}</a>
                        </div>

                        <!-- Mobile App Download CTA -->
                        <div
                            style="display: flex; flex-direction: column; align-items: center;">
                            <a href="{{ __('landing.mobile_app_play_url') }}" target="_blank" rel="noopener noreferrer"
                                style="display: inline-flex; align-items: center; gap: 10px; padding: 10px 22px; border-radius: 999px; background: #000; color: #FFF; text-decoration: none; font-family: Poppins; font-size: 14px; font-weight: 500; line-height: 20px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    viewBox="0 0 512 512" fill="none">
                                    <path
                                        d="M33.8 32.2C31.2 35.1 29.3 39.7 29.3 46.7V465.3C29.3 472.3 31.2 476.9 33.8 479.8L35 481L276.6 239.4V238.6L33.8 32.2Z"
                                        fill="#00F076" />
                                    <path
                                        d="M362.6 325.3L276.6 239.4V238.6L362.8 152.4L364.7 153.5L466.7 211.3C495.9 228.1 495.9 249.9 466.7 266.8L362.9 324.4L362.6 325.3Z"
                                        fill="#00D0FF" />
                                    <path
                                        d="M362.8 324.4L276.6 238.6L33.8 479.8C42.8 489.7 58.2 490.9 76.4 480.7L362.8 324.4Z"
                                        fill="#FFCE00" />
                                    <path
                                        d="M362.8 152.4L76.4 310.5C58.2 300.3 42.8 301.5 33.8 311.4L276.6 552.6L362.8 466.4V152.4Z"
                                        fill="#FF3A44" />
                                </svg>
                                <span>Google Play</span>
                            </a>
                        </div>
                    </div>
                    <div
                        style="margin-top: 20px; width: 100%; max-width: 1128px; flex-shrink: 0; border-radius: 12.441px; border: 10px solid rgba(255, 255, 255, 0.14); background: #FFF; box-shadow: 0 21.772px 45.618px -41.471px rgba(63, 70, 75, 0.50), 0 26.956px 31.103px -23.846px rgba(39, 44, 48, 0.10), 0 14.515px 41.471px 0 rgba(39, 44, 48, 0.05), 0 0 0 1.037px rgba(39, 44, 48, 0.10), 0 4.147px 9.331px 0 rgba(39, 44, 48, 0.07);">
                        <div id="hero-video-wrapper"
                            style="display: flex; width: 100%; height: 100%; padding: 8px; justify-content: center; align-items: center; flex-shrink: 0; background: rgba(123, 142, 149, 0.06); overflow: hidden; position: relative; cursor: pointer;">
                            <div id="hero-thumbnail-container"
                                style="position: relative; width: 100%; height: auto; transition: all 0.3s ease;">
                                <img src="{{ Config::get('app.locale') == 'es' ? '/images/spanish_dashboard.png' : '/landlord/images/landing_page_hero_dashboard_screenshot.png' }}"
                                    alt="Tillmate Dashboard"
                                    style="width: 100%; height: auto; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: block;">
                                <div id="hero-play-button"
                                    style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(1); width: 80px; height: 80px; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 50%; display: flex; align-items: center; justify-content: center; opacity: 1; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); border: 1px solid rgba(255, 255, 255, 0.5);">
                                    <svg width="24" height="28" viewBox="0 0 24 28" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" style="margin-left: 4px;">
                                        <path
                                            d="M22.5 12.134C23.8333 12.9038 23.8333 14.8282 22.5 15.5981L3 26.8564C1.66667 27.6262 0 26.664 0 25.1253L0 2.60705C0 1.06837 1.66667 0.106122 3 0.875932L22.5 12.134Z"
                                            fill="#0064EB" />
                                    </svg>
                                </div>
                            </div>
                            <div id="hero-iframe-container" style="display: none; width: 100%; aspect-ratio: 16/9;">
                            </div>
                        </div>
                        <script>
                            (function () {
                                const wrapper = document.getElementById('hero-video-wrapper');
                                const playBtn = document.getElementById('hero-play-button');
                                const thumbContainer = document.getElementById('hero-thumbnail-container');
                                const videoContainer = document.getElementById('hero-iframe-container');

                                // Function to show/enhance blur effect when image is displayed
                                function showBlurEffect() {
                                    const gradientFade = document.getElementById('hero-gradient-fade');
                                    if (gradientFade) {
                                        gradientFade.style.opacity = '1';
                                        gradientFade.style.height = '550px';
                                        gradientFade.style.background = 'linear-gradient(180deg, transparent 0%, rgba(249, 251, 252, 0.5) 10%, rgba(249, 251, 252, 0.85) 30%, rgba(255, 255, 255, 0.95) 50%, rgba(255, 255, 255, 1) 70%, #FFFFFF 100%)';
                                        gradientFade.style.display = 'block';
                                    }
                                }

                                // Function to hide/remove blur effect when video is playing
                                function hideBlurEffect() {
                                    const gradientFade = document.getElementById('hero-gradient-fade');
                                    if (gradientFade) {
                                        gradientFade.style.opacity = '0';
                                        gradientFade.style.height = '0px';
                                        gradientFade.style.display = 'none';
                                    }
                                }

                                // Initialize: show blur effect when image is displayed (default state)
                                setTimeout(showBlurEffect, 0);

                                wrapper.addEventListener('mouseenter', () => {
                                    if (videoContainer.style.display === 'none') {
                                        playBtn.style.opacity = '1';
                                        playBtn.style.transform = 'translate(-50%, -50%) scale(1.1)';
                                    }
                                });

                                wrapper.addEventListener('mouseleave', () => {
                                    if (videoContainer.style.display === 'none') {
                                        playBtn.style.opacity = '1';
                                        playBtn.style.transform = 'translate(-50%, -50%) scale(1)';
                                    }
                                });

                                wrapper.addEventListener('click', () => {
                                    if (videoContainer.style.display === 'none') {
                                        thumbContainer.style.display = 'none';
                                        videoContainer.style.display = 'block';
                                        videoContainer.innerHTML = '<iframe width="100%" height="100%" src="https://www.youtube.com/embed/qQfab0B90e0?si=P8w_hZn9AWTE8PfV&controls=0&autoplay=1&rel=0&modestbranding=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen style="border-radius: 8px;"></iframe>';
                                        wrapper.style.cursor = 'default';
                                        // Remove blur effect when video starts playing
                                        hideBlurEffect();
                                    }
                                });
                            })();
                        </script>
                    </div>
                </div>
            </div>
        </div>
        <!-- Smooth gradient fade at bottom of hero section -->
        <div id="hero-gradient-fade"
            style="position: absolute; bottom: -50px; left: 0; right: 0; height: 550px; background: linear-gradient(180deg, transparent 0%, rgba(249, 251, 252, 0.5) 10%, rgba(249, 251, 252, 0.85) 30%, rgba(255, 255, 255, 0.95) 50%, rgba(255, 255, 255, 1) 70%, #FFFFFF 100%); pointer-events: none; z-index: 10; transition: opacity 0.5s ease, height 0.5s ease, background 0.5s ease;">
        </div>
    </section>
    <section
        style="padding-top: 100px; margin-top: -200px; position: relative; z-index: 6; background: white; display: flex; flex-direction: column; align-items: center;">
        <!-- Features Header -->
        <div
            style="width: 537px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex; margin-bottom: 80px;">
            <div
                style="padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; border-radius: 26px; outline: 1px #042F2F solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                <div
                    style="color: #042F2F; font-size: 16px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                    {{ __('landing.features_badge') }}</div>
            </div>
            <div
                style="align-self: stretch; text-align: center; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">
                {{ __('landing.features_title') }}</div>
            <div
                style="opacity: 0.75; text-align: center; color: #393939; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">
                {{ __('landing.features_subtitle') }}</div>
        </div>

        <!-- Feature Cards Grid -->
        <div
            style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: inline-flex; max-width: 1200px; margin: 0 auto;">
            <!-- First Row -->
            <div
                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 24px; display: inline-flex">
                <!-- Card 1 -->
                <div
                    style="flex: 1 1 0; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div
                        style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                        <img src="https://usetillmate.com/landlord/svgs/prevent_stock_outs.svg">
                    </div>
                    <div style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">{{ __('landing.feature_stock_title') }}</div>
                        <div style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">{{ __('landing.feature_stock_desc') }}</div>
                    </div>
                </div>
                <!-- Card 2 -->
                <div
                    style="flex: 1 1 0; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div
                        style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                        <img src="https://usetillmate.com/landlord/svgs/sell_digital_products.svg">
                    </div>
                    <div
                        style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">
                            {{ __('landing.feature_digital_title') }}</div>
                        <div
                            style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">
                            {{ __('landing.feature_digital_desc') }}</div>
                    </div>
                </div>
                <!-- Card 3 -->
                <div
                    style="flex: 1 1 0; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div
                        style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                        <img src="https://usetillmate.com/landlord/svgs/accept_payments.svg">
                    </div>
                    <div
                        style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">
                            {{ __('landing.feature_payments_title') }}</div>
                        <div
                            style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">
                            {{ __('landing.feature_payments_desc') }}</div>
                    </div>
                </div>
            </div>
            <!-- Second Row -->
            <div class="feature-cards-second-row"
                style="align-self: stretch; justify-content: center; align-items: flex-start; gap: 24px; display: flex; flex-wrap: wrap;">
                <!-- Card 4 -->
                <div class="feature-card-second-row"
                    style="width: 373px; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div
                        style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                        <img src="https://usetillmate.com/landlord/svgs/use_ai.svg">
                    </div>
                    <div style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">{{ __('landing.feature_ai_title') }}</div>
                        <div style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">{{ __('landing.feature_ai_desc') }}</div>
                    </div>
                </div>
                <!-- Card 5 -->
                <div class="feature-card-second-row"
                    style="width: 373px; padding: 40px; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: inline-flex">
                    <div
                        style="width: 120px; height: 122px; display: flex; align-items: center; justify-content: center;">
                        <img src="https://usetillmate.com/landlord/svgs/sync_quickbooks.svg">
                    </div>
                    <div
                        style="width: 270px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                        <div
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">
                            {{ __('landing.feature_quickbooks_title') }}</div>
                        <div
                            style="align-self: stretch; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">
                            {{ __('landing.feature_quickbooks_desc') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonials Section -->
        <div id="customers"
            style="width: 100%; padding-left: 0; padding-right: 0; padding-top: 100px; padding-bottom: 100px; position: relative; background: var(--Base-Color-Secondary-BG, #F9FBFC); overflow: hidden; flex-direction: column; justify-content: center; align-items: center; gap: 80px; display: inline-flex">
            <div
                style="width: 100%; max-width: 1200px; padding-left: 20px; padding-right: 20px; justify-content: space-between; align-items: center; display: inline-flex">
                <div
                    style="width: 549px; color: var(--Text-Color-Primary-Text, #111111); font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 37.40px; word-wrap: break-word">
                    {{ __('landing.testimonials_title') }}</div>
                <div
                    style="width: 464px; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">
                    {{ __('landing.testimonials_subtitle') }}</div>
            </div>

            <div class="testimonials-cards-container"
                style="width: 100%; max-width: 1200px; display: flex; flex-wrap: wrap; gap: 24px; justify-content: center; align-items: flex-start; padding-left: 20px; padding-right: 20px;">
                <!-- Card 1 -->
                <div class="testimonial-card"
                    style="width: 336px; min-height: 283.99px; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px; border: 1px #E9EBF1 solid; padding: 32px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="flex: 1; margin-bottom: 24px;">
                        <div
                            style="color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word; margin-bottom: 12px;">
                            {{ __('landing.testimonial_1_title') }}</div>
                        <div
                            style="color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                            {{ __('landing.testimonial_1_text') }}</div>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div
                                style="width: 48px; height: 48px; background: #E8E4F7; overflow: hidden; border-radius: 999px; flex-shrink: 0;">
                                <img style="width: 48px; height: 48px; object-fit: cover;"
                                    src="/images/Michelle.png" />
                            </div>
                            <div>
                                <div
                                    style="color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                                    Michelle</div>
                                <div
                                    style="color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word;">
                                    Chocolate Dreams</div>
                            </div>
                        </div>
                        <a href="https://www.youtube.com/watch?v=uSs5lvz7Bic&t=15s" target="_blank" rel="noopener noreferrer"
                            style="width: 48px; height: 48px; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-decoration: none; cursor: pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" style="flex-shrink: 0;">
                                <path
                                    d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"
                                    fill="#FF0000" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- <!-- Card 2 -->
                <div class="testimonial-card"
                    style="width: 336px; min-height: 283.99px; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px; border: 1px #E9EBF1 solid; padding: 32px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="flex: 1; margin-bottom: 24px;">
                        <div
                            style="color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word; margin-bottom: 12px;">
                            All-in-One Tool</div>
                        <div
                            style="color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                            Everything we need—sales, inventory, and digital products—is finally in one place.</div>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div
                                style="width: 48px; height: 48px; background: #E8E4F7; overflow: hidden; border-radius: 999px; flex-shrink: 0;">
                                <img style="width: 48px; height: 48px; object-fit: cover;"
                                    src="https://placehold.co/48x48" />
                            </div>
                            <div>
                                <div
                                    style="color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                                    Dean</div>
                                <div
                                    style="color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word;">
                                    Hardware Express</div>
                            </div>
                        </div>
                        <a href="https://www.instagram.com/mrdeanjackson/" target="_blank" rel="noopener noreferrer"
                            style="width: 48px; height: 48px; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-decoration: none; cursor: pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" style="flex-shrink: 0;">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.98-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.98-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"
                                    fill="#E4405F" />
                            </svg>
                        </a>
                    </div>
                </div>
                --}}

                <!-- Card 3 -->
                <div class="testimonial-card"
                    style="width: 336px; min-height: 283.99px; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px; border: 1px #E9EBF1 solid; padding: 32px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="flex: 1; margin-bottom: 24px;">
                        <div
                            style="color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word; margin-bottom: 12px;">
                            {{ __('landing.testimonial_3_title') }}</div>
                        <div
                            style="color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                            {{ __('landing.testimonial_3_text') }}</div>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div
                                style="width: 48px; height: 48px; background: #E8E4F7; overflow: hidden; border-radius: 999px; flex-shrink: 0;">
                                <img style="width: 48px; height: 48px; object-fit: cover;"
                                    src="/images/Karim.png" />
                            </div>
                            <div>
                                <div
                                    style="color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                                    Karim</div>
                                <div
                                    style="color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word;">
                                    AppleKings</div>
                            </div>
                        </div>
                        <a href="https://www.instagram.com/applekingsofficial" target="_blank" rel="noopener noreferrer"
                            style="width: 48px; height: 48px; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-decoration: none; cursor: pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" style="flex-shrink: 0;">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.98-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.98-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"
                                    fill="#E4405F" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- <!-- Card 4 -->
                <div class="testimonial-card"
                    style="width: 336px; min-height: 283.99px; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px; border: 1px #E9EBF1 solid; padding: 32px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="flex: 1; margin-bottom: 24px;">
                        <div
                            style="color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word; margin-bottom: 12px;">
                            Wholesale Made Simple</div>
                        <div
                            style="color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                            Reordering stock inside the app saves us hours every week.</div>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div
                                style="width: 48px; height: 48px; background: #E8E4F7; overflow: hidden; border-radius: 999px; flex-shrink: 0;">
                                <img style="width: 48px; height: 48px; object-fit: cover;"
                                    src="https://placehold.co/48x48" />
                            </div>
                            <div>
                                <div
                                    style="color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                                    Dale</div>
                                <div
                                    style="color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word;">
                                    Merchandiser</div>
                            </div>
                        </div>
                        <a href="https://www.linkedin.com/in/dale-powell-95a3173a/" target="_blank"
                            rel="noopener noreferrer"
                            style="width: 48px; height: 48px; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-decoration: none; cursor: pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" style="flex-shrink: 0;">
                                <path
                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                                    fill="#0077B5" />
                            </svg>
                        </a>
                    </div>
                </div>
                --}}

                <!-- Card 5 -->
                <div class="testimonial-card"
                    style="width: 336px; min-height: 283.99px; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px; border: 1px #E9EBF1 solid; padding: 32px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="flex: 1; margin-bottom: 24px;">
                        <div
                            style="color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word; margin-bottom: 12px;">
                            {{ __('landing.testimonial_5_title') }}</div>
                        <div
                            style="color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                            {{ __('landing.testimonial_5_text') }}</div>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div
                                style="width: 48px; height: 48px; background: #E8E4F7; overflow: hidden; border-radius: 999px; flex-shrink: 0;">
                                <img style="width: 48px; height: 48px; object-fit: cover;"
                                    src="/images/wizrepair.jpg" />
                            </div>
                            <div>
                                <div
                                    style="color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                                    Rashid</div>
                                <div
                                    style="color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word;">
                                    Wiz Repairs</div>
                            </div>
                        </div>
                        <a href="https://www.instagram.com/wizrepair" target="_blank" rel="noopener noreferrer"
                            style="width: 48px; height: 48px; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-decoration: none; cursor: pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" style="flex-shrink: 0;">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.98-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.98-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"
                                    fill="#E4405F" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- <!-- Card 6 -->
                <div class="testimonial-card"
                    style="width: 336px; min-height: 283.99px; background: white; box-shadow: 0px 0px 0px 4px white; overflow: hidden; border-radius: 12px; border: 1px #E9EBF1 solid; padding: 32px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="flex: 1; margin-bottom: 24px;">
                        <div
                            style="color: #060B13; font-size: 16.17px; font-family: Poppins; font-weight: 500; word-wrap: break-word; margin-bottom: 12px;">
                            Helpful AI Assistant</div>
                        <div
                            style="color: #363D4F; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                            Tilly gives smart reminders that actually improve how we run the business.</div>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div
                                style="width: 48px; height: 48px; background: #E8E4F7; overflow: hidden; border-radius: 999px; flex-shrink: 0;">
                                <img style="width: 48px; height: 48px; object-fit: cover;"
                                    src="https://placehold.co/48x48" />
                            </div>
                            <div>
                                <div
                                    style="color: #060B13; font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 23.80px; word-wrap: break-word;">
                                    Matthew Lewis</div>
                                <div
                                    style="color: #6E51E0; font-size: 12px; font-family: Poppins; font-weight: 500; letter-spacing: 0.01px; word-wrap: break-word;">
                                    Lewis Farms</div>
                            </div>
                        </div>
                        <a href="https://www.instagram.com/sirlewisfarm_ja/" target="_blank" rel="noopener noreferrer"
                            style="width: 48px; height: 48px; background: white; overflow: hidden; border-radius: 99px; border: 1px #E9EBF1 solid; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-decoration: none; cursor: pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" style="flex-shrink: 0;">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.98-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.98-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"
                                    fill="#E4405F" />
                            </svg>
                        </a>
                    </div>
                </div>
                --}}
            </div>

            <div
                style="z-index:100; padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                <div
                    style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                    Follow us on Social Media</div>
            </div>
        </div>
    </section>

    <!-- Features Deep-dives Section -->
    <section id="product"
        style="align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 100px; padding-bottom: 100px; background: white; overflow: hidden;">
        <div
            style="max-width: 1440px; margin: 0 auto; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 80px; display: flex">
            <div class="features-deepdive-title"
                style="display: flex; width: 1240px; justify-content: center; align-items: center; margin: 0 auto;">
                <div
                    style="color: var(--Text-Color-Primary-Text, #111); font-family: Poppins; font-size: 34px; font-style: normal; font-weight: 500; line-height: 110%; letter-spacing: -0.68px; word-wrap: break-word">
                    {{ __('landing.deepdives_title') }}</div>
            </div>

            <div
                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex">
                <!-- Left side - Accordion Items -->
                <div
                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">

                    <!-- Point-of-Sale (Expanded by default) -->
                    <div class="feature-accordion-item active" data-feature="pos"
                        style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div
                            style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div
                                style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px; word-wrap: break-word">
                                {{ __('landing.deepdive_pos') }}</div>
                            <div class="feature-icon"
                                style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" opacity="0.8" />
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path opacity="0.8"
                                        d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z"
                                        fill="#0064EB" />
                                </svg>
                            </div>
                        </div>

                        <div class="feature-content"
                            style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_pos_fast_checkout') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_pos_discounts') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_pos_customer_profiles') }}</div>
                                    </div>
                                </div>
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_pos_offline') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_pos_roles') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_pos_cash_drawer') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div
                                style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">{{ __('landing.outcome_label') }}</span><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> {{ __('landing.deepdive_pos_outcome') }}</span></div>
                            </div>
                        </div>

                        <!-- Mobile Image Container -->
                        <div class="feature-mobile-image" data-feature="pos"
                            style="display: none; width: 100%; height: 400px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; margin-top: 24px;">
                            <img src="{{url('/')}}/landlord/images/features_deepdive_pos.jpg" alt="Point-of-Sale"
                                style="width: 100%; height: 100%; object-fit: cover;">
                            <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->
                            <!-- <div class="feature-overlay" data-feature="pos" style="position: absolute; top: 40px; left: 20px; right: 20px; z-index: 10; opacity: 1;">
                                <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 34px; word-wrap: break-word">Point-of-Sale</div>
                                    <div style="color: #9A9A9A; font-size: 18px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">An intuitive checkout built to handle real-world retail.</div>
                                </div>
                            </div> -->
                        </div>
                    </div>

                    <!-- Payments -->
                    <div class="feature-accordion-item" data-feature="payments"
                        style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div
                            style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div
                                style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">
                                {{ __('landing.deepdive_payments') }}</div>
                            <div class="feature-icon"
                                style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" opacity="0.8" />
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8"
                                        d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z"
                                        fill="#0064EB" />
                                </svg>
                            </div>
                        </div>

                        <div class="feature-content"
                            style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_payments_card') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_payments_qr') }}</div>
                                    </div>
                                </div>
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_payments_tap') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_payments_settlement') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div
                                style="align-self: stretch; color: #969696; font-size: 16px; font-family: Poppins; font-weight: 400;">
                                {{ __('landing.deepdive_payments_desc') }}</div>
                        </div>

                        <!-- Mobile Image Container -->
                        <div class="feature-mobile-image" data-feature="payments"
                            style="display: none; width: 100%; height: 400px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; margin-top: 24px;">
                            <img src="{{url('/')}}/landlord/images/features_deepdive_payments.jpg" alt="Payments"
                                style="width: 100%; height: 100%; object-fit: cover;">
                            <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->
                            <!-- <div class="feature-overlay" data-feature="payments" style="position: absolute; top: 40px; left: 20px; right: 20px; z-index: 10; opacity: 1;">
                                <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 34px; word-wrap: break-word">Payments</div>
                                    <div style="color: #9A9A9A; font-size: 18px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Accept payments anywhere—fast and secure.</div>
                                </div>
                            </div> -->
                        </div>
                    </div>

                    <!-- Digital Products Marketplace -->
                    <div class="feature-accordion-item" data-feature="digital-products"
                        style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div
                            style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div
                                style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">
                                {{ __('landing.deepdive_digital') }}</div>
                            <div class="feature-icon"
                                style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" opacity="0.8" />
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8"
                                        d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z"
                                        fill="#0064EB" />
                                </svg>
                            </div>
                        </div>

                        <div class="feature-content"
                            style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div
                                style="align-self: stretch; color: #111111; font-size: 16px; font-family: Poppins; font-weight: 400;">
                                {{ __('landing.deepdive_digital_intro') }}</div>
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_digital_topups') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_digital_stock') }}</div>
                                    </div>
                                </div>
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_digital_delivery') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_digital_commission') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div
                                style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">{{ __('landing.outcome_label') }}</span><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> {{ __('landing.deepdive_digital_outcome') }}</span></div>
                            </div>
                        </div>

                        <!-- Mobile Image Container -->
                        <div class="feature-mobile-image" data-feature="digital-products"
                            style="display: none; width: 100%; height: 400px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; margin-top: 24px;">
                            <img src="{{url('/')}}/landlord/images/features_deepdive_digital_products_marketplace.jpg"
                                alt="Digital Products Marketplace"
                                style="width: 100%; height: 100%; object-fit: cover;">
                            <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->
                            <!-- <div class="feature-overlay" data-feature="digital-products" style="position: absolute; top: 40px; left: 20px; right: 20px; z-index: 10; opacity: 1;">
                                <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 34px; word-wrap: break-word">Digital Products Marketplace</div>
                                    <div style="color: #9A9A9A; font-size: 18px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Unlock instant access to a massive digital catalog.</div>
                                </div>
                            </div> -->
                        </div>
                    </div>

                    <!-- Inventory Intelligence -->
                    <div class="feature-accordion-item" data-feature="inventory"
                        style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div
                            style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div
                                style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">
                                {{ __('landing.deepdive_inventory') }}</div>
                            <div class="feature-icon"
                                style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" opacity="0.8" />
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8"
                                        d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z"
                                        fill="#0064EB" />
                                </svg>
                            </div>
                        </div>

                        <div class="feature-content"
                            style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_inventory_tracking') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_inventory_purchase') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_inventory_expiry') }}</div>
                                    </div>
                                </div>
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_inventory_price') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_inventory_cogs') }}</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            {{ __('landing.deepdive_inventory_reorder') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div
                                style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">{{ __('landing.outcome_label') }}</span><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;"> {{ __('landing.deepdive_inventory_outcome') }}</span></div>
                            </div>
                        </div>

                        <!-- Mobile Image Container -->
                        <div class="feature-mobile-image" data-feature="inventory"
                            style="display: none; width: 100%; height: 400px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; margin-top: 24px;">
                            <img src="{{url('/')}}/landlord/images/features_deepdive_inventory_intelligence.jpg"
                                alt="Inventory Intelligence" style="width: 100%; height: 100%; object-fit: cover;">
                            <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->
                            <!-- <div class="feature-overlay" data-feature="inventory" style="position: absolute; top: 40px; left: 20px; right: 20px; z-index: 10; opacity: 1;">
                                <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 34px; word-wrap: break-word">Inventory Intelligence</div>
                                    <div style="color: #9A9A9A; font-size: 18px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Stay stocked and cut losses with smart inventory tracking.</div>
                                </div>
                            </div> -->
                        </div>
                    </div>

                    @if(false){{-- Commented out: AI Assistant — Tilly --}}
                        <!-- AI Assistant — Tilly -->
                        <div class="feature-accordion-item" data-feature="tilly"
                            style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                            <div
                                style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                                <div
                                    style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">
                                    AI Assistant — Tilly</div>
                                <div class="feature-icon"
                                    style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                    <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none"
                                        style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                        <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" opacity="0.8" />
                                    </svg>
                                    <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none"
                                        style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                        <path opacity="0.8"
                                            d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z"
                                            fill="#0064EB" />
                                    </svg>
                                </div>
                            </div>

                            <div class="feature-content"
                                style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                                <div
                                    style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Sales coaching</div>
                                        </div>
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Growth insights</div>
                                        </div>
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                No-code campaigns</div>
                                        </div>
                                    </div>
                                    <div
                                        style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Visual + voice input</div>
                                        </div>
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Reporting</div>
                                        </div>
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Training + onboarding</div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                    <div style="flex: 1 1 0"><span
                                            style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span
                                            style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;">
                                            An AI partner that grows your business without replacing your team.</span></div>
                                </div>
                            </div>

                            <!-- Mobile Image Container -->
                            <div class="feature-mobile-image" data-feature="tilly"
                                style="display: none; width: 100%; height: 400px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; margin-top: 24px;">
                                <img src="{{url('/')}}/landlord/images/features_deepdive_tilly.jpg"
                                    alt="AI Assistant — Tilly" style="width: 100%; height: 100%; object-fit: cover;">
                                <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->
                                <!-- <div class="feature-overlay" data-feature="tilly" style="position: absolute; top: 40px; left: 20px; right: 20px; z-index: 10; opacity: 1;">
                                    <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <div style="color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 34px; word-wrap: break-word">AI Assistant — Tilly</div>
                                        <div style="color: #9A9A9A; font-size: 18px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Let AI guide smarter, faster business moves.</div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    @endif

                    <!-- Staff & Permissions -->
                    <div class="feature-accordion-item" data-feature="staff"
                        style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div
                            style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div
                                style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">
                                Staff & Permissions</div>
                            <div class="feature-icon"
                                style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" opacity="0.8" />
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8"
                                        d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z"
                                        fill="#0064EB" />
                                </svg>
                            </div>
                        </div>

                        <div class="feature-content"
                            style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Granular role controls</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Clock-in + commission tracking</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Activity logs</div>
                                    </div>
                                </div>
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Pin + biometrics security</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Personal staff performance stats</div>
                                    </div>
                                </div>
                            </div>
                            <div
                                style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;">
                                        Run your team with trust, transparency, and accountability.</span></div>
                            </div>
                        </div>

                        <!-- Mobile Image Container -->
                        <div class="feature-mobile-image" data-feature="staff"
                            style="display: none; width: 100%; height: 400px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; margin-top: 24px;">
                            <img src="{{url('/')}}/landlord/images/features_deepdive_staff.jpg"
                                alt="Staff & Permissions" style="width: 100%; height: 100%; object-fit: cover;">
                            <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->
                            <div class="feature-overlay" data-feature="staff"
                                style="position: absolute; top: 40px; left: 20px; right: 20px; z-index: 10; opacity: 1;">
                                <div
                                    style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <!-- <div
                                            style="color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 34px; word-wrap: break-word">
                                            Staff & Permissions</div> -->
                                    <div
                                        style="color: #9A9A9A; font-size: 18px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">
                                        Manage your team with granular controls.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reporting & Insights -->
                    <div class="feature-accordion-item" data-feature="reporting"
                        style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                        <div
                            style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                            <div
                                style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">
                                Reporting & Insights</div>
                            <div class="feature-icon"
                                style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                    <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" opacity="0.8" />
                                </svg>
                                <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 22 22" fill="none"
                                    style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                    <path opacity="0.8"
                                        d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z"
                                        fill="#0064EB" />
                                </svg>
                            </div>
                        </div>

                        <div class="feature-content"
                            style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Sales + tax breakdowns</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Top performing products</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Hour-by-hour breakdown</div>
                                    </div>
                                </div>
                                <div
                                    style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Payment method analytics</div>
                                    </div>
                                    <div
                                        style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                        <div
                                            style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div
                                            style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                            Export CSV for taxes/accounting</div>
                                    </div>
                                </div>
                            </div>
                            <div
                                style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                <div style="flex: 1 1 0"><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span
                                        style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;">
                                        Real data. Real decisions. Real growth.</span></div>
                            </div>
                        </div>

                        <!-- Mobile Image Container -->
                        <div class="feature-mobile-image" data-feature="reporting"
                            style="display: none; width: 100%; height: 400px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; margin-top: 24px;">
                            <img src="{{url('/')}}/landlord/images/features_deepdive_reporting.jpg"
                                alt="Reporting & Insights" style="width: 100%; height: 100%; object-fit: cover;">
                            <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->
                            <!-- <div class="feature-overlay" data-feature="reporting" style="position: absolute; top: 40px; left: 20px; right: 20px; z-index: 10; opacity: 1;">
                                <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div style="color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 34px; word-wrap: break-word">Reporting & Insights</div>
                                    <div style="color: #9A9A9A; font-size: 18px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Track smarter with real-time analytics.</div>
                                </div>
                            </div> -->
                        </div>
                    </div>

                    @if(false){{-- Commented out: Accounting Sync — QuickBooks --}}
                        <!-- Accounting Sync — QuickBooks -->
                        <div class="feature-accordion-item" data-feature="quickbooks"
                            style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                            <div
                                style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                                <div
                                    style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">
                                    Accounting Sync — QuickBooks</div>
                                <div class="feature-icon"
                                    style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                    <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none"
                                        style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                        <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" opacity="0.8" />
                                    </svg>
                                    <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none"
                                        style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                        <path opacity="0.8"
                                            d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z"
                                            fill="#0064EB" />
                                    </svg>
                                </div>
                            </div>

                            <div class="feature-content"
                                style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                                <div
                                    style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Direct QuickBooks Online integration</div>
                                        </div>
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Auto-sync sales, expenses & taxes</div>
                                        </div>
                                    </div>
                                    <div
                                        style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Tax-ready in real-time</div>
                                        </div>
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Reduce bookkeeping costs</div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                    <div style="flex: 1 1 0"><span
                                            style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span
                                            style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;">
                                            Stop double-entering your sales. Tax prep is done for you.</span></div>
                                </div>
                            </div>

                            <!-- Mobile Image Container -->
                            <div class="feature-mobile-image" data-feature="quickbooks"
                                style="display: none; width: 100%; height: 400px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; margin-top: 24px;">
                                <img src="{{url('/')}}/landlord/images/features_deepdive_quickbooks.png"
                                    alt="Accounting Sync — QuickBooks"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                                <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->
                                <!-- <div class="feature-overlay" data-feature="quickbooks" style="position: absolute; top: 40px; left: 20px; right: 20px; z-index: 10; opacity: 1;">
                                    <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <div style="color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 34px; word-wrap: break-word">Accounting Sync — QuickBooks</div>
                                        <div style="color: #9A9A9A; font-size: 18px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Keep books clean with automatic syncing.</div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    @endif

                    @if(false){{-- Commented out: Wholesale Marketplace (Beta) --}}
                        <!-- Wholesale Marketplace (Beta) -->
                        <div class="feature-accordion-item" data-feature="wholesale"
                            style="align-self: stretch; padding: 24px; background: white; border-radius: 12px; outline: 1px #EEEEEE solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; cursor: pointer; transition: all 0.3s ease;">
                            <div
                                style="align-self: stretch; justify-content: space-between; align-items: center; display: flex">
                                <div
                                    style="flex: 1 1 0; color: #021A3A; font-size: 20px; font-family: Poppins; font-weight: 500; text-transform: capitalize; line-height: 36px;">
                                    Wholesale Marketplace (Beta)</div>
                                <div class="feature-icon"
                                    style="width: 22px; height: 22px; position: relative; flex-shrink: 0;">
                                    <svg class="icon-plus" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none"
                                        style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 1;">
                                        <path d="M11 5V17M5 11H17" stroke="#0064EB" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" opacity="0.8" />
                                    </svg>
                                    <svg class="icon-cross" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none"
                                        style="position: absolute; top: 0; left: 0; transition: opacity 0.3s ease; opacity: 0;">
                                        <path opacity="0.8"
                                            d="M3.22178 3.22182L11 8.8L18.7781 3.22182L13.2 11L18.7781 18.7782L11 13.2L3.22178 18.7782L8.79996 11L3.22178 3.22182Z"
                                            fill="#0064EB" />
                                    </svg>
                                </div>
                            </div>

                            <div class="feature-content"
                                style="align-self: stretch; display: flex; flex-direction: column; gap: 24px;">
                                <div
                                    style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Browse 20,000+ wholesale brands</div>
                                        </div>
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Order directly in Till</div>
                                        </div>
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Auto-sync new products to inventory</div>
                                        </div>
                                    </div>
                                    <div
                                        style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Pay 60 days later</div>
                                        </div>
                                        <div
                                            style="padding: 4px 8px; background: white; border-radius: 8px; justify-content: flex-start; align-items: flex-start; gap: 7px; display: flex">
                                            <div
                                                style="width: 20px; height: 20px; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg width="10" height="7" viewBox="0 0 10 7" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div
                                                style="opacity: 0.75; color: #0F0F0F; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 17.60px;">
                                                Better pricing on trending products</div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    style="align-self: stretch; padding: 8px 16px; background: #EDF7F5; border-radius: 50px; justify-content: center; align-items: center; gap: 4px; display: flex">
                                    <div style="flex: 1 1 0"><span
                                            style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 600;">Outcome:</span><span
                                            style="color: #345850; font-size: 18px; font-family: Poppins; font-weight: 400;">
                                            Fresher catalog. Better margins. Zero upfront risk.</span></div>
                                </div>
                            </div>

                            <!-- Mobile Image Container -->
                            <div class="feature-mobile-image" data-feature="wholesale"
                                style="display: none; width: 100%; height: 400px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; margin-top: 24px;">
                                <img src="{{url('/')}}/landlord/images/features_deepdive_wholesale.jpg"
                                    alt="Wholesale Marketplace" style="width: 100%; height: 100%; object-fit: cover;">
                                <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->
                                <!-- <div class="feature-overlay" data-feature="wholesale" style="position: absolute; top: 40px; left: 20px; right: 20px; z-index: 10; opacity: 1;">
                                    <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                        <div style="color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 34px; word-wrap: break-word">Wholesale Marketplace</div>
                                        <div style="color: #9A9A9A; font-size: 18px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">Reordering stock inside the app saves us hours every week.</div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    @endif

                </div>

                <!-- Right side - Feature Image -->
                <div id="feature-image-container"
                    style="width: 580px; height: 1028px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 20px; border: 10px solid rgba(255, 255, 255, 0.14); box-shadow: 0 26.956px 31.103px -23.846px rgba(39, 44, 48, 0.10), 0 14.515px 41.471px 0 rgba(39, 44, 48, 0.05), 0 0 0 1.037px rgba(39, 44, 48, 0.10), 0 4.147px 9.331px 0 rgba(39, 44, 48, 0.07);">
                    <img id="feature-image" src="{{url('/')}}/landlord/images/features_deepdive_pos.jpg"
                        alt="Point-of-Sale"
                        style="width: 100%; height: 100%; object-fit: cover; transition: opacity 0.3s ease;">

                    <!-- Gradient Overlay -->
                    <!-- <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(180deg, #F8FBFC 16.36%, rgba(248, 251, 252, 0.00) 100%); pointer-events: none; z-index: 1;"></div> -->

                    <!-- Text Overlays for Each Feature -->
                    <!-- Point-of-Sale -->
                    <!-- <div class="feature-overlay" data-feature="pos" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 1;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Point-of-Sale</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">An intuitive checkout built to handle real-world retail.</div>
                        </div>
                    </div> -->

                    <!-- Payments -->
                    <div class="feature-overlay" data-feature="payments"
                        style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div
                            style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: inline-flex">
                            <!-- <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
                                <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Payments</div>
                                <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Accept payments anywhere—fast and secure.</div>
                            </div> -->
                            <!-- <div style="padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; background: linear-gradient(90deg, #185953 0%, #708729 82%, #A7D711 100%); border-radius: 26px; outline: 4px #DCE4F0 solid; backdrop-filter: blur(6.95px); justify-content: center; align-items: flex-start; gap: 10px; display: inline-flex"> -->
                            <!-- <div style="color: white; font-size: 14px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Supports 24+ markets across Central America + the Caribbean</div> -->
                            <!-- </div> -->
                        </div>
                    </div>

                    <!-- Digital Products Marketplace -->
                    <!-- <div class="feature-overlay" data-feature="digital-products" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Digital Products Marketplace</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Unlock new profit streams — no inventory required.</div>
                        </div>
                    </div> -->

                    <!-- Inventory Intelligence -->
                    <div class="feature-overlay" data-feature="inventory"
                        style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <!-- <div
                            style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div
                                style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">
                                Inventory Intelligence</div>
                            <div
                                style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">
                                Keep shelves productive and costs tight.</div>
                        </div>
                    </div>

                    <!-- AI Assistant — Tilly -->
                    <!-- <div class="feature-overlay" data-feature="tilly" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">AI Assistant — Tilly</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Your everyday business co-pilot</div>
                        </div>
                    </div> -->

                    <!-- Staff & Permissions -->
                    <div class="feature-overlay" data-feature="staff"
                        style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div
                            style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <!-- <div
                                style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">
                                Staff & Permissions</div>
                        </div> -->
                    </div>

                    <!-- Reporting & Insights -->
                    <!-- <div class="feature-overlay" data-feature="reporting" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Reporting & Insights</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Clear answers in seconds.</div>
                        </div>
                    </div> -->

                    <!-- Accounting Sync — QuickBooks -->
                    <!-- <div class="feature-overlay" data-feature="quickbooks" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Accounting Sync — QuickBooks</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Automated accounting that just works.</div>
                        </div>
                    </div> -->

                    <!-- Wholesale Marketplace (Beta) -->
                    <!-- <div class="feature-overlay" data-feature="wholesale" style="position: absolute; top: 90px; left: 40px; right: 40px; z-index: 10; transition: opacity 0.3s ease; opacity: 0;">
                        <div style="width: 500px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                            <div style="align-self: stretch; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">Wholesale Marketplace (Beta)</div>
                            <div style="align-self: stretch; color: #9A9A9A; font-size: 28px; font-family: Instrument Sans; font-weight: 400; line-height: 36.12px; word-wrap: break-word">Source goods and reorder directly from approved suppliers.</div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
    <!-- End Features Deep-dives Section -->

    <!-- Integration Section -->
    <section id="integrations"
        style="width: 100%; height: 589px; position: relative; background: #F9FBFC; overflow: hidden;">
        <!-- Background gradient circles -->
        <div class="integration-gradient-bg"
            style="width: 1896.34px; height: 832.28px; left: calc(50% - 948.17px); top: -316px; position: absolute;">
            <div
                style="width: 1896.34px; height: 832.28px; left: 0px; top: 0px; position: absolute; background: radial-gradient(ellipse 50.00% 50.00% at 50.00% 50.00%, white 0%, rgba(255, 255, 255, 0) 91%)">
            </div>
            <div
                style="width: 1896.34px; height: 1896.34px; left: 0px; top: -532.03px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px">
            </div>
            <div
                style="width: 1632.96px; height: 1632.96px; left: 131.69px; top: -400.34px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px">
            </div>
            <div
                style="width: 1369.58px; height: 1369.58px; left: 263.38px; top: -268.65px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px">
            </div>
            <div
                style="width: 1106.20px; height: 1106.20px; left: 395.07px; top: -136.96px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px">
            </div>
            <div
                style="width: 842.82px; height: 842.82px; left: 526.76px; top: -5.27px; position: absolute; background: #F6F6F8; box-shadow: 0px 6.085832118988037px 17.164234161376953px rgba(51, 37, 87, 0.03); border-radius: 9999px">
            </div>
        </div>

        <!-- Header Container -->
        <div class="integration-header-container"
            style="width: 533px; left: calc(50% - 266.5px); top: 100.28px; position: absolute; flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex">
            <div
                style="align-self: stretch; text-align: center; color: var(--Text-Color-Primary-Text, #111111); font-size: 50px; font-family: Poppins; font-weight: 500; line-height: 55px; word-wrap: break-word">
                {!! __('landing.integrations_title_1') !!}<br />{!! __('landing.integrations_title_2') !!}</div>
            <div
                style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">
                {{ __('landing.integrations_desc') }}</div>
        </div>

        <!-- Integration Icons - Centered Container: PrepayNation, PowerTranz, QuickBooks -->
        <div class="integration-logos-container"
            style="left: 50%; top: 411.72px; position: absolute; transform: translateX(-50%); display: flex; gap: 40px; align-items: center; justify-content: center; flex-wrap: wrap;">
            <!-- PrepayNation Logo -->
            <div
                style="width: 160px; height: 160px; padding: 16px; background: transparent; overflow: hidden; justify-content: center; align-items: center; display: inline-flex">
                <img style="width: 100%; height: 100%; object-fit: contain;"
                    src="{{ url('/') }}/images/integrations/prepaynation_logo.png" alt="PrepayNation" />
            </div>

            <!-- PowerTranz Logo -->
            <div
                style="width: 160px; height: 160px; padding: 16px; background: transparent; overflow: hidden; justify-content: center; align-items: center; display: inline-flex">
                <img style="width: 100%; height: 100%; object-fit: contain;"
                    src="{{ url('/') }}/images/integrations/powertranz_logo.png" alt="PowerTranz" />
            </div>

            <!-- QuickBooks Logo -->
            <div
                style="width: 160px; height: 160px; padding: 16px; background: transparent; overflow: hidden; justify-content: center; align-items: center; display: inline-flex">
                <img style="width: 100%; height: 100%; object-fit: contain;"
                    src="{{ url('/') }}/images/integrations/quickbooks_logo.png" alt="QuickBooks" />
            </div>
        </div>
    </section>
    <!-- End Integration Section -->

    <!-- Get Started in Minutes Section -->
    <section class="get-started-section"
        style="width:100%; align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 100px; padding-bottom: 100px; background: white; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: center; gap: 69px; display: inline-flex">
        <div class="get-started-header"
            style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
            <div
                style="align-self: stretch; text-align: center; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">
                {{ __('landing.get_started_title') }}</div>
            <div class="get-started-description"
                style="width: 756px; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">
                {{ __('landing.get_started_desc') }}</div>
        </div>

        <div class="get-started-cards-container"
            style="align-self: stretch; justify-content: flex-start; align-items: stretch; display: flex; flex-direction: row;">
            <!-- Step 1: Create Account -->
            <div class="get-started-card"
                style="flex: 1 1 0; background: #F9FBFC; overflow: hidden; border-radius: 24px; outline: 1px #E1E1E1 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                <div
                    style="flex: 1 1 auto; align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 40px; padding-bottom: 40px; box-shadow: 0px 1px 3px rgba(47, 43, 67, 0.10); overflow: hidden; flex-direction: column; justify-content: flex-end; align-items: flex-start; gap: 24px; display: flex">
                    <div
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                        <div
                            style="align-self: stretch; color: var(--Text-Color-Primary-Text, #111111); font-size: 32px; font-family: Poppins; font-weight: 500; line-height: 35.20px; word-wrap: break-word">
                            {{ __('landing.step_1_title') }}</div>
                        <div
                            style="align-self: stretch; height: 36px; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.step_1_desc') }}</div>
                    </div>
                    <div style="align-self: stretch; height: 168px; position: relative">
                        <div
                            style="padding: 20px; left: 47px; top: 10.72px; position: absolute; background: white; box-shadow: 0px 0px 30.54693031311035px 33.61151123046875px rgba(75.94, 127.96, 152.07, 0.07); border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex">
                            <div
                                style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                                <div
                                    style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                                    <div
                                        style="width: 39px; height: 39px; position: relative; overflow: hidden; border-radius: 50px">
                                        <div style="width: 39px; height: 39px; left: 0px; top: 0px; position: absolute">
                                            <div
                                                style="width: 39px; height: 39px; left: 0px; top: 0px; position: absolute; background: #E8F0F3">
                                            </div>
                                            <div
                                                style="width: 22.50px; height: 22.50px; left: 8.50px; top: 8px; position: absolute">
                                                <div
                                                    style="width: 16.88px; height: 16.88px; left: 2.81px; top: 2.81px; position: absolute; border-radius: 9999px; outline: 1.50px #6F97AC solid; outline-offset: -0.75px">
                                                </div>
                                                <div
                                                    style="width: 7.50px; height: 1.25px; left: 7.50px; top: 13.75px; position: absolute; outline: 1.50px #6F97AC solid; outline-offset: -0.75px">
                                                </div>
                                                <div
                                                    style="width: 4.22px; height: 4.22px; left: 9.14px; top: 7.50px; position: absolute; border-radius: 9999px; outline: 1.50px #6F97AC solid; outline-offset: -0.75px">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="width: 203px; height: 19px; position: relative; overflow: hidden">
                                        <div
                                            style="width: 180px; height: 19px; left: 11.50px; top: 0px; position: absolute; background: #E8F0F3; border-radius: 25px">
                                        </div>
                                    </div>
                                </div>
                                <div style="width: 203px; height: 24px; position: relative; overflow: hidden">
                                    <div
                                        style="width: 135px; height: 6.50px; left: 34px; top: 4px; position: absolute; background: #E8F0F3; border-radius: 25px">
                                    </div>
                                    <div
                                        style="width: 115px; height: 6.50px; left: 44px; top: 13.50px; position: absolute; background: #E8F0F3; border-radius: 25px">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            style="width: 143px; height: 167px; left: 26px; top: 0.72px; position: absolute; background: linear-gradient(270deg, rgba(0, 100, 235, 0.16) 0%, rgba(249, 251, 252, 0) 100%); border-right: 2px #0064EB solid">
                        </div>
                    </div>
                </div>
                <div
                    style="align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; background: #F1F6F8; justify-content: flex-start; align-items: flex-start; gap: 162px; display: inline-flex">
                    <div
                        style="padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; background: white; overflow: hidden; border-radius: 50px; justify-content: center; align-items: center; gap: 7px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M9.55006 15.15L18.0251 6.675C18.2251 6.475 18.4584 6.375 18.7251 6.375C18.9917 6.375 19.2251 6.475 19.4251 6.675C19.6251 6.875 19.7251 7.11267 19.7251 7.388C19.7251 7.66333 19.6251 7.90067 19.4251 8.1L10.2501 17.3C10.0501 17.5 9.81673 17.6 9.55006 17.6C9.28339 17.6 9.05006 17.5 8.85006 17.3L4.55006 13C4.35006 12.8 4.25406 12.5627 4.26206 12.288C4.27006 12.0133 4.37439 11.7757 4.57506 11.575C4.77572 11.3743 5.01339 11.2743 5.28806 11.275C5.56272 11.2757 5.80006 11.3757 6.00006 11.575L9.55006 15.15Z"
                                fill="#696A6A" />
                        </svg>
                        <div
                            style="opacity: 0.75; color: black; font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.step_1_label') }}</div>
                    </div>
                </div>
            </div>

            <!-- Arrow Connector 1 -->
            <div class="get-started-arrow"
                style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; align-self: center; z-index: 10; margin-left: -10px; margin-right: -10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                    <rect width="42" height="42" rx="21" fill="#6F97AC" />
                    <path d="M14 21H28M28 21L21 14M28 21L21 28" stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>

            <!-- Step 2: Configure Shop -->
            <div class="get-started-card"
                style="flex: 1 1 0; background: #F9FBFC; overflow: hidden; border-radius: 24px; outline: 1px #E1E1E1 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                <div
                    style="flex: 1 1 auto; align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 40px; padding-bottom: 40px; box-shadow: 0px 1px 3px rgba(47, 43, 67, 0.10); overflow: hidden; flex-direction: column; justify-content: flex-end; align-items: flex-start; gap: 24px; display: flex">
                    <div
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                        <div
                            style="align-self: stretch; color: var(--Text-Color-Primary-Text, #111111); font-size: 32px; font-family: Poppins; font-weight: 500; line-height: 35.20px; word-wrap: break-word">
                            {{ __('landing.step_2_title') }}</div>
                        <div
                            style="align-self: stretch; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.step_2_desc') }}</div>
                    </div>
                    <div style="align-self: stretch; height: 168px; position: relative">
                        <div
                            style="width: 256.44px; padding: 14.06px; left: 44.45px; top: 76.27px; position: absolute; background: white; box-shadow: 0px 0px 30.54693031311035px 33.61151123046875px rgba(75.94, 127.96, 152.07, 0.07); overflow: hidden; border-radius: 14.06px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 14.06px; display: inline-flex">
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 10.54px; display: inline-flex">
                                <div
                                    style="justify-content: flex-start; align-items: flex-start; gap: 10.54px; display: flex">
                                    <div
                                        style="width: 35.15px; height: 35.15px; position: relative; overflow: hidden; border-radius: 5.27px">
                                        <div
                                            style="width: 35.15px; height: 35.15px; left: -0.06px; top: 0.98px; position: absolute; background: #E8F0F3; border-radius: 43.94px">
                                        </div>
                                    </div>
                                    <div
                                        style="width: 112.27px; align-self: stretch; flex-direction: column; justify-content: center; align-items: flex-start; gap: 3.51px; display: inline-flex">
                                        <div
                                            style="width: 152.90px; height: 14.06px; position: relative; overflow: hidden">
                                            <div
                                                style="width: 105.18px; height: 9.45px; left: -0.06px; top: 3.51px; position: absolute; background: #E8F0F3; border-radius: 3.51px">
                                            </div>
                                        </div>
                                        <div
                                            style="width: 113.36px; height: 14.06px; position: relative; overflow: hidden">
                                            <div
                                                style="width: 78px; height: 8.27px; left: -0.06px; top: 3.67px; position: absolute; background: #E8F0F3; border-radius: 3.51px">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            style="width: 291.89px; padding: 15.82px; left: 22px; top: 29px; position: absolute; background: white; box-shadow: 0px 6.920017242431641px 12.851459503173828px rgba(0, 0, 0, 0.07); overflow: hidden; border-radius: 15.82px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 15.82px; display: inline-flex">
                            <div
                                style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                                <div
                                    style="justify-content: flex-start; align-items: flex-start; gap: 11.86px; display: flex">
                                    <div
                                        style="width: 39.54px; height: 39.54px; position: relative; overflow: hidden; border-radius: 5.93px">
                                        <div
                                            style="width: 39.54px; height: 39.54px; left: 0px; top: 0.49px; position: absolute; background: #E8F0F3; border-radius: 49.43px">
                                        </div>
                                    </div>
                                    <div
                                        style="align-self: stretch; flex-direction: column; justify-content: center; align-items: flex-start; gap: 3.95px; display: inline-flex">
                                        <div
                                            style="width: 113.45px; height: 15.36px; position: relative; overflow: hidden">
                                            <div
                                                style="width: 111.08px; height: 10.64px; left: 0px; top: 2.36px; position: absolute; background: #E8F0F3; border-radius: 3.95px">
                                            </div>
                                        </div>
                                        <div
                                            style="width: 83.90px; height: 15.36px; position: relative; overflow: hidden">
                                            <div
                                                style="width: 82.72px; height: 9.45px; left: 0px; top: 2.36px; position: absolute; background: #E8F0F3; border-radius: 3.95px">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div data-property-1="Success"
                                    style="width: 24px; height: 24px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none">
                                        <g clip-path="url(#clip0_48_8775)">
                                            <path
                                                d="M11.8628 0.914551C13.0974 0.914551 13.9881 1.80558 14.5894 2.3833L14.8579 2.63721C14.9444 2.71737 15.0281 2.79268 15.1099 2.86084C15.278 3.00104 15.4019 3.08106 15.4858 3.11572H15.4868C15.554 3.14365 15.6834 3.17163 15.8931 3.18896C16.0946 3.20561 16.322 3.2096 16.5698 3.21338C17.423 3.22649 18.7025 3.21907 19.605 4.12158C20.5072 5.02417 20.4991 6.30364 20.5122 7.15674C20.516 7.40448 20.52 7.63196 20.5366 7.8335C20.5453 7.93807 20.5562 8.02262 20.5688 8.08936L20.6099 8.23877L20.6108 8.24072C20.6455 8.32483 20.7246 8.44871 20.8647 8.6167C21.001 8.78003 21.1651 8.95006 21.3433 9.13623H21.3423C21.9195 9.7378 22.811 10.6278 22.811 11.8628C22.811 13.0972 21.92 13.9872 21.3423 14.5884C21.1644 14.7742 21.002 14.9465 20.8657 15.1099C20.7254 15.2782 20.6455 15.4018 20.6108 15.4858L20.6099 15.4868C20.5819 15.554 20.554 15.6834 20.5366 15.8931C20.52 16.0946 20.516 16.322 20.5122 16.5698C20.4991 17.423 20.5075 18.7025 19.605 19.605C18.7025 20.5075 17.423 20.4991 16.5698 20.5122C16.322 20.516 16.0946 20.52 15.8931 20.5366C15.6834 20.554 15.554 20.5819 15.4868 20.6099L15.4849 20.6108C15.4008 20.6455 15.2775 20.7249 15.1099 20.8647C14.9465 21.001 14.7755 21.1651 14.5894 21.3433L14.5884 21.3423C13.9868 21.9195 13.0974 22.811 11.8628 22.811C10.6283 22.811 9.73743 21.921 9.13623 21.3433L8.86768 21.0884C8.78132 21.0083 8.69738 20.9338 8.61572 20.8657C8.44746 20.7254 8.32373 20.6455 8.23975 20.6108L8.23877 20.6099C8.17165 20.582 8.04284 20.5539 7.8335 20.5366C7.63196 20.52 7.40448 20.516 7.15674 20.5122C6.30364 20.4991 5.02417 20.5072 4.12158 19.605C3.21907 18.7025 3.22649 17.423 3.21338 16.5698C3.2096 16.322 3.20561 16.0946 3.18896 15.8931C3.17163 15.6834 3.14365 15.554 3.11572 15.4868V15.4849C3.08109 15.4008 3.00085 15.2777 2.86084 15.1099C2.79266 15.0281 2.7174 14.9443 2.63721 14.8579L2.3833 14.5894C1.80608 13.9878 0.914551 13.0977 0.914551 11.8628C0.91462 10.6278 1.80659 9.73647 2.38428 9.13525C2.56167 8.94986 2.72489 8.77878 2.86084 8.61572C3.00095 8.44763 3.08107 8.32367 3.11572 8.23975V8.23877C3.14363 8.17167 3.17163 8.04291 3.18896 7.8335C3.20562 7.63196 3.2096 7.40448 3.21338 7.15674V7.15381C3.23075 6.30622 3.21891 5.02425 4.12158 4.12158C5.02419 3.21898 6.30353 3.22649 7.15674 3.21338C7.40439 3.20961 7.63177 3.20561 7.8335 3.18896C8.04383 3.1716 8.17236 3.14408 8.23779 3.1167L8.24072 3.11572C8.32484 3.08109 8.44864 3.00105 8.6167 2.86084C8.7799 2.72468 8.95024 2.56127 9.13623 2.3833L9.37549 2.15479C9.96575 1.59751 10.7822 0.914611 11.8628 0.914551ZM15.5034 9.47803C15.4824 9.48676 15.4629 9.5 15.4468 9.51611L10.7817 14.1821L10.3804 14.5835L9.97803 14.1821L8.27881 12.4819C8.24621 12.4493 8.20187 12.4302 8.15576 12.4302C8.10967 12.4302 8.06531 12.4493 8.03271 12.4819C8.0004 12.5144 7.98203 12.5582 7.98193 12.604C7.98193 12.65 8.00024 12.6945 8.03271 12.7271L10.2573 14.9517L10.314 14.9897C10.3349 14.9984 10.3577 15.0024 10.3804 15.0024C10.4031 15.0024 10.4258 14.9984 10.4468 14.9897C10.4677 14.981 10.4864 14.9677 10.5024 14.9517H10.5034L15.6929 9.76123C15.7089 9.74517 15.7222 9.72652 15.731 9.70557C15.7397 9.68447 15.7437 9.66101 15.7437 9.63818C15.7436 9.61552 15.7396 9.59273 15.731 9.57178C15.7222 9.55082 15.7089 9.53217 15.6929 9.51611C15.6767 9.49997 15.6573 9.48676 15.6362 9.47803C15.6152 9.46938 15.5925 9.46436 15.5698 9.46436C15.5471 9.46439 15.5244 9.46933 15.5034 9.47803Z"
                                                fill="#0064EB" stroke="white" stroke-width="1.13601" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_48_8775">
                                                <rect width="23.7258" height="23.7258" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    style="align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; background: #F1F6F8; justify-content: flex-start; align-items: flex-start; gap: 162px; display: inline-flex">
                    <div
                        style="padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; background: white; overflow: hidden; border-radius: 50px; justify-content: center; align-items: center; gap: 7px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M9.55006 15.15L18.0251 6.675C18.2251 6.475 18.4584 6.375 18.7251 6.375C18.9917 6.375 19.2251 6.475 19.4251 6.675C19.6251 6.875 19.7251 7.11267 19.7251 7.388C19.7251 7.66333 19.6251 7.90067 19.4251 8.1L10.2501 17.3C10.0501 17.5 9.81673 17.6 9.55006 17.6C9.28339 17.6 9.05006 17.5 8.85006 17.3L4.55006 13C4.35006 12.8 4.25406 12.5627 4.26206 12.288C4.27006 12.0133 4.37439 11.7757 4.57506 11.575C4.77572 11.3743 5.01339 11.2743 5.28806 11.275C5.56272 11.2757 5.80006 11.3757 6.00006 11.575L9.55006 15.15Z"
                                fill="#696A6A" />
                        </svg>
                        <div
                            style="opacity: 0.75; color: black; font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.step_2_label') }}</div>
                    </div>
                </div>
            </div>

            <!-- Arrow Connector 2 -->
            <div class="get-started-arrow"
                style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; align-self: center; z-index: 10; margin-left: -10px; margin-right: -10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                    <rect width="42" height="42" rx="21" fill="#6F97AC" />
                    <path d="M14 21H28M28 21L21 14M28 21L21 28" stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>

            <!-- Step 3: Start Selling -->
            <div class="get-started-card"
                style="flex: 1 1 0; background: #F9FBFC; overflow: hidden; border-radius: 24px; outline: 1px #E1E1E1 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                <div
                    style="flex: 1 1 auto; align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 40px; padding-bottom: 40px; box-shadow: 0px 1px 3px rgba(47, 43, 67, 0.10); overflow: hidden; flex-direction: column; justify-content: flex-end; align-items: flex-start; gap: 24px; display: flex">
                    <div
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                        <div
                            style="align-self: stretch; color: var(--Text-Color-Primary-Text, #111111); font-size: 32px; font-family: Poppins; font-weight: 500; line-height: 35.20px; word-wrap: break-word">
                            {{ __('landing.step_3_title') }}</div>
                        <div
                            style="align-self: stretch; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.step_3_desc') }}</div>
                    </div>
                    <div style="align-self: stretch; height: 168px; position: relative">
                        <div
                            style="width: 119px; height: 137px; left: 108px; top: 11.13px; position: absolute; background: white; box-shadow: 0px 6.920017242431641px 12.851459503173828px rgba(0, 0, 0, 0.07); border-radius: 16px">
                        </div>
                        <div
                            style="width: 39px; height: 39px; left: 148px; top: 27.13px; position: absolute; overflow: hidden; border-radius: 50px">
                            <div style="width: 39px; height: 39px; left: 0px; top: 0px; position: absolute">
                                <div
                                    style="width: 39px; height: 39px; left: 0px; top: 0px; position: absolute; background: #E8F0F3">
                                </div>
                                <div
                                    style="width: 24px; height: 24px; left: 8px; top: 8px; position: absolute; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none">
                                        <g clip-path="url(#clip0_49_8888_dollar)">
                                            <path
                                                d="M13 4C13 3.73478 12.8946 3.48043 12.7071 3.29289C12.5196 3.10536 12.2652 3 12 3C11.7348 3 11.4804 3.10536 11.2929 3.29289C11.1054 3.48043 11 3.73478 11 4V5H9.5C8.43913 5 7.42172 5.42143 6.67157 6.17157C5.92143 6.92172 5.5 7.93913 5.5 9C5.5 10.0609 5.92143 11.0783 6.67157 11.8284C7.42172 12.5786 8.43913 13 9.5 13H14.5C15.0304 13 15.5391 13.2107 15.9142 13.5858C16.2893 13.9609 16.5 14.4696 16.5 15C16.5 15.5304 16.2893 16.0391 15.9142 16.4142C15.5391 16.7893 15.0304 17 14.5 17H7C6.73478 17 6.48043 17.1054 6.29289 17.2929C6.10536 17.4804 6 17.7348 6 18C6 18.2652 6.10536 18.5196 6.29289 18.7071C6.48043 18.8946 6.73478 19 7 19H11V20C11 20.2652 11.1054 20.5196 11.2929 20.7071C11.4804 20.8946 11.7348 21 12 21C12.2652 21 12.5196 20.8946 12.7071 20.7071C12.8946 20.5196 13 20.2652 13 20V19H14.5C15.5609 19 16.5783 18.5786 17.3284 17.8284C18.0786 17.0783 18.5 16.0609 18.5 15C18.5 13.9391 18.0786 12.9217 17.3284 12.1716C16.5783 11.4214 15.5609 11 14.5 11H9.5C8.96957 11 8.46086 10.7893 8.08579 10.4142C7.71071 10.0391 7.5 9.53043 7.5 9C7.5 8.46957 7.71071 7.96086 8.08579 7.58579C8.46086 7.21071 8.96957 7 9.5 7H17C17.2652 7 17.5196 6.89464 17.7071 6.70711C17.8946 6.51957 18 6.26522 18 6C18 5.73478 17.8946 5.48043 17.7071 5.29289C17.5196 5.10536 17.2652 5 17 5H13V4Z"
                                                fill="#6F97AC" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_49_8888_dollar">
                                                <rect width="24" height="24" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div
                            style="width: 203px; height: 19px; left: 66px; top: 82.13px; position: absolute; overflow: hidden">
                            <div
                                style="width: 91px; height: 15px; left: 56px; top: 2px; position: absolute; background: #E8F0F3; border-radius: 50px">
                            </div>
                        </div>
                        <div
                            style="width: 91px; height: 7px; left: 122px; top: 113.13px; position: absolute; background: #E8F0F3; border-radius: 25px">
                        </div>
                        <div
                            style="width: 77px; height: 6px; left: 129px; top: 123.13px; position: absolute; background: #E8F0F3; border-radius: 25px">
                        </div>
                        <div
                            style="width: 24px; height: 24px; left: 217px; top: 56.13px; position: absolute; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <g clip-path="url(#clip0_49_8893)">
                                    <path
                                        d="M10.0769 2.61415C10.4149 1.85415 11.4559 1.81715 11.8639 2.50015L11.9229 2.61415L12.9649 4.95915C13.8748 7.00606 15.3879 8.72641 17.3019 9.89015L17.6239 10.0791L19.4739 11.1191C19.621 11.2015 19.7451 11.3193 19.835 11.4619C19.9248 11.6045 19.9776 11.7673 19.9884 11.9355C19.9993 12.1037 19.9678 12.2719 19.897 12.4249C19.8262 12.5778 19.7182 12.7106 19.5829 12.8111L19.4749 12.8811L17.6239 13.9211C15.6713 15.0195 14.1006 16.6879 13.1219 18.7031L12.9649 19.0411L11.9229 21.3861C11.5849 22.1461 10.5439 22.1831 10.1359 21.5001L10.0769 21.3861L9.0349 19.0411C8.12503 16.9942 6.61192 15.2739 4.6979 14.1101L4.3759 13.9211L2.5259 12.8811C2.37883 12.7988 2.2547 12.681 2.16483 12.5384C2.07496 12.3958 2.0222 12.233 2.01137 12.0648C2.00053 11.8966 2.03196 11.7283 2.10279 11.5754C2.17363 11.4225 2.28161 11.2897 2.4169 11.1891L2.5249 11.1191L4.3759 10.0791C6.32852 8.98079 7.89922 7.31241 8.8779 5.29715L9.0349 4.95915L10.0769 2.61415ZM19.2209 2.12115C19.7173 3.24875 20.5638 4.18641 21.6349 4.79515C21.7949 4.88515 21.7949 5.11515 21.6349 5.20515C20.5632 5.81398 19.7164 6.75203 19.2199 7.88015C19.2009 7.92262 19.17 7.95868 19.131 7.98398C19.092 8.00929 19.0464 8.02275 18.9999 8.02275C18.9534 8.02275 18.9079 8.00929 18.8688 7.98398C18.8298 7.95868 18.7989 7.92262 18.7799 7.88015C18.2833 6.7524 17.4364 5.81472 16.3649 5.20615C16.3287 5.18552 16.2987 5.15569 16.2778 5.11968C16.2568 5.08368 16.2458 5.04278 16.2458 5.00115C16.2458 4.95951 16.2568 4.91861 16.2778 4.88261C16.2987 4.84661 16.3287 4.81678 16.3649 4.79615C17.4367 4.18706 18.2836 3.24864 18.7799 2.12015C18.7989 2.07768 18.8298 2.04161 18.8688 2.01631C18.9079 1.991 18.9534 1.97754 18.9999 1.97754C19.0464 1.97754 19.092 1.991 19.131 2.01631C19.17 2.04161 19.2009 2.07768 19.2199 2.12015L19.2209 2.12115Z"
                                        fill="#0064EB" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_49_8893">
                                        <rect width="24" height="24" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </div>
                    </div>
                </div>
                <div
                    style="align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; background: #F1F6F8; justify-content: flex-start; align-items: flex-start; gap: 162px; display: inline-flex">
                    <div
                        style="padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; background: white; overflow: hidden; border-radius: 50px; justify-content: center; align-items: center; gap: 7px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M9.55006 15.15L18.0251 6.675C18.2251 6.475 18.4584 6.375 18.7251 6.375C18.9917 6.375 19.2251 6.475 19.4251 6.675C19.6251 6.875 19.7251 7.11267 19.7251 7.388C19.7251 7.66333 19.6251 7.90067 19.4251 8.1L10.2501 17.3C10.0501 17.5 9.81673 17.6 9.55006 17.6C9.28339 17.6 9.05006 17.5 8.85006 17.3L4.55006 13C4.35006 12.8 4.25406 12.5627 4.26206 12.288C4.27006 12.0133 4.37439 11.7757 4.57506 11.575C4.77572 11.3743 5.01339 11.2743 5.28806 11.275C5.56272 11.2757 5.80006 11.3757 6.00006 11.575L9.55006 15.15Z"
                                fill="#696A6A" />
                        </svg>
                        <div
                            style="opacity: 0.75; color: black; font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.step_3_label') }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($general_setting->disable_frontend_signup)
            <a href="{{ url('/') }}#contact"
                style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; text-decoration: none; cursor: pointer;">
                <div
                    style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                    {{ trans('file.Contact') }}</div>
            </a>
        @else
            <a href="{{ route('onboarding', ['package_id' => $packages->first()->id ?? 1]) }}" class="signup-btn"
                style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; border: none; cursor: pointer; text-decoration: none;">
                <div
                    style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                    Start Your Free Trial</div>
            </a>
        @endif
    </section>
    <!-- End Get Started in Minutes Section -->

    <!-- Built for Businesses Like Yours Section -->
    <section class="businesses-section"
        style="width: 100%; padding-left: 120px; padding-right: 120px; padding-top: 80px; padding-bottom: 80px; background: white; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 80px; display: flex;">
        <div class="businesses-header"
            style="width: 100%; display: flex; align-items: flex-end; justify-content: space-between;">
            <div class="businesses-header-text"
                style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 537px;">
                <div
                    style="color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.34px; word-wrap: break-word;">
                    {{ __('landing.businesses_title') }}</div>
                <div
                    style="color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; letter-spacing: -0.4px; opacity: 0.75; word-wrap: break-word;">
                    {{ __('landing.businesses_subtitle') }}</div>
            </div>
            <div
                style="padding-left: 24px; padding-right: 24px; padding-top: 12px; padding-bottom: 12px; background: #C3F427; border: 1px solid rgba(255, 255, 255, 0.25); border-radius: 16px; display: flex; align-items: center; justify-content: center; gap: 8px; opacity: 0;">
                <div
                    style="color: #042F2F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 1.6; word-wrap: break-word;">
                    Customer Stories</div>
                <div style="width: 22px; height: 22px; position: relative; overflow: hidden;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                        <path d="M5.5 16.5L16.5 5.5M16.5 5.5H5.5M16.5 5.5V16.5" stroke="#042F2F" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="businesses-cards-wrapper"
            style="width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex;">
            <!-- First Row -->
            <div class="businesses-row" style="width: 100%; display: flex; gap: 24px; align-items: flex-start;">
                <!-- Mini-mart / Grocery (wider) -->
                <div class="business-card"
                    style="width: 578px; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/mini-mart-image.png" alt="Mini-mart / Grocery"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;">
                    </div>
                    <div
                        style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div
                            style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">
                            {{ __('landing.business_minimart') }}</div>
                    </div>
                </div>

                <!-- Pharmacy -->
                <div class="business-card"
                    style="flex: 1 1 0; min-width: 0; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/pharmacy-image.png" alt="Pharmacy"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;">
                    </div>
                    <div
                        style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div
                            style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">
                            {{ __('landing.business_pharmacy') }}</div>
                    </div>
                </div>

                <!-- Restaurant -->
                <div class="business-card"
                    style="flex: 1 1 0; min-width: 0; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/restaurant-image.png" alt="Restaurant"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;">
                    </div>
                    <div
                        style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div
                            style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">
                            {{ __('landing.business_restaurant') }}</div>
                    </div>
                </div>
            </div>

            <!-- Second Row -->
            <div class="businesses-row" style="width: 100%; display: flex; gap: 24px; align-items: flex-start;">
                <!-- Hardware -->
                <div class="business-card"
                    style="flex: 1 1 0; min-width: 0; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/hardware-image.png" alt="Hardware"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;">
                    </div>
                    <div
                        style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div
                            style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">
                            {{ __('landing.business_hardware') }}</div>
                    </div>
                </div>

                <!-- Clothing (wider) -->
                <div class="business-card"
                    style="width: 578px; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/clothing-image.png" alt="Clothing"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;">
                    </div>
                    <div
                        style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div
                            style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">
                            {{ __('landing.business_clothing') }}</div>
                    </div>
                </div>

                <!-- Electronics -->
                <div class="business-card"
                    style="flex: 1 1 0; min-width: 0; height: 250px; position: relative; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; align-items: flex-start; padding: 40px 24px; box-sizing: border-box;">
                    <img src="/images/landing-page/electronics-image.png" alt="Electronics"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 16px;">
                    <div
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(64, 64, 64, 0.58); border-radius: 16px;">
                    </div>
                    <div
                        style="position: relative; z-index: 1; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; width: 100%;">
                        <div
                            style="color: white; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 1.2; letter-spacing: -0.28px; word-wrap: break-word;">
                            {{ __('landing.business_electronics') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Built for Businesses Like Yours Section -->

    <!-- Why Choose Tillmate Section -->
    <section class="why-choose-section"
        style="width: 100%; padding-left: 120px; padding-right: 120px; padding-top: 80px; padding-bottom: 80px; background: white; flex-direction: column; justify-content: flex-start; align-items: center; gap: 80px; display: flex">
        <div style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
            <div
                style="align-self: stretch; text-align: center; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">
                {{ __('landing.why_choose_title') }}</div>
            <div
                style="opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 15px !important; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">
                {{ __('landing.why_choose_subtitle') }}</div>
        </div>

        <div
            style="width: 1200px; max-width: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex">
            <!-- First Row -->
            <div
                style="align-self: stretch; justify-content: center; align-items: center; gap: 24px; display: flex; flex-wrap: wrap;">
                <!-- Works online + offline -->
                <div class="why-choose-card"
                    style="flex: 1 1 0; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg"
                        style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div
                            style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)">
                        </div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96" fill="none">
                            <rect x="33.7999" y="34.625" width="43" height="43" rx="14.1539"
                                fill="url(#paint0_linear_33_1888)" />
                            <foreignObject x="-6.28476" y="-9.04477" width="108.969" height="114.296">
                                <div xmlns="http://www.w3.org/1999/xhtml"
                                    style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1888_clip_path);height:100%;width:100%">
                                </div>
                            </foreignObject>
                            <path data-figma-bg-blur-radius="21.2308"
                                d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z"
                                fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_33_1888)"
                                stroke-width="0.884617" />
                            <foreignObject x="10.6184" y="11.9432" width="75.3635" height="72.8641">
                                <div xmlns="http://www.w3.org/1999/xhtml"
                                    style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_1_33_1888_clip_path);height:100%;width:100%">
                                </div>
                            </foreignObject>
                            <g filter="url(#filter1_d_33_1888)" data-figma-bg-blur-radius="20.6818">
                                <path
                                    d="M57.5274 34.8253C58.7977 33.018 61.2923 32.5825 63.0997 33.8527C64.907 35.1229 65.3425 37.6175 64.0723 39.4249L48.2589 61.9249C47.5838 62.8854 46.5207 63.5012 45.3516 63.6085C44.1828 63.7157 43.0261 63.3038 42.1876 62.4825L33.001 53.4825C31.4231 51.9367 31.3968 49.4044 32.9425 47.8263C34.4884 46.2484 37.0206 46.222 38.5987 47.7677L44.421 53.4718L57.5274 34.8253Z"
                                    fill="url(#paint2_linear_33_1888)" />
                                <path
                                    d="M57.5274 34.8253C58.7977 33.018 61.2923 32.5825 63.0997 33.8527C64.907 35.1229 65.3425 37.6175 64.0723 39.4249L48.2589 61.9249C47.5838 62.8854 46.5207 63.5012 45.3516 63.6085C44.1828 63.7157 43.0261 63.3038 42.1876 62.4825L33.001 53.4825C31.4231 51.9367 31.3968 49.4044 32.9425 47.8263C34.4884 46.2484 37.0206 46.222 38.5987 47.7677L44.421 53.4718L57.5274 34.8253Z"
                                    stroke="url(#paint3_linear_33_1888)" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="bgblur_0_33_1888_clip_path" transform="translate(6.28476 9.04477)">
                                    <path
                                        d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z" />
                                </clipPath>
                                <filter id="filter1_d_33_1888" x="10.6184" y="11.9432" width="75.3635" height="72.8641"
                                    filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                    <feColorMatrix in="SourceAlpha" type="matrix"
                                        values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                    <feOffset dx="6.89394" dy="6.89394" />
                                    <feGaussianBlur stdDeviation="6.89394" />
                                    <feColorMatrix type="matrix"
                                        values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0" />
                                    <feBlend mode="normal" in2="BackgroundImageFix"
                                        result="effect1_dropShadow_33_1888" />
                                    <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_1888"
                                        result="shape" />
                                </filter>
                                <clipPath id="bgblur_1_33_1888_clip_path" transform="translate(-10.6184 -11.9432)">
                                    <path
                                        d="M57.5274 34.8253C58.7977 33.018 61.2923 32.5825 63.0997 33.8527C64.907 35.1229 65.3425 37.6175 64.0723 39.4249L48.2589 61.9249C47.5838 62.8854 46.5207 63.5012 45.3516 63.6085C44.1828 63.7157 43.0261 63.3038 42.1876 62.4825L33.001 53.4825C31.4231 51.9367 31.3968 49.4044 32.9425 47.8263C34.4884 46.2484 37.0206 46.222 38.5987 47.7677L44.421 53.4718L57.5274 34.8253Z" />
                                </clipPath>
                                <linearGradient id="paint0_linear_33_1888" x1="33.7999" y1="56.125" x2="76.7999"
                                    y2="56.125" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#0E4185" />
                                    <stop offset="1" stop-color="#0064EB" />
                                </linearGradient>
                                <linearGradient id="paint1_linear_33_1888" x1="8.21781" y1="45.9291" x2="87.0466"
                                    y2="54.2976" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                                <linearGradient id="paint2_linear_33_1888" x1="62.4603" y1="38.6327" x2="25.7083"
                                    y2="39.9292" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" />
                                    <stop offset="1" stop-color="white" stop-opacity="0.41" />
                                </linearGradient>
                                <linearGradient id="paint3_linear_33_1888" x1="37.0532" y1="36.6783" x2="56.1329"
                                    y2="62.2456" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <div class="why-choose-text-content"
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div class="why-choose-title"
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            {!! __('landing.why_online_offline_title') !!}</div>
                        <div class="why-choose-subtitle"
                            style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.why_online_offline_subtitle') }}</div>
                    </div>
                </div>

                <!-- Unified payments -->
                <div class="why-choose-card"
                    style="flex: 1 1 0; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg"
                        style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div
                            style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)">
                        </div>
                    </div>
                    <div
                        style="width: 96px; height: 96px; position: relative; z-index: 1; display: flex; align-items: center; justify-content: center;">
                        <div style="width: 78.21px; height: 78.21px; position: relative; transform: rotate(-45deg);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="67" height="72" viewBox="0 0 67 72"
                                fill="none"
                                style="width: 100%; height: 100%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(45deg);">
                                <foreignObject x="-21.2308" y="-21.2308" width="108.969" height="114.296">
                                    <div xmlns="http://www.w3.org/1999/xhtml"
                                        style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1897_clip_path);height:100%;width:100%">
                                    </div>
                                </foreignObject>
                                <path data-figma-bg-blur-radius="21.2308"
                                    d="M0.441538 20.9385C0.441537 16.9371 2.77431 13.3048 6.40563 11.6537L29.0641 1.35118C31.7271 0.140396 34.781 0.140328 37.444 1.35118L60.1025 11.6537C63.7338 13.3048 66.0659 16.9364 66.0659 20.9378L66.0666 51.1957C66.0664 55.2373 63.6863 58.8974 60.0005 60.5248L37.3427 70.5291C34.7375 71.6793 31.7706 71.6793 29.1654 70.5291L6.50695 60.5241C2.82124 58.8966 0.441706 55.2372 0.441538 51.1957V20.9385Z"
                                    fill="rgba(127, 184, 245, 0.34)" stroke="rgba(255, 255, 255, 0.25)"
                                    stroke-width="0.885" />
                                <defs>
                                    <clipPath id="bgblur_0_33_1897_clip_path" transform="translate(21.2308 21.2308)">
                                        <path
                                            d="M0.441538 20.9385C0.441537 16.9371 2.77431 13.3048 6.40563 11.6537L29.0641 1.35118C31.7271 0.140396 34.781 0.140328 37.444 1.35118L60.1025 11.6537C63.7338 13.3048 66.0659 16.9364 66.0659 20.9378L66.0666 51.1957C66.0664 55.2373 63.6863 58.8974 60.0005 60.5248L37.3427 70.5291C34.7375 71.6793 31.7706 71.6793 29.1654 70.5291L6.50695 60.5241C2.82124 58.8966 0.441706 55.2372 0.441538 51.1957V20.9385Z" />
                                    </clipPath>
                                    <linearGradient id="paint0_linear_33_1897" x1="-6.72824" y1="33.7431" x2="72.1006"
                                        y2="42.1115" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="white" stop-opacity="0.25" />
                                        <stop offset="1" stop-color="white" stop-opacity="0" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <div
                                style="width: 44px; height: 44px; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(45deg);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="65" height="65" viewBox="0 0 65 65"
                                    fill="none" style="width: 100%; height: 100%;">
                                    <foreignObject x="-13.7878" y="-13.7878" width="78.0304" height="78.0301">
                                        <div xmlns="http://www.w3.org/1999/xhtml"
                                            style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_0_33_2039_clip_path);height:100%;width:100%">
                                        </div>
                                    </foreignObject>
                                    <g filter="url(#filter0_d_33_2039)" data-figma-bg-blur-radius="20.6818">
                                        <path
                                            d="M25.2274 43.5607C21.6014 43.5607 18.0568 42.4855 15.0419 40.471C12.027 38.4565 9.6772 35.5932 8.28959 32.2432C6.90199 28.8933 6.53893 25.207 7.24632 21.6507C7.95372 18.0944 9.6998 14.8277 12.2638 12.2638C14.8277 9.6998 18.0944 7.95372 21.6507 7.24632C25.207 6.53893 28.8933 6.90199 32.2432 8.28959C35.5932 9.6772 38.4565 12.027 40.471 15.0419C42.4855 18.0568 43.5607 21.6014 43.5607 25.2274C43.5554 30.088 41.6221 34.7481 38.1851 38.1851C34.7481 41.6221 30.088 43.5554 25.2274 43.5607Z"
                                            fill="url(#paint0_linear_33_2039)" />
                                        <path
                                            d="M21.7485 7.73682C25.2078 7.04878 28.7937 7.40173 32.0522 8.75146C35.3107 10.1012 38.0957 12.3872 40.0552 15.3198C42.0146 18.2524 43.061 21.7001 43.061 25.2271L43.0552 25.6694C42.937 30.2372 41.0705 34.5926 37.8315 37.8315C34.4882 41.1749 29.9552 43.0558 25.2271 43.061L24.5669 43.0483C21.2712 42.9262 18.0691 41.8922 15.3198 40.0552C12.3872 38.0957 10.1012 35.3107 8.75146 32.0522C7.40173 28.7937 7.04878 25.2078 7.73682 21.7485C8.42492 18.2892 10.1236 15.1117 12.6177 12.6177C15.1117 10.1236 18.2892 8.42492 21.7485 7.73682Z"
                                            stroke="url(#paint1_linear_33_2039)" />
                                    </g>
                                    <foreignObject x="-0.954521" y="-4.62127" width="52.3636" height="59.6971">
                                        <div xmlns="http://www.w3.org/1999/xhtml"
                                            style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_1_33_2039_clip_path);height:100%;width:100%">
                                        </div>
                                    </foreignObject>
                                    <g filter="url(#filter1_dd_33_2039)" data-figma-bg-blur-radius="20.6818">
                                        <path
                                            d="M26.144 23.3939H24.3106C24.0675 23.3939 23.8344 23.2973 23.6624 23.1254C23.4905 22.9535 23.394 22.7203 23.394 22.4772C23.394 22.2341 23.4905 22.0009 23.6624 21.829C23.8344 21.6571 24.0675 21.5605 24.3106 21.5605H28.894C29.3802 21.5605 29.8465 21.3674 30.1903 21.0236C30.5341 20.6798 30.7273 20.2134 30.7273 19.7272C30.7273 19.241 30.5341 18.7747 30.1903 18.4309C29.8465 18.087 29.3802 17.8939 28.894 17.8939H27.0606C27.0606 17.4076 26.8675 16.9413 26.5237 16.5975C26.1798 16.2537 25.7135 16.0605 25.2273 16.0605C24.7411 16.0605 24.2747 16.2537 23.9309 16.5975C23.5871 16.9413 23.394 17.4076 23.394 17.8939V17.9874C22.2821 18.2155 21.2943 18.848 20.6221 19.7626C19.9498 20.6771 19.6408 21.8086 19.7549 22.9379C19.869 24.0672 20.3981 25.114 21.2397 25.8756C22.0813 26.6372 23.1756 27.0595 24.3106 27.0605H26.144C26.3871 27.0605 26.6202 27.1571 26.7921 27.329C26.9641 27.5009 27.0606 27.7341 27.0606 27.9772C27.0606 28.2203 26.9641 28.4535 26.7921 28.6254C26.6202 28.7973 26.3871 28.8939 26.144 28.8939H21.5606C21.0744 28.8939 20.6081 29.087 20.2643 29.4309C19.9204 29.7747 19.7273 30.241 19.7273 30.7272C19.7273 31.2134 19.9204 31.6798 20.2643 32.0236C20.6081 32.3674 21.0744 32.5605 21.5606 32.5605H23.394C23.394 33.0468 23.5871 33.5131 23.9309 33.8569C24.2747 34.2007 24.7411 34.3939 25.2273 34.3939C25.7135 34.3939 26.1798 34.2007 26.5237 33.8569C26.8675 33.5131 27.0606 33.0468 27.0606 32.5605V32.467C28.1725 32.239 29.1602 31.6064 29.8325 30.6918C30.5048 29.7773 30.8138 28.6458 30.6997 27.5165C30.5856 26.3872 30.0565 25.3404 29.2149 24.5788C28.3733 23.8172 27.279 23.395 26.144 23.3939Z"
                                            fill="url(#paint2_linear_33_2039)" />
                                    </g>
                                    <defs>
                                        <filter id="filter0_d_33_2039" x="-13.7878" y="-13.7878" width="78.0304"
                                            height="78.0301" filterUnits="userSpaceOnUse"
                                            color-interpolation-filters="sRGB">
                                            <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                            <feColorMatrix in="SourceAlpha" type="matrix"
                                                values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                            <feOffset dx="6.89394" dy="6.89394" />
                                            <feGaussianBlur stdDeviation="6.89394" />
                                            <feColorMatrix type="matrix"
                                                values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0" />
                                            <feBlend mode="normal" in2="BackgroundImageFix"
                                                result="effect1_dropShadow_33_2039" />
                                            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_2039"
                                                result="shape" />
                                        </filter>
                                        <clipPath id="bgblur_0_33_2039_clip_path"
                                            transform="translate(13.7878 13.7878)">
                                            <path
                                                d="M25.2274 43.5607C21.6014 43.5607 18.0568 42.4855 15.0419 40.471C12.027 38.4565 9.6772 35.5932 8.28959 32.2432C6.90199 28.8933 6.53893 25.207 7.24632 21.6507C7.95372 18.0944 9.6998 14.8277 12.2638 12.2638C14.8277 9.6998 18.0944 7.95372 21.6507 7.24632C25.207 6.53893 28.8933 6.90199 32.2432 8.28959C35.5932 9.6772 38.4565 12.027 40.471 15.0419C42.4855 18.0568 43.5607 21.6014 43.5607 25.2274C43.5554 30.088 41.6221 34.7481 38.1851 38.1851C34.7481 41.6221 30.088 43.5554 25.2274 43.5607Z" />
                                        </clipPath>
                                        <filter id="filter1_dd_33_2039" x="-0.954521" y="-4.62127" width="52.3636"
                                            height="59.6971" filterUnits="userSpaceOnUse"
                                            color-interpolation-filters="sRGB">
                                            <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                            <feColorMatrix in="SourceAlpha" type="matrix"
                                                values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                            <feOffset dx="6.89394" dy="6.89394" />
                                            <feGaussianBlur stdDeviation="6.89394" />
                                            <feColorMatrix type="matrix"
                                                values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0" />
                                            <feBlend mode="normal" in2="BackgroundImageFix"
                                                result="effect1_dropShadow_33_2039" />
                                            <feColorMatrix in="SourceAlpha" type="matrix"
                                                values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                            <feOffset dx="6.89394" dy="6.89394" />
                                            <feGaussianBlur stdDeviation="6.89394" />
                                            <feColorMatrix type="matrix"
                                                values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0" />
                                            <feBlend mode="normal" in2="effect1_dropShadow_33_2039"
                                                result="effect2_dropShadow_33_2039" />
                                            <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_33_2039"
                                                result="shape" />
                                        </filter>
                                        <clipPath id="bgblur_1_33_2039_clip_path"
                                            transform="translate(0.954521 4.62127)">
                                            <path
                                                d="M26.144 23.3939H24.3106C24.0675 23.3939 23.8344 23.2973 23.6624 23.1254C23.4905 22.9535 23.394 22.7203 23.394 22.4772C23.394 22.2341 23.4905 22.0009 23.6624 21.829C23.8344 21.6571 24.0675 21.5605 24.3106 21.5605H28.894C29.3802 21.5605 29.8465 21.3674 30.1903 21.0236C30.5341 20.6798 30.7273 20.2134 30.7273 19.7272C30.7273 19.241 30.5341 18.7747 30.1903 18.4309C29.8465 18.087 29.3802 17.8939 28.894 17.8939H27.0606C27.0606 17.4076 26.8675 16.9413 26.5237 16.5975C26.1798 16.2537 25.7135 16.0605 25.2273 16.0605C24.7411 16.0605 24.2747 16.2537 23.9309 16.5975C23.5871 16.9413 23.394 17.4076 23.394 17.8939V17.9874C22.2821 18.2155 21.2943 18.848 20.6221 19.7626C19.9498 20.6771 19.6408 21.8086 19.7549 22.9379C19.869 24.0672 20.3981 25.114 21.2397 25.8756C22.0813 26.6372 23.1756 27.0595 24.3106 27.0605H26.144C26.3871 27.0605 26.6202 27.1571 26.7921 27.329C26.9641 27.5009 27.0606 27.7341 27.0606 27.9772C27.0606 28.2203 26.9641 28.4535 26.7921 28.6254C26.6202 28.7973 26.3871 28.8939 26.144 28.8939H21.5606C21.0744 28.8939 20.6081 29.087 20.2643 29.4309C19.9204 29.7747 19.7273 30.241 19.7273 30.7272C19.7273 31.2134 19.9204 31.6798 20.2643 32.0236C20.6081 32.3674 21.0744 32.5605 21.5606 32.5605H23.394C23.394 33.0468 23.5871 33.5131 23.9309 33.8569C24.2747 34.2007 24.7411 34.3939 25.2273 34.3939C25.7135 34.3939 26.1798 34.2007 26.5237 33.8569C26.8675 33.5131 27.0606 33.0468 27.0606 32.5605V32.467C28.1725 32.239 29.1602 31.6064 29.8325 30.6918C30.5048 29.7773 30.8138 28.6458 30.6997 27.5165C30.5856 26.3872 30.0565 25.3404 29.2149 24.5788C28.3733 23.8172 27.279 23.395 26.144 23.3939Z" />
                                        </clipPath>
                                        <linearGradient id="paint0_linear_33_2039" x1="40.9611" y1="13.5153"
                                            x2="0.55297" y2="-8.09109" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="white" />
                                            <stop offset="1" stop-color="white" stop-opacity="0.2" />
                                        </linearGradient>
                                        <linearGradient id="paint1_linear_33_2039" x1="12.7308" y1="11.1658"
                                            x2="36.1202" y2="40.1341" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="white" stop-opacity="0.25" />
                                            <stop offset="1" stop-color="white" stop-opacity="0" />
                                        </linearGradient>
                                        <linearGradient id="paint2_linear_33_2039" x1="29.9474" y1="19.3712"
                                            x2="17.6861" y2="19.611" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="white" />
                                            <stop offset="1" stop-color="white" stop-opacity="0.85" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="why-choose-text-content"
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div class="why-choose-title"
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            {{ __('landing.why_payments_title') }}</div>
                        <div class="why-choose-subtitle"
                            style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.why_payments_subtitle') }}</div>
                    </div>
                </div>

                <!-- Digital goods -->
                <div class="why-choose-card"
                    style="flex: 1 1 0; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg"
                        style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div
                            style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)">
                        </div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96" fill="none">
                            <rect x="35" y="36.8887" width="39" height="39" rx="14.1539"
                                fill="url(#paint0_linear_33_1902)" />
                            <foreignObject x="-6.28476" y="-9.04477" width="108.969" height="114.296">
                                <div xmlns="http://www.w3.org/1999/xhtml"
                                    style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1902_clip_path);height:100%;width:100%">
                                </div>
                            </foreignObject>
                            <path data-figma-bg-blur-radius="21.2308"
                                d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z"
                                fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_33_1902)"
                                stroke-width="0.884617" />
                            <foreignObject x="7.56876" y="5.78287" width="81.2624" height="84.7878">
                                <div xmlns="http://www.w3.org/1999/xhtml"
                                    style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_1_33_1902_clip_path);height:100%;width:100%">
                                </div>
                            </foreignObject>
                            <g filter="url(#filter1_d_33_1902)" data-figma-bg-blur-radius="21.2308">
                                <path
                                    d="M28.7997 38.027C28.7997 36.4537 29.7169 35.0259 31.1447 34.3767L46.5525 27.3708C47.5996 26.8947 48.8004 26.8947 49.8475 27.3708L65.2553 34.3767C66.6831 35.0259 67.6003 36.4537 67.6003 38.027L67.6003 58.5297C67.6003 60.1189 66.6647 61.558 65.2153 62.1979L49.8076 69.0007C48.7832 69.453 47.6167 69.453 46.5924 69.0007L31.1846 62.1979C29.7353 61.558 28.7997 60.1189 28.7997 58.5297L28.7997 38.027Z"
                                    fill="url(#paint2_linear_33_1902)" />
                                <path
                                    d="M29.241 38.0274C29.241 36.6281 30.0568 35.3575 31.3267 34.7801L46.7349 27.7741C47.6662 27.3507 48.7344 27.3506 49.6656 27.7741L65.0731 34.7807C66.3429 35.3582 67.1587 36.6276 67.1588 38.0267V58.5293C67.1588 59.9428 66.3263 61.2228 65.0373 61.7919L49.6298 68.5952C48.7187 68.9975 47.6811 68.9968 46.77 68.5945L31.3625 61.7926C30.0736 61.2235 29.2411 59.9434 29.241 58.53V38.0274Z"
                                    stroke="url(#paint3_linear_33_1902)" stroke-width="0.884617" />
                            </g>
                            <foreignObject x="16.005" y="15.2072" width="64.3901" height="66.0505">
                                <div xmlns="http://www.w3.org/1999/xhtml"
                                    style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_2_33_1902_clip_path);height:100%;width:100%">
                                </div>
                            </foreignObject>
                            <g filter="url(#filter2_d_33_1902)" data-figma-bg-blur-radius="21.2308">
                                <path
                                    d="M37.2359 43.6152C37.2359 42.0419 38.1531 40.6141 39.5809 39.9649L46.5525 36.7949C47.5997 36.3187 48.8004 36.3187 49.8476 36.7949L56.8192 39.9649C58.247 40.6141 59.1642 42.0419 59.1642 43.6152L59.1642 52.9415C59.1642 54.5308 58.2286 55.9698 56.7793 56.6097L49.8077 59.6878C48.7833 60.1401 47.6168 60.1401 46.5924 59.6878L39.6208 56.6097C38.1715 55.9698 37.2359 54.5308 37.2359 52.9415L37.2359 43.6152Z"
                                    fill="url(#paint4_linear_33_1902)" />
                                <path
                                    d="M37.6776 43.6152C37.6776 42.216 38.4929 40.9461 39.7626 40.3685L46.735 37.1986C47.6663 36.7753 48.7345 36.7752 49.6657 37.1986L56.6368 40.3685C57.9068 40.946 58.7232 42.2159 58.7232 43.6152L58.7225 52.9416C58.7225 54.355 57.89 55.635 56.601 56.2041L49.6299 59.2827C48.7188 59.6849 47.6812 59.6843 46.7702 59.282L39.7984 56.2041C38.5094 55.635 37.6769 54.355 37.6769 52.9416L37.6776 43.6152Z"
                                    stroke="url(#paint5_linear_33_1902)" stroke-width="0.884617" />
                            </g>
                            <defs>
                                <clipPath id="bgblur_0_33_1902_clip_path" transform="translate(6.28476 9.04477)">
                                    <path
                                        d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z" />
                                </clipPath>
                                <filter id="filter1_d_33_1902" x="7.56876" y="5.78287" width="81.2624" height="84.7878"
                                    filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                    <feColorMatrix in="SourceAlpha" type="matrix"
                                        values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                    <feOffset dx="6.89394" dy="6.89394" />
                                    <feGaussianBlur stdDeviation="6.89394" />
                                    <feColorMatrix type="matrix"
                                        values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0" />
                                    <feBlend mode="normal" in2="BackgroundImageFix"
                                        result="effect1_dropShadow_33_1902" />
                                    <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_1902"
                                        result="shape" />
                                </filter>
                                <clipPath id="bgblur_1_33_1902_clip_path" transform="translate(-7.56876 -5.78287)">
                                    <path
                                        d="M28.7997 38.027C28.7997 36.4537 29.7169 35.0259 31.1447 34.3767L46.5525 27.3708C47.5996 26.8947 48.8004 26.8947 49.8475 27.3708L65.2553 34.3767C66.6831 35.0259 67.6003 36.4537 67.6003 38.027L67.6003 58.5297C67.6003 60.1189 66.6647 61.558 65.2153 62.1979L49.8076 69.0007C48.7832 69.453 47.6167 69.453 46.5924 69.0007L31.1846 62.1979C29.7353 61.558 28.7997 60.1189 28.7997 58.5297L28.7997 38.027Z" />
                                </clipPath>
                                <filter id="filter2_d_33_1902" x="16.005" y="15.2072" width="64.3901" height="66.0505"
                                    filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                    <feColorMatrix in="SourceAlpha" type="matrix"
                                        values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                    <feOffset dx="6.89394" dy="6.89394" />
                                    <feGaussianBlur stdDeviation="6.89394" />
                                    <feColorMatrix type="matrix"
                                        values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0" />
                                    <feBlend mode="normal" in2="BackgroundImageFix"
                                        result="effect1_dropShadow_33_1902" />
                                    <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_1902"
                                        result="shape" />
                                </filter>
                                <clipPath id="bgblur_2_33_1902_clip_path" transform="translate(-16.005 -15.2072)">
                                    <path
                                        d="M37.2359 43.6152C37.2359 42.0419 38.1531 40.6141 39.5809 39.9649L46.5525 36.7949C47.5997 36.3187 48.8004 36.3187 49.8476 36.7949L56.8192 39.9649C58.247 40.6141 59.1642 42.0419 59.1642 43.6152L59.1642 52.9415C59.1642 54.5308 58.2286 55.9698 56.7793 56.6097L49.8077 59.6878C48.7833 60.1401 47.6168 60.1401 46.5924 59.6878L39.6208 56.6097C38.1715 55.9698 37.2359 54.5308 37.2359 52.9415L37.2359 43.6152Z" />
                                </clipPath>
                                <linearGradient id="paint0_linear_33_1902" x1="35" y1="56.3887" x2="74" y2="56.3887"
                                    gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#0E4185" />
                                    <stop offset="1" stop-color="#0064EB" />
                                </linearGradient>
                                <linearGradient id="paint1_linear_33_1902" x1="8.21781" y1="45.9291" x2="87.0466"
                                    y2="54.2976" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                                <linearGradient id="paint2_linear_33_1902" x1="51.7321" y1="24.0992" x2="16.8927"
                                    y2="61.1493" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" />
                                    <stop offset="1" stop-color="white" stop-opacity="0.2" />
                                </linearGradient>
                                <linearGradient id="paint3_linear_33_1902" x1="24.8744" y1="46.9143" x2="70.8631"
                                    y2="51.7965" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                                <linearGradient id="paint4_linear_33_1902" x1="50.1963" y1="34.6202" x2="30.5066"
                                    y2="55.5592" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" />
                                    <stop offset="1" stop-color="white" stop-opacity="0.2" />
                                </linearGradient>
                                <linearGradient id="paint5_linear_33_1902" x1="35.0175" y1="47.5142" x2="61.0082"
                                    y2="50.2734" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <div class="why-choose-text-content"
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div class="why-choose-title"
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            {!! __('landing.why_digital_title') !!}</div>
                        <div class="why-choose-subtitle"
                            style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.why_digital_subtitle') }}</div>
                    </div>
                </div>

                <!-- Smart inventory -->
                <div class="why-choose-card"
                    style="flex: 1 1 0; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg"
                        style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div
                            style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)">
                        </div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <div
                            style="width: 42px; height: 42px; left: 33.80px; top: 34.62px; position: absolute; background: linear-gradient(90deg, #0E4185 0%, #0064EB 100%); border-radius: 14.15px">
                        </div>
                        <div style="width: 36px; height: 36px; left: 31.80px; top: 28.62px; position: absolute">
                            <div
                                style="width: 31.71px; height: 31.71px; left: 0px; top: 4.29px; position: absolute; background: linear-gradient(242deg, white 0%, rgba(255, 255, 255, 0.20) 100%); box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.50); border: 1px white solid; backdrop-filter: blur(10.62px)">
                            </div>
                            <div
                                style="width: 16.95px; height: 16.95px; left: 19.05px; top: 0px; position: absolute; background: linear-gradient(229deg, white 0%, rgba(255, 255, 255, 0.20) 100%); border: 1px white solid">
                            </div>
                        </div>
                    </div>
                    <div class="why-choose-text-content"
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div class="why-choose-title"
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            {{ __('landing.why_inventory_title') }}</div>
                        <div class="why-choose-subtitle"
                            style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.why_inventory_subtitle') }}</div>
                    </div>
                </div>
            </div>

            <!-- Second Row -->
            <div
                style="align-self: stretch; overflow: hidden; justify-content: center; align-items: flex-start; gap: 24px; display: flex; flex-wrap: wrap;">
                <!-- Multi staff permissions -->
                <div class="why-choose-card"
                    style="width: 282px; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg"
                        style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div
                            style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)">
                        </div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <div
                            style="width: 39px; height: 39px; left: 33.80px; top: 34.62px; position: absolute; background: linear-gradient(90deg, #0E4185 0%, #0064EB 100%); border-radius: 14.15px">
                        </div>
                        <div style="width: 42px; height: 42px; left: 26.80px; top: 27.62px; position: absolute">
                            <div
                                style="width: 31.67px; height: 39.90px; left: 5.17px; top: 1.05px; position: absolute; background: linear-gradient(252deg, white 0%, rgba(255, 255, 255, 0.20) 100%); box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.50); border: 1px white solid; backdrop-filter: blur(10.34px)">
                            </div>
                        </div>
                    </div>
                    <div class="why-choose-text-content"
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div class="why-choose-title"
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            {!! __('landing.why_staff_title') !!}</div>
                        <div class="why-choose-subtitle"
                            style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.why_staff_subtitle') }}</div>
                    </div>
                </div>

                <!-- AI-coached operations -->
                <div class="why-choose-card"
                    style="width: 282px; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg"
                        style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div
                            style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)">
                        </div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96" fill="none">
                            <rect x="33.8" y="34.625" width="40" height="40" rx="14.1539"
                                fill="url(#paint0_linear_33_1952)" />
                            <foreignObject x="-6.28476" y="-9.04477" width="108.969" height="114.296">
                                <div xmlns="http://www.w3.org/1999/xhtml"
                                    style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1952_clip_path);height:100%;width:100%">
                                </div>
                            </foreignObject>
                            <path data-figma-bg-blur-radius="21.2308"
                                d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z"
                                fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_33_1952)"
                                stroke-width="0.884617" />
                            <foreignObject x="11.1182" y="10.9432" width="73.3636" height="74.3636">
                                <div xmlns="http://www.w3.org/1999/xhtml"
                                    style="backdrop-filter:blur(10.34px);clip-path:url(#bgblur_1_33_1952_clip_path);height:100%;width:100%">
                                </div>
                            </foreignObject>
                            <g filter="url(#filter1_d_33_1952)" data-figma-bg-blur-radius="20.6818">
                                <path
                                    d="M50.0288 33.4594C49.7923 32.3865 48.8671 31.625 47.8 31.625C46.733 31.625 45.8078 32.3865 45.5713 33.4594L44.3066 39.1948C43.7216 41.8477 41.713 43.9191 39.1405 44.5223L33.5789 45.8266C32.5384 46.0705 31.8 47.0246 31.8 48.125C31.8 49.2254 32.5384 50.1795 33.5789 50.4234L39.1405 51.7277C41.713 52.3309 43.7216 54.4023 44.3066 57.0552L45.5713 62.7906C45.8078 63.8635 46.733 64.625 47.8 64.625C48.8671 64.625 49.7923 63.8635 50.0288 62.7906L51.2935 57.0552C51.8785 54.4023 53.8871 52.3309 56.4596 51.7277L62.0212 50.4234C63.0617 50.1795 63.8 49.2254 63.8 48.125C63.8 47.0246 63.0617 46.0705 62.0212 45.8266L56.4596 44.5223C53.8871 43.9191 51.8785 41.8477 51.2935 39.1948L50.0288 33.4594Z"
                                    fill="url(#paint2_linear_33_1952)" />
                                <path
                                    d="M47.8 32.3145C48.5297 32.3145 49.1857 32.837 49.3557 33.6074L50.6204 39.3438C51.2604 42.2459 53.4625 44.5274 56.302 45.1934L61.8635 46.498C62.5792 46.6659 63.1106 47.331 63.1106 48.125C63.1106 48.919 62.5792 49.5841 61.8635 49.752L56.302 51.0566C53.4625 51.7226 51.2604 54.0041 50.6204 56.9062L49.3557 62.6426C49.1857 63.413 48.5297 63.9355 47.8 63.9355C47.0704 63.9355 46.4144 63.413 46.2444 62.6426L44.9797 56.9062C44.3397 54.0041 42.1376 51.7226 39.2981 51.0566L33.7366 49.752C33.0209 49.5841 32.4895 48.919 32.4895 48.125C32.4895 47.331 33.0209 46.6659 33.7366 46.498L39.2981 45.1934C42.1376 44.5274 44.3397 42.2459 44.9797 39.3438L46.2444 33.6074C46.4144 32.837 47.0704 32.3145 47.8 32.3145Z"
                                    stroke="url(#paint3_linear_33_1952)" stroke-width="1.37879" />
                            </g>
                            <defs>
                                <clipPath id="bgblur_0_33_1952_clip_path" transform="translate(6.28476 9.04477)">
                                    <path
                                        d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z" />
                                </clipPath>
                                <filter id="filter1_d_33_1952" x="11.1182" y="10.9432" width="73.3636" height="74.3636"
                                    filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                    <feColorMatrix in="SourceAlpha" type="matrix"
                                        values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                    <feOffset dx="6.89394" dy="6.89394" />
                                    <feGaussianBlur stdDeviation="6.89394" />
                                    <feColorMatrix type="matrix"
                                        values="0 0 0 0 0.132032 0 0 0 0 0.386398 0 0 0 0 0.608968 0 0 0 0.5 0" />
                                    <feBlend mode="normal" in2="BackgroundImageFix"
                                        result="effect1_dropShadow_33_1952" />
                                    <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_33_1952"
                                        result="shape" />
                                </filter>
                                <clipPath id="bgblur_1_33_1952_clip_path" transform="translate(-11.1182 -10.9432)">
                                    <path
                                        d="M50.0288 33.4594C49.7923 32.3865 48.8671 31.625 47.8 31.625C46.733 31.625 45.8078 32.3865 45.5713 33.4594L44.3066 39.1948C43.7216 41.8477 41.713 43.9191 39.1405 44.5223L33.5789 45.8266C32.5384 46.0705 31.8 47.0246 31.8 48.125C31.8 49.2254 32.5384 50.1795 33.5789 50.4234L39.1405 51.7277C41.713 52.3309 43.7216 54.4023 44.3066 57.0552L45.5713 62.7906C45.8078 63.8635 46.733 64.625 47.8 64.625C48.8671 64.625 49.7923 63.8635 50.0288 62.7906L51.2935 57.0552C51.8785 54.4023 53.8871 52.3309 56.4596 51.7277L62.0212 50.4234C63.0617 50.1795 63.8 49.2254 63.8 48.125C63.8 47.0246 63.0617 46.0705 62.0212 45.8266L56.4596 44.5223C53.8871 43.9191 51.8785 41.8477 51.2935 39.1948L50.0288 33.4594Z" />
                                </clipPath>
                                <linearGradient id="paint0_linear_33_1952" x1="33.8" y1="54.625" x2="73.8" y2="54.625"
                                    gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#0E4185" />
                                    <stop offset="1" stop-color="#0064EB" />
                                </linearGradient>
                                <linearGradient id="paint1_linear_33_1952" x1="8.21781" y1="45.9291" x2="87.0466"
                                    y2="54.2976" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                                <linearGradient id="paint2_linear_33_1952" x1="61.5313" y1="37.5841" x2="27.6535"
                                    y2="25.2683" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" />
                                    <stop offset="1" stop-color="white" stop-opacity="0.2" />
                                </linearGradient>
                                <linearGradient id="paint3_linear_33_1952" x1="36.8939" y1="35.4695" x2="58.0717"
                                    y2="60.9039" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <div class="why-choose-text-content"
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div class="why-choose-title"
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            {!! __('landing.why_ai_title') !!}</div>
                        <div class="why-choose-subtitle"
                            style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.why_ai_subtitle') }}</div>
                    </div>
                </div>

                <!-- Financial visibility -->
                <div class="why-choose-card"
                    style="width: 282px; min-width: 250px; padding-left: 24px; padding-right: 24px; padding-top: 64px; padding-bottom: 64px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; flex-direction: column; justify-content: flex-start; align-items: center; gap: 24px; display: flex; transition: all 0.3s ease;">
                    <div class="card-decorative-bg"
                        style="width: 282px; height: 313px; left: 0px; top: 34.72px; position: absolute; overflow: hidden; opacity: 0; transition: opacity 0.3s ease;">
                        <div
                            style="width: 666.76px; height: 171.77px; left: -184.87px; top: 403.60px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #D1E3EB; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 666.76px; height: 171.77px; left: -214.47px; top: 268.82px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 666.76px; background: #EAF1FF; filter: blur(32.167152404785156px)">
                        </div>
                        <div
                            style="width: 594.426px; height: 117.267px; left: -219.30px; top: 163.21px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 594.426px; background: #F4F8F9; filter: blur(32.167152404785156px)">
                        </div>
                    </div>
                    <div style="width: 96px; height: 96px; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96" fill="none">
                            <rect x="33.8" y="34.625" width="42" height="42" rx="14.1539"
                                fill="url(#paint0_linear_33_1973)" />
                            <foreignObject x="-6.28476" y="-9.04477" width="108.969" height="114.296">
                                <div xmlns="http://www.w3.org/1999/xhtml"
                                    style="backdrop-filter:blur(10.62px);clip-path:url(#bgblur_0_33_1973_clip_path);height:100%;width:100%">
                                </div>
                            </foreignObject>
                            <path data-figma-bg-blur-radius="21.2308"
                                d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z"
                                fill="#7FB8F5" fill-opacity="0.34" stroke="url(#paint1_linear_33_1973)"
                                stroke-width="0.884617" />
                            <path
                                d="M23.82 48.0893C23.8225 55.0416 29.4631 60.6949 36.4575 60.7564H38.247V56.1092H36.4575C32.1213 57.2852 27.6489 54.7439 26.4683 50.4338C26.4584 50.3994 26.451 50.3649 26.4411 50.3305C25.2258 45.9638 27.7702 41.4397 32.1485 40.1826H33.042C34.1632 39.939 35.324 39.939 36.4451 40.1826H40.7913V64.8549C40.769 67.465 42.8802 69.6004 45.5062 69.625V35.2968H36.4847C29.4408 35.3337 23.7631 41.0387 23.8002 48.0401V48.0426L23.82 48.0893ZM58.161 35.3018H56.3716V40.1949H58.161C62.4874 39.0214 66.9498 41.5553 68.1304 45.8531C68.1403 45.8851 68.1478 45.9195 68.1577 45.9515C69.3655 50.3034 66.8286 54.8103 62.4676 56.065H61.5741C60.4529 56.3085 59.2921 56.3085 58.1709 56.065H53.8248V31.3951C53.847 28.785 51.7359 26.6496 49.1098 26.625V61.0024H58.1313C65.2371 60.8917 70.9074 55.0785 70.7985 48.0155C70.6896 41.1076 65.0837 35.533 58.1313 35.4248L58.161 35.3018Z"
                                fill="white" />
                            <defs>
                                <clipPath id="bgblur_0_33_1973_clip_path" transform="translate(6.28476 9.04477)">
                                    <path
                                        d="M15.3876 33.1245C15.3876 29.1232 17.7204 25.4909 21.3517 23.8397L44.0101 13.5372C46.6732 12.3264 49.727 12.3264 52.3901 13.5372L75.0485 23.8397C78.6798 25.4909 81.0119 29.1225 81.0119 33.1238L81.0126 63.3817C81.0124 67.4234 78.6324 71.0834 74.9465 72.7108L52.2887 82.7151C49.6836 83.8654 46.7166 83.8653 44.1115 82.7151L21.453 72.7101C17.7673 71.0827 15.3878 67.4233 15.3876 63.3817V33.1245Z" />
                                </clipPath>
                                <linearGradient id="paint0_linear_33_1973" x1="33.8" y1="55.625" x2="75.8" y2="55.625"
                                    gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#0E4185" />
                                    <stop offset="1" stop-color="#0064EB" />
                                </linearGradient>
                                <linearGradient id="paint1_linear_33_1973" x1="8.21781" y1="45.9291" x2="87.0466"
                                    y2="54.2976" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.25" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <div class="why-choose-text-content"
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; z-index: 1;">
                        <div class="why-choose-title"
                            style="align-self: stretch; text-align: center; color: #292929; font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            {{ __('landing.why_financial_title') }}</div>
                        <div class="why-choose-subtitle"
                            style="align-self: stretch; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                            {{ __('landing.why_financial_subtitle') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Why Choose Tillmate Section -->

    <section id="packages" class="pricing-section"
        style="width: 100%; padding-left: 120px; padding-right: 120px; padding-top: 80px; padding-bottom: 80px; position: relative; background: #EAF1FF; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: center; gap: 80px; display: flex;">
        <!-- Background decorative elements -->
        <div
            style="width: 1440px; height: 1546px; left: 0px; top: 0px; position: absolute; overflow: hidden; pointer-events: none;">
            <svg xmlns="http://www.w3.org/2000/svg" width="1440" height="1546" viewBox="0 0 1440 1546" fill="none"
                style="position: absolute; left: 0px; top: 0px;">
                <g opacity="0.5" filter="url(#filter0_f_33_2299)">
                    <path
                        d="M1578.25 1116.39C1578.25 1280.69 1180.43 734.389 713.75 734.389C247.069 734.389 -138.25 1308.69 -138.25 1144.39C-138.25 980.084 247.069 371.889 713.75 371.889C1180.43 371.889 1578.25 952.084 1578.25 1116.39Z"
                        fill="#0064EB" />
                </g>
                <defs>
                    <filter id="filter0_f_33_2299" x="-938.25" y="-428.111" width="3316.5" height="2402.06"
                        filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                        <feGaussianBlur stdDeviation="400" result="effect1_foregroundBlur_33_2299" />
                    </filter>
                </defs>
            </svg>
        </div>

        <!-- Bottom 10% Gradient Overlay - Lightens to white -->
        <div
            style="position: absolute; left: 0; right: 0; bottom: 0; height: 10%; background: linear-gradient(to top, rgba(255, 255, 255, 1) 0%, rgba(234, 241, 255, 0) 100%); pointer-events: none; z-index: 1;">
        </div>

        <!-- Header Section -->
        <div
            style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex; z-index: 1;">
            <div
                style="padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; border-radius: 26px; outline: 1px #042F2F solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                <div
                    style="color: #042F2F; font-size: 16px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                    {{ __('landing.pricing_header') }}</div>
            </div>
            <div
                style="text-align: center; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">
                {{ __('landing.pricing_title') }}</div>
            <div
                style="width: 804px; max-width: 100%; text-align: center; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">
                {{ __('landing.pricing_subtitle') }}</div>

            <!-- Weekly/Monthly/Yearly Toggle -->
            <div style="margin-top: 16px;">
                <ul class="nav nav-tabs pricing-tab" id="pricingTab" role="tablist"
                    style="border: none; gap: 8px; display: flex; background: transparent; flex-wrap: wrap; justify-content: center;">
                    @php
                        // Check if any package has weekly pricing
                        $hasWeeklyPricing = $packages->whereNotNull('weekly_fee')->where('weekly_fee', '>', 0)->count() > 0;
                    @endphp
                    @if($hasWeeklyPricing)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="weekly-tab" data-bs-toggle="tab" data-bs-target="#weekly-tab-pane"
                                type="button" role="tab" aria-controls="weekly-tab-pane" aria-selected="false"
                                style="padding: 8px 16px; border-radius: 26px; border: 1px solid #042F2F; background: transparent; color: #042F2F; cursor: pointer;">{{ trans('file.Weekly') }}</button>
                        </li>
                    @endif
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="monthly-tab" data-bs-toggle="tab"
                            data-bs-target="#monthly-tab-pane" type="button" role="tab" aria-controls="monthly-tab-pane"
                            aria-selected="true"
                            style="padding: 8px 16px; border-radius: 26px; border: 1px solid #042F2F; background: #042F2F; color: white; cursor: pointer;">{{ trans('file.Monthly') }}</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="yearly-tab" data-bs-toggle="tab" data-bs-target="#yearly-tab-pane"
                            type="button" role="tab" aria-controls="yearly-tab-pane" aria-selected="false"
                            style="padding: 8px 16px; border-radius: 26px; border: 1px solid #042F2F; background: transparent; color: #042F2F; cursor: pointer;">{{ trans('file.Yearly') }}
                            <span class="badge"
                                style="background: #0064EB; color: white; padding: 2px 6px; border-radius: 4px; font-size: 11px; margin-left: 4px;">{{ __('landing.pricing_yearly') }}</span></button>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pricing-container" style="width: 100%; max-width: 1440px; position: relative; z-index: 1;">
            <!-- Unified Scroll Container for Cards and Table -->
            <div class="pricing-unified-scroll">
                <div class="pricing-unified-content">
                    <!-- Pricing Cards Row using Grid -->
                    <div class="pricing-cards-row pricing-grid-row" style="align-items: flex-start;">
                        <!-- "What You Get" Column -->
                        <div class="pricing-label-col"
                            style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex;">
                            <div
                                style="align-self: stretch; color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">
                                {{ __('landing.pricing_what_you_get') }}</div>
                            <div
                                style="align-self: stretch; color: #7C7C7C; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">
                                {{ __('landing.pricing_choose_plan') }}</div>
                        </div>

                        <!-- Package Cards -->
                        @php
                            // Store the first 3 packages in a variable to ensure consistency between cards and table
                            $display_packages = $packages->take(3)->values();
                        @endphp
                        @foreach($display_packages as $index => $package)
                                                <?php 
                                                $package_features = json_decode($package->features, true) ?: [];
                            $is_plus = stripos(strtolower($package->name), 'plus') !== false || stripos(strtolower($package->name), 'pro') !== false;
                            $is_premium = stripos(strtolower($package->name), 'premium') !== false || stripos(strtolower($package->name), 'max') !== false || stripos(strtolower($package->name), 'scale') !== false;
                                            ?>
                                                <div class="pricing-plan-container"
                                                    style="display: flex; flex-direction: column; align-items: flex-start; gap: 20px; flex-shrink: 0;">
                                                    <!-- Plan Price Card -->
                                                    <div class="pricing-card-wrapper" data-package-id="{{ $package->id }}"
                                                        data-free="{{ $package->is_free_trial ? 1 : 0 }}"
                                                        style="width: 270px; height: 197px; position: relative; overflow: hidden; border-radius: 20px; border: 1px solid transparent; cursor: pointer; transition: all 0.3s ease;">
                                                        @if($is_plus || $package->id == 2)
                                                            <!-- Plus/Featured Plan - Vibrant Background -->
                                                            <div class="pkg-card-inner {{ $package->id == 2 ? 'pkg2-card-inner' : '' }}"
                                                                style="width: 270px; padding: 32px; left: 0px; top: 0px; position: absolute; background: {{ $package->id == 2 ? 'linear-gradient(135deg, #059669, #10B981)' : '#0064EB' }}; border-radius: 20px; outline: 1px rgba(255,255,255,0.2) solid; outline-offset: -1px; backdrop-filter: blur(36px); flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 0px; display: flex;">
                                                                <div
                                                                    style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                                                                    <div style="display: flex; flex-direction: row; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                                        <div class="{{ $package->id == 2 ? 'pkg2-name-badge' : '' }}"
                                                                            style="padding-left: 12px; padding-right: 12px; padding-top: 6px; padding-bottom: 6px; background: rgba(255,255,255,0.2); border-radius: 26px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                                                                            <div class="{{ $package->id == 2 ? 'pkg2-name-text' : '' }}"
                                                                                style="color: #FFFFFF; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                                                                {{ $package->name }}</div>
                                                                        </div>
                                                                        <div class="{{ $package->id == 2 ? 'pkg2-popular' : '' }}"
                                                                            style="padding-left: 12px; padding-right: 12px; padding-top: 6px; padding-bottom: 6px; background: #C3F427; border-radius: 26px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                                                                            <div
                                                                                style="color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 600; line-height: 19.20px; word-wrap: break-word">
                                                                                {{ __('landing.pricing_growth_desc_badge') }}</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="{{ $package->id == 2 ? 'pkg2-price' : '' }}"
                                                                        style="align-self: stretch; color: #FFFFFF; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">
                                                                        <span class="currency-code">$</span> <span class="package-price"
                                                                            data-weekly="{{ $package->weekly_fee ?? '' }}"
                                                                            data-monthly="{{ $package->monthly_fee }}"
                                                                            data-yearly="{{ $package->yearly_fee }}">{{ $package->monthly_fee }}/month</span>
                                                                    </div>
                                                                </div>
                                                                <div class="{{ $package->id == 2 ? 'pkg2-desc' : '' }}"
                                                                    style="align-self: stretch; color: rgba(255,255,255,0.85); font-size: 14px; font-family: Instrument Sans; font-weight: 400; line-height: 22.40px; word-wrap: break-word">
                                                                    {{ $package->description ?? __('landing.pricing_growth_desc') }}
                                                                </div>
                                                            </div>
                                                        @else
                                                            <!-- Basic/Premium Plan - Light Background -->
                                                            <div
                                                                style="width: 270px; padding: 32px; left: 0px; top: 0px; position: absolute; background: white; border-radius: 20px; outline: 1px white solid; outline-offset: -1px; backdrop-filter: blur(36px); flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 0px; display: flex;">
                                                                <div
                                                                    style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                                                                    <div
                                                                        style="padding-left: 12px; padding-right: 12px; padding-top: 6px; padding-bottom: 6px; background: #EEEEEE; border-radius: 26px; justify-content: center; align-items: center; gap: 10px; display: inline-flex">
                                                                        <div
                                                                            style="color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                                                                            {{ $package->name }}</div>
                                                                    </div>
                                                                    <div
                                                                        style="align-self: stretch; color: #042F2F; font-size: 28px; font-family: Poppins; font-weight: 500; line-height: 33.60px; word-wrap: break-word">
                                                                        <span class="currency-code">$</span> <span class="package-price"
                                                                            data-weekly="{{ $package->weekly_fee ?? '' }}"
                                                                            data-monthly="{{ $package->monthly_fee }}"
                                                                            data-yearly="{{ $package->yearly_fee }}">{{ $package->monthly_fee }}/month</span>
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    style="align-self: stretch; color: #042F2F; font-size: 14px; font-family: Instrument Sans; font-weight: 400; line-height: 22.40px; word-wrap: break-word">
                                                                    {{ $package->description ?? ($is_premium ? __('landing.pricing_scale_desc') : __('landing.pricing_starter_desc')) }}
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!-- Mobile Plan Details Card -->
                                                    <div class="mobile-plan-details"
                                                        style="display: none; padding: 24px 16px; flex-direction: column; align-items: center; gap: 24px; align-self: stretch; border-radius: 16px; border: 1px solid #DCDCDC; background: #FFF; box-shadow: 0 26.956px 31.103px -23.846px rgba(39, 44, 48, 0.10), 0 14.515px 41.471px 0 rgba(39, 44, 48, 0.05), 0 0 0 1.037px rgba(39, 44, 48, 0.10), 0 4.147px 9.331px 0 rgba(39, 44, 48, 0.07);">
                                                        <?php    $pkg_features = json_decode($package->features, true) ?: []; ?>

                                                        <!-- Users -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            @if($package->number_of_user_account)
                                                                {{ $package->number_of_user_account }} Users
                                                            @else
                                                                Unlimited Users
                                                            @endif
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Locations -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            @if($package->number_of_warehouse)
                                                                {{ $package->number_of_warehouse }} Locations
                                                            @else
                                                                Unlimited Locations
                                                            @endif
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Employees -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            @if($package->number_of_employee)
                                                                {{ $package->number_of_employee }} Employees
                                                            @else
                                                                Unlimited Employees
                                                            @endif
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Products -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            @if($package->number_of_product)
                                                                @if($package->number_of_product >= 1000)
                                                                    Up to {{ number_format($package->number_of_product) }} Products
                                                                @else
                                                                    Up to {{ $package->number_of_product }} Products
                                                                @endif
                                                            @else
                                                                Unlimited Products
                                                            @endif
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Invoices -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            @if($package->number_of_invoice)
                                                                @if($package->number_of_invoice >= 1000)
                                                                    Up to {{ number_format($package->number_of_invoice) }} Invoices
                                                                @else
                                                                    Up to {{ $package->number_of_invoice }} Invoices
                                                                @endif
                                                            @else
                                                                Unlimited Invoices
                                                            @endif
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Point of Sale (POS) -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('pos', $pkg_features) ? '✓ Point of Sale (POS)' : '✗ Point of Sale (POS)' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Inventory Management -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('inventory_management', $pkg_features) ? '✓ Inventory Management' : '✗ Inventory Management' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Digital Payments -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('digital_payments', $pkg_features) ? '✓ Digital Payments' : '✗ Digital Payments' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Top Ups (Digicel & FLOW)0) -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('digital_items', $pkg_features) ? '✓ Top Ups (Digicel & FLOW)0)' : '✗ Top Ups (Digicel & FLOW)0)' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Send Invoice -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('send_invoice', $pkg_features) ? '✓ Send Invoice' : '✗ Send Invoice' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- QuickBooks -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('quickbooks', $pkg_features) ? '✓ QuickBooks' : '✗ QuickBooks' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Marketplace -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('marketplace', $pkg_features) ? '✓ Marketplace' : '✗ Marketplace' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Customer Relationship Management (CRM) -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('crm', $pkg_features) ? '✓ Customer Relationship Management (CRM)' : '✗ Customer Relationship Management (CRM)' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Staff Management & Payroll -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('staff_management_payroll', $pkg_features) ? '✓ Staff Management & Payroll' : '✗ Staff Management & Payroll' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Reports -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            {{ in_array('reports', $pkg_features) ? '✓ Reports' : '✗ Reports' }}
                                                        </div>
                                                        <div style="width: 238px; height: 1px; background: #DCDCDC;"></div>

                                                        <!-- Support -->
                                                        <div
                                                            style="align-self: stretch; color: #6D6D6D; text-align: center; font-family: 'Instrument Sans'; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%;">
                                                            @php
                                                                $support_options = [];
                                                                if (in_array('support_email', $pkg_features))
                                                                    $support_options[] = 'Email';
                                                                if (in_array('support_book_meeting', $pkg_features))
                                                                    $support_options[] = 'Book Meeting';
                                                                if (in_array('support_live_chat', $pkg_features))
                                                                    $support_options[] = 'Live Chat';
                                                                if (in_array('support_phone', $pkg_features))
                                                                    $support_options[] = 'Phone';
                                                                echo !empty($support_options) ? implode(', ', $support_options) : 'No Support';
                                                            @endphp
                                                        </div>
                                                    </div>
                                                </div>
                        @endforeach
                    </div>

                    <!-- Feature Comparison Table -->
                    <div class="pricing-features-table"
                        style="width: 100%; align-self: stretch; background: white; box-shadow: 0px 4.147058963775635px 9.33088207244873px rgba(39, 44, 48, 0.07); border-radius: 16px; outline: 10px rgba(255, 255, 255, 0.14) solid; overflow: visible;">
                        <div
                            style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 40px; display: flex; padding-top: 30px; padding-bottom: 30px;">
                            <div
                                style="align-self: stretch; height: 0px; opacity: 0; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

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
                            <div class="pricing-grid-row align-center">
                                <div class="pricing-label-col"
                                    style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ trans('file.Free Trial') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <div class="pricing-value-col"
                                        style="text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word;">
                                        @if($pkg->is_free_trial && $pkg->trial_days)
                                            {{ $pkg->trial_days }} days
                                        @elseif($pkg->is_free_trial)
                                            7 days
                                        @else
                                            7 days
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px; margin: 0 var(--pricing-padding);">
                            </div>

                            <!-- Users Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_users') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <div
                                        style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word; flex-shrink: 0;">
                                        @if($pkg->number_of_user_account)
                                            {{ $pkg->number_of_user_account }}
                                        @else
                                            {{ trans('file.Unlimited') }}
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Locations Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_locations') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <div
                                        style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word; flex-shrink: 0;">
                                        @if($pkg->number_of_warehouse)
                                            {{ $pkg->number_of_warehouse }}
                                        @else
                                            {{ trans('file.Unlimited') }}
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Employees Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_employees') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <div
                                        style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word; flex-shrink: 0;">
                                        @if($pkg->number_of_employee)
                                            {{ $pkg->number_of_employee }}
                                        @else
                                            {{ trans('file.Unlimited') }}
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Products Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_products') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <div
                                        style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word; flex-shrink: 0;">
                                        @if($pkg->number_of_product)
                                            @if($pkg->number_of_product >= 1000)
                                                {{ __('landing.pricing_up_to') }} {{ number_format($pkg->number_of_product) }}
                                            @else
                                                {{ __('landing.pricing_up_to') }} {{ $pkg->number_of_product }}
                                            @endif
                                        @else
                                            {{ trans('file.Unlimited') }}
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Invoices Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_invoices') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <div
                                        style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word; flex-shrink: 0;">
                                        @if($pkg->number_of_invoice)
                                            @if($pkg->number_of_invoice >= 1000)
                                                {{ __('landing.pricing_up_to') }} {{ number_format($pkg->number_of_invoice) }}
                                            @else
                                                {{ __('landing.pricing_up_to') }} {{ $pkg->number_of_invoice }}
                                            @endif
                                        @else
                                            {{ trans('file.Unlimited') }}
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Point of Sale (POS) Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_pos') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('pos', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Inventory Management Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_inventory') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('inventory_management', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Digital Payments Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_digital_payments') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('digital_payments', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Top Ups (Digicel & FLOW)0) Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_topups') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('digital_items', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Send Invoice Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_send_invoice') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('send_invoice', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- QuickBooks Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_quickbooks') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('quickbooks', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Marketplace Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_marketplace') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('marketplace', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Customer Relationship Management (CRM) Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_crm') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('crm', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Staff Management & Payroll Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_staff_payroll') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('staff_management_payroll', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Reports Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_reports') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; justify-content: center; align-items: center; gap: 16px; display: flex; flex-shrink: 0;">
                                        @if(in_array('reports', $pkg_features))
                                            <div
                                                style="width: 24px; height: 24px; position: relative; background: #0064EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 18 18" fill="none">
                                                    <path
                                                        d="M6.82142 10.8216L12.875 4.768C13.0178 4.62514 13.1845 4.55371 13.375 4.55371C13.5655 4.55371 13.7321 4.62514 13.875 4.768C14.0178 4.91085 14.0893 5.08062 14.0893 5.27728C14.0893 5.47395 14.0178 5.64347 13.875 5.78585L7.32142 12.3573C7.17856 12.5001 7.01189 12.5716 6.82142 12.5716C6.63094 12.5716 6.46428 12.5001 6.32142 12.3573L3.24999 9.28585C3.10713 9.143 3.03856 8.97347 3.04427 8.77728C3.04999 8.58109 3.12451 8.41133 3.26785 8.268C3.41118 8.12466 3.58094 8.05323 3.77713 8.05371C3.97332 8.05419 4.14285 8.12562 4.2857 8.268L6.82142 10.8216Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                style="width: 24px; height: 24px; position: relative; display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.6496 12L18.6579 6.99171C19.114 6.53556 19.114 5.79826 18.6579 5.34211C18.2017 4.88596 17.4644 4.88596 17.0083 5.34211L12 10.3504L6.99171 5.34211C6.53556 4.88596 5.79826 4.88596 5.34211 5.34211C4.88596 5.79826 4.88596 6.53556 5.34211 6.99171L10.3504 12L5.34211 17.0083C4.88596 17.4644 4.88596 18.2017 5.34211 18.6579C5.5696 18.8854 5.86826 18.9997 6.16691 18.9997C6.46556 18.9997 6.76422 18.8854 6.99171 18.6579L12 13.6496L17.0083 18.6579C17.2358 18.8854 17.5344 18.9997 17.8331 18.9997C18.1317 18.9997 18.4304 18.8854 18.6579 18.6579C19.114 18.2017 19.114 17.4644 18.6579 17.0083L13.6496 12Z"
                                                        fill="#6D6D6D" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>

                            <!-- Support Row -->
                            <div
                                style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                                <div
                                    style="width: 240px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex; flex-shrink: 0;">
                                    <div
                                        style="align-self: stretch; color: #042F2F; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                                        {{ __('landing.pricing_support') }}</div>
                                </div>
                                @foreach($packages_list as $pkg)
                                    <?php    $pkg_features = json_decode($pkg->features, true) ?: []; ?>
                                    <div
                                        style="width: 270px; text-align: center; color: #6D6D6D; font-size: 20px; font-family: Instrument Sans; font-weight: 500; line-height: 24px; word-wrap: break-word; flex-shrink: 0;">
                                        @php
                                            $support_options = [];
                                            if (in_array('support_email', $pkg_features))
                                                $support_options[] = 'Email';
                                            if (in_array('support_book_meeting', $pkg_features))
                                                $support_options[] = 'Book Meeting';
                                            if (in_array('support_live_chat', $pkg_features))
                                                $support_options[] = 'Live Chat';
                                            if (in_array('support_phone', $pkg_features))
                                                $support_options[] = 'Phone';
                                            echo !empty($support_options) ? implode(', ', $support_options) : '-';
                                        @endphp
                                    </div>
                                @endforeach
                            </div>
                            <div
                                style="align-self: stretch; height: 0px; opacity: 0; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                            </div>
                        </div>
                        <div
                            style="align-self: stretch; height: 0px; opacity: 0; outline: 1px #DCDCDC solid; outline-offset: -0.50px">
                        </div>
                    </div>
                </div>
            </div><!-- End pricing-unified-content -->
        </div><!-- End pricing-unified-scroll -->

        <!-- Gradient Overlay at Bottom -->
        <div
            style="width: 100%; height: 322px; left: 0px; bottom: 0px; position: absolute; background: linear-gradient(180deg, rgba(249, 251, 252, 0) 0%, #F9FBFC 100%); pointer-events: none;">
        </div>
        </div>

        {{-- Old pricing section - commented out --}}
        {{-- @foreach($packages as $package)
        <?php $package_features = json_decode($package->features, true) ?: []; ?>
        <div class="pricing-m d-block d-lg-none d-xl-none mb-5">
            <div class="d-flex justify-content-between">
                <div class="pricing-header">
                    <span class="h3">{{ $package->name }}</span>
                </div>
                <div class="price">
                    <span class="h4"><span class="currency-code">$</span> <span class="package-price"
                            data-weekly="{{ $package->weekly_fee ?? '' }}" data-monthly="{{ $package->monthly_fee }}"
                            data-yearly="{{ $package->yearly_fee }}">{{ $package->monthly_fee }}/month USD</span></span>
                </div>
            </div>
            <div class="price">
                @if($general_setting->disable_frontend_signup)
                <a class="button style2 mt-2" href="{{ url('/') }}#contact">{{ trans('file.Contact') }}</a>
                @else
                <a href="{{ route('onboarding', ['package_id' => $package->id]) }}"
                    class="button style2 d-block w-100 signup-btn mt-2"
                    style="text-decoration: none; display: inline-block;">Sign Up</a>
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
                        if (trim($name) === 'Stock Count') $name = '<span
                            style="white-space:nowrap">Stock&nbsp;Count</span>';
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
                    @if(stripos(strtolower($package->name), 'pro') !== false || stripos(strtolower($package->name),
                    'max') !== false)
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
        @endforeach --}}
        </div>
    </section>

    <!-- Start Your Free Trial Button -->
    <div id="start-trial"
        style="width: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; margin-top: 40px; z-index: 1; gap: 12px; padding-left: 120px; padding-right: 120px;">
        @if($general_setting->disable_frontend_signup)
            <a href="{{ url('/') }}#contact"
                style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; text-decoration: none; cursor: pointer;">
                <div
                    style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                    {{ trans('file.Contact') }}</div>
            </a>
        @else
            <a href="{{ route('onboarding', ['package_id' => $packages->first()->id ?? 1]) }}" class="signup-btn"
                style="z-index:100; padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; border: none; cursor: pointer; text-decoration: none;">
                <div
                    style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                    Start Your Free Trial</div>
            </a>
        @endif
        <div
            style="color: var(--Text-Color-Secondary-Text, #393939); font-size: 14px; font-family: Poppins; font-weight: 400; line-height: 20px; word-wrap: break-word; opacity: 0.75; text-align: center;">
            No card required</div>
    </div>

    <!-- Meet Tilly AI Section -->
    <section class="meet-tilly-section"
        style="width: 100%; padding-left: 120px; padding-right: 120px; padding-top: 80px; padding-bottom: 80px; position: relative; background: white; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: center; gap: 80px; display: flex;">
        <!-- SVG Placeholder - Full width, positioned at same level as Reorder prompts div, extends upward - No space taken -->
        <svg style="position: absolute; left: -120px; right: -120px; top: 152px; width: 100vw; height: 156px; z-index: 0; pointer-events: none; transform: translateY(-100%);"
            xmlns="http://www.w3.org/2000/svg" width="1440" height="156" viewBox="0 0 1440 156" fill="none"
            preserveAspectRatio="none">
            <path
                d="M15.16 151.086L26.49 154.877M15.16 151.086H48.73M15.16 151.086L3.45996 147.169M15.16 151.086H-8.60999M26.49 154.877L22.37 154.876L18.29 154.868L14.29 154.844L10.4301 154.799L6.72998 154.725L3.22998 154.615L-0.0100098 154.46L-3.02002 154.263L-5.60999 153.991L-7.95996 153.676L-8.60999 153.566V151.086M26.49 154.877H59.51M48.73 151.086L59.51 154.877M48.73 151.086H82.29M48.73 151.086L45.97 150.119L37.58 147.168M3.45996 147.169L37.58 147.168M3.45996 147.169L-8.60999 143.129M3.45996 147.169H-8.60999M-8.60999 151.086V147.169M59.51 154.877H92.54M92.54 154.877H125.56M92.54 154.877L82.29 151.086M125.56 154.877H158.59M125.56 154.877L115.85 151.086M82.29 151.086H115.85M82.29 151.086L71.7 147.168M158.59 154.877L191.61 154.877M158.59 154.877L149.42 151.086M115.85 151.086H149.42M115.85 151.086L105.82 147.169M191.61 154.877H224.63M191.61 154.877L182.98 151.086M149.42 151.086L182.98 151.086M149.42 151.086L139.94 147.169M224.63 154.877H257.66M224.63 154.877L216.54 151.086M182.98 151.086H216.54M182.98 151.086L180.78 150.118L179.67 149.632L174.06 147.168M257.66 154.877H290.68M257.66 154.877L250.11 151.086M216.54 151.086H250.11M216.54 151.086L214.48 150.118L208.19 147.168L174.06 147.168M290.68 154.877H323.71M290.68 154.877L283.67 151.086M250.11 151.086H283.67M250.11 151.086L242.31 147.169M323.71 154.877H356.73M323.71 154.877L317.24 151.086M283.67 151.086H317.24M283.67 151.086L281.88 150.119L280.98 149.633L276.43 147.169M356.73 154.877H389.76M356.73 154.877L350.8 151.086M317.24 151.086H350.8M317.24 151.086L310.55 147.169M389.76 154.877L422.78 154.877M389.76 154.877L384.36 151.086M350.8 151.086H384.36M350.8 151.086L349.29 150.118L348.52 149.632L344.67 147.168M422.78 154.877H455.805M422.78 154.877L421.58 153.94L419.77 152.523L417.93 151.086M384.36 151.086L417.93 151.086M384.36 151.086L383.68 150.604L382.99 150.119L378.79 147.169M455.805 154.877H488.829M455.805 154.877L454.74 153.94L451.491 151.086M417.93 151.086H451.491M417.93 151.086L416.69 150.119L416.07 149.633L412.91 147.169M488.829 154.877H521.854M488.829 154.877L485.054 151.086M451.491 151.086H485.054M451.491 151.086L447.033 147.169M521.854 154.877H554.878M521.854 154.877L520.653 153.47L519.436 152.046L519.028 151.566L518.617 151.086M485.054 151.086H518.617M485.054 151.086L484.573 150.603L484.091 150.118L483.606 149.632L481.153 147.168M554.878 154.877H587.903M554.878 154.877L553.877 153.47L553.541 152.997L553.203 152.523L552.181 151.086M518.617 151.086H552.181M518.617 151.086L517.792 150.119L517.377 149.633L516.96 149.143L515.274 147.169M587.903 154.877H620.927M587.903 154.877L585.745 151.086M552.181 151.086H585.745M552.181 151.086L551.494 150.119L550.1 148.161L549.749 147.666L549.395 147.169M620.927 154.877L620.727 154.41L620.528 153.94L619.514 151.566L619.309 151.086M620.927 154.877L653.951 154.877M585.745 151.086H619.309M585.745 151.086L585.47 150.603L585.195 150.118L584.918 149.632L583.517 147.168M619.309 151.086L652.872 151.086M619.309 151.086L617.638 147.168M653.951 154.877H686.976M653.951 154.877L652.872 151.086M686.976 154.877H720M686.976 154.877L686.775 153.47L686.436 151.086M652.872 151.086H686.436M652.872 151.086L652.735 150.604L652.598 150.119L652.459 149.633L651.758 147.169M720 154.877H753.024M720 154.877V151.086M686.436 151.086H720M686.436 151.086L685.879 147.169M753.024 154.877H786.049M753.024 154.877L753.224 153.47L753.564 151.086M720 151.086H753.564M720 151.086V147.168M786.049 154.877H819.073M786.049 154.877L787.127 151.086M753.564 151.086H787.127M753.564 151.086L754.121 147.169M819.073 154.877L819.273 154.41L819.472 153.94L820.486 151.566L820.691 151.086M819.073 154.877H852.097M787.127 151.086H820.691M787.127 151.086L787.265 150.604L787.402 150.119L787.541 149.633L787.96 148.161L788.242 147.169M820.691 151.086H854.255M820.691 151.086L822.362 147.169M852.097 154.877L885.122 154.877M852.097 154.877L853.981 151.567L854.255 151.086M885.122 154.877H918.146M885.122 154.877L886.123 153.47L886.459 152.997L887.136 152.046L887.477 151.566L887.819 151.086M854.255 151.086L887.819 151.086M854.255 151.086L854.53 150.603L854.805 150.118L855.082 149.632L856.484 147.169M918.146 154.877H951.171M918.146 154.877L919.347 153.47L920.564 152.046L920.972 151.566L921.383 151.086M887.819 151.086H921.383M887.819 151.086L888.506 150.118L889.9 148.16L890.605 147.168M951.171 154.877H984.195M951.171 154.877L954.946 151.086M921.383 151.086H954.946M921.383 151.086L922.208 150.119L922.623 149.633L923.04 149.143L924.726 147.169M984.195 154.877H1017.22M984.195 154.877L985.26 153.94L988.509 151.086M954.946 151.086L955.427 150.604L958.847 147.169M954.946 151.086H988.509M1017.22 154.877H1050.24M1017.22 154.877L1022.07 151.086M988.509 151.086H1022.07M988.509 151.086L989.059 150.603L992.967 147.169M1050.24 154.877H1083.27M1050.24 154.877L1055.64 151.086M1022.07 151.086H1055.64M1022.07 151.086L1023.31 150.118L1023.93 149.632L1027.09 147.169M1083.27 154.877L1116.29 154.877M1083.27 154.877L1089.2 151.086M1055.64 151.086H1089.2M1055.64 151.086L1056.32 150.604L1057.01 150.119L1061.21 147.169M1116.29 154.877H1149.32M1116.29 154.877L1122.76 151.086M1089.2 151.086L1122.76 151.086M1089.2 151.086L1090.71 150.119L1091.48 149.633L1095.33 147.169M1149.32 154.877H1182.34M1149.32 154.877L1156.33 151.086M1122.76 151.086H1156.33M1122.76 151.086L1123.59 150.603L1129.45 147.169M1182.34 154.877H1215.37M1182.34 154.877L1189.89 151.086M1156.33 151.086H1189.89M1156.33 151.086L1158.12 150.118L1159.02 149.632L1163.57 147.168M1215.37 154.877H1248.39M1215.37 154.877L1223.46 151.086M1189.89 151.086H1223.46M1189.89 151.086L1197.69 147.169M1248.39 154.877H1281.41M1248.39 154.877L1257.02 151.086M1223.46 151.086H1257.02M1223.46 151.086L1225.52 150.119L1231.81 147.169M1281.41 154.877H1314.44M1281.41 154.877L1290.58 151.086M1257.02 151.086H1290.58M1257.02 151.086L1259.22 150.118L1260.33 149.632L1265.93 147.168M1314.44 154.877L1347.46 154.877M1314.44 154.877L1324.15 151.086M1290.58 151.086H1324.15M1290.58 151.086L1300.06 147.168M1347.46 154.877H1380.49M1347.46 154.877L1357.71 151.086M1324.15 151.086L1357.71 151.086M1324.15 151.086L1334.18 147.169M1380.49 154.877H1413.51M1380.49 154.877L1391.27 151.086M1357.71 151.086H1391.27M1357.71 151.086L1368.3 147.169M1413.51 154.877L1417.63 154.876L1421.71 154.868L1425.7 154.844L1429.57 154.799L1433.27 154.725L1436.77 154.615L1440.01 154.46L1443.02 154.263L1445.61 153.991L1447.96 153.676L1448.61 153.566V151.086M1413.51 154.877L1424.84 151.086M1391.27 151.086H1424.84M1391.27 151.086L1394.03 150.119L1402.42 147.169M1448.61 151.086H1424.84M1448.61 151.086V147.169M1368.3 147.169H1334.18M1368.3 147.169H1402.42M1334.18 147.169L1344.55 143.12M1334.18 147.169L1300.06 147.168M1231.81 147.169H1197.69M1231.81 147.169L1265.93 147.168M1197.69 147.169L1163.57 147.168M1095.33 147.169L1101.67 143.12M1095.33 147.169H1061.21M1095.33 147.169L1129.45 147.169M1061.21 147.169L1064.79 144.654L1066.97 143.12M1061.21 147.169H1027.09M958.847 147.169L962.879 143.12M958.847 147.169H924.726M958.847 147.169H992.967M924.726 147.169L926.872 144.654L928.182 143.12M924.726 147.169L890.605 147.168M822.362 147.169L822.79 146.17L823.436 144.654L823.872 143.634L824.091 143.12M822.362 147.169H788.242M822.362 147.169H856.484M788.242 147.169L788.67 145.667L789.248 143.634L789.394 143.12M788.242 147.169H754.121M685.879 147.169L685.808 146.67L685.737 146.17L685.665 145.667L685.594 145.162L685.521 144.654L685.303 143.12M685.879 147.169H651.758M685.879 147.169L720 147.168M651.758 147.169L651.33 145.667L650.752 143.634L650.606 143.12M651.758 147.169L617.638 147.168M549.395 147.169L548.684 146.17L546.515 143.12M549.395 147.169H515.274M549.395 147.169L583.517 147.168M515.274 147.169L513.128 144.654L511.818 143.12M515.274 147.169L481.153 147.168M412.91 147.169L408.38 143.634L407.73 143.12M412.91 147.169L378.79 147.169M412.91 147.169H447.033M378.79 147.169L375.21 144.654L373.03 143.12M378.79 147.169L344.67 147.168M276.43 147.169L268.94 143.12M276.43 147.169H242.31M276.43 147.169H310.55M242.31 147.169L234.24 143.12M242.31 147.169L208.19 147.17L199.55 143.12M139.94 147.169L130.15 143.12M139.94 147.169L174.06 147.168M139.94 147.169H105.82M105.82 147.169L95.45 143.12M105.82 147.169L71.7 147.168M1448.73 115.631H1448.61M1448.61 115.631H1414.94M1448.61 115.631V110.435M1448.61 115.631V117.46M1414.94 115.631L1402.13 120.634M1414.94 115.631L1428.25 110.435M1414.94 115.631H1376.33M1402.13 120.634L1389.78 125.457M1402.13 120.634H1364.23M1428.25 110.435L1442.07 105.037M1428.25 110.435H1388.9M1428.25 110.435H1448.61M1376.33 115.631L1364.23 120.633M1376.33 115.631L1388.9 110.435M1376.33 115.631L1337.73 115.631M1402.13 120.634H1440.02M1440.02 120.634L1426.99 125.457M1440.02 120.634H1448.61M1440.02 120.634L1448.61 117.46M1448.61 120.634V117.46M1448.61 120.634V125.456M1402.28 134.599H1366.37M1402.28 134.599L1390.56 138.933M1402.28 134.599H1438.19M1366.37 134.599L1355.27 138.933M1366.37 134.599L1377.87 130.109M1366.37 134.599H1330.46M1390.56 138.933H1355.27M1390.56 138.933L1379.24 143.121M1390.56 138.933H1425.86M1438.19 134.599L1425.86 138.932M1438.19 134.599H1448.61M1438.19 134.599L1448.61 130.938M1402.28 134.599L1414.41 130.109H1377.87M1355.27 138.933L1319.98 138.933M1355.27 138.933L1344.55 143.121M1379.24 143.121L1344.55 143.12M1379.24 143.121L1368.3 147.171M1425.86 138.933L1413.94 143.121M1425.86 138.933H1448.61M1319.98 138.933L1330.46 134.598M1319.98 138.933L1284.69 138.932M1319.98 138.933L1309.85 143.12M1448.98 36.651H1448.61M1448.61 36.651H1417.83M1448.61 36.651L1448.61 44.946M1448.61 36.651L1448.61 27.942M1417.83 36.651L1401.3 44.946M1417.83 36.651L1435.17 27.942M1417.83 36.651L1367.98 36.651M1401.3 44.946L1385.54 52.8589M1401.3 44.946L1352.64 44.946M1401.3 44.946H1448.61M1435.17 27.942L1384.09 27.942M1435.17 27.942H1448.61M1435.17 27.942L1448.61 21.196M1367.98 36.651L1352.64 44.946M1367.98 36.651L1384.09 27.942M1367.98 36.651H1318.14M1385.54 52.8589L1433.08 52.8589M1385.54 52.8589L1370.49 60.4129M1385.54 52.8589H1338M1352.64 44.946L1338 52.8589M1352.64 44.946H1303.97M1448.61 44.946V45.582M1433.08 52.8589L1416.96 60.4129M1433.08 52.8589H1448.61M1433.08 52.8589L1448.61 45.582M1416.96 60.4129L1401.55 67.634M1416.96 60.4129L1370.49 60.4129M1416.96 60.4129H1448.61M1448.61 52.8589V45.582M1448.61 52.8589L1448.61 60.4129M1401.55 67.634L1356.11 67.634M1401.55 67.634L1386.81 74.5419M1401.55 67.634H1446.99M1356.11 67.634L1342.35 74.5419M1356.11 67.634L1370.49 60.4129M1356.11 67.634H1310.68M1386.81 74.5419H1342.35M1386.81 74.5419L1431.26 74.5419M1386.81 74.5419L1372.69 81.157M1446.99 67.634L1431.26 74.5419M1446.99 67.634H1448.61M1446.99 67.634L1448.61 66.921M1342.35 74.5419L1329.18 81.157M1342.35 74.5419H1297.9M1370.49 60.4129H1324.03M1310.68 67.634L1297.9 74.5419M1310.68 67.634L1324.03 60.4129M1310.68 67.634L1265.24 67.634M1431.26 74.5419L1416.2 81.157M1431.26 74.5419H1448.61M1372.69 81.157H1329.18M1372.69 81.157L1416.2 81.157M1372.69 81.157L1359.16 87.498M1329.18 81.157L1316.54 87.498M1329.18 81.157H1285.66M1297.9 74.5419L1285.66 81.157M1297.9 74.5419L1253.45 74.5419M1346.17 93.582H1304.43M1346.17 93.582L1333.71 99.423M1346.17 93.582L1387.92 93.582M1333.71 99.423L1292.79 99.423M1333.71 99.423L1374.62 99.423M1333.71 99.423L1321.73 105.037M1387.92 93.582H1429.66M1387.92 93.582L1374.62 99.423M1387.92 93.582L1401.76 87.498M1346.17 93.582L1359.16 87.498M1359.16 87.498H1316.54M1359.16 87.498L1401.76 87.498M1304.43 93.582L1292.79 99.423M1304.43 93.582L1316.54 87.498M1304.43 93.582L1262.68 93.582M1292.79 99.423L1281.61 105.037M1292.79 99.423H1251.88M1316.54 87.498L1273.93 87.498M1262.68 93.582L1251.88 99.423M1262.68 93.582L1273.93 87.498M1262.68 93.582H1220.94M1374.62 99.423H1415.53M1374.62 99.423L1361.84 105.037M1321.73 105.037L1281.61 105.037M1321.73 105.037H1361.84M1321.73 105.037L1310.21 110.435M1281.61 105.037L1270.86 110.435M1281.61 105.037H1241.5M1251.88 99.423L1241.5 105.037M1251.88 99.423H1210.96M1299.12 115.631H1260.51M1299.12 115.631L1288.44 120.634M1299.12 115.631L1337.73 115.631M1299.12 115.631L1310.21 110.435M1260.51 115.631L1250.54 120.634M1260.51 115.631L1270.86 110.435M1260.51 115.631H1221.9M1288.44 120.634H1250.54M1288.44 120.634L1326.34 120.634M1288.44 120.634L1278.15 125.457M1337.73 115.631L1326.34 120.634M1337.73 115.631L1349.55 110.436L1310.21 110.435M1310.21 110.435L1270.86 110.435M1250.54 120.634L1240.94 125.457M1250.54 120.634H1212.65M1270.86 110.435H1231.51M1221.9 115.631L1212.65 120.634M1221.9 115.631L1231.51 110.435M1221.9 115.631H1183.3M1326.34 120.634L1364.23 120.633M1326.34 120.634L1315.36 125.457M1278.15 125.457H1240.94M1278.15 125.457L1315.36 125.457M1278.15 125.457L1268.22 130.108M1240.94 125.457H1203.73M1212.65 120.634L1203.73 125.457M1212.65 120.634H1174.75M1222.73 134.597H1258.64L1249.39 138.932M1249.39 138.932H1214.1M1249.39 138.932L1240.46 143.12M1249.39 138.932H1284.69M1268.22 130.108L1258.64 134.598H1294.55L1330.46 134.598M1268.22 130.108L1304.77 130.109M1222.73 134.598L1214.1 138.932M1222.73 134.598L1231.68 130.108M1222.73 134.598H1186.82M1214.1 138.932H1178.81M1214.1 138.932L1205.76 143.12M1240.46 143.12H1205.76M1240.46 143.12L1231.82 147.17M1240.46 143.12H1275.15M1284.69 138.932L1294.55 134.598L1304.77 130.109M1284.69 138.932L1275.15 143.12M1423.07 -107.177L1399.81 -90.8301M1423.07 -107.177L1447.97 -124.682M1423.07 -107.177H1352.76M1423.07 -107.177H1448.61M1399.81 -90.8301L1378.05 -75.5311M1399.81 -90.8301L1331.83 -90.8301M1399.81 -90.8301H1448.61M1447.97 -124.682H1375.18M1447.97 -124.682H1448.61M1447.97 -124.682L1448.61 -125.126M1352.76 -107.177L1331.83 -90.8301M1352.76 -107.177L1375.18 -124.682M1352.76 -107.177H1282.46M1448.61 -107.177V-124.682M1448.61 -107.177V-90.8301M1378.05 -75.5311L1357.63 -61.1801M1378.05 -75.5311L1312.24 -75.5311M1378.05 -75.5311H1443.85L1421.39 -61.1801M1331.83 -90.8301L1312.24 -75.5311M1331.83 -90.8301H1263.85M1448.61 -90.8301V-78.5701M1400.29 -47.6931H1338.44M1400.29 -47.6931L1380.41 -34.994M1400.29 -47.6931L1421.39 -61.1801M1400.29 -47.6931H1448.61M1338.44 -47.6931L1320.38 -34.994M1338.44 -47.6931L1357.63 -61.1801M1338.44 -47.6931L1276.6 -47.6931M1380.41 -34.994L1320.38 -34.994M1380.41 -34.994H1440.45M1380.41 -34.994L1361.67 -23.0161M1421.39 -61.1801H1357.63M1421.39 -61.1801H1448.61M1448.61 -47.6931V-61.1801M1448.61 -47.6931V-39.772M1320.38 -34.994L1303.33 -23.0161M1320.38 -34.994H1260.34M1357.63 -61.1801L1293.87 -61.1801M1276.6 -47.6931L1260.34 -34.994M1276.6 -47.6931L1293.87 -61.1801M1276.6 -47.6931H1214.75M1440.45 -34.994L1420 -23.0161M1440.45 -34.994H1448.61M1440.45 -34.994L1448.61 -39.772M1361.67 -23.0161L1303.33 -23.0161M1361.67 -23.0161H1420M1361.67 -23.0161L1343.96 -11.7001M1303.33 -23.0161L1287.23 -11.7001M1303.33 -23.0161H1245M1260.34 -34.994L1245 -23.0161M1260.34 -34.994H1200.3M1327.2 -0.990051H1272M1327.2 -0.990051L1311.32 9.15794M1327.2 -0.990051L1382.4 -0.990051M1327.2 -0.990051L1343.96 -11.7001M1272 -0.990051L1257.56 9.15794M1272 -0.990051L1287.23 -11.7001M1272 -0.990051H1216.8M1311.32 9.15794H1257.56M1311.32 9.15794L1365.07 9.15794M1311.32 9.15794L1296.24 18.7899M1382.4 -0.990051H1437.6M1382.4 -0.990051L1365.07 9.15794M1382.4 -0.990051L1400.68 -11.7001M1343.96 -11.7001L1287.23 -11.7001M1343.96 -11.7001H1400.68M1257.56 9.15794L1243.86 18.7899M1257.56 9.15794H1203.8M1287.23 -11.7001H1230.51M1216.8 -0.990051L1203.8 9.15794M1216.8 -0.990051L1230.51 -11.7001M1216.8 -0.990051H1161.6M1365.07 9.15794H1418.83M1365.07 9.15794L1348.63 18.7899M1296.24 18.7899H1243.86M1296.24 18.7899L1348.63 18.7899M1296.24 18.7899L1281.92 27.942M1243.86 18.7899L1230.84 27.942M1243.86 18.7899H1191.47M1203.8 9.15794L1191.47 18.7899M1203.8 9.15794H1150.05M1268.29 36.651H1218.45M1268.29 36.651L1255.31 44.946M1268.29 36.651L1318.14 36.651M1268.29 36.651L1281.92 27.942M1218.45 36.651L1206.64 44.946M1218.45 36.651L1230.84 27.942M1218.45 36.651H1168.6M1255.31 44.946H1206.64M1255.31 44.946L1303.97 44.946M1255.31 44.946L1242.93 52.8589M1318.14 36.651L1303.97 44.946M1318.14 36.651L1333 27.942M1281.92 27.942L1230.84 27.942M1281.92 27.942H1333M1206.64 44.946L1195.39 52.8589M1206.64 44.946L1157.98 44.946M1230.84 27.942H1179.75M1168.6 36.651L1157.98 44.946M1168.6 36.651L1179.75 27.942M1168.6 36.651L1118.76 36.651M1303.97 44.946L1290.46 52.8589M1242.93 52.8589H1195.39M1242.93 52.8589L1290.46 52.8589M1242.93 52.8589L1231.1 60.4129M1195.39 52.8589L1184.64 60.4129M1195.39 52.8589L1147.85 52.8589M1157.98 44.946L1147.85 52.8589M1157.98 44.946H1109.32M1219.8 67.634H1174.37M1219.8 67.634L1208.99 74.5419M1219.8 67.634H1265.24M1219.8 67.634L1231.1 60.4129M1174.37 67.634L1164.54 74.5419M1174.37 67.634L1184.64 60.4129M1174.37 67.634L1128.93 67.634M1208.99 74.5419H1164.54M1208.99 74.5419H1253.45M1208.99 74.5419L1198.64 81.157M1265.24 67.634L1253.45 74.5419M1265.24 67.634L1277.57 60.4129M1231.1 60.4129H1184.64M1231.1 60.4129L1277.57 60.4129M1164.54 74.5419L1155.12 81.157M1164.54 74.5419L1120.08 74.5419M1184.64 60.4129L1138.17 60.4129M1128.93 67.634L1120.08 74.5419M1128.93 67.634L1138.17 60.4129M1128.93 67.634H1083.49M1253.45 74.5419L1242.15 81.157M1198.64 81.157L1155.12 81.157M1198.64 81.157H1242.15M1198.64 81.157L1188.71 87.498M1155.12 81.157L1146.1 87.498M1155.12 81.157H1111.61M1120.08 74.5419L1111.61 81.157M1120.08 74.5419H1075.63M1179.19 93.582H1137.45M1179.19 93.582L1170.05 99.423M1179.19 93.582H1220.94M1179.19 93.582L1188.71 87.498M1137.45 93.582L1136.39 94.325L1129.14 99.423M1137.45 93.582L1146.1 87.498M1137.45 93.582L1095.7 93.582M1170.05 99.423L1129.14 99.423M1170.05 99.423H1210.96M1170.05 99.423L1161.27 105.037M1220.94 93.582L1210.96 99.423M1220.94 93.582L1231.32 87.498M1188.71 87.498L1146.1 87.498M1188.71 87.498H1231.32M1129.14 99.423L1121.15 105.037M1129.14 99.423H1088.22M1146.1 87.498H1103.49M1095.7 93.582L1088.22 99.423M1095.7 93.582L1103.49 87.498M1095.7 93.582L1053.96 93.582M1210.96 99.423L1201.38 105.037M1161.27 105.037L1121.15 105.037M1161.27 105.037H1201.38M1161.27 105.037L1152.82 110.435M1121.15 105.037L1114.42 109.772L1113.47 110.435M1121.15 105.037H1081.04M1088.22 99.423L1081.04 105.037M1088.22 99.423L1047.31 99.423M1144.69 115.631L1106.08 115.631M1144.69 115.631L1136.86 120.634M1144.69 115.631H1183.3M1144.69 115.631L1152.82 110.435M1106.08 115.631L1098.96 120.634M1106.08 115.631L1108.82 113.705L1113.47 110.435M1106.08 115.631L1067.47 115.631M1136.86 120.634L1098.96 120.634M1136.86 120.634H1174.75M1136.86 120.634L1129.31 125.457M1183.3 115.631L1175.8 120.02L1174.75 120.634M1183.3 115.631L1192.17 110.436M1152.82 110.435L1113.47 110.435M1152.82 110.435L1192.17 110.436M1098.96 120.634L1092.1 125.457M1098.96 120.634L1061.06 120.634M1113.47 110.435H1074.12M1067.47 115.631L1061.06 120.634M1067.47 115.631L1069.11 114.351L1074.12 110.435M1067.47 115.631H1028.86M1174.75 120.634L1166.52 125.457M1129.31 125.457H1092.1M1129.31 125.457L1166.52 125.457M1129.31 125.457L1122.03 130.108M1092.1 125.457L1085.48 130.108M1092.1 125.457L1054.89 125.457M1061.06 120.634L1054.89 125.457M1061.06 120.634H1023.17M1079.1 134.597H1115.01L1108.22 138.932M1108.22 138.932L1072.93 138.932M1108.22 138.932L1101.67 143.12M1108.22 138.932H1143.52M1150.91 134.598L1115.01 134.598L1122.03 130.108M1122.03 130.108L1085.48 130.108M1122.03 130.108L1158.58 130.109L1166.52 125.457M1079.1 134.598L1074.45 137.862L1073.69 138.399L1072.93 138.932M1079.1 134.598L1085.48 130.108M1079.1 134.598H1043.19M1072.93 138.932H1037.64M1072.93 138.932L1066.97 143.12M1085.48 130.108L1048.93 130.109M1043.19 134.598L1037.64 138.932M1043.19 134.598L1048.93 130.109M1043.19 134.598H1007.28M1101.67 143.12H1066.97M1101.67 143.12L1136.36 143.12M1143.52 138.932H1178.81M1143.52 138.932L1150.92 134.598M1143.52 138.932L1136.36 143.12M1037.64 138.932H1002.34M1037.64 138.932L1032.27 143.12M1066.97 143.12H1032.27M1397.6 -293.388H1300.8M1397.6 -293.388L1367.12 -262.783M1397.6 -293.388L1431.09 -327.02M1397.6 -293.388L1448.61 -293.389M1300.8 -293.388L1274.67 -262.783M1300.8 -293.388L1329.51 -327.02M1300.8 -293.388L1204 -293.388M1367.12 -262.783H1274.67M1367.12 -262.783L1339.26 -234.812M1367.12 -262.783H1448.61M1431.09 -327.02H1329.51M1431.09 -327.02L1448.61 -344.61M1431.09 -327.02H1448.61M1448.61 -293.389L1448.61 -327.02M1448.61 -293.389V-262.783M1274.67 -262.783L1250.79 -234.812M1274.67 -262.783L1182.23 -262.783M1329.51 -327.02L1361.2 -364.149M1329.51 -327.02H1227.92M1204 -293.388L1182.23 -262.783M1204 -293.388L1227.92 -327.02M1204 -293.388H1107.2M1339.26 -234.812H1250.79M1339.26 -234.812H1427.73M1339.26 -234.812L1313.7 -209.15M1448.61 -262.783V-253.158M1250.79 -234.812L1228.89 -209.15M1250.79 -234.812L1162.33 -234.812M1182.23 -262.783L1162.33 -234.812M1182.23 -262.783H1089.78M1290.17 -185.522L1208.72 -185.522M1290.17 -185.522L1268.44 -163.696M1290.17 -185.522H1371.63M1290.17 -185.522L1313.7 -209.15M1208.72 -185.522L1190.09 -163.696M1208.72 -185.522L1228.89 -209.15M1208.72 -185.522H1127.27M1268.44 -163.696L1190.09 -163.696M1268.44 -163.696H1346.79M1268.44 -163.696L1248.3 -143.473M1371.63 -185.522L1346.79 -163.696M1371.63 -185.522L1398.52 -209.15M1371.63 -185.522H1448.61M1313.7 -209.15H1228.89M1313.7 -209.15H1398.52M1190.09 -163.696L1172.83 -143.473M1190.09 -163.696H1111.74M1228.89 -209.15L1144.08 -209.15M1127.27 -185.522L1111.74 -163.696M1127.27 -185.522L1144.08 -209.15M1127.27 -185.522H1045.81M1346.79 -163.696H1425.13M1346.79 -163.696L1323.77 -143.473M1248.3 -143.473L1172.83 -143.473M1248.3 -143.473H1323.77M1248.3 -143.473L1229.58 -124.682M1172.83 -143.473L1156.79 -124.682M1172.83 -143.473H1097.35M1111.74 -163.696L1097.35 -143.473M1111.74 -163.696H1033.39M1212.15 -107.177H1141.84M1212.15 -107.177L1195.87 -90.8301M1212.15 -107.177L1282.46 -107.177M1212.15 -107.177L1229.58 -124.682M1141.84 -107.177L1127.89 -90.8301M1141.84 -107.177L1156.79 -124.682M1141.84 -107.177H1071.54M1195.87 -90.8301H1127.89M1195.87 -90.8301H1263.85M1195.87 -90.8301L1180.63 -75.5311M1282.46 -107.177L1263.85 -90.8301M1282.46 -107.177L1302.38 -124.682M1229.58 -124.682L1156.79 -124.682M1229.58 -124.682H1302.38M1127.89 -90.8301L1114.83 -75.5311M1127.89 -90.8301L1059.91 -90.8301M1156.79 -124.682H1083.99M1071.54 -107.177L1059.91 -90.8301M1071.54 -107.177L1083.99 -124.682M1071.54 -107.177H1001.23M1263.85 -90.8301L1246.44 -75.5311M1180.63 -75.5311H1114.83M1180.63 -75.5311H1246.44M1180.63 -75.5311L1166.34 -61.1801M1114.83 -75.5311L1102.58 -61.1801M1114.83 -75.5311L1049.02 -75.5311M1059.91 -90.8301L1049.02 -75.5311M1059.91 -90.8301H991.925M1152.91 -47.6931L1091.07 -47.6931M1152.91 -47.6931L1140.26 -34.994M1152.91 -47.6931H1214.75M1152.91 -47.6931L1166.34 -61.1801M1091.07 -47.6931L1080.23 -34.994M1091.07 -47.6931L1102.58 -61.1801M1091.07 -47.6931H1029.22M1140.26 -34.994L1080.23 -34.994M1140.26 -34.994H1200.3M1140.26 -34.994L1128.33 -23.0161M1214.75 -47.6931L1200.3 -34.994M1214.75 -47.6931L1230.1 -61.1801M1166.34 -61.1801H1102.58M1166.34 -61.1801H1230.1M1080.23 -34.994L1070 -23.0161M1080.23 -34.994H1020.19M1102.58 -61.1801L1038.82 -61.1801M1029.22 -47.6931L1020.19 -34.994M1029.22 -47.6931L1038.82 -61.1801M1029.22 -47.6931H967.377M1200.3 -34.994L1186.67 -23.0161M1128.33 -23.0161L1070 -23.0161M1128.33 -23.0161H1186.67M1128.33 -23.0161L1117.06 -11.7001M1070 -23.0161L1060.34 -11.7001M1070 -23.0161H1011.67M1020.19 -34.994L1011.67 -23.0161M1020.19 -34.994H960.15M1106.4 -0.990051L1051.2 -0.990051M1106.4 -0.990051L1096.29 9.15794M1106.4 -0.990051H1161.6M1106.4 -0.990051L1117.06 -11.7001M1051.2 -0.990051L1042.54 9.15794M1051.2 -0.990051L1060.34 -11.7001M1051.2 -0.990051H995.999M1096.29 9.15794H1042.54M1096.29 9.15794L1150.05 9.15794M1096.29 9.15794L1086.7 18.7899M1161.6 -0.990051L1150.05 9.15794M1161.6 -0.990051L1173.79 -11.7001M1117.06 -11.7001L1060.34 -11.7001M1117.06 -11.7001H1173.79M1042.54 9.15794L1034.31 18.7899M1042.54 9.15794H988.78M1060.34 -11.7001H1003.62M995.999 -0.990051L988.78 9.15794M995.999 -0.990051L1003.62 -11.7001M995.999 -0.990051H940.799M1150.05 9.15794L1139.08 18.7899M1086.7 18.7899H1034.31M1086.7 18.7899L1139.08 18.7899M1086.7 18.7899L1077.58 27.942M1034.31 18.7899L1026.5 27.942M1034.31 18.7899H981.928M988.78 9.15794L981.928 18.7899M988.78 9.15794H935.023M1068.91 36.651L1019.07 36.651M1068.91 36.651L1060.65 44.946M1068.91 36.651H1118.76M1068.91 36.651L1077.58 27.942M1019.07 36.651L1011.99 44.946M1019.07 36.651L1026.5 27.942M1019.07 36.651H969.223M1060.65 44.946L1011.99 44.946M1060.65 44.946H1109.32M1060.65 44.946L1052.77 52.8589M1118.76 36.651L1109.32 44.946M1118.76 36.651L1128.67 27.942M1077.58 27.942L1026.5 27.942M1077.58 27.942H1128.67M1011.99 44.946L1005.23 52.8589M1011.99 44.946H963.322M1026.5 27.942H975.418M969.223 36.651L963.322 44.946M969.223 36.651L975.418 27.942M969.223 36.651L919.378 36.651M1109.32 44.946L1100.31 52.8589M1052.77 52.8589L1005.23 52.8589M1052.77 52.8589H1100.31M1052.77 52.8589L1045.25 60.4129M1005.23 52.8589L998.783 60.4129M1005.23 52.8589H957.693M963.322 44.946L959.773 49.935L957.693 52.8589M963.322 44.946L914.657 44.946M1038.06 67.634H992.619M1038.06 67.634L1031.18 74.5419M1038.06 67.634L1083.49 67.634M1038.06 67.634L1045.25 60.4129M992.619 67.634L986.723 74.5419M992.619 67.634L998.783 60.4129M992.619 67.634H947.183M1031.18 74.5419H986.723M1031.18 74.5419L1075.63 74.5419M1031.18 74.5419L1024.59 81.157M1083.49 67.634L1075.63 74.5419M1083.49 67.634L1091.71 60.4129M1045.25 60.4129L998.783 60.4129M1045.25 60.4129H1091.71M986.723 74.5419L981.075 81.157M986.723 74.5419H942.269M998.783 60.4129H952.319M947.183 67.634L942.269 74.5419M947.183 67.634L948.446 65.8589L952.319 60.4129M947.183 67.634L901.747 67.634M1075.63 74.5419L1068.1 81.157M1024.59 81.157H981.075M1024.59 81.157L1068.1 81.157M1024.59 81.157L1018.27 87.498M981.075 81.157L978.341 84.3609L975.662 87.498M981.075 81.157H937.563M942.269 74.5419L937.563 81.157M942.269 74.5419L897.815 74.5419M1012.21 93.582H970.469M1012.21 93.582L1006.4 99.423M1012.21 93.582H1053.96M1012.21 93.582L1018.27 87.498M970.469 93.582L971.107 92.8349L975.662 87.498M970.469 93.582L965.483 99.423M970.469 93.582H928.724M1006.4 99.423H965.483M1006.4 99.423H1047.31M1006.4 99.423L1000.81 105.037M1053.96 93.582L1047.31 99.423M1053.96 93.582L1060.88 87.498M1018.27 87.498H975.662M1018.27 87.498L1060.88 87.498M975.662 87.498H933.052M965.483 99.423L960.691 105.037M965.483 99.423H924.569M928.724 93.582L924.569 99.423M928.724 93.582L933.052 87.498M928.724 93.582L886.979 93.582M1047.31 99.423L1040.92 105.037M1000.81 105.037H960.691M1000.81 105.037H1040.92M1000.81 105.037L995.43 110.435M960.691 105.037L956.082 110.436M960.691 105.037H920.576M924.569 99.423L920.576 105.037M924.569 99.423L883.655 99.423M990.256 115.631H951.648M990.256 115.631L985.272 120.634M990.256 115.631H1028.86M990.256 115.631L995.43 110.435M951.648 115.631L947.376 120.634M951.648 115.631L953.291 113.705L954.4 112.406L956.082 110.436M951.648 115.631H913.04M985.272 120.634H947.376M985.272 120.634H1023.17M985.272 120.634L980.47 125.457M1028.86 115.631L1023.17 120.634M1028.86 115.631L1034.78 110.436M995.43 110.435L956.082 110.436M995.43 110.435L1034.78 110.436M947.376 120.634L945.814 122.464L944.785 123.67L943.259 125.457M947.376 120.634H909.48M956.082 110.436L916.735 110.435M913.04 115.631L912.138 116.9L909.48 120.634M913.04 115.631L913.494 114.992L913.951 114.351L915.333 112.406L915.799 111.753L916.735 110.435M913.04 115.631L874.432 115.631M1023.17 120.634L1017.68 125.457M980.47 125.457H943.259M980.47 125.457H1017.68M980.47 125.457L976.98 128.962L975.837 130.108M943.259 125.457L941.256 127.804L939.289 130.109M943.259 125.457L906.049 125.457M909.48 120.634L909.044 121.247L908.611 121.857L906.895 124.269L906.049 125.457M909.48 120.634L871.584 120.634M935.458 134.597H971.367L968.115 137.862L967.05 138.932M967.05 138.932H931.757M967.05 138.932L962.879 143.12M967.05 138.932H1002.34M1007.28 134.598H971.367L975.27 130.678L975.837 130.108M1007.28 134.598L1002.34 138.932M1007.28 134.598L1012.39 130.109M975.837 130.108L939.289 130.109M975.837 130.108L1012.39 130.109M935.458 134.598L932.67 137.862L932.213 138.399L931.757 138.932M935.458 134.598L937.357 132.373L939.289 130.109M935.458 134.598H899.548M931.757 138.932H896.464M931.757 138.932L928.182 143.12M939.289 130.109H902.741M899.548 134.598L896.464 138.932M899.548 134.598L902.741 130.109M899.548 134.598H863.638M962.879 143.12H928.182M962.879 143.12H997.576M1002.34 138.932L998.752 142.086L997.576 143.12M896.464 138.932L861.172 138.932M896.464 138.932L894.221 142.086L893.485 143.12M928.182 143.12H893.485M1010.4 -293.388H913.599M1010.4 -293.388L997.336 -262.783M1010.4 -293.388H1107.2M1010.4 -293.388L1024.75 -327.02M913.599 -293.388L904.89 -262.783M913.599 -293.388L923.168 -327.02M913.599 -293.388H816.799M997.336 -262.783H904.89M997.336 -262.783H1089.78M997.336 -262.783L985.398 -234.812M1107.2 -293.388L1089.78 -262.783M1107.2 -293.388L1126.34 -327.02M1024.75 -327.02H923.168M1024.75 -327.02L1040.6 -364.149M1024.75 -327.02H1126.34M904.89 -262.783L896.932 -234.812M904.89 -262.783H812.445M923.168 -327.02L933.733 -364.149M923.168 -327.02H821.585M816.799 -293.388L812.445 -262.783M816.799 -293.388L821.585 -327.02M816.799 -293.388L720 -293.388M1089.78 -262.783L1073.86 -234.812M985.398 -234.812H896.932M985.398 -234.812H1073.86M985.398 -234.812L974.445 -209.15M896.932 -234.812L889.63 -209.15M896.932 -234.812H808.466M812.445 -262.783L808.466 -234.812M812.445 -262.783L720 -262.783M964.36 -185.522H882.907M964.36 -185.522L955.044 -163.696M964.36 -185.522H1045.81M964.36 -185.522L974.445 -209.15M882.907 -185.522L876.696 -163.696M882.907 -185.522L889.63 -209.15M882.907 -185.522H801.453M955.044 -163.696H876.696M955.044 -163.696H1033.39M955.044 -163.696L946.413 -143.473M1045.81 -185.522L1033.39 -163.696M1045.81 -185.522L1059.26 -209.15M974.445 -209.15H889.63M974.445 -209.15H1059.26M876.696 -163.696L870.942 -143.473M876.696 -163.696H798.348M889.63 -209.15H804.815M801.453 -185.522L798.348 -163.696M801.453 -185.522L804.815 -209.15M801.453 -185.522L720 -185.522M1033.39 -163.696L1021.88 -143.473M946.413 -143.473H870.942M946.413 -143.473H1021.88M946.413 -143.473L938.393 -124.682M870.942 -143.473L865.595 -124.682M870.942 -143.473H795.471M798.348 -163.696L795.471 -143.473M798.348 -163.696L720 -163.696M930.921 -107.177H860.614M930.921 -107.177L923.944 -90.8301M930.921 -107.177H1001.23M930.921 -107.177L938.393 -124.682M860.614 -107.177L855.963 -90.8301M860.614 -107.177L865.595 -124.682M860.614 -107.177H790.307M923.944 -90.8301L855.963 -90.8301M923.944 -90.8301H991.925M923.944 -90.8301L917.414 -75.5311M1001.23 -107.177L991.925 -90.8301M1001.23 -107.177L1011.19 -124.682M938.393 -124.682H865.595M938.393 -124.682H1011.19M855.963 -90.8301L851.609 -75.5311M855.963 -90.8301H787.981M865.595 -124.682H792.798M790.307 -107.177L787.981 -90.8301M790.307 -107.177L792.798 -124.682M790.307 -107.177L720 -107.177M991.925 -90.8301L983.219 -75.5311M917.414 -75.5311L851.609 -75.5311M917.414 -75.5311H983.219M917.414 -75.5311L911.289 -61.1801M851.609 -75.5311L847.526 -61.1801M851.609 -75.5311H785.805M787.981 -90.8301L785.805 -75.5311M787.981 -90.8301H720M905.532 -47.6931L843.689 -47.6931M905.532 -47.6931L900.113 -34.994M905.532 -47.6931H967.377M905.532 -47.6931L911.289 -61.1801M843.689 -47.6931L840.075 -34.994M843.689 -47.6931L847.526 -61.1801M843.689 -47.6931H781.844M900.113 -34.994L840.075 -34.994M900.113 -34.994H960.15M900.113 -34.994L895 -23.0161M967.377 -47.6931L960.15 -34.994M967.377 -47.6931L975.052 -61.1801M911.289 -61.1801L847.526 -61.1801M911.289 -61.1801H975.052M840.075 -34.994L836.667 -23.0161M840.075 -34.994H780.037M847.526 -61.1801H783.763M781.844 -47.6931L780.037 -34.994M781.844 -47.6931L783.763 -61.1801M781.844 -47.6931H720M960.15 -34.994L953.334 -23.0161M895 -23.0161L836.667 -23.0161M895 -23.0161H953.334M895 -23.0161L890.17 -11.7001M836.667 -23.0161L833.446 -11.7001M836.667 -23.0161H778.333M780.037 -34.994L778.333 -23.0161M780.037 -34.994H720M885.6 -0.990051L830.399 -0.990051M885.6 -0.990051L881.268 9.15794M885.6 -0.990051H940.799M885.6 -0.990051L890.17 -11.7001M830.399 -0.990051L827.512 9.15794M830.399 -0.990051L833.446 -11.7001M830.399 -0.990051H775.2M881.268 9.15794L827.512 9.15794M881.268 9.15794H935.023M881.268 9.15794L877.157 18.7899M940.799 -0.990051L935.023 9.15794M940.799 -0.990051L946.894 -11.7001M890.17 -11.7001L833.446 -11.7001M890.17 -11.7001H946.894M827.512 9.15794L824.771 18.7899M827.512 9.15794H773.756M833.446 -11.7001H776.724M775.2 -0.990051L773.756 9.15794M775.2 -0.990051L776.724 -11.7001M775.2 -0.990051H720M935.023 9.15794L929.543 18.7899M877.157 18.7899L824.771 18.7899M877.157 18.7899H929.543M877.157 18.7899L873.25 27.942M824.771 18.7899L822.167 27.942M824.771 18.7899H772.385M773.756 9.15794L772.385 18.7899M773.756 9.15794H720M869.534 36.651H819.689M869.534 36.651L865.993 44.946M869.534 36.651H919.378M869.534 36.651L873.25 27.942M819.689 36.651L817.328 44.946M819.689 36.651L822.167 27.942M819.689 36.651L769.844 36.651M865.993 44.946H817.328M865.993 44.946H914.657M865.993 44.946L864.708 47.957L862.616 52.8589M919.378 36.651L914.657 44.946M919.378 36.651L924.334 27.942M873.25 27.942H822.167M873.25 27.942H924.334M817.328 44.946L815.077 52.8589M817.328 44.946L768.664 44.946M822.167 27.942L771.084 27.942M769.844 36.651L768.664 44.946M769.844 36.651L771.084 27.942M769.844 36.651H720M914.657 44.946L910.154 52.8589M862.616 52.8589H815.077M862.616 52.8589H910.154M862.616 52.8589L859.392 60.4129M815.077 52.8589L812.928 60.4129M815.077 52.8589L767.539 52.8589M768.664 44.946L767.539 52.8589M768.664 44.946H720M856.31 67.634H810.873M856.31 67.634L853.361 74.5419M856.31 67.634H901.747M856.31 67.634L858.608 62.248L859.392 60.4129M810.873 67.634L810.126 70.2599L808.908 74.5419M810.873 67.634L812.928 60.4129M810.873 67.634L765.436 67.634M853.361 74.5419L853.002 75.384L850.538 81.157M853.361 74.5419L808.908 74.5419M853.361 74.5419H897.815M901.747 67.634L897.815 74.5419M901.747 67.634L902.25 66.7489L903.778 64.0639L905.856 60.4129M859.392 60.4129H812.928M859.392 60.4129H905.856M808.908 74.5419L808.192 77.056L807.957 77.8849L807.721 78.709L807.025 81.157M808.908 74.5419H764.453M812.928 60.4129L766.464 60.4129M765.436 67.634L764.453 74.5419M765.436 67.634L766.464 60.4129M765.436 67.634H720M850.538 81.157L807.025 81.157M850.538 81.157H894.05M850.538 81.157L847.831 87.498M897.815 74.5419L894.05 81.157M807.025 81.157L806.339 83.5659L806.114 84.3609L805.22 87.498M807.025 81.157H763.512M764.453 74.5419L764.334 75.384L763.512 81.157M764.453 74.5419H720M845.235 93.582L803.49 93.582M845.235 93.582L843.976 96.532L843.664 97.26L843.356 97.985L843.047 98.705L842.742 99.423M845.235 93.582H886.979M845.235 93.582L847.831 87.498M803.49 93.582L802.237 97.985L802.031 98.705L801.828 99.423M803.49 93.582L805.22 87.498M803.49 93.582H761.745M842.742 99.423L801.828 99.423M842.742 99.423H883.655M842.742 99.423L841.233 102.958L840.936 103.654L840.345 105.037M886.979 93.582L884.474 97.985L883.655 99.423M886.979 93.582L888.261 91.33L889.563 89.043L890.442 87.498M847.831 87.498L805.22 87.498M847.831 87.498H890.442M801.828 99.423L800.822 102.958L800.623 103.654L800.427 104.347L800.23 105.037M801.828 99.423H760.914M805.22 87.498H762.611M761.745 93.582L760.914 99.423M761.745 93.582L762.065 91.33L762.391 89.043L762.611 87.498M761.745 93.582H720M883.655 99.423L880.461 105.037M840.345 105.037L800.23 105.037M840.345 105.037H880.461M840.345 105.037L838.041 110.436M800.23 105.037L798.694 110.436M800.23 105.037H760.115M760.914 99.423L760.115 105.037M760.914 99.423H720M835.824 115.631H797.216M835.824 115.631L833.688 120.634M835.824 115.631L874.432 115.631M835.824 115.631L836.371 114.351L837.2 112.406L838.041 110.436M797.216 115.631L797.398 114.992L798.507 111.096L798.694 110.436M797.216 115.631L795.792 120.634M797.216 115.631H758.608M833.688 120.634H795.792M833.688 120.634L871.584 120.634M833.688 120.634L831.629 125.457M874.432 115.631L871.934 120.02L871.584 120.634M874.432 115.631L874.795 114.992L875.161 114.351L875.527 113.705L877.388 110.436M838.041 110.436H798.694M838.041 110.436L877.388 110.436M798.694 110.436L759.347 110.435M795.792 120.634L795.271 122.464L795.1 123.068L794.928 123.67L794.42 125.457M795.792 120.634H757.896M758.608 115.631L758.071 119.401L757.984 120.02L757.896 120.634M758.608 115.631L759.347 110.435M758.608 115.631H720M871.584 120.634L868.839 125.457M831.629 125.457L794.42 125.457M831.629 125.457H868.839M831.629 125.457L831.127 126.637L830.877 127.221L830.628 127.804L830.38 128.384L830.134 128.962L829.888 129.536L829.645 130.109M794.42 125.457L794.252 126.048L794.084 126.636L793.752 127.804L793.587 128.384L793.422 128.962L793.259 129.536L793.096 130.109M794.42 125.457H757.21M757.896 120.634L757.21 125.457M757.896 120.634H720M791.819 134.597H827.728L826.335 137.862L825.879 138.932M825.879 138.932H790.586M825.879 138.932L824.312 142.604L824.091 143.12M825.879 138.932H861.172M863.638 134.598L827.728 134.598L828.44 132.933L828.678 132.373L828.918 131.811L829.645 130.109M863.638 134.598L861.172 138.932M863.638 134.598L866.193 130.109M829.645 130.109H793.096M829.645 130.109L866.193 130.109M791.819 134.598L791.662 135.148L791.352 136.241L791.043 137.324L790.586 138.932M791.819 134.598L792.452 132.373L792.612 131.811L792.934 130.679L793.096 130.109M791.819 134.598H755.91M790.586 138.932L790.434 139.463L790.284 139.993L790.134 140.519L789.985 141.044L789.541 142.604L789.394 143.12M790.586 138.932H755.293M793.096 130.109L756.548 130.108M755.91 134.598L755.293 138.932M755.91 134.598L756.548 130.108M755.91 134.598H720M824.091 143.12H789.394M824.091 143.12H858.788M861.172 138.932L859.969 141.044L859.081 142.604L858.788 143.12M789.394 143.12H754.697M755.293 138.932L755.218 139.463L755.142 139.993L755.067 140.519L754.697 143.12M755.293 138.932H720M623.201 -293.388H526.401M623.201 -293.388L627.555 -262.783M623.201 -293.388H720M623.201 -293.388L618.415 -327.02M526.401 -293.388L535.109 -262.783M526.401 -293.388L516.832 -327.02M526.401 -293.388H429.6M627.555 -262.783H535.109M627.555 -262.783H720M627.555 -262.783L631.534 -234.812M720 -293.388V-262.783M720 -293.388L720 -327.02M618.415 -327.02H516.832M618.415 -327.02L613.133 -364.149M618.415 -327.02H720M535.109 -262.783L543.068 -234.812M535.109 -262.783H442.664M516.832 -327.02L506.267 -364.149M516.832 -327.02H415.25M429.6 -293.388L442.664 -262.783M429.6 -293.388L415.25 -327.02M429.6 -293.388H332.8M720 -262.783V-234.812M631.534 -234.812H543.068M631.534 -234.812H720M631.534 -234.812L635.185 -209.15M543.068 -234.812L550.37 -209.15M543.068 -234.812H454.602M442.664 -262.783L454.602 -234.812M442.664 -262.783H350.22M638.547 -185.522H557.093M638.547 -185.522L641.652 -163.696M638.547 -185.522H720M638.547 -185.522L635.185 -209.15M557.093 -185.522L563.304 -163.696M557.093 -185.522L550.37 -209.15M557.093 -185.522H475.64M641.652 -163.696H563.304M641.652 -163.696H720M641.652 -163.696L644.529 -143.473M720 -185.522V-163.696M720 -185.522V-209.15M635.185 -209.15H550.37M635.185 -209.15H720M563.304 -163.696L569.058 -143.473M563.304 -163.696H484.956M550.37 -209.15H465.555M475.64 -185.522L484.956 -163.696M475.64 -185.522L465.555 -209.15M475.64 -185.522H394.19M720 -163.696V-143.473M644.529 -143.473H569.058M644.529 -143.473H720M644.529 -143.473L647.202 -124.682M569.058 -143.473L574.405 -124.682M569.058 -143.473H493.587M484.956 -163.696L493.587 -143.473M484.956 -163.696H406.61M649.693 -107.177H579.386M649.693 -107.177L652.019 -90.8301M649.693 -107.177H720M649.693 -107.177L647.202 -124.682M579.386 -107.177L584.037 -90.8301M579.386 -107.177L574.405 -124.682M579.386 -107.177H509.079M652.019 -90.8301L584.037 -90.8301M652.019 -90.8301H720M652.019 -90.8301L654.195 -75.5311M720 -107.177V-90.8301M720 -107.177V-124.682M647.202 -124.682H574.405M647.202 -124.682H720M584.037 -90.8301L588.391 -75.5311M584.037 -90.8301H516.056M574.405 -124.682H501.607M509.079 -107.177L516.056 -90.8301M509.079 -107.177L501.607 -124.682M509.079 -107.177H438.77M720 -90.8301V-75.5311M654.195 -75.5311L588.391 -75.5311M654.195 -75.5311H720M654.195 -75.5311L656.237 -61.1801M588.391 -75.5311L592.474 -61.1801M588.391 -75.5311H522.586M516.056 -90.8301L522.586 -75.5311M516.056 -90.8301H448.075M658.156 -47.6931L596.311 -47.6931M658.156 -47.6931L659.963 -34.994M658.156 -47.6931H720M658.156 -47.6931L656.237 -61.1801M596.311 -47.6931L599.925 -34.994M596.311 -47.6931L592.474 -61.1801M596.311 -47.6931H534.468M659.963 -34.994L599.925 -34.994M659.963 -34.994H720M659.963 -34.994L661.667 -23.0161M720 -47.6931V-34.994M720 -47.6931V-61.1801M656.237 -61.1801L592.474 -61.1801M656.237 -61.1801H720M599.925 -34.994L603.333 -23.0161M599.925 -34.994H539.887M592.474 -61.1801H528.711M534.468 -47.6931L539.887 -34.994M534.468 -47.6931L528.711 -61.1801M534.468 -47.6931H472.623M720 -34.994V-23.0161M661.667 -23.0161L603.333 -23.0161M661.667 -23.0161H720M661.667 -23.0161L663.276 -11.7001M603.333 -23.0161L606.554 -11.7001M603.333 -23.0161H545M539.887 -34.994L545 -23.0161M539.887 -34.994H479.85M664.8 -0.990051L609.601 -0.990051M664.8 -0.990051L666.244 9.15794M664.8 -0.990051H720M664.8 -0.990051L663.276 -11.7001M609.601 -0.990051L612.488 9.15794M609.601 -0.990051L606.554 -11.7001M609.601 -0.990051H554.4M666.244 9.15794L612.488 9.15794M666.244 9.15794H720M666.244 9.15794L667.615 18.7899M720 -0.990051V9.15794M720 -0.990051V-11.7001M663.276 -11.7001L606.554 -11.7001M663.276 -11.7001H720M612.488 9.15794L615.228 18.7899M612.488 9.15794H558.732M606.554 -11.7001H549.83M554.4 -0.990051L558.732 9.15794M554.4 -0.990051L549.83 -11.7001M554.4 -0.990051H499.201M720 9.15794V18.7899M667.615 18.7899L615.228 18.7899M667.615 18.7899H720M667.615 18.7899L668.758 26.823L668.916 27.942M615.228 18.7899L617.833 27.942M615.228 18.7899H562.843M558.732 9.15794L562.843 18.7899M558.732 9.15794H504.977M670.156 36.651H620.311M670.156 36.651L671.336 44.946M670.156 36.651L720 36.651M670.156 36.651L668.916 27.942M620.311 36.651L622.672 44.946M620.311 36.651L617.833 27.942M620.311 36.651L570.466 36.651M671.336 44.946H622.672M671.336 44.946L720 44.946M671.336 44.946L672.461 52.8589M720 36.651V44.946M720 36.651V27.942M668.916 27.942H617.833M668.916 27.942L720 27.942M622.672 44.946L624.923 52.8589M622.672 44.946L574.007 44.946M617.833 27.942L566.75 27.942M570.466 36.651L574.007 44.946M570.466 36.651L566.75 27.942M570.466 36.651H520.622M720 44.946V52.8589M672.461 52.8589H624.923M672.461 52.8589L720 52.8589M672.461 52.8589L673.536 60.4129M624.923 52.8589L627.072 60.4129M624.923 52.8589L577.384 52.8589M574.007 44.946L574.867 46.959L577.384 52.8589M574.007 44.946H525.343M674.564 67.634H629.127M674.564 67.634L675.547 74.5419M674.564 67.634L720 67.634M674.564 67.634L673.536 60.4129M629.127 67.634L630.852 73.694L631.092 74.5419M629.127 67.634L627.072 60.4129M629.127 67.634H583.69M675.547 74.5419L675.666 75.384L676.488 81.157M675.547 74.5419H631.092M675.547 74.5419L720 74.5419M720 67.634V74.5419M720 67.634V60.4129M673.536 60.4129H627.072M673.536 60.4129L720 60.4129M631.092 74.5419L631.808 77.056L632.043 77.8849L632.279 78.709L632.975 81.157M631.092 74.5419H586.639M627.072 60.4129H580.608M583.69 67.634L586.639 74.5419M583.69 67.634L581.392 62.248L580.608 60.4129M583.69 67.634L538.253 67.634M676.488 81.157H632.975M676.488 81.157L720 81.157M676.488 81.157L676.717 82.767L677.168 85.938L677.389 87.498M720 74.5419V81.157M632.975 81.157L633.661 83.5659L633.886 84.3609L634.779 87.498M632.975 81.157H589.462M586.639 74.5419L589.462 81.157M586.639 74.5419L542.185 74.5419M678.255 93.582L636.51 93.582M678.255 93.582L679.086 99.423M678.255 93.582H720M678.255 93.582L677.935 91.33L677.826 90.5719L677.719 89.8089L677.5 88.2729L677.389 87.498M636.51 93.582L637.763 97.985L638.173 99.423M636.51 93.582L634.779 87.498M636.51 93.582L594.765 93.582M679.086 99.423L638.173 99.423M679.086 99.423H720M679.086 99.423L679.885 105.037M720 93.582V99.423M720 93.582V87.498M677.389 87.498H634.779M677.389 87.498L720 87.498M638.173 99.423L639.178 102.958L639.377 103.654L639.573 104.347L639.77 105.037M638.173 99.423L597.258 99.423M634.779 87.498H592.169M594.765 93.582L596.336 97.26L596.644 97.986L596.953 98.706L597.258 99.423M594.765 93.582L592.499 88.2729L592.169 87.498M594.765 93.582H553.021M720 99.423V105.037M679.885 105.037L639.77 105.037M679.885 105.037H720M679.885 105.037L680.653 110.435M639.77 105.037L641.306 110.436M639.77 105.037L599.655 105.037M597.258 99.423L598.468 102.258L598.767 102.958L599.064 103.654L599.655 105.037M597.258 99.423H556.345M681.392 115.631L642.784 115.631M681.392 115.631L682.104 120.634M681.392 115.631H720M681.392 115.631L680.653 110.435M642.784 115.631L642.602 114.992L641.493 111.096L641.306 110.436M642.784 115.631L644.208 120.634M642.784 115.631L604.176 115.631M682.104 120.634L644.208 120.634M682.104 120.634H720M682.104 120.634L682.79 125.457M720 115.631V120.634M720 115.631V110.436M680.653 110.435L641.306 110.436M680.653 110.435L720 110.436M641.306 110.436L601.959 110.436M644.208 120.634L644.729 122.464L644.9 123.068L645.072 123.67L645.58 125.457M644.208 120.634L606.312 120.634M604.176 115.631L606.312 120.634M604.176 115.631L603.629 114.351L602.8 112.406L601.959 110.436M604.176 115.631H565.568M720 120.634V125.456M682.79 125.457L645.58 125.457M682.79 125.457L720 125.456M682.79 125.457L683.452 130.108M645.58 125.457L645.748 126.048L646.248 127.804L646.413 128.384L646.578 128.962L646.741 129.536L646.904 130.109M645.58 125.457H608.37M606.312 120.634L608.37 125.457M606.312 120.634H568.416M648.181 134.597L684.09 134.597L684.707 138.932M684.707 138.932L684.782 139.463L684.858 139.993L684.933 140.519L685.303 143.12M684.707 138.932H649.415M684.707 138.932H720M720 134.598H684.09L683.452 130.108M720 134.598V138.932M720 134.598V130.109M683.452 130.108L646.904 130.109M683.452 130.108L720 130.109M648.181 134.598L648.338 135.148L648.649 136.241L648.803 136.784L649.11 137.862L649.262 138.399L649.415 138.932M648.181 134.598L647.548 132.373L647.388 131.811L647.066 130.679L646.904 130.109M648.181 134.598H612.272M649.415 138.932L614.121 138.932M649.415 138.932L649.716 139.992L649.866 140.519L650.015 141.044L650.459 142.604L650.606 143.12M646.904 130.109L610.355 130.108M612.272 134.598L613.665 137.862L614.121 138.932M612.272 134.598L611.082 131.811L610.355 130.108M612.272 134.598H576.362M685.303 143.12H650.606M685.303 143.12H720M720 138.932V143.12M614.121 138.932H578.828M614.121 138.932L615.468 142.086L615.909 143.12M650.606 143.12L615.909 143.12M236 -293.388H139.2M236 -293.388L257.77 -262.783M236 -293.388L332.8 -293.388M236 -293.388L212.08 -327.02M139.2 -293.388L165.33 -262.783M139.2 -293.388L110.49 -327.02M139.2 -293.388H42.4M257.77 -262.783H165.33M257.77 -262.783L350.22 -262.783M257.77 -262.783L277.67 -234.812M332.8 -293.388L350.22 -262.783M332.8 -293.388L313.66 -327.02M212.08 -327.02H110.49M212.08 -327.02L185.67 -364.149M212.08 -327.02L313.66 -327.02M165.33 -262.783L189.2 -234.812M165.33 -262.783H72.88M110.49 -327.02L78.8 -364.149M110.49 -327.02H8.91003M42.4 -293.388L72.88 -262.783M42.4 -293.388L8.91003 -327.02M42.4 -293.388H-8.60999M350.22 -262.783L366.14 -234.812M277.67 -234.812H189.2M277.67 -234.812L366.14 -234.812M277.67 -234.812L295.93 -209.15M189.2 -234.812L211.11 -209.15M189.2 -234.812H100.74M72.88 -262.783L100.74 -234.812M72.88 -262.783H-8.60999M312.73 -185.522L231.28 -185.522M312.73 -185.522L328.26 -163.696M312.73 -185.522H394.19M312.73 -185.522L295.93 -209.15M231.28 -185.522L249.91 -163.696M231.28 -185.522L211.11 -209.15M231.28 -185.522H149.83M328.26 -163.696L249.91 -163.696M328.26 -163.696H406.61M328.26 -163.696L342.65 -143.473M394.19 -185.522L406.61 -163.696M394.19 -185.522L380.74 -209.15M295.93 -209.15L211.11 -209.15M295.93 -209.15H380.74M249.91 -163.696L267.17 -143.473M249.91 -163.696H171.56M211.11 -209.15H126.3M149.83 -185.522L171.56 -163.696M149.83 -185.522L126.3 -209.15M149.83 -185.522H68.37M406.61 -163.696L418.12 -143.473M342.65 -143.473L267.17 -143.473M342.65 -143.473H418.12M342.65 -143.473L356.01 -124.682M267.17 -143.473L283.21 -124.682M267.17 -143.473H191.7M171.56 -163.696L191.7 -143.473M171.56 -163.696H93.22M368.46 -107.177H298.16M368.46 -107.177L380.09 -90.8301M368.46 -107.177H438.77M368.46 -107.177L356.01 -124.682M298.16 -107.177L312.11 -90.8301M298.16 -107.177L283.21 -124.682M298.16 -107.177L227.85 -107.177M380.09 -90.8301H312.11M380.09 -90.8301L448.075 -90.8301M380.09 -90.8301L390.98 -75.5311M438.77 -107.177L448.075 -90.8301M438.77 -107.177L428.81 -124.682M356.01 -124.682L283.21 -124.682M356.01 -124.682H428.81M312.11 -90.8301L325.17 -75.5311M312.11 -90.8301H244.13M283.21 -124.682H210.42M227.85 -107.177L244.13 -90.8301M227.85 -107.177L210.42 -124.682M227.85 -107.177H157.54M448.075 -90.8301L456.781 -75.5311M390.98 -75.5311H325.17M390.98 -75.5311L456.781 -75.5311M390.98 -75.5311L401.18 -61.1801M325.17 -75.5311L337.42 -61.1801M325.17 -75.5311H259.37M244.13 -90.8301L259.37 -75.5311M244.13 -90.8301H176.15M410.78 -47.6931L348.93 -47.6931M410.78 -47.6931L419.81 -34.994M410.78 -47.6931H472.623M410.78 -47.6931L401.18 -61.1801M348.93 -47.6931L359.77 -34.994M348.93 -47.6931L337.42 -61.1801M348.93 -47.6931H287.09M419.81 -34.994L359.77 -34.994M419.81 -34.994H479.85M419.81 -34.994L428.33 -23.0161M472.623 -47.6931L479.85 -34.994M472.623 -47.6931L464.948 -61.1801M401.18 -61.1801H337.42M401.18 -61.1801L464.948 -61.1801M359.77 -34.994L370 -23.0161M359.77 -34.994H299.74M337.42 -61.1801H273.66M287.09 -47.6931L299.74 -34.994M287.09 -47.6931L273.66 -61.1801M287.09 -47.6931H225.25M479.85 -34.994L486.666 -23.0161M428.33 -23.0161L370 -23.0161M428.33 -23.0161H486.666M428.33 -23.0161L436.38 -11.7001M370 -23.0161L379.66 -11.7001M370 -23.0161H311.67M299.74 -34.994L311.67 -23.0161M299.74 -34.994H239.7M444.001 -0.990051L388.8 -0.990051M444.001 -0.990051L451.22 9.15794M444.001 -0.990051H499.201M444.001 -0.990051L436.38 -11.7001M388.8 -0.990051L397.46 9.15794M388.8 -0.990051L379.66 -11.7001M388.8 -0.990051H333.6M451.22 9.15794L397.46 9.15794M451.22 9.15794H504.977M451.22 9.15794L458.072 18.7899M499.201 -0.990051L500.674 1.59695L504.977 9.15794M499.201 -0.990051L493.106 -11.7001M436.38 -11.7001L379.66 -11.7001M436.38 -11.7001H493.106M397.46 9.15794L405.69 18.7899M397.46 9.15794H343.71M379.66 -11.7001H322.94M333.6 -0.990051L343.71 9.15794M333.6 -0.990051L322.94 -11.7001M333.6 -0.990051H278.4M504.977 9.15794L510.457 18.7899M458.072 18.7899H405.69M458.072 18.7899H510.457M458.072 18.7899L464.582 27.942M405.69 18.7899L413.5 27.942M405.69 18.7899L353.3 18.7899M343.71 9.15794L353.3 18.7899M343.71 9.15794H289.95M470.777 36.651L420.93 36.651M470.777 36.651L476.679 44.946M470.777 36.651H520.622M470.777 36.651L464.582 27.942M420.93 36.651L428.01 44.946M420.93 36.651L413.5 27.942M420.93 36.651H371.09M476.679 44.946L428.01 44.946M476.679 44.946H525.343M476.679 44.946L482.307 52.8589M520.622 36.651L525.343 44.946M520.622 36.651L515.666 27.942M464.582 27.942L413.5 27.942M464.582 27.942H515.666M428.01 44.946L434.77 52.8589M428.01 44.946H379.35M413.5 27.942H362.42M371.09 36.651L379.35 44.946M371.09 36.651L362.42 27.942M371.09 36.651L321.24 36.651M525.343 44.946L529.846 52.8589M482.307 52.8589L434.77 52.8589M482.307 52.8589H529.846M482.307 52.8589L487.681 60.4129M434.77 52.8589L441.217 60.4129M434.77 52.8589H387.23M379.35 44.946L387.23 52.8589M379.35 44.946L330.69 44.946M492.817 67.634L492.188 66.7489L491.554 65.8589L487.681 60.4129M492.817 67.634L447.381 67.634M492.817 67.634L497.731 74.5419M492.817 67.634H538.253M487.681 60.4129L441.217 60.4129M487.681 60.4129H534.144M447.381 67.634L453.277 74.5419M447.381 67.634L441.217 60.4129M447.381 67.634H401.94M497.731 74.5419L453.277 74.5419M497.731 74.5419H542.185M497.731 74.5419L502.437 81.157M538.253 67.634L542.185 74.5419M538.253 67.634L536.222 64.0639L534.144 60.4129M453.277 74.5419L458.925 81.157M453.277 74.5419H408.82M441.217 60.4129H394.75M401.94 67.634L408.82 74.5419M401.94 67.634L394.75 60.4129M401.94 67.634H356.51M542.185 74.5419L545.95 81.157M502.437 81.157L458.925 81.157M502.437 81.157H545.95M502.437 81.157L503.583 82.767L506.948 87.498M458.925 81.157L460.982 83.5659L461.659 84.3609L464.338 87.498M458.925 81.157H415.41M408.82 74.5419L415.41 81.157M408.82 74.5419H364.37M511.276 93.582H469.53M511.276 93.582L515.431 99.423M511.276 93.582H553.021M511.276 93.582L506.948 87.498M469.53 93.582L472.671 97.26L474.517 99.423M469.53 93.582L464.338 87.498M469.53 93.582L427.79 93.582M515.431 99.423H474.517M515.431 99.423H556.345M515.431 99.423L518.933 104.347L519.424 105.037M553.021 93.582L555.526 97.985L556.345 99.423M553.021 93.582L551.739 91.33L549.558 87.498M506.948 87.498H464.338M506.948 87.498H549.558M474.517 99.423L479.309 105.037M474.517 99.423L433.6 99.423M464.338 87.498L421.73 87.498M427.79 93.582L433.6 99.423M427.79 93.582L421.73 87.498M427.79 93.582H386.04M556.345 99.423L559.539 105.037M519.424 105.037H479.309M519.424 105.037H559.539M519.424 105.037L523.265 110.435M479.309 105.037L483.918 110.436M479.309 105.037H439.19M433.6 99.423L437.12 102.958L437.82 103.654L439.19 105.037M433.6 99.423H392.69M526.96 115.631H488.352M526.96 115.631L527.862 116.9L530.52 120.634M526.96 115.631H565.568M526.96 115.631L526.049 114.351L524.201 111.753L523.265 110.435M488.352 115.631L492.624 120.634M488.352 115.631L486.709 113.705L485.6 112.406L483.918 110.436M488.352 115.631H449.744M530.52 120.634H492.624M530.52 120.634H568.416M530.52 120.634L533.105 124.269L533.951 125.457M565.568 115.631L568.066 120.02L568.416 120.634M565.568 115.631L565.205 114.992L564.839 114.351L564.473 113.705L562.612 110.436M523.265 110.435L483.918 110.436M523.265 110.435L562.612 110.436M492.624 120.634L494.186 122.464L495.215 123.67L496.741 125.457M492.624 120.634H454.728M483.918 110.436L444.57 110.435M449.744 115.631L454.728 120.634M449.744 115.631L446.534 112.406L445.882 111.753L444.57 110.435M449.744 115.631L411.14 115.631M568.416 120.634L571.161 125.457M533.951 125.457H496.741M533.951 125.457H571.161M533.951 125.457L537.259 130.108M496.741 125.457L498.744 127.804L499.239 128.384L500.711 130.109M496.741 125.457H459.53M454.728 120.634L459.53 125.457M454.728 120.634L416.83 120.634M504.542 134.597H540.452L542.392 137.324L543.536 138.932M543.536 138.932H508.243M543.536 138.932L545.038 141.044L545.779 142.086L546.148 142.604L546.515 143.12M543.536 138.932H578.828M576.362 134.598H540.452L537.259 130.108M576.362 134.598L578.22 137.862L578.828 138.932M576.362 134.598L573.807 130.109M537.259 130.108L500.711 130.109M537.259 130.108L573.807 130.109M504.542 134.598L507.33 137.862L507.787 138.399L508.243 138.932M504.542 134.598L502.643 132.373L500.711 130.109M504.542 134.598H468.633M508.243 138.932H472.95M508.243 138.932L511.818 143.12M500.711 130.109H464.163M468.633 134.598L471.885 137.862L472.95 138.932M468.633 134.598L464.73 130.678L464.163 130.109M468.633 134.598H432.72M546.515 143.12H511.818M546.515 143.12H581.212M578.828 138.932L580.031 141.044L580.919 142.604L581.212 143.12M472.95 138.932H437.66M472.95 138.932L477.121 143.12M511.818 143.12H477.121M14.87 -163.696H93.22M14.87 -163.696L40.76 -143.473M14.87 -163.696H-8.60999M14.87 -163.696L-8.60999 -182.029M93.22 -163.696L116.23 -143.473M93.22 -163.696L68.37 -185.522M40.76 -143.473L64.8199 -124.682M40.76 -143.473H116.23M40.76 -143.473H-8.60999M-8.60999 -163.696V-143.473M-8.60999 -163.696V-182.029M-8.60999 -182.029V-185.522M87.24 -107.177H16.9301M87.24 -107.177L108.17 -90.8301M87.24 -107.177H157.54M87.24 -107.177L64.8199 -124.682M16.9301 -107.177L40.1899 -90.8301M16.9301 -107.177L-7.97998 -124.682M16.9301 -107.177H-8.60999M108.17 -90.8301H40.1899M108.17 -90.8301L176.15 -90.8301M108.17 -90.8301L127.76 -75.5311M157.54 -107.177L176.15 -90.8301M157.54 -107.177L137.62 -124.682M64.8199 -124.682H-7.97998M64.8199 -124.682H137.62M40.1899 -90.8301L61.95 -75.5311M40.1899 -90.8301H-8.60999M-7.97998 -124.682H-8.60999M-7.97998 -124.682L-8.60999 -125.126M-8.60999 -107.177V-90.8301M-8.60999 -107.177V-124.682M176.15 -90.8301L193.56 -75.5311M127.76 -75.5311H61.95M127.76 -75.5311L193.56 -75.5311M127.76 -75.5311L146.13 -61.1801M61.95 -75.5311L82.37 -61.1801M61.95 -75.5311H-3.84998M-8.60999 -90.8301V-78.5701M163.4 -47.6931H101.56M163.4 -47.6931L179.66 -34.994M163.4 -47.6931L225.25 -47.6931M163.4 -47.6931L146.13 -61.1801M101.56 -47.6931L119.62 -34.994M101.56 -47.6931L82.37 -61.1801M101.56 -47.6931H39.71M179.66 -34.994L119.62 -34.994M179.66 -34.994H239.7M179.66 -34.994L195 -23.0161M225.25 -47.6931L239.7 -34.994M225.25 -47.6931L209.9 -61.1801M146.13 -61.1801H82.37M146.13 -61.1801L209.9 -61.1801M119.62 -34.994L136.67 -23.0161M119.62 -34.994H59.59M82.37 -61.1801H18.61M39.71 -47.6931L59.59 -34.994M39.71 -47.6931L18.61 -61.1801M39.71 -47.6931H-8.60999M239.7 -34.994L253.33 -23.0161M195 -23.0161L136.67 -23.0161M195 -23.0161H253.33M195 -23.0161L209.49 -11.7001M136.67 -23.0161L152.77 -11.7001M136.67 -23.0161H78.33M59.59 -34.994L78.33 -23.0161M59.59 -34.994H-0.449951M223.2 -0.990051L168 -0.990051M223.2 -0.990051L236.2 9.15794M223.2 -0.990051H278.4M223.2 -0.990051L209.49 -11.7001M168 -0.990051L182.44 9.15794M168 -0.990051L152.77 -11.7001M168 -0.990051H112.8M236.2 9.15794H182.44M236.2 9.15794H289.95M236.2 9.15794L248.53 18.7899M278.4 -0.990051L289.95 9.15794M278.4 -0.990051L266.21 -11.7001M209.49 -11.7001L152.77 -11.7001M209.49 -11.7001H266.21M182.44 9.15794L196.14 18.7899M182.44 9.15794L128.68 9.15794M152.77 -11.7001H96.04M112.8 -0.990051L128.68 9.15794M112.8 -0.990051L96.04 -11.7001M112.8 -0.990051H57.6M289.95 9.15794L300.91 18.7899M248.53 18.7899H196.14M248.53 18.7899H300.91M248.53 18.7899L260.25 27.942M196.14 18.7899L209.16 27.942M196.14 18.7899L143.76 18.7899M128.68 9.15794L143.76 18.7899M128.68 9.15794H74.9301M271.4 36.651L221.55 36.651M271.4 36.651L282.02 44.946M271.4 36.651H321.24M271.4 36.651L260.25 27.942M221.55 36.651L233.36 44.946M221.55 36.651L209.16 27.942M221.55 36.651H171.71M282.02 44.946H233.36M282.02 44.946H330.69M282.02 44.946L292.15 52.8589M321.24 36.651L330.69 44.946M321.24 36.651L311.33 27.942M260.25 27.942L209.16 27.942M260.25 27.942H311.33M233.36 44.946L244.61 52.8589M233.36 44.946L184.69 44.946M209.16 27.942H158.08M171.71 36.651L184.69 44.946M171.71 36.651L158.08 27.942M171.71 36.651H121.86M330.69 44.946L339.69 52.8589M292.15 52.8589H244.61M292.15 52.8589H339.69M292.15 52.8589L301.83 60.4129M244.61 52.8589L255.36 60.4129M244.61 52.8589L197.08 52.8589M184.69 44.946L197.08 52.8589M184.69 44.946H136.03M311.07 67.634H265.63M311.07 67.634L319.92 74.5419M311.07 67.634L356.51 67.634M311.07 67.634L301.83 60.4129M265.63 67.634L275.46 74.5419M265.63 67.634L255.36 60.4129M265.63 67.634L220.2 67.634M319.92 74.5419H275.46M319.92 74.5419L364.37 74.5419M319.92 74.5419L328.39 81.157M356.51 67.634L364.37 74.5419M356.51 67.634L348.29 60.4129M301.83 60.4129H255.36M301.83 60.4129L348.29 60.4129M275.46 74.5419L284.87 81.157M275.46 74.5419H231.01M255.36 60.4129L208.9 60.4129M220.2 67.634L231.01 74.5419M220.2 67.634L208.9 60.4129M220.2 67.634H174.76M364.37 74.5419L371.9 81.157M328.39 81.157H284.87M328.39 81.157L371.9 81.157M328.39 81.157L336.51 87.498M284.87 81.157L293.9 87.498M284.87 81.157H241.36M231.01 74.5419L241.36 81.157M231.01 74.5419L186.56 74.5419M344.3 93.582H302.55M344.3 93.582L351.78 99.423M344.3 93.582L386.04 93.582M344.3 93.582L336.51 87.498M302.55 93.582L310.86 99.423M302.55 93.582L293.9 87.498M302.55 93.582H260.81M351.78 99.423H310.86M351.78 99.423L392.69 99.423M351.78 99.423L358.96 105.037M386.04 93.582L392.69 99.423M386.04 93.582L379.12 87.498M336.51 87.498H293.9M336.51 87.498L379.12 87.498M310.86 99.423L318.85 105.037M310.86 99.423H269.95M293.9 87.498H251.29M260.81 93.582L269.95 99.423M260.81 93.582L251.29 87.498M260.81 93.582H219.06M392.69 99.423L399.08 105.037M358.96 105.037H318.85M358.96 105.037L399.08 105.037M358.96 105.037L365.88 110.435M318.85 105.037L325.59 109.772L326.53 110.435M318.85 105.037H278.73M269.95 99.423L278.73 105.037M269.95 99.423H229.03M372.53 115.631H333.92M372.53 115.631L378.94 120.634M372.53 115.631L411.14 115.631M372.53 115.631L370.89 114.351L370.06 113.705L365.88 110.435M333.92 115.631L341.04 120.634M333.92 115.631L326.53 110.435M333.92 115.631H295.31M378.94 120.634L341.04 120.634M378.94 120.634H416.83M378.94 120.634L385.11 125.457M411.14 115.631L416.83 120.634M411.14 115.631L405.22 110.436M365.88 110.435H326.53M365.88 110.435L405.22 110.436M341.04 120.634L347.9 125.457M341.04 120.634H303.14M326.53 110.435H287.18M295.31 115.631L303.14 120.634M295.31 115.631L287.18 110.435M295.31 115.631H256.7M416.83 120.634L422.32 125.457M385.11 125.457L347.9 125.457M385.11 125.457H422.32M385.11 125.457L391.07 130.108M347.9 125.457L354.52 130.108M347.9 125.457H310.69M303.14 120.634L310.69 125.457M303.14 120.634H265.25M360.9 134.597L396.81 134.597L402.36 138.932M402.36 138.932L367.07 138.932M402.36 138.932L407.07 142.604L407.73 143.12M402.36 138.932H437.66M432.72 134.598H396.81L391.07 130.108M432.72 134.598L437.66 138.932M432.72 134.598L427.62 130.109M391.07 130.108L354.52 130.108M391.07 130.108L427.62 130.109M360.9 134.598L365.55 137.862L366.31 138.399L367.07 138.932M360.9 134.598L354.52 130.108M360.9 134.598H325M367.07 138.932H331.78M367.07 138.932L373.03 143.12M354.52 130.108L317.97 130.109M325 134.598L331.78 138.932M325 134.598L317.97 130.109M325 134.598H289.09M407.73 143.12L373.03 143.12M407.73 143.12H442.424M437.66 138.932L441.248 142.086L442.424 143.12M331.78 138.932H296.49M331.78 138.932L338.33 143.12M373.03 143.12H338.33M2.40002 -0.990051L21.17 9.15794M2.40002 -0.990051H57.6M2.40002 -0.990051L-8.60999 -6.94305M2.40002 -0.990051H-8.60999M21.17 9.15794H74.9301M21.17 9.15794L38.99 18.7899M21.17 9.15794H-8.60999M57.6 -0.990051L74.9301 9.15794M57.6 -0.990051L39.3199 -11.7001M-8.60999 -6.94305V-0.990051M-8.60999 -6.94305V-11.7001M-8.60999 -0.990051V9.15794M74.9301 9.15794L91.37 18.7899M38.99 18.7899L55.91 27.942M38.99 18.7899H91.37M38.99 18.7899H-8.60999M-8.60999 9.15794V18.7899M72.02 36.651H22.1801M72.02 36.651L87.36 44.946M72.02 36.651L121.86 36.651M72.02 36.651L55.91 27.942M22.1801 36.651L38.7 44.946M22.1801 36.651L4.82996 27.942M22.1801 36.651L-8.60999 36.651M87.36 44.946H38.7M87.36 44.946L136.03 44.946M87.36 44.946L102 52.8589M121.86 36.651L136.03 44.946M121.86 36.651L107 27.942M55.91 27.942H4.82996M55.91 27.942H107M38.7 44.946L54.46 52.8589M38.7 44.946L-8.60999 44.946M4.82996 27.942L-8.60999 21.196M4.82996 27.942L-8.60999 27.942M-8.60999 36.651H-8.97998M-8.60999 36.651V44.946M-8.60999 36.651V27.942M136.03 44.946L149.54 52.8589M102 52.8589H54.46M102 52.8589L149.54 52.8589M102 52.8589L115.97 60.4129M54.46 52.8589L69.51 60.4129M54.46 52.8589H6.92004M-8.60999 44.946V45.582M129.32 67.634L83.89 67.634M129.32 67.634L142.1 74.5419M129.32 67.634H174.76M129.32 67.634L115.97 60.4129M83.89 67.634L97.65 74.5419M83.89 67.634L69.51 60.4129M83.89 67.634H38.45M142.1 74.5419L97.65 74.5419M142.1 74.5419H186.56M142.1 74.5419L154.34 81.157M174.76 67.634L186.56 74.5419M174.76 67.634L162.43 60.4129M115.97 60.4129L69.51 60.4129M115.97 60.4129H162.43M97.65 74.5419L110.82 81.157M97.65 74.5419H53.1899M69.51 60.4129H23.04M38.45 67.634L53.1899 74.5419M38.45 67.634L23.04 60.4129M38.45 67.634L-6.97998 67.634M186.56 74.5419L197.85 81.157M154.34 81.157L110.82 81.157M154.34 81.157H197.85M154.34 81.157L166.07 87.498M110.82 81.157L123.45 87.498M110.82 81.157H67.3101M53.1899 74.5419L67.3101 81.157M53.1899 74.5419H8.73999M177.32 93.582L135.57 93.582M177.32 93.582L188.12 99.423M177.32 93.582L219.06 93.582M177.32 93.582L166.07 87.498M135.57 93.582L147.21 99.423M135.57 93.582L123.45 87.498M135.57 93.582H93.83M188.12 99.423H147.21M188.12 99.423L229.03 99.423M188.12 99.423L198.5 105.037M219.06 93.582L229.03 99.423M219.06 93.582L208.68 87.498M166.07 87.498H123.45M166.07 87.498H208.68M147.21 99.423L158.39 105.037M147.21 99.423L106.29 99.423M123.45 87.498L80.84 87.498M93.83 93.582L106.29 99.423M93.83 93.582L80.84 87.498M93.83 93.582H52.08M229.03 99.423L238.62 105.037M198.5 105.037H158.39M198.5 105.037L238.62 105.037M198.5 105.037L208.49 110.435M158.39 105.037L169.14 110.435M158.39 105.037L118.27 105.037M106.29 99.423L118.27 105.037M106.29 99.423H65.38M218.1 115.631L179.49 115.631M218.1 115.631L227.35 120.634M218.1 115.631H256.7M218.1 115.631L208.49 110.435M179.49 115.631L189.46 120.634M179.49 115.631L169.14 110.435M179.49 115.631L140.88 115.631M227.35 120.634L189.46 120.634M227.35 120.634H265.25M227.35 120.634L236.27 125.457M256.7 115.631L264.2 120.02L265.25 120.634M256.7 115.631L247.83 110.436M208.49 110.435L169.14 110.435M208.49 110.435L247.83 110.436M189.46 120.634L199.06 125.457M189.46 120.634H151.56M169.14 110.435L129.79 110.435M140.88 115.631L151.56 120.634M140.88 115.631L129.79 110.435M140.88 115.631H102.27M265.25 120.634L273.48 125.457M236.27 125.457L199.06 125.457M236.27 125.457H273.48M236.27 125.457L244.87 130.108M199.06 125.457L208.33 130.108M199.06 125.457H161.85M151.56 120.634L161.85 125.457M151.56 120.634L113.66 120.634M217.27 134.597H253.18L261.19 138.932M261.19 138.932H225.9M261.19 138.932L268.94 143.12M261.19 138.932H296.49M289.09 134.598H253.18L244.87 130.108M289.09 134.598L296.49 138.932M289.09 134.598L281.42 130.109M244.87 130.108H208.33M244.87 130.108L281.42 130.109M217.27 134.598L225.9 138.932M217.27 134.598L208.33 130.108M217.27 134.598L181.36 134.598M225.9 138.932H190.61M225.9 138.932L234.24 143.12M208.33 130.108L171.78 130.109M181.36 134.598L190.61 138.932M181.36 134.598L171.78 130.109M181.36 134.598H145.45M268.94 143.12H234.24M268.94 143.12H303.64M296.49 138.932L303.64 143.12M190.61 138.932L155.31 138.932M190.61 138.932L199.55 143.12M234.24 143.12H199.55M10.34 93.582L24.47 99.423M10.34 93.582H52.08M10.34 93.582L-4.38 87.498M10.34 93.582H-8.60999M24.47 99.423H65.38M24.47 99.423L38.04 105.037M24.47 99.423H-8.60999M52.08 93.582L65.38 99.423M52.08 93.582L38.23 87.498M-4.38 87.498L38.23 87.498M-4.38 87.498H-8.60999M-4.38 87.498L-8.60999 85.7489M-8.60999 93.582V99.423M-8.60999 93.582V87.498M65.38 99.423L78.16 105.037M38.04 105.037H-2.06995M38.04 105.037H78.16M38.04 105.037L51.1 110.435M-8.60999 99.423V102.485M63.66 115.631H25.0601M63.66 115.631L75.77 120.634M63.66 115.631H102.27M63.66 115.631L51.1 110.435M25.0601 115.631L37.87 120.634M25.0601 115.631L11.75 110.435M25.0601 115.631H-8.60999M75.77 120.634H37.87M75.77 120.634H113.66M75.77 120.634L87.4301 125.457M102.27 115.631L113.66 120.634M102.27 115.631L90.45 110.435M51.1 110.435H11.75M51.1 110.435H90.45M37.87 120.634L50.22 125.457M37.87 120.634H-0.0200195M11.75 110.435L-2.06995 105.037M11.75 110.435H-8.60999M-8.60999 115.631H-8.72998M-8.60999 115.631V117.46M-8.60999 115.631V110.435M113.66 120.634L124.64 125.457M87.4301 125.457H50.22M87.4301 125.457H124.64M87.4301 125.457L98.6801 130.108M50.22 125.457L62.13 130.108M50.22 125.457H13.01M-0.0200195 120.634L13.01 125.457M-0.0200195 120.634L-8.60999 117.46M-0.0200195 120.634H-8.60999M73.63 134.597H109.54L120.02 138.932M120.02 138.932H84.73M120.02 138.932L130.15 143.12M120.02 138.932H155.31M145.45 134.598H109.54L98.6801 130.108M145.45 134.598L155.31 138.932M145.45 134.598L135.23 130.109M98.6801 130.108H62.13M98.6801 130.108L135.23 130.109M73.63 134.598L84.73 138.932M73.63 134.598L62.13 130.108M73.63 134.598H37.72M84.73 138.932H49.4399M84.73 138.932L95.45 143.12M62.13 130.108L25.58 130.109M37.72 134.598L49.4399 138.932M37.72 134.598L25.58 130.109M37.72 134.598H1.81006M130.15 143.12H95.45M130.15 143.12H164.85M155.31 138.932L164.85 143.12M49.4399 138.932H14.14M49.4399 138.932L60.76 143.12M95.45 143.12H60.76M25.58 130.109L13.01 125.457M25.58 130.109H-8.60999M1.81006 134.598L14.14 138.932M1.81006 134.598L-8.60999 130.937M14.14 138.932L26.0601 143.12M14.14 138.932H-8.60999M60.76 143.12H26.0601M60.76 143.12L71.7 147.17M13.01 125.457H-8.60999M-8.60999 130.109V130.937M-8.60999 130.109V125.457M-8.60999 130.937V134.598V138.932M1.81006 134.597H-8.60999M26.0601 143.12L37.58 147.17M26.0601 143.12H-8.60999M-8.60999 138.932V143.12M-8.60999 143.12H-8.64001L-8.60999 143.129M-8.60999 143.12V143.129M-8.60999 117.46V120.634M-8.60999 120.634V125.457M124.64 125.457L135.23 130.109M124.64 125.457L161.85 125.457M135.23 130.109H171.78M-2.06995 105.037L-8.60999 102.485M-2.06995 105.037H-8.60999M-8.60999 110.435V105.037M-8.60999 102.485V105.037M78.16 105.037L90.45 110.435M78.16 105.037H118.27M90.45 110.435H129.79M171.78 130.109L161.85 125.457M199.55 143.12L164.85 143.12M164.85 143.12L174.06 147.17M273.48 125.457L281.42 130.109M273.48 125.457H310.69M281.42 130.109H317.97M129.79 110.435L118.27 105.037M238.62 105.037L247.83 110.436M238.62 105.037H278.73M247.83 110.436L287.18 110.435M80.84 87.498L67.3101 81.157M80.84 87.498H38.23M38.23 87.498L23.8 81.157M67.3101 81.157H23.8M23.8 81.157L8.73999 74.5419M23.8 81.157L-8.60999 81.157M-8.60999 87.498V85.7489M-8.60999 85.7489V81.157M8.73999 74.5419L-6.97998 67.634M8.73999 74.5419L-8.60999 74.5419M197.85 81.157L208.68 87.498M197.85 81.157L241.36 81.157M-8.60999 81.157H-8.83997M-8.60999 81.157V74.5419M208.68 87.498L251.29 87.498M23.04 60.4129L6.92004 52.8589M23.04 60.4129L-8.60999 60.4129M-6.97998 67.634L-8.60999 66.921M-6.97998 67.634H-8.60999M-8.60999 74.5419V67.634M-8.60999 66.921L-9 66.7489M-8.60999 66.921V67.634M-8.60999 66.921V60.4129M6.92004 52.8589L-8.60999 52.8589M6.92004 52.8589L-8.60999 45.582M-8.60999 60.4129V52.8589M-8.60999 52.8589V45.582M149.54 52.8589L162.43 60.4129M149.54 52.8589H197.08M162.43 60.4129H208.9M-8.60999 21.196L-8.76001 21.1209M-8.60999 21.196V27.942M-8.60999 21.196V18.7899M107 27.942L158.08 27.942M107 27.942L91.37 18.7899M317.97 130.109L310.69 125.457M338.33 143.12H303.64M338.33 143.12L344.67 147.17M303.64 143.12L304.51 143.634L306.26 144.654L310.55 147.169M310.55 147.169L344.67 147.168M422.32 125.457L427.62 130.109M422.32 125.457L459.53 125.457M427.62 130.109H464.163M287.18 110.435L278.73 105.037M399.08 105.037L405.22 110.436M399.08 105.037L439.19 105.037M405.22 110.436L444.57 110.435M251.29 87.498L241.36 81.157M371.9 81.157L379.12 87.498M371.9 81.157H415.41M379.12 87.498H421.73M208.9 60.4129L197.08 52.8589M339.69 52.8589L348.29 60.4129M339.69 52.8589L387.23 52.8589M348.29 60.4129H394.75M158.08 27.942L143.76 18.7899M143.76 18.7899H91.37M300.91 18.7899L311.33 27.942M300.91 18.7899H353.3M311.33 27.942L362.42 27.942M96.04 -11.7001L78.33 -23.0161M96.04 -11.7001H39.3199M39.3199 -11.7001L20 -23.0161M39.3199 -11.7001H-8.60999M78.33 -23.0161H20M20 -23.0161L-0.449951 -34.994M20 -23.0161H-8.60999M-8.60999 -11.7001V-23.0161M-0.449951 -34.994H-8.60999M-0.449951 -34.994L-8.60999 -39.772M253.33 -23.0161L266.21 -11.7001M253.33 -23.0161H311.67M-8.60999 -23.0161V-34.994M266.21 -11.7001H322.94M18.61 -61.1801L-3.84998 -75.5311M18.61 -61.1801H-8.60999M-8.60999 -47.6931V-39.772M-8.60999 -47.6931V-61.1801M-8.60999 -34.994V-39.772M-3.84998 -75.5311L-8.60999 -78.5701M-3.84998 -75.5311H-8.60999M-8.60999 -61.1801V-75.5311M-8.60999 -78.5701V-75.5311M193.56 -75.5311L209.9 -61.1801M193.56 -75.5311H259.37M209.9 -61.1801H273.66M-8.60999 -124.682V-125.126M-8.60999 -125.126V-143.473M137.62 -124.682H210.42M137.62 -124.682L116.23 -143.473M464.163 130.109L463.02 128.962L459.53 125.457M477.121 143.12H442.424M477.121 143.12L481.153 147.17M442.424 143.12L444.17 144.654L447.033 147.169M447.033 147.169L481.153 147.168M571.161 125.457L571.831 126.636L573.807 130.109M571.161 125.457L608.37 125.457M573.807 130.109L610.355 130.108M444.57 110.435L439.19 105.037M559.539 105.037L559.929 105.723L560.319 106.406L562.612 110.436M559.539 105.037H599.655M562.612 110.436H601.959M421.73 87.498L415.41 81.157M545.95 81.157L549.558 87.498M545.95 81.157L589.462 81.157M549.558 87.498L592.169 87.498M394.75 60.4129L387.23 52.8589M529.846 52.8589L534.144 60.4129M529.846 52.8589H577.384M534.144 60.4129L580.608 60.4129M362.42 27.942L353.3 18.7899M510.457 18.7899L515.666 27.942M510.457 18.7899H562.843M515.666 27.942H566.75M322.94 -11.7001L311.67 -23.0161M486.666 -23.0161L493.106 -11.7001M486.666 -23.0161H545M493.106 -11.7001H549.83M273.66 -61.1801L259.37 -75.5311M456.781 -75.5311L464.948 -61.1801M456.781 -75.5311H522.586M464.948 -61.1801H528.711M210.42 -124.682L191.7 -143.473M191.7 -143.473H116.23M418.12 -143.473L428.81 -124.682M418.12 -143.473H493.587M428.81 -124.682H501.607M126.3 -209.15L100.74 -234.812M126.3 -209.15H41.48M68.37 -185.522L41.48 -209.15M68.37 -185.522H-8.60999M41.48 -209.15L12.27 -234.812M41.48 -209.15H-8.60999M-8.60999 -185.522V-209.15M100.74 -234.812H12.27M12.27 -234.812H-8.60999M12.27 -234.812L-8.60999 -253.158M-8.60999 -209.15V-234.812M-8.60999 -262.783V-253.158M-8.60999 -262.783V-293.388M366.14 -234.812L380.74 -209.15M366.14 -234.812H454.602M-8.60999 -234.812V-253.158M380.74 -209.15H465.555M8.91003 -327.02L-8.60999 -344.61M8.91003 -327.02H-8.60999M-8.60999 -293.388V-327.02M78.8 -364.149H185.67M78.8 -364.149L-8.60999 -364.149M-8.60999 -344.61V-327.02M-8.60999 -344.61V-364.149M185.67 -364.149H292.53M-8.60999 -364.149V-364.281L1448.61 -364.281V-364.149M292.53 -364.149L313.66 -327.02M292.53 -364.149H399.4M313.66 -327.02H415.25M610.355 130.108L610.112 129.536L609.866 128.962L609.62 128.384L609.372 127.804L608.37 125.457M615.909 143.12L616.128 143.634L616.564 144.654L616.996 145.667L617.21 146.17L617.638 147.17M615.909 143.12H581.212M581.212 143.12L583.232 146.67L583.517 147.17M720 125.456V130.109M720 125.456L757.21 125.457M720 130.109L756.548 130.108M601.959 110.436L599.655 105.037M720 105.037V110.436M720 105.037H760.115M720 110.436L759.347 110.435M592.169 87.498L589.462 81.157M720 81.157V87.498M720 81.157H763.512M720 87.498H762.611M580.608 60.4129L577.384 52.8589M720 52.8589V60.4129M720 52.8589H767.539M720 60.4129H766.464M566.75 27.942L562.843 18.7899M720 18.7899V27.942M720 18.7899H772.385M720 27.942H771.084M549.83 -11.7001L545 -23.0161M720 -23.0161V-11.7001M720 -23.0161H778.333M720 -11.7001H776.724M528.711 -61.1801L522.586 -75.5311M720 -75.5311V-61.1801M720 -75.5311H785.805M720 -61.1801H783.763M501.607 -124.682L493.587 -143.473M720 -143.473V-124.682M720 -143.473L795.471 -143.473M720 -124.682L792.798 -124.682M465.555 -209.15L454.602 -234.812M720 -234.812V-209.15M720 -234.812L808.466 -234.812M720 -209.15L804.815 -209.15M415.25 -327.02L399.4 -364.149M506.267 -364.149H399.4M506.267 -364.149H613.133M613.133 -364.149H720M720 -364.149V-327.02M720 -364.149H826.867M720 -327.02L821.585 -327.02M756.548 130.108L756.63 129.536L756.711 128.962L756.794 128.384L757.21 125.457M754.697 143.12H720M754.697 143.12L754.479 144.654L754.406 145.162L754.121 147.169M720 143.12V147.17M754.121 147.169L720 147.168M868.839 125.457L868.169 126.636L866.193 130.109M868.839 125.457H906.049M866.193 130.109H902.741M759.347 110.435L760.115 105.037M880.461 105.037L877.388 110.436M880.461 105.037L920.576 105.037M877.388 110.436L916.735 110.435M762.611 87.498L762.832 85.938L763.283 82.767L763.512 81.157M894.05 81.157L890.442 87.498M894.05 81.157L937.563 81.157M890.442 87.498L933.052 87.498M766.464 60.4129L767.539 52.8589M910.154 52.8589L905.856 60.4129M910.154 52.8589L957.693 52.8589M905.856 60.4129L952.319 60.4129M771.084 27.942L772.385 18.7899M929.543 18.7899L924.334 27.942M929.543 18.7899H981.928M924.334 27.942L975.418 27.942M776.724 -11.7001L778.333 -23.0161M953.334 -23.0161L946.894 -11.7001M953.334 -23.0161H1011.67M946.894 -11.7001H1003.62M783.763 -61.1801L785.805 -75.5311M983.219 -75.5311L975.052 -61.1801M983.219 -75.5311H1049.02M975.052 -61.1801H1038.82M792.798 -124.682L795.471 -143.473M1021.88 -143.473L1011.19 -124.682M1021.88 -143.473H1097.35M1011.19 -124.682H1083.99M804.815 -209.15L808.466 -234.812M1073.86 -234.812L1059.26 -209.15M1073.86 -234.812H1162.33M1059.26 -209.15H1144.08M821.585 -327.02L826.867 -364.149M933.733 -364.149H826.867M933.733 -364.149L1040.6 -364.149M1040.6 -364.149H1147.47M1147.47 -364.149L1126.34 -327.02M1147.47 -364.149H1254.33M1126.34 -327.02L1227.92 -327.02M902.741 130.109L906.049 125.457M893.485 143.12L858.788 143.12M893.485 143.12L891.316 146.17L890.605 147.17M858.788 143.12L858.496 143.634L857.915 144.654L856.484 147.169M856.484 147.169L890.605 147.168M1017.68 125.457L1012.39 130.109M1017.68 125.457H1054.89M1012.39 130.109H1048.93M916.735 110.435L920.576 105.037M1040.92 105.037L1035.53 109.772L1034.78 110.436M1040.92 105.037L1081.04 105.037M1034.78 110.436L1074.12 110.435M933.052 87.498L937.563 81.157M1068.1 81.157L1060.88 87.498M1068.1 81.157H1111.61M1060.88 87.498H1103.49M952.319 60.4129L957.693 52.8589M1100.31 52.8589L1091.71 60.4129M1100.31 52.8589H1147.85M1091.71 60.4129H1138.17M975.418 27.942L981.928 18.7899M1139.08 18.7899L1128.67 27.942M1139.08 18.7899H1191.47M1128.67 27.942L1179.75 27.942M1003.62 -11.7001L1011.67 -23.0161M1186.67 -23.0161L1173.79 -11.7001M1186.67 -23.0161H1245M1173.79 -11.7001H1230.51M1038.82 -61.1801L1049.02 -75.5311M1246.44 -75.5311L1230.1 -61.1801M1230.1 -61.1801H1293.87M1083.99 -124.682L1097.35 -143.473M1323.77 -143.473L1302.38 -124.682M1323.77 -143.473H1399.24M1302.38 -124.682H1375.18M1144.08 -209.15L1162.33 -234.812M1427.73 -234.812L1398.52 -209.15M1427.73 -234.812H1448.61M1427.73 -234.812L1448.61 -253.158M1398.52 -209.15H1448.61M1227.92 -327.02L1254.33 -364.149M1361.2 -364.149H1254.33M1361.2 -364.149H1448.61M1448.61 -364.149L1448.61 -344.61M1448.61 -344.61L1448.61 -327.02M1048.93 130.109L1054.89 125.457M1032.27 143.12L1031.62 143.634L1027.09 147.169M1032.27 143.12H997.576M997.576 143.12L995.83 144.654L992.967 147.169M1027.09 147.169H992.967M1166.52 125.457H1203.73M1074.12 110.435L1081.04 105.037M1201.38 105.037L1192.17 110.436M1201.38 105.037H1241.5M1192.17 110.436L1231.51 110.435M1103.49 87.498L1111.61 81.157M1242.15 81.157L1231.32 87.498M1242.15 81.157L1285.66 81.157M1231.32 87.498H1273.93M1138.17 60.4129L1147.85 52.8589M1290.46 52.8589L1277.57 60.4129M1290.46 52.8589H1338M1277.57 60.4129H1324.03M1179.75 27.942L1191.47 18.7899M1348.63 18.7899L1333 27.942M1348.63 18.7899H1401.01M1333 27.942H1384.09M1230.51 -11.7001L1245 -23.0161M1420 -23.0161L1400.68 -11.7001M1420 -23.0161H1448.61M1400.68 -11.7001H1448.61M1293.87 -61.1801L1312.24 -75.5311M1312.24 -75.5311H1246.44M1448.61 -75.5311H1443.85L1448.61 -78.5701M1448.61 -75.5311V-78.5701M1448.61 -75.5311V-61.1801M1375.18 -124.682L1399.24 -143.473M1448.61 -124.682V-125.126M1448.61 -125.126V-143.473M1399.24 -143.473L1425.13 -163.696M1399.24 -143.473H1448.61M1425.13 -163.696H1448.61M1425.13 -163.696L1448.61 -182.029M1448.61 -163.696V-182.029M1448.61 -163.696V-143.473M1448.61 -182.029V-185.522M1448.61 -185.522V-209.15M1448.61 -209.15L1448.61 -234.812M1448.61 -234.812V-253.158M1231.68 130.109L1240.94 125.457M1231.68 130.109H1195.13M1231.68 130.109H1268.22M1195.13 130.109L1186.83 134.598M1195.13 130.109L1203.73 125.457M1195.13 130.109H1158.58L1150.92 134.598M1186.83 134.598L1178.81 138.932M1186.83 134.598H1150.92M1178.81 138.932L1171.06 143.12M1171.06 143.12H1205.76M1171.06 143.12L1170.11 143.634L1163.57 147.169M1171.06 143.12H1136.36M1205.76 143.12L1197.69 147.17M1136.36 143.12L1135.49 143.634L1129.45 147.169M1129.45 147.169L1163.57 147.168M1315.36 125.457L1352.57 125.456M1231.51 110.435L1241.5 105.037M1361.84 105.037L1349.55 110.435L1388.9 110.435M1361.84 105.037L1401.96 105.037M1273.93 87.498L1285.66 81.157M1416.2 81.157L1401.76 87.498M1416.2 81.157H1448.61M1401.76 87.498H1444.38M1324.03 60.4129L1338 52.8589M1448.61 60.4129L1448.61 66.921M1384.09 27.942L1401.01 18.7899M1448.61 27.942V21.196M1448.61 21.196L1448.76 21.1209M1448.61 21.196V18.7899M1401.01 18.7899L1418.83 9.15794M1401.01 18.7899H1448.61M1418.83 9.15794L1437.6 -0.990051M1418.83 9.15794H1448.61M1437.6 -0.990051H1448.61M1437.6 -0.990051L1448.61 -6.94305M1448.61 9.15794L1448.61 -0.990051M1448.61 9.15794L1448.61 18.7899M1448.61 -0.990051V-6.94305M1448.61 -6.94305V-11.7001M1448.61 -11.7001V-23.0161M1448.61 -34.994V-39.772M1448.61 -34.994V-23.0161M1377.87 130.109L1389.78 125.457M1377.87 130.109H1341.32M1341.32 130.109L1330.46 134.598M1341.32 130.109L1352.57 125.457M1341.32 130.109L1304.77 130.109M1309.85 143.12L1344.55 143.12M1309.85 143.12H1275.15M1309.85 143.12L1300.06 147.17M1304.77 130.109L1315.36 125.457M1275.15 143.12L1265.94 147.17M1352.57 125.456L1389.78 125.456H1426.99M1352.57 125.456L1364.23 120.633M1426.99 125.456L1414.42 130.108L1448.61 130.109M1426.99 125.456H1448.61M1448.61 125.456V130.109M1448.61 130.109V130.937V134.597V138.933M1388.9 110.435L1401.96 105.037M1442.07 105.037H1401.96M1442.07 105.037L1448.61 102.485M1442.07 105.037H1448.61M1448.61 110.435V105.037M1401.96 105.037L1415.53 99.423M1415.53 99.423L1429.66 93.582M1415.53 99.423H1448.61M1429.66 93.582L1444.38 87.498M1429.66 93.582H1448.61M1448.61 99.423V93.582M1448.61 99.423V102.485M1448.61 102.485V105.037M1444.38 87.498L1448.61 85.7489M1444.38 87.498H1448.61M1448.61 93.582V87.498M1448.61 85.7489V81.157M1448.61 85.7489V87.498M1448.61 74.5419V67.634M1448.61 74.5419V81.157M1448.61 81.157H1448.84M1448.61 67.634V66.921M1448.61 66.921L1449 66.7489M1448.61 138.933V143.119M1379.24 143.119H1413.94M1413.94 143.119L1402.42 147.169M1413.94 143.119H1448.61M1402.42 147.169H1436.54M1448.61 143.119L1448.64 143.12L1448.61 143.129M1448.61 143.119V143.129M71.7 147.168H37.58M583.517 147.168H617.638M1265.93 147.168H1300.06M1424.84 151.085L1436.54 147.169M1436.54 147.169L1448.61 143.129M1436.54 147.169H1448.61M1448.61 143.129V147.169M-8.60999 143.129V147.169"
                stroke="url(#paint0_linear_50_8901)" stroke-width="1.012" stroke-miterlimit="10" stroke-linecap="round"
                stroke-linejoin="round" />
            <defs>
                <linearGradient id="paint0_linear_50_8901" x1="720" y1="154.877" x2="720" y2="-209.117"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#CED2DF" stop-opacity="0" />
                    <stop offset="1" stop-color="#CED2DF" />
                </linearGradient>
            </defs>
        </svg>
        <div
            style="width: 1440px; height: 192px; left: 1440px; top: 191.72px; position: absolute; transform: rotate(180deg); transform-origin: top left; overflow: hidden">
            <div style="width: 1440px; height: 192px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                <div style="width: 1440px; height: 192px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                    <div
                        style="width: 1458px; height: 519.16px; left: -9px; top: -364px; position: absolute; outline-offset: -0.51px">
                    </div>
                </div>
            </div>
        </div>

        <div
            style="width: 1202px; max-width: 100%; padding-left: 80px; padding-right: 80px; padding-top: 72px; padding-bottom: 72px; position: relative; background: #F9FBFC; overflow: hidden; border-radius: 16px; outline: 1px #CFBF57 solid; outline-offset: -1px; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 40px;">
            <div style="width: 1392px; height: 1029px; left: 275px; top: -283.28px; position: absolute">
                <div
                    style="width: 2072.799px; height: 533.992px; left: -446px; top: 835.69px; position: absolute; transform: rotate(-19.669deg); transform-origin: top left; flex-shrink: 0; border-radius: 2072.799px; background: #EAF1FF; filter: blur(100px)">
                </div>
                <div
                    style="width: 2072.80px; height: 533.99px; left: -354px; top: 1254.69px; position: absolute; transform: rotate(-20deg); transform-origin: top left; background: #D1E3EB; box-shadow: 200px 200px 200px; border-radius: 9999px; filter: blur(100px)">
                </div>
                <div
                    style="width: 1847.928px; height: 364.555px; left: -461.04px; top: 507.39px; position: absolute; transform: rotate(-15.952deg); transform-origin: top left; flex-shrink: 0; border-radius: 1847.928px; background: #F4F8F9; filter: blur(100px)">
                </div>
            </div>
            <!-- Left Content -->
            <div
                style="width: 429px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 40px; display: flex; z-index: 1;">
                <div
                    style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                    <div
                        style="align-self: stretch; color: #042F2F; font-size: 18px; font-family: DM Sans; font-weight: 400; line-height: 21.60px; word-wrap: break-word">
                        {{ __('landing.ai_coach_operations') }}</div>
                    <div
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                        <div
                            style="color: #042F2F; font-size: 40px; font-family: DM Sans; font-weight: 600; line-height: 48px; word-wrap: break-word">
                            {{ __('landing.meet_tilly_ai') }}</div>
                        <div
                            style="align-self: stretch; color: #7C7C7C; font-size: 16px; font-family: DM Sans; font-weight: 400; line-height: 22.40px; word-wrap: break-word">
                            {{ __('landing.tilly_ai_desc') }}</div>
                    </div>
                </div>
                <a href="https://chat.whatsapp.com/JrSgWukioAGCVuyoYZpa3b" target="_blank"
                    style="display: inline-flex; padding: 4px; border-radius: 16px; background: linear-gradient(0deg, #BD79E5 0%, #ADE8FF 50%, rgba(229, 214, 121, 0.25) 100%); cursor: pointer; text-decoration: none;">
                    <div
                        style="display: flex; padding: 16px; justify-content: center; align-items: center; gap: 10px; border-radius: 12px; background: linear-gradient(0deg, #FFF 0%, #FFF 100%);">
                        <div
                            style="color: var(--Plantation-950, #042F2F); font-family: Poppins; font-size: 16px; font-style: normal; font-weight: 500; line-height: 24px; word-wrap: break-word">
                            {{ __('landing.meet_tilly_ai') }}</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"
                                fill="#25D366" />
                        </svg>
                    </div>
                </a>
            </div>

            <!-- Right Feature List -->
            <div
                style="width: 444px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 20px; display: flex; z-index: 1;">
                <!-- Community Insights -->
                <div
                    style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                    <div
                        style=" background: white; box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.05); border-radius: 999px; backdrop-filter: blur(10px); justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <img src="{{ asset('images/community_insights_icon.png') }}" width="50" height="50" style="display:block;" alt="Community Insights">
                    </div>
                    <div
                        style="color: #042F2F; font-size: 20px; font-family: DM Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                        {{ __('landing.meet_tilly_ai_community_insights') }}</div>
                </div>
                <div
                    style="align-self: stretch; height: 0px; outline: 1px rgba(77.37, 77.37, 77.37, 0.10) solid; outline-offset: -0.50px">
                </div>

                <!-- Pricing advice -->
                <div
                    style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                    <div
                        style="padding: 12px; background: white; box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.05); border-radius: 999px; backdrop-filter: blur(10px); justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_41_2951)">
                                <path
                                    d="M12 2C17.523 2 22 6.477 22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2ZM12 4C9.87827 4 7.84344 4.84285 6.34315 6.34315C4.84285 7.84344 4 9.87827 4 12C4 14.1217 4.84285 16.1566 6.34315 17.6569C7.84344 19.1571 9.87827 20 12 20C14.1217 20 16.1566 19.1571 17.6569 17.6569C19.1571 16.1566 20 14.1217 20 12C20 9.87827 19.1571 7.84344 17.6569 6.34315C16.1566 4.84285 14.1217 4 12 4ZM12 6C12.2449 6.00003 12.4813 6.08996 12.6644 6.25272C12.8474 6.41547 12.9643 6.63975 12.993 6.883L13 7V8H15C15.2549 8.00028 15.5 8.09788 15.6854 8.27285C15.8707 8.44782 15.9822 8.68695 15.9972 8.94139C16.0121 9.19584 15.9293 9.44638 15.7657 9.64183C15.6021 9.83729 15.3701 9.9629 15.117 9.993L15 10H10C9.87505 9.99977 9.75455 10.0463 9.66222 10.1305C9.56988 10.2147 9.51241 10.3304 9.50112 10.4548C9.48983 10.5793 9.52554 10.7034 9.60122 10.8028C9.6769 10.9023 9.78705 10.9697 9.91 10.992L10 11H14C14.6499 10.9984 15.2748 11.25 15.7424 11.7013C16.21 12.1527 16.4834 12.7684 16.5047 13.418C16.5261 14.0675 16.2936 14.6998 15.8567 15.1809C15.4197 15.6619 14.8126 15.9539 14.164 15.995L14 16H13V17C12.9997 17.2549 12.9021 17.5 12.7272 17.6854C12.5522 17.8707 12.313 17.9822 12.0586 17.9972C11.8042 18.0121 11.5536 17.9293 11.3582 17.7657C11.1627 17.6021 11.0371 17.3701 11.007 17.117L11 17V16H9C8.74512 15.9997 8.49997 15.9021 8.31463 15.7272C8.1293 15.5522 8.01776 15.313 8.00283 15.0586C7.98789 14.8042 8.07067 14.5536 8.23426 14.3582C8.39785 14.1627 8.6299 14.0371 8.883 14.007L9 14H14C14.1249 14.0002 14.2455 13.9537 14.3378 13.8695C14.4301 13.7853 14.4876 13.6696 14.4989 13.5452C14.5102 13.4207 14.4745 13.2966 14.3988 13.1972C14.3231 13.0977 14.2129 13.0303 14.09 13.008L14 13H10C9.35011 13.0016 8.72515 12.75 8.25758 12.2987C7.79002 11.8473 7.51659 11.2316 7.49526 10.582C7.47394 9.93251 7.70639 9.30019 8.14334 8.81913C8.5803 8.33806 9.18741 8.04605 9.836 8.005L10 8H11V7C11 6.73478 11.1054 6.48043 11.2929 6.29289C11.4804 6.10536 11.7348 6 12 6Z"
                                    fill="#0064EB" />
                            </g>
                            <defs>
                                <clipPath id="clip0_41_2951">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div
                        style="color: #042F2F; font-size: 20px; font-family: DM Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                        {{ __('landing.meet_tilly_ai_pricing_advice') }}</div>
                </div>
                <div
                    style="align-self: stretch; height: 0px; outline: 1px rgba(77.37, 77.37, 77.37, 0.10) solid; outline-offset: -0.50px">
                </div>

                <!-- Expense tips -->
                <div
                    style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                    <div
                        style="padding: 12px; background: white; box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.05); border-radius: 999px; backdrop-filter: blur(10px); justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_41_2956)">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M9.65494 3.40013C10.471 3.66512 11.257 4.01504 11.9999 4.44413C12.7429 4.01504 13.5289 3.66512 14.3449 3.40013C16.3889 2.75413 18.4249 2.86913 19.7779 4.22213C21.1309 5.57513 21.2459 7.61213 20.5999 9.65513C20.3349 10.4712 19.985 11.2571 19.5559 12.0001C20.0119 12.8031 20.3609 13.5901 20.5999 14.3451C21.2459 16.3881 21.1309 18.4251 19.7779 19.7781C18.4259 21.1311 16.3879 21.2461 14.3449 20.6001C13.5289 20.3351 12.7429 19.9852 11.9999 19.5561C11.257 19.9852 10.471 20.3351 9.65494 20.6001C7.61194 21.2451 5.57494 21.1311 4.22194 19.7781C2.86894 18.4251 2.75494 16.3881 3.39994 14.3451C3.63894 13.5891 3.98794 12.8031 4.44394 12.0001C4.01484 11.2572 3.66493 10.4712 3.39994 9.65513C2.75494 7.61113 2.86994 5.57513 4.22194 4.22213C5.57494 2.86913 7.61194 2.75413 9.65494 3.40013ZM18.2899 13.9091C17.6999 14.6871 17.0159 15.4691 16.2429 16.2431C15.5124 16.9774 14.7326 17.661 13.9089 18.2891C14.2679 18.4531 14.6149 18.5881 14.9479 18.6931C16.6459 19.2291 17.7639 18.9631 18.3639 18.3631C18.9639 17.7641 19.2299 16.6451 18.6939 14.9481C18.5807 14.5935 18.4458 14.2462 18.2899 13.9081V13.9091ZM5.70994 13.9091C5.55455 14.2469 5.41996 14.5939 5.30694 14.9481C4.77094 16.6461 5.03694 17.7641 5.63694 18.3641C6.23594 18.9641 7.35494 19.2291 9.05194 18.6931C9.38594 18.5881 9.73194 18.4531 10.0919 18.2891C9.26831 17.661 8.48849 16.9774 7.75794 16.2431C7.02331 15.5126 6.33838 14.7328 5.70994 13.9091ZM11.9999 6.80013C10.9853 7.50079 10.0385 8.29492 9.17194 9.17213C8.29473 10.0387 7.50059 10.9855 6.79994 12.0001C7.49998 13.0147 8.29344 13.9615 9.16994 14.8281C10.1329 15.7911 11.0859 16.5781 11.9999 17.2001C13.0146 16.4995 13.9614 15.7053 14.8279 14.8281C15.7048 13.9615 16.4986 13.0147 17.1989 12.0001C16.4989 10.9856 15.7055 10.0388 14.8289 9.17213C13.9621 8.29489 13.0149 7.50075 11.9999 6.80013ZM11.9999 10.5001C12.3978 10.5001 12.7793 10.6582 13.0606 10.9395C13.3419 11.2208 13.4999 11.6023 13.4999 12.0001C13.4999 12.398 13.3419 12.7795 13.0606 13.0608C12.7793 13.3421 12.3978 13.5001 11.9999 13.5001C11.6021 13.5001 11.2206 13.3421 10.9393 13.0608C10.658 12.7795 10.4999 12.398 10.4999 12.0001C10.4999 11.6023 10.658 11.2208 10.9393 10.9395C11.2206 10.6582 11.6021 10.5001 11.9999 10.5001ZM5.63594 5.63613C5.03594 6.23613 4.77094 7.35413 5.30694 9.05213C5.41194 9.38513 5.54694 9.73213 5.71094 10.0921C6.30094 9.31213 6.98394 8.53113 7.75794 7.75713C8.48818 7.02288 9.26766 6.33929 10.0909 5.71113C9.75317 5.55539 9.40619 5.42047 9.05194 5.30713C7.35494 4.77113 6.23594 5.03713 5.63594 5.63613ZM14.9479 5.30713C14.6149 5.41213 14.2679 5.54713 13.9089 5.71113C14.6869 6.30113 15.4689 6.98413 16.2429 7.75713C16.9776 8.48766 17.6615 9.26747 18.2899 10.0911C18.4539 9.73213 18.5879 9.38513 18.6929 9.05213C19.2299 7.35413 18.9639 6.23613 18.3639 5.63613C17.7639 5.03613 16.6459 4.77113 14.9479 5.30713Z"
                                    fill="#0064EB" />
                            </g>
                            <defs>
                                <clipPath id="clip0_41_2956">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div
                        style="color: #042F2F; font-size: 20px; font-family: DM Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                        {{ __('landing.meet_tilly_ai_expense_tips') }}</div>
                </div>
                <div
                    style="align-self: stretch; height: 0px; outline: 1px rgba(77.37, 77.37, 77.37, 0.10) solid; outline-offset: -0.50px">
                </div>

                <!-- Business questions answered -->
                <div
                    style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: flex">
                    <div
                        style="padding: 12px; background: white; box-shadow: 6.8939385414123535px 6.8939385414123535px 13.787877082824707px rgba(33.67, 98.53, 155.29, 0.05); border-radius: 999px; backdrop-filter: blur(10px); justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_41_2961)">
                                <path
                                    d="M12 2C17.523 2 22 6.477 22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2ZM12 4C9.87827 4 7.84344 4.84285 6.34315 6.34315C4.84285 7.84344 4 9.87827 4 12C4 14.1217 4.84285 16.1566 6.34315 17.6569C7.84344 19.1571 9.87827 20 12 20C14.1217 20 16.1566 19.1571 17.6569 17.6569C19.1571 16.1566 20 14.1217 20 12C20 9.87827 19.1571 7.84344 17.6569 6.34315C16.1566 4.84285 14.1217 4 12 4ZM12 16C12.2652 16 12.5196 16.1054 12.7071 16.2929C12.8946 16.4804 13 16.7348 13 17C13 17.2652 12.8946 17.5196 12.7071 17.7071C12.5196 17.8946 12.2652 18 12 18C11.7348 18 11.4804 17.8946 11.2929 17.7071C11.1054 17.5196 11 17.2652 11 17C11 16.7348 11.1054 16.4804 11.2929 16.2929C11.4804 16.1054 11.7348 16 12 16ZM12 6.5C12.8423 6.50003 13.6583 6.79335 14.3078 7.3296C14.9573 7.86585 15.3998 8.61154 15.5593 9.43858C15.7188 10.2656 15.5853 11.1224 15.1818 11.8617C14.7783 12.601 14.1299 13.1768 13.348 13.49C13.2328 13.5337 13.1286 13.6024 13.043 13.691C12.999 13.741 12.992 13.805 12.993 13.871L13 14C12.9997 14.2549 12.9021 14.5 12.7272 14.6854C12.5522 14.8707 12.313 14.9822 12.0586 14.9972C11.8042 15.0121 11.5536 14.9293 11.3582 14.7657C11.1627 14.6021 11.0371 14.3701 11.007 14.117L11 14V13.75C11 12.597 11.93 11.905 12.604 11.634C12.8783 11.5245 13.1176 11.3423 13.2962 11.107C13.4748 10.8717 13.5859 10.5922 13.6176 10.2986C13.6493 10.0049 13.6004 9.70813 13.4762 9.44014C13.352 9.17215 13.1571 8.94307 12.9125 8.77748C12.6679 8.61189 12.3829 8.51606 12.0879 8.50027C11.793 8.48448 11.4993 8.54934 11.2384 8.68787C10.9775 8.8264 10.7593 9.03338 10.6072 9.28658C10.4551 9.53978 10.3748 9.82962 10.375 10.125C10.375 10.3902 10.2696 10.6446 10.0821 10.8321C9.89457 11.0196 9.64022 11.125 9.375 11.125C9.10978 11.125 8.85543 11.0196 8.66789 10.8321C8.48036 10.6446 8.375 10.3902 8.375 10.125C8.375 9.16359 8.75692 8.24156 9.43674 7.56174C10.1166 6.88192 11.0386 6.5 12 6.5Z"
                                    fill="#0064EB" />
                            </g>
                            <defs>
                                <clipPath id="clip0_41_2961">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div
                        style="color: #042F2F; font-size: 20px; font-family: DM Sans; font-weight: 500; line-height: 24px; word-wrap: break-word">
                        {{ __('landing.meet_tilly_ai_business_questions') }}</div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Meet Tilly AI Section -->

    <!-- CTA Section -->
    <section class="cta-section"
        style="align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 100px; padding-bottom: 100px; position: relative; background: white; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: center; gap: 40px; display: flex; width: 100%;">
        <div style="width: 1440px; height: 192px; left: 0px; top: 207.72px; position: absolute; overflow: hidden">
            <div style="width: 1440px; height: 192px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                <div style="width: 1440px; height: 192px; left: 0px; top: 0px; position: absolute; overflow: hidden">
                    <div
                        style="width: 1458px; height: 519.16px; left: -9px; top: 36.84px; position: absolute; outline-offset: -0.51px">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1440" height="156" viewBox="0 0 1440 156"
                            fill="none">
                            <path
                                d="M1424.84 4.29686L1413.51 0.505859M1424.84 4.29686H1391.27M1424.84 4.29686L1436.54 8.21386M1424.84 4.29686H1448.61M1413.51 0.505859L1417.63 0.506859L1421.71 0.514862L1425.71 0.53886L1429.57 0.583858L1433.27 0.65786L1436.77 0.76786L1440.01 0.922859L1443.02 1.11986L1445.61 1.39186L1447.96 1.70686L1448.61 1.81686V4.29686M1413.51 0.505859H1380.49M1391.27 4.29686L1380.49 0.505859M1391.27 4.29686H1357.71M1391.27 4.29686L1394.03 5.26386L1402.42 8.21486M1436.54 8.21386L1402.42 8.21486M1436.54 8.21386L1448.61 12.2539M1436.54 8.21386H1448.61M1448.61 4.29686V8.21386M1380.49 0.505859H1347.46M1347.46 0.505859H1314.44M1347.46 0.505859L1357.71 4.29686M1314.44 0.505859H1281.41M1314.44 0.505859L1324.15 4.29686M1357.71 4.29686H1324.15M1357.71 4.29686L1368.3 8.21486M1281.41 0.505859H1248.39M1281.41 0.505859L1290.58 4.29686M1324.15 4.29686H1290.58M1324.15 4.29686L1334.18 8.21386M1248.39 0.505859H1215.37M1248.39 0.505859L1257.02 4.29686M1290.58 4.29686H1257.02M1290.58 4.29686L1300.06 8.21386M1215.37 0.505859H1182.34M1215.37 0.505859L1223.46 4.29686M1257.02 4.29686H1223.46M1257.02 4.29686L1259.22 5.26486L1260.33 5.75086L1265.94 8.21486M1182.34 0.505859H1149.32M1182.34 0.505859L1189.89 4.29686M1223.46 4.29686H1189.89M1223.46 4.29686L1225.52 5.26486L1231.81 8.21486H1265.94M1149.32 0.505859H1116.29M1149.32 0.505859L1156.33 4.29686M1189.89 4.29686H1156.33M1189.89 4.29686L1197.69 8.21386M1116.29 0.505859H1083.27M1116.29 0.505859L1122.76 4.29686M1156.33 4.29686H1122.76M1156.33 4.29686L1158.12 5.26386L1159.02 5.74986L1163.57 8.21386M1083.27 0.505859H1050.24M1083.27 0.505859L1089.2 4.29686M1122.76 4.29686H1089.2M1122.76 4.29686L1129.45 8.21386M1050.24 0.505859H1017.22M1050.24 0.505859L1055.64 4.29686M1089.2 4.29686H1055.64M1089.2 4.29686L1090.71 5.26486L1091.48 5.75086L1095.33 8.21486M1017.22 0.505859H984.195M1017.22 0.505859L1018.42 1.44286L1020.23 2.85986L1022.07 4.29686M1055.64 4.29686H1022.07M1055.64 4.29686L1056.32 4.77886L1057.01 5.26386L1061.21 8.21386M984.195 0.505859H951.171M984.195 0.505859L985.26 1.44286L988.509 4.29686M1022.07 4.29686H988.509M1022.07 4.29686L1023.31 5.26386L1023.93 5.74986L1027.09 8.21386M951.171 0.505859H918.146M951.171 0.505859L954.946 4.29686M988.509 4.29686H954.946M988.509 4.29686L992.967 8.21386M918.146 0.505859H885.122M918.146 0.505859L919.347 1.91286L920.564 3.33686L920.972 3.81686L921.383 4.29686M954.946 4.29686H921.383M954.946 4.29686L955.427 4.77986L955.909 5.26486L956.394 5.75086L958.847 8.21486M885.122 0.505859H852.097M885.122 0.505859L886.123 1.91286L886.459 2.38586L886.797 2.85986L887.819 4.29686M921.383 4.29686H887.819M921.383 4.29686L922.208 5.26386L922.623 5.74986L923.04 6.23986L924.726 8.21386M852.097 0.505859H819.073M852.097 0.505859L854.255 4.29686M887.819 4.29686H854.255M887.819 4.29686L888.506 5.26386L889.9 7.22186L890.251 7.71686L890.605 8.21386M819.073 0.505859L819.273 0.972858L819.472 1.44286L820.486 3.81686L820.691 4.29686M819.073 0.505859H786.049M854.255 4.29686H820.691M854.255 4.29686L854.53 4.77986L854.805 5.26486L855.082 5.75086L856.483 8.21486M820.691 4.29686H787.128M820.691 4.29686L822.362 8.21486M786.049 0.505859H753.024M786.049 0.505859L787.128 4.29686M753.024 0.505859H720M753.024 0.505859L753.225 1.91286L753.564 4.29686M787.128 4.29686H753.564M787.128 4.29686L787.265 4.77886L787.402 5.26386L787.541 5.74986L788.242 8.21386M720 0.505859H686.976M720 0.505859V4.29686M753.564 4.29686H720M753.564 4.29686L754.121 8.21386M686.976 0.505859H653.951M686.976 0.505859L686.776 1.91286L686.436 4.29686M720 4.29686H686.436M720 4.29686V8.21486M653.951 0.505859H620.927M653.951 0.505859L652.873 4.29686M686.436 4.29686H652.873M686.436 4.29686L685.879 8.21386M620.927 0.505859L620.727 0.972858L620.528 1.44286L619.514 3.81686L619.309 4.29686M620.927 0.505859H587.903M652.873 4.29686H619.309M652.873 4.29686L652.735 4.77886L652.598 5.26386L652.459 5.74986L652.04 7.22186L651.758 8.21386M619.309 4.29686H585.745M619.309 4.29686L617.638 8.21386M587.903 0.505859H554.878M587.903 0.505859L586.019 3.81586L585.745 4.29686M554.878 0.505859H521.854M554.878 0.505859L553.877 1.91286L553.541 2.38586L552.864 3.33686L552.523 3.81686L552.181 4.29686M585.745 4.29686H552.181M585.745 4.29686L585.47 4.77986L585.195 5.26486L584.918 5.75086L583.516 8.21386M521.854 0.505859H488.829M521.854 0.505859L520.653 1.91286L519.436 3.33686L519.028 3.81686L518.617 4.29686M552.181 4.29686H518.617M552.181 4.29686L551.494 5.26486L550.1 7.22286L549.395 8.21486M488.829 0.505859H455.805M488.829 0.505859L485.054 4.29686M518.617 4.29686H485.054M518.617 4.29686L517.792 5.26386L517.377 5.74986L516.96 6.23986L515.274 8.21386M455.805 0.505859H422.78M455.805 0.505859L454.74 1.44286L451.491 4.29686M485.054 4.29686L484.573 4.77886L481.153 8.21386M485.054 4.29686H451.491M422.78 0.505859H389.756M422.78 0.505859L417.927 4.29686M451.491 4.29686H417.927M451.491 4.29686L450.941 4.77986L447.033 8.21386M389.756 0.505859H356.732M389.756 0.505859L384.363 4.29686M417.927 4.29686H384.363M417.927 4.29686L416.688 5.26486L416.065 5.75086L412.912 8.21386M356.732 0.505859H323.707M356.732 0.505859L350.799 4.29686M384.363 4.29686H350.799M384.363 4.29686L383.676 4.77886L382.987 5.26386L378.791 8.21386M323.707 0.505859H290.683M323.707 0.505859L317.236 4.29686M350.799 4.29686H317.236M350.799 4.29686L349.286 5.26386L348.524 5.74986L344.669 8.21386M290.683 0.505859H257.659M290.683 0.505859L283.672 4.29686M317.236 4.29686H283.672M317.236 4.29686L316.411 4.77986L310.548 8.21386M257.659 0.505859H224.635M257.659 0.505859L250.108 4.29686M283.672 4.29686H250.108M283.672 4.29686L281.883 5.26486L280.983 5.75086L276.427 8.21486M224.635 0.505859H191.61M224.635 0.505859L216.544 4.29686M250.108 4.29686H216.544M250.108 4.29686L242.307 8.21386M191.61 0.505859H158.586M191.61 0.505859L182.981 4.29686M216.544 4.29686H182.981M216.544 4.29686L214.481 5.26386L208.186 8.21386M158.586 0.505859H125.562M158.586 0.505859L149.417 4.29686M182.981 4.29686H149.417M182.981 4.29686L180.78 5.26486L179.671 5.75086L174.065 8.21486M125.562 0.505859H92.537M125.562 0.505859L115.853 4.29686M149.417 4.29686H115.853M149.417 4.29686L139.944 8.21486M92.537 0.505859H59.513M92.537 0.505859L82.29 4.29686M115.853 4.29686H82.29M115.853 4.29686L105.823 8.21386M59.513 0.505859H26.488M59.513 0.505859L48.726 4.29686M82.29 4.29686H48.726M82.29 4.29686L71.702 8.21386M26.488 0.505859L22.368 0.506859L18.288 0.514862L14.295 0.53886L10.427 0.583858L6.726 0.65786L3.232 0.76786L-0.0120001 0.922859L-3.024 1.11986L-5.608 1.39186L-7.961 1.70686L-8.608 1.81686V4.29686M26.488 0.505859L15.162 4.29686M48.726 4.29686H15.162M48.726 4.29686L45.974 5.26386L37.58 8.21386M-8.608 4.29686H15.162M-8.608 4.29686V8.21386M71.702 8.21386H105.823M71.702 8.21386H37.58M105.823 8.21386L95.453 12.2629M105.823 8.21386L139.944 8.21486M208.186 8.21386H242.307M208.186 8.21386L174.065 8.21486M242.307 8.21386L276.427 8.21486M344.669 8.21386L338.333 12.2629M344.669 8.21386H378.791M344.669 8.21386H310.548M378.791 8.21386L375.213 10.7289L373.029 12.2629M378.791 8.21386H412.912M481.153 8.21386L477.121 12.2629M481.153 8.21386H515.274M481.153 8.21386H447.033M515.274 8.21386L513.128 10.7289L511.818 12.2629M515.274 8.21386L549.395 8.21486M617.638 8.21386L617.21 9.21286L616.564 10.7289L616.128 11.7489L615.909 12.2629M617.638 8.21386H651.758M617.638 8.21386H583.516M651.758 8.21386L651.33 9.71586L650.752 11.7489L650.606 12.2629M651.758 8.21386H685.879M754.121 8.21386L754.192 8.71286L754.263 9.21286L754.335 9.71586L754.406 10.2209L754.479 10.7289L754.697 12.2629M754.121 8.21386H788.242M754.121 8.21386L720 8.21486M788.242 8.21386L788.67 9.71586L789.248 11.7489L789.394 12.2629M788.242 8.21386L822.362 8.21486M890.605 8.21386L891.316 9.21286L893.485 12.2629M890.605 8.21386H924.726M890.605 8.21386L856.483 8.21486M924.726 8.21386L926.872 10.7289L928.182 12.2629M924.726 8.21386L958.847 8.21486M1027.09 8.21386L1031.62 11.7489L1032.27 12.2629M1027.09 8.21386H1061.21M1027.09 8.21386H992.967M1061.21 8.21386L1064.79 10.7289L1066.97 12.2629M1061.21 8.21386L1095.33 8.21486M1163.57 8.21386L1171.06 12.2629M1163.57 8.21386H1197.69M1163.57 8.21386H1129.45M1197.69 8.21386L1205.76 12.2629M1197.69 8.21386L1231.81 8.21286L1240.45 12.2629M1300.06 8.21386L1309.85 12.2629M1300.06 8.21386L1265.94 8.21486M1300.06 8.21386H1334.18M1334.18 8.21386L1344.55 12.2629M1334.18 8.21386L1368.3 8.21486M-8.725 39.7519H-8.608M-8.608 39.7519H25.057M-8.608 39.7519V44.9479M-8.608 39.7519V37.9229M25.057 39.7519L37.871 34.7489M25.057 39.7519L11.752 44.9479M25.057 39.7519H63.665M37.871 34.7489L50.221 29.9259M37.871 34.7489H75.766M11.752 44.9479L-2.073 50.3459M11.752 44.9479H51.099M11.752 44.9479H-8.608M63.665 39.7519L75.767 34.7499M63.665 39.7519L51.099 44.9479M63.665 39.7519H102.273M37.872 34.7489H-0.0249996M-0.0249996 34.7489L13.011 29.9259M-0.0249996 34.7489H-8.608M-0.0249996 34.7489L-8.608 37.9229M-8.608 34.7489V37.9229M-8.608 34.7489V29.9269M37.718 20.7839H73.628M37.718 20.7839L49.435 16.4499M37.718 20.7839H1.81M73.628 20.7839L84.729 16.4499M73.628 20.7839L62.134 25.2739M73.628 20.7839H109.539M49.435 16.4499H84.729M49.435 16.4499L60.758 12.2619M49.435 16.4499H14.142M1.81 20.7839L14.143 16.4509M1.81 20.7839H-8.608M1.81 20.7839L-8.608 24.4449M37.72 20.7839L25.586 25.2739H62.133M84.729 16.4499H120.021M84.729 16.4499L95.454 12.2619M60.758 12.2619L95.453 12.2629M60.758 12.2619L71.702 8.21186M14.142 16.4499L26.06 12.2619M14.142 16.4499H-8.608M120.021 16.4499L109.538 20.7849M120.021 16.4499L155.314 16.4509M120.021 16.4499L130.15 12.2629M-8.977 118.732H-8.607M-8.607 118.732H22.175M-8.607 118.732L-8.608 110.437M-8.607 118.732L-8.608 127.441M22.175 118.732L38.699 110.437M22.175 118.732L4.83 127.441M22.175 118.732H72.02M38.699 110.437L54.46 102.524M38.699 110.437H87.364M38.699 110.437H-8.608M4.83 127.441H55.914M4.83 127.441H-8.608M4.83 127.441L-8.608 134.187M72.02 118.732L87.364 110.437M72.02 118.732L55.914 127.441M72.02 118.732H121.865M54.46 102.524H6.921M54.46 102.524L69.506 94.9699M54.46 102.524H101.998M87.364 110.437L101.998 102.524M87.364 110.437H136.029M-8.608 110.437V109.801M6.921 102.524L23.043 94.9699M6.921 102.524H-8.608M6.921 102.524L-8.608 109.801M23.043 94.9699L38.452 87.7489M23.043 94.9699H69.506M23.043 94.9699H-8.607M-8.608 102.524V109.801M-8.608 102.524L-8.607 94.9699M38.452 87.7489H83.888M38.452 87.7489L53.193 80.8409M38.452 87.7489H-6.985M83.888 87.7489L97.648 80.8409M83.888 87.7489L69.506 94.9699M83.888 87.7489H129.325M53.193 80.8409H97.648M53.193 80.8409H8.74M53.193 80.8409L67.312 74.2259M-6.985 87.7489L8.74 80.8409M-6.985 87.7489H-8.608M-6.985 87.7489L-8.608 88.4619M97.648 80.8409L110.824 74.2259M97.648 80.8409H142.1M69.506 94.9699H115.97M129.325 87.7489L142.1 80.8409M129.325 87.7489L115.97 94.9699M129.325 87.7489H174.761M8.74 80.8409L23.799 74.2259M8.74 80.8409H-8.608M67.312 74.2259H110.824M67.312 74.2259H23.799M67.312 74.2259L80.844 67.8849M110.824 74.2259L123.455 67.8849M110.824 74.2259H154.337M142.1 80.8409L154.337 74.2259M142.1 80.8409H186.555M93.826 61.8009H135.571M93.826 61.8009L106.292 55.9599M93.826 61.8009H52.082M106.292 55.9599H147.207M106.292 55.9599H65.379M106.292 55.9599L118.273 50.3459M52.082 61.8009H10.339M52.082 61.8009L65.379 55.9599M52.082 61.8009L38.235 67.8849M93.827 61.8009L80.844 67.8849M80.844 67.8849H123.455M80.844 67.8849H38.235M135.572 61.8009L147.207 55.9599M135.572 61.8009L123.455 67.8849M135.572 61.8009H177.317M147.207 55.9599L158.388 50.3459M147.207 55.9599H188.121M123.455 67.8849H166.065M177.317 61.8009L188.121 55.9599M177.317 61.8009L166.065 67.8849M177.317 61.8009H219.062M65.379 55.9599H24.467M65.379 55.9599L78.157 50.3459M118.273 50.3459H158.388M118.273 50.3459H78.157M118.273 50.3459L129.793 44.9479M158.388 50.3459L169.14 44.9479M158.388 50.3459H198.503M188.121 55.9599L198.503 50.3459M188.121 55.9599H229.035M140.881 39.7519H179.489M140.881 39.7519L151.559 34.7489M140.881 39.7519H102.273M140.881 39.7519L129.793 44.9479M179.489 39.7519L189.455 34.7489M179.489 39.7519L169.14 44.9479M179.489 39.7519H218.096M151.559 34.7489H189.455M151.559 34.7489H113.663M151.559 34.7489L161.852 29.9259M102.273 39.7519L113.663 34.7489M102.273 39.7519L90.446 44.9469L129.793 44.9479M129.793 44.9479H169.14M189.455 34.7489L199.061 29.9259M189.455 34.7489H227.351M169.14 44.9479H208.487M218.096 39.7519L227.351 34.7489M218.096 39.7519L208.487 44.9479M218.096 39.7519H256.704M113.663 34.7489L75.767 34.7499M113.663 34.7489L124.642 29.9259M161.852 29.9259H199.061M161.852 29.9259H124.642M161.852 29.9259L171.777 25.2749M199.061 29.9259H236.27M227.351 34.7489L236.27 29.9259M227.351 34.7489H265.248M217.266 20.7859H181.356L190.607 16.4509M190.607 16.4509H225.899M190.607 16.4509L199.545 12.2629M190.607 16.4509H155.314M171.777 25.2749L181.356 20.7849H145.447H109.538M171.777 25.2749L135.229 25.2739M217.266 20.7849L225.899 16.4509M217.266 20.7849L208.325 25.2749M217.266 20.7849H253.176M225.899 16.4509H261.193M225.899 16.4509L234.242 12.2629M199.545 12.2629H234.241M199.545 12.2629L208.185 8.21286M199.545 12.2629H164.846M155.314 16.4509L145.446 20.7849L135.228 25.2739M155.314 16.4509L164.846 12.2629M16.929 262.56L40.186 246.213M16.929 262.56L-7.975 280.065M16.929 262.56H87.236M16.929 262.56H-8.608M40.186 246.213L61.953 230.914M40.186 246.213H108.167M40.186 246.213H-8.608M-7.975 280.065H64.822M-7.975 280.065H-8.608M-7.975 280.065L-8.608 280.509M87.236 262.56L108.167 246.213M87.236 262.56L64.822 280.065M87.236 262.56H157.543M-8.608 262.56V280.065M-8.608 262.56V246.213M61.953 230.914L82.37 216.563M61.953 230.914H127.758M61.953 230.914H-3.852L18.607 216.563M108.167 246.213L127.758 230.914M108.167 246.213H176.148M-8.608 246.213V233.953M39.714 203.076H101.558M39.714 203.076L59.587 190.377M39.714 203.076L18.607 216.563M39.714 203.076H-8.608M101.558 203.076L119.624 190.377M101.558 203.076L82.37 216.563M101.558 203.076H163.402M59.587 190.377H119.624M59.587 190.377H-0.45M59.587 190.377L78.333 178.399M18.607 216.563H82.37M18.607 216.563H-8.608M-8.608 203.076V216.563M-8.608 203.076V195.155M119.624 190.377L136.666 178.399M119.624 190.377H179.662M82.37 216.563H146.133M163.402 203.076L179.662 190.377M163.402 203.076L146.133 216.563M163.402 203.076H225.247M-0.45 190.377L19.999 178.399M-0.45 190.377H-8.608M-0.45 190.377L-8.608 195.155M78.333 178.399H136.666M78.333 178.399H19.999M78.333 178.399L96.043 167.083M136.666 178.399L152.766 167.083M136.666 178.399H195M179.662 190.377L195 178.399M179.662 190.377H239.7M112.802 156.373H168.002M112.802 156.373L128.685 146.225M112.802 156.373H57.602M112.802 156.373L96.043 167.083M168.002 156.373L182.441 146.225M168.002 156.373L152.766 167.083M168.002 156.373H223.202M128.685 146.225H182.441M128.685 146.225H74.929M128.685 146.225L143.757 136.593M57.602 156.373H2.403M57.602 156.373L74.929 146.225M57.602 156.373L39.32 167.083M96.043 167.083H152.766M96.043 167.083H39.32M182.441 146.225L196.143 136.593M182.441 146.225H236.196M152.766 167.083H209.49M223.202 156.373L236.196 146.225M223.202 156.373L209.49 167.083M223.202 156.373H278.402M74.929 146.225H21.172M74.929 146.225L91.372 136.593M143.757 136.593H196.143M143.757 136.593H91.372M143.757 136.593L158.081 127.441M196.143 136.593L209.164 127.441M196.143 136.593H248.529M236.196 146.225L248.529 136.593M236.196 146.225H289.952M171.709 118.732H221.554M171.709 118.732L184.693 110.437M171.709 118.732H121.865M171.709 118.732L158.081 127.441M221.554 118.732L233.357 110.437M221.554 118.732L209.164 127.441M221.554 118.732H271.399M184.693 110.437H233.357M184.693 110.437H136.029M184.693 110.437L197.075 102.524M121.865 118.732L136.029 110.437M121.865 118.732L106.997 127.441M158.081 127.441H209.164M158.081 127.441H106.997M233.357 110.437L244.614 102.524M233.357 110.437H282.021M209.164 127.441H260.248M271.399 118.732L282.021 110.437M271.399 118.732L260.248 127.441M271.399 118.732H321.243M136.029 110.437L149.537 102.524M197.075 102.524H244.614M197.075 102.524H149.537M197.075 102.524L208.898 94.9699M244.614 102.524L255.362 94.9699M244.614 102.524H292.153M282.021 110.437L292.153 102.524M282.021 110.437H330.685M220.198 87.7489H265.634M220.198 87.7489L231.009 80.8409M220.198 87.7489H174.761M220.198 87.7489L208.898 94.9699M265.634 87.7489L275.463 80.8409M265.634 87.7489L255.362 94.9699M265.634 87.7489H311.07M231.009 80.8409H275.463M231.009 80.8409H186.555M231.009 80.8409L241.362 74.2259M174.761 87.7489L186.555 80.8409M174.761 87.7489L162.434 94.9699M208.898 94.9699H255.362M208.898 94.9699H162.434M275.463 80.8409L284.875 74.2259M275.463 80.8409H319.916M255.362 94.9699H301.826M311.07 87.7489L319.916 80.8409M311.07 87.7489L301.826 94.9699M311.07 87.7489H356.508M186.555 80.8409L197.849 74.2259M241.362 74.2259H284.875M241.362 74.2259H197.849M241.362 74.2259L251.286 67.8849M284.875 74.2259L293.897 67.8849M284.875 74.2259H328.387M319.916 80.8409L328.387 74.2259M319.916 80.8409H364.37M260.806 61.8009H302.551M260.806 61.8009L269.948 55.9599M260.806 61.8009H219.062M260.806 61.8009L251.286 67.8849M302.551 61.8009L303.609 61.0579L310.862 55.9599M302.551 61.8009L293.897 67.8849M302.551 61.8009H344.297M269.948 55.9599H310.862M269.948 55.9599H229.035M269.948 55.9599L278.733 50.3459M219.062 61.8009L229.035 55.9599M219.062 61.8009L208.675 67.8849M251.286 67.8849H293.897M251.286 67.8849H208.675M310.862 55.9599L318.848 50.3459M310.862 55.9599H351.776M293.897 67.8849H336.506M344.297 61.8009L351.776 55.9599M344.297 61.8009L336.506 67.8849M344.297 61.8009H386.041M229.035 55.9599L238.618 50.3459M278.733 50.3459H318.848M278.733 50.3459H238.618M278.733 50.3459L287.181 44.9479M318.848 50.3459L325.585 45.6109L326.528 44.9479M318.848 50.3459H358.964M351.776 55.9599L358.964 50.3459M351.776 55.9599H392.69M295.312 39.7519H333.921M295.312 39.7519L303.144 34.7489M295.312 39.7519H256.704M295.312 39.7519L287.181 44.9479M333.921 39.7519L341.04 34.7489M333.921 39.7519L331.182 41.6779L326.528 44.9479M333.921 39.7519H372.529M303.144 34.7489H341.04M303.144 34.7489H265.248M303.144 34.7489L310.691 29.9259M256.704 39.7519L264.197 35.3629L265.248 34.7489M256.704 39.7519L247.834 44.9469M287.181 44.9479H326.528M287.181 44.9479L247.834 44.9469M341.04 34.7489L347.901 29.9259M341.04 34.7489H378.936M326.528 44.9479H365.875M372.529 39.7519L378.936 34.7489M372.529 39.7519L370.888 41.0319L365.875 44.9479M372.529 39.7519H411.136M265.248 34.7489L273.481 29.9259M310.691 29.9259H347.901M310.691 29.9259H273.481M310.691 29.9259L317.97 25.2749M347.901 29.9259L354.518 25.2749M347.901 29.9259H385.111M378.936 34.7489L385.111 29.9259M378.936 34.7489H416.832M360.904 20.7859H324.994L331.778 16.4509M331.778 16.4509H367.072M331.778 16.4509L338.333 12.2629M331.778 16.4509H296.485M289.086 20.7849H324.994L317.97 25.2749M317.97 25.2749H354.518M317.97 25.2749L281.422 25.2739L273.481 29.9259M360.904 20.7849L365.55 17.5209L366.312 16.9839L367.072 16.4509M360.904 20.7849L354.518 25.2749M360.904 20.7849H396.814M367.072 16.4509H402.364M367.072 16.4509L373.029 12.2629M354.518 25.2749L391.066 25.2739M396.814 20.7849L402.364 16.4509M396.814 20.7849L391.066 25.2739M396.814 20.7849H432.724M338.333 12.2629H373.029M338.333 12.2629H303.635M296.485 16.4509H261.192M296.485 16.4509L289.085 20.7849M296.485 16.4509L303.635 12.2629M402.364 16.4509H437.657M402.364 16.4509L407.727 12.2629M373.029 12.2629H407.727M42.403 448.771H139.203M42.403 448.771L72.883 418.166M42.403 448.771L8.909 482.403M42.403 448.771L-8.607 448.772M139.203 448.771L165.328 418.166M139.203 448.771L110.494 482.403M139.203 448.771H236.002M72.883 418.166H165.328M72.883 418.166L100.739 390.195M72.883 418.166H-8.607M8.909 482.403H110.494M8.909 482.403L-8.607 499.993M8.909 482.403H-8.608M-8.607 448.772L-8.608 482.403M-8.607 448.772V418.166M165.328 418.166L189.205 390.195M165.328 418.166H257.774M110.494 482.403L78.799 519.532M110.494 482.403H212.079M236.002 448.771L257.774 418.166M236.002 448.771L212.079 482.403M236.002 448.771H332.802M100.739 390.195H189.205M100.739 390.195H12.273M100.739 390.195L126.296 364.533M-8.607 418.166V408.541M189.205 390.195L211.111 364.533M189.205 390.195H277.671M257.774 418.166L277.671 390.195M257.774 418.166H350.219M149.827 340.905H231.28M149.827 340.905L171.563 319.079M149.827 340.905H68.374M149.827 340.905L126.296 364.533M231.28 340.905L249.911 319.079M231.28 340.905L211.111 364.533M231.28 340.905H312.733M171.563 319.079H249.911M171.563 319.079H93.215M171.563 319.079L191.704 298.856M68.374 340.905L93.215 319.079M68.374 340.905L41.481 364.533M68.374 340.905H-8.608M126.296 364.533H211.111M126.296 364.533H41.481M249.911 319.079L267.175 298.856M249.911 319.079H328.26M211.111 364.533H295.925M312.733 340.905L328.26 319.079M312.733 340.905L295.925 364.533M312.733 340.905H394.186M93.215 319.079H14.867M93.215 319.079L116.233 298.856M191.704 298.856H267.175M191.704 298.856H116.233M191.704 298.856L210.417 280.065M267.175 298.856L283.215 280.065M267.175 298.856H342.646M328.26 319.079L342.646 298.856M328.26 319.079H406.608M227.851 262.56H298.157M227.851 262.56L244.13 246.213M227.851 262.56H157.543M227.851 262.56L210.417 280.065M298.157 262.56L312.112 246.213M298.157 262.56L283.215 280.065M298.157 262.56H368.464M244.13 246.213H312.112M244.13 246.213H176.148M244.13 246.213L259.367 230.914M157.543 262.56L176.148 246.213M157.543 262.56L137.619 280.065M210.417 280.065H283.215M210.417 280.065H137.619M312.112 246.213L325.172 230.914M312.112 246.213H380.093M283.215 280.065H356.013M368.464 262.56L380.093 246.213M368.464 262.56L356.013 280.065M368.464 262.56H438.772M176.148 246.213L193.563 230.914M259.367 230.914H325.172M259.367 230.914H193.563M259.367 230.914L273.659 216.563M325.172 230.914L337.422 216.563M325.172 230.914H390.977M380.093 246.213L390.977 230.914M380.093 246.213H448.075M287.09 203.076H348.935M287.09 203.076L299.738 190.377M287.09 203.076H225.247M287.09 203.076L273.659 216.563M348.935 203.076L359.775 190.377M348.935 203.076L337.422 216.563M348.935 203.076H410.779M299.738 190.377H359.775M299.738 190.377H239.7M299.738 190.377L311.666 178.399M225.247 203.076L239.7 190.377M225.247 203.076L209.896 216.563M273.659 216.563H337.422M273.659 216.563H209.896M359.775 190.377L370 178.399M359.775 190.377H419.812M337.422 216.563H401.185M410.779 203.076L419.812 190.377M410.779 203.076L401.185 216.563M410.779 203.076H472.623M239.7 190.377L253.333 178.399M311.666 178.399H370M311.666 178.399H253.333M311.666 178.399L322.936 167.083M370 178.399L379.66 167.083M370 178.399H428.333M419.812 190.377L428.333 178.399M419.812 190.377H479.85M333.601 156.373H388.802M333.601 156.373L343.708 146.225M333.601 156.373H278.402M333.601 156.373L322.936 167.083M388.802 156.373L397.464 146.225M388.802 156.373L379.66 167.083M388.802 156.373H444.001M343.708 146.225H397.464M343.708 146.225H289.952M343.708 146.225L353.3 136.593M278.402 156.373L289.952 146.225M278.402 156.373L266.213 167.083M322.936 167.083H379.66M322.936 167.083H266.213M397.464 146.225L405.686 136.593M397.464 146.225H451.22M379.66 167.083H436.383M444.001 156.373L451.22 146.225M444.001 156.373L436.383 167.083M444.001 156.373H499.201M289.952 146.225L300.915 136.593M353.3 136.593H405.686M353.3 136.593H300.915M353.3 136.593L362.415 127.441M405.686 136.593L413.498 127.441M405.686 136.593H458.072M451.22 146.225L458.072 136.593M451.22 146.225H504.977M371.088 118.732H420.932M371.088 118.732L379.35 110.437M371.088 118.732H321.243M371.088 118.732L362.415 127.441M420.932 118.732L428.014 110.437M420.932 118.732L413.498 127.441M420.932 118.732H470.777M379.35 110.437H428.014M379.35 110.437H330.685M379.35 110.437L387.23 102.524M321.243 118.732L330.685 110.437M321.243 118.732L311.332 127.441M362.415 127.441H413.498M362.415 127.441H311.332M428.014 110.437L434.768 102.524M428.014 110.437H476.678M413.498 127.441H464.582M470.777 118.732L476.678 110.437M470.777 118.732L464.582 127.441M470.777 118.732H520.622M330.685 110.437L339.691 102.524M387.23 102.524H434.768M387.23 102.524H339.691M387.23 102.524L394.753 94.9699M434.768 102.524L441.217 94.9699M434.768 102.524H482.307M476.678 110.437L480.227 105.448L482.307 102.524M476.678 110.437H525.343M401.944 87.7489H447.381M401.944 87.7489L408.824 80.8409M401.944 87.7489H356.508M401.944 87.7489L394.753 94.9699M447.381 87.7489L453.277 80.8409M447.381 87.7489L441.217 94.9699M447.381 87.7489H492.817M408.824 80.8409H453.277M408.824 80.8409H364.37M408.824 80.8409L415.412 74.2259M356.508 87.7489L364.37 80.8409M356.508 87.7489L348.289 94.9699M394.753 94.9699H441.217M394.753 94.9699H348.289M453.277 80.8409L458.925 74.2259M453.277 80.8409H497.731M441.217 94.9699H487.681M492.817 87.7489L497.731 80.8409M492.817 87.7489L491.554 89.5239L487.681 94.9699M492.817 87.7489H538.253M364.37 80.8409L371.899 74.2259M415.412 74.2259H458.925M415.412 74.2259H371.899M415.412 74.2259L421.727 67.8849M458.925 74.2259L461.659 71.0219L464.338 67.8849M458.925 74.2259H502.437M497.731 80.8409L502.437 74.2259M497.731 80.8409H542.185M427.786 61.8009H469.531M427.786 61.8009L433.603 55.9599M427.786 61.8009H386.041M427.786 61.8009L421.727 67.8849M469.531 61.8009L468.893 62.5479L464.338 67.8849M469.531 61.8009L474.517 55.9599M469.531 61.8009H511.276M433.603 55.9599H474.517M433.603 55.9599H392.69M433.603 55.9599L439.194 50.3459M386.041 61.8009L392.69 55.9599M386.041 61.8009L379.117 67.8849M421.727 67.8849H464.338M421.727 67.8849H379.117M464.338 67.8849H506.948M474.517 55.9599L479.309 50.3459M474.517 55.9599H515.431M511.276 61.8009L515.431 55.9599M511.276 61.8009L506.948 67.8849M511.276 61.8009H553.021M392.69 55.9599L399.079 50.3459M439.194 50.3459H479.309M439.194 50.3459H399.079M439.194 50.3459L444.57 44.9479M479.309 50.3459L483.918 44.9469M479.309 50.3459H519.424M515.431 55.9599L519.424 50.3459M515.431 55.9599H556.345M449.744 39.7519H488.352M449.744 39.7519L454.728 34.7489M449.744 39.7519H411.136M449.744 39.7519L444.57 44.9479M488.352 39.7519L492.624 34.7489M488.352 39.7519L486.709 41.6779L485.6 42.9769L483.918 44.9469M488.352 39.7519H526.96M454.728 34.7489H492.624M454.728 34.7489H416.832M454.728 34.7489L459.53 29.9259M411.136 39.7519L416.832 34.7489M411.136 39.7519L405.223 44.9469M444.57 44.9479L483.918 44.9469M444.57 44.9479L405.223 44.9469M492.624 34.7489L494.186 32.9189L495.215 31.7129L496.741 29.9259M492.624 34.7489H530.52M483.918 44.9469L523.265 44.9479M526.96 39.7519L527.862 38.4829L530.52 34.7489M526.96 39.7519L526.506 40.3909L526.049 41.0319L524.667 42.9769L524.201 43.6299L523.265 44.9479M526.96 39.7519H565.568M416.832 34.7489L422.321 29.9259M459.53 29.9259H496.741M459.53 29.9259H422.321M459.53 29.9259L463.02 26.4209L464.163 25.2749M496.741 29.9259L498.744 27.5789L500.711 25.2739M496.741 29.9259H533.951M530.52 34.7489L530.956 34.1359L531.389 33.5259L533.105 31.1139L533.951 29.9259M530.52 34.7489H568.416M504.542 20.7859H468.633L471.885 17.5209L472.95 16.4509M472.95 16.4509H508.243M472.95 16.4509L477.121 12.2629M472.95 16.4509H437.657M432.724 20.7849H468.633L464.73 24.7049L464.163 25.2749M432.724 20.7849L437.657 16.4509M432.724 20.7849L427.614 25.2739M464.163 25.2749L500.711 25.2739M464.163 25.2749L427.614 25.2739M504.542 20.7849L507.33 17.5209L507.787 16.9839L508.243 16.4509M504.542 20.7849L502.643 23.0099L500.711 25.2739M504.542 20.7849H540.452M508.243 16.4509H543.536M508.243 16.4509L511.818 12.2629M500.711 25.2739H537.259M540.452 20.7849L543.536 16.4509M540.452 20.7849L537.259 25.2739M540.452 20.7849H576.362M477.121 12.2629H511.818M477.121 12.2629H442.424M437.657 16.4509L441.248 13.2969L442.424 12.2629M543.536 16.4509H578.828M543.536 16.4509L545.779 13.2969L546.515 12.2629M511.818 12.2629H546.515M429.601 448.771H526.401M429.601 448.771L442.664 418.166M429.601 448.771H332.802M429.601 448.771L415.247 482.403M526.401 448.771L535.11 418.166M526.401 448.771L516.832 482.403M526.401 448.771H623.201M442.664 418.166H535.11M442.664 418.166H350.219M442.664 418.166L454.602 390.195M332.802 448.771L350.219 418.166M332.802 448.771L313.662 482.403M415.247 482.403H516.832M415.247 482.403L399.4 519.532M415.247 482.403H313.662M535.11 418.166L543.068 390.195M535.11 418.166H627.555M516.832 482.403L506.267 519.532M516.832 482.403H618.415M623.201 448.771L627.555 418.166M623.201 448.771L618.415 482.403M623.201 448.771H720M350.219 418.166L366.137 390.195M454.602 390.195H543.068M454.602 390.195H366.137M454.602 390.195L465.555 364.533M543.068 390.195L550.37 364.533M543.068 390.195H631.534M627.555 418.166L631.534 390.195M627.555 418.166H720M475.64 340.905H557.093M475.64 340.905L484.956 319.079M475.64 340.905H394.186M475.64 340.905L465.555 364.533M557.093 340.905L563.304 319.079M557.093 340.905L550.37 364.533M557.093 340.905H638.547M484.956 319.079H563.304M484.956 319.079H406.608M484.956 319.079L493.587 298.856M394.186 340.905L406.608 319.079M394.186 340.905L380.741 364.533M465.555 364.533H550.37M465.555 364.533H380.741M563.304 319.079L569.058 298.856M563.304 319.079H641.652M550.37 364.533H635.185M638.547 340.905L641.652 319.079M638.547 340.905L635.185 364.533M638.547 340.905H720M406.608 319.079L418.117 298.856M493.587 298.856H569.058M493.587 298.856H418.117M493.587 298.856L501.607 280.065M569.058 298.856L574.405 280.065M569.058 298.856H644.529M641.652 319.079L644.529 298.856M641.652 319.079H720M509.079 262.56H579.386M509.079 262.56L516.056 246.213M509.079 262.56H438.772M509.079 262.56L501.607 280.065M579.386 262.56L584.037 246.213M579.386 262.56L574.405 280.065M579.386 262.56H649.693M516.056 246.213H584.037M516.056 246.213H448.075M516.056 246.213L522.586 230.914M438.772 262.56L448.075 246.213M438.772 262.56L428.81 280.065M501.607 280.065H574.405M501.607 280.065H428.81M584.037 246.213L588.391 230.914M584.037 246.213H652.019M574.405 280.065H647.202M649.693 262.56L652.019 246.213M649.693 262.56L647.202 280.065M649.693 262.56H720M448.075 246.213L456.781 230.914M522.586 230.914H588.391M522.586 230.914H456.781M522.586 230.914L528.711 216.563M588.391 230.914L592.474 216.563M588.391 230.914H654.195M652.019 246.213L654.195 230.914M652.019 246.213H720M534.468 203.076H596.311M534.468 203.076L539.887 190.377M534.468 203.076H472.623M534.468 203.076L528.711 216.563M596.311 203.076L599.925 190.377M596.311 203.076L592.474 216.563M596.311 203.076H658.156M539.887 190.377H599.925M539.887 190.377H479.85M539.887 190.377L545 178.399M472.623 203.076L479.85 190.377M472.623 203.076L464.948 216.563M528.711 216.563H592.474M528.711 216.563H464.948M599.925 190.377L603.333 178.399M599.925 190.377H659.963M592.474 216.563H656.237M658.156 203.076L659.963 190.377M658.156 203.076L656.237 216.563M658.156 203.076H720M479.85 190.377L486.666 178.399M545 178.399H603.333M545 178.399H486.666M545 178.399L549.83 167.083M603.333 178.399L606.554 167.083M603.333 178.399H661.667M659.963 190.377L661.667 178.399M659.963 190.377H720M554.4 156.373H609.601M554.4 156.373L558.732 146.225M554.4 156.373H499.201M554.4 156.373L549.83 167.083M609.601 156.373L612.488 146.225M609.601 156.373L606.554 167.083M609.601 156.373H664.8M558.732 146.225H612.488M558.732 146.225H504.977M558.732 146.225L562.843 136.593M499.201 156.373L504.977 146.225M499.201 156.373L493.106 167.083M549.83 167.083H606.554M549.83 167.083H493.106M612.488 146.225L615.229 136.593M612.488 146.225H666.244M606.554 167.083H663.276M664.8 156.373L666.244 146.225M664.8 156.373L663.276 167.083M664.8 156.373H720M504.977 146.225L510.457 136.593M562.843 136.593H615.229M562.843 136.593H510.457M562.843 136.593L566.75 127.441M615.229 136.593L617.833 127.441M615.229 136.593H667.615M666.244 146.225L667.615 136.593M666.244 146.225H720M570.466 118.732H620.311M570.466 118.732L574.007 110.437M570.466 118.732H520.622M570.466 118.732L566.75 127.441M620.311 118.732L622.672 110.437M620.311 118.732L617.833 127.441M620.311 118.732H670.156M574.007 110.437H622.672M574.007 110.437H525.343M574.007 110.437L575.292 107.426L577.384 102.524M520.622 118.732L525.343 110.437M520.622 118.732L515.666 127.441M566.75 127.441H617.833M566.75 127.441H515.666M622.672 110.437L624.923 102.524M622.672 110.437H671.336M617.833 127.441H668.916M670.156 118.732L671.336 110.437M670.156 118.732L668.916 127.441M670.156 118.732H720M525.343 110.437L529.846 102.524M577.384 102.524H624.923M577.384 102.524H529.846M577.384 102.524L580.608 94.9699M624.923 102.524L627.072 94.9699M624.923 102.524H672.461M671.336 110.437L672.461 102.524M671.336 110.437H720M583.69 87.7489H629.127M583.69 87.7489L586.639 80.8409M583.69 87.7489H538.253M583.69 87.7489L581.392 93.1349L580.608 94.9699M629.127 87.7489L629.874 85.1229L631.092 80.8409M629.127 87.7489L627.072 94.9699M629.127 87.7489H674.564M586.639 80.8409L586.998 79.9989L589.462 74.2259M586.639 80.8409H631.092M586.639 80.8409H542.185M538.253 87.7489L542.185 80.8409M538.253 87.7489L537.75 88.6339L536.222 91.3189L534.144 94.9699M580.608 94.9699H627.072M580.608 94.9699H534.144M631.092 80.8409L631.808 78.3269L632.043 77.4979L632.279 76.6739L632.975 74.2259M631.092 80.8409H675.547M627.072 94.9699H673.536M674.564 87.7489L675.547 80.8409M674.564 87.7489L673.536 94.9699M674.564 87.7489H720M589.462 74.2259H632.975M589.462 74.2259H545.95M589.462 74.2259L592.169 67.8849M542.185 80.8409L545.95 74.2259M632.975 74.2259L633.661 71.8169L633.886 71.0219L634.78 67.8849M632.975 74.2259H676.488M675.547 80.8409L675.666 79.9989L676.488 74.2259M675.547 80.8409H720M594.765 61.8009H636.51M594.765 61.8009L596.024 58.8509L596.336 58.1229L596.644 57.3979L596.953 56.6779L597.258 55.9599M594.765 61.8009H553.021M594.765 61.8009L592.169 67.8849M636.51 61.8009L637.763 57.3979L637.969 56.6779L638.172 55.9599M636.51 61.8009L634.78 67.8849M636.51 61.8009H678.255M597.258 55.9599H638.172M597.258 55.9599H556.345M597.258 55.9599L598.767 52.4249L599.064 51.7289L599.655 50.3459M553.021 61.8009L555.526 57.3979L556.345 55.9599M553.021 61.8009L551.739 64.0529L550.437 66.3399L549.558 67.8849M592.169 67.8849H634.78M592.169 67.8849H549.558M638.172 55.9599L639.178 52.4249L639.377 51.7289L639.573 51.0359L639.77 50.3459M638.172 55.9599H679.086M634.78 67.8849H677.389M678.255 61.8009L679.086 55.9599M678.255 61.8009L677.935 64.0529L677.609 66.3399L677.389 67.8849M678.255 61.8009H720M556.345 55.9599L559.539 50.3459M599.655 50.3459H639.77M599.655 50.3459H559.539M599.655 50.3459L601.959 44.9469M639.77 50.3459L641.306 44.9469M639.77 50.3459H679.885M679.086 55.9599L679.885 50.3459M679.086 55.9599H720M604.176 39.7519H642.784M604.176 39.7519L606.312 34.7489M604.176 39.7519H565.568M604.176 39.7519L603.629 41.0319L602.8 42.9769L601.959 44.9469M642.784 39.7519L642.602 40.3909L641.493 44.2869L641.306 44.9469M642.784 39.7519L644.208 34.7489M642.784 39.7519H681.392M606.312 34.7489H644.208M606.312 34.7489H568.416M606.312 34.7489L608.371 29.9259M565.568 39.7519L568.066 35.3629L568.416 34.7489M565.568 39.7519L565.205 40.3909L564.839 41.0319L564.473 41.6779L562.612 44.9469M601.959 44.9469H641.306M601.959 44.9469H562.612M641.306 44.9469L680.653 44.9479M644.208 34.7489L644.729 32.9189L644.9 32.3149L645.072 31.7129L645.58 29.9259M644.208 34.7489H682.104M681.392 39.7519L681.929 35.9819L682.016 35.3629L682.104 34.7489M681.392 39.7519L680.653 44.9479M681.392 39.7519H720M568.416 34.7489L571.161 29.9259M608.371 29.9259H645.58M608.371 29.9259H571.161M608.371 29.9259L608.873 28.7459L609.123 28.1619L609.372 27.5789L609.62 26.9989L609.866 26.4209L610.112 25.8469L610.355 25.2739M645.58 29.9259L645.748 29.3349L645.916 28.7469L646.248 27.5789L646.413 26.9989L646.578 26.4209L646.741 25.8469L646.904 25.2739M645.58 29.9259H682.79M682.104 34.7489L682.79 29.9259M682.104 34.7489H720M648.181 20.7859H612.272L613.665 17.5209L614.121 16.4509M614.121 16.4509H649.414M614.121 16.4509L615.688 12.7789L615.909 12.2629M614.121 16.4509H578.828M576.362 20.7849H612.272L611.56 22.4499L611.322 23.0099L611.082 23.5719L610.355 25.2739M576.362 20.7849L578.828 16.4509M576.362 20.7849L573.807 25.2739M610.355 25.2739H646.904M610.355 25.2739H573.807M648.181 20.7849L648.338 20.2349L648.648 19.1419L648.957 18.0589L649.414 16.4509M648.181 20.7849L647.548 23.0099L647.388 23.5719L647.066 24.7039L646.904 25.2739M648.181 20.7849H684.09M649.414 16.4509L649.566 15.9199L649.716 15.3899L649.866 14.8639L650.015 14.3389L650.459 12.7789L650.606 12.2629M649.414 16.4509H684.707M646.904 25.2739L683.452 25.2749M684.09 20.7849L684.707 16.4509M684.09 20.7849L683.452 25.2749M684.09 20.7849H720M615.909 12.2629H650.606M615.909 12.2629H581.212M578.828 16.4509L580.031 14.3389L580.919 12.7789L581.212 12.2629M650.606 12.2629H685.303M684.707 16.4509L684.782 15.9199L684.858 15.3899L684.933 14.8639L685.303 12.2629M684.707 16.4509H720M816.799 448.771H913.599M816.799 448.771L812.445 418.166M816.799 448.771H720M816.799 448.771L821.585 482.403M913.599 448.771L904.891 418.166M913.599 448.771L923.168 482.403M913.599 448.771H1010.4M812.445 418.166H904.891M812.445 418.166H720M812.445 418.166L808.466 390.195M720 448.771V418.166M720 448.771V482.403M821.585 482.403H923.168M821.585 482.403L826.867 519.532M821.585 482.403H720M904.891 418.166L896.932 390.195M904.891 418.166H997.336M923.168 482.403L933.733 519.532M923.168 482.403H1024.75M1010.4 448.771L997.336 418.166M1010.4 448.771L1024.75 482.403M1010.4 448.771H1107.2M720 418.166V390.195M808.466 390.195H896.932M808.466 390.195H720M808.466 390.195L804.815 364.533M896.932 390.195L889.63 364.533M896.932 390.195H985.398M997.336 418.166L985.398 390.195M997.336 418.166H1089.78M801.453 340.905H882.907M801.453 340.905L798.348 319.079M801.453 340.905H720M801.453 340.905L804.815 364.533M882.907 340.905L876.696 319.079M882.907 340.905L889.63 364.533M882.907 340.905H964.36M798.348 319.079H876.696M798.348 319.079H720M798.348 319.079L795.471 298.856M720 340.905V319.079M720 340.905V364.533M804.815 364.533H889.63M804.815 364.533H720M876.696 319.079L870.942 298.856M876.696 319.079H955.044M889.63 364.533H974.445M964.36 340.905L955.044 319.079M964.36 340.905L974.445 364.533M964.36 340.905H1045.81M720 319.079V298.856M795.471 298.856H870.942M795.471 298.856H720M795.471 298.856L792.798 280.065M870.942 298.856L865.595 280.065M870.942 298.856H946.413M955.044 319.079L946.413 298.856M955.044 319.079H1033.39M790.307 262.56H860.614M790.307 262.56L787.981 246.213M790.307 262.56H720M790.307 262.56L792.798 280.065M860.614 262.56L855.963 246.213M860.614 262.56L865.595 280.065M860.614 262.56H930.921M787.981 246.213H855.963M787.981 246.213H720M787.981 246.213L785.805 230.914M720 262.56V246.213M720 262.56V280.065M792.798 280.065H865.595M792.798 280.065H720M855.963 246.213L851.609 230.914M855.963 246.213H923.944M865.595 280.065H938.393M930.921 262.56L923.944 246.213M930.921 262.56L938.393 280.065M930.921 262.56H1001.23M720 246.213V230.914M785.805 230.914H851.609M785.805 230.914H720M785.805 230.914L783.763 216.563M851.609 230.914L847.526 216.563M851.609 230.914H917.414M923.944 246.213L917.414 230.914M923.944 246.213H991.925M781.844 203.076H843.689M781.844 203.076L780.037 190.377M781.844 203.076H720M781.844 203.076L783.763 216.563M843.689 203.076L840.075 190.377M843.689 203.076L847.526 216.563M843.689 203.076H905.532M780.037 190.377H840.075M780.037 190.377H720M780.037 190.377L778.333 178.399M720 203.076V190.377M720 203.076V216.563M783.763 216.563H847.526M783.763 216.563H720M840.075 190.377L836.667 178.399M840.075 190.377H900.113M847.526 216.563H911.289M905.532 203.076L900.113 190.377M905.532 203.076L911.289 216.563M905.532 203.076H967.377M720 190.377V178.399M778.333 178.399H836.667M778.333 178.399H720M778.333 178.399L776.724 167.083M836.667 178.399L833.446 167.083M836.667 178.399H895M900.113 190.377L895 178.399M900.113 190.377H960.15M775.2 156.373H830.399M775.2 156.373L773.756 146.225M775.2 156.373H720M775.2 156.373L776.724 167.083M830.399 156.373L827.512 146.225M830.399 156.373L833.446 167.083M830.399 156.373H885.6M773.756 146.225H827.512M773.756 146.225H720M773.756 146.225L772.385 136.593M720 156.373V146.225M720 156.373V167.083M776.724 167.083H833.446M776.724 167.083H720M827.512 146.225L824.772 136.593M827.512 146.225H881.268M833.446 167.083H890.17M885.6 156.373L881.268 146.225M885.6 156.373L890.17 167.083M885.6 156.373H940.799M720 146.225V136.593M772.385 136.593H824.772M772.385 136.593H720M772.385 136.593L771.242 128.56L771.084 127.441M824.772 136.593L822.167 127.441M824.772 136.593H877.157M881.268 146.225L877.157 136.593M881.268 146.225H935.023M769.844 118.732H819.689M769.844 118.732L768.664 110.437M769.844 118.732H720M769.844 118.732L771.084 127.441M819.689 118.732L817.328 110.437M819.689 118.732L822.167 127.441M819.689 118.732H869.534M768.664 110.437H817.328M768.664 110.437H720M768.664 110.437L767.539 102.524M720 118.732V110.437M720 118.732V127.441M771.084 127.441H822.167M771.084 127.441H720M817.328 110.437L815.077 102.524M817.328 110.437H865.993M822.167 127.441H873.25M869.534 118.732L865.993 110.437M869.534 118.732L873.25 127.441M869.534 118.732H919.378M720 110.437V102.524M767.539 102.524H815.077M767.539 102.524H720M767.539 102.524L766.464 94.9699M815.077 102.524L812.928 94.9699M815.077 102.524H862.616M865.993 110.437L865.133 108.424L862.616 102.524M865.993 110.437H914.657M765.436 87.7489H810.873M765.436 87.7489L764.453 80.8409M765.436 87.7489H720M765.436 87.7489L766.464 94.9699M810.873 87.7489L809.148 81.6889L808.908 80.8409M810.873 87.7489L812.928 94.9699M810.873 87.7489H856.31M764.453 80.8409L764.334 79.9989L763.512 74.2259M764.453 80.8409H808.908M764.453 80.8409H720M720 87.7489V80.8409M720 87.7489V94.9699M766.464 94.9699H812.928M766.464 94.9699H720M808.908 80.8409L808.192 78.3269L807.957 77.4979L807.721 76.6739L807.025 74.2259M808.908 80.8409H853.361M812.928 94.9699H859.392M856.31 87.7489L853.361 80.8409M856.31 87.7489L858.608 93.1349L859.392 94.9699M856.31 87.7489H901.747M763.512 74.2259H807.025M763.512 74.2259H720M763.512 74.2259L763.283 72.6159L762.832 69.4449L762.611 67.8849M720 80.8409V74.2259M807.025 74.2259L806.339 71.8169L806.114 71.0219L805.221 67.8849M807.025 74.2259H850.538M853.361 80.8409L850.538 74.2259M853.361 80.8409H897.815M761.745 61.8009H803.49M761.745 61.8009L760.914 55.9599M761.745 61.8009H720M761.745 61.8009L762.065 64.0529L762.174 64.8109L762.281 65.5739L762.5 67.1099L762.611 67.8849M803.49 61.8009L802.237 57.3979L801.827 55.9599M803.49 61.8009L805.221 67.8849M803.49 61.8009H845.235M760.914 55.9599H801.827M760.914 55.9599H720M760.914 55.9599L760.115 50.3459M720 61.8009V55.9599M720 61.8009V67.8849M762.611 67.8849H805.221M762.611 67.8849H720M801.827 55.9599L800.822 52.4249L800.623 51.7289L800.427 51.0359L800.23 50.3459M801.827 55.9599H842.742M805.221 67.8849H847.831M845.235 61.8009L843.664 58.1229L843.356 57.3969L843.047 56.6769L842.742 55.9599M845.235 61.8009L847.501 67.1099L847.831 67.8849M845.235 61.8009H886.979M720 55.9599V50.3459M760.115 50.3459H800.23M760.115 50.3459H720M760.115 50.3459L759.347 44.9479M800.23 50.3459L798.694 44.9469M800.23 50.3459H840.345M842.742 55.9599L841.532 53.1249L841.233 52.4249L840.936 51.7289L840.345 50.3459M842.742 55.9599H883.655M758.608 39.7519H797.216M758.608 39.7519L757.896 34.7489M758.608 39.7519H720M758.608 39.7519L759.347 44.9479M797.216 39.7519L797.398 40.3909L798.507 44.2869L798.694 44.9469M797.216 39.7519L795.792 34.7489M797.216 39.7519H835.824M757.896 34.7489H795.792M757.896 34.7489H720M757.896 34.7489L757.21 29.9259M720 39.7519V34.7489M720 39.7519V44.9469M759.347 44.9479L798.694 44.9469M759.347 44.9479L720 44.9469M798.694 44.9469H838.041M795.792 34.7489L795.271 32.9189L795.1 32.3149L794.928 31.7129L794.42 29.9259M795.792 34.7489H833.688M835.824 39.7519L833.688 34.7489M835.824 39.7519L836.371 41.0319L837.2 42.9769L838.041 44.9469M835.824 39.7519H874.432M720 34.7489V29.9269M757.21 29.9259H794.42M757.21 29.9259L720 29.9269M757.21 29.9259L756.548 25.2749M794.42 29.9259L794.252 29.3349L793.752 27.5789L793.587 26.9989L793.422 26.4209L793.259 25.8469L793.096 25.2739M794.42 29.9259H831.63M833.688 34.7489L831.63 29.9259M833.688 34.7489H871.584M791.819 20.7859H755.91L755.293 16.4509M755.293 16.4509L755.218 15.9199L755.142 15.3899L755.067 14.8639L754.697 12.2629M755.293 16.4509H790.585M755.293 16.4509H720M720 20.7849H755.91L756.548 25.2749M720 20.7849V16.4509M720 20.7849V25.2739M756.548 25.2749L793.096 25.2739M756.548 25.2749L720 25.2739M791.819 20.7849L791.662 20.2349L791.351 19.1419L791.197 18.5989L790.89 17.5209L790.738 16.9839L790.585 16.4509M791.819 20.7849L792.452 23.0099L792.612 23.5719L792.934 24.7039L793.096 25.2739M791.819 20.7849H827.728M790.585 16.4509H825.879M790.585 16.4509L790.284 15.3909L790.134 14.8639L789.985 14.3389L789.541 12.7789L789.394 12.2629M793.096 25.2739L829.645 25.2749M827.728 20.7849L826.335 17.5209L825.879 16.4509M827.728 20.7849L828.918 23.5719L829.645 25.2749M827.728 20.7849H863.638M754.697 12.2629H789.394M754.697 12.2629H720M720 16.4509V12.2629M825.879 16.4509H861.172M825.879 16.4509L824.532 13.2969L824.091 12.2629M789.394 12.2629H824.091M1204 448.771H1300.8M1204 448.771L1182.23 418.166M1204 448.771H1107.2M1204 448.771L1227.92 482.403M1300.8 448.771L1274.67 418.166M1300.8 448.771L1329.51 482.403M1300.8 448.771H1397.6M1182.23 418.166H1274.67M1182.23 418.166H1089.78M1182.23 418.166L1162.33 390.195M1107.2 448.771L1089.78 418.166M1107.2 448.771L1126.34 482.403M1227.92 482.403H1329.51M1227.92 482.403L1254.33 519.532M1227.92 482.403H1126.34M1274.67 418.166L1250.8 390.195M1274.67 418.166H1367.12M1329.51 482.403L1361.2 519.532M1329.51 482.403H1431.09M1397.6 448.771L1367.12 418.166M1397.6 448.771L1431.09 482.403M1397.6 448.771H1448.61M1089.78 418.166L1073.86 390.195M1162.33 390.195H1250.8M1162.33 390.195H1073.86M1162.33 390.195L1144.07 364.533M1250.8 390.195L1228.89 364.533M1250.8 390.195H1339.26M1367.12 418.166L1339.26 390.195M1367.12 418.166H1448.61M1127.27 340.905H1208.72M1127.27 340.905L1111.74 319.079M1127.27 340.905H1045.81M1127.27 340.905L1144.07 364.533M1208.72 340.905L1190.09 319.079M1208.72 340.905L1228.89 364.533M1208.72 340.905H1290.17M1111.74 319.079H1190.09M1111.74 319.079H1033.39M1111.74 319.079L1097.35 298.856M1045.81 340.905L1033.39 319.079M1045.81 340.905L1059.26 364.533M1144.07 364.533H1228.89M1144.07 364.533H1059.26M1190.09 319.079L1172.83 298.856M1190.09 319.079H1268.44M1228.89 364.533H1313.7M1290.17 340.905L1268.44 319.079M1290.17 340.905L1313.7 364.533M1290.17 340.905H1371.63M1033.39 319.079L1021.88 298.856M1097.35 298.856H1172.83M1097.35 298.856H1021.88M1097.35 298.856L1083.99 280.065M1172.83 298.856L1156.79 280.065M1172.83 298.856H1248.3M1268.44 319.079L1248.3 298.856M1268.44 319.079H1346.78M1071.54 262.56H1141.84M1071.54 262.56L1059.91 246.213M1071.54 262.56H1001.23M1071.54 262.56L1083.99 280.065M1141.84 262.56L1127.89 246.213M1141.84 262.56L1156.79 280.065M1141.84 262.56H1212.15M1059.91 246.213H1127.89M1059.91 246.213H991.925M1059.91 246.213L1049.02 230.914M1001.23 262.56L991.925 246.213M1001.23 262.56L1011.19 280.065M1083.99 280.065H1156.79M1083.99 280.065H1011.19M1127.89 246.213L1114.83 230.914M1127.89 246.213H1195.87M1156.79 280.065H1229.58M1212.15 262.56L1195.87 246.213M1212.15 262.56L1229.58 280.065M1212.15 262.56H1282.46M991.925 246.213L983.219 230.914M1049.02 230.914H1114.83M1049.02 230.914H983.219M1049.02 230.914L1038.82 216.563M1114.83 230.914L1102.58 216.563M1114.83 230.914H1180.63M1195.87 246.213L1180.63 230.914M1195.87 246.213H1263.85M1029.22 203.076H1091.07M1029.22 203.076L1020.19 190.377M1029.22 203.076H967.377M1029.22 203.076L1038.82 216.563M1091.07 203.076L1080.23 190.377M1091.07 203.076L1102.58 216.563M1091.07 203.076H1152.91M1020.19 190.377H1080.23M1020.19 190.377H960.15M1020.19 190.377L1011.67 178.399M967.377 203.076L960.15 190.377M967.377 203.076L975.052 216.563M1038.82 216.563H1102.58M1038.82 216.563H975.052M1080.23 190.377L1070 178.399M1080.23 190.377H1140.26M1102.58 216.563H1166.34M1152.91 203.076L1140.26 190.377M1152.91 203.076L1166.34 216.563M1152.91 203.076H1214.75M960.15 190.377L953.334 178.399M1011.67 178.399H1070M1011.67 178.399H953.334M1011.67 178.399L1003.62 167.083M1070 178.399L1060.34 167.083M1070 178.399H1128.33M1140.26 190.377L1128.33 178.399M1140.26 190.377H1200.3M995.999 156.373H1051.2M995.999 156.373L988.78 146.225M995.999 156.373H940.799M995.999 156.373L1003.62 167.083M1051.2 156.373L1042.54 146.225M1051.2 156.373L1060.34 167.083M1051.2 156.373H1106.4M988.78 146.225H1042.54M988.78 146.225H935.023M988.78 146.225L981.928 136.593M940.799 156.373L939.326 153.786L935.023 146.225M940.799 156.373L946.894 167.083M1003.62 167.083H1060.34M1003.62 167.083H946.894M1042.54 146.225L1034.31 136.593M1042.54 146.225H1096.29M1060.34 167.083H1117.06M1106.4 156.373L1096.29 146.225M1106.4 156.373L1117.06 167.083M1106.4 156.373H1161.6M935.023 146.225L929.543 136.593M981.928 136.593H1034.31M981.928 136.593H929.543M981.928 136.593L975.418 127.441M1034.31 136.593L1026.5 127.441M1034.31 136.593H1086.7M1096.29 146.225L1086.7 136.593M1096.29 146.225H1150.05M969.223 118.732H1019.07M969.223 118.732L963.321 110.437M969.223 118.732H919.378M969.223 118.732L975.418 127.441M1019.07 118.732L1011.99 110.437M1019.07 118.732L1026.5 127.441M1019.07 118.732H1068.91M963.321 110.437H1011.99M963.321 110.437H914.657M963.321 110.437L957.693 102.524M919.378 118.732L914.657 110.437M919.378 118.732L924.334 127.441M975.418 127.441H1026.5M975.418 127.441H924.334M1011.99 110.437L1005.23 102.524M1011.99 110.437H1060.65M1026.5 127.441H1077.58M1068.91 118.732L1060.65 110.437M1068.91 118.732L1077.58 127.441M1068.91 118.732H1118.76M914.657 110.437L910.154 102.524M957.693 102.524H1005.23M957.693 102.524H910.154M957.693 102.524L952.319 94.9699M1005.23 102.524L998.783 94.9699M1005.23 102.524H1052.77M1060.65 110.437L1052.77 102.524M1060.65 110.437H1109.31M947.183 87.7489L947.812 88.6339L948.446 89.5239L952.319 94.9699M947.183 87.7489H992.619M947.183 87.7489L942.269 80.8409M947.183 87.7489H901.747M952.319 94.9699H998.783M952.319 94.9699H905.856M992.619 87.7489L986.723 80.8409M992.619 87.7489L998.783 94.9699M992.619 87.7489H1038.06M942.269 80.8409H986.723M942.269 80.8409H897.815M942.269 80.8409L937.563 74.2259M901.747 87.7489L897.815 80.8409M901.747 87.7489L903.778 91.3189L905.856 94.9699M986.723 80.8409L981.075 74.2259M986.723 80.8409H1031.18M998.783 94.9699H1045.25M1038.06 87.7489L1031.18 80.8409M1038.06 87.7489L1045.25 94.9699M1038.06 87.7489H1083.49M897.815 80.8409L894.05 74.2259M937.563 74.2259H981.075M937.563 74.2259H894.05M937.563 74.2259L936.417 72.6159L933.052 67.8849M981.075 74.2259L979.018 71.8169L978.341 71.0219L975.662 67.8849M981.075 74.2259H1024.59M1031.18 80.8409L1024.59 74.2259M1031.18 80.8409H1075.63M928.724 61.8009H970.47M928.724 61.8009L924.569 55.9599M928.724 61.8009H886.979M928.724 61.8009L933.052 67.8849M970.47 61.8009L967.329 58.1229L965.483 55.9599M970.47 61.8009L975.662 67.8849M970.47 61.8009H1012.21M924.569 55.9599H965.483M924.569 55.9599H883.655M924.569 55.9599L921.067 51.0359L920.576 50.3459M886.979 61.8009L884.474 57.3979L883.655 55.9599M886.979 61.8009L888.261 64.0529L890.442 67.8849M933.052 67.8849H975.662M933.052 67.8849H890.442M965.483 55.9599L960.691 50.3459M965.483 55.9599H1006.4M975.662 67.8849H1018.27M1012.21 61.8009L1006.4 55.9599M1012.21 61.8009L1018.27 67.8849M1012.21 61.8009H1053.96M883.655 55.9599L880.461 50.3459M920.576 50.3459H960.691M920.576 50.3459H880.461M920.576 50.3459L916.735 44.9479M960.691 50.3459L956.082 44.9469M960.691 50.3459H1000.81M1006.4 55.9599L1002.88 52.4249L1002.18 51.7289L1000.81 50.3459M1006.4 55.9599H1047.31M913.04 39.7519H951.648M913.04 39.7519L912.138 38.4829L909.48 34.7489M913.04 39.7519H874.432M913.04 39.7519L913.951 41.0319L915.799 43.6299L916.735 44.9479M951.648 39.7519L947.376 34.7489M951.648 39.7519L953.291 41.6779L954.4 42.9769L956.082 44.9469M951.648 39.7519H990.256M909.48 34.7489H947.376M909.48 34.7489H871.584M909.48 34.7489L906.895 31.1139L906.049 29.9259M874.432 39.7519L871.934 35.3629L871.584 34.7489M874.432 39.7519L874.795 40.3909L875.161 41.0319L875.527 41.6779L877.388 44.9469M916.735 44.9479L956.082 44.9469M916.735 44.9479L877.388 44.9469M947.376 34.7489L945.814 32.9189L944.785 31.7129L943.259 29.9259M947.376 34.7489H985.272M956.082 44.9469L995.43 44.9479M990.256 39.7519L985.272 34.7489M990.256 39.7519L993.466 42.9769L994.118 43.6299L995.43 44.9479M990.256 39.7519H1028.86M871.584 34.7489L868.839 29.9259M906.049 29.9259H943.259M906.049 29.9259H868.839M906.049 29.9259L902.741 25.2749M943.259 29.9259L941.256 27.5789L940.761 26.9989L939.289 25.2739M943.259 29.9259H980.47M985.272 34.7489L980.47 29.9259M985.272 34.7489H1023.17M935.458 20.7859H899.548L897.608 18.0589L896.464 16.4509M896.464 16.4509H931.757M896.464 16.4509L894.962 14.3389L894.221 13.2969L893.852 12.7789L893.485 12.2629M896.464 16.4509H861.172M863.638 20.7849H899.548L902.741 25.2749M863.638 20.7849L861.78 17.5209L861.172 16.4509M863.638 20.7849L866.193 25.2739M902.741 25.2749L939.289 25.2739M902.741 25.2749L866.193 25.2739M935.458 20.7849L932.67 17.5209L932.213 16.9839L931.757 16.4509M935.458 20.7849L937.357 23.0099L939.289 25.2739M935.458 20.7849H971.367M931.757 16.4509H967.05M931.757 16.4509L928.182 12.2629M939.289 25.2739H975.837M971.367 20.7849L968.115 17.5209L967.05 16.4509M971.367 20.7849L975.27 24.7049L975.837 25.2739M971.367 20.7849H1007.28M893.485 12.2629H928.182M893.485 12.2629H858.788M861.172 16.4509L859.969 14.3389L859.081 12.7789L858.788 12.2629M967.05 16.4509H1002.34M967.05 16.4509L962.879 12.2629M928.182 12.2629H962.879M1425.13 319.079H1346.78M1425.13 319.079L1399.24 298.856M1425.13 319.079H1448.61M1425.13 319.079L1448.61 337.412M1346.78 319.079L1323.77 298.856M1346.78 319.079L1371.63 340.905M1399.24 298.856L1375.18 280.065M1399.24 298.856H1323.77M1399.24 298.856H1448.61M1448.61 319.079V298.856M1448.61 319.079V337.412M1448.61 337.412V340.905M1352.76 262.56H1423.07M1352.76 262.56L1331.83 246.213M1352.76 262.56H1282.46M1352.76 262.56L1375.18 280.065M1423.07 262.56L1399.81 246.213M1423.07 262.56L1447.98 280.065M1423.07 262.56H1448.61M1331.83 246.213H1399.81M1331.83 246.213H1263.85M1331.83 246.213L1312.24 230.914M1282.46 262.56L1263.85 246.213M1282.46 262.56L1302.38 280.065M1375.18 280.065H1447.98M1375.18 280.065H1302.38M1399.81 246.213L1378.05 230.914M1399.81 246.213H1448.61M1447.98 280.065H1448.61M1447.98 280.065L1448.61 280.509M1448.61 262.56V246.213M1448.61 262.56V280.065M1263.85 246.213L1246.44 230.914M1312.24 230.914H1378.05M1312.24 230.914H1246.44M1312.24 230.914L1293.87 216.563M1378.05 230.914L1357.63 216.563M1378.05 230.914H1443.85M1448.61 246.213V233.953M1276.6 203.076H1338.44M1276.6 203.076L1260.34 190.377M1276.6 203.076H1214.75M1276.6 203.076L1293.87 216.563M1338.44 203.076L1320.38 190.377M1338.44 203.076L1357.63 216.563M1338.44 203.076H1400.29M1260.34 190.377H1320.38M1260.34 190.377H1200.3M1260.34 190.377L1245 178.399M1214.75 203.076L1200.3 190.377M1214.75 203.076L1230.1 216.563M1293.87 216.563H1357.63M1293.87 216.563H1230.1M1320.38 190.377L1303.33 178.399M1320.38 190.377H1380.41M1357.63 216.563H1421.39M1400.29 203.076L1380.41 190.377M1400.29 203.076L1421.39 216.563M1400.29 203.076H1448.61M1200.3 190.377L1186.67 178.399M1245 178.399H1303.33M1245 178.399H1186.67M1245 178.399L1230.51 167.083M1303.33 178.399L1287.23 167.083M1303.33 178.399H1361.67M1380.41 190.377L1361.67 178.399M1380.41 190.377H1440.45M1216.8 156.373H1272M1216.8 156.373L1203.8 146.225M1216.8 156.373H1161.6M1216.8 156.373L1230.51 167.083M1272 156.373L1257.56 146.225M1272 156.373L1287.23 167.083M1272 156.373H1327.2M1203.8 146.225H1257.56M1203.8 146.225H1150.05M1203.8 146.225L1191.47 136.593M1161.6 156.373L1150.05 146.225M1161.6 156.373L1173.79 167.083M1230.51 167.083H1287.23M1230.51 167.083H1173.79M1257.56 146.225L1243.86 136.593M1257.56 146.225H1311.32M1287.23 167.083H1343.96M1327.2 156.373L1311.32 146.225M1327.2 156.373L1343.96 167.083M1327.2 156.373H1382.4M1150.05 146.225L1139.09 136.593M1191.47 136.593H1243.86M1191.47 136.593H1139.09M1191.47 136.593L1179.75 127.441M1243.86 136.593L1230.84 127.441M1243.86 136.593H1296.24M1311.32 146.225L1296.24 136.593M1311.32 146.225H1365.07M1168.6 118.732H1218.45M1168.6 118.732L1157.98 110.437M1168.6 118.732H1118.76M1168.6 118.732L1179.75 127.441M1218.45 118.732L1206.64 110.437M1218.45 118.732L1230.84 127.441M1218.45 118.732H1268.29M1157.98 110.437H1206.64M1157.98 110.437H1109.31M1157.98 110.437L1147.85 102.524M1118.76 118.732L1109.31 110.437M1118.76 118.732L1128.67 127.441M1179.75 127.441H1230.84M1179.75 127.441H1128.67M1206.64 110.437L1195.39 102.524M1206.64 110.437H1255.31M1230.84 127.441H1281.92M1268.29 118.732L1255.31 110.437M1268.29 118.732L1281.92 127.441M1268.29 118.732H1318.14M1109.31 110.437L1100.31 102.524M1147.85 102.524H1195.39M1147.85 102.524H1100.31M1147.85 102.524L1138.17 94.9699M1195.39 102.524L1184.64 94.9699M1195.39 102.524H1242.92M1255.31 110.437L1242.92 102.524M1255.31 110.437H1303.97M1128.93 87.7489H1174.37M1128.93 87.7489L1120.08 80.8409M1128.93 87.7489H1083.49M1128.93 87.7489L1138.17 94.9699M1174.37 87.7489L1164.54 80.8409M1174.37 87.7489L1184.64 94.9699M1174.37 87.7489H1219.8M1120.08 80.8409H1164.54M1120.08 80.8409H1075.63M1120.08 80.8409L1111.61 74.2259M1083.49 87.7489L1075.63 80.8409M1083.49 87.7489L1091.71 94.9699M1138.17 94.9699H1184.64M1138.17 94.9699H1091.71M1164.54 80.8409L1155.13 74.2259M1164.54 80.8409H1208.99M1184.64 94.9699H1231.1M1219.8 87.7489L1208.99 80.8409M1219.8 87.7489L1231.1 94.9699M1219.8 87.7489H1265.24M1075.63 80.8409L1068.1 74.2259M1111.61 74.2259H1155.13M1111.61 74.2259H1068.1M1111.61 74.2259L1103.49 67.8849M1155.13 74.2259L1146.1 67.8849M1155.13 74.2259H1198.64M1208.99 80.8409L1198.64 74.2259M1208.99 80.8409H1253.44M1095.7 61.8009H1137.45M1095.7 61.8009L1088.22 55.9599M1095.7 61.8009H1053.96M1095.7 61.8009L1103.49 67.8849M1137.45 61.8009L1129.14 55.9599M1137.45 61.8009L1146.1 67.8849M1137.45 61.8009H1179.19M1088.22 55.9599H1129.14M1088.22 55.9599H1047.31M1088.22 55.9599L1081.04 50.3459M1053.96 61.8009L1047.31 55.9599M1053.96 61.8009L1060.88 67.8849M1103.49 67.8849H1146.1M1103.49 67.8849H1060.88M1129.14 55.9599L1121.15 50.3459M1129.14 55.9599H1170.05M1146.1 67.8849H1188.71M1179.19 61.8009L1170.05 55.9599M1179.19 61.8009L1188.71 67.8849M1179.19 61.8009H1220.94M1047.31 55.9599L1040.92 50.3459M1081.04 50.3459H1121.15M1081.04 50.3459H1040.92M1081.04 50.3459L1074.12 44.9479M1121.15 50.3459L1114.41 45.6109L1113.47 44.9479M1121.15 50.3459H1161.27M1170.05 55.9599L1161.27 50.3459M1170.05 55.9599H1210.97M1067.47 39.7519H1106.08M1067.47 39.7519L1061.06 34.7489M1067.47 39.7519H1028.86M1067.47 39.7519L1069.11 41.0319L1069.94 41.6779L1074.12 44.9479M1106.08 39.7519L1098.96 34.7489M1106.08 39.7519L1113.47 44.9479M1106.08 39.7519H1144.69M1061.06 34.7489H1098.96M1061.06 34.7489H1023.17M1061.06 34.7489L1054.89 29.9259M1028.86 39.7519L1023.17 34.7489M1028.86 39.7519L1034.78 44.9469M1074.12 44.9479H1113.47M1074.12 44.9479L1034.78 44.9469M1098.96 34.7489L1092.1 29.9259M1098.96 34.7489H1136.86M1113.47 44.9479H1152.82M1144.69 39.7519L1136.86 34.7489M1144.69 39.7519L1152.82 44.9479M1144.69 39.7519H1183.3M1023.17 34.7489L1017.68 29.9259M1054.89 29.9259H1092.1M1054.89 29.9259H1017.68M1054.89 29.9259L1048.93 25.2749M1092.1 29.9259L1085.48 25.2749M1092.1 29.9259H1129.31M1136.86 34.7489L1129.31 29.9259M1136.86 34.7489H1174.75M1079.1 20.7859H1043.19L1037.64 16.4509M1037.64 16.4509H1072.93M1037.64 16.4509L1032.93 12.7789L1032.27 12.2629M1037.64 16.4509H1002.34M1007.28 20.7849H1043.19L1048.93 25.2749M1007.28 20.7849L1002.34 16.4509M1007.28 20.7849L1012.38 25.2739M1048.93 25.2749H1085.48M1048.93 25.2749L1012.38 25.2739M1079.1 20.7849L1074.45 17.5209L1073.69 16.9839L1072.93 16.4509M1079.1 20.7849L1085.48 25.2749M1079.1 20.7849H1115M1072.93 16.4509H1108.22M1072.93 16.4509L1066.97 12.2629M1085.48 25.2749L1122.03 25.2739M1115 20.7849L1108.22 16.4509M1115 20.7849L1122.03 25.2739M1115 20.7849H1150.91M1032.27 12.2629H1066.97M1032.27 12.2629H997.576M1002.34 16.4509L998.752 13.2969L997.576 12.2629M1108.22 16.4509H1143.51M1108.22 16.4509L1101.67 12.2629M1066.97 12.2629H1101.67M1437.6 156.373L1418.83 146.225M1437.6 156.373H1382.4M1437.6 156.373L1448.61 162.326M1437.6 156.373H1448.61M1418.83 146.225H1365.07M1418.83 146.225L1401.01 136.593M1418.83 146.225H1448.61M1382.4 156.373L1365.07 146.225M1382.4 156.373L1400.68 167.083M1448.61 162.326V156.373M1448.61 162.326V167.083M1448.61 156.373V146.225M1365.07 146.225L1348.63 136.593M1401.01 136.593L1384.09 127.441M1401.01 136.593H1348.63M1401.01 136.593H1448.61M1448.61 146.225V136.593M1367.98 118.732H1417.82M1367.98 118.732L1352.64 110.437M1367.98 118.732H1318.14M1367.98 118.732L1384.09 127.441M1417.82 118.732L1401.3 110.437M1417.82 118.732L1435.17 127.441M1417.82 118.732H1448.61M1352.64 110.437H1401.3M1352.64 110.437H1303.97M1352.64 110.437L1338 102.524M1318.14 118.732L1303.97 110.437M1318.14 118.732L1333 127.441M1384.09 127.441H1435.17M1384.09 127.441H1333M1401.3 110.437L1385.54 102.524M1401.3 110.437H1448.61M1435.17 127.441L1448.61 134.187M1435.17 127.441H1448.61M1448.61 118.732H1448.98M1448.61 118.732V110.437M1448.61 118.732V127.441M1303.97 110.437L1290.46 102.524M1338 102.524H1385.54M1338 102.524H1290.46M1338 102.524L1324.03 94.9699M1385.54 102.524L1370.49 94.9699M1385.54 102.524H1433.08M1448.61 110.437V109.801M1310.68 87.7489H1356.11M1310.68 87.7489L1297.9 80.8409M1310.68 87.7489H1265.24M1310.68 87.7489L1324.03 94.9699M1356.11 87.7489L1342.35 80.8409M1356.11 87.7489L1370.49 94.9699M1356.11 87.7489H1401.55M1297.9 80.8409H1342.35M1297.9 80.8409H1253.44M1297.9 80.8409L1285.66 74.2259M1265.24 87.7489L1253.44 80.8409M1265.24 87.7489L1277.57 94.9699M1324.03 94.9699H1370.49M1324.03 94.9699H1277.57M1342.35 80.8409L1329.18 74.2259M1342.35 80.8409H1386.81M1370.49 94.9699H1416.96M1401.55 87.7489L1386.81 80.8409M1401.55 87.7489L1416.96 94.9699M1401.55 87.7489H1446.98M1253.44 80.8409L1242.15 74.2259M1285.66 74.2259H1329.18M1285.66 74.2259H1242.15M1285.66 74.2259L1273.93 67.8849M1329.18 74.2259L1316.55 67.8849M1329.18 74.2259H1372.69M1386.81 80.8409L1372.69 74.2259M1386.81 80.8409H1431.26M1262.68 61.8009H1304.43M1262.68 61.8009L1251.88 55.9599M1262.68 61.8009H1220.94M1262.68 61.8009L1273.93 67.8849M1304.43 61.8009L1292.79 55.9599M1304.43 61.8009L1316.55 67.8849M1304.43 61.8009H1346.17M1251.88 55.9599H1292.79M1251.88 55.9599H1210.97M1251.88 55.9599L1241.5 50.3459M1220.94 61.8009L1210.97 55.9599M1220.94 61.8009L1231.32 67.8849M1273.93 67.8849H1316.55M1273.93 67.8849H1231.32M1292.79 55.9599L1281.61 50.3459M1292.79 55.9599H1333.71M1316.55 67.8849H1359.16M1346.17 61.8009L1333.71 55.9599M1346.17 61.8009L1359.16 67.8849M1346.17 61.8009H1387.92M1210.97 55.9599L1201.38 50.3459M1241.5 50.3459H1281.61M1241.5 50.3459H1201.38M1241.5 50.3459L1231.51 44.9479M1281.61 50.3459L1270.86 44.9479M1281.61 50.3459H1321.73M1333.71 55.9599L1321.73 50.3459M1333.71 55.9599H1374.62M1221.9 39.7519H1260.51M1221.9 39.7519L1212.65 34.7489M1221.9 39.7519H1183.3M1221.9 39.7519L1231.51 44.9479M1260.51 39.7519L1250.54 34.7489M1260.51 39.7519L1270.86 44.9479M1260.51 39.7519H1299.12M1212.65 34.7489H1250.54M1212.65 34.7489H1174.75M1212.65 34.7489L1203.73 29.9259M1183.3 39.7519L1175.8 35.3629L1174.75 34.7489M1183.3 39.7519L1192.17 44.9469M1231.51 44.9479H1270.86M1231.51 44.9479L1192.17 44.9469M1250.54 34.7489L1240.94 29.9259M1250.54 34.7489H1288.44M1270.86 44.9479H1310.21M1299.12 39.7519L1288.44 34.7489M1299.12 39.7519L1310.21 44.9479M1299.12 39.7519H1337.73M1174.75 34.7489L1166.52 29.9259M1203.73 29.9259H1240.94M1203.73 29.9259H1166.52M1203.73 29.9259L1195.13 25.2749M1240.94 29.9259L1231.67 25.2749M1240.94 29.9259H1278.15M1288.44 34.7489L1278.15 29.9259M1288.44 34.7489H1326.34M1222.73 20.7859H1186.82L1178.81 16.4509M1178.81 16.4509H1214.1M1178.81 16.4509L1171.06 12.2629M1178.81 16.4509H1143.51M1150.91 20.7849H1186.82L1195.13 25.2749M1150.91 20.7849L1143.51 16.4509M1150.91 20.7849L1158.58 25.2739M1195.13 25.2749H1231.67M1195.13 25.2749L1158.58 25.2739M1222.73 20.7849L1214.1 16.4509M1222.73 20.7849L1231.67 25.2749M1222.73 20.7849H1258.64M1214.1 16.4509H1249.39M1214.1 16.4509L1205.76 12.2629M1231.67 25.2749L1268.22 25.2739M1258.64 20.7849L1249.39 16.4509M1258.64 20.7849L1268.22 25.2739M1258.64 20.7849H1294.55M1171.06 12.2629H1205.76M1171.06 12.2629H1136.36M1143.51 16.4509L1136.36 12.2629M1249.39 16.4509H1284.69M1249.39 16.4509L1240.45 12.2629M1205.76 12.2629H1240.45M1429.66 61.8009L1415.53 55.9599M1429.66 61.8009H1387.92M1429.66 61.8009L1444.38 67.8849M1429.66 61.8009H1448.61M1415.53 55.9599H1374.62M1415.53 55.9599L1401.96 50.3459M1415.53 55.9599H1448.61M1387.92 61.8009L1374.62 55.9599M1387.92 61.8009L1401.77 67.8849M1444.38 67.8849H1401.77M1444.38 67.8849H1448.61M1444.38 67.8849L1448.61 69.6339M1448.61 61.8009V55.9599M1448.61 61.8009V67.8849M1374.62 55.9599L1361.84 50.3459M1401.96 50.3459H1442.07M1401.96 50.3459H1361.84M1401.96 50.3459L1388.9 44.9479M1448.61 55.9599V52.8979M1376.34 39.7519H1414.94M1376.34 39.7519L1364.23 34.7489M1376.34 39.7519H1337.73M1376.34 39.7519L1388.9 44.9479M1414.94 39.7519L1402.13 34.7489M1414.94 39.7519L1428.25 44.9479M1414.94 39.7519H1448.61M1364.23 34.7489H1402.13M1364.23 34.7489H1326.34M1364.23 34.7489L1352.57 29.9259M1337.73 39.7519L1326.34 34.7489M1337.73 39.7519L1349.55 44.9479M1388.9 44.9479H1428.25M1388.9 44.9479H1349.55M1402.13 34.7489L1389.78 29.9259M1402.13 34.7489H1440.02M1428.25 44.9479L1442.07 50.3459M1428.25 44.9479H1448.61M1448.61 39.7519H1448.73M1448.61 39.7519V37.9229M1448.61 39.7519V44.9479M1326.34 34.7489L1315.36 29.9259M1352.57 29.9259H1389.78M1352.57 29.9259H1315.36M1352.57 29.9259L1341.32 25.2749M1389.78 29.9259L1377.87 25.2749M1389.78 29.9259H1426.99M1440.02 34.7489L1426.99 29.9259M1440.02 34.7489L1448.61 37.9229M1440.02 34.7489H1448.61M1366.37 20.7859H1330.46L1319.98 16.4509M1319.98 16.4509H1355.27M1319.98 16.4509L1309.85 12.2629M1319.98 16.4509H1284.69M1294.55 20.7849H1330.46L1341.32 25.2749M1294.55 20.7849L1284.69 16.4509M1294.55 20.7849L1304.77 25.2739M1341.32 25.2749H1377.87M1341.32 25.2749L1304.77 25.2739M1366.37 20.7849L1355.27 16.4509M1366.37 20.7849L1377.87 25.2749M1366.37 20.7849H1402.28M1355.27 16.4509H1390.56M1355.27 16.4509L1344.55 12.2629M1377.87 25.2749L1414.42 25.2739M1402.28 20.7849L1390.56 16.4509M1402.28 20.7849L1414.42 25.2739M1402.28 20.7849H1438.19M1309.85 12.2629H1344.55M1309.85 12.2629H1275.15M1284.69 16.4509L1275.15 12.2629M1390.56 16.4509H1425.86M1390.56 16.4509L1379.24 12.2629M1344.55 12.2629H1379.24M1414.42 25.2739L1426.99 29.9259M1414.42 25.2739H1448.61M1438.19 20.7849L1425.86 16.4509M1438.19 20.7849L1448.61 24.4459M1425.86 16.4509L1413.94 12.2629M1425.86 16.4509H1448.61M1379.24 12.2629H1413.94M1379.24 12.2629L1368.3 8.21286M1426.99 29.9259H1448.61M1448.61 25.2739V24.4459M1448.61 25.2739V29.9259M1448.61 24.4459V20.7849V16.4509M1438.19 20.7859H1448.61M1413.94 12.2629L1402.42 8.21286M1413.94 12.2629H1448.61M1448.61 16.4509V12.2629M1448.61 12.2629H1448.64L1448.61 12.2539M1448.61 12.2629V12.2539M1448.61 37.9229V34.7489M1448.61 34.7489V29.9259M1315.36 29.9259L1304.77 25.2739M1315.36 29.9259H1278.15M1304.77 25.2739H1268.22M1442.07 50.3459L1448.61 52.8979M1442.07 50.3459H1448.61M1448.61 44.9479V50.3459M1448.61 52.8979V50.3459M1361.84 50.3459L1349.55 44.9479M1361.84 50.3459H1321.73M1349.55 44.9479H1310.21M1268.22 25.2739L1278.15 29.9259M1240.45 12.2629H1275.15M1275.15 12.2629L1265.94 8.21286M1166.52 29.9259L1158.58 25.2739M1166.52 29.9259H1129.31M1158.58 25.2739H1122.03M1310.21 44.9479L1321.73 50.3459M1201.38 50.3459L1192.17 44.9469M1201.38 50.3459H1161.27M1192.17 44.9469L1152.82 44.9479M1359.16 67.8849L1372.69 74.2259M1359.16 67.8849H1401.77M1401.77 67.8849L1416.2 74.2259M1372.69 74.2259H1416.2M1416.2 74.2259L1431.26 80.8409M1416.2 74.2259H1448.61M1448.61 67.8849V69.6339M1448.61 69.6339V74.2259M1431.26 80.8409L1446.98 87.7489M1431.26 80.8409H1448.61M1242.15 74.2259L1231.32 67.8849M1242.15 74.2259H1198.64M1448.61 74.2259H1448.84M1448.61 74.2259V80.8409M1231.32 67.8849H1188.71M1416.96 94.9699L1433.08 102.524M1416.96 94.9699H1448.61M1446.98 87.7489L1448.61 88.4619M1446.98 87.7489H1448.61M1448.61 80.8409V87.7489M1448.61 88.4619L1449 88.6339M1448.61 88.4619V87.7489M1448.61 88.4619V94.9699M1433.08 102.524H1448.61M1433.08 102.524L1448.61 109.801M1448.61 94.9699V102.524M1448.61 102.524V109.801M1290.46 102.524L1277.57 94.9699M1290.46 102.524H1242.92M1277.57 94.9699H1231.1M1448.61 134.187L1448.76 134.262M1448.61 134.187V127.441M1448.61 134.187V136.593M1333 127.441H1281.92M1333 127.441L1348.63 136.593M1122.03 25.2739L1129.31 29.9259M1101.67 12.2629H1136.36M1101.67 12.2629L1095.33 8.21286M1136.36 12.2629L1135.49 11.7489L1133.74 10.7289L1129.45 8.21386M1129.45 8.21386L1095.33 8.21486M1017.68 29.9259L1012.38 25.2739M1017.68 29.9259H980.47M1012.38 25.2739H975.837M1152.82 44.9479L1161.27 50.3459M1040.92 50.3459L1034.78 44.9469M1040.92 50.3459H1000.81M1034.78 44.9469L995.43 44.9479M1188.71 67.8849L1198.64 74.2259M1068.1 74.2259L1060.88 67.8849M1068.1 74.2259H1024.59M1060.88 67.8849H1018.27M1231.1 94.9699L1242.92 102.524M1100.31 102.524L1091.71 94.9699M1100.31 102.524H1052.77M1091.71 94.9699H1045.25M1281.92 127.441L1296.24 136.593M1296.24 136.593H1348.63M1139.09 136.593L1128.67 127.441M1139.09 136.593H1086.7M1128.67 127.441H1077.58M1343.96 167.083L1361.67 178.399M1343.96 167.083H1400.68M1400.68 167.083L1420 178.399M1400.68 167.083H1448.61M1361.67 178.399H1420M1420 178.399L1440.45 190.377M1420 178.399H1448.61M1448.61 167.083V178.399M1440.45 190.377H1448.61M1440.45 190.377L1448.61 195.155M1186.67 178.399L1173.79 167.083M1186.67 178.399H1128.33M1448.61 178.399V190.377M1173.79 167.083H1117.06M1421.39 216.563L1443.85 230.914M1421.39 216.563H1448.61M1448.61 203.076V195.155M1448.61 203.076V216.563M1448.61 190.377V195.155M1443.85 230.914L1448.61 233.953M1443.85 230.914H1448.61M1448.61 216.563V230.914M1448.61 233.953V230.914M1246.44 230.914L1230.1 216.563M1246.44 230.914H1180.63M1230.1 216.563H1166.34M1448.61 280.065V280.509M1448.61 280.509V298.856M1302.38 280.065H1229.58M1302.38 280.065L1323.77 298.856M975.837 25.2739L976.98 26.4209L980.47 29.9259M962.879 12.2629H997.576M962.879 12.2629L958.847 8.21286M997.576 12.2629L995.83 10.7289L992.967 8.21386M992.967 8.21386L958.847 8.21486M868.839 29.9259L868.169 28.7469L866.193 25.2739M868.839 29.9259H831.63M866.193 25.2739L829.645 25.2749M995.43 44.9479L1000.81 50.3459M880.461 50.3459L880.071 49.6599L879.681 48.9769L877.388 44.9469M880.461 50.3459H840.345M877.388 44.9469H838.041M1018.27 67.8849L1024.59 74.2259M894.05 74.2259L890.442 67.8849M894.05 74.2259H850.538M890.442 67.8849H847.831M1045.25 94.9699L1052.77 102.524M910.154 102.524L905.856 94.9699M910.154 102.524H862.616M905.856 94.9699H859.392M1077.58 127.441L1086.7 136.593M929.543 136.593L924.334 127.441M929.543 136.593H877.157M924.334 127.441H873.25M1117.06 167.083L1128.33 178.399M953.334 178.399L946.894 167.083M953.334 178.399H895M946.894 167.083H890.17M1166.34 216.563L1180.63 230.914M983.219 230.914L975.052 216.563M983.219 230.914H917.414M975.052 216.563H911.289M1229.58 280.065L1248.3 298.856M1248.3 298.856H1323.77M1021.88 298.856L1011.19 280.065M1021.88 298.856H946.413M1011.19 280.065H938.393M1313.7 364.533L1339.26 390.195M1313.7 364.533H1398.52M1371.63 340.905L1398.52 364.533M1371.63 340.905H1448.61M1398.52 364.533L1427.73 390.195M1398.52 364.533H1448.61M1448.61 340.905V364.533M1339.26 390.195H1427.73M1427.73 390.195H1448.61M1427.73 390.195L1448.61 408.541M1448.61 364.533V390.195M1448.61 418.166V408.541M1448.61 418.166V448.771M1073.86 390.195L1059.26 364.533M1073.86 390.195H985.398M1448.61 390.195V408.541M1059.26 364.533H974.445M1431.09 482.403L1448.61 499.993M1431.09 482.403H1448.61M1448.61 448.771V482.403M1361.2 519.532H1254.33M1361.2 519.532H1448.61M1448.61 499.993V482.403M1448.61 499.993V519.532M1254.33 519.532H1147.47M1448.61 519.532V519.664H-8.608V519.532M1147.47 519.532L1126.34 482.403M1147.47 519.532H1040.6M1126.34 482.403H1024.75M829.645 25.2749L829.888 25.8469L830.134 26.4209L830.38 26.9989L830.628 27.5789L831.63 29.9259M824.091 12.2629L823.872 11.7489L823.436 10.7289L823.004 9.71586L822.79 9.21286L822.362 8.21286M824.091 12.2629H858.788M858.788 12.2629L856.768 8.71286L856.483 8.21286M720 29.9269V25.2739M720 29.9269L682.79 29.9259M720 25.2739L683.452 25.2749M838.041 44.9469L840.345 50.3459M720 50.3459V44.9469M720 50.3459H679.885M720 44.9469L680.653 44.9479M847.831 67.8849L850.538 74.2259M720 74.2259V67.8849M720 74.2259H676.488M720 67.8849H677.389M859.392 94.9699L862.616 102.524M720 102.524V94.9699M720 102.524H672.461M720 94.9699H673.536M873.25 127.441L877.157 136.593M720 136.593V127.441M720 136.593H667.615M720 127.441H668.916M890.17 167.083L895 178.399M720 178.399V167.083M720 178.399H661.667M720 167.083H663.276M911.289 216.563L917.414 230.914M720 230.914V216.563M720 230.914H654.195M720 216.563H656.237M938.393 280.065L946.413 298.856M720 298.856V280.065M720 298.856H644.529M720 280.065H647.202M974.445 364.533L985.398 390.195M720 390.195V364.533M720 390.195H631.534M720 364.533H635.185M1024.75 482.403L1040.6 519.532M933.733 519.532H1040.6M933.733 519.532H826.867M826.867 519.532H720M720 519.532V482.403M720 519.532H613.133M720 482.403H618.415M683.452 25.2749L683.37 25.8469L683.289 26.4209L683.206 26.9989L682.79 29.9259M685.303 12.2629H720M685.303 12.2629L685.521 10.7289L685.594 10.2209L685.879 8.21386M720 12.2629V8.21286M685.879 8.21386L720 8.21486M571.161 29.9259L571.831 28.7469L573.807 25.2739M571.161 29.9259H533.951M573.807 25.2739H537.259M680.653 44.9479L679.885 50.3459M559.539 50.3459L562.612 44.9469M559.539 50.3459H519.424M562.612 44.9469L523.265 44.9479M677.389 67.8849L677.168 69.4449L676.717 72.6159L676.488 74.2259M545.95 74.2259L549.558 67.8849M545.95 74.2259H502.437M549.558 67.8849H506.948M673.536 94.9699L672.461 102.524M529.846 102.524L534.144 94.9699M529.846 102.524H482.307M534.144 94.9699H487.681M668.916 127.441L667.615 136.593M510.457 136.593L515.666 127.441M510.457 136.593H458.072M515.666 127.441H464.582M663.276 167.083L661.667 178.399M486.666 178.399L493.106 167.083M486.666 178.399H428.333M493.106 167.083H436.383M656.237 216.563L654.195 230.914M456.781 230.914L464.948 216.563M456.781 230.914H390.977M464.948 216.563H401.185M647.202 280.065L644.529 298.856M418.117 298.856L428.81 280.065M418.117 298.856H342.646M428.81 280.065H356.013M635.185 364.533L631.534 390.195M366.137 390.195L380.741 364.533M366.137 390.195H277.671M380.741 364.533H295.925M618.415 482.403L613.133 519.532M506.267 519.532H613.133M506.267 519.532H399.4M399.4 519.532H292.533M292.533 519.532L313.662 482.403M292.533 519.532H185.667M313.662 482.403H212.079M537.259 25.2739L533.951 29.9259M546.515 12.2629H581.212M546.515 12.2629L548.684 9.21286L549.395 8.21286M581.212 12.2629L581.504 11.7489L582.085 10.7289L583.516 8.21386M583.516 8.21386L549.395 8.21486M422.321 29.9259L427.614 25.2739M422.321 29.9259H385.111M427.614 25.2739H391.066M523.265 44.9479L519.424 50.3459M399.079 50.3459L404.468 45.6109L405.223 44.9469M399.079 50.3459H358.964M405.223 44.9469L365.875 44.9479M506.948 67.8849L502.437 74.2259M371.899 74.2259L379.117 67.8849M371.899 74.2259H328.387M379.117 67.8849H336.506M487.681 94.9699L482.307 102.524M339.691 102.524L348.289 94.9699M339.691 102.524H292.153M348.289 94.9699H301.826M464.582 127.441L458.072 136.593M300.915 136.593L311.332 127.441M300.915 136.593H248.529M311.332 127.441H260.248M436.383 167.083L428.333 178.399M253.333 178.399L266.213 167.083M253.333 178.399H195M266.213 167.083H209.49M401.185 216.563L390.977 230.914M193.563 230.914L209.896 216.563M209.896 216.563H146.133M356.013 280.065L342.646 298.856M116.233 298.856L137.619 280.065M116.233 298.856H40.762M137.619 280.065H64.822M295.925 364.533L277.671 390.195M12.273 390.195L41.481 364.533M12.273 390.195H-8.607M12.273 390.195L-8.607 408.541M41.481 364.533H-8.608M212.079 482.403L185.667 519.532M78.799 519.532H185.667M78.799 519.532H-8.608M-8.608 519.532L-8.607 499.993M-8.607 499.993L-8.608 482.403M391.066 25.2739L385.111 29.9259M407.727 12.2629L408.384 11.7489L412.912 8.21386M407.727 12.2629H442.424M442.424 12.2629L444.17 10.7289L447.033 8.21386M412.912 8.21386H447.033M273.481 29.9259H236.27M365.875 44.9479L358.964 50.3459M238.618 50.3459L247.834 44.9469M238.618 50.3459H198.503M247.834 44.9469L208.487 44.9479M336.506 67.8849L328.387 74.2259M197.849 74.2259L208.675 67.8849M197.849 74.2259H154.337M208.675 67.8849H166.065M301.826 94.9699L292.153 102.524M149.537 102.524L162.434 94.9699M149.537 102.524H101.998M162.434 94.9699H115.97M260.248 127.441L248.529 136.593M91.372 136.593L106.997 127.441M91.372 136.593H38.986M106.997 127.441H55.914M209.49 167.083L195 178.399M19.999 178.399L39.32 167.083M19.999 178.399H-8.608M39.32 167.083H-8.608M146.133 216.563L127.758 230.914M127.758 230.914H193.562M-8.608 230.914H-3.851L-8.608 233.953M-8.608 230.914V233.953M-8.608 230.914V216.563M64.822 280.065L40.762 298.856M-8.608 280.065V280.509M-8.608 280.509V298.856M40.762 298.856L14.867 319.079M40.762 298.856H-8.608M14.867 319.079H-8.608M14.867 319.079L-8.608 337.412M-8.608 319.079V337.412M-8.608 319.079V298.856M-8.608 337.412V340.905M-8.608 340.905V364.533M-8.608 364.533L-8.607 390.195M-8.607 390.195V408.541M208.324 25.2739L199.06 29.9259M208.324 25.2739H244.873M208.324 25.2739H171.776M244.873 25.2739L253.175 20.7849M244.873 25.2739L236.27 29.9259M244.873 25.2739H281.421L289.085 20.7849M253.175 20.7849L261.192 16.4509M253.175 20.7849H289.085M261.192 16.4509L268.938 12.2629M268.938 12.2629H234.241M268.938 12.2629L269.887 11.7489L276.426 8.21386M268.938 12.2629H303.635M234.241 12.2629L242.306 8.21286M303.635 12.2629L304.512 11.7489L310.548 8.21386M310.548 8.21386L276.427 8.21486M124.642 29.9259L87.432 29.9269M208.487 44.9479L198.503 50.3459M78.157 50.3459L90.447 44.9479H51.099M78.157 50.3459H38.042M166.065 67.8849L154.337 74.2259M23.799 74.2259L38.235 67.8849M23.799 74.2259H-8.608M38.235 67.8849H-4.375M115.97 94.9699L101.998 102.524M-8.607 94.9699L-8.608 88.4619M55.914 127.441L38.986 136.593M-8.608 127.441V134.187M-8.608 134.187L-8.756 134.262M-8.608 134.187V136.593M38.986 136.593L21.172 146.225M38.986 136.593H-8.608M21.172 146.225L2.403 156.373M21.172 146.225H-8.607M2.403 156.373H-8.608M2.403 156.373L-8.608 162.326M-8.607 146.225L-8.608 156.373M-8.607 146.225L-8.608 136.593M-8.608 156.373V162.326M-8.608 162.326V167.083M-8.608 167.083V178.399M-8.608 190.377V195.155M-8.608 190.377V178.399M62.133 25.2739L50.223 29.9259M62.133 25.2739H98.681M98.681 25.2739L109.538 20.7849M98.681 25.2739L87.431 29.9259M98.681 25.2739H135.228M130.15 12.2629H95.453M130.15 12.2629H164.846M130.15 12.2629L139.943 8.21286M135.228 25.2739L124.641 29.9259M164.846 12.2629L174.064 8.21286M87.432 29.9269H50.222H13.012M87.432 29.9269L75.767 34.7499M13.012 29.9269L25.585 25.2749L-8.608 25.2739M13.012 29.9269H-8.608M-8.608 29.9269V25.2739M-8.608 25.2739V24.4459V20.7859V16.4499M51.099 44.9479L38.042 50.3459M-2.073 50.3459H38.042M-2.073 50.3459L-8.608 52.8979M-2.073 50.3459H-8.608M-8.608 44.9479V50.3459M38.042 50.3459L24.467 55.9599M24.467 55.9599L10.339 61.8009M24.467 55.9599H-8.608M10.339 61.8009L-4.375 67.8849M10.339 61.8009H-8.608M-8.608 55.9599V61.8009M-8.608 55.9599V52.8979M-8.608 52.8979V50.3459M-4.375 67.8849L-8.608 69.6339M-4.375 67.8849H-8.608M-8.608 61.8009V67.8849M-8.608 69.6339V74.2259M-8.608 69.6339V67.8849M-8.608 80.8409V87.7489M-8.608 80.8409V74.2259M-8.608 74.2259H-8.835M-8.608 87.7489V88.4619M-8.608 88.4619L-9 88.6339M-8.608 16.4499V12.2639M60.757 12.2639H26.06M26.06 12.2639L37.58 8.21386M26.06 12.2639H-8.608M37.58 8.21386H3.46M-8.608 12.2639L-8.638 12.2629L-8.608 12.2539M-8.608 12.2639V12.2539M1368.3 8.21486H1402.42M856.483 8.21486H822.362M174.065 8.21486H139.944M15.161 4.29786L3.46 8.21386M3.46 8.21386L-8.608 12.2539M3.46 8.21386H-8.608M-8.608 12.2539V8.21386M1448.61 12.2539V8.21386"
                                stroke="url(#paint0_linear_41_2920)" stroke-width="1.012" stroke-miterlimit="10"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <defs>
                                <linearGradient id="paint0_linear_41_2920" x1="720" y1="0.505859" x2="720" y2="364.5"
                                    gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#CED2DF" stop-opacity="0" />
                                    <stop offset="1" stop-color="#CED2DF" />
                                </linearGradient>
                            </defs>
                        </svg></div>
                </div>
            </div>
        </div>

        <div class="cta-content-container"
            style="flex-direction: column; justify-content: flex-start; align-items: center; gap: 16px; display: flex; z-index: 1;">
            <div class="cta-heading"
                style="align-self: stretch; text-align: center; color: #042F2F; font-size: 48px; font-family: Poppins; font-weight: 500; line-height: 57.60px; word-wrap: break-word">
                {{ __('landing.first_use') }}</div>
            <div class="cta-description"
                style="width: 756px; max-width: 100%; opacity: 0.75; text-align: center; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">
                {{ __('landing.guided_tour') }}</div>
        </div>

        {{-- <!-- <div id="bookMeetingBtn" style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; cursor: pointer; z-index: 1;">
            <div style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Book a Meeting</div>
        </div> --> --}}
        <!-- WhatsApp Community Button (CTA Section) -->
        <a href="https://chat.whatsapp.com/JrSgWukioAGCVuyoYZpa3b" target="_blank" rel="noopener noreferrer"
            style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #25D366; border-radius: 16px; justify-content: center; align-items: center; gap: 10px; display: inline-flex; cursor: pointer; z-index: 1; text-decoration: none; transition: all 0.2s ease;">
            <i class="fa fa-whatsapp" aria-hidden="true" style="color: white; font-size: 18px; line-height: 1;"></i>
            <div
                style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                {{ __('landing.hero_whatsapp') }}</div>
        </a>
    </section>
    <!-- End CTA Section -->

    <!-- FAQ Section -->
    <section
        style="align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 96px; padding-bottom: 96px; background: var(--Base-Color-Secondary-BG, #F9FBFC); overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 50px; display: flex; width: 100%;">
        <div
            style="width: 1240px; max-width: 100%; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 24px;">
            <div
                style="width: 518px; color: var(--Text-Color-Primary-Text, #111111); font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 37.40px; word-wrap: break-word">
                {{ __('landing.faq_title') }}</div>
            <div
                style="width: 464px; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 30px; word-wrap: break-word">
                {{ __('landing.faq_subtitle') }}</div>
        </div>

        <div
            style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex;">
            <!-- FAQ Item 1 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_1_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_1_ans') }}</div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_2_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_2_ans') }}</div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_3_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_3_ans') }}</div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_4_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_4_ans') }}</div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_5_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_5_ans') }}</div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_6_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_6_ans') }}</div>
            </div>

            <!-- FAQ Item 7 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_7_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_7_ans') }}</div>
            </div>

            <!-- FAQ Item 8 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_8_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_8_ans') }}</div>
            </div>

            <!-- FAQ Item 9 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_9_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_9_ans') }}</div>
            </div>

            <!-- FAQ Item 10 -->
            <div class="faq-item"
                style="align-self: stretch; padding-left: 32px; padding-right: 32px; padding-top: 24px; padding-bottom: 24px; background: var(--Base-Color-White, white); border-radius: 12px; cursor: pointer; transition: all 0.3s ease;">
                <div class="faq-header"
                    style="align-self: stretch; justify-content: space-between; align-items: center; display: flex;">
                    <div
                        style="flex: 1; color: var(--Text-Color-Primary-Text, #111111); font-size: 24px; font-family: Poppins; font-weight: 500; line-height: 36px; word-wrap: break-word; text-align: left;">
                        {{ __('landing.faq_10_title') }}</div>
                    <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                        fill="none" style="flex-shrink: 0; margin-left: 16px;">
                        <path opacity="0.5"
                            d="M11 0L12.5556 9.44437L22 11L12.5556 12.5556L11 22L9.44437 12.5556L0 11L9.44437 9.44437L11 0Z"
                            fill="#0064EB" />
                    </svg>
                </div>
                <div class="faq-answer"
                    style="display: none; align-self: stretch; color: #7C7C7C; font-size: 20px; font-family: Poppins; font-weight: 400; line-height: 28px; word-wrap: break-word; margin-top: 12px; padding-top: 12px; border-top: 1px solid #EEEEEE;">
                    {{ __('landing.faq_10_ans') }}</div>
            </div>
        </div>
    </section>
    <!-- End FAQ Section -->

    @if(count($blogs) > 0)
        <section id="blog" class="blog-section"
            style="align-self: stretch; padding-left: 120px; padding-right: 120px; padding-top: 100px; padding-bottom: 100px; background: white; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 70px; display: flex; width: 100%;">
            <div
                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex; flex-wrap: wrap;">
                <div
                    style="flex: 1 1 0; min-width: 300px; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">
                    {{ __('landing.helpful_articles_title') }}</div>
                <a href="{{url('blog')}}"
                    style="padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; background: #0064EB; border-radius: 16px; outline: 1px white solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 10px; display: flex; text-decoration: none; cursor: pointer;">
                    <div
                        style="color: white; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">
                        {{ __('landing.see_more_articles') }}</div>
                </a>
            </div>

            <div class="blog-articles-container"
                style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; flex-wrap: wrap;">
                @foreach($blogs->take(4) as $blog)
                    <div class="blog-article-card"
                        style="flex: 1 1 0; min-width: 250px; background: #F9FBFC; overflow: hidden; border-radius: 24px; outline: 1px #E1E1E1 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex;">
                        <a href="{{url('/blog')}}/{{$blog->slug}}" style="text-decoration: none; width: 100%;">
                            <div
                                style="align-self: stretch; padding: 24px; box-shadow: 0px 1px 3px rgba(47, 43, 67, 0.10); overflow: hidden; flex-direction: column; justify-content: flex-end; align-items: flex-start; gap: 24px; display: flex;">
                                <img style="align-self: stretch; height: 213px; width: 100%; object-fit: cover; position: relative; border-radius: 12px"
                                    src="{{asset('landlord/images/blog')}}/{{$blog->featured_image}}" alt="{{$blog->title}}" />
                                <div
                                    style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex">
                                    <div
                                        style="align-self: stretch; color: var(--Text-Color-Primary-Text, #111111); font-size: 20px; font-family: Poppins; font-weight: 500; line-height: 22px; word-wrap: break-word">
                                        {{$blog->title}}</div>
                                    <div
                                        style="align-self: stretch; opacity: 0.75; color: var(--Text-Color-Secondary-Text, #393939); font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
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
                        <div
                            style="align-self: stretch; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; background: #F1F6F8; justify-content: flex-start; align-items: flex-start; gap: 162px; display: flex;">
                            <a href="{{url('/blog')}}/{{$blog->slug}}"
                                style="padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; background: white; overflow: hidden; border-radius: 50px; justify-content: center; align-items: center; gap: 7px; display: flex; text-decoration: none;">
                                <div
                                    style="color: #111111; font-size: 16px; font-family: Poppins; font-weight: 400; line-height: 17.60px; word-wrap: break-word">
                                    {{ __('landing.read_articles') }}</div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M5 11.7188H19M19 11.7188L12 4.71875M19 11.7188L12 18.7188" stroke="#111111"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Footer section Starts-->
    <footer class="main-footer"
        style="align-self: stretch; padding-top: 80px; padding-bottom: 40px; padding-left: 120px; padding-right: 120px; background: white; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 80px; display: flex; width: 100%;">
        <div class="footer-top-section"
            style="align-self: stretch; justify-content: center; align-items: flex-start; gap: 150px; display: flex; flex-wrap: wrap;">
            <!-- Logo and Description Section -->
            <div class="footer-logo-section"
                style="width: 372px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex;">
                <img style="width: 157.76px; height: 41px" src="{{url('/')}}/landlord/images/logo/tillmate.png"
                    alt="Tillmate Logo" />
                <div
                    style="align-self: stretch; color: #042F2F; font-size: 14px; font-family: Instrument Sans; font-weight: 400; line-height: 22.40px; word-wrap: break-word">
                    {{ __('landing.footer_description') }}</div>
                <div class="footer-social-icons"
                    style="justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex;">
                    <!-- Social Media Icons -->
                    <!-- LinkedIn -->
                    <a href="https://www.linkedin.com/company/tillmate" target="_blank" rel="noopener noreferrer"
                        style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                                fill="#042F2F" />
                        </svg>
                    </a>
                    <!-- Instagram -->
                    <a href="https://www.instagram.com/usetillmate" target="_blank" rel="noopener noreferrer"
                        style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M12 3C9.5556 3 9.2496 3.0102 8.2896 3.054C7.3314 3.0978 6.6768 3.2502 6.1044 3.4728C5.5044 3.6984 4.9602 4.0524 4.5102 4.5108C4.05253 4.96028 3.69831 5.5041 3.4722 6.1044C3.2508 6.6768 3.0978 7.332 3.054 8.2902C3.0108 9.2496 3 9.555 3 12C3 14.445 3.0102 14.7504 3.054 15.7104C3.0978 16.6686 3.2502 17.3232 3.4728 17.8956C3.6984 18.4956 4.0524 19.0398 4.5108 19.4898C4.96029 19.9475 5.50411 20.3017 6.1044 20.5278C6.6768 20.7498 7.3314 20.9022 8.2896 20.946C9.2496 20.9898 9.5556 21 12 21C14.4444 21 14.7504 20.9898 15.7104 20.946C16.6686 20.9022 17.3232 20.7498 17.8956 20.5272C18.4956 20.3016 19.0398 19.9476 19.4898 19.4892C19.9475 19.0397 20.3017 18.4959 20.5278 17.8956C20.7498 17.3232 20.9022 16.6686 20.946 15.7104C20.9898 14.7504 21 14.4444 21 12C21 9.5556 20.9898 9.2496 20.946 8.2896C20.9022 7.3314 20.7498 6.6768 20.5272 6.1044C20.3012 5.50384 19.947 4.95979 19.4892 4.5102C19.0397 4.05253 18.4959 3.69831 17.8956 3.4722C17.3232 3.2508 16.668 3.0978 15.7098 3.054C14.7504 3.0108 14.445 3 12 3ZM12 4.6218C14.403 4.6218 14.688 4.6308 15.6372 4.674C16.5144 4.7142 16.9908 4.86 17.3082 4.9842C17.7282 5.1468 18.0282 5.3424 18.3432 5.6568C18.6582 5.9718 18.8532 6.2718 19.0158 6.6918C19.1394 7.0092 19.2858 7.4856 19.326 8.3628C19.3692 9.312 19.3782 9.597 19.3782 12C19.3782 14.403 19.3692 14.688 19.326 15.6372C19.2858 16.5144 19.14 16.9908 19.0158 17.3082C18.8718 17.6991 18.6419 18.0528 18.3432 18.3432C18.0528 18.642 17.6992 18.8718 17.3082 19.0158C16.9908 19.1394 16.5144 19.2858 15.6372 19.326C14.688 19.3692 14.4036 19.3782 12 19.3782C9.5964 19.3782 9.312 19.3692 8.3628 19.326C7.4856 19.2858 7.0092 19.14 6.6918 19.0158C6.30087 18.8718 5.9472 18.6419 5.6568 18.3432C5.35811 18.0528 5.12828 17.6991 4.9842 17.3082C4.8606 16.9908 4.7142 16.5144 4.674 15.6372C4.6308 14.688 4.6218 14.403 4.6218 12C4.6218 9.597 4.6308 9.312 4.674 8.3628C4.7142 7.4856 4.86 7.0092 4.9842 6.6918C5.1468 6.2718 5.3424 5.9718 5.6568 5.6568C5.94716 5.35803 6.30085 5.12819 6.6918 4.9842C7.0092 4.8606 7.4856 4.7142 8.3628 4.674C9.312 4.6308 9.597 4.6218 12 4.6218Z"
                                fill="#042F2F" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M12 15.0028C11.6057 15.0028 11.2152 14.9251 10.8508 14.7742C10.4865 14.6233 10.1554 14.4021 9.87658 14.1232C9.59773 13.8444 9.37653 13.5133 9.22561 13.149C9.0747 12.7846 8.99702 12.3941 8.99702 11.9998C8.99702 11.6054 9.0747 11.2149 9.22561 10.8506C9.37653 10.4862 9.59773 10.1552 9.87658 9.87635C10.1554 9.59749 10.4865 9.37629 10.8508 9.22538C11.2152 9.07446 11.6057 8.99679 12 8.99679C12.7965 8.99679 13.5603 9.31318 14.1235 9.87635C14.6866 10.4395 15.003 11.2033 15.003 11.9998C15.003 12.7962 14.6866 13.5601 14.1235 14.1232C13.5603 14.6864 12.7965 15.0028 12 15.0028ZM12 7.37379C10.7731 7.37379 9.59649 7.86117 8.72895 8.72871C7.8614 9.59626 7.37402 10.7729 7.37402 11.9998C7.37402 13.2267 7.8614 14.4033 8.72895 15.2709C9.59649 16.1384 10.7731 16.6258 12 16.6258C13.2269 16.6258 14.4036 16.1384 15.2711 15.2709C16.1386 14.4033 16.626 13.2267 16.626 11.9998C16.626 10.7729 16.1386 9.59626 15.2711 8.72871C14.4036 7.86117 13.2269 7.37379 12 7.37379ZM17.9718 7.28979C17.9718 7.5798 17.8566 7.85794 17.6515 8.06301C17.4465 8.26808 17.1683 8.38329 16.8783 8.38329C16.5883 8.38329 16.3102 8.26808 16.1051 8.06301C15.9 7.85794 15.7848 7.5798 15.7848 7.28979C15.7848 6.99977 15.9 6.72164 16.1051 6.51657C16.3102 6.3115 16.5883 6.19629 16.8783 6.19629C17.1683 6.19629 17.4465 6.3115 17.6515 6.51657C17.8566 6.72164 17.9718 6.99977 17.9718 7.28979Z"
                                fill="#042F2F" />
                        </svg>
                    </a>
                    <!-- Twitter / X -->
                    <a href="https://x.com/use_tillmate" target="_blank" rel="noopener noreferrer"
                        style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.742l7.727-8.83L1.254 2.25H8.08l4.261 5.628 5.903-5.628zm-1.161 17.52h1.833L7.084 4.126H5.117z"
                                fill="#042F2F" />
                        </svg>
                    </a>
                    <!-- YouTube -->
                    <a href="https://www.youtube.com/@useTillmate" target="_blank" rel="noopener noreferrer"
                        style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M19.792 5.41483C20.6521 5.64589 21.3325 6.32626 21.5635 7.18633C21.9872 8.75244 22 12.0002 22 12.0002C22 12.0002 22 15.2608 21.5764 16.8141C21.3453 17.6741 20.665 18.3545 19.8049 18.5856C18.2516 19.0092 12 19.0092 12 19.0092C12 19.0092 5.74839 19.0092 4.19512 18.5856C3.33504 18.3545 2.65469 17.6741 2.42362 16.8141C2 15.248 2 12.0002 2 12.0002C2 12.0002 2 8.75244 2.41078 7.19917C2.64185 6.33909 3.32221 5.65873 4.18229 5.42767C5.73556 5.00404 11.9872 4.99121 11.9872 4.99121C11.9872 4.99121 18.2388 4.99121 19.792 5.41483ZM15.1836 12.0002L9.99743 15.004V8.99635L15.1836 12.0002Z"
                                fill="#042F2F" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Navigation and Newsletter Section -->
            <div class="footer-nav-section"
                style="justify-content: flex-start; align-items: flex-start; gap: 96px; display: flex; flex-wrap: wrap;">
                <!-- Navigation Links -->
                <div class="footer-nav-links"
                    style="flex-direction: column; justify-content: center; align-items: flex-start; gap: 24px; display: flex;">
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#"
                            style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">{{ __('landing.footer_home') }}</a>
                    </div>
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#product"
                            style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">{{ __('landing.footer_features') }}</a>
                    </div>
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#start-trial"
                            style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">{{ __('landing.footer_demo') }}</a>
                    </div>
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#customers"
                            style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">{{ __('landing.footer_testimonials') }}</a>
                    </div>
                    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: flex;">
                        <a href="#packages"
                            style="color: #1D174F; font-size: 14px; font-family: Instrument Sans; font-weight: 500; line-height: 22.40px; word-wrap: break-word; text-decoration: none;">{{ __('landing.footer_pricing') }}</a>
                    </div>
                </div>

                <!-- Newsletter Subscription -->
                <div class="footer-newsletter-section"
                    style="width: 373px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 40px; display: flex;">
                    <div
                        style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 15px; display: flex;">
                        <div
                            style="align-self: stretch; color: #042F2F; font-size: 34px; font-family: Poppins; font-weight: 500; line-height: 40.80px; word-wrap: break-word">
                            {{ __('landing.footer_subscribe') }}</div>
                        <div
                            style="align-self: stretch; color: #042F2F; font-size: 16px; font-family: Instrument Sans; font-weight: 400; line-height: 24px; word-wrap: break-word">
                            {{ __('landing.footer_subscribe_desc') }}</div>
                    </div>
                    <form class="footer-newsletter-form"
                        style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex;"
                        method="POST" action="{{url('newsletter/subscribe')}}">
                        @csrf
                        <input type="email" name="email" placeholder="youremail@domain.com" required
                            style="flex: 1 1 0; padding-left: 32px; padding-right: 32px; padding-top: 16px; padding-bottom: 16px; border-radius: 12px; outline: 1px #EFEFEF solid; outline-offset: -1px; border: none; color: #989898; font-size: 16px; font-family: Instrument Sans; font-weight: 500; line-height: 24px;">
                        <button type="submit"
                            style="padding: 16px; background: #0064EB; border-radius: 12px; border: none; cursor: pointer; justify-content: center; align-items: center; gap: 10px; display: flex;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <path
                                    d="M9.29636 5.7041C9.29636 6.2641 9.74636 6.7041 10.2964 6.7041H15.8864L4.99636 17.5941C4.60636 17.9841 4.60636 18.6141 4.99636 19.0041C5.38636 19.3941 6.01636 19.3941 6.40636 19.0041L17.2964 8.1141V13.7041C17.2964 14.2541 17.7464 14.7041 18.2964 14.7041C18.8464 14.7041 19.2964 14.2541 19.2964 13.7041V5.7041C19.2964 5.1541 18.8464 4.7041 18.2964 4.7041H10.2964C9.74636 4.7041 9.29636 5.1541 9.29636 5.7041Z"
                                    fill="white" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom-bar"
            style="align-self: stretch; justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 20px;">
            <div class="footer-copyright"
                style="text-align: center; color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word">
                {{ __('landing.footer_copyright', ['year' => date('Y')]) }}</div>
            <div class="footer-bottom-links"
                style="justify-content: flex-start; align-items: center; gap: 40px; display: flex;">
                <a href="{{url('page/privacy-policy')}}"
                    style="text-align: center; color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word; text-decoration: none;">{{ __('landing.footer_privacy') }}</a>
                <a href="{{url('page/terms-of-service')}}"
                    style="text-align: center; color: #042F2F; font-size: 12px; font-family: Instrument Sans; font-weight: 500; line-height: 19.20px; word-wrap: break-word; text-decoration: none;">{{ __('landing.footer_terms') }}</a>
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
                <button type="button" class="close position-absolute" data-bs-dismiss="modal" data-dismiss="modal"
                    aria-label="Close"
                    style="right: 20px; top: 20px; z-index: 10; font-size: 2rem; line-height: 1; padding: 0 0.5rem; opacity: 0.6;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body" style="padding: 40px;">
                    <div class="col-md-10 offset-md-1">
                        <div class="text-center mb-4">
                            @if($tenant_signup_description)
                                <h2 class="heading" style="font-weight: 700; margin-bottom: 12px;">
                                    {{$tenant_signup_description->heading}}</h2>
                                <p class="lead mb-4" style="color: #6b7280; font-size: 16px;">
                                    {{$tenant_signup_description->sub_heading}}</p>
                            @endif
                        </div>
                        <form action="{{route('tenant.checkout')}}" method="POST" class="form row customer-signup-form">
                            @csrf
                            <div class="col-12 mb-3">
                                <input type="hidden" name="package_id" value="1">
                                <input type="hidden" name="subscription_type" value="monthly">
                                <input type="hidden" name="price" value="">
                                <input type="hidden" name="phone_number" value="">
                                <input type="hidden" name="name" id="auto-username">
                                <input type="hidden" name="tenant" id="auto-subdomain">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Company Name
                                    <span style="color: #ef4444;">*</span></label>
                                <input class="form-control" type="text" name="company_name" id="company_name"
                                    placeholder="Enter your company name" required
                                    style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb; transition: border-color 0.3s;">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Username <span
                                        style="color: #ef4444;">*</span></label>
                                <div class="username-group">
                                    <input class="form-control" type="text" name="username_input" id="username_input"
                                        placeholder="Choose a username" required>
                                    <button type="button" id="check-username-btn" class="btn">Check</button>
                                    <button type="button" id="auto-generate-username-btn" class="btn">Auto
                                        Generate</button>
                                </div>
                                <small id="username-status" class="d-block mt-2" style="font-size: 13px;"></small>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Email <span
                                        style="color: #ef4444;">*</span></label>
                                <div class="input-group">
                                    <input class="form-control mt-0" type="email" name="email" id="email"
                                        placeholder="your@email.com" required
                                        style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb; transition: border-color 0.3s;">
                                    <!-- <button type="button" id="send-otp-btn" class="btn btn-primary">Verify</button> -->
                                </div>
                                <small id="email-error" class="text-danger d-none"></small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Password <span
                                        style="color: #ef4444;">*</span></label>
                                <input class="form-control" type="password" name="password" id="password"
                                    placeholder="Create a password" required
                                    style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb; transition: border-color 0.3s;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 500; margin-bottom: 8px;">Confirm Password
                                    <span style="color: #ef4444;">*</span></label>
                                <input class="form-control" type="password" name="confirm_password"
                                    id="confirm_password" placeholder="Confirm your password" required
                                    style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb; transition: border-color 0.3s;">
                                <small id="confirm-password-error"
                                    class="text-danger d-none">{{trans('file.Passwords do not match!')}}</small>
                            </div>
                            @if($general_setting->dedicated_ip)
                                <div class="col-md-12 mb-3">
                                    <input class="form-control" type="text" name="custom_domain"
                                        placeholder="Set custom domain if you have any..."
                                        style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e5e7eb;">
                                    <p style="font-size: 13px; color: #6b7280; margin-top: 8px;">You have to put
                                        {{$general_setting->dedicated_ip}} as an A record on your domain control panel. It
                                        may take 24 hours to propagate. <a id="custom-domain-details" href=""
                                            style="color:#ef4444">{{trans('file.Click here for details')}}</a></p>
                                </div>
                            @endif
                            <div class="col-12">
                                <div class="form-check mb-3" style="padding-left: 1.5rem;">
                                    <input class="form-check-input" type="checkbox" id="termsCheck" required
                                        style="margin-top: 0.3rem;">
                                    <label class="form-check-label" for="termsCheck"
                                        style="font-size: 14px; color: #6b7280;">
                                        I agree to the <a href="https://usetillmate.com/page/terms-conditions"
                                            target="_blank" style="color: #667eea;">Terms of Service</a> and <a
                                            href="https://usetillmate.com/page/privacy-policy" target="_blank"
                                            style="color: #667eea;">Privacy Policy</a>
                                    </label>
                                </div>
                                <p id="waiting-msg" class="text-danger mb-3"></p>
                                <input id="submit-btn" type="submit" class="button lg style2 d-block w-100"
                                    value="Get Started"
                                    style="border-radius: 10px; padding: 14px; font-weight: 600; font-size: 16px;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- supplier modal -->
    <div id="custom-domain-details-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" class="modal fade text-left">
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title">{{trans('file.Setting up Dedicated IP')}}</h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span
                            aria-hidden="true"><i class="dripicons-cross"></i></span></button>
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
                    <button type="button" class="close position-absolute" data-bs-dismiss="modal" data-dismiss="modal"
                        aria-label="Close"
                        style="right: 20px; top: 20px; z-index: 10; font-size: 2rem; line-height: 1; padding: 0 0.5rem; opacity: 0.6; background: none; border: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 20px;">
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

            // Smooth scroll with offset for all anchor links (navbar, footer, everywhere)
            $(document).on('click', 'a[href^="#"]', function (e) {
                var href = this.getAttribute('href');

                // Skip if it's just # or empty
                if (href === '#' || href === '#!') {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: 0
                    }, 800);
                    return;
                }

                // Skip if it's a modal or tab trigger
                if ($(this).data('bs-toggle') === 'modal' || $(this).data('bs-toggle') === 'tab') {
                    return;
                }

                var target = $(href);
                if (target.length) {
                    e.preventDefault();
                    var navbarHeight = $('#header-middle').outerHeight() || 100;
                    var targetOffset = target.offset().top;
                    var windowHeight = $(window).height();

                    // For #start-trial, center it on screen
                    if (href === '#start-trial') {
                        var scrollPosition = targetOffset - (windowHeight / 2) + (target.outerHeight() / 2);
                        $('html, body').animate({
                            scrollTop: Math.max(0, scrollPosition)
                        }, 800);
                    } else {
                        // For other links, use standard offset with navbar height
                        $('html, body').animate({
                            scrollTop: targetOffset - navbarHeight - 20
                        }, 800);
                    }
                }
            });

            // Mobile Menu Toggle Functionality
            $(document).ready(function () {
                // Open mobile menu
                $('.mobile-menu-icon').on('click', function () {
                    $('#mobile-nav').addClass('active').fadeIn(300);
                    $('body').addClass('mobile-menu-open');
                });

                // Close mobile menu
                $('.mobile-menu-close-icon').on('click', function () {
                    $('#mobile-nav').removeClass('active').fadeOut(300);
                    $('body').removeClass('mobile-menu-open');
                });

                // Close mobile menu when clicking on a link
                $('.mobile-nav-link').on('click', function () {
                    $('#mobile-nav').removeClass('active').fadeOut(300);
                    $('body').removeClass('mobile-menu-open');
                });

                // Close mobile menu when clicking outside
                $(document).on('click', function (e) {
                    if ($(e.target).closest('#mobile-nav').length === 0 &&
                        $(e.target).closest('.mobile-menu-icon').length === 0 &&
                        $('#mobile-nav').hasClass('active')) {
                        $('#mobile-nav').removeClass('active').fadeOut(300);
                        $('body').removeClass('mobile-menu-open');
                    }
                });
            });

            // Language Dropdown Toggle
            $(document).on('click', '.landing-lang-toggle', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var $dropdown = $(this).closest('.landing-lang-dropdown');
                // Close all other dropdowns
                $('.landing-lang-dropdown').not($dropdown).removeClass('open');
                // Toggle this one
                $dropdown.toggleClass('open');
            });

            // Close language dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.landing-lang-dropdown').length) {
                    $('.landing-lang-dropdown').removeClass('open');
                }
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
            $(document).ready(function () {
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
                    success: function (response) {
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
                    error: function (xhr) {
                        $('#username-status').removeClass('available unavailable checking').addClass('error').text('Error checking availability. Please try again.');
                        setUsernameGroupState('');
                        usernameChecked = false;
                        usernameAvailable = false;
                        updateSubmitButtonState();
                    },
                    complete: function () {
                        $('#check-username-btn').prop('disabled', false);
                    }
                });
            }

            $(".signup-btn").on("click", function () {
                var packageId = $(this).data('package_id');
                var isFreeTrial = $(this).data('free');

                if (!packageId && selectedPackageId) {
                    packageId = selectedPackageId;
                    // Get free trial data from selected card
                    var $selectedCard = $('.pricing-card-wrapper[data-package-id="' + selectedPackageId + '"]');
                    if ($selectedCard.length > 0) {
                        isFreeTrial = $selectedCard.data('free') || 1;
                    }
                }

                $('input[name=package_id]').val(packageId);

                var subscriptionType = $('input[name=subscription_type]').val() || 'monthly';
                var $priceElement = null;

                // Try to find price element in new pricing card structure
                if (selectedPackageId) {
                    $priceElement = $('.pricing-card-wrapper[data-package-id="' + selectedPackageId + '"]').find('.package-price');
                }

                // Fallback to old structure
                if (!$priceElement || $priceElement.length === 0) {
                    $priceElement = $(this).closest('.pricing, .pricing-m').find('.package-price');
                }

                if ($priceElement && $priceElement.length > 0) {
                    if (subscriptionType == 'monthly') {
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
                setTimeout(function () {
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
            $('.pricing-card-wrapper').on('click', function () {
                selectedPackageId = $(this).data('package-id');
                $('.pricing-card-wrapper').removeClass('selected-package');
                $(this).addClass('selected-package');

                // Update the "Start Your Free Trial" button with selected package
                var $signupBtn = $('.signup-btn').not('.pricing-m .signup-btn');
                if ($signupBtn.length > 0) {
                    var $selectedCard = $(this);
                    var packageId = $selectedCard.data('package-id');
                    var isFreeTrial = $selectedCard.data('free') || 1;

                    $signupBtn.attr('data-package_id', packageId);
                    $signupBtn.attr('data-free', isFreeTrial);
                    // Update href to include selected package ID
                    var currentHref = $signupBtn.attr('href');
                    if (currentHref && currentHref.includes('onboarding')) {
                        var newHref;
                        // Handle route parameter format: /onboarding/123
                        if (currentHref.match(/\/onboarding\/\d+/)) {
                            newHref = currentHref.replace(/\/onboarding\/\d+/, '/onboarding/' + packageId);
                        }
                        // Handle query parameter format: /onboarding?package_id=123
                        else if (currentHref.includes('package_id=')) {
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

            // Note: Cards and table now share a unified scroll container (.pricing-unified-scroll)
            // No synchronization needed - they scroll together automatically

            // Pricing tab click handlers
            function updatePricingTabs($activeTab) {
                $('.pricing-tab .nav-link').removeClass('active').attr('aria-selected', 'false')
                    .css({ 'background': 'transparent', 'color': '#042F2F' });
                $activeTab.addClass('active').attr('aria-selected', 'true')
                    .css({ 'background': '#042F2F', 'color': 'white' });
            }

            $("#weekly-tab").on('click', function () {
                $('input[name=subscription_type]').val('weekly');
                updatePricingTabs($(this));
                $('.pricing-card-wrapper[data-package-id="2"]').addClass('pkg2-white');

                $(".package-price").each(function () {
                    var weeklyPrice = $(this).data('weekly');
                    if (weeklyPrice && weeklyPrice !== '') {
                        var plan = weeklyPrice + '/week';
                        $(this).html(plan);
                    } else {
                        var plan = $(this).data('monthly') + '/month';
                        $(this).html(plan);
                    }
                })
            })

            $("#yearly-tab").on('click', function () {
                $('input[name=subscription_type]').val('yearly');
                updatePricingTabs($(this));
                $('.pricing-card-wrapper[data-package-id="2"]').addClass('pkg2-white');

                $(".package-price").each(function () {
                    var plan = $(this).data('yearly') + '/year';
                    $(this).html(plan);
                })
            })

            $("#monthly-tab").on('click', function () {
                $('input[name=subscription_type]').val('monthly');
                updatePricingTabs($(this));
                $('.pricing-card-wrapper[data-package-id="2"]').removeClass('pkg2-white');

                $(".package-price").each(function () {
                    var plan = $(this).data('monthly') + '/month';
                    $(this).html(plan);
                })
            })

            // Username input validation (alphanumeric only)
            $('#username_input').on('input', function () {
                var username = $(this).val();
                var letters = /^[a-zA-Z0-9]*$/;
                if (!letters.test(username)) {
                    // Remove invalid characters
                    username = username.replace(/[^a-zA-Z0-9]/g, '');
                    $(this).val(username);
                }
            });

            $('#password, #confirm_password').on('input', function () {
                $('#confirm-password-error').addClass('d-none');
            });

            // Re-evaluate submit state when any required field changes
            $('#company_name, #username_input, #email, #password, #confirm_password').on('input', function () {
                updateSubmitButtonState();
            });
            $('#termsCheck').on('change', function () {
                updateSubmitButtonState();
            });

            // Auto-generate username button
            $('#auto-generate-username-btn').on('click', function () {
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
            $('#company_name').on('blur', function () {
                if (!$('#username_input').val() && $(this).val().trim()) {
                    var newUsername = generateUsername($(this).val().trim());
                    updateUsernameFields(newUsername);
                    checkUsernameAvailability(newUsername);
                }
            });

            // Check button click
            $('#check-username-btn').on('click', function () {
                var username = $('#username_input').val().trim();
                checkUsernameAvailability(username);
            });

            // Check on Enter key in username input
            $('#username_input').on('keypress', function (e) {
                if (e.which === 13) {
                    e.preventDefault();
                    checkUsernameAvailability($(this).val().trim());
                }
            });

            // Clear status when user types
            $('#username_input').on('input', function () {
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

            $(document).on('submit', '.customer-signup-form', async function (e) {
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
                formData.forEach(function (item) { data[item.name] = item.value; });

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
                } catch (e) { }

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

                $('#stripe-card-form').on('submit', async function (ev) {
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
                        success: function (resp) {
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
                            $('#account-continue').off('click').on('click', function () {
                                window.location.href = loginUrl;
                            });
                        },
                        error: function (xhr) {
                            hideLoading();
                            alert('Account creation failed. Please contact support.');
                            $('#submit-btn').prop('disabled', false);
                        }
                    });
                });
            });

            $('a#custom-domain-details').click(function (e) {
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
            $('.feature-accordion-item').on('click', function () {
                var $item = $(this);
                var feature = $item.data('feature');
                var isActive = $item.hasClass('active');
                var isMobile = window.innerWidth <= 768;

                // If clicking on active item, collapse it
                if (isActive) {
                    $item.removeClass('active');
                    $item.find('.feature-content').slideUp(300);
                    // Show plus, hide cross
                    $item.find('.icon-plus').css('opacity', '1');
                    $item.find('.icon-cross').css('opacity', '0');

                    // Hide mobile image for this card
                    if (isMobile) {
                        $item.find('.feature-mobile-image').slideUp(300);
                    }
                    return;
                }

                // Remove active class from all items
                $('.feature-accordion-item').removeClass('active');

                // Hide all content sections
                $('.feature-accordion-item .feature-content').slideUp(300);

                // Hide all mobile images
                if (isMobile) {
                    $('.feature-mobile-image').slideUp(300);
                }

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

                if (isMobile) {
                    // Mobile: Show image below the expanded card
                    var $mobileImage = $item.find('.feature-mobile-image[data-feature="' + feature + '"]');
                    if ($mobileImage.length > 0) {
                        $mobileImage.slideDown(300);
                    }
                } else {
                    // Desktop: Update the main image container
                    if (newImage) {
                        var $img = $('#feature-image');
                        var baseUrl = '{{url("/")}}/landlord/images/';

                        // Fade out image, change src, fade in
                        $img.css('opacity', '0');
                        setTimeout(function () {
                            $img.attr('src', baseUrl + newImage);
                            $img.css('opacity', '1');
                        }, 300);
                    }

                    // Switch text overlays
                    $('.feature-overlay').css('opacity', '0');
                    $('.feature-overlay[data-feature="' + feature + '"]').css('opacity', '1');
                }
            });

            // Initialize mobile images on page load
            function initMobileImages() {
                if (window.innerWidth <= 768) {
                    // Show mobile image for active card
                    $('.feature-accordion-item.active .feature-mobile-image').show();
                    // Hide desktop image container
                    $('#feature-image-container').hide();
                } else {
                    // Hide all mobile images
                    $('.feature-mobile-image').hide();
                    // Show desktop image container
                    $('#feature-image-container').show();
                }
            }

            // Initialize on page load
            initMobileImages();

            // Handle window resize
            $(window).on('resize', function () {
                initMobileImages();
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

    @if(env('USER_VERIFIED') == 1)
        <script>
            $('#light-theme').on('click', function () {
                var css = $('#switch-style').attr('href');
                css = css.replace('dark', 'light');
                $('#switch-style').attr("href", css);
            })

            $('#dark-theme').on('click', function () {
                var css = $('#switch-style').attr('href');
                css = css.replace('light', 'dark');
                $('#switch-style').attr("href", css);
            })
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('p').forEach(function (p) {
                if (p.textContent.includes('Stock Count and Adjustment')) {
                    p.textContent = p.textContent.replace(' and Adjustment', '');
                }
            });

            // No sync needed - cards and table scroll together as one unit in pricing-container

            // Book a Meeting/Demo button click handler
            const bookMeetingBtn = document.getElementById('bookMeetingBtn');
            if (bookMeetingBtn) {
                bookMeetingBtn.addEventListener('click', function () {
                    $('#calendlyModal').modal('show');
                });
            }

            // Hero section Book a Demo buttons click handler
            const bookDemoButtons = document.querySelectorAll('.book-demo-btn');
            bookDemoButtons.forEach(function (button) {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    $('#calendlyModal').modal('show');
                });
            });
        });

        // FAQ Expand/Collapse Functionality
        document.addEventListener('DOMContentLoaded', function () {
            const faqItems = document.querySelectorAll('.faq-item');

            faqItems.forEach(function (item) {
                const header = item.querySelector('.faq-header');
                const answer = item.querySelector('.faq-answer');
                const icon = item.querySelector('.faq-icon');

                if (!header || !answer || !icon) return;

                header.addEventListener('click', function () {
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
    </script>
</body>

</html>