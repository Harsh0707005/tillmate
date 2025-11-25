<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Business Information - {{ $general_setting->site_title }}</title>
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
        .form-content {
            flex: 1;
            width: 100%;
            max-width: 648px;
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 32px;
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
        .logo-upload-container {
            padding: 16px 16px 16px 24px;
            box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03);
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .logo-preview {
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
        .logo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .logo-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .logo-info-title {
            color: #161924;
            font-size: 16px;
            font-weight: 500;
            line-height: 24px;
        }
        .logo-info-desc {
            width: 233px;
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
        .select-field {
            flex: 1;
            border: none;
            outline: none;
            color: #030712;
            font-size: 16px;
            background: transparent;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }
        .select-wrapper {
            position: relative;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .select-arrow {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .select-arrow::after {
            content: '';
            width: 8px;
            height: 4px;
            border-bottom: 1.5px solid #030712;
            border-right: 1.5px solid #030712;
            transform: rotate(45deg);
            display: inline-block;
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
            <div style="width: 100%;">
                <div class="form-content">
                    <h1 class="form-title">Business Information</h1>

                    <form id="business-form" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="input-group-custom">
                            <label class="input-label">Store Logo</label>
                            <div class="logo-upload-container">
                                <div class="logo-preview" id="logo-preview">
                                    @if(!empty($general_setting->site_logo))
                                        <img src="{{ url('logo', $general_setting->site_logo) }}" alt="Store Logo">
                                    @else
                                        <div style="width: 25.6px; height: 25.6px; background: #6A7282;"></div>
                                    @endif
                                </div>
                                <div class="logo-info">
                                    <div class="logo-info-title">Upload your logo</div>
                                    <div class="logo-info-desc">formats allowed are *png, *jpg. up to 10 MB with a minimum size of 400px by 400px</div>
                                </div>
                                <label for="business_logo" class="upload-btn">Upload</label>
                                <input type="file" id="business_logo" name="business_logo" accept="image/png,image/jpeg" style="display: none;">
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label class="input-label">Store Name</label>
                            <div class="input-field-wrapper">
                                <i class="fa fa-building" style="color: #030712;"></i>
                                <input type="text" name="company_name" id="company_name" class="input-field" placeholder="Enter your store name" required value="{{ $general_setting->site_title ?? ($user->company_name ?? '') }}">
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label class="input-label">Store Address</label>
                            <div class="input-field-wrapper">
                                <i class="fa fa-map-marker" style="color: #030712;"></i>
                                <input type="text" name="address" id="address" class="input-field" placeholder="Where your store operate" value="{{ $general_setting->address ?? '' }}">
                            </div>
                        </div>

                        <div style="display: flex; gap: 16px;">
                            <div class="input-group-custom" style="width: 300px;">
                                <label class="input-label">Country</label>
                                <div class="input-field-wrapper">
                                    <i class="fa fa-globe" style="color: #030712;"></i>
                                    <div class="select-wrapper">
                                        <select name="country" id="country" class="select-field">
                                            <option value="">Select your country</option>
                                            @php $countryValue = $general_setting->country ?? ''; @endphp
                                            <option value="United States" {{ $countryValue === 'United States' ? 'selected' : '' }}>United States</option>
                                            <option value="United Kingdom" {{ $countryValue === 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                            <option value="Jamaica" {{ $countryValue === 'Jamaica' ? 'selected' : '' }}>Jamaica</option>
                                            <option value="India" {{ $countryValue === 'India' ? 'selected' : '' }}>India</option>
                                            <option value="Other" {{ $countryValue === 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <div class="select-arrow"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="input-group-custom" style="flex: 1;">
                                <label class="input-label">Currency</label>
                                <div class="input-field-wrapper">
                                    <div class="select-wrapper">
                                        @php $currencyValue = $general_setting->currency ?? 'USD'; @endphp
                                        <select name="currency" id="currency" class="select-field">
                                            <option value="USD" {{ $currencyValue === 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                            <option value="EUR" {{ $currencyValue === 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                            <option value="GBP" {{ $currencyValue === 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                                            <option value="JMD" {{ $currencyValue === 'JMD' ? 'selected' : '' }}>JMD - Jamaican Dollar</option>
                                            <option value="INR" {{ $currencyValue === 'INR' ? 'selected' : '' }}>INR - Indian Rupee</option>
                                        </select>
                                        <div class="select-arrow"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                            <button type="submit" class="btn-primary-custom" id="submit-btn">Continue</button>
                            <a href="{{ route('onboarding.step', 1) }}" class="btn-secondary-custom" style="text-decoration: none; text-align: center;">Back</a>
                        </div>
                    </form>
                </div>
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
                        <div style="width: 32.50px; height: 32.50px; left: 3.75px; top: 3.75px; position: absolute; background: white; border-radius: 50%;"></div>
                    </div>
                    <div style="align-self: stretch; color: white; font-size: 32px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 38.40px; word-wrap: break-word;">Complete these steps to get your store ready!</div>
                </div>

                <div style="position: relative; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 32px; display: flex; width: 100%;">
                    <div style="width: 280px; height: 4px; left: 20px; top: 0px; position: absolute; transform: rotate(90deg); transform-origin: top left; background: #E5E7EB;"></div>

                    <div style="justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex;">
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E5E7EB; justify-content: center; align-items: center; gap: 10px; display: flex;">
                            <div style="width: 20px; height: 20px; position: relative;">
                                <div style="width: 8.75px; height: 6.20px; left: 7.47px; top: 5.57px; position: absolute; border-bottom: 1.50px solid #1C38B1; border-right: 1.50px solid #1C38B1; transform: rotate(45deg);"></div>
                                <div style="width: 14.17px; height: 14.17px; left: 2.91px; top: 2.92px; position: absolute; border: 1.50px solid #1C38B1; border-radius: 50%;"></div>
                            </div>
                        </div>
                        <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: inline-flex;">
                            <div style="color: white; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">Profile Setup</div>
                            <div style="color: #D1D5DC; font-size: 14px; font-family: 'Inter', sans-serif; font-weight: 400; line-height: 21px;">Create your account information</div>
                        </div>
                    </div>

                    <div style="justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex;">
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E99F00; justify-content: center; align-items: center; gap: 10px; display: flex;">
                            <div style="color: #1C38B1; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">2</div>
                        </div>
                        <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: inline-flex;">
                            <div style="color: white; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">Business Information</div>
                            <div style="color: #D1D5DC; font-size: 14px; font-family: 'Inter', sans-serif; font-weight: 400; line-height: 21px;">Tell us about your store</div>
                        </div>
                    </div>

                    <div style="justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex;">
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E5E7EB; justify-content: center; align-items: center; gap: 10px; display: flex;">
                            <div style="color: #1C38B1; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">3</div>
                        </div>
                        <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: inline-flex;">
                            <div style="color: white; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">POS Settings</div>
                            <div style="color: #D1D5DC; font-size: 14px; font-family: 'Inter', sans-serif; font-weight: 400; line-height: 21px;">Set up your business basics</div>
                        </div>
                    </div>

                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex;">
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E5E7EB; justify-content: center; align-items: center; gap: 10px; display: flex;">
                            <div style="color: #1C38B1; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">4</div>
                        </div>
                        <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: inline-flex;">
                            <div style="align-self: stretch; color: white; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">Payment Setup</div>
                            <div style="align-self: stretch; color: #D1D5DC; font-size: 14px; font-family: 'Inter', sans-serif; font-weight: 400; line-height: 21px;">Input your card to ensure uninterrupted access after trial</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Logo upload preview
        document.getElementById('business_logo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('logo-preview');
                    preview.innerHTML = `<img src="${e.target.result}" alt="Store Logo">`;
                };
                reader.readAsDataURL(file);
            }
        });

        // Form submission
        document.getElementById('business-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';

            $.ajax({
                url: '{{ route("onboarding.update", 2) }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        window.location.href = '{{ route("onboarding.step", 3) }}';
                    } else {
                        alert(response.message || 'An error occurred');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Continue';
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'An error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    alert(errorMessage);
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Continue';
                }
            });
        });

    </script>
</body>
</html>

