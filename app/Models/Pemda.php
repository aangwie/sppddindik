<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemda extends Model
{
    protected $fillable = [
        'nama_pemda',
        'alamat_pemda',
        'logo',
        'dasar_hukum',
    ];

    protected $casts = [
        'dasar_hukum' => 'array',
    ];
}