

<?php $__env->startSection('title', 'Pending Approvals'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Pending Approvals</h1>
        </div>

        <?php if($properties->count() > 0): ?>
            <form action="<?php echo e(route('admin.properties.bulk-approve')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Agent</th>
                                <th>Price</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><input type="checkbox" name="property_ids[]" value="<?php echo e($property->id); ?>"></td>
                                    <td><?php echo e($property->id); ?></td>
                                    <td><?php echo e($property->title); ?></td>
                                    <td><?php echo e($property->user->name); ?></td>
                                    <td>$<?php echo e(number_format($property->price, 2)); ?></td>
                                    <td><?php echo e(ucfirst($property->property_type)); ?></td>
                                    <td><?php echo e($property->created_at->format('M d, Y')); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" onclick="approveProperty(<?php echo e($property->id); ?>)"
                                                class="btn btn-sm btn-success">Approve</button>
                                            <button type="button"
                                                onclick="showRejectModal(<?php echo e($property->id); ?>, '<?php echo e(addslashes($property->title)); ?>')"
                                                class="btn btn-sm btn-danger">Reject</button>
                                            <a href="<?php echo e(route('properties.show', $property->slug)); ?>" class="btn btn-sm btn-info"
                                                target="_blank">View</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Bulk Approve Selected</button>
            </form>

            <div class="mt-4">
                <?php echo e($properties->links()); ?>

            </div>
        <?php else: ?>
            <div class="alert alert-success">No pending approvals! 🎉</div>
        <?php endif; ?>
    </div>

    <script>
        function approveProperty(id) {
            if (confirm('Approve this property?')) {
                fetch(`/admin/properties/approve/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    }
                }).then(() => location.reload());
            }
        }

 function showRejectModal(id, title) {
    const reason = prompt(`Reject property: ${title}\nEnter rejection reason (min 10 characters):`);
    if (reason && reason.length >= 10) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/properties/reject/${id}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
            <input type="hidden" name="rejection_notes" value="${reason.replace(/"/g, '&quot;')}">
        `;
        document.body.appendChild(form);
        form.submit();
    } else if (reason !== null) {
        alert('Please provide at least 10 characters for the rejection reason.');
    }
}

        document.getElementById('select-all')?.addEventListener('change', function () {
            document.querySelectorAll('input[name="property_ids[]"]').forEach(cb => cb.checked = this.checked);
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/admin/properties/pending.blade.php ENDPATH**/ ?>