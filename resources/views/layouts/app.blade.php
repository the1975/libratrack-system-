<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — LibraTrack</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unp.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F5F8FF] text-[#172554] antialiased">

    @php
        $navItems = [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'match' => 'dashboard'],
            ['label' => 'Mahasiswa', 'route' => 'students.index', 'match' => 'students.*'],
            ['label' => 'Perangkat RFID', 'route' => 'devices.index', 'match' => 'devices.*'],
            ['label' => 'Riwayat Kunjungan', 'route' => 'visits.index', 'match' => 'visits.*'],
            ['label' => 'Laporan', 'route' => 'reports.index', 'match' => 'reports.*'],
            ['label' => 'Display Monitor', 'url' => url('/display'), 'match' => 'display', 'external' => true],
            ['label' => 'Pengaturan', 'route' => 'settings.index', 'match' => 'settings.*'],
        ];

        $userName = auth()->user()->name ?? 'Admin Perpustakaan';
        $initials = collect(explode(' ', trim($userName)))
            ->filter()
            ->take(2)
            ->map(fn ($word) => strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    @endphp

    {{-- Backdrop Mobile Drawer --}}
    <div
        id="sidebarBackdrop"
        class="fixed inset-0 z-40 bg-[#0B286B]/40 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-200 lg:hidden">
    </div>

    <div class="min-h-screen flex">

        {{-- Sidebar Navigasi Kiri --}}
        <aside
            id="appSidebar"
            class="lt-sidebar fixed inset-y-0 left-0 z-50 w-64 bg-[#0B286B] text-white flex flex-col justify-between transform -translate-x-full transition-transform duration-250 ease-out lg:translate-x-0 lg:static lg:shrink-0">

            <div>

                {{-- Brand LibraTrack dengan Logo UNP Kediri --}}
                <div class="h-20 px-6 flex items-center justify-between border-b border-white/10">

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">

                        <img
                            src="{{ asset('images/logo-unp.png') }}"
                            alt="Logo Universitas Nusantara PGRI Kediri"
                            class="w-11 h-11 object-contain shrink-0 transition-transform duration-200 group-hover:scale-105"
                        >

                        <div>
                            <p class="text-[17px] font-bold leading-tight tracking-tight text-white">
                                LibraTrack
                            </p>

                            <p class="text-[11px] text-blue-200/75 leading-tight mt-0.5">
                                Sistem Perpustakaan
                            </p>
                        </div>

                    </a>

                    <button
                        type="button"
                        id="closeSidebarBtn"
                        class="lg:hidden p-1.5 rounded-lg text-blue-200 hover:text-white hover:bg-white/10 cursor-pointer"
                        aria-label="Tutup menu">

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>

                    </button>

                </div>

                {{-- Menu Utama --}}
                <nav class="px-3.5 py-5 space-y-1.5" aria-label="Navigasi Utama">

                    @foreach ($navItems as $item)

                        @php
                            $active = request()->routeIs($item['match']);
                            $href = $item['url'] ?? route($item['route']);
                            $isExternal = !empty($item['external']);
                        @endphp

                        <a
                            href="{{ $href }}"
                            @if ($isExternal) target="_blank" rel="noopener noreferrer" @endif
                            class="lt-nav-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ $active ? 'bg-[#1646B8] text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}"
                        >

                            @switch($item['match'])

                                @case('dashboard')
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                    @break

                                @case('students.*')
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    @break

                                @case('devices.*')
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Zm.75-12h9v9h-9v-9Z" />
                                    </svg>
                                    @break

                                @case('visits.*')
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    @break

                                @case('reports.*')
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                    @break

                                @case('display')
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                                    </svg>
                                    @break

                                @default
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>

                            @endswitch

                            <span>{{ $item['label'] }}</span>

                        </a>

                    @endforeach

                </nav>

            </div>

            {{-- Footer Sidebar: Keluar & Versi --}}
            <div class="px-5 py-5 border-t border-white/10 space-y-3">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="lt-nav-link w-full flex items-center gap-2.5 px-2.5 py-2 rounded-xl text-sm font-medium text-blue-100/80 hover:text-white hover:bg-white/10 cursor-pointer">

                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                        </svg>

                        <span>Keluar</span>

                    </button>

                </form>

                <p class="px-2.5 text-xs text-blue-200/55">
                    Sistem v1.0.0
                </p>

            </div>

        </aside>

        {{-- Area Konten Kanan --}}
        <div class="flex-1 min-w-0 flex flex-col">

            {{-- Topbar --}}
            <header class="sticky top-0 z-30 h-20 bg-white/95 backdrop-blur border-b border-[#E2E8F0] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">

                <div class="flex items-center gap-3 min-w-0">

                    <button
                        type="button"
                        id="openSidebarBtn"
                        class="lt-sidebar-toggle p-2 rounded-xl border border-[#E2E8F0] bg-white text-[#172554] hover:bg-[#F5F8FF] transition-colors cursor-pointer shrink-0"
                        aria-label="Buka atau tutup menu">

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>

                    </button>

                    <div class="min-w-0">

                        <p class="text-xs text-[#64748B] truncate">
                            Beranda
                            <span class="mx-1 text-[#CBD5E1]">/</span>
                            <span class="text-[#172554] font-medium">@yield('breadcrumb', 'Dashboard')</span>
                        </p>

                        <h1 class="text-lg sm:text-xl font-bold tracking-tight text-[#172554] truncate">
                            @yield('page_title', 'Dashboard')
                        </h1>

                    </div>

                </div>

                <div class="flex items-center gap-3 sm:gap-4">

                    {{-- Pencarian Mahasiswa --}}
                    <form action="{{ route('students.index') }}" method="GET" class="hidden md:block relative">

                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#94A3B8]">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </span>

                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari mahasiswa, NIM, perangkat..."
                            class="w-64 lg:w-72 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] pl-9 pr-3.5 py-2 text-xs sm:text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:bg-white focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
                        >

                    </form>

                    {{-- Notifikasi Kunjungan --}}
                    <a
                        href="{{ route('visits.index') }}"
                        class="p-2 rounded-xl text-[#475569] hover:text-[#1646B8] hover:bg-[#EAF1FF] transition-colors"
                        title="Riwayat Kunjungan"
                        aria-label="Notifikasi Kunjungan">

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>

                    </a>

                    {{-- Profil Administrator --}}
                    <a
                        href="{{ route('settings.index') }}"
                        class="flex items-center gap-2.5 pl-1 pr-2 py-1 rounded-xl hover:bg-[#F5F8FF] transition-colors">

                        <div class="w-9 h-9 rounded-full bg-[#EAF1FF] border border-[#1646B8]/15 text-[#1646B8] font-semibold text-xs flex items-center justify-center shrink-0">
                            {{ $initials ?: 'AP' }}
                        </div>

                        <div class="hidden sm:block text-left leading-tight">
                            <p class="text-sm font-semibold text-[#172554]">
                                {{ $userName }}
                            </p>
                            <p class="text-[11px] text-[#64748B]">
                                Administrator
                            </p>
                        </div>

                    </a>

                </div>

            </header>

            {{-- Flash Message --}}
            @if (session('success'))
                <div class="px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="lt-fade-up rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-[#16A34A] font-medium">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- Konten Halaman --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

        </div>

    </div>

    {{-- CSS Sidebar --}}
    <style>
        .lt-sidebar-toggle {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
        }

        .lt-sidebar {
            transition: transform 0.25s ease, width 0.25s ease, padding 0.25s ease;
        }

        @media (min-width: 1024px) {
            .lt-sidebar {
                position: static !important;
                transform: none !important;
                width: 16rem !important;
                flex-shrink: 0 !important;
            }

            body.lt-sidebar-collapsed .lt-sidebar {
                width: 0 !important;
                min-width: 0 !important;
                overflow: hidden !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                border-right: 0 !important;
            }
        }
    </style>

    {{-- JavaScript Sidebar --}}
    <script>
    document.addEventListener('DOMContentLoaded', () => {

        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');

        // Pulihkan kondisi sidebar desktop saat pindah halaman
        if (
            window.innerWidth >= 1024 &&
            localStorage.getItem('lt_sidebar_collapsed') === '1'
        ) {
            document.body.classList.add('lt-sidebar-collapsed');
        }

        function toggleDrawer(open) {
            if (!sidebar || !backdrop) return;

            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('opacity-0', !open);
            backdrop.classList.toggle('pointer-events-none', !open);
        }

        // Tombol buka/tutup sidebar
        openBtn?.addEventListener('click', () => {

            if (window.innerWidth >= 1024) {

                const isCollapsed = document.body.classList.toggle('lt-sidebar-collapsed');

                localStorage.setItem(
                    'lt_sidebar_collapsed',
                    isCollapsed ? '1' : '0'
                );

            } else {

                const isClosed = sidebar.classList.contains('-translate-x-full');
                toggleDrawer(isClosed);

            }

        });

        // Tutup sidebar mobile
        closeBtn?.addEventListener('click', () => toggleDrawer(false));

        // Tutup sidebar ketika backdrop ditekan
        backdrop?.addEventListener('click', () => toggleDrawer(false));

        // Penyesuaian sidebar saat ukuran layar berubah
        window.addEventListener('resize', () => {

            if (window.innerWidth >= 1024) {

                backdrop?.classList.add('opacity-0', 'pointer-events-none');
                sidebar?.classList.remove('-translate-x-full');

            } else {

                sidebar?.classList.add('-translate-x-full');

            }

        });

    });
    </script>

    @stack('scripts')

</body>
</html>