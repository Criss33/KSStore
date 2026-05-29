<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['user_id', 'type', 'name', 'phone', 'country', 'state', 'city', 'postal_code', 'line_one', 'line_two', 'is_default'];

    protected $casts = ['is_default' => 'boolean'];
}
