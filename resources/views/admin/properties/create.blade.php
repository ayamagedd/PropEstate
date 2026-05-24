@extends('layouts.admin')

@section('title', 'Add New Property')

@section('content')
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Add New Property</h1>
            <a href="{{ route('admin.properties') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Properties
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.property.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label">Property Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                    name="title" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                    name="description" rows="5" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Address *</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" id="address"
                                    name="address" value="{{ old('address') }}" required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="latitude" class="form-label">Latitude *</label>
                                        <input type="text" class="form-control @error('latitude') is-invalid @enderror"
                                            id="latitude" name="latitude" value="{{ old('latitude') }}" required>
                                        @error('latitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="longitude" class="form-label">Longitude *</label>
                                        <input type="text" class="form-control @error('longitude') is-invalid @enderror"
                                            id="longitude" name="longitude" value="{{ old('longitude') }}" required>
                                        @error('longitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Amenities</label>
                                <div class="row">
                                    @foreach($amenities as $amenity)
                                        <div class="col-md-3">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" name="amenities[]"
                                                    value="{{ $amenity->id }}" id="amenity_{{ $amenity->id }}">
                                                <label class="form-check-label" for="amenity_{{ $amenity->id }}">
                                                    {{ $amenity->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="images" class="form-label">Property Images</label>
                                <input type="file" class="form-control" id="images" name="images[]" multiple
                                    accept="image/*">
                                <small class="text-muted">You can select multiple images (Max 5MB each)</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="user_id" class="form-label">Agent *</label>
                                <select class="form-control @error('user_id') is-invalid @enderror" id="user_id"
                                    name="user_id" required>
                                    <option value="">Select Agent</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" {{ old('user_id') == $agent->id ? 'selected' : '' }}>
                                            {{ $agent->name }} - {{ $agent->email }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">Price ($) *</label>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price"
                                    name="price" value="{{ old('price') }}" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="property_type" class="form-label">Property Type *</label>
                                <select class="form-control @error('property_type') is-invalid @enderror" id="property_type"
                                    name="property_type" required>
                                    <option value="">Select Type</option>
                                    <option value="house" {{ old('property_type') == 'house' ? 'selected' : '' }}>House
                                    </option>
                                    <option value="apartment" {{ old('property_type') == 'apartment' ? 'selected' : '' }}>
                                        Apartment</option>
                                    <option value="condo" {{ old('property_type') == 'condo' ? 'selected' : '' }}>Condo
                                    </option>
                                    <option value="land" {{ old('property_type') == 'land' ? 'selected' : '' }}>Land</option>
                                    <option value="commercial" {{ old('property_type') == 'commercial' ? 'selected' : '' }}>
                                        Commercial</option>
                                </select>
                                @error('property_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status"
                                    required>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved
                                    </option>
                                    <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected
                                    </option>
                                    <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                                </select>
                                @error('status')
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

                            <div class="mb-3">
                                <label for="virtual_tour_url" class="form-label">Virtual Tour URL</label>
                                <input type="url" class="form-control" id="virtual_tour_url" name="virtual_tour_url"
                                    value="{{ old('virtual_tour_url') }}">
                            </div>

                            <div class="mb-3">
                                <label for="floor_plan_url" class="form-label">Floor Plan URL</label>
                                <input type="url" class="form-control" id="floor_plan_url" name="floor_plan_url"
                                    value="{{ old('floor_plan_url') }}">
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Property
                        </button>
                        <a href="{{ route('admin.properties') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection