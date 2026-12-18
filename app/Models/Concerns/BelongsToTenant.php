<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    /**
     * Global scope pengaman isolasi tenant untuk admin lembaga.
     * Superadmin, guest, dan proses console tanpa user tidak dibatasi.
     */
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (!Auth::check()) {
                return;
            }

            $user = Auth::user();

            if (($user->role ?? null) === 'admin_lembaga' && !empty($user->kode_lembaga)) {
                $builder->where($builder->qualifyColumn('kode_lembaga'), $user->kode_lembaga);
            }
        });
    }
}
