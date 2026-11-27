<?php
/**
 * Admin Events CRUD Action Handler (POST)
 * Supports: create, update, delete
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('admin/events.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token.');
    redirect_to('admin/events.php');
}

$action    = trim((string) ($_POST['action'] ?? ''));
$eventId   = (int) ($_POST['event_id'] ?? 0);
$eventName = trim((string) ($_POST['event_name'] ?? ''));
$sportId   = (int) ($_POST['sport_id'] ?? 0);
$eventDate = trim((string) ($_POST['event_date'] ?? ''));
$venue     = trim((string) ($_POST['venue'] ?? ''));
$desc      = trim((string) ($_POST['description'] ?? ''));

$pdo = get_db();

if ($action === 'delete') {
    if ($eventId <= 0) {
        set_flash('danger', 'Invalid event ID.');
        redirect_to('admin/events.php');
    }
    $stmt = $pdo->prepare('DELETE FROM events WHERE event_id = :eid');
    $stmt->execute([':eid' => $eventId]);
    set_flash('success', 'Event deleted successfully.');
    redirect_to('admin/events.php');
}

if (
    mb_strlen($eventName) < 3 ||
    $sportId <= 0 ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate) ||
    mb_strlen($venue) < 3 ||
    mb_strlen($desc) < 10
) {
    set_flash('danger', 'Please complete all event fields accurately.');
    redirect_to('admin/events.php');
}

if ($action === 'create') {
    $stmt = $pdo->prepare(
        'INSERT INTO events (event_name, sport_id, event_date, venue, description)
         VALUES (:name, :sid, :edate, :venue, :desc)'
    );
    $stmt->execute([
        ':name'  => $eventName,
        ':sid'   => $sportId,
        ':edate' => $eventDate,
        ':venue' => $venue,
        ':desc'  => $desc,
    ]);
    set_flash('success', 'Event "' . $eventName . '" created successfully.');
    redirect_to('admin/events.php');
}

if ($action === 'update' && $eventId > 0) {
    $stmt = $pdo->prepare(
        'UPDATE events
         SET event_name = :name, sport_id = :sid, event_date = :edate, venue = :venue, description = :desc
         WHERE event_id = :eid'
    );
    $stmt->execute([
        ':name'  => $eventName,
        ':sid'   => $sportId,
        ':edate' => $eventDate,
        ':venue' => $venue,
        ':desc'  => $desc,
        ':eid'   => $eventId,
    ]);
    set_flash('success', 'Event "' . $eventName . '" updated successfully.');
    redirect_to('admin/events.php');
}

redirect_to('admin/events.php');
