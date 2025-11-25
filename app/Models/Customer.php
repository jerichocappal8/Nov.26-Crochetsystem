<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use App\Models\Order;

class Customer extends Authenticatable
{
    use Notifiable;

    // allow profile fields
    protected $fillable = [
        'name',
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'password',
        'phone',
        'address',
        'province_id',
        'city_id',
        'barangay_id',
        'house_number',
        'street',
        'postal_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Password mutator: only hash when necessary.
     * If a raw password is provided it will be hashed; if already hashed it won't be rehashed.
     */
    public function setPasswordAttribute($value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $this->attributes['password'] =
            Hash::needsRehash($value) ? Hash::make($value) : $value;
    }
}
