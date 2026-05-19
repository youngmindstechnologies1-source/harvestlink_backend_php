<?php

// Database connection setup
$host = env('DB_HOST');
$db = env('DB_DATABASE');
$user = env('DB_USERNAME');
$pass = env('DB_PASSWORD');
$port = env('DB_PORT', 3306);

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    
    // Create tables from migration file if they don't exist
    $migrationSql = file_get_contents(__DIR__ . '/migrations/001_create_all_tables.sql');
    foreach (explode(';', $migrationSql) as $statement) {
        if (trim($statement)) {
            $pdo->exec($statement);
        }
    }
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Make PDO globally available
global $db_connection;
$db_connection = $pdo;
