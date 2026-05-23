<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcriteria extends Model
{
    protected $table = 'subcriterias';

    protected $fillable = [
        'criteria_id',
        'nama_subkriteria',
        'nilai'
    ];

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}