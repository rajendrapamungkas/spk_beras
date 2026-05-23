<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\RiceBatch;
use App\Models\RiceType;
use App\Models\Unit;
use App\Models\SubStack;

use App\Models\SawResult;
use App\Models\Transaction;
use App\Models\TransactionDetail;

class TransactionController extends Controller
{
     public function penerimaan()
    {
        // Ambil data jenis beras
        $jenisBeras = RiceType::all();

        // Ambil data unit gudang
        $units = Unit::all();

        // Ambil data lokasi tumpukan
        $subStacks = SubStack::with('stackLocation')
            ->get();

        return view('transaction.penerimaan', compact(
            'jenisBeras',
            'units',
            'subStacks'
        ));
    }


    public function update(Request $request)
    {
      $search = $request->search;

        if ($search) {
            $rice_batches = RiceBatch::where('lot_number', 'LIKE', "%$search%")->get();
        } else {
            $rice_batches = RiceBatch::all();
        }

        return view('transaction.update', compact('rice_batches', 'search'));   
    }

    public function pengeluaran()
    {
           $jenisBeras = RiceType::all();

    return view(
        'transaction.pengeluaran',
        compact('jenisBeras')
    );
    }
    public function rekomendasi(Request $request)
{
    $request->validate([
        'transaction_number' => 'required',
        'rice_type_id'       => 'required',
        'quantity'           => 'required|numeric|min:1'
    ]);

    $targetQty = $request->quantity;

    /*
    |--------------------------------------------------------------------------
    | Ambil ranking SAW
    |--------------------------------------------------------------------------
    */

    $ranking = SawResult::with([
        'riceBatch.riceType',
        'riceBatch.subStack.stackLocation.unit'
    ])
    ->whereHas('riceBatch', function($q) use ($request){

        $q->where(
            'rice_type_id',
            $request->rice_type_id
        );

    })
    ->orderBy('ranking')
    ->get();

    /*
    |--------------------------------------------------------------------------
    | Susun rekomendasi LOT
    |--------------------------------------------------------------------------
    */

    $saran = [];

    $total = 0;

    foreach($ranking as $item)
    {
        if($total >= $targetQty)
        {
            break;
        }

        $batch = $item->riceBatch;

        if(!$batch)
        {
            continue;
        }

        $stokTersedia = $batch->quantity_koli;

        if($stokTersedia <= 0)
        {
            continue;
        }

        $ambil = min(
            $stokTersedia,
            $targetQty - $total
        );

        $saran[] = [

            'ranking' => $item->ranking,

            'saw' => $item->nilai_preferensi,

            'batch' => $batch,

            'ambil' => $ambil,

            'saw_result_id' => $item->id
        ];

        $total += $ambil;
    }

    /*
    |--------------------------------------------------------------------------
    | Jika stok tidak cukup
    |--------------------------------------------------------------------------
    */

    if($total < $targetQty)
    {
        return back()->with(
            'error',
            'Stok tidak mencukupi.'
        );
    }

    $jenisBeras = RiceType::all();

    return view(
        'transaction.pengeluaran',
        [
            'jenisBeras' => $jenisBeras,
            'saran'      => $saran,
            'form'       => $request->all()
        ]
    );
}
public function simpan(Request $request)
{
    DB::beginTransaction();

    try {

        /*
        |--------------------------------------------------------------------------
        | HEADER TRANSAKSI
        |--------------------------------------------------------------------------
        */

        $transaction = Transaction::create([

            'transaction_number'
                => $request->transaction_number,

            'transaction_type'
                => 'OUT',

            'rice_type_id'
                => $request->rice_type_id,

            'quantity'
                => $request->quantity,

            'transaction_date'
                => now(),

            'description'
                => $request->description

        ]);

        /*
        |--------------------------------------------------------------------------
        | DETAIL LOT
        |--------------------------------------------------------------------------
        */

        foreach($request->batch_id as $index => $batchId)
        {
            $qtyOut =
                $request->qty_out[$index]?? 0;

            if($qtyOut <= 0)
            {
                continue;
            }

            TransactionDetail::create([

                'transaction_id'
                    => $transaction->id,

                'rice_batch_id'
                    => $batchId,

                'quantity_out'
                    => $qtyOut,

                'saw_score'
                    => $request->saw_score[$index],

                'ranking'
                    => $request->ranking[$index],

                

            ]);

            /*
            |--------------------------------------------------------------------------
            | KURANGI STOK
            |--------------------------------------------------------------------------
            */

            $batch = RiceBatch::find($batchId);

            if($batch)
            {
                $batch->quantity_koli =
                    $batch->quantity_koli - $qtyOut;

                if($batch->quantity_koli < 0)
                {
                    $batch->quantity_koli = 0;
                }

                $batch->save();
            }
        }

        DB::commit();

        return redirect('/pengeluaran')
            ->with(
                'success',
                'Pengeluaran berhasil disimpan'
            );

    } catch(\Exception $e) {

        DB::rollBack();

        return back()
            ->with(
                'error',
                $e->getMessage()
            );
    }
}
}