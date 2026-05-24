<?php $__env->startSection('title', 'My Favorites'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="fw-bold mb-4">
        <i class="fas fa-heart text-danger me-2"></i> Saved Properties
    </h2>

    <?php if($favorites->count() > 0): ?>
        <div class="row g-4">
            <?php $__currentLoopData = $favorites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fav): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($fav->property): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card property-card h-100">
                        <div class="position-relative">
                            <img src="<?php echo e($fav->property->main_image); ?>" class="card-img-top" alt="<?php echo e($fav->property->title); ?>"
                                style="height: 200px; object-fit: cover;">
                            <button type="button" class="favorite-btn active position-absolute top-0 end-0 m-2"
                                onclick="toggleFavorite(<?php echo e($fav->property->id); ?>, this)">
                                <i class="fas fa-heart text-white"></i>
                            </button>
                            <?php if($fav->property->is_featured): ?>
                                <span class="badge-featured position-absolute top-0 start-0 m-2">Featured</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-semibold"><?php echo e($fav->property->title); ?></h6>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-map-marker-alt"></i> <?php echo e(Str::limit($fav->property->address, 40)); ?>

                            </p>
                            <div class="price-tag mb-2"><?php echo e($fav->property->formatted_price); ?></div>
                            <div class="d-flex gap-3 text-muted small">
                                <?php if($fav->property->bedrooms): ?>
                                    <span><i class="fas fa-bed"></i> <?php echo e($fav->property->bedrooms); ?> Beds</span>
                                <?php endif; ?>
                                <?php if($fav->property->bathrooms): ?>
                                    <span><i class="fas fa-bath"></i> <?php echo e($fav->property->bathrooms); ?> Baths</span>
                                <?php endif; ?>
                                <span><i class="fas fa-ruler-combined"></i> <?php echo e(number_format($fav->property->area_sqft)); ?> sqft</span>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 pt-0">
                            <a href="<?php echo e(route('properties.show', $fav->property->slug)); ?>" class="btn btn-primary btn-sm w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-4">
            <?php echo e($favorites->links()); ?>

        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-heart fa-3x d-block mb-3"></i>
            <h5>No Saved Properties Yet</h5>
            <p class="text-muted">Browse properties and click the heart icon to save them here.</p>
            <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-primary">Browse Properties</a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/dashboard/favorites.blade.php ENDPATH**/ ?>