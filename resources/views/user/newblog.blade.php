@extends('layout.header')

@section('content')
@php
    $editing = isset($blog);
    $selectedTags = old('tags', $editing ? $blog->tags->pluck('id')->all() : []);
@endphp

<style>
    .editor { min-height: 180px; padding: 12px; background: #fff; border: 1px solid #dee2e6;
              border-radius: 0 0 .375rem .375rem; overflow: auto; }
    .editor:focus { outline: 2px solid #86b7fe; }
    .editor-toolbar { border: 1px solid #dee2e6; border-bottom: 0; background: #f8f9fa;
                      border-radius: .375rem .375rem 0 0; padding: 6px; }
</style>

<h1>{{ $editing ? 'Edit blog' : 'Create blog' }}</h1>

<form method="POST" id="blogForm"
      action="{{ $editing ? route('blog.update', $blog->id) : route('user.storeblog') }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
                <option value="">Pumili ng author...</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                        @selected(old('user_id', $blog->user_id ?? '') == $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                <option value="">No category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $blog->category_id ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control @error('title') is-invalid @enderror"
               id="title" name="title" maxlength="255"
               value="{{ old('title', $blog->title ?? '') }}">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input type="text" class="form-control @error('description') is-invalid @enderror"
               id="description" name="description" maxlength="255"
               value="{{ old('description', $blog->description ?? '') }}">
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label d-block">Tags</label>
        @foreach ($tags as $tag)
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="tags[]"
                       id="tag{{ $tag->id }}" value="{{ $tag->id }}"
                       @checked(in_array($tag->id, $selectedTags))>
                <label class="form-check-label" for="tag{{ $tag->id }}">#{{ $tag->name }}</label>
            </div>
        @endforeach
    </div>

    <div class="mb-3">
        <label class="form-label">Body</label>

        <div class="editor-toolbar d-flex flex-wrap gap-1">
            <button type="button" class="btn btn-sm btn-outline-secondary fw-bold" data-cmd="bold">B</button>
            <button type="button" class="btn btn-sm btn-outline-secondary fst-italic" data-cmd="italic">I</button>
            <button type="button" class="btn btn-sm btn-outline-secondary text-decoration-line-through" data-cmd="strikeThrough">S</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-cmd="createLink">Link</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-cmd="formatBlock" data-value="h2">H</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-cmd="formatBlock" data-value="blockquote">&ldquo;</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-cmd="insertUnorderedList">&bull; List</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-cmd="insertOrderedList">1. List</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-cmd="undo">&#8630;</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-cmd="redo">&#8631;</button>
        </div>

        <div id="editor" class="editor" contenteditable="true"></div>
        <input type="hidden" name="body" id="body" value="{{ old('body', $blog->body ?? '') }}">

        @error('body')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-dark">
        {{ $editing ? 'Save changes' : 'Publish blog' }}
    </button>
</form>

<script>
    const editor = document.getElementById('editor');
    const hidden = document.getElementById('body');

    editor.innerHTML = hidden.value;

    document.querySelectorAll('[data-cmd]').forEach(function (btn) {
        btn.addEventListener('mousedown', function (e) { e.preventDefault(); });

        btn.addEventListener('click', function () {
            const cmd = btn.dataset.cmd;

            if (cmd === 'createLink') {
                const url = prompt('Enter the link (https://...)');
                if (!url) return;
                document.execCommand('createLink', false, url);
            } else {
                document.execCommand(cmd, false, btn.dataset.value || null);
            }
            editor.focus();
        });
    });

    document.getElementById('blogForm').addEventListener('submit', function () {
        hidden.value = editor.innerHTML;
    });
</script>
@endsection