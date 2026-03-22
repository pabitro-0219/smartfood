<?php

// ============================================================
// FILE: app/Http/Controllers/Admin/AdminAuthController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    /**
     * Show admin login form.
     */
    public function showLogin()
    {
        // If already logged in as admin, redirect to dashboard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    /**
     * Handle admin login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // Attempt login using 'admin' guard
        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(['email' => 'Invalid admin credentials.'])->withInput();
    }

    /**
     * Admin logout.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }
}


// ============================================================
// FILE: app/Http/Controllers/Admin/DashboardController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Food, Order, User};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Admin dashboard with stats and charts.
     */
    public function index()
    {
        // Summary statistics cards
        $stats = [
            'total_orders'    => Order::count(),
            'pending_orders'  => Order::where('status', 'pending')->count(),
            'total_foods'     => Food::count(),
            'total_users'     => User::count(),
            'total_revenue'   => Order::where('status', 'delivered')->sum('total'),
            'today_orders'    => Order::whereDate('created_at', today())->count(),
        ];

        // Monthly revenue for chart (last 6 months)
        $monthlyRevenue = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as count')
            )
            ->where('status', 'delivered')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Recent orders
        $recentOrders = Order::with('user')
                             ->latest()
                             ->take(10)
                             ->get();

        // Top selling foods
        $topFoods = Food::withCount('orderItems')
                        ->orderBy('order_items_count', 'desc')
                        ->take(5)
                        ->get();

        return view('admin.dashboard', compact('stats', 'monthlyRevenue', 'recentOrders', 'topFoods'));
    }
}


// ============================================================
// FILE: app/Http/Controllers/Admin/CategoryController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // List all categories
    public function index()
    {
        $categories = Category::withCount('foods')->orderBy('sort_order')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    // Show create form
    public function create()
    {
        return view('admin.categories.create');
    }

    // Store new category
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100|unique:categories',
            'icon'       => 'nullable|string|max:50',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->only('name', 'icon', 'sort_order');
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = $request->boolean('is_active', true);

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category created successfully!');
    }

    // Show edit form
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // Update category
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'       => 'required|string|max:100|unique:categories,name,' . $category->id,
            'icon'       => 'nullable|string|max:50',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->only('name', 'icon', 'sort_order');
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            // Delete old image
            if ($category->image) Storage::disk('public')->delete($category->image);
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category updated!');
    }

    // Delete category
    public function destroy(Category $category)
    {
        if ($category->image) Storage::disk('public')->delete($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category deleted!');
    }
}


// ============================================================
// FILE: app/Http/Controllers/Admin/FoodController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Food};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::with('category')->latest()->paginate(15);
        return view('admin.foods.index', compact('foods'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.foods.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:100',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'discount_price'=> 'nullable|numeric|lt:price',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'rating'        => 'nullable|numeric|min:0|max:5',
            'calories'      => 'nullable|integer',
            'prep_time'     => 'nullable|integer|min:1',
        ]);

        $data = $request->except('image', '_token');
        $data['slug'] = Str::slug($request->name);
        $data['is_featured']  = $request->boolean('is_featured');
        $data['is_popular']   = $request->boolean('is_popular');
        $data['is_available'] = $request->boolean('is_available', true);
        $data['is_veg']       = $request->boolean('is_veg');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('foods', 'public');
        }

        Food::create($data);

        return redirect()->route('admin.foods.index')->with('success', 'Food item created!');
    }

    public function edit(Food $food)
    {
        $categories = Category::active()->get();
        return view('admin.foods.edit', compact('food', 'categories'));
    }

    public function update(Request $request, Food $food)
    {
        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:100',
            'price'         => 'required|numeric|min:0',
            'discount_price'=> 'nullable|numeric|lt:price',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $data = $request->except('image', '_token', '_method');
        $data['slug'] = Str::slug($request->name);
        $data['is_featured']  = $request->boolean('is_featured');
        $data['is_popular']   = $request->boolean('is_popular');
        $data['is_available'] = $request->boolean('is_available');
        $data['is_veg']       = $request->boolean('is_veg');

        if ($request->hasFile('image')) {
            if ($food->image) Storage::disk('public')->delete($food->image);
            $data['image'] = $request->file('image')->store('foods', 'public');
        }

        $food->update($data);

        return redirect()->route('admin.foods.index')->with('success', 'Food item updated!');
    }

    public function destroy(Food $food)
    {
        if ($food->image) Storage::disk('public')->delete($food->image);
        $food->delete();
        return redirect()->route('admin.foods.index')->with('success', 'Food item deleted!');
    }
}


// ============================================================
// FILE: app/Http/Controllers/Admin/OrderController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'user', 'payment');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status (AJAX).
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cooking,out_for_delivery,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        // Mark delivered_at timestamp
        if ($request->status === 'delivered') {
            $order->update(['delivered_at' => now()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order status updated!',
            'badge'   => $order->statusBadge(),
        ]);
    }
}


// ============================================================
// FILE: app/Http/Controllers/Admin/UserController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('orders')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['orders' => fn($q) => $q->latest()->take(10)]);
        return view('admin.users.show', compact('user'));
    }
}
