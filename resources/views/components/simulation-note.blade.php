@props(['compact' => false])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-gutter-xs w-fit px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container-high border border-light-outline-variant text-light-on-surface-variant']) }}>
    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">info</span>
    <span class="font-label text-label-sm">
        {{ $compact ? 'Data Contoh Simulasi' : 'Data Contoh Simulasi — bukan data institusi terverifikasi' }}
    </span>
</div>
