<?php
/**
 * MySQL Database Connection (PDO)
 *
 * Uses prepared statements with emulated prepares disabled for SQL injection protection.
 * Supports optional SSL CA certificate for cloud-hosted MySQL providers (e.g., Aiven, TiDB).
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Returns a singleton PDO instance connected to sports_club_db.
 *
 * @throws PDOException When connection fails.
 */
function get_db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        DB_HOST,
        DB_PORT,
        DB_NAME
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    if (DB_SSL_CA !== '' && is_file(DB_SSL_CA)) {
        $options[PDO::MYSQL_ATTR_SSL_CA] = DB_SSL_CA;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    }

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        error_log('Database connection error: ' . $e->getMessage());
        if (APP_ENV === 'local') {
            die(
                '<div style="font-family:system-ui,sans-serif;max-width:640px;margin:48px auto;padding:24px;border-radius:12px;background:#0a1628;color:#f8fafc;border:1px solid #1e3a5f;">'
                . '<h2 style="color:#00e676;margin-top:0;">Database Connection Error</h2>'
                . '<p>Could not connect to MySQL database <strong>' . htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') . '</strong>.</p>'
                . '<p style="color:#94a3b8;font-size:14px;">Ensure MySQL is running and import <code>database/sports_club_db.sql</code> via phpMyAdmin or CLI. Check <code>config/config.php</code> or <code>.env</code> credentials.</p>'
                . '<pre style="background:#060e1a;padding:12px;border-radius:8px;overflow:auto;color:#fca5a5;">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>'
                . '</div>'
            );
        }
        http_response_code(500);
        die('A database service error occurred. Please try again later.');
    }

    return $pdo;
}
