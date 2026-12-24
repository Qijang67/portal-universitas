@extends('layouts.admin')

@section('title', 'Dashboard Admin — '.$site['name'])
@section('activeNav', 'dashboard')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <x-badge variant="simulation">Data Contoh Simulasi</x-badge>
        <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface">Dashboard Agenda Kajian</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant max-w-[720px]">
            Ringkasan data <code class="font-mono text-light-primary">religious_events</code> dan akses cepat pengelolaan agenda keagamaan.
        </p>
    </div>
    <x-button :href="route('admin.religious-events.create')" variant="primary" icon="add">Tambah Agenda</x-button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
    @foreach ([
        ['label' => 'Total Agenda', 'value' => $stats['total'], 'icon' => 'event_note'],
        ['label' => 'Published', 'value' => $stats['published'], 'icon' => 'public'],
        ['label' => 'Draft', 'value' => $stats['draft'], 'icon' => 'edit_note'],
        ['label' => 'Mendatang (Terbit)', 'value' => $stats['upcoming'], 'icon' => 'upcoming'],
    ] as $card)
        <x-card variant="elevated" class="flex items-start justify-between gap-gutter-sm">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface-variant">{{ $card['label'] }}</span>
                <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $card['value'] }}</span>
            </div>
            <span class="inline-flex items-center justify-center w-[40px] h-[40px] rounded-ui bg-light-secondary-container text-light-primary shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined">{{ $card['icon'] }}</span>
            </span>
        </x-card>
    @endforeach
</div>

<x-card variant="elevated" class="flex flex-col gap-gutter-md">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
        <div>
            <h2 class="font-headline text-headline-sm text-light-on-surface">Agenda Terbaru</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Lima agenda dengan pembaruan terakhir.</p>
        </div>
        <x-button :href="route('admin.religious-events.index')" variant="secondary" icon="list_alt">Kelola Semua Agenda</x-button>
    </div>

    @if ($recentEvents->isEmpty())
        <x-empty-state title="Belum ada agenda" description="Tambahkan agenda kajian pertama untuk mulai mengelola jadwal kegiatan." />
    @else
        <div class="overflow-x-auto rounded-md border border-light-outline-variant">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Judul Kegiatan</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Tanggal</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Status</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($recentEvents as $event)
                        <tr class="hover:bg-light-surface-container-low transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface">{{ $event->title }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $event->formatted_date }}</td>
                            <td class="px-gutter-md py-gutter-md">
                                <x-badge :variant="$event->status === 'published' ? 'upcoming' : 'draft'">
                                    {{ $event->status === 'published' ? 'Published' : 'Draft' }}
                                </x-badge>
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                <a href="{{ route('admin.religious-events.edit', $event) }}" class="inline-flex items-center min-h-[44px] font-label text-label-md text-light-primary hover:underline focus-ring rounded">Ubah</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-card>
@endsection
