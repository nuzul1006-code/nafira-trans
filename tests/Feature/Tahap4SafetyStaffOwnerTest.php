<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\IncidentReport;
use App\Models\LocationLog;
use App\Models\ShareLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap4SafetyStaffOwnerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_send_panic_report_record_gps_and_manage_public_share_link(): void
    {
        $this->seed();
        $budi = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $siti = User::where('email', 'sitirahma@gmail.com')->firstOrFail();

        $budiBooking = Booking::where('kode_booking', 'NF-2026-001')->firstOrFail();
        $sitiBooking = Booking::where('kode_booking', 'NF-2026-002')->firstOrFail();

        $this->actingAs($budi)
            ->get(route('pelanggan.darurat.index'))
            ->assertStatus(200)
            ->assertSee('Panic Button & Laporan Kejadian')
            ->assertSee($budiBooking->kode_booking);

        // Kirim sinyal Panic Button + GPS
        $this->actingAs($budi)
            ->post(route('pelanggan.darurat.incident.store'), [
                'booking_id' => $budiBooking->id,
                'jenis' => 'Darurat Panic Button',
                'is_panic' => '1',
                'deskripsi' => 'Ban pecah di Tol Cipali KM 132',
                'latitude' => -6.512345,
                'longitude' => 108.123456,
                'akurasi_m' => 12.5,
            ])
            ->assertRedirect(route('pelanggan.darurat.index', ['booking' => $budiBooking->id]));

        $this->assertDatabaseHas('incident_reports', [
            'booking_id' => $budiBooking->id,
            'user_id' => $budi->id,
            'is_panic' => 1,
            'status' => IncidentReport::STATUS_DIKIRIM,
        ]);

        $this->assertDatabaseHas('location_logs', [
            'booking_id' => $budiBooking->id,
            'user_id' => $budi->id,
        ]);

        // Rekam posisi GPS tambahan
        $this->actingAs($budi)
            ->post(route('pelanggan.darurat.location.store'), [
                'booking_id' => $budiBooking->id,
                'latitude' => -6.3276,
                'longitude' => 108.3249,
            ])
            ->assertRedirect(route('pelanggan.darurat.index', ['booking' => $budiBooking->id]));

        // Buat Share Link GPS publik
        $this->actingAs($budi)
            ->post(route('pelanggan.darurat.share.create'), [
                'booking_id' => $budiBooking->id,
                'durasi_jam' => 24,
            ])
            ->assertRedirect(route('pelanggan.darurat.index', ['booking' => $budiBooking->id]));

        $shareLink = ShareLink::where('booking_id', $budiBooking->id)->latest('id')->firstOrFail();

        // Akses publik tanpa login berhasil (200)
        auth()->logout();
        $this->get(route('lacak.show', $shareLink->token))
            ->assertStatus(200)
            ->assertSee($budiBooking->kode_booking)
            ->assertSee('Peta Posisi Terakhir');

        // Pelanggan lain tidak boleh melapor atau mencabut link milik Budi (403)
        $this->actingAs($siti)
            ->post(route('pelanggan.darurat.incident.store'), [
                'booking_id' => $budiBooking->id,
                'jenis' => 'Lainnya',
                'deskripsi' => 'Coba akses milik orang lain',
            ])
            ->assertStatus(403);

        $this->actingAs($siti)
            ->delete(route('pelanggan.darurat.share.revoke', $shareLink))
            ->assertStatus(403);

        // Budi mencabut Share Link -> akses publik menjadi 410 Gone
        $this->actingAs($budi)
            ->delete(route('pelanggan.darurat.share.revoke', $shareLink))
            ->assertRedirect(route('pelanggan.darurat.index', ['booking' => $budiBooking->id]));

        auth()->logout();
        $this->get(route('lacak.show', $shareLink->token))
            ->assertStatus(410)
            ->assertSee('Tautan Pantau Tidak Berlaku');
    }

    public function test_karyawan_portal_k01_to_k04_and_field_operations_work(): void
    {
        $this->seed();
        $karyawan = User::where('email', 'karyawan@nafiratrans.com')->firstOrFail();
        $pelanggan = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $booking = Booking::where('kode_booking', 'NF-2026-001')->firstOrFail(); // status Diproses

        // Pelanggan dilarang mengakses portal Karyawan
        $this->actingAs($pelanggan)->get(route('karyawan.dashboard'))->assertStatus(403);

        // K01 - K04 dapat diakses Karyawan
        $this->actingAs($karyawan)->get(route('karyawan.dashboard'))->assertStatus(200)->assertSee('Dashboard Operasional Karyawan');
        $this->actingAs($karyawan)->get(route('karyawan.pemesanan.index'))->assertStatus(200)->assertSee('Daftar Pemesanan Operasional');
        $this->actingAs($karyawan)->get(route('karyawan.jadwal.index'))->assertStatus(200)->assertSee('Jadwal Keberangkatan Armada');
        $this->actingAs($karyawan)->get(route('karyawan.kejadian.index'))->assertStatus(200)->assertSee('Laporan Kejadian & Sinyal Panic');

        // Update status trip: Diproses -> Berjalan -> Selesai
        $this->actingAs($karyawan)
            ->patch(route('karyawan.jadwal.status', $booking), ['status' => Booking::STATUS_BERJALAN])
            ->assertRedirect();
        $this->assertSame(Booking::STATUS_BERJALAN, $booking->fresh()->status);

        $this->actingAs($karyawan)
            ->post(route('karyawan.jadwal.lokasi', $booking), [
                'latitude' => -6.7155,
                'longitude' => 108.5570,
            ])
            ->assertRedirect();
        $this->assertGreaterThanOrEqual(1, LocationLog::where('booking_id', $booking->id)->count());

        $this->actingAs($karyawan)
            ->patch(route('karyawan.jadwal.status', $booking), ['status' => Booking::STATUS_SELESAI])
            ->assertRedirect();
        $this->assertSame(Booking::STATUS_SELESAI, $booking->fresh()->status);

        // Karyawan membuat laporan lapangan dan memperbarui statusnya
        $this->actingAs($karyawan)
            ->post(route('karyawan.kejadian.store'), [
                'booking_id' => $booking->id,
                'jenis' => 'Kendala Rute / Lalu Lintas',
                'deskripsi' => 'Pengalihan arus di jalur Pantura Cirebon',
            ])
            ->assertRedirect();

        $incident = IncidentReport::latest('id')->firstOrFail();

        $this->actingAs($karyawan)
            ->patch(route('karyawan.kejadian.status', $incident), ['status' => IncidentReport::STATUS_SELESAI])
            ->assertRedirect();

        $incident->refresh();
        $this->assertSame(IncidentReport::STATUS_SELESAI, $incident->status);
        $this->assertSame($karyawan->id, $incident->handled_by);
        $this->assertNotNull($incident->resolved_at);
    }

    public function test_owner_portal_o01_to_o07_reports_and_csv_exports_work_with_strict_rbac(): void
    {
        $this->seed();
        $owner = User::where('email', 'owner@nafiratrans.com')->firstOrFail();
        $admin = User::where('email', 'admin@nafiratrans.com')->firstOrFail();
        $karyawan = User::where('email', 'karyawan@nafiratrans.com')->firstOrFail();

        // RBAC: Admin & Karyawan tidak boleh masuk portal Owner
        $this->actingAs($admin)->get(route('owner.dashboard'))->assertStatus(403);
        $this->actingAs($karyawan)->get(route('owner.laporan.pendapatan'))->assertStatus(403);

        // O01 - O07 dapat diakses Owner
        $this->actingAs($owner)->get(route('owner.dashboard'))->assertStatus(200)->assertSee('Dashboard Owner PO Nafira Trans');
        $this->actingAs($owner)->get(route('owner.laporan.pemesanan'))->assertStatus(200)->assertSee('Laporan Pemesanan Armada');
        $this->actingAs($owner)->get(route('owner.laporan.pendapatan'))->assertStatus(200)->assertSee('Laporan Pendapatan Midtrans');
        $this->actingAs($owner)->get(route('owner.laporan.pembatalan'))->assertStatus(200)->assertSee('Laporan Pembatalan & Refund');
        $this->actingAs($owner)->get(route('owner.jadwal-armada'))->assertStatus(200)->assertSee('Pantau Jadwal & Kondisi Armada');
        $this->actingAs($owner)->get(route('owner.karyawan'))->assertStatus(200)->assertSee('Data Staf Internal & Pengemudi');
        $this->actingAs($owner)->get(route('owner.kejadian'))->assertStatus(200)->assertSee('Data Laporan Kejadian & Panic Button');

        // Export CSV Pemesanan & Pendapatan
        $csvBooking = $this->actingAs($owner)->get(route('owner.laporan.pemesanan', ['export' => 'csv']));
        $csvBooking->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvBooking->headers->get('Content-Type'));
        $this->assertStringContainsString('Kode Booking', $csvBooking->getContent());

        $csvRevenue = $this->actingAs($owner)->get(route('owner.laporan.pendapatan', ['export' => 'csv']));
        $csvRevenue->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvRevenue->headers->get('Content-Type'));
        $this->assertStringContainsString('Order ID', $csvRevenue->getContent());
    }
}
