<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inzerat;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'inzeraty' => Inzerat::with(['user', 'obalka'])
                ->where('stav_inzeratu', 'aktivni')
                ->latest()
                ->get(),
        ]);
    }
}
