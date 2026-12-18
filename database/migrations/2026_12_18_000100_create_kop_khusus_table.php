<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kop_khusus', function (Blueprint $table) {
            $table->id();
            $table->string('kode_lembaga')->nullable()->index();
            $table->string('logo')->nullable();
            $table->string('nama_lembaga');
            $table->text('alamat_lembaga');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kop_khusus');
    }
};
