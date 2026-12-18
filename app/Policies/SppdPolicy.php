<?php

namespace App\Policies;

use App\Models\Sppd;
use App\Models\User;

class SppdPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin_lembaga', 'superadmin'], true);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function manage(User $user, Sppd $sppd): bool
    {
        if ($user->role === 'superadmin') {
            return true;
        }

        return $user->role === 'admin_lembaga'
            && !empty($user->kode_lembaga)
            && $sppd->kode_lembaga === $user->kode_lembaga;
    }

    public function view(User $user, Sppd $sppd): bool
    {
        return $this->manage($user, $sppd);
    }

    public function update(User $user, Sppd $sppd): bool
    {
        return $this->manage($user, $sppd);
    }

    public function delete(User $user, Sppd $sppd): bool
    {
        return $this->manage($user, $sppd);
    }

    public function print(User $user, Sppd $sppd): bool
    {
        return $this->manage($user, $sppd);
    }
}
