@extends('layouts.admin')

@section('title', ($isEdit ? 'Ubah Agenda' : 'Tambah Agenda').' — '.$site['name'])
@section('activeNav', 'agenda')

@section('content')
@php
    $dateValue = old('event_date', $event->event_date?->format('Y-m-d'));
    $startValue = old('start_time', $event->start_time ? substr((string) $event->start_time, 0, 5) : '');
    $endValue = old('end_time', $event->end_time ? substr((string) $event->end_time, 0, 5) : '');
    $fieldClass = fn (string $field): string => 'w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:ring-1 '
        . ($errors->has($field)
            ? 'border-light-error focus:border-light-error focus:ring-light-error'
            : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary');
@endphp

<div class="max-w-[880px] w-full flex flex-col gap-gutter-lg">
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.religious-events.index') }}" class="inline-flex items-center gap-gutter-xs w-fit min-h-[44px] font-label text-label-md text-light-primary hover:underline focus-ring rounded">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Agenda</span>
        </a>
        <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface">
            {{ $isEdit ? 'Ubah Agenda Kajian' : 'Tambah Agenda Kajian' }}
        </h1>
        <p class="font-body text-body-lg text-light-on-surface-variant">
            {{ $isEdit ? 'Perbarui detail agenda kegiatan keagamaan berikut.' : 'Isi detail agenda kajian atau kegiatan keagamaan baru.' }}
            Kolom bertanda * wajib diisi.
        </p>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-ui border border-light-error/40 bg-light-error-container px-gutter-md py-gutter-sm font-body text-body-md text-light-on-error-container">
            <p class="font-label text-label-lg mb-gutter-xs">Periksa kembali isian berikut:</p>
            <ul class="list-disc pl-gutter-md flex flex-col gap-gutter-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <x-card variant="elevated" class="p-gutter-lg sm:p-gutter-xl">
        <form
            method="POST"
            action="{{ $isEdit ? route('admin.religious-events.update', $event) : route('admin.religious-events.store') }}"
            class="flex flex-col gap-gutter-lg"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Judul Kegiatan *</span>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $event->title) }}"
                        maxlength="200"
                        required
                        placeholder="Contoh: Kajian Tafsir Tematik Etika Keilmuan"
                        aria-describedby="title-hint"
                        @if($errors->has('title')) aria-invalid="true" @endif
                        class="{{ $fieldClass('title') }}"
                    >
                    @error('title')
                        <span role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                    @else
                        <span id="title-hint" class="font-body text-label-md text-light-on-surface-variant">
                            {{ $isEdit ? 'Slug URL dikunci agar tautan publik yang sudah ada tidak berubah.' : 'URL detail agenda dibuat otomatis dari judul ini.' }}
                        </span>
                    @enderror
                </label>

                @if ($isEdit)
                    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">URL Detail Agenda (Terkunci)</span>
                        <div class="min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-low font-mono text-body-md text-light-on-surface-variant break-all">
                            /agenda-keagamaan/{{ $event->slug }}
                        </div>
                    </div>
                @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Kategori *</span>
                    <input
                        type="text"
                        name="category"
                        value="{{ old('category', $event->category) }}"
                        maxlength="100"
                        required
                        placeholder="Contoh: Kajian Rutin"
                        @if($errors->has('category')) aria-invalid="true" @endif
                        class="{{ $fieldClass('category') }}"
                    >
                    @error('category')
                        <span role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Narasumber (Opsional)</span>
                    <input
                        type="text"
                        name="speaker"
                        value="{{ old('speaker', $event->speaker) }}"
                        maxlength="150"
                        placeholder="Contoh: Ust. [Nama Narasumber]"
                        @if($errors->has('speaker')) aria-invalid="true" @endif
                        class="{{ $fieldClass('speaker') }}"
                    >
                    @error('speaker')
                        <span role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Tanggal Kegiatan *</span>
                    <input
                        type="date"
                        name="event_date"
                        value="{{ $dateValue }}"
                        required
                        @if($errors->has('event_date')) aria-invalid="true" @endif
                        class="{{ $fieldClass('event_date') }} tabular-nums"
                    >
                    @error('event_date')
                        <span role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                    @enderror
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Waktu Mulai *</span>
                        <input
                            type="time"
                            name="start_time"
                            value="{{ $startValue }}"
                            required
                            @if($errors->has('start_time')) aria-invalid="true" @endif
                            class="{{ $fieldClass('start_time') }} tabular-nums"
                        >
                        @error('start_time')
                            <span role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Waktu Selesai</span>
                        <input
                            type="time"
                            name="end_time"
                            value="{{ $endValue }}"
                            @if($errors->has('end_time')) aria-invalid="true" @endif
                            class="{{ $fieldClass('end_time') }} tabular-nums"
                        >
                        @error('end_time')
                            <span role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                        @else
                            <span class="font-body text-label-md text-light-on-surface-variant">Harus lebih akhir dari mulai.</span>
                        @enderror
                    </label>
                </div>

                <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Lokasi *</span>
                    <input
                        type="text"
                        name="location"
                        value="{{ old('location', $event->location) }}"
                        maxlength="200"
                        required
                        placeholder="Contoh: Masjid Kampus Al-Hikmah"
                        @if($errors->has('location')) aria-invalid="true" @endif
                        class="{{ $fieldClass('location') }}"
                    >
                    @error('location')
                        <span role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Deskripsi Kegiatan *</span>
                    <textarea
                        name="description"
                        rows="5"
                        required
                        placeholder="Jelaskan rangkuman kegiatan, peserta, dan informasi pendukung..."
                        @if($errors->has('description')) aria-invalid="true" @endif
                        class="{{ $fieldClass('description') }} min-h-[120px] resize-y"
                    >{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <span role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Status Publikasi *</span>
                    <select
                        name="status"
                        required
                        @if($errors->has('status')) aria-invalid="true" @endif
                        class="{{ $fieldClass('status') }}"
                    >
                        <option value="draft" @selected(old('status', $event->status) === 'draft')>Draft — hanya terlihat di area admin</option>
                        <option value="published" @selected(old('status', $event->status) === 'published')>Published — tampil di halaman publik</option>
                    </select>
                    @error('status')
                        <span role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                    @else
                        <span class="font-body text-label-md text-light-on-surface-variant">Anda juga dapat mengubah status cepat dari tabel daftar agenda.</span>
                    @enderror
                </label>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
                <x-button :href="route('admin.religious-events.index')" variant="secondary">Batal</x-button>
                <x-button type="submit" variant="primary" icon="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Agenda' }}</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
