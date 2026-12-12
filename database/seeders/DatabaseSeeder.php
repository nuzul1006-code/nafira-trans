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
        $this->call([
            BusSeeder::class,
            DriverSeeder::class,
        ]);

        $accounts = [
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
            [
                'name' => 'Admin Operasional',
                'email' => 'admin@nafiratrans.com',
                'no_hp' => '087842877701',
                'role' => User::ROLE_ADMIN,
                'google_id' => null,
            ],
            [
                'name' => 'Hanif Fakhru',
                'email' => 'owner@nafiratrans.com',
                'no_hp' => '087842877707',
                'role' => User::ROLE_OWNER,
                'google_id' => null,
            ],
            [
                'name' => 'Staf Operasional',
                'email' => 'karyawan@nafiratrans.com',
                'no_hp' => '087842877702',
                'role' => User::ROLE_KARYAWAN,
                'google_id' => null,
            ],
        ];

        foreach ($accounts as $akun) {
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

        $this->call(BookingScheduleSeeder::class);
    }
}
