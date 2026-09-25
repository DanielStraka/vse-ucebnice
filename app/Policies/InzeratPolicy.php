<?php

namespace App\Policies;

use App\Models\Inzerat;
use App\Models\User;

class InzeratPolicy
{
    public function update(User $user, Inzerat $inzerat): bool
    {
        return $user->id === $inzerat->user_id;
    }

    public function delete(User $user, Inzerat $inzerat): bool
    {
        return $user->id === $inzerat->user_id || $user->role === 'administrator';
    }
}
