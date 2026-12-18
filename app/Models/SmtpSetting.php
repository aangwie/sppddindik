<?php

namespace App\Models;

use App\Casts\EncryptedSecret;
use Illuminate\Database\Eloquent\Model;

class SmtpSetting extends Model
{
    protected $fillable = [
        'mail_driver',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
    ];

    protected $hidden = [
        'mail_password',
    ];

    protected $casts = [
        'mail_password' => EncryptedSecret::class,
    ];
}
