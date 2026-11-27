<?php
/**
 * Admin Event Registrations Action Handler (POST)
 * Supports: update_status, delete
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('admin/registrations.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token.');
    redirect_to('admin/registrations.php');
}

$action = trim((string) ($_POST['action'] ?? ''));
$regId  = (int) ($_POST['registration_id'] ?? 0);
$pdo    = get_db();

if ($regId <= 0) {
    set_flash('danger', 'Invalid registration record.');
    redirect_to('admin/registrations.php');
}

if ($action === 'update_status') {
    $status = trim((string) ($_POST['status'] ?? ''));
    if (!in_array($status, ['Pending', 'Approved', 'Rejected', 'Cancelled'], true)) {
        set_flash('danger', 'Invalid status value.');
        redirect_to('admin/registrations.php');
    }

    $stmt = $pdo->prepare('UPDATE event_registrations SET status = :status WHERE registration_id = :rid');
    $stmt->execute([':status' => $status, ':rid' => $regId]);

    set_flash('success', 'Event registration status updated to "' . $status . '".');
    redirect_to('admin/registrations.php');
}

if ($action === 'delete') {
    $stmt = $pdo->prepare('DELETE FROM event_registrations WHERE registration_id = :rid');
    $stmt->execute([':rid' => $regId]);
    set_flash('success', 'Event registration removed.');
    redirect_to('admin/registrations.php');
}

redirect_to('admin/registrations.php');
