<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farmer extends Model
{
    protected $table = 'farmers';
    protected $fillable = [
        'user_id',
        'state',
        'district',
        'village',
        'farm_name',
        'crops',
        'total_area_sqft',
        'harvesting_period',
        'is_organic',
        'certifications',
        'bank_account_number',
        'ifsc_code',
        'account_holder_name',
        'mandi_code',
        'rating',
        'reviews_count'
    ];

    protected $casts = [
        'crops' => 'array',
        'certifications' => 'array',
        'is_organic' => 'boolean',
        'total_area_sqft' => 'float',
        'rating' => 'float',
        'reviews_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Scopes
    public function scopeVerified($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('is_verified', true);
        });
    }

    public function scopeOrganic($query)
    {
        return $query->where('is_organic', true);
    }
}
