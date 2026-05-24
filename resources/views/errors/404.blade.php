@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="container py-5 text-center">
    <div class="mx-auto" style="max-width: 500px;">
        <i class="fas fa-map-signs fa-5x text-muted mb-4 d-block"></i>
        <h1 class="display-4 fw-bold text-dark">404</h1>
        <h2 class="fw-semibold mb-3">Page Not Found</h2>
        <p class="text-muted mb-4">
            The page you're looking for doesn't exist or has been moved.
            Let us help you find your way back.
        </p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ route('home') }}" class="btn btn-primary px-4">
                <i class="fas fa-home me-1"></i> Go Home
            </a>
            <a href="{{ route('properties.index') }}" class="btn btn-outline-primary px-4">
                <i class="fas fa-search me-1"></i> Browse Properties
            </a>
        </div>
    </div>
</div>
@endsection