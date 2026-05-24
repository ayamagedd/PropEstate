

<?php $__env->startSection('title', 'Add New Property'); ?>

<?php $__env->startPush('head_scripts'); ?>
<script>
    (function () {
        if (!window.GOOGLE_MAPS_API_KEY) return;
        const s = document.createElement('script');
        s.async = true; s.defer = true;
        s.src = 'https://maps.googleapis.com/maps/api/js?key=' +
                encodeURIComponent(window.GOOGLE_MAPS_API_KEY) +
                '&libraries=places&callback=initLocationPicker';
        document.head.appendChild(s);
    })();
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Property Listing</h4>
                    </div>
                    <div class="card-body">
                        <?php if(session('error')): ?>
                            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                        <?php endif; ?>
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($err); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <form action="<?php echo e(route('properties.store')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Property Title *</label>
                                        <input type="text" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            id="title" name="title" value="<?php echo e(old('title')); ?>" required>
                                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description *</label>
                                        <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            id="description" name="description" rows="5"
                                            required><?php echo e(old('description')); ?></textarea>
                                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Address *</label>
                                        <input type="text" class="form-control <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            id="address" name="address" value="<?php echo e(old('address')); ?>"
                                            placeholder="Start typing to search…" autocomplete="off" required>
                                        <small class="text-muted">Search a location, or click/drag the marker to set the exact spot.</small>
                                        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="mb-3">
                                        <div id="locationPicker" style="height: 320px; width: 100%; border-radius: 8px; border: 1px solid #e2e8f0;"></div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="latitude" class="form-label">Latitude *</label>
                                                <input type="text"
                                                    class="form-control <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    id="latitude" name="latitude" value="<?php echo e(old('latitude')); ?>" required readonly>
                                                <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="longitude" class="form-label">Longitude *</label>
                                                <input type="text"
                                                    class="form-control <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    id="longitude" name="longitude" value="<?php echo e(old('longitude')); ?>" required readonly>
                                                <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Price ($) *</label>
                                        <input type="number" class="form-control <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            id="price" name="price" value="<?php echo e(old('price')); ?>" required>
                                        <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="property_type" class="form-label">Property Type *</label>
                                        <select class="form-control <?php $__errorArgs = ['property_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            id="property_type" name="property_type" required>
                                            <option value="">Select Type</option>
                                            <option value="house" <?php echo e(old('property_type') == 'house' ? 'selected' : ''); ?>>
                                                House</option>
                                            <option value="apartment" <?php echo e(old('property_type') == 'apartment' ? 'selected' : ''); ?>>Apartment</option>
                                            <option value="condo" <?php echo e(old('property_type') == 'condo' ? 'selected' : ''); ?>>
                                                Condo</option>
                                            <option value="land" <?php echo e(old('property_type') == 'land' ? 'selected' : ''); ?>>Land
                                            </option>
                                            <option value="commercial" <?php echo e(old('property_type') == 'commercial' ? 'selected' : ''); ?>>Commercial</option>
                                        </select>
                                        <?php $__errorArgs = ['property_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="listing_type" class="form-label">Listing Type *</label>
                                        <select class="form-control <?php $__errorArgs = ['listing_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            id="listing_type" name="listing_type" required>
                                            <option value="">Select Listing Type</option>
                                            <option value="sale" <?php echo e(old('listing_type') == 'sale' ? 'selected' : ''); ?>>For Sale</option>
                                            <option value="rent" <?php echo e(old('listing_type') == 'rent' ? 'selected' : ''); ?>>For Rent</option>
                                        </select>
                                        <?php $__errorArgs = ['listing_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="bedrooms" class="form-label">Bedrooms</label>
                                                <input type="number" class="form-control" id="bedrooms" name="bedrooms"
                                                    value="<?php echo e(old('bedrooms')); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="bathrooms" class="form-label">Bathrooms</label>
                                                <input type="number" class="form-control" id="bathrooms" name="bathrooms"
                                                    value="<?php echo e(old('bathrooms')); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="area_sqft" class="form-label">Area (sq ft) *</label>
                                        <input type="number" class="form-control <?php $__errorArgs = ['area_sqft'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            id="area_sqft" name="area_sqft" value="<?php echo e(old('area_sqft')); ?>" required>
                                        <?php $__errorArgs = ['area_sqft'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="year_built" class="form-label">Year Built</label>
                                        <input type="number" class="form-control" id="year_built" name="year_built"
                                            value="<?php echo e(old('year_built')); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="virtual_tour_url" class="form-label">Virtual Tour URL</label>
                                        <input type="url" class="form-control" id="virtual_tour_url" name="virtual_tour_url"
                                            value="<?php echo e(old('virtual_tour_url')); ?>" placeholder="https://...">
                                        <small class="form-text text-muted">
                                            For a real 360° tour: paste a panorama image URL (<code>.jpg</code>/<code>.png</code>) — viewers can drag to look around.
                                            For a video walkthrough: paste a YouTube link.
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="floor_plan_url" class="form-label">Floor Plan URL</label>
                                        <input type="url" class="form-control" id="floor_plan_url" name="floor_plan_url"
                                            value="<?php echo e(old('floor_plan_url')); ?>" placeholder="https://...">
                                    </div>
                                </div>
                            </div>

                            <?php if(isset($amenities) && $amenities->count() > 0): ?>
                            <div class="mb-3">
                                <label class="form-label">Amenities</label>
                                <?php $oldAmenities = (array) old('amenities', []); ?>
                                <div class="row" style="max-height: 240px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px;">
                                    <?php $__currentLoopData = $amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-4 col-sm-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="amenities[]" value="<?php echo e($amenity->id); ?>"
                                                       id="create_amenity_<?php echo e($amenity->id); ?>"
                                                       <?php echo e(in_array($amenity->id, $oldAmenities) ? 'checked' : ''); ?>>
                                                <label class="form-check-label" for="create_amenity_<?php echo e($amenity->id); ?>">
                                                    <?php if($amenity->icon): ?><i class="<?php echo e($amenity->icon); ?> me-1 text-muted"></i><?php endif; ?>
                                                    <?php echo e($amenity->name); ?>

                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="images" class="form-label">Property Images</label>
                                <input type="file" class="form-control" id="images" name="images[]" multiple
                                    accept="image/*">
                                <small class="text-muted">You can select multiple images (Max 5MB each)</small>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Submit for Approval
                            </button>
                            <a href="<?php echo e(route('dashboard.properties')); ?>" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->startPush('scripts'); ?>
<script>
    if (!window.GOOGLE_MAPS_API_KEY) {
        // No Maps key configured — keep lat/lng editable so users can still submit.
        document.getElementById('latitude').readOnly = false;
        document.getElementById('longitude').readOnly = false;
        const mp = document.getElementById('locationPicker');
        if (mp) mp.style.display = 'none';
    }

    function initLocationPicker() {
        const addrInput = document.getElementById('address');
        const latInput  = document.getElementById('latitude');
        const lngInput  = document.getElementById('longitude');
        const mapEl     = document.getElementById('locationPicker');
        if (!mapEl || typeof google === 'undefined') return;

        const startLat = parseFloat(latInput.value)  || 40.7128;
        const startLng = parseFloat(lngInput.value)  || -74.0060;
        const hasInitial = !!(parseFloat(latInput.value) && parseFloat(lngInput.value));

        const map = new google.maps.Map(mapEl, {
            center: { lat: startLat, lng: startLng },
            zoom: hasInitial ? 15 : 4,
            mapTypeControl: false,
        });

        const marker = new google.maps.Marker({
            position: { lat: startLat, lng: startLng },
            map: map,
            draggable: true,
            visible: hasInitial,
        });

        const geocoder = new google.maps.Geocoder();

        function setLocation(lat, lng, address) {
            latInput.value = lat.toFixed(7);
            lngInput.value = lng.toFixed(7);
            marker.setPosition({ lat: lat, lng: lng });
            marker.setVisible(true);
            if (address) addrInput.value = address;
        }

        // Address autocomplete
        const ac = new google.maps.places.Autocomplete(addrInput, {
            fields: ['formatted_address', 'geometry'],
        });
        ac.addListener('place_changed', function () {
            const place = ac.getPlace();
            if (!place.geometry || !place.geometry.location) return;
            const loc = place.geometry.location;
            map.panTo(loc);
            map.setZoom(16);
            setLocation(loc.lat(), loc.lng(), place.formatted_address || addrInput.value);
        });

        // Click map to drop pin
        map.addListener('click', function (e) {
            const lat = e.latLng.lat(), lng = e.latLng.lng();
            setLocation(lat, lng);
            geocoder.geocode({ location: { lat: lat, lng: lng } }, function (res, status) {
                if (status === 'OK' && res[0]) addrInput.value = res[0].formatted_address;
            });
        });

        // Drag marker to refine
        marker.addListener('dragend', function (e) {
            const lat = e.latLng.lat(), lng = e.latLng.lng();
            setLocation(lat, lng);
            geocoder.geocode({ location: { lat: lat, lng: lng } }, function (res, status) {
                if (status === 'OK' && res[0]) addrInput.value = res[0].formatted_address;
            });
        });
    }
    window.initLocationPicker = initLocationPicker;
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/properties/create.blade.php ENDPATH**/ ?>