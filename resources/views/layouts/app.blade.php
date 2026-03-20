<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ProjectFlow')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; }
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: var(--sidebar-width); min-height: 100vh; background: linear-gradient(180deg,#1e1b4b,#312e81); position: fixed; top:0; left:0; z-index:1000; }
        .sidebar-brand { padding:1.5rem 1.25rem; border-bottom:1px solid rgba(255,255,255,.1); }
        .sidebar-brand h5 { color:#fff; font-weight:700; margin:0; font-size:1.2rem; }
        .sidebar-brand span { color:#818cf8; font-size:.75rem; }
        .sidebar-nav { padding:1rem 0; }
        .nav-section-title { color:#6366f1; font-size:.65rem; font-weight:700; text-transform:uppercase; letter-spacing:1.5px; padding:.75rem 1.25rem .25rem; }
        .sidebar .nav-link { color:rgba(255,255,255,.7); padding:.6rem 1.25rem; font-size:.875rem; display:flex; align-items:center; gap:.75rem; transition:all .2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color:#fff; background:rgba(99,102,241,.3); border-left:3px solid #818cf8; }
        .main-content { margin-left:var(--sidebar-width); min-height:100vh; }
        .topbar { background:#fff; border-bottom:1px solid #e2e8f0; padding:.875rem 1.5rem; position:sticky; top:0; z-index:999; }
        .page-content { padding:1.5rem; }
        .stat-card { border:none; border-radius:12px; padding:1.25rem; transition:transform .2s,box-shadow .2s; }
        .stat-card:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(0,0,0,.1); }
        .stat-card .icon-box { width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
        .stat-card .stat-value { font-size:1.75rem; font-weight:700; }
        .stat-card .stat-label { font-size:.8rem; color:#64748b; }
        .badge-pending  { background:#fef3c7; color:#92400e; }
        .badge-approved { background:#d1fae5; color:#065f46; }
        .badge-rejected { background:#fee2e2; color:#991b1b; }
        .badge-submitted{ background:#dbeafe; color:#1e40af; }
        .project-table thead th { background:#f8fafc; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.5px; color:#64748b; border-bottom:2px solid #e2e8f0; padding:.875rem 1rem; }
        .project-table tbody td { padding:.875rem 1rem; vertical-align:middle; font-size:.875rem; }
        .project-table tbody tr:hover { background:#f8fafc; }
        .form-label { font-size:.875rem; font-weight:600; color:#374151; }
        .form-control:focus, .form-select:focus { border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.15); }
        .upload-zone { border:2px dashed #cbd5e1; border-radius:10px; padding:2rem; text-align:center; cursor:pointer; background:#f8fafc; transition:all .2s; }
        .upload-zone:hover, .upload-zone.dragover { border-color:#6366f1; background:#eef2ff; }
        .auth-wrapper { min-height:100vh; background:linear-gradient(135deg,#1e1b4b,#312e81 50%,#4f46e5); display:flex; align-items:center; justify-content:center; }
        .auth-card { background:#fff; border-radius:16px; padding:2.5rem; width:100%; max-width:420px; box-shadow:0 25px 50px rgba(0,0,0,.3); }
        .btn-primary-custom { background:linear-gradient(135deg,#4f46e5,#6366f1); border:none; color:#fff; font-weight:600; padding:.75rem; border-radius:8px; }
        .btn-primary-custom:hover { background:linear-gradient(135deg,#3730a3,#4f46e5); color:#fff; }
        @media(max-width:768px){ .sidebar{transform:translateX(-100%);} .sidebar.show{transform:translateX(0);} .main-content{margin-left:0;} }
    </style>
    @stack('styles')
</head>
<body>

@auth
<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h5><i class="bi bi-layers-fill me-2" style="color:#818cf8"></i>ProjectFlow</h5>
        <span>Project Management System</span>
    </div>
    <div class="sidebar-nav">
        <div class="nav-section-title">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
            <i class="bi bi-folder2-open"></i> Projects
        </a>
        @if(auth()->user()->isAdmin())
        <div class="nav-section-title">Admin</div>
        <a href="{{ route('admin.projects.index') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i> Review Queue
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-link">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="{{ route('admin.audit-logs') }}" class="nav-link">
            <i class="bi bi-journal-text"></i> Audit Logs
        </a>
        @endif
        <div class="nav-section-title">Account</div>
        <a href="{{ route('profile.edit') }}" class="nav-link">
            <i class="bi bi-person-circle"></i> Profile
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>
</nav>

<div class="main-content">
    <div class="topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <nav aria-label="breadcrumb" class="mb-0">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="dropdown">
                <button class="btn btn-sm d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                         style="width:32px;height:32px;background:linear-gradient(135deg,#4f46e5,#818cf8);font-size:.8rem">
                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                    </div>
                    <span class="small fw-semibold d-none d-md-inline">{{ auth()->user()->name }}</span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><div class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</div></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item small" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item small text-danger"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield('content')
    </div>
</div>
@else
    @yield('content')
@endauth

<div id="loading-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:9999;align-items:center;justify-content:center;">
    <div class="text-center text-white">
        <div class="spinner-border mb-3" style="width:3rem;height:3rem;color:#818cf8"></div>
        <div class="fw-semibold">Processing...</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    toastr.options = { positionClass:'toast-top-right', timeOut:4000, progressBar:true };
    @if(session('toast_success')) toastr.success("{{ session('toast_success') }}"); @endif
    @if(session('toast_error'))   toastr.error("{{ session('toast_error') }}");   @endif
    function showLoading(){ document.getElementById('loading-overlay').style.display='flex'; }
    function hideLoading(){ document.getElementById('loading-overlay').style.display='none'; }
    $.ajaxSetup({ headers:{ 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
</script>
@stack('scripts')
</body>
</html>
