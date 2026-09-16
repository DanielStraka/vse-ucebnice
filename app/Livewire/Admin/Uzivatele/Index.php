<?php

namespace App\Livewire\Admin\Uzivatele;

use Livewire\Component;
use App\Models\User;

class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.uzivatele.index', [
            'uzivatele' => User::orderBy('name')->get(),
        ]);
    }
}
