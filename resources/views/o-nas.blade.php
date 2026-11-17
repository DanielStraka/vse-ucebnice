<x-layouts::app title="O nás">
    <flux:heading size="2xl" level="1">O nás</flux:heading>
    <flux:subheading size="lg" class="max-w-6xl">
        {{ config('app.name') }} je bazar použitých učebnic pro studenty VŠE. Web vznikl jako studentský projekt v rámci bakalářské práce na Fakultě informatiky a statistiky.
    </flux:subheading>

    <flux:separator variant="subtle" class="my-8" />

    <div class="max-w-6xl space-y-10">
        <section class="space-y-3">
            <flux:heading size="xl" level="2">Proč vznikl</flux:heading>
            <flux:text size="lg">
                Studenti VŠE každý semestr shánějí učebnice k předmětům a po zkoušce je často už nepotřebují. Běžné bazary ale neumí hledat podle předmětů VŠE, takže najít tu správnou učebnici zbytečně zdržuje.
            </flux:text>
            <flux:text size="lg">
                Na webu {{ config('app.name') }} je každý inzerát přiřazený alespoň k jednomu předmětu z InSIS. Stačí zadat kód předmětu, třeba 1FU201, a uvidíte jen učebnice k němu. S prodávajícím se pak domluvíte přímo, bez poplatků a provizí.
            </flux:text>
        </section>

        <section class="space-y-3">
            <flux:heading size="xl" level="2">Plány do budoucna</flux:heading>
            <flux:text size="lg">
                Knihomol je zatím v pilotní verzi. Do budoucna by na něm měl přibýt chat, ve kterém si s prodávajícím napíšete přímo na webu. Plánuje se také zobrazení průměrné ceny podobných inzerátů, podle které snadno poznáte, za kolik učebnici prodat nebo koupit. Počítá se i s hodnocením a ověřením identity prodávajících, díky kterým budete vědět, s kým obchodujete.
            </flux:text>
            <flux:text size="lg">
                Postupně by se Knihomol mohl rozšířit i na další vysoké školy v Česku. Každá škola by na něm měla vlastní kategorii a inzeráty by se řadily k jejím předmětům stejně jako dnes u VŠE.
            </flux:text>
        </section>

        <flux:callout
            icon="chat-bubble-left-ellipsis"
            heading="Máte nápad, co by tu nemělo chybět?"
            text="Napište mi. Každý podnět pomůže web zlepšit."
            inline
        >
            <x-slot name="actions">
                <flux:button :href="'mailto:'.config('app.contact_email')" icon="envelope">
                    Napsat e-mail
                </flux:button>
            </x-slot>
        </flux:callout>
    </div>
</x-layouts::app>
