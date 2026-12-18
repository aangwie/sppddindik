<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KopKhusus extends Model
{
    use BelongsToTenant;

    protected $table = 'kop_khusus';

    protected $fillable = [
        'kode_lembaga',
        'logo',
        'nama_lembaga',
        'alamat_lembaga',
    ];

    public function scopeForLembaga(Builder $query, string $kodeLembaga): Builder
    {
        return $query->where($this->qualifyColumn('kode_lembaga'), $kodeLembaga);
    }
}
