<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Predmet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PredmetyController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');

        $predmety = Predmet::withCount('inzeraty')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kod_predmetu', 'like', "%{$search}%")
                        ->orWhere('nazev_predmetu', 'like', "%{$search}%");
                });
            })
            ->orderBy('kod_predmetu')
            ->get();

        return view('admin.predmety.index', [
            'predmety' => $predmety,
            'search' => $search,
            'pocetNepouzitych' => Predmet::doesntHave('inzeraty')->count(),
        ]);
    }

    public function destroy(Predmet $predmet): RedirectResponse
    {
        if ($predmet->inzeraty()->exists()) {
            return back()->with('error', 'Předmět nelze smazat, má přiřazené inzeráty.');
        }

        $predmet->delete();

        return back()->with('status', 'Předmět byl smazán.');
    }

    public function smazatNepouzite(): RedirectResponse
    {
        $pocet = Predmet::doesntHave('inzeraty')->delete();

        return back()->with('status', "Smazáno nepoužitých předmětů: {$pocet}.");
    }

    public function create(): View
    {
        return view('admin.predmety.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'predmety' => ['required', 'string', 'max:500000'],
        ]);

        $platne = [];
        $neplatneRadky = [];

        foreach (preg_split('/\R/', (string) $request->input('predmety')) ?: [] as $cislo => $radek) {
            if (trim($radek) === '') {
                continue;
            }

            $casti = preg_split('/[\s;:,\-–]+/u', trim($radek), 2) ?: [];
            $kod = mb_strtoupper($casti[0] ?? '');
            $nazev = trim(preg_replace('/\s+-\s+((ZS|LS)\s+)?\d{4}\/\d{4}.*$/u', '', $casti[1] ?? '') ?? '');

            if (str_starts_with(Str::lower(Str::ascii($kod)), 'kod')) {
                continue;
            }

            if (! preg_match('/^[A-Z0-9_]{2,10}$/', $kod) || $nazev === '' || mb_strlen($nazev) > 255) {
                $neplatneRadky[] = $cislo + 1;

                continue;
            }

            $platne[$kod] = ['kod_predmetu' => $kod, 'nazev_predmetu' => $nazev];
        }

        if ($platne === []) {
            return back()->withInput()->with('error', 'Nenašel jsem žádný platný řádek. Každý řádek musí začínat kódem předmětu, za kterým následuje název.');
        }

        $existujici = Predmet::whereIn('kod_predmetu', array_keys($platne))->count();

        foreach (array_chunk(array_values($platne), 500) as $davka) {
            Predmet::upsert($davka, ['kod_predmetu'], ['nazev_predmetu']);
        }

        $zprava = 'Přidáno nových předmětů: '.(count($platne) - $existujici).', aktualizováno: '.$existujici.'.';

        if ($neplatneRadky !== []) {
            $zprava .= ' Přeskočené neplatné řádky: '.implode(', ', $neplatneRadky).'.';
        }

        return redirect()->route('admin.predmety.index')->with('status', $zprava);
    }
}
