@props([
    'sidebar' => false,
])

@php
    $namaApp = app(\App\Services\AppSettings::class)->appName();
    $logoUrl = \App\Models\PengaturanDesa::ambil()?->logo_url;
@endphp

@if ($sidebar)
    <flux:sidebar.brand :name="$namaApp" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-md">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo desa" class="size-8 object-contain">
            @else
                <div class="flex size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
                    <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
                </div>
            @endif
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="$namaApp" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-md">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo desa" class="size-8 object-contain">
            @else
                <div class="flex size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
                    <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
                </div>
            @endif
        </x-slot>
    </flux:brand>
@endif