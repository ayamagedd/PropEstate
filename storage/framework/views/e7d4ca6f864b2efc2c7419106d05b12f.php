<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            <i class="fas fa-tachometer-alt text-primary me-2"></i>
            Welcome, <?php echo e(auth()->user()->name); ?>!
        </h2>
        <?php if(auth()->user()->role === 'buyer' || auth()->user()->role === 'user'): ?>
            <a href="<?php echo e(route('become-agent')); ?>" class="btn btn-outline-primary">
                <i class="fas fa-user-tie me-1"></i> Become an Agent
            </a>
        <?php elseif(auth()->user()->role === 'agent'): ?>
            <a href="<?php echo e(route('properties.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Property
            </a>
        <?php endif; ?>
    </div>

    
    <div class="row g-3 mb-4">
        <?php if(auth()->user()->role === 'agent' || auth()->user()->is_admin): ?>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-home fa-2x text-primary mb-2"></i>
                        <h3 class="fw-bold mb-0"><?php echo e($stats['properties_count'] ?? 0); ?></h3>
                        <small class="text-muted">Properties</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-2x text-success mb-2"></i>
                        <h3 class="fw-bold mb-0"><?php echo e($stats['leads_count'] ?? 0); ?></h3>
                        <small class="text-muted">Leads</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-tasks fa-2x text-warning mb-2"></i>
                        <h3 class="fw-bold mb-0"><?php echo e($stats['tasks_count'] ?? 0); ?></h3>
                        <small class="text-muted">Pending Tasks</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-dollar-sign fa-2x text-info mb-2"></i>
                        <h3 class="fw-bold mb-0">$<?php echo e(number_format($stats['total_revenue'] ?? 0, 0)); ?></h3>
                        <small class="text-muted">Revenue</small>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-heart fa-2x text-danger mb-2"></i>
                        <h3 class="fw-bold mb-0"><?php echo e($stats['favorites_count'] ?? 0); ?></h3>
                        <small class="text-muted">Saved Properties</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-check fa-2x text-primary mb-2"></i>
                        <h3 class="fw-bold mb-0"><?php echo e($stats['visits_count'] ?? 0); ?></h3>
                        <small class="text-muted">Scheduled Visits</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-star fa-2x text-warning mb-2"></i>
                        <h3 class="fw-bold mb-0"><?php echo e($stats['reviews_count'] ?? 0); ?></h3>
                        <small class="text-muted">Reviews Given</small>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        
        <?php if(isset($recent_leads) && (auth()->user()->role === 'agent' || auth()->user()->is_admin)): ?>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-users text-primary me-2"></i>Recent Leads</h5>
                    <a href="<?php echo e(route('dashboard.leads')); ?>" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $recent_leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong><?php echo e($lead->buyer_name); ?></strong>
                                <br><small class="text-muted"><?php echo e($lead->property->title ?? 'N/A'); ?></small>
                            </div>
                            <span class="badge bg-<?php echo e($lead->status == 'new' ? 'primary' : ($lead->status == 'closed' ? 'success' : 'secondary')); ?>">
                                <?php echo e(ucfirst($lead->status)); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state py-4">
                            <i class="fas fa-inbox d-block"></i>
                            <p>No leads yet. Your inquiries will appear here.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if(isset($tasks) && (auth()->user()->role === 'agent' || auth()->user()->is_admin)): ?>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-tasks text-warning me-2"></i>Upcoming Tasks</h5>
                    <a href="<?php echo e(route('dashboard.tasks')); ?>" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong><?php echo e($task->title); ?></strong>
                                <br><small class="text-muted">Due: <?php echo e($task->due_date->format('M d, Y')); ?></small>
                            </div>
                            <span class="badge bg-<?php echo e($task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info')); ?>">
                                <?php echo e(ucfirst($task->priority)); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state py-4">
                            <i class="fas fa-clipboard-list d-block"></i>
                            <p>No upcoming tasks.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if(isset($upcomingVisits) && $upcomingVisits->count() > 0): ?>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt text-success me-2"></i>Upcoming Visits</h5>
                </div>
                <div class="card-body">
                    <?php $__currentLoopData = $upcomingVisits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong><?php echo e($visit->property->title ?? 'Property'); ?></strong>
                                <br><small class="text-muted"><?php echo e($visit->visit_date->format('M d')); ?> at <?php echo e($visit->visit_time); ?></small>
                            </div>
                            <span class="badge bg-<?php echo e($visit->status == 'confirmed' ? 'success' : 'warning'); ?>">
                                <?php echo e(ucfirst($visit->status)); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if(isset($recentlyViewed) && $recentlyViewed->count() > 0): ?>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-clock text-info me-2"></i>Recently Viewed</h5>
                    <a href="<?php echo e(route('dashboard.recently-viewed')); ?>" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php $__currentLoopData = $recentlyViewed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($item->property): ?>
                        <a href="<?php echo e(route('properties.show', $item->property->slug)); ?>" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none text-dark">
                            <div>
                                <strong><?php echo e($item->property->title); ?></strong>
                                <br><small class="text-muted"><?php echo e($item->property->formatted_price); ?></small>
                            </div>
                            <small class="text-muted"><?php echo e($item->viewed_at->diffForHumans()); ?></small>
                        </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/dashboard.blade.php ENDPATH**/ ?>