<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@smartfood.com')->first();
        $foods = Food::all();
        $statuses = ['delivered', 'delivered', 'delivered', 'pending', 'cooking', 'cancelled'];

        for ($i = 0; $i < 15; $i++) {
            $cartItems = $foods->random(rand(1, 3));
            $subtotal  = 0;
            $items     = [];

            foreach ($cartItems as $food) {
                $qty      = rand(1, 3);
                $price    = $food->effectivePrice();
                $sub      = $qty * $price;
                $subtotal += $sub;
                $items[]  = ['food' => $food, 'qty' => $qty, 'price' => $price, 'sub' => $sub];
            }

            $total  = $subtotal + 40;
            $status = $statuses[array_rand($statuses)];

            $order = Order::create([
                'order_number'    => 'SF-' . date('Ymd', strtotime("-$i days")) . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'user_id'         => $user->id,
                'customer_name'   => $user->name,
                'customer_email'  => $user->email,
                'customer_phone'  => $user->phone,
                'delivery_city'   => 'Dhaka',
                'delivery_address'=> $user->address,
                'subtotal'        => $subtotal,
                'delivery_charge' => 40,
                'discount'        => 0,
                'total'           => $total,
                'status'          => $status,
                'payment_method'  => 'cash_on_delivery',
                'created_at'      => now()->subDays($i),
                'updated_at'      => now()->subDays($i),
                'delivered_at'    => $status === 'delivered' ? now()->subDays($i) : null,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'food_id'    => $item['food']->id,
                    'food_name'  => $item['food']->name,
                    'food_price' => $item['price'],
                    'quantity'   => $item['qty'],
                    'subtotal'   => $item['sub'],
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'amount'   => $total,
                'method'   => 'cash_on_delivery',
                'status'   => $status === 'delivered' ? 'completed' : 'pending',
            ]);
        }
    }
}
