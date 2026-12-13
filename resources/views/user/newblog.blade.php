@extends('layout.header')

@section('content')
    <h1>Create blog</h1>

    <form method="POST" action="{{ route('user.storeblog') }}">
        @csrf

        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select class="form-select @error('user_id') is-invalid @enderror"
                    id="user_id" name="user_id">
                <option value="">Pumili ng author...</option>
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
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror"
                   id="title" name="title" value="{{ old('title') }}">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control @error('description') is-invalid @enderror"
                   id="description" name="description" value="{{ old('description') }}">
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            <textarea class="form-control @error('body') is-invalid @enderror"
                      id="body" name="body" rows="3"
                      placeholder="Isulat dito ang content ng blog...">{{ old('body') }}</textarea>
            @error('body')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark">Publish blog</button>
    </form>
@endsection