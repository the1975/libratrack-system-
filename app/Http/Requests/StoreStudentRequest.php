<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nim' => trim((string) $this->input('nim', '')),
            'name' => trim((string) $this->input('name', '')),
            'study_program' => $this->filled('study_program') ? trim((string) $this->input('study_program')) : null,
            'rfid_uid' => strtoupper(trim((string) $this->input('rfid_uid', ''))),
            'is_active' => $this->boolean('is_active', true),
        ]);
    }

    public function rules(): array
    {
        return [
            'nim' => ['required', 'string', 'max:30', Rule::unique('students', 'nim')],
            'name' => ['required', 'string', 'max:255'],
            'study_program' => ['nullable', 'string', 'max:150'],
            'rfid_uid' => ['required', 'string', 'max:50', Rule::unique('students', 'rfid_uid')],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar pada mahasiswa lain.',
            'name.required' => 'Nama lengkap mahasiswa wajib diisi.',
            'rfid_uid.required' => 'UID kartu RFID wajib diisi.',
            'rfid_uid.unique' => 'UID kartu RFID sudah digunakan oleh mahasiswa lain.',
        ];
    }
}
