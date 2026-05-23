<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Criteria;
use App\Models\RiceBatch;
use App\Models\RiceType;
use App\Models\Unit;
use App\Models\SawResult;

class SpkController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN AHP
    |--------------------------------------------------------------------------
    */

    public function ahp()
    {
        $kriteria = Criteria::all();

        return view('spk.ahp', compact(
            'kriteria'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG & SIMPAN BOBOT
    |--------------------------------------------------------------------------
    */

    public function calculate(Request $request)
    {
        $matrix = $request->matrix;

        $kriteria = Criteria::all();

        $jumlahKriteria = count($kriteria);

        /*
        |--------------------------------------------------------------------------
        | HITUNG TOTAL KOLOM
        |--------------------------------------------------------------------------
        */

        $totalKolom = [];

        foreach ($kriteria as $kolom) {

            $total = 0;

            foreach ($kriteria as $baris) {

                $total += $matrix[$baris->id][$kolom->id];
            }

            $totalKolom[$kolom->id] = $total;
        }

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI MATRIX
        |--------------------------------------------------------------------------
        */

        $normalisasi = [];

        foreach ($kriteria as $baris) {

            $jumlahBaris = 0;

            foreach ($kriteria as $kolom) {

                $nilai =
                    $matrix[$baris->id][$kolom->id]
                    /
                    $totalKolom[$kolom->id];

                $normalisasi[$baris->id][$kolom->id] = $nilai;

                $jumlahBaris += $nilai;
            }

            /*
            |--------------------------------------------------------------------------
            | HITUNG PRIORITY VECTOR / BOBOT
            |--------------------------------------------------------------------------
            */

            $bobot = $jumlahBaris / $jumlahKriteria;

            Criteria::where('id', $baris->id)
                ->update([
                    'bobot' => $bobot
                ]);
        }

        return redirect('/ahp')
            ->with(
                'success',
                'Bobot AHP berhasil dihitung'
            );
    }

      /*
    |--------------------------------------------------------------------------
    | HALAMAN SAW
    |--------------------------------------------------------------------------
    */

    public function saw(Request $request)
    {
        $query = RiceBatch::with([
            'riceType',
            'subStack.stackLocation.unit'
        ]);

        if ($request->filled('rice_type')) {
            $query->where(
                'rice_type_id',
                $request->rice_type
            );
        }

        if ($request->filled('tahun')) {
            $query->whereYear(
                'tanggal_masuk',
                $request->tahun
            );
        }

        if ($request->filled('unit')) {

            $query->whereHas(
                'subStack.stackLocation.unit',
                function ($q) use ($request) {

                    $q->where(
                        'id',
                        $request->unit
                    );
                }
            );
        }

        $alternatif = $query->get();

        $kriteria = Criteria::orderBy('kode')->get();

        $maxLama = RiceBatch::max('lama_simpan');
        $minSisa = RiceBatch::min('sisa_masa_simpan');
        $maxWarna = RiceBatch::max('warna');
        $maxAroma = RiceBatch::max('aroma');
        $maxPatah = RiceBatch::max('butir_patah');

        $hasil = [];

        foreach ($alternatif as $item) {

            $n1 = $item->lama_simpan / $maxLama;

            $n2 = $minSisa /
                max($item->sisa_masa_simpan, 1);

            $n3 = $item->warna / $maxWarna;

            $n4 = $item->aroma / $maxAroma;

            $n5 = $item->butir_patah / $maxPatah;

            $nilai =
                ($n1 * $kriteria[0]->bobot) +
                ($n2 * $kriteria[1]->bobot) +
                ($n3 * $kriteria[2]->bobot) +
                ($n4 * $kriteria[3]->bobot) +
                ($n5 * $kriteria[4]->bobot);

            $hasil[] = [
                'batch' => $item,
                'nilai' => $nilai
            ];
        }

        usort($hasil, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        SawResult::truncate();

        foreach ($hasil as $index => $item) {

            SawResult::create([
                'rice_batch_id' => $item['batch']->id,
                'nilai_preferensi' => $item['nilai'],
                'ranking' => $index + 1
            ]);
        }

        $jenisBeras = RiceType::all();
        $units = Unit::all();

        return view(
            'spk.saw',
            compact(
                'hasil',
                'jenisBeras',
                'units'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT SPK
    |--------------------------------------------------------------------------
    */

    public function riwayat()
    {
        $riwayat = SawResult::with([
            'riceBatch.riceType',
            'riceBatch.subStack.stackLocation.unit'
        ])
        ->orderBy('ranking')
        ->get();

        return view(
            'spk.riwayat',
            compact('riwayat')
        );
    }
}