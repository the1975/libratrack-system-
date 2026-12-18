<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="nim" class="block text-sm font-medium text-[#172554]">NIM <span class="text-[#DC2626]">*</span></label>
        <input
            id="nim"
            name="nim"
            type="text"
            value="{{ old('nim', $student->nim) }}"
            required
            maxlength="30"
            placeholder="Contoh: 230411100021"
            class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] tabular-nums placeholder:text-[#94A3B8] transition duration-150 focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('nim') border-[#DC2626] @enderror"
        >
        @error('nim')
            <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="rfid_uid" class="block text-sm font-medium text-[#172554]">UID Kartu RFID <span class="text-[#DC2626]">*</span></label>
        <input
            id="rfid_uid"
            name="rfid_uid"
            type="text"
            value="{{ old('rfid_uid', $student->rfid_uid) }}"
            required
            maxlength="50"
            oninput="this.value = this.value.toUpperCase()"
            placeholder="Contoh: F1:82:1F:98"
            class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 font-mono text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('rfid_uid') border-[#DC2626] @enderror"
        >
        @error('rfid_uid')
            <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="name" class="block text-sm font-medium text-[#172554]">Nama Lengkap <span class="text-[#DC2626]">*</span></label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $student->name) }}"
            required
            maxlength="255"
            placeholder="Nama lengkap mahasiswa"
            class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('name') border-[#DC2626] @enderror"
        >
        @error('name')
            <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="study_program" class="block text-sm font-medium text-[#172554]">Program Studi</label>
        <input
            id="study_program"
            name="study_program"
            type="text"
            value="{{ old('study_program', $student->study_program) }}"
            maxlength="150"
            placeholder="Contoh: Teknik Informatika"
            class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('study_program') border-[#DC2626] @enderror"
        >
        @error('study_program')
            <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2 pt-2 border-t border-[#F1F5F9]">
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex items-center gap-3 cursor-pointer select-none">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $student->is_active ?? true))
                class="w-4 h-4 rounded border-[#CBD5E1] text-[#1646B8] focus:ring-[#1646B8]"
            >
            <span class="text-sm font-medium text-[#172554]">Kartu aktif (diizinkan memindai masuk)</span>
        </label>
    </div>
</div>
