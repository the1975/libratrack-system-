@extends('layouts.guest')

@section('title', 'Portal Administrator')

@section('content')
<div class="lt-fade-up w-full max-w-[960px] bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_20px_50px_-24px_rgba(11,40,107,0.22)] overflow-hidden grid grid-cols-1 md:grid-cols-2">
    {{-- Panel Kiri: Identitas LibraTrack --}}
    <div class="relative bg-gradient-to-br from-[#0B286B] via-[#103691] to-[#1646B8] text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden">
        <div class="lt-grid-bg absolute inset-0 pointer-events-none"></div>

        <div class="relative z-10">
            <div class="inline-flex items-center text-white">
                <x-brand-logo class="w-14 h-14 drop-shadow-sm" />
            </div>

            <h1 class="mt-5 text-3xl font-bold tracking-tight text-white">LibraTrack</h1>
            <p class="mt-2.5 text-sm sm:text-[15px] leading-relaxed text-blue-100/90 max-w-xs">
                Sistem Pencatatan Kunjungan Perpustakaan Berbasis RFID &amp; IoT
            </p>

            <div class="mt-9 space-y-5">
                <div class="flex items-start gap-3.5 group">
                    <div class="w-10 h-10 rounded-full border border-white/25 bg-white/5 flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-white">Pencatatan Otomatis ESP32</h2>
                        <p class="mt-0.5 text-xs text-blue-100/80">Otomatisasi tap kartu RFID mahasiswa secara instan</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 group">
                    <div class="w-10 h-10 rounded-full border border-white/25 bg-white/5 flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-white">Pantauan Real-time</h2>
                        <p class="mt-0.5 text-xs text-blue-100/80">Monitoring aktivitas kunjungan langsung di dashboard</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 group">
                    <div class="w-10 h-10 rounded-full border border-white/25 bg-white/5 flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-white">Laporan Terpusat</h2>
                        <p class="mt-0.5 text-xs text-blue-100/80">Rekapitulasi data kunjungan harian &amp; bulanan</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 mt-10 pt-5 border-t border-white/15">
            <p class="text-xs text-blue-100/75">LibraTrack Library Visitor Tracking System</p>
        </div>
    </div>

    {{-- Panel Kanan: Form Login --}}
    <div class="p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold tracking-wider uppercase bg-[#EAF1FF] text-[#1646B8]">
                Portal Administrator
            </span>
            <h2 class="mt-4 text-2xl sm:text-[28px] font-bold tracking-tight text-[#172554]">Masuk</h2>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-[#16A34A]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-[#DC2626]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" id="loginForm" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-[#172554]">Email Administrator</label>
                <div class="mt-1.5 relative group">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#64748B] transition-colors group-focus-within:text-[#1646B8]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                    </span>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@libratrack.ac.id"
                        class="w-full rounded-xl border border-[#E2E8F0] bg-white pl-10 pr-4 py-2.5 text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
                    >
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-[#172554]">Kata Sandi</label>
                <div class="mt-1.5 relative group">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#64748B] transition-colors group-focus-within:text-[#1646B8]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                    </span>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-[#E2E8F0] bg-white pl-10 pr-11 py-2.5 text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
                    >
                    <button
                        type="button"
                        id="togglePasswordBtn"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#64748B] hover:text-[#172554] transition-colors cursor-pointer"
                    >
                        <svg id="eyeIconOpen" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <svg id="eyeIconClosed" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs sm:text-sm">
                <label class="inline-flex items-center gap-2 text-[#475569] cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-[#CBD5E1] text-[#1646B8] focus:ring-[#1646B8]">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button
                type="submit"
                id="loginSubmitBtn"
                class="lt-btn w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1646B8] hover:bg-[#123B9C] text-white font-semibold text-sm py-3 px-4 shadow-sm hover:shadow cursor-pointer"
            >
                <span id="loginBtnLabel">Masuk ke Dashboard</span>
                <svg id="loginBtnSpinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
                </svg>
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-[#64748B]">
            Butuh bantuan? Hubungi administrator sistem perpustakaan.
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const pwdInput = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeIconOpen');
    const eyeClosed = document.getElementById('eyeIconClosed');
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const btnLabel = document.getElementById('loginBtnLabel');
    const btnSpinner = document.getElementById('loginBtnSpinner');

    if (toggleBtn && pwdInput) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);
        });
    }

    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', () => {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
            btnLabel.textContent = 'Memproses...';
            btnSpinner.classList.remove('hidden');
        });
    }
});
</script>
@endsection
