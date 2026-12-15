@extends('layout.header')

@section('content')
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Users</h1>
        <a class="btn btn-dark" href="{{ url('/users/create') }}" role="button">Add User</a>
    </div>

     <x-bannerupdate />
    <form class="d-flex gap-2 mb-3" role="search" method="get" action="{{ url('/users') }}">
        <input class="form-control" type="search" name="search"
            value="{{ request('search') }}" placeholder="Search" aria-label="Search">

        <select class="form-select w-auto" name="status" aria-label="Filter by status">
            <option value="">All statuses</option>
            @foreach($statuses as $status)
                <option value="{{ $status->id }}" {{ request('status') == $status->id ? 'selected' : '' }}>
                    {{ $status->display_name }}
                </option>
            @endforeach
        </select>

        <button class="btn btn-dark" type="submit">Filter</button>
        <a class="btn" href="{{ url('/users') }}">Reset</a>
    </form>
    
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th >Status</th>
                <th>Blogs</th>
                <th> </th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><x-statuscolor :status="$user->status->display_name" /></td>
                    <td>
                        <span class="badge rounded-pill bg-primary-subtle text-primary">
                            {{ $user->blogs_count }} {{ Str::plural('post', $user->blogs_count) }}
                        </span>
                    </td>
                    <td><a href="{{ url('/users/' . $user->id . '/edit') }}" class="btn btn-outline-primary">Edit</a> 
                        <button type="button"
                            class="btn btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal" 
                            data-action="{{ route('user.destroy', $user->id) }}"
                            data-title="Delete user?"
                            data-message="{{ $user->name }} will be moved to Trash. It can still be restored."
                            data-confirm-text="Delete">Delete
                        </button>
                    </td>
                </tr>
            @empty
                 <tr>
                    <td colspan="5" class="text-center text-muted py-4">No Users Found</td>
                </tr>
            @endforelse
        </tbody>
        </table>

        <style>
        .pagination {
                --bs-pagination-color: #212529;
                --bs-pagination-active-bg: #212529;
                --bs-pagination-active-border-color: #212529;
                --bs-pagination-active-color: #fff;
            }
        </style>

    <div class="d-flex justify-content-center"">
        {{ $users->links() }}
    </div>
</div>
@endsection