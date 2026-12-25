@props(['site' => []])

@php
    $name = $site['name'] ?? 'Universitas Islam Banjarmasin';
    $description = $site['description'] ?? '';
@endphp

<footer class="bg-light-surface-container border-t border-light-outline-variant py-section-sm">
    <div class="site-container grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-6 flex flex-col gap-gutter-sm">
            <span class="font-headline text-title-lg text-light-on-surface">{{ $name }}</span>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">{{ $description }}</p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <span class="font-label text-label-lg text-light-on-surface">Navigasi</span>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
                <li><a href="{{ route('portal.profile') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Profil</a></li>
                <li><a href="{{ route('portal.programs.index') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Program Studi</a></li>
                <li><a href="{{ route('portal.news.index') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Berita & Pengumuman</a></li>
                <li><a href="{{ route('portal.agenda.index') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Agenda Keagamaan</a></li>
            </ul>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <span class="font-label text-label-lg text-light-on-surface">Akses</span>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
                <li><a href="{{ route('login') }}" class="inline-flex min-h-[36px] items-center hover:text-light-primary focus-ring rounded">Masuk Area Admin</a></li>
            </ul>
        </div>
    </div>

    <div class="site-container mt-gutter-lg pt-gutter-md border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-sm text-light-on-surface-variant">&copy; {{ date('Y') }} {{ $name }}.</p>
        <p class="font-body text-body-sm text-light-on-surface-variant">Portal Akademik & Kegiatan Keagamaan</p>
    </div>
</footer>
