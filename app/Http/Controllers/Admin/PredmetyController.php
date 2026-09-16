<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Predmet;

class PredmetyController extends Controller
{
    public function index(Request $request)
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
        ]);
    }

    public function destroy(Predmet $predmet)
    {
        if ($predmet->inzeraty()->exists()) {
            return back()->with('error', 'Předmět nelze smazat, má přiřazené inzeráty.');
        }

        $predmet->delete();

        return back()->with('status', 'Předmět byl smazán.');
    }
}
