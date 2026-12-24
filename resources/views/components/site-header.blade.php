@props([
    'site' => [],
    'navigation' => [],
    'active' => '',
])

@php
    $name = $site['name'] ?? 'Universitas Islam Banjarmasin';
    $tagline = $site['header_tagline'] ?? 'Simulasi Portal Akademik & Kegiatan Keagamaan';
@endphp

<header x-data="mobileMenu()" class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="site-container h-[68px] sm:h-[80px] flex items-center justify-between gap-gutter-sm sm:gap-gutter-md">
        <a href="{{ route('portal.home') }}" class="flex items-center gap-gutter-sm min-w-0 focus-ring rounded" aria-label="{{ $name }} — Beranda">
            <span class="inline-flex items-center justify-center w-[40px] h-[40px] sm:w-[44px] sm:h-[44px] shrink-0 rounded-ui bg-light-primary text-light-on-primary" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3L4 8v11h16V8l-8-5z"></path>
                    <path d="M9 19v-6a3 3 0 0 1 6 0v6"></path>
                </svg>
            </span>
            <span class="flex flex-col min-w-0">
                <span class="font-headline text-label-lg sm:text-title-lg text-light-on-surface leading-tight break-words">{{ $name }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant leading-tight break-words">{{ $tagline }}</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-xs">
            @foreach ($navigation as $item)
                @php($isActive = $active === $item['key'])
                <a
                    href="{{ route($item['route']) }}"
                    @if($isActive) aria-current="page" @endif
                    class="whitespace-nowrap inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-ui font-label text-label-lg transition-colors duration-150 focus-ring {{ $isActive ? 'text-light-on-secondary-container bg-light-secondary-container' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' }}"
                >
                    @if(! empty($item['icon']))
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                    @endif
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            <div class="hidden sm:flex items-center pl-gutter-sm border-l border-light-outline-variant">
                <x-button :href="route('portal.agenda.index')" icon="calendar_month" variant="primary">
                    Lihat Agenda
                </x-button>
            </div>
            <button
                type="button"
                @click="toggle()"
                :aria-expanded="open.toString()"
                aria-controls="portal-mobile-nav"
                aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-[44px] h-[44px] shrink-0 rounded-ui border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface focus-ring"
            >
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <nav
        id="portal-mobile-nav"
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        aria-label="Navigasi mobile"
        class="lg:hidden px-page-margin-mobile py-gutter-md bg-light-surface-container-lowest border-t border-light-outline-variant flex flex-col gap-gutter-xs"
    >
        @foreach ($navigation as $item)
            @php($isActive = $active === $item['key'])
            <a
                href="{{ route($item['route']) }}"
                @click="close()"
                @if($isActive) aria-current="page" @endif
                class="min-h-[44px] px-gutter-md inline-flex items-center gap-gutter-xs rounded-ui font-label text-label-lg focus-ring {{ $isActive ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-surface hover:bg-light-surface-container-low' }}"
            >
                @if(! empty($item['icon']))
                    <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">{{ $item['icon'] }}</span>
                @endif
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
        <a
            href="{{ route('portal.facilities.index') }}"
            @click="close()"
            class="min-h-[44px] px-gutter-md inline-flex items-center rounded-ui font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-ring"
        >
            Fasilitas
        </a>
    </nav>
</header>
