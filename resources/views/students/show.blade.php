@extends('layouts.app')

@section('title', $student->name)
@section('breadcrumb', 'Mahasiswa / Detail')
@section('page_title', 'Detail Mahasiswa')

@section('content')
<div class="lt-fade-up space-y-6">
    {{-- Kartu Profil Mahasiswa --}}
    <section class="bg-white rounded-2xl border border-[#E2E8F0] p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
        <div class="space-y-3">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-bold text-[#172554]">{{ $student->name }}</h2>
                <x-status-badge
                    :type="$student->is_active ? 'success' : 'neutral'"
                    :label="$student->is_active ? 'Aktif' : 'Nonaktif'"
                />
            </div>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-[#475569]">
                <div>
                    <span class="text-xs text-[#64748B]">NIM</span>
                    <p class="font-medium text-[#172554] tabular-nums">{{ $student->nim }}</p>
                </div>
                <div>
                    <span class="text-xs text-[#64748B]">Program Studi</span>
                    <p class="font-medium text-[#172554]">{{ $student->study_program ?: '—' }}</p>
                </div>
                <div>
                    <span class="text-xs text-[#64748B]">UID Kartu</span>
                    <p class="mt-0.5 inline-flex rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-2 py-0.5 font-mono text-xs text-[#334155]">
                        {{ $student->rfid_uid }}
                    </p>
                </div>
                <div>
                    <span class="text-xs text-[#64748B]">Total Kunjungan</span>
                    <p class="font-medium text-[#172554] tabular-nums">{{ number_format($totalVisits, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('students.index') }}" class="lt-btn rounded-xl border border-[#E2E8F0] px-4 py-2 text-xs font-semibold text-[#475569] hover:bg-[#F8FAFC]">
                Kembali
            </a>
            <a href="{{ route('students.edit', $student) }}" class="lt-btn rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-4 py-2 text-xs font-semibold text-white">
                Edit Data
            </a>
        </div>
    </section>

    {{-- Riwayat Kunjungan Mahasiswa --}}
    <section class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F1F5F9] flex items-center justify-between">
            <h3 class="text-base font-bold text-[#172554]">Riwayat Kunjungan</h3>
            @if ($lastVisit)
                <span class="text-xs text-[#64748B]">
                    Terakhir masuk: {{ $lastVisit->visited_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                </span>
            @endif
        </div>

        @if ($visits->isEmpty())
            <div class="py-12 px-6 text-center">
                <p class="text-sm font-medium text-[#172554]">Belum ada riwayat kunjungan</p>
                <p class="mt-1 text-xs text-[#64748B]">Kunjungan akan tercatat otomatis saat mahasiswa memindai kartunya.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-xs font-medium text-[#64748B]">
                            <th class="py-3 px-6">Tanggal</th>
                            <th class="py-3 px-4">Waktu Masuk</th>
                            <th class="py-3 px-4">Perangkat</th>
                            <th class="py-3 px-6 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9] text-sm">
                        @foreach ($visits as $visit)
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="py-3.5 px-6 text-[#172554] font-medium">
                                    {{ $visit->visited_at->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3.5 px-4 text-[#475569] tabular-nums">
                                    {{ $visit->visited_at->format('H:i:s') }} WIB
                                </td>
                                <td class="py-3.5 px-4 text-[#475569]">
                                    {{ $visit->device?->name ?? $visit->device?->device_code ?? '—' }}
                                </td>
                                <td class="py-3.5 px-6 text-right">
                                    <x-status-badge type="success" label="Tercatat" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($visits->hasPages())
                <div class="px-6 py-4 border-t border-[#F1F5F9]">
                    {{ $visits->links() }}
                </div>
            @endif
        @endif
    </section>
</div>
@endsection
