@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            <i class="fas fa-tachometer-alt text-primary me-2"></i>
            Welcome, {{ auth()->user()->name }}!
        </h2>
        @if(auth()->user()->role === 'buyer' || auth()->user()->role === 'user')
            <a href="{{ route('become-agent') }}" class="btn btn-outline-primary">
                <i class="fas fa-user-tie me-1"></i> Become an Agent
            </a>
        @elseif(auth()->user()->role === 'agent')
            <a href="{{ route('properties.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Property
            </a>
        @endif
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        @if(auth()->user()->role === 'agent' || auth()->user()->is_admin)
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-home fa-2x text-primary mb-2"></i>
                        <h3 class="fw-bold mb-0">{{ $stats['properties_count'] ?? 0 }}</h3>
                        <small class="text-muted">Properties</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-2x text-success mb-2"></i>
                        <h3 class="fw-bold mb-0">{{ $stats['leads_count'] ?? 0 }}</h3>
                        <small class="text-muted">Leads</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-tasks fa-2x text-warning mb-2"></i>
                        <h3 class="fw-bold mb-0">{{ $stats['tasks_count'] ?? 0 }}</h3>
                        <small class="text-muted">Pending Tasks</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-dollar-sign fa-2x text-info mb-2"></i>
                        <h3 class="fw-bold mb-0">${{ number_format($stats['total_revenue'] ?? 0, 0) }}</h3>
                        <small class="text-muted">Revenue</small>
                    </div>
                </div>
            </div>
        @else
            <div class="col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-heart fa-2x text-danger mb-2"></i>
                        <h3 class="fw-bold mb-0">{{ $stats['favorites_count'] ?? 0 }}</h3>
                        <small class="text-muted">Saved Properties</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-check fa-2x text-primary mb-2"></i>
                        <h3 class="fw-bold mb-0">{{ $stats['visits_count'] ?? 0 }}</h3>
                        <small class="text-muted">Scheduled Visits</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-star fa-2x text-warning mb-2"></i>
                        <h3 class="fw-bold mb-0">{{ $stats['reviews_count'] ?? 0 }}</h3>
                        <small class="text-muted">Reviews Given</small>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="row g-4">
        {{-- Agent: Recent Leads --}}
        @if(isset($recent_leads) && (auth()->user()->role === 'agent' || auth()->user()->is_admin))
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-users text-primary me-2"></i>Recent Leads</h5>
                    <a href="{{ route('dashboard.leads') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @forelse($recent_leads as $lead)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong>{{ $lead->buyer_name }}</strong>
                                <br><small class="text-muted">{{ $lead->property->title ?? 'N/A' }}</small>
                            </div>
                            <span class="badge bg-{{ $lead->status == 'new' ? 'primary' : ($lead->status == 'closed' ? 'success' : 'secondary') }}">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </div>
                    @empty
                        <div class="empty-state py-4">
                            <i class="fas fa-inbox d-block"></i>
                            <p>No leads yet. Your inquiries will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        @endif

        {{-- Agent: Upcoming Tasks --}}
        @if(isset($tasks) && (auth()->user()->role === 'agent' || auth()->user()->is_admin))
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-tasks text-warning me-2"></i>Upcoming Tasks</h5>
                    <a href="{{ route('dashboard.tasks') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @forelse($tasks as $task)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong>{{ $task->title }}</strong>
                                <br><small class="text-muted">Due: {{ $task->due_date->format('M d, Y') }}</small>
                            </div>
                            <span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </div>
                    @empty
                        <div class="empty-state py-4">
                            <i class="fas fa-clipboard-list d-block"></i>
                            <p>No upcoming tasks.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        @endif

        {{-- Upcoming Visits (all roles) --}}
        @if(isset($upcomingVisits) && $upcomingVisits->count() > 0)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt text-success me-2"></i>Upcoming Visits</h5>
                </div>
                <div class="card-body">
                    @foreach($upcomingVisits as $visit)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong>{{ $visit->property->title ?? 'Property' }}</strong>
                                <br><small class="text-muted">{{ $visit->visit_date->format('M d') }} at {{ $visit->visit_time }}</small>
                            </div>
                            <span class="badge bg-{{ $visit->status == 'confirmed' ? 'success' : 'warning' }}">
                                {{ ucfirst($visit->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Recently Viewed (buyers) --}}
        @if(isset($recentlyViewed) && $recentlyViewed->count() > 0)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-clock text-info me-2"></i>Recently Viewed</h5>
                    <a href="{{ route('dashboard.recently-viewed') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @foreach($recentlyViewed as $item)
                        @if($item->property)
                        <a href="{{ route('properties.show', $item->property->slug) }}" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none text-dark">
                            <div>
                                <strong>{{ $item->property->title }}</strong>
                                <br><small class="text-muted">{{ $item->property->formatted_price }}</small>
                            </div>
                            <small class="text-muted">{{ $item->viewed_at->diffForHumans() }}</small>
                        </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection