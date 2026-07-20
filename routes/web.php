<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AdminController as AuthAdminController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard.pages.login');
});



//dashboard

Route::prefix('dashboard')->middleware(AdminAuth::class)->group(function(){
    Route::get('index', function(){
    return view('dashboard.pages.index');
    })->name('dashboard.index');

    Route::resource('admin',AdminController::class);
    Route::resource('cat',CatController::class);
    Route::resource('product',ProductController::class);

    Route::get('login/form',[AuthAdminController::class, 'login_form'])->name('login.form')->withoutMiddleware(AdminAuth::class);
    Route::post('login/check',[AuthAdminController::class, 'login_check'])->name('login.check')->withoutMiddleware(AdminAuth::class);
    Route::get('logout',[AuthAdminController::class, 'logout'])->name('logout');

});
