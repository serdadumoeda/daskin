<?php

namespace App\Http\Controllers;

use App\Models\PerselisihanDitindaklanjuti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Imports\PerselisihanDitindaklanjutiImport;
use DateTime;
use Maatwebsite\Excel\Facades\Excel;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PerselisihanDitindaklanjutiController extends Controller
{
    private $routeNamePrefix = 'phi.perselisihan-ditindaklanjuti.';

    private function calculateKasus(array $data) {
        $bulanMap = [
            1 => 'januari', 2 => 'februari', 3 => 'maret', 4 => 'april',
            5 => 'mei', 6 => 'juni', 7 => 'juli', 8 => 'agustus',
            9 => 'september', 10 => 'oktober', 11 => 'november', 12 => 'desember'
        ];
        $bulan = $bulanMap[$data['bulan']];

        $query = PerselisihanDitindaklanjuti::query()->where('provinsi', $data['provinsi'])->where('jenis_perselisihan', $data['jenis_perselisihan']);

        if ($bulan === 'januari') {
            $query->where('tahun', (int)$data['tahun'] - 1)->where('bulan', 12);
        } else {
            $query->where('tahun', $data['tahun'])->where('bulan', (int)$data['bulan'] - 1);
        }
        $lastData = $query->get();
        $totalKasus = ($lastData[0]['sisa_kasus'] ?? 0) + $data['jumlah_perselisihan'];
        if ($data['jumlah_perselisihan_selesai'] > $totalKasus) {
            return null;
        }

        $data['sisa_kasus'] = $totalKasus - $data['jumlah_perselisihan_selesai'];
        return $data;
    }

    public function index(Request $request)
    {
        $query = PerselisihanDitindaklanjuti::query();

        if ($request->filled('tahun_filter')) {
            $query->where('tahun', $request->tahun_filter);
        }
        if ($request->filled('bulan_filter')) {
            $query->where('bulan', $request->bulan_filter);
        }
        if ($request->filled('provinsi_filter')) {
            $query->where('provinsi', 'like', '%' . $request->provinsi_filter . '%');
        }


        $sortBy = $request->input('sort_by', 'tahun');
        $sortDirection = $request->input('sort_direction', 'desc');
        $sortableColumns = ['tahun', 'bulan', 'provinsi'];

        if (in_array($sortBy, $sortableColumns) && in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            $query->orderBy('tahun', 'desc')->orderBy('bulan', 'desc');
        }

        $perselisihanDitindaklanjutis = $query->paginate(10)->appends($request->except('page'));
        $availableYears = PerselisihanDitindaklanjuti::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        $jenisPerselisihanOptions = PerselisihanDitindaklanjuti::JENIS_PERSELISIHAN;

        return view('perselisihan_ditindaklanjuti.index', compact(
            'perselisihanDitindaklanjutis',
            'jenisPerselisihanOptions',
            'availableYears',
            'sortBy',
            'sortDirection'
        ));
    }

    public function create()
    {
        $perselisihanDitindaklanjuti = new PerselisihanDitindaklanjuti();
        $jenisPerselisihanOptions = PerselisihanDitindaklanjuti::JENIS_PERSELISIHAN;
        return view('perselisihan_ditindaklanjuti.create', compact('perselisihanDitindaklanjuti', 'jenisPerselisihanOptions'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tahun' => 'required|integer|digits:4|min:2000|max:' . (date('Y') + 5),
            'bulan' => 'required|integer|min:1|max:12',
            'provinsi' => 'required|string|max:255',
            'jenis_perselisihan' => 'required|integer|min:0',
            'jumlah_perselisihan' => 'required|integer|min:0',
            'bipartit' => 'required|integer|min:0',
            'mediasi_pb' => 'required|integer|min:0',
            'mediasi_anjuran' => 'required|integer|min:0',
            'konsiliasi_hi' => 'required|integer|min:0',
            'arbitrase_hi' => 'required|integer|min:0',
            'hakim_hi' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->route($this->routeNamePrefix . 'create')
                        ->withErrors($validator)
                        ->withInput();
        }

        $validatedData = $validator->validated();
        $validatedData['jumlah_perselisihan_selesai'] = $validatedData['bipartit'] + $validatedData['mediasi_pb'] + $validatedData['mediasi_anjuran'] + $validatedData['konsiliasi_hi'] + $validatedData['arbitrase_hi'] + $validatedData['hakim_hi'];
        $dataToStore = $this->calculateKasus($validatedData);
        if (!$dataToStore) {
            return redirect()->route($this->routeNamePrefix . 'create')
                        ->withErrors('Input error, jumlah penyelesaian perselisihan lebih banyak dari jumlah kasus')
                        ->withInput();
        }

        PerselisihanDitindaklanjuti::create($dataToStore);

        return redirect()->route($this->routeNamePrefix . 'index')
                         ->with('success', 'Data Perselisihan Ditindaklanjuti berhasil ditambahkan.');
    }

    // public function show(PerselisihanDitindaklanjuti $perselisihanDitindaklanjuti)
    // {
    //     $jenisPerselisihanOptions = PerselisihanDitindaklanjuti::getJenisPerselisihanOptions();
    //     $caraPenyelesaianOptions = PerselisihanDitindaklanjuti::getCaraPenyelesaianOptions();
    //     return view('perselisihan_ditindaklanjuti.show', compact('perselisihanDitindaklanjuti', 'jenisPerselisihanOptions', 'caraPenyelesaianOptions'));
    // }

    public function edit(PerselisihanDitindaklanjuti $perselisihanDitindaklanjuti)
    {
        return view('perselisihan_ditindaklanjuti.edit', compact('perselisihanDitindaklanjuti'));
    }

    public function update(Request $request, PerselisihanDitindaklanjuti $perselisihanDitindaklanjuti)
    {
        $validator = Validator::make($request->all(), [
            'tahun' => 'required|integer|digits:4|min:2000|max:' . (date('Y') + 5),
            'bulan' => 'required|integer|min:1|max:12',
            'provinsi' => 'required|string|max:255',
            'jenis_perselisihan' => 'required|integer|min:0',
            'jumlah_perselisihan' => 'required|integer|min:0',
            'bipartit' => 'required|integer|min:0',
            'mediasi_pb' => 'required|integer|min:0',
            'mediasi_anjuran' => 'required|integer|min:0',
            'konsiliasi_hi' => 'required|integer|min:0',
            'arbitrase_hi' => 'required|integer|min:0',
            'hakim_hi' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->route($this->routeNamePrefix . 'edit', $perselisihanDitindaklanjuti->id)
                        ->withErrors($validator)
                        ->withInput();
        }
        $validatedData = $validator->validated();
        $validatedData['jumlah_perselisihan_selesai'] = $validatedData['bipartit'] + $validatedData['mediasi_anjuran'] + $validatedData['mediasi_pb'] + $validatedData['konsiliasi_hi'] + $validatedData['arbitrase_hi'] + $validatedData['hakim_hi'];
        $dataToStore = $this->calculateKasus($validatedData);
        if (!$dataToStore) {
            return redirect()->route($this->routeNamePrefix . 'edit', $perselisihanDitindaklanjuti->id)
                        ->withErrors('Input error, jumlah penyelesaian perselisihan lebih banyak dari jumlah kasus')
                        ->withInput();
        }

        $perselisihanDitindaklanjuti->update($dataToStore);

        return redirect()->route($this->routeNamePrefix . 'index')
                         ->with('success', 'Data Perselisihan Ditindaklanjuti berhasil diperbarui.');
    }

    public function destroy(PerselisihanDitindaklanjuti $perselisihanDitindaklanjuti)
    {
        try {
            $perselisihanDitindaklanjuti->delete();
            return redirect()->route($this->routeNamePrefix . 'index')
                             ->with('success', 'Data Perselisihan Ditindaklanjuti berhasil dihapus.');
        } catch (Exception $e) {
            Log::error("Error deleting PerselisihanDitindaklanjuti: {$e->getMessage()}");
            return redirect()->route($this->routeNamePrefix . 'index')
                             ->with('error', 'Gagal menghapus data.');
        }
    }

    public function importExcel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'excel_file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        if ($validator->fails()) {
            return redirect()->route($this->routeNamePrefix . 'index')
                        ->withErrors($validator)
                        ->with('error', 'Gagal mengimpor data. Pastikan file valid.');
        }

        $file = $request->file('excel_file');

        try {
            Excel::import(new PerselisihanDitindaklanjutiImport, $file);
            return redirect()->route($this->routeNamePrefix . 'index')
                             ->with('success', 'Data Perselisihan Ditindaklanjuti berhasil diimpor dari Excel.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             $errorMessages = [];
             foreach ($failures as $failure) {
                 $errorMessages[] = "Baris {$failure->row()}: " . implode(", ", $failure->errors()) . " (Nilai: " . implode(", ", $failure->values()) . ")";
             }
             return redirect()->route($this->routeNamePrefix . 'index')
                              ->with('error', 'Gagal mengimpor data karena validasi gagal.')
                              ->with('import_errors', $errorMessages);
        } catch (Exception $e) {
            Log::error("Error importing PerselisihanDitindaklanjuti Excel: {$e->getMessage()}");
            return redirect()->route($this->routeNamePrefix . 'index')
                             ->with('error', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
        }
    }

    public function downloadTemplate(Request $request) {
        $filePath = 'template_input_perselisihan.xlsx';

        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->download($filePath);
        }
        abort(404, 'File not found.');
    }
}
