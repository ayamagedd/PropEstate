@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">User Management</h1>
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Admin</th>
                        <th>Properties</th>
                        <th>Leads</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="{{ $user->agent_application && $user->role === 'buyer' ? 'table-warning' : '' }}">
                            <td>{{ $user->id }}</td>
                            <td>
                                {{ $user->name }}
                                @if($user->agent_application && $user->role === 'buyer')
                                    <span class="badge bg-warning text-dark ms-1">
                                        <i class="fas fa-clock"></i> Pending Application
                                    </span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'agent' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                @if($user->is_admin)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>{{ $user->properties_count ?? 0 }}</td>
                            <td>{{ $user->leads_count ?? 0 }}</td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                @if(!$user->is_admin)
                                    <form action="{{ route('admin.users.make-admin', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success"
                                            onclick="return confirm('Make this user an admin?')">
                                            <i class="fas fa-crown"></i> Make Admin
                                        </button>
                                    </form>
                                @endif

                                @if($user->role != 'agent' && !$user->is_admin)
                                    <form action="{{ route('admin.users.make-agent', $user->id) }}" method="POST"
                                        class="d-inline mt-1">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-warning"
                                            onclick="return confirm('Make this user an agent?')">
                                            <i class="fas fa-user-tie"></i> Make Agent
                                        </button>
                                    </form>
                                @endif

                                @if($user->agent_application && $user->role === 'buyer')
                                    <div class="mt-2 p-2 border border-warning rounded">
                                        <small class="d-block text-warning fw-bold mb-1">
                                            <i class="fas fa-file-alt"></i> Agent Application
                                        </small>

                                        @php
                                            $app = json_decode($user->agent_application, true);
                                        @endphp

                                        <small class="text-muted d-block">
                                            <strong>Agency:</strong> {{ $app['agency_name'] ?? 'N/A' }}<br>
                                            <strong>License:</strong> {{ $app['license_number'] ?? 'N/A' }}<br>
                                            <strong>Phone:</strong> {{ $app['phone'] ?? 'N/A' }}<br>
                                            <strong>Areas:</strong> {{ $app['coverage_areas'] ?? 'N/A' }}<br>
                                            <strong>Applied:</strong> {{ $app['applied_at'] ?? 'N/A' }}
                                        </small>

                                        <div class="mt-2">
                                            <form action="{{ route('admin.users.approve-agent', $user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Approve {{ addslashes($user->name) }} as an agent?')">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.users.reject-agent', $user->id) }}" method="POST" class="d-inline ms-1">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Reject {{ addslashes($user->name) }}\'s application?')">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif

                                @if(!$user->is_admin && auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.toggle-active', $user->id) }}" method="POST" class="d-inline mt-1">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-sm {{ isset($user->is_active) && !$user->is_active ? 'btn-success' : 'btn-secondary' }}"
                                            onclick="return confirm('{{ isset($user->is_active) && !$user->is_active ? 'Activate' : 'Suspend' }} this user?')">
                                            <i class="fas fa-{{ isset($user->is_active) && !$user->is_active ? 'user-check' : 'user-slash' }}"></i>
                                            {{ isset($user->is_active) && !$user->is_active ? 'Activate' : 'Suspend' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection