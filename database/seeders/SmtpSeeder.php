<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SmtpSetting;

class SmtpSeeder extends Seeder
{
    public function run(): void
    {
        SmtpSetting::create([
            'mail_host' => 'smtp.gmail.com', // Contoh default
            'mail_port' => '587',
            'mail_username' => 'admin@lembaga.com',
            'mail_password' => 'password123',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'noreply@sppd.com',
            'mail_from_name' => 'Admin SPPD',
        ]);
    }
}
