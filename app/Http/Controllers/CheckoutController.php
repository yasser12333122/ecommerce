<?php

namespace App\Http\Controllers;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Models\Order;


class CheckoutController extends Controller
{

    public function checkoutproduct( Request $request){
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('homepage')->with('error', 'Your cart is empty!');
    }

  $data = $request->validate([
    'first_name' => 'required|string|max:50',
    'last_name' => 'required|string|max:50',
    'phone' => 'required|string|max:20',
    'street_address' => 'required|string|max:255',
    'town_city' => 'required|string|max:100',
    'country' => 'required|string|max:100',
]);


    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Save order
    $order = Order::create([
        'name' => $data['first_name'] . ' ' . $data['last_name'],
    'email' => $data['email'] ?? null,
    'phone' => $data['phone'],
    'address' => $data['street_address'] . ', ' . $data['town_city'],
    'total' => $total,
]);

    // Save order items
    foreach ($cart as $id => $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $id,
            'product_name' => $item['name'],
            'quantity' => $item['quantity'],
            'color' => $item['color'],
             'storage' => $item['storage'],
            'price' => $item['price'],
        ]);
    }

    // Clear cart
    session()->forget('cart');

    return redirect()->route('cartpage')->with('success', 'Order placed successfully!');
}
 public function checkout(){
    return view(('checkoutpage'));
 }
}
