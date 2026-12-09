<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

/**
 * Thin PDO wrapper that exposes a single shared connection.
 *
 * Using PDO with emulated prepares disabled gives us real, server-side
 * prepared statements — the primary defence against SQL injection.
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $config = app_config();
        $db     = $config['db'];

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $db['host'],
            $db['port'],
            $db['name'],
            $db['charset']
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 10,
        ];

        if ($db['ssl']) {
            // Tell the driver to negotiate TLS. If a CA file is supplied we
            // verify the server certificate; otherwise TLS is still used.
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = $db['ssl_ca'] ? true : false;

            if ($db['ssl_ca'] && is_file($db['ssl_ca'])) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $db['ssl_ca'];
            }
        }

        try {
            self::$pdo = new PDO($dsn, $db['user'], $db['pass'], $options);
        } catch (PDOException $e) {
            http_response_code(500);

            if ($config['app']['debug']) {
                exit('Database connection failed: ' . htmlspecialchars($e->getMessage()));
            }

            exit('Database connection failed. Please try again later.');
        }

        return self::$pdo;
    }
}
