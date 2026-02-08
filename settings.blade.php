@extends('layouts.admin')

@section('title', 'Settings - Smart Queue System')
@section('page-title', 'System Settings')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- General Settings -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-gear me-2"></i>General Settings</h6>
            </div>
            <div class="card-body">
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Organization Name</label>
                            <input type="text" class="form-control" value="KWSP Kwasa Damansara">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Branch Code</label>
                            <input type="text" class="form-control" value="KWD-001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Operating Hours Start</label>
                            <input type="time" class="form-control" value="08:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Operating Hours End</label>
                            <input type="time" class="form-control" value="17:00">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea class="form-control" rows="2">Kwasa Damansara, 47810 Petaling Jaya, Selangor</textarea>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-primary-custom">
                            <i class="bi bi-check me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Queue Settings -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-stack me-2"></i>Queue Settings</h6>
            </div>
            <div class="card-body">
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Max Queue Per Day</label>
                            <input type="number" class="form-control" value="500">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Auto Reset Time</label>
                            <input type="time" class="form-control" value="00:00">
                            <small class="text-muted">Queue numbers reset at this time</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No Show Timeout (minutes)</label>
                            <input type="number" class="form-control" value="5">
                            <small class="text-muted">Time before marking as no-show after being called</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Number of Counters</label>
                            <input type="number" class="form-control" value="10">
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-primary-custom">
                            <i class="bi bi-check me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Notification Settings -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-bell me-2"></i>Notification Settings</h6>
            </div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="enableSMS" checked>
                            <label class="form-check-label" for="enableSMS">Enable SMS Notifications</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="enableEmail">
                            <label class="form-check-label" for="enableEmail">Enable Email Notifications</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notify When Position Reaches</label>
                        <input type="number" class="form-control" value="3" style="width: 100px;">
                        <small class="text-muted">Send notification when visitor is X positions away</small>
                    </div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-primary-custom">
                            <i class="bi bi-check me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Quick Info -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>System Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr><td class="text-muted">System Version:</td><td><strong>1.0.0</strong></td></tr>
                    <tr><td class="text-muted">Laravel Version:</td><td><strong>10.x</strong></td></tr>
                    <tr><td class="text-muted">PHP Version:</td><td><strong>{{ phpversion() }}</strong></td></tr>
                    <tr><td class="text-muted">Database:</td><td><strong>MySQL</strong></td></tr>
                    <tr><td class="text-muted">Last Updated:</td><td><strong>{{ date('d/m/Y') }}</strong></td></tr>
                </table>
            </div>
        </div>

        <!-- Data Management -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-database me-2"></i>Data Management</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary">
                        <i class="bi bi-download me-2"></i>Export Today's Data
                    </button>
                    <button class="btn btn-outline-success">
                        <i class="bi bi-file-earmark-excel me-2"></i>Export All Reports
                    </button>
                    <button class="btn btn-outline-warning">
                        <i class="bi bi-arrow-clockwise me-2"></i>Reset Today's Queue
                    </button>
                    <button class="btn btn-outline-danger">
                        <i class="bi bi-trash me-2"></i>Clear Old Data (30+ days)
                    </button>
                </div>
            </div>
        </div>

        <!-- Display Board Settings -->
        <div class="card card-custom">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-tv me-2"></i>Display Board</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('visitor.display') }}" target="_blank" class="btn btn-primary-custom w-100 mb-2">
                    <i class="bi bi-display me-2"></i>Open Display Board
                </a>
                <small class="text-muted d-block text-center">Opens in new window for TV display</small>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info mt-4">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Note:</strong> Settings functionality is for demonstration purposes. In a production environment, these settings would be stored in the database.
</div>
@endsection
