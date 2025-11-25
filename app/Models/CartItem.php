<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $table = 'cart_items';

    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
        'color',
        'color_id',
        'color_hex',
        // add any other JSON / meta columns you have
    ];

    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class);
    }

    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class); // adapt if your user model differs
    }
}
