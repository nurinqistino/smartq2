@extends('layouts.app')

@section('title', 'Staff Access - Q-TRACK')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #1a1a1a 0%, #2c1810 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                        <img src="{{ asset('images/logo.png') }}" alt="Q-TRACK Logo" style="height: 35px;">
                        <div style="height: 25px; width: 2px; background: rgba(255,255,255,0.6); opacity: 0.8;"></div>
                        <img src="{{ asset('images/kwsp-logo.png') }}" alt="KWSP EPF Logo" style="height: 30px;">
                    </div>
                    <h2 class="text-white">Q-TRACK</h2>
                    <p class="text-white-50">Staff Portal - KWSP Multi-Branch System</p>
                </div>
                
                <!-- Login/Signup Toggle Tabs -->
                <div class="card card-custom">
                    <div class="card-header p-0 border-0">
                        <nav>
                            <div class="nav nav-tabs justify-content-center" id="nav-tab" role="tablist" style="border: none;">
                                <button class="nav-link active px-4 py-3 tab-button" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-panel" type="button" role="tab" aria-controls="login-panel" aria-selected="true">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Staff Login
                                </button>
                                <button class="nav-link px-4 py-3 tab-button" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup-panel" type="button" role="tab" aria-controls="signup-panel" aria-selected="false">
                                    <i class="bi bi-person-plus me-2"></i>Staff Registration
                                </button>
                            </div>
                        </nav>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="tab-content" id="nav-tabContent">
                            <!-- Login Panel -->
                            <div class="tab-pane fade show active" id="login-panel" role="tabpanel" aria-labelledby="login-tab">
                                <div class="text-center mb-4">
                                    <h4><i class="bi bi-person-badge me-2"></i>Staff Login</h4>
                                    <small class="text-muted">Access your Q-TRACK staff dashboard</small>
                                </div>
                                
                                @if(session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                
                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show">
                                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                
                                <form action="{{ route('staff.login.process') }}" method="POST">
                                    @csrf
                                    
                                    <div class="mb-4">
                                        <label for="username" class="form-label fw-semibold">
                                            <i class="bi bi-person me-1"></i>Username or Email
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="username" name="username" 
                                               placeholder="Enter username or KWSP email" required autofocus>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="password" class="form-label fw-semibold">
                                            <i class="bi bi-lock me-1"></i>Password
                                        </label>
                                        <div class="input-group">
                                            <input type="password" class="form-control form-control-lg" id="password" name="password" 
                                                   placeholder="Enter your password" required>
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                                                <i class="bi bi-eye" id="toggleIcon"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary-custom btn-lg">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                        </button>
                                    </div>
                                </form>

                                <div class="text-center mt-3">
                                    <a href="{{ route('staff.forgot.password') }}" class="text-decoration-none" style="color: #e74c3c;">
                                        <i class="bi bi-key me-1"></i>Forgot Password?
                                    </a>
                                </div>
                            </div>

                            <!-- Signup Panel -->
                            <div class="tab-pane fade" id="signup-panel" role="tabpanel" aria-labelledby="signup-tab">
                                <div class="text-center mb-4">
                                    <h4><i class="bi bi-person-plus me-2"></i>Staff Registration</h4>
                                    <small class="text-muted">Register with your official KWSP email</small>
                                </div>
                                
                                @if(session('signup_error'))
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('signup_error') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                
                                @if(session('signup_success'))
                                    <div class="alert alert-success alert-dismissible fade show">
                                        <i class="bi bi-check-circle me-2"></i>{{ session('signup_success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                
                                <!-- KWSP Email Validation Alert -->
                                <div class="alert alert-info mb-4">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <strong>Security Notice:</strong> Only official KWSP email addresses (@kwsp.gov.my) are allowed to register.
                                </div>
                                
                                <form action="{{ route('staff.signup.process') }}" method="POST" id="signupForm">
                                    @csrf
                                    
                                    <div class="mb-3">
                                        <label for="staff_name" class="form-label fw-semibold">
                                            <i class="bi bi-person me-1"></i>Full Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control form-control-lg @error('staff_name') is-invalid @enderror" 
                                               id="staff_name" name="staff_name" value="{{ old('staff_name') }}"
                                               placeholder="Enter your full name" required>
                                        @error('staff_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-semibold">
                                            <i class="bi bi-envelope me-1"></i>KWSP Email <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email') }}"
                                               placeholder="name@kwsp.gov.my" required>
                                        <div class="form-text">
                                            <i class="bi bi-shield-check me-1 text-success"></i>
                                            Must be a valid KWSP email ending with @kwsp.gov.my
                                        </div>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Branch Selection -->
                                    <div class="mb-3">
                                        <label for="branch_id" class="form-label fw-semibold">
                                            <i class="bi bi-building me-1"></i>Select Your KWSP Branch <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select form-select-lg @error('branch_id') is-invalid @enderror" 
                                                id="branch_id" name="branch_id" required>
                                            <option value="">-- Choose your working branch --</option>
                                            <option value="1" {{ old('branch_id') == '1' ? 'selected' : '' }}>KWSP Kwasa Damansara - Petaling Jaya, Selangor</option>
                                            <option value="2" {{ old('branch_id') == '2' ? 'selected' : '' }}>KWSP KL Sentral - Kuala Lumpur</option>
                                            <option value="3" {{ old('branch_id') == '3' ? 'selected' : '' }}>KWSP Menara Carpark - Kuala Lumpur</option>
                                            <option value="4" {{ old('branch_id') == '4' ? 'selected' : '' }}>KWSP Shah Alam - Shah Alam, Selangor</option>
                                            <option value="5" {{ old('branch_id') == '5' ? 'selected' : '' }}>KWSP Petaling Jaya - Petaling Jaya, Selangor</option>
                                            <option value="6" {{ old('branch_id') == '6' ? 'selected' : '' }}>KWSP Johor Bahru - Johor Bahru, Johor</option>
                                            <option value="7" {{ old('branch_id') == '7' ? 'selected' : '' }}>KWSP George Town - Penang</option>
                                            <option value="8" {{ old('branch_id') == '8' ? 'selected' : '' }}>KWSP Ipoh - Perak</option>
                                        </select>
                                        <div class="form-text">
                                            <i class="bi bi-info-circle me-1 text-primary"></i>
                                            Select the KWSP branch where you will be working
                                        </div>
                                        @error('branch_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="staff_id_number" class="form-label fw-semibold">
                                            <i class="bi bi-card-text me-1"></i>Staff ID Number <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control form-control-lg @error('staff_id_number') is-invalid @enderror" 
                                               id="staff_id_number" name="staff_id_number" value="{{ old('staff_id_number') }}"
                                               placeholder="e.g., KW2024001" required>
                                        <div class="form-text">
                                            <i class="bi bi-id-card me-1"></i>
                                            Enter your official KWSP staff ID number
                                        </div>
                                        @error('staff_id_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="password_signup" class="form-label fw-semibold">
                                            <i class="bi bi-lock me-1"></i>Password <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                                   id="password_signup" name="password" placeholder="Create strong password" required>
                                            <button class="btn btn-outline-secondary" type="button" onclick="toggleSignupPassword()">
                                                <i class="bi bi-eye" id="toggleSignupIcon"></i>
                                            </button>
                                        </div>
                                        <div class="form-text">Password must be at least 8 characters long</div>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="password_confirmation" class="form-label fw-semibold">
                                            <i class="bi bi-lock-fill me-1"></i>Confirm Password <span class="text-danger">*</span>
                                        </label>
                                        <input type="password" class="form-control form-control-lg" 
                                               id="password_confirmation" name="password_confirmation" 
                                               placeholder="Confirm your password" required>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="terms_agreement" required>
                                            <label class="form-check-label text-sm" for="terms_agreement">
                                                I confirm that I am a KWSP staff member and agree to use this system responsibly.
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="bi bi-person-plus me-2"></i>Register as KWSP Staff
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="{{ route('visitor.index') }}" class="text-white-50 text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i>Back to Visitor Portal
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Enhanced Tab Styling with Better Color Contrast */
.nav-tabs {
    border-bottom: none;
    background: transparent;
}

.nav-tabs .nav-link {
    border: none;
    border-radius: 0;
    font-weight: 700;
    transition: all 0.3s ease;
    position: relative;
    background: rgba(233, 61, 90, 0.8) !important;
    color: rgba(255, 255, 255, 0.7) !important;
}

.nav-tabs .nav-link:hover {
    border: none;
    background: rgba(233, 61, 90, 0.9) !important;
    color: white !important;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
}

.nav-tabs .nav-link.active {
    border: none;
    background: white !important;
    color: var(--primary-color) !important;
    text-shadow: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Branch Selection Enhancement */
#branch_id {
    font-family: 'Inter', sans-serif;
    font-weight: 500;
}

#branch_id option {
    padding: 8px;
}

.form-text .bi-info-circle {
    color: #0d6efd !important;
}

/* Enhanced Form Styling */
.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(233, 61, 90, 0.15);
}

.form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(233, 61, 90, 0.15);
}

.btn-success {
    background: #28a745;
    border-color: #28a745;
}

.btn-success:hover {
    background: #218838;
    border-color: #1e7e34;
}

/* Alert Enhancements */
.alert-info {
    border-left: 4px solid #17a2b8;
    background: rgba(23, 162, 184, 0.05);
}

/* Email Validation Styling */
#email {
    font-family: 'Consolas', 'Monaco', monospace;
}

/* Security Badge */
.form-text .bi-shield-check {
    color: #28a745 !important;
}

/* Tab Button Enhancement for Better Click Area */
.tab-button {
    min-width: 160px;
    text-align: center;
}

/* Ensure text is always visible on tabs */
.nav-tabs .nav-link {
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
}

.nav-tabs .nav-link.active {
    text-shadow: none;
    font-weight: 700;
}
</style>
@endpush

@push('scripts')
<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('bi-eye');
            toggleIcon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('bi-eye-slash');
            toggleIcon.classList.add('bi-eye');
        }
    }
    
    function toggleSignupPassword() {
        const passwordInput = document.getElementById('password_signup');
        const toggleIcon = document.getElementById('toggleSignupIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('bi-eye');
            toggleIcon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('bi-eye-slash');
            toggleIcon.classList.add('bi-eye');
        }
    }
    
    // KWSP Email Validation
    document.getElementById('email').addEventListener('input', function() {
        const email = this.value.toLowerCase();
        const isValid = email.endsWith('@kwsp.gov.my') && email.length > '@kwsp.gov.my'.length;
        
        if (email && !isValid) {
            this.classList.add('is-invalid');
            this.style.borderColor = '#dc3545';
        } else {
            this.classList.remove('is-invalid');
            this.style.borderColor = '#28a745';
        }
    });
    
    // Branch Selection Enhancement
    document.getElementById('branch_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            // Add visual feedback
            this.style.borderColor = '#28a745';
            this.style.background = 'rgba(40, 167, 69, 0.05)';
        } else {
            this.style.borderColor = '#ced4da';
            this.style.background = 'white';
        }
    });
    
    // Form Submission Validation
    document.getElementById('signupForm').addEventListener('submit', function(e) {
        const email = document.getElementById('email').value.toLowerCase();
        const branchId = document.getElementById('branch_id').value;
        const password = document.getElementById('password_signup').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        
        // Email validation
        if (!email.endsWith('@kwsp.gov.my') || email.length <= '@kwsp.gov.my'.length) {
            e.preventDefault();
            alert('Please enter a valid KWSP email address ending with @kwsp.gov.my');
            return false;
        }
        
        // Branch validation
        if (!branchId) {
            e.preventDefault();
            alert('Please select your KWSP branch');
            document.getElementById('branch_id').focus();
            return false;
        }
        
        // Password validation
        if (password.length < 8) {
            e.preventDefault();
            alert('Password must be at least 8 characters long');
            return false;
        }
        
        // Password confirmation
        if (password !== passwordConfirm) {
            e.preventDefault();
            alert('Passwords do not match');
            return false;
        }
        
        return true;
    });
    
    // Show signup tab if there's a signup error/success
    @if(session('signup_error') || session('signup_success'))
        document.getElementById('signup-tab').click();
    @endif
</script>
@endpush
