@extends('layout.header')

@section('content')
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Users</h1>
        <a class="btn btn-dark" href="{{ route('user.users') }}" role="button">Add User</a>
    </div>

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
            @foreach ($users as $user)
                @php
                    $status = $user->status->display_name;
                    $color = $status === 'Inactive' ? 'danger' : 'success';
                @endphp
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($status)
                            <span class="badge rounded-pill bg-{{ $color }}-subtle text-{{ $color }}-emphasis border border-{{ $color }}-subtle px-3 py-2 fw-medium">
                                {{ $status }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="badge text-bg-primary-subtle text-primary-emphasis">
                            {{ $user->blogs_count }} {{ Str::plural('post', $user->blogs_count) }}
                        </span>
                    </td>
                    <td><button type="button" href="{{ route('user.users') }}" class="btn btn-outline-primary">Edit</button> <button type="button" class="btn btn-outline-danger">Delete</button></td> 
                </tr>
            @endforeach
        </tbody>
    </table>

</div>                                                     
@endsection