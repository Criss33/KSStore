<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'order_number', 'invoice_number', 'invoiced_at', 'status', 'payment_status', 'payment_method', 'coupon_code', 'subtotal', 'discount_total', 'shipping_total', 'tax_total', 'total', 'shipping_address', 'notes'];

    protected $casts = ['shipping_address' => 'array', 'invoiced_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
