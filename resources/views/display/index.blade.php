<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layar Kunjungan — LibraTrack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F8FF] text-[#172554] antialiased overflow-x-hidden">
    @php
        $tones = [
            'bg-indigo-100 text-indigo-700',
            'bg-sky-100 text-sky-700',
            'bg-teal-100 text-teal-700',
            'bg-violet-100 text-violet-700',
            'bg-slate-200 text-slate-700',
            'bg-rose-100 text-rose-700',
        ];
    @endphp

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Panel Kiri: Identitas, Jam Real-time & Prompt Tap Kartu --}}
        <aside class="relative lg:col-span-5 xl:col-span-4 bg-gradient-to-br from-[#0B286B] via-[#0F3284] to-[#1646B8] text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden min-h-[280px] lg:min-h-screen">
            <div class="lt-grid-bg absolute inset-0 pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-[#3B82F6]/20 blur-3xl pointer-events-none"></div>

            {{-- Brand & Tombol Kembali ke Dashboard --}}
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-white text-[#1646B8] flex items-center justify-center shadow-sm shrink-0">
                        <x-brand-logo class="w-7 h-7" />
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white">LibraTrack</span>
                </div>

                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 hover:bg-white/20 px-3.5 py-2 text-xs sm:text-sm font-medium text-white backdrop-blur-sm transition"
                        title="Kembali ke Dashboard"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                @endauth
            </div>

            {{-- Jam & Tanggal Real-time --}}
            <div class="relative z-10 my-10 lg:my-0">
                <div class="flex items-baseline gap-2.5">
                    <p id="liveClock" class="text-6xl sm:text-7xl xl:text-[84px] font-light tracking-tight leading-none text-white tabular-nums">
                        {{ now()->format('H:i') }}
                    </p>
                    <span class="text-sm font-medium text-blue-200/80 tracking-wide">WIB</span>
                </div>
                <p id="liveDate" class="mt-4 text-base sm:text-lg font-medium text-blue-100/95">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
                <p class="mt-1 text-xs sm:text-sm text-blue-200/75">
                    {{ $displayLabel }}
                </p>
            </div>

            {{-- Status Siap Memindai --}}
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2.5 rounded-full border border-white/20 bg-white/10 backdrop-blur-sm px-4 py-2.5 text-sm font-medium text-white">
                    <svg class="w-5 h-5 text-blue-100 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z" />
                    </svg>
                    <span>Tempelkan kartu untuk masuk</span>
                </div>
            </div>
        </aside>

        {{-- Panel Kanan: Daftar Kunjungan Terbaru (Bersih & Tanpa Info Sensitif) --}}
        <main class="lg:col-span-7 xl:col-span-8 bg-[#F8FAFC] p-6 sm:p-10 lg:p-14 flex flex-col">
            <header class="flex flex-wrap items-center justify-between gap-3 pb-6">
                <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-[#172554]">
                    Kunjungan Terbaru
                </h1>

                <div class="inline-flex items-center gap-2 text-xs sm:text-sm font-medium text-[#64748B]">
                    <span id="connDot" class="w-2 h-2 rounded-full bg-[#16A34A] lt-pulse-dot shrink-0"></span>
                    <span id="todayCountText" class="tabular-nums">{{ number_format($todayCount, 0, ',', '.') }} kunjungan hari ini</span>
                </div>
            </header>

            <section id="visitsFeedWrapper" class="flex-1">
                <div id="emptyState" class="{{ empty($initialVisits) ? '' : 'hidden' }} h-full min-h-[320px] flex flex-col items-center justify-center text-center px-6 py-16">
                    <div class="w-14 h-14 rounded-2xl bg-[#EAF1FF] text-[#1646B8] flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z" />
                        </svg>
                    </div>
                    <p class="mt-4 text-base font-semibold text-[#172554]">Menunggu kunjungan pertama</p>
                    <p class="mt-1 text-sm text-[#64748B]">Nama mahasiswa akan langsung tampil di sini setelah kartu dipindai.</p>
                </div>

                <ul id="visitsList" class="{{ empty($initialVisits) ? 'hidden' : '' }} divide-y divide-[#E2E8F0]/70">
                    @foreach ($initialVisits as $index => $visit)
                        @php $tone = $tones[$visit['tone_index'] % count($tones)]; @endphp
                        <li
                            data-visit-id="{{ $visit['id'] }}"
                            class="py-4 sm:py-5 px-3 -mx-3 rounded-2xl flex items-center justify-between gap-4 transition-colors duration-200 {{ $index === 0 ? 'bg-white/80 shadow-[0_1px_2px_rgba(11,40,107,0.03)]' : '' }}"
                        >
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="w-11 h-11 rounded-full {{ $tone }} text-sm font-semibold flex items-center justify-center shrink-0">
                                    {{ $visit['initials'] }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[15px] sm:text-base font-semibold text-[#172554] truncate">{{ $visit['name'] }}</p>
                                    <p class="text-xs sm:text-sm text-[#64748B] truncate">{{ $visit['location'] }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-medium text-[#64748B] tabular-nums shrink-0">{{ $visit['time'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </main>
    </div>

    {{-- Pop-up Selamat Datang (muncul otomatis saat ada tap kartu baru) --}}
    <div
        id="welcomeModal"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-[#0B286B]/30 backdrop-blur-[4px]"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalStudentName"
    >
        <div
            id="welcomeModalCard"
            class="lt-modal-pop relative w-full max-w-md rounded-3xl border border-[#E2E8F0] bg-white p-8 sm:p-9 shadow-[0_28px_60px_-20px_rgba(11,40,107,0.32)] overflow-hidden"
        >
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-emerald-50 border border-emerald-200/70 text-[#16A34A] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <span class="text-xs font-semibold uppercase tracking-[0.12em] text-[#16A34A]">
                    Selamat Datang
                </span>
            </div>

            <h2 id="modalStudentName" class="mt-5 text-3xl sm:text-[34px] font-bold tracking-tight text-[#172554] leading-tight">
                —
            </h2>

            <p id="modalMeta" class="mt-2 text-sm sm:text-[15px] text-[#64748B] tabular-nums">
                —
            </p>

            {{-- Progress bar penutup otomatis --}}
            <div class="mt-7 h-1 w-full rounded-full bg-[#EAF1FF] overflow-hidden">
                <div id="modalProgressBar" class="h-full w-full rounded-full bg-[#1646B8]"></div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const endpointUrl = @json(route('display.latest'));
        const activeDeviceCode = @json($activeDeviceCode);
        const tones = [
            ['bg-indigo-100', 'text-indigo-700'],
            ['bg-sky-100', 'text-sky-700'],
            ['bg-teal-100', 'text-teal-700'],
            ['bg-violet-100', 'text-violet-700'],
            ['bg-slate-200', 'text-slate-700'],
            ['bg-rose-100', 'text-rose-700'],
        ];

        let lastSeenId = Number(@json($latestVisitId)) || 0;
        let modalTimer = null;

        const liveClock = document.getElementById('liveClock');
        const liveDate = document.getElementById('liveDate');
        const connDot = document.getElementById('connDot');
        const todayCountText = document.getElementById('todayCountText');
        const emptyState = document.getElementById('emptyState');
        const visitsList = document.getElementById('visitsList');
        const welcomeModal = document.getElementById('welcomeModal');
        const welcomeModalCard = document.getElementById('welcomeModalCard');
        const modalStudentName = document.getElementById('modalStudentName');
        const modalMeta = document.getElementById('modalMeta');
        const modalProgressBar = document.getElementById('modalProgressBar');

        // 1. Jam & tanggal live zona waktu WIB
        function updateClock() {
            const now = new Date();
            if (liveClock) {
                const timeStr = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                }).format(now).replace('.', ':');
                liveClock.textContent = timeStr;
            }
            if (liveDate) {
                liveDate.textContent = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                }).format(now);
            }
        }
        updateClock();
        setInterval(updateClock, 1000);

        // 2. Pop-up Selamat Datang (reset & restart animasi progress bar jika ada tap baru berurutan)
        function hideWelcomeModal() {
            welcomeModal.classList.add('hidden');
            welcomeModal.classList.remove('flex');
            if (modalTimer) {
                clearTimeout(modalTimer);
                modalTimer = null;
            }
        }

        function showWelcomeModal(visit) {
            modalStudentName.textContent = visit.name;
            modalMeta.textContent = `${visit.location}  ·  ${visit.time_label}`;

            welcomeModal.classList.remove('hidden');
            welcomeModal.classList.add('flex');

            // Restart animasi pop-in & progress bar
            welcomeModalCard.classList.remove('lt-modal-pop');
            modalProgressBar.classList.remove('lt-progress-bar');
            void welcomeModalCard.offsetWidth;
            welcomeModalCard.classList.add('lt-modal-pop');
            modalProgressBar.classList.add('lt-progress-bar');

            if (modalTimer) clearTimeout(modalTimer);
            modalTimer = setTimeout(hideWelcomeModal, 3500);
        }

        welcomeModal?.addEventListener('click', (e) => {
            if (e.target === welcomeModal) hideWelcomeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') hideWelcomeModal();
        });

        // 3. Render daftar kunjungan aman XSS (tanpa innerHTML)
        function createVisitRow(visit, isNewest, animateEntry) {
            const li = document.createElement('li');
            li.dataset.visitId = String(visit.id);
            li.className = 'py-4 sm:py-5 px-3 -mx-3 rounded-2xl flex items-center justify-between gap-4 transition-colors duration-200';
            if (isNewest) {
                li.classList.add('bg-white/80', 'shadow-[0_1px_2px_rgba(11,40,107,0.03)]');
            }
            if (animateEntry) {
                li.classList.add('lt-row-enter');
            }

            const left = document.createElement('div');
            left.className = 'flex items-center gap-4 min-w-0';

            const avatar = document.createElement('span');
            const tonePair = tones[Math.abs(Number(visit.tone_index) || 0) % tones.length];
            avatar.className = `w-11 h-11 rounded-full ${tonePair[0]} ${tonePair[1]} text-sm font-semibold flex items-center justify-center shrink-0`;
            avatar.textContent = visit.initials;

            const info = document.createElement('div');
            info.className = 'min-w-0';

            const nameEl = document.createElement('p');
            nameEl.className = 'text-[15px] sm:text-base font-semibold text-[#172554] truncate';
            nameEl.textContent = visit.name;

            const locEl = document.createElement('p');
            locEl.className = 'text-xs sm:text-sm text-[#64748B] truncate';
            locEl.textContent = visit.location;

            info.appendChild(nameEl);
            info.appendChild(locEl);
            left.appendChild(avatar);
            left.appendChild(info);

            const timeEl = document.createElement('span');
            timeEl.className = 'text-sm font-medium text-[#64748B] tabular-nums shrink-0';
            timeEl.textContent = visit.time;

            li.appendChild(left);
            li.appendChild(timeEl);

            return li;
        }

        function setOnlineState(isOnline) {
            if (!connDot) return;
            connDot.classList.toggle('bg-[#16A34A]', isOnline);
            connDot.classList.toggle('bg-[#D97706]', !isOnline);
        }

        // 4. Polling real-time ke /display/latest setiap 2 detik
        async function pollLatestVisits() {
            try {
                const url = activeDeviceCode
                    ? `${endpointUrl}?device=${encodeURIComponent(activeDeviceCode)}`
                    : endpointUrl;

                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store',
                });

                if (!response.ok) throw new Error('Polling failed');

                const data = await response.json();
                setOnlineState(true);

                const count = Number(data.today_count) || 0;
                todayCountText.textContent = `${new Intl.NumberFormat('id-ID').format(count)} kunjungan hari ini`;

                const visits = Array.isArray(data.visits) ? data.visits : [];
                const newestId = Number(data.latest_id) || 0;

                if (visits.length === 0) {
                    emptyState.classList.remove('hidden');
                    visitsList.classList.add('hidden');
                    return;
                }

                const hasNewVisit = newestId > lastSeenId;
                const previousLastId = lastSeenId;

                if (hasNewVisit) {
                    lastSeenId = newestId;
                    emptyState.classList.add('hidden');
                    visitsList.classList.remove('hidden');

                    const fragment = document.createDocumentFragment();
                    visits.forEach((v, idx) => {
                        const isNewItem = Number(v.id) > previousLastId;
                        fragment.appendChild(createVisitRow(v, idx === 0, isNewItem));
                    });
                    visitsList.innerHTML = '';
                    visitsList.appendChild(fragment);

                    // Tampilkan pop-up untuk kunjungan terbaru
                    showWelcomeModal(visits[0]);
                }
            } catch {
                setOnlineState(false);
            }
        }

        setInterval(pollLatestVisits, 2000);
    });
    </script>
</body>
</html>