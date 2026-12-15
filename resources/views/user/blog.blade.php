@extends('layout.header')

@section('content')
    <h1>Blogs</h1>
    <x-bannerupdate />

    <table class="table align-middle">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Title</th>
                <th scope="col">Description</th>
                <th scope="col">Author</th>
                <th scope="col">Created</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($blogs as $blog)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $blog->title }}</td>
                    <td>{{ $blog->description }}</td>
                    <td>{{ $blog->user?->name ?? 'Deleted user' }}</td>
                    <td>{{ $blog->created_at->format('M j, Y') }}</td>
                    <td> 
                        <button type="button"
                                class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmModal"
                                data-action="{{ route('blog.destroy', $blog->id) }}"
                                data-title="Delete blog?"
                                data-message="'{{ $blog->title }}' will be moved to Trash. It can still be restored."
                                data-confirm-text="Delete">
                            Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No blogs yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    
@endsection