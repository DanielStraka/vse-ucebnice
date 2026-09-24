<x-layouts::app :title="__('Hlavní stránka')">
    <div class="p-6">
        <flux:heading size="xl" class="mb-6">Nabízené učebnice</flux:heading>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-6 lg:grid-cols-4 2xl:grid-cols-5">
            @forelse ($inzeraty as $inzerat)
                <a href="{{ route('inzeraty.show', $inzerat) }}" class="block">
                <flux:card class="h-full overflow-hidden p-0 transition-shadow hover:shadow-md">
                    <div class="relative aspect-[5/5] w-full bg-zinc-200 dark:bg-zinc-700">
                        @if ($inzerat->obalka)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($inzerat->obalka->cesta_k_souboru) }}"  alt="{{ $inzerat->nazev }}"  class="absolute inset-0 h-full w-full object-cover"  onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        @endif
                        <div class="{{ $inzerat->obalka ? 'hidden' : 'flex' }} absolute inset-0 items-center justify-center">
                            <flux:icon name="photo" class="size-10 text-zinc-400" />
                        </div>
                    </div>

                    <div class="p-4">
                        <flux:heading size="sm" class="truncate">{{ $inzerat->nazev }}</flux:heading>
                        <flux:text class="mt-1 text-lg font-bold">{{ number_format($inzerat->cena, 0, ',', ' ') }} Kč</flux:text>
                        <flux:text class="mt-1 text-sm text-zinc-500">{{ $inzerat->stav_ucebnice_label }}</flux:text>
                        <flux:text class="mt-1 truncate text-sm text-zinc-500">Prodává: {{ $inzerat->user->name }}</flux:text>
                    </div>
                </flux:card>
                </a>
            @empty
                <flux:text class="col-span-full">Zatím žádné inzeráty.</flux:text>
            @endforelse
        </div>
    </div>
</x-layouts::app>
