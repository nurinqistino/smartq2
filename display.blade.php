@extends('layouts.app')

@section('title', 'Queue Display Board - Smart Queue System')

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
        min-height: 100vh;
    }
    
    .display-header {
        background: rgba(255,255,255,0.1);
        padding: 20px 0;
        color: white;
    }
    
    .current-time {
        font-size: 2rem;
        font-weight: 300;
    }
    
    .serving-card {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        border-radius: 20px;
        padding: 30px;
        color: white;
        margin-bottom: 20px;
        animation: glow 2s infinite;
    }
    
    @keyframes glow {
        0%, 100% { box-shadow: 0 0 20px rgba(46, 204, 113, 0.5); }
        50% { box-shadow: 0 0 40px rgba(46, 204, 113, 0.8); }
    }
    
    .serving-number {
        font-size: 5rem;
        font-weight: 700;
    }
    
    .counter-label {
        font-size: 1.5rem;
        opacity: 0.9;
    }
    
    .waiting-section {
        background: white;
        border-radius: 20px;
        padding: 30px;
    }
    
    .waiting-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
        font-size: 1.3rem;
    }
    
    .waiting-item:last-child {
        border-bottom: none;
    }
    
    .waiting-number {
        font-weight: 600;
        color: var(--primary-color);
    }
    
    .service-name {
        color: #7f8c8d;
        font-size: 1rem;
    }
    
    .marquee {
        background: rgba(255,255,255,0.1);
        padding: 15px 0;
        overflow: hidden;
    }
    
    .marquee-content {
        display: inline-block;
        white-space: nowrap;
        animation: marquee 20s linear infinite;
        color: white;
        font-size: 1.2rem;
    }
    
    @keyframes marquee {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }
</style>
@endpush

@section('content')
<!-- Header -->
<div class="display-header">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-4">
                <h2 class="mb-0"><i class="bi bi-grid-3x3-gap-fill me-2"></i>Smart Queue System</h2>
                <small>KWSP Kwasa Damansara</small>
            </div>
            <div class="col-4 text-center">
                <span class="badge bg-light text-dark px-4 py-2 fs-5">
                    <i class="bi bi-calendar-event me-2"></i>{{ now()->format('l, d F Y') }}
                </span>
            </div>
            <div class="col-4 text-end">
                <div class="current-time" id="currentTime">{{ now()->format('h:i:s A') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Marquee -->
<div class="marquee">
    <div class="marquee-content">
        <i class="bi bi-megaphone me-2"></i>
        Welcome to KWSP Smart Queue System. Please wait for your number to be called. Thank you for your patience!
        &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
        <i class="bi bi-info-circle me-2"></i>
        Selamat datang ke Sistem Giliran Pintar KWSP. Sila tunggu nombor giliran anda dipanggil. Terima kasih.
    </div>
</div>

<!-- Main Content -->
<div class="container-fluid px-5 py-4">
    <div class="row">
        <!-- Currently Serving Section -->
        <div class="col-lg-6 mb-4">
            <h3 class="text-white mb-4"><i class="bi bi-person-check me-2"></i>Now Serving</h3>
            
            @forelse($currentlyServing as $serving)
            <div class="serving-card">
                <div class="row align-items-center">
                    <div class="col-6">
                        <div class="serving-number">{{ $serving->queue_number }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="counter-label">Counter</div>
                        <div class="serving-number">{{ $serving->counter_number }}</div>
                    </div>
                </div>
                <div class="mt-3 opacity-75">
                    <i class="bi bi-tag me-1"></i>{{ $serving->serviceType->service_name }}
                </div>
            </div>
            @empty
            <div class="serving-card" style="background: linear-gradient(135deg, #7f8c8d 0%, #95a5a6 100%); animation: none;">
                <div class="text-center py-4">
                    <i class="bi bi-hourglass-split fs-1 mb-3"></i>
                    <h4>No customers being served at the moment</h4>
                </div>
            </div>
            @endforelse
        </div>
        
        <!-- Waiting List Section -->
        <div class="col-lg-6">
            <h3 class="text-white mb-4"><i class="bi bi-people me-2"></i>Waiting List</h3>
            
            <div class="waiting-section">
                @forelse($waitingList as $index => $waiting)
                <div class="waiting-item">
                    <div>
                        <span class="waiting-number">{{ $waiting->queue_number }}</span>
                        <span class="service-name ms-3">{{ $waiting->serviceType->service_name }}</span>
                    </div>
                    <span class="badge bg-warning text-dark px-3 py-2">Position {{ $index + 1 }}</span>
                </div>
                @empty
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 mb-3 d-block"></i>
                    <h5>No visitors waiting</h5>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Update clock every second
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
        document.getElementById('currentTime').textContent = timeString;
    }
    
    setInterval(updateClock, 1000);
    
    // Auto-refresh page every 30 seconds
    setTimeout(function() {
        location.reload();
    }, 30000);
</script>
@endpush
