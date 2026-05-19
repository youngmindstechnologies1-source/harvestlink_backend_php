<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class JWTService
{
    private $secret;
    private $algorithm;
    private $accessExpiry;
    private $refreshExpiry;

    public function __construct()
    {
        $this->secret = env('JWT_SECRET');
        $this->algorithm = env('JWT_ALGORITHM', 'HS256');
        $this->accessExpiry = (int) env('JWT_ACCESS_EXPIRY', 900);
        $this->refreshExpiry = (int) env('JWT_REFRESH_EXPIRY', 604800);
    }

    /**
     * Generate Access Token (15 minutes default)
     */
    public function generateAccessToken($userId, $role): string
    {
        $issuedAt = time();
        $expire = $issuedAt + $this->accessExpiry;

        $payload = [
            'iat' => $issuedAt,
            'exp' => $expire,
            'userId' => $userId,
            'role' => $role,
            'type' => 'access',
        ];

        return JWT::encode($payload, $this->secret, $this->algorithm);
    }

    /**
     * Generate Refresh Token (7 days default)
     */
    public function generateRefreshToken($userId): string
    {
        $issuedAt = time();
        $expire = $issuedAt + $this->refreshExpiry;

        $payload = [
            'iat' => $issuedAt,
            'exp' => $expire,
            'userId' => $userId,
            'type' => 'refresh',
        ];

        return JWT::encode($payload, $this->secret, $this->algorithm);
    }

    /**
     * Verify Token
     */
    public function verifyToken($token): ?object
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, $this->algorithm));
            return $decoded;
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Extract User ID from Token
     */
    public function getUserIdFromToken($token): ?int
    {
        $decoded = $this->verifyToken($token);
        return $decoded ? $decoded->userId : null;
    }

    /**
     * Check if token is valid and not expired
     */
    public function isTokenValid($token): bool
    {
        return $this->verifyToken($token) !== null;
    }
}
