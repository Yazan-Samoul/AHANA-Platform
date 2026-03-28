<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerMeal extends Model
{
    protected $guarded = [];

    public function Content()
    {
        return $this->hasMany(CustomerMealContent::class, 'meal_id');
    }
}
