<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function zablokovat(User $admin, User $uzivatel): bool
    {
        return $admin->jeAdministrator()
            && $admin->id !== $uzivatel->id
            && ! $uzivatel->jeAdministrator();
    }

    public function zmenitRoli(User $admin, User $uzivatel): bool
    {
        return $admin->jeAdministrator()
            && $admin->id !== $uzivatel->id
            && ! $uzivatel->jeZablokovany();
    }
}
