<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'password',
        'is_verified',
        'refresh_token',
        'refresh_token_expires_at'
    ];

    protected $hidden = [
        'password',
        'refresh_token',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'refresh_token_expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function farmer(): HasOne
    {
        return $this->hasOne(Farmer::class, 'user_id');
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class, 'user_id');
    }

    // Helper methods
    public function isFarmer(): bool
    {
        return $this->role === 'farmer';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
