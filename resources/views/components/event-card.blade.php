@props(['event', 'showDetailsLink' => true])

@php
    $status = \App\Support\PortalSampleData::eventStatus($event);
    $statusLabel = $status === 'upcoming' ? 'Mendatang' : 'Telah Selesai';
    $date = \App\Support\PortalSampleData::formatDate($event['event_date']);
    $time = \App\Support\PortalSampleData::formatTimeRange($event);
@endphp

<x-card :variant="$status === 'upcoming' ? 'elevated' : 'soft'" data-agenda-item data-status="{{ $status }}" data-category="{{ $event['category'] }}">
    <div class="flex flex-wrap items-center gap-gutter-xs mb-gutter-sm">
        <x-badge variant="category">{{ $event['category'] }}</x-badge>
        <x-badge :variant="$status">{{ $statusLabel }}</x-badge>
    </div>

    <h3 class="font-headline text-headline-sm text-light-on-surface mb-gutter-md">
        {{ $event['title'] }}
    </h3>

    <dl class="grid grid-cols-1 gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
        <div class="flex items-start gap-gutter-xs">
            <dt class="sr-only">Tanggal</dt>
            <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">calendar_today</span>
            <dd class="tabular-nums">{{ $date }}</dd>
        </div>
        <div class="flex items-start gap-gutter-xs">
            <dt class="sr-only">Waktu</dt>
            <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">schedule</span>
            <dd class="tabular-nums">{{ $time }}</dd>
        </div>
        <div class="flex items-start gap-gutter-xs">
            <dt class="sr-only">Lokasi</dt>
            <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">location_on</span>
            <dd>{{ $event['location'] }}</dd>
        </div>
        @if (! empty($event['speaker']))
            <div class="flex items-start gap-gutter-xs">
                <dt class="sr-only">Narasumber</dt>
                <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">person</span>
                <dd>{{ $event['speaker'] }}</dd>
            </div>
        @endif
    </dl>

    @if ($showDetailsLink)
        <div class="mt-gutter-md pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('portal.agenda.show', $event['slug']) }}" class="inline-flex items-center gap-gutter-xs min-h-[44px] font-label text-label-lg text-light-primary hover:underline focus-ring rounded">
                <span>Lihat Detail Agenda</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    @endif
</x-card>
