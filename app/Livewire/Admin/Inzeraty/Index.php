<?php

namespace App\Livewire\Admin\Inzeraty;

use Livewire\Component;
use App\Models\Inzerat;

class Index extends Component
{
    public function index(Request $request)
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
