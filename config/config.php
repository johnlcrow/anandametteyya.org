<?php

declare(strict_types=1);

/**
 * Application settings. Values come from .env (see .env.example);
 * the defaults below apply when a key is missing.
 */
return [
    'app' => [
        'env'   => env('APP_ENV', 'production'),
        'debug' => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL),
        'url'   => rtrim((string) env('APP_URL', ''), '/'),
        'name'  => env('APP_NAME', 'Ananda Metteyya'),
    ],
    'db' => [
        'host'    => env('DB_HOST', '127.0.0.1'),
        'port'    => (int) env('DB_PORT', '3306'),
        'name'    => env('DB_NAME', 'anandametteyya'),
        'user'    => env('DB_USER', 'root'),
        'pass'    => env('DB_PASS', ''),
        'charset' => 'utf8mb4',
    ],
];
