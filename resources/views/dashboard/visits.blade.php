@extends('layouts.app')

@section('title', 'Manage Visits')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">
        <i class="fas fa-calendar-check text-success me-2"></i> Visit Management
    </h2>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <h3 class="fw-bold text-warning mb-0">{{ $stats['pending'] }}</h3>
                <small class="text-muted">Pending</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <h3 class="fw-bold text-success mb-0">{{ $stats['confirmed'] }}</h3>
                <small class="text-muted">Confirmed</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <h3 class="fw-bold text-primary mb-0">{{ $stats['upcoming'] }}</h3>
                <small class="text-muted">Upcoming</small>
            </div>
        </div>
    </div>

    @if($visits->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Visitor</th>
                            <th>Property</th>
                            <th>Date / Time</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($visits as $visit)
                        <tr>
                            <td>
                                <strong>{{ $visit->user->name ?? 'N/A' }}</strong>
                                <br><small class="text-muted">{{ $visit->user->email ?? '' }}</small>
                            </td>
                            <td>{{ $visit->property->title ?? 'N/A' }}</td>
                            <td>{{ $visit->visit_date->format('M d, Y') }} at {{ $visit->visit_time }}</td>
                            <td>
                                <span class="badge bg-{{ $visit->status == 'confirmed' ? 'success' : ($visit->status == 'cancelled' ? 'danger' : ($visit->status == 'completed' ? 'info' : 'warning')) }}">
                                    {{ ucfirst($visit->status) }}
                                </span>
                            </td>
                            <td>{{ Str::limit($visit->notes, 50) ?? '—' }}</td>
                            <td>
                                @if($visit->status === 'pending')
                                    <form action="{{ route('visits.update-status', $visit->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button class="btn btn-sm btn-success" title="Confirm"><i class="fas fa-check"></i></button>
                                    </form>
                                    <form action="{{ route('visits.update-status', $visit->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="btn btn-sm btn-danger" title="Cancel"><i class="fas fa-times"></i></button>
                                    </form>
                                @elseif($visit->status === 'confirmed')
                                    <form action="{{ route('visits.update-status', $visit->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="status" value="completed">
                                        <button class="btn btn-sm btn-info" title="Mark Complete"><i class="fas fa-flag-checkered"></i></button>
                                    </form>
                                @endif
                            </td>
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
            <h5>No Visit Requests</h5>
            <p class="text-muted">Visitors will be able to schedule viewings from your property pages.</p>
        </div>
    @endif
</div>
@endsection
