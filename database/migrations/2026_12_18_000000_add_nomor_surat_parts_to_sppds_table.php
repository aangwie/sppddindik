<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sppds', function (Blueprint $table) {
            $table->string('kode_klasifikasi')->nullable()->after('nomor_surat');
            $table->string('nomor_surat_urut')->nullable()->after('kode_klasifikasi');
            $table->string('kode_lembaga_surat')->nullable()->after('nomor_surat_urut');
            $table->string('tahun_surat', 4)->nullable()->after('kode_lembaga_surat');
        });

        // Backfill data lama dari format nomor_surat yang sudah ada.
        DB::table('sppds')->orderBy('id')->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                $nomor = trim((string) ($row->nomor_surat ?? ''));
                if ($nomor === '') {
                    continue;
                }

                $parts = array_map('trim', explode('/', $nomor));
                $tahunDefault = $row->tahun_anggaran
                    ?? ($row->tanggal_surat ? substr((string) $row->tanggal_surat, 0, 4) : date('Y'));

                if (count($parts) >= 4) {
                    $tahun = array_pop($parts);
                    if (!preg_match('/^\d{4}$/', $tahun)) {
                        $tahun = $tahunDefault;
                    }
                    $kodeKlasifikasi = array_shift($parts);
                    $nomorUrut = array_shift($parts);
                    $kodeLembagaSurat = implode('/', $parts);
                } elseif (count($parts) === 3) {
                    $kodeKlasifikasi = $parts[0];
                    $nomorUrut = $parts[1];
                    $kodeLembagaSurat = $parts[2];
                    $tahun = $tahunDefault;
                } else {
                    $kodeKlasifikasi = $parts[0] ?? '';
                    $nomorUrut = '';
                    $kodeLembagaSurat = '';
                    $tahun = $tahunDefault;
                }

                DB::table('sppds')->where('id', $row->id)->update([
                    'kode_klasifikasi' => $kodeKlasifikasi !== '' ? $kodeKlasifikasi : null,
                    'nomor_surat_urut' => $nomorUrut !== '' ? $nomorUrut : null,
                    'kode_lembaga_surat' => $kodeLembagaSurat !== '' ? $kodeLembagaSurat : null,
                    'tahun_surat' => $tahun ? (string) $tahun : null,
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sppds', function (Blueprint $table) {
            $table->dropColumn([
                'kode_klasifikasi',
                'nomor_surat_urut',
                'kode_lembaga_surat',
                'tahun_surat',
            ]);
        });
    }
};
