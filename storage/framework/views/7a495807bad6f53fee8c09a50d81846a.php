

<?php $__env->startSection('title', 'All Properties'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">All Properties</h1>
            <a href="<?php echo e(route('admin.property.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Property
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Agent</th>
                        <th>Price</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($property->id); ?></td>
                            <td>
                                <?php if($property->getFirstMediaUrl('gallery')): ?>
                                    <img src="<?php echo e($property->getFirstMediaUrl('gallery')); ?>"
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                <?php else: ?>
                                    <div
                                        style="width: 50px; height: 50px; background: #ccc; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(route('admin.property.show', $property->id)); ?>" target="_blank">
                                    <?php echo e(\Str::limit($property->title, 40)); ?>

                                </a>
                            </td>
                            <td><?php echo e($property->user->name); ?></td>
                            <td>$<?php echo e(number_format($property->price, 2)); ?></td>
                            <td><?php echo e(ucfirst($property->property_type)); ?></td>
                            <td>
                                <span
                                    class="badge bg-<?php echo e($property->status == 'approved' ? 'success' : ($property->status == 'pending' ? 'warning' : ($property->status == 'sold' ? 'info' : 'danger'))); ?>">
                                    <?php echo e(ucfirst($property->status)); ?>

                                </span>
                            </td>
                            <td><?php echo e($property->created_at->format('M d, Y')); ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route('admin.property.show', $property->id)); ?>" class="btn btn-sm btn-info"
                                        target="_blank">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('admin.property.edit', $property->id)); ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger"
                                        onclick="confirmDelete(<?php echo e($property->id); ?>, '<?php echo e(addslashes($property->title)); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="text-center">No properties found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <?php echo e($properties->links()); ?>

        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="propertyTitle"></strong>?</p>
                    <p class="text-danger">This action cannot be undone. All images and leads associated with this property
                        will also be deleted.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger">Delete Property</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id, title) {
            document.getElementById('propertyTitle').innerText = title;
            document.getElementById('deleteForm').action = `/admin/properties/${id}`;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/admin/properties/index.blade.php ENDPATH**/ ?>