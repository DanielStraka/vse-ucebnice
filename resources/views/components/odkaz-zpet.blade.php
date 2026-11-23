<a href="{{ $adresa }}" wire:navigate {{ $attributes->class('inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white') }}>
    <flux:icon name="arrow-left" class="size-4" />
    {{ $text }}
</a>
