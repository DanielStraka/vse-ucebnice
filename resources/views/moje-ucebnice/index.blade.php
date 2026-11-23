<x-layouts::app :title="__('Moje inzeráty')">
    <div class="p-6">
        <flux:heading size="xl" class="mb-6">Moje inzeráty</flux:heading>

        @if (session('status'))
            <div class="mb-6 rounded-lg bg-lime-100 px-4 py-3 text-sm text-lime-800 dark:bg-lime-900/40 dark:text-lime-300">
                {{ session('status') }}
            </div>
        @endif

        <details open class="group mb-8">
            <summary class="mb-4 flex cursor-pointer list-none items-center gap-2 [&::-webkit-details-marker]:hidden">
                <flux:icon name="chevron-down" class="size-5 -rotate-90 transition-transform group-open:rotate-0" />
                <span class="text-lg font-semibold text-zinc-900 dark:text-white">Aktivní inzeráty ({{ $aktivni->count() }})</span>
            </summary>

            @include('moje-ucebnice.tabulka', ['inzeraty' => $aktivni, 'prazdnyText' => 'Nemáš žádné aktivní inzeráty.'])
        </details>

        <details open class="group">
            <summary class="mb-4 flex cursor-pointer list-none items-center gap-2 [&::-webkit-details-marker]:hidden">
                <flux:icon name="chevron-down" class="size-5 -rotate-90 transition-transform group-open:rotate-0" />
                <span class="text-lg font-semibold text-zinc-900 dark:text-white">Prodané inzeráty ({{ $prodane->count() }})</span>
            </summary>

            @include('moje-ucebnice.tabulka', ['inzeraty' => $prodane, 'prazdnyText' => 'Zatím nemáš žádné prodané inzeráty.'])
        </details>
    </div>
</x-layouts::app>
