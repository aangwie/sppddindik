<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class AppSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Get a setting value by key
     */
    public static function getValue($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value by key
     */
    public static function setValue($key, $value)
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Ambil rahasia yang disimpan terenkripsi.
     */
    public static function getSecret($key, $default = null)
    {
        $value = self::getValue($key);

        if ($value === null || $value === '') {
            return $default;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Kompatibilitas data lama sebelum migrasi enkripsi berjalan.
            return $value;
        }
    }

    /**
     * Simpan rahasia dalam bentuk terenkripsi.
     */
    public static function setSecret($key, $value)
    {
        return self::setValue($key, Crypt::encryptString($value));
    }
}
