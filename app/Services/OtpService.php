<?php

namespace App\Services;

use App\Models\OtpLog;
use Exception;

class OtpService
{
    private $msg91AuthKey;
    private $msg91TemplateId;
    private $msg91SenderId;

    public function __construct()
    {
        $this->msg91AuthKey = env('MSG91_AUTH_KEY');
        $this->msg91TemplateId = env('MSG91_TEMPLATE_ID');
        $this->msg91SenderId = env('MSG91_SENDER_ID', 'HVSTLK');
    }

    /**
     * Generate 6-digit OTP
     */
    public function generateOtp(): string
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Hash OTP using SHA256
     */
    public function hashOtp($otp): string
    {
        return hash('sha256', $otp);
    }

    /**
     * Verify OTP
     */
    public function verifyOtp($phone, $otp): bool
    {
        $otpLog = OtpLog::byPhone($phone)
            ->valid()
            ->latest()
            ->first();

        if (!$otpLog) {
            return false;
        }

        return $this->hashOtp($otp) === $otpLog->otp_hash;
    }

    /**
     * Send OTP via SMS (MSG91)
     */
    public function sendOtpViaSms($phone, $otp): bool
    {
        if (env('APP_ENV') !== 'production') {
            // Log OTP in development
            \Log::info("OTP for $phone: $otp");
            return true;
        }

        try {
            $message = "Your HarvestLink OTP is: $otp. Valid for 5 minutes.";
            
            // MSG91 API endpoint
            $url = "https://api.msg91.com/apiv5/flow/";
            
            $payload = [
                'authkey' => $this->msg91AuthKey,
                'route' => 'otp',
                'type' => 'json',
                'mobiles' => $phone,
                'message' => $message,
                'sender' => $this->msg91SenderId,
                'template_id' => $this->msg91TemplateId,
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);

            $response = curl_exec($ch);
            curl_close($ch);

            return $response !== false;
        } catch (Exception $e) {
            \Log::error('MSG91 SMS Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create OTP Log
     */
    public function createOtpLog($phone, $otp, $type = 'sms'): OtpLog
    {
        // Delete existing unexpired OTP
        OtpLog::byPhone($phone)->delete();

        return OtpLog::create([
            'phone' => $phone,
            'otp_hash' => $this->hashOtp($otp),
            'type' => $type,
            'expires_at' => now()->addMinutes(5),
        ]);
    }

    /**
     * Check for throttling (prevent OTP spam)
     */
    public function isThrottled($phone, $cooldownSeconds = 60): bool
    {
        $recentOtp = OtpLog::byPhone($phone)
            ->where('created_at', '>', now()->subSeconds($cooldownSeconds))
            ->exists();

        return $recentOtp;
    }
}
