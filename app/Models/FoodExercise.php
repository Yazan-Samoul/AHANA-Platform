<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodExercise extends Model
{
    protected $guarded = [];

    public function Exercise()
    {
        return $this->belongsTo(CourseExercise::class, 'ex_id');
    }
}
