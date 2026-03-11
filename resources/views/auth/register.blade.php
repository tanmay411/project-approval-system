@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<h4 class="fw-bold text-center mb-1">Create your account</h4>
<p class="text-muted text-center small mb-4">Start submitting and tracking projects</p>

<form method="POST" action="{{ route('register') }}" id="registerForm">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-medium small" for="name">Full Name</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
            <input type="text" name="name" id="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   placeholder="John Doe" required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-medium small" for="email">Email Address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
            <input type="email" name="email" id="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="you@example.com" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-medium small" for="password">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimum 8 characters" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div id="passwordStrength" class="mt-1"></div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-medium small" for="password_confirmation">Confirm Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill text-muted"></i></span>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   class="form-control" placeholder="Repeat password" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" id="submitBtn">
        <span id="btnText"><i class="bi bi-person-plus me-2"></i>Create Account</span>
        <span id="btnSpinner" class="d-none">
            <span class="spinner-border spinner-border-sm me-2"></span>Creating...
        </span>
    </button>
</form>

<hr class="my-4">
<p class="text-center text-muted small mb-0">
    Already have an account?
    <a href="{{ route('login') }}" class="text-primary fw-semibold">Sign in</a>
</p>

@push('scripts')
<script>
    // Password strength meter
    document.getElementById('password').addEventListener('input', function () {
        const val = this.value;
        const bar = document.getElementById('passwordStrength');
        let strength = 0, label = '', cls = '';
        if (val.length >= 8) strength++;
        if (/[A-Z]/.test(val)) strength++;
        if (/[0-9]/.test(val)) strength++;
        if (/[^A-Za-z0-9]/.test(val)) strength++;
        const map = [
            ['', ''],
            ['Weak', 'danger'],
            ['Fair', 'warning'],
            ['Good', 'info'],
            ['Strong', 'success'],
        ];
        [label, cls] = map[strength];
        bar.innerHTML = label ? `
            <div class="progress" style="height:4px">
                <div class="progress-bar bg-${cls}" style="width:${strength * 25}%"></div>
            </div>
            <small class="text-${cls}">${label}</small>` : '';
    });

    // Loading state
    document.getElementById('registerForm').addEventListener('submit', function () {
        document.getElementById('btnText').classList.add('d-none');
        document.getElementById('btnSpinner').classList.remove('d-none');
        document.getElementById('submitBtn').disabled = true;
    });
</script>
@endpush
@endsection
