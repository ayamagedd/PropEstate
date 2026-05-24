@extends('layouts.admin')

@section('title', 'Pending Approvals')

@section('content')
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Pending Approvals</h1>
        </div>

        @if($properties->count() > 0)
            <form action="{{ route('admin.properties.bulk-approve') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Agent</th>
                                <th>Price</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($properties as $property)
                                <tr>
                                    <td><input type="checkbox" name="property_ids[]" value="{{ $property->id }}"></td>
                                    <td>{{ $property->id }}</td>
                                    <td>{{ $property->title }}</td>
                                    <td>{{ $property->user->name }}</td>
                                    <td>${{ number_format($property->price, 2) }}</td>
                                    <td>{{ ucfirst($property->property_type) }}</td>
                                    <td>{{ $property->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" onclick="approveProperty({{ $property->id }})"
                                                class="btn btn-sm btn-success">Approve</button>
                                            <button type="button"
                                                onclick="showRejectModal({{ $property->id }}, '{{ addslashes($property->title) }}')"
                                                class="btn btn-sm btn-danger">Reject</button>
                                            <a href="{{ route('properties.show', $property->slug) }}" class="btn btn-sm btn-info"
                                                target="_blank">View</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Bulk Approve Selected</button>
            </form>

            <div class="mt-4">
                {{ $properties->links() }}
            </div>
        @else
            <div class="alert alert-success">No pending approvals! 🎉</div>
        @endif
    </div>

    <script>
        function approveProperty(id) {
            if (confirm('Approve this property?')) {
                fetch(`/admin/properties/approve/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(() => location.reload());
            }
        }

 function showRejectModal(id, title) {
    const reason = prompt(`Reject property: ${title}\nEnter rejection reason (min 10 characters):`);
    if (reason && reason.length >= 10) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/properties/reject/${id}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="rejection_notes" value="${reason.replace(/"/g, '&quot;')}">
        `;
        document.body.appendChild(form);
        form.submit();
    } else if (reason !== null) {
        alert('Please provide at least 10 characters for the rejection reason.');
    }
}

        document.getElementById('select-all')?.addEventListener('change', function () {
            document.querySelectorAll('input[name="property_ids[]"]').forEach(cb => cb.checked = this.checked);
        });
    </script>
@endsection