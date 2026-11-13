<div class="p-6">
    <div class="mb-6">
        <flux:heading size="xl" level="1">Filtrovat</flux:heading>
    </div>

    @php
        $pocetDalsichFiltru = count($stavy)
            + (filled($cenaOd) ? 1 : 0)
            + (filled($cenaDo) ? 1 : 0)
            + ($zverejneno !== 'vse' ? 1 : 0);
    @endphp

    <flux:card size="sm" x-data="{ dalsiFiltry: false }" class="mb-4 space-y-4">
        <div class="grid gap-3 md:grid-cols-[2fr_1.5fr_auto]">
            <div
                class="relative"
                x-data="{
                    hledatPredmet: '',
                    nabidka: false,
                    odpovida(text) {
                        const dotaz = this.hledatPredmet.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
                        return text.includes(dotaz);
                    },
                }"
                x-on:click.outside="nabidka = false"
                x-on:keydown.escape="nabidka = false"
            >
                <flux:input
                    x-model="hledatPredmet"
                    x-on:focus="nabidka = true"
                    icon="hashtag"
                    placeholder="Kód nebo název předmětu"
                    aria-label="Předmět"
                />

                <div
                    x-show="nabidka"
                    x-cloak
                    class="absolute inset-x-0 top-full z-20 mt-1 max-h-72 space-y-1 overflow-y-auto rounded-lg border border-zinc-200 bg-white p-2 shadow-lg dark:border-zinc-700 dark:bg-zinc-900"
                >
                    @forelse ($this->nabidkaPredmetu as $predmet)
                        <label
                            wire:key="predmet-{{ $predmet->id }}"
                            data-hledat="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($predmet->kod_predmetu.' '.$predmet->nazev_predmetu)) }}"
                            x-show="odpovida($el.dataset.hledat)"
                            class="flex cursor-pointer items-start gap-2 rounded-md px-2 py-1.5 text-sm hover:bg-zinc-800/5 dark:hover:bg-white/10"
                        >
                            <input type="checkbox" wire:model.live="predmety" value="{{ $predmet->kod_predmetu }}" class="mt-0.5 size-4 shrink-0 accent-zinc-800 dark:accent-white dark:[color-scheme:dark]">
                            <span>
                                <span class="rounded bg-zinc-100 px-1 text-xs font-medium dark:bg-zinc-800">{{ $predmet->kod_predmetu }}</span>
                                {{ $predmet->nazev_predmetu }}
                                <span class="text-zinc-400">({{ $predmet->inzeraty_count }})</span>
                            </span>
                        </label>
                    @empty
                        <flux:text class="px-2 py-1.5">Zatím žádný předmět nemá inzerát.</flux:text>
                    @endforelse
                </div>
            </div>

            <flux:input
                wire:model.live.debounce.400ms="hledat"
                icon="magnifying-glass"
                placeholder="Hledat v názvu inzerátu"
                aria-label="Název inzerátu"
            />

            <flux:button
                x-on:click="dalsiFiltry = ! dalsiFiltry"
                x-bind:aria-expanded="dalsiFiltry"
                aria-controls="dalsi-filtry"
            >
                <flux:icon.adjustments-horizontal class="size-4" />
                <span x-text="dalsiFiltry ? 'Skrýt filtry' : 'Další filtry'">Další filtry</span>
                @if ($pocetDalsichFiltru > 0)
                    <flux:badge size="sm" color="sky">{{ $pocetDalsichFiltru }}</flux:badge>
                @endif
                <flux:icon.chevron-down class="size-4 transition-transform" x-bind:class="dalsiFiltry && 'rotate-180'" />
            </flux:button>
        </div>

        <div id="dalsi-filtry" x-show="dalsiFiltry" x-cloak class="space-y-4 border-t border-zinc-800/10 pt-4 dark:border-white/10">
            <div class="grid gap-6 md:grid-cols-3">
                <flux:checkbox.group wire:model.live="stavy" label="Stav učebnice" variant="pills">
                    @foreach (\App\Models\Inzerat::STAVY_UCEBNICE as $hodnota => $popisek)
                        <flux:checkbox :value="$hodnota" :label="$popisek" />
                    @endforeach
                </flux:checkbox.group>

                <flux:field>
                    <flux:label>Cena (Kč)</flux:label>
                    <div class="flex items-center gap-2">
                        <flux:input wire:model.live.debounce.500ms="cenaOd" type="number" min="0" placeholder="Od" aria-label="Cena od" />
                        <flux:text>až</flux:text>
                        <flux:input wire:model.live.debounce.500ms="cenaDo" type="number" min="0" placeholder="Do" aria-label="Cena do" />
                    </div>
                </flux:field>

                <flux:radio.group wire:model.live="zverejneno" label="Přidáno" variant="pills">
                    <flux:radio value="vse" label="Kdykoli" />
                    <flux:radio value="dnes" label="Dnes" />
                    <flux:radio value="tyden" label="Týden" />
                    <flux:radio value="mesic" label="Měsíc" />
                </flux:radio.group>
            </div>

        </div>
    </flux:card>

    @if ($this->jeFiltrovano)
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <flux:text>Aktivní filtry:</flux:text>

            @if (filled($hledat))
                <flux:badge>
                    „{{ $hledat }}“
                    <flux:badge.close wire:click="$set('hledat', '')" aria-label="Odebrat hledaný text" />
                </flux:badge>
            @endif

            @foreach ($predmety as $kod)
                @php($nazevPredmetu = $this->nabidkaPredmetu->firstWhere('kod_predmetu', $kod)?->nazev_predmetu)
                <flux:badge wire:key="aktivni-predmet-{{ $kod }}">
                    {{ $nazevPredmetu ? $kod.' · '.$nazevPredmetu : $kod }}
                    <flux:badge.close wire:click="odebratPredmet('{{ $kod }}')" aria-label="Odebrat předmět {{ $kod }}" />
                </flux:badge>
            @endforeach

            @foreach ($stavy as $stav)
                <flux:badge wire:key="aktivni-stav-{{ $stav }}">
                    {{ \App\Models\Inzerat::STAVY_UCEBNICE[$stav] ?? $stav }}
                    <flux:badge.close wire:click="odebratStav('{{ $stav }}')" aria-label="Odebrat stav {{ $stav }}" />
                </flux:badge>
            @endforeach

            @if (filled($cenaOd))
                <flux:badge>
                    Od {{ $cenaOd }} Kč
                    <flux:badge.close wire:click="$set('cenaOd', '')" aria-label="Odebrat cenu od" />
                </flux:badge>
            @endif

            @if (filled($cenaDo))
                <flux:badge>
                    Do {{ $cenaDo }} Kč
                    <flux:badge.close wire:click="$set('cenaDo', '')" aria-label="Odebrat cenu do" />
                </flux:badge>
            @endif

            @if ($zverejneno !== 'vse')
                <flux:badge>
                    {{ ['dnes' => 'Přidáno dnes', 'tyden' => 'Přidáno za týden', 'mesic' => 'Přidáno za měsíc'][$zverejneno] ?? $zverejneno }}
                    <flux:badge.close wire:click="$set('zverejneno', 'vse')" aria-label="Odebrat filtr podle data přidání" />
                </flux:badge>
            @endif

            <flux:button wire:click="zrusitFiltry" size="sm" variant="ghost">Zrušit vše</flux:button>
        </div>
    @endif



    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <flux:sidebar.toggle class="lg:hidden" icon="funnel" />
            <flux:heading size="xl">Nabídka inzerátů</flux:heading>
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
                @endforeach
            </div>

            @if ($inzeraty->hasPages())
                <flux:pagination :paginator="$inzeraty" scroll-to class="mt-8" />
            @endif
        @endif
    </div>
</div>
