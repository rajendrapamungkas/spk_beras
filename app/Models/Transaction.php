<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_number',
        'transaction_type',
        'rice_type_id',
        'quantity',
        'transaction_date',
        'description'
    ];

    public function riceType()
{
    return $this->belongsTo(
        RiceType::class,
        'rice_type_id'
    );
}

public function details()
{
    return $this->hasMany(
        TransactionDetail::class,
        'transaction_id'
    );
}
}