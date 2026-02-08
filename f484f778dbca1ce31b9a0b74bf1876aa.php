<?php $__env->startSection('title', 'Check In - Q-TRACK'); ?>

<?php $__env->startSection('content'); ?>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('visitor.index')); ?>">
            <div class="d-flex align-items-center">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Q-TRACK Logo" class="logo-img me-2" style="height: 35px;">
                <div class="d-inline-flex flex-column me-2">
                    <span class="brand-text" style="font-size: 1.4rem;">Q-TRACK</span>
                    <small class="brand-tagline" style="font-size: 0.7rem;">Track our turn, Anytime</small>
                </div>
                <div class="brand-separator mx-2" style="height: 30px; width: 2px; background: var(--primary-color); opacity: 0.6;"></div>
                <img src="<?php echo e(asset('images/kwsp-logo.png')); ?>" alt="KWSP EPF Logo" class="kwsp-logo ms-2" style="height: 30px;">
            </div>
        </a>
        <a href="<?php echo e(route('visitor.index')); ?>" class="btn btn-outline-light btn-sm">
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
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo e(session('error')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?php echo e(route('visitor.checkin.process')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        
                        <!-- Branch Selection -->
                        <div class="mb-4">
                            <label for="branch_id" class="form-label fw-semibold">
                                <i class="bi bi-building me-1" style="color: var(--primary-color);"></i>Select KWSP Branch <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg <?php $__errorArgs = ['branch_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="branch_id" name="branch_id" required>
                                <option value="">-- Choose your KWSP branch --</option>
                                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($branch->branch_id); ?>" 
                                            data-code="<?php echo e($branch->branch_code); ?>"
                                            data-name="<?php echo e($branch->branch_full_name); ?>"
                                            <?php echo e(old('branch_id') == $branch->branch_id ? 'selected' : ''); ?>>
                                        <?php echo e($branch->branch_full_name); ?> (<?php echo e($branch->city); ?>, <?php echo e($branch->state); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Your queue number will be specific to the selected branch
                            </div>
                            <?php $__errorArgs = ['branch_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                            <input type="text" class="form-control form-control-lg <?php $__errorArgs = ['visitor_fullname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="visitor_fullname" name="visitor_fullname" value="<?php echo e(old('visitor_fullname')); ?>"
                                   placeholder="Enter your full name" required>
                            <?php $__errorArgs = ['visitor_fullname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <div class="mb-4">
                            <label for="phone_number" class="form-label fw-semibold">
                                <i class="bi bi-phone me-1"></i>Phone Number <span class="text-danger">*</span>
                            </label>
                            <input type="tel" class="form-control form-control-lg <?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="phone_number" name="phone_number" value="<?php echo e(old('phone_number')); ?>"
                                   placeholder="e.g., 012-3456789" required>
                            <?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <div class="mb-4">
                            <label for="visitor_email" class="form-label fw-semibold">
                                <i class="bi bi-envelope me-1"></i>Email (Optional)
                            </label>
                            <input type="email" class="form-control form-control-lg <?php $__errorArgs = ['visitor_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="visitor_email" name="visitor_email" value="<?php echo e(old('visitor_email')); ?>"
                                   placeholder="your.email@example.com">
                            <?php $__errorArgs = ['visitor_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <div class="mb-4">
                            <label for="service_type_id" class="form-label fw-semibold">
                                <i class="bi bi-list-check me-1"></i>Select Service <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg <?php $__errorArgs = ['service_type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="service_type_id" name="service_type_id" required>
                                <option value="">-- Choose a service --</option>
                                <?php $__currentLoopData = $serviceTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($service->service_type_id); ?>" <?php echo e(old('service_type_id') == $service->service_type_id ? 'selected' : ''); ?>>
                                        <?php echo e($service->service_name); ?> (<?php echo e($service->service_code); ?>) - Est. <?php echo e($service->estimated_duration); ?> mins
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['service_type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Q-TRACK Logo" style="height: 25px;">
            <div style="height: 20px; width: 1px; background: var(--primary-color); opacity: 0.8;"></div>
            <img src="<?php echo e(asset('images/kwsp-logo.png')); ?>" alt="KWSP EPF Logo" style="height: 22px;">
        </div>
        <p class="mb-0">&copy; <?php echo e(date('Y')); ?> Q-TRACK - Multi-Branch Queue Management</p>
        <small class="text-white-50">Powered by Smart Queue Technology | KWSP EPF</small>
    </div>
</footer>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\smartq\resources\views/visitor/checkin.blade.php ENDPATH**/ ?>