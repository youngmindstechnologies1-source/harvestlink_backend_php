<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpLog extends Model
{
    protected $table = 'otp_logs';
    protected $fillable = [
        'phone',
        'email',
        'otp_hash',
        'type',
        'expires_at'
    ];

    protected $hidden = [
        'otp_hash',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Scopes
    public function scopeValid($query)
    {
        return $query->where('expires_at', '>', now());
    }

    public function scopeByPhone($query, $phone)
    {
        return $query->where('phone', $phone);
    }

    public function scopeByEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    public function isExpired(): bool
    {
        return $this->expires_at <= now();
    }
}
