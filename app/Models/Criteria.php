<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $table = 'criterias';

    protected $fillable = [
        'kode',
        'nama_kriteria',
        'jenis',
        'bobot'
    ];

    public function subcriterias()
    {
        return $this->hasMany(Subcriteria::class);
    }
}