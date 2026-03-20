@extends('layouts.app')
@section('title', 'Register - ProjectFlow')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card" style="max-width:480px">
        <div class="text-center mb-4">
            <div class="auth-logo mb-2"><i class="bi bi-layers-fill"></i></div>
            <h4 class="fw-700 mb-1" style="color:#1e1b4b">Create Account</h4>
            <p class="text-muted small">Join ProjectFlow to start submitting projects</p>
        </div>

        <form method="POST" action="{{ route('register') }}" id="registerForm" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="name" class="form-control border-start-0 ps-0 @error('name') is-invalid @enderror"
                           placeholder="John Doe" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror"
                           placeholder="you@example.com" value="{{ old('email') }}" required id="emailField">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div id="emailFeedback" class="small mt-1"></div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" id="passwordField"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Min. 8 characters" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <!-- Strength Bar -->
                    <div class="progress mt-2" style="height:4px">
                        <div id="strengthBar" class="progress-bar" style="width:0%;transition:all 0.3s"></div>
                    </div>
                    <div id="strengthText" class="small mt-1 text-muted"></div>
                </div>
                <div class="col-6">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="confirmPassword"
                           class="form-control" placeholder="Repeat password" required>
                    <div id="matchFeedback" class="small mt-1"></div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Account Type</label>
                <select name="role" class="form-select">
                    <option value="user">Regular User</option>
                    <option value="admin">Administrator</option>
                </select>
                <div class="form-text small text-muted">Admin accounts require approval</div>
            </div>

            <button type="submit" class="btn btn-primary-custom w-100" id="registerBtn">
                <span id="registerText"><i class="bi bi-person-plus me-2"></i>Create Account</span>
                <span id="registerSpinner" class="d-none">
                    <span class="spinner-border spinner-border-sm me-2"></span>Creating...
                </span>
            </button>
        </form>

        <hr class="my-4">
        <p class="text-center small text-muted mb-0">
            Already have an account?
            <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Sign in</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Password Strength
document.getElementById('passwordField').addEventListener('input', function() {
    const val = this.value;
    const bar = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');
    let strength = 0;
    if (val.length >= 8) strength++;
    if (/[A-Z]/.test(val)) strength++;
    if (/[0-9]/.test(val)) strength++;
    if (/[^A-Za-z0-9]/.test(val)) strength++;
    const colors = ['', 'bg-danger', 'bg-warning', 'bg-info', 'bg-success'];
    const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
    bar.style.width = (strength * 25) + '%';
    bar.className = 'progress-bar ' + (colors[strength] || '');
    text.textContent = labels[strength] || '';
    text.className = 'small mt-1 text-' + (strength < 2 ? 'danger' : strength < 4 ? 'warning' : 'success');
    checkMatch();
});

// Password match
document.getElementById('confirmPassword').addEventListener('input', checkMatch);
function checkMatch() {
    const p1 = document.getElementById('passwordField').value;
    const p2 = document.getElementById('confirmPassword').value;
    const fb = document.getElementById('matchFeedback');
    if (!p2) { fb.textContent = ''; return; }
    if (p1 === p2) {
        fb.innerHTML = '<span class="text-success"><i class="bi bi-check-circle me-1"></i>Passwords match</span>';
    } else {
        fb.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle me-1"></i>Passwords don\'t match</span>';
    }
}

// Form submit
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const p1 = document.getElementById('passwordField').value;
    const p2 = document.getElementById('confirmPassword').value;
    if (p1 !== p2) { e.preventDefault(); toastr.error('Passwords do not match.'); return; }
    document.getElementById('registerText').classList.add('d-none');
    document.getElementById('registerSpinner').classList.remove('d-none');
    document.getElementById('registerBtn').disabled = true;
});
</script>
@endpush
