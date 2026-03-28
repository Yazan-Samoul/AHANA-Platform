<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::get();
        return view('admin.courses.courses', compact('courses'));
    }
    public function create_course()
    {
        return view('admin.courses.create');
    }

    public function store_course(Request $request)
    {
        DB::beginTransaction();
        $cover = $request->file('cover');
        $coverName = \Str::random(20) . '.' . $cover->getClientOriginalExtension();

        $course = Course::create([
            'section_id' => $request->section_id,
            'name' => $request->name,
            'level' => $request->level,
            'days_per_week' => $request->days_per_week,
            'desc' => $request->desc,
            'price' => $request->price,
            'keywords' => json_encode($request->keywords),
            'trainer_id' => $request->trainer_id,
            'special' => $request->special ?? 0,
            'cover' => $coverName,
        ]);

        $img2Name = null;
        if ($request->file('img2')) {
            $img2 = $request->file('img2');
            $img2Name = \Str::random(20) . '.' . $img2->getClientOriginalExtension();
            $img2->storeAs('courses/' . $course->id, $img2Name, 'public');
        }

        $course->Details()->create([
            'text1' => $request->text1,
            'text2' => $request->text2,
            'features' => $request->features,
            'img' => $img2Name,
        ]);

        for ($i = 0; $i < count($request->ex_title); $i++) {

            $ex_img1Name = null;
            if ($request->ex_img1[$i]) {
                $ex_img1 = $request->ex_img1[$i];
                $ex_img1Name = \Str::random(20) . '.' . $ex_img1->getClientOriginalExtension();
                $ex_img1->storeAs('courses/' . $course->id, $ex_img1Name, 'public');
            }
            $ex_img2Name = null;
            if ($request->ex_img2[$i] ?? false) {
                $ex_img2 = $request->ex_img2[$i];
                $ex_img2Name = \Str::random(20) . '.' . $ex_img2->getClientOriginalExtension();
                $ex_img2->storeAs('courses/' . $course->id, $ex_img2Name, 'public');
            }
            $ex_musicName = null;
            if ($request->ex_music[$i] ?? false) {
                $ex_music = $request->ex_music[$i];
                $ex_musicName = \Str::random(20) . '.' . $ex_music->getClientOriginalExtension();
                $ex_music->storeAs('courses/' . $course->id, $ex_musicName, 'public');
            }

            $course->Exercises()->create([
                'title' => $request->ex_title[$i],
                'desc' => $request->ex_desc[$i],
                'details' => $request->ex_details[$i],
                'rounds' => $request->rounds[$i],
                'round_duration' => $request->round_duration[$i],
                'rest_duration' => $request->rest_duration[$i],
                'img1' => $ex_img1Name,
                'img2' => $ex_img2Name,
                'music' => $ex_musicName,
            ]);
        }

        $cover->storeAs('courses/' . $course->id, $coverName, 'public');
        DB::commit();

        return response()->json([
            'message' => 'done',
        ], 200);
    }

    public function edit_course(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $course->update([
            'keywords' => json_encode($request->keywords),
        ]);
        return back()->with('success', 'Updated Success');
    }
    public function delete_course($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        $dir = public_path('attachment/courses/' . $course->id);
        if (File::exists($dir)) {
            File::cleanDirectory($dir);
        }
        return back()->with('success', 'Deleted Success');
    }
}
