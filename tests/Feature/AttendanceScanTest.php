<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Student;
use App\Models\Visit;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class AttendanceScanTest extends TestCase
{
    use RefreshDatabase;

    private string $plainToken = 'test-esp32-secret-token-123';

    private function createDevice(array $overrides = []): Device
    {
        return Device::create(array_merge([
            'device_code' => 'RFID-001',
            'name' => 'Reader Pintu Utama',
            'location' => 'Lantai 1',
            'api_token_hash' => Device::hashToken($this->plainToken),
            'is_active' => true,
        ], $overrides));
    }

    private function createStudent(array $overrides = []): Student
    {
        return Student::create(array_merge([
            'nim' => '210411100021',
            'name' => 'Fajar Nugroho',
            'study_program' => 'Teknik Informatika',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ], $overrides));
    }

    public function test_valid_rfid_scan_records_visit_and_uses_server_timestamp(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 18, 8, 0, 0, 'Asia/Jakarta'));

        $device = $this->createDevice();
        $student = $this->createStudent();

        $response = $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
                'visited_at' => '2020-01-01T00:00:00+07:00', // harus diabaikan server
            ]);

        $response->assertCreated()
            ->assertExactJson([
                'success' => true,
                'message' => 'Attendance recorded',
                'data' => [
                    'student_name' => 'Fajar Nugroho',
                    'visited_at' => '2026-12-18T08:00:00+07:00',
                ],
            ]);

        $this->assertDatabaseCount('visits', 1);
        $this->assertDatabaseHas('visits', [
            'student_id' => $student->id,
            'device_id' => $device->id,
            'visited_at' => '2026-12-18 08:00:00',
        ]);

        $device->refresh();
        $this->assertNotNull($device->last_seen_at);

        Carbon::setTestNow();
    }

    public function test_uid_and_device_code_are_normalized_case_insensitively(): void
    {
        $this->createDevice();
        $this->createStudent();

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => ' f1:82:1f:98 ',
                'device_code' => ' rfid-001 ',
            ])
            ->assertCreated()
            ->assertJsonPath('data.student_name', 'Fajar Nugroho');
    }

    public function test_unknown_rfid_uid_is_rejected(): void
    {
        $this->createDevice();

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'AA:BB:CC:DD',
                'device_code' => 'RFID-001',
            ])
            ->assertNotFound()
            ->assertJson([
                'success' => false,
                'message' => 'Unknown RFID UID',
            ]);

        $this->assertDatabaseCount('visits', 0);
    }

    public function test_inactive_student_is_rejected(): void
    {
        $this->createDevice();
        $this->createStudent(['is_active' => false]);

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Student inactive',
            ]);

        $this->assertDatabaseCount('visits', 0);
    }

    public function test_missing_device_token_is_rejected(): void
    {
        $this->createDevice();
        $this->createStudent();

        $this->postJson('/api/attendance/scan', [
            'uid' => 'F1:82:1F:98',
            'device_code' => 'RFID-001',
        ])->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'message' => 'Invalid device token',
            ]);
    }

    public function test_invalid_device_token_is_rejected(): void
    {
        $this->createDevice();
        $this->createStudent();

        $this->withToken('token-ngawur')
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'message' => 'Invalid device token',
            ]);
    }

    public function test_unregistered_device_is_rejected(): void
    {
        $this->createStudent();

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-999',
            ])
            ->assertNotFound()
            ->assertJson([
                'success' => false,
                'message' => 'Device not registered',
            ]);
    }

    public function test_inactive_device_is_rejected(): void
    {
        $this->createDevice(['is_active' => false]);
        $this->createStudent();

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Device inactive',
            ]);
    }

    public function test_duplicate_scan_within_cooldown_is_rejected(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 18, 9, 0, 0, 'Asia/Jakarta'));

        $this->createDevice();
        $this->createStudent();

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertCreated();

        // Retry / tap ulang 10 detik kemudian (masih dalam cooldown 30 detik)
        Carbon::setTestNow(Carbon::create(2026, 12, 18, 9, 0, 10, 'Asia/Jakarta'));

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertStatus(409)
            ->assertJson([
                'success' => false,
                'message' => 'Duplicate scan',
            ]);

        $this->assertDatabaseCount('visits', 1);

        Carbon::setTestNow();
    }

    public function test_student_can_scan_again_after_cooldown_expires(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 18, 9, 0, 0, 'Asia/Jakarta'));

        $this->createDevice();
        $this->createStudent();

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertCreated();

        // 30 detik kemudian, cooldown sudah selesai
        Carbon::setTestNow(Carbon::create(2026, 12, 18, 9, 0, 30, 'Asia/Jakarta'));

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertCreated();

        $this->assertSame(2, Visit::count());

        Carbon::setTestNow();
    }

    public function test_database_failure_returns_clean_500_json_response(): void
    {
        $this->createDevice();
        $this->createStudent();

        $mock = Mockery::mock(AttendanceService::class);
        $mock->shouldReceive('recordScan')
            ->once()
            ->andThrow(new RuntimeException('Simulated DB connection drop'));

        $this->app->instance(AttendanceService::class, $mock);

        $this->withToken($this->plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertStatus(500)
            ->assertExactJson([
                'success' => false,
                'message' => 'Internal server error',
            ]);
    }
}
