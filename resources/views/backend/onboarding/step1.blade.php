<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profile Setup - {{ $general_setting->site_title }}</title>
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
            align-items: flex-start;
            gap: 12px;
        }
        .left-panel {
            flex: 1;
            max-width: 100%;
            background: white;
            border-radius: 12px;
            padding: 40px 60px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            min-height: calc(100vh - 24px);
        }
        @media (max-width: 768px) {
            .onboarding-container {
                padding: 8px;
            }
            .left-panel {
                padding: 20px 16px;
                min-height: auto;
                width: 100%;
                max-width: 100%;
            }
            .form-content {
                padding: 0;
                max-width: 100%;
                gap: 24px;
            }
            .form-title {
                font-size: 24px;
                line-height: 28.8px;
            }
            .name-fields {
                flex-direction: column;
                gap: 0;
            }
            .header-actions {
                flex-wrap: wrap;
            }
            .footer-links {
                flex-direction: column;
                gap: 12px;
                align-items: center;
            }
            .photo-upload-container {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
            .photo-content-wrapper {
                display: flex;
                align-items: center;
                gap: 12px;
                width: 100%;
            }
            .photo-info {
                flex: 1;
            }
            .upload-btn {
                width: 100%;
                margin-top: 0;
            }
            .photo-action-buttons {
                width: 100%;
            }
            .remove-photo-btn,
            .change-photo-btn {
                flex: 1;
            }
            .input-field-wrapper {
                min-height: 44px;
                padding: 6px 10px;
            }
            .input-field {
                font-size: 16px;
            }
            .phone-input-wrapper {
                flex-wrap: nowrap;
            }
            .country-code {
                flex-shrink: 0;
            }
            .country-code {
                padding: 6px 10px 6px 12px;
            }
            .btn-primary-custom,
            .btn-secondary-custom {
                height: 44px;
                font-size: 16px;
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
        .header-actions {
            width: 100%;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 12px;
        }
        .form-content {
            flex: 1;
            width: 100%;
            max-width: 648px;
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 32px;
        }
        @media (max-width: 768px) {
            .form-content {
                padding: 0;
            }
        }
        .form-title {
            color: #030712;
            font-size: 32px;
            font-weight: 600;
            line-height: 38.40px;
        }
        .input-group-custom {
            display: flex;
            flex-direction: column;
            gap: 16px;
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
        .photo-upload-container {
            padding: 16px;
            box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03);
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .photo-content-wrapper {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
        }
        .photo-preview {
            width: 64px;
            height: 64px;
            border-radius: 100px;
            background: #F3F4F6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .photo-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .photo-info-title {
            color: #161924;
            font-size: 16px;
            font-weight: 500;
            line-height: 24px;
        }
        .photo-info-desc {
            color: #5A5C66;
            font-size: 12px;
            font-weight: 400;
            line-height: 18px;
        }
        .upload-btn {
            height: 36px;
            padding: 0 16px;
            background: white;
            box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset;
            border-radius: 9px;
            border: 1px solid #E5E7EB;
            color: #030712;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .photo-action-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
            align-self: stretch;
        }
        .remove-photo-btn,
        .change-photo-btn {
            height: 36px;
            padding: 0 16px;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex: 1 0 0;
            border-radius: 9px;
            border: 1px solid #E5E7EB;
            background: #FFF;
            box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.12px;
            cursor: pointer;
            display: flex;
            text-align: center;
        }
        .remove-photo-btn {
            color: #D54033;
        }
        .change-photo-btn {
            color: #030712;
        }
        .phone-input-wrapper {
            padding: 4px;
            background: white;
            box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03);
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
        }
        .country-code {
            padding: 8px 12px 8px 14px;
            background: #F9FAFB;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .country-code img {
            width: 20px;
            height: 20px;
            border-radius: 999px;
        }
        .country-code select {
            border: none;
            background: transparent;
            color: #030712;
            font-size: 14px;
            font-weight: 500;
            outline: none;
        }
        .phone-input {
            flex: 1;
            padding: 8px 12px;
            border: none;
            outline: none;
            color: #6A7282;
            font-size: 16px;
            background: transparent;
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
        }
        .btn-primary-custom:disabled {
            background: #D1D5DC;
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
            margin-top: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-message {
            padding: 12px 16px;
            background: #FEE2E2;
            border-radius: 8px;
            border: 1px solid #FCA5A5;
            color: #991B1B;
            font-size: 14px;
            display: none;
        }
        .error-message.show {
            display: block;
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
        .name-fields {
            display: flex;
            gap: 12px;
        }
        .name-fields .input-group-custom {
            flex: 1;
        }
        .step-indicator {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            margin-bottom: 40px;
        }
        .step-indicator-item {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .step-indicator-circle {
            width: 40px;
            height: 40px;
            padding: 10px;
            background: white;
            border-radius: 60px;
            border: 4px solid #E5E7EB;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #1C38B1;
            font-size: 18px;
            font-weight: 500;
            position: relative;
        }
        .step-indicator-circle.active {
            border-color: #E99F00;
        }
        .step-indicator-line {
            width: 280px;
            height: 4px;
            background: #E5E7EB;
            transform: rotate(90deg);
        }
        .step-indicator-text {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .step-indicator-title {
            color: white;
            font-size: 18px;
            font-weight: 500;
        }
        .step-indicator-desc {
            color: #D1D5DC;
            font-size: 14px;
            font-weight: 400;
        }
    </style>
</head>
<body>
    <div class="onboarding-container">
        <div class="left-panel">
            <div class="header-actions">
                <!-- Language and Help buttons -->
            </div>

            <div class="form-content">
                <h1 class="form-title">Profile Setup</h1>

                <div id="error-message" class="error-message"></div>

                <form id="profile-form" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="input-group-custom">
                        <label class="input-label">Profile Photo</label>
                        <div class="photo-upload-container">
                            <div class="photo-content-wrapper">
                                <div class="photo-preview" id="photo-preview">
                                    @if($user->image)
                                        <img src="{{ asset('images/' . $user->image) }}" alt="Profile" id="preview-image">
                                    @else
                                        <div style="width: 25.60px; height: 25.60px;" id="default-icon"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
  <path d="M21.3342 23.4669H4.26758V21.3336C4.26758 18.3881 6.6554 16.0002 9.60091 16.0002H16.0009C18.9464 16.0002 21.3342 18.3881 21.3342 21.3336V23.4669ZM12.8009 13.8669C9.26629 13.8669 6.40091 11.0015 6.40091 7.46689C6.40091 3.93227 9.26629 1.06689 12.8009 1.06689C16.3355 1.06689 19.2009 3.93227 19.2009 7.46689C19.2009 11.0015 16.3355 13.8669 12.8009 13.8669Z" fill="#6A7282"/>
</svg></div>
                                    @endif
                                </div>
                                <div class="photo-info">
                                    <div class="photo-info-title">Upload your photo</div>
                                    <div class="photo-info-desc">formats allowed are *png, *jpg. up to 10 MB with a minimum size of 400px by 400px</div>
                                </div>
                            </div>
                            <label for="profile_photo" class="upload-btn" id="upload-btn-label" style="{{ $user->image ? 'display: none;' : 'display: flex;' }}">Upload</label>
                            <div class="photo-action-buttons" id="photo-action-buttons" style="{{ $user->image ? 'display: flex;' : 'display: none;' }}">
                                <button type="button" class="remove-photo-btn" id="remove-photo-btn">Remove</button>
                                <label for="profile_photo" class="change-photo-btn" id="change-photo-label">Change</label>
                            </div>
                            <input type="file" id="profile_photo" name="profile_photo" accept="image/png,image/jpeg" style="display: none;">
                        </div>
                    </div>

                    <div class="name-fields">
                        <div class="input-group-custom">
                            <label class="input-label">First Name</label>
                            <div class="input-field-wrapper">
                                <i class="fa fa-user" style="color: #030712;"></i>
                                <input type="text" name="first_name" id="first_name" class="input-field" placeholder="Enter your first name" required value="{{ explode(' ', $user->name)[0] ?? '' }}">
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label class="input-label">Last Name</label>
                            <div class="input-field-wrapper">
                                <i class="fa fa-user" style="color: #030712;"></i>
                                <input type="text" name="last_name" id="last_name" class="input-field" placeholder="Enter your last name" required value="{{ isset(explode(' ', $user->name)[1]) ? explode(' ', $user->name)[1] : '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="input-group-custom">
                        <label class="input-label">WhatsApp Number</label>
                        <div class="phone-input-wrapper">
                            <div class="country-code">
                                <img src="https://flagcdn.com/w20/jm.png" alt="JM">
                                <span style="color: #030712; font-size: 14px; font-weight: 500;">+1-876</span>
                            </div>
                            <input type="hidden" name="country_code" value="+1-876">
                            <input type="tel" name="phone" id="phone" class="phone-input" placeholder="Enter your WhatsApp number" required value="{{ (!empty($user->phone) && $user->phone !== '00000000' && $user->phone !== '0000000000') ? $user->phone : '' }}" style="overflow: hidden;">
                        </div>
                    </div>

                    <div class="input-group-custom">
                        <label class="input-label">Password</label>
                        <div class="input-field-wrapper">
                            <i class="fa fa-lock" style="color: #030712;"></i>
                            <input type="password" name="password" id="password" class="input-field" placeholder="Enter your password">
                            <span id="togglePassword" style="cursor: pointer;">
                                <i class="fa fa-eye-slash" style="color: #6A7282;"></i>
                            </span>
                        </div>
                        <small style="color: #6A7282; font-size: 12px;">Leave blank to keep current password</small>
                    </div>

                    <div class="input-group-custom">
                        <label class="input-label">Confirm Password</label>
                        <div class="input-field-wrapper">
                            <i class="fa fa-lock" style="color: #030712;"></i>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="input-field" placeholder="Confirm your password">
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 8px; margin-bottom: 16px;">
                        <button type="submit" class="btn-primary-custom" id="submit-btn">Continue</button>
                        <a href="{{ route('onboarding.welcome') }}" class="btn-secondary-custom" style="text-decoration: none; text-align: center;">Back</a>
                    </div>
                </form>
            </div>

            <div class="footer-links">
                <a href="{{url('page/privacy-policy')}}" class="footer-link">Privacy Policy</a>
                <a href="{{url('page/terms-conditions')}}" class="footer-link">Terms of Service</a>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div style="flex: 1 1 0; flex-direction: column; justify-content: space-between; align-items: flex-start; display: flex; width: 100%;">
                <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 40px; display: flex;">
                    <div data-property-1="Profile" style="width: 40px; height: 40px; position: relative; overflow: hidden;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
  <path d="M26.875 18.75C26.875 20.1097 26.4718 21.439 25.7164 22.5695C24.9609 23.7001 23.8872 24.5813 22.631 25.1017C21.3747 25.622 19.9924 25.7582 18.6588 25.4929C17.3251 25.2276 16.1001 24.5728 15.1386 23.6114C14.1772 22.6499 13.5224 21.4249 13.2571 20.0912C12.9918 18.7576 13.128 17.3753 13.6483 16.1191C14.1687 14.8628 15.0499 13.7891 16.1805 13.0336C17.311 12.2782 18.6403 11.875 20 11.875C21.8227 11.8771 23.5702 12.6021 24.8591 13.8909C26.1479 15.1798 26.8729 16.9273 26.875 18.75ZM36.25 20C36.25 23.2139 35.297 26.3557 33.5114 29.028C31.7258 31.7003 29.1879 33.7831 26.2186 35.013C23.2493 36.243 19.982 36.5648 16.8298 35.9378C13.6776 35.3107 10.7821 33.7631 8.50952 31.4905C6.23692 29.2179 4.68926 26.3224 4.06225 23.1702C3.43524 20.018 3.75704 16.7507 4.98696 13.7814C6.21689 10.8121 8.29969 8.27419 10.972 6.48862C13.6443 4.70305 16.7861 3.75 20 3.75C24.3084 3.75455 28.439 5.46806 31.4855 8.51454C34.5319 11.561 36.2455 15.6916 36.25 20ZM33.75 20C33.748 18.1493 33.3728 16.318 32.6468 14.6156C31.9208 12.9132 30.8589 11.3747 29.5247 10.0921C28.1905 8.80949 26.6113 7.80915 24.8816 7.15088C23.1519 6.4926 21.3072 6.18992 19.4578 6.26094C12.0984 6.54531 6.22969 12.675 6.25001 20.0391C6.25706 23.3914 7.49348 26.6248 9.72501 29.1266C10.6338 27.8085 11.7882 26.6779 13.125 25.7969C13.239 25.7216 13.3745 25.6857 13.5108 25.6948C13.6471 25.7038 13.7766 25.7572 13.8797 25.8469C15.5784 27.3162 17.7493 28.1248 19.9953 28.1248C22.2413 28.1248 24.4122 27.3162 26.1109 25.8469C26.214 25.7572 26.3436 25.7038 26.4799 25.6948C26.6162 25.6857 26.7517 25.7216 26.8656 25.7969C28.2041 26.6775 29.3602 27.808 30.2703 29.1266C32.5129 26.6157 33.7517 23.3665 33.75 20Z" fill="white"/>
</svg>
                    </div>
                    <div style="align-self: stretch; color: white; font-size: 32px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 38.40px; word-wrap: break-word;">Complete these steps to get your store ready!</div>
                </div>

                <div style="position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: 32px; width: 100%; padding-left: 0;">
                    <div style="width: 4px; height: calc(100% - 20px); position: absolute; left: 20px; top: 10px; background: #E5E7EB; z-index: 0;"></div>

                    <div style="display: flex; align-items: center; gap: 16px; position: relative; z-index: 1;">
                        <div style="display: flex; width: 40px; height: 40px; padding: 10px; justify-content: center; align-items: center; gap: 10px; border-radius: 60px; border: 4px solid #E99F00; background: #FFF; flex-shrink: 0;">
                            <div style="color: #1C38B1; font-family: 'Inter', sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px;">1</div>
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px;">
                            <div style="color: #FFF; font-family: 'Inter', sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px;">Profile Setup</div>
                            <div style="color: #D1D5DC; font-family: 'Inter', sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.14px;">Create your account information</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 16px; position: relative; z-index: 1;">
                        <div style="display: flex; width: 40px; height: 40px; padding: 10px; justify-content: center; align-items: center; gap: 10px; border-radius: 60px; border: 4px solid #E5E7EB; background: #FFF; flex-shrink: 0;">
                            <div style="color: #1C38B1; font-family: 'Inter', sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px;">2</div>
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px;">
                            <div style="color: #FFF; font-family: 'Inter', sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px;">Business Information</div>
                            <div style="color: #D1D5DC; font-family: 'Inter', sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.14px;">Tell us about your store</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 16px; position: relative; z-index: 1;">
                        <div style="display: flex; width: 40px; height: 40px; padding: 10px; justify-content: center; align-items: center; gap: 10px; border-radius: 60px; border: 4px solid #E5E7EB; background: #FFF; flex-shrink: 0;">
                            <div style="color: #1C38B1; font-family: 'Inter', sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px;">3</div>
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px;">
                            <div style="color: #FFF; font-family: 'Inter', sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px;">POS Settings</div>
                            <div style="color: #D1D5DC; font-family: 'Inter', sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.14px;">Set up your business basics</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 16px; position: relative; z-index: 1;">
                        <div style="display: flex; width: 40px; height: 40px; padding: 10px; justify-content: center; align-items: center; gap: 10px; border-radius: 60px; border: 4px solid #E5E7EB; background: #FFF; flex-shrink: 0;">
                            <div style="color: #1C38B1; font-family: 'Inter', sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px;">4</div>
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px;">
                            <div style="color: #FFF; font-family: 'Inter', sans-serif; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px;">Payment Setup</div>
                            <div style="color: #D1D5DC; font-family: 'Inter', sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.14px;">Input your card to ensure uninterrupted access after trial</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Photo upload preview
        // Photo upload handling
        const photoInput = document.getElementById('profile_photo');
        const photoPreview = document.getElementById('photo-preview');
        const uploadBtnLabel = document.getElementById('upload-btn-label');
        const photoActionButtons = document.getElementById('photo-action-buttons');
        const removePhotoBtn = document.getElementById('remove-photo-btn');
        const defaultIcon = document.getElementById('default-icon');

        function showImagePreview(imageSrc) {
            photoPreview.innerHTML = `<img src="${imageSrc}" alt="Profile" id="preview-image">`;
            uploadBtnLabel.style.display = 'none';
            photoActionButtons.style.display = 'flex';
        }

        function resetToDefault() {
            photoPreview.innerHTML = `<div style="width: 25.60px; height: 25.60px;" id="default-icon"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
  <path d="M21.3342 23.4669H4.26758V21.3336C4.26758 18.3881 6.6554 16.0002 9.60091 16.0002H16.0009C18.9464 16.0002 21.3342 18.3881 21.3342 21.3336V23.4669ZM12.8009 13.8669C9.26629 13.8669 6.40091 11.0015 6.40091 7.46689C6.40091 3.93227 9.26629 1.06689 12.8009 1.06689C16.3355 1.06689 19.2009 3.93227 19.2009 7.46689C19.2009 11.0015 16.3355 13.8669 12.8009 13.8669Z" fill="#6A7282"/>
</svg></div>`;
            uploadBtnLabel.style.display = 'flex';
            photoActionButtons.style.display = 'none';
            photoInput.value = '';
        }

        // Check if there's an initial image
        const initialImage = photoPreview.querySelector('img');
        if (initialImage) {
            showImagePreview(initialImage.src);
        }

        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    showImagePreview(e.target.result);
                };
                reader.readAsDataURL(file);
            }
        });

        removePhotoBtn.addEventListener('click', function() {
            resetToDefault();
        });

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

        // Form submission
        document.getElementById('profile-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const errorDiv = document.getElementById('error-message');
            errorDiv.classList.remove('show');

            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;

            if (password && password !== passwordConfirmation) {
                errorDiv.textContent = 'Passwords do not match';
                errorDiv.classList.add('show');
                return;
            }

            const formData = new FormData(this);
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';

            $.ajax({
                url: '{{ route("onboarding.update", 1) }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        window.location.href = '{{ route("onboarding.step", 2) }}';
                    } else {
                        errorDiv.textContent = response.message || 'An error occurred';
                        errorDiv.classList.add('show');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Continue';
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'An error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        errorMessage = errors.join(', ');
                    }
                    errorDiv.textContent = errorMessage;
                    errorDiv.classList.add('show');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Continue';
                }
            });
        });

    </script>
</body>
</html>

