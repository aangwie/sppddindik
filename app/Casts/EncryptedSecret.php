<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

/**
 * Cast rahasia yang selalu disimpan terenkripsi, namun tetap dapat membaca
 * data plaintext lama sebelum migrasi enkripsi dijalankan.
 */
class EncryptedSecret implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return $value === '' ? '' : null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Kompatibilitas data lama sebelum migrasi enkripsi berjalan.
            return $value;
        }
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        // Hindari enkripsi ganda jika nilai sudah berasal dari database terenkripsi.
        try {
            Crypt::decryptString($value);

            return $value;
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return Crypt::encryptString((string) $value);
        }
    }
}
