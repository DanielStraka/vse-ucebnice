<?php

namespace App\Http\Controllers;

use App\Models\Inzerat;
use App\Models\Predmet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InzeratController extends Controller
{
    public function create(): View
    {
        return view('inzeraty.create', [
            'predmety' => Predmet::orderBy('kod_predmetu')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nazev' => ['required', 'string', 'max:255'],
            'popis' => ['nullable', 'string', 'max:5000'],
            'cena' => ['required', 'integer', 'min:0', 'max:100000'],
            'stav_ucebnice' => ['nullable', Rule::in(array_keys(Inzerat::STAVY_UCEBNICE))],
            'predmety' => ['required', 'array', 'min:1'],
            'predmety.*' => ['integer', 'exists:predmety,id'],
            'fotografie' => ['nullable', 'array', 'max:5'],
            'fotografie.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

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
                        'cesta_k_souboru' => $soubor->store("inzeraty/{$inzerat->id}", 'public'),
                        'poradi' => $poradi,
                    ]);
                }
            }
        });

        return redirect()->route('moje-ucebnice.index')->with('status', 'Inzerát byl zveřejněn.');
    }

    public function show(Inzerat $inzerat): View
    {
        $inzerat->load(['user', 'predmety', 'fotografie']);

        return view('inzeraty.show', [
            'inzerat' => $inzerat,
        ]);
    }
}
