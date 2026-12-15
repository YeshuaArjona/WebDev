@extends('layout.header')

@section('content')
<x-bannerupdate />

<div class="container" style="max-width: 900px;">
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <h1 class="h3 mb-1">{{ $blog->title }}</h1>
                <a href="{{ route('user.blog') }}" class="btn btn-dark btn-sm">Return</a>
            </div>

            <div class="small text-muted mb-3 d-flex flex-wrap align-items-center gap-2">
                <span>{{ $blog->user?->name ?? 'Deleted user' }}</span>

                @if ($blog->category)
                    <span class="badge bg-primary-subtle text-primary-emphasis">{{ $blog->category->name }}</span>
                @endif

                @foreach ($blog->tags as $tag)
                    <a href="{{ route('user.blog', ['tag' => $tag->id]) }}"
                       class="badge text-bg-info-subtle text-decoration-none">#{{ $tag->name }}</a>
                @endforeach

                <span>· {{ $blog->created_at->format('M j, Y') }}</span>
            </div>

            @if ($blog->description)
                <p class="text-muted">{{ $blog->description }}</p>
            @endif

            <div>{!! $blog->body !!}</div>
        </div>
    </div>

    <h2 class="h5" id="comments">Comments ({{ $comments->count() }})</h2>

    @forelse ($comments as $comment)
        <div class="card mb-2">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong class="small">{{ $comment->user?->name ?? 'Deleted user' }}</strong>
                        <span class="text-muted small">· {{ $comment->created_at->diffForHumans() }}</span>
                    </div>

                    <button type="button"
                            class="btn btn-link btn-sm text-danger text-decoration-none p-0"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal"
                            data-action="{{ route('comment.destroy', $comment->id) }}"
                            data-title="Delete comment?"
                            data-message="This comment will be deleted."
                            data-confirm-text="Delete">
                        Delete
                    </button>
                </div>
                <div class="small">{{ $comment->body }}</div>
            </div>
        </div>
    @empty
        <p class="text-muted small">No comments yet. Be the first to comment.</p>
    @endforelse

    <div class="card mt-3">
        <div class="card-body">
            <form method="POST" action="{{ route('comment.store', $blog->id) }}">
                @csrf

                <div class="mb-3 col-md-5">
                    <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
                        <option value="">Comment as...</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <textarea name="body" rows="3" maxlength="1000"
                              class="form-control @error('body') is-invalid @enderror"
                              placeholder="Isulat ang comment">{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark">Post comment</button>
            </form>
        </div>
    </div>

</div>
@endsection