@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="tahun_bpk" class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
        <input type="number" name="tahun" id="tahun_bpk" value="{{ old('tahun', $progressTemuanBpk->tahun ?? date('Y')) }}" required
               class="form-input w-full" min="2000" max="{{ date('Y') + 5 }}">
        @error('tahun') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="bulan_bpk" class="block text-sm font-medium text-gray-700 mb-1">Bulan <span class="text-red-500">*</span></label>
        <select name="bulan" id="bulan_bpk" required class="form-input w-full pr-8">
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ old('bulan', $progressTemuanBpk->bulan ?? '') == $i ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                </option>
            @endfor
        </select>
        @error('bulan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="kode_unit_kerja_eselon_i_bpk" class="block text-sm font-medium text-gray-700 mb-1">Unit Kerja Eselon I <span class="text-red-500">*</span></label>
        <select name="kode_unit_kerja_eselon_i" id="kode_unit_kerja_eselon_i_bpk" required class="form-input w-full pr-8">
            <option value="">Pilih Unit Kerja</option>
            @foreach($unitKerjaEselonIs as $unit)
                <option value="{{ $unit->kode_uke1 }}"
                        data-nama="{{ $unit->nama_unit_kerja_eselon_i }}"
                        {{ old('kode_unit_kerja_eselon_i', $progressTemuanBpk->kode_unit_kerja_eselon_i ?? '') == $unit->kode_uke1 ? 'selected' : '' }}>
                    {{ $unit->nama_unit_kerja_eselon_i }}
                </option>
            @endforeach
        </select>
        @error('kode_unit_kerja_eselon_i') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="rekomendasi_administratif_bpk" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Administratif (Jumlah) <span class="text-red-500">*</span></label>
        <input type="number" name="rekomendasi_administratif" id="rekomendasi_administratif_bpk" value="{{ old('rekomendasi_administratif', $progressTemuanBpk->rekomendasi_administratif ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_administratif') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="rekomendasi_keuangan_bpk" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Keuangan (Jumlah) <span class="text-red-500">*</span></label>
        <input type="number" name="rekomendasi_keuangan" id="rekomendasi_keuangan_bpk" value="{{ old('rekomendasi_keuangan', $progressTemuanBpk->rekomendasi_keuangan ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_keuangan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="rekomendasi_nilai_keuangan_bpk" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Nilai Keuangan (Rp) <span class="text-red-500">*</span></label>
        <input type="number" name="rekomendasi_nilai_keuangan" id="rekomendasi_nilai_keuangan_bpk" value="{{ old('rekomendasi_nilai_keuangan', $progressTemuanBpk->rekomendasi_nilai_keuangan ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_nilai_keuangan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="tptd_bpk" class="block text-sm font-medium text-gray-700 mb-1">TPTD (Jumlah)<span class="text-red-500">*</span></label>
        <input type="number" name="tptd" id="tptd_bpk" value="{{ old('tptd', $progressTemuanBpk->tptd ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('tptd') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="rekomendasi_administratif_tl_bpk" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Administratif ditindaklanjuti (Jumlah) <span class="text-red-500">*</span></label>
        <input type="number" name="rekomendasi_administratif_tl" id="rekomendasi_administratif_tl_bpk" value="{{ old('rekomendasi_administratif_tl', $progressTemuanBpk->rekomendasi_administratif_tl ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_administratif_tl') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="rekomendasi_keuangan_tl_bpk" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Keuangan ditindaklanjuti (Jumlah) <span class="text-red-500">*</span></label>
        <input type="number" name="rekomendasi_keuangan_tl" id="rekomendasi_keuangan_tl_bpk" value="{{ old('rekomendasi_keuangan_tl', $progressTemuanBpk->rekomendasi_keuangan_tl ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_keuangan_tl') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="rekomendasi_nilai_keuangan_tl_bpk" class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi Nilai Keuangan ditindaklanjuti (Rp) <span class="text-red-500">*</span></label>
        <input type="number" name="rekomendasi_nilai_keuangan_tl" id="rekomendasi_nilai_keuangan_tl_bpk" value="{{ old('rekomendasi_nilai_keuangan_tl', $progressTemuanBpk->rekomendasi_nilai_keuangan_tl ?? 0) }}" required
               class="form-input w-full" min="0">
        @error('rekomendasi_nilai_keuangan_tl') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mb-6">
    <div>
        <label for="keterangan_bpk" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
        <textarea name="keterangan" id="keterangan_bpk" class="form-input w-full" min="0">{{ old('keterangan', $progressTemuanBpk->keterangan ?? "") }}</textarea>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="persentase_rekomendasi_administratif_tl_bpk" class="block text-sm font-medium text-gray-700 mb-1">Persentase Rekomendasi Administratif ditindaklanjuti (%)</label>
        <input type="number" step="0.01" name="persentase_rekomendasi_administratif_tl" id="persentase_rekomendasi_administratif_tl_bpk"
               value="{{ old('persentase_rekomendasi_administratif_tl', $progressTemuanBpk->persentase_rekomendasi_administratif_tl * 100 ?? 0.00) }}" readonly
               class="form-input w-full bg-gray-100">
        <p class="mt-1 text-xs text-gray-500">Dihitung otomatis.</p>
    </div>
    <div>
        <label for="persentase_rekomendasi_keuangan_tl_bpk" class="block text-sm font-medium text-gray-700 mb-1">Persentase Rekomendasi Keuangan ditindaklanjuti (%)</label>
        <input type="number" step="0.01" name="persentase_rekomendasi_keuangan_tl" id="persentase_rekomendasi_keuangan_tl_bpk"
               value="{{ old('persentase_rekomendasi_keuangan_tl', $progressTemuanBpk->persentase_rekomendasi_keuangan_tl * 100 ?? 0.00) }}" readonly
               class="form-input w-full bg-gray-100">
        <p class="mt-1 text-xs text-gray-500">Dihitung otomatis.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="persentase_rekomendasi_nilai_keuangan_tl_bpk" class="block text-sm font-medium text-gray-700 mb-1">Persentase Rekomendasi Nilai Keuangan ditindaklanjuti (%)</label>
        <input type="number" step="0.01" name="persentase_rekomendasi_nilai_keuangan_tl" id="persentase_rekomendasi_nilai_keuangan_tl_bpk"
               value="{{ old('persentase_rekomendasi_nilai_keuangan_tl', $progressTemuanBpk->persentase_rekomendasi_nilai_keuangan_tl * 100 ?? 0.00) }}" readonly
               class="form-input w-full bg-gray-100">
        <p class="mt-1 text-xs text-gray-500">Dihitung otomatis.</p>
    </div>
    <div>
        <label for="persentase_tptd_bpk" class="block text-sm font-medium text-gray-700 mb-1">Persentase TPTD (%)</label>
        <input type="number" step="0.01" name="persentase_tptd" id="persentase_tptd_bpk"
               value="{{ old('tptd', $progressTemuanBpk->tptd ? round(($progressTemuanBpk->tptd / $sumTptd) * 100, 2) : 0.00) }}" readonly
               class="form-input w-full bg-gray-100">
        <p class="mt-1 text-xs text-gray-500">Dihitung otomatis.</p>
    </div>
</div>

<div class="flex justify-end space-x-3 mt-8">
    <a href="{{ route('inspektorat.progress-temuan-bpk.index') }}"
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
    const kodeUke1Select = document.getElementById('kode_unit_kerja_eselon_i_bpk');
    const kodeSatkerSelect = document.getElementById('kode_satuan_kerja_bpk');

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

    const temuanAdminKasusInput = document.getElementById('temuan_administratif_kasus_bpk');
    const tindakLanjutAdminKasusInput = document.getElementById('tindak_lanjut_administratif_kasus_bpk');
    const persentaseAdminOutput = document.getElementById('persentase_tindak_lanjut_administratif_bpk');
    const temuanKerugianRpInput = document.getElementById('temuan_kerugian_negara_rp_bpk');
    const tindakLanjutKerugianRpInput = document.getElementById('tindak_lanjut_kerugian_negara_rp_bpk');
    const persentaseKerugianOutput = document.getElementById('persentase_tindak_lanjut_kerugian_negara_bpk');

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
