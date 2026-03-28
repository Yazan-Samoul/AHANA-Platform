<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Keyword;
use App\Models\Section;
use App\Models\Survey;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class MainController extends Controller
{
    public function index()
    {
        $data['trainers'] = Trainer::with('Section')->get();
        $data['sections'] = Section::all();
        return view('admin.index', $data);
    }

    public function addTrainer(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:trainers,email',
            'name' => 'required|string|max:255',
            'img' => 'required|image',
        ]);

        $img = $request->file('img');
        $imgName = \Str::random(20) . '.' . $img->getClientOriginalExtension();
        $img->storeAs('trainers', $imgName, 'public');

        Trainer::create([
            'name' => $request->name,
            'desc' => $request->desc,
            'password' => Hash::make($request->password),
            'email' => $request->email,
            'img' => $imgName,
            'section_id' => $request->section_id,
        ]);
        return back()->with('success', 'Added Success');
    }

    public function deleteTrainer($id)
    {
        $trainer = Trainer::findOrFail($id);
        $trainer->delete();
        $imagePath = public_path('attachment/trainers/' . $trainer->img);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
        return back()->with('success', 'Deleted Success');
    }

    public function addSection(Request $request)
    {
        $request->validate([
            'sec_name' => 'required|string|unique:sections,section',
        ]);

        Section::create([
            'section' => $request->sec_name,
        ]);
        return back()->with('success', 'Added Success');
    }

    public function editSection(Request $request, $id)
    {
        $request->validate([
            'sec_name' => 'required|string|unique:sections,section,' . $id,
        ]);
        $sec = Section::findOrFail($id);
        $sec->update([
            'section' => $request->sec_name,
        ]);
        return back()->with('success', 'Edited Success');
    }
    public function deleteSection($id)
    {
        Section::findOrFail($id)->delete();
        return back()->with('success', 'Deleted Success');
    }

    public function articles()
    {
        $articles = Article::all();
        return view('admin.articles', compact('articles'));
    }
    public function addarticle(Request $request)
    {
        $img = $request->file('img');
        $imgName = \Str::random(20) . '.' . $img->getClientOriginalExtension();
        $img->storeAs('articles', $imgName, 'public');

        $article = Article::create([
            'title' => $request->title,
            'section_id' => $request->section_id,
            'desc' => $request->desc,
            'text1' => $request->text1,
            'text2' => $request->text2,
            'text3' => $request->text3,
            'img' => $imgName,
            'trainer_id' => Auth::id(),
        ]);

        foreach ($request->images as $key => $value) {
            $img = $value;
            $imgName = \Str::random(20) . '.' . $img->getClientOriginalExtension();
            $img->storeAs('articles', $imgName, 'public');

            $article->Images()->create([
                'img' => $imgName,
            ]);
        }
        return back()->with('success', 'Added Success');
    }

    public function deletearticle(Request $request)
    {
        $article = Article::findOrFail($request->id);
        $imagePath = public_path('attachment/articles/' . $article->img);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
        foreach ($article->Images as $key => $value) {
            $imagePath = public_path('attachment/articles/' . $value->img);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }
        $article->delete();
        return back()->with('success', 'Deleted Success');
    }

    public function surveys()
    {
        $questions = Survey::all();
        return view('admin.surveys', compact('questions'));
    }
    public function addKeyword(Request $request)
    {
        Keyword::create([
            'key' => $request->key,
        ]);
        return back()->with('success', 'Added Success');
    }
    public function addQs(Request $request)
    {
        $qs = Survey::create([
            'question' => $request->question,
            'name' => $request->name,
            'answers' => json_encode($request->answers),
        ]);
        return back()->with('success', 'Added Success');
    }
    public function deleteQs($id)
    {
        Survey::findOrFail($id)->delete();
        return back()->with('success', 'Deleted Success');
    }
}
