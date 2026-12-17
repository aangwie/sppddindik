<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sekolahs', function (Blueprint $table) {
            $table->renameColumn('kode_lembaga', 'kode_lembaga_surat');
        });

        Schema::table('sekolahs', function (Blueprint $table) {
            $table->renameColumn('npsn', 'kode_lembaga');
            $table->renameColumn('nama_sekolah', 'nama_lembaga');
            $table->renameColumn('alamat_sekolah', 'alamat_lembaga');
            $table->renameColumn('email_sekolah', 'email_lembaga');
        });

        Schema::rename('sekolahs', 'lembagas');

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('npsn', 'kode_lembaga');
        });

        Schema::table('pegawais', function (Blueprint $table) {
            $table->renameColumn('npsn_sekolah', 'kode_lembaga');
        });

        Schema::table('sppds', function (Blueprint $table) {
            $table->renameColumn('npsn_sekolah', 'kode_lembaga');
        });

        Schema::table('dasar_hukums', function (Blueprint $table) {
            $table->renameColumn('npsn', 'kode_lembaga');
        });

        DB::table('users')
            ->where('role', 'admin_sekolah')
            ->update(['role' => 'admin_lembaga']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('role', 'admin_lembaga')
            ->update(['role' => 'admin_sekolah']);

        Schema::table('dasar_hukums', function (Blueprint $table) {
            $table->renameColumn('kode_lembaga', 'npsn');
        });

        Schema::table('sppds', function (Blueprint $table) {
            $table->renameColumn('kode_lembaga', 'npsn_sekolah');
        });

        Schema::table('pegawais', function (Blueprint $table) {
            $table->renameColumn('kode_lembaga', 'npsn_sekolah');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('kode_lembaga', 'npsn');
        });

        Schema::rename('lembagas', 'sekolahs');

        Schema::table('sekolahs', function (Blueprint $table) {
            $table->renameColumn('kode_lembaga', 'npsn');
            $table->renameColumn('nama_lembaga', 'nama_sekolah');
            $table->renameColumn('alamat_lembaga', 'alamat_sekolah');
            $table->renameColumn('email_lembaga', 'email_sekolah');
        });

        Schema::table('sekolahs', function (Blueprint $table) {
            $table->renameColumn('kode_lembaga_surat', 'kode_lembaga');
        });
    }
};
