@extends('layout.header')

@section('content')
<div class="container py-3">
    <h1 class="mb-4">Trash</h1>

    <x-bannerupdate />

    @foreach ($sections as $section)
        <h5 class="fw-semibold mt-4 mb-2">{{ $section['label'] }}</h5>

        <div class="bg-white rounded border mb-4">
            @forelse ($section['items'] as $item)
                <div class="d-flex justify-content-between align-items-center px-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div>
                        <span class="fw-semibold">{{ $item['title'] }}</span>
                        <span class="text-muted small ms-1">· {{ $item['meta'] }}</span>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        {{-- 3. Restore link --}}
                        <form method="POST"
                              action="{{ route('trash.restore', [$section['type'], $item['id']]) }}"
                              class="m-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-link btn-sm text-success text-decoration-none p-0">
                                Restore
                            </button>
                        </form>

                        {{-- 4. Delete forever (opens 1.6 modal) --}}
                        <button type="button"
                                class="btn btn-link btn-sm text-danger text-decoration-none p-0"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmModal"
                                data-action="{{ route('trash.force', [$section['type'], $item['id']]) }}"
                                data-title="{{ $item['delete_title'] }}"
                                data-message="{{ $item['delete_message'] }}"
                                data-confirm-text="Delete forever">
                            Delete forever
                        </button>
                    </div>
                </div>
            @empty
                <div class="px-3 py-3 text-muted small">
                    No deleted {{ strtolower($section['label']) }}.
                </div>
            @endforelse
        </div>
    @endforeach
</div>
@endsection