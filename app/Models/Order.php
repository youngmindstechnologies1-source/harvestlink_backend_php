<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'customer_id',
        'farmer_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_amount',
        'status',
        'payment_status',
        'payment_id',
        'delivery_address',
        'delivery_location_latitude',
        'delivery_location_longitude',
        'expected_delivery_date',
        'delivered_at',
        'notes'
    ];

    protected $casts = [
        'quantity' => 'float',
        'unit_price' => 'float',
        'total_amount' => 'float',
        'delivery_location_latitude' => 'float',
        'delivery_location_longitude' => 'float',
        'expected_delivery_date' => 'date',
        'delivered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }
}
