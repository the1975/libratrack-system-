<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeviceRequest;
use App\Http\Requests\UpdateDeviceRequest;
use App\Models\Device;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $devices = Device::query()
            ->withCount('visits')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('device_code', 'like', $like)
                        ->orWhere('name', 'like', $like)
                        ->orWhere('location', 'like', $like);
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderByDesc('is_active')
            ->orderBy('device_code')
            ->paginate(10)
            ->withQueryString();

        return view('devices.index', [
            'devices' => $devices,
            'search' => $search,
            'status' => in_array($status, ['all', 'active', 'inactive'], true) ? $status : 'all',
        ]);
    }

    public function create(): View
    {
        return view('devices.create', [
            'device' => new Device(['is_active' => true]),
        ]);
    }

    public function store(StoreDeviceRequest $request): RedirectResponse
    {
        $plainToken = $this->generatePlainToken();

        $device = Device::create(array_merge($request->validated(), [
            'api_token_hash' => Device::hashToken($plainToken),
        ]));

        return redirect()
            ->route('devices.index')
            ->with('success', "Perangkat {$device->device_code} berhasil didaftarkan.")
            ->with('generated_token', [
                'device_code' => $device->device_code,
                'device_name' => $device->name,
                'token' => $plainToken,
            ]);
    }

    public function edit(Device $device): View
    {
        return view('devices.edit', [
            'device' => $device,
        ]);
    }

    public function update(UpdateDeviceRequest $request, Device $device): RedirectResponse
    {
        $device->update($request->validated());

        return redirect()
            ->route('devices.index')
            ->with('success', "Perangkat {$device->device_code} berhasil diperbarui.");
    }

    public function toggleStatus(Device $device): RedirectResponse
    {
        $device->update([
            'is_active' => ! $device->is_active,
        ]);

        $label = $device->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Perangkat {$device->device_code} berhasil {$label}.");
    }

    public function regenerateToken(Device $device): RedirectResponse
    {
        $plainToken = $this->generatePlainToken();

        $device->update([
            'api_token_hash' => Device::hashToken($plainToken),
        ]);

        return redirect()
            ->route('devices.index')
            ->with('success', "Token API untuk {$device->device_code} berhasil dibuat ulang. Token lama sudah tidak berlaku.")
            ->with('generated_token', [
                'device_code' => $device->device_code,
                'device_name' => $device->name,
                'token' => $plainToken,
            ]);
    }

    private function generatePlainToken(): string
    {
        return 'lt_' . bin2hex(random_bytes(24));
    }
}
