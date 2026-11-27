<?php
/**
 * Login Authentication Action Handler (POST)
 * Verifies credentials using password_verify() and initializes role-based session.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('login.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token. Please try logging in again.');
    redirect_to('login.php');
}

$email       = strtolower(trim((string) ($_POST['email'] ?? '')));
$password    = (string) ($_POST['password'] ?? '');
$loginPortal = trim((string) ($_POST['login_portal'] ?? 'member'));

set_old_input(['email' => $email]);

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    set_flash('danger', 'Please enter a valid email address and password.');
    redirect_to('login.php');
}

$pdo = get_db();
$stmt = $pdo->prepare('SELECT user_id, name, email, password, role FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('danger', 'Invalid email address or password.');
    redirect_to('login.php');
}

if ($loginPortal === 'admin' && $user['role'] !== 'admin') {
    set_flash('danger', 'This account does not have administrator privileges. Please use Member Login.');
    redirect_to('login.php');
}

clear_old_input();
session_regenerate_id(true);

$_SESSION['user_id']    = (int) $user['user_id'];
$_SESSION['user_name']  = $user['name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role']  = $user['role'];

set_flash('success', 'Welcome back, ' . $user['name'] . '!');

if ($user['role'] === 'admin') {
    redirect_to('admin/index.php');
}

redirect_to('dashboard.php');
