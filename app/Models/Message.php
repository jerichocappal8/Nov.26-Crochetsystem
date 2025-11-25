<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    // Defining fillable attributes to allow mass assignment
    protected $fillable = ['order_id', 'from_admin', 'body'];

    // Cast 'from_admin' to boolean and 'created_at'/'updated_at' to datetime
    protected $casts = [
        'from_admin' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // The 'order' relationship with the Order model
    public function order()
    {
        return $this->belongsTo(\App\Models\Order::class);
    }
    public function images()
    {
    return $this->hasMany(\App\Models\MessageImage::class);
}

    /**
     * Scope a query to include only messages from admin.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFromAdmin($query)
    {
        return $query->where('from_admin', true);
    }

    /**
     * Scope a query to include only messages from the customer.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFromCustomer($query)
    {
        return $query->where('from_admin', false);
    }
}
