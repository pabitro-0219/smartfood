<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to checkout.');
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = collect($cart)->sum('subtotal');
        $delivery = 40;
        $total    = $subtotal + $delivery;

        return view('checkout', compact('cart', 'subtotal', 'delivery', 'total'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_email'   => 'required|email',
            'delivery_city'    => 'required|string|max:100',
            'delivery_address' => 'required|string|max:500',
            'payment_method'   => 'required|in:cash_on_delivery,bkash,nagad,card',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $subtotal = collect($cart)->sum('subtotal');
        $delivery = 40;
        $total    = $subtotal + $delivery;

        $order = Order::create([
            'order_number'    => Order::generateOrderNumber(),
            'user_id'         => Auth::id(),
            'customer_name'   => $validated['customer_name'],
            'customer_email'  => $validated['customer_email'],
            'customer_phone'  => $validated['customer_phone'],
            'delivery_city'   => $validated['delivery_city'],
            'delivery_address'=> $validated['delivery_address'],
            'subtotal'        => $subtotal,
            'delivery_charge' => $delivery,
            'discount'        => 0,
            'total'           => $total,
            'status'          => 'pending',
            'payment_method'  => $validated['payment_method'],
            'notes'           => $request->notes,
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'food_id'    => $item['food_id'],
                'food_name'  => $item['name'],
                'food_price' => $item['price'],
                'quantity'   => $item['quantity'],
                'subtotal'   => $item['subtotal'],
            ]);
        }

        Payment::create([
            'order_id' => $order->id,
            'amount'   => $total,
            'method'   => $validated['payment_method'],
            'status'   => 'pending',
        ]);

        session()->forget('cart');

        return redirect()->route('order.success', $order->order_number);
    }

    public function success($number)
    {
        $order = Order::where('order_number', $number)
            ->with('orderItems')
            ->firstOrFail();

        return view('order-success', compact('order'));
    }
}
