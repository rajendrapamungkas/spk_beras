<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Transaction;
use App\Models\RiceType;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('riceType')
            ->where('transaction_type', 'OUT');

        if ($request->filled('tanggal_awal')) {
            $query->whereDate(
                'transaction_date',
                '>=',
                $request->tanggal_awal
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'transaction_date',
                '<=',
                $request->tanggal_akhir
            );
        }

        if ($request->filled('rice_type_id')) {
            $query->where(
                'rice_type_id',
                $request->rice_type_id
            );
        }

        $laporan = $query
            ->orderBy('transaction_date', 'desc')
            ->get();

        $totalDokumen = $laporan->count();

        $totalKoli = $laporan->sum('quantity');

        $jenisBeras = RiceType::all();

        return view(
            'laporan.index',
            compact(
                'laporan',
                'jenisBeras',
                'totalDokumen',
                'totalKoli'
            )
        );
    }
}