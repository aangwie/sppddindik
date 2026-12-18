<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed akun superadmin awal dari environment variable.
     * Tidak ada kredensial default yang ditanam di source code.
     */
    public function run(): void
    {
        $email = env('SEED_SUPERADMIN_EMAIL');
        $password = env('SEED_SUPERADMIN_PASSWORD');

        if (!$email || !$password) {
            $this->command?->warn(
                'DatabaseSeeder dilewati: set SEED_SUPERADMIN_EMAIL dan SEED_SUPERADMIN_PASSWORD terlebih dahulu.'
            );
            return;
        }

        if (strlen((string) $password) < 10) {
            $this->command?->error('SEED_SUPERADMIN_PASSWORD minimal 10 karakter.');
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('SEED_SUPERADMIN_NAME', 'Administrator Pusat'),
                'password' => Hash::make($password),
                'role' => 'superadmin',
                'kode_lembaga' => null,
            ]
        );

        $this->command?->info('Akun superadmin berhasil dibuat/diperbarui dari environment.');
    }
}
