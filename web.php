<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Default Laravel welcome route
Route::get('/welcome', function () {
    return view('welcome');
});

// ================================
// VISITOR ROUTES (Public Access)
// ================================

Route::get('/', [VisitorController::class, 'index'])->name('visitor.home');
Route::get('/visitor', [VisitorController::class, 'index'])->name('visitor.index');
Route::get('/display', [VisitorController::class, 'display'])->name('visitor.display');
Route::get('/checkin', [VisitorController::class, 'checkin'])->name('visitor.checkin');
Route::get('/check-in', [VisitorController::class, 'checkin'])->name('visitor.checkin.alt');
Route::post('/checkin/process', [VisitorController::class, 'processCheckin'])->name('visitor.checkin.process');
Route::get('/success', [VisitorController::class, 'success'])->name('visitor.success');
Route::get('/queue-status', [VisitorController::class, 'queueStatus'])->name('visitor.queue.status');
Route::get('/queue', [VisitorController::class, 'queueStatus'])->name('visitor.queue');
Route::post('/check-status', [VisitorController::class, 'checkStatus'])->name('visitor.check.status');
Route::get('/my-status', [VisitorController::class, 'checkStatus'])->name('visitor.my.status');
Route::get('/api/queue-stats', [VisitorController::class, 'getQueueStats'])->name('api.queue.stats');

// ================================
// STAFF ROUTES (Staff Access Only)
// ================================

// Staff login routes
Route::get('/staff/login', [StaffController::class, 'showLogin'])->name('staff.login');
Route::post('/staff/login', [StaffController::class, 'login'])->name('staff.login.process');

// ✅ FORGOT PASSWORD ROUTES
Route::get('/staff/forgot-password', [StaffController::class, 'showForgotPassword'])->name('staff.forgot.password');
Route::post('/staff/forgot-password', [StaffController::class, 'forgotPassword'])->name('staff.forgot.password.process');
Route::get('/staff/reset-password', [StaffController::class, 'showResetPassword'])->name('staff.reset.password');
Route::post('/staff/reset-password', [StaffController::class, 'resetPassword'])->name('staff.reset.password.process');

// Staff registration routes
Route::get('/staff/signup', [StaffController::class, 'showSignup'])->name('staff.signup');
Route::post('/staff/signup', [StaffController::class, 'signup'])->name('staff.signup.process');

// Staff logout
Route::post('/staff/logout', [StaffController::class, 'logout'])->name('staff.logout');

// Staff dashboard and protected routes
Route::middleware(['auth:staff'])->group(function () {
    Route::get('/staff/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');
    
    // ✅ CHANGE PASSWORD ROUTES
    Route::get('/staff/change-password', [StaffController::class, 'showChangePassword'])->name('staff.change.password');
    Route::post('/staff/change-password', [StaffController::class, 'changePassword'])->name('staff.change.password.process');
    
    // Staff profile
    Route::get('/staff/profile', [StaffController::class, 'profile'])->name('staff.profile');
    Route::post('/staff/profile/update', [StaffController::class, 'updateProfile'])->name('staff.profile.update');
    
    // Counter management
    Route::post('/staff/set-counter', [StaffController::class, 'setCounter'])->name('staff.set-counter');
    Route::post('/staff/call-next', [StaffController::class, 'callNext'])->name('staff.call-next');
    Route::get('/staff/queue-data', [StaffController::class, 'getQueueData'])->name('staff.queue-data');
});

// ================================
// ADMIN ROUTES (Admin Access Only)
// ================================

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.process');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/staff', [AdminController::class, 'manageStaff'])->name('admin.staff');
    Route::get('/staff/create', [AdminController::class, 'createStaff'])->name('admin.staff.create');
    Route::post('/staff/store', [AdminController::class, 'storeStaff'])->name('admin.staff.store');
    Route::get('/staff/{id}/edit', [AdminController::class, 'editStaff'])->name('admin.staff.edit');
    Route::put('/staff/{id}', [AdminController::class, 'updateStaff'])->name('admin.staff.update');
    Route::delete('/staff/{id}', [AdminController::class, 'deleteStaff'])->name('admin.staff.delete');
    Route::get('/branches', [AdminController::class, 'manageBranches'])->name('admin.branches');
    Route::post('/branches/store', [AdminController::class, 'storeBranch'])->name('admin.branches.store');
    Route::put('/branches/{id}', [AdminController::class, 'updateBranch'])->name('admin.branches.update');
    Route::delete('/branches/{id}', [AdminController::class, 'deleteBranch'])->name('admin.branches.delete');
    Route::get('/services', [AdminController::class, 'manageServices'])->name('admin.services');
    Route::post('/services/store', [AdminController::class, 'storeService'])->name('admin.services.store');
    Route::put('/services/{id}', [AdminController::class, 'updateService'])->name('admin.services.update');
    Route::delete('/services/{id}', [AdminController::class, 'deleteService'])->name('admin.services.delete');
    Route::get('/queue-monitor', [AdminController::class, 'queueMonitor'])->name('admin.queue.monitor');
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings/update', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
});

// ================================
// API ROUTES (AJAX/JSON Responses)
// ================================

Route::prefix('api')->group(function () {
    Route::get('/branches', function() {
        try {
            $branches = \App\Models\Branch::all();
            return response()->json($branches);
        } catch (\Exception $e) {
            return response()->json([
                ['branch_id' => 1, 'branch_name' => 'KWSP Kwasa Damansara'],
                ['branch_id' => 2, 'branch_name' => 'KWSP KL Sentral'],
                ['branch_id' => 3, 'branch_name' => 'KWSP Menara Carpark'],
            ]);
        }
    })->name('api.branches');
    
    Route::get('/services', function() {
        try {
            $services = \App\Models\ServiceType::all();
            return response()->json($services);
        } catch (\Exception $e) {
            return response()->json([
                ['service_type_id' => 1, 'service_name' => 'Account Inquiry'],
                ['service_type_id' => 2, 'service_name' => 'Withdrawal'],
                ['service_type_id' => 3, 'service_name' => 'New Registration'],
            ]);
        }
    })->name('api.services');
    
    Route::get('/queue/current', function() {
        try {
            $queues = \App\Models\Queue::with(['visitor', 'service', 'branch'])
                        ->where('status', 'waiting')
                        ->whereDate('created_at', today())
                        ->orderBy('priority', 'desc')
                        ->orderBy('created_at', 'asc')
                        ->get();
            return response()->json($queues);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    })->name('api.queue.current');
});

// ================================
// FALLBACK ROUTES
// ================================

Route::get('/check-in', function() {
    return redirect()->route('visitor.checkin');
});

Route::get('/staff', function() {
    return redirect()->route('staff.login');
});

Route::get('/admin', function() {
    return redirect()->route('admin.login');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
