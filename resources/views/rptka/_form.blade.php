@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="tahun_rptka" class="block text-sm font-medium text-gray-700 mb-1">Tahun <span
                class="text-red-500">*</span></label>
        <input type="number" name="tahun" id="tahun_rptka" value="{{ old('tahun', $rptka->tahun ?? date('Y')) }}"
            required class="form-input w-full" min="2000" max="{{ date('Y') + 5 }}">
        @error('tahun')
            <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
        @enderror
    </div>
    <div>
        <label for="bulan_rptka" class="block text-sm font-medium text-gray-700 mb-1">Bulan <span
                class="text-red-500">*</span></label>
        <select name="bulan" id="bulan_rptka" required class="form-input w-full pr-8">
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ old('bulan', $rptka->bulan ?? '') == $i ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                </option>
            @endfor
        </select>
        @error('bulan')
            <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
        @enderror
    </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="mb-6">
        <label for="status_pengajuan_rptka" class="block text-sm font-medium text-gray-700 mb-1">Jabatan <span
                class="text-red-500">*</span></label>
        <select name="status_pengajuan" id="status_pengajuan_rptka" required class="form-input w-full pr-8">
            <option value="">Pilih Status Pengajuan</option>
            @foreach ($options['statusPengajuanOptions'] as $key => $value)
                <option value="{{ $key }}"
                    {{ old('status_pengajuan', $rptka->status_pengajuan ?? '') == $key ? 'selected' : '' }}>
                    {{ $value }}
                </option>
            @endforeach
        </select>
        @error('status_pengajuan')
            <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="jumlah_rptka" class="block text-sm font-medium text-gray-700 mb-1">Jumlah <span
                class="text-red-500">*</span></label>
        <input type="number" name="jumlah" id="jumlah_rptka" value="{{ old('jumlah', $rptka->jumlah ?? 0) }}"
            required class="form-input w-full" min="0">
        @error('jumlah')
            <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="flex justify-end space-x-3 mt-8">
    <a href="{{ route($routeNamePrefix . 'index') }}" class="btn-secondary-outline">
        Batal
    </a>
    <button type="submit" class="btn-primary">
        <i class="ri-save-line mr-1"></i> Simpan
    </button>
</div>
