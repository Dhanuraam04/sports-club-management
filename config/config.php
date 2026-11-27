<?php
/**
 * Application Configuration & Environment Loader
 *
 * Loads environment variables from system env (Render/Docker/Cloud)
 * or a local .env file, and defines application-wide constants.
 */

declare(strict_types=1);

// Load local .env file if present (for local XAMPP / dev environments)
$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
if (is_file($envFile) && is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines !== false) {
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || strpos($trimmed, '#') === 0) {
                continue;
            }
            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }
            $key = trim(substr($trimmed, 0, $eqPos));
            $val = trim(substr($trimmed, $eqPos + 1));
            if (
                (substr($val, 0, 1) === '"' && substr($val, -1) === '"') ||
                (substr($val, 0, 1) === "'" && substr($val, -1) === "'")
            ) {
                $val = substr($val, 1, -1);
            }
            if ($key !== '' && getenv($key) === false) {
                putenv("{$key}={$val}");
                $_ENV[$key] = $val;
            }
        }
    }
}

/**
 * Helper to fetch environment variable with fallback default.
 */
function env_val(string $key, string $default = ''): string
{
    $val = getenv($key);
    if ($val === false || $val === '') {
        return $_ENV[$key] ?? $default;
    }
    return (string) $val;
}

// Application settings
define('APP_NAME', env_val('APP_NAME', 'Apex Sports Club'));
define('APP_TAGLINE', 'Elevate Your Game. Train Like a Champion.');
define('APP_ENV', env_val('APP_ENV', 'local'));
define('CLUB_EMAIL', 'contact@apexsportsclub.com');
define('CLUB_PHONE', '+91 98765 43210');
define('CLUB_ADDRESS', 'Apex Sports Complex, University Road, Sector 14');

// Database settings (compatible with XAMPP defaults & Cloud MySQL env vars)
define('DB_HOST', env_val('DB_HOST', '127.0.0.1'));
define('DB_PORT', env_val('DB_PORT', '3306'));
define('DB_NAME', env_val('DB_NAME', 'sports_club_db'));
define('DB_USER', env_val('DB_USER', 'root'));
define('DB_PASS', env_val('DB_PASS', ''));
define('DB_SSL_CA', env_val('DB_SSL_CA', ''));

// Auto-detect BASE_PATH so both XAMPP (/sports-club-management) and Render (/) work seamlessly
$docRootReal = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$projRootReal = realpath(dirname(__DIR__));
$basePath = '';

if ($docRootReal !== false && $projRootReal !== false) {
    $docRootNorm = str_replace('\\', '/', $docRootReal);
    $projRootNorm = str_replace('\\', '/', $projRootReal);
    if (stripos($projRootNorm, $docRootNorm) === 0) {
        $basePath = substr($projRootNorm, strlen($docRootNorm));
    }
}

$basePath = '/' . trim($basePath, '/');
if ($basePath === '/') {
    $basePath = '';
}
define('BASE_PATH', $basePath);
