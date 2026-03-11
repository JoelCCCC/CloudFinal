@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">User Management</h5>
            {{-- Filter Form --}}
            <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search users..." value="{{ request('search') }}">
                <select name="status" class="form-select" style="width: 150px;">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #696cff; color: #fff;">
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registration Date</th>
                        <th>Last Login</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->formatted_id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                {{ $user->last_login_at ? $user->last_login_at->format('M d, Y') : 'N/A' }}
                            </td>
                            <td>
                                @if ($user->status == 'Active')
                                    <span class="badge rounded-pill bg-success-light text-success">ACTIVE</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-light text-secondary">INACTIVE</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="card-footer">
            {{-- Important: withQueryString() keeps search/filter params when changing pages --}}
            {{ $users->withQueryString()->links() }}
        </div>
        @endif
    </div>

    {{-- Add some light-colored badge styles for better appearance --}}
    <style>
        .bg-success-light { background-color: #e6f7f0; }
        .text-success { color: #198754 !important; }
        .bg-secondary-light { background-color: #f8f9fa; }
        .text-secondary { color: #6c757d !important; }
    </style>
@endsection