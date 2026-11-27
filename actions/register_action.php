<?php
/**
 * Member Registration Action Handler (POST)
 * Validates input, hashes password, and inserts user + initial membership in MySQL.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('register.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token. Please submit the form again.');
    redirect_to('register.php');
}

$name             = trim((string) ($_POST['name'] ?? ''));
$email            = strtolower(trim((string) ($_POST['email'] ?? '')));
$phone            = trim((string) ($_POST['phone'] ?? ''));
$dob              = trim((string) ($_POST['date_of_birth'] ?? ''));
$gender           = trim((string) ($_POST['gender'] ?? ''));
$address          = trim((string) ($_POST['address'] ?? ''));
$sportId          = (int) ($_POST['sport_id'] ?? 0);
$membershipType   = trim((string) ($_POST['membership_type'] ?? ''));
$registrationDate = trim((string) ($_POST['registration_date'] ?? date('Y-m-d')));
$password         = (string) ($_POST['password'] ?? '');
$confirmPassword  = (string) ($_POST['confirm_password'] ?? '');

set_old_input($_POST);

$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
    $errors[] = 'Full name must be between 2 and 120 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
    $errors[] = 'Please enter a valid email address.';
}
if (!preg_match('/^[0-9+\-\s()]{8,20}$/', $phone)) {
    $errors[] = 'Please enter a valid phone number (8 to 20 characters).';
}
$dobTime = strtotime($dob);
if ($dob === '' || $dobTime === false || $dobTime > strtotime('-6 years')) {
    $errors[] = 'Please enter a valid date of birth (member must be at least 6 years old).';
}
if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
    $errors[] = 'Please select a valid gender.';
}
if (mb_strlen($address) < 5 || mb_strlen($address) > 300) {
    $errors[] = 'Address must be between 5 and 300 characters.';
}
if ($sportId <= 0) {
    $errors[] = 'Please select a primary sport.';
}
if (!in_array($membershipType, ['Monthly', 'Quarterly', 'Annual', 'Student'], true)) {
    $errors[] = 'Please select a valid membership type.';
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $registrationDate) || strtotime($registrationDate) === false) {
    $errors[] = 'Please enter a valid registration date.';
}
if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters long.';
}
if ($password !== $confirmPassword) {
    $errors[] = 'Password and confirmation password do not match.';
}

$pdo = get_db();

// Check duplicate email & valid sport ID
if (empty($errors)) {
    $dupStmt = $pdo->prepare('SELECT user_id FROM users WHERE email = :email LIMIT 1');
    $dupStmt->execute([':email' => $email]);
    if ($dupStmt->fetch()) {
        $errors[] = 'An account with this email address already exists.';
    }

    $sportStmt = $pdo->prepare('SELECT sport_id FROM sports WHERE sport_id = :sid LIMIT 1');
    $sportStmt->execute([':sid' => $sportId]);
    if (!$sportStmt->fetch()) {
        $errors[] = 'The selected sport does not exist.';
    }
}

if (!empty($errors)) {
    set_flash('danger', implode(' ', $errors));
    redirect_to('register.php');
}

try {
    $pdo->beginTransaction();

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $userSql = 'INSERT INTO users (name, email, phone, date_of_birth, gender, address, password, role)
                VALUES (:name, :email, :phone, :dob, :gender, :address, :password, :role)';
    $userStmt = $pdo->prepare($userSql);
    $userStmt->execute([
        ':name'     => $name,
        ':email'    => $email,
        ':phone'    => $phone,
        ':dob'      => $dob,
        ':gender'   => $gender,
        ':address'  => $address,
        ':password' => $passwordHash,
        ':role'     => 'member',
    ]);

    $newUserId = (int) $pdo->lastInsertId();

    $memSql = 'INSERT INTO memberships (user_id, sport_id, membership_type, registration_date, status)
               VALUES (:uid, :sid, :mtype, :rdate, :status)';
    $memStmt = $pdo->prepare($memSql);
    $memStmt->execute([
        ':uid'    => $newUserId,
        ':sid'    => $sportId,
        ':mtype'  => $membershipType,
        ':rdate'  => $registrationDate,
        ':status' => 'Pending',
    ]);

    $pdo->commit();
    clear_old_input();

    // Auto-login newly registered member
    session_regenerate_id(true);
    $_SESSION['user_id']    = $newUserId;
    $_SESSION['user_name']  = $name;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role']  = 'member';

    set_flash('success', 'Welcome to ' . APP_NAME . '! Your membership application has been submitted and is currently Pending approval.');
    redirect_to('dashboard.php');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Registration error: ' . $e->getMessage());
    set_flash('danger', 'Unable to complete registration right now. Please try again.');
    redirect_to('register.php');
}
