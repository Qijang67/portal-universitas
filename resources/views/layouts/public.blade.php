<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($site['name'] ?? 'Universitas Islam Banjarmasin').' — Portal')</title>
    <meta name="description" content="@yield('description', 'Portal Universitas Islam Banjarmasin — informasi akademik, berita kampus, pengumuman, dan agenda kegiatan keagamaan.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@600;700&amp;family=Commissioner:wght@400;500;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <x-site-header
            :site="$site"
            :navigation="\App\Support\PortalSampleData::navigation()"
            :active="$activeNav ?? ''"
        />

        <main class="flex-1">
            @yield('content')
        </main>

        <x-site-footer :site="$site" />
    </div>

    @stack('scripts')
</body>
</html>
