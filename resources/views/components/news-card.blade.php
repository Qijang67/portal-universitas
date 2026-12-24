@props(['item', 'showDetailsLink' => true])

<x-card variant="interactive">
    <img
        src="{{ $item['image'] }}"
        alt="{{ $item['image_alt'] ?? $item['title'] }}"
        loading="lazy"
        class="w-full h-[200px] sm:h-[220px] object-cover"
    >
    <div class="p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-xs">
        <div class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant">
            <x-badge variant="category">{{ $item['category'] }}</x-badge>
            <span class="tabular-nums">{{ \App\Support\PortalSampleData::formatShortDate($item['date']) }}</span>
        </div>
        <h3 class="font-headline text-headline-sm text-light-on-surface">
            {{ $item['title'] }}
        </h3>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['excerpt'] }}</p>
        @if ($showDetailsLink)
            <a href="{{ route('portal.news.show', $item['slug']) }}" class="inline-flex items-center gap-gutter-xs min-h-[44px] mt-gutter-xs font-label text-label-lg text-light-primary hover:underline focus-ring rounded w-fit">
                <span>Baca Selengkapnya</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        @endif
    </div>
</x-card>
