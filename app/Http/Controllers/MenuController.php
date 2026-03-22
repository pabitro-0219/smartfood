<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;

class MenuController extends Controller
{
    public function index()
    {
        $query = Food::available()->with('category');

        if (request('search')) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }

        if (request('category')) {
            $query->where('category_id', request('category'));
        }

        if (request('sort') === 'price_low')  $query->orderBy('price', 'asc');
        elseif (request('sort') === 'price_high') $query->orderBy('price', 'desc');
        else $query->orderBy('rating', 'desc');

        $foods      = $query->paginate(12)->withQueryString();
        $categories = Category::active()->orderBy('sort_order')->get();

        return view('menu', compact('foods', 'categories'));
    }

    public function show(Food $food)
    {
        $related = Food::available()
            ->where('category_id', $food->category_id)
            ->where('id', '!=', $food->id)
            ->take(4)->get();

        return view('food-detail', compact('food', 'related'));
    }
}
