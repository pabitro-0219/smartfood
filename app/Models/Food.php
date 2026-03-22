<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Food extends Model
{
    // Explicitly set table name to avoid any confusion
    protected $table = 'foods';

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'price',
        'discount_price', 'image', 'rating', 'rating_count',
        'calories', 'is_featured', 'is_popular', 'is_available',
        'is_veg', 'prep_time',
    ];

    protected $casts = [
        'is_featured'    => 'boolean',
        'is_popular'     => 'boolean',
        'is_available'   => 'boolean',
        'is_veg'         => 'boolean',
        'price'          => 'decimal:2',
        'discount_price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($food) {
            if (empty($food->slug)) {
                $food->slug = Str::slug($food->name);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function imageUrl()
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : 'https://placehold.co/400x300/FF6B35/white?text=' . urlencode($this->name);
    }

    public function effectivePrice()
    {
        return $this->discount_price ?? $this->price;
    }

    public function isOnSale()
    {
        return !is_null($this->discount_price) && $this->discount_price < $this->price;
    }

    public function discountPercent()
    {
        if (!$this->isOnSale()) return 0;
        return round((($this->price - $this->discount_price) / $this->price) * 100);
    }

    public function scopeFeatured($query) { return $query->where('is_featured', true); }
    public function scopePopular($query)  { return $query->where('is_popular', true); }
    public function scopeAvailable($query){ return $query->where('is_available', true); }
}
