<?php

namespace App\Http\Controllers;

use App\Models\Inzerat;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'inzeraty' => Inzerat::with(['user', 'obalka'])
                ->whereHas('user', fn ($query) => $query->where('stav_uctu', 'aktivni'))
                ->latest()
                ->get(),
        ]);
    }
}
