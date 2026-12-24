@props(['title' => 'Tidak ada agenda yang cocok', 'description' => 'Coba ubah kata kunci atau pilih filter lain.'])

<div class="rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-low p-gutter-xl flex flex-col items-center text-center gap-gutter-sm">
    <span class="material-symbols-outlined text-[40px] text-light-primary" aria-hidden="true">search_off</span>
    <p class="font-headline text-headline-sm text-light-on-surface">{{ $title }}</p>
    <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">{{ $description }}</p>
    @isset($action)
        <div class="mt-gutter-xs">{{ $action }}</div>
    @endisset
</div>
