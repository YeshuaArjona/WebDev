@extends('layout.header')

@section('content')
    <h1>Users</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('user.store') }}" class="row g-3 align-items-end mb-4">
        @csrf

        <div class="col-md-5">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror"
                   id="name" name="name" value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            
            <label for="exampleStatus">Status</label>
            <select class="form-select mb-3" name="status" aria-label="Default select example">
                <option selected></option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}">{{$status->display_name }}</option>
                    @endforeach
            </select>

            <div class="col-md-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark">Save Changes</button>
                    <a class="btn" href="{{ url('/users') }}">Cancel</a>
                </div>
            </div>
        </div>

        
    </form>
@endsection