<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiceType extends Model
{
    protected $fillable = [
        'kode_beras',
        'nama_beras'
    ];

    public function batches()
    {
        return $this->hasMany(RiceBatch::class);
    }
}