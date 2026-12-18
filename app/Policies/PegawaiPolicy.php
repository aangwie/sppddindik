<?php

namespace App\Policies;

use App\Models\Pegawai;
use App\Models\User;

class PegawaiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin_lembaga' && !empty($user->kode_lembaga);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function manage(User $user, Pegawai $pegawai): bool
    {
        return $user->role === 'admin_lembaga'
            && !empty($user->kode_lembaga)
            && $pegawai->kode_lembaga === $user->kode_lembaga;
    }

    public function view(User $user, Pegawai $pegawai): bool
    {
        return $this->manage($user, $pegawai);
    }

    public function update(User $user, Pegawai $pegawai): bool
    {
        return $this->manage($user, $pegawai);
    }

    public function delete(User $user, Pegawai $pegawai): bool
    {
        return $this->manage($user, $pegawai);
    }
}
