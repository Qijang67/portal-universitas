<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Area Admin — '.($site['name'] ?? 'Universitas Islam Banjarmasin'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@600;700&amp;family=Commissioner:wght@400;500;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        @if (! View::hasSection('standalone'))
            <x-admin-header :site="$site" :active="$activeNav ?? ''" />
        @endif

        <main class="flex-1 py-section-sm sm:py-section">
            <div class="site-container flex flex-col gap-gutter-lg">
                @if (session('status'))
                    <div role="status" class="rounded-ui border border-light-primary/30 bg-success-container px-gutter-md py-gutter-sm font-body text-body-md text-on-success-container flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <footer class="border-t border-light-outline-variant bg-light-surface-container-low py-gutter-lg">
            <div class="site-container flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-headline text-label-lg text-light-on-surface">{{ $site['name'] ?? 'Universitas Islam Banjarmasin' }} — Area Admin</span>
                    <x-simulation-note compact />
                </div>
                <a href="{{ route('portal.home') }}" class="inline-flex items-center gap-gutter-xs min-h-[44px] font-label text-label-md text-light-primary hover:underline focus-ring rounded">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Portal Publik</span>
                </a>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
