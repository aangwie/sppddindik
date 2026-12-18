<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sppds', function (Blueprint $table) {
            $table->string('jenis')->default('sppd')->after('id')->index();
            $table->unsignedBigInteger('kop_khusus_id')->nullable()->after('jenis');
        });
    }

    public function down(): void
    {
        Schema::table('sppds', function (Blueprint $table) {
            $table->dropColumn(['jenis', 'kop_khusus_id']);
        });
    }
};
