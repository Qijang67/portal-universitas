@extends('layouts.public')

@section('title', 'Agenda Kajian & Kegiatan Keagamaan — '.$site['name'])
@section('description', 'Jadwal kajian dan kegiatan keagamaan yang dipublikasikan (data contoh simulasi).')

@section('content')
<section x-data="agendaFilter()" class="py-section-sm sm:py-section bg-light-surface">
    <div class="site-container">
        <div class="flex flex-col gap-gutter-sm mb-gutter-lg">
            <div class="flex items-center gap-gutter-xs">
                <x-badge variant="simulation">Data Contoh Simulasi</x-badge>
                <x-badge variant="upcoming">Hanya Agenda Terbit</x-badge>
            </div>
            <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface text-balance">
                Agenda Kajian &amp; Kegiatan Keagamaan
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-[720px]">
                Temukan jadwal kajian tematik, halaqah, dan kegiatan keagamaan yang terbuka untuk sivitas akademika dan masyarakat. Seluruh entri berikut adalah data contoh simulasi.
            </p>
        </div>

        {{-- Filter toolbar --}}
        <x-card variant="elevated" class="mb-gutter-lg p-gutter-md sm:p-gutter-lg">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm md:items-end">
                <div class="md:col-span-6 flex flex-col gap-gutter-xs">
                    <label for="agenda-search" class="font-label text-label-md text-light-on-surface-variant">Cari Agenda</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-gutter-sm top-1/2 -translate-y-1/2 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                        <input
                            id="agenda-search"
                            type="search"
                            x-model="query"
                            placeholder="Cari judul, lokasi, narasumber..."
                            class="w-full min-h-[44px] pl-[44px] pr-gutter-md rounded-ui border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md placeholder:text-light-outline focus-ring"
                        >
                    </div>
                </div>

                <div class="md:col-span-3 flex flex-col gap-gutter-xs">
                    <label for="agenda-category" class="font-label text-label-md text-light-on-surface-variant">Kategori</label>
                    <select
                        id="agenda-category"
                        x-model="category"
                        class="w-full min-h-[44px] px-gutter-sm rounded-ui border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus-ring"
                    >
                        <option value="all">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3 flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface-variant">Status</span>
                    <div class="flex items-center gap-gutter-xs" role="group" aria-label="Filter status agenda">
                        <button type="button" @click="status = 'all'" :aria-pressed="(status === 'all').toString()" class="flex-1 min-h-[44px] px-gutter-sm rounded-ui border font-label text-label-md transition-colors focus-ring" :class="status === 'all' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest text-light-on-surface-variant border-light-outline-variant'">
                            Semua
                        </button>
                        <button type="button" @click="status = 'upcoming'" :aria-pressed="(status === 'upcoming').toString()" class="flex-1 min-h-[44px] px-gutter-sm rounded-ui border font-label text-label-md transition-colors focus-ring" :class="status === 'upcoming' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest text-light-on-surface-variant border-light-outline-variant'">
                            Mendatang
                        </button>
                        <button type="button" @click="status = 'done'" :aria-pressed="(status === 'done').toString()" class="flex-1 min-h-[44px] px-gutter-sm rounded-ui border font-label text-label-md transition-colors focus-ring" :class="status === 'done' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest text-light-on-surface-variant border-light-outline-variant'">
                            Selesai
                        </button>
                    </div>
                </div>
            </div>
        </x-card>

        <p class="font-label text-label-md text-light-on-surface-variant mb-gutter-md" aria-live="polite">
            Menampilkan <span x-text="visibleCount" class="font-semibold tabular-nums text-light-on-surface">{{ count($events) }}</span> dari {{ count($events) }} agenda terbit
        </p>

        <div x-ref="items" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            @foreach ($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>

        <div x-show="visibleCount === 0" x-cloak class="mt-gutter-md">
            <x-empty-state>
                <x-slot:action>
                    <x-button @click="reset()" variant="secondary" icon="restart_alt">
                        Reset Filter
                    </x-button>
                </x-slot:action>
            </x-empty-state>
        </div>
    </div>
</section>
@endsection
