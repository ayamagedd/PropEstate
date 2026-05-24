@extends('layouts.app')

@section('title', 'Edit Property')

@push('head_scripts')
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
@endpush

@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-warning text-white">
                        <h4 class="mb-0"><i class="fas fa-edit"></i> Edit Property Listing</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('properties.update', $property->slug) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Property Title *</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                                            id="title" name="title" value="{{ old('title', $property->title) }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description *</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror"
                                            id="description" name="description" rows="5"
                                            required>{{ old('description', $property->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Address *</label>
                                        <input type="text" class="form-control @error('address') is-invalid @enderror"
                                            id="address" name="address" value="{{ old('address', $property->address) }}"
                                            placeholder="Start typing to search…" autocomplete="off" required>
                                        <small class="text-muted">Search a new location, or click/drag the marker to update.</small>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <div id="locationPicker" style="height: 320px; width: 100%; border-radius: 8px; border: 1px solid #e2e8f0;"></div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="latitude" class="form-label">Latitude *</label>
                                                <input type="text"
                                                    class="form-control @error('latitude') is-invalid @enderror"
                                                    id="latitude" name="latitude"
                                                    value="{{ old('latitude', $property->latitude) }}" required readonly>
                                                @error('latitude')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="longitude" class="form-label">Longitude *</label>
                                                <input type="text"
                                                    class="form-control @error('longitude') is-invalid @enderror"
                                                    id="longitude" name="longitude"
                                                    value="{{ old('longitude', $property->longitude) }}" required readonly>
                                                @error('longitude')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Price ($) *</label>
                                        <input type="number" class="form-control @error('price') is-invalid @enderror"
                                            id="price" name="price" value="{{ old('price', $property->price) }}" required>
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="property_type" class="form-label">Property Type *</label>
                                        <select class="form-control @error('property_type') is-invalid @enderror"
                                            id="property_type" name="property_type" required>
                                            <option value="">Select Type</option>
                                            <option value="house" {{ old('property_type', $property->property_type) == 'house' ? 'selected' : '' }}>House</option>
                                            <option value="apartment" {{ old('property_type', $property->property_type) == 'apartment' ? 'selected' : '' }}>Apartment
                                            </option>
                                            <option value="condo" {{ old('property_type', $property->property_type) == 'condo' ? 'selected' : '' }}>Condo</option>
                                            <option value="land" {{ old('property_type', $property->property_type) == 'land' ? 'selected' : '' }}>Land</option>
                                            <option value="commercial" {{ old('property_type', $property->property_type) == 'commercial' ? 'selected' : '' }}>Commercial
                                            </option>
                                        </select>
                                        @error('property_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="listing_type" class="form-label">Listing Type *</label>
                                        <select class="form-control @error('listing_type') is-invalid @enderror"
                                            id="listing_type" name="listing_type" required>
                                            <option value="">Select Listing Type</option>
                                            <option value="sale" {{ old('listing_type', $property->listing_type) == 'sale' ? 'selected' : '' }}>For Sale</option>
                                            <option value="rent" {{ old('listing_type', $property->listing_type) == 'rent' ? 'selected' : '' }}>For Rent</option>
                                        </select>
                                        @error('listing_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="bedrooms" class="form-label">Bedrooms</label>
                                                <input type="number" class="form-control" id="bedrooms" name="bedrooms"
                                                    value="{{ old('bedrooms', $property->bedrooms) }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="bathrooms" class="form-label">Bathrooms</label>
                                                <input type="number" class="form-control" id="bathrooms" name="bathrooms"
                                                    value="{{ old('bathrooms', $property->bathrooms) }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="area_sqft" class="form-label">Area (sq ft) *</label>
                                        <input type="number" class="form-control @error('area_sqft') is-invalid @enderror"
                                            id="area_sqft" name="area_sqft"
                                            value="{{ old('area_sqft', $property->area_sqft) }}" required>
                                        @error('area_sqft')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="year_built" class="form-label">Year Built</label>
                                        <input type="number" class="form-control" id="year_built" name="year_built"
                                            value="{{ old('year_built', $property->year_built) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="virtual_tour_url" class="form-label">Virtual Tour URL</label>
                                        <input type="url" class="form-control" id="virtual_tour_url" name="virtual_tour_url"
                                            value="{{ old('virtual_tour_url', $property->virtual_tour_url) }}">
                                        <small class="form-text text-muted">
                                            360° panorama image (.jpg/.png) for an interactive tour, or a YouTube link for a video walkthrough.
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="floor_plan_url" class="form-label">Floor Plan URL</label>
                                        <input type="url" class="form-control" id="floor_plan_url" name="floor_plan_url"
                                            value="{{ old('floor_plan_url', $property->floor_plan_url) }}">
                                    </div>
                                </div>
                            </div>

                            @if($property->getMedia('gallery')->count() > 0)
                            <div class="mb-3">
                                <label class="form-label">Current Images
                                    <small class="text-muted fw-normal">— tick to delete on save</small>
                                </label>
                                <div class="row">
                                    @foreach($property->getMedia('gallery') as $image)
                                        <div class="col-md-3 col-6 mb-3">
                                            <div class="position-relative border rounded p-1 h-100">
                                                <img src="{{ $image->getUrl() }}"
                                                     class="img-fluid rounded"
                                                     style="height:140px; width:100%; object-fit:cover;"
                                                     alt="Property image">
                                                <div class="form-check mt-2">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="delete_images[]" value="{{ $image->id }}"
                                                           id="del_img_{{ $image->id }}">
                                                    <label class="form-check-label small text-danger"
                                                           for="del_img_{{ $image->id }}">
                                                        <i class="fas fa-trash-alt"></i> Delete this image
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <small class="text-muted d-block">
                                    To <strong>replace</strong> an image: tick "Delete" on the old one and add the
                                    new one in "Add More Images" below.
                                </small>
                            </div>
                            @endif

                            @if(isset($amenities) && $amenities->count() > 0)
                            @php
                                $oldAmenities = old('amenities');
                                $selectedAmenities = is_array($oldAmenities)
                                    ? array_map('intval', $oldAmenities)
                                    : $property->amenities->pluck('id')->all();
                            @endphp
                            <div class="mb-3">
                                <label class="form-label">Amenities</label>
                                <div class="row" style="max-height: 240px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px;">
                                    @foreach($amenities as $amenity)
                                        <div class="col-md-4 col-sm-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="amenities[]" value="{{ $amenity->id }}"
                                                       id="edit_amenity_{{ $amenity->id }}"
                                                       {{ in_array($amenity->id, $selectedAmenities) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="edit_amenity_{{ $amenity->id }}">
                                                    @if($amenity->icon)<i class="{{ $amenity->icon }} me-1 text-muted"></i>@endif
                                                    {{ $amenity->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <div class="mb-3">
                                <label for="images" class="form-label">Add More Images</label>
                                <input type="file" class="form-control" id="images" name="images[]" multiple
                                    accept="image/*">
                            </div>

                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update Property
                            </button>
                            <a href="{{ route('dashboard.properties') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    if (!window.GOOGLE_MAPS_API_KEY) {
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

        const startLat = parseFloat(latInput.value) || 40.7128;
        const startLng = parseFloat(lngInput.value) || -74.0060;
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

        map.addListener('click', function (e) {
            const lat = e.latLng.lat(), lng = e.latLng.lng();
            setLocation(lat, lng);
            geocoder.geocode({ location: { lat: lat, lng: lng } }, function (res, status) {
                if (status === 'OK' && res[0]) addrInput.value = res[0].formatted_address;
            });
        });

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
@endpush
@endsection