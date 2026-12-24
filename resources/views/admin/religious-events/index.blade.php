@extends('layouts.admin')

@section('title', 'Kelola Agenda Kajian — '.$site['name'])
@section('activeNav', 'agenda')

@section('content')
<div x-data="{
    deleteUrl: '',
    deleteTitle: '',
    confirmDelete(url, title) { this.deleteUrl = url; this.deleteTitle = title; },
    cancelDelete() { this.deleteUrl = ''; this.deleteTitle = ''; }
}" class="flex flex-col gap-gutter-lg">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <x-badge variant="simulation">Data Contoh Simulasi</x-badge>
            <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface">Kelola Agenda Kajian</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-[720px]">
                Tambah, ubah, hapus, dan atur status publikasi agenda keagamaan. Hanya agenda berstatus <strong>published</strong> yang tampil di halaman publik.
            </p>
        </div>
        <x-button :href="route('admin.religious-events.create')" variant="primary" icon="add">Tambah Agenda</x-button>
    </div>

    <x-card variant="elevated" class="flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-xs">
            @php
                $tabs = [
                    ['value' => null, 'label' => 'Semua', 'count' => $counts['all']],
                    ['value' => 'published', 'label' => 'Published', 'count' => $counts['published']],
                    ['value' => 'draft', 'label' => 'Draft', 'count' => $counts['draft']],
                ];
            @endphp
            @foreach ($tabs as $tab)
                <a
                    href="{{ $tab['value'] ? route('admin.religious-events.index', ['status' => $tab['value']]) : route('admin.religious-events.index') }}"
                    @if($filters['status'] === $tab['value']) aria-current="page" @endif
                    class="inline-flex items-center gap-gutter-xs min-h-[44px] px-gutter-md rounded-ui font-label text-label-md focus-ring transition-colors duration-150 {{ $filters['status'] === $tab['value'] ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container-low text-light-on-surface-variant hover:text-light-primary' }}"
                >
                    <span>{{ $tab['label'] }}</span>
                    <span class="tabular-nums">({{ $tab['count'] }})</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.religious-events.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-sm items-end">
            <label class="sm:col-span-7 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Cari Agenda</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="Judul, kategori, lokasi, atau narasumber..."
                    class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant/70 focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                >
            </label>
            <label class="sm:col-span-3 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Status</span>
                <select
                    name="status"
                    class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                >
                    <option value="">Semua status</option>
                    <option value="published" @selected($filters['status'] === 'published')>Published</option>
                    <option value="draft" @selected($filters['status'] === 'draft')>Draft</option>
                </select>
            </label>
            <div class="sm:col-span-2 flex items-center gap-gutter-xs">
                <x-button type="submit" variant="primary" icon="search" class="w-full">Cari</x-button>
            </div>
        </form>
    </x-card>

    @if ($events->isEmpty())
        <x-card variant="elevated">
            <x-empty-state
                title="Tidak ada agenda yang cocok"
                description="Coba ubah kata kunci atau filter status, lalu tambahkan agenda baru bila diperlukan."
            >
                <x-slot:action>
                    <x-button :href="route('admin.religious-events.index')" variant="secondary">Reset Filter</x-button>
                </x-slot:action>
            </x-empty-state>
        </x-card>
    @else
        <div class="overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Judul Kegiatan</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Tanggal &amp; Waktu</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Kategori &amp; Lokasi</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Status</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($events as $event)
                        @php($isPublished = $event->status === 'published')
                        <tr class="hover:bg-light-surface-container-low transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface min-w-[220px]">
                                <span class="block">{{ $event->title }}</span>
                                <span class="font-body text-label-md text-light-on-surface-variant break-all">/agenda-keagamaan/{{ $event->slug }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">
                                <span class="block">{{ $event->formatted_date }}</span>
                                <span class="block text-label-md">{{ $event->formatted_time_range }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant min-w-[180px]">
                                <span class="block">{{ $event->category }}</span>
                                <span class="block text-label-md">{{ $event->location }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-md">
                                <x-badge :variant="$isPublished ? 'upcoming' : 'draft'">
                                    {{ $isPublished ? 'Published' : 'Draft' }}
                                </x-badge>
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-gutter-sm flex-wrap justify-end">
                                    <a href="{{ route('admin.religious-events.edit', $event) }}" class="inline-flex items-center min-h-[44px] font-label text-label-md text-light-primary hover:underline focus-ring rounded">Ubah</a>

                                    <form method="POST" action="{{ route('admin.religious-events.status', $event) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $isPublished ? 'draft' : 'published' }}">
                                        <button type="submit" class="inline-flex items-center min-h-[44px] font-label text-label-md focus-ring rounded {{ $isPublished ? 'text-light-secondary hover:underline' : 'text-success hover:underline' }}">
                                            {{ $isPublished ? 'Jadikan Draft' : 'Terbitkan' }}
                                        </button>
                                    </form>

                                    <button
                                        type="button"
                                        @click="confirmDelete('{{ route('admin.religious-events.destroy', $event) }}', @js($event->title))"
                                        class="inline-flex items-center min-h-[44px] font-label text-label-md text-light-error hover:underline focus-ring rounded"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div
        x-show="deleteUrl !== ''"
        x-cloak
        x-transition.opacity.duration.150ms
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-confirm-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-inverse-surface/60"
    >
        <div class="w-full max-w-[440px] rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-[28px] text-light-error shrink-0" aria-hidden="true">warning</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 id="delete-confirm-title" class="font-headline text-headline-sm text-light-on-surface">Hapus agenda ini?</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Agenda <strong x-text="deleteTitle"></strong> akan dihapus permanen dari database. Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap justify-end gap-gutter-sm">
                <x-button type="button" variant="secondary" @click="cancelDelete()">Batal</x-button>
                <form method="POST" :action="deleteUrl">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="destructive" icon="delete">Ya, Hapus</x-button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
