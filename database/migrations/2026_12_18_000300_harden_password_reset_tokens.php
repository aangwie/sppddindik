<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            if (!Schema::hasColumn('password_reset_tokens', 'expires_at')) {
                $table->timestamp('expires_at')->nullable()->after('created_at');
            }
        });

        // Semua token reset lama disimpan dalam bentuk plaintext dan tanpa kedaluwarsa.
        // Hapus semua token lama, invalidasi sesi aktif, dan rotasi remember_token.
        DB::table('password_reset_tokens')->delete();
        DB::table('sessions')->delete();
        DB::table('users')->update(['remember_token' => null]);
    }

    public function down(): void
    {
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            if (Schema::hasColumn('password_reset_tokens', 'expires_at')) {
                $table->dropColumn('expires_at');
            }
        });
    }
};
