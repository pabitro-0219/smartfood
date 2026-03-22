<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn(string $name) => Category::where('name', $name)->value('id');

        $foods = [
            // BURGERS
            ['category' => 'Burgers', 'name' => 'Classic Beef Burger',       'description' => 'Juicy 150g beef patty with fresh lettuce, tomato, onion, pickles and our signature sauce in a toasted sesame bun.', 'price' => 180, 'discount_price' => null,  'rating' => 4.8, 'is_featured' => true,  'is_popular' => true,  'is_veg' => false, 'calories' => 520,  'prep_time' => 12],
            ['category' => 'Burgers', 'name' => 'Double Smash Burger',        'description' => 'Two smashed beef patties, double American cheese, caramelized onions, secret sauce.',                                 'price' => 250, 'discount_price' => 220,  'rating' => 4.9, 'is_featured' => true,  'is_popular' => true,  'is_veg' => false, 'calories' => 780,  'prep_time' => 15],
            ['category' => 'Burgers', 'name' => 'Crispy Chicken Burger',      'description' => 'Golden fried chicken fillet, coleslaw, jalapenos and honey mustard sauce.',                                           'price' => 200, 'discount_price' => null,  'rating' => 4.7, 'is_featured' => false, 'is_popular' => true,  'is_veg' => false, 'calories' => 610,  'prep_time' => 15],
            ['category' => 'Burgers', 'name' => 'Veggie Black Bean Burger',   'description' => 'Hearty black bean patty with avocado, pepper jack cheese and chipotle mayo.',                                         'price' => 160, 'discount_price' => null,  'rating' => 4.4, 'is_featured' => false, 'is_popular' => false, 'is_veg' => true,  'calories' => 420,  'prep_time' => 10],

            // PIZZA
            ['category' => 'Pizza',   'name' => 'Margherita Classic',         'description' => 'San Marzano tomato sauce, fresh mozzarella, basil leaves and olive oil on thin crust.',                               'price' => 320, 'discount_price' => 280,  'rating' => 4.6, 'is_featured' => true,  'is_popular' => false, 'is_veg' => true,  'calories' => 650,  'prep_time' => 20],
            ['category' => 'Pizza',   'name' => 'BBQ Chicken Pizza',          'description' => 'Smoky BBQ sauce, grilled chicken, red onion, corn and mozzarella on thick crust.',                                    'price' => 390, 'discount_price' => null,  'rating' => 4.8, 'is_featured' => true,  'is_popular' => true,  'is_veg' => false, 'calories' => 820,  'prep_time' => 25],
            ['category' => 'Pizza',   'name' => 'Pepperoni Supreme',          'description' => 'Double pepperoni, mozzarella, mushrooms and bell peppers on classic tomato sauce.',                                    'price' => 420, 'discount_price' => null,  'rating' => 4.9, 'is_featured' => true,  'is_popular' => true,  'is_veg' => false, 'calories' => 900,  'prep_time' => 25],

            // BIRYANI
            ['category' => 'Biryani', 'name' => 'Kacchi Biryani',             'description' => 'Traditional Dhaka-style kacchi biryani with tender mutton, aromatic basmati rice and boiled egg.',                   'price' => 280, 'discount_price' => null,  'rating' => 4.9, 'is_featured' => true,  'is_popular' => true,  'is_veg' => false, 'calories' => 980,  'prep_time' => 35],
            ['category' => 'Biryani', 'name' => 'Chicken Biryani',            'description' => 'Fragrant basmati with marinated chicken, saffron and fried onion. Served with raita.',                               'price' => 220, 'discount_price' => 200,  'rating' => 4.7, 'is_featured' => false, 'is_popular' => true,  'is_veg' => false, 'calories' => 850,  'prep_time' => 30],
            ['category' => 'Biryani', 'name' => 'Vegetable Biryani',          'description' => 'Seasonal vegetables layered with fragrant rice, whole spices and caramelized onions.',                                'price' => 180, 'discount_price' => null,  'rating' => 4.3, 'is_featured' => false, 'is_popular' => false, 'is_veg' => true,  'calories' => 650,  'prep_time' => 25],

            // CHICKEN
            ['category' => 'Chicken', 'name' => 'Fried Chicken Bucket 6pcs',  'description' => 'Southern-style crispy fried chicken with secret spice blend. Includes dipping sauce.',                               'price' => 450, 'discount_price' => 400,  'rating' => 4.8, 'is_featured' => true,  'is_popular' => true,  'is_veg' => false, 'calories' => 1400, 'prep_time' => 20],
            ['category' => 'Chicken', 'name' => 'Grilled Chicken Platter',    'description' => 'Herb-marinated whole grilled chicken quarter with fries and coleslaw.',                                               'price' => 320, 'discount_price' => null,  'rating' => 4.6, 'is_featured' => false, 'is_popular' => true,  'is_veg' => false, 'calories' => 820,  'prep_time' => 25],

            // DESSERTS
            ['category' => 'Desserts','name' => 'Chocolate Lava Cake',        'description' => 'Warm dark chocolate cake with molten center, served with vanilla ice cream.',                                         'price' => 150, 'discount_price' => null,  'rating' => 4.9, 'is_featured' => true,  'is_popular' => true,  'is_veg' => true,  'calories' => 480,  'prep_time' => 15],
            ['category' => 'Desserts','name' => 'Mango Cheesecake',           'description' => 'Creamy NY-style cheesecake with fresh mango coulis on biscuit crumb base.',                                          'price' => 130, 'discount_price' => null,  'rating' => 4.7, 'is_featured' => false, 'is_popular' => false, 'is_veg' => true,  'calories' => 420,  'prep_time' => 5],

            // DRINKS
            ['category' => 'Drinks',  'name' => 'Fresh Mango Lassi',          'description' => 'Thick creamy yogurt blended with fresh Bangladeshi mangoes. Sweet and refreshing.',                                   'price' => 80,  'discount_price' => null,  'rating' => 4.8, 'is_featured' => false, 'is_popular' => true,  'is_veg' => true,  'calories' => 220,  'prep_time' => 5],
            ['category' => 'Drinks',  'name' => 'Oreo Milkshake',             'description' => 'Rich blended milkshake with Oreo cookies and vanilla ice cream. Topped with cream.',                                  'price' => 120, 'discount_price' => null,  'rating' => 4.7, 'is_featured' => false, 'is_popular' => true,  'is_veg' => true,  'calories' => 550,  'prep_time' => 5],
        ];

        foreach ($foods as $food) {
            Food::create([
                'category_id'    => $cat($food['category']),
                'name'           => $food['name'],
                'slug'           => Str::slug($food['name']),
                'description'    => $food['description'],
                'price'          => $food['price'],
                'discount_price' => $food['discount_price'],
                'rating'         => $food['rating'],
                'rating_count'   => rand(50, 500),
                'calories'       => $food['calories'],
                'is_featured'    => $food['is_featured'],
                'is_popular'     => $food['is_popular'],
                'is_available'   => true,
                'is_veg'         => $food['is_veg'],
                'prep_time'      => $food['prep_time'],
            ]);
        }
    }
}
