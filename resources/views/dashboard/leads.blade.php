@extends('layouts.app')

@section('title', 'My Leads')

@section('content')
    <div class="container my-5">
        <h2 class="mb-4">Property Inquiries</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total Leads</h6>
                        <h3>{{ array_sum($statusCounts) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>New Leads</h6>
                        <h3>{{ $statusCounts['new'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Closed Deals</h6>
                        <h3>{{ $statusCounts['closed'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6>Conversion Rate</h6>
                        <h3>{{ $statusCounts['closed'] > 0 ? round(($statusCounts['closed'] / max(1, array_sum($statusCounts))) * 100, 1) : 0 }}%
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        @if($leads->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Buyer Name</th>
                            <th>Property</th>
                            <th>Offered Price</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                            @php $pending = !$lead->is_assigned; @endphp
                            <tr class="{{ $pending ? 'table-warning' : '' }}">
                                <td>
                                    {{ $lead->buyer_name }}
                                    @if($pending)
                                        <br><span class="badge bg-warning text-dark mt-1">
                                            <i class="fas fa-hourglass-half"></i> Awaiting admin assignment
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $lead->property ? \Str::limit($lead->property->title, 30) : '— deleted —' }}</td>
                                <td>${{ number_format($lead->offered_price ?? optional($lead->property)->price ?? 0, 2) }}</td>
                                <td>
                                    <select class="form-select form-select-sm"
                                        @if($pending) disabled title="Available once admin assigns this lead to you" @endif
                                        onchange="updateLeadStatus({{ $lead->id }}, this.value)">
                                        <option value="new" {{ $lead->status == 'new' ? 'selected' : '' }}>New</option>
                                        <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>Contacted
                                        </option>
                                        <option value="viewing" {{ $lead->status == 'viewing' ? 'selected' : '' }}>Viewing</option>
                                        <option value="negotiation" {{ $lead->status == 'negotiation' ? 'selected' : '' }}>Negotiation
                                        </option>
                                        <option value="closed" {{ $lead->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                        <option value="lost" {{ $lead->status == 'lost' ? 'selected' : '' }}>Lost</option>
                                    </select>
                                </td>
                                <td>{{ $lead->created_at->format('M d, Y') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewLead({{ $lead->id }})">View Details</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $leads->links() }}
        @else
            <div class="alert alert-info">No leads yet.</div>
        @endif
    </div>

    <script>
        function updateLeadStatus(leadId, status) {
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

        function viewLead(leadId) {
            window.location.href = `/leads/${leadId}`;
        }
    </script>
@endsection