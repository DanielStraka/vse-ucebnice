<x-layouts::app :title="$inzerat->nazev">
    <div class="mx-auto max-w-6xl p-6">
        <a href="{{ route('inzeraty.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white">
            <flux:icon name="arrow-left" class="size-4" />
            Zpět na učebnice
        </a>
        <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="grid grid-cols-3 gap-4">
                    @forelse ($inzerat->fotografie->sortBy('poradi') as $foto)
                        <div class="relative aspect-square overflow-hidden rounded-xl bg-zinc-200 dark:bg-zinc-700">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <flux:icon name="photo" class="size-10 text-zinc-400" />
                            </div>
                            <img
                                src="{{ $foto->url }}"
                                alt="{{ $inzerat->nazev }}"
                                class="absolute inset-0 h-full w-full object-cover"
                                onerror="this.style.display='none'"
                            >
                        </div>
                    @empty
                        <div class="col-span-3 flex h-40 flex-col items-center justify-center gap-2 rounded-xl bg-zinc-200 dark:bg-zinc-700">
                            <flux:icon name="photo" class="size-10 text-zinc-400" />
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">Prodávající k inzerátu nepřidal fotografie.</p>
                        </div>
                    @endforelse
                </div>

                <h1 class="mt-8 text-3xl font-bold text-zinc-900 dark:text-white">{{ $inzerat->nazev }}</h1>

                <div class="mt-3">
                    <flux:badge size="sm">{{ $inzerat->stav_ucebnice_label }}</flux:badge>
                </div>

                @if ($inzerat->predmety->isNotEmpty())
                    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1">
                        @foreach ($inzerat->predmety as $predmet)

                            <a href="{{ route('inzeraty.index', ['predmety' => [$predmet->kod_predmetu]]) }}" wire:navigate class="text-sm text-zinc-500 underline underline-offset-2 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white">
                                [{{ $predmet->kod_predmetu }}]   {{ $predmet->nazev_predmetu }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <hr class="my-6 border-zinc-200 dark:border-zinc-700">

                <flux:heading size="lg">Detail inzerátu</flux:heading>
                <p class="mt-2 whitespace-pre-line text-sm text-zinc-600 dark:text-zinc-300">{{ $inzerat->popis ?: 'Prodávající k inzerátu nepřidal popis.' }}</p>

                <hr class="my-6 border-zinc-200 dark:border-zinc-700">
            </div>
            <x-kontakt-prodavajiciho :inzerat="$inzerat" />
        </div>
    </div>
</x-layouts::app>
