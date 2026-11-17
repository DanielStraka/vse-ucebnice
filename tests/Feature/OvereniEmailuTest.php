<?php

use App\Models\User;

test('ověření e-mailu jde vypnout proměnnou OVEROVAT_EMAIL', function () {
    $uzivatel = User::factory()->unverified()->make();

    config(['app.overovat_email' => true]);
    expect($uzivatel->hasVerifiedEmail())->toBeFalse();

    config(['app.overovat_email' => false]);
    expect($uzivatel->hasVerifiedEmail())->toBeTrue();
});

test('neověřený uživatel nemůže vytvořit inzerát', function () {
    config(['app.overovat_email' => true]);

    $this->actingAs(User::factory()->unverified()->create())
        ->get(route('inzeraty.create'))
        ->assertRedirect(route('verification.notice'));
});
