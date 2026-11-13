<?php

namespace App\Http\Controllers;

use App\Models\Inzerat;
use App\Models\Predmet;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $nejnovejsi = Inzerat::query()
            ->verejne()
            ->with(['user', 'obalka'])
            ->latest()
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('home', [
            'nejnovejsi' => $nejnovejsi,
            'predmety' => Predmet::query()->nabizene()->get(),
        ]);
    }
}
