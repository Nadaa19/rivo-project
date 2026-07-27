<?php

namespace App\View\Components;

use App\Models\Cart;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class navbar extends Component
{
    public $cart;
    public $number_rows;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
         $this->cart = collect();
        $this->number_rows = 0;
        
        if(Auth::check()){

      $user_id = Auth::user()->id;
      $this->cart = Cart::where('user_id' , $user_id)->with('product.image')->get() ;
      $this->number_rows = Cart::where('user_id' , $user_id)->count();

        }

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navbar');
    }
}
