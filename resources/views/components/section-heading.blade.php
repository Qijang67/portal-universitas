@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'as' => 'h2',
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md mb-gutter-lg']) }}>
    <div class="flex flex-col gap-gutter-xs max-w-[720px]">
        @if ($eyebrow)
            <p class="font-label text-label-md uppercase tracking-wider text-light-primary">{{ $eyebrow }}</p>
        @endif
        <{{ $as }} class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">{{ $title }}</{{ $as }}>
        @if ($description)
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $description }}</p>
        @endif
    </div>
    @isset($action)
        <div class="shrink-0">{{ $action }}</div>
    @endisset
</div>
