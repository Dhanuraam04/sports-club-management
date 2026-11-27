<?php
/**
 * Admin Contact Messages Action Handler (POST)
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('admin/messages.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token.');
    redirect_to('admin/messages.php');
}

$action    = trim((string) ($_POST['action'] ?? ''));
$messageId = (int) ($_POST['message_id'] ?? 0);

if ($action === 'delete' && $messageId > 0) {
    $pdo = get_db();
    $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE message_id = :mid');
    $stmt->execute([':mid' => $messageId]);
    set_flash('success', 'Contact enquiry deleted.');
}

redirect_to('admin/messages.php');
