<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'device_code' => strtoupper(trim((string) $this->input('device_code', ''))),
            'name' => trim((string) $this->input('name', '')),
            'location' => $this->filled('location') ? trim((string) $this->input('location')) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $deviceId = $this->route('device')?->id;

        return [
            'device_code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('devices', 'device_code')->ignore($deviceId)],
            'name' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'device_code.required' => 'Kode perangkat wajib diisi.',
            'device_code.regex' => 'Kode perangkat hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'device_code.unique' => 'Kode perangkat sudah terdaftar.',
            'name.required' => 'Nama perangkat wajib diisi.',
        ];
    }
}
