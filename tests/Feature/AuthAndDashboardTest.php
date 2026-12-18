<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_visiting_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_login_page_is_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Portal Administrator')
            ->assertSee('Masuk ke Dashboard');
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@libratrack.ac.id',
            'password' => Hash::make('password'),
        ]);

        $this->post('/login', [
            'email' => 'admin@libratrack.ac.id',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($admin);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Selamat Datang, Admin Perpustakaan')
            ->assertSee('Kunjungan Terbaru')
            ->assertSee('Lihat Semua');
    }

    public function test_admin_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'admin@libratrack.ac.id',
            'password' => Hash::make('password'),
        ]);

        $this->post('/login', [
            'email' => 'admin@libratrack.ac.id',
            'password' => 'salah-banget',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_logout(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
