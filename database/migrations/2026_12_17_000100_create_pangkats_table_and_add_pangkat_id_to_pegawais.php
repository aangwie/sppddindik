<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pangkats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pangkat');
            $table->timestamps();
        });

        Schema::table('pegawais', function (Blueprint $table) {
            $table->foreignId('pangkat_id')->nullable()->after('nama_pegawai')->constrained('pangkats')->nullOnDelete();
        });

        // Pisahkan data lama "Pangkat (Golongan)" menjadi master Pangkat dan Golongan terpisah
        $mapGolonganToPangkat = [];

        foreach (DB::table('golongans')->orderBy('id')->get() as $row) {
            $nama = trim($row->nama_golongan ?? '');

            if (preg_match('/^(.+?)\s*\(([^()]+)\)\s*$/u', $nama, $m)) {
                $namaPangkat = trim($m[1]);
                $namaGolongan = trim($m[2]);

                $pangkatId = DB::table('pangkats')->where('nama_pangkat', $namaPangkat)->value('id');
                if (!$pangkatId) {
                    $pangkatId = DB::table('pangkats')->insertGetId([
                        'nama_pangkat' => $namaPangkat,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('golongans')->where('id', $row->id)->update([
                    'nama_golongan' => $namaGolongan,
                    'updated_at' => now(),
                ]);

                $mapGolonganToPangkat[$row->id] = $pangkatId;
            }
        }

        foreach ($mapGolonganToPangkat as $golonganId => $pangkatId) {
            DB::table('pegawais')->where('golongan_id', $golonganId)->update([
                'pangkat_id' => $pangkatId,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropForeign(['pangkat_id']);
            $table->dropColumn('pangkat_id');
        });

        Schema::dropIfExists('pangkats');
    }
};
