<?php

return [
    'users' => [
        'id' => 'BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT',
        'name' => 'VARCHAR(100)',
        'email' => 'VARCHAR(255) UNIQUE SPARSE',
        'phone' => 'VARCHAR(20) UNIQUE SPARSE',
        'role' => "ENUM('farmer', 'customer', 'admin') NOT NULL",
        'password' => 'VARCHAR(255)',
        'is_verified' => 'BOOLEAN DEFAULT 0',
        'refresh_token' => 'TEXT',
        'refresh_token_expires_at' => 'DATETIME',
        'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        'updated_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
    ],
];
?>
