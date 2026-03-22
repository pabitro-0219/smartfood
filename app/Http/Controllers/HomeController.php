<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;

class HomeController extends Controller
{
    public function index()
    {
        $featuredFoods = Food::available()->featured()->with('category')->take(6)->get();
        $categories    = Category::active()->withCount('foods')->orderBy('sort_order')->get();
        $popularFoods  = Food::available()->popular()->with('category')->take(8)->get();

        return view('home', compact('featuredFoods', 'categories', 'popularFoods'));
    }
}