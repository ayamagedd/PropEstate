@extends('layouts.app')

@section('title', 'All Leads')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>My Leads</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($leads->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Buyer Name</th>
                            <th>Property</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                            <tr>
                                <td>{{ $lead->buyer_name }}</td>
                                <td>{{ \Str::limit($lead->property->title, 40) }}</td>
                                <td>${{ number_format($lead->offered_price ?? $lead->property->price, 2) }}</td>
                                <td>
                                    <select class="form-select form-select-sm" style="width: 120px;"
                                        onchange="updateStatus({{ $lead->id }}, this.value)">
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
                                    <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $leads->links() }}
        @else
            <div class="alert alert-info">No leads yet. When buyers inquire about your properties, they will appear here.</div>
        @endif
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