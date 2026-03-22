<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders'   => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue'  => Order::where('status', 'delivered')->sum('total'),
            'today_revenue'  => Order::where('status', 'delivered')->whereDate('created_at', today())->sum('total'),
            'total_foods'    => Food::count(),
            'total_users'    => User::count(),
        ];

        $recentOrders = Order::with('orderItems')->latest()->take(10)->get();

        $topFoods = Food::withCount('orderItems')->orderBy('order_items_count', 'desc')->take(5)->get();

        $chartData = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            return [
                'month'   => $date->format('M Y'),
                'revenue' => Order::where('status', 'delivered')
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->sum('total'),
            ];
        });

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topFoods', 'chartData'));
    }
}
