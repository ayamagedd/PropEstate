<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Admin Dashboard - PropEstate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }

        .sidebar .nav-link {
            color: #fff;
        }

        .sidebar .nav-link:hover {
            background-color: #495057;
        }

        .sidebar .nav-link.active {
            background-color: #007bff;
        }

        .stat-card {
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand">
                <i class="fas fa-crown"></i> PropEstate Admin Panel
            </span>
            <div>
                <a href="/" class="btn btn-outline-light me-2">
                    <i class="fas fa-globe"></i> View Site
                </a>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo e(route('admin.dashboard')); ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.properties.pending')); ?>">
                                <i class="fas fa-clock"></i> Pending Approvals
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.properties')); ?>">
                                <i class="fas fa-home"></i> All Properties
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.users')); ?>">
                                <i class="fas fa-users"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.leads')); ?>">
                                <i class="fas fa-envelope"></i> Leads
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4">
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <p>Welcome back, <strong><?php echo e(auth()->user()->name); ?></strong>!</p>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Properties</h5>
                                <h2 class="mb-0"><?php echo e($stats['total_properties']); ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title">Pending Approval</h5>
                                <h2 class="mb-0"><?php echo e($stats['pending_properties']); ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Users</h5>
                                <h2 class="mb-0"><?php echo e($stats['total_users']); ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Revenue</h5>
                                <h2 class="mb-0">$<?php echo e(number_format($stats['total_revenue'], 2)); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if(($stats['agent_applications'] ?? 0) > 0): ?>
                <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <i class="fas fa-user-clock me-2"></i>
                        <strong><?php echo e($stats['agent_applications']); ?></strong>
                        pending agent application<?php echo e($stats['agent_applications'] === 1 ? '' : 's'); ?> awaiting review.
                    </div>
                    <a href="<?php echo e(route('admin.users')); ?>?filter=applications" class="btn btn-sm btn-dark">
                        Review now <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <?php endif; ?>

                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('admin.properties.pending')); ?>" class="text-decoration-none">
                            <div class="card stat-card bg-warning text-dark">
                                <div class="card-body">
                                    <h6 class="card-title text-uppercase small">Pending property approvals</h6>
                                    <h2 class="mb-0"><?php echo e($stats['pending_properties']); ?></h2>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('admin.users')); ?>?filter=applications" class="text-decoration-none">
                            <div class="card stat-card bg-warning text-dark">
                                <div class="card-body">
                                    <h6 class="card-title text-uppercase small">Agent applications</h6>
                                    <h2 class="mb-0"><?php echo e($stats['agent_applications'] ?? 0); ?></h2>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('admin.leads')); ?>" class="text-decoration-none">
                            <div class="card stat-card bg-warning text-dark">
                                <div class="card-body">
                                    <h6 class="card-title text-uppercase small">Unassigned leads</h6>
                                    <h2 class="mb-0"><?php echo e(\App\Models\Lead::where('is_assigned', false)->count()); ?></h2>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('admin.reviews')); ?>" class="text-decoration-none">
                            <div class="card stat-card bg-warning text-dark">
                                <div class="card-body">
                                    <h6 class="card-title text-uppercase small">Pending reviews</h6>
                                    <h2 class="mb-0"><?php echo e($stats['pending_reviews']); ?></h2>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Monthly Revenue</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Properties by Type</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="typeChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Approvals -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Pending Approvals</h5>
                    </div>
                    <div class="card-body">
                        <?php if($pendingProperties->count() > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Agent</th>
                                            <th>Price</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $pendingProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($property->id); ?></td>
                                                <td><?php echo e(\Str::limit($property->title, 30)); ?></td>
                                                <td><?php echo e($property->user->name); ?></td>
                                                <td>$<?php echo e(number_format($property->price, 2)); ?></td>
                                                <td><?php echo e($property->created_at->format('M d, Y')); ?></td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button onclick="approveProperty(<?php echo e($property->id); ?>)"
                                                            class="btn btn-sm btn-success">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                        <button
                                                            onclick="showRejectModal(<?php echo e($property->id); ?>, '<?php echo e(addslashes($property->title)); ?>')"
                                                            class="btn btn-sm btn-danger">
                                                            <i class="fas fa-times"></i> Reject
                                                        </button>
                                                        <a href="/properties/<?php echo e($property->id); ?>" class="btn btn-sm btn-info"
                                                            target="_blank">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success">No pending approvals! 🎉</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Properties -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Recent Properties</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Title</th>
                                        <th>Agent</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $recentProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e(\Str::limit($property->title, 30)); ?></td>
                                            <td><?php echo e($property->user->name); ?></td>
                                            <td>$<?php echo e(number_format($property->price, 2)); ?></td>
                                            <td>
                                                <span
                                                    class="badge bg-<?php echo e($property->status == 'approved' ? 'success' : ($property->status == 'pending' ? 'warning' : 'danger')); ?>">
                                                    <?php echo e(ucfirst($property->status)); ?>

                                                </span>
                                            </td>
                                            <td><?php echo e($property->created_at->format('M d, Y')); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="rejectForm" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Property</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Property: <strong id="propertyTitle"></strong></p>
                        <div class="mb-3">
                            <label for="rejection_notes" class="form-label">Rejection Reason</label>
                            <textarea name="rejection_notes" id="rejection_notes" class="form-control" rows="4"
                                required></textarea>
                            <small class="text-muted">Please provide detailed reason for rejection.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Property</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthlyRevenue, 'month')); ?>,
                datasets: [{
                    label: 'Revenue ($)',
                    data: <?php echo json_encode(array_column($monthlyRevenue, 'revenue')); ?>,
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Properties by Type Chart
        const typeCtx = document.getElementById('typeChart').getContext('2d');
        new Chart(typeCtx, {
            type: 'doughnut',
            data: {
                labels: ['House', 'Apartment', 'Condo', 'Land', 'Commercial'],
                datasets: [{
                    data: <?php echo json_encode(array_values($propertiesByType)); ?>,
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
                }]
            }
        });

        // Approve function
        function approveProperty(id) {
            if (confirm('Are you sure you want to approve this property?')) {
                fetch(`/admin/properties/approve/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    }
                }).then(response => {
                    if (response.ok) {
                        location.reload();
                    }
                });
            }
        }

        // Show reject modal
        function showRejectModal(id, title) {
            document.getElementById('propertyTitle').innerText = title;
            document.getElementById('rejectForm').action = `/admin/properties/reject/${id}`;
            new bootstrap.Modal(document.getElementById('rejectModal')).show();
        }
    </script>
</body>

</html><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>