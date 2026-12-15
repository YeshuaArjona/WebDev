@props(['status' => null])

@php
    $color = strtolower($status ?? '') === 'active' ? 'success' : 'secondary';
@endphp

@if($status)
    <span {{ $attributes->merge(['class' => "badge rounded-pill bg-{$color}-subtle text-{$color}-emphasis border border-{$color}-subtle px-3 py-2 fw-medium"]) }}>
        {{ $status }}
    </span>
@endif