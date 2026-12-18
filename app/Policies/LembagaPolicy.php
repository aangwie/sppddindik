<?php

namespace App\Policies;

use App\Models\Lembaga;
use App\Models\User;

class LembagaPolicy
{
    public function manage(User $user): bool
    {
        return $user->role === 'superadmin';
    }

    public function viewAny(User $user): bool
    {
        return $this->manage($user);
    }

    public function view(User $user, Lembaga $lembaga): bool
    {
        return $this->manage($user);
    }

    public function update(User $user, Lembaga $lembaga): bool
    {
        return $this->manage($user);
    }

    public function delete(User $user, Lembaga $lembaga): bool
    {
        return $this->manage($user);
    }

    public function resetPassword(User $user, Lembaga $lembaga): bool
    {
        return $this->manage($user);
    }
}
