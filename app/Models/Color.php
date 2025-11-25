<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Color extends Model
{
    use HasFactory;

    protected $fillable = ['name','hex'];

    public function products()
    {
        return $this->belongsToMany(\App\Models\Product::class, 'color_product')
                    ->withTimestamps()
                    ->withPivot('stock','sku');
    }
}
