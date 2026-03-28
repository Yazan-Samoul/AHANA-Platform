<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseExercise extends Model
{
    protected $guarded = [];

    public function Course()
    {
        return $this->belongsTo(Course::class);
    }
}
