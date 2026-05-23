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

        // Filter tanggal awal
        if ($request->filled('tanggal_awal')) {
            $query->whereDate(
                'transaction_date',
                '>=',
                $request->tanggal_awal
            );
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'transaction_date',
                '<=',
                $request->tanggal_akhir
            );
        }

        // Filter jenis beras
        if ($request->filled('rice_type')) {
            $query->where(
                'rice_type_id',
                $request->rice_type
            );
        }

        $transaksi = $query
            ->orderBy('transaction_date', 'desc')
            ->get();

        $jenisBeras = RiceType::all();

        $totalDokumen = $transaksi->count();

        $totalQty = $transaksi->sum('quantity');

        $jumlahJenis = $transaksi
            ->pluck('rice_type_id')
            ->unique()
            ->count();

        return view(
            'laporan.index',
            compact(
                'transaksi',
                'jenisBeras',
                'totalDokumen',
                'totalQty',
                'jumlahJenis'
            )
        );
    }
    public function detail($id)
{
    $transaksi = Transaction::with([
        'riceType',
        'details.riceBatch.subStack.stackLocation.unit'
    ])->findOrFail($id);

    return view(
        'laporan.detail',
        compact('transaksi')
    );
}
}