<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Translation Request Management System</title>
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
        .form-control, .form-select {
            background-color: #161826 !important;
            border: 1px solid rgba(233, 233, 237, 0.16) !important;
            color: #e9e9ed !important;
        }
        .form-control::placeholder {
            color: #6c6c78 !important;
            opacity: 1;
        }
        .form-control:focus, .form-select:focus {
            border-color: #9184d9 !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #232532; border-bottom: 1px solid rgba(233, 233, 237, 0.16); padding: 12px 24px;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}" style="color: #e9e9ed; font-size: 18px;">TRMS</a>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        @if(auth()->user()->role_id == 1)
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('requester.index') }}">Dashboard</a>
                            </li>
                        @endif
                        @if(auth()->user()->role_id == 2)
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('manager.index') }}">Manage Requests</a>
                            </li>
                        @endif
                        @if(auth()->user()->role_id == 3)
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('translator.index') }}">Translator Workspace</a>
                            </li>
                        @endif
                        @if(auth()->user()->role_id == 4)
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('admin.index') }}">Admin Dashboard</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex gap-1">
                        <a href="{{ url('/lang/en') }}" class="btn btn-sm {{ app()->getLocale() == 'en' ? 'btn-outline-light' : 'btn-outline-secondary' }}">EN</a>
                        <a href="{{ url('/lang/ar') }}" class="btn btn-sm {{ app()->getLocale() == 'ar' ? 'btn-outline-light' : 'btn-outline-secondary' }}">AR</a>
                    </div>
                    @auth
                        <span class="text-muted" style="font-size: 13px;">{{ auth()->user()->full_name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>