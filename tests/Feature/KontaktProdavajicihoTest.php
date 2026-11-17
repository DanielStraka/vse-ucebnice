<?php

use App\Models\Inzerat;
use App\Models\User;

beforeEach(function () {
    $this->prodavajici = User::factory()->make([
        'id' => 999,
        'email' => 'prodavajici@example.com',
        'telefon' => '+420 111 222 333',
        'zobrazit_telefon' => true,
    ]);

    $this->inzerat = (new Inzerat)
        ->forceFill(['id' => 7, 'nazev' => 'Účetnictví I', 'cena' => 110])
        ->setRelation('user', $this->prodavajici);
});

test('nepřihlášený nevidí kontakt a může se přihlásit nebo zaregistrovat', function () {
    $this->blade('<x-kontakt-prodavajiciho :inzerat="$inzerat" />', ['inzerat' => $this->inzerat])
        ->assertSee('Přihlásit se a kontaktovat')
        ->assertSee(route('inzeraty.kontakt', $this->inzerat))
        ->assertSee(route('inzeraty.kontakt.registrace', $this->inzerat))
        ->assertDontSee('prodavajici@example.com')
        ->assertDontSee('111 222 333');
});

test('přihlášený uživatel s neověřeným e-mailem kontakt vidí', function () {
    $this->actingAs(User::factory()->unverified()->make());

    $this->blade('<x-kontakt-prodavajiciho :inzerat="$inzerat" />', ['inzerat' => $this->inzerat])
        ->assertSee('prodavajici@example.com')
        ->assertSee('Kontaktovat prodávajícího');
});

test('přihlášený vidí e-mail, telefon a tlačítko pro kontakt', function () {
    $this->actingAs(User::factory()->make());

    $this->blade('<x-kontakt-prodavajiciho :inzerat="$inzerat" />', ['inzerat' => $this->inzerat])
        ->assertSee('prodavajici@example.com')
        ->assertSee('+420 111 222 333')
        ->assertSee('tel:+420111222333')
        ->assertSee('Kontaktovat prodávajícího');
});

test('telefon se bez souhlasu prodávajícího nezobrazí', function () {
    $this->prodavajici->zobrazit_telefon = false;
    $this->actingAs(User::factory()->make());

    $this->blade('<x-kontakt-prodavajiciho :inzerat="$inzerat" />', ['inzerat' => $this->inzerat])
        ->assertSee('prodavajici@example.com')
        ->assertDontSee('111 222 333');
});

test('u vlastního inzerátu se tlačítko pro kontakt nezobrazí', function () {
    $this->actingAs($this->prodavajici);

    $this->blade('<x-kontakt-prodavajiciho :inzerat="$inzerat" />', ['inzerat' => $this->inzerat])
        ->assertSee('Takto váš kontakt vidí přihlášení uživatelé.')
        ->assertDontSee('Kontaktovat prodávajícího');
});

test('nepřihlášeného pošle kontakt na přihlášení a zapamatuje si návrat', function () {
    $this->get('/inzeraty/7/kontakt')
        ->assertRedirect(route('login'))
        ->assertSessionHas('url.intended', url('/inzeraty/7/kontakt'));
});
