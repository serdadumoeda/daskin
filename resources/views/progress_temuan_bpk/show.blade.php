@extends('layouts.app')

@section('title', 'Detail Progres Temuan BPK')
@section('page_title', 'Detail Data Progres Temuan BPK')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Detail Data</h2>
        <a href="{{ route('inspektorat.progress-temuan-bpk.index') }}" class="text-sm text-primary hover:text-primary/80 flex items-center">
            <i class="ri-arrow-left-line mr-1"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 text-sm">
        <div><strong class="text-gray-600 w-52 inline-block">Tahun:</strong> <span class="text-gray-800">{{ $progressTemuanBpk->tahun }}</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Bulan:</strong> <span class="text-gray-800">{{ \Carbon\Carbon::create()->month($progressTemuanBpk->bulan)->isoFormat('MMMM') }}</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Unit Kerja Eselon I:</strong> <span class="text-gray-800">{{ $progressTemuanBpk->unitKerjaEselonI->nama_unit_kerja_eselon_i ?? '-' }}</span></div>

        <div class="md:col-span-2 mt-4 pt-4 border-t border-gray-200">
            <h3 class="text-md font-semibold text-gray-700 mb-2">Detail Rekomendasi</h3>
        </div>
        <div><strong class="text-gray-600 w-52 inline-block">Rekomendasi Administratif (Jumlah):</strong> <span class="text-gray-800">{{ number_format($progressTemuanBpk->rekomendasi_administratif) }}</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Rekomendasi Keuangan (Jumlah):</strong> <span class="text-gray-800">{{ number_format($progressTemuanBpk->rekomendasi_keuangan) }}</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Rekomendasi Nilai Keuangan (Rp):</strong> <span class="text-gray-800">Rp {{ number_format($progressTemuanBpk->rekomendasi_nilai_keuangan, 2, ',', '.') }}</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">TPTD (Jumlah):</strong> <span class="text-gray-800">{{ number_format($progressTemuanBpk->tptd) }}</span></div>

        <div class="md:col-span-2 mt-4 pt-4 border-t border-gray-200">
            <h3 class="text-md font-semibold text-gray-700 mb-2">Detail Tindak Lanjut</h3>
        </div>
        <div><strong class="text-gray-600 w-52 inline-block">Rekomendasi Administratif yang ditindaklanjuti (Jumlah):</strong> <span class="text-gray-800">{{ number_format($progressTemuanBpk->rekomendasi_administratif_tl) }}</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Rekomendasi Keuangan yang ditindaklanjuti (Jumlah):</strong> <span class="text-gray-800">{{ number_format($progressTemuanBpk->rekomendasi_keuangan_tl) }}</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Rekomendasi Nilai Keuangan yang ditindaklanjuti (Rp):</strong> <span class="text-gray-800">Rp {{ number_format($progressTemuanBpk->rekomendasi_nilai_keuangan_tl, 2, ',', '.') }}</span></div>

        <div class="md:col-span-2 mt-4 pt-4 border-t border-gray-200">
            <h3 class="text-md font-semibold text-gray-700 mb-2">Persentase Penyelesaian</h3>
        </div>
        <div><strong class="text-gray-600 w-52 inline-block">Persentase Rekomendasi Administratif yang ditindaklanjuti (%):</strong> <span class="text-gray-800">{{ $progressTemuanBpk->persentase_rekomendasi_administratif_tl * 100 }}%</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Persentase Rekomendasi Keuangan yang ditindaklanjuti (%):</strong> <span class="text-gray-800">{{ $progressTemuanBpk->persentase_rekomendasi_keuangan_tl * 100 }}%</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Persentase Rekomendasi Nilai Keuangan yang ditindaklanjuti (%):</strong> <span class="text-gray-800">{{ $progressTemuanBpk->persentase_rekomendasi_nilai_keuangan_tl * 100 }}%</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Persentase TPTD (%):</strong> <span class="text-gray-800">{{ round($progressTemuanBpk->tptd / $sumTptd, 4) * 100 }}%</span></div>

        <div class="md:col-span-2 mt-4 pt-4 border-t border-gray-200"></div>
        <div><strong class="text-gray-600 w-52 inline-block">Dibuat pada:</strong> <span class="text-gray-800">{{ $progressTemuanBpk->created_at->isoFormat('D MMMM YYYY, HH:mm') }}</span></div>
        <div><strong class="text-gray-600 w-52 inline-block">Diperbarui pada:</strong> <span class="text-gray-800">{{ $progressTemuanBpk->updated_at->isoFormat('D MMMM YYYY, HH:mm') }}</span></div>
    </div>

    <div class="mt-8 flex justify-end">
        <a href="{{ route('inspektorat.progress-temuan-bpk.edit', $progressTemuanBpk->id) }}" class="btn-primary">
            <i class="ri-pencil-line mr-1"></i> Edit
        </a>
    </div>
</div>
@endsection
