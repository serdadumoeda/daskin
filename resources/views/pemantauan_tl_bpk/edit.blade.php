@extends('layouts.app')

@section('title', 'Edit Pemantauan Tindak Lanjut BPK')
@section('page_title', 'Edit Data Pemantauan Tindak Lanjut BPK')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
     <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Formulir Edit Data</h2>
        <a href="{{ route('inspektorat.pemantauan-tl-bpk.index') }}" class="text-sm text-primary hover:text-primary/80 flex items-center">
            <i class="ri-arrow-left-line mr-1"></i> Kembali ke Daftar
        </a>
    </div>
    <form action="{{ route('inspektorat.pemantauan-tl-bpk.update', $pemantauanTlBpk->id) }}" method="POST">
        @method('PUT')
        @include('pemantauan_tl_bpk._form', ['progressItem' => $pemantauanTlBpk])
    </form>
</div>
@endsection
