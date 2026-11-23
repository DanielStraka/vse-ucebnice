@props(['inzerat'])

<div {{ $attributes }}>
    <flux:card>
        <flux:text>Cena</flux:text>
        <p class="mt-1 text-3xl font-bold text-zinc-900 dark:text-white">{{ number_format($inzerat->cena, 0, ',', ' ') }} Kč</p>
    </flux:card>
</div>
