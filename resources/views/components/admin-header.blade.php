@props([
    'site' => [],
    'active' => '',
])

@php
    $name = $site['name'] ?? 'Universitas Islam Banjarmasin';
    $items = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['key' => 'agenda', 'label' => 'Agenda Kajian', 'route' => 'admin.religious-events.index', 'icon' => 'event'],
    ];
@endphp

<header x-data="mobileMenu()" class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="site-container h-[68px] sm:h-[80px] flex items-center justify-between gap-gutter-sm sm:gap-gutter-md">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm min-w-0 focus-ring rounded" aria-label="{{ $name }} — Dashboard Admin">
            <span class="inline-flex items-center justify-center w-[40px] h-[40px] sm:w-[44px] sm:h-[44px] shrink-0 rounded-ui bg-light-primary text-light-on-primary" aria-hidden="true">
                <span class="material-symbols-outlined text-title-lg">admin_panel_settings</span>
            </span>
            <span class="flex flex-col min-w-0">
                <span class="font-headline text-label-lg sm:text-title-lg text-light-on-surface leading-tight break-words">{{ $name }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant leading-tight break-words">Panel Pengelolaan Agenda</span>
            </span>
        </a>

        <nav aria-label="Navigasi admin" class="hidden lg:flex items-center gap-gutter-xs">
            @foreach ($items as $item)
                @php($isActive = $active === $item['key'])
                <a
                    href="{{ route($item['route']) }}"
                    @if($isActive) aria-current="page" @endif
                    class="whitespace-nowrap inline-flex items-center gap-gutter-xs min-h-[44px] px-gutter-md rounded-ui font-label text-label-lg transition-colors duration-150 focus-ring {{ $isActive ? 'text-light-on-secondary-container bg-light-secondary-container' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' }}"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
            <a
                href="{{ route('portal.home') }}"
                class="whitespace-nowrap inline-flex items-center gap-gutter-xs min-h-[44px] px-gutter-md rounded-ui font-label text-label-lg text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low focus-ring"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                <span>Lihat Portal</span>
            </a>
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            <form method="POST" action="{{ route('admin.logout') }}" class="hidden sm:block">
                @csrf
                <x-button type="submit" variant="secondary" icon="logout">Keluar</x-button>
            </form>
            <button
                type="button"
                @click="toggle()"
                :aria-expanded="open.toString()"
                aria-controls="admin-mobile-nav"
                aria-label="Buka menu navigasi admin"
                class="lg:hidden inline-flex items-center justify-center w-[44px] h-[44px] shrink-0 rounded-ui border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface focus-ring"
            >
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <nav
        id="admin-mobile-nav"
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        aria-label="Navigasi admin mobile"
        class="lg:hidden px-page-margin-mobile py-gutter-md bg-light-surface-container-lowest border-t border-light-outline-variant flex flex-col gap-gutter-xs"
    >
        @foreach ($items as $item)
            @php($isActive = $active === $item['key'])
            <a
                href="{{ route($item['route']) }}"
                @click="close()"
                @if($isActive) aria-current="page" @endif
                class="min-h-[44px] px-gutter-md inline-flex items-center gap-gutter-xs rounded-ui font-label text-label-lg focus-ring {{ $isActive ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-surface hover:bg-light-surface-container-low' }}"
            >
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">{{ $item['icon'] }}</span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
        <a href="{{ route('portal.home') }}" @click="close()" class="min-h-[44px] px-gutter-md inline-flex items-center gap-gutter-xs rounded-ui font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-ring">
            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">public</span>
            <span>Lihat Portal</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}" class="pt-gutter-xs border-t border-light-outline-variant">
            @csrf
            <x-button type="submit" variant="secondary" icon="logout" class="w-full">Keluar</x-button>
        </form>
    </nav>
</header>
