@extends('layouts.app')

@section('title', 'Add New Property')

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
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Property Listing</h4>
                    </div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Property Title *</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                                            id="title" name="title" value="{{ old('title') }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description *</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror"
                                            id="description" name="description" rows="5"
                                            required>{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Address *</label>
                                        <input type="text" class="form-control @error('address') is-invalid @enderror"
                                            id="address" name="address" value="{{ old('address') }}"
                                            placeholder="Start typing to search…" autocomplete="off" required>
                                        <small class="text-muted">Search a location, or click/drag the marker to set the exact spot.</small>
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
                                                    id="latitude" name="latitude" value="{{ old('latitude') }}" required readonly>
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
                                                    id="longitude" name="longitude" value="{{ old('longitude') }}" required readonly>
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
                                            id="price" name="price" value="{{ old('price') }}" required>
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="property_type" class="form-label">Property Type *</label>
                                        <select class="form-control @error('property_type') is-invalid @enderror"
                                            id="property_type" name="property_type" required>
                                            <option value="">Select Type</option>
                                            <option value="house" {{ old('property_type') == 'house' ? 'selected' : '' }}>
                                                House</option>
                                            <option value="apartment" {{ old('property_type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                                            <option value="condo" {{ old('property_type') == 'condo' ? 'selected' : '' }}>
                                                Condo</option>
                                            <option value="land" {{ old('property_type') == 'land' ? 'selected' : '' }}>Land
                                            </option>
                                            <option value="commercial" {{ old('property_type') == 'commercial' ? 'selected' : '' }}>Commercial</option>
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
                                            <option value="sale" {{ old('listing_type') == 'sale' ? 'selected' : '' }}>For Sale</option>
                                            <option value="rent" {{ old('listing_type') == 'rent' ? 'selected' : '' }}>For Rent</option>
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
                                                    value="{{ old('bedrooms') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="bathrooms" class="form-label">Bathrooms</label>
                                                <input type="number" class="form-control" id="bathrooms" name="bathrooms"
                                                    value="{{ old('bathrooms') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="area_sqft" class="form-label">Area (sq ft) *</label>
                                        <input type="number" class="form-control @error('area_sqft') is-invalid @enderror"
                                            id="area_sqft" name="area_sqft" value="{{ old('area_sqft') }}" required>
                                        @error('area_sqft')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="year_built" class="form-label">Year Built</label>
                                        <input type="number" class="form-control" id="year_built" name="year_built"
                                            value="{{ old('year_built') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="virtual_tour_url" class="form-label">Virtual Tour URL</label>
                                        <input type="url" class="form-control" id="virtual_tour_url" name="virtual_tour_url"
                                            value="{{ old('virtual_tour_url') }}" placeholder="https://...">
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
                                            value="{{ old('floor_plan_url') }}" placeholder="https://...">
                                    </div>
                                </div>
                            </div>

                            @if(isset($amenities) && $amenities->count() > 0)
                            <div class="mb-3">
                                <label class="form-label">Amenities</label>
                                @php $oldAmenities = (array) old('amenities', []); @endphp
                                <div class="row" style="max-height: 240px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px;">
                                    @foreach($amenities as $amenity)
                                        <div class="col-md-4 col-sm-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="amenities[]" value="{{ $amenity->id }}"
                                                       id="create_amenity_{{ $amenity->id }}"
                                                       {{ in_array($amenity->id, $oldAmenities) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="create_amenity_{{ $amenity->id }}">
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
                                <label for="images" class="form-label">Property Images</label>
                                <input type="file" class="form-control" id="images" name="images[]" multiple
                                    accept="image/*">
                                <small class="text-muted">You can select multiple images (Max 5MB each)</small>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Submit for Approval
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
@endpush
@endsection