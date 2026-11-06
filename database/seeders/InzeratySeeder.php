<?php

namespace Database\Seeders;

use App\Models\Inzerat;
use App\Models\Predmet;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class InzeratySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Storage::deleteDirectory('inzeraty');

        foreach ($this->inzeraty() as $data) {
            if ($data['stav'] !== null && ! array_key_exists($data['stav'], Inzerat::STAVY_UCEBNICE)) {
                throw new RuntimeException("Neznámý stav učebnice: {$data['stav']}");
            }

            $predmety = Predmet::whereIn('kod_predmetu', $data['predmety'])->pluck('id');

            if ($predmety->count() !== count($data['predmety'])) {
                throw new RuntimeException('Některý z předmětů '.implode(', ', $data['predmety']).' v databázi chybí.');
            }

            $vlozeno = now()->subDays($data['dny']);

            $inzerat = Inzerat::create([
                'user_id' => User::where('email', $data['prodavajici'])->firstOrFail()->id,
                'nazev' => $data['nazev'],
                'popis' => $data['popis'],
                'cena' => $data['cena'],
                'stav_ucebnice' => $data['stav'],
                'stav_inzeratu' => 'aktivni',
                'created_at' => $vlozeno,
                'updated_at' => $vlozeno,
            ]);

            $inzerat->predmety()->attach($predmety);

            foreach ($data['fotografie'] as $poradi => $nazevSouboru) {
                $zdroj = database_path("seeders/fotografie/{$nazevSouboru}");

                if (! is_file($zdroj)) {
                    throw new RuntimeException("Chybí fotografie {$zdroj}");
                }

                $cesta = Storage::putFile("inzeraty/{$inzerat->id}", new File($zdroj));

                if ($cesta === false) {
                    throw new RuntimeException("Fotografii {$zdroj} se nepodařilo uložit.");
                }

                $inzerat->fotografie()->create([
                    'cesta_k_souboru' => $cesta,
                    'poradi' => $poradi,
                ]);
            }
        }
    }

    /**
     * @return list<array{prodavajici: string, nazev: string, predmety: list<string>, cena: int, stav: string|null, dny: int, popis: string|null, fotografie: list<string>}>
     */
    private function inzeraty(): array
    {
        return [
            [
                'prodavajici' => 'jana.novakova@example.com',
                'nazev' => 'Účetnictví I. Sbírka příkladů a úloh k procvičení',
                'predmety' => ['1FU201'],
                'cena' => 250,
                'stav' => 'jako nova',
                'dny' => 0,
                'popis' => 'Skoro nepoužitá, vyřešených je jen pár příkladů tužkou. Předám osobně na Žižkově.',
                'fotografie' => ['ucetnictvi-1.jpg', 'ucetnictvi-2.jpg'],
            ],
            [
                'prodavajici' => 'kuba@example.com',
                'nazev' => 'Účetnictví I. Sbírka příkladů a úloh k procvičení',
                'predmety' => ['1FU201'],
                'cena' => 150,
                'stav' => 'opotrebovana',
                'dny' => 12,
                'popis' => 'Hodně používaná, vepsaná řešení. Na procvičení ale pořád stačí.',
                'fotografie' => ['ucetnictvi-4.jpg'],
            ],
            [
                'prodavajici' => 'petr.svoboda@example.com',
                'nazev' => 'Účetnictví I., učebnice',
                'predmety' => ['1FU201'],
                'cena' => 320,
                'stav' => 'pouzita',
                'dny' => 3,
                'popis' => 'Učebnice k přednáškám, podtrženo zvýrazňovačem.',
                'fotografie' => ['ucetnictvi-3.webp'],
            ],
            [
                'prodavajici' => 'jana.novakova@example.com',
                'nazev' => 'Statistika, sbírka příkladů',
                'predmety' => ['4ST201'],
                'cena' => 200,
                'stav' => 'pouzita',
                'dny' => 20,
                'popis' => 'Pár stránek je ohnutých, jinak v pořádku.',
                'fotografie' => ['statistika-1.webp'],
            ],
            [
                'prodavajici' => 'petr.svoboda@example.com',
                'nazev' => 'Matematika pro ekonomy',
                'predmety' => ['4MM101', '4EK112'],
                'cena' => 280,
                'stav' => 'jako nova',
                'dny' => 1,
                'popis' => 'Používal jsem ji jen v prvním semestru, hodí se i na Matematické základy informatiky.',
                'fotografie' => ['matematika.jpg'],
            ],
            [
                'prodavajici' => 'kuba@example.com',
                'nazev' => 'Programování v Javě',
                'predmety' => ['4IT101'],
                'cena' => 450,
                'stav' => 'nova',
                'dny' => 40,
                'popis' => 'Nová, koupil jsem ji omylem dvakrát.',
                'fotografie' => ['java.webp'],
            ],
            [
                'prodavajici' => 'jana.novakova@example.com',
                'nazev' => 'Základy mikroekonomie',
                'predmety' => ['5EN102'],
                'cena' => 220,
                'stav' => 'pouzita',
                'dny' => 6,
                'popis' => 'Zvýrazněné důležité pasáže, bez vepsaných poznámek.',
                'fotografie' => ['mikroekonomie-1.jpg'],
            ],
            [
                'prodavajici' => 'petr.svoboda@example.com',
                'nazev' => 'Management',
                'predmety' => ['3MA101'],
                'cena' => 190,
                'stav' => 'jako nova',
                'dny' => 9,
                'popis' => 'Čtená jednou, bez poznámek.',
                'fotografie' => ['management.webp'],
            ],
            [
                'prodavajici' => 'kuba@example.com',
                'nazev' => 'Finance podniku',
                'predmety' => ['1FP201'],
                'cena' => 350,
                'stav' => 'nova',
                'dny' => 2,
                'popis' => 'Nová, předání u Rajské budovy.',
                'fotografie' => ['finance.webp'],
            ],
            [
                'prodavajici' => 'jana.novakova@example.com',
                'nazev' => 'Manažerské účetnictví I.',
                'predmety' => ['1MU305'],
                'cena' => 300,
                'stav' => 'pouzita',
                'dny' => 25,
                'popis' => 'Poznámky na okrajích, které se mi u zkoušky hodily.',
                'fotografie' => ['manazerske-ucetnictvi.jpg'],
            ],
            [
                'prodavajici' => 'kuba@example.com',
                'nazev' => 'Statistika',
                'predmety' => ['4ST201'],
                'cena' => 400,
                'stav' => 'opotrebovana',
                'dny' => 50,
                'popis' => 'Obálka je opotřebovaná, obsah je v pořádku.',
                'fotografie' => ['statistika-2.jpg'],
            ],
            [
                'prodavajici' => 'petr.svoboda@example.com',
                'nazev' => 'Základy mikroekonomie, sbírka příkladů',
                'predmety' => ['5EN102'],
                'cena' => 120,
                'stav' => null,
                'dny' => 0,
                'popis' => null,
                'fotografie' => ['mikroekonomie-2.jpg'],
            ],
        ];
    }
}
