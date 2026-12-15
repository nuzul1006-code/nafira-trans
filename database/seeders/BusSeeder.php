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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrDgEloN0lQVKraVuCNB8iMWHWGyckkNKuT_WOqbwIalQGEKd_3MWGIvfSxGHEHi2SZSnmbQsC_gSwgXTNpa301SKSBv2TDX-Y3KXDPe2u-iKaIdl2Qw8GFM5ih_Ko3Q1mvjg7EQYjZ8iEYAp4NOC6EdcjFCcFP2-hs65gUNoeefWPBjYB9MKILHZl8HDDl3cacHyq7sIOANeChMthOoWcymX6MisK104NajW_hE3pZx7k3BNHjqCREM',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrAnolOC0jQsX4jtXXsGs7-bdD7dKQCLjT4QlgZkxI4tCzEHpqLQBayQY-JRbnn41Z0txaPV7NZV66fA7WHYYIBRzJRDj_IIaf981QK4E9x0elcXY5687lijZsOpx9korVaWjkDR6SqNQYixSFYfsdaMnE1UFEzPwu46ToxDJ7d4iHAVbZP7fAVgjaHr_BmW-qerN5a7XBsq4KhYLbm-KnIVSEGqw_uUZ32_bF6ZyRS13r-s7XqTpSorgXUp',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrDIvRwkYNK-mrIEZbIhO1XFJRccRahug5Teq3LaVx-ojTR87G-L3jikHvSbfiwWNSz1ZCWPVb2zCDHuhRSIXa4kgIJHKSzWMlNEGsEq1XJsG9T2JkGj2D8zJV4T3ND-tqOHRQZM39P5jJVhalwNpbr-0LptQCHCjJEWXvrXWs--WawoTYzbFRLuVf8o3rzKQMrr7qIr-U5HwR2boady3Vk90mDaCxaGPDo6KMIHO21L5uKB-0tKKVQxMlkD',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrBnddtlU6-86ADV1sVvf14o5SAWWiMEAKqt5zM5LdVMBQiTdgqHMSFeBqolXQ_Wqjump1Yts-H3sze0XYs9ztK0s0aXiUFkh9004y53U0bgSihzp52x8xrE9UnBWi6Iq0aQ5hUtdzZl6Y5FnObiUyfoPa9V583V-OGYkYtvFWtVuWVk_w7D5GleuYSog4wgvglp_XrAdmPU9omGYCb-vkqZB5ZzjgVPEPFA3Dtm9RlH7SioeAISamcIDaBzOg',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrCaYKR1TlaWIG0EEyHDNGdmsBiamKdSmA18yz4LvLTj9cBDegB3ADM66CXRyoKnRtZ-LzP4CYOHKi_v8pmFd6nOnb4WkoiMUhZ5rQHTQbvLEwaW_cHYl2MqMAVnWMzDkUhLPnnTmGjs3Wf-DW6HaRSySXoFDtguDIp_6yvUp1bhpCm2JKq9kaVLWGk_tZTMN83kp8y2pEwWPU9-9hdNfFY4O00SAGDQlfrV65hZYx50u5b3J-xmebdXCgk1',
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
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrACrmb7xL-YqdEYH84jkkAAQjzMEwMeeDysVbyF00Dvjxe7TnXUhHR9HLoygO7azRx0S6IYa27z2o9EyMwdsUN3IpAspT2XYD_R79gUl-MnxbOu2A6g97m7VGZD0qFF_llqMY2YP9mUC29vjzCC0cmyOKuKWsKeQ3t4VHEPDRZkLGuzNjJEhzlVJMDA_S3GxYHoCyBYWddJUE-oTe_mnb06kT9ogU5ZkiaTwrcvDN_lwBeoHSBN8vY3s_mTlbY',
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
