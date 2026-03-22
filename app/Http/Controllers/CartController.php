<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $food = Food::findOrFail($request->food_id);
        $cart = session()->get('cart', []);
        $qty  = $request->quantity ?? 1;

        if (isset($cart[$food->id])) {
            $cart[$food->id]['quantity'] += $qty;
            $cart[$food->id]['subtotal']  = $cart[$food->id]['quantity'] * $cart[$food->id]['price'];
        } else {
            $cart[$food->id] = [
                'food_id'  => $food->id,
                'name'     => $food->name,
                'price'    => $food->effectivePrice(),
                'image'    => $food->image,
                'quantity' => $qty,
                'subtotal' => $food->effectivePrice() * $qty,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success'    => true,
            'message'    => $food->name . ' added to cart!',
            'cart_count' => count($cart),
        ]);
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $id   = $request->food_id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            $cart[$id]['subtotal'] = $cart[$id]['price'] * $request->quantity;
            session()->put('cart', $cart);
        }

        $total = collect($cart)->sum('subtotal');

        return response()->json([
            'success'  => true,
            'subtotal' => number_format($cart[$id]['subtotal'] ?? 0),
            'total'    => number_format($total + 40),
        ]);
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        unset($cart[$request->food_id]);
        session()->put('cart', $cart);

        $total = collect($cart)->sum('subtotal');

        return response()->json([
            'success'    => true,
            'cart_count' => count($cart),
            'total'      => number_format($total + 40),
            'empty'      => count($cart) === 0,
        ]);
    }

    public function count()
    {
        return response()->json(['count' => count(session()->get('cart', []))]);
    }
}
