<?php

namespace Tests\Feature;

use App\Models\Bus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LandingAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_displays_nafira_trans_fleet_and_data(): void
    {
        $this->seed();

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('NAFIRA TRANS');
        $response->assertSee('6 Unit Armada');
        $response->assertSee('Big Bus Legrest');
        $response->assertSee('Isuzu Elf Long');
        $response->assertSee('Indramayu');
        $this->assertSame(6, Bus::count());
    }

    public function test_customer_can_view_login_register_and_google_picker_pages(): void
    {
        $this->get(route('login'))->assertStatus(200)->assertSee('Masuk Akun Pelanggan');
        $this->get(route('register'))->assertStatus(200)->assertSee('Daftar Akun Baru');
        $this->get(route('auth.google'))->assertStatus(200)->assertSee('Pilih akun');
        $this->get(route('password.request'))->assertStatus(200)->assertSee('Reset Kata Sandi');
    }

    public function test_customer_can_register_with_valid_data(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Andi Wijaya',
            'email' => 'andi.wijaya@gmail.com',
            'no_hp' => '081234567899',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('pelanggan.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Andi Wijaya',
            'email' => 'andi.wijaya@gmail.com',
            'no_hp' => '081234567899',
            'role' => User::ROLE_PELANGGAN,
        ]);
    }

    public function test_customer_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'pelanggan@nafiratrans.com',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PELANGGAN,
            'is_active' => true,
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'pelanggan@nafiratrans.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('pelanggan.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get(route('pelanggan.dashboard'))->assertStatus(200)->assertSee($user->name);

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_inactive_customer_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'nonaktif@nafiratrans.com',
            'password' => Hash::make('password123'),
            'is_active' => false,
        ]);

        $response = $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'nonaktif@nafiratrans.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_customer_can_sign_in_via_google_account_picker(): void
    {
        $response = $this->post(route('auth.google.select'), [
            'name' => 'Dewi Lestari',
            'email' => 'dewi.lestari@gmail.com',
        ]);

        $response->assertRedirect(route('pelanggan.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Dewi Lestari',
            'email' => 'dewi.lestari@gmail.com',
            'role' => User::ROLE_PELANGGAN,
        ]);
    }
}
