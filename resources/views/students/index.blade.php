@extends('layouts.app')

@section('title', 'Mahasiswa')
@section('breadcrumb', 'Mahasiswa')
@section('page_title', 'Mahasiswa')

@section('content')
<div class="lt-fade-up space-y-5">
    {{-- Header Aksi Ringkas --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div></div>
        <a
            href="{{ route('students.create') }}"
            class="lt-btn inline-flex items-center gap-2 rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:shadow"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Mahasiswa</span>
        </a>
    </div>

    {{-- Kartu Tabel Utama --}}
    <section class="bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_1px_2px_rgba(11,40,107,0.03)] overflow-hidden">
        {{-- Toolbar Pencarian & Filter --}}
        <div class="p-4 sm:p-5 border-b border-[#F1F5F9] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('students.index') }}" class="relative w-full sm:max-w-sm">
                @if ($status !== 'all')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#94A3B8]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </span>
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama, NIM, atau UID..."
                    class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] pl-10 pr-4 py-2 text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:bg-white focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
                >
            </form>

            {{-- Segmented Filter Status --}}
            <div class="inline-flex items-center rounded-xl bg-[#F1F5F9] p-1 self-start sm:self-auto" role="tablist" aria-label="Filter status mahasiswa">
                @php
                    $tabs = [
                        'all' => 'Semua',
                        'active' => 'Aktif',
                        'inactive' => 'Nonaktif',
                    ];
                @endphp
                @foreach ($tabs as $key => $label)
                    @php
                        $isSelected = $status === $key;
                        $params = array_filter(['q' => $search ?: null, 'status' => $key === 'all' ? null : $key]);
                    @endphp
                    <a
                        href="{{ route('students.index', $params) }}"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-all duration-150 {{ $isSelected ? 'bg-white text-[#172554] shadow-xs font-semibold' : 'text-[#64748B] hover:text-[#172554]' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Tabel Mahasiswa --}}
        @if ($students->isEmpty())
            <div class="py-16 px-6 text-center">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[#EAF1FF] text-[#1646B8] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" />
                    </svg>
                </div>
                <p class="mt-4 text-sm font-semibold text-[#172554]">
                    {{ $search !== '' || $status !== 'all' ? 'Tidak ada mahasiswa yang cocok' : 'Belum ada data mahasiswa' }}
                </p>
                <p class="mt-1 text-xs text-[#64748B]">
                    {{ $search !== '' || $status !== 'all' ? 'Coba ubah kata kunci pencarian atau filter status.' : 'Daftarkan mahasiswa beserta UID kartu RFID agar dapat melakukan pemindaian.' }}
                </p>
                @if ($search !== '' || $status !== 'all')
                    <a href="{{ route('students.index') }}" class="lt-btn mt-4 inline-flex items-center rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-xs font-semibold text-[#172554] hover:bg-[#F8FAFC]">
                        Reset Filter
                    </a>
                @else
                    <a href="{{ route('students.create') }}" class="lt-btn mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-4 py-2 text-xs font-semibold text-white">
                        + Tambah Mahasiswa
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                            <th class="py-3.5 px-5">Mahasiswa</th>
                            <th class="py-3.5 px-4">NIM</th>
                            <th class="py-3.5 px-4">Program Studi</th>
                            <th class="py-3.5 px-4">UID Kartu</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-5 text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9] text-sm">
                        @php
                            $avatarTones = [
                                'bg-indigo-100 text-indigo-700',
                                'bg-sky-100 text-sky-700',
                                'bg-teal-100 text-teal-700',
                                'bg-violet-100 text-violet-700',
                                'bg-slate-200 text-slate-700',
                                'bg-blue-100 text-blue-700',
                            ];
                        @endphp
                        @foreach ($students as $student)
                            @php
                                $initials = collect(explode(' ', trim($student->name)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
                                    ->implode('');
                                $tone = $avatarTones[$student->id % count($avatarTones)];
                            @endphp
                            <tr class="group hover:bg-[#F8FAFC] transition-colors duration-150">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-full {{ $tone }} text-xs font-semibold flex items-center justify-center shrink-0">
                                            {{ $initials ?: 'M' }}
                                        </span>
                                        <a href="{{ route('students.show', $student) }}" class="font-semibold text-[#172554] hover:text-[#1646B8] transition-colors">
                                            {{ $student->name }}
                                        </a>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-[#475569] tabular-nums">{{ $student->nim }}</td>
                                <td class="py-3.5 px-4 text-[#64748B]">{{ $student->study_program ?: '—' }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-1 font-mono text-xs text-[#334155]">
                                        {{ $student->rfid_uid }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <form method="POST" action="{{ route('students.toggle-status', $student) }}" class="inline-flex items-center gap-2.5">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            role="switch"
                                            aria-checked="{{ $student->is_active ? 'true' : 'false' }}"
                                            aria-label="Ubah status {{ $student->name }}"
                                            class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 focus:outline-none focus:ring-4 focus:ring-[#1646B8]/15 cursor-pointer {{ $student->is_active ? 'bg-[#16A34A]' : 'bg-[#CBD5E1]' }}"
                                        >
                                            <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow-xs transition-transform duration-200 {{ $student->is_active ? 'translate-x-[18px]' : 'translate-x-[3px]' }}"></span>
                                        </button>
                                        <span class="text-xs font-medium {{ $student->is_active ? 'text-[#172554]' : 'text-[#64748B]' }}">
                                            {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </form>
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1">
                                        <a
                                            href="{{ route('students.show', $student) }}"
                                            title="Lihat Detail"
                                            aria-label="Lihat detail {{ $student->name }}"
                                            class="p-2 rounded-lg text-[#64748B] hover:text-[#1646B8] hover:bg-[#EAF1FF] transition-colors"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </a>
                                        <a
                                            href="{{ route('students.edit', $student) }}"
                                            title="Edit Mahasiswa"
                                            aria-label="Edit {{ $student->name }}"
                                            class="p-2 rounded-lg text-[#64748B] hover:text-[#1646B8] hover:bg-[#EAF1FF] transition-colors"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer Pagination --}}
            <div class="px-5 py-4 border-t border-[#F1F5F9] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-[#64748B]">
                <p>
                    Menampilkan <span class="font-medium text-[#172554]">{{ $students->firstItem() }}–{{ $students->lastItem() }}</span> dari <span class="font-medium text-[#172554]">{{ $students->total() }}</span> mahasiswa
                </p>
                <div>
                    {{ $students->links() }}
                </div>
            </div>
        @endif
    </section>
</div>
@endsection
