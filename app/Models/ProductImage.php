<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'path',
        'is_primary',
        'color_id', // image can optionally be tied to a specific color
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // link each image to a specific color (optional)
    public function color()
    {
        return $this->belongsTo(Color::class);
    }
}
