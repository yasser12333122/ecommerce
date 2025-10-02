<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function homepage() {
        $products=Product::all();
        return view('home',compact('products'));
    }
}
