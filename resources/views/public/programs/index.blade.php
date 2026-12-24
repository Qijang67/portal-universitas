@extends('layouts.public')

@section('title', 'Program Studi — '.$site['name'])
@section('description', 'Daftar contoh program studi pada simulasi portal (belum terverifikasi).')

@section('content')
<section class="py-section-sm sm:py-section bg-light-surface">
    <div class="site-container">
        <div class="flex flex-col gap-gutter-sm mb-gutter-lg max-w-[760px]">
            <x-badge variant="simulation" class="w-fit">Data Contoh Simulasi</x-badge>
            <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface">Program Studi</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                Daftar program studi berikut merupakan contoh untuk keperluan simulasi portal dan belum merupakan data resmi institusi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            @foreach ($programs as $program)
                <x-card variant="elevated" class="flex flex-col gap-gutter-xs">
                    <p class="font-label text-label-sm text-light-primary">{{ $program['level'] }}</p>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">{{ $program['name'] }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $program['summary'] }}</p>
                </x-card>
            @endforeach
        </div>
    </div>
</section>
@endsection
