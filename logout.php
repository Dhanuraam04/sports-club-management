<?php
/**
 * Logout Handler - Securely destroys the active PHP session
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        (bool) $params['secure'],
        (bool) $params['httponly']
    );
}

session_destroy();

// Re-start clean session solely to show logout confirmation flash
session_start();
set_flash('info', 'You have been logged out securely.');
redirect_to('login.php');
