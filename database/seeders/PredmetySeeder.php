<?php

namespace Database\Seeders;

use App\Models\Predmet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PredmetySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $soubor = database_path('seeders/data/predmety-insis.txt');
        $radky = file($soubor, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if ($radky === false) {
            throw new RuntimeException("Soubor {$soubor} se nepodařilo načíst.");
        }

        DB::transaction(function () use ($radky): void {
            foreach ($radky as $radek) {
                if (preg_match('/^(\S+)\s+(.+?)\s+-\s+(?:ZS |LS )?\d{4}\/\d{4}\s+-/u', $radek, $shoda) === 1) {
                    Predmet::create([
                        'kod_predmetu' => $shoda[1],
                        'nazev_predmetu' => $shoda[2],
                    ]);
                }
            }
        });
    }
}
