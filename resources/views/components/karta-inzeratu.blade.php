@props(['inzerat'])

<a
    href="{{ route('inzeraty.show', $inzerat) }}"
    wire:navigate
    {{ $attributes->class('group flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white transition hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900') }}
>
    <div class="aspect-square overflow-hidden bg-zinc-100 dark:bg-zinc-800">
        <img
            src="{{ $inzerat->obalka ? $inzerat->obalka->url : asset('images/placeholder-ucebnice.svg') }}"
            alt="{{ $inzerat->nazev }}"
            loading="lazy"
            class="size-full object-cover"
        >
    </div>

    <div class="flex flex-1 flex-col gap-1.5 p-3">
        <flux:heading class="line-clamp-2">{{ $inzerat->nazev }}</flux:heading>
        <div class="flex flex-wrap items-center justify-between gap-x-2 gap-y-1">
            <p class="font-semibold">{{ number_format($inzerat->cena, 0, ',', ' ') }} Kč</p>
            <flux:badge size="sm">{{ $inzerat->stav_ucebnice_label }}</flux:badge>
        </div>
        <div class="mt-auto flex justify-between gap-2 border-t border-zinc-200 pt-2 text-xs text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
            <span class="truncate">{{ $inzerat->user->name }}</span>
            <span class="shrink-0">{{ $inzerat->created_at->format('j. n. Y') }}</span>
        </div>
    </div>
</a>
