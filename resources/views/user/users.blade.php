@extends('layout.header')

@section('content')
@php $editing = isset($user); @endphp

<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">{{ $editing ? 'Edit User' : 'Add User' }}</h1>
        <a href="{{ url('/users') }}" class="btn btn-dark">Return</a>
    </div>

    <form method="post" action="{{ $editing ? url('/users/' . $user->id) : url('/users') }}" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="col-12 col-md-8 mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $user->name ?? '') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-8 mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $user->email ?? '') }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-8 mb-3">
            <label class="form-label">Status <span class="text-muted small">(optional)</span></label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                <option value="" @selected(old('status', $user->status_id ?? '') == '')>No status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->id }}"
                        @selected(old('status', $user->status_id ?? '') == $status->id)>
                        {{ $status->display_name }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">
                {{ $editing ? 'Save Changes' : 'Add User' }}
            </button>
            <a class="btn btn-outline-secondary" href="{{ url('/users') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection