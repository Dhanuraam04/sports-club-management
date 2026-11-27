<?php
/**
 * Admin Member & Membership Management Action Handler (POST)
 * Supports: update_membership_status, update_member, delete_member
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('admin/members.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token.');
    redirect_to('admin/members.php');
}

$action = trim((string) ($_POST['action'] ?? ''));
$pdo    = get_db();

if ($action === 'update_membership_status') {
    $membershipId = (int) ($_POST['membership_id'] ?? 0);
    $status       = trim((string) ($_POST['status'] ?? ''));

    if ($membershipId <= 0 || !in_array($status, ['Pending', 'Active', 'Suspended', 'Expired'], true)) {
        set_flash('danger', 'Invalid membership status update request.');
        redirect_to('admin/members.php');
    }

    $stmt = $pdo->prepare('UPDATE memberships SET status = :status WHERE membership_id = :mid');
    $stmt->execute([':status' => $status, ':mid' => $membershipId]);

    set_flash('success', 'Membership status updated to "' . $status . '".');
    redirect_to('admin/members.php');
}

if ($action === 'update_member') {
    $userId  = (int) ($_POST['user_id'] ?? 0);
    $name    = trim((string) ($_POST['name'] ?? ''));
    $email   = strtolower(trim((string) ($_POST['email'] ?? '')));
    $phone   = trim((string) ($_POST['phone'] ?? ''));
    $dob     = trim((string) ($_POST['date_of_birth'] ?? ''));
    $gender  = trim((string) ($_POST['gender'] ?? ''));
    $address = trim((string) ($_POST['address'] ?? ''));

    if ($userId <= 0 || mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9+\-\s()]{8,20}$/', $phone)) {
        set_flash('danger', 'Please provide valid member details.');
        redirect_to('admin/members.php');
    }

    if ($gender !== '' && !in_array($gender, ['Male', 'Female', 'Other'], true)) {
        set_flash('danger', 'Invalid gender selection.');
        redirect_to('admin/members.php');
    }

    // Check email collision with another user
    $dupStmt = $pdo->prepare('SELECT user_id FROM users WHERE email = :email AND user_id != :uid LIMIT 1');
    $dupStmt->execute([':email' => $email, ':uid' => $userId]);
    if ($dupStmt->fetch()) {
        set_flash('danger', 'Another account is already using that email address.');
        redirect_to('admin/members.php');
    }

    $stmt = $pdo->prepare(
        "UPDATE users
         SET name = :name, email = :email, phone = :phone,
             date_of_birth = :dob, gender = :gender, address = :address
         WHERE user_id = :uid AND role = 'member'"
    );
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':phone'   => $phone,
        ':dob'     => $dob !== '' ? $dob : null,
        ':gender'  => $gender !== '' ? $gender : null,
        ':address' => $address !== '' ? $address : null,
        ':uid'     => $userId,
    ]);

    set_flash('success', 'Member record updated successfully.');
    redirect_to('admin/members.php');
}

if ($action === 'delete_member') {
    $userId = (int) ($_POST['user_id'] ?? 0);

    if ($userId <= 0 || $userId === current_user_id()) {
        set_flash('danger', 'Cannot delete this account.');
        redirect_to('admin/members.php');
    }

    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :uid AND role = 'member'");
    $stmt->execute([':uid' => $userId]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Member and associated records deleted successfully.');
    } else {
        set_flash('warning', 'Member record not found.');
    }
    redirect_to('admin/members.php');
}

redirect_to('admin/members.php');
