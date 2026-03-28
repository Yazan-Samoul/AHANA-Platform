<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSpecialCourse extends Model
{
    protected $guarded = [];

    public function Course()
    {
        return $this->belongsTo(CourseExercise::class, 'ex_id');
    }
    public function Trainer()
    {
        return $this->belongsTo(Trainer::class);
    }
}
