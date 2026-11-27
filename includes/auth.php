<?php
/**
 * Authentication, Session Management, CSRF Protection, and Utility Helpers
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_PATH !== '' ? BASE_PATH . '/' : '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Escapes output safely for HTML contexts (XSS prevention).
 */
function e(?string $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Builds an internal URL relative to BASE_PATH.
 */
function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return BASE_PATH . '/' . $clean;
}

/**
 * Redirects to an internal path and exits immediately.
 */
function redirect_to(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Generates or returns the session CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Renders a hidden CSRF input field for HTML forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Validates the submitted CSRF token against the session token.
 */
function verify_csrf(?string $submittedToken): bool
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if ($sessionToken === '' || $submittedToken === null || $submittedToken === '') {
        return false;
    }
    return hash_equals($sessionToken, $submittedToken);
}

/**
 * Stores a one-time flash notification in the session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flashes'][] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Retrieves and clears all queued flash notifications.
 *
 * @return array<int, array{type: string, message: string}>
 */
function get_flashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}

/**
 * Stores old form input values after a validation error.
 */
function set_old_input(array $data): void
{
    unset($data['password'], $data['confirm_password'], $data['csrf_token']);
    $_SESSION['old_input'] = $data;
}

/**
 * Retrieves and clears old form input values.
 */
function old_input(string $key, string $default = ''): string
{
    return (string) ($_SESSION['old_input'][$key] ?? $default);
}

function clear_old_input(): void
{
    unset($_SESSION['old_input']);
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_logged_in() && (($_SESSION['user_role'] ?? '') === 'admin');
}

function current_user_id(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

function current_user_name(): string
{
    return (string) ($_SESSION['user_name'] ?? '');
}

function current_user_role(): string
{
    return (string) ($_SESSION['user_role'] ?? '');
}

/**
 * Enforces an authenticated session.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in to access that page.');
        redirect_to('login.php');
    }
}

/**
 * Enforces admin-only access.
 */
function require_admin(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in as an administrator.');
        redirect_to('login.php');
    }
    if (!is_admin()) {
        set_flash('danger', 'Access denied. Administrator privileges are required.');
        redirect_to('dashboard.php');
    }
}

/**
 * Returns Bootstrap badge class for membership/registration status.
 */
function status_badge_class(string $status): string
{
    switch (strtolower($status)) {
        case 'active':
        case 'approved':
            return 'badge-status-success';
        case 'pending':
            return 'badge-status-warning';
        case 'suspended':
        case 'rejected':
        case 'expired':
        case 'cancelled':
            return 'badge-status-danger';
        default:
            return 'badge-status-neutral';
    }
}
