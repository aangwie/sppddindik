<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $map = [
            'Kepala Sekolah' => 'Kepala Lembaga',
            'Operator Sekolah' => 'Operator Lembaga',
            'Penjaga Sekolah' => 'Penjaga Lembaga',
        ];

        foreach ($map as $old => $new) {
            DB::table('jabatans')->where('nama_jabatan', $old)->update(['nama_jabatan' => $new]);
        }
    }

    public function down(): void
    {
        $map = [
            'Kepala Lembaga' => 'Kepala Sekolah',
            'Operator Lembaga' => 'Operator Sekolah',
            'Penjaga Lembaga' => 'Penjaga Sekolah',
        ];

        foreach ($map as $old => $new) {
            DB::table('jabatans')->where('nama_jabatan', $old)->update(['nama_jabatan' => $new]);
        }
    }
};
