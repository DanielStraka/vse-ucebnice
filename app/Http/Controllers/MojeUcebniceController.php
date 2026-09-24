<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inzerat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MojeUcebniceController extends Controller
{
    public function index(): View
    {
        $inzeraty = Inzerat::with('obalka')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('moje-ucebnice.index', [
            'aktivni' => $inzeraty->where('stav_inzeratu', 'aktivni'),
            'prodane' => $inzeraty->where('stav_inzeratu', 'prodano'),
        ]);
    }

    public function zmenitStav(Inzerat $inzerat): RedirectResponse
    {
        abort_unless($inzerat->user_id === auth()->id(), 403);

        $inzerat->update([
            'stav_inzeratu' => $inzerat->stav_inzeratu === 'aktivni' ? 'prodano' : 'aktivni',
        ]);

        return back()->with('status', 'Stav inzerátu byl změněn.');
    }
}
