<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use App\Models\SmtpSetting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

   // app/Providers/AppServiceProvider.php

public function boot(): void
{
    Schema::defaultStringLength(191);

    // Cek tabel ada atau tidak (mencegah error saat migrate fresh)
    if (Schema::hasTable('smtp_settings')) {
        $mail = SmtpSetting::first();

        if ($mail) {
            $config = [
                // PERBAIKAN DISINI: Gunakan 'transport', bukan 'driver'
                'transport' => $mail->mail_driver, // isinya 'smtp'
                'host'       => $mail->mail_host,
                'port'       => $mail->mail_port,
                'username'   => $mail->mail_username,
                'password'   => $mail->mail_password,
                'encryption' => $mail->mail_encryption,
                'timeout'    => null,
                'auth_mode'  => null,
            ];

            // Set konfigurasi mailer 'smtp'
            Config::set('mail.mailers.smtp', $config);
            
            // Paksa default mailer menggunakan smtp
            Config::set('mail.default', 'smtp');

            // Set Global "From" address
            Config::set('mail.from', [
                'address' => $mail->mail_from_address,
                'name'    => $mail->mail_from_name,
            ]);
        }
    }
}
}
