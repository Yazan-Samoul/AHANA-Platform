<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Customer;
use App\Models\Trainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{

    public function create(): View
    {
        return view('main.login');
    }

    public function store(Request $request)
    {

        $credentials = $request->validate([
            'email' => 'required|email|lowercase',
            'password' => 'required',
        ]);


        if ($request->type == 'customer') {

            if (Auth::guard('web')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->intended('/');
            }
        } else if ($request->type == 'trainer') {

            if (Auth::guard('trainer')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->intended(Route('admin.admin'));
            }
        }
        return back()->withInput($request->all())->withErrors([
            'email' => 'خطأ في البريد الالكتروني أو كلمة المرور',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (Auth::guard('web')->check())
            Auth::guard('web')->logout();
        else
            Auth::guard('trainer')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
