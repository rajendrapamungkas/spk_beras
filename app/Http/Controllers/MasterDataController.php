<?php

namespace App\Http\Controllers;

use App\Models\RiceType;
use App\Models\RiceBatch;
use App\Models\Criteria;
use App\Models\Unit;
use App\Models\StackLocation;
use App\Models\SubStack;

class MasterDataController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | JENIS BERAS
    |--------------------------------------------------------------------------
    */

    public function jenisBeras()
    {
        $jenisBeras = RiceType::all();

        return view('master.jenis_beras', compact('jenisBeras'));
    }

    /*
    |--------------------------------------------------------------------------
    | GUDANG / PERSEDIAAN
    |--------------------------------------------------------------------------
    */

    public function gudang()
    {
        $stok = RiceBatch::with([
            'riceType',
            'subStack.stackLocation.unit'
        ])->get();

        return view('master.gudang', compact('stok'));
    }

    /*
    |--------------------------------------------------------------------------
    | KRITERIA
    |--------------------------------------------------------------------------
    */

    public function kriteria()
    {
        $kriteria = Criteria::all();

        return view('master.kriteria', compact('kriteria'));
    }

    /*
    |--------------------------------------------------------------------------
    | LOKASI
    |--------------------------------------------------------------------------
    */

    public function lokasi()
    {
        $units = Unit::with([
            'stackLocations.subStacks'
        ])->get();

        return view('master.lokasi', compact('units'));
    }
}