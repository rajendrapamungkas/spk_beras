<?php

namespace App\Http\Controllers;

use App\Models\RiceBatch;
use Illuminate\Http\Request;

class RiceBatchController extends Controller
{
    // Menampilkan semua data
    public function index(Request $request)
    {
        $search = $request->search;

        if ($search) {
            $rice_batches = RiceBatch::where('lot_number', 'LIKE', "%$search%")->get();
        } else {
            $rice_batches = RiceBatch::all();
        }

        return view('rice.index', compact('rice_batches', 'search'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('rice.create');
    }

    // Menyimpan data baru
   public function store(Request $request)
{
    RiceBatch::create([

        // RELASI
        'rice_type_id' => $request->rice_type_id,
        'sub_stack_id' => $request->sub_stack_id,

        // DATA UTAMA
        'lot_number' => $request->lot_number,
        'tanggal_masuk' => $request->tanggal_masuk,
        'expired_date' => $request->expired_date,
        'quantity_koli' => $request->quantity_koli,

        // OTOMATIS HITUNG
        'lama_simpan' => now()->diffInDays($request->tanggal_masuk),

        'sisa_masa_simpan' =>
            now()->diffInDays($request->expired_date, false),

        // KUALITAS
        'aroma' => $request->aroma,
        'warna' => $request->warna,
        'butir_patah' => $request->butir_patah,

    ]);

    return redirect('/gudang')
        ->with('success', 'Data penerimaan beras berhasil ditambahkan');
}

    // Menampilkan form edit
    public function edit($id)
    {
        $rice = RiceBatch::findOrFail($id);

        return view('rice.edit', compact('rice'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $rice = RiceBatch::findOrFail($id);

        $rice->update([
            'lot_number' => $request->lot_number,
            'tanggal_masuk' => $request->tanggal_masuk,
            'expired_date' => $request->expired_date,
            'quantity_koli' => $request->quantity_koli,
            'lama_simpan' => $request->lama_simpan,
            'sisa_masa_simpan' => $request->sisa_masa_simpan,
            'warna' => $request->warna,
            'aroma' => $request->aroma,
            'butir_patah' => $request->butir_patah,
        ]);

        return redirect('/update')->with('success', 'Data berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        $rice = RiceBatch::findOrFail($id);

        $rice->delete();

        return redirect('/rice')->with('success', 'Data berhasil dihapus');
    }
}