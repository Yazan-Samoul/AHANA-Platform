<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealItem extends Model
{
    protected $guarded = [];

    public function Scales()
    {
        return $this->hasMany(MealItemScale::class, 'item_id');
    }
}
