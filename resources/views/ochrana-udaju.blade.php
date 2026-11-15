<x-layouts::app title="Ochrana osobních údajů">
    <flux:heading size="2xl" level="1">Ochrana osobních údajů</flux:heading>
    <flux:subheading size="lg" class="max-w-6xl">
        Co o vás web {{ config('app.name') }} ukládá, k čemu to potřebuje a jaká máte práva. Na konci najdete přehled cookies.
    </flux:subheading>
    <flux:text class="mt-2">Poslední aktualizace: 12. 11. 2026</flux:text>

    <flux:separator variant="subtle" class="my-8" />

    <div class="flex items-start max-md:flex-col">
        <div class="me-10 w-full pb-4 md:w-[220px]">
            <flux:navlist aria-label="Obsah stránky">
                <flux:navlist.item href="#spravce">Kdo údaje zpracovává</flux:navlist.item>
                <flux:navlist.item href="#udaje">Jaké údaje ukládáme</flux:navlist.item>
                <flux:navlist.item href="#ucel">K čemu je potřebujeme</flux:navlist.item>
                <flux:navlist.item href="#pristup">Kdo k nim má přístup</flux:navlist.item>
                <flux:navlist.item href="#doba">Jak dlouho je uchováváme</flux:navlist.item>
                <flux:navlist.item href="#prava">Vaše práva</flux:navlist.item>
                <flux:navlist.item href="#cookies">Cookies</flux:navlist.item>
            </flux:navlist>
        </div>

        <flux:separator class="md:hidden" />

        <div class="min-w-0 max-w-4xl flex-1 space-y-10 self-stretch max-md:pt-6">
            <section id="spravce" class="space-y-3">
                <flux:heading size="xl" level="2">Kdo údaje zpracovává</flux:heading>
                <flux:text size="lg">
                    Správcem osobních údajů je Daniel Straka, autor studentského projektu {{ config('app.name') }}.
                    S dotazy k ochraně údajů se můžete obrátit na
                    <flux:link :href="'mailto:'.config('app.contact_email')" :accent="false">{{ config('app.contact_email') }}</flux:link>.
                </flux:text>
            </section>

            <section id="udaje" class="space-y-3">
                <flux:heading size="xl" level="2">Jaké údaje ukládáme</flux:heading>
                <ul class="list-disc space-y-2 ps-5 marker:text-zinc-400">
                    <li><flux:text size="lg">Jméno nebo přezdívku a e-mail, které zadáte při registraci.</flux:text></li>
                    <li><flux:text size="lg">Heslo, ale jen v zabezpečené podobě, ze které ho nelze přečíst.</flux:text></li>
                    <li><flux:text size="lg">Telefon, pokud ho vyplníte. Je nepovinný.</flux:text></li>
                    <li><flux:text size="lg">Inzeráty, které vložíte, včetně fotografií.</flux:text></li>
                    <li><flux:text size="lg">Údaje k dvoufázovému ověření, pokud si ho zapnete.</flux:text></li>
                    <li><flux:text size="lg">IP adresu a údaje o prohlížeči, které se ukládají spolu s relací.</flux:text></li>
                    <li><flux:text size="lg">Technické údaje nutné k přihlášení, uložené v cookies (viz níže).</flux:text></li>
                </ul>
            </section>

            <section id="ucel" class="space-y-3">
                <flux:heading size="xl" level="2">K čemu je potřebujeme</flux:heading>
                <ul class="list-disc space-y-2 ps-5 marker:text-zinc-400">
                    <li><flux:text size="lg">Abyste se mohli přihlásit a spravovat své inzeráty.</flux:text></li>
                    <li><flux:text size="lg">Aby vás mohli kupující kontaktovat. Vaše jméno vidí u inzerátu všichni. E-mail se zobrazí jen přihlášeným uživatelům a telefon navíc jen tehdy, když jeho zobrazení povolíte v nastavení.</flux:text></li>
                    <li><flux:text size="lg">Abychom web ochránili před zneužitím.</flux:text></li>
                </ul>
                <flux:text size="lg">
                    Údaje zpracováváme, protože jsou nutné k poskytování služby, o kterou jste požádali registrací (čl. 6 odst. 1 písm. b) GDPR). Zobrazení telefonu je založené na vašem souhlasu (čl. 6 odst. 1 písm. a) GDPR), který můžete kdykoli odvolat vypnutím volby v nastavení. Ochrana webu před zneužitím je náš oprávněný zájem (čl. 6 odst. 1 písm. f) GDPR).
                </flux:text>
            </section>

            <section id="pristup" class="space-y-3">
                <flux:heading size="xl" level="2">Kdo k nim má přístup</flux:heading>
                <flux:text size="lg">
                    Údaje nikomu neprodáváme a nepoužíváme je k reklamě. Administrátor webu vidí údaje, které potřebuje ke správě účtů a inzerátů. Web běží na hostingu Laravel Cloud a databáze i fotografie jsou uložené v Evropské unii.
                </flux:text>
            </section>

            <section id="doba" class="space-y-3">
                <flux:heading size="xl" level="2">Jak dlouho je uchováváme</flux:heading>
                <flux:text size="lg">Údaje uchováváme, dokud máte účet. Inzerát, který smažete, se smaže i s fotografiemi.</flux:text>
                <flux:text size="lg">Účet můžete kdykoli smazat v nastavení. Spolu s ním se smažou i všechny vaše inzeráty a fotografie. Zálohy databáze se uchovávají jeden den.</flux:text>
                <flux:text size="lg">Záznam o přihlášení (relace) se po vypršení automaticky odstraní.</flux:text>
            </section>

            <section id="prava" class="space-y-3">
                <flux:heading size="xl" level="2">Vaše práva</flux:heading>
                <flux:text size="lg">
                    Máte právo na přístup ke svým údajům, na jejich opravu nebo výmaz, na omezení zpracování a na přenositelnost údajů. Proti zpracování můžete vznést námitku, a pokud zpracování stojí na souhlasu, můžete ho kdykoli odvolat. Jméno, e-mail a telefon si můžete sami upravit v nastavení účtu.
                </flux:text>
                <flux:text size="lg">
                    Pokud máte za to, že s vašimi údaji zacházíme špatně, můžete podat stížnost u Úřadu pro ochranu osobních údajů.
                </flux:text>
            </section>

            <section id="cookies" class="space-y-3">
                <flux:heading size="xl" level="2">Cookies</flux:heading>
                <flux:text size="lg">
                    Používáme jen technicky nezbytné cookies, bez kterých nefunguje přihlášení a odesílání formulářů. Analytické ani reklamní cookies nepoužíváme, a proto se vás na souhlas s cookies neptáme.
                </flux:text>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Název</flux:table.column>
                        <flux:table.column>K čemu slouží</flux:table.column>
                        <flux:table.column>Platnost</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        <flux:table.row>
                            <flux:table.cell variant="strong">{{ config('session.cookie') }}</flux:table.cell>
                            <flux:table.cell>Uchovává stav relace a přihlášení</flux:table.cell>
                            <flux:table.cell>{{ config('session.lifetime') }} minut od poslední aktivity</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell variant="strong">XSRF-TOKEN</flux:table.cell>
                            <flux:table.cell>Chrání formuláře před podvržením</flux:table.cell>
                            <flux:table.cell>Stejně jako relace</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell variant="strong">remember_web_…</flux:table.cell>
                            <flux:table.cell>Trvalé přihlášení („Zapamatovat si mě“)</flux:table.cell>
                            <flux:table.cell>400 dní</flux:table.cell>
                        </flux:table.row>
                    </flux:table.rows>
                </flux:table>

                <flux:text>
                    Pokud si v nastavení přepnete světlý nebo tmavý vzhled, prohlížeč si volbu uloží do svého úložiště. Nejde o cookie a volba se nikam neodesílá.
                </flux:text>
            </section>
        </div>
    </div>
</x-layouts::app>
