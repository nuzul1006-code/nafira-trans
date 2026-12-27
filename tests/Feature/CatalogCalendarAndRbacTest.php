<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Bus;
use App\Models\Driver;
use App\Models\IncidentReport;
use App\Models\LocationLog;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\ShareLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class CatalogCalendarAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_ten_erd_tables_and_relationships_are_operational(): void
    {
        $this->seed();

        foreach ([
            'users',
            'bus',
            'drivers',
            'bookings',
            'schedules',
            'payments',
            'incident_reports',
            'location_logs',
            'share_links',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing ERD table: {$table}");
        }

        $this->assertSame(6, Bus::count());
        $this->assertSame(4, Driver::count());
        $this->assertGreaterThanOrEqual(4, Booking::count());

        $booking = Booking::with(['user', 'bus', 'schedules.driver', 'payments'])->firstOrFail();
        $this->assertNotNull($booking->user);
        $this->assertNotNull($booking->bus);
        $this->assertTrue($booking->payments->isNotEmpty());

        $incident = IncidentReport::create([
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
            'jenis' => 'Kendala Ban',
            'is_panic' => true,
            'deskripsi' => 'Uji relasi laporan darurat',
            'status' => IncidentReport::STATUS_DIKIRIM,
        ]);

        $location = LocationLog::create([
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
            'latitude' => -6.3276,
            'longitude' => 108.3249,
            'recorded_at' => now(),
        ]);

        $shareLink = ShareLink::create([
            'booking_id' => $booking->id,
            'token' => Str::random(64),
            'expires_at' => now()->addDay(),
        ]);

        $this->assertSame($booking->id, $incident->booking->id);
        $this->assertSame($booking->id, $location->booking->id);
        $this->assertSame($booking->id, $shareLink->booking->id);
    }

    public function test_catalog_detail_and_availability_calendar_endpoints_work(): void
    {
        $this->seed();

        $this->get(route('armada.index'))
            ->assertStatus(200)
            ->assertSee('Katalog Armada Nafira Trans')
            ->assertSee('E 7501 NT');

        $this->get(route('armada.index', ['kategori' => 'elf']))
            ->assertStatus(200)
            ->assertSee('Isuzu Elf Long')
            ->assertDontSee('Big Bus Legrest');

        $bus = Bus::where('plat_nomor', 'E 7501 NT')->firstOrFail();

        $this->get(route('armada.show', $bus))
            ->assertStatus(200)
            ->assertSee($bus->nama_bus)
            ->assertSee('Mercedes-Benz OH 1626');

        $this->get(route('kalender.index', ['bus' => $bus->id]))
            ->assertStatus(200)
            ->assertSee('Kalender Ketersediaan Armada');

        $eventsResponse = $this->getJson(route('kalender.events', [
            'bus_id' => $bus->id,
            'year' => now()->year,
            'month' => now()->month,
        ]));

        $eventsResponse->assertStatus(200)
            ->assertJsonStructure(['bus_id', 'tarif_per_hari', 'booked_dates']);
        $this->assertNotEmpty($eventsResponse->json('booked_dates'));
    }

    public function test_customer_can_update_profile_and_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Pelanggan Uji',
            'email' => 'uji.profil@gmail.com',
            'no_hp' => '081234567890',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PELANGGAN,
        ]);

        $this->actingAs($user)
            ->get(route('pelanggan.profil'))
            ->assertStatus(200)
            ->assertSee('Profil Saya');

        $this->actingAs($user)
            ->put(route('pelanggan.profil.update'), [
                'name' => 'Pelanggan Baru',
                'email' => 'uji.profil@gmail.com',
                'no_hp' => '085611223344',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Pelanggan Baru',
            'no_hp' => '085611223344',
        ]);

        $this->actingAs($user)
            ->put(route('pelanggan.profil.password'), [
                'current_password' => 'password123',
                'password' => 'newpass1234',
                'password_confirmation' => 'newpass1234',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('newpass1234', $user->fresh()->password));
    }

    public function test_staff_login_and_rbac_middleware_protect_internal_portals(): void
    {
        $this->seed();

        $pelanggan = User::where('email', 'budi.santoso@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@nafiratrans.com')->firstOrFail();
        $owner = User::where('email', 'owner@nafiratrans.com')->firstOrFail();
        $karyawan = User::where('email', 'karyawan@nafiratrans.com')->firstOrFail();

        // Pelanggan tidak bisa masuk ke portal admin
        $this->actingAs($pelanggan)->get(route('admin.dashboard'))->assertStatus(403);

        // Pelanggan tidak bisa login via portal staf
        auth()->logout();
        $this->post(route('staff.login.submit'), [
            'role' => 'Admin',
            'email' => 'budi.santoso@gmail.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        // Admin login & akses dashboard Admin, namun ditolak di dashboard Owner
        $this->post(route('staff.login.submit'), [
            'role' => 'Admin',
            'email' => 'admin@nafiratrans.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('owner.dashboard'))->assertStatus(403);

        // Staf (Admin/Owner/Karyawan) tidak bisa login melalui portal khusus pelanggan (/login maupun Google picker)
        foreach ([$admin->email, $owner->email, $karyawan->email] as $staffEmail) {
            auth()->logout();
            $this->from(route('login'))->post(route('login.submit'), [
                'email' => $staffEmail,
                'password' => 'password123',
            ])->assertRedirect(route('login'))
                ->assertSessionHasErrors('email');
            $this->assertGuest();
        }

        $this->post(route('auth.google.select'), [
            'email' => $admin->email,
            'name' => 'Admin Coba',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // Owner & Karyawan bisa akses portal masing-masing
        $this->actingAs($owner)->get(route('owner.dashboard'))->assertStatus(200);
        $this->actingAs($karyawan)->get(route('karyawan.dashboard'))->assertStatus(200);
    }
}
