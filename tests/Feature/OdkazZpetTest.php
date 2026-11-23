<?php

use Illuminate\Http\Request;

function prisel(string $odkud): void
{
    app()->instance('request', Request::create(route('inzeraty.index'), server: ['HTTP_REFERER' => $odkud]));
}

test('odkaz zpět vrátí na výpis i s filtry', function () {
    $vypis = route('inzeraty.index', ['predmety' => ['4ST201']]);
    prisel($vypis);

    $this->blade('<x-odkaz-zpet />')
        ->assertSee('Zpět na inzeráty')
        ->assertSee(e($vypis), false);
});

test('odkaz zpět vrátí na moje inzeráty', function () {
    prisel(route('moje-ucebnice.index'));

    $this->blade('<x-odkaz-zpet />')->assertSee('Zpět na moje inzeráty');
});

test('z cizího webu vede odkaz zpět na výpis bez filtrů', function () {
    prisel('https://example.org/inzeraty?hledat=ucetnictvi');

    $this->blade('<x-odkaz-zpet />')
        ->assertSee('Zpět na inzeráty')
        ->assertSee('href="'.route('inzeraty.index').'"', false);
});
