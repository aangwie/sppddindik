<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use BelongsToTenant, HasFactory;

    /**
     * Kolom yang boleh diisi secara massal (Mass Assignment).
     * Sangat penting agar fungsi Create dan Update di Controller berjalan.
     */
    protected $fillable = [
        'kode_lembaga',    // Untuk mengaitkan pegawai dengan lembaga tertentu
        'nama_pegawai',
        'nip',
        'jabatan_id',
        'jabatan_kepegawaian',
        'pangkat_id',
        'golongan_id',
    ];

    public function scopeForLembaga(Builder $query, string $kodeLembaga): Builder
    {
        return $query->where($this->qualifyColumn('kode_lembaga'), $kodeLembaga);
    }

    // Relasi ke Pangkat
    public function pangkat()
    {
        return $this->belongsTo(Pangkat::class, 'pangkat_id');
    }

    // Relasi ke Golongan
    public function golongan()
    {
        return $this->belongsTo(Golongan::class, 'golongan_id');
    }

    // Relasi ke Jabatan
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }
}
