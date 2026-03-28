<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseExercise;
use App\Models\Diet;
use App\Models\DietType;
use App\Models\Food;
use App\Models\FoodExercise;
use App\Models\MealItem;
use App\Models\MealItemScale;
use App\Models\Scale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FoodController extends Controller
{
    public function diets()
    {
        $types = DietType::all();
        $diets = Diet::all();
        return view('admin.foods.diets', compact('diets', 'types'));
    }
    public function addDietType(Request $request)
    {
        DietType::create([
            'type' => $request->type,
            'food_type' => $request->food_type,
        ]);
        return back()->with('success', 'Deleted Success');
    }
    public function addDiet(Request $request)
    {
        $file = $request->img;
        $img = \Str::random(20) . '.' . $file->getClientOriginalExtension();
        $file->storeAs('diets', $img, 'public');

        Diet::create([
            'type_id' => $request->type_id,
            'title' => $request->title,
            'desc' => $request->desc,
            'details' => $request->details,
            'img' => $img,
        ]);
        return back()->with('success', 'Deleted Success');
    }

    public function deleteDiet($id)
    {
        $d = Diet::findOrFail($id);
        $d->delete();
        $dir = public_path('attachment/diets/' . $d->img);
        if (File::exists($dir)) {
            File::delete($dir);
        }
        return back()->with('success', 'Deleted Success');
    }
    public function scales()
    {
        $scales = Scale::all();
        return view('admin.foods.scales', compact('scales'));
    }
    public function addScale(Request $request)
    {
        Scale::create([
            'name' => $request->name,
            'ammount' => $request->ammount,
        ]);
        return back()->with('success', 'Deleted Success');
    }

    public function deleteScale($id)
    {
        Scale::findOrFail($id)->delete();;
        return back()->with('success', 'Deleted Success');
    }

    public function meals()
    {
        $meals = MealItem::with('Scales')->get();
        $scales = Scale::all();
        return view('admin.foods.meals', compact('meals', 'scales'));
    }
    public function addMeal(Request $request)
    {
        $meal = MealItem::create([
            'name' => $request->name,
            'desc' => $request->desc,
            'main' => $request->main ? 1 : 0,
        ]);

        for ($i = 0; $i < count($request->scale_id); $i++) {
            MealItemScale::create([
                'item_id' => $meal->id,
                'scale_id' => $request->scale_id[$i],
                'ammount' => $request->ammount[$i],
            ]);
        }

        return back()->with('success', 'Deleted Success');
    }

    public function deleteMeal($id)
    {
        MealItem::findOrFail($id)->delete();;
        return back()->with('success', 'Deleted Success');
    }

    public function ReverseExercises()
    {
        $foods = Food::all();
        $exercises = CourseExercise::all();
        return view('admin.foods.reverse_exercises', compact('foods', 'exercises'));
    }

    public function addReverseExercises(Request $request)
    {
        $food = Food::create(['name' => $request->name]);
        foreach ($request->exercises as $value) {
            $food->Exercises()->create([
                'ex_id' => $value,
            ]);
        }
        return back()->with('success', 'Added Success');
    }
    public function deleteReverseExercises(Request $request)
    {
        $food = Food::findOrFail($request->id);
        $food->delete();
        return back()->with('success', 'Added Success');
    }
    public function deleteReverseExercise($id)
    {
        FoodExercise::findOrFail($id)->delete();
        return back()->with('success', 'Added Success');
    }
}
