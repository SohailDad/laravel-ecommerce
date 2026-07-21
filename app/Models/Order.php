<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'customer_name', 'email', 'phone',
        'shipping_address', 'subtotal', 'shipping_cost', 'total',
        'payment_method', 'payment_status', 'status', 'notes',
        'stripe_checkout_session_id', 'stripe_payment_intent_id',
        'order_confirmation_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total' => 'decimal:2',
            'order_confirmation_sent_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
