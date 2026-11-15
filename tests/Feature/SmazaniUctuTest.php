<?php

use App\Models\Inzerat;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

test('smazání účtu smaže i inzeráty a soubory fotek', function () {
    Storage::fake();

    $uzivatel = User::factory()->create();
    $inzerat = Inzerat::forceCreate([
        'user_id' => $uzivatel->id,
        'nazev' => 'Účetnictví I',
        'cena' => 110,
    ]);
    $cesta = 'inzeraty/'.$inzerat->id.'/foto.jpg';
    Storage::put($cesta, 'obsah');
    $inzerat->fotografie()->forceCreate(['cesta_k_souboru' => $cesta]);

    $uzivatel->delete();

    expect(Inzerat::find($inzerat->id))->toBeNull();
    Storage::assertMissing($cesta);
});
