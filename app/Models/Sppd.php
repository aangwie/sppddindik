<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sppd extends Model
{
    use HasFactory;

    protected $guarded = ['id']; // Semua kolom boleh diisi kecuali ID

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_berangkat' => 'date',
        'tanggal_kembali' => 'date',
        'tahun_anggaran' => 'integer',
    ];

    // Relasi ke Pegawai (Untuk ambil Nama & NIP)
    // public function pegawai()
    // {
    //     return $this->belongsTo(Pegawai::class, 'pegawai_id');
    // }

    public function pegawais()
    {
        return $this->belongsToMany(Pegawai::class, 'sppd_pegawai', 'sppd_id', 'pegawai_id');
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class, 'kode_lembaga', 'kode_lembaga');
    }

    public function kopKhusus()
    {
        return $this->belongsTo(KopKhusus::class, 'kop_khusus_id');
    }
}
