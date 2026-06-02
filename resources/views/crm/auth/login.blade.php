<!DOCTYPE html>
<html lang="{{ App::getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('تسجيل دخول المديرين | GR Motors') }}</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary: #ee1e26;
            --dark-bg: #0d121c;
            --card-bg: #161c28;
            --input-bg: #1e2634;
            --text-white: #ffffff;
            --text-muted: #99a1af;
            --border-color: #2a3441;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', sans-serif;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-white);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            background: var(--card-bg);
            padding: 48px;
            border-radius: 24px;
            box-shadow: 0 40px 100px rgba(0,0,0,0.4);
            border: 1px solid var(--border-color);
            position: relative;
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            height: 4px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            border-radius: 24px 24px 0 0;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-text {
            font-size: 32px;
            font-weight: 900;
            font-style: italic;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .logo-gr { color: #fff; letter-spacing: -2px; }
        .logo-motors { color: var(--primary); font-style: normal; font-size: 14px; font-weight: 700; transform: translateY(8px); }

        .form-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .form-header h1 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .form-header p {
            color: var(--text-muted);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 18px;
        }

        .form-control {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid var(--border-color);
            padding: 14px {{ app()->getLocale() == 'ar' ? '48px 14px 16px' : '16px 14px 48px' }};
            border-radius: 12px;
            color: #fff;
            font-size: 15px;
            transition: 0.3s;
            outline: none;
            direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(238, 30, 38, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 20px rgba(238, 30, 38, 0.2);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            opacity: 0.95;
            box-shadow: 0 15px 30px rgba(238, 30, 38, 0.3);
        }

        .error-message {
            background: rgba(238, 30, 38, 0.1);
            color: var(--primary);
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 24px;
            text-align: center;
            border: 1px solid rgba(238, 30, 38, 0.2);
        }

        .footer-text {
            text-align: center;
            margin-top: 32px;
            font-size: 12px;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            
            <div class="logo-section">
                <div class="logo-text">
                    <span class="logo-gr">GR</span>
                    <span class="logo-motors">MOTORS</span>
                </div>
            </div>

            <div class="form-header">
                <h1>{{ __('لوحة تحكم المديرين') }}</h1>
                <p>{{ __('قم بتسجيل الدخول للمتابعة') }}</p>
            </div>

            @if($errors->any())
                <div class="error-message">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('crm.login.post') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">{{ __('اسم المستخدم') }}</label>
                    <div class="input-wrapper">
                        <i class="bi bi-person"></i>
                        <input type="text" name="username" class="form-control" placeholder="admin" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('كلمة المرور') }}</label>
                    <div class="input-wrapper">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <div style="margin-bottom: 24px; display: flex; align-items: center; gap: 8px; direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};">
                    <input type="checkbox" name="remember" id="remember" style="accent-color: var(--primary);">
                    <label for="remember" style="font-size: 13px; color: var(--text-muted); cursor: pointer;">{{ __('تذكرني في المرة القادمة') }}</label>
                </div>

                <button type="submit" class="btn-login">
                    {{ __('تسجيل الدخول') }}
                    <i class="bi bi-arrow-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}-short" style="font-size: 24px;"></i>
                </button>
            </form>

        </div>

        <div class="footer-text">
            &copy; {{ date('Y') }} GR Motors Dashboard. All rights reserved.
        </div>
    </div>

</body>
</html>
