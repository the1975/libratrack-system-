@extends('layouts.app')

@section('title', $title)
@section('breadcrumb', $title)
@section('page_title', $title)

@section('content')
<div class="lt-fade-up bg-white rounded-2xl border border-[#E2E8F0] p-8 text-center max-w-xl">
    <h2 class="text-lg font-bold text-[#172554]">Halaman {{ $title }}</h2>
    <p class="mt-2 text-sm text-[#64748B]">Modul ini akan dibangun pada tahap berikutnya setelah autentikasi, dashboard, dan API RFID selesai.</p>
    <a href="{{ route('dashboard') }}" class="lt-btn mt-5 inline-flex items-center justify-center rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-4 py-2 text-xs font-semibold text-white">
        Kembali ke Dashboard
    </a>
</div>
@endsection
