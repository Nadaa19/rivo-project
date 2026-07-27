<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function contact ()
    {
        return view('e-commerce.pages.contact');

    }

    public function store_ms (Request $request)
    {
        Message::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'message'=>$request->message,


        ]);
        return "<div class='alert alert-success'> ur message send successfully </div>";
    }


    public function products(){}

    public function login_form(Request $request)
    {
        return view('e-commerce.pages.login');
    }

    public function login_check(Request $request)
    {
        if(Auth::attempt($request->except('_token'))){
            return to_route('emart.index');
        }else{
            return to_route('user.login.form');


        }
    }

    public function logout()
    {
        Auth::logout();
        return to_route('emart.index');
    }

    public function add_to_cart(Request $request){

        $product_id = $request->product_id;
        $user_id = Auth::user()->id;
        $cart = Cart::where('product_id' , $product_id)->where('user_id' , $user_id)->first();

        if($cart){
            // +1
            $cart->increment('count');
        }else{
            //new insert
            Cart::create([
                'user_id' => $user_id,
                'product_id' => $product_id,
                'count'=>1
            ]);


        }
        return $request ;
    }



}
