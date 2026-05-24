<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'PropEstate - Find your dream property. Browse listings, compare properties, and connect with agents.'); ?>">
    <meta property="og:title" content="<?php echo $__env->yieldContent('og_title', 'PropEstate - Real Estate Platform'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('og_description', 'Find your dream property with PropEstate.'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image', asset('images/og-default.jpg')); ?>">
    <meta property="og:site_name" content="PropEstate">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('og_title', 'PropEstate - Real Estate Platform'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('og_description', 'Find your dream property with PropEstate.'); ?>">
    <meta name="twitter:image" content="<?php echo $__env->yieldContent('og_image', asset('images/og-default.jpg')); ?>">
    <meta name="robots" content="<?php echo $__env->yieldContent('robots', 'index, follow'); ?>">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">
    <title>PropEstate - <?php echo $__env->yieldContent('title', 'Real Estate Platform'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1e1b4b;
            --surface: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #334155;
            background: var(--surface);
        }

        .navbar {
            background: linear-gradient(135deg, var(--dark) 0%, #312e81 100%) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            padding: 0.6rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: -0.5px;
        }

        .navbar-brand i {
            color: var(--primary);
        }

        .property-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .property-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(99, 102, 241, 0.15);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 50%, #a855f7 100%);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 60%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .price-tag {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--success);
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
        }

        .badge-featured {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-sale {
            background: var(--success);
            color: white;
        }

        .badge-rent {
            background: var(--primary);
            color: white;
        }

        .favorite-btn {
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            cursor: pointer;
        }

        .favorite-btn:hover, .favorite-btn.active {
            background: var(--danger);
            color: white;
        }

        .favorite-btn.active i {
            color: white;
        }

        /* Toast notification */
        .toast-container {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
        }

        .custom-toast {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            padding: 14px 20px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideInRight 0.3s ease;
            min-width: 300px;
        }

        .custom-toast.success { border-left: 4px solid var(--success); }
        .custom-toast.error { border-left: 4px solid var(--danger); }
        .custom-toast.info { border-left: 4px solid var(--primary); }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* Loading skeleton */
        .skeleton {
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 8px;
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 16px;
            color: #cbd5e1;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 40px 0;
            }

            .price-tag {
                font-size: 1.2rem;
            }
        }

        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #343a40;
        }

        .sidebar .nav-link {
            color: #ffffff;
        }

        .sidebar .nav-link:hover {
            background-color: #495057;
        }

        .sidebar .nav-link.active {
            background-color: var(--primary);
        }

        footer {
            background: linear-gradient(135deg, var(--dark) 0%, #312e81 100%) !important;
        }

        /* Star rating */
        .star-rating i { color: #d1d5db; }
        .star-rating i.active { color: #f59e0b; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
    
    <script>window.GOOGLE_MAPS_API_KEY = 'AIzaSyC9E0XL886pgEt-hKKp9xHcK2f4xT_akMc';</script>
    <?php echo $__env->yieldPushContent('head_scripts'); ?>
</head>

<body>
    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer">
        <?php if(session('success')): ?>
            <div class="custom-toast success" role="alert">
                <i class="fas fa-check-circle text-success"></i>
                <span><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="custom-toast error" role="alert">
                <i class="fas fa-exclamation-circle text-danger"></i>
                <span><?php echo e(session('error')); ?></span>
            </div>
        <?php endif; ?>
        <?php if(session('info')): ?>
            <div class="custom-toast info" role="alert">
                <i class="fas fa-info-circle text-primary"></i>
                <span><?php echo e(session('info')); ?></span>
            </div>
        <?php endif; ?>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                <i class="fas fa-building"></i> PropEstate
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('properties.index') ? 'active' : ''); ?>"
                            href="<?php echo e(route('properties.index')); ?>">
                            <i class="fas fa-search"></i> Properties
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('properties.map-search') ? 'active' : ''); ?>"
                            href="<?php echo e(route('properties.map-search')); ?>">
                            <i class="fas fa-map-marked-alt"></i> Map Search
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('compare') ? 'active' : ''); ?>"
                            href="<?php echo e(route('compare')); ?>">
                            <i class="fas fa-columns"></i> Compare
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('mortgage.calculator') ? 'active' : ''); ?>"
                            href="<?php echo e(route('mortgage.calculator')); ?>">
                            <i class="fas fa-calculator"></i> Mortgage
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <?php if(auth()->guard()->guest()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-sm btn-outline-light ms-2 px-3" href="<?php echo e(route('register')); ?>">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle"></i> <?php echo e(auth()->user()->name); ?>

                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>">
                                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                    </a>
                                </li>

                                <?php if(auth()->user()->role === 'agent' || auth()->user()->is_admin): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="dropdown-header">Agent Tools</li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('dashboard.properties')); ?>">
                                            <i class="fas fa-home me-2"></i> My Properties
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('dashboard.leads')); ?>">
                                            <i class="fas fa-users me-2"></i> My Leads
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('dashboard.tasks')); ?>">
                                            <i class="fas fa-tasks me-2"></i> My Tasks
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('dashboard.visits')); ?>">
                                            <i class="fas fa-calendar-check me-2"></i> Visits
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('dashboard.performance')); ?>">
                                            <i class="fas fa-chart-line me-2"></i> Performance
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('dashboard.analytics')); ?>">
                                            <i class="fas fa-chart-pie me-2"></i> Analytics
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(!auth()->user()->is_admin): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('dashboard.favorites')); ?>">
                                            <i class="fas fa-heart me-2 text-danger"></i> Favorites
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('dashboard.recently-viewed')); ?>">
                                            <i class="fas fa-clock me-2"></i> Recently Viewed
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('dashboard.my-visits')); ?>">
                                            <i class="fas fa-calendar me-2"></i> My Visits
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(auth()->user()->role === 'buyer' || auth()->user()->role === 'user'): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('become-agent')); ?>">
                                            <i class="fas fa-user-tie me-2"></i> Become an Agent
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(auth()->user()->is_admin): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-warning" href="<?php echo e(route('admin.dashboard')); ?>">
                                            <i class="fas fa-shield-alt me-2"></i> Admin Panel
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5><i class="fas fa-building me-2"></i>PropEstate</h5>
                    <p class="text-white-50">Your trusted platform for finding dream properties and managing real estate investments.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white-50"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white-50"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white-50"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white-50"><i class="fab fa-linkedin fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-1"><a href="<?php echo e(route('properties.index')); ?>" class="text-white-50 text-decoration-none">Browse Properties</a></li>
                        <li class="mb-1"><a href="<?php echo e(route('compare')); ?>" class="text-white-50 text-decoration-none">Compare Properties</a></li>
                        <li class="mb-1"><a href="<?php echo e(route('mortgage.calculator')); ?>" class="text-white-50 text-decoration-none">Mortgage Calculator</a></li>
                        <?php if(auth()->guard()->check()): ?>
                            <li class="mb-1"><a href="<?php echo e(route('dashboard')); ?>" class="text-white-50 text-decoration-none">Dashboard</a></li>
                        <?php else: ?>
                            <li class="mb-1"><a href="<?php echo e(route('register')); ?>" class="text-white-50 text-decoration-none">Create Account</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Contact</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-1"><i class="fas fa-envelope me-2"></i> info@propestate.com</li>
                        <li class="mb-1"><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</li>
                        <li class="mb-1"><i class="fas fa-map-marker-alt me-2"></i> New York, NY</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-white-50">
                <p class="mb-0">&copy; <?php echo e(date('Y')); ?> PropEstate. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Toast Notifications Container -->
    <div id="toastContainer" class="toast-container"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Auto-dismiss toast notifications
        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(function () {
                const toasts = document.querySelectorAll('.custom-toast');
                toasts.forEach(function (toast) {
                    toast.style.transition = 'all 0.3s ease';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(100%)';
                    setTimeout(() => toast.remove(), 300);
                });
            }, 5000);
        });

        // CSRF setup for jQuery AJAX (kept for any other jQuery-based callers)
        if (window.jQuery) {
            jQuery.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
        }

        // Favorite toggle helper (vanilla JS, no jQuery dependency)
        function toggleFavorite(propertyId, button) {
            if (!button || button.dataset.busy === '1') return;
            button.dataset.busy = '1';

            const tokenEl = document.querySelector('meta[name="csrf-token"]');
            const token = tokenEl ? tokenEl.getAttribute('content') : '';

            fetch('<?php echo e(route("favorites.toggle")); ?>', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': token
                },
                body: 'property_id=' + encodeURIComponent(propertyId)
            }).then(function (res) {
                if (res.status === 401 || res.status === 419) {
                    showToast('Please login to save properties.', 'error');
                    return null;
                }
                if (!res.ok) {
                    return res.text().then(function (t) {
                        console.error('Favorite toggle failed', res.status, t);
                        showToast('Could not save. Please try again.', 'error');
                        return null;
                    });
                }
                return res.json();
            }).then(function (data) {
                if (!data || !data.success) return;
                if (data.is_favorited) {
                    button.classList.remove('btn-outline-danger');
                    button.classList.add('btn-danger');
                    button.innerHTML = '<i class="fas fa-heart"></i> Saved';
                } else {
                    button.classList.remove('btn-danger');
                    button.classList.add('btn-outline-danger');
                    button.innerHTML = '<i class="far fa-heart"></i> Save';
                }
                showToast(data.message, 'success');
            }).catch(function (err) {
                console.error('Favorite toggle error', err);
                showToast('Network error. Please try again.', 'error');
            }).finally(function () {
                delete button.dataset.busy;
            });
        }

        // Toast notification helper
        function showToast(message, type = 'info') {
            const icons = { success: 'check-circle', error: 'exclamation-circle', info: 'info-circle' };
            const colors = { success: 'text-success', error: 'text-danger', info: 'text-primary' };
            const toast = document.createElement('div');
            toast.className = `custom-toast ${type}`;
            toast.innerHTML = `<i class="fas fa-${icons[type]} ${colors[type]}"></i><span>${message}</span>`;
            document.getElementById('toastContainer').appendChild(toast);
            setTimeout(() => {
                toast.style.transition = 'all 0.3s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        // Social share helper
        function shareProperty(url, title) {
            if (navigator.share) {
                navigator.share({ title: title, url: url });
            } else {
                navigator.clipboard.writeText(url).then(() => {
                    showToast('Link copied to clipboard!', 'success');
                });
            }
        }
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/layouts/app.blade.php ENDPATH**/ ?>