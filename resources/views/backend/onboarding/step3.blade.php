<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS Settings - {{ $general_setting->site_title }}</title>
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
        .input-field, select.input-field {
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
        .input-field::placeholder {
            color: #6A7282;
        }
        .select-wrapper {
            position: relative;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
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
        .hint-text {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
        }
        .hint-icon {
            width: 16px;
            height: 16px;
            background: #4A5565;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .hint-text-content {
            color: #727272;
            font-size: 14px;
            font-weight: 400;
            line-height: 21px;
        }
        .language-select-content {
            display: flex;
            align-items: center;
            gap: 12px;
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
                    <h1 class="form-title">POS Settings</h1>

                    <form id="pos-form">
                        @csrf
                        
                        <div class="input-group-custom">
                            <label class="input-label">Default Language</label>
                            <div class="input-field-wrapper">
                                <div class="select-wrapper">
                                    <div class="language-select-content">
                                        <span style="font-size: 16px;">🇺🇸</span>
                                        <span style="color: #030712; font-size: 16px; font-weight: 500;">English</span>
                                    </div>
                                    <div class="select-arrow"></div>
                                </div>
                            </div>
                            <div class="hint-text">
                                <div class="hint-icon"></div>
                                <div class="hint-text-content">Choose the language Tillmate uses on your screens</div>
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label class="input-label">Timezone</label>
                            <div class="input-field-wrapper">
                                <div class="select-wrapper">
                                    <select name="timezone" id="timezone" class="input-field" required>
                                        <option value="America/New_York" {{ ($general_setting->timezone ?? 'America/New_York') == 'America/New_York' ? 'selected' : '' }}>Eastern Time (GMT-5)</option>
                                        <option value="America/Los_Angeles">Pacific Time (GMT-8)</option>
                                        <option value="America/Chicago">Central Time (GMT-6)</option>
                                        <option value="America/Denver">Mountain Time (GMT-7)</option>
                                        <option value="Europe/London">London (GMT+0)</option>
                                        <option value="Asia/Dubai">Dubai (GMT+4)</option>
                                        <option value="Asia/Kolkata">Kolkata (GMT+5:30)</option>
                                    </select>
                                    <div class="select-arrow"></div>
                                </div>
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label class="input-label">Currency</label>
                            <div class="input-field-wrapper">
                                <div class="select-wrapper">
                                    @php $currencyValue = $general_setting->currency ?? 'JMD'; @endphp
                                    <select name="currency" id="currency" class="input-field" required>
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

                        <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                            <button type="submit" class="btn-primary-custom" id="submit-btn">Continue</button>
                            <a href="{{ route('onboarding.step', 2) }}" class="btn-secondary-custom">Back</a>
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
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E5E7EB; justify-content: center; align-items: center; gap: 10px; display: flex;">
                            <div style="width: 20px; height: 20px; position: relative;">
                                <div style="width: 8.75px; height: 6.20px; left: 7.47px; top: 5.57px; position: absolute; border-bottom: 1.50px solid #1C38B1; border-right: 1.50px solid #1C38B1; transform: rotate(45deg);"></div>
                                <div style="width: 14.17px; height: 14.17px; left: 2.91px; top: 2.92px; position: absolute; border: 1.50px solid #1C38B1; border-radius: 50%;"></div>
                            </div>
                        </div>
                        <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: inline-flex;">
                            <div style="color: white; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">Business Information</div>
                            <div style="color: #D1D5DC; font-size: 14px; font-family: 'Inter', sans-serif; font-weight: 400; line-height: 21px;">Tell us about your store</div>
                        </div>
                    </div>

                    <div style="justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex;">
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E99F00; justify-content: center; align-items: center; gap: 10px; display: flex;">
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
        document.getElementById('pos-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = $(this).serialize();
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';

            $.ajax({
                url: '{{ route("onboarding.update", 3) }}',
                method: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = '{{ route("onboarding.step", 4) }}';
                    } else {
                        alert(response.message || 'An error occurred');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Continue';
                    }
                },
                error: function(xhr) {
                    alert('An error occurred. Please try again.');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Continue';
                }
            });
        });

    </script>
</body>
</html>

