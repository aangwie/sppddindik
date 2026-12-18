<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sppds', function (Blueprint $table) {
            if (!Schema::hasColumn('sppds', 'status')) {
                $table->string('status')->default('Baru')->after('jenis')->index();
            }
        });

        $duplicates = DB::table('sppds')
            ->select('kode_lembaga', 'jenis', 'nomor_surat')
            ->groupBy('kode_lembaga', 'jenis', 'nomor_surat')
            ->havingRaw('COUNT(*) > 1')
            ->limit(1)
            ->exists();

        if (!$duplicates) {
            Schema::table('sppds', function (Blueprint $table) {
                $table->unique(['kode_lembaga', 'jenis', 'nomor_surat'], 'sppds_tenant_jenis_nomor_unique');
            });
        } else {
            Log::warning('Indeks unik nomor surat tidak dibuat karena masih ada data duplikat. Bersihkan duplikat lalu jalankan ulang migrasi.');
        }
    }

    public function down(): void
    {
        Schema::table('sppds', function (Blueprint $table) {
            try {
                $table->dropUnique('sppds_tenant_jenis_nomor_unique');
            } catch (\Throwable $e) {
                // Indeks mungkin tidak pernah dibuat.
            }

            if (Schema::hasColumn('sppds', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
