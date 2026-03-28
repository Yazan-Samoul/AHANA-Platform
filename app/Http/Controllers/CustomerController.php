<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\CustomerDiet;
use App\Models\CustomerSpecialCourse;
use App\Models\Diet;
use App\Models\DietType;
use App\Services\SelectDiet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function profile()
    {
        $specialCourse = CustomerSpecialCourse::groupBy('trainer_id')->where('cus_id', Auth::id())->pluck('trainer_id');
        $convs = Conversation::where('cus_id', Auth::id())->get();
        return view('main.profile', compact('specialCourse', 'convs'));
    }

    public function messages($id)
    {
        $specialCourse = CustomerSpecialCourse::groupBy('trainer_id')->where('cus_id', Auth::id())->pluck('trainer_id');
        $convs = Conversation::where('cus_id', Auth::id())->get();
        $conv = Conversation::findOrFail($id);
        return view('main.profile', compact('specialCourse', 'convs', 'conv'));
    }

    public function send_messages(Request $request, $id)
    {
        $conv = Conversation::findOrFail($id);
        if ($request->msg)
            $conv->Messages()->create([
                'sender' => 'customer',
                'msg' => $request->msg,
            ]);
        if ($request->img) {
            $img = $request->file('img');
            $imgName = Str::random(20) . '.' . $img->getClientOriginalExtension();
            $img->storeAs('messages', $imgName, 'public');
            $conv->Messages()->create([
                'sender' => 'customer',
                'img' => $imgName,
            ]);
        }
        return back();
    }

    public function remove_diet($id)
    {
        $val = CustomerDiet::where('cus_id', Auth::id())->where('id', $id)->first();
        if (!$val) abort(404);
        $val->delete();
        return back()->with('success', 'Deleted Success');
    }

    public function update_profile(Request $request)
    {
        DB::beginTransaction();

        $user = Auth::user();

        if ($request->food_type != $user->food_type) {
            $selectDiet = new SelectDiet();
            $selectDiet->diet($request->food_type, $user);
        }

        if ($request->tall != $user->tall or $request->weight != $user->weight) {
            $user->CustomerUpdates()->create([
                'tall' => $request->tall,
                'weight' => $request->weight,
                'date' => date('Y-m-d'),
            ]);
        }

        if ($request->password)
            $password = Hash::make($request->password);
        else $password = $user->password;
        $user->update([
            'name' => $request->name,
            'password' => $password,
            'tall' => $request->tall,
            'weight' => $request->weight,
            'age' => $request->age,
            'job' => $request->job,
            'food_type' => $request->food_type,
        ]);
        DB::commit();
        return back()->with('success', 'Updated Success');
    }
}
