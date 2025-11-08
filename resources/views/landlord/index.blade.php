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
                <div class="col-md-8 offset-md-2 text-center hero-text mb-5">
                    <h1 class="heading" style="color: #0d141d !important;">{{$hero->heading}}</h1>
                    <h2 class="sub-heading light h5 mb-5"><strong style="font-weight:700;">Tillmate</strong> is the all-in-one POS and inventory system built for small businesses. Sell, track stock, and manage staff all from your phone, tablet, or computer.</h2>
                    <a href="#packages" class="button lg style2">{{$hero->button_text}}</a>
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
                            <p>Tilly AI</p>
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
                            @if($package->is_free_trial)
                                <p>{{ $general_setting->free_trial_limit }} days</p>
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
                        <span class="h4"><span class="currency-code">$</span> <span class="package-price" data-monthly="{{ $package->monthly_fee }}" data-yearly="{{ $package->yearly_fee }}">{{ $package->monthly_fee }}/month</span></span>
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
                        <p>{{ __('Warehouses') }}</p>
                        <p>{{ __('Products') }}</p>
                        <p>{{ __('Invoices') }}</p>
                        <p>{{ __('Users') }}</p>
                        <p>{{ __('Employees') }}</p>
                        <p>Ticketing Support</p>
                        <p>WhatsApp Support</p>
                        <p>Priority Support</p>
                    </div>
                    <div class="pricing-details">
                        @if($package->is_free_trial)
                            <p>{{ $general_setting->free_trial_limit }} days</p>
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
            <div class="modal-content">
                <button type="button" class="close position-absolute" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" style="right: 15px; top: 15px; z-index: 10; font-size: 2.5rem; line-height: 1; padding: 0 0.5rem;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body" style="padding: 30px;">
                    <div class="col-md-8 offset-md-2">
                        <div class="text-center mb-3">
                            @if($tenant_signup_description)
                                <h2 class="heading">{{$tenant_signup_description->heading}}</h2>
                                <p class="lead mb-3">{{$tenant_signup_description->sub_heading}}</p>
                            @endif
                        </div>
                        <form action="{{route('tenant.checkout')}}" method="POST"  class="form row customer-signup-form">
                            @csrf
                            <div class="col-12">
                                <input type="hidden" name="package_id" value="1">
                                <input type="hidden" name="subscription_type" value="monthly">
                                <input type="hidden" name="price" value="">
                                <input type="hidden" name="phone_number" value="">
                                <input type="hidden" name="name" id="auto-username">
                                <input type="hidden" name="tenant" id="auto-subdomain">
                                <label class="form-label">Company Name <span style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="company_name" id="company_name" placeholder="Company Name" required>
                            </div>
                            <div class="col-md-12 mt-3">
                                <label class="form-label">Email <span style="color: red;">*</span></label>
                                <div class="input-group">
                                    <input class="form-control mt-0" type="email" name="email" id="email" placeholder="Email" required>
                                    <!-- <button type="button" id="send-otp-btn" class="btn btn-primary">Verify</button> -->
                                </div>
                                <small id="email-error" class="text-danger d-none"></small>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Password <span style="color: red;">*</span></label>
                                <input class="form-control" type="password" name="password" id="password" placeholder="Password" required>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Confirm Password <span style="color: red;">*</span></label>
                                <input class="form-control" type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                                <small id="confirm-password-error" class="text-danger d-none">{{trans('file.Passwords do not match!')}}</small>
                            </div>
                            @if($general_setting->dedicated_ip)
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="custom_domain"  placeholder="Set custom domain if you have any...">
                                <p>You have to put {{$general_setting->dedicated_ip}} as an A record on your domain control panel. It may take 24 hours to propagate. <a id="custom-domain-details" href="" style="color:red">{{trans('file.Click here for details')}}</a></p>
                            </div>
                            @endif
                            <div class="col-12 mt-3">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="termsCheck" required>
                                    <label class="form-check-label" for="termsCheck">
                                        I agree to the <a href="https://tillmatepos.com/page/terms-conditions" target="_blank">Terms of Service</a> and <a href="https://tillmatepos.com/page/privacy-policy" target="_blank">Privacy Policy</a>
                                    </label>
                                </div>
                                <p id="waiting-msg" class="text-danger mb-3"></p>
                                <input id="submit-btn" type="submit" class="button lg style2 d-block w-100" value="Submit">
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
    <div id="accountDetailsModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Your Account is Ready</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Use these details to sign in to your account:</p>
                    <div class="mb-2"><strong>Company</strong>: <span id="acc-company"></span></div>
                    <div class="mb-2"><strong>Username</strong>: <span id="acc-username"></span></div>
                    <div class="mb-2"><strong>Email</strong>: <span id="acc-email"></span></div>
                    <div class="mb-2"><strong>Password</strong>: <span id="acc-password"></span></div>
                    <div class="mb-2"><strong>Login URL</strong>: <a id="acc-login-url" href="#" target="_blank"></a></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="account-continue">Continue to Login</button>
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

            $(".signup-btn").on("click", function () {
                $('input[name=package_id]').val($(this).data('package_id'));
                if($('input[name=subscription_type]').val() == 'monthly') {
                    $('input[name=price]').val($(this).parent().parent().find('.package-price').data('monthly'));
                } else {
                    $('input[name=price]').val($(this).parent().parent().find('.package-price').data('yearly'));
                }
                // $('html, body').animate({
                //     scrollTop: $("#customer-signup").offset().top
                // });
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

            $('input[name=tenant]').on('input', function () {
                var tenant = $(this).val();
                var letters = /^[a-zA-Z0-9]+$/;
                if(!letters.test(tenant)) {
                    alert('Tenant name must be alpha numeric(a-z and 0-9)!');
                    tenant = tenant.substring(0, tenant.length-1);
                    $('input[name=tenant]').val(tenant);
                }
            });

            $('#password, #confirm_password').on('input', function() {
                $('#confirm-password-error').addClass('d-none');
            });

            $(document).on('submit', '.customer-signup-form', async function(e) {
                e.preventDefault();
                var password = $('#password').val();
                var confirmPassword = $('#confirm_password').val();
                if (password !== confirmPassword) {
                    $('#confirm-password-error').removeClass('d-none');
                    return;
                }
                
                // Auto-generate username and subdomain from company name
                var companyName = $('#company_name').val().trim();
                
                // Generate username: lowercase, strip spaces/symbols, remove spaces/hyphens completely
                var username = companyName.toLowerCase()
                    .replace(/[^a-z0-9]/g, '') // Remove all non-alphanumeric characters
                    .trim();
                
                // Generate subdomain: lowercase, strip spaces/symbols, remove spaces/hyphens completely
                // Database names cannot contain hyphens, so we remove all special characters
                var subdomain = companyName
                    .trim() // Strip leading/trailing whitespace
                    .toLowerCase()
                    .replace(/[^a-z0-9]/g, '') // Remove all characters except alphanumeric
                    .trim();
                
                // Add random 3-4 digit suffix to reduce collision probability
                var randomSuffix = Math.floor(Math.random() * 9000) + 1000; // Random 4-digit number
                
                // Only add suffix if username/subdomain is not empty
                if (username) {
                    username = username + randomSuffix;
                }
                if (subdomain) {
                    subdomain = subdomain + randomSuffix;
                }
                
                // Set the hidden fields
                $('#auto-username').val(username);
                $('#auto-subdomain').val(subdomain);
                
                $('#submit-btn').prop('disabled', true);
                $('p#waiting-msg').text('Creating subscription...');

                // Stripe Subscriptions Integration
                const stripePublicKey = '{{ env("STRIPE_PUBLIC_KEY") }}';
                if (!stripePublicKey || stripePublicKey === '') {
                    $('p#waiting-msg').text('Stripe is not configured. Please contact support.');
                    $('#submit-btn').prop('disabled', false);
                    return;
                }
                
                const stripe = Stripe(stripePublicKey);
                let formData = $(this).serializeArray();
                let data = {};
                formData.forEach(function(item) { data[item.name] = item.value; });
                
                // Step 1: Create subscription on backend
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
                    $('p#waiting-msg').text('Failed to create subscription: ' + err.message);
                    $('#submit-btn').prop('disabled', false);
                    return;
                }
                
                // Always collect card details (even for trial subscriptions)
                // This ensures card is on file for when trial ends
                $('p#waiting-msg').text('Enter card details to start your trial...');
                let stripeModal = $(
                    '<div id="stripe-modal" style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;">' +
                    '<div style="background:#fff;padding:32px;border-radius:8px;max-width:400px;width:100%">' +
                    '<h4>Enter Payment Details</h4>' +
                    '<p class="text-muted small">💳 Your card will be saved but <strong>not charged during your trial period</strong>. Billing starts after your trial ends.</p>' +
                    '<form id="stripe-card-form"><div id="card-element" style="padding:12px;border:1px solid #ccc;border-radius:4px;"></div>' +
                    '<button type="submit" class="btn btn-primary mt-3 w-100">Start Trial</button></form>' +
                    '<div id="stripe-card-errors" class="text-danger mt-2"></div>' +
                    '</div></div>'
                );
                $('body').append(stripeModal);
                
                const elements = stripe.elements();
                const card = elements.create('card');
                card.mount('#card-element');
                
                $('#stripe-card-form').on('submit', async function(ev) {
                    ev.preventDefault();
                    $('#stripe-card-errors').text('');
                    $('p#waiting-msg').text('Processing...');
                    
                    let result;
                    let paymentMethodId = null;
                    
                    // Check if this is a payment (no trial) or setup (with trial)
                    if (subscriptionData.intent_type === 'setup') {
                        // Trial subscription - just saving card
                        $('p#waiting-msg').text('Saving payment method...');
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
                        $('p#waiting-msg').text('Processing payment...');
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
                        $('#stripe-card-errors').text(result.error.message);
                        $('p#waiting-msg').text('Failed. Please try again.');
                        return;
                    }
                    
                    // Step 3: Set payment method as default
                    if (paymentMethodId) {
                        $('p#waiting-msg').text('Setting up payment method...');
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
                        } catch (err) {
                            console.error('Failed to set default payment method:', err);
                            // Continue anyway - subscription is created
                        }
                    }
                    
                    // Step 4: Card saved/payment successful, create tenant
                    $('#stripe-modal').remove();
                    
                    if (subscriptionData.intent_type === 'setup') {
                        $('p#waiting-msg').text('Trial started! Creating your account...');
                    } else {
                        $('p#waiting-msg').text('Payment successful! Creating your account...');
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
                            // Prepare and show account details modal
                            var tenant = $('#auto-subdomain').val();
                            var company = $('#company_name').val();
                            var username = $('#auto-username').val();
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
                            $('p#waiting-msg').text('Account creation failed. Please contact support.');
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
