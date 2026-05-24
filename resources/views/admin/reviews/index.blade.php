@extends('layouts.admin')

@section('title', 'Review Moderation')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4"><i class="fas fa-star text-warning me-2"></i> Review Moderation</h3>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>Property</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                    <tr>
                        <td>{{ $review->user->name ?? 'N/A' }}</td>
                        <td>{{ Str::limit($review->property->title ?? 'N/A', 30) }}</td>
                        <td>
                            <div class="star-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->rating ? 'active' : '' }}"></i>
                                @endfor
                            </div>
                        </td>
                        <td>{{ Str::limit($review->comment, 60) }}</td>
                        <td>
                            <span class="badge bg-{{ $review->is_approved ? 'success' : 'warning' }}">
                                {{ $review->is_approved ? 'Approved' : 'Pending' }}
                            </span>
                        </td>
                        <td>{{ $review->created_at->format('M d, Y') }}</td>
                        <td>
                            @if(!$review->is_approved)
                                <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success" title="Approve"><i class="fas fa-check"></i></button>
                                </form>
                            @endif
                            <form action="{{ route('admin.reviews.reject', $review->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this review?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No reviews to moderate.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $reviews->links() }}</div>
</div>
@endsection
