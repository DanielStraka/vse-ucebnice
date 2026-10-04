<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UzivateleController extends Controller
{
    public function index(Request $request): View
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

    public function zmenitStav(User $uzivatel): RedirectResponse
    {
        Gate::authorize('zablokovat', $uzivatel);

        $uzivatel->update([
            'stav_uctu' => $uzivatel->jeZablokovany() ? 'aktivni' : 'zablokovany',
        ]);

        return back()->with('status', $uzivatel->jeZablokovany()
            ? "Uživatel {$uzivatel->name} byl zablokován."
            : "Uživatel {$uzivatel->name} byl odblokován.");
    }

    public function zmenitRoli(User $uzivatel): RedirectResponse
    {
        Gate::authorize('zmenitRoli', $uzivatel);

        $uzivatel->update([
            'role' => $uzivatel->jeAdministrator() ? 'registrovany' : 'administrator',
        ]);

        return back()->with('status', $uzivatel->jeAdministrator()
            ? "Uživatel {$uzivatel->name} je nyní administrátor."
            : "Uživatel {$uzivatel->name} už není administrátor.");
    }
}
