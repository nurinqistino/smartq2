@extends('layouts.admin')

@section('title', 'Reset Password - Q-TRACK Staff Portal')

@section('content')
<div class="auth-container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-lg-4 col-md-6 col-sm-8">
            <div class="auth-card">
                <!-- Header -->
                <div class="auth-header text-center mb-4">
                    <div class="logo-container mb-3">
                        <img src="{{ asset('images/kwsp-logo.png') }}" alt="KWSP Logo" class="logo">
                    </div>
                    <h2 class="system-title">Q-TRACK</h2>
                    <p class="auth-subtitle">Staff Portal - KWSP Multi-Branch System</p>
                </div>

                <!-- Reset Password Form -->
                <div class="auth-form-container">
                    <div class="auth-tabs mb-4">
                        <div class="tab-header">
                            <span class="tab-title active">
                                <i class="bi bi-shield-lock me-2"></i>Reset Password
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('staff.reset.password.process') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" name="email" value="{{ $email }}">
                        
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-key me-2"></i>Create New Password
                            </h5>
                            <p class="section-description">Enter your new password for {{ $email }}</p>
                        </div>

                        <!-- New Password Field -->
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock me-1"></i>New Password
                            </label>
                            <div class="password-input-group">
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Enter new password (minimum 8 characters)"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                    <i class="bi bi-eye" id="password-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="form-group mb-4">
                            <label for="password_confirmation" class="form-label">
                                <i class="bi bi-lock-fill me-1"></i>Confirm New Password
                            </label>
                            <div class="password-input-group">
                                <input type="password" 
                                       class="form-control @error('password_confirmation') is-invalid @enderror" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       placeholder="Confirm your new password"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                                    <i class="bi bi-eye" id="password_confirmation-eye"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password Requirements -->
                        <div class="password-requirements mb-4">
                            <h6><i class="bi bi-info-circle me-1"></i>Password Requirements:</h6>
                            <ul>
                                <li>At least 8 characters long</li>
                                <li>Must be different from current password</li>
                                <li>Should contain a mix of letters and numbers</li>
                            </ul>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary btn-auth w-100 mb-3">
                            <i class="bi bi-check-circle me-2"></i>Reset Password
                        </button>

                        <!-- Back to Login -->
                        <div class="text-center">
                            <a href="{{ route('staff.login') }}" class="auth-link">
                                <i class="bi bi-arrow-left me-1"></i>Back to Login
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Footer Links -->
            <div class="auth-footer text-center mt-4">
                <a href="{{ route('visitor.home') }}" class="footer-link">
                    <i class="bi bi-house me-1"></i>Back to Visitor Portal
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.auth-container {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    min-height: 100vh;
    padding: 20px;
}

.auth-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.logo-container .logo {
    width: 60px;
    height: 60px;
}

.system-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.auth-subtitle {
    color: #7f8c8d;
    font-size: 0.9rem;
    margin: 5px 0 0 0;
}

.auth-tabs {
    border-bottom: 2px solid #e74c3c;
}

.tab-header {
    display: flex;
    justify-content: center;
}

.tab-title {
    background: #e74c3c;
    color: white;
    padding: 12px 24px;
    border-radius: 8px 8px 0 0;
    font-weight: 600;
    font-size: 1rem;
}

.form-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    border-left: 4px solid #e74c3c;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
    margin: 0 0 10px 0;
}

.section-description {
    color: #6c757d;
    margin: 0;
    font-size: 0.9rem;
}

.password-input-group {
    position: relative;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 45px 12px 15px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #e74c3c;
    box-shadow: 0 0 0 0.2rem rgba(231, 76, 60, 0.25);
}

.password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    padding: 0;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.password-toggle:hover {
    color: #e74c3c;
}

.password-requirements {
    background: #e8f4fd;
    border: 1px solid #b8daff;
    border-radius: 8px;
    padding: 15px;
}

.password-requirements h6 {
    color: #004085;
    margin: 0 0 10px 0;
    font-size: 0.9rem;
}

.password-requirements ul {
    margin: 0;
    padding-left: 20px;
}

.password-requirements li {
    color: #004085;
    font-size: 0.85rem;
    margin-bottom: 5px;
}

.btn-auth {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(231, 76, 60, 0.3);
}

.auth-link {
    color: #e74c3c;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.auth-link:hover {
    color: #c0392b;
}

.footer-link {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 0.9rem;
}

.footer-link:hover {
    color: white;
}

@media (max-width: 768px) {
    .auth-card {
        padding: 30px 20px;
    }
    
    .system-title {
        font-size: 2rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const eye = document.getElementById(fieldId + '-eye');
    
    if (field.type === 'password') {
        field.type = 'text';
        eye.classList.remove('bi-eye');
        eye.classList.add('bi-eye-slash');
    } else {
        field.type = 'password';
        eye.classList.remove('bi-eye-slash');
        eye.classList.add('bi-eye');
    }
}

// Password validation
document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (password && confirmPassword && password !== confirmPassword) {
        this.classList.add('is-invalid');
    } else {
        this.classList.remove('is-invalid');
    }
});
</script>
@endpush
