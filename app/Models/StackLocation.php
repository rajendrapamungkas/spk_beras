<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Unit;

class StackLocation extends Model
{
    protected $table = 'stack_locations';

    protected $fillable = [
        'unit_id',
        'stack_code'
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    public function subStacks()
{
    return $this->hasMany(SubStack::class);
}
}