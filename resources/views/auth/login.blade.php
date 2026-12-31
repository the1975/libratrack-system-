@extends('layouts.guest')

@section('title', 'Portal Administrator')

@section('content')

<style>
    @keyframes loginFadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes loginFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes gradientFlow {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    @keyframes floatOrb {
        0%, 100% { transform: translate3d(0, 0, 0); }
        50% { transform: translate3d(25px, -30px, 0); }
    }

    @keyframes floatReverse {
        0%, 100% { transform: translate3d(0, 0, 0); }
        50% { transform: translate3d(-25px, 25px, 0); }
    }

    @keyframes particleFloat {
        0% { transform: translateY(20px); opacity: 0; }
        20%, 80% { opacity: .65; }
        100% { transform: translateY(-100px); opacity: 0; }
    }

    @keyframes radarPulse {
        0% { transform: scale(.5); opacity: .8; }
        100% { transform: scale(1.8); opacity: 0; }
    }

    @keyframes radarRotate {
        to { transform: rotate(360deg); }
    }

    @keyframes gridMove {
        from { background-position: 0 0; }
        to { background-position: 40px 40px; }
    }

    @keyframes shine {
        0% { transform: translateX(-150%); }
        100% { transform: translateX(150%); }
    }

    .lt-login-card {
        animation: loginFadeUp .8s cubic-bezier(.2,.7,.2,1) both;
        transform: translateZ(0);
    }

    .lt-login-left {
        position: relative;
        isolation: isolate;
        background-size: 200% 200%;
        animation: gradientFlow 12s ease infinite;
    }

    .lt-grid-bg {
        position: absolute;
        inset: 0;
        opacity: .12;
        pointer-events: none;
        background-image:
            linear-gradient(rgba(255,255,255,.25) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.25) 1px, transparent 1px);
        background-size: 40px 40px;
        animation: gridMove 8s linear infinite;
        mask-image: linear-gradient(to bottom, black, transparent);
    }

    .lt-login-form {
        animation: loginFadeUp .9s .2s ease both;
    }

    .lt-orb {
        position: absolute;
        border-radius: 9999px;
        filter: blur(45px);
        pointer-events: none;
        z-index: -1;
    }

    .lt-orb-one {
        width: 220px;
        height: 220px;
        top: -70px;
        right: -60px;
        background: rgba(96,165,250,.22);
        animation: floatOrb 9s ease-in-out infinite;
    }

    .lt-orb-two {
        width: 200px;
        height: 200px;
        bottom: 0;
        left: -70px;
        background: rgba(34,211,238,.17);
        animation: floatReverse 11s ease-in-out infinite;
    }

    .lt-particle {
        position: absolute;
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: rgba(255,255,255,.8);
        box-shadow: 0 0 12px rgba(147,197,253,.9);
        pointer-events: none;
        animation: particleFloat 7s linear infinite;
    }

    .lt-radar {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lt-radar-ring {
        position: absolute;
        inset: 10px;
        border: 1px solid rgba(191,219,254,.35);
        border-radius: 50%;
        animation: radarPulse 3s ease-out infinite;
    }

    .lt-radar-ring:nth-child(2) {
        animation-delay: 1s;
    }

    .lt-radar-ring:nth-child(3) {
        animation-delay: 2s;
    }

    .lt-radar-circle {
        position: absolute;
        inset: 18px;
        border: 1px dashed rgba(191,219,254,.4);
        border-radius: 50%;
        animation: radarRotate 12s linear infinite;
    }

    .lt-radar-core {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.4);
        box-shadow: 0 0 30px rgba(96,165,250,.3);
        backdrop-filter: blur(8px);
    }

    .lt-login-input {
        transition: border-color .25s ease,
                    box-shadow .25s ease,
                    transform .25s ease,
                    background-color .25s ease;
    }

    .lt-login-input:hover {
        border-color: #93B4F5;
    }

    .lt-login-input:focus {
        transform: translateY(-2px);
        border-color: #1646B8;
        box-shadow: 0 0 0 4px rgba(22,70,184,.10);
        outline: none;
    }

    .lt-login-submit {
        position: relative;
        overflow: hidden;
        transition: transform .25s ease,
                    box-shadow .25s ease,
                    background-color .25s ease;
    }

    .lt-login-submit::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 45%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.2),
            transparent
        );
        transform: translateX(-150%);
    }

    .lt-login-submit:hover::after {
        animation: shine .8s ease;
    }

    .lt-login-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(22,70,184,.25);
    }

    .lt-login-submit:active {
        transform: translateY(0);
    }

    .lt-feature-icon {
        transition: transform .3s ease, background-color .3s ease;
    }

    .lt-feature:hover .lt-feature-icon {
        transform: scale(1.1) rotate(-5deg);
        background-color: rgba(255,255,255,.16);
    }

    /* Tablet */
    @media (max-width: 767px) {
        .lt-login-card {
            max-width: 520px;
        }

        .lt-login-left {
            padding: 28px 26px;
        }

        .lt-radar {
            width: 105px;
            height: 105px;
        }

        .lt-radar-core {
            width: 45px;
            height: 45px;
        }

        .lt-radar-core svg {
            width: 23px;
            height: 23px;
        }

        .lt-login-form {
            animation-delay: .1s;
        }
    }

    /* Mobile */
    @media (max-width: 480px) {
        .lt-login-card {
            border-radius: 18px;
        }

        .lt-login-left {
            padding: 24px 22px;
        }

        .lt-login-left h1 {
            font-size: 26px;
        }

        .lt-login-left .lt-features {
            margin-top: 22px;
            gap: 15px;
        }

        .lt-login-left .lt-footer-brand {
            margin-top: 24px;
        }

        .lt-form-panel {
            padding: 27px 22px;
        }

        .lt-form-panel h2 {
            font-size: 25px;
        }

        .lt-login-form {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>

<div
    id="loginCard"
    class="lt-login-card relative w-full max-w-[1000px] bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_25px_80px_-25px_rgba(11,40,107,0.35)] overflow-hidden grid grid-cols-1 md:grid-cols-2"
>

    {{-- PANEL KIRI --}}
    <div class="lt-login-left relative bg-gradient-to-br from-[#071D52] via-[#103691] to-[#2160D5] text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden">

        <div class="lt-grid-bg"></div>
        <div class="lt-orb lt-orb-one"></div>
        <div class="lt-orb lt-orb-two"></div>

        {{-- Partikel digital --}}
        <div class="lt-particle" style="top:25%;left:12%;animation-delay:0s"></div>
        <div class="lt-particle" style="top:55%;left:80%;animation-delay:1.5s"></div>
        <div class="lt-particle" style="top:75%;left:25%;animation-delay:3s"></div>
        <div class="lt-particle" style="top:35%;left:65%;animation-delay:4.5s"></div>
        <div class="lt-particle" style="top:85%;left:75%;animation-delay:2s"></div>

        <div class="relative z-10">

            {{-- Logo --}}
            <div class="inline-flex items-center">
                <x-brand-logo class="w-10 h-10" />
            </div>

            <h1 class="mt-5 text-3xl font-bold tracking-tight text-white">
                LibraTrack
            </h1>

            <p class="mt-2.5 text-sm sm:text-[15px] leading-relaxed text-blue-100/90 max-w-xs">
                Sistem Pencatatan Kunjungan Perpustakaan Berbasis RFID &amp; IoT
            </p>

            {{-- Radar RFID --}}
            <div class="lt-radar my-7 hidden sm:flex">
                <div class="lt-radar-ring"></div>
                <div class="lt-radar-ring"></div>
                <div class="lt-radar-ring"></div>
                <div class="lt-radar-circle"></div>

                <div class="lt-radar-core">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z"/>
                    </svg>
                </div>
            </div>

            {{-- Fitur --}}
            <div class="lt-features mt-8 space-y-5">

                <div class="lt-feature flex items-start gap-3.5 group">
                    <div class="lt-feature-icon w-10 h-10 rounded-full border border-white/25 bg-white/5 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold">Pencatatan Otomatis ESP32</h2>
                        <p class="mt-0.5 text-xs text-blue-100/80">
                            Otomatisasi tap kartu RFID mahasiswa secara instan.
                        </p>
                    </div>
                </div>

                <div class="lt-feature flex items-start gap-3.5 group">
                    <div class="lt-feature-icon w-10 h-10 rounded-full border border-white/25 bg-white/5 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold">Pantauan Real-time</h2>
                        <p class="mt-0.5 text-xs text-blue-100/80">
                            Monitoring aktivitas kunjungan langsung di dashboard.
                        </p>
                    </div>
                </div>

                <div class="lt-feature flex items-start gap-3.5 group">
                    <div class="lt-feature-icon w-10 h-10 rounded-full border border-white/25 bg-white/5 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold">Laporan Terpusat</h2>
                        <p class="mt-0.5 text-xs text-blue-100/80">
                            Rekapitulasi data kunjungan harian dan bulanan.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div class="lt-footer-brand relative z-10 mt-10 pt-5 border-t border-white/15">
            <p class="text-xs text-blue-100/75">
                LibraTrack Library Visitor Tracking System
            </p>
        </div>
    </div>

    {{-- PANEL KANAN --}}
    <div class="lt-form-panel p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">

        <div class="lt-login-form">

            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold tracking-wider uppercase bg-[#EAF1FF] text-[#1646B8]">
                Portal Administrator
            </span>

            <h2 class="mt-4 text-2xl sm:text-[28px] font-bold tracking-tight text-[#172554]">
                Masuk
            </h2>

            <p class="mt-2 text-sm text-[#64748B]">
                Selamat datang kembali. Silakan masuk ke akun administrator Anda.
            </p>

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

            <form method="POST" action="{{ route('login.attempt') }}" id="loginForm" class="mt-7 space-y-5">
                @csrf

                {{-- EMAIL --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-[#172554]">
                        Email Administrator
                    </label>

                    <div class="mt-1.5 relative group">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#64748B] group-focus-within:text-[#1646B8]">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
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
                            class="lt-login-input w-full rounded-xl border border-[#E2E8F0] bg-white pl-10 pr-4 py-3 text-sm text-[#172554] placeholder:text-[#94A3B8]"
                        >
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-[#172554]">
                        Kata Sandi
                    </label>

                    <div class="mt-1.5 relative group">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#64748B] group-focus-within:text-[#1646B8]">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                            </svg>
                        </span>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="lt-login-input w-full rounded-xl border border-[#E2E8F0] bg-white pl-10 pr-11 py-3 text-sm text-[#172554] placeholder:text-[#94A3B8]"
                        >

                        <button
                            type="button"
                            id="togglePasswordBtn"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#64748B] hover:text-[#172554] transition-colors cursor-pointer"
                        >
                            <svg id="eyeIconOpen" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            </svg>

                            <svg id="eyeIconClosed" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- REMEMBER ME --}}
                <div class="flex items-center justify-between text-xs sm:text-sm">
                    <label class="inline-flex items-center gap-2 text-[#475569] cursor-pointer select-none">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-[#CBD5E1] text-[#1646B8] focus:ring-[#1646B8]"
                        >
                        <span>Ingat saya</span>
                    </label>
                </div>

                {{-- TOMBOL LOGIN --}}
                <button
                    type="submit"
                    id="loginSubmitBtn"
                    class="lt-login-submit w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1646B8] hover:bg-[#123B9C] text-white font-semibold text-sm py-3.5 px-4 shadow-sm cursor-pointer"
                >
                    <span id="loginBtnLabel">Masuk ke Dashboard</span>

                    <svg id="loginBtnSpinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
                    </svg>
                </button>

            </form>

            <p class="mt-7 text-center text-xs text-[#64748B]">
                Butuh bantuan? Hubungi administrator sistem perpustakaan.
            </p>

        </div>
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

    // Tampilkan / sembunyikan password
    if (toggleBtn && pwdInput && eyeOpen && eyeClosed) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = pwdInput.type === 'password';

            pwdInput.type = isHidden ? 'text' : 'password';

            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);
        });
    }

    // Animasi loading saat form dikirim
    if (loginForm && submitBtn && btnLabel && btnSpinner) {
        loginForm.addEventListener('submit', () => {
            submitBtn.disabled = true;

            submitBtn.classList.add(
                'opacity-80',
                'cursor-not-allowed'
            );

            btnLabel.textContent = 'Memproses...';
            btnSpinner.classList.remove('hidden');
        });
    }

    // Efek parallax ringan untuk desktop
    const card = document.getElementById('loginCard');

    const desktopPointer = window.matchMedia(
        '(hover: hover) and (pointer: fine)'
    );

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    if (card && desktopPointer.matches && !reducedMotion.matches) {
        card.addEventListener('mousemove', (event) => {
            const rect = card.getBoundingClientRect();

            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;

            card.style.transform =
                `perspective(1200px) rotateY(${x * 1.2}deg) rotateX(${y * -1.2}deg)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform =
                'perspective(1200px) rotateY(0deg) rotateX(0deg)';
        });
    }

});
</script>

@endsection