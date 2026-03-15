<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{$general_setting->site_title}}</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <link rel="manifest" href="{{url('manifest.json')}}">
    @if(!config('database.connections.saleprosaas_landlord'))
    <link rel="icon" type="image/png" href="{{url('logo', $general_setting->site_logo)}}" />
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css">
    <!-- Font Awesome CSS-->
    <link rel="preload" href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet"></noscript>
    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @else
    <link rel="icon" type="image/png" href="{{url('../../logo', $general_setting->site_logo)}}" />
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="<?php echo asset('../../vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css">
    <!-- Font Awesome CSS-->
    <link rel="preload" href="<?php echo asset('../../vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="<?php echo asset('../../vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet"></noscript>
    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @endif

    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #F3F4F6;
        }
        .login-container {
            width: 100%;
            min-height: 100vh;
            padding: 12px;
            display: flex;
            justify-content: center;
            align-items: stretch;
            gap: 12px;
        }
        .left-panel {
            flex: 1;
            background: white;
            border-radius: 12px;
            padding: 40px 60px; /* Reduced padding for smaller screens */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            max-width: 100%;
        }
        .right-panel {
            display: flex;
            width: 702px;
            padding: 60px 60px 40px 60px;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
            flex-shrink: 0;
            align-self: stretch;
            border-radius: 12px;
            background: #1C38B1;
            position: relative;
            overflow: hidden;
        }
        @media (max-width: 1199px) {
            .right-panel {
                display: none; /* Hidden on mobile */
            }
        }
        @media (min-width: 1200px) {
            .left-panel {
                padding: 40px 120px;
            }
        }
        .header-actions {
            width: 100%;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 12px;
        }
        .action-btn {
            height: 40px;
            padding: 0 16px;
            background: white;
            box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03);
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: #0A0A0A;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
        }
        .login-form-section {
            width: 100%;
            max-width: 400px;
            display: flex;
            flex-direction: column;
            gap: 48px;
        }
        .form-title {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 32px;
            text-align: center;
        }
        .form-title h1 {
            color: #030712;
            font-size: 32px;
            font-weight: 600;
            margin: 0;
            font-family: 'Inter', sans-serif; /* Geist fallback */
        }
        .input-group-custom {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 12px;
        }
        .input-label {
            color: #030712;
            font-size: 14px;
            font-family: 'Public Sans', sans-serif;
            font-weight: 500;
        }
        .input-field-wrapper {
            height: 48px;
            padding: 8px 12px;
            background: white;
            box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03);
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .input-field-wrapper:focus-within {
            border-color: #2D71F8;
            outline: 2px solid rgba(45, 113, 248, 0.2);
        }
        .input-field {
            flex: 1;
            border: none;
            outline: none;
            color: #030712;
            font-size: 16px;
            background: transparent;
        }
        .input-field::placeholder {
            color: #6A7282;
        }
        .btn-primary-custom {
            height: 48px;
            width: 100%;
            background: #2D71F8;
            box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);
            border-radius: 12px;
            border: none;
            border-top: 1px solid rgba(255, 255, 255, 0.30);
            color: white;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
        }
        .btn-primary-custom:hover {
            background: #1c64f2;
        }
        .btn-secondary-custom {
            height: 48px;
            width: 100%;
            background: white;
            box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            color: #030712;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            margin-top: 8px;
        }
        .footer-links {
            display: flex;
            gap: 24px;
        }
        .footer-link {
            color: #030712;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }
        /* Right Panel Styles */
        .carousel-dots {
            align-self: stretch;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            display: inline-flex;
            z-index: 2;
        }
        .dot {
            width: 12px;
            height: 12px;
            padding: 1px;
            background: #030712;
            opacity: 0.56;
            border-radius: 100px;
            cursor: pointer;
            transition: opacity 0.3s ease;
        }
        .dot.active {
            background: white;
            opacity: 1;
        }
        .hero-title {
            width: 282px;
            color: white;
            font-size: 32px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            line-height: 38.40px;
            word-wrap: break-word;
            z-index: 2;
            white-space: pre-line;
            transition: opacity 0.5s ease;
        }
        .slideshow-container {
            position: absolute;
            left: -36px;
            top: 158px;
            width: 810px;
            height: 901px;
            overflow: hidden;
            z-index: 1;
        }
        .slideshow-wrapper {
            display: flex;
            width: 3240px; /* 810px * 4 images */
            height: 901px;
            transition: transform 0.8s ease-in-out;
        }
        .slide {
            width: 810px;
            height: 901px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        
        /* Divider with OR text */
        .divider-or {
            display: flex;
            align-items: center;
            margin: 20px 0;
            width: 100%;
        }
        .divider-or::before,
        .divider-or::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #E5E7EB;
        }
        .divider-or span {
            padding: 0 16px;
            color: #6A7282;
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Google button styles */
        .btn-google {
            height: 48px;
            width: 100%;
            background: white;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            color: #030712;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 8px;
        }
        .btn-google:hover {
            background: #F9FAFB;
            border-color: #D1D5DB;
            color: #030712;
            text-decoration: none;
        }
        .btn-google svg {
            width: 20px;
            height: 20px;
        }
    </style>
  </head>
  <body>
    <div class="login-container">
        <!-- Left Side -->
        <div class="left-panel">
            <div class="header-actions">
                <!-- Language (Mockup as per design, functionally can be hooked up if needed) -->
                <!-- <div class="action-btn">
                    <span>🇺🇸</span>
                    <span>EN</span>
                    <i class="fa fa-chevron-down" style="font-size: 10px;"></i>
                </div> -->
                <!-- Help -->
                <!-- <div class="action-btn">
                    <i class="fa fa-question-circle-o"></i>
                    <span>Help</span>
                </div> -->
            </div>

            <div class="login-form-section">
                <div class="form-title">
                    <img src="https://{{ env('CENTRAL_DOMAIN') }}/landlord/images/logo/logo_icon.png" style="width: 40px; height: 40px; object-fit: contain;" alt="Logo" onerror="this.style.display='none'">
                    <h1>Continue with email</h1>
                </div>

                <div style="width: 100%;">
                    @if(session()->has('delete_message'))
                    <div class="alert alert-danger alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('delete_message') }}</div>
                    @endif
                    @if(session()->has('message'))
                    <div class="alert alert-success alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{!! session()->get('message') !!}</div>
                    @endif
                    @if(session()->has('not_permitted'))
                    <div class="alert alert-danger alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('not_permitted') }}</div>
                    @endif
                    @if(session()->has('error'))
                        <div class="alert alert-danger alert-dismissible text-center">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            {{ session()->get('error') }}
                        </div>
                    @endif

                    <!-- Google Login Button -->
                    <a href="{{ route('auth.google.login') }}" class="btn-google">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        Continue with Google
                    </a>
                    
                    <div class="divider-or">
                        <span>or</span>
                    </div>

                    <form method="POST" action="{{ route('login') }}" id="login-form">
                        @csrf
                        <div class="input-group-custom">
                            <label class="input-label">Email</label>
                            <div class="input-field-wrapper">
                                <i class="fa fa-envelope-o" style="color: #030712;"></i>
                                <input id="login-username" type="text" name="name" required class="input-field" placeholder="Enter your username or email" value="" style="overflow: hidden;">
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label class="input-label">{{__('db.Password')}}</label>
                            <div class="input-field-wrapper">
                                <i class="fa fa-lock" style="color: #030712;"></i>
                                <input id="login-password" type="password" name="password" required class="input-field" placeholder="Enter your password" value="" style="overflow: hidden;">
                                <span id="togglePassword" style="cursor: pointer;">
                                    <i class="fa fa-eye-slash" style="color: #6A7282;"></i>
                                </span>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
                             <a href="{{ route('password.request') }}" class="forgot-pass" style="color: #2D71F8; font-size: 12px; font-weight: 500; text-decoration: none;">{{__('db.Forgot Password?')}}</a>
                        </div>

                        <button type="submit" class="btn-primary-custom">Login</button>
                        <!-- <div class="btn-secondary-custom">Back</div> -->
                    </form>
                </div>
            </div>

            <div class="footer-links">
                <a href="#" class="footer-link">Privacy Policy</a>
                <a href="#" class="footer-link">Terms of Service</a>
            </div>
        </div>

        <!-- Right Side -->
        <div class="right-panel">
            <div class="slideshow-container">
                <div class="slideshow-wrapper" id="slideshowWrapper">
                    <div class="slide">
                        <img src="https://{{ env('CENTRAL_DOMAIN') }}/landlord/images/logo/login_works_online_offline.png" alt="Works online + offline">
                    </div>
                    <div class="slide">
                        <img src="https://{{ env('CENTRAL_DOMAIN') }}/landlord/images/logo/login_unified_payments.png" alt="Unified payments">
                    </div>
                    <div class="slide">
                        <img src="https://{{ env('CENTRAL_DOMAIN') }}/landlord/images/logo/login_staff_permission.png" alt="Staff permissions">
                    </div>
                    <div class="slide">
                        <img src="https://{{ env('CENTRAL_DOMAIN') }}/landlord/images/logo/login_smart_inventory.png" alt="Smart inventory">
                    </div>
                </div>
            </div>

            <div class="hero-title" id="heroTitle">Works<br>online + offline</div>
            <div class="carousel-dots" id="carouselDots">
                <div class="dot active" data-slide="0"></div>
                <div class="dot" data-slide="1"></div>
                <div class="dot" data-slide="2"></div>
                <div class="dot" data-slide="3"></div>
            </div>
        </div>
    </div>

    <!-- Existing Scripts -->
    @if(!config('database.connections.saleprosaas_landlord'))
    <script type="text/javascript" src="<?php echo asset('vendor/jquery/jquery.min.js') ?>"></script>
    @else
    <script type="text/javascript" src="<?php echo asset('../../vendor/jquery/jquery.min.js') ?>"></script>
    @endif
    
    <script type="text/javascript" src="<?php echo asset('vendor/bootstrap/js/bootstrap.min.js') ?>"></script>

    <script>
        // Show alerts for a few seconds
        $("div.alert").delay(4000).slideUp(800);

        $('#togglePassword').click(function() {
            var passwordField = $("#login-password"); 
            var icon = $(this).find("i"); 

            if (passwordField.attr("type") === "password") {
                passwordField.attr("type", "text"); 
                icon.removeClass("fa-eye-slash").addClass("fa-eye"); 
            } else {
                passwordField.attr("type", "password"); 
                icon.removeClass("fa-eye").addClass("fa-eye-slash"); 
            }
        });

        // Slideshow functionality
        (function() {
            const slides = [
                { text: "Works<br>online + offline" },
                { text: "Unified payments across 24+ markets" },
                { text: "Staff permissions" },
                { text: "Smart inventory + expiry tracking" }
            ];
            
            let currentSlide = 0;
            const slideshowWrapper = document.getElementById('slideshowWrapper');
            const heroTitle = document.getElementById('heroTitle');
            const dots = document.querySelectorAll('.dot');
            const totalSlides = slides.length;
            
            function updateSlide(index) {
                // Update image position (right to left transition)
                slideshowWrapper.style.transform = `translateX(-${index * 810}px)`;
                
                // Update text with fade effect
                heroTitle.style.opacity = '0';
                setTimeout(function() {
                    heroTitle.innerHTML = slides[index].text;
                    heroTitle.style.opacity = '1';
                }, 250);
                
                // Update dots
                dots.forEach((dot, i) => {
                    if (i === index) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }
            
            function nextSlide() {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateSlide(currentSlide);
            }
            
            // Auto-advance slides every 4 seconds
            setInterval(nextSlide, 4000);
            
            // Click on dots to navigate
            dots.forEach((dot, index) => {
                dot.addEventListener('click', function() {
                    currentSlide = index;
                    updateSlide(currentSlide);
                });
            });
            
            // Initialize first slide
            updateSlide(0);
        })();

        if ('serviceWorker' in navigator ) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/salepro/service-worker.js').then(function(registration) {
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                }, function(err) {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
    </script>

    <!-- Demo Switcher (Hidden by default or added if needed, preserving code structure) -->
    @if(!env('USER_VERIFIED') && !config('database.connections.saleprosaas_landlord'))
      <div class="switch-theme" id="switch-theme" style="background-color:rgba(255,255,255,0.9);border:1px solid #999;padding:15px;position:fixed;bottom:0px;left:0px;right:0px;z-index:99; display: none;"> <!-- Hidden for new design unless needed -->
        <div class="row">
          <div class="col-md-4 text-center">
            <div class="" style="font-size:11px;color:#666;margin-bottom:15px">Login as</div>
            <button type="submit" class="btn btn-sm btn-success admin-btn">Admin</button>
            <button type="submit" class="btn btn-sm btn-info staff-btn">Staff</button>
            <button type="submit" class="btn btn-sm btn-dark customer-btn">Customer</button>
          </div>
          <div class="col-md-8 text-center">
            <hr class="d-lg-none d-md-none d-sm-block">
            <div class="text-center" style="font-size:11px;color:#666;margin-bottom:15px">Premium Add-ons</div>
            <a href="?demo_db_name=saleprop_salepro" class="btn btn-primary btn-sm demo-btn">Default</a>
            <a href="?demo_db_name=saleprop_ecom" class="btn btn-primary btn-sm demo-btn">eCommerce</a>
            <a href="https://lion-coders.com/software/salepro-saas-pos-inventory-saas-php-script"  target="_blank" class="btn btn-primary btn-sm">SAAS</a>
            <br><br>
          </div>
        </div>
      </div>
      <script>
         // Preserve demo scripts
        $('.demo-btn').on('click', function(e) {
            e.preventDefault();
            $("input[name='name']").focus().val('admin');
            $("input[name='password']").focus().val('admin');
            let form = $('#login-form');
            form.attr('action', $(this).attr('href'));
            form.submit();
        });
        $('.admin-btn').on('click', function(){
            $("input[name='name']").focus().val('admin');
            $("input[name='password']").focus().val('admin');
            $('#login-form').submit();
        });
        $('.staff-btn').on('click', function(){
            $("input[name='name']").focus().val('staff');
            $("input[name='password']").focus().val('staff');
            $('#login-form').submit();
        });
        $('.customer-btn').on('click', function(){
            $("input[name='name']").focus().val('james');
            $("input[name='password']").focus().val('james');
            $('#login-form').submit();
        });
      </script>
    @endif
  </body>
</html>