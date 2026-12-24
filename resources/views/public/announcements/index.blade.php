@extends('layouts.public')

@section('title', 'Pengumuman — '.$site['name'])
@section('description', 'Pengumuman akademik, kemahasiswaan, dan kegiatan umum (data contoh simulasi).')

@section('content')
<section class="py-section-sm sm:py-section bg-light-surface">
    <div class="site-container max-w-[900px]">
        <div class="flex flex-col gap-gutter-sm mb-gutter-lg">
            <x-badge variant="simulation" class="w-fit">Data Contoh Simulasi</x-badge>
            <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface">Pengumuman</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-[720px]">
                Informasi penting bagi mahasiswa, dosen, dan masyarakat terkait layanan serta kegiatan kampus.
            </p>
        </div>

        <div class="flex flex-col gap-gutter-sm">
            @foreach ($announcements as $announcement)
                <x-announcement-card :item="$announcement" />
            @endforeach
        </div>
    </div>
</section>
@endsection
