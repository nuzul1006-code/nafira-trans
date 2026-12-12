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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrAvmsqnPuDVLCCH5IceT6Um9sc_bEdaZYwuwhxz2T9KgYTwkiG9tb41naKaCNe7Ow-MRDq_NCfKyn7nbBwUUERYv_Np1laisLieTqED6ZRoEc6Gwmxb01oNm1BqCugXUpuzQrcgKjGF6bm53LyZbD4-QW83V9bWM3uNLjWdiocA7bT9j418IgI8IkaXz8w-qye8HqcIuZssXopsxyKLpR-S8Og1v5Xxh7y6ldgNTXm9wxbJKkleXTxj',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrD19N8v3lNyIFlXXXsv_p0BOhUEWSvRgVFPXqwi_LJSya3tiEwpIQ1BYispp__CNzjXIYTMBDG4ZGtB1h1ooHSx8mqOpjc5wW2pE7xYrR6fiUjb9MJEPaXw9fQv13pO4UlkCHNL7qspTXM_pB5xeRwzP62G6K5tgBGkXryDZE6T3BrHqBjeY9ATey74N75VlyaP2yCrRffrqPN5ESYFlJdX513qEwFZCwUyI49BUIrUKHmPAiH8k_5t3Wrw',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrCwAAITYyVJ-32oi74xYVHkc3l2zDOS6xX5vw0aSABFlwWdXF6E_EcX8ylKKd4jutWuaM3rmL9Sh4XqjPvz1nncw3d8_uFeP-wBKZ1uxiDa1nIPM02gUEdzLVcsvOAB-nsjK8f2IA1Fge0VRqpld-tmOCx8PnSaDi6q9IXXRtTdwV4yLo9KE_pGjx0_BrdqYt8kVJ8X6miNWc7yG7y3_Wti7DMEz3jU7FBIZKXC3X00_2nSZN6xF-jEOjhl',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrBvyghuCa9slHrnxm1w2xBuLkBFguIs2PgGb3GHbPCo0D-mEbAliTDSQuRMAFLhUHjNwMr08nZJ0uJ_2k4hvrfEkdVzuB9NL-kn9M625Zn9EAaktgCcGvx4o-4EsGEcEKu2czUZNTBBMKy44tX_z3ukHmb_sut1cmx6YuAITykLlXQhdnceTDJ_wwobvcY_IvbGGiXZH-j16AdOH14M3aJw1t44m-tjKbtIWA1KRFioIYlSfHsQz_lEV3QJnA',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrC5oVyqvmJjhYtdaFrfiUf4qjqzHvXsql5zyUKu2nrUG0ZidZaKtNjq_I2zPNtQZcFa4x9sPhlPya5IbZrcaA_yAM9Wnafs8sPcBPKygQG5q_vOtfTWHEJit57CVVCWOC_PvOl8m2k9IRC98ACt1Hqwn6NMK0GjrN3te7mYpoz6CoD501uKc5VPnBPXRmA8fectRO76b1VwTndnSfX5382S8RQygqmT4FyfvBh3Fdkr8GvcnbsCN0Q-CbDC',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrA8Emyi_1xkIpVVVkQZEzs4mFhBwV7_z153QEHSGJZ8tHF37nu-ans-QPLjK-DYIO4N2OoPc3af55PYOJvgyptA3e-Jx8-d1n4t3vFcw-O7vG7x0dNucPDgwxc60bn_TvNKC9AETZjKI6UsACepVkeRKi0GRgTBnanr_bhoujkR2H2l-qEzn7lMsQRjDuzbLSMaRn_tsZgokpfGooUGfLbiQT4zyp54P7cGMrGnUlj4OHLpNXGqTm0YkN61Axk',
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
