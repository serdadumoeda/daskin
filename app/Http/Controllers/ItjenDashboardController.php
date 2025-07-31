<?php

namespace App\Http\Controllers;

use App\Models\ChartNote;
use Illuminate\Http\Request;
// Pastikan namespace dan nama model sudah benar
use App\Models\ProgressTemuanBpk;
use App\Models\ProgressTemuanInternal;
use DateTime;
use Illuminate\Support\Facades\DB;
// Carbon tidak digunakan secara langsung, bisa dihapus jika tidak ada penggunaan lain

class ItjenDashboardController extends Controller
{
    public $months;
    // Fungsi helper untuk menghitung kumulatif jumlah
    public $lastMonths;
    public $monthFilter;
    public $isMonthFilter;
    public function __construct() {
        $this->isMonthFilter = true;
        $this->months =  ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $this->lastMonths = array_slice($this->months, 0, intval(date('m')) - 1);

    }

    // Fungsi helper untuk menghitung kumulatif jumlah
    private function calculateCumulativeSum(array $data): array
    {
        $cumulative = [];
        $sum = 0;
        foreach ($data as $value) {
            $sum += is_numeric($value) ? $value : 0;
            $cumulative[] = $sum;
        }
        return $cumulative;
    }

    // Fungsi helper untuk menghitung persentase penyelesaian kumulatif
    private function calculateCumulativePercentage(array $cumulativeTl, array $cumulativeTemuan): array
    {
        $percentage = [];
        for ($i = 0; $i < count($cumulativeTemuan); $i++) {
            if ($cumulativeTemuan[$i] > 0) {
                $percentage[] = round(($cumulativeTl[$i] / $cumulativeTemuan[$i]) * 100, 2);
            } else {
                $percentage[] = 0; // Jika tidak ada temuan, persentase 0 atau bisa juga 100 jika TL juga 0
            }
        }
        return $percentage;
    }

    // Fungsi helper generik untuk mengambil data bulanan (SUM)
    private function getMonthlyData($model, string $yearColumn, string $monthColumn, array $valueColumns, string $selectedYear, ?string $selectedMonth)
    {
        $query = $model::query()->where($yearColumn, $selectedYear);

        if ($selectedMonth) {
            $query->where($monthColumn, $selectedMonth);
            $data = [];
            foreach($valueColumns as $alias => $valueColumnName) {
                $data[$alias] = [(int)$query->sum($valueColumnName)];
            }
            return $data;
        } else {
            $selects = [$monthColumn];
            foreach($valueColumns as $alias => $valueColumnName) {
                $selects[] = DB::raw("SUM({$valueColumnName}) as {$alias}");
            }

            $monthlyDataGrouped = $query->select($selects)
                ->groupBy($monthColumn)
                ->orderBy($monthColumn, 'asc')
                ->get()
                ->keyBy($monthColumn);

            $result = [];
            $lastMonths = intval(date('m')) - 1;

            foreach($valueColumns as $alias => $valueColumnName) {
                $monthlyValues = [];
                for ($m = 1; $m <= 12; $m++) {
                    if($this->isMonthFilter){
                        if($m != $this->monthFilter){
                            continue;
                        }
                    }elseif($m > $lastMonths){
                        continue;
                    }
                    $monthlyValues[] = (int)($monthlyDataGrouped->get($m)->$alias ?? 0);
                }

                $result[$alias] = $monthlyValues;
            }
            return $result;
        }
    }

    public function index(Request $request)
    {
        $monthNow = date('m') - 1;
        $currentYear = date('Y');
        $selectedYear = $request->input('tahun', $currentYear);
        $selectedMonthInput = $request->get('bulan');
        // $selectedMonth = !empty($selectedMonthInput) ? (int)$selectedMonthInput : null;

        $selectedMonth = !empty($selectedMonthInput) ? (int)$selectedMonthInput : $monthNow;
        $monthNow = !empty($selectedMonthInput) ? (int)$selectedMonthInput : $monthNow;
        $this->monthFilter = $selectedMonth;
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $lastMonths = array_slice($months, 0, intval(date('m')) - 1);
        $yearNow = date('Y');
        // $chartLabels = $selectedMonth ? [$months[$selectedMonth - 1]] : $lastMonths;
        $chartLabels = $selectedMonth ? [$months[$selectedMonth - 1]] : $months;

        $this->isMonthFilter = false;

        if($selectedMonth && $selectedYear == $yearNow){
            $this->isMonthFilter = true;
            $chartLabels = $selectedMonth ? [$months[$selectedMonth - 1]] : $lastMonths;
        }elseif($selectedMonth && $selectedYear != $yearNow){
            $this->isMonthFilter = true;
            $chartLabels = $selectedMonth ? [$months[$selectedMonth - 1]] : $months;
        }elseif($selectedYear != $yearNow){
            $chartLabels = $selectedMonth ? [$months[$selectedMonth - 1]] : $months;
        }

        // --- Data untuk Kartu Ringkasan ---
        $queryBpk = ProgressTemuanBpk::query()
            ->when($selectedYear, fn($q) => $q->where('tahun', $selectedYear))
            ->when($selectedMonth, fn($q) => $q->where('bulan', $selectedMonth));

        $summaryBpk = (clone $queryBpk)->select(
                DB::raw('COALESCE(SUM(rekomendasi_administratif),0) as total_temuan_admin_kasus'),
                DB::raw('COALESCE(SUM(rekomendasi_administratif_tl),0) as total_tl_admin_kasus')
            )->first();
        $persentaseSelesaiBpkAdmin = ($summaryBpk->total_temuan_admin_kasus > 0) ? round(($summaryBpk->total_tl_admin_kasus / $summaryBpk->total_temuan_admin_kasus) * 100, 2) : 0;

        $queryInternal = ProgressTemuanInternal::query()
            ->when($selectedYear, fn($q) => $q->where('tahun', $selectedYear))
            ->when($selectedMonth, fn($q) => $q->where('bulan', $selectedMonth));

       $summaryInternal = (clone $queryInternal)->select(
                DB::raw('COALESCE((SUM(rekomendasi_administratif) + SUM(rekomendasi_keuangan)),0) as total_temuan_admin_kasus'),
                DB::raw('COALESCE((SUM(rekomendasi_administratif_tl) + SUM(rekomendasi_keuangan_tl)) ,0) as total_tl_admin_kasus')
            )->first();
        $persentaseSelesaiInternalAdmin = ($summaryInternal->total_temuan_admin_kasus > 0) ? round(($summaryInternal->total_tl_admin_kasus / $summaryInternal->total_temuan_admin_kasus) * 100, 2) : 0;

        // --- Logika Chart ---
        // $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        // $chartLabels = $selectedMonth ? [$months[(int)$selectedMonth - 1]] : $months;

        // Data untuk Chart Temuan BPK
        $bpkValueColumns = [
            'temuan_admin_kasus' => 'rekomendasi_administratif',
            'tl_admin_kasus' => 'rekomendasi_administratif_tl',
        ];
        $bpkChartMonthlyData = $this->getMonthlyData(new ProgressTemuanBpk, 'tahun', 'bulan', $bpkValueColumns, $selectedYear, $selectedMonth);

        $bpkData = [
            'labels' => $chartLabels,
            'temuan_admin_kasus' => $bpkChartMonthlyData['temuan_admin_kasus'],
            'tl_admin_kasus' => $bpkChartMonthlyData['tl_admin_kasus'],
        ];
        $kumulatifTemuanBpk = $this->calculateCumulativeSum($bpkData['temuan_admin_kasus']);
        $kumulatifTlBpk = $this->calculateCumulativeSum($bpkData['tl_admin_kasus']);
        $bpkData['persentase_kumulatif'] = $this->calculateCumulativePercentage($kumulatifTlBpk, $kumulatifTemuanBpk);


        // Data untuk Chart Temuan Internal
        $internalValueColumns = [
            'temuan_admin_kasus' => 'rekomendasi_administratif',
            'tl_admin_kasus' => 'rekomendasi_administratif_tl',
            'rekomendasi_keuangan' => 'rekomendasi_keuangan',
            'rekomendasi_keuangan_tl' => 'rekomendasi_keuangan_tl',
        ];
        $internalChartMonthlyData = $this->getMonthlyData(new ProgressTemuanInternal, 'tahun', 'bulan', $internalValueColumns, $selectedYear, $selectedMonth);

        $internalData = [
            'labels' => $chartLabels,
            'temuan_admin_kasus' => $internalChartMonthlyData['temuan_admin_kasus'],
            'tl_admin_kasus' => $internalChartMonthlyData['tl_admin_kasus'],
        ];


        $temuanAdminKasus = array_map(function($a, $b) {
            return $a + $b;
        }, $internalChartMonthlyData['temuan_admin_kasus'], $internalChartMonthlyData['rekomendasi_keuangan']);

        $temuanAdminKasusTl = array_map(function($a, $b) {
            return $a + $b;
        }, $internalChartMonthlyData['tl_admin_kasus'], $internalChartMonthlyData['rekomendasi_keuangan_tl']);

        // $internalData_ = [
        //     'labels' => $chartLabels,
        //     'temuan_admin_kasus' => $internalChartMonthlyData['temuan_admin_kasus'],
        //     'tl_admin_kasus' => $internalChartMonthlyData['tl_admin_kasus'],
        // ];

        $internalData_ = [
            'labels' => $chartLabels,
            'temuan_admin_kasus' => $temuanAdminKasus,
            'tl_admin_kasus' => $temuanAdminKasusTl,
        ];


        $kumulatifTemuanInternal = $this->calculateCumulativeSum($internalData['temuan_admin_kasus']);
        $kumulatifTlInternal = $this->calculateCumulativeSum($internalData['tl_admin_kasus']);
        $internalData['persentase_kumulatif'] = $this->calculateCumulativePercentage($kumulatifTlInternal, $kumulatifTemuanInternal);


        // Ambil tahun yang tersedia untuk filter
        $availableYears = ProgressTemuanBpk::select('tahun')->distinct()
                            ->union(ProgressTemuanInternal::select('tahun')->distinct())
                            ->orderBy('tahun', 'desc')->pluck('tahun');

        if ($availableYears->isEmpty() && !$availableYears->contains($currentYear)) {
            $availableYears->push($currentYear);
            $availableYears = $availableYears->sortDesc()->values();
        }
        $monthsForFilter = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        if($selectedYear == $yearNow){
            $lastMonths = array_slice($monthsForFilter, 0, intval(date('m')) - 1);
            $monthsForFilter = $lastMonths;
        }

        $keteranganBpk = ProgressTemuanBpk::whereNotNull('keterangan')->orderBy('bulan', 'asc')->get(['bulan', 'keterangan'])->map(function ($item) {
                                        $item->bulan_name = DateTime::createFromFormat('!m', $item->bulan)->format('F');
                                        return $item;
                                        });
        $keteranganInternal = ProgressTemuanInternal::whereNotNull('keterangan')->orderBy('bulan', 'asc')->get(['bulan', 'keterangan'])->map(function ($item) {
                                        $item->bulan_name = DateTime::createFromFormat('!m', $item->bulan)->format('F');
                                        return $item;
                                        });

        $itjenInternalChartNote = ChartNote::where('chart_name', 'itjen-internal-note')->first();
        $viewData = compact(
            'summaryBpk', 'persentaseSelesaiBpkAdmin',
            'summaryInternal', 'persentaseSelesaiInternalAdmin',
            'availableYears', 'selectedYear', 'selectedMonth',
            'monthsForFilter', 'keteranganBpk', 'keteranganInternal',
            'monthNow', 'itjenInternalChartNote'
        );

        // Menggabungkan semua data chart untuk dikirim ke view
        $allChartData = [
            'bpk' => $bpkData,
            'internal' => $internalData,
        ];

        return view('dashboards.itjen', array_merge($viewData, ['allChartData' => $allChartData]));
    }
}
