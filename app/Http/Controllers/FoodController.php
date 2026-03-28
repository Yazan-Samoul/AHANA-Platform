<?php

namespace App\Http\Controllers;

use App\Models\CustomerDiet;
use App\Models\CustomerMeal;
use App\Models\DietType;
use App\Models\Food;
use App\Models\MealItem;
use App\Models\Scale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class FoodController extends Controller
{
    public function diets()
    {
        $types = DietType::with('Diets')->get();
        $type_names = DietType::distinct('type')->pluck('type')->toArray();
        return view('main.diets', compact('types', 'type_names'));
    }

    public function meal()
    {
        $meal_items = MealItem::with('Scales')->get();
        $cus_meals = CustomerMeal::where('cus_id', Auth::id())->orWhere('public', 1)->get();
        return view('main.make_meal', compact('meal_items', 'cus_meals'));
    }

    public function addDietToFav($id, $fav = 0)
    {
        if ($fav == 1) {
            $userDiets = Auth::user()->CustomerDiets()->where('fav', 1)->get();
            if (count($userDiets) > 0)
                foreach ($userDiets as $key => $value) {
                    $value->update(['fav' => 0]);
                }
        }

        CustomerDiet::updateOrCreate([
            'cus_id' => Auth::id(),
            'diet_id' => $id,
        ], [
            'fav' => $fav == 1 ? 1 : 0,
        ]);
        return response('success', 200);
    }

    public function addCustomerMeal(Request $request)
    {
        DB::beginTransaction();
        $meals = MealItem::with('Scales', 'Scales.Scale')->where('id', $request->main_meal)->orWhereIn('id', $request->meals)->get();
        $meal_scales = [];
        $theAmmount = [];
        $main_meal = $meals->where('id', $request->main_meal)->first();
        $theAmmount[$main_meal->name] = $request->main_ammount;
        foreach ($main_meal->Scales as $key => $value) {
            $meal_scales[$value->Scale->name] = $value->ammount * $request->main_ammount / 100;
        }
        for ($i = 0; $i < count($request->meals); $i++) {
            $the_meal = $meals->where('id', $request->meals[$i])->first();
            foreach ($the_meal->Scales as $key => $value) {
                $meal_scales[$value->Scale->name] = $meal_scales[$value->Scale->name] + ($value->ammount * $request->ammount[$i] / 100);
            }
            $theAmmount[$the_meal->name] = $request->ammount[$i];
        }

        if ($request->img) {
            $img = $request->file('img');
            $imgName = \Str::random(20) . '.' . $img->getClientOriginalExtension();
            $img->storeAs('meals', $imgName, 'public');
        }

        if ($request->meal_id) {
            $cus_meal = CustomerMeal::where('cus_id', Auth::id())->where('id', $request->meal_id)->first();
            if (!$cus_meal) abort(404);
            $cus_meal->update([
                'public' => $request->public,
                'title' => $request->title,
                'desc' => $request->desc,
                'img' => $imgName ?? $cus_meal->img,
            ]);
            $cus_meal->Content()->delete();
            foreach ($meals as $key => $value) {
                $cus_meal->Content()->create([
                    'item_id' => $value->id,
                    'ammount' => $theAmmount[$value->name],
                ]);
            }
        } else {
            $cus_meal = CustomerMeal::create([
                'cus_id' => Auth::id(),
                'public' => $request->public,
                'title' => $request->title,
                'desc' => $request->desc,
                'img' => $imgName ?? null,
            ]);
            foreach ($meals as $key => $value) {
                $cus_meal->Content()->create([
                    'item_id' => $value->id,
                    'ammount' => $theAmmount[$value->name],
                ]);
            }
        }

        DB::commit();
        return response()->json([
            'scales' => $meal_scales,
            'meal_id' => $cus_meal->id,
        ], 200);
    }

    public function deleteCustomerMeal($id)
    {
        $cus_meal = CustomerMeal::where('cus_id', Auth::id())->where('id', $id)->first();
        if (!$cus_meal) abort(404);
        $cus_meal->delete();
        if ($cus_meal->img) {
            $dir = public_path('attachment/meals/' . $cus_meal->img);
            if (File::exists($dir)) {
                File::delete($dir);
            }
        }
        return back()->with('success', 'Deleted Success');
    }

    public function reverse_exercises(Request $request)
    {
        $foods = Food::pluck('name');
        $exercises = null;
        if ($request->food) {
            $food = Food::with(['ExercisesInfo', 'ExercisesInfo.Course'])->whereName($request->food)->first();
            $exercises = $food->ExercisesInfo;
            // $exercises = $food->Exercises()->whereHas([
            //     'Exercise' => function ($query) {
            //         $query->;
            //     }
            // ])->get();
        }
        return view('main.reverse_exercises', compact('foods', 'exercises'));
    }
}
