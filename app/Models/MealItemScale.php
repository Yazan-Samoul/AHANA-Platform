<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealItemScale extends Model
{
    protected $guarded = [];

    public function Scale()
    {
        return $this->belongsTo(Scale::class, 'scale_id');
    }
}
