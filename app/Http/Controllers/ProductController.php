<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Cat;
use App\Models\Image;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products=Product::with('cat','image')->get();
       return view('dashboard.pages.products.view',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats=Cat::all();
       return view('dashboard.pages.products.add',compact('cats'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $product=$request->except('_token','img');
      $data= Product::create($product);
      $product_id=$data->id;

      foreach($request->file('img') as $image ){
        $imgName=$image->store("images/products",'public');
        Image::create([
            'imgName' => $imgName,
            'product_id' =>$product_id
        ]);

      }
        return to_route('product.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $cats=Cat::all();
       return view('dashboard.pages.products.edit',compact('cats','product'));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $newProduct=$request->except('_token','_method','img');
        $product->update($newProduct);

        if($request->hasFile('img')){

            $oldImages = Image::where('product_id', $product->id)->pluck('imgName');
            foreach($oldImages as $oldImage){
                unlink(public_path('storage/' . $oldImage));
            }

            Image::where('product_id', $product->id)->delete();

            foreach($request->file('img') as $image ){
                $imgName=$image->store("images/products",'public');
                Image::create([
                    'imgName' => $imgName,
                    'product_id' =>$product->id
                ]);
            }
        }
        return to_route('product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $images = Image::where('product_id', $product->id)->pluck('imgName');
        foreach($images as $image){
            unlink(public_path('storage/' . $image));
        }
        Image::where('product_id', $product->id)->delete();
        $product->delete();
        return to_route('product.index');
    }
}
