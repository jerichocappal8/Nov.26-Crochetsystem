<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Province has many cities (municipalities).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cities()
    {
        return $this->hasMany(City::class);
    }

    /**
     * (Optional) If you want to get all barangays under the province via cities:
     *
     * Example usage: $province->barangays
     */
    public function barangays()
    {
        return $this->hasManyThrough(
            Barangay::class,
            City::class,
            'province_id', // Foreign key on cities table...
            'city_id',     // Foreign key on barangays table...
            'id',          // Local key on provinces table...
            'id'           // Local key on cities table...
        );
    }
}
