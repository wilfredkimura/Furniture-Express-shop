<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('checkout.index', compact('total'));
    }

    public function process(Request $request)
    {
        // Mock payment: Assume always success
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        Order::create([
            'user_id' => auth()->id(),
            'total' => $total,
            'status' => 'completed',
        ]);

        session()->forget('cart');
        return redirect('/home')->with('success', 'Payment successful (mocked). Order placed.');
    }
}