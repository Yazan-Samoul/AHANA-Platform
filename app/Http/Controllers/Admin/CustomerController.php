<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Customer;
use App\Models\CustomerCourse;
use App\Models\CustomerSpecialCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index($id = null)
    {
        $customer = new Customer();
        if ($id) {
            $customer = Customer::findOrFail($id);
        }
        return view('admin.customers', compact('customer'));
    }

    public function messages($id = null)
    {
        $convs = Conversation::where('trainer_id', Auth::id())->get();
        if ($id) {
            $conv = Conversation::findOrFail($id);
            return view('admin.messages', compact('convs', 'conv'));
        }
        return view('admin.messages', compact('convs'));
    }
    public function sendMessages(Request $request, $id)
    {
        $conv = Conversation::findOrFail($id);
        $conv->Messages()->create([
            'sender' => 'trainer',
            'msg' => $request->msg,
        ]);
        return back();
    }

    public function AddCourse(Request $request)
    {
        CustomerSpecialCourse::create([
            'cus_id' => $request->id,
            'ex_id' => $request->ex_id,
            'trainer_id' => Auth::id(),
            'notic' => $request->notic,
        ]);
        return back()->with('success', 'Added Success');
    }

    public function deleteCourse(Request $request, $id)
    {
        CustomerSpecialCourse::where('cus_id', $id)->where('ex_id', $request->id)->first()->delete();
        return back()->with('success', 'Deleted Success');
    }
}
