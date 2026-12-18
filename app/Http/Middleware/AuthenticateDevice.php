<?php

namespace App\Http\Middleware;

use App\Models\Device;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (! is_string($plainToken) || trim($plainToken) === '') {
            return $this->errorResponse('Invalid device token', 401);
        }

        $rawDeviceCode = $request->input('device_code');

        if (! is_string($rawDeviceCode) || trim($rawDeviceCode) === '') {
            return $this->errorResponse('Device code is required', 422);
        }

        $deviceCode = strtoupper(trim($rawDeviceCode));
        $device = Device::where('device_code', $deviceCode)->first();

        if (! $device) {
            return $this->errorResponse('Device not registered', 404);
        }

        if (! $device->verifyToken($plainToken)) {
            return $this->errorResponse('Invalid device token', 401);
        }

        if (! $device->is_active) {
            return $this->errorResponse('Device inactive', 403);
        }

        $device->forceFill(['last_seen_at' => now()])->save();
        $request->attributes->set('authenticated_device', $device);

        return $next($request);
    }

    private function errorResponse(string $message, int $status): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }
}
