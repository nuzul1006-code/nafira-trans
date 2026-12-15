<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Bus;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingSprint2Test extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_and_staff_is_forbidden_from_customer_booking(): void
    {
        $this->seed();
        $bus = Bus::firstOrFail();

        $this->get(route('pelanggan.pemesanan.create', ['bus' => $bus->id]))
            ->assertRedirect(route('login'));

        $this->get(route('pelanggan.pemesanan.index'))
            ->assertRedirect(route('login'));

        $admin = User::where('email', 'admin@nafiratrans.com')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('pelanggan.pemesanan.create', ['bus' => $bus->id]))
            ->assertStatus(403);
    }

    public function test_booking_form_prefills_query_parameters_and_availability_endpoint_returns_json(): void
    {
        $this->seed();
        $pelanggan = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $elf = Bus::where('plat_nomor', 'E 7506 NT')->firstOrFail();

        $mulai = now()->addDays(40)->toDateString();
        $selesai = now()->addDays(42)->toDateString();

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.pemesanan.create', [
                'bus' => $elf->id,
                'tgl_mulai' => $mulai,
                'tgl_selesai' => $selesai,
            ]))
            ->assertStatus(200)
            ->assertSee('Form Pemesanan Armada')
            ->assertSee($elf->nama_bus)
            ->assertSee($mulai)
            ->assertSee($selesai);

        $this->actingAs($pelanggan)
            ->getJson(route('pelanggan.pemesanan.availability', [
                'bus_id' => $elf->id,
                'tgl_mulai' => $mulai,
                'tgl_selesai' => $selesai,
            ]))
            ->assertStatus(200)
            ->assertExactJson([
                'tersedia' => true,
                'jumlah_hari' => 3,
            ]);
    }

    public function test_customer_can_create_booking_with_server_side_total_and_kode_booking(): void
    {
        $this->seed();
        $pelanggan = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $bus = Bus::where('plat_nomor', 'E 7503 NT')->firstOrFail(); // 50 kursi

        $mulai = now()->addDays(35)->toDateString();
        $selesai = now()->addDays(37)->toDateString(); // 3 hari

        $response = $this->actingAs($pelanggan)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $bus->id,
            'tgl_mulai' => $mulai,
            'tgl_selesai' => $selesai,
            'tujuan' => 'Malang & Batu Jawa Timur',
            'titik_jemput' => 'Kantor Pemda Indramayu',
            'jumlah_penumpang' => 45,
            'catatan' => 'Mohon bus standby pukul 05.30 WIB',
            'setuju' => '1',
        ]);

        $booking = Booking::latest('id')->firstOrFail();
        $response->assertRedirect(route('pelanggan.pemesanan.show', $booking));

        $expectedTotal = 3 * (float) $bus->tarif_per_hari;
        $this->assertMatchesRegularExpression('/^NF-\d{4}-\d{3}$/', (string) $booking->kode_booking);
        $this->assertSame($pelanggan->id, $booking->user_id);
        $this->assertSame($bus->id, $booking->bus_id);
        $this->assertSame(Booking::STATUS_MENUNGGU_PEMBAYARAN, $booking->status);
        $this->assertEqualsWithDelta($expectedTotal, (float) $booking->total_biaya, 0.01);
        $this->assertTrue($booking->batas_bayar->isFuture());

        // Endpoint ketersediaan kini melaporkan jadwal tersebut sudah terisi
        $this->actingAs($pelanggan)
            ->getJson(route('pelanggan.pemesanan.availability', [
                'bus_id' => $bus->id,
                'tgl_mulai' => $mulai,
                'tgl_selesai' => $selesai,
            ]))
            ->assertStatus(200)
            ->assertJson(['tersedia' => false]);
    }

    public function test_anti_double_booking_rejects_overlapping_dates_on_same_bus_and_allows_other_bus_or_adjacent_dates(): void
    {
        $this->seed();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $siti = User::where('email', 'sitirahma@gmail.com')->firstOrFail();
        $busA = Bus::where('plat_nomor', 'E 7503 NT')->firstOrFail();
        $busB = Bus::where('plat_nomor', 'E 7504 NT')->firstOrFail();

        $base = now()->addDays(50);
        $d10 = $base->copy()->toDateString();
        $d12 = $base->copy()->addDays(2)->toDateString();

        // Pesanan pertama pada Bus A (d10 s.d. d12) berhasil
        $this->actingAs($budi)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $busA->id,
            'tgl_mulai' => $d10,
            'tgl_selesai' => $d12,
            'tujuan' => 'Semarang',
            'titik_jemput' => 'Alun-Alun Indramayu',
            'jumlah_penumpang' => 40,
            'setuju' => '1',
        ])->assertSessionHasNoErrors();

        $overlappingRanges = [
            [$d10, $d12], // sama persis
            [$base->copy()->subDay()->toDateString(), $d10], // irisan awal
            [$d12, $base->copy()->addDays(4)->toDateString()], // irisan akhir
            [$base->copy()->subDays(2)->toDateString(), $base->copy()->addDays(5)->toDateString()], // melingkupi
        ];

        foreach ($overlappingRanges as [$mulai, $selesai]) {
            $this->actingAs($siti)
                ->from(route('pelanggan.pemesanan.create'))
                ->post(route('pelanggan.pemesanan.store'), [
                    'bus_id' => $busA->id,
                    'tgl_mulai' => $mulai,
                    'tgl_selesai' => $selesai,
                    'tujuan' => 'Solo',
                    'titik_jemput' => 'Jatibarang, Indramayu',
                    'jumlah_penumpang' => 35,
                    'setuju' => '1',
                ])
                ->assertRedirect(route('pelanggan.pemesanan.create'))
                ->assertSessionHasErrors('tgl_mulai');
        }

        // Bus berbeda (Bus B) pada tanggal yang sama tetap diperbolehkan
        $this->actingAs($siti)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $busB->id,
            'tgl_mulai' => $d10,
            'tgl_selesai' => $d12,
            'tujuan' => 'Solo',
            'titik_jemput' => 'Jatibarang, Indramayu',
            'jumlah_penumpang' => 35,
            'setuju' => '1',
        ])->assertSessionHasNoErrors();

        // Bus A pada tanggal bersebelahan (d13 s.d. d14) tidak bentrok dan berhasil
        $this->actingAs($siti)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $busA->id,
            'tgl_mulai' => $base->copy()->addDays(3)->toDateString(),
            'tgl_selesai' => $base->copy()->addDays(4)->toDateString(),
            'tujuan' => 'Cirebon & Kuningan',
            'titik_jemput' => 'Karangampel, Indramayu',
            'jumlah_penumpang' => 35,
            'setuju' => '1',
        ])->assertSessionHasNoErrors();
    }

    public function test_expired_unpaid_booking_is_auto_cancelled_and_releases_dates(): void
    {
        $this->seed();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $siti = User::where('email', 'sitirahma@gmail.com')->firstOrFail();
        $bus = Bus::where('plat_nomor', 'E 7504 NT')->firstOrFail();

        $mulai = now()->addDays(60)->toDateString();
        $selesai = now()->addDays(61)->toDateString();

        $expiredBooking = Booking::create([
            'kode_booking' => 'NF-2026-901',
            'user_id' => $budi->id,
            'bus_id' => $bus->id,
            'tgl_mulai' => $mulai,
            'tgl_selesai' => $selesai,
            'tujuan' => 'Anyer Banten',
            'titik_jemput' => 'Indramayu Kota',
            'jumlah_penumpang' => 30,
            'total_biaya' => 2 * (float) $bus->tarif_per_hari,
            'batas_bayar' => now()->subMinutes(5),
            'status' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
        ]);

        $payment = Payment::create([
            'booking_id' => $expiredBooking->id,
            'order_id' => 'ORD-NF-2026-901',
            'jumlah' => $expiredBooking->total_biaya,
            'status' => Payment::STATUS_TERTUNDA,
        ]);

        // Siti memesan bus dan tanggal yang sama -> berhasil karena pesanan Budi sudah kedaluwarsa
        $this->actingAs($siti)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $bus->id,
            'tgl_mulai' => $mulai,
            'tgl_selesai' => $selesai,
            'tujuan' => 'Pangandaran',
            'titik_jemput' => 'Pekandangan, Indramayu',
            'jumlah_penumpang' => 40,
            'setuju' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertSame(Booking::STATUS_DIBATALKAN, $expiredBooking->fresh()->status);
        $this->assertSame(Payment::STATUS_KEDALUWARSA, $payment->fresh()->status);
    }

    public function test_validation_rejects_same_day_h0_invalid_date_order_over_capacity_inactive_bus_and_unaccepted_terms(): void
    {
        $this->seed();
        $pelanggan = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $elf = Bus::where('plat_nomor', 'E 7506 NT')->firstOrFail(); // 19 kursi

        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();
        $next3 = now()->addDays(3)->toDateString();

        // 1. Pelanggaran H-1 (pesan untuk hari ini)
        $this->actingAs($pelanggan)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $elf->id,
            'tgl_mulai' => $today,
            'tgl_selesai' => $tomorrow,
            'tujuan' => 'Bandung',
            'titik_jemput' => 'Indramayu',
            'jumlah_penumpang' => 10,
            'setuju' => '1',
        ])->assertSessionHasErrors('tgl_mulai');

        // 2. tgl_selesai lebih awal dari tgl_mulai
        $this->actingAs($pelanggan)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $elf->id,
            'tgl_mulai' => $next3,
            'tgl_selesai' => $tomorrow,
            'tujuan' => 'Bandung',
            'titik_jemput' => 'Indramayu',
            'jumlah_penumpang' => 10,
            'setuju' => '1',
        ])->assertSessionHasErrors('tgl_selesai');

        // 3. Jumlah penumpang melebihi kapasitas Elf (25 > 19)
        $this->actingAs($pelanggan)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $elf->id,
            'tgl_mulai' => now()->addDays(45)->toDateString(),
            'tgl_selesai' => now()->addDays(46)->toDateString(),
            'tujuan' => 'Bandung',
            'titik_jemput' => 'Indramayu',
            'jumlah_penumpang' => 25,
            'setuju' => '1',
        ])->assertSessionHasErrors('jumlah_penumpang');

        // 4. Syarat & ketentuan belum dicentang
        $this->actingAs($pelanggan)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $elf->id,
            'tgl_mulai' => now()->addDays(45)->toDateString(),
            'tgl_selesai' => now()->addDays(46)->toDateString(),
            'tujuan' => 'Bandung',
            'titik_jemput' => 'Indramayu',
            'jumlah_penumpang' => 15,
        ])->assertSessionHasErrors('setuju');

        // 5. Armada sedang tidak tersedia / perawatan
        $elf->update(['status' => 'Perawatan']);
        $this->actingAs($pelanggan)->post(route('pelanggan.pemesanan.store'), [
            'bus_id' => $elf->id,
            'tgl_mulai' => now()->addDays(45)->toDateString(),
            'tgl_selesai' => now()->addDays(46)->toDateString(),
            'tujuan' => 'Bandung',
            'titik_jemput' => 'Indramayu',
            'jumlah_penumpang' => 15,
            'setuju' => '1',
        ])->assertSessionHasErrors('bus_id');
    }

    public function test_customer_history_filtering_ownership_protection_and_self_cancellation_rules(): void
    {
        $this->seed();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $siti = User::where('email', 'sitirahma@gmail.com')->firstOrFail();

        $budiPaidBooking = Booking::where('kode_booking', 'NF-2026-001')->firstOrFail(); // Diproses
        $budiUnpaidBooking = Booking::where('kode_booking', 'NF-2026-003')->firstOrFail(); // Menunggu pembayaran
        $sitiBooking = Booking::where('kode_booking', 'NF-2026-002')->firstOrFail();

        // Riwayat Budi menampilkan miliknya sendiri dan tidak menampilkan pesanan Siti
        $this->actingAs($budi)
            ->get(route('pelanggan.pemesanan.index'))
            ->assertStatus(200)
            ->assertSee('NF-2026-001')
            ->assertSee('NF-2026-003')
            ->assertDontSee('NF-2026-002');

        // Filter status waiting hanya menampilkan pesanan Menunggu pembayaran
        $this->actingAs($budi)
            ->get(route('pelanggan.pemesanan.index', ['status' => 'waiting']))
            ->assertStatus(200)
            ->assertSee('NF-2026-003')
            ->assertDontSee('NF-2026-001');

        // Budi tidak boleh melihat atau membatalkan pesanan milik Siti (403)
        $this->actingAs($budi)
            ->get(route('pelanggan.pemesanan.show', $sitiBooking))
            ->assertStatus(403);

        $this->actingAs($budi)
            ->post(route('pelanggan.pemesanan.cancel', $sitiBooking))
            ->assertStatus(403);

        // Budi tidak boleh membatalkan mandiri pesanan yang sudah Diproses
        $this->actingAs($budi)
            ->from(route('pelanggan.pemesanan.show', $budiPaidBooking))
            ->post(route('pelanggan.pemesanan.cancel', $budiPaidBooking))
            ->assertRedirect(route('pelanggan.pemesanan.show', $budiPaidBooking))
            ->assertSessionHasErrors('booking');

        $this->assertSame(Booking::STATUS_DIPROSES, $budiPaidBooking->fresh()->status);

        // Budi membatalkan pesanan Menunggu pembayaran -> berhasil & tanggal kembali tersedia
        $busId = $budiUnpaidBooking->bus_id;
        $tglMulai = $budiUnpaidBooking->tgl_mulai->toDateString();
        $tglSelesai = $budiUnpaidBooking->tgl_selesai->toDateString();

        $this->actingAs($budi)
            ->post(route('pelanggan.pemesanan.cancel', $budiUnpaidBooking))
            ->assertRedirect(route('pelanggan.pemesanan.index'));

        $this->assertSame(Booking::STATUS_DIBATALKAN, $budiUnpaidBooking->fresh()->status);
        $this->assertFalse(Booking::cekDoubleBooking($busId, $tglMulai, $tglSelesai));
    }
}
