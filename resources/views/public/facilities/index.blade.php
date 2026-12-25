@extends('layouts.public')

@section('title', 'Fasilitas — '.$site['name'])
@section('description', 'Informasi fasilitas kampus Universitas Islam Banjarmasin.')

@section('content')
<section class="py-section-sm sm:py-section bg-light-surface">
    <div class="site-container">
        <div class="flex flex-col gap-gutter-sm mb-gutter-lg max-w-[760px]">
            <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface">Fasilitas Kampus</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                Sarana dan prasarana pendukung kegiatan akademik dan keagamaan di lingkungan kampus.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            @foreach ($facilities as $facility)
                <x-card variant="elevated" class="flex flex-col gap-gutter-xs">
                    <span class="material-symbols-outlined text-[32px] text-light-primary" aria-hidden="true">{{ $facility['icon'] }}</span>
                    <h2 class="font-title text-title-lg text-light-on-surface">{{ $facility['name'] }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['summary'] }}</p>
                </x-card>
            @endforeach
        </div>
    </div>
</section>
@endsection
