<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DasarHukum extends Model
{
    use BelongsToTenant, HasFactory;

    protected $fillable = [
        'kode_lembaga',
        'tahun_anggaran',
        'dasar_hukum',
    ];

    protected $casts = [
        'dasar_hukum' => 'array',
        'tahun_anggaran' => 'integer',
    ];

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class, 'kode_lembaga', 'kode_lembaga');
    }
}
