<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(BusSeeder::class);

        $pelangganDemo = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@gmail.com',
                'no_hp' => '081234567890',
                'role' => User::ROLE_PELANGGAN,
                'google_id' => 'demo-google-budi-santoso',
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'sitirahma@gmail.com',
                'no_hp' => '085612349876',
                'role' => User::ROLE_PELANGGAN,
                'google_id' => 'demo-google-siti-rahma',
            ],
        ];

        foreach ($pelangganDemo as $akun) {
            User::updateOrCreate(
                ['email' => $akun['email']],
                [
                    'name' => $akun['name'],
                    'no_hp' => $akun['no_hp'],
                    'role' => $akun['role'],
                    'google_id' => $akun['google_id'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('password123'),
                    'is_active' => true,
                ]
            );
        }
    }
}
