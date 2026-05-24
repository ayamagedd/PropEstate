@extends('layouts.admin')

@section('title', 'Lead Details')

@section('content')
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Lead Details</h1>
            <a href="{{ route('admin.leads') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Leads
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Assignment panel --}}
        <div class="card mb-4">
            <div class="card-header bg-{{ $lead->is_assigned ? 'success' : 'warning text-dark' }} text-white">
                <h5 class="mb-0">
                    <i class="fas fa-user-tag me-1"></i>
                    Assignment
                </h5>
            </div>
            <div class="card-body">
                @if($lead->is_assigned)
                    <p class="mb-2">
                        <strong>Assigned to:</strong> {{ $lead->user?->name ?? '—' }}
                        @if($lead->assigned_at)
                            <span class="text-muted small">on {{ $lead->assigned_at->format('M d, Y H:i') }}</span>
                        @endif
                        @if($lead->assignedBy)
                            <span class="text-muted small">by {{ $lead->assignedBy->name }}</span>
                        @endif
                    </p>
                    <details>
                        <summary class="small text-muted" style="cursor:pointer;">Reassign to a different candidate…</summary>
                        <form method="POST" action="{{ route('admin.lead.assign', $lead->id) }}"
                              class="d-flex gap-2 align-items-center mt-2" style="max-width:480px;">
                            @csrf
                            <select name="user_id" class="form-select form-select-sm" required>
                                <option value="">Pick a candidate…</option>
                                @foreach($lead->candidates as $cand)
                                    <option value="{{ $cand->id }}"
                                            {{ $cand->id === $lead->user_id ? 'disabled' : '' }}>
                                        {{ $cand->name }}{{ $cand->id === $lead->user_id ? ' (current)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-warning">Reassign</button>
                        </form>
                    </details>
                @else
                    <p class="mb-2 text-muted">
                        This lead is <strong>awaiting assignment</strong>. All candidate agents see it on their dashboard
                        read-only until you pick one.
                    </p>
                    @if($lead->candidates->count() === 0)
                        <div class="alert alert-warning mb-0">No candidate agents available for this property's area.</div>
                    @else
                        <form method="POST" action="{{ route('admin.lead.assign', $lead->id) }}"
                              class="d-flex gap-2 align-items-center" style="max-width:480px;">
                            @csrf
                            <select name="user_id" class="form-select form-select-sm" required>
                                <option value="">Choose an agent…</option>
                                @foreach($lead->candidates as $cand)
                                    <option value="{{ $cand->id }}">
                                        {{ $cand->name }} ({{ $cand->email }})
                                    </option>
                                @endforeach
                            </select>
                            <button class="btn btn-success">
                                <i class="fas fa-user-check me-1"></i> Assign
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Buyer Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Name:</th>
                                <td>{{ $lead->buyer_name }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $lead->buyer_email }}</td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td>{{ $lead->buyer_phone }}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span
                                        class="badge bg-{{ $lead->status == 'new' ? 'warning' : ($lead->status == 'closed' ? 'success' : 'info') }}">
                                        {{ ucfirst($lead->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Message:</th>
                                <td>{{ $lead->notes ?? 'No message' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Property Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Title:</th>
                                <td>{{ $lead->property?->title ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Price:</th>
                                <td>${{ number_format($lead->property?->price ?? 0, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Listing owner:</th>
                                <td>{{ $lead->property?->user?->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Location:</th>
                                <td>{{ $lead->property?->address ?? '—' }}</td>
                            </tr>
                        </table>
                        @if($lead->property)
                        <a href="{{ route('properties.show', $lead->property->slug) }}" class="btn btn-info" target="_blank">
                            <i class="fas fa-eye"></i> View Property
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Tasks</h5>
            </div>
            <div class="card-body">
                @if($lead->tasks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Priority</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lead->tasks as $task)
                                    <tr>
                                        <td>{{ $task->title }}</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">
                                                {{ ucfirst($task->priority) }}
                                            </span>
                                        </td>
                                        <td>{{ $task->due_date->format('M d, Y') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $task->status == 'completed' ? 'success' : 'warning' }}">
                                                {{ ucfirst($task->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No tasks for this lead.</p>
                @endif
            </div>
        </div>
    </div>
@endsection