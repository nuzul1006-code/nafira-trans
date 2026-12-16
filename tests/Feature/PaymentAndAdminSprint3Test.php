<?php

namespace Tests\Feature;

use App\Mail\BookingInvoicePaidMail;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Driver;
use App\Models\IncidentReport;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PaymentAndAdminSprint3Test extends TestCase
{
    use RefreshDatabase;

    private function makeBooking(User $user, string $plat = 'E 7503 NT', int $offsetDays = 70): Booking
    {
        $bus = Bus::where('plat_nomor', $plat)->firstOrFail();

        return Booking::insertBooking($user, [
            'bus_id' => $bus->id,
            'tgl_mulai' => now()->addDays($offsetDays)->toDateString(),
            'tgl_selesai' => now()->addDays($offsetDays + 1)->toDateString(),
            'tujuan' => 'Malang & Batu',
            'titik_jemput' => 'Alun-Alun Indramayu',
            'jumlah_penumpang' => 40,
        ]);
    }

    public function test_new_booking_automatically_creates_pending_midtrans_payment_and_payment_page_loads(): void
    {
        $this->seed();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $booking = $this->makeBooking($budi);

        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'status' => Payment::STATUS_TERTUNDA,
        ]);

        $this->actingAs($budi)
            ->get(route('pelanggan.pembayaran.show', $booking))
            ->assertStatus(200)
            ->assertSee('Selesaikan Pembayaran via Midtrans Snap')
            ->assertSee($booking->kode_booking)
            ->assertSee('Virtual Account');
    }

    public function test_customer_simulated_payment_marks_booking_processed_and_sends_invoice_email_once(): void
    {
        Mail::fake();
        $this->seed();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $booking = $this->makeBooking($budi);

        $this->actingAs($budi)
            ->post(route('pelanggan.pembayaran.simulasi', $booking), ['metode' => 'QRIS Instan'])
            ->assertRedirect(route('pelanggan.pembayaran.sukses', $booking));

        $booking->refresh();
        $this->assertSame(Booking::STATUS_DIPROSES, $booking->status);
        $payment = $booking->paidPayment();
        $this->assertNotNull($payment);
        $this->assertSame('QRIS Instan', $payment->metode);
        $this->assertNotNull($payment->paid_at);

        Mail::assertSent(BookingInvoicePaidMail::class, 1);

        // Idempoten: bayar ulang tidak mengirim email kedua
        $this->actingAs($budi)
            ->post(route('pelanggan.pembayaran.simulasi', $booking), ['metode' => 'QRIS Instan']);
        Mail::assertSent(BookingInvoicePaidMail::class, 1);

        $this->actingAs($budi)
            ->get(route('pelanggan.pembayaran.sukses', $booking))
            ->assertStatus(200)
            ->assertSee('Transaksi Lunas');
    }

    public function test_invoice_pdf_is_real_pdf_and_only_available_when_paid_and_owned(): void
    {
        Mail::fake();
        $this->seed();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $siti = User::where('email', 'sitirahma@gmail.com')->firstOrFail();
        $booking = $this->makeBooking($budi);

        // Belum lunas -> dialihkan ke halaman pembayaran
        $this->actingAs($budi)
            ->get(route('pelanggan.pemesanan.invoice.pdf', $booking))
            ->assertRedirect(route('pelanggan.pembayaran.show', $booking));

        $this->actingAs($budi)->post(route('pelanggan.pembayaran.simulasi', $booking), ['metode' => 'GoPay']);

        $response = $this->actingAs($budi)->get(route('pelanggan.pemesanan.invoice.pdf', $booking));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $response->getContent());
        $this->assertStringContainsString('%%EOF', $response->getContent());

        $this->actingAs($budi)
            ->get(route('pelanggan.pemesanan.invoice', $booking))
            ->assertStatus(200)
            ->assertSee('LUNAS')
            ->assertSee($booking->kode_booking);

        // Pelanggan lain dilarang
        $this->actingAs($siti)->get(route('pelanggan.pemesanan.invoice.pdf', $booking))->assertStatus(403);
        $this->actingAs($siti)->get(route('pelanggan.pembayaran.show', $booking))->assertStatus(403);
    }

    public function test_midtrans_webhook_rejects_invalid_signature_and_accepts_valid_sha512_settlement(): void
    {
        Mail::fake();
        config(['services.midtrans.server_key' => 'SB-Mid-server-TEST']);
        $this->seed();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $booking = $this->makeBooking($budi);
        $payment = $booking->payments()->firstOrFail();

        $payload = [
            'order_id' => $payment->order_id,
            'status_code' => '200',
            'gross_amount' => number_format((float) $payment->jumlah, 2, '.', ''),
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'transaction_id' => 'MT-TEST-0001',
            'fraud_status' => 'accept',
            'va_numbers' => [['bank' => 'bca', 'va_number' => '80770812']],
        ];

        $this->postJson(route('midtrans.webhook'), $payload + ['signature_key' => 'salah'])
            ->assertStatus(403);
        $this->assertSame(Booking::STATUS_MENUNGGU_PEMBAYARAN, $booking->fresh()->status);

        $signature = hash('sha512', $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . 'SB-Mid-server-TEST');

        $this->postJson(route('midtrans.webhook'), $payload + ['signature_key' => $signature])
            ->assertStatus(200)
            ->assertJson([
                'payment_status' => Payment::STATUS_BERHASIL,
                'booking_status' => Booking::STATUS_DIPROSES,
            ]);

        $this->assertSame('BCA Virtual Account', $payment->fresh()->metode);
        $this->assertSame('MT-TEST-0001', $payment->fresh()->transaction_id);
        Mail::assertSent(BookingInvoicePaidMail::class, 1);

        // Webhook berulang tetap idempoten (email tidak terkirim lagi)
        $this->postJson(route('midtrans.webhook'), $payload + ['signature_key' => $signature])->assertStatus(200);
        Mail::assertSent(BookingInvoicePaidMail::class, 1);
    }

    public function test_midtrans_webhook_expire_cancels_unpaid_booking_and_releases_dates(): void
    {
        config(['services.midtrans.server_key' => 'SB-Mid-server-TEST']);
        $this->seed();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $booking = $this->makeBooking($budi);
        $payment = $booking->payments()->firstOrFail();

        $payload = [
            'order_id' => $payment->order_id,
            'status_code' => '202',
            'gross_amount' => number_format((float) $payment->jumlah, 2, '.', ''),
            'transaction_status' => 'expire',
            'payment_type' => 'qris',
        ];
        $payload['signature_key'] = hash('sha512', $payload['order_id'] . '202' . $payload['gross_amount'] . 'SB-Mid-server-TEST');

        $this->postJson(route('midtrans.webhook'), $payload)->assertStatus(200);

        $this->assertSame(Booking::STATUS_DIBATALKAN, $booking->fresh()->status);
        $this->assertSame(Payment::STATUS_KEDALUWARSA, $payment->fresh()->status);
        $this->assertFalse(Booking::cekDoubleBooking($booking->bus_id, $booking->tgl_mulai->toDateString(), $booking->tgl_selesai->toDateString()));
    }

    public function test_admin_dashboard_and_all_management_pages_render_for_admin_only(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@nafiratrans.com')->firstOrFail();
        $pelanggan = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $bus = Bus::firstOrFail();
        $driver = Driver::firstOrFail();
        $schedule = Schedule::firstOrFail();
        $booking = Booking::firstOrFail();
        $incident = IncidentReport::create([
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
            'jenis' => 'Kendala Ban',
            'is_panic' => true,
            'deskripsi' => 'Uji panic',
            'latitude' => -6.3276,
            'longitude' => 108.3249,
            'status' => IncidentReport::STATUS_DIKIRIM,
        ]);

        $pages = [
            route('admin.dashboard') => 'Dashboard Admin Nafira Trans',
            route('admin.armada.index') => 'Kelola 6 Unit Armada Bus',
            route('admin.armada.create') => 'Tambah Armada Bus',
            route('admin.armada.show', $bus) => $bus->plat_nomor,
            route('admin.armada.edit', $bus) => 'Edit Armada',
            route('admin.pengemudi.index') => 'Kelola Pengemudi',
            route('admin.pengemudi.create') => 'Tambah Data Pengemudi',
            route('admin.pengemudi.show', $driver) => $driver->nama,
            route('admin.jadwal.index') => 'Kelola Jadwal',
            route('admin.jadwal.create') => 'Tambah Jadwal Pengemudi',
            route('admin.jadwal.show', $schedule) => 'Detail Jadwal',
            route('admin.pemesanan.index') => 'Kelola Pemesanan Pelanggan',
            route('admin.pemesanan.show', $booking) => $booking->kode_booking,
            route('admin.pemesanan.invoice', $booking) => 'E-Invoice',
            route('admin.pembayaran.index') => 'Kelola Pembayaran Midtrans',
            route('admin.pengguna.index') => 'Kelola Pelanggan',
            route('admin.pengguna.create') => 'Tambah Akun Staf Internal',
            route('admin.kejadian.index') => 'Kelola Laporan Kejadian',
            route('admin.kejadian.show', $incident) => 'LPR-' . str_pad((string) $incident->id, 3, '0', STR_PAD_LEFT),
        ];

        foreach ($pages as $url => $expected) {
            $this->actingAs($admin)->get($url)->assertStatus(200)->assertSee($expected, false);
        }

        $this->actingAs($admin)->get(route('admin.pemesanan.invoice.pdf', $booking))->assertStatus(200)->assertHeader('Content-Type', 'application/pdf');

        // RBAC: pelanggan dan guest tidak boleh masuk
        $this->actingAs($pelanggan)->get(route('admin.armada.index'))->assertStatus(403);
        $this->actingAs($pelanggan)->get(route('admin.pembayaran.index'))->assertStatus(403);
        auth()->logout();
        $this->get(route('admin.pemesanan.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_create_update_and_guard_delete_fleet_units(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@nafiratrans.com')->firstOrFail();

        $payload = [
            'nama_bus' => 'Big Bus Luxury VIP',
            'kategori' => 'big-exec',
            'plat_nomor' => 'e 7507 nt',
            'kapasitas' => 45,
            'tarif_per_hari' => '3.800.000',
            'status' => 'Tersedia',
            'fasilitas' => 'AC Dingin, LED TV',
        ];

        $this->actingAs($admin)->post(route('admin.armada.store'), $payload)->assertRedirect(route('admin.armada.index'));
        $bus = Bus::where('plat_nomor', 'E 7507 NT')->firstOrFail();
        $this->assertSame('Big Bus Executive', $bus->label_kategori);
        $this->assertEquals(3800000, (int) $bus->tarif_per_hari);
        $this->assertSame('45 Kursi', $bus->label_kapasitas);

        // Plat nomor harus unik
        $this->actingAs($admin)->post(route('admin.armada.store'), $payload)->assertSessionHasErrors('plat_nomor');

        $this->actingAs($admin)->put(route('admin.armada.update', $bus), array_merge($payload, [
            'nama_bus' => 'Big Bus Luxury VIP 2',
            'status' => 'Perawatan',
        ]))->assertRedirect(route('admin.armada.index'));
        $this->assertSame('Perawatan', $bus->fresh()->status);

        // Armada dengan pesanan aktif tidak dapat dihapus
        $busAktif = Booking::where('status', Booking::STATUS_DIPROSES)->firstOrFail()->bus;
        $this->actingAs($admin)->delete(route('admin.armada.destroy', $busAktif))->assertSessionHasErrors('armada');
        $this->assertDatabaseHas('bus', ['id' => $busAktif->id]);

        // Armada baru tanpa pesanan dapat dihapus
        $this->actingAs($admin)->delete(route('admin.armada.destroy', $bus))->assertRedirect(route('admin.armada.index'));
        $this->assertDatabaseMissing('bus', ['id' => $bus->id]);
    }

    public function test_admin_schedule_blocks_overlapping_driver_assignment_and_allows_free_slot(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@nafiratrans.com')->firstOrFail();
        $existing = Schedule::with('driver')->firstOrFail();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();

        $newBooking = $this->makeBooking($budi, 'E 7504 NT', 90);
        $newBooking->update(['status' => Booking::STATUS_DIPROSES]);

        $conflictPayload = [
            'booking_id' => $newBooking->id,
            'driver_id' => $existing->driver_id,
            'waktu_berangkat' => $existing->waktu_berangkat->copy()->addHour()->format('Y-m-d\TH:i'),
            'waktu_kembali' => $existing->waktu_kembali->copy()->subHour()->format('Y-m-d\TH:i'),
        ];

        $this->actingAs($admin)->post(route('admin.jadwal.store'), $conflictPayload)->assertSessionHasErrors('driver_id');

        $freePayload = [
            'booking_id' => $newBooking->id,
            'driver_id' => $existing->driver_id,
            'waktu_berangkat' => now()->addDays(90)->setTime(6, 0)->format('Y-m-d\TH:i'),
            'waktu_kembali' => now()->addDays(91)->setTime(21, 0)->format('Y-m-d\TH:i'),
            'catatan' => 'BBM penuh',
        ];

        $this->actingAs($admin)->post(route('admin.jadwal.store'), $freePayload)->assertRedirect(route('admin.jadwal.index'));
        $this->assertDatabaseHas('schedules', ['booking_id' => $newBooking->id, 'driver_id' => $existing->driver_id]);

        // Waktu kembali harus setelah waktu berangkat
        $this->actingAs($admin)->post(route('admin.jadwal.store'), array_merge($freePayload, [
            'waktu_kembali' => now()->addDays(80)->format('Y-m-d\TH:i'),
        ]))->assertSessionHasErrors('waktu_kembali');
    }

    public function test_admin_booking_status_cancellation_after_payment_records_refund_and_verify_payment_works(): void
    {
        Mail::fake();
        $this->seed();
        $admin = User::where('email', 'admin@nafiratrans.com')->firstOrFail();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();

        // Verifikasi manual pembayaran pending
        $booking = $this->makeBooking($budi);
        $this->actingAs($admin)->post(route('admin.pemesanan.verifikasi', $booking), ['metode' => 'Transfer Manual'])->assertRedirect();
        $this->assertSame(Booking::STATUS_DIPROSES, $booking->fresh()->status);
        Mail::assertSent(BookingInvoicePaidMail::class, 1);

        // Pembatalan setelah lunas -> refund penuh
        $this->actingAs($admin)->patch(route('admin.pemesanan.status', $booking), [
            'status' => Booking::STATUS_DIBATALKAN,
        ])->assertRedirect();

        $payment = $booking->paidPayment();
        $this->assertNotNull($payment);
        $this->assertTrue($payment->isRefunded());
        $this->assertEquals((float) $payment->jumlah, (float) $payment->refund_jumlah);
        $this->assertSame(Booking::STATUS_DIBATALKAN, $booking->fresh()->status);
    }

    public function test_admin_user_management_and_incident_handling(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@nafiratrans.com')->firstOrFail();
        $pelanggan = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $booking = Booking::firstOrFail();

        // Tambah akun staf
        $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Rizky Pratama',
            'email' => 'Rizky@NafiraTrans.com',
            'no_hp' => '081234567890',
            'role' => User::ROLE_KARYAWAN,
            'is_active' => 1,
            'password' => 'rahasia1234',
        ])->assertRedirect(route('admin.pengguna.index'));
        $this->assertDatabaseHas('users', ['email' => 'rizky@nafiratrans.com', 'role' => User::ROLE_KARYAWAN]);

        // Nonaktifkan pelanggan; admin tidak bisa menonaktifkan diri sendiri
        $this->actingAs($admin)->patch(route('admin.pengguna.toggle', $pelanggan))->assertRedirect();
        $this->assertFalse($pelanggan->fresh()->is_active);
        $this->actingAs($admin)->patch(route('admin.pengguna.toggle', $admin))->assertSessionHasErrors('akun');
        $this->assertTrue($admin->fresh()->is_active);

        // Penanganan laporan kejadian
        $incident = IncidentReport::create([
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
            'jenis' => 'Panic Button',
            'is_panic' => true,
            'status' => IncidentReport::STATUS_DIKIRIM,
        ]);

        $this->actingAs($admin)->patch(route('admin.kejadian.status', $incident), ['status' => IncidentReport::STATUS_DITANGANI])->assertRedirect();
        $incident->refresh();
        $this->assertSame(IncidentReport::STATUS_DITANGANI, $incident->status);
        $this->assertSame($admin->id, $incident->handled_by);
        $this->assertNotNull($incident->responded_at);

        $this->actingAs($admin)->patch(route('admin.kejadian.status', $incident), ['status' => IncidentReport::STATUS_SELESAI])->assertRedirect();
        $this->assertNotNull($incident->fresh()->resolved_at);
    }
}
