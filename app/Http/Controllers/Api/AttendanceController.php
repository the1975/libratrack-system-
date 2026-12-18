<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class AttendanceController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function scan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'uid' => ['required', 'string', 'max:50'],
            'device_code' => ['required', 'string', 'max:50'],
        ]);

        /** @var Device $device */
        $device = $request->attributes->get('authenticated_device');

        try {
            $result = $this->attendanceService->recordScan($device, $validated['uid']);

            return response()->json($result['payload'], $result['status']);
        } catch (Throwable $e) {
            Log::error('Failed to process RFID attendance scan.', [
                'device_code' => $device->device_code,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Internal server error',
            ], 500);
        }
    }
}
