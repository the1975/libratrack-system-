<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="device_code" class="block text-sm font-medium text-[#172554]">Kode Perangkat <span class="text-[#DC2626]">*</span></label>
        <input
            id="device_code"
            name="device_code"
            type="text"
            value="{{ old('device_code', $device->device_code) }}"
            required
            maxlength="50"
            oninput="this.value = this.value.toUpperCase()"
            placeholder="Contoh: RFID-001"
            class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 font-mono text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('device_code') border-[#DC2626] @enderror"
        >
        @error('device_code')
            <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="location" class="block text-sm font-medium text-[#172554]">Lokasi</label>
        <input
            id="location"
            name="location"
            type="text"
            value="{{ old('location', $device->location) }}"
            maxlength="150"
            placeholder="Contoh: Pintu Utama Lantai 1"
            class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('location') border-[#DC2626] @enderror"
        >
        @error('location')
            <p class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="name" class="block text-sm font-medium text-[#172554]">Nama Perangkat <span class="text-[#DC2626]">*</span></label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $device->name) }}"
            required
            maxlength="150"
            placeholder="Contoh: Reader Pintu Utama"
            class="mt-1.5 w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172554] placeholder:text-[#94A3B8] transition duration-150 focus:border-[#1646B8] focus:ring-4 focus:ring-[#1646B8]/10 focus:outline-none @error('name') border-[#DC2626] @enderror"
        >
        @error('name')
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
                @checked(old('is_active', $device->is_active ?? true))
                class="w-4 h-4 rounded border-[#CBD5E1] text-[#1646B8] focus:ring-[#1646B8]"
            >
            <span class="text-sm font-medium text-[#172554]">Perangkat aktif (diizinkan mengirim data scan ke server)</span>
        </label>
    </div>
</div>
