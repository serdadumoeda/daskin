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
            @for ($i = 1; $i <= 12; $i++)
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
        <label for="kode_unit_kerja_eselon_i_internal" class="block text-sm font-medium text-gray-700 mb-1">Unit Kerja Eselon I <span class="text-red-500">*</span></label>
        <select name="kode_unit_kerja_eselon_i" id="kode_unit_kerja_eselon_i_internal" required class="form-input w-full pr-8">
            <option value="">Pilih Unit Kerja</option>
            @foreach($unitKerjaEselonIs as $unit)
                <option value="{{ $unit->kode_uke1 }}"
                        data-nama="{{ $unit->nama_unit_kerja_eselon_i }}"
                        {{ old('kode_unit_kerja_eselon_i', $progressItem->kode_unit_kerja_eselon_i ?? '') == $unit->kode_uke1 ? 'selected' : '' }}>
                    {{ $unit->nama_unit_kerja_eselon_i }}
                </option>
            @endforeach
        </select>
        @error('kode_unit_kerja_eselon_i') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="rekomendasi_administratif_internal" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Administratif (Jumlah) <span class="text-red-500">*</span></label>
        <input type="number" name="rekomendasi_administratif" id="rekomendasi_administratif_internal" value="{{ old('rekomendasi_administratif', $progressItem->rekomendasi_administratif ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_administratif') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="rekomendasi_keuangan_internal" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Keuangan (Jumlah) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="rekomendasi_keuangan" id="rekomendasi_keuangan_internal" value="{{ old('rekomendasi_keuangan', $progressItem->rekomendasi_keuangan ?? 0.00) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_keuangan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="nilai_keuangan_internal" class="block text-sm font-medium text-gray-700 mb-1">Nilai Keuangan (Rp) <span class="text-red-500">*</span></label>
        <input type="number" name="nilai_keuangan" id="nilai_keuangan_internal" value="{{ old('nilai_keuangan', $progressItem->nilai_keuangan ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('nilai_keuangan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="rekomendasi_administratif_tl_internal" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Administratif yang ditindaklanjut (Jumlah) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="rekomendasi_administratif_tl" id="rekomendasi_administratif_tl_internal" value="{{ old('rekomendasi_administratif_tl', $progressItem->rekomendasi_administratif_tl ?? 0.00) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_administratif_tl') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="rekomendasi_keuangan_tl_internal" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Keuangan yang ditindaklanjut (Jumlah) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="rekomendasi_keuangan_tl" id="rekomendasi_keuangan_tl_internal" value="{{ old('rekomendasi_keuangan_tl', $progressItem->rekomendasi_keuangan_tl ?? 0.00) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_keuangan_tl') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="nilai_keuangan_tl_internal" class="block text-sm font-medium text-gray-700 mb-1">Nilai Keuangan yang ditindaklanjuti (Rp) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="nilai_keuangan_tl" id="nilai_keuangan_tl_internal" value="{{ old('nilai_keuangan_tl', $progressItem->nilai_keuangan_tl ?? 0.00) }}" required
               class="form-input w-full" min="0">
        @error('nilai_keuangan_tl') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="keterangan_internal" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
        <textarea name="keterangan" id="keterangan_internal" class="form-input w-full">{{ old('keterangan', $progressItem->keterangan ?? "") }}</textarea>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="persentase_rekomendasi_administratif_tl_internal" class="block text-sm font-medium text-gray-700 mb-1">Persentase Rekomendasi Administratif yang ditindaklanjuti (%)</label>
        <input type="number" step="0.01" name="persentase_rekomendasi_administratif_tl" id="persentase_rekomendasi_administratif_tl_internal"
               value="{{ old('persentase_rekomendasi_administratif_tl', $progressItem->persentase_rekomendasi_administratif_tl * 100 ?? 0.00) }}" readonly
               class="form-input w-full bg-gray-100">
        <p class="mt-1 text-xs text-gray-500">Dihitung otomatis.</p>
    </div>
    <div>
        <label for="persentase_rekomendasi_keuangan_tl_internal" class="block text-sm font-medium text-gray-700 mb-1">Persentase Rekomendasi Keuangan yang ditindaklanjuti (%)</label>
        <input type="number" step="0.01" name="persentase_rekomendasi_keuangan_tl" id="persentase_rekomendasi_keuangan_tl_internal"
               value="{{ old('persentase_rekomendasi_keuangan_tl', $progressItem->persentase_rekomendasi_keuangan_tl * 100 ?? 0.00) }}" readonly
               class="form-input w-full bg-gray-100">
        <p class="mt-1 text-xs text-gray-500">Dihitung otomatis.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="persentase_nilai_keuangan_tl_internal" class="block text-sm font-medium text-gray-700 mb-1">Persentase Nilai Keuangan yang ditindaklanjuti (%)</label>
        <input type="number" step="0.01" name="persentase_nilai_keuangan_tl" id="persentase_nilai_keuangan_tl_internal"
               value="{{ old('persentase_nilai_keuangan_tl', $progressItem->persentase_nilai_keuangan_tl * 100 ?? 0.00) }}" readonly
               class="form-input w-full bg-gray-100">
        <p class="mt-1 text-xs text-gray-500">Dihitung otomatis.</p>
    </div>
</div>

<div class="flex justify-end space-x-3 mt-8">
    <a href="{{ route('inspektorat.progress-temuan-internal.index') }}"
       class="btn-secondary-outline">
        Batal
    </a>
    <button type="submit"
            class="btn-primary">
        <i class="ri-save-line mr-1"></i> Simpan
    </button>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const kodeUke1Select = document.getElementById('kode_unit_kerja_eselon_i_internal');
    const kodeSatkerSelect = document.getElementById('kode_satuan_kerja_internal');

    function populateSatkerDropdown(satkerData, selectedSatkerValue) {
        if (!kodeSatkerSelect) return;
        while (kodeSatkerSelect.options.length > 1) {
            kodeSatkerSelect.remove(1);
        }
        if (satkerData) {
            for (const [kode_sk, nama_satuan_kerja] of Object.entries(satkerData)) {
                const option = new Option(nama_satuan_kerja, kode_sk);
                kodeSatkerSelect.add(option);
            }
            if (selectedSatkerValue) {
                kodeSatkerSelect.value = selectedSatkerValue;
            }
        }
    }

    if (kodeUke1Select) {
        kodeUke1Select.addEventListener('change', function() {
            const selectedUke1 = this.value;
            if (!kodeSatkerSelect) return;
            while (kodeSatkerSelect.options.length > 1) {
                kodeSatkerSelect.remove(1);
            }
            kodeSatkerSelect.value = "";

            if (selectedUke1) {
                fetch(`/get-satuan-kerja/${selectedUke1}`)
                    .then(response => response.ok ? response.json() : Promise.reject('Network error'))
                    .then(data => populateSatkerDropdown(data, null))
                    .catch(error => console.error('Error fetching satuan kerja:', error));
            }
        });

        const initialUke1 = kodeUke1Select.value;
        const initialSatker = kodeSatkerSelect.dataset.oldValue;

        if (initialUke1) {
            fetch(`/get-satuan-kerja/${initialUke1}`)
                .then(response => response.ok ? response.json() : Promise.reject('Network error'))
                .then(data => populateSatkerDropdown(data, initialSatker))
                .catch(error => console.error('Error initial fetching satuan kerja:', error));
        }
    }

    const temuanAdminKasusInput = document.getElementById('temuan_administratif_kasus_internal');
    const tindakLanjutAdminKasusInput = document.getElementById('tindak_lanjut_administratif_kasus_internal');
    const persentaseAdminOutput = document.getElementById('persentase_tindak_lanjut_administratif_internal');
    const temuanKerugianRpInput = document.getElementById('temuan_kerugian_negara_rp_internal');
    const tindakLanjutKerugianRpInput = document.getElementById('tindak_lanjut_kerugian_negara_rp_internal');
    const persentaseKerugianOutput = document.getElementById('persentase_tindak_lanjut_kerugian_negara_internal');

    function calculateAndDisplayPercentages() {
        if(!temuanAdminKasusInput || !tindakLanjutAdminKasusInput || !persentaseAdminOutput ||
           !temuanKerugianRpInput || !tindakLanjutKerugianRpInput || !persentaseKerugianOutput) {
            return;
        }
        const temuanAdmin = parseInt(temuanAdminKasusInput.value) || 0;
        const tindakLanjutAdmin = parseInt(tindakLanjutAdminKasusInput.value) || 0;
        persentaseAdminOutput.value = (temuanAdmin > 0) ? Math.min(100, (tindakLanjutAdmin / temuanAdmin) * 100).toFixed(2) : (0).toFixed(2);

        const temuanKerugian = parseFloat(temuanKerugianRpInput.value) || 0;
        const tindakLanjutKerugian = parseFloat(tindakLanjutKerugianRpInput.value) || 0;
        persentaseKerugianOutput.value = (temuanKerugian > 0) ? Math.min(100, (tindakLanjutKerugian / temuanKerugian) * 100).toFixed(2) : (0).toFixed(2);
    }

    [temuanAdminKasusInput, tindakLanjutAdminKasusInput, temuanKerugianRpInput, tindakLanjutKerugianRpInput].forEach(input => {
        if(input) input.addEventListener('input', calculateAndDisplayPercentages);
    });
    calculateAndDisplayPercentages();
});
</script>
@endpush
