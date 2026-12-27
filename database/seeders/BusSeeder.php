<?php

namespace Database\Seeders;

use App\Models\Bus;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    /**
     * Seed the 6 operational fleet units of PO Nafira Trans (Indramayu).
     */
    public function run(): void
    {
        $armada = [
            [
                'nama_bus' => 'Big Bus Legrest',
                'kategori' => 'big-luxury',
                'label_kategori' => 'Big Bus Luxury',
                'plat_nomor' => 'E 7501 NT',
                'kapasitas' => 32,
                'label_kapasitas' => '32 Kursi (Legrest)',
                'deskripsi' => 'Pilihan ideal untuk studi tur sekolah, kampus, dan wisata jarak jauh dengan sandaran kaki legrest penuh.',
                'fasilitas' => 'AC Dingin, Reclining Seat & Legrest, LED TV & Karaoke, Wi-Fi & USB Port, Bagasi Tembus, Dispenser Air',
                'sasis' => 'Mercedes-Benz OH 1626',
                'tahun_rilis' => '2024 (Euro 4)',
                'konfigurasi_kursi' => '2-2 Reclining + Legrest',
                'tarif_per_hari' => 3500000,
                'foto' => '/images/armada/buspariwisata.webp',
                'status' => Bus::STATUS_TERSEDIA,
            ],
            [
                'nama_bus' => 'Big Bus Pariwisata 59',
                'kategori' => 'big-exec',
                'label_kategori' => 'Big Bus Executive',
                'plat_nomor' => 'E 7502 NT',
                'kapasitas' => 59,
                'label_kapasitas' => '59 Kursi',
                'deskripsi' => 'Kenyamanan ekstra untuk rombongan besar instansi, ziarah, dan wisata luar kota Jawa–Bali.',
                'fasilitas' => 'AC Dingin, Reclining Seat, LED TV, Audio Karaoke, Charging Port, Bagasi Luas',
                'sasis' => 'Hino RK8 R260',
                'tahun_rilis' => '2023 (Euro 4)',
                'konfigurasi_kursi' => '2-3 Standard Pariwisata',
                'tarif_per_hari' => 3900000,
                'foto' => '/images/armada/bigbus.webp',
                'status' => Bus::STATUS_TERSEDIA,
            ],
            [
                'nama_bus' => 'Big Bus Executive SHD 50',
                'kategori' => 'big-exec',
                'label_kategori' => 'Big Bus Executive',
                'plat_nomor' => 'E 7503 NT',
                'kapasitas' => 50,
                'label_kapasitas' => '50 Kursi',
                'deskripsi' => 'Kabin luas konfigurasi 2-2 yang lega untuk perjalanan dinas, gathering perusahaan, dan study tour.',
                'fasilitas' => 'AC Dingin, Reclining Seat, LED TV, Audio Karaoke, Dispenser Air, Bagasi Luas',
                'sasis' => 'Mercedes-Benz OH 1526',
                'tahun_rilis' => '2023 (Euro 4)',
                'konfigurasi_kursi' => '2-2 Executive Seat',
                'tarif_per_hari' => 3800000,
                'foto' => '/images/armada/bigbus2.jpg',
                'status' => Bus::STATUS_TERSEDIA,
            ],
            [
                'nama_bus' => 'Big Bus Pariwisata HDD',
                'kategori' => 'big-exec',
                'label_kategori' => 'Big Bus Pariwisata',
                'plat_nomor' => 'E 7504 NT',
                'kapasitas' => 50,
                'label_kapasitas' => '50 Kursi',
                'deskripsi' => 'Armada Big Bus handal untuk rombongan sekolah, kampus, maupun komunitas wisata lintas provinsi.',
                'fasilitas' => 'AC Dingin, Reclining Seat, LED TV, Karaoke, Charging Port, Bagasi Luas',
                'sasis' => 'Hino RN285 Air Suspension',
                'tahun_rilis' => '2022',
                'konfigurasi_kursi' => '2-2 Executive Seat',
                'tarif_per_hari' => 3700000,
                'foto' => '/images/armada/bigbus3.webp',
                'status' => Bus::STATUS_TERSEDIA,
            ],
            [
                'nama_bus' => 'Medium Bus Pariwisata',
                'kategori' => 'medium',
                'label_kategori' => 'Medium Bus',
                'plat_nomor' => 'E 7505 NT',
                'kapasitas' => 35,
                'label_kapasitas' => '35 Kursi',
                'deskripsi' => 'Lincah dan nyaman untuk wisata alam, rute pegunungan, serta rombongan keluarga besar.',
                'fasilitas' => 'AC Dingin, Reclining Seat, LED TV, Karaoke, Charging Port, Bagasi',
                'sasis' => 'Mitsubishi Fuso Canter FE 84',
                'tahun_rilis' => '2023',
                'konfigurasi_kursi' => '2-2 Medium Pariwisata',
                'tarif_per_hari' => 2400000,
                'foto' => '/images/armada/mediumbus.png',
                'status' => Bus::STATUS_TERSEDIA,
            ],
            [
                'nama_bus' => 'Isuzu Elf Long',
                'kategori' => 'elf',
                'label_kategori' => 'Elf Long',
                'plat_nomor' => 'E 7506 NT',
                'kapasitas' => 19,
                'label_kapasitas' => '19 Kursi',
                'deskripsi' => 'Kabin lega dan praktis untuk liburan keluarga, rombongan kecil, atau perjalanan dinas.',
                'fasilitas' => 'AC Dingin, Reclining Seat, Audio Video, Charging Port',
                'sasis' => 'Isuzu Elf NLR 55 B Lx',
                'tahun_rilis' => '2024',
                'konfigurasi_kursi' => '1-2 / 3 Belakang',
                'tarif_per_hari' => 1450000,
                'foto' => '/images/armada/elf-long.png',
                'status' => Bus::STATUS_TERSEDIA,
            ],
        ];

        foreach ($armada as $unit) {
            Bus::updateOrCreate(
                ['plat_nomor' => $unit['plat_nomor']],
                $unit
            );
        }
    }
}
