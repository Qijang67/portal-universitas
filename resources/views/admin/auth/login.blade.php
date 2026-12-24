@extends('layouts.admin')

@section('standalone')
@endsection

@section('title', 'Masuk Area Admin — '.$site['name'])

@section('content')
<div class="max-w-[440px] mx-auto w-full py-gutter-xl">
    <x-card variant="elevated" class="p-gutter-xl">
        <div class="flex flex-col gap-gutter-sm mb-gutter-lg">
            <span class="inline-flex items-center justify-center w-[48px] h-[48px] rounded-ui bg-light-primary text-light-on-primary" aria-hidden="true">
                <span class="material-symbols-outlined text-[26px]">admin_panel_settings</span>
            </span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">Masuk Area Admin</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Kelola agenda kajian dan kegiatan keagamaan {{ $site['name'] }}.
            </p>
            <x-simulation-note compact />
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-gutter-md rounded-ui border border-light-error/40 bg-light-error-container px-gutter-md py-gutter-sm font-body text-body-md text-light-on-error-container">
                <ul class="list-disc pl-gutter-md flex flex-col gap-gutter-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-md">
            @csrf

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Alamat Email</span>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                    @if($errors->has('email')) aria-invalid="true" aria-describedby="login-email-error" @endif
                    class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                >
                @error('email')
                    <span id="login-email-error" role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Kata Sandi</span>
                <input
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    required
                    @if($errors->has('password')) aria-invalid="true" aria-describedby="login-password-error" @endif
                    class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                >
                @error('password')
                    <span id="login-password-error" role="alert" class="font-label text-label-md text-light-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="inline-flex items-center gap-gutter-xs min-h-[44px] font-body text-body-md text-light-on-surface-variant cursor-pointer">
                <input type="checkbox" name="remember" class="w-[18px] h-[18px] accent-light-primary">
                <span>Ingat saya</span>
            </label>

            <x-button type="submit" variant="primary" icon="login" class="w-full">Masuk</x-button>
        </form>

        <div class="mt-gutter-lg pt-gutter-md border-t border-light-outline-variant flex flex-col gap-gutter-xs">
            <p class="font-body text-label-md text-light-on-surface-variant">
                Akun admin dibuat sendiri melalui perintah:
                <code class="font-mono text-light-primary">php artisan portal:create-admin</code>
            </p>
            <a href="{{ route('portal.home') }}" class="inline-flex items-center gap-gutter-xs min-h-[44px] font-label text-label-md text-light-primary hover:underline focus-ring rounded">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Portal Publik</span>
            </a>
        </div>
    </x-card>
</div>
@endsection
