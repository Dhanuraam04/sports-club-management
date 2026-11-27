<?php
/**
 * Admin - Manage Members & Memberships
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$adminPageTitle = 'Manage Members';
$adminHeading   = 'Members & Membership Plans';
$adminNav       = 'members';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = get_db();

$members = $pdo->query(
    "SELECT user_id, name, email, phone, date_of_birth, gender, address, created_at
     FROM users
     WHERE role = 'member'
     ORDER BY created_at DESC"
)->fetchAll();

// Fetch memberships grouped by user_id
$memRows = $pdo->query(
    'SELECT m.membership_id, m.user_id, m.membership_type, m.registration_date, m.status, s.sport_name
     FROM memberships m
     INNER JOIN sports s ON s.sport_id = m.sport_id
     ORDER BY m.registration_date DESC'
)->fetchAll();

$membershipsByUser = [];
foreach ($memRows as $row) {
    $membershipsByUser[(int) $row['user_id']][] = $row;
}
?>

<div class="club-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-navy mb-1">Registered Club Members</h5>
            <p class="small text-muted mb-0">Edit member details, update sport membership statuses, or remove accounts.</p>
        </div>
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="search" class="form-control" placeholder="Search members..." data-table-search="#membersTable">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0" id="membersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Member Info</th>
                    <th>Contact</th>
                    <th>Sport Memberships &amp; Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No registered members found.</td></tr>
                <?php else: ?>
                    <?php foreach ($members as $m): ?>
                        <?php $uid = (int) $m['user_id']; ?>
                        <?php $userPlans = $membershipsByUser[$uid] ?? []; ?>
                        <tr>
                            <td class="fw-semibold text-muted">#<?= $uid ?></td>
                            <td>
                                <div class="fw-bold text-navy"><?= e($m['name']) ?></div>
                                <div class="small text-muted">
                                    <?= e($m['gender'] ?? 'N/A') ?>
                                    <?php if (!empty($m['date_of_birth'])): ?>
                                        &bull; DOB: <?= e(date('M d, Y', strtotime($m['date_of_birth']))) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="small">
                                <div><?= e($m['email']) ?></div>
                                <div class="text-muted"><?= e($m['phone']) ?></div>
                            </td>
                            <td>
                                <?php if (empty($userPlans)): ?>
                                    <span class="small text-muted">No active sport plans</span>
                                <?php else: ?>
                                    <div class="d-grid gap-2">
                                        <?php foreach ($userPlans as $plan): ?>
                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-2 rounded-3 bg-light border">
                                                <div class="small">
                                                    <strong class="text-navy"><?= e($plan['sport_name']) ?></strong>
                                                    <span class="text-muted">(<?= e($plan['membership_type']) ?>)</span>
                                                </div>
                                                <form action="<?= e(url('actions/admin_member_action.php')) ?>" method="POST" class="d-flex align-items-center gap-1">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="action" value="update_membership_status">
                                                    <input type="hidden" name="membership_id" value="<?= (int) $plan['membership_id'] ?>">
                                                    <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()" aria-label="Membership status">
                                                        <?php foreach (['Pending', 'Active', 'Suspended', 'Expired'] as $st): ?>
                                                            <option value="<?= e($st) ?>" <?= $plan['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </form>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button"
                                        class="btn btn-outline-navy btn-sm me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editMemberModal"
                                        data-user-id="<?= $uid ?>"
                                        data-user-name="<?= e($m['name']) ?>"
                                        data-user-email="<?= e($m['email']) ?>"
                                        data-user-phone="<?= e($m['phone']) ?>"
                                        data-user-dob="<?= e($m['date_of_birth'] ?? '') ?>"
                                        data-user-gender="<?= e($m['gender'] ?? '') ?>"
                                        data-user-address="<?= e($m['address'] ?? '') ?>">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <form action="<?= e(url('actions/admin_member_action.php')) ?>" method="POST" class="d-inline" data-confirm="Delete member <?= e($m['name']) ?> and all of their memberships and event registrations?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_member">
                                    <input type="hidden" name="user_id" value="<?= $uid ?>">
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

<!-- Edit Member Modal -->
<div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="<?= e(url('actions/admin_member_action.php')) ?>" method="POST" class="modal-content border-0 shadow-lg needs-validation" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_member">
            <input type="hidden" name="user_id" id="editMemberId">

            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title fw-bold" id="editMemberModalLabel">Edit Member Profile</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="editMemberName" class="form-label fw-semibold">Full Name</label>
                        <input type="text" class="form-control" id="editMemberName" name="name" required minlength="2">
                    </div>
                    <div class="col-md-6">
                        <label for="editMemberEmail" class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control" id="editMemberEmail" name="email" required>
                    </div>
                    <div class="col-md-4">
                        <label for="editMemberPhone" class="form-label fw-semibold">Phone</label>
                        <input type="tel" class="form-control" id="editMemberPhone" name="phone" required pattern="[0-9+\-\s()]{8,20}">
                    </div>
                    <div class="col-md-4">
                        <label for="editMemberDob" class="form-label fw-semibold">Date of Birth</label>
                        <input type="date" class="form-control" id="editMemberDob" name="date_of_birth">
                    </div>
                    <div class="col-md-4">
                        <label for="editMemberGender" class="form-label fw-semibold">Gender</label>
                        <select class="form-select" id="editMemberGender" name="gender">
                            <option value="">Choose...</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="editMemberAddress" class="form-label fw-semibold">Address</label>
                        <textarea class="form-control" id="editMemberAddress" name="address" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-electric">Save Member Changes</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
