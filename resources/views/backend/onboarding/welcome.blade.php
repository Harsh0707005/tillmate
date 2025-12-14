<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Let's set up your store! - {{ $general_setting->site_title }}</title>
    <link rel="icon" type="image/png" href="{{url('logo', $general_setting->site_logo)}}" />
    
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
            align-items: center;
        }
        .left-panel {
            flex: 1;
            max-width: 100%;
            background: white;
            border-radius: 12px;
            padding: 40px 120px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            min-height: 100vh;
        }
        @media (max-width: 1200px) {
            .left-panel {
                padding: 40px 60px;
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
        .welcome-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 48px;
            width: 100%;
        }
        .welcome-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 32px;
            text-align: center;
        }
        .welcome-header img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }
        .welcome-header h1 {
            color: #030712;
            font-size: 32px;
            font-weight: 600;
            line-height: 38.40px;
            margin: 0;
        }
        .welcome-header p {
            text-align: center;
            color: #6A7282;
            font-size: 14px;
            font-weight: 400;
            margin: 0;
        }
        .steps-overview {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
            width: 100%;
            max-width: 800px;
        }
        @media (max-width: 600px) {
            .steps-overview {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
            }
        }
        .step-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .step-number {
            width: 32px;
            height: 32px;
            padding: 10px;
            background: white;
            border-radius: 60px;
            border: 1px solid #E5E7EB;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #2D71F8;
            font-size: 16px;
            font-weight: 500;
        }
        .step-label {
            color: #030712;
            font-size: 16px;
            font-weight: 500;
            line-height: 24px;
        }
        .action-buttons {
            width: 100%;
            max-width: 480px;
            display: flex;
            flex-direction: column;
            gap: 8px;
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
    </style>
</head>
<body>
    <div class="onboarding-container">
        <div class="left-panel">
            <div class="header-actions">
                <!-- Language and Help buttons can go here if needed -->
            </div>

            <div class="welcome-content">
                <div class="welcome-header">
                    <img src="https://{{ env('CENTRAL_DOMAIN') }}/landlord/images/logo/logo_icon.png" alt="Logo">
                    <div>
                        <h1>Let's set up your store!</h1>
                        <p>You're just 3 steps away from launching your POS dashboard.</p>
                    </div>
                </div>

                <div class="steps-overview">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <div class="step-label">Account</div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-label">Business Information</div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-label">POS Settings</div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">4</div>
                        <div class="step-label">Subscription Payment Method</div>
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="{{ route('onboarding.step', 1) }}" class="btn-primary-custom">Continue Setup</a>
                    <form method="POST" action="{{ route('onboarding.skip') }}" style="width: 100%;">
                        @csrf
                        <button type="submit" class="btn-secondary-custom" style="width: 100%;">Skip for Now</button>
                    </form>
                </div>
            </div>

            <div class="footer-links">
                <a href="{{url('page/privacy-policy')}}" class="footer-link">Privacy Policy</a>
                <a href="{{url('page/terms-conditions')}}" class="footer-link">Terms of Service</a>
            </div>
        </div>
    </div>
</body>
</html>

