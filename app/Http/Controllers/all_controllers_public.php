<?php

// ============================================================
// FILE: app/Http/Controllers/HomeController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the homepage with featured foods, categories, popular items.
     */
    public function index()
    {
        // Featured items for the slider (max 6)
        $featuredFoods = Food::featured()->available()->with('category')->take(6)->get();

        // All active categories with food count
        $categories = Category::active()
                               ->withCount('foods')
                               ->orderBy('sort_order')
                               ->get();

        // Popular items section
        $popularFoods = Food::popular()->available()->with('category')->take(8)->get();

        return view('home', compact('featuredFoods', 'categories', 'popularFoods'));
    }
}


// ============================================================
// FILE: app/Http/Controllers/MenuController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Show menu with search, filter, pagination.
     */
    public function index(Request $request)
    {
        $query = Food::available()->with('category');

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Sort options
        match($request->sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating'     => $query->orderBy('rating', 'desc'),
            default      => $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc'),
        };

        // Paginate: 12 items per page, keep query params in links
        $foods = $query->paginate(12)->withQueryString();

        $categories = Category::active()->get();

        return view('menu', compact('foods', 'categories'));
    }

    /**
     * Show a single food item detail page.
     */
    public function show(Food $food)
    {
        // Eager load the category
        $food->load('category');

        // Related foods from same category (excluding current)
        $related = Food::where('category_id', $food->category_id)
                       ->where('id', '!=', $food->id)
                       ->available()
                       ->take(4)
                       ->get();

        return view('food-detail', compact('food', 'related'));
    }
}


// ============================================================
// FILE: app/Http/Controllers/CartController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Get current cart from session.
     * Cart structure: ['food_id' => ['name', 'price', 'image', 'quantity', 'subtotal']]
     */
    private function getCart()
    {
        return session()->get('cart', []);
    }

    /**
     * Show cart page.
     */
    public function index()
    {
        $cart = $this->getCart();
        $total = collect($cart)->sum('subtotal');
        $deliveryCharge = 40.00;
        $grandTotal = $total + $deliveryCharge;

        return view('cart', compact('cart', 'total', 'deliveryCharge', 'grandTotal'));
    }

    /**
     * Add item to cart (called via AJAX).
     */
    public function add(Request $request)
    {
        $food = Food::findOrFail($request->food_id);
        $quantity = max(1, (int) $request->quantity);

        $cart = $this->getCart();
        $id = $food->id;
        $price = $food->effectivePrice();

        if (isset($cart[$id])) {
            // Increase quantity if already in cart
            $cart[$id]['quantity'] += $quantity;
            $cart[$id]['subtotal'] = $cart[$id]['quantity'] * $price;
        } else {
            // Add new item
            $cart[$id] = [
                'food_id'  => $id,
                'name'     => $food->name,
                'price'    => $price,
                'image'    => $food->imageUrl(),
                'quantity' => $quantity,
                'subtotal' => $quantity * $price,
            ];
        }

        session()->put('cart', $cart);
        $cartCount = collect($cart)->sum('quantity');

        return response()->json([
            'success'   => true,
            'message'   => $food->name . ' added to cart!',
            'cartCount' => $cartCount,
            'cartTotal' => number_format(collect($cart)->sum('subtotal'), 2),
        ]);
    }

    /**
     * Update item quantity (AJAX).
     */
    public function update(Request $request)
    {
        $cart = $this->getCart();
        $id = $request->food_id;
        $quantity = (int) $request->quantity;

        if (isset($cart[$id])) {
            if ($quantity <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]['quantity'] = $quantity;
                $cart[$id]['subtotal'] = $quantity * $cart[$id]['price'];
            }
        }

        session()->put('cart', $cart);

        $subtotal = $cart[$id]['subtotal'] ?? 0;
        $total = collect($cart)->sum('subtotal');
        $grandTotal = $total + 40.00;

        return response()->json([
            'success'    => true,
            'subtotal'   => number_format($subtotal, 2),
            'total'      => number_format($total, 2),
            'grandTotal' => number_format($grandTotal, 2),
            'cartCount'  => collect($cart)->sum('quantity'),
        ]);
    }

    /**
     * Remove item from cart (AJAX).
     */
    public function remove(Request $request)
    {
        $cart = $this->getCart();
        $id = $request->food_id;

        unset($cart[$id]);
        session()->put('cart', $cart);

        $total = collect($cart)->sum('subtotal');
        $grandTotal = $total + 40.00;

        return response()->json([
            'success'    => true,
            'total'      => number_format($total, 2),
            'grandTotal' => number_format($grandTotal, 2),
            'cartCount'  => collect($cart)->sum('quantity'),
            'isEmpty'    => count($cart) === 0,
        ]);
    }

    /**
     * Get cart count (for navbar badge update).
     */
    public function count()
    {
        $cart = $this->getCart();
        return response()->json(['count' => collect($cart)->sum('quantity')]);
    }
}


// ============================================================
// FILE: app/Http/Controllers/CheckoutController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // Only authenticated users can checkout
        $this->middleware('auth');
    }

    /**
     * Show checkout page.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = collect($cart)->sum('subtotal');
        $deliveryCharge = 40.00;
        $total = $subtotal + $deliveryCharge;

        // Pre-fill with logged-in user info
        $user = auth()->user();

        return view('checkout', compact('cart', 'subtotal', 'deliveryCharge', 'total', 'user'));
    }

    /**
     * Process and store the order.
     */
    public function store(Request $request)
    {
        // Validate checkout form
        $request->validate([
            'name'           => 'required|string|max:100',
            'email'          => 'required|email',
            'phone'          => 'required|string|min:11|max:15',
            'address'        => 'required|string|min:10',
            'city'           => 'required|string',
            'payment_method' => 'required|in:cash_on_delivery,bkash,nagad,card',
            'notes'          => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty!');
        }

        $subtotal = collect($cart)->sum('subtotal');
        $deliveryCharge = 40.00;
        $total = $subtotal + $deliveryCharge;

        // Create the order
        $order = Order::create([
            'order_number'    => Order::generateOrderNumber(),
            'user_id'         => auth()->id(),
            'customer_name'   => $request->name,
            'customer_email'  => $request->email,
            'customer_phone'  => $request->phone,
            'delivery_address'=> $request->address,
            'city'            => $request->city,
            'subtotal'        => $subtotal,
            'delivery_charge' => $deliveryCharge,
            'discount'        => 0,
            'total'           => $total,
            'status'          => 'pending',
            'payment_method'  => $request->payment_method,
            'notes'           => $request->notes,
        ]);

        // Create order items from cart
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

        // Create payment record
        Payment::create([
            'order_id' => $order->id,
            'amount'   => $total,
            'method'   => $request->payment_method,
            'status'   => 'pending',
        ]);

        // Clear the cart session
        session()->forget('cart');

        return redirect()->route('order.success', $order->order_number)
                         ->with('success', 'Order placed successfully!');
    }

    /**
     * Show order success page.
     */
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
                      ->where('user_id', auth()->id())
                      ->with('items')
                      ->firstOrFail();

        return view('order-success', compact('order'));
    }
}


// ============================================================
// FILE: app/Http/Controllers/User/DashboardController.php
// ============================================================
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * User dashboard - order history.
     */
    public function index()
    {
        $user = auth()->user();
        $orders = Order::where('user_id', $user->id)
                       ->with('items')
                       ->latest()
                       ->paginate(10);

        $totalOrders = Order::where('user_id', $user->id)->count();
        $totalSpent  = Order::where('user_id', $user->id)
                            ->where('status', 'delivered')
                            ->sum('total');

        return view('user.dashboard', compact('orders', 'totalOrders', 'totalSpent'));
    }

    /**
     * Show & update profile form.
     */
    public function profile()
    {
        return view('user.profile', ['user' => auth()->user()]);
    }

    /**
     * Update profile.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:15',
            'address' => 'nullable|string',
        ]);

        $user->update($request->only('name', 'phone', 'address'));

        return back()->with('success', 'Profile updated successfully!');
    }
}
