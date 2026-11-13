<?php

use App\Livewire\VypisInzeratu;
use Livewire\Livewire;

test('z aktivních filtrů jde odebrat jeden předmět', function () {
    Livewire::test(VypisInzeratu::class)
        ->set('predmety', ['1FU201', '4IT101'])
        ->call('odebratPredmet', '1FU201')
        ->assertSet('predmety', ['4IT101']);
});

test('z aktivních filtrů jde odebrat jeden stav', function () {
    Livewire::test(VypisInzeratu::class)
        ->set('stavy', ['nova', 'pouzita'])
        ->call('odebratStav', 'nova')
        ->assertSet('stavy', ['pouzita']);
});
