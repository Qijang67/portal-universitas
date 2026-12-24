@props([
    'variant' => 'primary',
    'href' => null,
    'icon' => null,
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-light-primary text-light-on-primary hover:bg-light-primary-container',
        'secondary' => 'border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-secondary-container hover:text-light-on-secondary-container',
        'destructive' => 'bg-light-error text-light-on-error hover:opacity-90',
    ];

    $classes = 'inline-flex items-center justify-center gap-gutter-xs min-h-[44px] px-gutter-md rounded-ui font-label text-label-lg transition-colors duration-150 focus-ring '
        . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $icon }}</span>@endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $icon }}</span>@endif
        <span>{{ $slot }}</span>
    </button>
@endif
