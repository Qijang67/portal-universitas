@extends('layouts.public')

@section('title', $site['name'].' — Beranda (Simulasi Portal)')
@section('description', $site['description'])

@section('content')
{{-- 1. Hero --}}
<section class="bg-light-primary text-light-on-primary overflow-hidden">
    <div class="site-container grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl py-gutter-xl lg:py-section items-center">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="w-fit inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-light-on-primary/15 font-label text-label-md">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
                <span>{{ $site['header_tagline'] }}</span>
            </span>
            <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-primary text-balance">
                {{ $site['hero_title'] }}
            </h1>
            <p class="font-body text-body-lg text-light-on-primary/90 text-pretty max-w-[640px]">
                {{ $site['hero_description'] }}
            </p>
            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <a href="{{ route('portal.agenda.index') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-[44px] px-gutter-md rounded-ui bg-light-on-primary text-light-primary font-label text-label-lg hover:bg-light-on-primary/90 focus-ring">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">event</span>
                    <span>Lihat Agenda Keagamaan</span>
                </a>
                <a href="{{ route('portal.profile') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-[44px] px-gutter-md rounded-ui border border-light-on-primary/40 text-light-on-primary font-label text-label-lg hover:bg-light-on-primary/10 focus-ring">
                    <span>Kenali Profil Kampus</span>
                </a>
            </div>
            <x-simulation-note compact class="!bg-light-on-primary/15 !text-light-on-primary !border-light-on-primary/30 mt-gutter-xs" />
        </div>
        <div class="lg:col-span-5">
            <img
                src="/images/campus-hero.jpg"
                alt="Ilustrasi lingkungan kampus (gambar contoh dari desain Stitch)"
                class="w-full h-[240px] sm:h-[320px] lg:h-[360px] object-cover rounded-lg border border-light-on-primary/20"
            >
        </div>
    </div>
</section>

{{-- 2. Modul Unggulan: Agenda Kajian & Kegiatan Keagamaan --}}
<section class="py-section bg-light-surface" aria-labelledby="home-agenda-heading">
    <div class="site-container">
        <x-section-heading
            eyebrow="Modul Unggulan"
            title="Agenda Kajian & Kegiatan Keagamaan"
            description="Jadwal kajian, halaqah, dan kegiatan keagamaan yang dapat dibaca publik. Hanya agenda berstatus terbit yang ditampilkan."
        >
            <x-slot:action>
                <x-button :href="route('portal.agenda.index')" variant="secondary" icon="arrow_forward">
                    Semua Agenda
                </x-button>
            </x-slot:action>
        </x-section-heading>

        @if ($featuredEvent)
            @php
                $featuredStatus = \App\Support\PortalSampleData::eventStatus($featuredEvent);
            @endphp
            <x-card variant="elevated" class="mb-gutter-lg border-l-4 !border-l-light-primary grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:items-center">
                <div class="lg:col-span-8 flex flex-col gap-gutter-xs">
                    <div class="flex flex-wrap items-center gap-gutter-xs">
                        <x-badge variant="category">{{ $featuredEvent['category'] }}</x-badge>
                        <x-badge :variant="$featuredStatus">{{ $featuredStatus === 'upcoming' ? 'Mendatang' : 'Telah Selesai' }}</x-badge>
                        <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Agenda Pilihan</span>
                    </div>
                    <h3 id="home-agenda-heading" class="font-headline text-headline-sm sm:text-headline-md text-light-on-surface">
                        {{ $featuredEvent['title'] }}
                    </h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        {{ \App\Support\PortalSampleData::formatDate($featuredEvent['event_date']) }} &bull;
                        {{ \App\Support\PortalSampleData::formatTimeRange($featuredEvent) }} &bull;
                        {{ $featuredEvent['location'] }}
                    </p>
                </div>
                <div class="lg:col-span-4 lg:justify-self-end">
                    <x-button :href="route('portal.agenda.show', $featuredEvent['slug'])" variant="primary" icon="arrow_forward">
                        Lihat Detail Agenda
                    </x-button>
                </div>
            </x-card>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            @foreach ($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Sambutan Pimpinan & Visi Misi --}}
<section class="py-section bg-light-surface-container-low" aria-labelledby="home-profile-heading">
    <div class="site-container grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <x-card variant="elevated" class="lg:col-span-7 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">format_quote</span>
                <p class="font-label text-label-md uppercase tracking-wider text-light-primary">Sambutan Pimpinan</p>
            </div>
            <blockquote class="font-headline text-headline-sm text-light-on-surface text-pretty">
                “{{ $leader['quote'] }}”
            </blockquote>
            <div class="flex flex-col gap-gutter-xs border-t border-light-outline-variant pt-gutter-sm">
                <p class="font-title text-title-md text-light-on-surface">{{ $leader['name'] }}</p>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $leader['role'] }}</p>
            </div>
            <x-simulation-note />
        </x-card>

        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
            <div>
                <p class="font-label text-label-md uppercase tracking-wider text-light-primary mb-gutter-xs">Visi &amp; Misi</p>
                <h2 id="home-profile-heading" class="font-headline text-headline-sm text-light-on-surface">Arah Pengembangan Institusi</h2>
            </div>
            <x-card variant="soft" class="flex flex-col gap-gutter-sm">
                <p class="font-label text-label-lg text-light-primary">Visi</p>
                <p class="font-body text-body-md text-light-on-surface">{{ $visionMission['vision'] }}</p>
            </x-card>
            <x-card variant="elevated" class="flex flex-col gap-gutter-sm">
                <p class="font-label text-label-lg text-light-primary">Misi</p>
                <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant list-disc pl-gutter-md">
                    @foreach ($visionMission['missions'] as $mission)
                        <li>{{ $mission }}</li>
                    @endforeach
                </ul>
                <x-simulation-note compact />
            </x-card>
            <x-button :href="route('portal.profile')" variant="secondary" icon="arrow_forward">
                Selengkapnya tentang Profil
            </x-button>
        </div>
    </div>
</section>

{{-- 4. Berita Terbaru & Pengumuman --}}
<section class="py-section bg-light-surface" aria-labelledby="home-news-heading">
    <div class="site-container">
        <x-section-heading
            eyebrow="Informasi Kampus"
            title="Berita Terbaru &amp; Pengumuman"
            description="Ikuti perkembangan kegiatan akademik, kemahasiswaan, dan informasi penting di lingkungan kampus."
        >
            <x-slot:action>
                <x-button :href="route('portal.news.index')" variant="secondary" icon="arrow_forward">
                    Semua Berita
                </x-button>
            </x-slot:action>
        </x-section-heading>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <h3 id="home-news-heading" class="font-headline text-headline-sm text-light-on-surface">Berita</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($news as $item)
                        <x-news-card :item="$item" />
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Pengumuman</h3>
                    <a href="{{ route('portal.announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:underline focus-ring rounded min-h-[44px]">
                        <span>Lihat Semua</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
                <div class="flex flex-col gap-gutter-sm">
                    @foreach ($announcements as $announcement)
                        <x-announcement-card :item="$announcement" />
                    @endforeach
                </div>
                <x-simulation-note compact />
            </div>
        </div>
    </div>
</section>

{{-- 5. Program Studi & Fasilitas --}}
<section class="py-section bg-light-surface-container-low" aria-labelledby="home-programs-heading">
    <div class="site-container grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
        <div class="lg:col-span-6 flex flex-col gap-gutter-md">
            <x-section-heading
                eyebrow="Contoh Program Studi"
                title="Jalur Keilmuan"
                description="Pilihan program studi pada data contoh simulasi."
            >
                <x-slot:action>
                    <x-button :href="route('portal.programs.index')" variant="secondary" icon="arrow_forward">
                        Lihat Daftar
                    </x-button>
                </x-slot:action>
            </x-section-heading>
            <div class="flex flex-col gap-gutter-sm" id="home-programs-heading">
                @foreach ($programs as $program)
                    <x-card variant="elevated" class="flex flex-col gap-gutter-xs">
                        <p class="font-label text-label-sm text-light-primary">{{ $program['level'] }}</p>
                        <h3 class="font-title text-title-lg text-light-on-surface">{{ $program['name'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $program['summary'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-6 flex flex-col gap-gutter-md">
            <x-section-heading
                eyebrow="Contoh Fasilitas"
                title="Sarana &amp; Prasarana Kampus"
                description="Gambaran fasilitas pendukung kegiatan belajar dan keagamaan."
            >
                <x-slot:action>
                    <x-button :href="route('portal.facilities.index')" variant="secondary" icon="arrow_forward">
                        Lihat Daftar
                    </x-button>
                </x-slot:action>
            </x-section-heading>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                @foreach ($facilities as $facility)
                    <x-card variant="elevated" class="flex flex-col gap-gutter-xs">
                        <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">{{ $facility['icon'] }}</span>
                        <h3 class="font-title text-title-md text-light-on-surface">{{ $facility['name'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['summary'] }}</p>
                    </x-card>
                @endforeach
            </div>
            <x-simulation-note />
        </div>
    </div>
</section>
@endsection
