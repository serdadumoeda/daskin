@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="tahun_internal" class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
        <input type="number" name="tahun" id="tahun_internal" value="{{ old('tahun', $progressItem->tahun ?? date('Y')) }}" required
               class="form-input w-full" min="2000" max="{{ date('Y') + 5 }}">
        @error('tahun') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="bulan_internal" class="block text-sm font-medium text-gray-700 mb-1">Bulan <span class="text-red-500">*</span></label>
        <select name="bulan" id="bulan_internal" required class="form-input w-full pr-8">
            @for ($i = 1; $i <= date('n'); $i++)
                <option value="{{ $i }}" {{ old('bulan', $progressItem->bulan ?? '') == $i ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                </option>
            @endfor
        </select>
        @error('bulan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="sesuai_internal" class="block text-sm font-medium text-gray-700 mb-1">Sesuai <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="sesuai" id="sesuai_internal" value="{{ old('sesuai', $progressItem->sesuai ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('sesuai') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="belum_sesuai_internal" class="block text-sm font-medium text-gray-700 mb-1">Belum Sesuai <span class="text-red-500">*</span></label>
        <input type="number" name="belum_sesuai" id="belum_sesuai_internal" value="{{ old('belum_sesuai', $progressItem->belum_sesuai ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('belum_sesuai') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="belum_ditindaklanjuti_internal" class="block text-sm font-medium text-gray-700 mb-1">Belum Ditindaklanjuti <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="belum_ditindaklanjuti" id="belum_ditindaklanjuti_internal" value="{{ old('belum_ditindaklanjuti', $progressItem->belum_ditindaklanjuti ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('belum_ditindaklanjuti') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="tptd_internal" class="block text-sm font-medium text-gray-700 mb-1">Tidak Dapat Ditindaklanjuti dengan alasan yang sah (TPTD) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="tptd" id="tptd_internal" value="{{ old('tptd', $progressItem->tptd ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('tptd') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="flex justify-end space-x-3 mt-8">
    <a href="{{ route('inspektorat.pemantauan-tl-bpk.index') }}"
       class="btn-secondary-outline">
        Batal
    </a>
    <button type="submit"
            class="btn-primary">
        <i class="ri-save-line mr-1"></i> Simpan
    </button>
</div>

