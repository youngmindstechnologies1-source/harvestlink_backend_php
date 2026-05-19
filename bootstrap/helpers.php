<?php
/**
 * Environment configuration helper
 * Loads and validates environment variables
 */

function env($key, $default = null) {
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    return $value !== false ? $value : $default;
}

function config($key, $default = null) {
    $parts = explode('.', $key);
    $file = $parts[0];
    $setting = $parts[1] ?? null;

    if (!file_exists(__DIR__ . "/../config/$file.php")) {
        return $default;
    }

    $config = require __DIR__ . "/../config/$file.php";

    if ($setting) {
        return $config[$setting] ?? $default;
    }

    return $config;
}

function now() {
    return new DateTime();
}

function response($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    return json_encode($data);
}

function log_info($message) {
    $logFile = __DIR__ . '/../storage/logs/app.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] INFO: $message\n", FILE_APPEND);
}

function log_error($message) {
    $logFile = __DIR__ . '/../storage/logs/app.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] ERROR: $message\n", FILE_APPEND);
}
