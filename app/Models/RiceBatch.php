<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\RiceType;
use App\Models\SubStack;

class RiceBatch extends Model
{
    protected $table = 'rice_batches';

    protected $fillable = [
        'rice_type_id',
        'sub_stack_id',
        'lot_number',
        'tanggal_masuk',
        'expired_date',
        'quantity_koli',
        'lama_simpan',
        'sisa_masa_simpan',
        'warna',
        'aroma',
        'butir_patah'
    ];

    // Relasi jenis beras
    public function riceType()
    {
        return $this->belongsTo(RiceType::class);
    }

    // Relasi sub stack
    public function subStack()
    {
        return $this->belongsTo(SubStack::class);
    }

    public function sawResult()
{
    return $this->hasOne(SawResult::class);
}
public function transactionDetails()
{
    return $this->hasMany(TransactionDetail::class);
}
}