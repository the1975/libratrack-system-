@extends('layouts.app')

@section('title', 'Riwayat Kunjungan')
@section('breadcrumb', 'Riwayat Kunjungan')
@section('page_title', 'Riwayat Kunjungan')

@section('content')
<div class="lt-fade-up space-y-5">
    {{-- Kartu Filter & Tabel Kunjungan --}}
    <section class="bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_1px_2px_rgba(11,40,107,0.03)] overflow-hidden">
        <form method="GET" action="{{ route('visits.index') }}" class="p-4 sm:p-5 border-b border-[#F1F5F9] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-4">
                <label for="visitSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1.5">Cari Mahasiswa</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#94A3B8]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <input
                        id="visitSearch"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Nama, NIM, atau UID..."
                        class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] pl-10 pr-3.5 py-2 text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:bg-white focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
                    >
                </div>
            </div>

            <div class="lg:col-span-2">
                <label for="start_date" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1.5">Dari Tanggal</label>
                <input
                    id="start_date"
                    type="date"
                    name="start_date"
                    value="{{ $startDate }}"
                    class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-sm text-[#172554] tabular-nums transition duration-150 focus:bg-white focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
                >
            </div>

            <div class="lg:col-span-2">
                <label for="end_date" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1.5">Sampai Tanggal</label>
                <input
                    id="end_date"
                    type="date"
                    name="end_date"
                    value="{{ $endDate }}"
                    class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-sm text-[#172554] tabular-nums transition duration-150 focus:bg-white focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
                >
            </div>

            <div class="lg:col-span-2">
                <label for="device_id" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1.5">Perangkat</label>
                <select
                    id="device_id"
                    name="device_id"
                    class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-sm text-[#172554] transition duration-150 focus:bg-white focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none cursor-pointer"
                >
                    <option value="">Semua Perangkat</option>
                    @foreach ($devices as $device)
                        <option value="{{ $device->id }}" @selected($deviceId === $device->id)>
                            {{ $device->device_code }} — {{ $device->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="lt-btn flex-1 rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                    Terapkan
                </button>
                @if ($search !== '' || $deviceId || $startDate !== '' || $endDate !== '')
                    <a href="{{ route('visits.index') }}" class="lt-btn rounded-xl border border-[#E2E8F0] px-3 py-2 text-sm font-medium text-[#64748B] hover:text-[#172554] hover:bg-[#F8FAFC]">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($visits->isEmpty())
            <div class="py-16 px-6 text-center">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[#EAF1FF] text-[#1646B8] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <p class="mt-4 text-sm font-semibold text-[#172554]">
                    {{ ($search !== '' || $deviceId || $startDate !== '' || $endDate !== '') ? 'Tidak ada kunjungan yang sesuai filter' : 'Belum ada kunjungan tercatat' }}
                </p>
                <p class="mt-1 text-xs text-[#64748B]">
                    {{ ($search !== '' || $deviceId || $startDate !== '' || $endDate !== '') ? 'Coba ubah rentang tanggal, perangkat, atau kata kunci pencarian.' : 'Data kunjungan akan tercatat otomatis setiap mahasiswa menempelkan kartu RFID.' }}
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                            <th class="py-3.5 px-5">Waktu Masuk</th>
                            <th class="py-3.5 px-4">Mahasiswa</th>
                            <th class="py-3.5 px-4">Program Studi</th>
                            <th class="py-3.5 px-4">Perangkat</th>
                            <th class="py-3.5 px-5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9] text-sm">
                        @foreach ($visits as $visit)
                            <tr class="hover:bg-[#F8FAFC] transition-colors duration-150">
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <p class="font-semibold text-[#172554] tabular-nums">{{ $visit->visited_at->format('H:i:s') }} WIB</p>
                                    <p class="text-xs text-[#64748B]">{{ $visit->visited_at->locale('id')->translatedFormat('d M Y') }}</p>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($visit->student)
                                        <a href="{{ route('students.show', $visit->student) }}" class="font-semibold text-[#172554] hover:text-[#1646B8] transition-colors">
                                            {{ $visit->student->name }}
                                        </a>
                                        <p class="text-xs text-[#64748B] tabular-nums">{{ $visit->student->nim }}</p>
                                    @else
                                        <span class="text-[#64748B]">—</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-[#475569]">
                                    {{ $visit->student?->study_program ?: '—' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="text-[#172554] font-medium">{{ $visit->device?->name ?? '—' }}</p>
                                    @if ($visit->device?->device_code)
                                        <p class="font-mono text-[11px] text-[#64748B]">{{ $visit->device->device_code }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <x-status-badge type="success" label="Tercatat" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-[#F1F5F9] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-[#64748B]">
                <p>
                    Menampilkan <span class="font-medium text-[#172554]">{{ $visits->firstItem() }}–{{ $visits->lastItem() }}</span> dari <span class="font-medium text-[#172554]">{{ $visits->total() }}</span> kunjungan
                </p>
                <div>
                    {{ $visits->links() }}
                </div>
            </div>
        @endif
    </section>
</div>
@endsection
