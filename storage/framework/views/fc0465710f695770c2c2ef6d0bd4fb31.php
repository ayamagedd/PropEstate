

<?php $__env->startSection('title', 'User Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">User Management</h1>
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Admin</th>
                        <th>Properties</th>
                        <th>Leads</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="<?php echo e($user->agent_application && $user->role === 'buyer' ? 'table-warning' : ''); ?>">
                            <td><?php echo e($user->id); ?></td>
                            <td>
                                <?php echo e($user->name); ?>

                                <?php if($user->agent_application && $user->role === 'buyer'): ?>
                                    <span class="badge bg-warning text-dark ms-1">
                                        <i class="fas fa-clock"></i> Pending Application
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($user->email); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($user->role == 'admin' ? 'danger' : ($user->role == 'agent' ? 'warning' : 'secondary')); ?>">
                                    <?php echo e(ucfirst($user->role)); ?>

                                </span>
                            </td>
                            <td>
                                <?php if($user->is_admin): ?>
                                    <span class="badge bg-success">Yes</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">No</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($user->properties_count ?? 0); ?></td>
                            <td><?php echo e($user->leads_count ?? 0); ?></td>
                            <td><?php echo e($user->created_at->format('M d, Y')); ?></td>
                            <td>
                                <?php if(!$user->is_admin): ?>
                                    <form action="<?php echo e(route('admin.users.make-admin', $user->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-success"
                                            onclick="return confirm('Make this user an admin?')">
                                            <i class="fas fa-crown"></i> Make Admin
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if($user->role != 'agent' && !$user->is_admin): ?>
                                    <form action="<?php echo e(route('admin.users.make-agent', $user->id)); ?>" method="POST"
                                        class="d-inline mt-1">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-warning"
                                            onclick="return confirm('Make this user an agent?')">
                                            <i class="fas fa-user-tie"></i> Make Agent
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if($user->agent_application && $user->role === 'buyer'): ?>
                                    <div class="mt-2 p-2 border border-warning rounded">
                                        <small class="d-block text-warning fw-bold mb-1">
                                            <i class="fas fa-file-alt"></i> Agent Application
                                        </small>

                                        <?php
                                            $app = json_decode($user->agent_application, true);
                                        ?>

                                        <small class="text-muted d-block">
                                            <strong>Agency:</strong> <?php echo e($app['agency_name'] ?? 'N/A'); ?><br>
                                            <strong>License:</strong> <?php echo e($app['license_number'] ?? 'N/A'); ?><br>
                                            <strong>Phone:</strong> <?php echo e($app['phone'] ?? 'N/A'); ?><br>
                                            <strong>Areas:</strong> <?php echo e($app['coverage_areas'] ?? 'N/A'); ?><br>
                                            <strong>Applied:</strong> <?php echo e($app['applied_at'] ?? 'N/A'); ?>

                                        </small>

                                        <div class="mt-2">
                                            <form action="<?php echo e(route('admin.users.approve-agent', $user->id)); ?>" method="POST" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Approve <?php echo e(addslashes($user->name)); ?> as an agent?')">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                            <form action="<?php echo e(route('admin.users.reject-agent', $user->id)); ?>" method="POST" class="d-inline ms-1">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Reject <?php echo e(addslashes($user->name)); ?>\'s application?')">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if(!$user->is_admin && auth()->id() !== $user->id): ?>
                                    <form action="<?php echo e(route('admin.users.toggle-active', $user->id)); ?>" method="POST" class="d-inline mt-1">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit"
                                            class="btn btn-sm <?php echo e(isset($user->is_active) && !$user->is_active ? 'btn-success' : 'btn-secondary'); ?>"
                                            onclick="return confirm('<?php echo e(isset($user->is_active) && !$user->is_active ? 'Activate' : 'Suspend'); ?> this user?')">
                                            <i class="fas fa-<?php echo e(isset($user->is_active) && !$user->is_active ? 'user-check' : 'user-slash'); ?>"></i>
                                            <?php echo e(isset($user->is_active) && !$user->is_active ? 'Activate' : 'Suspend'); ?>

                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <?php echo e($users->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/admin/users/index.blade.php ENDPATH**/ ?>