@extends('layouts.admin')

@section('title', 'All Leads')

@section('content')
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Lead Management</h1>
            @if(($pendingCount ?? 0) > 0)
                <span class="badge bg-warning text-dark fs-6">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    {{ $pendingCount }} lead{{ $pendingCount === 1 ? '' : 's' }} awaiting assignment
                </span>
            @endif
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Buyer Name</th>
                        <th>Property</th>
                        <th>Agent</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leads as $lead)
                        <tr class="{{ !$lead->is_assigned ? 'table-warning' : '' }}">
                            <td>{{ $lead->id }}</td>
                            <td>{{ $lead->buyer_name }}</td>
                            <td>{{ $lead->property ? \Str::limit($lead->property->title, 30) : '—' }}</td>
                            <td>
                                @if($lead->is_assigned)
                                    {{ $lead->user?->name ?? '—' }}
                                @else
                                    <em class="text-muted">unassigned</em>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $lead->status == 'new' ? 'warning' : ($lead->status == 'closed' ? 'success' : 'info') }}">
                                    {{ ucfirst($lead->status) }}
                                </span>
                            </td>
                            <td>${{ number_format($lead->offered_price ?? optional($lead->property)->price ?? 0, 2) }}</td>
                            <td>{{ $lead->created_at->format('M d, Y') }}</td>
                            <td>
                                @if(!$lead->is_assigned && $lead->candidates->count() > 0)
                                    <form method="POST" action="{{ route('admin.lead.assign', $lead->id) }}"
                                          class="d-inline-flex align-items-center gap-1">
                                        @csrf
                                        <select name="user_id" class="form-select form-select-sm" required>
                                            <option value="">Assign to…</option>
                                            @foreach($lead->candidates as $cand)
                                                <option value="{{ $cand->id }}">
                                                    {{ $cand->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-success" title="Assign">
                                            <i class="fas fa-user-check"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.lead.show', $lead->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $leads->links() }}
        </div>
    </div>
@endsection