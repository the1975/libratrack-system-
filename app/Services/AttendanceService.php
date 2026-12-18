<?php

namespace App\Services;

use App\Models\Device;
use App\Models\Student;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Memvalidasi UID mahasiswa, mencegah tap duplikat secara atomic, dan mencatat kunjungan masuk.
     *
     * @return array{status: int, payload: array<string, mixed>}
     */
    public function recordScan(Device $device, string $rawUid): array
    {
        $uid = strtoupper(trim($rawUid));
        $cooldownSeconds = max(1, (int) config('libratrack.cooldown_seconds', 30));

        return DB::transaction(function () use ($device, $uid, $cooldownSeconds): array {
            $student = Student::where('rfid_uid', $uid)
                ->lockForUpdate()
                ->first();

            if (! $student) {
                return [
                    'status' => 404,
                    'payload' => [
                        'success' => false,
                        'message' => 'Unknown RFID UID',
                    ],
                ];
            }

            if (! $student->is_active) {
                return [
                    'status' => 403,
                    'payload' => [
                        'success' => false,
                        'message' => 'Student inactive',
                    ],
                ];
            }

            $serverNow = Carbon::now();
            $cooldownCutoff = $serverNow->copy()->subSeconds($cooldownSeconds);

            $recentVisitExists = Visit::where('student_id', $student->id)
                ->where('visited_at', '>', $cooldownCutoff)
                ->exists();

            if ($recentVisitExists) {
                return [
                    'status' => 409,
                    'payload' => [
                        'success' => false,
                        'message' => 'Duplicate scan',
                    ],
                ];
            }

            $visit = Visit::create([
                'student_id' => $student->id,
                'device_id' => $device->id,
                'visited_at' => $serverNow,
            ]);

            return [
                'status' => 201,
                'payload' => [
                    'success' => true,
                    'message' => 'Attendance recorded',
                    'data' => [
                        'student_name' => $student->name,
                        'visited_at' => $visit->visited_at->toIso8601String(),
                    ],
                ],
            ];
        }, 3);
    }
}
