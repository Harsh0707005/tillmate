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
        .photo-upload-container {
            padding: 16px;
            box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03);
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            gap: 16px;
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
        .phone-input-wrapper {
            padding: 4px;
            background: white;
            box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03);
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
        }
        .country-code {
            padding: 8px 12px 8px 14px;
            background: #F9FAFB;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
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
                            <div class="photo-preview" id="photo-preview">
                                @if($user->image)
                                    <img src="{{ asset('images/' . $user->image) }}" alt="Profile">
                                @else
                                    <div style="width: 25.60px; height: 25.60px; background: #6A7282;"></div>
                                @endif
                            </div>
                            <div class="photo-info">
                                <div class="photo-info-title">Upload your photo</div>
                                <div class="photo-info-desc">formats allowed are *png, *jpg. up to 10 MB with a minimum size of 400px by 400px</div>
                            </div>
                            <label for="profile_photo" class="upload-btn">Upload</label>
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
                                <img src="https://flagcdn.com/w20/us.png" alt="US" id="country-flag">
                                <select name="country_code" id="country_code" style="width: auto;">
                                    <option value="+1-876">+1-876</option>
                                    <option value="+1">+1</option>
                                    <option value="+44">+44</option>
                                    <option value="+91">+91</option>
                                </select>
                            </div>
                            <input type="tel" name="phone" id="phone" class="phone-input" placeholder="Enter your WhatsApp number" required value="{{ $user->phone ?? '' }}">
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

                    <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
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
                        <div style="width: 32.50px; height: 32.50px; left: 3.75px; top: 3.75px; position: absolute; background: white; border-radius: 50%;"></div>
                    </div>
                    <div style="align-self: stretch; color: white; font-size: 32px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 38.40px; word-wrap: break-word;">Complete these steps to get your store ready!</div>
                </div>

                <div style="position: relative; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 32px; display: flex; width: 100%;">
                    <div style="width: 280px; height: 4px; left: 20px; top: 0px; position: absolute; transform: rotate(90deg); transform-origin: top left; background: #E5E7EB;"></div>

                    <div style="justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex;">
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E99F00; justify-content: center; align-items: center; gap: 10px; display: flex;">
                            <div style="color: #1C38B1; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">1</div>
                        </div>
                        <div style="flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: inline-flex;">
                            <div style="color: white; font-size: 18px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 21.60px;">Profile Setup</div>
                            <div style="color: #D1D5DC; font-size: 14px; font-family: 'Inter', sans-serif; font-weight: 400; line-height: 21px;">Create your account information</div>
                        </div>
                    </div>

                    <div style="justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex;">
                        <div style="width: 40px; height: 40px; padding: 10px; background: white; border-radius: 60px; border: 4px solid #E5E7EB; justify-content: center; align-items: center; gap: 10px; display: flex;">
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
        // Photo upload preview
        document.getElementById('profile_photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photo-preview');
                    preview.innerHTML = `<img src="${e.target.result}" alt="Profile">`;
                };
                reader.readAsDataURL(file);
            }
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

