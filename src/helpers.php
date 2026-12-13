<?php

declare(strict_types=1);

/**
 * Shared helpers: environment access, configuration, escaping, CSRF,
 * flash messages and small view utilities.
 *
 * Loaded with require_once so the functions here are declared exactly once
 * per request.
 */

if (!function_exists('env')) {
    /**
     * Read an environment variable (falls back to a default when unset/empty).
     */
    function env(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);

        if ($value === false || $value === '') {
            return $default;
        }

        return $value;
    }
}

// In production (APP_DEBUG not enabled) never render raw PHP errors or stack
// traces to visitors — they can leak file paths and database details.
if (env('APP_DEBUG', 'false') !== 'true') {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
}

if (!function_exists('app_config')) {
    /**
     * Return the application configuration array (loaded and cached once).
     */
    function app_config(): array
    {
        static $config = null;

        if ($config === null) {
            $config = require __DIR__ . '/../config/config.php';
        }

        return $config;
    }
}

if (!function_exists('h')) {
    /**
     * Escape a value for safe output in HTML. EVERY piece of dynamic data that
     * reaches the browser must pass through this to prevent XSS.
     */
    function h(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('session_start_once')) {
    function session_start_once(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get (creating it once if needed) the CSRF token for this session.
     */
    function csrf_token(): string
    {
        session_start_once();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(?string $token): bool
    {
        session_start_once();

        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('csrf_protect')) {
    /**
     * Abort with HTTP 403 when the submitted CSRF token is missing or invalid.
     */
    function csrf_protect(?string $token): void
    {
        if (!csrf_verify($token)) {
            http_response_code(403);
            exit('Invalid or expired form token. Please go back and try again.');
        }
    }
}

if (!function_exists('flash')) {
    /**
     * Queue a one-time flash message ('success' or 'error').
     */
    function flash(string $type, string $message): void
    {
        session_start_once();
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }
}

if (!function_exists('take_flashes')) {
    /**
     * Return all queued flash messages and clear them.
     */
    function take_flashes(): array
    {
        session_start_once();
        $flashes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return $flashes;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }
}
