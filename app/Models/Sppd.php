<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Sppd extends Model
{
    use BelongsToTenant, HasFactory;

    public const JENIS_SPPD = 'sppd';
    public const JENIS_KHUSUS = 'khusus';
    public const STATUS_BARU = 'Baru';

    /**
     * Hanya kolom yang boleh diisi dari input pengguna yang sudah divalidasi.
     * kode_lembaga, jenis, dan status selalu ditetapkan di server.
     */
    protected $fillable = [
        'nomor_surat',
        'kode_klasifikasi',
        'nomor_surat_urut',
        'kode_lembaga_surat',
        'tahun_surat',
        'tanggal_surat',
        'tempat_terbit',
        'pejabat_penerbit',
        'pegawai_id',
        'maksud_tujuan',
        'dasar_surat',
        'instansi_tujuan',
        'kode_rekening',
        'keterangan',
        'asal_keberangkatan',
        'tempat_tujuan',
        'jenis_kendaraan',
        'lama_hari',
        'tanggal_berangkat',
        'tanggal_kembali',
        'hari_pelaksanaan',
        'waktu_pelaksanaan',
        'tahun_anggaran',
        'kop_khusus_id',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_berangkat' => 'date',
        'tanggal_kembali' => 'date',
        'tahun_anggaran' => 'integer',
    ];

    public function scopeForLembaga(Builder $query, string $kodeLembaga): Builder
    {
        return $query->where($this->qualifyColumn('kode_lembaga'), $kodeLembaga);
    }

    public function scopeForJenis(Builder $query, string $jenis): Builder
    {
        return $query->where($this->qualifyColumn('jenis'), $jenis);
    }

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
