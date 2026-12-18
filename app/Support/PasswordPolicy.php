<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

class PasswordPolicy
{
    /**
     * Kebijakan password minimum yang dipakai konsisten di seluruh aplikasi.
     */
    public static function rule(): Password
    {
        return Password::min(10)->letters()->numbers();
    }
}
