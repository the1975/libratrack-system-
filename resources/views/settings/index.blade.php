@extends('layouts.app')

@section('title', 'Pengaturan')
@section('breadcrumb', 'Pengaturan')
@section('page_title', 'Pengaturan')

@section('content')
<div class="lt-fade-up grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-7 space-y-6">
        {{-- Profil Administrator --}}
        <section class="bg-white rounded-2xl border border-[#E2E8F0] p-6">
            <h2 class="text-base font-bold text-[#172554]">Profil Administrator</h2>

            <form method="POST" action="{{ route('settings.profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-[#172554]">Nama Lengkap</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $admin->name) }}"
                        required
                        class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] transition focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('name') border-[#DC2626] @enderror"
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-[#172554]">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $admin->email) }}"
                        required
                        class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] transition focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('email') border-[#DC2626] @enderror"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="lt-btn rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-5 py-2.5 text-sm font-semibold text-white cursor-pointer">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </section>

        {{-- Ubah Kata Sandi --}}
        <section class="bg-white rounded-2xl border border-[#E2E8F0] p-6">
            <h2 class="text-base font-bold text-[#172554]">Ubah Kata Sandi</h2>

            <form method="POST" action="{{ route('settings.password.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-[#172554]">Kata Sandi Saat Ini</label>
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] transition focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('current_password') border-[#DC2626] @enderror"
                    >
                    @error('current_password')
                        <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-[#172554]">Kata Sandi Baru</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] transition focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('password') border-[#DC2626] @enderror"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-[#172554]">Konfirmasi Kata Sandi</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] transition focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="lt-btn rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-5 py-2.5 text-sm font-semibold text-white cursor-pointer">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </section>
    </div>

    {{-- Informasi Sistem --}}
    <aside class="lg:col-span-5 bg-white rounded-2xl border border-[#E2E8F0] p-6">
        <h2 class="text-base font-bold text-[#172554]">Informasi Sistem</h2>

        <dl class="mt-5 divide-y divide-[#F1F5F9] text-sm">
            <div class="py-3 first:pt-0 flex items-center justify-between gap-4">
                <dt class="text-[#64748B]">Aplikasi</dt>
                <dd class="font-semibold text-[#172554]">LibraTrack v1.0.0</dd>
            </div>
            <div class="py-3 flex items-center justify-between gap-4">
                <dt class="text-[#64748B]">Mode Pencatatan</dt>
                <dd class="font-medium text-[#172554]">Kunjungan Masuk (Entry-Only)</dd>
            </div>
            <div class="py-3 flex items-center justify-between gap-4">
                <dt class="text-[#64748B]">Cooldown Tap Duplikat</dt>
                <dd class="font-medium text-[#172554] tabular-nums">{{ $cooldownSeconds }} detik</dd>
            </div>
            <div class="py-3 flex items-center justify-between gap-4">
                <dt class="text-[#64748B]">Zona Waktu Server</dt>
                <dd class="font-medium text-[#172554]">{{ $timezone }}</dd>
            </div>
            <div class="py-3 last:pb-0 flex items-center justify-between gap-4">
                <dt class="text-[#64748B]">Endpoint IoT</dt>
                <dd class="font-mono text-xs text-[#334155]">POST /api/attendance/scan</dd>
            </div>
        </dl>
    </aside>
</div>
@endsection
