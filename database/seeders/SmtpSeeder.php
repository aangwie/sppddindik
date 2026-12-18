<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SmtpSetting;

class SmtpSeeder extends Seeder
{
    public function run(): void
    {
        $host = env('MAIL_HOST');

        if (!$host) {
            $this->command?->warn(
                'SmtpSeeder dilewati: atur pengaturan SMTP melalui menu Pengaturan Email di dashboard atau environment.'
            );
            return;
        }

        SmtpSetting::updateOrCreate(
            ['id' => 1],
            [
                'mail_driver' => env('MAIL_MAILER', 'smtp'),
                'mail_host' => $host,
                'mail_port' => (string) env('MAIL_PORT', '587'),
                'mail_username' => env('MAIL_USERNAME', ''),
                'mail_password' => env('MAIL_PASSWORD', ''),
                'mail_encryption' => env('MAIL_ENCRYPTION', 'tls'),
                'mail_from_address' => env('MAIL_FROM_ADDRESS', ''),
                'mail_from_name' => env('MAIL_FROM_NAME', env('APP_NAME', 'SPPD')),
            ]
        );
    }
}
