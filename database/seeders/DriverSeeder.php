<?php

namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    /**
     * Seed the operational bus drivers of PO Nafira Trans.
     */
    public function run(): void
    {
        $drivers = [
            [
                'nama' => 'Slamet Riyadi',
                'no_hp' => '081324550001',
                'no_sim' => 'SIM-B2U-19880101',
                'status' => Driver::STATUS_AKTIF,
            ],
            [
                'nama' => 'Hendro Wijaya',
                'no_hp' => '081324550002',
                'no_sim' => 'SIM-B2U-19900412',
                'status' => Driver::STATUS_AKTIF,
            ],
            [
                'nama' => 'Agus Setiawan',
                'no_hp' => '081324550003',
                'no_sim' => 'SIM-B2U-19870921',
                'status' => Driver::STATUS_AKTIF,
            ],
            [
                'nama' => 'Rudi Hartono',
                'no_hp' => '081324550004',
                'no_sim' => 'SIM-B1U-19931105',
                'status' => Driver::STATUS_AKTIF,
            ],
        ];

        foreach ($drivers as $driver) {
            Driver::updateOrCreate(
                ['no_sim' => $driver['no_sim']],
                $driver
            );
        }
    }
}
