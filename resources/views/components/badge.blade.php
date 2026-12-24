@props(['variant' => 'category'])

@php
    $variants = [
        'category' => 'bg-light-secondary-container text-light-on-secondary-container',
        'upcoming' => 'bg-success-container text-on-success-container',
        'done' => 'bg-light-surface-container-high text-light-on-surface-variant border border-light-outline-variant',
        'important' => 'bg-warning-container text-on-warning-container',
        'simulation' => 'bg-light-surface-container-high text-light-on-surface-variant border border-light-outline-variant',
        'draft' => 'bg-light-error-container text-light-on-error-container',
    ];

    $classes = 'inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md '
        . ($variants[$variant] ?? $variants['category']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</span>
