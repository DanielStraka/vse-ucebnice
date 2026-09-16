<?php

namespace App\Livewire\Admin\Predmety;

use Livewire\Component;
use App\Models\Predmet;

class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.predmety.index', [
            'predmety' => Predmet::withCount('inzeraty')->orderBy('kod_predmetu')->get(),
        ]);
    }
}
