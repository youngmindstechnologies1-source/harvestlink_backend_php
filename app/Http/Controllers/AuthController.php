<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Farmer;
use App\Models\Customer;
use App\Services\JWTService;
use App\Services\OtpService;
use App\Utils\EncryptionUtil;

class AuthController
{
    protected $jwtService;
    protected $otpService;
    protected $encryptionUtil;

    public function __construct()
    {
        $this->jwtService = new JWTService();
        $this->otpService = new OtpService();
        $this->encryptionUtil = new EncryptionUtil();
    }

    /**
     * POST /api/auth/send-otp
     * Send OTP to phone number
     */
    public function sendOtp()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['phone'])) {
            return $this->jsonResponse(['error' => 'Phone number is required'], 400);
        }

        $phone = $data['phone'];

        // Validate phone format
        if (!preg_match('/^\+91\d{10}$/', $phone)) {
            return $this->jsonResponse([
                'error' => 'Invalid phone format. Use +91XXXXXXXXXX format.'
            ], 400);
        }

        // Check for throttling
        if ($this->otpService->isThrottled($phone, 60)) {
            return $this->jsonResponse([
                'error' => 'Please wait before requesting another OTP'
            ], 429);
        }

        // Generate OTP
        $otp = $this->otpService->generateOtp();
        
        // Create OTP log
        $this->otpService->createOtpLog($phone, $otp, 'sms');

        // Send OTP
        $sent = $this->otpService->sendOtpViaSms($phone, $otp);

        if (!$sent && env('APP_ENV') === 'production') {
            return $this->jsonResponse([
                'error' => 'Failed to send OTP. Please try again.'
            ], 500);
        }

        return $this->jsonResponse([
            'message' => 'OTP sent successfully',
            'code' => 200
        ], 200);
    }

    /**
     * POST /api/auth/verify-otp
     * Verify OTP and get temporary token
     */
    public function verifyOtp()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['phone'], $data['otp'])) {
            return $this->jsonResponse([
                'error' => 'Phone and OTP are required'
            ], 400);
        }

        $phone = $data['phone'];
        $otp = $data['otp'];

        // Verify OTP
        if (!$this->otpService->verifyOtp($phone, $otp)) {
            return $this->jsonResponse([
                'error' => 'Invalid or expired OTP'
            ], 401);
        }

        return $this->jsonResponse([
            'message' => 'OTP verified',
            'code' => 200
        ], 200);
    }

    /**
     * POST /api/auth/register
     * Register new user (farmer or customer)
     */
    public function register()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        // Validate required fields
        $required = ['phone', 'otp', 'name', 'role', 'password'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                return $this->jsonResponse([
                    'error' => "$field is required"
                ], 400);
            }
        }

        // Verify OTP first
        if (!$this->otpService->verifyOtp($data['phone'], $data['otp'])) {
            return $this->jsonResponse([
                'error' => 'Invalid or expired OTP'
            ], 401);
        }

        // Check if user exists
        $existingUser = User::where('phone', $data['phone'])->first();
        if ($existingUser) {
            return $this->jsonResponse([
                'error' => 'User already registered'
            ], 409);
        }

        // Create user
        $user = new User();
        $user->phone = $data['phone'];
        $user->email = $data['email'] ?? null;
        $user->name = $data['name'];
        $user->role = $data['role']; // 'farmer' or 'customer'
        $user->password = password_hash($data['password'], PASSWORD_BCRYPT);
        $user->is_verified = true;
        $user->save();

        // Create role-specific profile
        if ($data['role'] === 'farmer') {
            Farmer::create(['user_id' => $user->id]);
        } else {
            Customer::create(['user_id' => $user->id]);
        }

        // Generate tokens
        $accessToken = $this->jwtService->generateAccessToken($user->id, $user->role);
        $refreshToken = $this->jwtService->generateRefreshToken($user->id);

        // Save refresh token
        $user->refresh_token = $this->encryptionUtil->encrypt($refreshToken);
        $user->refresh_token_expires_at = date('Y-m-d H:i:s', strtotime('+7 days'));
        $user->save();

        return $this->jsonResponse([
            'message' => 'User registered successfully',
            'user' => $user,
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
        ], 201);
    }

    /**
     * POST /api/auth/login
     * Login user with phone and password
     */
    public function login()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['phone'], $data['password'])) {
            return $this->jsonResponse([
                'error' => 'Phone and password are required'
            ], 400);
        }

        $user = User::where('phone', $data['phone'])->first();

        if (!$user || !password_verify($data['password'], $user->password)) {
            return $this->jsonResponse([
                'error' => 'Invalid credentials'
            ], 401);
        }

        // Generate tokens
        $accessToken = $this->jwtService->generateAccessToken($user->id, $user->role);
        $refreshToken = $this->jwtService->generateRefreshToken($user->id);

        // Save refresh token
        $user->refresh_token = $this->encryptionUtil->encrypt($refreshToken);
        $user->refresh_token_expires_at = date('Y-m-d H:i:s', strtotime('+7 days'));
        $user->save();

        return $this->jsonResponse([
            'message' => 'Login successful',
            'user' => $user,
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
        ], 200);
    }

    /**
     * POST /api/auth/refresh-token
     * Refresh access token
     */
    public function refreshToken()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['refresh_token'])) {
            return $this->jsonResponse([
                'error' => 'Refresh token is required'
            ], 400);
        }

        $decoded = $this->jwtService->verifyToken($data['refresh_token']);

        if (!$decoded || ($decoded->type ?? null) !== 'refresh') {
            return $this->jsonResponse([
                'error' => 'Invalid refresh token'
            ], 401);
        }

        $user = User::find($decoded->userId);
        if (!$user) {
            return $this->jsonResponse([
                'error' => 'User not found'
            ], 404);
        }

        // Generate new access token
        $newAccessToken = $this->jwtService->generateAccessToken($user->id, $user->role);

        return $this->jsonResponse([
            'access_token' => $newAccessToken,
            'expires_in' => 900,
        ], 200);
    }

    /**
     * POST /api/auth/logout
     * Logout user (clear refresh token)
     */
    public function logout()
    {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        
        if (empty($authHeader)) {
            return $this->jsonResponse([
                'error' => 'Authorization header missing'
            ], 401);
        }

        $token = str_replace('Bearer ', '', $authHeader);
        $decoded = $this->jwtService->verifyToken($token);

        if (!$decoded) {
            return $this->jsonResponse([
                'error' => 'Invalid token'
            ], 401);
        }

        $user = User::find($decoded->userId);
        if ($user) {
            $user->refresh_token = null;
            $user->refresh_token_expires_at = null;
            $user->save();
        }

        return $this->jsonResponse([
            'message' => 'Logout successful'
        ], 200);
    }

    /**
     * Helper function to return JSON response
     */
    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
