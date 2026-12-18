<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Student;
use App\Models\User;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VisitsReportsSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(array $overrides = []): User
    {
        $admin = User::factory()->create(array_merge([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@libratrack.ac.id',
            'password' => Hash::make('password123'),
        ], $overrides));

        $this->actingAs($admin);

        return $admin;
    }

    public function test_guest_cannot_access_visits_reports_or_settings(): void
    {
        $this->get('/visits')->assertRedirect('/login');
        $this->get('/reports')->assertRedirect('/login');
        $this->get('/settings')->assertRedirect('/login');
    }

    public function test_admin_can_list_and_filter_visit_history(): void
    {
        $this->actingAsAdmin();

        $studentA = Student::create([
            'nim' => '230101001',
            'name' => 'Fajar Nugroho',
            'study_program' => 'Teknik Informatika',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ]);

        $studentB = Student::create([
            'nim' => '230101002',
            'name' => 'Nadia Kusuma',
            'study_program' => 'Sistem Informasi',
            'rfid_uid' => '85:94:22:06',
            'is_active' => true,
        ]);

        $device1 = Device::create([
            'device_code' => 'RFID-001',
            'name' => 'Reader Pintu Utama',
            'api_token_hash' => Device::hashToken('tok-1'),
            'is_active' => true,
        ]);

        $device2 = Device::create([
            'device_code' => 'RFID-002',
            'name' => 'Reader Lantai 2',
            'api_token_hash' => Device::hashToken('tok-2'),
            'is_active' => true,
        ]);

        Visit::create([
            'student_id' => $studentA->id,
            'device_id' => $device1->id,
            'visited_at' => Carbon::create(2026, 12, 18, 9, 15, 0, 'Asia/Jakarta'),
        ]);

        Visit::create([
            'student_id' => $studentB->id,
            'device_id' => $device2->id,
            'visited_at' => Carbon::create(2026, 12, 10, 14, 0, 0, 'Asia/Jakarta'),
        ]);

        $this->get('/visits')
            ->assertOk()
            ->assertSee('Fajar Nugroho')
            ->assertSee('Nadia Kusuma');

        $this->get('/visits?q=Fajar')
            ->assertOk()
            ->assertSee('Fajar Nugroho')
            ->assertDontSee('Nadia Kusuma');

        $this->get('/visits?device_id=' . $device2->id)
            ->assertOk()
            ->assertSee('Nadia Kusuma')
            ->assertDontSee('Fajar Nugroho');

        $this->get('/visits?start_date=2026-12-15&end_date=2026-12-20')
            ->assertOk()
            ->assertSee('Fajar Nugroho')
            ->assertDontSee('Nadia Kusuma');
    }

    public function test_admin_can_view_daily_and_monthly_reports(): void
    {
        $this->actingAsAdmin();

        $student = Student::create([
            'nim' => '230101001',
            'name' => 'Fajar Nugroho',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ]);

        $device = Device::create([
            'device_code' => 'RFID-001',
            'name' => 'Reader Pintu Utama',
            'api_token_hash' => Device::hashToken('tok-1'),
            'is_active' => true,
        ]);

        Visit::create([
            'student_id' => $student->id,
            'device_id' => $device->id,
            'visited_at' => Carbon::create(2026, 12, 18, 8, 30, 0, 'Asia/Jakarta'),
        ]);

        Visit::create([
            'student_id' => $student->id,
            'device_id' => $device->id,
            'visited_at' => Carbon::create(2026, 12, 18, 10, 30, 0, 'Asia/Jakarta'),
        ]);

        $this->get('/reports?month=2026-12')
            ->assertOk()
            ->assertSee('Rekap Harian')
            ->assertSee('Rekap 6 Bulan Terakhir')
            ->assertSee('2026-12');
    }

    public function test_admin_can_update_profile(): void
    {
        $admin = $this->actingAsAdmin();

        $this->put('/settings/profile', [
            'name' => 'Kepala Perpustakaan',
            'email' => 'kepala@libratrack.ac.id',
        ])->assertRedirect('/settings');

        $admin->refresh();
        $this->assertSame('Kepala Perpustakaan', $admin->name);
        $this->assertSame('kepala@libratrack.ac.id', $admin->email);
    }

    public function test_admin_can_update_password_and_wrong_current_password_is_rejected(): void
    {
        $admin = $this->actingAsAdmin();

        $this->put('/settings/password', [
            'current_password' => 'salah-banget',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasErrors('current_password');

        $this->put('/settings/password', [
            'current_password' => 'password123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect('/settings');

        $this->assertTrue(Hash::check('newpassword123', $admin->fresh()->password));
    }
}
