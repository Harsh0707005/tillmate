@php
    if (!isset($general_setting)) {
        $general_setting = \DB::table('general_settings')->latest()->first();
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $general_setting->site_title ?? 'Reset Password' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if(!config('database.connections.saleprosaas_landlord'))
    <link rel="icon" type="image/png" href="{{ url('logo', $general_setting->site_logo ?? '') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('vendor/font-awesome/css/font-awesome.min.css') }}" type="text/css">
    @else
    <link rel="icon" type="image/png" href="{{ url('../../logo', $general_setting->site_logo ?? '') }}" />
    <link rel="stylesheet" href="{{ asset('../../vendor/bootstrap/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('../../vendor/font-awesome/css/font-awesome.min.css') }}" type="text/css">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: #F3F4F6; }
        .login-container { width: 100%; min-height: 100vh; padding: 12px; display: flex; justify-content: center; align-items: stretch; gap: 12px; }
        .left-panel { flex: 1; background: white; border-radius: 12px; padding: 40px 60px; display: flex; flex-direction: column; justify-content: space-between; align-items: center; max-width: 100%; }
        .right-panel { display: flex; width: 702px; padding: 60px; flex-direction: column; justify-content: space-between; align-items: flex-start; flex-shrink: 0; align-self: stretch; border-radius: 12px; background: #1C38B1; position: relative; overflow: hidden; }
        @media (max-width: 1199px) { .right-panel { display: none; } }
        @media (min-width: 1200px) { .left-panel { padding: 40px 120px; } }
        .login-form-section { width: 100%; max-width: 400px; display: flex; flex-direction: column; gap: 48px; }
        .form-title { display: flex; flex-direction: column; align-items: center; gap: 32px; text-align: center; }
        .form-title h1 { color: #030712; font-size: 32px; font-weight: 600; margin: 0; font-family: 'Inter', sans-serif; }
        .form-title p { color: #6A7282; font-size: 14px; margin: 0; }
        .input-group-custom { display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px; }
        .input-label { color: #030712; font-size: 14px; font-weight: 500; }
        .input-field-wrapper { height: 48px; padding: 8px 12px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border-radius: 10px; border: 1px solid #E5E7EB; display: flex; align-items: center; gap: 12px; }
        .input-field-wrapper:focus-within { border-color: #2D71F8; outline: 2px solid rgba(45, 113, 248, 0.2); }
        .input-field-wrapper.is-invalid { border-color: #dc3545; }
        .input-field { flex: 1; border: none; outline: none; color: #030712; font-size: 16px; background: transparent; }
        .input-field::placeholder { color: #6A7282; }
        .btn-primary-custom { height: 48px; width: 100%; background: #2D71F8; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05); border-radius: 12px; border: none; color: white; font-size: 16px; font-weight: 500; cursor: pointer; display: flex; justify-content: center; align-items: center; }
        .btn-primary-custom:hover { background: #1c64f2; color: white; }
        .btn-secondary-custom { height: 48px; width: 100%; background: white; border-radius: 12px; border: 1px solid #E5E7EB; color: #030712; font-size: 16px; font-weight: 500; cursor: pointer; display: flex; justify-content: center; align-items: center; text-decoration: none; margin-top: 8px; }
        .btn-secondary-custom:hover { background: #F9FAFB; color: #030712; text-decoration: none; }
        .footer-links { display: flex; gap: 24px; }
        .footer-link { color: #030712; font-size: 14px; font-weight: 500; text-decoration: none; }
        .hero-title { color: white; font-size: 32px; font-family: 'Inter', sans-serif; font-weight: 500; line-height: 38px; z-index: 2; }
        .slideshow-container { position: absolute; left: -36px; top: 158px; width: 810px; height: 901px; overflow: hidden; z-index: 1; }
        .slide { width: 810px; height: 901px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .slide img { width: 100%; height: 100%; object-fit: cover; }
        .text-danger { color: #dc3545; font-size: 12px; margin-top: 4px; }
        .alert { border-radius: 10px; margin-bottom: 16px; }
        .toggle-password { cursor: pointer; color: #6A7282; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="left-panel">
            <div class="header-actions" style="width:100%;"></div>
            <div class="login-form-section">
                <div class="form-title">
                    <img src="https://{{ env('CENTRAL_DOMAIN', 'usetillmate.com') }}/landlord/images/logo/logo_icon.png" style="width: 40px; height: 40px; object-fit: contain;" alt="Logo" onerror="this.style.display='none'">
                    <h1>{{ __('Reset Password') }}</h1>
                    <p>{{ __('Enter your new password below.') }}</p>
                </div>
                <div style="width: 100%;">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $err) {{ $err }}<br> @endforeach
                        </div>
                    @endif
                    @if (session()->has('not_permitted'))
                        <div class="alert alert-danger">{{ session('not_permitted') }}</div>
                    @endif
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <div class="input-group-custom">
                            <label class="input-label">{{ __('E-Mail Address') }}</label>
                            <div class="input-field-wrapper {{ $errors->has('email') ? 'is-invalid' : '' }}">
                                <i class="fa fa-envelope-o" style="color: #030712;"></i>
                                <input id="email" type="email" name="email" class="input-field" value="{{ $email ?? old('email') }}" required autofocus placeholder="Your email">
                            </div>
                            @if ($errors->has('email'))<span class="text-danger">{{ $errors->first('email') }}</span>@endif
                        </div>
                        <div class="input-group-custom">
                            <label class="input-label">{{ __('Password') }}</label>
                            <div class="input-field-wrapper {{ $errors->has('password') ? 'is-invalid' : '' }}">
                                <i class="fa fa-lock" style="color: #030712;"></i>
                                <input id="password" type="password" name="password" class="input-field" required placeholder="New password">
                                <span class="toggle-password" id="togglePassword" title="Show password"><i class="fa fa-eye-slash"></i></span>
                            </div>
                            @if ($errors->has('password'))<span class="text-danger">{{ $errors->first('password') }}</span>@endif
                        </div>
                        <div class="input-group-custom">
                            <label class="input-label">{{ __('Confirm Password') }}</label>
                            <div class="input-field-wrapper">
                                <i class="fa fa-lock" style="color: #030712;"></i>
                                <input id="password-confirm" type="password" name="password_confirmation" class="input-field" required placeholder="Confirm new password">
                            </div>
                        </div>
                        <button type="submit" class="btn-primary-custom">{{ __('Reset Password') }}</button>
                    </form>
                    <a href="{{ route('login') }}" class="btn-secondary-custom">{{ __('Back to Login') }}</a>
                </div>
            </div>
            <div class="footer-links">
                <a href="#" class="footer-link">Privacy Policy</a>
                <a href="#" class="footer-link">Terms of Service</a>
            </div>
        </div>
        <div class="right-panel">
            <div class="slideshow-container">
                <div class="slide">
                    <img src="https://{{ env('CENTRAL_DOMAIN', 'usetillmate.com') }}/landlord/images/logo/login_works_online_offline.png" alt="Works online + offline">
                </div>
            </div>
            <div class="hero-title">Works<br>online + offline</div>
        </div>
    </div>
    @if(!config('database.connections.saleprosaas_landlord'))
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    @else
    <script src="{{ asset('../../vendor/jquery/jquery.min.js') }}"></script>
    @endif
    <script>
        $('#togglePassword').on('click', function() {
            var p = $('#password'); var i = $(this).find('i');
            if (p.attr('type') === 'password') { p.attr('type', 'text'); i.removeClass('fa-eye-slash').addClass('fa-eye'); }
            else { p.attr('type', 'password'); i.removeClass('fa-eye').addClass('fa-eye-slash'); }
        });
    </script>
</body>
</html>
