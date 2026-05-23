<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SawResult extends Model
{
    protected $table = 'saw_results';

    protected $fillable = [
        'rice_batch_id',
        'nilai_preferensi',
        'ranking'
    ];

    public function riceBatch()
    {
        return $this->belongsTo(
            RiceBatch::class,
            'rice_batch_id'
        );
    }
    public function transactionDetails()
{
    return $this->hasMany(TransactionDetail::class);
}
}