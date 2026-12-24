@extends('layouts.public')

@section('title', 'Berita Kampus — '.$site['name'])
@section('description', 'Berita aktivitas akademik, fasilitas, dan keagamaan kampus (data contoh simulasi).')

@section('content')
<section class="py-section-sm sm:py-section bg-light-surface">
    <div class="site-container">
        <div class="flex flex-col gap-gutter-sm mb-gutter-lg">
            <x-badge variant="simulation" class="w-fit">Data Contoh Simulasi</x-badge>
            <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface">Berita Kampus</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-[720px]">
                Informasi kegiatan akademik, pembaruan fasilitas, dan penguatan kehidupan keagamaan di lingkungan kampus.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            @foreach ($news as $item)
                <x-news-card :item="$item" />
            @endforeach
        </div>
    </div>
</section>
@endsection
