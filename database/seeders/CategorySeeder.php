<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Burgers',    'icon' => '🍔', 'sort_order' => 1],
            ['name' => 'Pizza',      'icon' => '🍕', 'sort_order' => 2],
            ['name' => 'Chicken',    'icon' => '🍗', 'sort_order' => 3],
            ['name' => 'Biryani',    'icon' => '🍛', 'sort_order' => 4],
            ['name' => 'Sushi',      'icon' => '🍱', 'sort_order' => 5],
            ['name' => 'Pasta',      'icon' => '🍝', 'sort_order' => 6],
            ['name' => 'Sandwiches', 'icon' => '🥪', 'sort_order' => 7],
            ['name' => 'Desserts',   'icon' => '🍰', 'sort_order' => 8],
            ['name' => 'Drinks',     'icon' => '🥤', 'sort_order' => 9],
            ['name' => 'Salads',     'icon' => '🥗', 'sort_order' => 10],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name'       => $cat['name'],
                'slug'       => Str::slug($cat['name']),
                'icon'       => $cat['icon'],
                'sort_order' => $cat['sort_order'],
                'is_active'  => true,
            ]);
        }
    }
}
