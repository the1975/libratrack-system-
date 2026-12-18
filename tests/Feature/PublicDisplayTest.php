<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Student;
use App\Models\User;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicDisplayTest extends TestCase
{
    use RefreshDatabase;

    private function seedVisit(string $uid, string $nim, string $name, string $deviceCode, string $location, string $token = 'secret-tok'): array
    {
        $student = Student::create([
            'nim' => $nim,
            'name' => $name,
            'study_program' => 'Teknik Informatika',
            'rfid_uid' => $uid,
            'is_active' => true,
        ]);

        $device = Device::firstOrCreate(
            ['device_code' => $deviceCode],
            [
                'name' => "Reader {$location}",
                'location' => $location,
                'api_token_hash' => Device::hashToken($token),
                'is_active' => true,
            ]
        );

        $visit = Visit::create([
            'student_id' => $student->id,
            'device_id' => $device->id,
            'visited_at' => Carbon::now(),
        ]);

        return [$student, $device, $visit];
    }

    public function test_guest_and_admin_can_view_public_display_without_login_redirect(): void
    {
        $this->get('/display')
            ->assertOk()
            ->assertSee('Kunjungan Terbaru')
            ->assertSee('Tempelkan kartu untuk masuk');

        $admin = User::factory()->create();
        $this->actingAs($admin)
            ->get('/display')
            ->assertOk()
            ->assertSee('Kunjungan Terbaru');
    }

    public function test_public_display_and_polling_api_hide_sensitive_student_and_device_fields(): void
    {
        $this->seedVisit('F1:82:1F:98', '230411100021', 'Fajar Nugroho', 'RFID-001', 'Pintu Utama', 'super-secret-token');

        $this->get('/display')
            ->assertOk()
            ->assertSee('Fajar Nugroho')
            ->assertSee('Pintu Utama')
            ->assertDontSee('230411100021')
            ->assertDontSee('F1:82:1F:98')
            ->assertDontSee('super-secret-token');

        $response = $this->getJson('/display/latest');

        $response->assertOk()
            ->assertHeader('Cache-Control', 'must-revalidate, no-cache, no-store, private')
            ->assertJsonPath('today_count', 1)
            ->assertJsonPath('visits.0.name', 'Fajar Nugroho')
            ->assertJsonPath('visits.0.location', 'Pintu Utama')
            ->assertDontSee('230411100021')
            ->assertDontSee('F1:82:1F:98')
            ->assertDontSee('super-secret-token');
    }

    public function test_public_display_supports_optional_device_filter(): void
    {
        $this->seedVisit('F1:82:1F:98', '230411100021', 'Fajar Nugroho', 'RFID-001', 'Pintu Utama', 'tok-1');
        $this->seedVisit('85:94:22:06', '230411100022', 'Nadia Kusuma', 'RFID-002', 'Lantai 2', 'tok-2');

        $this->getJson('/display/latest?device=rfid-002')
            ->assertOk()
            ->assertJsonPath('today_count', 1)
            ->assertJsonPath('visits.0.name', 'Nadia Kusuma')
            ->assertDontSee('Fajar Nugroho');

        $this->get('/display?device=TIDAK-ADA')
            ->assertOk()
            ->assertSee('Fajar Nugroho')
            ->assertSee('Nadia Kusuma');
    }

    public function test_new_scan_via_iot_api_immediately_appears_in_display_latest(): void
    {
        $plainToken = 'esp32-live-token';

        Device::create([
            'device_code' => 'RFID-001',
            'name' => 'Reader Pintu Utama',
            'location' => 'Pintu Utama',
            'api_token_hash' => Device::hashToken($plainToken),
            'is_active' => true,
        ]);

        Student::create([
            'nim' => '230411100099',
            'name' => 'Budi Santoso',
            'rfid_uid' => 'AA:11:BB:22',
            'is_active' => true,
        ]);

        $this->withToken($plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'AA:11:BB:22',
                'device_code' => 'RFID-001',
            ])
            ->assertCreated();

        $this->getJson('/display/latest')
            ->assertOk()
            ->assertJsonPath('today_count', 1)
            ->assertJsonPath('visits.0.name', 'Budi Santoso')
            ->assertJsonPath('visits.0.location', 'Pintu Utama');
    }

    public function test_empty_display_returns_zero_latest_id(): void
    {
        $this->getJson('/display/latest')
            ->assertOk()
            ->assertExactJson([
                'latest_id' => 0,
                'today_count' => 0,
                'server_time' => $this->getJson('/display/latest')->json('server_time'),
                'visits' => [],
            ]);
    }
}
