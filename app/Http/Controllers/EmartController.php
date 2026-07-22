<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class EmartController extends Controller
{
    public function index ()
    {
       $products=Product::with('image','cat')->paginate(4);
        return view('e-commerce.pages.index',compact('products'));
    }

    public function products_details($id){
        $product = Product::with('image','cat')->find($id);
        return view('e-commerce.pages.product-details', compact('product'));

    }

    public function contact (){}

    public function store_ms (Request $request){}


    public function products(){}

    public function login_form(Request $request){}

    public function login_check(){}

    public function logout(){}




}
