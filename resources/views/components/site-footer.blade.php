@props(['site' => []])

@php
    $name = $site['name'] ?? 'Universitas Islam Banjarmasin';
    $description = $site['description'] ?? '';
    $address = $site['address'] ?? 'Jl. [Alamat Kampus Placeholder], Banjarmasin, Kalimantan Selatan';
    $email = $site['email'] ?? 'info@uib-simulasi.ac.id';
    $phone = $site['phone'] ?? '(0511) 000-0000';
@endphp

<footer class="bg-light-surface-container border-t border-light-outline-variant py-section-sm">
    <div class="site-container grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
            <span class="font-headline text-title-lg text-light-on-surface">{{ $name }}</span>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">{{ $description }}</p>
            <x-simulation-note />
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <span class="font-label text-label-lg text-light-on-surface">Navigasi</span>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
                <li><a href="{{ route('portal.profile') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Profil Universitas</a></li>
                <li><a href="{{ route('portal.agenda.index') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Agenda Keagamaan</a></li>
                <li><a href="{{ route('portal.news.index') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Berita</a></li>
                <li><a href="{{ route('portal.announcements.index') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Pengumuman</a></li>
                <li><a href="{{ route('portal.programs.index') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Program Studi</a></li>
                <li><a href="{{ route('portal.facilities.index') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Fasilitas</a></li>
            </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
            <span class="font-label text-label-lg text-light-on-surface">Kontak Placeholder</span>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $address }}</p>
            <p class="font-body text-body-md text-light-on-surface-variant">Email: {{ $email }} &bull; Telp: {{ $phone }}</p>
            <a
                href="#"
                aria-disabled="true"
                title="Area admin belum tersedia pada tahap ini"
                class="min-h-[44px] inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:underline focus-ring rounded pt-gutter-xs"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span>Masuk Area Admin (Segera)</span>
            </a>
        </div>
    </div>
</footer>
