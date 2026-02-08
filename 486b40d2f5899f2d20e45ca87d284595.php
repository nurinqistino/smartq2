<?php $__env->startSection('title', 'Q-TRACK - Track our turn, Anytime'); ?>

<?php $__env->startSection('content'); ?>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('visitor.index')); ?>">
            <div class="d-flex align-items-center">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Q-TRACK Logo" class="logo-img me-3" style="height: 40px;">
                <div class="d-inline-flex flex-column me-3">
                    <span class="brand-text">Q-TRACK</span>
                    <small class="brand-tagline">Track our turn, Anytime</small>
                </div>
                <div class="brand-separator mx-2" style="height: 40px; width: 2px; background: var(--primary-color); opacity: 0.6;"></div>
                <img src="<?php echo e(asset('images/kwsp-logo.png')); ?>" alt="KWSP EPF Logo" class="kwsp-logo ms-2" style="height: 35px;">
            </div>
        </a>
        <div class="d-flex">
            <a href="<?php echo e(route('staff.login')); ?>" class="btn btn-outline-light btn-sm px-4">
                <i class="bi bi-person-badge me-2"></i>Staff Login
            </a>
        </div>
    </div>
</nav>

<!-- Hero Section with KWSP Building Background -->
<div class="hero-section-building">
    <!-- Background Image with Dark Overlay -->
    <div class="building-background">
        <div class="dark-overlay"></div>
        <div class="gradient-overlay"></div>
        
        <!-- Subtle Animated Elements -->
        <div class="floating-particles">
            <div class="particle particle-1"></div>
            <div class="particle particle-2"></div>
            <div class="particle particle-3"></div>
            <div class="particle particle-4"></div>
            <div class="particle particle-5"></div>
        </div>
    </div>
    
    <div class="container py-5 position-relative">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-6 mb-4 slide-in">
                <div class="mb-4">
                    <!-- KWSP Branch Selector Dropdown -->
                    <div class="branch-selector-container">
                        <label for="kwsp-branch" class="branch-label">
                            <i class="bi bi-geo-alt-fill me-2"></i>Select KWSP Branch
                        </label>
                        <select id="kwsp-branch" class="branch-selector">
                            <optgroup label="Kuala Lumpur & Selangor">
                                <option value="kwasa-damansara" selected>KWSP Kwasa Damansara</option>
                                <option value="kl-sentral">KWSP Kuala Lumpur Sentral</option>
                                <option value="menara-carpark">KWSP Menara Carpark</option>
                                <option value="shah-alam">KWSP Shah Alam</option>
                                <option value="petaling-jaya">KWSP Petaling Jaya</option>
                                <option value="subang-jaya">KWSP Subang Jaya</option>
                                <option value="ampang">KWSP Ampang</option>
                                <option value="cheras">KWSP Cheras</option>
                                <option value="klang">KWSP Klang</option>
                                <option value="kajang">KWSP Kajang</option>
                            </optgroup>
                            <optgroup label="Johor">
                                <option value="johor-bahru">KWSP Johor Bahru</option>
                                <option value="skudai">KWSP Skudai</option>
                                <option value="muar">KWSP Muar</option>
                                <option value="batu-pahat">KWSP Batu Pahat</option>
                                <option value="kluang">KWSP Kluang</option>
                            </optgroup>
                            <optgroup label="Penang">
                                <option value="george-town">KWSP George Town</option>
                                <option value="butterworth">KWSP Butterworth</option>
                                <option value="bukit-mertajam">KWSP Bukit Mertajam</option>
                            </optgroup>
                            <optgroup label="Perak">
                                <option value="ipoh">KWSP Ipoh</option>
                                <option value="taiping">KWSP Taiping</option>
                                <option value="teluk-intan">KWSP Teluk Intan</option>
                            </optgroup>
                        </select>
                    </div>
                </div>
                
                <h1 class="display-3 fw-bold mb-4 hero-title">
                    Track our turn,<br>
                    <span class="highlight-text">Anytime</span>
                </h1>
                <p class="lead mb-4 hero-description" id="branch-description">
                    Experience seamless queue management at <span id="selected-branch-name">KWSP Kwasa Damansara</span>. 
                    Get your virtual number, track in real-time, and enjoy your visit 
                    with complete comfort and convenience.
                </p>
                <div class="d-flex gap-3 flex-wrap mb-4">
                    <a href="<?php echo e(route('visitor.checkin')); ?>" class="btn btn-primary-glow btn-lg">
                        <i class="bi bi-qr-code-scan me-2"></i>Get Queue Number
                    </a>
                    <a href="<?php echo e(route('visitor.display')); ?>" class="btn btn-outline-glass btn-lg">
                        <i class="bi bi-tv me-2"></i>View Display Board
                    </a>
                </div>
                
                <div class="stats-container">
                    <div class="stat-item">
                        <div class="stat-number">0</div>
                        <div class="stat-label">Current Wait</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">5</div>
                        <div class="stat-label">Active Counters</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">~15m</div>
                        <div class="stat-label">Avg. Service Time</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="feature-card">
                    <div class="card-body text-center">
                        <div class="feature-icon mb-4">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h3 class="mb-4 feature-title">How It Works</h3>
                        <div class="row mt-4 g-4">
                            <div class="col-4">
                                <div class="step-indicator">1</div>
                                <p class="step-text">Scan & Check In</p>
                            </div>
                            <div class="col-4">
                                <div class="step-indicator">2</div>
                                <p class="step-text">Get Virtual Number</p>
                            </div>
                            <div class="col-4">
                                <div class="step-indicator">3</div>
                                <p class="step-text">Track & Relax</p>
                            </div>
                        </div>
                        
                        <!-- KWSP Services Preview -->
                        <div class="mt-4 pt-4" style="border-top: 2px solid rgba(233,61,90,0.2);">
                            <h5 class="mb-3 available-services-title" style="color: var(--secondary-color); font-weight: 600;">
                                Available at <span id="services-branch-name">KWSP Kwasa Damansara</span>
                            </h5>
                            <div class="row g-2">
                                <div class="col-6">
                                    <button class="service-pill-btn" data-service="withdrawals">
                                        <i class="bi bi-cash-stack me-1"></i>EPF Withdrawals
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button class="service-pill-btn" data-service="nomination">
                                        <i class="bi bi-person-check me-1"></i>Nomination
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button class="service-pill-btn" data-service="contribution">
                                        <i class="bi bi-file-text me-1"></i>Contribution & Statements
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button class="service-pill-btn" data-service="complaints">
                                        <i class="bi bi-exclamation-triangle me-1"></i>Employer Issues
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Services Section with Interactive Information -->
<div class="bg-white py-5" style="border-top: 3px solid var(--primary-color);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="mb-2" style="font-family: 'Space Grotesk', sans-serif; font-weight: 700; color: var(--secondary-color);">
                Available EPF Services
            </h2>
            <p class="text-muted">Click on any service to learn more about what we can help you with</p>
        </div>
        <div class="row g-4">
            <!-- EPF Withdrawals Service -->
            <div class="col-md-6">
                <div class="card card-custom h-100 text-center service-card-interactive" data-service="withdrawals">
                    <div class="card-body p-4">
                        <div class="service-icon-main mb-3">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <h5 class="card-title mb-3" style="font-weight: 700; color: var(--secondary-color);">
                            EPF Withdrawals
                        </h5>
                        <p class="text-muted small mb-3">
                            Housing, Education, Medical, Hajj, Age-based withdrawals and application assistance
                        </p>
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span class="badge-qtrack">WTH</span>
                            <span class="text-muted small">Est. 15-25 mins</span>
                        </div>
                        <button class="btn btn-outline-primary btn-sm service-info-btn" data-service="withdrawals">
                            <i class="bi bi-info-circle me-1"></i>Learn More
                        </button>
                    </div>
                </div>
            </div>

            <!-- Nomination Service -->
            <div class="col-md-6">
                <div class="card card-custom h-100 text-center service-card-interactive" data-service="nomination">
                    <div class="card-body p-4">
                        <div class="service-icon-main mb-3">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <h5 class="card-title mb-3" style="font-weight: 700; color: var(--secondary-color);">
                            Nomination Services
                        </h5>
                        <p class="text-muted small mb-3">
                            Register, update or cancel EPF beneficiary nominations with identity verification
                        </p>
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span class="badge-qtrack">NOM</span>
                            <span class="text-muted small">Est. 10-15 mins</span>
                        </div>
                        <button class="btn btn-outline-primary btn-sm service-info-btn" data-service="nomination">
                            <i class="bi bi-info-circle me-1"></i>Learn More
                        </button>
                    </div>
                </div>
            </div>

            <!-- Contribution & Statement Service -->
            <div class="col-md-6">
                <div class="card card-custom h-100 text-center service-card-interactive" data-service="contribution">
                    <div class="card-body p-4">
                        <div class="service-icon-main mb-3">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <h5 class="card-title mb-3" style="font-weight: 700; color: var(--secondary-color);">
                            Contribution & Statements
                        </h5>
                        <p class="text-muted small mb-3">
                            Check contributions, verify records, print statements and resolve contribution issues
                        </p>
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span class="badge-qtrack">CON</span>
                            <span class="text-muted small">Est. 10-20 mins</span>
                        </div>
                        <button class="btn btn-outline-primary btn-sm service-info-btn" data-service="contribution">
                            <i class="bi bi-info-circle me-1"></i>Learn More
                        </button>
                    </div>
                </div>
            </div>

            <!-- Employer Issues & Complaints -->
            <div class="col-md-6">
                <div class="card card-custom h-100 text-center service-card-interactive" data-service="complaints">
                    <div class="card-body p-4">
                        <div class="service-icon-main mb-3">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <h5 class="card-title mb-3" style="font-weight: 700; color: var(--secondary-color);">
                            Employer Issues & Complaints
                        </h5>
                        <p class="text-muted small mb-3">
                            Lodge complaints against employers, report unpaid contributions and seek advice
                        </p>
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span class="badge-qtrack">CMP</span>
                            <span class="text-muted small">Est. 15-30 mins</span>
                        </div>
                        <button class="btn btn-outline-primary btn-sm service-info-btn" data-service="complaints">
                            <i class="bi bi-info-circle me-1"></i>Learn More
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Service Information Modal -->
<div class="modal fade" id="serviceInfoModal" tabindex="-1" aria-labelledby="serviceInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white;">
                <h5 class="modal-title" id="serviceInfoModalLabel">
                    <i class="bi bi-info-circle me-2"></i><span id="modal-service-title">Service Information</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="modal-service-content">
                <!-- Dynamic content will be loaded here -->
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Close
                </button>
                <a href="<?php echo e(route('visitor.checkin')); ?>" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle me-1"></i>Book This Service
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer text-center">
    <div class="container">
        <div class="mb-3 d-flex align-items-center justify-content-center gap-3">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Q-TRACK Logo" style="height: 40px;">
            <div style="height: 30px; width: 2px; background: var(--primary-color); opacity: 0.8;"></div>
            <img src="<?php echo e(asset('images/kwsp-logo.png')); ?>" alt="KWSP EPF Logo" style="height: 35px;">
        </div>
        <h5 class="mb-2" style="font-family: 'Space Grotesk', sans-serif; font-weight: 700;">Q-TRACK</h5>
        <p class="mb-3" style="color: var(--primary-color); font-weight: 600; letter-spacing: 0.5px;">
            Track our turn, Anytime
        </p>
        <p class="mb-1">&copy; <?php echo e(date('Y')); ?> Q-TRACK - <span id="footer-branch-name">KWSP Kwasa Damansara Branch</span></p>
        <small class="text-white-50">Powered by Smart Queue Technology | KWSP EPF</small>
    </div>
</footer>

<style>
/* Include all previous styles plus new service interaction styles */
/* Hero Section with KWSP Building Background */
.hero-section-building {
    position: relative;
    min-height: 85vh;
    overflow: hidden;
    display: flex;
    align-items: center;
}

.building-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('<?php echo e(asset('images/kwsp-building.jpg')); ?>');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* Dark Overlay for Text Readability */
.dark-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    z-index: 1;
}

/* Gradient Overlay for Brand Colors */
.gradient-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, 
        rgba(233, 61, 90, 0.8) 0%,
        rgba(214, 40, 71, 0.6) 25%,
        rgba(185, 30, 60, 0.4) 50%,
        rgba(160, 23, 50, 0.2) 75%,
        rgba(26, 26, 26, 0.3) 100%);
    z-index: 2;
}

/* Branch Selector Styling */
.branch-selector-container {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    border-radius: 15px;
    padding: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    margin-bottom: 20px;
    z-index: 10;
    position: relative;
}

.branch-label {
    color: white;
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 10px;
    display: block;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
}

.branch-selector {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.95);
    color: var(--secondary-color);
    font-weight: 600;
    font-size: 1rem;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.branch-selector:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(233, 61, 90, 0.2);
    background: white;
}

/* Interactive Service Pills */
.service-pill-btn {
    background: linear-gradient(135deg, rgba(233, 61, 90, 0.1), rgba(233, 61, 90, 0.05));
    color: var(--primary-color);
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    border: 1px solid rgba(233, 61, 90, 0.2);
    transition: all 0.3s ease;
    width: 100%;
    cursor: pointer;
}

.service-pill-btn:hover {
    background: var(--primary-color);
    color: white;
    transform: scale(1.05);
}

/* Interactive Service Cards */
.service-card-interactive {
    cursor: pointer;
    transition: all 0.3s ease;
}

.service-card-interactive:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(233, 61, 90, 0.15);
    border-color: var(--primary-color);
}

.service-info-btn {
    border-color: var(--primary-color);
    color: var(--primary-color);
    transition: all 0.3s ease;
}

.service-info-btn:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

/* Content Styling */
.hero-title {
    color: white;
    line-height: 1.2;
    text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.8);
    z-index: 10;
    position: relative;
}

.highlight-text {
    color: #FFE4E8;
    text-shadow: 2px 2px 8px rgba(233, 61, 90, 0.8);
}

.hero-description {
    color: rgba(255, 255, 255, 0.95);
    font-size: 1.25rem;
    text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.8);
    z-index: 10;
    position: relative;
}

/* Enhanced Buttons */
.btn-primary-glow {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    border: none;
    color: white;
    font-weight: 700;
    padding: 14px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(233, 61, 90, 0.4);
    transition: all 0.3s ease;
    position: relative;
    z-index: 10;
}

.btn-primary-glow:hover {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(233, 61, 90, 0.6);
    color: white;
}

.btn-outline-glass {
    background: rgba(255, 255, 255, 0.15);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    font-weight: 600;
    padding: 12px 28px;
    border-radius: 12px;
    backdrop-filter: blur(15px);
    transition: all 0.3s ease;
    position: relative;
    z-index: 10;
}

.btn-outline-glass:hover {
    background: rgba(255, 255, 255, 0.25);
    border-color: rgba(255, 255, 255, 0.5);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
}

/* Stats Container */
.stats-container {
    display: flex;
    gap: 30px;
    margin-top: 30px;
    flex-wrap: wrap;
    z-index: 10;
    position: relative;
}

.stat-item {
    text-align: center;
    background: rgba(255, 255, 255, 0.1);
    padding: 20px 25px;
    border-radius: 15px;
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
    min-width: 120px;
}

.stat-item:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.stat-number {
    font-size: 2rem;
    font-weight: 800;
    color: #FFE4E8;
    font-family: 'Space Grotesk', sans-serif;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
}

.stat-label {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.8);
    margin-top: 5px;
    font-weight: 500;
}

/* Feature Card */
.feature-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
    z-index: 10;
    position: relative;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 70px rgba(233, 61, 90, 0.2);
}

.feature-icon {
    font-size: 4rem;
    color: var(--primary-color);
    animation: pulse-glow 3s ease-in-out infinite;
}

.feature-title {
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 700;
    color: var(--secondary-color);
}

.step-indicator {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1.5rem;
    box-shadow: 0 8px 20px rgba(233, 61, 90, 0.3);
    transition: all 0.3s ease;
    margin-bottom: 15px;
}

.step-indicator:hover {
    transform: scale(1.1);
    box-shadow: 0 12px 30px rgba(233, 61, 90, 0.4);
}

.step-text {
    font-weight: 600;
    color: var(--secondary-color);
    font-size: 0.9rem;
}

/* Service Cards Enhancement */
.service-card {
    transition: all 0.3s ease;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(233, 61, 90, 0.15);
}

.service-icon-main {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(233, 61, 90, 0.1), rgba(255, 90, 117, 0.1));
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: var(--primary-color);
    transition: all 0.3s ease;
}

.service-card:hover .service-icon-main {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: white;
    transform: scale(1.1);
}

/* Modal Enhancements */
.modal-content {
    border-radius: 15px;
    border: none;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
}

.modal-header {
    border-radius: 15px 15px 0 0;
    border-bottom: none;
}

.modal-footer {
    border-radius: 0 0 15px 15px;
    border-top: 1px solid #e9ecef;
}

/* Floating Particles */
.floating-particles {
    position: absolute;
    width: 100%;
    height: 100%;
    z-index: 3;
}

.particle {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float-particles 8s ease-in-out infinite;
}

.particle-1 { width: 4px; height: 4px; top: 20%; left: 20%; animation-delay: 0s; }
.particle-2 { width: 6px; height: 6px; top: 60%; left: 80%; animation-delay: -2s; }
.particle-3 { width: 8px; height: 8px; bottom: 30%; left: 30%; animation-delay: -4s; }
.particle-4 { width: 5px; height: 5px; top: 80%; right: 20%; animation-delay: -6s; }
.particle-5 { width: 3px; height: 3px; top: 40%; right: 40%; animation-delay: -8s; }

/* Animations */
@keyframes float-particles {
    0%, 100% { 
        transform: translateY(0px) translateX(0px);
        opacity: 0.3;
    }
    50% { 
        transform: translateY(-20px) translateX(10px);
        opacity: 0.8;
    }
}

@keyframes pulse-glow {
    0%, 100% { 
        color: var(--primary-color);
        text-shadow: 0 0 10px rgba(233, 61, 90, 0.5);
    }
    50% { 
        color: var(--primary-light);
        text-shadow: 0 0 20px rgba(233, 61, 90, 0.8), 0 0 30px rgba(233, 61, 90, 0.6);
    }
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .hero-section-building {
        min-height: 70vh;
    }
    
    .stats-container {
        justify-content: center;
        gap: 15px;
    }
    
    .stat-item {
        min-width: 100px;
        padding: 15px 20px;
    }
    
    .floating-particles {
        display: none;
    }
    
    .feature-card {
        padding: 20px;
    }
    
    .branch-selector-container {
        padding: 15px;
    }
}
</style>

<script>
// Service Information Data
const serviceInfo = {
    withdrawals: {
        title: 'EPF Withdrawals',
        icon: 'bi-cash-stack',
        content: `
            <div class="service-info-content">
                <h6 class="text-primary mb-3"><i class="bi bi-list-ul me-2"></i>What We Can Help You With:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-house me-2 text-success"></i><strong>Housing Withdrawal</strong> - Purchase, construction, or settlement of housing loan</li>
                    <li class="mb-2"><i class="bi bi-mortarboard me-2 text-info"></i><strong>Education Withdrawal</strong> - For self or children's education expenses</li>
                    <li class="mb-2"><i class="bi bi-heart-pulse me-2 text-danger"></i><strong>Medical Withdrawal</strong> - Critical illnesses or treatments</li>
                    <li class="mb-2"><i class="bi bi-geo-alt me-2 text-warning"></i><strong>Hajj Withdrawal</strong> - For Hajj pilgrimage expenses</li>
                    <li class="mb-2"><i class="bi bi-calendar-check me-2 text-secondary"></i><strong>Age-based Withdrawals</strong> - Age 50, 55, or full retirement</li>
                    <li class="mb-2"><i class="bi bi-fingerprint me-2 text-primary"></i><strong>Identity Verification</strong> - Thumbprint verification and application assistance</li>
                </ul>
                
                <h6 class="text-danger mb-3 mt-4"><i class="bi bi-question-circle me-2"></i>Common Issues We Resolve:</h6>
                <div class="alert alert-light">
                    <ul class="mb-0">
                        <li>Not sure about eligibility for withdrawal</li>
                        <li>Incomplete documents for withdrawal application</li>
                        <li>Check status of withdrawal application</li>
                        <li>Need officer assistance to submit or verify application</li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <span class="badge bg-primary px-3 py-2">Estimated Service Time: 15-25 minutes</span>
                </div>
            </div>
        `
    },
    nomination: {
        title: 'Nomination Services',
        icon: 'bi-person-check',
        content: `
            <div class="service-info-content">
                <h6 class="text-primary mb-3"><i class="bi bi-list-ul me-2"></i>Nomination Services Available:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-person-plus me-2 text-success"></i><strong>Register New Nomination</strong> - Complete EPF Form 4 for first-time nomination</li>
                    <li class="mb-2"><i class="bi bi-person-gear me-2 text-info"></i><strong>Update Nomination</strong> - Change existing nomination details or beneficiaries</li>
                    <li class="mb-2"><i class="bi bi-person-x me-2 text-warning"></i><strong>Cancel Nomination</strong> - Remove previous nominations if needed</li>
                    <li class="mb-2"><i class="bi bi-shield-check me-2 text-primary"></i><strong>Identity Verification</strong> - Required physical presence for confirmation</li>
                </ul>
                
                <div class="alert alert-info mt-4">
                    <h6><i class="bi bi-info-circle me-2"></i>Important Information:</h6>
                    <p class="mb-0">This service requires physical presence at the counter for identity verification and confirmation by EPF officers. Please bring your IC and relevant documents.</p>
                </div>
                
                <h6 class="text-danger mb-3 mt-4"><i class="bi bi-question-circle me-2"></i>Common Customer Concerns:</h6>
                <div class="alert alert-light">
                    <ul class="mb-0">
                        <li>Never made a nomination before</li>
                        <li>Want to update nominee after marriage/divorce</li>
                        <li>Need clarification on nominee distribution and legal process</li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <span class="badge bg-success px-3 py-2">Estimated Service Time: 10-15 minutes</span>
                </div>
            </div>
        `
    },
    contribution: {
        title: 'Contribution & Statements',
        icon: 'bi-file-text',
        content: `
            <div class="service-info-content">
                <h6 class="text-primary mb-3"><i class="bi bi-list-ul me-2"></i>Contribution Services:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-calendar-month me-2 text-success"></i><strong>Check Monthly Contributions</strong> - Verify contribution records from employers</li>
                    <li class="mb-2"><i class="bi bi-calculator me-2 text-info"></i><strong>Verify Contribution Amounts</strong> - Confirm correct contribution calculations</li>
                    <li class="mb-2"><i class="bi bi-printer me-2 text-warning"></i><strong>Print EPF Statements</strong> - For loan applications, visa, or official purposes</li>
                    <li class="mb-2"><i class="bi bi-exclamation-triangle me-2 text-danger"></i><strong>Resolve Missing Records</strong> - Clarify missing or incorrect contribution records</li>
                </ul>
                
                <div class="alert alert-warning mt-4">
                    <h6><i class="bi bi-clock-history me-2"></i>Immediate Assistance Available:</h6>
                    <p class="mb-0">We can print official EPF statements immediately for urgent needs like loan applications or visa documentation.</p>
                </div>
                
                <h6 class="text-danger mb-3 mt-4"><i class="bi bi-bug me-2"></i>Common Issues We Fix:</h6>
                <div class="alert alert-light">
                    <ul class="mb-0">
                        <li>Employer deducted EPF from salary but did not remit contributions</li>
                        <li>Contribution amount appears incorrect or inconsistent</li>
                        <li>Need official EPF statement immediately for applications</li>
                        <li>Missing contribution records for certain months</li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <span class="badge bg-info px-3 py-2">Estimated Service Time: 10-20 minutes</span>
                </div>
            </div>
        `
    },
    complaints: {
        title: 'Employer Issues & Complaints',
        icon: 'bi-exclamation-triangle',
        content: `
            <div class="service-info-content">
                <h6 class="text-primary mb-3"><i class="bi bi-list-ul me-2"></i>Employer-Related Services:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-file-earmark-text me-2 text-danger"></i><strong>Lodge Complaints</strong> - File official complaints against non-compliant employers</li>
                    <li class="mb-2"><i class="bi bi-clock-history me-2 text-warning"></i><strong>Report Late Contributions</strong> - Report delayed or unpaid EPF contributions</li>
                    <li class="mb-2"><i class="bi bi-info-circle me-2 text-info"></i><strong>Seek Legal Advice</strong> - Get guidance on EPF contribution violation procedures</li>
                    <li class="mb-2"><i class="bi bi-shield-check me-2 text-success"></i><strong>Know Your Rights</strong> - Understand employee rights regarding EPF contributions</li>
                </ul>
                
                <div class="alert alert-danger mt-4">
                    <h6><i class="bi bi-exclamation-triangle me-2"></i>Serious Issues We Handle:</h6>
                    <p class="mb-0">If your employer is deducting EPF from your salary but not paying to EPF, or consistently delaying contributions, we can help you take appropriate action.</p>
                </div>
                
                <h6 class="text-danger mb-3 mt-4"><i class="bi bi-bug me-2"></i>Common Employer Violations:</h6>
                <div class="alert alert-light">
                    <ul class="mb-0">
                        <li>Employer deducts EPF from salary but does not remit to EPF</li>
                        <li>Irregular or delayed EPF contribution payments</li>
                        <li>Incorrect contribution calculations or deductions</li>
                        <li>Employee unsure how to make an official complaint</li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <span class="badge bg-warning text-dark px-3 py-2">Estimated Service Time: 15-30 minutes</span>
                </div>
            </div>
        `
    }
};

// JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    const branchSelector = document.getElementById('kwsp-branch');
    const selectedBranchName = document.getElementById('selected-branch-name');
    const servicesBranchName = document.getElementById('services-branch-name');
    const footerBranchName = document.getElementById('footer-branch-name');
    
    // Service info modal elements
    const modal = new bootstrap.Modal(document.getElementById('serviceInfoModal'));
    const modalTitle = document.getElementById('modal-service-title');
    const modalContent = document.getElementById('modal-service-content');
    
    // Branch selector functionality
    branchSelector.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const branchName = selectedOption.text;
        
        // Update all branch name references
        selectedBranchName.textContent = branchName;
        servicesBranchName.textContent = branchName;
        footerBranchName.textContent = branchName + ' Branch';
        
        // Add animation effect
        selectedBranchName.style.color = '#FFE4E8';
        setTimeout(() => {
            selectedBranchName.style.color = 'rgba(255,255,255,0.95)';
        }, 500);
    });
    
    // Service information modal functionality
    function showServiceInfo(serviceName) {
        const service = serviceInfo[serviceName];
        if (service) {
            modalTitle.innerHTML = `<i class="${service.icon} me-2"></i>${service.title}`;
            modalContent.innerHTML = service.content;
            modal.show();
        }
    }
    
    // Add event listeners to service buttons and cards
    document.querySelectorAll('[data-service]').forEach(element => {
        element.addEventListener('click', function(e) {
            e.preventDefault();
            const serviceName = this.getAttribute('data-service');
            showServiceInfo(serviceName);
        });
    });
    
    // Add hover effects
    document.querySelectorAll('.service-card-interactive, .service-pill-btn').forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
        });
        
        element.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\smartq\resources\views/visitor/index.blade.php ENDPATH**/ ?>