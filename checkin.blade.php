@extends('layouts.app')

@section('title', 'Check In - Q-TRACK')

@section('content')
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="{{ route('visitor.index') }}">
            <div class="d-flex align-items-center">
                <img src="{{ asset('images/logo.png') }}" alt="Q-TRACK Logo" class="logo-img me-2" style="height: 35px;">
                <div class="d-inline-flex flex-column me-2">
                    <span class="brand-text" style="font-size: 1.4rem;">Q-TRACK</span>
                    <small class="brand-tagline" style="font-size: 0.7rem;">Track our turn, Anytime</small>
                </div>
                <div class="brand-separator mx-2" style="height: 30px; width: 2px; background: var(--primary-color); opacity: 0.6;"></div>
                <img src="{{ asset('images/kwsp-logo.png') }}" alt="KWSP EPF Logo" class="kwsp-logo ms-2" style="height: 30px;">
            </div>
        </a>
        <a href="{{ route('visitor.index') }}" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Home
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card card-custom">
                <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));">
                    <h3 class="mb-0"><i class="bi bi-person-plus me-2"></i>Visitor Check-In</h3>
                    <p class="mb-0 mt-2 opacity-75">Fill in your details to get a queue number</p>
                </div>
                <div class="card-body p-4">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <form action="{{ route('visitor.checkin.process') }}" method="POST">
                        @csrf
                        
                        <!-- Branch Selection -->
                        <div class="mb-4">
                            <label for="branch_id" class="form-label fw-semibold">
                                <i class="bi bi-building me-1" style="color: var(--primary-color);"></i>Select KWSP Branch <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg @error('branch_id') is-invalid @enderror" 
                                    id="branch_id" name="branch_id" required>
                                <option value="">-- Choose your KWSP branch --</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->branch_id }}" 
                                            data-code="{{ $branch->branch_code }}"
                                            data-name="{{ $branch->branch_full_name }}"
                                            {{ old('branch_id') == $branch->branch_id ? 'selected' : '' }}>
                                        {{ $branch->branch_full_name }} ({{ $branch->city }}, {{ $branch->state }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Your queue number will be specific to the selected branch
                            </div>
                            @error('branch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Queue Number Preview -->
                        <div class="mb-4" id="queue-preview" style="display: none;">
                            <div class="alert alert-info">
                                <i class="bi bi-ticket-perforated me-2"></i>
                                <strong>Your Queue Number Preview:</strong> 
                                <span id="queue-number-preview" class="badge bg-primary ms-2"></span>
                                <br>
                                <small>Final number will be assigned upon submission</small>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="visitor_fullname" class="form-label fw-semibold">
                                <i class="bi bi-person me-1"></i>Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-lg @error('visitor_fullname') is-invalid @enderror" 
                                   id="visitor_fullname" name="visitor_fullname" value="{{ old('visitor_fullname') }}"
                                   placeholder="Enter your full name" required>
                            @error('visitor_fullname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="phone_number" class="form-label fw-semibold">
                                <i class="bi bi-phone me-1"></i>Phone Number <span class="text-danger">*</span>
                            </label>
                            <input type="tel" class="form-control form-control-lg @error('phone_number') is-invalid @enderror" 
                                   id="phone_number" name="phone_number" value="{{ old('phone_number') }}"
                                   placeholder="e.g., 012-3456789" required>
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="visitor_email" class="form-label fw-semibold">
                                <i class="bi bi-envelope me-1"></i>Email (Optional)
                            </label>
                            <input type="email" class="form-control form-control-lg @error('visitor_email') is-invalid @enderror" 
                                   id="visitor_email" name="visitor_email" value="{{ old('visitor_email') }}"
                                   placeholder="your.email@example.com">
                            @error('visitor_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="service_type_id" class="form-label fw-semibold">
                                <i class="bi bi-list-check me-1"></i>Select Service <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg @error('service_type_id') is-invalid @enderror" 
                                    id="service_type_id" name="service_type_id" required>
                                <option value="">-- Choose a service --</option>
                                @foreach($serviceTypes as $service)
                                    <option value="{{ $service->service_type_id }}" {{ old('service_type_id') == $service->service_type_id ? 'selected' : '' }}>
                                        {{ $service->service_name }} ({{ $service->service_code }}) - Est. {{ $service->estimated_duration }} mins
                                    </option>
                                @endforeach
                            </select>
                            @error('service_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary-custom btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Get My Queue Number
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center py-3 bg-light">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        You will receive a branch-specific tracking link to monitor your queue status
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer text-center mt-auto">
    <div class="container">
        <div class="mb-2 d-flex align-items-center justify-content-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="Q-TRACK Logo" style="height: 25px;">
            <div style="height: 20px; width: 1px; background: var(--primary-color); opacity: 0.8;"></div>
            <img src="{{ asset('images/kwsp-logo.png') }}" alt="KWSP EPF Logo" style="height: 22px;">
        </div>
        <p class="mb-0">&copy; {{ date('Y') }} Q-TRACK - Multi-Branch Queue Management</p>
        <small class="text-white-50">Powered by Smart Queue Technology | KWSP EPF</small>
    </div>
</footer>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const branchSelect = document.getElementById('branch_id');
    const queuePreview = document.getElementById('queue-preview');
    const queueNumberPreview = document.getElementById('queue-number-preview');
    
    branchSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (selectedOption.value) {
            const branchCode = selectedOption.getAttribute('data-code');
            const branchName = selectedOption.getAttribute('data-name');
            
            // Show preview with estimated queue number
            const estimatedNumber = branchCode + '###';
            queueNumberPreview.textContent = estimatedNumber;
            queuePreview.style.display = 'block';
            
            // Update form title to show selected branch
            const cardHeader = document.querySelector('.card-header h3');
            cardHeader.innerHTML = '<i class="bi bi-person-plus me-2"></i>Check-In at ' + branchName;
        } else {
            queuePreview.style.display = 'none';
            // Reset title
            const cardHeader = document.querySelector('.card-header h3');
            cardHeader.innerHTML = '<i class="bi bi-person-plus me-2"></i>Visitor Check-In';
        }
    });
});
</script>
@endpush
@endsection
