<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceManagementTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        return $admin;
    }

    public function test_guest_cannot_access_devices_page(): void
    {
        $this->get('/devices')->assertRedirect('/login');
    }

    public function test_admin_can_list_search_and_filter_devices(): void
    {
        $this->actingAsAdmin();

        Device::create([
            'device_code' => 'RFID-001',
            'name' => 'Reader Pintu Utama',
            'location' => 'Lantai 1',
            'api_token_hash' => Device::hashToken('tok-1'),
            'is_active' => true,
        ]);

        Device::create([
            'device_code' => 'RFID-002',
            'name' => 'Reader Ruang Baca',
            'location' => 'Lantai 2',
            'api_token_hash' => Device::hashToken('tok-2'),
            'is_active' => false,
        ]);

        $this->get('/devices')
            ->assertOk()
            ->assertSee('RFID-001')
            ->assertSee('RFID-002');

        $this->get('/devices?q=Ruang%20Baca')
            ->assertOk()
            ->assertSee('RFID-002')
            ->assertDontSee('RFID-001');

        $this->get('/devices?status=active')
            ->assertOk()
            ->assertSee('RFID-001')
            ->assertDontSee('RFID-002');
    }

    public function test_admin_can_create_device_and_generated_token_is_hashed_and_works_on_scan_api(): void
    {
        $this->actingAsAdmin();

        $response = $this->post('/devices', [
            'device_code' => ' rfid-001 ',
            'name' => 'Reader Pintu Utama',
            'location' => 'Lantai 1',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/devices')
            ->assertSessionHas('generated_token');

        $generated = session('generated_token');
        $plainToken = $generated['token'];

        $device = Device::where('device_code', 'RFID-001')->firstOrFail();

        $this->assertNotSame($plainToken, $device->api_token_hash);
        $this->assertTrue($device->verifyToken($plainToken));

        Student::create([
            'nim' => '230101001',
            'name' => 'Fajar Nugroho',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ]);

        $this->withToken($plainToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertCreated();
    }

    public function test_duplicate_device_code_is_rejected_case_insensitively(): void
    {
        $this->actingAsAdmin();

        Device::create([
            'device_code' => 'RFID-001',
            'name' => 'Reader Utama',
            'api_token_hash' => Device::hashToken('tok-1'),
            'is_active' => true,
        ]);

        $this->post('/devices', [
            'device_code' => 'rfid-001',
            'name' => 'Reader Duplikat',
            'is_active' => '1',
        ])->assertSessionHasErrors('device_code');
    }

    public function test_admin_can_update_device_without_breaking_existing_token(): void
    {
        $this->actingAsAdmin();

        $device = Device::create([
            'device_code' => 'RFID-001',
            'name' => 'Reader Lama',
            'location' => 'Lobby',
            'api_token_hash' => Device::hashToken('fixed-secret'),
            'is_active' => true,
        ]);

        $this->put("/devices/{$device->id}", [
            'device_code' => 'RFID-001',
            'name' => 'Reader Pintu Utama',
            'location' => 'Lantai 1',
            'is_active' => '1',
        ])->assertRedirect('/devices');

        $device->refresh();
        $this->assertSame('Reader Pintu Utama', $device->name);
        $this->assertSame('Lantai 1', $device->location);
        $this->assertTrue($device->verifyToken('fixed-secret'));
    }

    public function test_admin_can_toggle_device_status(): void
    {
        $this->actingAsAdmin();

        $device = Device::create([
            'device_code' => 'RFID-001',
            'name' => 'Reader Utama',
            'api_token_hash' => Device::hashToken('tok-1'),
            'is_active' => true,
        ]);

        $this->patch("/devices/{$device->id}/toggle-status")
            ->assertRedirect();

        $this->assertFalse($device->fresh()->is_active);
    }

    public function test_regenerating_token_invalidates_old_token_and_activates_new_token(): void
    {
        $this->actingAsAdmin();

        $oldToken = 'old-secret-token';
        $device = Device::create([
            'device_code' => 'RFID-001',
            'name' => 'Reader Utama',
            'api_token_hash' => Device::hashToken($oldToken),
            'is_active' => true,
        ]);

        Student::create([
            'nim' => '230101001',
            'name' => 'Fajar Nugroho',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ]);

        $this->post("/devices/{$device->id}/regenerate-token")
            ->assertRedirect('/devices')
            ->assertSessionHas('generated_token');

        $newToken = session('generated_token')['token'];

        $this->withToken($oldToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertUnauthorized();

        $this->withToken($newToken)
            ->postJson('/api/attendance/scan', [
                'uid' => 'F1:82:1F:98',
                'device_code' => 'RFID-001',
            ])
            ->assertCreated();
    }
}
