<x-layouts::app title="Ochrana osobních údajů">
    <flux:heading size="2xl" level="1">Ochrana osobních údajů</flux:heading>
    <flux:subheading size="lg" class="max-w-6xl">
        Tato stránka informuje uživatele o tom, jaké osobní údaje {{ config('app.name') }} zpracovává, za jakým účelem a jaká práva uživatelům v souvislosti se zpracováním náleží. Na konci stránky je uveden přehled používaných cookies.
    </flux:subheading>
    <flux:text class="mt-2">Poslední aktualizace: 17. 11. 2026</flux:text>

    <flux:separator variant="subtle" class="my-8" />

    <div class="flex items-start max-md:flex-col">
        <div class="me-10 w-full pb-4 md:w-[220px]">
            <flux:navlist aria-label="Obsah stránky">
                <flux:navlist.item href="#spravce">Správce osobních údajů</flux:navlist.item>
                <flux:navlist.item href="#udaje">Zpracovávané údaje</flux:navlist.item>
                <flux:navlist.item href="#ucel">Účel a právní základ</flux:navlist.item>
                <flux:navlist.item href="#pristup">Příjemci osobních údajů</flux:navlist.item>
                <flux:navlist.item href="#doba">Doba uložení údajů</flux:navlist.item>
                <flux:navlist.item href="#prava">Práva uživatele</flux:navlist.item>
                <flux:navlist.item href="#cookies">Cookies</flux:navlist.item>
            </flux:navlist>
        </div>

        <flux:separator class="md:hidden" />

        <div class="min-w-0 max-w-4xl flex-1 space-y-10 self-stretch max-md:pt-6">
            <section id="spravce" class="space-y-3">
                <flux:heading size="xl" level="2">Správce osobních údajů</flux:heading>
                <flux:text size="lg">
                    Správcem osobních údajů je Daniel Straka, autor studentského projektu {{ config('app.name') }}.
                    Dotazy týkající se ochrany osobních údajů může uživatel zasílat na
                    <flux:link :href="'mailto:'.config('app.contact_email')" :accent="false">{{ config('app.contact_email') }}</flux:link>.
                </flux:text>
            </section>

            <section id="udaje" class="space-y-3">
                <flux:heading size="xl" level="2">Zpracovávané údaje</flux:heading>
                <ul class="list-disc space-y-2 ps-5 marker:text-zinc-400">
                    <li><flux:text size="lg">Jméno nebo přezdívka a e-mailová adresa, které uživatel uvede při registraci.</flux:text></li>
                    <li><flux:text size="lg">Heslo, a to pouze v zabezpečené podobě, ze které jej nelze zpětně zjistit.</flux:text></li>
                    <li><flux:text size="lg">Telefonní číslo, pokud jej uživatel vyplní. Jeho uvedení je nepovinné.</flux:text></li>
                    <li><flux:text size="lg">Inzeráty vložené uživatelem, včetně fotografií.</flux:text></li>
                    <li><flux:text size="lg">Údaje k dvoufázovému ověření, pokud si jej uživatel zapne.</flux:text></li>
                    <li><flux:text size="lg">IP adresa a údaje o prohlížeči uživatele, které se ukládají spolu s relací.</flux:text></li>
                    <li><flux:text size="lg">Technické údaje nezbytné k přihlášení, uložené v cookies (viz část Cookies).</flux:text></li>
                </ul>
            </section>

            <section id="ucel" class="space-y-3">
                <flux:heading size="xl" level="2">Účel a právní základ zpracování</flux:heading>
                <ul class="list-disc space-y-2 ps-5 marker:text-zinc-400">
                    <li><flux:text size="lg">Umožnění přihlášení uživatele a správy jeho inzerátů.</flux:text></li>
                    <li><flux:text size="lg">Umožnění kontaktu mezi kupujícím a prodávajícím. Jméno prodávajícího je u inzerátu viditelné pro všechny návštěvníky. E-mailová adresa se zobrazuje pouze přihlášeným uživatelům a telefonní číslo pouze tehdy, pokud jeho zobrazení prodávající povolí v nastavení.</flux:text></li>
                    <li><flux:text size="lg">Ochrana webu před zneužitím.</flux:text></li>
                </ul>
                <flux:text size="lg">
                    V souladu s nařízením Evropského parlamentu a Rady (EU) 2016/679, obecné nařízení o ochraně osobních údajů a se zákonem č. 110/2019 Sb., o zpracování osobních údajů,
                    jsme oprávněni osobní údaje uživatelů zpracovávat za účelem poskytnutí služby, o kterou uživatel požádal okamžikem registrace.
                    Telefonní číslo u inzerátů uživatele zobrazujeme pouze na základě jeho souhlasu, který může uživatel kdykoliv odvolat změnou v nastavení.
                    Ochrana webu před zneužitím je naším oprávněným zájmem.
                </flux:text>
            </section>

            <section id="pristup" class="space-y-3">
                <flux:heading size="xl" level="2">Příjemci osobních údajů</flux:heading>
                <flux:text size="lg">
                    Osobní údaje uživatelů neprodáváme třetím osobám a nevyužíváme je k reklamním účelům.
                    Administrátor webu má přístup pouze k údajům nezbytným ke správě uživatelských účtů a inzerátů.
                    Web je provozován na hostingu Laravel Cloud, přičemž databáze i fotografie jsou uloženy na území Evropské unie.
                    E-maily k ověření e-mailové adresy a obnovení hesla jsou odesílány prostřednictvím služby Gmail společnosti Google.
                    Na tyto e-maily se uložení na území Evropské unie nevztahuje: Google může e-mailovou adresu příjemce a
                    obsah zprávy zpracovávat i na serverech mimo Evropskou unii. Společnost Google LLC je certifikovaná podle rámce
                    EU-U.S. Data Privacy Framework.
                </flux:text>
            </section>

            <section id="doba" class="space-y-3">
                <flux:heading size="xl" level="2">Doba uložení osobních údajů</flux:heading>
                <flux:text size="lg">Osobní údaje uchováváme po dobu existence uživatelského účtu. Smaže-li uživatel inzerát, je odstraněn včetně fotografií.</flux:text>
                <flux:text size="lg">Uživatel může svůj účet kdykoliv smazat v nastavení. Spolu s účtem jsou smazány i všechny jeho inzeráty a fotografie. Zálohy databáze jsou uchovávány po dobu jednoho dne.</flux:text>
                <flux:text size="lg">Záznam relace o přihlášení je po vypršení automaticky odstraněn.</flux:text>
            </section>

            <section id="prava" class="space-y-3">
                <flux:heading size="xl" level="2">Práva uživatele</flux:heading>
                <flux:text size="lg">
                    Uživatel má právo na přístup ke svým osobním údajům, na jejich opravu nebo výmaz, na omezení zpracování a na přenositelnost údajů.
                    Jméno, e-mailovou adresu a telefonní číslo může uživatel sám upravit v nastavení účtu.
                </flux:text>
                <flux:text size="lg">
                    Proti zpracování osobních údajů založenému na oprávněném zájmu může uživatel z důvodů týkajících se jeho konkrétní situace kdykoliv vznést námitku v souladu s čl. 21 GDPR.
                    Námitku lze zaslat z e-mailové adresy, kterou uživatel uvedl při registraci, na adresu
                    <flux:link :href="'mailto:'.config('app.contact_email')" :accent="false">{{ config('app.contact_email') }}</flux:link>,
                    přičemž v ní uživatel uvede, proti jakému zpracování směřuje.
                    Správce osobní údaje dále nezpracovává, pokud neprokáže závažné oprávněné důvody pro zpracování,
                    které převažují nad zájmy nebo právy a svobodami uživatele, nebo pro určení, výkon nebo obhajobu právních nároků.
                </flux:text>
                <flux:text size="lg">
                    Domnívá-li se uživatel, že jeho osobní údaje zpracováváme v rozporu s právními předpisy,
                    má právo podat stížnost u dozorového úřadu, kterým je Úřad pro ochranu osobních údajů, se sídlem Pplk. Sochora 27, 170 00 Praha 7
                    (<flux:link href="https://uoou.gov.cz" :accent="false" external>uoou.gov.cz</flux:link>).
                </flux:text>
            </section>

            <section id="cookies" class="space-y-3">
                <flux:heading size="xl" level="2">Cookies</flux:heading>
                <flux:text size="lg">
                    Web používá pouze technicky nezbytné cookies, bez nichž nelze zajistit přihlášení a odesílání formulářů. Analytické ani reklamní cookies nepoužíváme,
                    a proto souhlas uživatele s jejich ukládáním nevyžadujeme.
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
                    Zvolí-li uživatel v nastavení světlý nebo tmavý vzhled, uloží se tato volba do úložiště jeho prohlížeče. Nejedná se o cookie a volba není nikam odesílána.
                </flux:text>
            </section>
        </div>
    </div>
</x-layouts::app>
