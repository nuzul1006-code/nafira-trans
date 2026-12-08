<?php

namespace Database\Seeders;

use App\Models\Bus;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    /**
     * Seed the 6 operational fleet units of PO Nafira Trans.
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
                'deskripsi' => 'Pilihan ideal untuk studi tur sekolah, kampus, dan wisata jarak jauh dengan kenyamanan kursi legrest.',
                'fasilitas' => 'AC, Reclining Seat & Legrest, LED TV, Karaoke, Charging Port, Bagasi Luas',
                'tarif_per_hari' => 3500000,
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrDLEG6UdsfWWGnEGsTKHnoehYXwFOLLwTqfv8lnC5zVu6d_2I0MvhkupnvUNha4VAo8q8ae4c8fdbpzzXKLjEWvWbq-rq4mHaYP48Nn-l9zIKxMsqW1A1-VCNz0n7cL96tosnNG4Pg9IV4S_QOxFb_KxzRledvax8C-7BYQ68P5MgVttDqEZVXoMpfyt-xz3w1BhsY_kORVd-f1LNXGZkSPtHDvXVEVTE_G8WDzgjtrAHLM1kJScwV8',
                'status' => Bus::STATUS_TERSEDIA,
            ],
            [
                'nama_bus' => 'Big Bus Executive SHD 01',
                'kategori' => 'big-exec',
                'label_kategori' => 'Big Bus Executive',
                'plat_nomor' => 'E 7502 NT',
                'kapasitas' => 59,
                'label_kapasitas' => '59 Kursi',
                'deskripsi' => 'Kenyamanan ekstra untuk rombongan besar instansi, ziarah, dan wisata luar kota Jawa–Bali.',
                'fasilitas' => 'AC, Reclining Seat, LED TV, Audio Karaoke, Charging Port, Bagasi Luas',
                'tarif_per_hari' => 3900000,
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrCwAAITYyVJ-32oi74xYVHkc3l2zDOS6xX5vw0aSABFlwWdXF6E_EcX8ylKKd4jutWuaM3rmL9Sh4XqjPvz1nncw3d8_uFeP-wBKZ1uxiDa1nIPM02gUEdzLVcsvOAB-nsjK8f2IA1Fge0VRqpld-tmOCx8PnSaDi6q9IXXRtTdwV4yLo9KE_pGjx0_BrdqYt8kVJ8X6miNWc7yG7y3_Wti7DMEz3jU7FBIZKXC3X00_2nSZN6xF-jEOjhl',
                'status' => Bus::STATUS_TERSEDIA,
            ],
            [
                'nama_bus' => 'Big Bus Executive SHD 02',
                'kategori' => 'big-exec',
                'label_kategori' => 'Big Bus Executive',
                'plat_nomor' => 'E 7503 NT',
                'kapasitas' => 50,
                'label_kapasitas' => '50 Kursi',
                'deskripsi' => 'Kabin luas konfigurasi 2-2 yang lega untuk perjalanan dinas, gathering perusahaan, dan study tour.',
                'fasilitas' => 'AC, Reclining Seat, LED TV, Audio Karaoke, Dispenser, Bagasi Luas',
                'tarif_per_hari' => 3800000,
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrBvyghuCa9slHrnxm1w2xBuLkBFguIs2PgGb3GHbPCo0D-mEbAliTDSQuRMAFLhUHjNwMr08nZJ0uJ_2k4hvrfEkdVzuB9NL-kn9M625Zn9EAaktgCcGvx4o-4EsGEcEKu2czUZNTBBMKy44tX_z3ukHmb_sut1cmx6YuAITykLlXQhdnceTDJ_wwobvcY_IvbGGiXZH-j16AdOH14M3aJw1t44m-tjKbtIWA1KRFioIYlSfHsQz_lEV3QJnA',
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
                'fasilitas' => 'AC, Reclining Seat, LED TV, Karaoke, Charging Port, Bagasi Luas',
                'tarif_per_hari' => 3700000,
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrBCKa8rq-XXeua3QeLp-he4I73vlRWkpETGpyQMdd4axpzUJF3Y8YaJEQCVqnm7N0Pz_aZ8zRHm-Xl7XL5NUqjJmQ8NV_RsvwBjapKXGSuEekuHBOaxsb40fP0mvbBh_H06sLx54AuFqnZCeh3K3htYudkPLlh5PaJ3jxgPC_hYww8s9NsiHAUAMrn0UMQW7lros5K4SAtAO2ThmphY4iZqt9UOnvKDXbpRF4QjO0ABRNQ3zdO5MZLK0ALtVg',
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
                'fasilitas' => 'AC, Reclining Seat, LED TV, Karaoke, Charging Port, Bagasi',
                'tarif_per_hari' => 2400000,
                'foto' => 'https://lh3.googleusercontent.com/aida/ALJJyrBlvqZHX5iyo1Ud3ykRPYw87IVS526d5E3ukeVt2r-N4SpfX0UWYbV6XEjskCbXCBVckuosuj1EmLnr7kzj8djvlIXnyaWxtz3JPks96p5lSXuhoVC6gBnFmzik44tPKrhVmZ8l-LprMj8TDV0r9SLu38smXJ2E-VlTWPcBWiGvj0ajT93rnRYLXKa6qt65BVknUV9VH1AfgUDXlMNCwTFRDOK2KjvfOMOiTE_dXCVYtlh5uN3qS4mWOaeD',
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
