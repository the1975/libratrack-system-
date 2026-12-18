<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Student;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        return $admin;
    }

    public function test_guest_cannot_access_students_page(): void
    {
        $this->get('/students')->assertRedirect('/login');
    }

    public function test_admin_can_list_search_and_filter_students(): void
    {
        $this->actingAsAdmin();

        Student::create([
            'nim' => '230101001',
            'name' => 'Fajar Nugroho',
            'study_program' => 'Teknik Informatika',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ]);

        Student::create([
            'nim' => '230101002',
            'name' => 'Dimas Pratama',
            'study_program' => 'Sistem Informasi',
            'rfid_uid' => '85:94:22:06',
            'is_active' => false,
        ]);

        $this->get('/students')
            ->assertOk()
            ->assertSee('Fajar Nugroho')
            ->assertSee('Dimas Pratama');

        $this->get('/students?q=F1:82:1F:98')
            ->assertOk()
            ->assertSee('Fajar Nugroho')
            ->assertDontSee('Dimas Pratama');

        $this->get('/students?status=inactive')
            ->assertOk()
            ->assertSee('Dimas Pratama')
            ->assertDontSee('Fajar Nugroho');
    }

    public function test_admin_can_create_student_and_uid_is_normalized(): void
    {
        $this->actingAsAdmin();

        $this->post('/students', [
            'nim' => '230101010',
            'name' => 'Nadia Kusuma',
            'study_program' => 'Sistem Informasi',
            'rfid_uid' => ' a4:3b:7c:12 ',
            'is_active' => '1',
        ])->assertRedirect('/students');

        $this->assertDatabaseHas('students', [
            'nim' => '230101010',
            'name' => 'Nadia Kusuma',
            'rfid_uid' => 'A4:3B:7C:12',
            'is_active' => true,
        ]);
    }

    public function test_duplicate_nim_and_case_insensitive_uid_are_rejected(): void
    {
        $this->actingAsAdmin();

        Student::create([
            'nim' => '230101001',
            'name' => 'Fajar Nugroho',
            'study_program' => 'Teknik Informatika',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ]);

        $this->post('/students', [
            'nim' => '230101001',
            'name' => 'Mahasiswa Duplikat',
            'rfid_uid' => 'f1:82:1f:98',
            'is_active' => '1',
        ])->assertSessionHasErrors(['nim', 'rfid_uid']);
    }

    public function test_admin_can_update_student(): void
    {
        $this->actingAsAdmin();

        $student = Student::create([
            'nim' => '230101001',
            'name' => 'Fajar Lama',
            'study_program' => 'Teknik Informatika',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ]);

        $this->put("/students/{$student->id}", [
            'nim' => '230101001',
            'name' => 'Fajar Nugroho',
            'study_program' => 'Ilmu Komputer',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => '0',
        ])->assertRedirect('/students');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Fajar Nugroho',
            'study_program' => 'Ilmu Komputer',
            'is_active' => false,
        ]);
    }

    public function test_admin_can_toggle_student_status(): void
    {
        $this->actingAsAdmin();

        $student = Student::create([
            'nim' => '230101001',
            'name' => 'Fajar Nugroho',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ]);

        $this->patch("/students/{$student->id}/toggle-status")
            ->assertRedirect();

        $this->assertFalse($student->fresh()->is_active);
    }

    public function test_admin_can_view_student_detail_with_visit_history(): void
    {
        $this->actingAsAdmin();

        $student = Student::create([
            'nim' => '230101001',
            'name' => 'Fajar Nugroho',
            'study_program' => 'Teknik Informatika',
            'rfid_uid' => 'F1:82:1F:98',
            'is_active' => true,
        ]);

        $device = Device::create([
            'device_code' => 'RFID-001',
            'name' => 'Reader Pintu Utama',
            'location' => 'Lantai 1',
            'api_token_hash' => Device::hashToken('secret'),
            'is_active' => true,
        ]);

        Visit::create([
            'student_id' => $student->id,
            'device_id' => $device->id,
            'visited_at' => now(),
        ]);

        $this->get("/students/{$student->id}")
            ->assertOk()
            ->assertSee('Fajar Nugroho')
            ->assertSee('Reader Pintu Utama');
    }
}
