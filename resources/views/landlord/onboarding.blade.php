<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Get Started - {{ $general_setting->site_title }}</title>
    <link rel="icon" type="image/png" href="{{url('landlord/images/logo', $general_setting->site_logo)}}" />
    
    <!-- Font Awesome CSS-->
    <link rel="preload" href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet"></noscript>
    
    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #F3F4F6;
            min-height: 100vh;
        }
        .onboarding-container {
            width: 100%;
            min-height: 100vh;
            padding: 12px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 12px;
        }
        .left-panel {
            flex: 1;
            background: white;
            border-radius: 12px;
            padding: 40px 60px;
            height: calc(-24px + 100vh);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            max-width: 100%;
        }
        @media (min-width: 1200px) {
            .left-panel {
                padding: 40px 120px;
            }
        }
        @media (max-width: 600px) {
            .left-panel {
                margin: auto;
            }
        }
        .right-panel {
            display: flex;
            width: 702px;
            padding: 60px 60px 40px 60px;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
            flex-shrink: 0;
            align-self: flex-start;
            border-radius: 12px;
            background: #1C38B1;
            position: sticky;
            top: 12px;
            height: calc(100vh - 24px);
            max-height: 100vh;
            overflow: hidden;
        }
        @media (max-width: 1199px) {
            .right-panel {
                display: none;
            }
        }
        
        /* Slideshow styles */
        .slideshow-container {
            position: absolute;
            left: -5%;
            top: 15%;
            width: 115%;
            bottom: 0;
            overflow: hidden;
            z-index: 1;
        }
        .slideshow-wrapper {
            display: flex;
            width: 400%; /* 4 slides × 100% */
            height: 100%;
            transition: transform 0.8s ease-in-out;
        }
        .slide {
            width: 25%; /* 100% / 4 slides */
            height: 100%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: bottom;
        }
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
        
        /* Form styles */
        .form-header {
            width: 100%;
            text-align: center;
            margin-bottom: 48px;
        }
        .form-header img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            margin-bottom: 32px;
        }
        .form-header h1 {
            color: #030712;
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .form-header p {
            color: #6A7282;
            font-size: 16px;
        }
        
        /* Progress indicator */
        .progress-indicator {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 32px;
            width: 100%;
        }
        .progress-step {
            width: 40px;
            height: 4px;
            background: #E5E7EB;
            border-radius: 2px;
            transition: background 0.3s ease;
        }
        .progress-step.active {
            background: #2D71F8;
        }
        .progress-step.completed {
            background: #10B981;
        }
        
        /* Form content */
        .form-content {
            width: 100%;
            max-width: 400px;
        }
        .form-step {
            display: none;
        }
        .form-step.active {
            display: block;
        }
        .input-group-custom {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 16px;
        }
        .input-label {
            color: #030712;
            font-size: 14px;
            font-family: 'Public Sans', sans-serif;
            font-weight: 500;
        }
        .input-field-wrapper {
            min-height: 48px;
            padding: 6px 6px 6px 12px;
            background: white;
            box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03);
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: nowrap;
            width: 100%;
            box-sizing: border-box;
        }
        .input-field {
            flex: 1 1 auto;
            min-width: 100px;
            border: none;
            outline: none;
            color: #030712;
            font-size: 16px;
            background: transparent;
        }
        .domain-suffix {
            color: #6A7282;
            font-size: 14px;
            padding: 0 4px;
            user-select: none;
            pointer-events: none;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .auto-generate-btn {
            height: 36px;
            padding: 8px 16px;
            background: white;
            box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset;
            border-radius: 8px;
            border: 1px solid #E5E7EB;
            color: #030712;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s ease;
            flex-shrink: 0;
            margin: 0;
        }
        .auto-generate-btn:hover {
            background: #F9FAFB;
            border-color: #D1D5DB;
        }
        .auto-generate-btn-mobile {
            display: none;
            width: 100%;
            /* height: 48px; */
            margin-bottom: 16px;
            justify-content: center;
        }
        @media (max-width: 600px) {
            .input-field-wrapper {
                flex-wrap: nowrap;
            }

            .input-field {
                min-width: 0;
                flex: 1;
            }

            .domain-suffix {
                flex-shrink: 0;
            }

            .auto-generate-btn-inline {
                display: none;
            }

            .auto-generate-btn-mobile {
                display: flex;
            }
        }
        .input-field-wrapper:focus-within {
            border-color: #2D71F8;
            outline: 2px solid rgba(45, 113, 248, 0.2);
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
            margin-top: 24px;
        }
        .btn-primary-custom:hover {
            background: #1c64f2;
        }
        .btn-primary-custom:disabled {
            background: #9CA3AF;
            cursor: not-allowed;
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
        .helper-text {
            font-size: 12px;
            color: #6A7282;
            margin-top: 4px;
        }
        .error-text {
            font-size: 12px;
            color: #EF4444;
            margin-top: 4px;
        }
        .success-text {
            font-size: 12px;
            color: #10B981;
            margin-top: 4px;
        }
        .password-requirements {
            align-self: stretch;
            padding: 16px;
            background: #F9FAFB;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 12px;
        }
        .password-requirements-title {
            color: #6A7282;
            font-size: 12px;
            font-weight: 400;
        }
        .password-requirements-grid {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
        }
        .password-requirement-column {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-width: 140px;
        }
        .password-requirement-item {
            color: #030712;
            font-size: 12px;
            font-weight: 400;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .password-requirement-item.valid {
            color: #049228;
        }
        .password-requirement-item.valid::before {
            content: '✓';
            color: #049228;
            font-weight: 600;
        }
        .password-strength-bar {
            align-self: stretch;
            height: 4px;
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }
        .password-strength-segment {
            flex: 1 1 0;
            height: 4px;
            background: #F3F4F6;
            border-radius: 4px;
            transition: background 0.3s ease;
        }
        .password-strength-segment.active {
            background: #049228;
        }
        .subdomain-preview {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            background: #F9FAFB;
            border-radius: 8px;
            margin-top: 8px;
        }
        .subdomain-preview span {
            color: #6A7282;
            font-size: 14px;
        }
        .subdomain-preview strong {
            color: #030712;
            font-size: 14px;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .alert-success {
            background: #D1FAE5;
            color: #065F46;
            border: 1px solid #10B981;
        }
        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #EF4444;
        }
        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #2D71F8;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-right: 8px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
        }
        .btn-google:hover {
            background: #F9FAFB;
            border-color: #D1D5DB;
        }
        .btn-google svg {
            width: 20px;
            height: 20px;
        }
    </style>
</head>
<body>
    <div class="onboarding-container">
        <!-- Left Panel -->
        <div class="left-panel">
            <div style="width: 100%; margin: auto;">
                <div class="form-header">
                    <img src="https://{{ env('CENTRAL_DOMAIN') }}/landlord/images/logo/logo_icon.png" alt="Logo">
                    <h1 id="step-title">Let's get started</h1>
                    <p id="step-description">Create your account in a few simple steps</p>
                </div>

                <div class="progress-indicator">
                    <div class="progress-step active" data-step="1"></div>
                    <div class="progress-step" data-step="2"></div>
                    <div class="progress-step" data-step="3"></div>
                </div>

                <div class="form-content" style="margin: auto;">
                    <div id="alert-container"></div>

                    <form id="onboarding-form">
                        @csrf
                        <input type="hidden" name="package_id" value="{{ $package_id ?? 1 }}">
                        <input type="hidden" name="subscription_type" value="free trial">
                        <input type="hidden" name="price" value="0">
                        <input type="hidden" name="company_name" id="company_name" value="">

                        <!-- Step 1: Username & Subdomain -->
                        <div class="form-step active" data-step="1">
                            <div class="input-group-custom">
                                <label class="input-label">Choose a username</label>
                                <div class="input-field-wrapper">
                                    <input type="text" name="name" id="username" class="input-field" placeholder="username" required>
                                    <span class="domain-suffix">.{{ env('CENTRAL_DOMAIN') }}</span>
                                    <button type="button" id="auto-generate-btn" class="auto-generate-btn auto-generate-btn-inline">Auto Generate</button>
                                </div>
                                <input type="hidden" name="tenant" id="subdomain">
                                <span class="helper-text" id="username-helper"></span>
                            </div>

                            <button type="button" id="auto-generate-btn-mobile" class="auto-generate-btn auto-generate-btn-mobile">Auto Generate</button>
                            <button type="button" class="btn-primary-custom" onclick="nextStep(1)">Continue</button>
                        </div>

                        <!-- Step 2: Email -->
                        <div class="form-step" data-step="2">
                            <!-- Google Sign Up Button -->
                            <a href="#" id="google-signup-btn" class="btn-google">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                                </svg>
                                Sign up with Google
                            </a>
                            
                            <div class="divider-or">
                                <span>or</span>
                            </div>
                            
                            <div class="input-group-custom">
                                <label class="input-label">Email Address</label>
                                <div class="input-field-wrapper">
                                    <img src="{{ asset('landlord/images/logo/mail_icon.svg') }}" alt="Email" style="width: 20px; height: 20px; flex-shrink: 0;">
                                    <input type="email" name="email" id="email" class="input-field" placeholder="your@email.com" required>
                                </div>
                                <span class="helper-text">We'll send you important updates here</span>
                            </div>

                            <button type="button" class="btn-secondary-custom" onclick="prevStep(2)">Back</button>
                            <button type="button" class="btn-primary-custom" onclick="nextStep(2)">Continue</button>
                        </div>

                        <!-- Step 3: Password -->
                        <div class="form-step" data-step="3">
                            <div class="input-group-custom">
                                <label class="input-label">Password</label>
                                <div class="input-field-wrapper">
                                    <i class="fa fa-lock" style="color: #030712;"></i>
                                    <input type="password" name="password" id="password" class="input-field" placeholder="Create a strong password" required>
                                    <span id="togglePassword" style="cursor: pointer;">
                                        <i class="fa fa-eye-slash" style="color: #6A7282;"></i>
                                    </span>
                                </div>
                                
                                <div class="password-requirements" id="password-requirements">
                                    <div class="password-requirements-title">Must Include:</div>
                                    <div class="password-requirements-grid">
                                        <div class="password-requirement-column">
                                            <div class="password-requirement-item" id="req-length">At least 8 characters</div>
                                            <div class="password-requirement-item" id="req-lowercase">Lowercase letter</div>
                                        </div>
                                        <div class="password-requirement-column">
                                            <div class="password-requirement-item" id="req-uppercase">Uppercase letter</div>
                                            <div class="password-requirement-item" id="req-number">Number</div>
                                        </div>
                                        <div class="password-requirement-column">
                                            <div class="password-requirement-item" id="req-special">Special character (! @ # $ %)</div>
                                            <div class="password-requirement-item" id="req-no-spaces">No spaces allowed</div>
                                        </div>
                                    </div>
                                    <div class="password-strength-bar">
                                        <div class="password-strength-segment" data-segment="1"></div>
                                        <div class="password-strength-segment" data-segment="2"></div>
                                        <div class="password-strength-segment" data-segment="3"></div>
                                        <div class="password-strength-segment" data-segment="4"></div>
                                        <div class="password-strength-segment" data-segment="5"></div>
                                        <div class="password-strength-segment" data-segment="6"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="input-group-custom">
                                <label class="input-label">Confirm Password</label>
                                <div class="input-field-wrapper">
                                    <i class="fa fa-lock" style="color: #030712;"></i>
                                    <input type="password" name="confirm_password" id="confirm_password" class="input-field" placeholder="Confirm your password" required>
                                </div>
                                <span class="helper-text" id="password-helper"></span>
                            </div>

                            <button type="button" class="btn-secondary-custom" onclick="prevStep(3)">Back</button>
                            <button type="submit" class="btn-primary-custom" id="submit-btn">
                                <span id="submit-text">Start Free Trial</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div style="margin-top: 50px;" class="footer-links">
                <a href="{{url('page/privacy-policy')}}" class="footer-link">Privacy Policy</a>
                <a href="{{url('page/terms-conditions')}}" class="footer-link">Terms of Service</a>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="slideshow-container">
                <div class="slideshow-wrapper" id="slideshowWrapper">
                    <div class="slide" style="object-fit: contain !important;">
                        <img src="https://{{ env('CENTRAL_DOMAIN') }}/landlord/images/logo/login_works_online_offline.png" alt="Works online + offline">
                    </div>
                    <div class="slide" style="object-fit: contain !important;">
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentStep = 1;
        const totalSteps = 3;
        const stepTitles = {
            1: "Choose your identity",
            2: "How can we reach you?",
            3: "Secure your account"
        };
        const stepDescriptions = {
            1: "Pick a username and subdomain for your store",
            2: "We'll send important updates to this email",
            3: "Create a strong password to protect your account"
        };

        function showAlert(message, type = 'error') {
            const alertContainer = document.getElementById('alert-container');
            alertContainer.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            setTimeout(() => {
                alertContainer.innerHTML = '';
            }, 5000);
        }

        function updateProgress(step) {
            document.querySelectorAll('.progress-step').forEach((el, index) => {
                if (index < step - 1) {
                    el.classList.add('completed');
                    el.classList.remove('active');
                } else if (index === step - 1) {
                    el.classList.add('active');
                    el.classList.remove('completed');
                } else {
                    el.classList.remove('active', 'completed');
                }
            });
        }

        function nextStep(step) {
            // Validate current step
            if (step === 1) {
                const username = document.getElementById('username').value.trim();
                if (!username) {
                    showAlert('Please enter a username');
                    return;
                }
                // Validate username format (only alphanumeric)
                if (!/^[a-zA-Z0-9]+$/.test(username)) {
                    showAlert('Username must contain only letters and numbers');
                    return;
                }
                // Set subdomain to same as username
                document.getElementById('subdomain').value = username;
                // Set company_name to username if not provided (for backward compatibility)
                document.getElementById('company_name').value = username;
                // Check subdomain availability
                checkSubdomainAvailability(username, () => {
                    proceedToNextStep(step);
                });
                return;
            } else if (step === 2) {
                const email = document.getElementById('email').value.trim();
                if (!email || !email.includes('@')) {
                    showAlert('Please enter a valid email address');
                    return;
                }
            }

            proceedToNextStep(step);
        }

        function proceedToNextStep(step) {
            if (step < totalSteps) {
                currentStep = step + 1;
                document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
                document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.add('active');
                document.getElementById('step-title').textContent = stepTitles[currentStep];
                document.getElementById('step-description').textContent = stepDescriptions[currentStep];
                updateProgress(currentStep);
            }
        }

        function prevStep(step) {
            if (step > 1) {
                currentStep = step - 1;
                document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
                document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.add('active');
                document.getElementById('step-title').textContent = stepTitles[currentStep];
                document.getElementById('step-description').textContent = stepDescriptions[currentStep];
                updateProgress(currentStep);
            }
        }

        function checkSubdomainAvailability(subdomain, callback) {
            $.ajax({
                url: '{{ route("check.username.availability") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    username: subdomain
                },
                success: function(response) {
                    const helper = document.getElementById('username-helper');
                    if (response.available) {
                        helper.textContent = '✓ Available';
                        helper.className = 'success-text';
                        callback();
                    } else {
                        helper.textContent = '✗ This username is already taken';
                        helper.className = 'error-text';
                        showAlert('This username is already taken. Please choose another one.');
                    }
                },
                error: function() {
                    showAlert('Error checking username availability');
                }
            });
        }

        // Auto-generate username function
        function generateRandomUsername() {
            const adjectives = ['smart', 'quick', 'bright', 'swift', 'prime', 'elite', 'pro', 'max', 'ultra', 'mega', 'super', 'nova', 'apex', 'zen', 'flow', 'peak', 'core', 'base', 'edge', 'wave'];
            const nouns = ['store', 'shop', 'mart', 'hub', 'zone', 'spot', 'place', 'base', 'core', 'lab', 'works', 'co', 'pro', 'plus', 'hub', 'space', 'box', 'vault', 'deck', 'pad'];
            const numbers = ['1', '2', '3', '4', '5', '6', '7', '8', '9'];
            
            const adjective = adjectives[Math.floor(Math.random() * adjectives.length)];
            const noun = nouns[Math.floor(Math.random() * nouns.length)];
            const number = numbers[Math.floor(Math.random() * numbers.length)];
            
            // Combine: adjective + noun + number (e.g., "smartstore5")
            return adjective + noun + number;
        }

        // Auto-generate button click handler
        function handleAutoGenerate() {
            const generated = generateRandomUsername();
            document.getElementById('username').value = generated;
            document.getElementById('subdomain').value = generated;
            document.getElementById('username-helper').textContent = '';
            document.getElementById('username-helper').className = 'helper-text';
            
            // Auto-check the generated username
            checkSubdomainAvailability(generated, function() {
                // Username is available, proceed
            });
        }

        // Auto-generate button click (inline - desktop)
        const autoGenerateBtn = document.getElementById('auto-generate-btn');
        if (autoGenerateBtn) {
            autoGenerateBtn.addEventListener('click', handleAutoGenerate);
        }

        // Auto-generate button click (mobile)
        const autoGenerateBtnMobile = document.getElementById('auto-generate-btn-mobile');
        if (autoGenerateBtnMobile) {
            autoGenerateBtnMobile.addEventListener('click', handleAutoGenerate);
        }

        // Google Sign Up button click handler
        const googleSignupBtn = document.getElementById('google-signup-btn');
        if (googleSignupBtn) {
            googleSignupBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const username = document.getElementById('username').value.trim();
                const packageId = document.querySelector('input[name="package_id"]').value;
                
                if (!username) {
                    showAlert('Please go back and choose a username first');
                    return;
                }
                
                // Redirect to Google OAuth with username as parameter
                const googleAuthUrl = '{{ route("auth.google") }}?username=' + encodeURIComponent(username) + '&package_id=' + encodeURIComponent(packageId);
                window.location.href = googleAuthUrl;
            });
        }

        // Password toggle
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const icon = $(this).find('i');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            } else {
                passwordField.type = 'password';
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            }
        });

        // Password validation
        function validatePassword(password) {
            const requirements = {
                length: password.length >= 8,
                lowercase: /[a-z]/.test(password),
                uppercase: /[A-Z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[!@#$%]/.test(password),
                noSpaces: !/\s/.test(password)
            };
            
            // Update requirement items
            document.getElementById('req-length').classList.toggle('valid', requirements.length);
            document.getElementById('req-lowercase').classList.toggle('valid', requirements.lowercase);
            document.getElementById('req-uppercase').classList.toggle('valid', requirements.uppercase);
            document.getElementById('req-number').classList.toggle('valid', requirements.number);
            document.getElementById('req-special').classList.toggle('valid', requirements.special);
            document.getElementById('req-no-spaces').classList.toggle('valid', requirements.noSpaces);
            
            // Calculate strength (number of met requirements)
            const metRequirements = Object.values(requirements).filter(r => r).length;
            const totalRequirements = Object.keys(requirements).length;
            
            // Update strength bar (6 segments for 6 requirements)
            document.querySelectorAll('.password-strength-segment').forEach((segment, index) => {
                const segmentNum = parseInt(segment.getAttribute('data-segment'));
                // Each segment represents approximately 1 requirement
                if (metRequirements >= segmentNum) {
                    segment.classList.add('active');
                } else {
                    segment.classList.remove('active');
                }
            });
            
            return Object.values(requirements).every(r => r);
        }

        // Real-time password validation
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            validatePassword(password);
            
            // Also check confirmation if it has a value
            const confirmPassword = document.getElementById('confirm_password').value;
            if (confirmPassword) {
                const helper = document.getElementById('password-helper');
                if (password !== confirmPassword) {
                    helper.textContent = '✗ Passwords do not match';
                    helper.className = 'error-text';
                } else {
                    helper.textContent = '✓ Passwords match';
                    helper.className = 'success-text';
                }
            }
        });

        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const helper = document.getElementById('password-helper');
            
            if (confirmPassword && password !== confirmPassword) {
                helper.textContent = '✗ Passwords do not match';
                helper.className = 'error-text';
            } else if (confirmPassword && password === confirmPassword) {
                helper.textContent = '✓ Passwords match';
                helper.className = 'success-text';
            } else {
                helper.textContent = '';
            }
        });

        // Form submission
        document.getElementById('onboarding-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                showAlert('Passwords do not match');
                return;
            }

            const submitBtn = document.getElementById('submit-btn');
            const submitText = document.getElementById('submit-text');
            submitBtn.disabled = true;
            submitText.innerHTML = '<span class="loading-spinner"></span>Creating your account...';

            const formData = new FormData(this);

            $.ajax({
                url: '{{ route("tenant.checkout") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        showAlert('Account created successfully! Redirecting...', 'success');
                        setTimeout(() => {
                            window.location.href = response.redirect_url;
                        }, 1500);
                    } else {
                        showAlert(response.message || 'An error occurred. Please try again.');
                        submitBtn.disabled = false;
                        submitText.textContent = 'Start Free Trial';
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'An error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showAlert(errorMessage);
                    submitBtn.disabled = false;
                    submitText.textContent = 'Start Free Trial';
                }
            });
        });

        // Slideshow functionality (same as login page)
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
                // Use percentage-based transform (each slide is 25% of wrapper width)
                slideshowWrapper.style.transform = `translateX(-${index * 25}%)`;
                
                heroTitle.style.opacity = '0';
                setTimeout(function() {
                    heroTitle.innerHTML = slides[index].text;
                    heroTitle.style.opacity = '1';
                }, 250);
                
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
            
            setInterval(nextSlide, 4000);
            
            dots.forEach((dot, index) => {
                dot.addEventListener('click', function() {
                    currentSlide = index;
                    updateSlide(currentSlide);
                });
            });
            
            updateSlide(0);
        })();
    </script>
</body>
</html>

