<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'rice_batch_id',
        'quantity_out',
        'saw_score',
        'ranking',
        'saw_result_id'
    ];

    public function transaction()
{
    return $this->belongsTo(
        Transaction::class,
        'transaction_id'
    );
}

    public function riceBatch()
{
    return $this->belongsTo(
        RiceBatch::class,
        'rice_batch_id'
    );
}

    public function sawResult()
    {
        return $this->belongsTo(SawResult::class);
    }
}