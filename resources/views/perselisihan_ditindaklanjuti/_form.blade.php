@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="tahun_perselisihan" class="block text-sm font-medium text-gray-700 mb-1">Tahun Pengaduan <span class="text-red-500">*</span></label>
        <input type="number" name="tahun" id="tahun_perselisihan" value="{{ old('tahun', $perselisihanDitindaklanjuti->tahun ?? date('Y')) }}" required
               class="form-input w-full" min="2000" max="{{ date('Y') + 5 }}">
        @error('tahun') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="bulan_perselisihan" class="block text-sm font-medium text-gray-700 mb-1">Bulan Pengaduan <span class="text-red-500">*</span></label>
        <select name="bulan" id="bulan_perselisihan" required class="form-input w-full pr-8">
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ old('bulan', $perselisihanDitindaklanjuti->bulan ?? '') == $i ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                </option>
            @endfor
        </select>
        @error('bulan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

{{-- Kolom untuk tahun dan bulan tindak lanjut tidak ada di tabel ini berdasarkan PDF --}}

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="provinsi_perselisihan" class="block text-sm font-medium text-gray-700 mb-1">Provinsi <span class="text-red-500">*</span></label>
        <input type="text" name="provinsi" id="provinsi_perselisihan" value="{{ old('provinsi', $perselisihanDitindaklanjuti->provinsi ?? '') }}" required
               class="form-input w-full" maxlength="255" placeholder="Nama Provinsi">
        @error('provinsi') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="jenis_perselisihan" class="block text-sm font-medium text-gray-700 mb-1">Jenis Perselisihan <span class="text-red-500">*</span></label>
        <select name="jenis_perselisihan" id="jenis_perselisihan" required class="form-input w-full pr-8">
            <option value="">Pilih Jenis Perselisihan</option>
            @foreach ($jenisPerselisihanOptions as $key => $value)
                <option value="{{ $key }}" {{ old('jenis_perselisihan', $perselisihanDitindaklanjuti->jenis_perselisihan ?? '') == $key ? 'selected' : '' }}>
                    {{ $value }}
                </option>
            @endforeach
        </select>
        @error('jenis_perselisihan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="jumlah_perselisihan_input" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Perselisihan <span class="text-red-500">*</span></label>
        <input type="number" name="jumlah_perselisihan" id="jumlah_perselisihan_input" value="{{ old('jumlah_perselisihan', $perselisihanDitindaklanjuti->jumlah_perselisihan ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('jumlah_perselisihan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="bipartit_input" class="block text-sm font-medium text-gray-700 mb-1">Penyelesaian Bipartit <span class="text-red-500">*</span></label>
        <input type="number" name="bipartit" id="bipartit_input" value="{{ old('bipartit', $perselisihanDitindaklanjuti->bipartit ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('bipartit') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="mediasi_pb_input" class="block text-sm font-medium text-gray-700 mb-1">Penyelesaian Mediasi PB <span class="text-red-500">*</span></label>
        <input type="number" name="mediasi_pb" id="mediasi_pb_input" value="{{ old('mediasi_pb', $perselisihanDitindaklanjuti->mediasi_pb ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('mediasi_pb') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="mediasi_anjuran_input" class="block text-sm font-medium text-gray-700 mb-1">Penyelesaian Mediasi Anjuran <span class="text-red-500">*</span></label>
        <input type="number" name="mediasi_anjuran" id="mediasi_anjuran_input" value="{{ old('mediasi_anjuran', $perselisihanDitindaklanjuti->mediasi_anjuran ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('mediasi_anjuran') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="konsiliasi_hi_input" class="block text-sm font-medium text-gray-700 mb-1">Penyelesaian Konsiliasi HI <span class="text-red-500">*</span></label>
        <input type="number" name="konsiliasi_hi" id="konsiliasi_hi_input" value="{{ old('konsiliasi_hi', $perselisihanDitindaklanjuti->konsiliasi_hi ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('konsiliasi_hi') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="arbitrase_input" class="block text-sm font-medium text-gray-700 mb-1">Penyelesaian Arbitrase HI <span class="text-red-500">*</span></label>
        <input type="number" name="arbitrase_hi" id="arbitrase_input" value="{{ old('arbitrase', $perselisihanDitindaklanjuti->arbitrase ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('arbitrase') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="hakim_hi_input" class="block text-sm font-medium text-gray-700 mb-1">Penyelesaian Hakim HI <span class="text-red-500">*</span></label>
        <input type="number" name="hakim_hi" id="hakim_hi_input" value="{{ old('hakim_hi', $perselisihanDitindaklanjuti->hakim_hi ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('hakim_hi') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="flex justify-end space-x-3 mt-8">
    <a href="{{ route('phi.perselisihan-ditindaklanjuti.index') }}"
       class="btn-secondary-outline">
        Batal
    </a>
    <button type="submit"
            class="btn-primary ">
        <i class="ri-save-line mr-1"></i> Simpan
    </button>
</div>
