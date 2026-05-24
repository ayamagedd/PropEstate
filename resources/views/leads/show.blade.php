@extends('layouts.app')

@section('title', 'Lead Details')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Lead Details</h2>
            <a href="{{ route('dashboard.leads') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Leads
            </a>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user"></i> Buyer Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="35%">Name:</th>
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
                                    <select class="form-select form-select-sm" style="width: auto;"
                                        onchange="updateStatus({{ $lead->id }}, this.value)">
                                        <option value="new" {{ $lead->status == 'new' ? 'selected' : '' }}>New</option>
                                        <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>
                                            Contacted</option>
                                        <option value="viewing" {{ $lead->status == 'viewing' ? 'selected' : '' }}>Viewing
                                        </option>
                                        <option value="negotiation" {{ $lead->status == 'negotiation' ? 'selected' : '' }}>
                                            Negotiation</option>
                                        <option value="closed" {{ $lead->status == 'closed' ? 'selected' : '' }}>Closed
                                        </option>
                                        <option value="lost" {{ $lead->status == 'lost' ? 'selected' : '' }}>Lost</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th>Date:</th>
                                <td>{{ $lead->created_at->format('F d, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Message:</th>
                                <td>{{ $lead->notes ?? 'No message provided' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-home"></i> Property Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="35%">Title:</th>
                                <td>{{ $lead->property->title }}</td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td>{{ $lead->property->address }}</td>
                            </tr>
                            <tr>
                                <th>Listed Price:</th>
                                <td>${{ number_format($lead->property->price, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Offered Price:</th>
                                <td>${{ number_format($lead->offered_price ?? $lead->property->price, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Property Type:</th>
                                <td>{{ ucfirst($lead->property->property_type) }}</td>
                            </tr>
                            <tr>
                                <th>Bedrooms:</th>
                                <td>{{ $lead->property->bedrooms ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Bathrooms:</th>
                                <td>{{ $lead->property->bathrooms ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Area:</th>
                                <td>{{ number_format($lead->property->area_sqft) }} sq ft</td>
                            </tr>
                        </table>
                        <a href="{{ route('properties.show', $lead->property->slug) }}" class="btn btn-info btn-sm"
                            target="_blank">
                            <i class="fas fa-eye"></i> View Property
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-tasks"></i> Related Tasks</h5>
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
                                    <th>Actions</th>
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
                                        <td>
                                            @if($task->status != 'completed')
                                                <form action="{{ route('tasks.complete', $task->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success">Complete</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No tasks associated with this lead.</p>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                        <i class="fas fa-plus"></i> Create Task
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Create Task Modal -->
    <div class="modal fade" id="createTaskModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Create Task for {{ $lead->buyer_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Task Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            <select name="priority" class="form-select">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateStatus(leadId, status) {
            fetch(`/leads/${leadId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: status })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        }
    </script>
@endsection