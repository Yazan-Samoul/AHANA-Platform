<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CustomerCourse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with(['Trainer', 'Trainer.Section'])->filter($request->all())->simplePaginate(6);

        $popularCourse = Course::with(['Trainer', 'Trainer.Section'])->withCount([
            'CustomerCourses as course_count' => function ($query) {
                $query->where('created_at', '>=', Carbon::now()->subDays(60));
            }
        ])
            ->orderByRaw('(course_count) DESC')
            ->limit(6)
            ->get();
        if (count($popularCourse) == 0) $popularCourse = Course::with(['Trainer', 'Trainer.Section'])->latest()->take(6)->get();

        return view('main.courses', compact('courses', 'popularCourse'));
    }

    public function course($id)
    {
        $course = Course::with(['Trainer', 'Trainer.Section'])->findOrFail($id);

        return view('main.course_details', compact('course'));
    }
    public function exercises($id, $e_id = null)
    {
        CustomerCourse::firstOrCreate([
            'cus_id' => Auth::id(),
            'course_id' => $id,
        ]);
        $course = Course::with('Exercises')->findOrFail($id);

        if ($e_id) {
            $exercise = $course->Exercises->where('id', $e_id)->first();
            if (!$exercise) abort(404);
        } else {
            $exercise = $course->Exercises->first();
        }
        $data['nextEx'] = $course->Exercises()->orderBy('id')->where('id', '>', $exercise->id)->pluck('id')->first();
        $data['prevEx'] = $course->Exercises()->orderByDesc('id')->where('id', '<', $exercise->id)->pluck('id')->first();
        return view('main.exercises', compact('course', 'exercise'), $data);
    }
}
