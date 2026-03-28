<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $fillable = ['name'];

    public function Exercises()
    {
        return $this->hasMany(FoodExercise::class, 'food_id');
    }
    public function ExercisesInfo()
    {
        return $this->belongsToMany(CourseExercise::class, 'food_exercises', 'food_id', 'ex_id');
    }
}
