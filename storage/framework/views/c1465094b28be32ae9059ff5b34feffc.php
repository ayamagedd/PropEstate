

<?php $__env->startSection('title', 'Find Your Dream Property'); ?>

<?php $__env->startPush('head_scripts'); ?>
<script>
    (function () {
        if (!window.GOOGLE_MAPS_API_KEY) return;
        const s = document.createElement('script');
        s.async = true; s.defer = true;
        s.src = 'https://maps.googleapis.com/maps/api/js?key=' +
                encodeURIComponent(window.GOOGLE_MAPS_API_KEY) +
                '&libraries=places';
        document.head.appendChild(s);
    })();
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4">Find Your Dream Property</h1>
            <p class="lead">Discover thousands of properties in your area</p>

            <form action="<?php echo e(route('properties.index')); ?>" method="GET" class="mt-4">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control form-control-lg"
                                placeholder="Search by city, address, or property name..." value="<?php echo e(request('search')); ?>">
                            <button class="btn btn-light btn-lg" type="submit">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Filters</h5>
                        <form method="GET" action="<?php echo e(route('properties.index')); ?>" id="filterForm">
                            <?php if(request('search')): ?>
                                <input type="hidden" name="search" value="<?php echo e(request('search')); ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">Price Range</label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" name="min_price" class="form-control" placeholder="Min"
                                            value="<?php echo e(request('min_price')); ?>">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_price" class="form-control" placeholder="Max"
                                            value="<?php echo e(request('max_price')); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Property Type</label>
                                <select name="property_type" class="form-select">
                                    <option value="">All Types</option>
                                    <option value="house" <?php echo e(request('property_type') == 'house' ? 'selected' : ''); ?>>House
                                    </option>
                                    <option value="apartment" <?php echo e(request('property_type') == 'apartment' ? 'selected' : ''); ?>>
                                        Apartment</option>
                                    <option value="condo" <?php echo e(request('property_type') == 'condo' ? 'selected' : ''); ?>>Condo
                                    </option>
                                    <option value="land" <?php echo e(request('property_type') == 'land' ? 'selected' : ''); ?>>Land
                                    </option>
                                    <option value="commercial" <?php echo e(request('property_type') == 'commercial' ? 'selected' : ''); ?>>Commercial</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Listing Type</label>
                                <select name="listing_type" class="form-select">
                                    <option value="">Any</option>
                                    <option value="sale" <?php echo e(request('listing_type') == 'sale' ? 'selected' : ''); ?>>For Sale</option>
                                    <option value="rent" <?php echo e(request('listing_type') == 'rent' ? 'selected' : ''); ?>>For Rent</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label">Beds (min)</label>
                                    <select name="bedrooms" class="form-select">
                                        <option value="">Any</option>
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <option value="<?php echo e($i); ?>" <?php echo e(request('bedrooms') == $i ? 'selected' : ''); ?>><?php echo e($i); ?>+</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Baths (min)</label>
                                    <select name="bathrooms" class="form-select">
                                        <option value="">Any</option>
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <option value="<?php echo e($i); ?>" <?php echo e(request('bathrooms') == $i ? 'selected' : ''); ?>><?php echo e($i); ?>+</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-6">
                                    <label class="form-label">Min Area (sqft)</label>
                                    <input type="number" name="min_area" class="form-control" placeholder="Min" value="<?php echo e(request('min_area')); ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Max Area (sqft)</label>
                                    <input type="number" name="max_area" class="form-control" placeholder="Max" value="<?php echo e(request('max_area')); ?>">
                                </div>
                            </div>

                            <?php if(isset($amenities) && $amenities->count() > 0): ?>
                            <div class="mb-3 mt-3">
                                <label class="form-label d-flex justify-content-between align-items-center">
                                    <span>Amenities</span>
                                    <small class="text-muted">match all</small>
                                </label>
                                <?php $selectedAmenities = (array) request('amenities', []); ?>
                                <div style="max-height: 220px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px;">
                                    <?php $__currentLoopData = $amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   name="amenities[]" value="<?php echo e($amenity->id); ?>"
                                                   id="amenity_<?php echo e($amenity->id); ?>"
                                                   <?php echo e(in_array($amenity->id, $selectedAmenities) ? 'checked' : ''); ?>>
                                            <label class="form-check-label small" for="amenity_<?php echo e($amenity->id); ?>">
                                                <?php if($amenity->icon): ?><i class="<?php echo e($amenity->icon); ?> me-1 text-muted"></i><?php endif; ?>
                                                <?php echo e($amenity->name); ?>

                                            </label>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <button type="submit" class="btn btn-primary w-100 mt-3">Apply Filters</button>
                            <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-link w-100 mt-2">Clear All</a>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Properties Listing -->
            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <small class="text-muted"><?php echo e($properties->total()); ?> properties found</small>
                    <div class="btn-group btn-group-sm" role="group" aria-label="View toggle">
                        <button type="button" id="viewGridBtn" class="btn btn-outline-primary active" onclick="setView('grid')">
                            <i class="fas fa-th"></i> Grid
                        </button>
                        <button type="button" id="viewMapBtn" class="btn btn-outline-primary" onclick="setView('map')">
                            <i class="fas fa-map-marked-alt"></i> Map
                        </button>
                    </div>
                </div>

                <div id="compare-bar" class="alert alert-info d-none mb-3">
    <span id="compare-count">0</span> properties selected.
    <a id="compare-btn" href="#" class="btn btn-sm btn-primary ms-2">Compare</a>
    <button onclick="clearCompare()" class="btn btn-sm btn-outline-secondary ms-1">Clear</button>
</div>

                <div id="propertiesMap" style="height: 560px; width: 100%; border-radius: 12px; display: none; margin-bottom: 1rem;"></div>
                <div class="row" id="propertiesGrid">
                    <?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card property-card h-100">
                                <?php if($property->getFirstMediaUrl('gallery')): ?>
                                    <img src="<?php echo e($property->getFirstMediaUrl('gallery')); ?>" class="card-img-top"
                                        alt="<?php echo e($property->title); ?>" style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-secondary text-white text-center py-5">
                                        <i class="fas fa-image fa-3x"></i>
                                        <p>No Image</p>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body">
                                    <div class="form-check mb-2">
    <input class="form-check-input compare-checkbox" type="checkbox"
           value="<?php echo e($property->id); ?>" id="compare_<?php echo e($property->id); ?>"
           onchange="toggleCompare(this)">
    <label class="form-check-label small text-muted" for="compare_<?php echo e($property->id); ?>">
        Add to compare
    </label>
</div>
                                    <h5 class="card-title"><?php echo e(Str::limit($property->title, 50)); ?></h5>
                                    <p class="card-text text-muted">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo e(Str::limit($property->address, 60)); ?>

                                    </p>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><i class="fas fa-bed"></i> <?php echo e($property->bedrooms ?? 'N/A'); ?> beds</span>
                                        <span><i class="fas fa-bath"></i> <?php echo e($property->bathrooms ?? 'N/A'); ?> baths</span>
                                        <span><i class="fas fa-ruler-combined"></i> <?php echo e(number_format($property->area_sqft)); ?>

                                            sqft</span>
                                    </div>
                                    <div class="price-tag">$<?php echo e(number_format($property->price, 2)); ?></div>
                                    <div class="mt-3">
                                        <a href="<?php echo e(route('properties.show', $property->slug)); ?>" class="btn btn-primary w-100">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                No properties found. Please try different filters.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-4">
                    <?php echo e($properties->appends(request()->query())->links()); ?>

                </div>
            </div>
        </div>
    </div>
    <?php
        $mapPins = $properties->getCollection()
            ->filter(fn ($p) => $p->latitude && $p->longitude)
            ->map(fn ($p) => [
                'id'    => $p->id,
                'title' => $p->title,
                'price' => $p->price,
                'lat'   => (float) $p->latitude,
                'lng'   => (float) $p->longitude,
                'url'   => route('properties.show', $p->slug),
                'img'   => $p->getFirstMediaUrl('gallery') ?: null,
                'beds'  => $p->bedrooms,
                'baths' => $p->bathrooms,
            ])->values();
    ?>

    <?php $__env->startPush('scripts'); ?>
<script>
window.propertyPins = <?php echo json_encode($mapPins, 15, 512) ?>;

function setView(mode) {
    const grid = document.getElementById('propertiesGrid');
    const mapEl = document.getElementById('propertiesMap');
    const gridBtn = document.getElementById('viewGridBtn');
    const mapBtn = document.getElementById('viewMapBtn');
    if (mode === 'map') {
        grid.style.display = 'none';
        mapEl.style.display = 'block';
        gridBtn.classList.remove('active');
        mapBtn.classList.add('active');
        if (typeof initPropertiesMap === 'function') initPropertiesMap();
    } else {
        grid.style.display = '';
        mapEl.style.display = 'none';
        mapBtn.classList.remove('active');
        gridBtn.classList.add('active');
    }
}

let _propertiesMap = null, _propertiesMapInited = false;
function initPropertiesMap() {
    if (!window.GOOGLE_MAPS_API_KEY) {
        const mapEl = document.getElementById('propertiesMap');
        if (mapEl && !mapEl.dataset.fallback) {
            mapEl.dataset.fallback = '1';
            mapEl.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-muted">' +
                '<div class="text-center"><i class="fas fa-map fa-2x mb-2"></i><p>Map unavailable — set window.GOOGLE_MAPS_API_KEY in layouts/app.blade.php to enable.</p></div></div>';
        }
        return;
    }
    if (typeof google === 'undefined' || !window.propertyPins || !window.propertyPins.length) return;
    const mapEl = document.getElementById('propertiesMap');
    if (!mapEl) return;
    if (_propertiesMapInited) {
        google.maps.event.trigger(_propertiesMap, 'resize');
        return;
    }
    const bounds = new google.maps.LatLngBounds();
    _propertiesMap = new google.maps.Map(mapEl, { zoom: 12, mapTypeControl: false });
    const info = new google.maps.InfoWindow();
    window.propertyPins.forEach(function (p) {
        const pos = { lat: p.lat, lng: p.lng };
        const marker = new google.maps.Marker({ position: pos, map: _propertiesMap, title: p.title });
        marker.addListener('click', function () {
            const priceFmt = '$' + Number(p.price).toLocaleString();
            const img = p.img ? `<img src="${p.img}" style="width:100%;height:120px;object-fit:cover;border-radius:6px;margin-bottom:6px;">` : '';
            info.setContent(
                `<div style="max-width:240px;">${img}` +
                `<a href="${p.url}" style="font-weight:600;text-decoration:none;">${p.title}</a>` +
                `<div style="color:#10b981;font-weight:700;">${priceFmt}</div>` +
                `<div class="small text-muted">${p.beds || 0} bd · ${p.baths || 0} ba</div></div>`
            );
            info.open(_propertiesMap, marker);
        });
        bounds.extend(pos);
    });
    if (window.propertyPins.length === 1) {
        _propertiesMap.setCenter({ lat: window.propertyPins[0].lat, lng: window.propertyPins[0].lng });
        _propertiesMap.setZoom(14);
    } else {
        _propertiesMap.fitBounds(bounds);
    }
    _propertiesMapInited = true;
}
window.initPropertiesMap = initPropertiesMap;

let compareIds = [];

function toggleCompare(checkbox) {
    const id = checkbox.value;
    if (checkbox.checked) {
        if (compareIds.length >= 4) {
            checkbox.checked = false;
            alert('You can compare up to 4 properties at a time.');
            return;
        }
        compareIds.push(id);
    } else {
        compareIds = compareIds.filter(i => i !== id);
    }
    updateCompareBar();
}

function updateCompareBar() {
    const bar = document.getElementById('compare-bar');
    const count = document.getElementById('compare-count');
    const btn = document.getElementById('compare-btn');
    count.textContent = compareIds.length;
    bar.classList.toggle('d-none', compareIds.length === 0);
    btn.href = compareIds.length >= 2 ? `/compare?ids=${compareIds.join(',')}` : '#';
    btn.classList.toggle('disabled', compareIds.length < 2);
}

function clearCompare() {
    compareIds = [];
    document.querySelectorAll('.compare-checkbox').forEach(cb => cb.checked = false);
    updateCompareBar();
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/properties/index.blade.php ENDPATH**/ ?>