<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 + Icons (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 240px;
            --primary: #4f46e5;
            --primary-dark: #3730a3;
        }
        body { background: #f1f5f9; font-family: 'Segoe UI', system-ui, sans-serif; }

        /* ── Sidebar ─────────────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #1e1b4b;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .25s;
        }
        .sidebar-brand {
            padding: 1.4rem 1.5rem;
            color: #fff;
            font-weight: 700;
            font-size: 1.15rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .sidebar-brand i { font-size: 1.4rem; color: #818cf8; }
        .sidebar .nav-link {
            color: #a5b4fc;
            padding: .65rem 1.5rem;
            font-size: .9rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            border-radius: 0;
            transition: background .15s, color .15s;
        }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .sidebar .nav-link.active { background: var(--primary); color: #fff; }
        .sidebar-section {
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #6366f1;
            padding: 1.2rem 1.5rem .3rem;
            font-weight: 600;
        }

        /* ── Main area ───────────────────────────────────────────────── */
        .main-wrapper { margin-left: var(--sidebar-width); display: flex; flex-direction: column; min-height: 100vh; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .7rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 99;
        }
        .main-content { padding: 2rem 1.5rem; flex: 1; }

        /* ── Stat cards ──────────────────────────────────────────────── */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.4rem 1.6rem;
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }
        .stat-card .icon-wrap {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }
        .stat-card .number { font-size: 1.9rem; font-weight: 700; color: #1e293b; }
        .stat-card .label  { color: #64748b; font-size: .85rem; }
        .stat-card .percent{ font-size: .8rem; }

        /* ── Table ───────────────────────────────────────────────────── */
        .table-card { background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; overflow: hidden; }
        .table thead th { background: #f8fafc; font-size: .8rem; text-transform: uppercase; letter-spacing: .05em; color: #64748b; font-weight: 600; border-bottom: 1px solid #e2e8f0; padding: .9rem 1rem; }
        .table tbody td { padding: .85rem 1rem; vertical-align: middle; color: #334155; font-size: .9rem; }
        .table tbody tr:hover { background: #f8fafc; }

        /* ── Badges ──────────────────────────────────────────────────── */
        .badge-pending  { background: #fef3c7; color: #92400e; }
        .badge-approved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        .status-badge { padding: .35em .75em; border-radius: 999px; font-size: .78rem; font-weight: 600; display: inline-flex; align-items: center; gap: .35rem; }

        /* ── Misc ────────────────────────────────────────────────────── */
        .avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--primary); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; font-weight: 700; }
        .page-header { margin-bottom: 1.5rem; }
        .page-header h1 { font-size: 1.4rem; font-weight: 700; color: #1e293b; }

        @media (max-width: 767px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── Sidebar ──────────────────────────────────────────────────────────── --}}
<aside class="sidebar" id="sidebar">
    <a href="{{ route('home') }}" class="sidebar-brand">
        <i class="bi bi-layers-fill"></i>
        {{ config('app.name') }}
    </a>

    <nav class="mt-2 flex-fill overflow-auto">
        <div class="sidebar-section">Main</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('projects.create') }}"
           class="nav-link {{ request()->routeIs('projects.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle"></i> Submit Project
        </a>

        @if(Auth::user()->isAdmin())
        <div class="sidebar-section">Admin</div>
        <a href="{{ route('dashboard') }}?status=pending"
           class="nav-link {{ request()->query('status') === 'pending' ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Pending Review
        </a>
        @endif
    </nav>

    <div class="p-3 border-top" style="border-color:rgba(255,255,255,.1)!important;">
        <div class="d-flex align-items-center gap-2">
            <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div>
                <div class="text-white small fw-semibold">{{ Auth::user()->name }}</div>
                <div style="color:#818cf8;font-size:.75rem;">
                    {{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}
                </div>
            </div>
        </div>
    </div>
</aside>

{{-- ── Main ─────────────────────────────────────────────────────────────── --}}
<div class="main-wrapper">

    {{-- Topbar --}}
    <header class="topbar">
        <button class="btn btn-sm btn-light d-md-none" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-chevron-right text-muted small"></i>
            <span class="text-muted small fw-medium">@yield('title', 'Dashboard')</span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </header>

    {{-- Flash messages --}}
    <div class="px-4 pt-3">
        @foreach(['success' => 'success', 'error' => 'danger'] as $key => $type)
            @if(session($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-{{ $type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' }}"></i>
                {{ session($key) }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            @endif
        @endforeach

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
    </div>

    <main class="main-content">
        @yield('content')
    </main>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Sidebar toggle for mobile
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('open');
    });

    // Auto-dismiss alerts
    document.querySelectorAll('.alert-dismissible').forEach(el => {
        setTimeout(() => bootstrap.Alert.getOrCreateInstance(el)?.close(), 5000);
    });
</script>

@stack('scripts')
</body>
</html>
