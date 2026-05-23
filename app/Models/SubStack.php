<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StackLocation;

class SubStack extends Model
{
    protected $table = 'sub_stacks';

    protected $fillable = [
        'stack_location_id',
        'sub_code'
    ];

    public function stackLocation()
    {
        return $this->belongsTo(StackLocation::class);
    }
    public function riceBatches()
{
    return $this->hasMany(RiceBatch::class);
}
}