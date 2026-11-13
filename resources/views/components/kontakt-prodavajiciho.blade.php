@props(['inzerat'])

@php
    $prodavajici = $inzerat->user;
    $uzivatel = auth()->user();
    $smiKontaktovat = $uzivatel?->hasVerifiedEmail() ?? false;
    $jeMujInzerat = $uzivatel?->is($prodavajici) ?? false;

    $telefon = $prodavajici->zobrazit_telefon && filled($prodavajici->telefon) ? $prodavajici->telefon : null;
    $zavolat = $telefon ? 'tel:'.preg_replace('/[^0-9+]/', '', $telefon) : null;

    $cena = number_format($inzerat->cena, 0, ',', ' ');
    $shrnuti = $cena.' Kč'.(filled($inzerat->stav_ucebnice) ? ', '.mb_strtolower((string) $inzerat->stav_ucebnice_label) : '');

    $predmet = 'Zájem o učebnici '.$inzerat->nazev;
    $zprava = implode("\n\n", [
        'Dobrý den,',
        'mám zájem o Vaši učebnici „'.$inzerat->nazev.'“ za '.$cena.' Kč, kterou nabízíte na Knihomolu.',
        'Kdy a kde by Vám vyhovovalo předání?',
        'Odkaz na inzerát: '.route('inzeraty.show', $inzerat),
        'Děkuji a přeji hezký den.',
    ]);
    $mailto = 'mailto:'.$prodavajici->email.'?subject='.rawurlencode($predmet).'&body='.rawurlencode(str_replace("\n", "\r\n", $zprava));
@endphp

<div {{ $attributes }}>
    <flux:card class="space-y-4">
        <div>
            <flux:text>Prodávající</flux:text>
            <flux:heading size="lg">{{ $prodavajici->name }}</flux:heading>
        </div>

        @if (! $smiKontaktovat)
            <div class="flex items-start gap-2">
                <flux:icon.lock-closed variant="micro" class="mt-0.5 shrink-0 text-zinc-400" />
                <flux:text>{{ $uzivatel ? 'Kontakt na prodávajícího uvidíte po ověření e-mailu.' : 'Kontakt na prodávajícího uvidíte po přihlášení.' }}</flux:text>
            </div>

            <flux:button :href="route('inzeraty.kontakt', $inzerat)" variant="primary" icon="arrow-right-end-on-rectangle" class="w-full">
                {{ $uzivatel ? 'Ověřit e-mail a kontaktovat' : 'Přihlásit se a kontaktovat' }}
            </flux:button>

            @guest
                <flux:text class="text-center">
                    Nemáte účet? <flux:link :href="route('inzeraty.kontakt.registrace', $inzerat)">Zaregistrujte se</flux:link>
                </flux:text>
            @endguest
        @else
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <flux:icon.envelope variant="micro" class="shrink-0 text-zinc-400" />
                    <flux:text variant="strong" class="truncate">{{ $prodavajici->email }}</flux:text>
                </div>

                @if ($telefon)
                    <div class="flex items-center gap-2">
                        <flux:icon.phone variant="micro" class="shrink-0 text-zinc-400" />
                        <flux:text variant="strong">{{ $telefon }}</flux:text>
                    </div>
                @endif
            </div>

            @if ($jeMujInzerat)
                <flux:text size="sm">Takto váš kontakt vidí přihlášení uživatelé.</flux:text>
            @else
                <div class="space-y-2">
                    <flux:modal.trigger name="kontakt-prodavajiciho">
                        <flux:button variant="primary" icon="chat-bubble-oval-left-ellipsis" class="w-full">Kontaktovat prodávajícího</flux:button>
                    </flux:modal.trigger>

                    @if ($zavolat)
                        <div class="hidden pointer-coarse:block">
                            <flux:button :href="$zavolat" icon="phone" class="w-full">Zavolat prodávajícímu</flux:button>
                        </div>
                    @endif
                </div>
            @endif
        @endif
    </flux:card>

    @if ($smiKontaktovat && ! $jeMujInzerat)
        <flux:modal name="kontakt-prodavajiciho" class="w-[calc(100%-2rem)] max-w-xl">
            <div
                x-data="{
                    predmet: @js($predmet),
                    zprava: @js($zprava),
                    zkopirovano: false,
                    get mailto() {
                        return @js('mailto:'.$prodavajici->email)
                            + '?subject=' + encodeURIComponent(this.predmet)
                            + '&body=' + encodeURIComponent(this.zprava.replace(/\r?\n/g, '\r\n'));
                    },
                    async zkopirovat() {
                        try {
                            await navigator.clipboard.writeText(this.zprava);
                        } catch (chyba) {
                            this.$refs.zprava.select();
                            document.execCommand('copy');
                        }

                        this.zkopirovano = true;
                        setTimeout(() => this.zkopirovano = false, 2000);
                    },
                }"
                class="space-y-6"
            >
                <div class="pe-8">
                    <flux:heading size="lg">Kontaktovat prodávajícího</flux:heading>
                    <flux:text class="mt-2">Zprávu odešlete ze svého e-mailu. Před odesláním ji můžete upravit.</flux:text>
                </div>

                <div class="flex items-center gap-3 rounded-lg border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="hidden size-11 shrink-0 items-center justify-center rounded-md bg-zinc-100 sm:flex dark:bg-zinc-800">
                        <flux:icon.book-open class="size-5 text-zinc-400" />
                    </div>
                    <div class="min-w-0">
                        <flux:heading class="line-clamp-2">{{ $inzerat->nazev }}</flux:heading>
                        <flux:text size="sm">{{ $shrnuti }}</flux:text>
                    </div>
                </div>

                <flux:input label="Komu" :value="$prodavajici->email" readonly copyable />
                <flux:input label="Předmět" x-model="predmet" />
                <flux:textarea label="Zpráva" x-model="zprava" x-ref="zprava" rows="11" />

                <div class="space-y-2">
                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <flux:button x-on:click="zkopirovat()">
                            <flux:icon.clipboard-document variant="micro" x-show="! zkopirovano" />
                            <flux:icon.check variant="micro" x-show="zkopirovano" class="text-green-600 dark:text-green-400" />
                            <span x-text="zkopirovano ? 'Zkopírováno' : 'Zkopírovat zprávu'">Zkopírovat zprávu</span>
                        </flux:button>

                        <flux:button :href="$mailto" x-bind:href="mailto" variant="primary" icon="envelope">Otevřít v e-mailu</flux:button>
                    </div>

                    <flux:text size="sm" class="sm:text-end">Když se e-mail neotevře, zprávu zkopírujte a vložte do své pošty.</flux:text>
                </div>
            </div>
        </flux:modal>

        @if (request()->boolean('kontakt'))
            <div x-data x-init="$nextTick(() => $flux.modal('kontakt-prodavajiciho').show())"></div>
        @endif
    @endif
</div>
