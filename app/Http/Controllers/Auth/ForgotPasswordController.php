<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Str;


class ForgotPasswordController extends Controller
{
    public function create()
    {
        return view('dashboard.pages.auth.forgot-password');
    }


    public function store(Request $request)
        {
            $request->validate([
                'email' => ['required', 'email'],
            ]);

            $status = Password::broker('admins')->sendResetLink(
                $request->only('email')
            );

        return back()->with('success', 'Password reset link has been sent to your email.');
     }

public function resetForm(string $token)
{
    return view(
        'dashboard.pages.auth.reset-password',
        compact('token')
    );
}


public function reset(Request $request)
{
    $request->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => ['required', 'confirmed', 'min:8'],
    ]);

    $status = Password::broker('admins')->reset(
        $request->only(
            'email',
            'password',
            'password_confirmation',
            'token'
        ),
        function ($admin, $password) {

            $admin->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

        }
    );

    return redirect()
    ->route('login.form')
    ->with('success', 'Password has been reset successfully.');
}

}
