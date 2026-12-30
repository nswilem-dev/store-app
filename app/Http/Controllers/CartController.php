<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    private $products = [
        1 => ['id' => 1, 'name' => 'آيفون 15', 'price' => 3999],
        2 => ['id' => 2, 'name' => 'سامسونج S24', 'price' => 3499],
        3 => ['id' => 3, 'name' => 'كمبيوتر محمول HP', 'price' => 2899],
    ];

    public function add($id)
    {
        $product = $this->products[$id] ?? null;
        if(!$product) return redirect()->back();

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product['name'],
                "price" => $product['price'],
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'تمت الإضافة للسلة!');
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return redirect()->back();
    }
        public function checkout()
    {
        $cart = session()->get('cart', []);
        return view('cart.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
{
    $request->validate([
        'name' => 'required',
        'phone' => 'required',
        'address' => 'required',
    ]);

    $cart = session()->get('cart', []);
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $order = [
        'name' => $request->name,
        'phone' => $request->phone,
        'address' => $request->address,
        'total' => $total,
        'items' => $cart,
        'date' => now()->format('Y-m-d H:i'),
    ];

    $orders = session()->get('orders', []);
    $orders[] = $order;
    session()->put('orders', $orders);

    session()->forget('cart');

    return redirect('/')->with('success', 'تم استلام طلبك بنجاح ✅');
}

public function myOrders()
{
    $orders = session()->get('orders', []);
    return view('orders.index', compact('orders'));
}
}