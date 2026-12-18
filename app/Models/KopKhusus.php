<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KopKhusus extends Model
{
    protected $table = 'kop_khusus';

    protected $fillable = [
        'kode_lembaga',
        'logo',
        'nama_lembaga',
        'alamat_lembaga',
    ];
}
