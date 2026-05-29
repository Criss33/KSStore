<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'minimum_amount', 'usage_limit', 'used_count', 'starts_at', 'expires_at', 'is_active'];

    protected $casts = ['starts_at' => 'datetime', 'expires_at' => 'datetime', 'is_active' => 'boolean'];

    public function discountFor(float $subtotal): float
    {
        if (! $this->is_active || $subtotal < (float) $this->minimum_amount) {
            return 0;
        }

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return 0;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return 0;
        }

        return $this->type === 'fixed'
            ? min((float) $this->value, $subtotal)
            : round($subtotal * ((float) $this->value / 100), 2);
    }
}
