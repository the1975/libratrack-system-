@extends('layouts.app')

@section('title', 'Edit Perangkat RFID')
@section('breadcrumb', 'Perangkat RFID / Edit')
@section('page_title', 'Edit Perangkat RFID')

@section('content')
<div class="lt-fade-up max-w-2xl space-y-5">
    <form method="POST" action="{{ route('devices.update', $device) }}" class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-7 space-y-6">
        @csrf
        @method('PUT')

        @include('devices._form')

        <div class="pt-4 border-t border-[#F1F5F9] flex items-center justify-end gap-3">
            <a href="{{ route('devices.index') }}" class="lt-btn rounded-xl border border-[#E2E8F0] px-4 py-2.5 text-sm font-medium text-[#475569] hover:bg-[#F8FAFC]">
                Batal
            </a>
            <button type="submit" class="lt-btn rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-5 py-2.5 text-sm font-semibold text-white shadow-sm cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>

    {{-- Panel Reset Token API --}}
    <section class="bg-white rounded-2xl border border-[#E2E8F0] p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-[#172554]">Reset Token API Perangkat</h2>
            <p class="mt-1 text-xs text-[#64748B]">
                Buat token baru jika token lama hilang atau perlu diganti. Token lama akan langsung ditolak server.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('devices.regenerate-token', $device) }}"
            onsubmit="return confirm('Buat ulang token API untuk {{ $device->device_code }}? Token lama tidak akan berlaku lagi.')"
            class="shrink-0"
        >
            @csrf
            <button type="submit" class="lt-btn rounded-xl border border-amber-300 bg-amber-50 hover:bg-amber-100 px-4 py-2 text-xs font-semibold text-[#D97706] cursor-pointer">
                Buat Ulang Token
            </button>
        </form>
    </section>
</div>
@endsection
