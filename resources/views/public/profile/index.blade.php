@extends('layouts.public')

@section('title', 'Profil &amp; Sambutan Pimpinan — '.$site['name'])
@section('description', 'Profil singkat, sambutan pimpinan, visi, dan misi Universitas Islam Banjarmasin.')

@section('content')
<section class="py-section-sm sm:py-section bg-light-surface">
    <div class="site-container flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm max-w-[760px]">
            <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface">Profil Universitas</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $site['description'] }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <x-card variant="elevated" class="lg:col-span-7 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-xs">
                    <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">format_quote</span>
                    <h2 class="font-label text-label-lg uppercase tracking-wider text-light-primary">Sambutan Pimpinan</h2>
                </div>
                <blockquote class="font-headline text-headline-sm text-light-on-surface text-pretty">
                    “{{ $leader['quote'] }}”
                </blockquote>
                @if (! empty($leader['name']) || ! empty($leader['role']))
                    <div class="flex flex-col gap-gutter-xs border-t border-light-outline-variant pt-gutter-sm">
                        @if (! empty($leader['name']))
                            <p class="font-title text-title-md text-light-on-surface">{{ $leader['name'] }}</p>
                        @endif
                        @if (! empty($leader['role']))
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $leader['role'] }}</p>
                        @endif
                    </div>
                @endif
    
            </x-card>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Visi &amp; Misi</h2>
                <x-card variant="soft" class="flex flex-col gap-gutter-xs">
                    <p class="font-label text-label-lg text-light-primary">Visi</p>
                    <p class="font-body text-body-md text-light-on-surface">{{ $visionMission['vision'] }}</p>
                </x-card>
                <x-card variant="elevated" class="flex flex-col gap-gutter-xs">
                    <p class="font-label text-label-lg text-light-primary">Misi</p>
                    <ol class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant list-decimal pl-gutter-md">
                        @foreach ($visionMission['missions'] as $mission)
                            <li>{{ $mission }}</li>
                        @endforeach
                    </ol>
                </x-card>

            </div>
        </div>
    </div>
</section>
@endsection
