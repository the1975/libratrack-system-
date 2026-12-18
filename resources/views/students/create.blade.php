@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')
@section('breadcrumb', 'Mahasiswa / Tambah')
@section('page_title', 'Tambah Mahasiswa')

@section('content')
<div class="lt-fade-up max-w-2xl">
    <form method="POST" action="{{ route('students.store') }}" class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-7 space-y-6">
        @csrf

        @include('students._form')

        <div class="pt-4 border-t border-[#F1F5F9] flex items-center justify-end gap-3">
            <a href="{{ route('students.index') }}" class="lt-btn rounded-xl border border-[#E2E8F0] px-4 py-2.5 text-sm font-medium text-[#475569] hover:bg-[#F8FAFC]">
                Batal
            </a>
            <button type="submit" class="lt-btn rounded-xl bg-[#1646B8] hover:bg-[#123B9C] px-5 py-2.5 text-sm font-semibold text-white shadow-sm cursor-pointer">
                Simpan Mahasiswa
            </button>
        </div>
    </form>
</div>
@endsection
