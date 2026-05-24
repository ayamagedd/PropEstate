@extends('layouts.app')

@section('title', 'My Favorites')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">
        <i class="fas fa-heart text-danger me-2"></i> Saved Properties
    </h2>

    @if($favorites->count() > 0)
        <div class="row g-4">
            @foreach($favorites as $fav)
                @if($fav->property)
                <div class="col-md-4 col-sm-6">
                    <div class="card property-card h-100">
                        <div class="position-relative">
                            <img src="{{ $fav->property->main_image }}" class="card-img-top" alt="{{ $fav->property->title }}"
                                style="height: 200px; object-fit: cover;">
                            <button type="button" class="favorite-btn active position-absolute top-0 end-0 m-2"
                                onclick="toggleFavorite({{ $fav->property->id }}, this)">
                                <i class="fas fa-heart text-white"></i>
                            </button>
                            @if($fav->property->is_featured)
                                <span class="badge-featured position-absolute top-0 start-0 m-2">Featured</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-semibold">{{ $fav->property->title }}</h6>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-map-marker-alt"></i> {{ Str::limit($fav->property->address, 40) }}
                            </p>
                            <div class="price-tag mb-2">{{ $fav->property->formatted_price }}</div>
                            <div class="d-flex gap-3 text-muted small">
                                @if($fav->property->bedrooms)
                                    <span><i class="fas fa-bed"></i> {{ $fav->property->bedrooms }} Beds</span>
                                @endif
                                @if($fav->property->bathrooms)
                                    <span><i class="fas fa-bath"></i> {{ $fav->property->bathrooms }} Baths</span>
                                @endif
                                <span><i class="fas fa-ruler-combined"></i> {{ number_format($fav->property->area_sqft) }} sqft</span>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 pt-0">
                            <a href="{{ route('properties.show', $fav->property->slug) }}" class="btn btn-primary btn-sm w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        <div class="mt-4">
            {{ $favorites->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-heart fa-3x d-block mb-3"></i>
            <h5>No Saved Properties Yet</h5>
            <p class="text-muted">Browse properties and click the heart icon to save them here.</p>
            <a href="{{ route('properties.index') }}" class="btn btn-primary">Browse Properties</a>
        </div>
    @endif
</div>
@endsection