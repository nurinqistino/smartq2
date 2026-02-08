@extends('layouts.app')

@section('title', 'Queue Status - Smart Queue System')

@section('content')
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="{{ route('visitor.index') }}">
            <i class="bi bi-grid-3x3-gap-fill me-2"></i>Smart Queue System
        </a>
        <a href="{{ route('visitor.index') }}" class="btn btn-outline-light btn-sm">
            <i class="bi bi-house me-1"></i>Home
        </a>
    </div>
</nav>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <!-- Queue Number Card -->
            <div class="card card-custom text-center mb-4">
                <div class="card-body py-5">
                    <p class="text-muted mb-2">Your Queue Number</p>
                    <div class="queue-number-display pulse-animation" id="queueNumber">
                        {{ $queue->queue_number }}
                    </div>
                    <span class="status-badge status-{{ strtolower(str_replace(' ', '', $queue->queue_status)) }}" id="statusBadge">
                        {{ $queue->queue_status }}
                    </span>
                </div>
            </div>

            <!-- Status Details Card -->
            <div class="card card-custom mb-4">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <p class="text-muted mb-1 small">Position in Queue</p>
                            <h2 class="fw-bold text-primary" id="position">
                                @if($queue->queue_status === 'Waiting')
                                    {{ $position }}
                                @elseif($queue->queue_status === 'Called' || $queue->queue_status === 'Serving')
                                    <i class="bi bi-arrow-right-circle"></i>
                                @else
                                    -
                                @endif
                            </h2>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-1 small">Estimated Wait</p>
                            <h2 class="fw-bold text-secondary" id="estimatedWait">
                                @if($queue->queue_status === 'Waiting')
                                    ~{{ $estimatedWait }} min
                                @elseif($queue->queue_status === 'Called')
                                    Now!
                                @elseif($queue->queue_status === 'Serving')
                                    Being Served
                                @else
                                    -
                                @endif
                            </h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Counter Info (shown when called) -->
            @if($queue->queue_status === 'Called' || $queue->queue_status === 'Serving')
            <div class="card card-custom border-success mb-4" id="counterCard">
                <div class="card-body text-center py-4 bg-success bg-opacity-10">
                    <i class="bi bi-bell-fill text-success fs-1 mb-2"></i>
                    <h4 class="text-success">Please proceed to</h4>
                    <h1 class="display-4 fw-bold text-success" id="counterNumber">
                        Counter {{ $queue->counter_number }}
                    </h1>
                </div>
            </div>
            @endif

            <!-- Service Details -->
            <div class="card card-custom">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Details</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Name:</td>
                            <td class="fw-semibold">{{ $visitor->visitor_fullname }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Service:</td>
                            <td class="fw-semibold">{{ $queue->serviceType->service_name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Check-in Time:</td>
                            <td class="fw-semibold">{{ $queue->enrollment_time->format('h:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Phone:</td>
                            <td class="fw-semibold">{{ $visitor->phone_number }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Bookmark Link -->
            <div class="text-center mt-4">
                <p class="text-muted small">
                    <i class="bi bi-bookmark me-1"></i>
                    Bookmark this page to check your status anytime
                </p>
                <button class="btn btn-outline-secondary btn-sm" onclick="copyLink()">
                    <i class="bi bi-link-45deg me-1"></i>Copy Tracking Link
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer text-center mt-auto">
    <div class="container">
        <p class="mb-0">&copy; {{ date('Y') }} Smart Queue System - KWSP Kwasa Damansara</p>
    </div>
</footer>
@endsection

@push('scripts')
<script>
    // Auto-refresh queue status every 10 seconds
    function refreshStatus() {
        fetch('{{ route("visitor.status.api", $visitor->tracking_link) }}')
            .then(response => response.json())
            .then(data => {
                if (data.error) return;
                
                document.getElementById('queueNumber').textContent = data.queue_number;
                
                // Update status badge
                const statusBadge = document.getElementById('statusBadge');
                statusBadge.textContent = data.status;
                statusBadge.className = 'status-badge status-' + data.status.toLowerCase().replace(' ', '');
                
                // Update position and wait time
                const position = document.getElementById('position');
                const estimatedWait = document.getElementById('estimatedWait');
                
                if (data.status === 'Waiting') {
                    position.innerHTML = data.position;
                    estimatedWait.textContent = '~' + data.estimated_wait + ' min';
                } else if (data.status === 'Called') {
                    position.innerHTML = '<i class="bi bi-arrow-right-circle"></i>';
                    estimatedWait.textContent = 'Now!';
                    showCounterCard(data.counter_number);
                    playNotificationSound();
                } else if (data.status === 'Serving') {
                    position.innerHTML = '<i class="bi bi-arrow-right-circle"></i>';
                    estimatedWait.textContent = 'Being Served';
                }
            })
            .catch(error => console.error('Error:', error));
    }
    
    function showCounterCard(counterNumber) {
        let counterCard = document.getElementById('counterCard');
        if (!counterCard) {
            // Create counter card if it doesn't exist
            const container = document.querySelector('.col-lg-6');
            const cardHtml = `
                <div class="card card-custom border-success mb-4" id="counterCard">
                    <div class="card-body text-center py-4 bg-success bg-opacity-10">
                        <i class="bi bi-bell-fill text-success fs-1 mb-2"></i>
                        <h4 class="text-success">Please proceed to</h4>
                        <h1 class="display-4 fw-bold text-success" id="counterNumber">
                            Counter ${counterNumber}
                        </h1>
                    </div>
                </div>
            `;
            const detailsCard = container.querySelector('.card-header.bg-light').closest('.card');
            detailsCard.insertAdjacentHTML('beforebegin', cardHtml);
        } else {
            document.getElementById('counterNumber').textContent = 'Counter ' + counterNumber;
        }
    }
    
    function playNotificationSound() {
        // Simple beep sound using Web Audio API
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 800;
        oscillator.type = 'sine';
        gainNode.gain.value = 0.3;
        
        oscillator.start();
        setTimeout(() => oscillator.stop(), 200);
    }
    
    function copyLink() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Tracking link copied to clipboard!');
        });
    }
    
    // Refresh every 10 seconds
    setInterval(refreshStatus, 10000);
</script>
@endpush
