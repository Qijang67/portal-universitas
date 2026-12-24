@props(['item'])

<x-card variant="elevated" class="flex flex-col gap-gutter-xs">
    <div class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant">
        <span class="tabular-nums">{{ \App\Support\PortalSampleData::formatShortDate($item['date']) }}</span>
        <span aria-hidden="true">&bull;</span>
        <span>{{ $item['category'] }}</span>
        @if (! empty($item['important']))
            <x-badge variant="important">Penting</x-badge>
        @endif
    </div>
    <h3 class="font-title text-title-md text-light-on-surface">{{ $item['title'] }}</h3>
    <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['summary'] }}</p>
</x-card>
