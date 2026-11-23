<?php

use App\Models\Inzerat;

test('cena inzerátu se zobrazí s mezerou mezi tisíci a s Kč', function () {
    $inzerat = (new Inzerat)->forceFill(['cena' => 1250]);

    $this->blade('<x-cena-inzeratu :inzerat="$inzerat" />', ['inzerat' => $inzerat])
        ->assertSee('Cena')
        ->assertSee('1 250 Kč');
});
