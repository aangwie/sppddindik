<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Administrator Pusat',
            'email' => 'wirawan.aang5@gmail.com',
            'password' => Hash::make('A4n6w!r4w4n'), // Password default
            'role' => 'superadmin',
            'kode_lembaga' => null, // Superadmin tidak terikat lembaga
        ]);
    }
}
