@extends('layout.header')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Blogs</h1>
        <a href="{{ route('user.newblog') }}" class="btn btn-dark">New blog</a>
    </div>
    <x-bannerupdate />

    <form method="GET" action="{{ route('user.blog') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" class="form-control"
                placeholder="Search title" value="{{ request('q') }}">
        </div>

        <div class="col-md-1">
            <button type="submit" class="btn btn-dark w-100">Filter</button>
        </div>

        <div class="col-md-3">
            <select name="author" class="form-select">
                <option value="">All authors</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected(request('author') == $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        @forelse ($blogs as $blog)
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        @if ($blog->category)
                            <span class="badge bg-primary-subtle text-primary-emphasis mb-2">
                                {{ $blog->category->name }}
                            </span>
                        @endif

                        <h5 class="card-title">
                            <a href="{{ route('blog.show', $blog->id) }}" class="text-decoration-none text-dark">{{ $blog->title }}</a>
                        </h5>

                        <p class="card-text text-muted small">
                            {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                        </p>
                    </div>

                    <div class="card-footer bg-white d-flex justify-content-between align-items-center small">

                        <span class="text-muted">
                            {{ $blog->user?->name ?? 'Deleted user' }} · {{ $blog->created_at->format('M j') }}
                        </span>

                        <span>
                            <a href="{{ route('blog.edit', $blog->id) }}" class="me-2 text-decoration-none">Edit</a>

                            <button type="button"
                                    class="btn btn-link btn-sm text-danger text-decoration-none p-0 align-baseline"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteConfirmModal"
                                    data-action="{{ route('blog.destroy', $blog->id) }}"
                                    data-title="Delete blog?"
                                    data-message="'{{ $blog->title }}' will be moved to Trash. It can still be restored."
                                    data-confirm-text="Delete">
                                Delete
                            </button>
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">No blogs found.</p>
            </div>
        @endforelse
    </div>

    <style>
        .pagination {
                --bs-pagination-color: #212529;
                --bs-pagination-active-bg: #212529;
                --bs-pagination-active-border-color: #212529;
                --bs-pagination-active-color: #fff;
            }
        </style>
        
    <div class="mt-4">
        {{ $blogs->links() }}
    </div>
@endsection