

<?php $__env->startSection('title', 'All Leads'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Lead Management</h1>
            <?php if(($pendingCount ?? 0) > 0): ?>
                <span class="badge bg-warning text-dark fs-6">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    <?php echo e($pendingCount); ?> lead<?php echo e($pendingCount === 1 ? '' : 's'); ?> awaiting assignment
                </span>
            <?php endif; ?>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Buyer Name</th>
                        <th>Property</th>
                        <th>Agent</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="<?php echo e(!$lead->is_assigned ? 'table-warning' : ''); ?>">
                            <td><?php echo e($lead->id); ?></td>
                            <td><?php echo e($lead->buyer_name); ?></td>
                            <td><?php echo e($lead->property ? \Str::limit($lead->property->title, 30) : '—'); ?></td>
                            <td>
                                <?php if($lead->is_assigned): ?>
                                    <?php echo e($lead->user?->name ?? '—'); ?>

                                <?php else: ?>
                                    <em class="text-muted">unassigned</em>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo e($lead->status == 'new' ? 'warning' : ($lead->status == 'closed' ? 'success' : 'info')); ?>">
                                    <?php echo e(ucfirst($lead->status)); ?>

                                </span>
                            </td>
                            <td>$<?php echo e(number_format($lead->offered_price ?? optional($lead->property)->price ?? 0, 2)); ?></td>
                            <td><?php echo e($lead->created_at->format('M d, Y')); ?></td>
                            <td>
                                <?php if(!$lead->is_assigned && $lead->candidates->count() > 0): ?>
                                    <form method="POST" action="<?php echo e(route('admin.lead.assign', $lead->id)); ?>"
                                          class="d-inline-flex align-items-center gap-1">
                                        <?php echo csrf_field(); ?>
                                        <select name="user_id" class="form-select form-select-sm" required>
                                            <option value="">Assign to…</option>
                                            <?php $__currentLoopData = $lead->candidates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($cand->id); ?>">
                                                    <?php echo e($cand->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <button class="btn btn-sm btn-success" title="Assign">
                                            <i class="fas fa-user-check"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <a href="<?php echo e(route('admin.lead.show', $lead->id)); ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <?php echo e($leads->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/admin/leads/index.blade.php ENDPATH**/ ?>