@extends('layouts.admin')

@section('title', 'Reports & Analytics - Smart Queue System')
@section('page-title', 'Reports & Analytics')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">View performance metrics and generate reports</p>
    <form method="GET" class="d-flex gap-2">
        <input type="date" name="start_date" class="form-control" value="{{ $startDate ?? date('Y-m-01') }}">
        <input type="date" name="end_date" class="form-control" value="{{ $endDate ?? date('Y-m-d') }}">
        <button type="submit" class="btn btn-primary-custom">
            <i class="bi bi-search me-1"></i>Apply
        </button>
    </form>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-custom">
            <div class="card-body text-center">
                <i class="bi bi-people text-primary display-4"></i>
                <h3 class="mt-2 mb-0">{{ $totalVisitors ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Visitors</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom">
            <div class="card-body text-center">
                <i class="bi bi-check-circle text-success display-4"></i>
                <h3 class="mt-2 mb-0">{{ $completedServices ?? 0 }}</h3>
                <p class="text-muted mb-0">Completed Services</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom">
            <div class="card-body text-center">
                <i class="bi bi-clock text-warning display-4"></i>
                <h3 class="mt-2 mb-0">{{ number_format($avgWaitTime ?? 0, 1) }} min</h3>
                <p class="text-muted mb-0">Avg Wait Time</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom">
            <div class="card-body text-center">
                <i class="bi bi-stopwatch text-info display-4"></i>
                <h3 class="mt-2 mb-0">{{ number_format($avgServiceTime ?? 0, 1) }} min</h3>
                <p class="text-muted mb-0">Avg Service Time</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Daily Trend Chart -->
    <div class="col-lg-8">
        <div class="card card-custom h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Daily Visitor Trend</h6>
            </div>
            <div class="card-body">
                <canvas id="dailyTrendChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Service Breakdown -->
    <div class="col-lg-4">
        <div class="card card-custom h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Service Breakdown</h6>
            </div>
            <div class="card-body">
                <canvas id="serviceBreakdownChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Peak Hours -->
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Peak Hours Distribution</h6>
            </div>
            <div class="card-body">
                <canvas id="peakHoursChart" height="150"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Staff Performance -->
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-person-badge me-2"></i>Staff Performance</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Staff</th>
                                <th>Served</th>
                                <th>Avg Time</th>
                                <th>Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staffPerformance ?? [] as $staff)
                            <tr>
                                <td>{{ $staff->staff_name }}</td>
                                <td>{{ $staff->total_served }}</td>
                                <td>{{ number_format($staff->avg_service_time, 1) }} min</td>
                                <td>
                                    @if($staff->avg_service_time <= 10)
                                        <span class="badge bg-success">Excellent</span>
                                    @elseif($staff->avg_service_time <= 15)
                                        <span class="badge bg-info">Good</span>
                                    @elseif($staff->avg_service_time <= 20)
                                        <span class="badge bg-warning">Average</span>
                                    @else
                                        <span class="badge bg-danger">Needs Improvement</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No data available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Service Type Performance -->
<div class="card card-custom">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-list-check me-2"></i>Service Type Performance</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Service Type</th>
                        <th>Total Requests</th>
                        <th>Completed</th>
                        <th>No Show</th>
                        <th>Avg Wait</th>
                        <th>Avg Service</th>
                        <th>Completion Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($servicePerformance ?? [] as $service)
                    <tr>
                        <td><strong>{{ $service->service_name }}</strong></td>
                        <td>{{ $service->total_requests }}</td>
                        <td>{{ $service->completed }}</td>
                        <td>{{ $service->no_show }}</td>
                        <td>{{ number_format($service->avg_wait_time, 1) }} min</td>
                        <td>{{ number_format($service->avg_service_time, 1) }} min</td>
                        <td>
                            @php
                                $rate = $service->total_requests > 0 ? ($service->completed / $service->total_requests) * 100 : 0;
                            @endphp
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" style="width: {{ $rate }}%">
                                    {{ number_format($rate, 1) }}%
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">No data available</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Daily Trend Chart
const dailyTrendCtx = document.getElementById('dailyTrendChart').getContext('2d');
new Chart(dailyTrendCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($dailyTrendLabels ?? []) !!},
        datasets: [{
            label: 'Visitors',
            data: {!! json_encode($dailyTrendData ?? []) !!},
            borderColor: '#1e3a5f',
            backgroundColor: 'rgba(30, 58, 95, 0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Service Breakdown Chart
const serviceCtx = document.getElementById('serviceBreakdownChart').getContext('2d');
new Chart(serviceCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($serviceLabels ?? []) !!},
        datasets: [{
            data: {!! json_encode($serviceData ?? []) !!},
            backgroundColor: ['#1e3a5f', '#3498db', '#2ecc71', '#f39c12', '#e74c3c', '#9b59b6']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

// Peak Hours Chart
const peakCtx = document.getElementById('peakHoursChart').getContext('2d');
new Chart(peakCtx, {
    type: 'bar',
    data: {
        labels: ['8AM', '9AM', '10AM', '11AM', '12PM', '1PM', '2PM', '3PM', '4PM', '5PM'],
        datasets: [{
            label: 'Visitors',
            data: {!! json_encode($peakHoursData ?? [0,0,0,0,0,0,0,0,0,0]) !!},
            backgroundColor: '#3498db'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
@endsection
