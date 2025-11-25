<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Review extends Model
{
    protected $table = 'reviews';

    // fields you actually write into
    protected $fillable = [
        'product_id',
        'customer_id',
        'order_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    /**
     * Backward-compat: if DB still has `score`, read it.
     * Once you rename the column to `rating`, this continues to work.
     */
    protected function rating(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attr) =>
                $value ?? ($attr['score'] ?? null),
            set: fn ($value) => ['rating' => (int) $value]
        );
    }

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // ✅ New: photos attached to this review
    public function photos()
    {
        return $this->hasMany(RatingPhoto::class);
    }
}
