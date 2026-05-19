<?php

return [
    'jwt_secret' => env('JWT_SECRET'),
    'jwt_algorithm' => env('JWT_ALGORITHM', 'HS256'),
    'jwt_access_expiry' => (int) env('JWT_ACCESS_EXPIRY', 900), // 15 minutes
    'jwt_refresh_expiry' => (int) env('JWT_REFRESH_EXPIRY', 604800), // 7 days
];
