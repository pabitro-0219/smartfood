<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FoodController extends Controller
{
    public function index()
    {
        $query = Food::with('category');
        if (request('search')) $query->where('name', 'like', '%' . request('search') . '%');
        if (request('category')) $query->where('category_id', request('category'));
        $foods      = $query->latest()->paginate(15);
        $categories = Category::orderBy('name')->get();
        return view('admin.foods.index', compact('foods', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.foods.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['image', '_token']);
        $data['slug']         = Str::slug($request->name);
        $data['is_featured']  = $request->boolean('is_featured');
        $data['is_popular']   = $request->boolean('is_popular');
        $data['is_veg']       = $request->boolean('is_veg');
        $data['is_available'] = $request->boolean('is_available', true);
        $data['discount_price'] = $request->discount_price ?: null;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('foods', 'public');
        }

        Food::create($data);
        return redirect()->route('admin.foods.index')->with('success', 'Food item created!');
    }

    public function edit(Food $food)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.foods.edit', compact('food', 'categories'));
    }

    public function update(Request $request, Food $food)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['image', '_token', '_method']);
        $data['slug']         = Str::slug($request->name);
        $data['is_featured']  = $request->boolean('is_featured');
        $data['is_popular']   = $request->boolean('is_popular');
        $data['is_veg']       = $request->boolean('is_veg');
        $data['is_available'] = $request->boolean('is_available');
        $data['discount_price'] = $request->discount_price ?: null;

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
