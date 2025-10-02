<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;

class CartController extends Controller
{

public function  removeproductfromcart($id){
     $cart = session()->get('cart', []);

    if(isset($cart[$id])){
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    return redirect()->back()->with('success', 'Product removed from cart.');
}



public function addproducttocart(Request $request,$id){

    $product = Product::findOrFail($id);

    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            "name" => $product->name,
            "quantity" => 1,
            "color" => $request->color,
    "storage" => $request->storage,
            "price" => $product->price,
           "image" => $product->image,
        ];
    }

    session()->put('cart', $cart);

    return redirect()->back()->with('success', 'Product added to cart!');
}

     public function cartpage(){

    $cart = session()->get('cart', []); // get all cart items or empty array
    return view('cartpage', compact('cart'));
}
     }

