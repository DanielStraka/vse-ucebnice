<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inzerat;
use Illuminate\Contracts\View\View;

class InzeratController extends Controller
{
    public function show(Inzerat $inzerat): View
    {
        $inzerat->load(['user', 'predmety', 'fotografie']);

        return view('inzeraty.show', [
            'inzerat' => $inzerat,
        ]);
    }
}
