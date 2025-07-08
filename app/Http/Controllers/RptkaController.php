<?php

namespace App\Http\Controllers;

use App\Models\Rptka;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Imports\RptkaImport;
use Maatwebsite\Excel\Facades\Excel;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class RptkaController extends Controller
{
    private string $routeNamePrefix = 'binapenta.rptka.';

    public function getRouteNamePrefix(): string
    {
        return $this->routeNamePrefix;
    }

    private function getOptions(): array
    {
        return [
            'statusPengajuanOptions' => Rptka::STATUS_PENGAJUAN_OPTIONS,
        ];
    }

    public function index(Request $request)
    {
        $query = Rptka::query();

        if ($request->filled('tahun_filter')) {
            $query->where('tahun', $request->tahun_filter);
        }
        if ($request->filled('bulan_filter')) {
            $query->where('bulan', $request->bulan_filter);
        }
        if ($request->filled('status_pengajuan_filter')) {
            $query->where('status_pengajuan', $request->status_pengajuan_filter);
        }

        // ... (sorting tetap sama) ...
        $sortBy = $request->input('sort_by', 'tahun');
        $sortDirection = $request->input('sort_direction', 'desc');
        $sortableColumns = ['tahun', 'bulan', 'status_pengajuan', 'jumlah'];

        if (in_array($sortBy, $sortableColumns) && in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            $query->orderBy('tahun', 'desc')->orderBy('bulan', 'desc');
        }


        $rptkas = $query->paginate(10)->appends($request->except('page'));

        $availableYears = Rptka::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        if ($availableYears->isEmpty() && !$availableYears->contains(date('Y'))) {
            $availableYears->push(date('Y'));
            $availableYears = $availableYears->sortDesc();
        }

        $options = $this->getOptions(); // lapanganUsahaKbliOptions tidak ada lagi
        $routeNamePrefix = $this->routeNamePrefix;

        return view('rptka.index', compact(
            'rptkas',
            'availableYears',
            'options',
            'sortBy',
            'sortDirection',
            'routeNamePrefix'
        ));
    }

    public function create()
    {
        $rptka = new Rptka();
        $options = $this->getOptions(); // lapanganUsahaKbliOptions tidak ada lagi
        $routeNamePrefix = $this->routeNamePrefix;
        return view('rptka.create', compact('rptka', 'options', 'routeNamePrefix'));
    }

    public function store(Request $request)
    {
        $options = $this->getOptions();
        $validator = Validator::make($request->all(), [
            'tahun' => 'required|integer|digits:4|min:2000|max:' . (date('Y') + 5),
            'bulan' => 'required|integer|min:1|max:12',
            'status_pengajuan' => ['required', 'integer', Rule::in(array_keys($options['statusPengajuanOptions']))],
            'jumlah' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->route($this->routeNamePrefix . 'create')
                ->withErrors($validator)
                ->withInput();
        }

        Rptka::create($validator->validated());

        return redirect()->route($this->routeNamePrefix . 'index')
            ->with('success', 'Data RPTKA berhasil ditambahkan.');
    }

    public function show(Rptka $rptka)
    {
        $routeNamePrefix = $this->routeNamePrefix;
        return view('rptka.show', compact('rptka', 'routeNamePrefix'));
    }

    public function edit(Rptka $rptka)
    {
        $options = $this->getOptions(); // lapanganUsahaKbliOptions tidak ada lagi
        $routeNamePrefix = $this->routeNamePrefix;
        return view('rptka.edit', compact('rptka', 'options', 'routeNamePrefix'));
    }

    public function update(Request $request, Rptka $rptka)
    {
        $options = $this->getOptions();
        $validator = Validator::make($request->all(), [
            'tahun' => 'required|integer|digits:4|min:2000|max:' . (date('Y') + 5),
            'bulan' => 'required|integer|min:1|max:12',
            'status_pengajuan' => ['required', 'integer', Rule::in(array_keys($options['statusPengajuanOptions']))],
            'jumlah' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->route($this->routeNamePrefix . 'edit', $rptka->id)
                ->withErrors($validator)
                ->withInput();
        }

        $rptka->update($validator->validated());

        return redirect()->route($this->routeNamePrefix . 'index')
            ->with('success', 'Data RPTKA berhasil diperbarui.');
    }

    // ... (destroy dan importExcel tetap sama, pastikan import class disesuaikan) ...
    public function destroy(Rptka $rptka)
    {
        try {
            $rptka->delete();
            return redirect()->route($this->routeNamePrefix . 'index')
                ->with('success', 'Data RPTKA berhasil dihapus.');
        } catch (Exception $e) {
            Log::error("Error deleting Rptka: {$e->getMessage()}");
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
        $content = Excel::toArray(null, $file)[0][0];

        try {
            Excel::import(new RptkaImport, $file); // Pastikan RptkaImport disesuaikan
            return redirect()->route($this->routeNamePrefix . 'index')
                ->with('success', 'Data RPTKA berhasil diimpor dari Excel.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            foreach ($failures as $failure) {
                $errorMessages[] = "Baris {$failure->row()}: " . implode(", ", $failure->errors()) . " (Nilai yang diberikan: " . implode(", ", array_values($failure->values())) . ")";
            }
            return redirect()->route($this->routeNamePrefix . 'index')
                ->with('error', 'Gagal mengimpor data karena validasi gagal.')
                ->with('import_errors', $errorMessages);
        } catch (Exception $e) {
            Log::error("Error importing  RPTKA Excel: {$e->getMessage()}");
            return redirect()->route($this->routeNamePrefix . 'index')
                ->with('error', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
        }
    }

    public function downloadTemplate(Request $request)
    {
        $filePath = 'template_import_rptka.xlsx';
        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->download($filePath);
        }
        abort(404, 'File not found.');
    }
}
