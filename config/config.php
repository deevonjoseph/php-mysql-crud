<?php

declare(strict_types=1);

/**
 * Application configuration (plain data — no side effects).
 *
 * Every value is read from an environment variable so the *same* code can run
 * unchanged in three places:
 *   1. Local Docker development   (see docker-compose.yml)
 *   2. Local XAMPP / MAMP          (set the values in .env or your vhost)
 *   3. The cloud                   (Render web service + Aiven MySQL)
 *
 * Nothing secret is hard-coded, which keeps the repository safe to publish.
 *
 * NOTE: the `env()` helper this file relies on is defined in src/helpers.php,
 * which is always loaded (require_once) before this file is evaluated.
 */

return [
    'app' => [
        'name'  => env('APP_NAME', 'Student Records'),
        'debug' => filter_var(env('APP_DEBUG', 'true'), FILTER_VALIDATE_BOOLEAN),
    ],
    'db' => [
        'host'    => env('DB_HOST', '127.0.0.1'),
        'port'    => (int) env('DB_PORT', 3306),
        'name'    => env('DB_NAME', 'students_db'),
        'user'    => env('DB_USER', 'root'),
        'pass'    => env('DB_PASS', ''),
        'charset' => 'utf8mb4',
        // Aiven (and most managed MySQL providers) require TLS.
        'ssl'     => filter_var(env('DB_SSL', 'false'), FILTER_VALIDATE_BOOLEAN),
        // Optional path to the provider's CA certificate (e.g. Aiven's ca.pem).
        'ssl_ca'  => env('DB_SSL_CA'),
    ],
];
