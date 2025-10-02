<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class orderController extends Controller
{

    public function check(Order $order)
{
    $order->is_checked = !$order->is_checked;
    $order->save();

    return response()->json([
        'success' => true,
        'is_checked' => $order->is_checked
    ]);
}

    public function showorders(){
        $orders=Order::all();
        return view('admin.showorders',compact('orders'));
    }
}
