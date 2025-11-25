<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Payment Setup - {{ $general_setting->site_title }}</title>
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
            .left-panel {
                padding: 24px 20px;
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
            gap: 6px;
        }
        .input-label {
            color: #030712;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            line-height: 21px;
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
        .info-message {
            padding: 12px 16px;
            background: #DBEAFE;
            border-radius: 8px;
            border: 1px solid #93C5FD;
            color: #1E40AF;
            font-size: 14px;
            margin-top: 16px;
        }
    </style>
</head>
<body>
    <div class="onboarding-container">
        <div class="left-panel">
            <div style="width: 100%;">
                <div class="form-content">
                    <h1 class="form-title">Subscription Payment Setup</h1>

                    <div id="error-message" class="error-message"></div>

                    <div class="info-message">
                        <strong>Note:</strong> You can skip this step and set up payment later from your dashboard. Your trial period will begin immediately.
                    </div>

                    <form id="payment-form">
                        @csrf

                        <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex;">
                            <div class="input-group-custom">
                                <label class="input-label">Card Number</label>
                                <div class="input-field-wrapper">
                                    <input type="text" name="card_number" id="card_number" class="input-field" placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                            </div>

                            <div class="input-group-custom">
                                <label class="input-label">Card Owner Name</label>
                                <div class="input-field-wrapper">
                                    <input type="text" name="card_owner" id="card_owner" class="input-field" placeholder="John Doe">
                                </div>
                            </div>

                            <div style="display: flex; gap: 16px;">
                                <div class="input-group-custom" style="flex: 1;">
                                    <label class="input-label">Expiry Date</label>
                                    <div class="input-field-wrapper">
                                        <input type="text" name="expiry_date" id="expiry_date" class="input-field" placeholder="MM/YY" maxlength="5">
                                    </div>
                                </div>

                                <div class="input-group-custom" style="flex: 1;">
                                    <label class="input-label">CVV</label>
                                    <div class="input-field-wrapper">
                                        <input type="text" name="cvv" id="cvv" class="input-field" placeholder="123" maxlength="3">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                            <button type="button" class="btn-secondary-custom" id="skip-btn" onclick="skipPayment()">Skip for Now</button>
                            <a href="{{ route('onboarding.step', 3) }}" class="btn-secondary-custom">Back</a>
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
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E5E7EB; justify-content: center; align-items: center; gap: 10px; display: flex;">
                            <div style="width: 20px; height: 20px; position: relative;">
                                <div style="width: 8.75px; height: 6.20px; left: 7.47px; top: 5.57px; position: absolute; border-bottom: 1.50px solid #1C38B1; border-right: 1.50px solid #1C38B1; transform: rotate(45deg);"></div>
                                <div style="width: 14.17px; height: 14.17px; left: 2.91px; top: 2.92px; position: absolute; border: 1.50px solid #1C38B1; border-radius: 50%;"></div>
                            </div>
                        </div>
                        <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: inline-flex;">
                            <div style="color: white; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">POS Settings</div>
                            <div style="color: #D1D5DC; font-size: 14px; font-family: 'Inter', sans-serif; font-weight: 400; line-height: 21px;">Set up your business basics</div>
                        </div>
                    </div>

                    <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex;">
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E99F00; justify-content: center; align-items: center; gap: 10px; display: flex;">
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
        // Format card number
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });

        // Format expiry date
        document.getElementById('expiry_date').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // CVV only numbers
        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });

        function skipPayment() {
            const errorDiv = document.getElementById('error-message');
            errorDiv.classList.remove('show');

            const skipBtn = document.getElementById('skip-btn');
            skipBtn.disabled = true;
            skipBtn.textContent = 'Skipping...';

            const formData = $('<form>').append($('<input>').attr({type: 'hidden', name: '_token', value: '{{ csrf_token() }}'})).serialize();

            $.ajax({
                url: '{{ route("onboarding.update", 4) }}',
                method: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.redirect || '/dashboard';
                    } else {
                        errorDiv.textContent = response.message || 'An error occurred';
                        errorDiv.classList.add('show');
                        skipBtn.disabled = false;
                        skipBtn.textContent = 'Skip for Now';
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'An error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    errorDiv.textContent = errorMessage;
                    errorDiv.classList.add('show');
                    skipBtn.disabled = false;
                    skipBtn.textContent = 'Skip for Now';
                }
            });
        }

    </script>
</body>
</html>

