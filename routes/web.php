<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AdminController as AuthAdminController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\EmartController;

Route::get('/', function () {
    return view('e-commerce.pages.index');
});



Route::controller(EmartController::class)->group(function(){

        Route::get('','index')->name('emart.index');
        Route::get('product/{id}','products_details')->name('emart.products_details');
        Route::get('contact','contact')->name('emart.contact');
        Route::get('products','products')->name('emart.products');
        Route::post('store_ms','store_ms')->name('emart.store_ms');
        Route::get('login/form', 'login_form')->name('user.login.form');
        Route::post('login/check', 'login_check')->name('user.login.check');
        Route::post('logout','logout')->name('user.logout');
        Route::post('cart/add' , 'add_to_cart')->name('add.cart');

});


Route::post(
    'dashboard/forgot-password',
    [ForgotPasswordController::class, 'store']
)->name('password.email');

Route::get(
    'dashboard/forgot-password',
    [ForgotPasswordController::class, 'create']
)->name('password.request');

Route::get(
    'dashboard/reset-password/{token}',
    [ForgotPasswordController::class, 'resetForm']
)->name('password.reset');

Route::post(
    'dashboard/reset-password',
    [ForgotPasswordController::class, 'reset']
)->name('password.update');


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
    Route::post('logout',[AuthAdminController::class,'logout'])->name('logout');
});
