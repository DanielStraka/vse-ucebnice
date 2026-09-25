@props(['pole'])

@php
    $zprava = collect((array) $pole)
        ->map(fn ($klic) => $errors->first($klic))
        ->first(fn ($text) => $text !== '');
@endphp

<p class="min-h-5 text-sm text-red-600 dark:text-red-400">{{ $zprava }}</p>
