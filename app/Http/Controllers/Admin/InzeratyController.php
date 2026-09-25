<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inzerat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class InzeratyController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');

        $inzeraty = Inzerat::with('user')
            ->when($search, function ($query, $search) {
                $query->where('nazev', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('admin.inzeraty.index', [
            'inzeraty' => $inzeraty,
            'search' => $search,
        ]);
    }
}
