<?php

test('stránka O nás se zobrazí', function () {
    $this->get(route('o-nas'))
        ->assertOk()
        ->assertSee('Proč vznikl')
        ->assertSee('Plány do budoucna');
});

test('stránka Ochrana osobních údajů se zobrazí i s přehledem cookies', function () {
    $this->get(route('ochrana-udaju'))
        ->assertOk()
        ->assertSee('Správce osobních údajů')
        ->assertSee('XSRF-TOKEN');
});

test('patička obsahuje odkazy na informační stránky', function () {
    $this->get(route('o-nas'))
        ->assertOk()
        ->assertSee(route('ochrana-udaju'))
        ->assertSee('Nejde o oficiální službu');
});
