{{-- resources/views/auth/passwords/reset.blade.php --}}
@php
    $locale = app()->getLocale();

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
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weka Nywila Mpya - {{ $siteName }}</title>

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
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.15);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 48px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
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
            gap: 10px;
            margin-bottom: 32px;
        }

        @media (min-width: 900px) {
            .mobile-logo { display: none; }
        }

        .mobile-logo .logo-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, {{ $settings['hero_color_from'] ?? '#16a34a' }}, {{ $settings['hero_color_to'] ?? '#059669' }});
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 22px;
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
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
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
            border-color: {{ $settings['hero_color_from'] ?? '#16a34a' }};
            box-shadow: 0 0 0 3px {{ ($settings['hero_color_from'] ?? '#16a34a') }}22;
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
            margin-top: 10px;
        }

        .btn-login:hover { opacity: 0.92; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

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
            margin-bottom: 24px;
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
                    <img src="{{ asset('storage/' . $settings['logo']) }}"
                         alt="{{ $siteName }}"
                         style="max-height:70px; object-fit:contain; filter:brightness(0) invert(1);">
                @else
                    <i class="fas fa-key"></i>
                @endif
            </div>
            <h1>{{ $siteName }}</h1>
            <p>{{ $siteDesc }}</p>

            <div class="features">
                <div class="feature-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Tengeneza nywila mpya na salama</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Akaunti yako itakuwa tayari kutumika</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="right-panel">
        <div class="login-box">

            <a href="{{ route('login') }}" class="back-home">
                <i class="fas fa-arrow-left"></i> Rudi kwenye Ingia
            </a>

            {{-- Mobile Logo --}}
            <div class="mobile-logo">
                <div class="logo-icon">
                    @if(!empty($settings['logo']))
                        <img src="{{ asset('storage/' . $settings['logo']) }}"
                             alt="logo" style="max-height:28px; filter:brightness(0) invert(1);">
                    @else
                        <i class="fas fa-key"></i>
                    @endif
                </div>
                <span>{{ $siteName }}</span>
            </div>

            <h2>Nywila Mpya 🔐</h2>
            <p class="subtitle">Weka nywila yako mpya hapa chini</p>

            @if($errors->any())
                <div class="alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                {{-- Email --}}
                <div class="form-group">
                    <label for="email">Barua Pepe</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email"
                               value="{{ $email ?? old('email') }}"
                               class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                               required readonly>
                    </div>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label for="password">Nywila Mpya</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password"
                               placeholder="••••••••"
                               class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                               required autofocus>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password Confirmation --}}
                <div class="form-group">
                    <label for="password_confirmation">Thibitisha Nywila Mpya</label>
                    <div class="input-wrap">
                        <i class="fas fa-shield-alt"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="••••••••"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sync-alt mr-2"></i> Badili Nywila
                </button>
            </form>

        </div>
    </div>

</body>
</html>