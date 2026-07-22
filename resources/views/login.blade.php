<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('TRMS') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #161826;
            color: #e9e9ed;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .text-muted {
            color: #a0a0a5 !important;
        }
        .login-card {
            background-color: #232532;
            border: 1px solid color-mix(in srgb, #e9e9ed 16%, transparent);
            border-radius: 14px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.65);
        }
        .btn-primary-custom {
            color: #9184d9;
            border-color: #9184d9;
            background: transparent;
        }
        .btn-primary-custom:hover {
            background: rgba(145, 132, 217, 0.12);
            color: #9184d9;
        }
        .form-control {
            background-color: #161826 !important;
            border: 1px solid rgba(233, 233, 237, 0.16) !important;
            color: #e9e9ed !important;
        }
        .form-control::placeholder {
            color: #6c6c78 !important;
            opacity: 1;
        }
        .form-control:focus {
            background-color: #161826;
            color: #e9e9ed;
            border-color: #9184d9;
            box-shadow: none;
        }
        .lang-toggle {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .lang-toggle a {
            color: #9184d9;
            text-decoration: none;
            font-size: 14px;
            padding: 4px 10px;
            border: 1px solid #9184d9;
            border-radius: 6px;
        }
        .lang-toggle a.active {
            background: #9184d9;
            color: #161826;
        }
    </style>
</head>
<body>

    <div class="lang-toggle d-flex gap-2">
        <a href="{{ url('/lang/en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
        <a href="{{ url('/lang/ar') }}" class="{{ app()->getLocale() == 'ar' ? 'active' : '' }}">AR</a>
    </div>

    <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">
        <div class="login-card p-4 col-12 col-md-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: #e9e9ed;">TRMS</h2>
                <p class="text-muted">{{ __('Translation Request Management System') }}</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label text-muted">{{ __('Employee ID') }}</label>
<input type="text" name="employee_id" class="form-control" placeholder="Username" required>                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">{{ __('Password') }}</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary-custom w-100 fw-bold py-2">{{ __('Login') }}</button>
            </form>
        </div>
    </div>

</body>
</html>