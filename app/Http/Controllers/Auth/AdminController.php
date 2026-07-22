<?php

namespace App\Http\Controllers\Auth;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login_form(){
       return view('dashboard.pages.login');
    }

    public function login_check(LoginRequest $request)
{
    $credentials = $request->only('email', 'password');

    $remember = $request->boolean('remember');

    if (Auth::guard('dash')->attempt($credentials, $remember)) {

        $request->session()->regenerate();

        return to_route('dashboard.index');
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->onlyInput('email');
}


    public function logout(Request $request)
{
    Auth::guard('dash')->logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login.form');
}


}
