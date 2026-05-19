<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'farmer_id',
        'name',
        'description',
        'category',
        'price_per_unit',
        'unit',
        'available_quantity',
        'min_order_quantity',
        'harvest_date',
        'image_url',
        'is_available'
    ];

    protected $casts = [
        'price_per_unit' => 'float',
        'available_quantity' => 'float',
        'min_order_quantity' => 'float',
        'harvest_date' => 'date',
        'is_available' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
