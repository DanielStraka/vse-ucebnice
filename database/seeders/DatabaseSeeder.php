<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Fotografie;
use App\Models\Inzerat;
use App\Models\Predmet;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::first();

        if (! $user) {
            $this->command->warn('Zaregitruj se přes web');
            return;
        }

        $predmety = [
            Predmet::create(['kod_predmetu' => '4IT101', 'nazev_predmetu' => 'Podniková informatika']),
            Predmet::create(['kod_predmetu' => '4EK201', 'nazev_predmetu' => 'Mikroekonomie']),
            Predmet::create(['kod_predmetu' => '3ST201', 'nazev_predmetu' => 'Statistika']),
        ];

        $inzerat1 = Inzerat::create([
            'user_id' => $user->id,
            'nazev' => 'Podniková informatika - učebnice',
            'popis' => 'Učebnice v dobrém stavu, mírně podtržená tužkou.',
            'cena' => 250,
            'stav_ucebnice' => 'pouzita',
            'stav_inzeratu' => 'aktivni',
        ]);
        $inzerat1->predmety()->attach($predmety[0]->id);

        Fotografie::create([
            'inzerat_id' => $inzerat1->id,
            'cesta_k_souboru' => 'inzeraty/ukazka-1.jpg',
            'poradi' => 0,
        ]);

        $inzerat2 = Inzerat::create([
            'user_id' => $user->id,
            'nazev' => 'Mikroekonomie - kompletní skripta',
            'popis' => 'Sada skript k předmětu, bez zápisků.',
            'cena' => 180,
            'stav_ucebnice' => 'jako nova',
            'stav_inzeratu' => 'aktivni',
        ]);
        $inzerat2->predmety()->attach($predmety[1]->id);

        $inzerat3 = Inzerat::create([
            'user_id' => $user->id,
            'nazev' => 'Statistika - cvičebnice',
            'popis' => 'Starší vydání, funkční a čitelné.',
            'cena' => 120,
            'stav_ucebnice' => 'opotrebovana',
            'stav_inzeratu' => 'aktivni',
        ]);
        $inzerat3->predmety()->attach([$predmety[1]->id, $predmety[2]->id]);
    }
}
