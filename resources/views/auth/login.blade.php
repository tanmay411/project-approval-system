@extends('layouts.app')
@section('title', 'Login - ProjectFlow')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="auth-logo mb-2"><i class="bi bi-layers-fill"></i></div>
            <h4 class="fw-700 mb-1" style="color:#1e1b4b">Welcome Back</h4>
            <p class="text-muted small">Sign in to your ProjectFlow account</p>
        </div>

        @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 py-2 small">
            <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror"
                           placeholder="you@example.com" value="{{ old('email') }}" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label d-flex justify-content-between">
                    Password
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-primary small text-decoration-none">Forgot password?</a>
                    @endif
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" id="passwordField"
                           class="form-control border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                    <button type="button" class="input-group-text bg-light" onclick="togglePassword()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Remember me for 30 days</label>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100" id="loginBtn">
                <span id="loginText"><i class="bi bi-box-arrow-in-right me-2"></i>Sign In</span>
                <span id="loginSpinner" class="d-none">
                    <span class="spinner-border spinner-border-sm me-2"></span>Signing in...
                </span>
            </button>
        </form>

        <hr class="my-4">
        <p class="text-center small text-muted mb-0">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Create one free</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword() {
    const field = document.getElementById('passwordField');
    const icon = document.getElementById('eyeIcon');
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

document.getElementById('loginForm').addEventListener('submit', function() {
    document.getElementById('loginText').classList.add('d-none');
    document.getElementById('loginSpinner').classList.remove('d-none');
    document.getElementById('loginBtn').disabled = true;
});
</script>
@endpush
