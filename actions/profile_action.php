<?php
/**
 * Member Profile Update & Additional Sport Enrollment Handler (POST)
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

if (is_admin()) {
    redirect_to('admin/index.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('dashboard.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token. Please try again.');
    redirect_to('dashboard.php');
}

$actionType = trim((string) ($_POST['action_type'] ?? 'update_profile'));
$userId     = current_user_id();
$pdo        = get_db();

if ($actionType === 'enroll_sport') {
    $sportId        = (int) ($_POST['sport_id'] ?? 0);
    $membershipType = trim((string) ($_POST['membership_type'] ?? 'Annual'));

    if ($sportId <= 0 || !in_array($membershipType, ['Monthly', 'Quarterly', 'Annual', 'Student'], true)) {
        set_flash('danger', 'Please select a valid sport and membership plan.');
        redirect_to('dashboard.php');
    }

    $sportStmt = $pdo->prepare('SELECT sport_id, sport_name FROM sports WHERE sport_id = :sid LIMIT 1');
    $sportStmt->execute([':sid' => $sportId]);
    $sport = $sportStmt->fetch();

    if (!$sport) {
        set_flash('danger', 'Selected sport was not found.');
        redirect_to('dashboard.php');
    }

    $dupStmt = $pdo->prepare('SELECT membership_id FROM memberships WHERE user_id = :uid AND sport_id = :sid LIMIT 1');
    $dupStmt->execute([':uid' => $userId, ':sid' => $sportId]);
    if ($dupStmt->fetch()) {
        set_flash('info', 'You already have a membership record for ' . $sport['sport_name'] . '.');
        redirect_to('dashboard.php');
    }

    $insertStmt = $pdo->prepare(
        'INSERT INTO memberships (user_id, sport_id, membership_type, registration_date, status)
         VALUES (:uid, :sid, :mtype, :rdate, :status)'
    );
    $insertStmt->execute([
        ':uid'    => $userId,
        ':sid'    => $sportId,
        ':mtype'  => $membershipType,
        ':rdate'  => date('Y-m-d'),
        ':status' => 'Pending',
    ]);

    set_flash('success', 'Enrolled in ' . $sport['sport_name'] . ' (' . $membershipType . ')! Status: Pending approval.');
    redirect_to('dashboard.php');
}

// Default: Update permitted profile fields
$name    = trim((string) ($_POST['name'] ?? ''));
$phone   = trim((string) ($_POST['phone'] ?? ''));
$dob     = trim((string) ($_POST['date_of_birth'] ?? ''));
$gender  = trim((string) ($_POST['gender'] ?? ''));
$address = trim((string) ($_POST['address'] ?? ''));

$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
    $errors[] = 'Name must be between 2 and 120 characters.';
}
if (!preg_match('/^[0-9+\-\s()]{8,20}$/', $phone)) {
    $errors[] = 'Please enter a valid phone number.';
}
$dobTime = strtotime($dob);
if ($dob === '' || $dobTime === false || $dobTime > strtotime('-6 years')) {
    $errors[] = 'Please enter a valid date of birth.';
}
if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
    $errors[] = 'Please select a valid gender.';
}
if (mb_strlen($address) < 5 || mb_strlen($address) > 300) {
    $errors[] = 'Address must be between 5 and 300 characters.';
}

if (!empty($errors)) {
    set_flash('danger', implode(' ', $errors));
    redirect_to('dashboard.php');
}

$updateStmt = $pdo->prepare(
    'UPDATE users
     SET name = :name, phone = :phone, date_of_birth = :dob, gender = :gender, address = :address
     WHERE user_id = :uid'
);
$updateStmt->execute([
    ':name'    => $name,
    ':phone'   => $phone,
    ':dob'     => $dob,
    ':gender'  => $gender,
    ':address' => $address,
    ':uid'     => $userId,
]);

$_SESSION['user_name'] = $name;

set_flash('success', 'Your profile details have been updated.');
redirect_to('dashboard.php');
