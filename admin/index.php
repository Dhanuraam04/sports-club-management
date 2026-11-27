<?php
/**
 * Admin Dashboard Overview
 * Displays real-time MySQL totals and recent registrations/enquiries.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$adminPageTitle = 'Dashboard Overview';
$adminHeading   = 'Club Overview & Analytics';
$adminNav       = 'overview';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = get_db();

// Real DB counts
$totalMembers       = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
$totalSports        = (int) $pdo->query('SELECT COUNT(*) FROM sports')->fetchColumn();
$totalEvents        = (int) $pdo->query('SELECT COUNT(*) FROM events')->fetchColumn();
$totalEventRegs     = (int) $pdo->query('SELECT COUNT(*) FROM event_registrations')->fetchColumn();
$pendingMemberships = (int) $pdo->query("SELECT COUNT(*) FROM memberships WHERE status = 'Pending'")->fetchColumn();
$totalMessages      = (int) $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();

// Recent member registrations (joined with primary membership + sport)
$recentMembers = $pdo->query(
    "SELECT u.user_id, u.name, u.email, u.phone, u.created_at,
            s.sport_name, m.membership_id, m.membership_type, m.status
     FROM users u
     LEFT JOIN memberships m ON m.user_id = u.user_id
     LEFT JOIN sports s ON s.sport_id = m.sport_id
     WHERE u.role = 'member'
     ORDER BY u.created_at DESC, m.membership_id DESC
     LIMIT 8"
)->fetchAll();

// Recent event registrations
$recentEventRegs = $pdo->query(
    'SELECT er.registration_id, er.registration_date, er.status,
            u.name AS member_name, e.event_name, e.event_date
     FROM event_registrations er
     INNER JOIN users u ON u.user_id = er.user_id
     INNER JOIN events e ON e.event_id = er.event_id
     ORDER BY er.registration_date DESC
     LIMIT 5'
)->fetchAll();
?>

<!-- KPI Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Registered Members</div>
                <div class="h2 fw-bold text-navy mb-0"><?= $totalMembers ?></div>
                <a href="<?= e(url('admin/members.php')) ?>" class="small text-success text-decoration-none fw-semibold">Manage Members &rarr;</a>
            </div>
            <div class="feature-icon-box-dark"><i class="bi bi-people-fill"></i></div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Sports Categories</div>
                <div class="h2 fw-bold text-navy mb-0"><?= $totalSports ?></div>
                <a href="<?= e(url('admin/sports.php')) ?>" class="small text-success text-decoration-none fw-semibold">Manage Sports &rarr;</a>
            </div>
            <div class="feature-icon-box-dark"><i class="bi bi-dribbble"></i></div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Club Events</div>
                <div class="h2 fw-bold text-navy mb-0"><?= $totalEvents ?></div>
                <a href="<?= e(url('admin/events.php')) ?>" class="small text-success text-decoration-none fw-semibold">Manage Events &rarr;</a>
            </div>
            <div class="feature-icon-box-dark"><i class="bi bi-calendar-event-fill"></i></div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Event Registrations</div>
                <div class="h2 fw-bold text-navy mb-0"><?= $totalEventRegs ?></div>
                <a href="<?= e(url('admin/registrations.php')) ?>" class="small text-success text-decoration-none fw-semibold">Review Sign-Ups &rarr;</a>
            </div>
            <div class="feature-icon-box-dark"><i class="bi bi-clipboard-check-fill"></i></div>
        </div>
    </div>
</div>

<!-- Secondary Operational Alert Strip -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="club-card p-3 d-flex justify-content-between align-items-center">
            <div>
                <span class="badge-status badge-status-warning me-2"><?= $pendingMemberships ?> Pending</span>
                <span class="small fw-semibold text-navy">Membership applications awaiting review</span>
            </div>
            <a href="<?= e(url('admin/members.php')) ?>" class="btn btn-sm btn-navy">Review</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="club-card p-3 d-flex justify-content-between align-items-center">
            <div>
                <span class="badge-status badge-status-neutral me-2"><?= $totalMessages ?> Enquiries</span>
                <span class="small fw-semibold text-navy">Contact form messages stored in MySQL</span>
            </div>
            <a href="<?= e(url('admin/messages.php')) ?>" class="btn btn-sm btn-outline-navy">View Inbox</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Member Registrations -->
    <div class="col-lg-7">
        <div class="club-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h5 class="fw-bold text-navy mb-0">Recent Member Registrations</h5>
                <a href="<?= e(url('admin/members.php')) ?>" class="btn btn-sm btn-outline-navy">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Sport / Plan</th>
                            <th>Status</th>
                            <th>Quick Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentMembers)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No member registrations yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentMembers as $rm): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-navy"><?= e($rm['name']) ?></div>
                                        <div class="small text-muted"><?= e($rm['email']) ?></div>
                                    </td>
                                    <td class="small">
                                        <div class="fw-semibold"><?= e($rm['sport_name'] ?? 'None') ?></div>
                                        <div class="text-muted"><?= e($rm['membership_type'] ?? '-') ?></div>
                                    </td>
                                    <td>
                                        <?php if (!empty($rm['status'])): ?>
                                            <span class="badge-status <?= e(status_badge_class($rm['status'])) ?>">
                                                <?= e($rm['status']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge-status badge-status-neutral">No Plan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($rm['membership_id']) && $rm['status'] === 'Pending'): ?>
                                            <form action="<?= e(url('actions/admin_member_action.php')) ?>" method="POST" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="update_membership_status">
                                                <input type="hidden" name="membership_id" value="<?= (int) $rm['membership_id'] ?>">
                                                <input type="hidden" name="status" value="Active">
                                                <button type="submit" class="btn btn-electric btn-sm">Approve</button>
                                            </form>
                                        <?php else: ?>
                                            <a href="<?= e(url('admin/members.php')) ?>" class="btn btn-light btn-sm">Manage</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Tournament Sign-Ups -->
    <div class="col-lg-5">
        <div class="club-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h5 class="fw-bold text-navy mb-0">Recent Event Registrations</h5>
                <a href="<?= e(url('admin/registrations.php')) ?>" class="btn btn-sm btn-outline-navy">View All</a>
            </div>
            <?php if (empty($recentEventRegs)): ?>
                <p class="text-muted small mb-0">No event registrations found.</p>
            <?php else: ?>
                <div class="d-grid gap-3">
                    <?php foreach ($recentEventRegs as $er): ?>
                        <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-bold text-navy small"><?= e($er['member_name']) ?></div>
                                <div class="small text-muted"><?= e($er['event_name']) ?></div>
                            </div>
                            <span class="badge-status <?= e(status_badge_class($er['status'])) ?>">
                                <?= e($er['status']) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
