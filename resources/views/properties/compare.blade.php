@extends('layouts.app')

@section('title', 'Compare Properties')

@section('content')
    <div class="container my-5">
        <h2 class="mb-4">Compare Properties</h2>

        @if($properties->count() >= 2)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Feature</th>
                            @foreach($properties as $property)
                                <th>{{ $property->title }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Image</strong></td>
                            @foreach($properties as $property)
                                <td>
                                    @if($property->getFirstMediaUrl('gallery'))
                                        <img src="{{ $property->getFirstMediaUrl('gallery') }}"
                                            style="width: 150px; height: 100px; object-fit: cover;" alt="{{ $property->title }}">
                                    @else
                                        <div class="bg-secondary text-white text-center p-3">No Image</div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>Price</strong></td>
                            @foreach($properties as $property)
                                <td class="text-success fw-bold">${{ number_format($property->price, 2) }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>Price per sqft</strong></td>
                            @foreach($properties as $property)
                                <td>${{ number_format($property->price / $property->area_sqft, 2) }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>Bedrooms</strong></td>
                            @foreach($properties as $property)
                                <td>{{ $property->bedrooms ?? 'N/A' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>Bathrooms</strong></td>
                            @foreach($properties as $property)
                                <td>{{ $property->bathrooms ?? 'N/A' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>Area (sqft)</strong></td>
                            @foreach($properties as $property)
                                <td>{{ number_format($property->area_sqft) }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>Property Type</strong></td>
                            @foreach($properties as $property)
                                <td>{{ ucfirst($property->property_type) }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>Year Built</strong></td>
                            @foreach($properties as $property)
                                <td>{{ $property->year_built ?? 'N/A' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>Address</strong></td>
                            @foreach($properties as $property)
                                <td>{{ Str::limit($property->address, 50) }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>Action</strong></td>
                            @foreach($properties as $property)
                                <td>
                                    <a href="{{ route('properties.show', $property->slug) }}" class="btn btn-sm btn-primary">
                                        View Details
                                    </a>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-warning">
                Please select at least 2 properties to compare.
                <a href="{{ route('properties.index') }}" class="alert-link">Browse Properties</a>
            </div>
        @endif
    </div>
@endsection