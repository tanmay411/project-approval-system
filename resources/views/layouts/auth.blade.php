<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 50%, #7c3aed 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 2rem 1rem;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .auth-card {
            width: 100%; max-width: 460px;
            border: none; border-radius: 18px;
            box-shadow: 0 25px 60px rgba(0,0,0,.35);
            padding: 2.5rem;
        }
        .auth-brand { font-size: 1.5rem; font-weight: 800; color: #4f46e5; text-decoration: none; }
        .auth-brand i { color: #7c3aed; }
        .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 .2rem rgba(79,70,229,.2); }
        .btn-primary { background: #4f46e5; border-color: #4f46e5; }
        .btn-primary:hover { background: #3730a3; border-color: #3730a3; }
        .input-group-text { background: #f8fafc; border-right: none; }
        .form-control { border-left: none; }
        .form-floating .form-control { border-left: 1px solid #dee2e6; }
    </style>
</head>
<body>
    <div class="auth-card bg-white">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="auth-brand">
                <i class="bi bi-layers-fill me-1"></i>{{ config('app.name') }}
            </a>
            <p class="text-muted small mt-1 mb-0">Project Approval & Management System</p>
        </div>

        @if($errors->any())
        <div class="alert alert-danger py-2">
            @foreach($errors->all() as $error)
                <div class="small"><i class="bi bi-x-circle me-1"></i>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success py-2 small">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
        </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
