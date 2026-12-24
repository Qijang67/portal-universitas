@extends('layouts.public')

@section('title', $event['title'].' — Agenda Keagamaan')
@section('description', \Illuminate\Support\Str::limit($event['description'], 155))

@section('content')
@php
    $status = \App\Support\PortalSampleData::eventStatus($event);
@endphp

<section class="py-section-sm sm:py-section bg-light-surface">
    <div class="site-container max-w-[900px]">
        <a href="{{ route('portal.agenda.index') }}" class="inline-flex items-center gap-gutter-xs min-h-[44px] font-label text-label-lg text-light-primary hover:underline focus-ring rounded mb-gutter-md">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Agenda</span>
        </a>

        <x-card variant="elevated" class="p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-xs">
                <x-badge variant="category">{{ $event['category'] }}</x-badge>
                <x-badge :variant="$status">{{ $status === 'upcoming' ? 'Mendatang' : 'Telah Selesai' }}</x-badge>
                <x-badge variant="simulation">Data Contoh Simulasi</x-badge>
            </div>

            <h1 class="font-headline text-headline-lg-mobile sm:text-display-lg text-light-on-surface text-balance">
                {{ $event['title'] }}
            </h1>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm rounded-md bg-light-surface-container-low p-gutter-md border border-light-outline-variant">
                <div class="flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-lg text-light-primary shrink-0" aria-hidden="true">calendar_today</span>
                    <div>
                        <dt class="font-label text-label-md text-light-on-surface-variant">Tanggal</dt>
                        <dd class="font-body text-body-lg text-light-on-surface tabular-nums">{{ \App\Support\PortalSampleData::formatDate($event['event_date']) }}</dd>
                    </div>
                </div>
                <div class="flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-lg text-light-primary shrink-0" aria-hidden="true">schedule</span>
                    <div>
                        <dt class="font-label text-label-md text-light-on-surface-variant">Waktu</dt>
                        <dd class="font-body text-body-lg text-light-on-surface tabular-nums">{{ \App\Support\PortalSampleData::formatTimeRange($event) }}</dd>
                    </div>
                </div>
                <div class="flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-lg text-light-primary shrink-0" aria-hidden="true">location_on</span>
                    <div>
                        <dt class="font-label text-label-md text-light-on-surface-variant">Lokasi</dt>
                        <dd class="font-body text-body-lg text-light-on-surface">{{ $event['location'] }}</dd>
                    </div>
                </div>
                <div class="flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-lg text-light-primary shrink-0" aria-hidden="true">person</span>
                    <div>
                        <dt class="font-label text-label-md text-light-on-surface-variant">Narasumber</dt>
                        <dd class="font-body text-body-lg text-light-on-surface">{{ $event['speaker'] ?: 'Belum ditentukan' }}</dd>
                    </div>
                </div>
            </dl>

            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Deskripsi Kegiatan</h2>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $event['description'] }}</p>
            </div>

            <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant">Informasi agenda ini merupakan data contoh simulasi.</p>
                <x-button :href="route('portal.agenda.index')" variant="secondary" icon="event">
                    Lihat Agenda Lain
                </x-button>
            </div>
        </x-card>

        @if (! empty($otherEvents))
            <div class="mt-section-sm">
                <x-section-heading title="Agenda Lainnya" description="Agenda terbit lainnya pada data contoh simulasi." />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                    @foreach (array_slice($otherEvents, 0, 2) as $other)
                        <x-event-card :event="$other" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
