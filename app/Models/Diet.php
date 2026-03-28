<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diet extends Model
{
    protected $guarded = [];

    public function Type()
    {
        return $this->belongsTo(DietType::class);
    }
}
