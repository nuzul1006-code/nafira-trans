<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Bus;
use App\Models\Driver;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingScheduleSeeder extends Seeder
{
    /**
     * Seed initial bookings, payments, and schedules for real-time calendar demo.
     */
    public function run(): void
    {
        $budi = User::where('email', 'budi.santoso@gmail.com')->first();
        $siti = User::where('email', 'sitirahma@gmail.com')->first();

        $legrest = Bus::where('plat_nomor', 'E 7501 NT')->first();
        $big59 = Bus::where('plat_nomor', 'E 7502 NT')->first();
        $medium = Bus::where('plat_nomor', 'E 7505 NT')->first();
        $elf = Bus::where('plat_nomor', 'E 7506 NT')->first();

        $driver1 = Driver::where('no_sim', 'SIM-B2U-19880101')->first();
        $driver2 = Driver::where('no_sim', 'SIM-B2U-19900412')->first();

        if (! $budi || ! $siti || ! $legrest || ! $big59 || ! $medium || ! $elf || ! $driver1 || ! $driver2) {
            return;
        }

        $baseMonth = now()->startOfMonth();

        $samples = [
            [
                'kode_booking' => 'NF-2026-001',
                'user_id' => $budi->id,
                'bus' => $legrest,
                'driver' => $driver1,
                'tgl_mulai' => $baseMonth->copy()->addDays(17),
                'tgl_selesai' => $baseMonth->copy()->addDays(19),
                'tujuan' => 'Yogyakarta & Candi Prambanan',
                'titik_jemput' => 'SMA Negeri 1 Indramayu',
                'jumlah_penumpang' => 30,
                'status' => Booking::STATUS_DIPROSES,
            ],
            [
                'kode_booking' => 'NF-2026-002',
                'user_id' => $siti->id,
                'bus' => $big59,
                'driver' => $driver2,
                'tgl_mulai' => $baseMonth->copy()->addDays(20),
                'tgl_selesai' => $baseMonth->copy()->addDays(21),
                'tujuan' => 'Bandung & Lembang',
                'titik_jemput' => 'Alun-Alun Indramayu',
                'jumlah_penumpang' => 54,
                'status' => Booking::STATUS_DIPROSES,
            ],
            [
                'kode_booking' => 'NF-2026-003',
                'user_id' => $budi->id,
                'bus' => $medium,
                'driver' => $driver1,
                'tgl_mulai' => $baseMonth->copy()->addDays(23),
                'tgl_selesai' => $baseMonth->copy()->addDays(25),
                'tujuan' => 'Dieng Plateau, Wonosobo',
                'titik_jemput' => 'Kec. Jatibarang, Indramayu',
                'jumlah_penumpang' => 32,
                'status' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
            ],
            [
                'kode_booking' => 'NF-2026-004',
                'user_id' => $siti->id,
                'bus' => $elf,
                'driver' => $driver2,
                'tgl_mulai' => $baseMonth->copy()->addDays(26),
                'tgl_selesai' => $baseMonth->copy()->addDays(27),
                'tujuan' => 'Puncak & Taman Safari Bogor',
                'titik_jemput' => 'Pekandangan, Indramayu',
                'jumlah_penumpang' => 17,
                'status' => Booking::STATUS_DIPROSES,
            ],
        ];

        foreach ($samples as $item) {
            /** @var Bus $bus */
            $bus = $item['bus'];
            $days = $item['tgl_mulai']->diffInDays($item['tgl_selesai']) + 1;
            $total = $days * (float) $bus->tarif_per_hari;

            $booking = Booking::updateOrCreate(
                ['kode_booking' => $item['kode_booking']],
                [
                    'user_id' => $item['user_id'],
                    'bus_id' => $bus->id,
                    'tgl_mulai' => $item['tgl_mulai']->toDateString(),
                    'tgl_selesai' => $item['tgl_selesai']->toDateString(),
                    'tujuan' => $item['tujuan'],
                    'titik_jemput' => $item['titik_jemput'],
                    'jumlah_penumpang' => $item['jumlah_penumpang'],
                    'total_biaya' => $total,
                    'batas_bayar' => $item['status'] === Booking::STATUS_MENUNGGU_PEMBAYARAN
                        ? now()->addHours(Booking::BATAS_BAYAR_JAM)
                        : $item['tgl_mulai']->copy()->subDay()->setTime(18, 0),
                    'status' => $item['status'],
                ]
            );

            Payment::updateOrCreate(
                ['order_id' => 'ORD-' . $item['kode_booking']],
                [
                    'booking_id' => $booking->id,
                    'transaction_id' => $item['status'] === Booking::STATUS_DIPROSES ? 'MT-' . $item['kode_booking'] : null,
                    'jumlah' => $total,
                    'metode' => $item['status'] === Booking::STATUS_DIPROSES ? 'QRIS Instan' : 'Midtrans Snap',
                    'status' => $item['status'] === Booking::STATUS_DIPROSES ? Payment::STATUS_BERHASIL : Payment::STATUS_TERTUNDA,
                    'paid_at' => $item['status'] === Booking::STATUS_DIPROSES ? now()->subDay() : null,
                ]
            );

            if ($item['status'] === Booking::STATUS_DIPROSES) {
                Schedule::updateOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'driver_id' => $item['driver']->id,
                        'waktu_berangkat' => $item['tgl_mulai']->copy()->setTime(6, 0),
                        'waktu_kembali' => $item['tgl_selesai']->copy()->setTime(21, 0),
                        'catatan' => 'Penugasan rutin armada ' . $bus->plat_nomor,
                    ]
                );
            }
        }
    }
}
