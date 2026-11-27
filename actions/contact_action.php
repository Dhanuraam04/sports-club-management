<?php
/**
 * Contact Form Action Handler (POST)
 * Validates and persists enquiries into contact_messages table.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('contact.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token. Please resubmit your enquiry.');
    redirect_to('contact.php');
}

$name    = trim((string) ($_POST['name'] ?? ''));
$email   = strtolower(trim((string) ($_POST['email'] ?? '')));
$subject = trim((string) ($_POST['subject'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

set_old_input($_POST);

$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
    $errors[] = 'Name must be between 2 and 120 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
    $errors[] = 'Please enter a valid email address.';
}
if (mb_strlen($subject) < 3 || mb_strlen($subject) > 200) {
    $errors[] = 'Subject must be between 3 and 200 characters.';
}
if (mb_strlen($message) < 10 || mb_strlen($message) > 1500) {
    $errors[] = 'Message must be between 10 and 1500 characters.';
}

if (!empty($errors)) {
    set_flash('danger', implode(' ', $errors));
    redirect_to('contact.php');
}

$pdo = get_db();
$stmt = $pdo->prepare(
    'INSERT INTO contact_messages (name, email, subject, message)
     VALUES (:name, :email, :subject, :message)'
);
$stmt->execute([
    ':name'    => $name,
    ':email'   => $email,
    ':subject' => $subject,
    ':message' => $message,
]);

clear_old_input();
set_flash('success', 'Thank you, ' . $name . '! Your enquiry has been received and saved.');
redirect_to('contact.php');
