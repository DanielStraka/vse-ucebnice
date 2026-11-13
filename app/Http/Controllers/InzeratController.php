<?php

namespace App\Http\Controllers;

use App\Models\Fotografie;
use App\Models\Inzerat;
use App\Models\Predmet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InzeratController extends Controller
{
    public function create(): View
    {
        return view('inzeraty.formular', [
            'predmety' => Predmet::orderBy('kod_predmetu')->get(),
            'inzerat' => null,
            'vybranePredmety' => [],
            'fotky' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->pravidla());

        DB::transaction(function () use ($request, $validated) {
            $inzerat = Inzerat::create([
                'user_id' => auth()->id(),
                'nazev' => $validated['nazev'],
                'popis' => $validated['popis'] ?? null,
                'cena' => $validated['cena'],
                'stav_ucebnice' => $validated['stav_ucebnice'] ?? null,
                'stav_inzeratu' => 'aktivni',
            ]);

            $inzerat->predmety()->attach($validated['predmety']);

            $fotografie = $request->file('fotografie');

            if (is_array($fotografie)) {
                foreach ($fotografie as $poradi => $soubor) {
                    $inzerat->fotografie()->create([
                        'cesta_k_souboru' => $soubor->store("inzeraty/{$inzerat->id}"),
                        'poradi' => $poradi,
                    ]);
                }
            }
        });

        return redirect()->route('moje-ucebnice.index')->with('status', 'Inzerát byl zveřejněn.');
    }

    public function show(Inzerat $inzerat): View
    {
        abort_if($inzerat->user->jeZablokovany() && ! auth()->user()?->jeAdministrator(), 404);

        $inzerat->load(['user', 'predmety', 'fotografie']);

        return view('inzeraty.show', [
            'inzerat' => $inzerat,
        ]);
    }

    public function edit(Inzerat $inzerat): View
    {
        Gate::authorize('update', $inzerat);

        $inzerat->load(['predmety', 'fotografie']);

        return view('inzeraty.formular', [
            'inzerat' => $inzerat,
            'predmety' => Predmet::orderBy('kod_predmetu')->get(),
            'vybranePredmety' => $inzerat->predmety->pluck('id')->all(),
            'fotky' => $inzerat->fotografie->sortBy('poradi')->map(fn (Fotografie $foto) => [
                'id' => $foto->id,
                'nahled' => $foto->url,
            ])->values()->all(),
        ]);
    }

    public function update(Request $request, Inzerat $inzerat): RedirectResponse
    {
        Gate::authorize('update', $inzerat);

        $validated = $request->validate([
            ...$this->pravidla(),
            'poradi' => ['nullable', 'array', 'max:5'],
            'poradi.*' => ['string', 'regex:/^[en][0-9]+$/'],
        ]);

        $odebraneSoubory = DB::transaction(function () use ($request, $validated, $inzerat) {
            $inzerat->update([
                'nazev' => $validated['nazev'],
                'popis' => $validated['popis'] ?? null,
                'cena' => $validated['cena'],
                'stav_ucebnice' => $validated['stav_ucebnice'] ?? null,
            ]);

            $inzerat->predmety()->sync($validated['predmety']);

            $noveSoubory = $request->file('fotografie');
            $noveSoubory = is_array($noveSoubory) ? $noveSoubory : [];
            $ponechat = [];

            foreach ($validated['poradi'] ?? [] as $pozice => $klic) {
                $cislo = (int) substr($klic, 1);

                if (str_starts_with($klic, 'e')) {
                    $foto = $inzerat->fotografie()->find($cislo);
                    $foto?->update(['poradi' => $pozice]);
                } elseif (isset($noveSoubory[$cislo])) {
                    $foto = $inzerat->fotografie()->create([
                        'cesta_k_souboru' => $noveSoubory[$cislo]->store("inzeraty/{$inzerat->id}"),
                        'poradi' => $pozice,
                    ]);
                } else {
                    continue;
                }

                if ($foto) {
                    $ponechat[] = $foto->id;
                }
            }

            $odebrane = $inzerat->fotografie()->whereNotIn('id', $ponechat)->get();
            $inzerat->fotografie()->whereNotIn('id', $ponechat)->delete();

            return $odebrane->pluck('cesta_k_souboru')->all();
        });

        Storage::delete($odebraneSoubory);

        return redirect()->route('moje-ucebnice.index')->with('status', 'Změny byly uloženy.');
    }

    public function destroy(Inzerat $inzerat): RedirectResponse
    {
        Gate::authorize('delete', $inzerat);

        $slozka = "inzeraty/{$inzerat->id}";

        $inzerat->delete();
        Storage::deleteDirectory($slozka);

        return back()->with('status', 'Inzerát byl smazán.');
    }

    /**
     * @return array<string, mixed>
     */
    private function pravidla(): array
    {
        return [
            'nazev' => ['required', 'string', 'max:255'],
            'popis' => ['nullable', 'string', 'max:5000'],
            'cena' => ['required', 'integer', 'min:0', 'max:100000'],
            'stav_ucebnice' => ['nullable', Rule::in(array_keys(Inzerat::STAVY_UCEBNICE))],
            'predmety' => ['required', 'array', 'min:1'],
            'predmety.*' => ['integer', 'exists:predmety,id'],
            'fotografie' => ['nullable', 'array', 'max:5'],
            'fotografie.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * Tlačítko Přihlásit se a kontaktovat. Middleware auth si adresu zapamatuje,
     * takže se sem uživatel po přihlášení vrátí a okno se zprávou se otevře samo.
     */
    public function kontakt(Inzerat $inzerat): RedirectResponse
    {
        return to_route('inzeraty.show', ['inzerat' => $inzerat, 'kontakt' => 1]);
    }

    /**
     * Odkaz Zaregistrujte se. Po registraci a ověření e-mailu vrátí uživatele k inzerátu.
     */
    public function kontaktRegistrace(Inzerat $inzerat): RedirectResponse
    {
        redirect()->setIntendedUrl(route('inzeraty.kontakt', $inzerat));

        return to_route('register');
    }
}
