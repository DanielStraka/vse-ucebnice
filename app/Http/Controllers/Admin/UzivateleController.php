<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UzivateleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $uzivatele = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('admin.uzivatele.index', [
            'uzivatele' => $uzivatele,
            'search' => $search,
        ]);
    }
}
