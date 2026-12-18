<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_settings')) {
            DB::table('app_settings')->where('key', 'github_token')->orderBy('id')->each(function ($row) {
                if ($row->value === null || $row->value === '') {
                    return;
                }

                try {
                    Crypt::decryptString($row->value);
                } catch (DecryptException $e) {
                    DB::table('app_settings')
                        ->where('id', $row->id)
                        ->update(['value' => Crypt::encryptString($row->value)]);
                }
            });
        }

        if (Schema::hasTable('smtp_settings')) {
            DB::table('smtp_settings')->orderBy('id')->each(function ($row) {
                if ($row->mail_password === null || $row->mail_password === '') {
                    return;
                }

                try {
                    Crypt::decryptString($row->mail_password);
                } catch (DecryptException $e) {
                    DB::table('smtp_settings')
                        ->where('id', $row->id)
                        ->update(['mail_password' => Crypt::encryptString($row->mail_password)]);
                }
            });
        }
    }

    public function down(): void
    {
        // Sengaja tidak mengembalikan rahasia ke bentuk plaintext.
    }
};
