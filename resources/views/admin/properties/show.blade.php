@extends('layouts.admin')

@section('title', 'Property Details')

@section('content')
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Property Details</h1>
            <div>
                <a href="{{ route('admin.properties') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <form action="{{ route('admin.property.destroy', $property->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this property?')">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">{{ $property->title }}</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Address:</strong> {{ $property->address }}</p>
                        <p><strong>Description:</strong></p>
                        <p>{{ $property->description }}</p>

                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center">
                                    <h6>Price</h6>
                                    <h5 class="text-success">${{ number_format($property->price, 2) }}</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center">
                                    <h6>Area</h6>
                                    <h5>{{ number_format($property->area_sqft) }} sqft</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center">
                                    <h6>Status</h6>
                                    <h5>
                                        <span
                                            class="badge bg-{{ $property->status == 'approved' ? 'success' : ($property->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($property->status) }}
                                        </span>
                                    </h5>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <h6>Property Details:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Type:</strong> {{ ucfirst($property->property_type) }}</li>
                                    <li><strong>Bedrooms:</strong> {{ $property->bedrooms ?? 'N/A' }}</li>
                                    <li><strong>Bathrooms:</strong> {{ $property->bathrooms ?? 'N/A' }}</li>
                                    <li><strong>Year Built:</strong> {{ $property->year_built ?? 'N/A' }}</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Location:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Latitude:</strong> {{ $property->latitude }}</li>
                                    <li><strong>Longitude:</strong> {{ $property->longitude }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Agent Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> {{ $property->user->name }}</p>
                        <p><strong>Email:</strong> {{ $property->user->email }}</p>
                        <p><strong>Role:</strong> {{ ucfirst($property->user->role) }}</p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Leads ({{ $property->leads->count() }})</h5>
                    </div>
                    <div class="card-body">
                        @if($property->leads->count() > 0)
                            <div class="list-group">
                                @foreach($property->leads as $lead)
                                    <div class="list-group-item">
                                        <strong>{{ $lead->buyer_name }}</strong>
                                        <br>
                                        <small>Status: {{ ucfirst($lead->status) }}</small>
                                        <br>
                                        <small>Date: {{ $lead->created_at->format('M d, Y') }}</small>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">No leads for this property.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection