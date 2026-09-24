<x-layouts::app :title="__('Hlavní stránka')">
    <div class="p-6">
        <flux:heading size="xl" class="mb-6">Nabízené učebnice</flux:heading>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse ($inzeraty as $inzerat)
                <a href="{{ route('inzeraty.show', $inzerat) }}" class="block">
                <flux:card class="p-0 overflow-hidden">
                    <div class="relative h-40 w-full bg-zinc-200 dark:bg-zinc-700">
                        @if ($inzerat->obalka)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($inzerat->obalka->cesta_k_souboru) }}"
                                alt="{{ $inzerat->nazev }}"
                                class="h-40 w-full object-cover"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                        @endif
                        <div class="{{ $inzerat->obalka ? 'hidden' : 'flex' }} h-40 w-full items-center justify-center">
                            <flux:icon name="photo" class="size-10 text-zinc-400" />
                        </div>
                    </div>

                    <div class="p-4">
                        <flux:heading size="sm" class="truncate">{{ $inzerat->nazev }}</flux:heading>
                        <flux:text class="mt-1 text-lg font-bold">{{ number_format($inzerat->cena, 0, ',', ' ') }} Kč</flux:text>
                        <flux:text class="mt-1 text-sm text-zinc-500">{{ $inzerat->stav_ucebnice_label }}</flux:text>
                        <flux:text class="mt-1 text-sm text-zinc-500">Prodává: {{ $inzerat->user->name }}</flux:text>
                    </div>
                </flux:card>
                </a>
            @empty
                <flux:text>Zatím žádné inzeráty.</flux:text>
            @endforelse
        </div>
    </div>
</x-layouts::app>
