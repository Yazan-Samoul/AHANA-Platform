<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Course extends Model
{
    protected $guarded = [];

    public function Details()
    {
        return $this->hasOne(CourseDatail::class, 'course_id');
    }

    public function Exercises()
    {
        return $this->hasMany(CourseExercise::class, 'course_id');
    }
    public function CustomerCourses()
    {
        return $this->hasMany(CustomerCourse::class, 'course_id');
    }

    public function Trainer()
    {
        return $this->belongsTo(Trainer::class, 'trainer_id');
    }
    public function Section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function scopeFilter(Builder $query, array $filters)
    {
        $query->when(
            $filters['section'] ?? false,
            fn($query, $sec) =>
            $query->whereHas(
                'Section',
                fn($query) =>
                $query->where('section', $sec)
            )
        );
        $query->when(
            $filters['trainer'] ?? false,
            fn($query, $name) =>
            $query->whereHas(
                'Trainer',
                fn($query) =>
                $query->where('name', $name)
            )
        );
        $query->when(
            $filters['level'] ?? false,
            fn($query, $level) =>
            $query->where('level', $level)
        );
        $query->when(
            $filters['type'] ?? false,
            fn($query, $special) =>
            $query->where('special', $special == 'special' ? 1 : 0)
        );
    }

    public function getSimilarCoursesAttribute()
    {
        $currentKeywords = json_decode($this->keywords, true);

        $similarCourses = Course::where('id', '!=', $this->id)
            ->where('section_id', $this->section_id)
            ->get()
            ->filter(function ($course) use ($currentKeywords) {
                $keywords = json_decode($course->keywords, true);
                return count(array_intersect($currentKeywords, $keywords)) >= 3;
            })
            ->take(3);

        if (count($similarCourses) == 0) {
            $similarCourses = Course::where('id', '!=', $this->id)
                ->where('section_id', $this->section_id)
                ->inRandomOrder()
                ->take(3)
                ->get();
        }
        return $similarCourses;
    }
}
