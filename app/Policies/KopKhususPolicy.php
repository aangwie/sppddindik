<?php

namespace App\Policies;

use App\Models\KopKhusus;
use App\Models\User;

class KopKhususPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin_lembaga' && !empty($user->kode_lembaga);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function manage(User $user, KopKhusus $kopKhusus): bool
    {
        return $user->role === 'admin_lembaga'
            && !empty($user->kode_lembaga)
            && $kopKhusus->kode_lembaga === $user->kode_lembaga;
    }

    public function view(User $user, KopKhusus $kopKhusus): bool
    {
        return $this->manage($user, $kopKhusus);
    }

    public function update(User $user, KopKhusus $kopKhusus): bool
    {
        return $this->manage($user, $kopKhusus);
    }

    public function delete(User $user, KopKhusus $kopKhusus): bool
    {
        return $this->manage($user, $kopKhusus);
    }
}
