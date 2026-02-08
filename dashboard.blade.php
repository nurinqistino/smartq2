@extends('layouts.app')

@section('title', 'Staff Dashboard - Q-TRACK Smart Queue System')

@push('styles')
<style>
    :root {
        --primary-color: #e74c3c;
        --secondary-color: #c0392b;
        --success-color: #27ae60;
        --warning-color: #f39c12;
        --info-color: #3498db;
        --dark-color: #2c3e50;
    }

    .dashboard-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .top-bar {
        background: white;
        padding: 15px 30px;
        box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        border-bottom: 3px solid var(--primary-color);
    }
    
    .system-title {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 1.8rem;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    .counter-badge {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
    }
    
    .current-customer-card {
        background: linear-gradient(135deg, var(--success-color) 0%, #2ecc71 100%);
        color: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(39, 174, 96, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .current-customer-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        transform: rotate(45deg);
    }
    
    .current-queue-number {
        font-size: 4rem;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    .action-btn {
        padding: 15px 25px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: 2px solid rgba(255,255,255,0.3);
    }
    
    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    
    .card-custom:hover {
        transform: translateY(-5px);
    }
    
    .card-header.bg-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
    }
    
    .card-header.bg-warning {
        background: linear-gradient(135deg, var(--warning-color), #e67e22) !important;
    }
    
    .waiting-list-card {
        max-height: 500px;
        overflow-y: auto;
    }
    
    .waiting-list-card::-webkit-scrollbar {
        width: 6px;
    }
    
    .waiting-list-card::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    .waiting-list-card::-webkit-scrollbar-thumb {
        background: var(--primary-color);
        border-radius: 3px;
    }
    
    .queue-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px;
        border-bottom: 1px solid #eee;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .queue-item:hover {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        transform: translateX(5px);
    }
    
    .queue-item:last-child {
        border-bottom: none;
    }
    
    .queue-item-number {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--primary-color);
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        border-top: 4px solid var(--primary-color);
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 10px;
    }
    
    .stat-label {
        color: #6c757d;
        font-weight: 500;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border: none;
        color: white;
        font-weight: 600;
        padding: 15px 30px;
        border-radius: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(231, 76, 60, 0.4);
        background: linear-gradient(135deg, var(--secondary-color), #a93226);
    }
    
    .btn-primary-custom:disabled {
        background: #6c757d;
        transform: none;
        box-shadow: none;
        cursor: not-allowed;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 6px 12px;
        border-radius: 20px;
    }
    
    .alert {
        border: none;
        border-radius: 12px;
        padding: 15px 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        border-left: 4px solid #28a745;
        color: #155724;
    }
    
    .alert-danger {
        background: linear-gradient(135deg, #f8d7da, #f5c6cb);
        border-left: 4px solid #dc3545;
        color: #721c24;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #d1ecf1, #bee5eb);
        border-left: 4px solid #17a2b8;
        color: #0c5460;
    }
    
    .alert-warning {
        background: linear-gradient(135deg, #fff3cd, #ffeaa7);
        border-left: 4px solid #ffc107;
        color: #856404;
    }
    
    .form-control, .form-select {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(231, 76, 60, 0.25);
    }
    
    /* Action buttons styling */
    .top-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-change-password {
        background: linear-gradient(135deg, var(--warning-color), #e67e22);
        border: none;
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }
    
    .btn-change-password:hover {
        background: linear-gradient(135deg, #e67e22, #d35400);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        color: white;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .top-bar {
            padding: 15px;
        }
        
        .top-actions {
            flex-wrap: wrap;
            gap: 5px;
        }
        
        .current-queue-number {
            font-size: 3rem;
        }
        
        .action-btn {
            padding: 12px 20px;
            font-size: 0.9rem;
        }
        
        .stat-card {
            padding: 20px;
        }
        
        .stat-number {
            font-size: 2rem;
        }
    }
    
    /* Loading Animation */
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Top Bar -->
    <div class="top-bar d-flex justify-content-between align-items-center flex-wrap">
        <div class="d-flex align-items-center">
            <div>
                <h4 class="system-title mb-0">
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>Q-TRACK
                </h4>
                <small class="text-muted">Counter Staff Dashboard</small>
            </div>
        </div>
        
        <div class="top-actions">
            @if($staff->assigned_counter)
                <span class="counter-badge">
                    <i class="bi bi-geo-alt me-1"></i>Counter {{ $staff->assigned_counter }}
                </span>
            @endif
            
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted d-none d-md-inline">
                    <i class="bi bi-person-circle me-1"></i>{{ $staff->staff_name }}
                </span>
                
                <!-- Change Password Button -->
                <a href="{{ route('staff.change.password') }}" 
                   class="btn btn-change-password" 
                   title="Change Password">
                    <i class="bi bi-shield-lock me-1"></i>
                    <span class="d-none d-sm-inline">Password</span>
                </a>
                
                <!-- Logout Button -->
                <form action="{{ route('staff.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Logout">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        <span class="d-none d-sm-inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="container-fluid p-4">
        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show">
                <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- Left Column - Counter Settings & Current Customer -->
            <div class="col-lg-6 mb-4">
                <!-- Counter Settings -->
                @if(!$staff->assigned_counter)
                <div class="card card-custom mb-4">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-exclamation-triangle me-2"></i>Set Your Counter
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">You need to set your counter number before you can serve customers.</p>
                        <form action="{{ route('staff.set-counter') }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-8">
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       name="counter_number" 
                                       placeholder="Enter counter number (e.g., 1, 2, A1)" 
                                       required>
                            </div>
                            <div class="col-4">
                                <button type="submit" class="btn btn-primary-custom w-100">
                                    <i class="bi bi-check-circle me-1"></i>Set Counter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Current Customer -->
                @if(isset($currentQueue) && $currentQueue)
                <div class="current-customer-card mb-4">
                    <div class="text-center">
                        <p class="mb-2 opacity-75 fw-semibold">
                            <i class="bi bi-megaphone me-1"></i>Now Serving
                        </p>
                        <div class="current-queue-number">{{ $currentQueue->queue_number }}</div>
                        <div class="mt-3">
                            <p class="mb-1 fw-semibold">
                                <i class="bi bi-person-fill me-1"></i>{{ $currentQueue->visitor->visitor_fullname }}
                            </p>
                            <p class="mb-1 opacity-75">
                                <i class="bi bi-tag-fill me-1"></i>{{ $currentQueue->serviceType->service_name }}
                            </p>
                            <p class="mb-0 opacity-75">
                                <i class="bi bi-telephone-fill me-1"></i>{{ $currentQueue->visitor->phone_number }}
                            </p>
                        </div>
                    </div>
                    
                    <hr class="my-4 opacity-50">
                    
                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                        @if($currentQueue->queue_status === 'Called')
                        <form action="{{ route('staff.start-serving', $currentQueue->queue_id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light action-btn">
                                <i class="bi bi-play-circle-fill me-1"></i>Start Serving
                            </button>
                        </form>
                        @endif
                        
                        <form action="{{ route('staff.complete-service', $currentQueue->queue_id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="outcome" value="Successful">
                            <button type="submit" class="btn btn-light action-btn">
                                <i class="bi bi-check-circle-fill me-1"></i>Complete
                            </button>
                        </form>
                        
                        <form action="{{ route('staff.no-show', $currentQueue->queue_id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-outline-light action-btn" 
                                    onclick="return confirm('Mark this customer as no show?')">
                                <i class="bi bi-person-x-fill me-1"></i>No Show
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <div class="card card-custom mb-4">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                        <h4 class="text-muted mb-2">No Customer Being Served</h4>
                        <p class="text-muted mb-4">Click "Call Next Customer" to serve the next person in queue</p>
                        
                        <form action="{{ route('staff.call-next') }}" method="POST">
                            @csrf
                            <div class="row justify-content-center mb-3">
                                <div class="col-md-8">
                                    <select name="service_type_id" class="form-select mb-3">
                                        <option value="">All Services</option>
                                        @if(isset($serviceTypes))
                                            @foreach($serviceTypes as $service)
                                                <option value="{{ $service->service_type_id }}">
                                                    {{ $service->service_name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <button type="submit" 
                                    class="btn btn-primary-custom btn-lg" 
                                    {{ !$staff->assigned_counter ? 'disabled' : '' }}>
                                <i class="bi bi-megaphone me-2"></i>
                                Call Next Customer
                            </button>
                            @if(!$staff->assigned_counter)
                            <p class="text-muted mt-2 mb-0">
                                <small><i class="bi bi-info-circle me-1"></i>Please set your counter first</small>
                            </p>
                            @endif
                        </form>
                    </div>
                </div>
                @endif

                <!-- Quick Stats -->
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-number">
                                {{ isset($todayStats) ? $todayStats['total_served'] : 0 }}
                            </div>
                            <div class="stat-label">
                                <i class="bi bi-check-circle me-1"></i>Served Today
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-number">
                                {{ isset($todayStats) ? $todayStats['total_waiting'] : 0 }}
                            </div>
                            <div class="stat-label">
                                <i class="bi bi-clock me-1"></i>Still Waiting
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Waiting List -->
            <div class="col-lg-6">
                <div class="card card-custom">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-people-fill me-2"></i>Waiting Queue
                        </h5>
                        <span class="badge bg-light text-primary">
                            {{ isset($waitingQueues) ? $waitingQueues->count() : 0 }} waiting
                        </span>
                    </div>
                    <div class="card-body p-0 waiting-list-card">
                        @if(isset($waitingQueues) && $waitingQueues->count() > 0)
                            @foreach($waitingQueues as $index => $queue)
                            <div class="queue-item">
                                <div>
                                    <span class="queue-item-number">{{ $queue->queue_number }}</span>
                                    <span class="badge bg-secondary ms-2">
                                        {{ $queue->serviceType->service_code ?? 'N/A' }}
                                    </span>
                                    @if(isset($queue->priority_level))
                                        @if($queue->priority_level === 'Priority')
                                            <span class="badge bg-warning text-dark ms-1">Priority</span>
                                        @elseif($queue->priority_level === 'VIP')
                                            <span class="badge bg-danger ms-1">VIP</span>
                                        @endif
                                    @endif
                                    <br>
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>
                                        {{ $queue->visitor->visitor_fullname ?? 'Unknown' }} • 
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $queue->enrollment_time ? $queue->enrollment_time->format('h:i A') : 'N/A' }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">
                                        <i class="bi bi-hash"></i>{{ $index + 1 }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-check-circle display-4 mb-3"></i>
                            <h5>No Customers Waiting</h5>
                            <p class="mb-0">All caught up! Great job! 👏</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-refresh queue data every 15 seconds
    function refreshQueueData() {
        const badge = document.querySelector('.card-header .badge');
        if (badge) {
            // Add loading indicator
            const originalText = badge.textContent;
            badge.innerHTML = '<span class="loading-spinner"></span>';
            
            fetch('{{ route("staff.queue-data") }}')
                .then(response => response.json())
                .then(data => {
                    // Update waiting count badge
                    badge.textContent = data.totalWaiting + ' waiting';
                    
                    // Update stats
                    const servedStat = document.querySelector('.stat-number');
                    if (servedStat && data.totalServed !== undefined) {
                        servedStat.textContent = data.totalServed;
                    }
                    
                    // Play notification sound if new customer (optional)
                    if (data.totalWaiting > 0 && data.newCustomer) {
                        playNotificationSound();
                    }
                })
                .catch(error => {
                    console.error('Error refreshing queue data:', error);
                    badge.textContent = originalText; // Restore original text on error
                });
        }
    }
    
    // Optional: Play notification sound
    function playNotificationSound() {
        // You can add audio notification here
        // const audio = new Audio('/sounds/notification.mp3');
        // audio.play().catch(e => console.log('Audio play failed:', e));
    }
    
    // Auto-refresh every 15 seconds
    setInterval(refreshQueueData, 15000);
    
    // Show confirmation for important actions
    document.querySelectorAll('form').forEach(form => {
        const button = form.querySelector('button[type="submit"]');
        if (button && button.textContent.includes('No Show')) {
            form.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to mark this customer as no show?')) {
                    e.preventDefault();
                }
            });
        }
    });
    
    // Add loading state to buttons
    document.querySelectorAll('button[type="submit"]').forEach(button => {
        button.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="loading-spinner me-2"></span>Processing...';
            this.disabled = true;
            
            // Re-enable after 3 seconds as fallback
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 3000);
        });
    });
    
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(alert => {
            const bootstrapAlert = new bootstrap.Alert(alert);
            bootstrapAlert.close();
        });
    }, 5000);
</script>
@endpush
