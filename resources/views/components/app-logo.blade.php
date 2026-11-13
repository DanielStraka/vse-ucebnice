@props([
    'sidebar' => false,
])
@php
    $nazev = new \Illuminate\Support\HtmlString(e(config('app.name')).'<span class="text-lg leading-none font-bold text-[#009FE3]">.</span>');
@endphp

@if($sidebar)
    <flux:sidebar.brand :name="$nazev" {{ $attributes }}>
        <x-slot name="logo" class="size-8 rounded-md">
            <x-app-logo-icon class="size-8" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="$nazev" {{ $attributes }}>
        <x-slot name="logo" class="size-8 rounded-md">
            <x-app-logo-icon class="size-8" />
        </x-slot>
    </flux:brand>
@endif
