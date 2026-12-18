@extends('layouts.app')

@section('title', 'Laporan')
@section('breadcrumb', 'Laporan')
@section('page_title', 'Laporan Kunjungan')

@section('content')
<div class="lt-fade-up space-y-6">
    {{-- Filter Bulan --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-[#64748B]">
            Periode aktif: <span class="font-semibold text-[#172554]">{{ $selectedMonthLabel }}</span>
        </p>

        <form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-2">
            <input
                type="month"
                name="month"
                value="{{ $selectedMonthValue }}"
                aria-label="Pilih bulan laporan"
                class="rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2 text-sm text-[#172554] tabular-nums transition focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
            >
            <button type="submit" class="lt-btn rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                Tampilkan
            </button>
        </form>
    </div>

    {{-- 3 KPI Ringkas --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-kpi-card label="Total Kunjungan" :value="number_format($totalMonthlyVisits, 0, ',', '.')" :meta="'Periode ' . $selectedMonthLabel" delay="lt-delay-1">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                </svg>
            </x-slot:icon>
        </x-kpi-card>

        <x-kpi-card label="Mahasiswa Unik" :value="number_format($uniqueMonthlyStudents, 0, ',', '.')" meta="Individu berbeda yang berkunjung" delay="lt-delay-2">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" />
                </svg>
            </x-slot:icon>
        </x-kpi-card>

        <x-kpi-card label="Rata-rata Harian" :value="number_format($dailyAverage, 1, ',', '.')" :meta="'Dari ' . $activeDays . ' hari aktif kunjungan'" delay="lt-delay-3">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
            </x-slot:icon>
        </x-kpi-card>
    </section>

    {{-- Grid Rekap Harian & Bulanan --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        {{-- Rekap Harian --}}
        <section class="xl:col-span-7 bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F1F5F9]">
                <h2 class="text-base font-bold text-[#172554]">Rekap Harian — {{ $selectedMonthLabel }}</h2>
            </div>

            @if (empty($dailyRows))
                <div class="py-12 px-6 text-center">
                    <p class="text-sm font-medium text-[#172554]">Belum ada data kunjungan pada bulan ini</p>
                    <p class="mt-1 text-xs text-[#64748B]">Pilih bulan lain atau tunggu pencatatan dari perangkat RFID.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                                <th class="py-3 px-6">Tanggal</th>
                                <th class="py-3 px-4">Kunjungan</th>
                                <th class="py-3 px-6 text-right">Mahasiswa Unik</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F5F9] text-sm">
                            @foreach ($dailyRows as $row)
                                @php $width = round(($row['total'] / $maxDailyVisits) * 100); @endphp
                                <tr class="hover:bg-[#F8FAFC] transition-colors">
                                    <td class="py-3.5 px-6 font-medium text-[#172554]">{{ $row['date_label'] }}</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 font-semibold text-[#172554] tabular-nums">{{ number_format($row['total'], 0, ',', '.') }}</span>
                                            <div class="hidden sm:block flex-1 max-w-[140px] h-1.5 rounded-full bg-[#EAF1FF] overflow-hidden">
                                                <div class="h-full rounded-full bg-[#1646B8] transition-all duration-500" style="width: {{ $width }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-6 text-right text-[#475569] tabular-nums">{{ number_format($row['unique_students'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Rekap 6 Bulan Terakhir --}}
        <section class="xl:col-span-5 bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F1F5F9]">
                <h2 class="text-base font-bold text-[#172554]">Rekap 6 Bulan Terakhir</h2>
            </div>

            <div class="p-6 space-y-4">
                @foreach ($monthlyRows as $mRow)
                    @php
                        $barWidth = $mRow['total'] > 0 ? max(6, round(($mRow['total'] / $maxMonthTotal) * 100)) : 0;
                        $isCurrent = $mRow['month_key'] === $selectedMonthValue;
                    @endphp
                    <a href="{{ route('reports.index', ['month' => $mRow['month_key']]) }}" class="block group">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium {{ $isCurrent ? 'text-[#1646B8] font-semibold' : 'text-[#172554] group-hover:text-[#1646B8]' }} transition-colors">
                                {{ $mRow['month_label'] }}
                            </span>
                            <span class="text-xs text-[#64748B] tabular-nums">
                                <strong class="text-[#172554]">{{ number_format($mRow['total'], 0, ',', '.') }}</strong> kunjungan
                                &bull; {{ number_format($mRow['unique_students'], 0, ',', '.') }} unik
                            </span>
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-[#F1F5F9] overflow-hidden">
                            <div
                                class="h-full rounded-full transition-all duration-500 {{ $isCurrent ? 'bg-[#1646B8]' : 'bg-[#93C5FD] group-hover:bg-[#1646B8]' }}"
                                style="width: {{ $barWidth }}%"
                            ></div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
