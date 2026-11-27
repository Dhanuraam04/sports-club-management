<?php
/**
 * Admin - Event Registrations Management
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$adminPageTitle = 'Event Registrations';
$adminHeading   = 'Tournament & Event Registrations';
$adminNav       = 'registrations';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = get_db();
$registrations = $pdo->query(
    'SELECT er.registration_id, er.registration_date, er.status,
            u.name AS member_name, u.email AS member_email, u.phone AS member_phone,
            e.event_name, e.event_date, s.sport_name
     FROM event_registrations er
     INNER JOIN users u ON u.user_id = er.user_id
     INNER JOIN events e ON e.event_id = er.event_id
     INNER JOIN sports s ON s.sport_id = e.sport_id
     ORDER BY er.registration_date DESC'
)->fetchAll();
?>

<div class="club-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-navy mb-1">Event Registration Requests</h5>
            <p class="small text-muted mb-0">Approve, reject, or update member tournament sign-ups in real time.</p>
        </div>
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="search" class="form-control" placeholder="Search member or event..." data-table-search="#registrationsTable">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0" id="registrationsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Member</th>
                    <th>Event &amp; Sport</th>
                    <th>Registered At</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($registrations)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No event registrations found.</td></tr>
                <?php else: ?>
                    <?php foreach ($registrations as $r): ?>
                        <tr>
                            <td class="fw-semibold text-muted">#<?= (int) $r['registration_id'] ?></td>
                            <td class="small">
                                <div class="fw-bold text-navy"><?= e($r['member_name']) ?></div>
                                <div class="text-muted"><?= e($r['member_email']) ?> &bull; <?= e($r['member_phone']) ?></div>
                            </td>
                            <td class="small">
                                <div class="fw-bold text-navy"><?= e($r['event_name']) ?></div>
                                <div class="text-muted">
                                    <?= e($r['sport_name']) ?> &bull; <?= e(date('M d, Y', strtotime($r['event_date']))) ?>
                                </div>
                            </td>
                            <td class="small text-muted"><?= e(date('M d, Y h:i A', strtotime($r['registration_date']))) ?></td>
                            <td>
                                <form action="<?= e(url('actions/admin_registration_action.php')) ?>" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="registration_id" value="<?= (int) $r['registration_id'] ?>">
                                    <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()" aria-label="Registration status">
                                        <?php foreach (['Pending', 'Approved', 'Rejected', 'Cancelled'] as $st): ?>
                                            <option value="<?= e($st) ?>" <?= $r['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                            <td class="text-end">
                                <form action="<?= e(url('actions/admin_registration_action.php')) ?>" method="POST" class="d-inline" data-confirm="Remove this event registration record?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="registration_id" value="<?= (int) $r['registration_id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
