

<?php $__env->startSection('title', 'My Leads'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <h2 class="mb-4">Property Inquiries</h2>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total Leads</h6>
                        <h3><?php echo e(array_sum($statusCounts)); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>New Leads</h6>
                        <h3><?php echo e($statusCounts['new']); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Closed Deals</h6>
                        <h3><?php echo e($statusCounts['closed']); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6>Conversion Rate</h6>
                        <h3><?php echo e($statusCounts['closed'] > 0 ? round(($statusCounts['closed'] / max(1, array_sum($statusCounts))) * 100, 1) : 0); ?>%
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <?php if($leads->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Buyer Name</th>
                            <th>Property</th>
                            <th>Offered Price</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $pending = !$lead->is_assigned; ?>
                            <tr class="<?php echo e($pending ? 'table-warning' : ''); ?>">
                                <td>
                                    <?php echo e($lead->buyer_name); ?>

                                    <?php if($pending): ?>
                                        <br><span class="badge bg-warning text-dark mt-1">
                                            <i class="fas fa-hourglass-half"></i> Awaiting admin assignment
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($lead->property ? \Str::limit($lead->property->title, 30) : '— deleted —'); ?></td>
                                <td>$<?php echo e(number_format($lead->offered_price ?? optional($lead->property)->price ?? 0, 2)); ?></td>
                                <td>
                                    <select class="form-select form-select-sm"
                                        <?php if($pending): ?> disabled title="Available once admin assigns this lead to you" <?php endif; ?>
                                        onchange="updateLeadStatus(<?php echo e($lead->id); ?>, this.value)">
                                        <option value="new" <?php echo e($lead->status == 'new' ? 'selected' : ''); ?>>New</option>
                                        <option value="contacted" <?php echo e($lead->status == 'contacted' ? 'selected' : ''); ?>>Contacted
                                        </option>
                                        <option value="viewing" <?php echo e($lead->status == 'viewing' ? 'selected' : ''); ?>>Viewing</option>
                                        <option value="negotiation" <?php echo e($lead->status == 'negotiation' ? 'selected' : ''); ?>>Negotiation
                                        </option>
                                        <option value="closed" <?php echo e($lead->status == 'closed' ? 'selected' : ''); ?>>Closed</option>
                                        <option value="lost" <?php echo e($lead->status == 'lost' ? 'selected' : ''); ?>>Lost</option>
                                    </select>
                                </td>
                                <td><?php echo e($lead->created_at->format('M d, Y')); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewLead(<?php echo e($lead->id); ?>)">View Details</button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <?php echo e($leads->links()); ?>

        <?php else: ?>
            <div class="alert alert-info">No leads yet.</div>
        <?php endif; ?>
    </div>

    <script>
        function updateLeadStatus(leadId, status) {
            fetch(`/leads/${leadId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({ status: status })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        }

        function viewLead(leadId) {
            window.location.href = `/leads/${leadId}`;
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/dashboard/leads.blade.php ENDPATH**/ ?>