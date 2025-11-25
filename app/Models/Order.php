<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    /**
     * Mass assignable attributes.
     * Includes payment method and gcash_reference so these values
     * provided by the user are persisted when creating/updating orders.
     */
    protected $fillable = [
        'customer_id',
        'status',
        'shipping_address',
        'house_number',
        'street',
        'barangay',
        'city',
        'province',
        'postal_code',
        'total_cents',

        // added fields
        'payment_method',
        'gcash_reference',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Order status constants
    public const PENDING    = 'pending';
    public const PAID       = 'paid';
    public const SHIPPED    = 'shipped';
    public const IN_TRANSIT = 'in_transit';
    public const COMPLETED  = 'completed';
    public const CANCELED   = 'canceled';

    // Relations

    /**
     * Order items (one-to-many).
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Payment record (one-to-one).
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Owning customer (many orders -> one customer).
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Messages related to this order.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    /**
     * One review attached to this order (if you allow one review per order).
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
     * If you allow multiple reviews per order (uncommon), keep this as well.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Total amount as float (in main currency units).
     */
    public function getTotalAttribute(): float
    {
        return ($this->total_cents ?? 0) / 100;
    }

    /**
     * Human friendly status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    /**
     * Human friendly payment method label (optional helper).
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return $this->payment_method ? ucfirst(str_replace('_', ' ', $this->payment_method)) : '—';
    }

    /**
     * Recalculate total_cents from order items (does not save automatically).
     */
    public function recalcTotals(): static
    {
        $sum = (int) $this->items()
            ->selectRaw('COALESCE(SUM(quantity * price_cents), 0) as c')
            ->value('c');

        $this->total_cents = $sum;
        return $this;
    }

    // Query scopes
    public function scopePending($q)
    {
        return $q->where('status', self::PENDING);
    }

    public function scopeInTransit($q)
    {
        return $q->where('status', self::IN_TRANSIT);
    }

    public function scopeOpen($q)
    {
        return $q->whereIn('status', [self::PENDING, self::PAID, self::SHIPPED, self::IN_TRANSIT]);
    }
}
