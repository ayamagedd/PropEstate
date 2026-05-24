

<?php $__env->startSection('title', $property->title); ?>
<?php $__env->startSection('meta_description', Str::limit(strip_tags($property->description), 160)); ?>
<?php $__env->startSection('og_title', $property->title . ' - PropEstate'); ?>
<?php $__env->startSection('og_description', '$' . number_format($property->price) . ' - ' . Str::limit(strip_tags($property->description), 100)); ?>
<?php $__env->startSection('og_image', $property->main_image); ?>
<?php $__env->startSection('styles'); ?>
<style>
    .gallery-img {
        height: 400px;
        object-fit: cover;
        cursor: pointer;
    }
    .thumbnail-img {
        height: 80px;
        width: 100px;
        object-fit: cover;
        cursor: pointer;
        opacity: 0.6;
        transition: all 0.3s;
    }
    .thumbnail-img:hover, .thumbnail-img.active {
        opacity: 1;
        border: 2px solid #007bff;
    }
    .feature-list {
        list-style: none;
        padding-left: 0;
    }
    .feature-list li {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }
    .feature-list li i {
        width: 25px;
        color: #28a745;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="row">
        <!-- Image Gallery -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body p-0">
                    <img id="mainImage" src="<?php echo e($property->getFirstMediaUrl('gallery') ?: 'https://via.placeholder.com/800x400?text=No+Image'); ?>" 
                         class="gallery-img w-100 rounded-top" alt="<?php echo e($property->title); ?>">
                </div>
                <?php if($property->getMedia('gallery')->count() > 1): ?>
                    <div class="card-footer bg-white">
                        <div class="d-flex flex-wrap gap-2">
                            <?php $__currentLoopData = $property->getMedia('gallery'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <img src="<?php echo e($image->getUrl()); ?>" 
                                     class="thumbnail-img rounded" 
                                     onclick="changeImage('<?php echo e($image->getUrl()); ?>', this)"
                                     alt="Thumbnail <?php echo e($index + 1); ?>">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            
            <?php
                $tourUrl = trim((string) $property->virtual_tour_url);
                if ($tourUrl === '') {
                    // No URL set → fall back to the built-in sample panorama.
                    $panoSrc = asset('images/sample-panorama.jpg');
                } elseif (str_starts_with($tourUrl, url('/')) || str_starts_with($tourUrl, '/')) {
                    // Already same-origin (uploaded image, /storage/...) → use directly.
                    $panoSrc = $tourUrl;
                } else {
                    // Remote URL → route through the same-origin proxy so the
                    // image is CORS-clean for Pannellum's <canvas> reads.
                    $panoSrc = route('panorama.proxy', ['url' => $tourUrl]);
                }
            ?>
            <div class="virtual-tour mt-6 mb-4">
                <h3 class="text-lg font-semibold mb-3"><i class="fas fa-vr-cardboard"></i> Virtual Tour</h3>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css">
                <div id="virtual-tour-pano"
                     style="width:100%; height:480px; border-radius:8px; background:#000;"></div>
                <script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js" defer></script>
                <script>
                    (function () {
                        function start() {
                            if (typeof pannellum === 'undefined') { return setTimeout(start, 100); }
                            pannellum.viewer('virtual-tour-pano', {
                                type: 'equirectangular',
                                panorama: <?php echo json_encode($panoSrc, 15, 512) ?>,
                                autoLoad: true,
                                autoRotate: -2,
                                compass: true,
                                showZoomCtrl: true,
                            });
                        }
                        document.addEventListener('DOMContentLoaded', start);
                    })();
                </script>
            </div>

            
            <!-- Floor Plan -->
            <?php if($property->floor_plan_url): ?>
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-draw-polygon"></i> Floor Plan</h5>
                </div>
                <div class="card-body text-center">
                    <img src="<?php echo e($property->floor_plan_url); ?>" class="img-fluid" alt="Floor Plan" style="max-height: 400px;">
                    <div class="mt-2">
                        <a href="<?php echo e($property->floor_plan_url); ?>" target="_blank" class="btn btn-sm btn-primary">
                            <i class="fas fa-expand"></i> View Full Size
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Location Map -->
            <?php if($property->latitude && $property->longitude): ?>
            <div class="card mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-map-marked-alt text-primary me-2"></i>Location</h5>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo e($property->latitude); ?>,<?php echo e($property->longitude); ?>"
                       target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-directions"></i> Directions
                    </a>
                </div>
                <div class="card-body p-0">
                    <div id="propertyMap" style="height: 360px; width: 100%;">
                        
                        <iframe id="propertyMapFallback"
                            src="https://www.openstreetmap.org/export/embed.html?bbox=<?php echo e($property->longitude - 0.01); ?>,<?php echo e($property->latitude - 0.01); ?>,<?php echo e($property->longitude + 0.01); ?>,<?php echo e($property->latitude + 0.01); ?>&layer=mapnik&marker=<?php echo e($property->latitude); ?>,<?php echo e($property->longitude); ?>"
                            style="height:360px;width:100%;border:0;"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="px-3 py-2 small text-muted">
                        <i class="fas fa-map-marker-alt me-1"></i> <?php echo e($property->address); ?>

                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Description & Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Property Description</h5>
                </div>
                <div class="card-body">
                    <p><?php echo e($property->description); ?></p>
                    
                    <h6 class="mt-4">Key Features</h6>
                    <ul class="feature-list row">
                        <li class="col-md-6"><i class="fas fa-bed"></i> Bedrooms: <?php echo e($property->bedrooms ?? 'N/A'); ?></li>
                        <li class="col-md-6"><i class="fas fa-bath"></i> Bathrooms: <?php echo e($property->bathrooms ?? 'N/A'); ?></li>
                        <li class="col-md-6"><i class="fas fa-ruler-combined"></i> Area: <?php echo e(number_format($property->area_sqft)); ?> sq ft</li>
                        <li class="col-md-6"><i class="fas fa-calendar-alt"></i> Year Built: <?php echo e($property->year_built ?? 'N/A'); ?></li>
                        <li class="col-md-6"><i class="fas fa-tag"></i> Property Type: <?php echo e(ucfirst($property->property_type)); ?></li>
                        <li class="col-md-6"><i class="fas fa-map-marker-alt"></i> Address: <?php echo e($property->address); ?></li>
                    </ul>
                    
                    <?php if($property->amenities->count() > 0): ?>
                        <h6 class="mt-3">Amenities</h6>
                        <div class="row">
                            <?php $__currentLoopData = $property->amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-4">
                                    <i class="fas fa-check-circle text-success"></i> <?php echo e($amenity->name); ?>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Price Card -->
            <div class="card mb-4">
                <div class="card-body text-center">
                    <h5 class="text-muted">Property Price</h5>
                    <h2 class="text-success">$<?php echo e(number_format($property->price, 2)); ?></h2>
                    <?php if($property->area_sqft): ?>
                        <p class="text-muted">$<?php echo e(number_format($property->price / $property->area_sqft, 2)); ?> per sq ft</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Mortgage Calculator Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Mortgage Calculator</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Down Payment (20%)</label>
                        <input type="text" class="form-control" id="downPayment" readonly 
                               value="$<?php echo e(number_format($property->price * 0.2, 2)); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Interest Rate</label>
                        <input type="text" class="form-control" id="interestRate" value="5%">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Loan Term</label>
                        <select id="loanTerm" class="form-select">
                            <option value="15">15 years</option>
                            <option value="30" selected>30 years</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100" onclick="calculateMortgage()">
                        <i class="fas fa-calculator"></i> Calculate Monthly Payment
                    </button>
                    <div id="mortgageResult" class="mt-3 text-center" style="display: none;">
                        <hr>
                        <h6>Estimated Monthly Payment</h6>
                        <h3 class="text-success" id="monthlyPaymentCalc">$0</h3>
                        <small>Principal & Interest only</small>
                    </div>
                </div>
            </div>
           <!-- Contact Agent Card -->
            <?php if(!auth()->check() || auth()->id() !== $property->user_id): ?>
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Contact Agent</h5>
                </div>
                <div class="card-body">
                    <?php if(auth()->guard()->check()): ?>
                        <form action="<?php echo e(route('leads.store')); ?>" method="POST" id="leadForm">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="property_id" value="<?php echo e($property->id); ?>">
                            <div class="mb-3">
                                <input type="text" name="buyer_name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="buyer_email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="tel" name="buyer_phone" class="form-control" placeholder="Your Phone" required>
                            </div>
                            <div class="mb-3">
                                <textarea name="notes" class="form-control" rows="3" placeholder="Message"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-envelope"></i> Send Inquiry
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <p class="text-muted">Please log in to contact the agent.</p>
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-success w-100">
                                <i class="fas fa-sign-in-alt"></i> Login to Contact Agent
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            <!-- Share Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Share This Property</h5>
                </div>
                <div class="card-body text-center">
                    <div class="d-flex justify-content-around">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(url()->current())); ?>" 
                           target="_blank" class="btn btn-outline-primary">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(url()->current())); ?>&text=<?php echo e(urlencode($property->title)); ?>" 
                           target="_blank" class="btn btn-outline-info">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="mailto:?subject=<?php echo e(urlencode($property->title)); ?>&body=<?php echo e(urlencode(url()->current())); ?>" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex gap-2 flex-wrap">
                <?php if(auth()->guard()->check()): ?>
                    <button type="button" class="btn <?php echo e($isFavorited ? 'btn-danger' : 'btn-outline-danger'); ?>"
                        onclick="toggleFavorite(<?php echo e($property->id); ?>, this)">
                        <i class="<?php echo e($isFavorited ? 'fas' : 'far'); ?> fa-heart"></i>
                        <?php echo e($isFavorited ? 'Saved' : 'Save'); ?>

                    </button>
                <?php endif; ?>
                <button class="btn btn-outline-primary"
                    onclick="shareProperty('<?php echo e(route('properties.show', $property->slug)); ?>', '<?php echo e(addslashes($property->title)); ?>')">
                    <i class="fas fa-share-alt"></i> Share
                </button>
                <?php if(auth()->guard()->check()): ?>
                    <button class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#reportModal">
                        <i class="fas fa-flag"></i> Report
                    </button>
                <?php endif; ?>
                <span class="badge bg-light text-dark align-self-center ms-auto">
                    <i class="fas fa-eye"></i> <?php echo e(number_format($property->views_count ?? 0)); ?> views
                </span>
            </div>
        </div>
    </div>

    
    <?php if(auth()->guard()->check()): ?>
    <?php if(auth()->id() !== $property->user_id): ?>
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-check text-primary me-2"></i>Schedule a Visit</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('visits.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="property_id" value="<?php echo e($property->id); ?>">
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="date" name="visit_date" class="form-control" min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>" required>
                            </div>
                            <div class="col-6">
                                <select name="visit_time" class="form-select" required>
                                    <option value="">Time</option>
                                    <option>9:00 AM</option>
                                    <option>10:00 AM</option>
                                    <option>11:00 AM</option>
                                    <option>12:00 PM</option>
                                    <option>1:00 PM</option>
                                    <option>2:00 PM</option>
                                    <option>3:00 PM</option>
                                    <option>4:00 PM</option>
                                    <option>5:00 PM</option>
                                </select>
                            </div>
                        </div>
                        <textarea name="notes" class="form-control mt-2" rows="2" placeholder="Any special requests..."></textarea>
                        <button type="submit" class="btn btn-primary mt-2 w-100">Request Visit</button>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-star text-warning me-2"></i>Reviews</h5>
                    <span class="badge bg-primary"><?php echo e($property->approvedReviews->count()); ?> reviews</span>
                </div>
                <div class="card-body">
                    <?php if($property->approvedReviews->count() > 0): ?>
                        <?php $__currentLoopData = $property->approvedReviews->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-3 pb-2 border-bottom">
                            <div class="d-flex justify-content-between">
                                <strong><?php echo e($review->user->name); ?></strong>
                                <div class="star-rating">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo e($i <= $review->rating ? 'active' : ''); ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="text-muted small mb-0"><?php echo e(Str::limit($review->comment, 100)); ?></p>
                            <small class="text-muted"><?php echo e($review->created_at->diffForHumans()); ?></small>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <p class="text-muted">No reviews yet. Be the first to leave one!</p>
                    <?php endif; ?>

                    <?php if(!auth()->user()->hasReviewed($property->id) && auth()->id() !== $property->user_id): ?>
                        <hr>
                        <form action="<?php echo e(route('reviews.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="property_id" value="<?php echo e($property->id); ?>">
                            <div class="mb-2">
                                <label class="form-label small">Your Rating</label>
                                <select name="rating" class="form-select form-select-sm" required>
                                    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                    <option value="4">⭐⭐⭐⭐ Good</option>
                                    <option value="3">⭐⭐⭐ Average</option>
                                    <option value="2">⭐⭐ Below Average</option>
                                    <option value="1">⭐ Poor</option>
                                </select>
                            </div>
                            <textarea name="comment" class="form-control form-control-sm" rows="2" placeholder="Write your review..." required minlength="10"></textarea>
                            <button type="submit" class="btn btn-sm btn-primary mt-2">Submit Review</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    
    <?php if(isset($similarProperties) && $similarProperties->count() > 0): ?>
    <div class="row">
        <div class="col-12">
            <h4 class="fw-bold mb-3"><i class="fas fa-th-large text-primary me-2"></i>Similar Properties</h4>
            <div class="row g-3">
                <?php $__currentLoopData = $similarProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $similar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4">
                    <div class="card property-card h-100">
                        <img src="<?php echo e($similar->main_image); ?>" class="card-img-top" style="height: 160px; object-fit: cover;" alt="<?php echo e($similar->title); ?>">
                        <div class="card-body">
                            <h6 class="fw-semibold"><?php echo e(Str::limit($similar->title, 40)); ?></h6>
                            <div class="price-tag mb-1">$<?php echo e(number_format($similar->price)); ?></div>
                            <small class="text-muted"><i class="fas fa-map-marker-alt"></i> <?php echo e(Str::limit($similar->address, 30)); ?></small>
                        </div>
                        <div class="card-footer bg-white border-0 pt-0">
                            <a href="<?php echo e(route('properties.show', $similar->slug)); ?>" class="btn btn-outline-primary btn-sm w-100">View</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>


<?php if(auth()->guard()->check()): ?>
<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-flag text-warning me-2"></i>Report this Listing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('reports.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="property_id" value="<?php echo e($property->id); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <select name="reason" class="form-select" required>
                            <option value="inaccurate_info">Inaccurate Information</option>
                            <option value="duplicate">Duplicate Listing</option>
                            <option value="scam">Suspected Scam</option>
                            <option value="inappropriate_content">Inappropriate Content</option>
                            <option value="already_sold">Already Sold</option>
                            <option value="wrong_price">Wrong Price</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Details (optional)</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Please provide more details..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>


<script type="application/ld+json">
<?php
    $ld = [
        '@context' => 'https://schema.org',
        '@type'    => 'RealEstateListing',
        'name'     => $property->title,
        'description' => Str::limit(strip_tags($property->description), 300),
        'url'      => route('properties.show', $property->slug),
        'image'    => $property->main_image,
        'datePosted' => $property->created_at->toIso8601String(),
        'numberOfRooms' => (int) $property->bedrooms,
        'numberOfBathroomsTotal' => (int) $property->bathrooms,
        'floorSize' => [
            '@type' => 'QuantitativeValue',
            'value' => (int) $property->area_sqft,
            'unitCode' => 'FTK',
        ],
        'offers'   => [
            '@type' => 'Offer',
            'price' => (string) $property->price,
            'priceCurrency' => 'USD',
            'availability' => $property->status === 'approved'
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock',
        ],
        'address'  => [
            '@type' => 'PostalAddress',
            'streetAddress' => $property->address,
        ],
        'geo'      => [
            '@type' => 'GeoCoordinates',
            'latitude'  => (float) $property->latitude,
            'longitude' => (float) $property->longitude,
        ],
    ];
?>
<?php echo json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>


<script type="application/ld+json">
<?php
    $crumbs = [
        '@context' => 'https://schema.org',
        '@type'    => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home',       'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Properties', 'item' => route('properties.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $property->title, 'item' => route('properties.show', $property->slug)],
        ],
    ];
?>
<?php echo json_encode($crumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

</script>

<script>
function changeImage(url, element) {
    document.getElementById('mainImage').src = url;
    document.querySelectorAll('.thumbnail-img').forEach(img => img.classList.remove('active'));
    element.classList.add('active');
}

function calculateMortgage() {
    const price = <?php echo e($property->price); ?>;
    const downPaymentPercent = 20;
    const interestRate = 5;
    const years = document.getElementById('loanTerm').value;
    
    const downPayment = price * (downPaymentPercent / 100);
    const loanAmount = price - downPayment;
    const monthlyRate = (interestRate / 100) / 12;
    const months = years * 12;
    
    let monthlyPayment;
    if (interestRate == 0) {
        monthlyPayment = loanAmount / months;
    } else {
        monthlyPayment = loanAmount * (monthlyRate * Math.pow(1 + monthlyRate, months)) / (Math.pow(1 + monthlyRate, months) - 1);
    }
    
    document.getElementById('monthlyPaymentCalc').innerHTML = `$${monthlyPayment.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    document.getElementById('mortgageResult').style.display = 'block';
}

document.getElementById('leadForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
});

<?php if(session('success')): ?>
    Swal.fire('Success!', '<?php echo e(session('success')); ?>', 'success');
<?php endif; ?>
</script>

<?php if($property->latitude && $property->longitude): ?>
<script>
    function initPropertyMap() {
        const pos = { lat: <?php echo e((float) $property->latitude); ?>, lng: <?php echo e((float) $property->longitude); ?> };
        const el = document.getElementById('propertyMap');
        if (!el || typeof google === 'undefined') return;
        const fallback = document.getElementById('propertyMapFallback');
        if (fallback) fallback.remove();
        const map = new google.maps.Map(el, {
            center: pos,
            zoom: 15,
            mapTypeControl: false,
            streetViewControl: true,
        });
        new google.maps.Marker({ position: pos, map: map, title: <?php echo json_encode($property->title, 15, 512) ?> });
    }
    window.initPropertyMap = initPropertyMap;

    (function () {
        if (!window.GOOGLE_MAPS_API_KEY) return; // no key set: keep OSM fallback
        const s = document.createElement('script');
        s.async = true; s.defer = true;
        s.src = 'https://maps.googleapis.com/maps/api/js?key=' +
                encodeURIComponent(window.GOOGLE_MAPS_API_KEY) +
                '&callback=initPropertyMap';
        document.head.appendChild(s);
    })();
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/properties/show.blade.php ENDPATH**/ ?>