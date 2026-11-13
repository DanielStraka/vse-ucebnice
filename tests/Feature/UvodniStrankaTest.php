<?php

test('úvodní stránka se zobrazí', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Učebnice od studentů pro studenty');
});

test('výpis inzerátů běží na adrese /inzeraty', function () {
    $this->get(route('inzeraty.index'))
        ->assertOk()
        ->assertSeeLivewire('vypis-inzeratu');
});
