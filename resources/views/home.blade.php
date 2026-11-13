@php
    $kroky = [
        ['ikona' => 'magnifying-glass', 'nadpis' => 'Najděte učebnici', 'text' => 'Zadejte kód nebo název předmětu a projděte nabídky spolužáků.'],
        ['ikona' => 'envelope', 'nadpis' => 'Ozvěte se prodávajícímu', 'text' => 'Po přihlášení mu pošlete připravenou zprávu e-mailem, nebo zavolejte, pokud telefon zveřejnil.'],
        ['ikona' => 'map-pin', 'nadpis' => 'Domluvte si předání', 'text' => 'Učebnici si předáte osobně, třeba ve škole, a zaplatíte přímo prodávajícímu.'],
    ];

    $vyhody = [
        ['ikona' => 'academic-cap', 'nadpis' => 'Od studentů pro studenty', 'text' => 'Web je určený studentům VŠE a učebnicím, které opravdu potřebují ke studiu.'],
        ['ikona' => 'hashtag', 'nadpis' => 'Hledání podle předmětu', 'text' => 'Zadáte kód z InSIS, třeba 1FU201, a uvidíte jen učebnice k danému předmětu. Běžné bazary tohle nenabízejí.'],
        ['ikona' => 'banknotes', 'nadpis' => 'Bez poplatků', 'text' => 'Inzerát vložíte zdarma a za prodej neplatíte žádnou provizi.'],
        ['ikona' => 'chat-bubble-left-ellipsis', 'nadpis' => 'Přímý kontakt', 'text' => 'S prodávajícím se domluvíte přímo, e-mailem nebo po telefonu.'],
    ];
@endphp

<x-layouts::verejny>
    <section class="border-b border-sky-100 bg-sky-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:container class="flex flex-col items-center gap-8 py-14 text-center">
            <div class="max-w-3xl">
                <flux:heading size="2xl" level="1">Učebnice od studentů pro studenty</flux:heading>
            </div>

            <flux:card class="w-full max-w-4xl text-start">
                <form method="GET" action="{{ route('inzeraty.index') }}" class="space-y-4">
                    <div class="grid gap-4 md:grid-cols-[2fr_1fr_1fr]">
                        <div
                            class="relative"
                            x-data="{
                                hledatPredmet: '',
                                vybranyKod: '',
                                nabidka: false,
                                odpovida(text) {
                                    const dotaz = this.hledatPredmet.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
                                    return text.includes(dotaz);
                                },
                                vybrat(kod, popisek) {
                                    this.vybranyKod = kod;
                                    this.hledatPredmet = popisek;
                                    this.nabidka = false;
                                },
                            }"
                            x-on:click.outside="nabidka = false"
                            x-on:keydown.escape="nabidka = false"
                        >
                            <flux:input
                                label="Předmět"
                                icon="hashtag"
                                placeholder="Kód nebo název, např. 1FU201"
                                autocomplete="off"
                                x-model="hledatPredmet"
                                x-on:focus="nabidka = true"
                                x-on:input="vybranyKod = ''; nabidka = true"
                            />
                            <input type="hidden" name="predmety[]" disabled x-bind:value="vybranyKod" x-bind:disabled="vybranyKod === ''">

                            <div
                                x-show="nabidka"
                                x-cloak
                                class="absolute inset-x-0 top-full z-20 mt-1 max-h-72 space-y-1 overflow-y-auto rounded-lg border border-zinc-200 bg-white p-2 shadow-lg dark:border-zinc-700 dark:bg-zinc-900"
                            >
                                @forelse ($predmety as $predmet)
                                    <button
                                        type="button"
                                        data-hledat="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($predmet->kod_predmetu.' '.$predmet->nazev_predmetu)) }}"
                                        x-show="odpovida($el.dataset.hledat)"
                                        x-on:click="vybrat(@js($predmet->kod_predmetu), @js($predmet->kod_predmetu.' · '.$predmet->nazev_predmetu))"
                                        class="flex w-full items-start gap-2 rounded-md px-2 py-1.5 text-start text-sm hover:bg-zinc-800/5 dark:hover:bg-white/10"
                                    >
                                        <span class="rounded bg-zinc-100 px-1 text-xs font-medium dark:bg-zinc-800">{{ $predmet->kod_predmetu }}</span>
                                        <span>
                                            {{ $predmet->nazev_predmetu }}
                                            <span class="text-zinc-400">({{ $predmet->inzeraty_count }})</span>
                                        </span>
                                    </button>
                                @empty
                                    <flux:text class="px-2 py-1.5">Zatím žádný předmět nemá inzerát.</flux:text>
                                @endforelse
                            </div>
                        </div>


                        <div x-data="{ stav: '' }">
                            <flux:select label="Stav učebnice" x-model="stav" x-bind:name="stav !== '' ? 'stavy[]' : null">
                                <flux:select.option value="">Jakýkoli stav</flux:select.option>
                                @foreach (\App\Models\Inzerat::STAVY_UCEBNICE as $hodnota => $popisek)
                                    <flux:select.option :value="$hodnota">{{ $popisek }}</flux:select.option>
                                @endforeach
                            </flux:select>
                        </div>


                        <div x-data="{ cena: '' }">
                            <flux:input label="Cena do (Kč)" type="number" min="0" placeholder="např. 300" x-model="cena" x-bind:name="cena !== '' ? 'do' : null" />
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <flux:button type="submit" variant="primary" icon="magnifying-glass">Vyhledat</flux:button>
                        <flux:button :href="route('inzeraty.index')" wire:navigate>Zobrazit všechny inzeráty</flux:button>
                        <flux:text class="sm:ms-auto">Další filtry a řazení najdete ve výpisu inzerátů.</flux:text>
                    </div>
                </form>
            </flux:card>

        </flux:container>
    </section>


    <section>
        <flux:container class="space-y-6 py-14">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <flux:heading size="xl" level="2">Nejnovější inzeráty</flux:heading>
                </div>
                <flux:button :href="route('inzeraty.index')" icon:trailing="arrow-right" wire:navigate>Zobrazit všechny</flux:button>
            </div>

            @if ($nejnovejsi->isEmpty())
                <flux:text>Zatím tu nejsou žádné inzeráty.</flux:text>
            @else
                <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                    @foreach ($nejnovejsi as $inzerat)
                        <x-karta-inzeratu :inzerat="$inzerat" />
                    @endforeach
                </div>
            @endif
        </flux:container>
    </section>


    <section id="jak-to-funguje" class="border-y border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:container class="space-y-6 py-14">
            <div>
                <flux:heading size="xl" level="2">Jak to funguje</flux:heading>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($kroky as $krok)
                    <flux:card class="space-y-3">
                        <div class="flex items-center justify-between">
                            <flux:icon :icon="$krok['ikona']" class="text-sky-600" />
                            <flux:badge size="sm" color="sky">Krok {{ $loop->iteration }}</flux:badge>
                        </div>
                        <flux:heading size="lg" level="3">{{ $krok['nadpis'] }}</flux:heading>
                        <flux:text>{{ $krok['text'] }}</flux:text>
                    </flux:card>
                @endforeach
            </div>

            <flux:callout
                icon="book-open"
                heading="Máte učebnici, kterou už nepotřebujete?"
                text="Vložte inzerát a nabídněte ji dalším studentům."
                inline
            >
                <x-slot name="actions">
                    <flux:button :href="route('inzeraty.create')" variant="primary" icon="plus" wire:navigate>Vytvořit inzerát</flux:button>
                </x-slot>
            </flux:callout>
        </flux:container>
    </section>


    <section>
        <flux:container class="space-y-6 py-14">
            <div class="max-w-3xl">
                <flux:heading size="xl" level="2">O nás</flux:heading>
                <flux:text size="lg" class="mt-2">
                    {{ config('app.name') }} vznikl jako studentský projekt na Fakultě informatiky a statistiky VŠE. Chceme, aby si studenti mohli učebnice předávat jednoduše, levně a bez prostředníků.
                </flux:text>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($vyhody as $vyhoda)
                    <flux:card class="space-y-3">
                        <flux:icon :icon="$vyhoda['ikona']" class="text-sky-600" />
                        <flux:heading size="lg" level="3">{{ $vyhoda['nadpis'] }}</flux:heading>
                        <flux:text>{{ $vyhoda['text'] }}</flux:text>
                    </flux:card>
                @endforeach
            </div>

            <flux:button :href="route('o-nas')" icon:trailing="arrow-right" wire:navigate>Více o nás</flux:button>
        </flux:container>
    </section>
</x-layouts::verejny>
