{{-- resources/views/auth/login.blade.php --}}
@php
    $locale = app()->getLocale();

    // Helper ya kuchuja na kutoa lugha husika kutoka kwenye JSON au Array
    $parseSetting = function($key, $default = '') use ($settings, $locale) {
        $val = $settings[$key] ?? null;
        if (!$val) return $default;
        if (is_array($val)) return $val[$locale] ?? reset($val) ?? $default;
        $decoded = json_decode($val, true);
        if (is_array($decoded)) return $decoded[$locale] ?? $decoded['sw'] ?? $decoded['en'] ?? $default;
        return $val;
    };

    $siteName = $parseSetting('site_name', 'Leafellow');
    $siteDesc = $parseSetting('site_description', 'Biashara ya mayai, kuku na vifaranga kwa ubora na bei nafuu.');
    $accentColor = $settings['hero_color_from'] ?? '#16a34a';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingia - {{ $siteName }}</title>

    @if(!empty($settings['favicon']))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $settings['favicon']) }}">
    @endif

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f0fdf4;
        }

        /* Left Panel */
        .left-panel {
            display: none;
            width: 55%;
            background: linear-gradient(
                135deg,
                {{ $settings['hero_color_from'] ?? '#16a34a' }},
                {{ $settings['hero_color_to'] ?? '#059669' }}
            );
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        @media (min-width: 900px) {
            .left-panel { display: flex; }
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -100px; right: -100px;
            width: 400px; height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -80px;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .left-content {
            text-align: center;
            color: white;
            position: relative;
            z-index: 1;
        }

        .left-content .brand-logo {
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .left-content .brand-logo img {
            width: 120px;
            height: 120px;
            border-radius: 9999px;
            object-fit: contain;
            padding: 6px;
            background: #ffffff;
            border: 3px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22);
        }

        .left-content .brand-logo .logo-fallback {
            width: 120px;
            height: 120px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.15);
            border: 3px solid rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .left-content .brand-logo i {
            font-size: 56px;
            color: white;
        }

        .left-content h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .left-content p {
            font-size: 16px;
            opacity: 0.85;
            line-height: 1.6;
            max-width: 360px;
        }

        .features {
            margin-top: 48px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            text-align: left;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 14px;
            background: rgba(255,255,255,0.1);
            padding: 14px 18px;
            border-radius: 12px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.15);
        }

        .feature-item i {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }

        .feature-item span {
            font-size: 14px;
            font-weight: 500;
        }

        /* Right Panel */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: white;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        /* Mobile logo */
        .mobile-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 32px;
        }

        @media (min-width: 900px) {
            .mobile-logo { display: none; }
        }

        .mobile-logo .logo-icon {
            width: 52px;
            height: 52px;
            border-radius: 9999px;
            overflow: hidden;
            background: #ffffff;
            border: 2px solid {{ $accentColor }};
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.14);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .mobile-logo .logo-icon img {
            width: 100%;
            height: 100%;
            border-radius: 9999px;
            object-fit: contain;
            padding: 3px;
        }

        .mobile-logo span {
            font-size: 24px;
            font-weight: 800;
            color: #1f2937;
        }

        .login-box h2 {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }

        .login-box .subtitle {
            color: #6b7280;
            font-size: 15px;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 15px;
        }

        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 15px;
            color: #111827;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            background: #fafafa;
        }

        .input-wrap input:focus {
            border-color: {{ $accentColor }};
            box-shadow: 0 0 0 3px {{ $accentColor }}22;
            background: white;
        }

        .input-wrap input.is-invalid {
            border-color: #ef4444;
        }

        .invalid-feedback {
            color: #ef4444;
            font-size: 13px;
            margin-top: 5px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .remember-row label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #374151;
            cursor: pointer;
        }

        .remember-row a {
            font-size: 14px;
            color: {{ $accentColor }};
            text-decoration: none;
            font-weight: 500;
        }

        .remember-row a:hover { text-decoration: underline; }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(
                135deg,
                {{ $settings['hero_color_from'] ?? '#16a34a' }},
                {{ $settings['hero_color_to'] ?? '#059669' }}
            );
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.1s;
            letter-spacing: 0.3px;
        }

        .btn-login:hover { opacity: 0.92; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .register-link {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #6b7280;
        }

        .register-link a {
            color: {{ $accentColor }};
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover { text-decoration: underline; }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #9ca3af;
            text-decoration: none;
            margin-bottom: 28px;
            transition: color 0.2s;
        }

        .back-home:hover { color: #374151; }
    </style>
</head>
<body>

    {{-- Left Panel --}}
    <div class="left-panel">
        <div class="left-content">
            <div class="brand-logo">
                @if(!empty($settings['logo']))
                    <img src="{{ asset('storage/' . $settings['logo']) }}" alt="{{ $siteName }}">
                @else
                    <div class="logo-fallback">
                        <i class="fas fa-leaf"></i>
                    </div>
                @endif
            </div>
            <h1>{{ $siteName }}</h1>
            <p>{{ $siteDesc }}</p>

            <div class="features">
                <div class="feature-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Mfumo salama wa admin</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Fuatilia mauzo na commission</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-users"></i>
                    <span>Simamia wateja na affiliate</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="right-panel">
        <div class="login-box">

            <a href="{{ route('welcome') }}" class="back-home">
                <i class="fas fa-arrow-left"></i> Rudi Nyumbani
            </a>

            {{-- Mobile Logo --}}
            <div class="mobile-logo">
                <div class="logo-icon">
                    @if(!empty($settings['logo']))
                        <img src="{{ asset('storage/' . $settings['logo']) }}" alt="logo">
                    @else
                        <i class="fas fa-leaf" style="font-size: 26px; color: {{ $accentColor }}"></i>
                    @endif
                </div>
                <span>{{ $siteName }}</span>
            </div>

            <h2>Karibu tena! 👋</h2>
            <p class="subtitle">Ingia kwenye akaunti yako kuendelea</p>

            @if($errors->any())
                <div class="alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="login">Namba ya Simu au Barua Pepe</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" id="login" name="login"
                               value="{{ old('login') }}"
                               placeholder="07XXXXXXXX au mfano@email.com"
                               class="{{ $errors->has('login') || $errors->has('email') || $errors->has('phone') ? 'is-invalid' : '' }}"
                               required autofocus>
                    </div>
                    @if($errors->has('login'))
                        <div class="invalid-feedback">{{ $errors->first('login') }}</div>
                    @elseif($errors->has('email'))
                        <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                    @elseif($errors->has('phone'))
                        <div class="invalid-feedback">{{ $errors->first('phone') }}</div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="password">Nywila</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password"
                               placeholder="••••••••"
                               class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                               required>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Nikumbuke
                    </label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Umesahau nywila?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt mr-2"></i> Ingia
                </button>
            </form>

            @if(Route::has('register'))
            <p class="register-link">
                Huna akaunti?
                <a href="{{ route('register') }}">Jiunge sasa</a>
            </p>
            @endif

        </div>
    </div>

</body>
</html>
