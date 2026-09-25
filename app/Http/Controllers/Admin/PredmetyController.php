<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Predmet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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
}
