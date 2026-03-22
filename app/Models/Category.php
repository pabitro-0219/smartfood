<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'image', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function foods()
    {
        return $this->hasMany(Food::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function imageUrl()
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/category-placeholder.jpg');
    }
}
