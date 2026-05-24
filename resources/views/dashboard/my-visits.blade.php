@extends('layouts.app')

@section('title', 'My Scheduled Visits')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">
        <i class="fas fa-calendar text-primary me-2"></i> My Scheduled Visits
    </h2>

    @if($visits->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Property</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Agent Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($visits as $visit)
                        <tr>
                            <td>
                                <a href="{{ route('properties.show', $visit->property->slug ?? '') }}" class="text-decoration-none">
                                    <strong>{{ $visit->property->title ?? 'N/A' }}</strong>
                                </a>
                                <br><small class="text-muted">{{ Str::limit($visit->property->address ?? '', 40) }}</small>
                            </td>
                            <td>{{ $visit->visit_date->format('M d, Y') }}</td>
                            <td>{{ $visit->visit_time }}</td>
                            <td>
                                <span class="badge bg-{{ $visit->status == 'confirmed' ? 'success' : ($visit->status == 'cancelled' ? 'danger' : ($visit->status == 'completed' ? 'info' : 'warning')) }}">
                                    {{ ucfirst($visit->status) }}
                                </span>
                            </td>
                            <td>{{ $visit->agent_notes ?? '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $visits->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-calendar-times fa-3x d-block mb-3"></i>
            <h5>No Visits Scheduled</h5>
            <p class="text-muted">Schedule a visit from any property listing page.</p>
            <a href="{{ route('properties.index') }}" class="btn btn-primary">Browse Properties</a>
        </div>
    @endif
</div>
@endsection
