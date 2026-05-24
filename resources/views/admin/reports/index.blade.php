@extends('layouts.admin')

@section('title', 'Property Reports')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4"><i class="fas fa-flag text-danger me-2"></i> Property Reports</h3>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Reporter</th>
                        <th>Property</th>
                        <th>Reason</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                    <tr>
                        <td>{{ $report->user->name ?? 'N/A' }}</td>
                        <td>{{ Str::limit($report->property->title ?? 'N/A', 30) }}</td>
                        <td><span class="badge bg-secondary">{{ str_replace('_', ' ', ucfirst($report->reason)) }}</span></td>
                        <td>{{ Str::limit($report->description, 50) ?? '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $report->status == 'resolved' ? 'success' : ($report->status == 'dismissed' ? 'secondary' : ($report->status == 'reviewed' ? 'info' : 'warning')) }}">
                                {{ ucfirst($report->status) }}
                            </span>
                        </td>
                        <td>{{ $report->created_at->format('M d, Y') }}</td>
                        <td>
                            @if($report->status === 'pending')
                                <form action="{{ route('admin.reports.update', $report->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="resolved">
                                    <button class="btn btn-sm btn-success" title="Resolve"><i class="fas fa-check"></i></button>
                                </form>
                                <form action="{{ route('admin.reports.update', $report->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="dismissed">
                                    <button class="btn btn-sm btn-secondary" title="Dismiss"><i class="fas fa-ban"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No reports to review.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $reports->links() }}</div>
</div>
@endsection
