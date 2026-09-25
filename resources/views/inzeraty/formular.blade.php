<x-layouts::app :title="$inzerat ? __('Upravit inzerát') : __('Vytvořit inzerát')">
    <div class="mx-auto max-w-3xl p-6">
        <flux:heading size="xl" class="mb-6">{{ $inzerat ? 'Upravit inzerát' : 'Vytvořit inzerát' }}</flux:heading>

        <form method="POST" action="{{ $inzerat ? route('inzeraty.update', $inzerat) : route('inzeraty.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($inzerat)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-2">
                <flux:label for="nazev">Název</flux:label>
                <flux:input id="nazev" name="nazev" :value="old('nazev', $inzerat?->nazev)" required maxlength="255" />
                <x-chyba-pole pole="nazev" />
            </div>

            <div class="flex flex-col gap-2">
                <flux:label for="popis">Popis</flux:label>
                <flux:textarea id="popis" name="popis" rows="5">{{ old('popis', $inzerat?->popis) }}</flux:textarea>
                <x-chyba-pole pole="popis" />
            </div>

            <div class="grid grid-cols-1 items-start gap-x-6 gap-y-4 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <flux:label for="cena">Cena [Kč]</flux:label>
                    <flux:input id="cena" name="cena" type="number" :value="old('cena', $inzerat ? (int) $inzerat->cena : null)" required min="0" step="1" />
                    <x-chyba-pole pole="cena" />
                </div>

                <div class="flex flex-col gap-2">
                    <flux:label for="stav_ucebnice">Stav učebnice</flux:label>
                    <flux:select id="stav_ucebnice" name="stav_ucebnice">
                        <flux:select.option value="">Neuvádět</flux:select.option>
                        @foreach (\App\Models\Inzerat::STAVY_UCEBNICE as $hodnota => $popisek)
                            <flux:select.option :value="$hodnota" :selected="old('stav_ucebnice', $inzerat?->stav_ucebnice) === $hodnota">
                                {{ $popisek }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                    <x-chyba-pole pole="stav_ucebnice" />
                </div>
            </div>

            <div
                class="flex flex-col gap-2"
                x-on:keydown.enter.prevent
                x-data="{
                    hledat: '',
                    odpovida(text) {
                        const dotaz = this.hledat.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
                        return text.includes(dotaz);
                    },
                }"
            >
                <flux:label for="hledat-predmet">Předměty</flux:label>
                <flux:text class="text-sm">Vyber aspoň jeden předmět, ke kterému se učebnice hodí.</flux:text>
                <flux:input id="hledat-predmet" x-model="hledat" icon="magnifying-glass" placeholder="Hledat podle kódu nebo názvu…" />

                <div class="h-60 space-y-3 overflow-y-auto rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                    @forelse ($predmety as $predmet)
                        <div
                            data-hledat="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($predmet->kod_predmetu.' '.$predmet->nazev_predmetu)) }}"
                            x-show="odpovida($el.dataset.hledat)"
                        >
                            <flux:checkbox
                                name="predmety[]"
                                :value="$predmet->id"
                                :label="'['.$predmet->kod_predmetu.'] '.$predmet->nazev_predmetu"
                                :checked="in_array($predmet->id, old('predmety', $vybranePredmety))"
                            />
                        </div>
                    @empty
                        <flux:text class="text-sm">V systému zatím nejsou žádné předměty.</flux:text>
                    @endforelse
                </div>

                <x-chyba-pole :pole="['predmety', 'predmety.*']" />
            </div>

            <div
                class="flex flex-col gap-2"
                x-data="{
                    fotky: @js($fotky),
                    pridat(soubory) {
                        for (const soubor of soubory) {
                            if (this.fotky.length >= 5) break;
                            this.fotky.push({ soubor: soubor, nahled: URL.createObjectURL(soubor) });
                        }
                        this.prepsatVstup();
                    },
                    posunout(index, smer) {
                        const cil = index + smer;
                        if (cil < 0 || cil >= this.fotky.length) return;
                        [this.fotky[index], this.fotky[cil]] = [this.fotky[cil], this.fotky[index]];
                        this.prepsatVstup();
                    },
                    odebrat(index) {
                            const fotka = this.fotky[index];
                            if (fotka.soubor) {
                            URL.revokeObjectURL(fotka.nahled);
                            }
                        this.fotky.splice(index, 1);
                        this.prepsatVstup();
                    },
                    prepsatVstup() {
                        const prenos = new DataTransfer();
                        this.fotky.filter((fotka) => fotka.soubor).forEach((fotka) => prenos.items.add(fotka.soubor));
                        this.$refs.odeslat.files = prenos.files;
                    },
                    klic(fotka) {
                        return fotka.soubor ? 'n' + this.fotky.filter((f) => f.soubor).indexOf(fotka) : 'e' + fotka.id;
                    },
                }"
            >
                <flux:label>Fotografie</flux:label>
                <flux:text class="text-sm">Nepovinné. Nejvýš 5 fotek (JPG, PNG nebo WebP, každá do 5 MB).</flux:text>

                <input type="file" x-ref="vyber" multiple accept="image/jpeg,image/png,image/webp" class="hidden" x-on:change="pridat($event.target.files); $event.target.value = ''">
                <input type="file" x-ref="odeslat" name="fotografie[]" multiple class="hidden">

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                    <template x-for="(fotka, index) in fotky" :key="fotka.nahled">
                        <div class="relative aspect-[3/4] overflow-hidden rounded-lg bg-zinc-200 dark:bg-zinc-700">
                            <img :src="fotka.nahled" alt="" class="h-full w-full object-cover">
                            <input type="hidden" name="poradi[]" :value="klic(fotka)">

                            <span x-show="index === 0" class="absolute left-1.5 top-1.5 rounded bg-zinc-900/80 px-1.5 py-0.5 text-xs font-medium text-white">Obálka</span>

                            <div class="absolute inset-x-0 bottom-0 flex items-center justify-between bg-zinc-900/70 p-1">
                                <button type="button" x-on:click="posunout(index, -1)" :disabled="index === 0" class="flex size-11 items-center justify-center rounded-md text-white hover:bg-white/20 sm:size-8 disabled:opacity-30" title="Posunout doleva">
                                    <flux:icon name="chevron-left" class="size-4" />
                                </button>
                                <button type="button" x-on:click="odebrat(index)" class="flex size-11 items-center justify-center rounded-md text-white hover:bg-white/20 sm:size-8" title="Odebrat fotku">
                                    <flux:icon name="x-mark" class="size-4" />
                                </button>
                                <button type="button" x-on:click="posunout(index, 1)" :disabled="index === fotky.length - 1" class="flex size-11 items-center justify-center rounded-md text-white hover:bg-white/20 sm:size-8 disabled:opacity-30" title="Posunout doprava">
                                    <flux:icon name="chevron-right" class="size-4" />
                                </button>
                            </div>
                        </div>
                    </template>

                    <button type="button" x-show="fotky.length < 5" x-on:click="$refs.vyber.click()" class="flex aspect-[3/4] flex-col items-center justify-center gap-1 rounded-lg border-2 border-dashed border-zinc-300 text-sm text-zinc-500 hover:border-zinc-400 hover:text-zinc-700 dark:border-zinc-600 dark:text-zinc-400 dark:hover:border-zinc-500 dark:hover:text-zinc-200">
                        <flux:icon name="arrow-up-tray" class="size-6" />
                        Nahrát
                    </button>
                </div>

                <x-chyba-pole :pole="['fotografie', 'fotografie.*']" />
            </div>

            <div class="flex justify-end gap-2">
                @if ($inzerat)
                    <flux:button variant="ghost" :href="route('moje-ucebnice.index')" wire:navigate>Zrušit</flux:button>
                @endif
                <flux:button type="submit" variant="primary" icon:trailing="{{ $inzerat ? 'check' : 'plus' }}">
                    {{ $inzerat ? 'Uložit změny' : 'Zveřejnit inzerát' }}
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>
