<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Golongan;
use App\Models\Jabatan;
use App\Models\Pangkat;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Pangkat Default
        $pangkats = [
            'Non-ASN / Honorer',
            'Juru Muda', 'Juru Muda Tingkat I', 'Juru', 'Juru Tingkat I',
            'Pengatur Muda', 'Pengatur Muda Tingkat I', 'Pengatur', 'Pengatur Tingkat I',
            'Penata Muda', 'Penata Muda Tingkat I', 'Penata', 'Penata Tingkat I',
            'Pembina', 'Pembina Tingkat I', 'Pembina Utama Muda', 'Pembina Utama Madya', 'Pembina Utama',
        ];

        foreach ($pangkats as $p) {
            Pangkat::firstOrCreate(['nama_pangkat' => $p]);
        }

        // 2. Data Golongan Default
        $golongans = [
            '-',
            'I/a', 'I/b', 'I/c', 'I/d',
            'II/a', 'II/b', 'II/c', 'II/d',
            'III/a', 'III/b', 'III/c', 'III/d',
            'IV/a', 'IV/b', 'IV/c', 'IV/d', 'IV/e',
        ];

        foreach ($golongans as $g) {
            Golongan::firstOrCreate(['nama_golongan' => $g]);
        }

        // 3. Data Jabatan Default (Contoh)
        $jabatans = ['Kepala Lembaga', 'Guru Kelas', 'Guru Mata Pelajaran', 'Tenaga Administrasi', 'Operator Lembaga', 'Penjaga Lembaga'];

        foreach ($jabatans as $j) {
            Jabatan::firstOrCreate(['nama_jabatan' => $j]);
        }
    }
}
