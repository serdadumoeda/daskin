<?php

namespace App\Http\Controllers;

use App\Models\PemantauanTLBPK;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PemantauanTLBPKController extends Controller
{
    private $routeNamePrefix = 'inspektorat.pemantauan-tl-bpk.';

    public function index(Request $request)
    {
        $query = PemantauanTLBPK::query();

        if ($request->filled('tahun_filter')) {
            $query->where('tahun', $request->tahun_filter);
        }
        if ($request->filled('bulan_filter')) {
            $query->where('bulan', $request->bulan_filter);
        }
        $sortBy = $request->input('sort_by', 'tahun');
        $sortDirection = $request->input('sort_direction', 'desc');
        $sortableColumns = [
            'tahun', 'bulan', 'sesuai', 'belum_sesuai', 'belum_ditindaklanjuti', 'tptd'
        ];

        if (in_array($sortBy, $sortableColumns) && in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            $query->orderBy('tahun', 'desc')->orderBy('bulan', 'desc');
        }

        $pemantauanTlBpk = $query->paginate(10)->appends($request->except('page'));
        $availableYears = PemantauanTLBPK::select('tahun')->distinct()->orderBy('tahun', 'asc')->pluck('tahun');
        return view('pemantauan_tl_bpk.index', compact(
            'availableYears',
            'pemantauanTlBpk',
            'sortBy',
            'sortDirection'
        ));
    }

    public function create()
    {
        $pemantauanTlBpk = new PemantauanTLBPK();
        return view('pemantauan_tl_bpk.create', compact('pemantauanTlBpk'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tahun' => 'required|integer|digits:4|min:2000|max:' . (date('Y') + 5),
            'bulan' => 'required|integer|min:1|max:12',
            'sesuai' => 'required|integer|min:0',
            'belum_sesuai' => 'required|integer|min:0',
            'belum_ditindaklanjuti' => 'required|integer|min:0',
            'tptd' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->route($this->routeNamePrefix . 'create')
                        ->withErrors($validator)
                        ->withInput();
        }

        PemantauanTLBPK::create($validator->validated());

        return redirect()->route($this->routeNamePrefix . 'index')
                        ->with('success', 'Data Laporan Pemantauan Tindak Lanjut BPK berhasil ditambahkan.');
    }

    public function show(PemantauanTLBPK $pemantauanTLBPK)
    {
        return view('pemantauan_tl_bpk.show', compact('pemantauanTLBPK', 'sumTptd'));
    }

    public function edit(PemantauanTLBPK $pemantauanTlBpk)
    {
        return view('pemantauan_tl_bpk.edit', compact('pemantauanTlBpk'));
    }

    public function update(Request $request, PemantauanTLBPK $pemantauanTlBpk)
    {
        $validator = Validator::make($request->all(), [
            'tahun' => 'required|integer|digits:4|min:2000|max:' . (date('Y') + 5),
            'bulan' => 'required|integer|min:1|max:12',
            'sesuai' => 'required|integer|min:0',
            'belum_sesuai' => 'required|integer|min:0',
            'belum_ditindaklanjuti' => 'required|integer|min:0',
            'tptd' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->route($this->routeNamePrefix . 'edit', $pemantauanTlBpk->id)
                        ->withErrors($validator)
                        ->withInput();
        }

        $pemantauanTlBpk->update($validator->validated());

        return redirect()->route($this->routeNamePrefix . 'index')
                        ->with('success', 'Data Laporan Pemantauan Tindak Lanjut BPK berhasil diperbarui.');
    }

    public function destroy(PemantauanTLBPK $pemantauanTlBpk)
    {
        try {
            $pemantauanTlBpk->delete();
            return redirect()->route($this->routeNamePrefix . 'index')
                             ->with('success', 'Data Laporan Pemantauan Tindak Lanjut BPK berhasil dihapus.');
        } catch (Exception $e) {
            Log::error("Error deleting PemantauanTLBPK: {$e->getMessage()}");
            return redirect()->route($this->routeNamePrefix . 'index')
                             ->with('error', 'Gagal menghapus data. Kemungkinan data terkait dengan entitas lain.');
        }
    }
}
