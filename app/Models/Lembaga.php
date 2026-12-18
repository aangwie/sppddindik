<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Lembaga extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'kode_lembaga',
        'nama_lembaga',
        'lokasi_lembaga',
        'alamat_lembaga',
        'email_lembaga',
        'kode_surat',
        'kode_lembaga_surat',
        'dasar_hukum',
    ];

    protected $casts = [
        'dasar_hukum' => 'array',
    ];

    public function dasarHukums()
    {
        return $this->hasMany(DasarHukum::class, 'kode_lembaga', 'kode_lembaga');
    }

    public function getDasarHukumByTahun($tahun)
    {
        return $this->dasarHukums()->where('tahun_anggaran', $tahun)->first();
    }
}
