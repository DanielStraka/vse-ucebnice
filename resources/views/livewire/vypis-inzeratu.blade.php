<div class="p-6">
    @teleport('#filtry-inzeratu')
    <div x-data="{ otevreno: true }" class="flex flex-col gap-5 border-t border-zinc-200 pt-5 dark:border-zinc-700">

        <div class="flex min-h-6 items-center justify-between gap-2">
            <button
                type="button"
                x-on:click="otevreno = ! otevreno"
                x-bind:aria-expanded="otevreno"
                class="flex flex-1 cursor-pointer items-center gap-1.5 text-sm font-medium text-zinc-800 hover:text-zinc-500 dark:text-white dark:hover:text-zinc-300"
            >
                <flux:icon name="chevron-down" class="size-4 transition-transform" x-bind:class="otevreno ? '' : '-rotate-90'" />
                Filtry
            </button>

            @if ($this->jeFiltrovano)
                <flux:button wire:click="zrusitFiltry" size="xs" variant="ghost">Zrušit filtry</flux:button>
            @endif
        </div>


        <div x-show="otevreno" class="flex flex-col gap-5">
            {{-- Název inzerátu --}}
            <div class="flex flex-col gap-2">
                <flux:label>Název</flux:label>
                <flux:input wire:model.live.debounce.400ms="hledat" size="sm" icon="magnifying-glass" placeholder="Hledat v názvu…" />
            </div>


            <div
                class="flex flex-col gap-2"
                x-data="{
                        hledatPredmet: '',
                        odpovida(text) {
                            const dotaz = this.hledatPredmet.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
                            return text.includes(dotaz);
                        },
                    }"
            >
                <flux:label>Předměty</flux:label>
                <flux:input x-model="hledatPredmet" size="sm" placeholder="Kód nebo název předmětu…" />

                <div class="h-48 space-y-2 overflow-y-auto rounded-lg border border-zinc-200 p-2 dark:border-zinc-700">
                    @forelse ($this->nabidkaPredmetu as $predmet)
                        <label
                            wire:key="predmet-{{ $predmet->id }}"
                            data-hledat="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($predmet->kod_predmetu.' '.$predmet->nazev_predmetu)) }}"
                            x-show="odpovida($el.dataset.hledat)"
                            class="flex cursor-pointer items-start gap-2 text-sm"
                        >
                            <input type="checkbox" wire:model.live="predmety" value="{{ $predmet->kod_predmetu }}" class="mt-0.5 size-4 shrink-0 accent-zinc-800 dark:accent-white dark:[color-scheme:dark]">
                            <span>
                                    <span class="rounded bg-zinc-100 px-1 text-xs font-medium dark:bg-zinc-800">{{ $predmet->kod_predmetu }}</span>
                                    {{ $predmet->nazev_predmetu }}
                                    <span class="text-zinc-400">({{ $predmet->inzeraty_count }})</span>
                                </span>
                        </label>
                    @empty
                        <flux:text class="text-sm">Zatím žádný předmět nemá inzerát.</flux:text>
                    @endforelse
                </div>
            </div>


            <div class="flex flex-col gap-2">
                <flux:label>Cena (Kč)</flux:label>
                <div class="grid grid-cols-2 gap-2">
                    <flux:input wire:model.live.debounce.500ms="cenaOd" type="number" min="0" size="sm" placeholder="Od" />
                    <flux:input wire:model.live.debounce.500ms="cenaDo" type="number" min="0" size="sm" placeholder="Do" />
                </div>
            </div>


            <div class="flex flex-col gap-2">
                <flux:label>Stav učebnice</flux:label>
                @foreach (\App\Models\Inzerat::STAVY_UCEBNICE as $hodnota => $popisek)
                    <label class="flex cursor-pointer items-center gap-2 text-sm">
                        <input type="checkbox" wire:model.live="stavy" value="{{ $hodnota }}" class="size-4 accent-zinc-800 dark:accent-white dark:[color-scheme:dark]">
                        {{ $popisek }}
                    </label>
                @endforeach
            </div>


            <div class="flex flex-col gap-2">
                <flux:label>Zveřejněno</flux:label>
                @foreach (['vse' => 'Kdykoliv', 'dnes' => 'Dnes', 'tyden' => 'Poslední týden', 'mesic' => 'Poslední měsíc'] as $hodnota => $popisek)
                    <label class="flex cursor-pointer items-center gap-2 text-sm">
                        <input type="radio" wire:model.live="zverejneno" value="{{ $hodnota }}" class="size-4 accent-zinc-800 dark:accent-white dark:[color-scheme:dark]">
                        {{ $popisek }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>
    @endteleport

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <flux:sidebar.toggle class="lg:hidden" icon="funnel" />
            <flux:heading size="xl">Nabídka učebnic</flux:heading>
        </div>

        <div class="flex items-center gap-3">
            <flux:text class="text-sm">
                {{ trans_choice('{1} :count inzerát|[2,4] :count inzeráty|[0,*] :count inzerátů', $inzeraty->total()) }}
            </flux:text>
            <flux:select wire:model.live="razeni" size="sm" class="w-44">
                <flux:select.option value="nejnovejsi">Nejnovější</flux:select.option>
                <flux:select.option value="nejlevnejsi">Nejlevnější</flux:select.option>
                <flux:select.option value="nejdrazsi">Nejdražší</flux:select.option>
            </flux:select>
        </div>
    </div>

    <div wire:loading.class="opacity-50" class="transition-opacity">
        @if ($inzeraty->isEmpty())
            <div class="rounded-xl border border-dashed border-zinc-300 p-10 text-center dark:border-zinc-700">
                <flux:heading>{{ $this->jeFiltrovano ? 'Filtrům neodpovídá žádný inzerát.' : 'Zatím tu nejsou žádné inzeráty.' }}</flux:heading>
                @if ($this->jeFiltrovano)
                    <flux:button wire:click="zrusitFiltry" variant="ghost" class="mt-4">Zrušit filtry</flux:button>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($inzeraty as $inzerat)
                    <a
                        href="{{ route('inzeraty.show', $inzerat) }}"
                        wire:navigate
                        wire:key="inzerat-{{ $inzerat->id }}"
                        class="group flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white transition hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900"
                    >
                        <div class="aspect-[3/4] overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                            <img
                                src="{{ $inzerat->obalka ? $inzerat->obalka->url : asset('images/placeholder-ucebnice.svg') }}"
                                alt="{{ $inzerat->nazev }}"
                                loading="lazy"
                                class="size-full object-cover"
                            >
                        </div>

                        <div class="flex flex-1 flex-col gap-2 p-4">
                            <flux:heading class="truncate">{{ $inzerat->nazev }}</flux:heading>
                            <div>
                                <flux:badge size="sm">{{ $inzerat->stav_ucebnice_label }}</flux:badge>
                            </div>
                            <p class="text-lg font-semibold">{{ number_format($inzerat->cena, 0, ',', ' ') }} Kč</p>
                            <div class="mt-auto flex justify-between gap-2 border-t border-zinc-200 pt-2 text-xs text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                                <span class="truncate">{{ $inzerat->user->name }}</span>
                                <span class="shrink-0">{{ $inzerat->created_at->format('j. n. Y') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($inzeraty->hasPages())
                <div class="mt-8 flex items-center justify-between gap-4">
                    <flux:button wire:click="previousPage" x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })" :disabled="$inzeraty->onFirstPage()" size="sm" icon="chevron-left">Předchozí</flux:button>
                    <flux:text class="text-sm">Strana {{ $inzeraty->currentPage() }} z {{ $inzeraty->lastPage() }}</flux:text>
                    <flux:button wire:click="nextPage" x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })" :disabled="! $inzeraty->hasMorePages()" size="sm" icon:trailing="chevron-right">Další</flux:button>
                </div>
            @endif
        @endif
    </div>
</div>
