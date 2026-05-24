@extends('layouts.app')

@section('title', 'Recently Viewed')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">
        <i class="fas fa-clock text-info me-2"></i> Recently Viewed Properties
    </h2>

    @if($properties->count() > 0)
        <div class="row g-4">
            @foreach($properties as $item)
                @if($item->property)
                <div class="col-md-4 col-sm-6">
                    <div class="card property-card h-100">
                        <img src="{{ $item->property->main_image }}" class="card-img-top"
                            alt="{{ $item->property->title }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="card-title fw-semibold">{{ $item->property->title }}</h6>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-map-marker-alt"></i> {{ Str::limit($item->property->address, 40) }}
                            </p>
                            <div class="price-tag mb-2">{{ $item->property->formatted_price }}</div>
                            <small class="text-muted">Viewed {{ $item->viewed_at->diffForHumans() }}</small>
                        </div>
                        <div class="card-footer bg-white border-0 pt-0">
                            <a href="{{ route('properties.show', $item->property->slug) }}" class="btn btn-primary btn-sm w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        <div class="mt-4">
            {{ $properties->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-eye fa-3x d-block mb-3"></i>
            <h5>No Recently Viewed Properties</h5>
            <p class="text-muted">Properties you view will appear here for easy access.</p>
            <a href="{{ route('properties.index') }}" class="btn btn-primary">Browse Properties</a>
        </div>
    @endif
</div>
@endsection
