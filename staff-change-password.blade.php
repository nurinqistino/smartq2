@extends('layouts.staff')

@section('title', 'Change Password - Q-TRACK Staff Dashboard')

@section('content')
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="bi bi-shield-lock me-2"></i>Change Password
                </h2>
                <p class="page-subtitle">Update your account password for better security</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Change Password Form -->
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-key me-2"></i>Update Password
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('staff.change.password.process') }}">
                        @csrf
                        
                        <!-- Current Password -->
                        <div class="form-group mb-4">
                            <label for="current_password" class="form-label">
                                <i class="bi bi-lock me-1"></i>Current Password <span class="text-danger">*</span>
                            </label>
                            <div class="password-input-group">
                                <input type="password" 
                                       class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" 
                                       name="current_password" 
                                       placeholder="Enter your current password"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePassword('current_password')">
                                    <i class="bi bi-eye" id="current_password-eye"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div class="form-group mb-4">
                            <label for="password" class="form-label">
                                <i class="bi bi-shield-plus me-1"></i>New Password <span class="text-danger">*</span>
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

                        <!-- Confirm New Password -->
                        <div class="form-group mb-4">
                            <label for="password_confirmation" class="form-label">
                                <i class="bi bi-shield-check me-1"></i>Confirm New Password <span class="text-danger">*</span>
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
                        <div class="alert alert-info mb-4">
                            <h6 class="alert-heading">
                                <i class="bi bi-info-circle me-1"></i>Password Requirements
                            </h6>
                            <ul class="mb-0">
                                <li>At least 8 characters long</li>
                                <li>Must be different from current password</li>
                                <li>Should contain a mix of letters, numbers, and special characters</li>
                                <li>Avoid using personal information</li>
                            </ul>
                        </div>

                        <!-- Security Note -->
                        <div class="alert alert-warning mb-4">
                            <h6 class="alert-heading">
                                <i class="bi bi-shield-exclamation me-1"></i>Security Notice
                            </h6>
                            <p class="mb-0">
                                After changing your password, you will remain logged in on this device. 
                                However, you'll need to use the new password for future logins.
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary me-md-2">
                                <i class="bi bi-x-circle me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Additional Security Tips -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-lightbulb me-1"></i>Security Tips
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="bi bi-check-circle-fill text-success me-1"></i>Do:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-dot"></i>Use a unique password for your KWSP account</li>
                                <li><i class="bi bi-dot"></i>Include uppercase and lowercase letters</li>
                                <li><i class="bi bi-dot"></i>Add numbers and special characters</li>
                                <li><i class="bi bi-dot"></i>Change password regularly</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-x-circle-fill text-danger me-1"></i>Don't:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-dot"></i>Use personal information (name, birthday)</li>
                                <li><i class="bi bi-dot"></i>Reuse old passwords</li>
                                <li><i class="bi bi-dot"></i>Share your password with others</li>
                                <li><i class="bi bi-dot"></i>Write passwords in obvious places</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.password-input-group {
    position: relative;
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
    z-index: 10;
}

.password-toggle:hover {
    color: #e74c3c;
}

.form-control {
    padding-right: 45px;
}

.alert ul {
    margin-bottom: 0;
    padding-left: 20px;
}

.alert ul li {
    margin-bottom: 5px;
}

.page-header {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e9ecef;
}

.page-title {
    color: #2c3e50;
    font-weight: 600;
    margin: 0;
}

.page-subtitle {
    color: #6c757d;
    margin: 5px 0 0 0;
}

.card {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: none;
    border-radius: 10px;
}

.card-header {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    border-radius: 10px 10px 0 0 !important;
    padding: 15px 20px;
}

.btn-primary {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    border: none;
    padding: 10px 20px;
    font-weight: 500;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #c0392b, #a93226);
    transform: translateY(-1px);
}

.list-unstyled li {
    padding: 3px 0;
    color: #6c757d;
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

// Real-time password confirmation validation
document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (password && confirmPassword) {
        if (password !== confirmPassword) {
            this.classList.add('is-invalid');
            this.setCustomValidity('Passwords do not match');
        } else {
            this.classList.remove('is-invalid');
            this.setCustomValidity('');
        }
    }
});

// Password strength indicator (optional)
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]/)) strength++;
    if (password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[^a-zA-Z0-9]/)) strength++;
    
    // You can add visual strength indicator here if needed
});
</script>
@endpush
