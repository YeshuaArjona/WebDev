@extends('layout.header')

@section('content')
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Users</h1>
        <a class="btn btn-dark" href="{{ route('user.users') }}" role="button">Add User</a>
    </div>
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Blogs</th>
                <th> </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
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