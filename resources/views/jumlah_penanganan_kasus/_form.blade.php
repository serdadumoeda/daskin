@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="tahun_kasus" class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
        <input type="number" name="tahun" id="tahun_kasus" value="{{ old('tahun', $jumlahPenangananKasus->tahun ?? date('Y')) }}" required
               class="form-input w-full" min="2000" max="{{ date('Y') + 5 }}">
        @error('tahun') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="bulan_kasus" class="block text-sm font-medium text-gray-700 mb-1">Bulan <span class="text-red-500">*</span></label>
        <select name="bulan" id="bulan_kasus" required class="form-input w-full pr-8">
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ old('bulan', $jumlahPenangananKasus->bulan ?? '') == $i ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                </option>
            @endfor
        </select>
        @error('bulan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div>


<div class="mb-6">
    <label for="nomor_perkara" class="block text-sm font-medium text-gray-700 mb-1">Nomor Perkara <span class="text-red-500">*</span></label>
    <input type="text" name="nomor_perkara" id="nomor_perkara" value="{{ old('substansi', $jumlahPenangananKasus->substansi ?? '') }}" required
           class="form-input w-full" maxlength="255" placeholder="Masukkan nomor perkara">
    @error('nomor_perkara') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
</div>

<div class="mb-6">
    <label for="substansi_kasus" class="block text-sm font-medium text-gray-700 mb-1">Substansi <span class="text-red-500">*</span></label>
    <input type="text" name="substansi" id="substansi_kasus" value="{{ old('substansi', $jumlahPenangananKasus->substansi ?? '') }}" required
           class="form-input w-full" maxlength="255" placeholder="Masukkan substansi perkara">
    @error('substansi') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
</div>


<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
     <div  class="flex-grow">
        <label for="lembaga_peradilan" class="block text-sm font-medium text-gray-700 mb-1">Lembaga peradilan <span class="text-red-500">*</span></label>
        <select name="lembaga_peradilan" id="lembaga_peradilan" required class="form-input w-full pr-8">
             <option>-- Pilih Lembaga Peradilan --</option>
            @foreach ($lembagaPeradilan as $listLP)
                @if (isset($jumlahPenangananKasus->lembaga_peradilan) && $jumlahPenangananKasus->lembaga_peradilan == $listLP)
                        <option value="{{ $listLP }}" selected>{{ $listLP }}</option>
                @else
                    <option value="{{ $listLP }}">{{ $listLP }}</option>
                @endif
            @endforeach
        </select>
    </div>

    <div class="flex-grow">
        <label for="status" class="text-sm text-gray-600 whitespace-nowrap">Status <span class="text-red-500">*</span> :</label>
        <select name="status" id="status" class="form-input mt-1 w-full bg-white" required>
            <option value="">-- Pilih Status --</option>
            @foreach ($status as $key => $st)
                @if (isset($jumlahPenangananKasus->status) && $jumlahPenangananKasus->status == $key)
                    <option value="{{ $key }}" selected>{{ $st }}</option>
                @else
                    <option value="{{ $key }}">{{ $st }}</option>
                @endif
            @endforeach
        </select>
    </div>

    <div class="flex-grow">
        <label for="putusan" class="text-sm text-gray-600 whitespace-nowrap">Putusan :</label>
        <select name="putusan" id="putusan" class="form-input mt-1 w-full bg-white">
            <option value="">-- Pilih Putusan --</option>
             @foreach ($putusan as $pt)
                @if (isset($jumlahPenangananKasus->putusan) && $jumlahPenangananKasus->putusan == $pt)
                    <option value="{{ $pt }}" selected>{{ $pt }}</option>
                @else
                    <option value="{{ $pt }}">{{ $pt }}</option>
                @endif
            @endforeach
        </select>
    </div>
</div>


{{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="mb-6">
        <label for="jenis_perkara_kasus" class="block text-sm font-medium text-gray-700 mb-1">Jenis Perkara <span class="text-red-500">*</span></label>
        <input type="text" name="jenis_perkara" id="jenis_perkara_kasus" value="{{ old('jenis_perkara', $jumlahPenangananKasus->jenis_perkara ?? '') }}" required
            class="form-input w-full" maxlength="255" placeholder="Contoh: Putusan MA, Putusan MK">
        @error('jenis_perkara') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>

    <div class="mb-6">
        <label for="jumlah_perkara_kasus" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Perkara <span class="text-red-500">*</span></label>
        <input type="text" name="jumlah_perkara" id="jumlah_perkara_kasus" value="{{ old('jumlah_perkara', $jumlahPenangananKasus->jumlah_perkara ?? 0) }}" required
            class="form-input w-full" min="0">
        @error('jumlah_perkara') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
    </div>
</div> --}}
<div class="mb-6">
    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan <span class="text-red-500">*</span></label>
    <input type="text" name="keterangan" id="keterangan" value="{{ old('keterangan', $jumlahPenangananKasus->keterangan ?? '') }}" required
           class="form-input w-full" maxlength="255" placeholder="Masukkan Keterangan perkara">
    @error('keterangan') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
</div>

<div class="flex justify-end space-x-3 mt-8">
    <a href="{{ route('sekretariat-jenderal.jumlah-penanganan-kasus.index') }}"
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
    $(document).ready(function(){

        let mode = "{{ $mode }}";
        $("#putusan").prop("disabled", true);
        if(mode === 'edit') {
            // If in edit mode, enable the putusan field if status is 'Putus'
            if ($("#status").val() == "2") {
                $("#putusan").prop("disabled", false);
            }

            $("#status").change(function(){
                $("#putusan").val(""); // Reset value if status is not 'Putus'
                if(this.value == "1" || this.value == "") {
                    $("#putusan").prop("disabled", true);
                    $("#putusan").val("");
                } else if((this.value == "2")) {
                    $("#putusan").prop("disabled", false);
                }
            })
        }else{

            $("#status").change(function(){

                $("#putusan").val(""); // Reset value if status is not 'Putus'
                if(this.value == "1" || this.value == "") {
                    $("#putusan").prop("disabled", true);
                    $("#putusan").val("");
                } else if((this.value == "2")) {
                    $("#putusan").prop("disabled", false);
                }

            })
        }





        // Format input for jumlah_perkara_kasus to allow only numbers

       $('#jumlah_perkara_kasus').on('input', function() {
            var value = $(this).val();
            var newValue = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');
            if (value !== newValue) {
                $(this).val(newValue);
            }
        });
    })

</script>
@endpush
