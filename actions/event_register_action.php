<?php
/**
 * Member Event Registration & Cancellation Action Handler (POST)
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

if (is_admin()) {
    set_flash('warning', 'Administrators manage events via the Admin Console.');
    redirect_to('admin/registrations.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('events.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token. Please try again.');
    redirect_to('events.php');
}

$action  = trim((string) ($_POST['action'] ?? 'register'));
$eventId = (int) ($_POST['event_id'] ?? 0);
$regId   = (int) ($_POST['registration_id'] ?? 0);
$userId  = current_user_id();
$returnTo = ($_POST['redirect_to'] ?? '') === 'dashboard' ? 'dashboard.php' : 'events.php';

$pdo = get_db();

if ($action === 'cancel' && $regId > 0) {
    $stmt = $pdo->prepare(
        'UPDATE event_registrations
         SET status = :cancelled
         WHERE registration_id = :rid AND user_id = :uid AND status = :pending'
    );
    $stmt->execute([
        ':cancelled' => 'Cancelled',
        ':rid'       => $regId,
        ':uid'       => $userId,
        ':pending'   => 'Pending',
    ]);

    if ($stmt->rowCount() > 0) {
        set_flash('info', 'Your pending event registration has been cancelled.');
    } else {
        set_flash('warning', 'Only pending registrations belonging to your account can be cancelled.');
    }
    redirect_to($returnTo);
}

if ($eventId <= 0) {
    set_flash('danger', 'Invalid event selected.');
    redirect_to($returnTo);
}

// Verify event exists and is not in the past
$eventStmt = $pdo->prepare('SELECT event_id, event_name, event_date FROM events WHERE event_id = :eid LIMIT 1');
$eventStmt->execute([':eid' => $eventId]);
$event = $eventStmt->fetch();

if (!$event) {
    set_flash('danger', 'Selected event was not found.');
    redirect_to($returnTo);
}

if (strtotime($event['event_date']) < strtotime(date('Y-m-d'))) {
    set_flash('warning', 'Registration is closed because this event has already taken place.');
    redirect_to($returnTo);
}

// Check duplicate registration
$dupStmt = $pdo->prepare('SELECT registration_id, status FROM event_registrations WHERE user_id = :uid AND event_id = :eid LIMIT 1');
$dupStmt->execute([':uid' => $userId, ':eid' => $eventId]);
$existing = $dupStmt->fetch();

if ($existing) {
    if ($existing['status'] === 'Cancelled') {
        $reopenStmt = $pdo->prepare('UPDATE event_registrations SET status = :pending, registration_date = CURRENT_TIMESTAMP WHERE registration_id = :rid');
        $reopenStmt->execute([':pending' => 'Pending', ':rid' => $existing['registration_id']]);
        set_flash('success', 'Your registration for "' . $event['event_name'] . '" has been re-submitted!');
        redirect_to($returnTo);
    }
    set_flash('info', 'You are already registered for "' . $event['event_name'] . '" (Status: ' . $existing['status'] . ').');
    redirect_to($returnTo);
}

$insertStmt = $pdo->prepare(
    'INSERT INTO event_registrations (user_id, event_id, status) VALUES (:uid, :eid, :status)'
);
$insertStmt->execute([
    ':uid'    => $userId,
    ':eid'    => $eventId,
    ':status' => 'Pending',
]);

set_flash('success', 'Registered for "' . $event['event_name'] . '"! Current status: Pending admin approval.');
redirect_to($returnTo);
