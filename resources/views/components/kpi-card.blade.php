@props([
    'label',
    'value',
    'meta' => null,
    'delay' => '',
])

<div class="lt-card lt-fade-up {{ $delay }} bg-white rounded-2xl border border-[#E2E8F0] p-5 flex flex-col justify-between">
    <div class="flex items-start justify-between gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#EAF1FF] text-[#1646B8] flex items-center justify-center shrink-0">
            {{ $icon }}
        </div>
    </div>

    <div class="mt-4">
        <p class="text-[13px] font-medium text-[#64748B]">{{ $label }}</p>
        <p class="mt-1 text-2xl font-bold tracking-tight text-[#172554] tabular-nums">{{ $value }}</p>
        @if ($meta)
            <p class="mt-1.5 text-xs text-[#64748B]">{{ $meta }}</p>
        @endif
    </div>
</div>
