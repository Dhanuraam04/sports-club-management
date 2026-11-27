<?php
/**
 * Admin Sports CRUD Action Handler (POST)
 * Supports: create, update, delete
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('admin/sports.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token.');
    redirect_to('admin/sports.php');
}

$action     = trim((string) ($_POST['action'] ?? ''));
$sportId    = (int) ($_POST['sport_id'] ?? 0);
$sportName  = trim((string) ($_POST['sport_name'] ?? ''));
$desc       = trim((string) ($_POST['description'] ?? ''));
$facilities = trim((string) ($_POST['facilities'] ?? ''));
$coachName  = trim((string) ($_POST['coach_name'] ?? 'Club Coaching Staff'));
$schedule   = trim((string) ($_POST['schedule'] ?? 'Mon - Sat | 6:00 AM - 8:00 PM'));
$image      = trim((string) ($_POST['image'] ?? 'assets/images/athletics.svg'));

$pdo = get_db();

if ($action === 'delete') {
    if ($sportId <= 0) {
        set_flash('danger', 'Invalid sport selected.');
        redirect_to('admin/sports.php');
    }
    $stmt = $pdo->prepare('DELETE FROM sports WHERE sport_id = :sid');
    $stmt->execute([':sid' => $sportId]);
    set_flash('success', 'Sport category removed successfully.');
    redirect_to('admin/sports.php');
}

if (mb_strlen($sportName) < 2 || mb_strlen($sportName) > 100 || mb_strlen($desc) < 10) {
    set_flash('danger', 'Sport name (2-100 chars) and description (min 10 chars) are required.');
    redirect_to('admin/sports.php');
}

if ($image === '') {
    $image = 'assets/images/athletics.svg';
}

if ($action === 'create') {
    $dup = $pdo->prepare('SELECT sport_id FROM sports WHERE LOWER(sport_name) = LOWER(:name) LIMIT 1');
    $dup->execute([':name' => $sportName]);
    if ($dup->fetch()) {
        set_flash('danger', 'A sport with this name already exists.');
        redirect_to('admin/sports.php');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO sports (sport_name, description, facilities, coach_name, schedule, image)
         VALUES (:name, :desc, :fac, :coach, :sched, :img)'
    );
    $stmt->execute([
        ':name'  => $sportName,
        ':desc'  => $desc,
        ':fac'   => $facilities,
        ':coach' => $coachName !== '' ? $coachName : 'Club Coaching Staff',
        ':sched' => $schedule !== '' ? $schedule : 'Mon - Sat | 6:00 AM - 8:00 PM',
        ':img'   => $image,
    ]);

    set_flash('success', 'Sport "' . $sportName . '" added successfully.');
    redirect_to('admin/sports.php');
}

if ($action === 'update' && $sportId > 0) {
    $dup = $pdo->prepare('SELECT sport_id FROM sports WHERE LOWER(sport_name) = LOWER(:name) AND sport_id != :sid LIMIT 1');
    $dup->execute([':name' => $sportName, ':sid' => $sportId]);
    if ($dup->fetch()) {
        set_flash('danger', 'Another sport already uses that name.');
        redirect_to('admin/sports.php');
    }

    $stmt = $pdo->prepare(
        'UPDATE sports
         SET sport_name = :name, description = :desc, facilities = :fac,
             coach_name = :coach, schedule = :sched, image = :img
         WHERE sport_id = :sid'
    );
    $stmt->execute([
        ':name'  => $sportName,
        ':desc'  => $desc,
        ':fac'   => $facilities,
        ':coach' => $coachName,
        ':sched' => $schedule,
        ':img'   => $image,
        ':sid'   => $sportId,
    ]);

    set_flash('success', 'Sport "' . $sportName . '" updated successfully.');
    redirect_to('admin/sports.php');
}

redirect_to('admin/sports.php');
