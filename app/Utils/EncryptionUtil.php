<?php

namespace App\Utils;

class EncryptionUtil
{
    private $encryptionKey;
    private $algorithm = 'AES-256-CBC';

    public function __construct()
    {
        $this->encryptionKey = hex2bin(env('APP_ENCRYPTION_KEY'));
        if (strlen($this->encryptionKey) !== 32) {
            throw new \Exception('Encryption key must be 32 bytes (256 bits) for AES-256');
        }
    }

    /**
     * Encrypt data
     */
    public function encrypt($data): string
    {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->algorithm));
        $encrypted = openssl_encrypt($data, $this->algorithm, $this->encryptionKey, 0, $iv);
        
        // Return base64 encoded IV + encrypted data
        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt data
     */
    public function decrypt($encryptedData): ?string
    {
        try {
            $data = base64_decode($encryptedData);
            $ivLength = openssl_cipher_iv_length($this->algorithm);
            $iv = substr($data, 0, $ivLength);
            $encrypted = substr($data, $ivLength);
            
            return openssl_decrypt($encrypted, $this->algorithm, $this->encryptionKey, 0, $iv);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Hash sensitive data (one-way)
     */
    public function hashSHA256($data): string
    {
        return hash('sha256', $data);
    }
}
