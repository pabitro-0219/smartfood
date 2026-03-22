<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'customer_name', 'customer_email',
        'customer_phone', 'delivery_address', 'delivery_city',
        'subtotal', 'delivery_charge', 'discount', 'total',
        'status', 'payment_method', 'notes', 'delivered_at',
    ];

    protected $casts = ['delivered_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public static function generateOrderNumber()
    {
        $prefix = 'SF-' . date('Ymd') . '-';
        $last = self::whereDate('created_at', today())
                    ->orderBy('id', 'desc')->first();
        $next = $last ? (intval(substr($last->order_number, -3)) + 1) : 1;
        return $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);
    }

    public function statusBadge()
    {
        $badges = [
            'pending'          => '<span class="badge badge-warning">⏳ Pending</span>',
            'confirmed'        => '<span class="badge badge-info">✅ Confirmed</span>',
            'cooking'          => '<span class="badge badge-primary">👨‍🍳 Cooking</span>',
            'out_for_delivery' => '<span class="badge badge-secondary">🛵 On the way</span>',
            'delivered'        => '<span class="badge badge-success">📦 Delivered</span>',
            'cancelled'        => '<span class="badge badge-danger">❌ Cancelled</span>',
        ];
        return $badges[$this->status] ?? '<span class="badge">' . $this->status . '</span>';
    }
}
