<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — Project Approval System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; }
        .hero {
            background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 60%, #7c3aed 100%);
            min-height: 90vh; display: flex; align-items: center;
        }
        .feature-icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .card { border: none; border-radius: 14px; box-shadow: 0 4px 20px rgba(0,0,0,.07); }
        .step-num { width: 36px; height: 36px; background: #4f46e5; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
        nav.landing { background: rgba(255,255,255,.05); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,.1); }
    </style>
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar landing navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-5" href="#">
                <i class="bi bi-layers-fill me-2" style="color:#818cf8"></i>
                {{ config('app.name') }}
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Login</a>
                <a href="{{ route('register') }}" class="btn btn-light btn-sm px-3 fw-semibold text-primary">Get Started</a>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white mb-5 mb-lg-0">
                    <span class="badge mb-3 px-3 py-2 rounded-pill" style="background:rgba(255,255,255,.15);font-size:.85rem;">
                        <i class="bi bi-shield-check me-1"></i> Built with Laravel + Bootstrap 5
                    </span>
                    <h1 class="display-5 fw-bold mb-4" style="line-height:1.2">
                        Streamline Your<br>Project Approvals
                    </h1>
                    <p class="lead mb-5" style="opacity:.85;">
                        Submit, track and manage project approvals in one place.
                        Real-time status updates, email notifications, and a full admin workflow.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 fw-semibold text-primary">
                            <i class="bi bi-person-plus me-2"></i>Get Started Free
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    {{-- Dashboard mockup card --}}
                    <div class="card p-4" style="background:rgba(255,255,255,.12);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.2);">
                        <div class="row g-3 mb-3">
                            @foreach([['Total','24','bi-folder2','#818cf8'], ['Pending','8','bi-clock','#fbbf24'], ['Approved','12','bi-check-circle','#34d399'], ['Rejected','4','bi-x-circle','#f87171']] as [$label,$val,$icon,$color])
                            <div class="col-6">
                                <div class="rounded-3 p-3 text-white" style="background:rgba(255,255,255,.1)">
                                    <i class="bi {{ $icon }} mb-1 d-block" style="color:{{ $color }};font-size:1.3rem"></i>
                                    <div class="fw-bold fs-4">{{ $val }}</div>
                                    <div class="small" style="opacity:.75">{{ $label }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @foreach([['E-Commerce Redesign','Approved','success'], ['Mobile Inventory App','Pending','warning'], ['AI Support Bot','Rejected','danger']] as [$name,$status,$cls])
                        <div class="d-flex align-items-center justify-content-between py-2 border-top" style="border-color:rgba(255,255,255,.1)!important">
                            <span class="text-white small">{{ $name }}</span>
                            <span class="badge bg-{{ $cls }} bg-opacity-20 text-{{ $cls }} rounded-pill">{{ $status }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="py-6 bg-light" style="padding:80px 0">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Everything you need</h2>
                <p class="text-muted">A complete full-stack solution for project approval management</p>
            </div>
            <div class="row g-4">
                @foreach([
                    ['bi-person-check','#eef2ff','#4f46e5','Authentication','Laravel Sanctum-based login, registration and role management (User / Admin).'],
                    ['bi-cloud-upload','#ecfdf5','#059669','File Uploads','Attach up to 5 files per project (PDF, DOCX, ZIP, images) with secure storage.'],
                    ['bi-speedometer2','#fffbeb','#d97706','Live Dashboard','Real-time stats, Charts.js visualizations, filter & sort controls.'],
                    ['bi-envelope-check','#fdf2f8','#9333ea','Email Queues','Automated queued emails via Laravel Jobs — submission, approval, rejection.'],
                    ['bi-shield-lock','#fef2f2','#dc2626','Role-Based Access','Policies & Gates enforce admin-only approval; users see only their projects.'],
                    ['bi-database-check','#f0fdf4','#16a34a','Stored Procedures','MySQL stored procedure sp_approve_project with full audit logging.'],
                ] as [$icon,$bg,$color,$title,$desc])
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 p-4">
                        <div class="feature-icon mb-3" style="background:{{ $bg }};color:{{ $color }}">
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $title }}</h5>
                        <p class="text-muted small mb-0">{{ $desc }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section style="padding:80px 0">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">How it works</h2>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach([
                    ['Register','Create your account and log in as user or admin.'],
                    ['Submit','Fill in your project details and upload relevant files.'],
                    ['Review','Admin reviews the submission and approves or rejects.'],
                    ['Notified','Submitter receives an email with the decision and reason.'],
                ] as $i => [$step,$desc])
                <div class="col-sm-6 col-lg-3">
                    <div class="d-flex gap-3">
                        <div class="step-num mt-1">{{ $i + 1 }}</div>
                        <div>
                            <h6 class="fw-bold mb-1">{{ $step }}</h6>
                            <p class="text-muted small mb-0">{{ $desc }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section style="padding:60px 0;background:linear-gradient(135deg,#1e1b4b,#4f46e5)">
        <div class="container text-center text-white">
            <h2 class="fw-bold mb-3">Ready to get started?</h2>
            <p class="mb-4" style="opacity:.85">Join now and take control of your project approval workflow.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 fw-bold text-primary">
                Create Free Account
            </a>
        </div>
    </section>

    <footer class="py-4 text-center text-muted small" style="background:#1e1b4b;color:#94a3b8!important">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name') }}. Built with ❤️ using Laravel & Bootstrap 5.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
