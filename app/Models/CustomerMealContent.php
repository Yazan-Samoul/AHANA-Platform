<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerMealContent extends Model
{
    protected $guarded = [];

    public function Item()
    {
        return $this->belongsTo(MealItem::class, 'item_id');
    }
}
