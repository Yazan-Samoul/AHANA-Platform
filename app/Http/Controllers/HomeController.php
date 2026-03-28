<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Course;
use App\Models\Section;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $popularCourse = Course::with(['Trainer', 'Trainer.Section'])->withCount([
            'CustomerCourses as course_count' => function ($query) {
                $query->where('created_at', '>=', Carbon::now()->subDays(60));
            }
        ])
            ->orderByRaw('(course_count) DESC')
            ->limit(6)
            ->get();
        if (count($popularCourse) == 0) $popularCourse = Course::with(['Trainer', 'Trainer.Section'])->latest()->take(6)->get();
        $latestArticles = Article::latest()->take(4)->get();
        return view('main.index', compact('popularCourse', 'latestArticles'));
    }

    public function articles(Request $request)
    {
        if ($request->Section) {
            $section = Section::with('Articles')->whereSection($request->Section)->first();
            $articles = $section->Articles;
        } else {
            $articles = Article::all();
        }

        $latestArticles = Article::latest()->take(3)->get();
        return view('main.articles', compact('articles', 'latestArticles'));
    }
    public function article($name)
    {
        $article = Article::where('title', $name)->first();
        if (!$article)
            return back()->with('error', 'Article not avaliable...');

        $latestArticles = Article::latest()->take(3)->get();
        return view('main.article', compact('article', 'latestArticles'));
    }
}
