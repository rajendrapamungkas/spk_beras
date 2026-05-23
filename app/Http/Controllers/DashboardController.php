<?php

namespace App\Http\Controllers;

use App\Models\RiceBatch;
use App\Models\Unit;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | CARD STATISTIK
        |--------------------------------------------------------------------------
        */

        // Total stok
        $totalStok = RiceBatch::sum('quantity_koli');

        // Prioritas keluar
        $prioritas = RiceBatch::where('sisa_masa_simpan', '<=', 180)
            ->count();

        // Mendekati kadaluarsa
        $kadaluarsa = RiceBatch::where('sisa_masa_simpan', '<=', 90)
            ->count();

        // Hampir rusak
        $rusak = RiceBatch::where('aroma', 2)
            ->orWhere('butir_patah', 2)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | RANKING PRIORITAS
        |--------------------------------------------------------------------------
        */

       $ranking = RiceBatch::with([
    'riceType',
    'subStack.stackLocation.unit'
])
->orderBy('sisa_masa_simpan', 'asc')
->limit(5)
->get();

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        $notifikasi = [];

        // Batch mendekati expired
        $expiredBatches = RiceBatch::where('sisa_masa_simpan', '<=', 90)
            ->get();

        foreach ($expiredBatches as $batch) {
            $notifikasi[] =
                "Batch {$batch->lot_number} mendekati kadaluarsa";
        }

        // Aroma menurun
        $aromaBuruk = RiceBatch::where('aroma', 2)
            ->get();

        foreach ($aromaBuruk as $batch) {
            $notifikasi[] =
                "Aroma batch {$batch->lot_number} menurun";
        }
        
 $warnaBerubah = RiceBatch::where('warna', 2)
            ->get();

        foreach ($warnaBerubah as $batch) {
            $notifikasi[] =
                "Warna batch {$batch->lot_number} berubah";
        }
        

        /*
        |--------------------------------------------------------------------------
        | GRAFIK PENERIMAAN BERAS
        |--------------------------------------------------------------------------
        */

        $chart = RiceBatch::selectRaw("
                MONTH(tanggal_masuk) as bulan,
                SUM(quantity_koli) as total
            ")
            ->whereYear('tanggal_masuk', date('Y')) // filter tahun sekarang
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des'
        ];

        $chartLabels = [];
        $chartData = [];

        foreach ($chart as $item) {

            $chartLabels[] = $namaBulan[$item->bulan];

            $chartData[] = $item->total;
        }

$warehouseMap = Unit::with([
    'stackLocations.subStacks.riceBatches'
])->get();
        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('dashboard.index', compact(
            'totalStok',
            'prioritas',
            'kadaluarsa',
            'rusak',
            'ranking',
            'notifikasi',
            'chartLabels',
            'chartData',
    'warehouseMap'
        ));
     
    }
}