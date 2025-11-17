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
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;700&display=swap" rel="stylesheet">

    @if(isset($general_setting->fb_pixel_script))
    {!!$general_setting->fb_pixel_script!!}
    @endif

    <style>
    @media (max-width: 767px) {
        .logo img {
            width: 300px !important;
            height: auto !important;
        }
    }
    
    /* Background color white */
    body {
        background-color: white !important;
    }
    
    /* Menu hover color white */
    .main-menu ul li a:hover,
    .main-menu ul li a:focus {
        color: white !important;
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

        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-7">
                    <div class="mobile-menu-icon d-lg-none"><i class="ti-menu"></i></div>
                    <div class="logo">
                        <a href="{{url('/')}}">
                            <img class="lazy" src="landlord/images/logo/tillmate.png" alt="Brand logo" width="160">
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-flex d-xl-flex middle-column justify-content-center">
                    <div id="main-menu" class="main-menu">
                        <ul class="pl-0">
                            <li><a href="{{url('/')}}#features">{{trans('file.Features')}}</a></li>

                            <li><a href="{{url('/')}}#faq">{{trans('file.FAQ')}}</a></li>

                            <li><a href="{{url('/')}}#packages">{{trans('file.Pricing')}}</a></li>

                            <li><a href="{{url('/blog')}}">{{trans('file.Blog')}}</a></li>

                            <li><a href="{{url('/')}}#contact">{{trans('file.Contact')}}</a></li>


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
                </div>

                <div class="col-lg-3 col-5" style="text-align:right">
                    <ul class="offset-menu-wrapper p-0 d-none d-lg-flex d-xl-flex">
                        <!-- <li class="has-dropdown">
                            <i class="fa fa-globe" aria-hidden="true"></i> {{$present_lang->name}}
                            <div class="dropdown">
                                @foreach($languages as $language)
                                <a href="{{url('switch-landing-page-language/'.$language->id)}}">{{$language->name}}</a>
                                @endforeach
                            </div>
                        </li> -->

                        <li>
                            <a class="button style2" href="#packages">{{trans('file.Try Now')}}</a>
                        </li>
                    </ul>
                    <a class="button style2 d-lg-none" href="#packages">{{trans('file.Try Now')}}</a>
                </div>
            </div>
        </div>
        <nav id="mobile-nav">
            <div class="mobile-menu-close-icon d-lg-none" styel="line-height:50px"><i class="ti-close"></i></div>
            <div class="container"></div>
        </nav>
    </header>

    <section class="hero mt-0">
        <div class="container">
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center hero-text mb-5" style="display: flex; justify-content: center;">
                    <div style="display: flex; width: 984px; flex-direction: column; align-items: center; gap: 40px;">
                        <div style="padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; background: rgba(255, 255, 255, 0.60); border-radius: 26px; outline: 4px rgba(224.74, 224.74, 224.74, 0.28) solid; backdrop-filter: blur(6.95px); justify-content: center; align-items: flex-start; gap: 10px; display: inline-flex">
                            <div style="color: #185953; font-size: 16px; font-family: Poppins; font-weight: 500; line-height: 24px; word-wrap: break-word">Secure • Fast setup • Cancel anytime</div>
                        </div>
                        <div style="text-align: center; font-family: Poppins; font-size: 70px; font-style: normal; font-weight: 500; line-height: 68px; letter-spacing: -1.4px; background: linear-gradient(274deg, #021A3A 25.19%, #2C93D3 73.23%, #47CBFF 77.42%); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            Run Your Shop<br/>Smarter With AI
                        </div>
                        <div style="width: 912px; color: #656565; text-align: center; text-shadow: 0 4px 10px rgba(0, 0, 0, 0.10); font-family: Poppins; font-size: 20px; font-style: normal; font-weight: 400; line-height: 28px; letter-spacing: -0.28px;">
                            Tillmate unifies POS, payments, inventory, digital products, and AI support into one operating system for small and growing businesses across the Caribbean + Central America.
                        </div>
                        <a href="#packages" class="button lg style2">{{$hero->button_text}}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="hero-img" style="margin-top:0; padding-top:20px;">
            <div class="col-md-6 offset-md-3 text-center mb-5">
                    <h2 class="heading">How it Works</h2>
                </div>

        <div class="responsive-video-container" style="position:relative; width:90%; max-width:900px; margin:0 auto; margin-top:0;">
            <iframe src="https://www.youtube.com/embed/N8zYDqaP1oE?si=u0LZ2dlgflH06uSe&autoplay=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen
                style="box-shadow: 0 5px 15px rgba(44, 44, 44, 0.3); position:absolute; top:0; left:0; width:100%; height:100%; max-width:900px; max-height:506px; border-radius:8px; z-index:9;"
            ></iframe>
        </div>
        <style>
            .responsive-video-container { padding-top: 30%; }
            @media (max-width: 767px) {
                .responsive-video-container { padding-top: 56%; }
            }
        </style>
    </section>
    <section style="padding-top:0px;">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3 text-center mb-5">
                    <h2 class="heading">{{ __('file.Testimonials') }}</h2>
                </div>
            </div>
            <div class="swiper mySwiper swiper-container-horizontal swiper-container-autoheight" style="border-bottom:1px solid #ddd">
                <div class="swiper-wrapper" style="height: 348px;">
                @foreach($testimonials as $testimonial)
                    <div class="swiper-slide swiper-slide-active" style="width: 563px; margin-right: 50px;">
                        <div class="review">
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="review-text">
                                {!!$testimonial->text!!}
                            </div>
                            <div class="reviewer"><img src="{{asset('/landlord/images/testimonial')}}/{{$testimonial->image}}" alt="{{$testimonial->name}}" /> {{$testimonial->name}}@if($testimonial->business_name), {{$testimonial->business_name}}@endif</div>
                        </div>
                    </div>
                @endforeach
                </div>
                <div class="swiper-nav-next" tabindex="0" role="button" aria-label="Next slide" aria-disabled="false"><i class="ti-arrow-right"></i></div>
                <div class="swiper-nav-prev swiper-button-disabled" tabindex="0" role="button" aria-label="Previous slide" aria-disabled="true"><i class="ti-arrow-left"></i></div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
        </div>
    </section>

    @if(count($modules) > 0)
    <section id="features" class="">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3 text-center mb-5">
                    @if($module_description)
                        <h2 class="heading">{{$module_description->heading}}</h2>
                        {!! $module_description->sub_heading !!}
                    @endif
                </div>
                @foreach($modules as $module)
                <div class="col-md-4">
                    <div class="feature">
                        <div class="icon m-auto mb-3">
                            <i class="{{$module->icon}}"></i>
                        </div>
                        <h3>{{$module->name}}</h3>
                        <p>{{$module->description}}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if(count($features) > 0)
    <section class="grey-bg">
        <div class="container">
            <div class="row">
                @foreach($features as $feature)
                <div class="col-md-3 feature2">
                    <div class="icon">
                        <i class="{{$feature->icon}}"></i>
                    </div>
                    <h4 class="h6">{{$feature->name}}</h4>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if(count($faqs) > 0)
    <section id="faq" class="accordion pb-0" id="accordionExample">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3 text-center mb-5">
                    @if($faq_description)
                        <h2 class="heading">{{$faq_description->heading}}</h2>
                        <p class="lead">{{$faq_description->sub_heading}}</p>
                    @else
                        <h2 class="heading">Frequently A3ed Questions</h2>
                        <p class="lead">Have questions? we have answered common ones below.</p>
                    @endif
                </div>
                <div class="col-md-6 offset-md-3 mb-5">
                    @foreach($faqs as $key => $faq)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="{{'heading'.$key}}">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="{{'#collapse'.$key}}" aria-expanded="false" aria-controls="{{'collapse'.$key}}">
                            {{$faq->question}}
                        </button>
                        </h2>
                        <div id="{{'collapse'.$key}}" class="accordion-collapse collapse" aria-labelledby="{{'heading'.$key}}" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                {!!$faq->answer!!}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    <section id="packages" class="grey-bg">
        <div class="container">
            <div class="col-md-6 offset-md-3 text-center mb-5">
                <h2 class="heading">{{ trans('file.Pricing Plans') }}</h2>
                <ul class="nav nav-tabs pricing-tab" id="pricingTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly-tab-pane" type="button" role="tab" aria-controls="monthly-tab-pane" aria-selected="true">{{ trans('file.Monthly') }}</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="yearly-tab" data-bs-toggle="tab" data-bs-target="#yearly-tab-pane" type="button" role="tab" aria-controls="yearly-tab-pane" aria-selected="false">{{ trans('file.Yearly') }} <span class="badge">Save 20%</span></button>
                    </li>
                </ul>
            </div>
            <div class="d-none d-lg-flex d-xl-flex justify-content-between mb-5">
                <div class="col" style="min-width: 300px;">
                    <div class="pricing">
                        <div class="sticker">
                            <div class="pricing-header">
                                <span class="h3">{{ trans('file.Plan') }}</span>
                            </div>
                            <div class="price">
                                <span class="h4">{{ trans('file.Price') }}</span>
                            </div>
                        </div>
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
                    </div>
                </div>
                @foreach($packages as $package)
                <?php $package_features = json_decode($package->features); ?>
                <div class="col">
                    <div class="pricing">
                        <div class="sticker">
                            <div class="pricing-header">
                                <span class="h3">{{ $package->name }}</span>
                            </div>
                            <div class="price">
                                <div>
                                    <span class="h4"><span class="currency-code">$</span> <span class="package-price" data-monthly="{{ $package->monthly_fee }}" data-yearly="{{ $package->yearly_fee }}">{{ $package->monthly_fee }}/month USD</span></span><br>
                                    @if($general_setting->disable_frontend_signup)
                                        <a class="button style2 mt-2" href="{{ url('/') }}#contact">{{ trans('file.Contact') }}</a>
                                    @else
                                        <button data-bs-toggle="modal" data-bs-target="#signupModal" data-free="{{ $package->is_free_trial }}" data-package_id="{{ $package->id }}" class="button style2 signup-btn mt-2">Sign Up</button>
                                    @endif
                                </div>
                            </div>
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
                        <button data-bs-toggle="modal" data-bs-target="#signupModal" data-free="{{ $package->is_free_trial }}" data-package_id="{{ $package->id }}" class="button style2 d-block w-100 signup-btn mt-2">Sign Up</button>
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

    @if(count($blogs) > 0)
    <section id="blog">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3 text-center mb-5">
                    <h2 class="heading">{{ __('file.Blog') }}</h2>
                </div>
                @foreach($blogs as $blog)
                <div class="col-md-4">
                    <a href="{{url('/blog')}}/{{$blog->slug}}">
                        <div class="blog-item">
                            <img src="{{asset('landlord/images/blog')}}/{{$blog->featured_image}}" alt="{{$blog->title}}"/>
                            <h4 class="mt-3">{{$blog->title}}</h4>
                        </div>
                    </a>
                </div>
                @endforeach
                <div class="col-md-6 offset-md-3 text-center mt-3 mb-5">
                    <a href="{{url('blog')}}" class="button style1">See All</a>
                </div>
            </div>
        </div>

    </section>
    @endif

    <section id="contact" class="grey-bg">
        <div class="container mb-5">
            <div class="row align-items-center min-vh-25">
                <div class="col-md-12 text-center">
                    <h3 class="heading mb-4">{{ __('file.Contact Us') }}</h3>
                    
                    <div class="row align-items-center justify-content-center">
                        <div class="col-md-3">
                            <div class="contact-item text-center d-flex align-items-center justify-content-center">
                                <i class="fa fa-phone fa-lg text-primary"></i>
                                <span class="ml-2">&nbsp;&nbsp;&nbsp;{{$general_setting->phone}}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="contact-item text-center d-flex align-items-center justify-content-center">
                                <i class="fa fa-envelope fa-lg text-primary"></i>
                                <span class="ml-2">&nbsp;&nbsp;&nbsp;{{$general_setting->email}}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="contact-item text-center d-flex align-items-center justify-content-center">
                                <span class="text-muted">{{ __('file.Connect with Us') }}:</span>
                                <ul class="footer-social p-0 m-0 d-inline-flex list-unstyled ml-2">
                                    @foreach($socials as $social)
                                    <li class="mx-2">
                                        <a href="{{$social->link}}" class="social-link">
                                            <i class="{{$social->icon}}"></i>
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer section Starts-->
    <div class="footer-wrapper">
        <div class="container">
            <!-- @if(!env('USER_VERIFIED'))
            <div class="mt-5 mb-5 cta">
                <h3 class="h1 mb-5">Start your software subscription business</h3>
                <a class="button lg style2" href="https://lion-coders.com/software/salepro-saas-pos-inventory-saas-php-script">Get SalePro SAAS</a>
            </div>
            @endif -->
            <hr>
            <div class="d-flex justify-content-between mt-5">
                <div class="footer-links">
                    @foreach($pages as $page)
                    <a href="{{url('page/'.$page->slug)}}">{{$page->title}}</a>
                    @endforeach
                </div>
                <div class="footer-bottom">
                    <p class="copyright">&copy; {{$general_setting->site_title}} {{date('Y')}}. All rights reserved</p>
                </div>
            </div>
        </div>
    </div>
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
                $('input[name=package_id]').val($(this).data('package_id'));
                if($('input[name=subscription_type]').val() == 'monthly') {
                    $('input[name=price]').val($(this).parent().parent().find('.package-price').data('monthly'));
                } else {
                    $('input[name=price]').val($(this).parent().parent().find('.package-price').data('yearly'));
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

            $("#yearly-tab").on('click', function(){
                $('input[name=subscription_type]').val('yearly');

                $(".package-price").each(function(){
                    var plan = $(this).data('yearly')+'/year';
                    $(this).html(plan);
                })
            })
            $("#monthly-tab").on('click', function(){
                $('input[name=subscription_type]').val('monthly');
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
        });
    </script>
</body>
</html>
