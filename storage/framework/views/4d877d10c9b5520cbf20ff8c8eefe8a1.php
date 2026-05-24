<?php $__env->startSection('title', 'Manage Visits'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="fw-bold mb-4">
        <i class="fas fa-calendar-check text-success me-2"></i> Visit Management
    </h2>

    
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <h3 class="fw-bold text-warning mb-0"><?php echo e($stats['pending']); ?></h3>
                <small class="text-muted">Pending</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <h3 class="fw-bold text-success mb-0"><?php echo e($stats['confirmed']); ?></h3>
                <small class="text-muted">Confirmed</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <h3 class="fw-bold text-primary mb-0"><?php echo e($stats['upcoming']); ?></h3>
                <small class="text-muted">Upcoming</small>
            </div>
        </div>
    </div>

    <?php if($visits->count() > 0): ?>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Visitor</th>
                            <th>Property</th>
                            <th>Date / Time</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $visits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <strong><?php echo e($visit->user->name ?? 'N/A'); ?></strong>
                                <br><small class="text-muted"><?php echo e($visit->user->email ?? ''); ?></small>
                            </td>
                            <td><?php echo e($visit->property->title ?? 'N/A'); ?></td>
                            <td><?php echo e($visit->visit_date->format('M d, Y')); ?> at <?php echo e($visit->visit_time); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($visit->status == 'confirmed' ? 'success' : ($visit->status == 'cancelled' ? 'danger' : ($visit->status == 'completed' ? 'info' : 'warning'))); ?>">
                                    <?php echo e(ucfirst($visit->status)); ?>

                                </span>
                            </td>
                            <td><?php echo e(Str::limit($visit->notes, 50) ?? '—'); ?></td>
                            <td>
                                <?php if($visit->status === 'pending'): ?>
                                    <form action="<?php echo e(route('visits.update-status', $visit->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                        <input type="hidden" name="status" value="confirmed">
                                        <button class="btn btn-sm btn-success" title="Confirm"><i class="fas fa-check"></i></button>
                                    </form>
                                    <form action="<?php echo e(route('visits.update-status', $visit->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="btn btn-sm btn-danger" title="Cancel"><i class="fas fa-times"></i></button>
                                    </form>
                                <?php elseif($visit->status === 'confirmed'): ?>
                                    <form action="<?php echo e(route('visits.update-status', $visit->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                        <input type="hidden" name="status" value="completed">
                                        <button class="btn btn-sm btn-info" title="Mark Complete"><i class="fas fa-flag-checkered"></i></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            <?php echo e($visits->links()); ?>

        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-calendar-times fa-3x d-block mb-3"></i>
            <h5>No Visit Requests</h5>
            <p class="text-muted">Visitors will be able to schedule viewings from your property pages.</p>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/dashboard/visits.blade.php ENDPATH**/ ?>