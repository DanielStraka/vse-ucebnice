# Knihomol

Inzertní web pro nákup a prodej použitých učebnic mezi studenty Vysoké školy ekonomické v Praze. Inzeráty jsou navázané na předměty VŠE, takže učebnici k předmětu najdete podle jeho kódu nebo názvu. Domluva mezi kupujícím a prodávajícím probíhá mimo platformu, e-mailem nebo telefonem, a platforma si za prodej neúčtuje žádný poplatek.

Projekt je praktickou částí bakalářské práce *Inzertní web pro nákup a prodej učebnic* (Vysoká škola ekonomická v Praze, Fakulta informatiky a statistiky, 2026). Jde o pilotní verzi.

Autor: Daniel Straka

Pilotní verze: https://knihomol-production-vqjo6g.laravel.cloud

## Funkce

### Inzeráty

- Úvodní stránka s vyhledávacím formulářem a nejnovějšími inzeráty.
- Výpis inzerátů s filtry podle předmětu, stavu učebnice, ceny a data zveřejnění, s hledáním podle názvu a řazením od nejnovějších, nejlevnějších a nejdražších. Výpis je stránkovaný po 24 inzerátech.
- Detail inzerátu s fotografiemi, cenou, předměty a kartou prodávajícího. Kontakt vidí jen přihlášený uživatel a telefon se zobrazí, jen pokud ho prodávající vyplnil a souhlasil s jeho zobrazením. Tlačítko Kontaktovat prodávajícího nabídne předvyplněnou zprávu, kterou kupující odešle ze svého e-mailu.
- Vložení inzerátu s názvem, popisem, cenou, stavem učebnice, jedním nebo více předměty a až pěti fotografiemi.
- Moje inzeráty: úprava, označení jako prodané, vrácení mezi aktivní a smazání i s fotografiemi.

### Uživatelský účet

- Registrace, přihlášení, obnova zapomenutého hesla a dvoufaktorové ověření (Laravel Fortify).
- Ověření e-mailu, bez kterého nejde vkládat a spravovat inzeráty. Ověřování lze vypnout proměnnou `OVEROVAT_EMAIL`.
- Nastavení jména, e-mailu, telefonu a jeho zobrazení u inzerátů, změna hesla, světlý a tmavý vzhled a smazání účtu i s inzeráty a fotografiemi.

### Administrace

- Správa inzerátů: smazání nevhodného inzerátu.
- Správa uživatelů: blokování a přidělení nebo odebrání role administrátora. Vstup vyžaduje opětovné zadání hesla. Zablokovaný uživatel je odhlášen a jeho inzeráty se veřejně nezobrazují.
- Správa předmětů: hromadný import ze seznamu zkopírovaného z InSIS a mazání nepoužitých předmětů.

### Informační stránky

- O nás a Ochrana osobních údajů včetně přehledu cookies.

## Technologie

- Laravel 13 a Laravel Fortify
- Livewire 4, Flux a Tailwind CSS 4
- MySQL 8.4
- Pest, Laravel Pint a PHPStan
- Nasazení na Laravel Cloud (region Frankfurt), které se spustí po každém pushi do větve `main`. Fotografie jsou v Laravel Object Storage s jurisdikcí EU, e-maily se odesílají přes Gmail (SMTP).

## Lokální spuštění

Potřebujete PHP, Composer, Node.js s npm a MySQL. Vývoj probíhal na PHP 8.5 v prostředí Laravel Herd.

```bash
git clone https://github.com/DanielStraka/vse-ucebnice.git
cd vse-ucebnice
composer install
npm install
cp .env.example .env
php artisan key:generate
```

V souboru `.env` nastavte připojení k databázi (proměnné `DB_…`) a pak spusťte:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Při vývoji místo `npm run build` spusťte v druhém terminálu `npm run dev`. S Laravel Herd je web dostupný na adrese `vse-ucebnice.test` i bez `php artisan serve`.

Seeder vytvoří testovací účty a 28 vzorových inzerátů. Přihlašovací údaje testovacích účtů najdete v `database/seeders/UzivateleSeeder.php`.

### Proměnné prostředí aplikace

| Proměnná | Význam |
| --- | --- |
| `OVEROVAT_EMAIL` | `true` (výchozí hodnota) vyžaduje ověřený e-mail, `false` ověřování vypne |
| `APP_CONTACT_EMAIL` | kontaktní e-mail v patičce a na stránce Ochrana osobních údajů |
| `MAIL_…` | odesílání e-mailů; s `MAIL_MAILER=log` se e-maily jen zapisují do `storage/logs/laravel.log` |

## Testy

```bash
php artisan test
composer ci:check
```

Příkaz `composer ci:check` spustí kontrolu stylu kódu (Pint), statickou analýzu (PHPStan) a testy (Pest).

## Licence

Projekt je dostupný pod licencí MIT, viz soubor [LICENSE](LICENSE).
