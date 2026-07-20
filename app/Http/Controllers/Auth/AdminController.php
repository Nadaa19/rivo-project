<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login_form(){
       return view('dashboard.pages.login');
    }

    public function login_check(Request $request){
        if(Auth::guard('dash')->attempt($request->except('_token'))){
           return to_route('dashboard.pages.index');
        }else{
           return to_route('dashboard.pages.login');
        }
    }


    public function logout(){
        Auth::guard('dash')->logout();
        return view('dashboard.pages.login');

    }


}
