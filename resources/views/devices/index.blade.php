@extends('layouts.app')

@section('title', 'Perangkat RFID')
@section('breadcrumb', 'Perangkat RFID')
@section('page_title', 'Perangkat RFID')

@section('content')
<div class="lt-fade-up space-y-5">
    {{-- Panel Token API Sekali Tampil --}}
    @if (session('generated_token'))
        @php $tokenData = session('generated_token'); @endphp
        <section class="lt-fade-up rounded-2xl border border-[#1646B8]/25 bg-gradient-to-r from-[#0B286B] to-[#1646B8] p-5 sm:p-6 text-white shadow-[0_14px_30px_-18px_rgba(11,40,107,0.5)]">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-blue-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 lt-pulse-dot"></span>
                        Token API Perangkat ({{ $tokenData['device_code'] }})
                    </div>
                    <p class="text-sm text-blue-100/90">
                        Salin token ini ke <code class="font-mono text-white">config.py</code> ESP32 sekarang. Demi keamanan, token asli tidak dapat dilihat lagi setelah halaman ini ditutup.
                    </p>
                </div>

                <button
                    type="button"
                    id="copyTokenBtn"
                    data-token="{{ $tokenData['token'] }}"
                    class="lt-btn shrink-0 inline-flex items-center justify-center gap-2 rounded-xl bg-white text-[#0B286B] hover:bg-[#EAF1FF] px-4 py-2.5 text-xs font-semibold cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
                    </svg>
                    <span id="copyTokenLabel">Salin Token</span>
                </button>
            </div>

            <div class="mt-4 rounded-xl bg-black/25 border border-white/15 px-4 py-3 font-mono text-xs sm:text-sm text-white break-all select-all">
                {{ $tokenData['token'] }}
            </div>
        </section>
    @endif

    {{-- Header Aksi Ringkas --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div></div>
        <a
            href="{{ route('devices.create') }}"
            class="lt-btn inline-flex items-center gap-2 rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:shadow"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Perangkat</span>
        </a>
    </div>

    {{-- Kartu Tabel Utama --}}
    <section class="bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_1px_2px_rgba(11,40,107,0.03)] overflow-hidden">
        {{-- Toolbar Pencarian & Filter --}}
        <div class="p-4 sm:p-5 border-b border-[#F1F5F9] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('devices.index') }}" class="relative w-full sm:max-w-sm">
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
                    placeholder="Cari kode, nama, atau lokasi..."
                    class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] pl-10 pr-4 py-2 text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:bg-white focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none"
                >
            </form>

            {{-- Segmented Filter Status --}}
            <div class="inline-flex items-center rounded-xl bg-[#F1F5F9] p-1 self-start sm:self-auto" role="tablist" aria-label="Filter status perangkat">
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
                        href="{{ route('devices.index', $params) }}"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-all duration-150 {{ $isSelected ? 'bg-white text-[#172554] shadow-xs font-semibold' : 'text-[#64748B] hover:text-[#172554]' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        @if ($devices->isEmpty())
            <div class="py-16 px-6 text-center">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[#EAF1FF] text-[#1646B8] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Zm.75-12h9v9h-9v-9Z" />
                    </svg>
                </div>
                <p class="mt-4 text-sm font-semibold text-[#172554]">
                    {{ $search !== '' || $status !== 'all' ? 'Tidak ada perangkat yang cocok' : 'Belum ada perangkat RFID terdaftar' }}
                </p>
                <p class="mt-1 text-xs text-[#64748B]">
                    {{ $search !== '' || $status !== 'all' ? 'Coba ubah kata kunci pencarian atau filter status.' : 'Tambahkan unit ESP32 untuk mendapatkan token API autentikasi.' }}
                </p>
                @if ($search !== '' || $status !== 'all')
                    <a href="{{ route('devices.index') }}" class="lt-btn mt-4 inline-flex items-center rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-xs font-semibold text-[#172554] hover:bg-[#F8FAFC]">
                        Reset Filter
                    </a>
                @else
                    <a href="{{ route('devices.create') }}" class="lt-btn mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-4 py-2 text-xs font-semibold text-white">
                        + Tambah Perangkat
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                            <th class="py-3.5 px-5">Perangkat</th>
                            <th class="py-3.5 px-4">Kode</th>
                            <th class="py-3.5 px-4">Lokasi</th>
                            <th class="py-3.5 px-4">Terakhir Terhubung</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-5 text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9] text-sm">
                        @foreach ($devices as $device)
                            <tr class="hover:bg-[#F8FAFC] transition-colors duration-150">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $device->is_active ? 'bg-[#16A34A] lt-pulse-dot' : 'bg-[#CBD5E1]' }}"></span>
                                        <div>
                                            <p class="font-semibold text-[#172554]">{{ $device->name }}</p>
                                            <p class="text-xs text-[#64748B] tabular-nums">{{ number_format($device->visits_count, 0, ',', '.') }} scan tercatat</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-1 font-mono text-xs text-[#334155]">
                                        {{ $device->device_code }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-[#475569]">{{ $device->location ?: '—' }}</td>
                                <td class="py-3.5 px-4 text-[#64748B] text-xs">
                                    @if ($device->last_seen_at)
                                        <span class="font-medium text-[#172554]">{{ $device->last_seen_at->locale('id')->diffForHumans() }}</span>
                                        <span class="block text-[11px] text-[#94A3B8] tabular-nums">{{ $device->last_seen_at->format('d/m/Y H:i') }} WIB</span>
                                    @else
                                        <span>Belum terhubung</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <form method="POST" action="{{ route('devices.toggle-status', $device) }}" class="inline-flex items-center gap-2.5">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            role="switch"
                                            aria-checked="{{ $device->is_active ? 'true' : 'false' }}"
                                            aria-label="Ubah status {{ $device->device_code }}"
                                            class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 focus:outline-none focus:ring-4 focus:ring-[#1646B8]/15 cursor-pointer {{ $device->is_active ? 'bg-[#16A34A]' : 'bg-[#CBD5E1]' }}"
                                        >
                                            <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow-xs transition-transform duration-200 {{ $device->is_active ? 'translate-x-[18px]' : 'translate-x-[3px]' }}"></span>
                                        </button>
                                        <span class="text-xs font-medium {{ $device->is_active ? 'text-[#172554]' : 'text-[#64748B]' }}">
                                            {{ $device->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </form>
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1">
                                        <form
                                            method="POST"
                                            action="{{ route('devices.regenerate-token', $device) }}"
                                            onsubmit="return confirm('Buat ulang token API untuk {{ $device->device_code }}? Token lama akan langsung tidak berlaku.')"
                                        >
                                            @csrf
                                            <button
                                                type="submit"
                                                title="Reset Token API"
                                                aria-label="Reset token API {{ $device->device_code }}"
                                                class="p-2 rounded-lg text-[#64748B] hover:text-[#D97706] hover:bg-amber-50 transition-colors cursor-pointer"
                                            >
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                                                </svg>
                                            </button>
                                        </form>

                                        <a
                                            href="{{ route('devices.edit', $device) }}"
                                            title="Edit Perangkat"
                                            aria-label="Edit {{ $device->device_code }}"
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
                    Menampilkan <span class="font-medium text-[#172554]">{{ $devices->firstItem() }}–{{ $devices->lastItem() }}</span> dari <span class="font-medium text-[#172554]">{{ $devices->total() }}</span> perangkat
                </p>
                <div>
                    {{ $devices->links() }}
                </div>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const copyBtn = document.getElementById('copyTokenBtn');
    const copyLabel = document.getElementById('copyTokenLabel');

    if (copyBtn && copyLabel) {
        copyBtn.addEventListener('click', async () => {
            const token = copyBtn.dataset.token || '';
            try {
                await navigator.clipboard.writeText(token);
                copyLabel.textContent = 'Tersalin';
                setTimeout(() => {
                    copyLabel.textContent = 'Salin Token';
                }, 2000);
            } catch {
                copyLabel.textContent = 'Salin manual di bawah';
            }
        });
    }
});
</script>
@endpush
