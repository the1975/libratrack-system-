@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    {{-- Kolom Kiri / Utama --}}
    <div class="xl:col-span-8 space-y-6">
        {{-- Welcome Banner (tanpa kalimat bawah sesuai ACC) --}}
        <section class="lt-fade-up relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0B286B] via-[#103691] to-[#1646B8] px-6 sm:px-7 py-6 sm:py-7 text-white shadow-[0_12px_28px_-16px_rgba(11,40,107,0.45)]">
            <div class="lt-grid-bg absolute inset-y-0 right-0 w-1/2 pointer-events-none"></div>
            <h2 class="relative z-10 text-xl sm:text-2xl font-bold tracking-tight">
                Selamat Datang, {{ auth()->user()->name }}
            </h2>
        </section>

        {{-- 4 KPI Cards --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card label="Total Mahasiswa" :value="number_format($totalStudents, 0, ',', '.')" meta="Mahasiswa terdaftar" delay="lt-delay-1">
                <x-slot:icon>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>

            <x-kpi-card label="Kunjungan Hari Ini" :value="number_format($todayVisits, 0, ',', '.')" meta="Kunjungan masuk hari ini" delay="lt-delay-2">
                <x-slot:icon>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>

            <x-kpi-card label="Kunjungan Bulan Ini" :value="number_format($monthlyVisits, 0, ',', '.')" :meta="'Total ' . $currentMonthLabel" delay="lt-delay-3">
                <x-slot:icon>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>

            <x-kpi-card label="Perangkat Aktif" :value="$activeDevices . ' / ' . $totalDevices" :meta="$activeDevices . ' Aktif • ' . $inactiveDevices . ' Nonaktif'" delay="lt-delay-4">
                <x-slot:icon>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Zm.75-12h9v9h-9v-9Z" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>
        </section>

        {{-- Grafik Aktivitas Kunjungan --}}
        <section class="lt-fade-up lt-delay-2 bg-white rounded-2xl border border-[#E2E8F0] p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-base font-bold text-[#172554]">Grafik Aktivitas Kunjungan</h3>

                <form method="GET" action="{{ route('dashboard') }}">
                    <select
                        name="range"
                        onchange="this.form.submit()"
                        aria-label="Rentang waktu grafik"
                        class="rounded-xl border border-[#E2E8F0] bg-white px-3 py-1.5 text-xs font-medium text-[#172554] transition focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none cursor-pointer"
                    >
                        <option value="7" @selected($range === 7)>7 Hari Terakhir</option>
                        <option value="30" @selected($range === 30)>30 Hari Terakhir</option>
                    </select>
                </form>
            </div>

            <div class="mt-5 relative">
                <div id="visitChartTooltip" class="pointer-events-none opacity-0 transition-opacity duration-150 absolute z-10 -translate-x-1/2 -translate-y-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-1.5 shadow-md text-xs whitespace-nowrap">
                    <p id="tooltipValue" class="font-semibold text-[#172554]">0 kunjungan</p>
                    <p id="tooltipDate" class="text-[11px] text-[#64748B]"></p>
                </div>

                <div class="w-full overflow-x-auto">
                    <svg id="visitChartSvg" class="w-full min-w-[460px] h-56" viewBox="0 0 680 220" preserveAspectRatio="none" role="img" aria-label="Grafik aktivitas kunjungan"></svg>
                </div>
            </div>
        </section>

        {{-- Tabel Kunjungan Terbaru (tombol Lihat Semua tanpa panah sesuai ACC) --}}
        <section class="lt-fade-up lt-delay-3 bg-white rounded-2xl border border-[#E2E8F0] p-6">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="text-base font-bold text-[#172554]">Kunjungan Terbaru</h3>
                <a
                    href="{{ route('visits.index') }}"
                    class="lt-btn inline-flex items-center justify-center rounded-lg bg-[#EAF1FF] border border-[#1646B8]/20 px-3.5 py-1.5 text-xs font-semibold text-[#1646B8] hover:bg-[#1646B8] hover:text-white"
                >
                    Lihat Semua
                </a>
            </div>

            @if ($recentVisits->isEmpty())
                <div class="rounded-xl border border-dashed border-[#CBD5E1] bg-[#F8FAFC] py-10 px-4 text-center">
                    <p class="text-sm font-medium text-[#172554]">Belum ada kunjungan tercatat</p>
                    <p class="mt-1 text-xs text-[#64748B]">Data kunjungan masuk akan muncul otomatis saat mahasiswa memindai kartu RFID.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-xs font-medium text-[#64748B]">
                                <th class="py-3 px-3 rounded-l-lg">Mahasiswa</th>
                                <th class="py-3 px-3">NIM</th>
                                <th class="py-3 px-3">Perangkat</th>
                                <th class="py-3 px-3">Waktu Masuk</th>
                                <th class="py-3 px-3 rounded-r-lg text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F5F9] text-sm">
                            @foreach ($recentVisits as $visit)
                                <tr class="hover:bg-[#F8FAFC] transition-colors">
                                    <td class="py-3.5 px-3 font-medium text-[#172554]">{{ $visit->student?->name ?? '-' }}</td>
                                    <td class="py-3.5 px-3 text-[#475569] tabular-nums">{{ $visit->student?->nim ?? '-' }}</td>
                                    <td class="py-3.5 px-3 text-[#475569]">{{ $visit->device?->name ?? $visit->device?->device_code ?? '-' }}</td>
                                    <td class="py-3.5 px-3 text-[#475569] tabular-nums">{{ $visit->visited_at->format('H:i') }} WIB</td>
                                    <td class="py-3.5 px-3 text-right">
                                        <x-status-badge type="success" label="Tercatat" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    {{-- Kolom Kanan: Kalender & Status Perangkat RFID --}}
    <div class="xl:col-span-4 space-y-6">
        {{-- Panel Kalender --}}
        <section class="lt-fade-up lt-delay-2 bg-white rounded-2xl border border-[#E2E8F0] p-6">
            <h3 class="text-base font-bold text-[#172554]">Kalender</h3>

            <div class="mt-4 flex items-center justify-between">
                <button type="button" id="calPrevBtn" class="p-1.5 rounded-lg text-[#64748B] hover:text-[#172554] hover:bg-[#F5F8FF] transition-colors cursor-pointer" aria-label="Bulan sebelumnya">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <p id="calMonthLabel" class="text-sm font-semibold text-[#172554]"></p>
                <button type="button" id="calNextBtn" class="p-1.5 rounded-lg text-[#64748B] hover:text-[#172554] hover:bg-[#F5F8FF] transition-colors cursor-pointer" aria-label="Bulan berikutnya">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>

            <div class="mt-4 grid grid-cols-7 gap-1 text-center text-[11px] font-medium text-[#64748B]">
                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
            </div>
            <div id="calGrid" class="mt-2 grid grid-cols-7 gap-1 text-center text-xs tabular-nums"></div>
        </section>

        {{-- Panel Status Perangkat RFID --}}
        <section class="lt-fade-up lt-delay-3 bg-white rounded-2xl border border-[#E2E8F0] p-6">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-base font-bold text-[#172554]">Status Perangkat RFID</h3>
                <a href="{{ route('devices.index') }}" class="text-xs font-semibold text-[#1646B8] hover:text-[#123B9C] transition-colors">
                    Kelola
                </a>
            </div>

            @if ($devices->isEmpty())
                <div class="mt-4 rounded-xl border border-dashed border-[#CBD5E1] bg-[#F8FAFC] py-8 px-4 text-center">
                    <p class="text-xs font-medium text-[#172554]">Belum ada perangkat terdaftar</p>
                    <p class="mt-1 text-[11px] text-[#64748B]">Tambahkan perangkat ESP32 pada menu Perangkat RFID.</p>
                </div>
            @else
                <ul class="mt-4 divide-y divide-[#F1F5F9]">
                    @foreach ($devices as $device)
                        <li class="py-3 first:pt-1 last:pb-0 flex items-start gap-3">
                            <span class="mt-1.5 w-2.5 h-2.5 rounded-full shrink-0 {{ $device->is_active ? 'bg-[#16A34A] lt-pulse-dot' : 'bg-[#DC2626]' }}"></span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#172554] truncate">
                                    {{ $device->device_code }} &bull; {{ $device->location ?: $device->name }}
                                </p>
                                <p class="mt-0.5 text-xs text-[#64748B]">
                                    {{ $device->is_active ? 'Aktif' : 'Nonaktif' }}
                                    &bull;
                                    {{ $device->last_seen_at ? $device->last_seen_at->locale('id')->diffForHumans() : 'Belum terhubung' }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- 1. Grafik Aktivitas Kunjungan (SVG smooth curve + tooltip) ---
    const labels = @json($chartLabels);
    const dates = @json($chartDates);
    const values = @json($chartValues);
    const svg = document.getElementById('visitChartSvg');
    const tooltip = document.getElementById('visitChartTooltip');
    const tooltipValue = document.getElementById('tooltipValue');
    const tooltipDate = document.getElementById('tooltipDate');

    if (svg && values.length > 0) {
        const W = 680, H = 220;
        const padL = 42, padR = 20, padT = 18, padB = 34;
        const plotW = W - padL - padR;
        const plotH = H - padT - padB;
        const rawMax = Math.max(...values, 0);
        const maxVal = rawMax === 0 ? 10 : Math.ceil(rawMax / 5) * 5;
        const steps = 4;

        const pts = values.map((v, i) => {
            const x = values.length === 1 ? padL + plotW / 2 : padL + (i / (values.length - 1)) * plotW;
            const y = padT + plotH - (v / maxVal) * plotH;
            return { x, y, v, label: labels[i], date: dates[i] };
        });

        function smoothPath(points) {
            if (points.length === 1) return `M ${points[0].x} ${points[0].y}`;
            let d = `M ${points[0].x.toFixed(1)} ${points[0].y.toFixed(1)}`;
            for (let i = 0; i < points.length - 1; i++) {
                const p0 = points[i === 0 ? i : i - 1];
                const p1 = points[i];
                const p2 = points[i + 1];
                const p3 = points[i + 2 < points.length ? i + 2 : i + 1];
                const cp1x = p1.x + (p2.x - p0.x) / 6;
                const cp1y = Math.min(padT + plotH, Math.max(padT, p1.y + (p2.y - p0.y) / 6));
                const cp2x = p2.x - (p3.x - p1.x) / 6;
                const cp2y = Math.min(padT + plotH, Math.max(padT, p2.y - (p3.y - p1.y) / 6));
                d += ` C ${cp1x.toFixed(1)} ${cp1y.toFixed(1)}, ${cp2x.toFixed(1)} ${cp2y.toFixed(1)}, ${p2.x.toFixed(1)} ${p2.y.toFixed(1)}`;
            }
            return d;
        }

        const lineD = smoothPath(pts);
        const areaD = `${lineD} L ${pts[pts.length - 1].x.toFixed(1)} ${(padT + plotH).toFixed(1)} L ${pts[0].x.toFixed(1)} ${(padT + plotH).toFixed(1)} Z`;

        let gridMarkup = '';
        for (let s = 0; s <= steps; s++) {
            const y = padT + (plotH / steps) * s;
            const val = Math.round(maxVal - (maxVal / steps) * s);
            gridMarkup += `<line x1="${padL}" y1="${y}" x2="${W - padR}" y2="${y}" stroke="#E2E8F0" stroke-dasharray="3 3" />`;
            gridMarkup += `<text x="${padL - 10}" y="${y + 4}" text-anchor="end" fill="#64748B" font-size="11">${val}</text>`;
        }

        const stepLabel = values.length > 10 ? 5 : 1;
        let xLabelMarkup = '';
        pts.forEach((p, idx) => {
            if (idx % stepLabel === 0 || idx === pts.length - 1) {
                xLabelMarkup += `<text x="${p.x}" y="${H - 10}" text-anchor="middle" fill="#64748B" font-size="11">${p.label}</text>`;
            }
        });

        let dotsMarkup = '';
        pts.forEach((p, idx) => {
            dotsMarkup += `
                <g class="chart-point cursor-pointer" data-idx="${idx}">
                    <circle cx="${p.x}" cy="${p.y}" r="12" fill="transparent" />
                    <circle class="point-dot transition-all duration-150" cx="${p.x}" cy="${p.y}" r="${values.length > 10 ? 3 : 4.5}" fill="#1646B8" stroke="#FFFFFF" stroke-width="2" />
                </g>`;
        });

        svg.innerHTML = `
            <defs>
                <linearGradient id="ltAreaGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#1646B8" stop-opacity="0.22" />
                    <stop offset="100%" stop-color="#1646B8" stop-opacity="0.01" />
                </linearGradient>
            </defs>
            ${gridMarkup}
            <path d="${areaD}" fill="url(#ltAreaGrad)" />
            <path class="lt-chart-line" d="${lineD}" fill="none" stroke="#1646B8" stroke-width="2.5" stroke-linecap="round" />
            ${xLabelMarkup}
            ${dotsMarkup}
        `;

        svg.querySelectorAll('.chart-point').forEach((g) => {
            g.addEventListener('mouseenter', () => {
                const p = pts[Number(g.dataset.idx)];
                const rect = svg.getBoundingClientRect();
                const dot = g.querySelector('.point-dot');
                dot?.setAttribute('r', '6');

                tooltipValue.textContent = `${p.v} kunjungan`;
                tooltipDate.textContent = p.date;
                tooltip.style.left = `${(p.x / W) * rect.width}px`;
                tooltip.style.top = `${(p.y / H) * rect.height - 10}px`;
                tooltip.classList.remove('opacity-0');
            });

            g.addEventListener('mouseleave', () => {
                const dot = g.querySelector('.point-dot');
                dot?.setAttribute('r', values.length > 10 ? '3' : '4.5');
                tooltip.classList.add('opacity-0');
            });
        });
    }

    // --- 2. Kalender Bulanan Interaktif ---
    const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const today = new Date();
    let viewYear = today.getFullYear();
    let viewMonth = today.getMonth();

    const calMonthLabel = document.getElementById('calMonthLabel');
    const calGrid = document.getElementById('calGrid');

    function renderCalendar() {
        if (!calMonthLabel || !calGrid) return;
        calMonthLabel.textContent = `${monthNames[viewMonth]} ${viewYear}`;
        calGrid.innerHTML = '';

        const firstDay = new Date(viewYear, viewMonth, 1);
        const startOffset = (firstDay.getDay() + 6) % 7; // Senin = 0
        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
        const prevMonthDays = new Date(viewYear, viewMonth, 0).getDate();

        for (let i = startOffset - 1; i >= 0; i--) {
            calGrid.innerHTML += `<span class="py-1.5 text-[#CBD5E1]">${prevMonthDays - i}</span>`;
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const isToday = d === today.getDate() && viewMonth === today.getMonth() && viewYear === today.getFullYear();
            const cls = isToday
                ? 'bg-[#1646B8] text-white font-semibold shadow-sm'
                : 'text-[#172554] hover:bg-[#EAF1FF] hover:text-[#1646B8]';
            calGrid.innerHTML += `<span class="py-1.5 rounded-lg transition-colors ${cls}">${d}</span>`;
        }

        const totalCells = startOffset + daysInMonth;
        const trailing = (7 - (totalCells % 7)) % 7;
        for (let t = 1; t <= trailing; t++) {
            calGrid.innerHTML += `<span class="py-1.5 text-[#CBD5E1]">${t}</span>`;
        }
    }

    document.getElementById('calPrevBtn')?.addEventListener('click', () => {
        viewMonth--;
        if (viewMonth < 0) { viewMonth = 11; viewYear--; }
        renderCalendar();
    });

    document.getElementById('calNextBtn')?.addEventListener('click', () => {
        viewMonth++;
        if (viewMonth > 11) { viewMonth = 0; viewYear++; }
        renderCalendar();
    });

    renderCalendar();
});
</script>
@endpush
