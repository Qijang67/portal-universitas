@props(['variant' => 'elevated'])

@php
    $variants = [
        'elevated' => 'bg-light-surface-container-lowest p-gutter-lg',
        'action' => 'bg-light-surface-container-lowest p-gutter-lg flex flex-col justify-between gap-gutter-md',
        'interactive' => 'bg-light-surface-container-lowest overflow-hidden',
        'soft' => 'bg-light-surface-container-low p-gutter-lg',
    ];

    $classes = 'rounded-md border border-light-outline-variant ' . ($variants[$variant] ?? $variants['elevated']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
