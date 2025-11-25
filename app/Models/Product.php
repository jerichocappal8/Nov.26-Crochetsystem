<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'stock_level',
        'image_url',
        'category',
        'price_cents',
        'sku',
        'available_colors',
    ];

    protected $casts = [
        'available_colors' => 'array',
        'price_cents'      => 'integer',
    ];

    protected $appends = [
        'price',
    ];

    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('id');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * New: Many-to-many relation to colors (pivot: color_product).
     * Adjust the pivot name here if your pivot table is named differently.
     */
    public function colors()
    {
        return $this->belongsToMany(\App\Models\Color::class, 'color_product')
                    ->withTimestamps()
                    ->withPivot('stock','sku');
    }

    public function getPriceAttribute(): float
    {
        return ($this->price_cents ?? 0) / 100;
    }

    public function setPriceAttribute($value): void
    {
        if ($value === null || $value === '') {
            $this->attributes['price_cents'] = 0;
            return;
        }

        $float = (float) $value;
        $this->attributes['price_cents'] = (int) round($float * 100);
    }
    public function reviews()
{
    return $this->hasMany(Review::class); // assumes model App\Models\Review
}
}
