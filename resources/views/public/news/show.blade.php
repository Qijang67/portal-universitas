@extends('layouts.public')

@section('title', $item['title'].' — Berita Kampus')
@section('description', $item['excerpt'])

@section('content')
<section class="py-section-sm sm:py-section bg-light-surface">
    <div class="site-container max-w-[900px]">
        <a href="{{ route('portal.news.index') }}" class="inline-flex items-center gap-gutter-xs min-h-[44px] font-label text-label-lg text-light-primary hover:underline focus-ring rounded mb-gutter-md">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Berita</span>
        </a>

        <article class="flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-xs">
                <x-badge variant="category">{{ $item['category'] }}</x-badge>
                <span class="font-label text-label-md text-light-on-surface-variant tabular-nums">{{ \App\Support\PortalSampleData::formatDate($item['date']) }}</span>
                <x-badge variant="simulation">Data Contoh Simulasi</x-badge>
            </div>

            <h1 class="font-headline text-headline-lg-mobile sm:text-display-lg text-light-on-surface text-balance">
                {{ $item['title'] }}
            </h1>

            <img
                src="{{ $item['image'] }}"
                alt="{{ $item['image_alt'] ?? $item['title'] }}"
                class="w-full h-[220px] sm:h-[380px] object-cover rounded-lg border border-light-outline-variant"
            >

            <div class="flex flex-col gap-gutter-md font-body text-body-lg text-light-on-surface-variant">
                @foreach ($item['body'] as $paragraph)
                    <p class="text-pretty">{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                <x-simulation-note compact />
                <x-button :href="route('portal.news.index')" variant="secondary" icon="arrow_back">
                    Semua Berita
                </x-button>
            </div>
        </article>

        @if (! empty($relatedNews))
            <div class="mt-section-sm">
                <x-section-heading title="Berita Lainnya" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                    @foreach ($relatedNews as $related)
                        <x-news-card :item="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
