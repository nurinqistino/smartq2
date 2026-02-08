<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Q-TRACK - Track our turn, Anytime'); ?></title>
    
    <!-- Google Fonts - Inter for modern, clean look -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #E93D5A;      /* Q-TRACK Red/Pink from logo */
            --primary-dark: #D62847;       /* Darker shade for hover */
            --primary-light: #FF5A75;      /* Lighter shade */
            --secondary-color: #1a1a1a;    /* Black from logo */
            --accent-color: #E93D5A;       /* Same as primary */
            --success-color: #10b981;      /* Modern green */
            --warning-color: #f59e0b;      /* Modern orange */
            --light-bg: #fafafa;           /* Very light grey */
            --dark-text: #1a1a1a;          /* Almost black */
            --grey-text: #6b7280;          /* Medium grey for secondary text */
        }
        
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        h1, h2, h3, h4, h5, h6, .brand-text {
            font-family: 'Space Grotesk', 'Inter', sans-serif;
            font-weight: 700;
        }
        
        body {
            background-color: var(--light-bg);
            color: var(--dark-text);
        }
        
        .navbar-custom {
            background: var(--secondary-color);
            box-shadow: 0 2px 15px rgba(233, 61, 90, 0.1);
            border-bottom: 3px solid var(--primary-color);
        }
        
        .navbar-custom .navbar-brand {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 1.75rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .navbar-custom .navbar-brand .logo-img {
            height: 40px;
            width: auto;
        }
        
        .navbar-custom .brand-tagline {
            font-size: 0.75rem;
            font-weight: 400;
            color: var(--primary-color);
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.5px;
        }
        
        .btn-primary-custom {
            background: var(--primary-color);
            border: none;
            padding: 14px 32px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
            font-size: 1rem;
            letter-spacing: 0.3px;
        }
        
        .btn-primary-custom:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(233, 61, 90, 0.35);
            color: white;
        }
        
        .btn-outline-custom {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
            padding: 12px 28px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-custom:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(233, 61, 90, 0.3);
        }
        
        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
        }
        
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(233, 61, 90, 0.15);
        }
        
        .card-custom .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            padding: 20px 25px;
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        .queue-number-display {
            font-size: 5rem;
            font-weight: 800;
            color: var(--primary-color);
            text-shadow: 2px 2px 8px rgba(233, 61, 90, 0.2);
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: 2px;
        }
        
        .status-badge {
            padding: 10px 18px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.3px;
        }
        
        .status-waiting { 
            background: linear-gradient(135deg, #fef3c7, #fde68a); 
            color: #92400e; 
            border: 1px solid #fbbf24;
        }
        .status-called { 
            background: linear-gradient(135deg, #dbeafe, #bfdbfe); 
            color: #1e3a8a; 
            border: 1px solid #60a5fa;
        }
        .status-serving { 
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe); 
            color: #3730a3; 
            border: 1px solid #818cf8;
        }
        .status-completed { 
            background: linear-gradient(135deg, #d1fae5, #a7f3d0); 
            color: #065f46; 
            border: 1px solid #34d399;
        }
        .status-noshow { 
            background: linear-gradient(135deg, #fee2e2, #fecaca); 
            color: #991b1b; 
            border: 1px solid #f87171;
        }
        
        .sidebar {
            min-height: 100vh;
            background: var(--secondary-color);
            border-right: 3px solid var(--primary-color);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.75);
            padding: 16px 24px;
            margin: 8px 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(233, 61, 90, 0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            box-shadow: 0 4px 15px rgba(233, 61, 90, 0.3);
        }
        
        .sidebar .nav-link i {
            margin-right: 12px;
            width: 20px;
            font-size: 1.1rem;
        }
        
        .sidebar-brand {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(233, 61, 90, 0.2);
            margin-bottom: 20px;
        }
        
        .sidebar-brand h4 {
            color: white;
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
        }
        
        .sidebar-brand small {
            color: var(--primary-color);
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(233, 61, 90, 0.15);
        }
        
        .stat-card .stat-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .stat-card .stat-number {
            font-size: 2.75rem;
            font-weight: 800;
            color: var(--primary-color);
            font-family: 'Space Grotesk', sans-serif;
        }
        
        .stat-card .stat-label {
            color: var(--grey-text);
            font-size: 0.95rem;
            margin-top: 8px;
            font-weight: 500;
        }
        
        .table-custom {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        
        .table-custom th {
            background: var(--secondary-color);
            color: white;
            font-weight: 600;
            padding: 18px 20px;
            border: none;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        
        .table-custom td {
            padding: 18px 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .table-custom tbody tr:hover {
            background-color: #fef2f2;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.08); }
            100% { transform: scale(1); }
        }
        
        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .slide-in {
            animation: slideIn 0.6s ease-out;
        }
        
        .footer {
            background: var(--secondary-color);
            color: white;
            padding: 25px 0;
            margin-top: auto;
            border-top: 3px solid var(--primary-color);
        }
        
        .footer a {
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer a:hover {
            color: var(--primary-light);
        }
        
        /* Badge styles */
        .badge-qtrack {
            background: var(--primary-color);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        /* Form control styles */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(233, 61, 90, 0.15);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark-text);
            margin-bottom: 8px;
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <?php echo $__env->yieldContent('content'); ?>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\smartq\resources\views/layouts/app.blade.php ENDPATH**/ ?>