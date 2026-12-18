@props(['type' => 'success', 'label' => 'Tercatat'])

@php
    $styles = match ($type) {
        'danger' => 'bg-red-50 text-[#DC2626] border-red-200/80',
        'warning' => 'bg-amber-50 text-[#D97706] border-amber-200/80',
        'neutral' => 'bg-slate-100 text-[#64748B] border-slate-200/80',
        default => 'bg-emerald-50 text-[#16A34A] border-emerald-200/80',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {$styles}"]) }}>
    {{ $label }}
</span>
