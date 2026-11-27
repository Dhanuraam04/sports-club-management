<?php
/**
 * Member Dashboard
 * Displays member profile, registered sports & status, event registrations,
 * upcoming events, and profile update / new sport enrollment forms.
 */
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

require_login();
if (is_admin()) {
    redirect_to('admin/index.php');
}

$pageTitle = 'Member Dashboard';
$activeNav = 'dashboard';

$pdo = get_db();
$userId = current_user_id();

// Fetch authenticated member profile
$userStmt = $pdo->prepare(
    'SELECT user_id, name, email, phone, date_of_birth, gender, address, created_at
     FROM users
     WHERE user_id = :uid LIMIT 1'
);
$userStmt->execute([':uid' => $userId]);
$member = $userStmt->fetch();

if (!$member) {
    redirect_to('logout.php');
}

// Fetch registered sports / memberships
$memStmt = $pdo->prepare(
    'SELECT m.membership_id, m.membership_type, m.registration_date, m.status,
            s.sport_id, s.sport_name, s.schedule, s.coach_name
     FROM memberships m
     INNER JOIN sports s ON s.sport_id = m.sport_id
     WHERE m.user_id = :uid
     ORDER BY m.registration_date DESC'
);
$memStmt->execute([':uid' => $userId]);
$memberships = $memStmt->fetchAll();

$enrolledSportIds = array_map(static fn(array $m): int => (int) $m['sport_id'], $memberships);

// Fetch sports available for additional enrollment
$allSports = $pdo->query('SELECT sport_id, sport_name FROM sports ORDER BY sport_name ASC')->fetchAll();
$availableSports = array_values(array_filter(
    $allSports,
    static fn(array $s): bool => !in_array((int) $s['sport_id'], $enrolledSportIds, true)
));

$preselectEnroll = (int) ($_GET['enroll_sport'] ?? 0);

// Fetch member's event registrations
$regStmt = $pdo->prepare(
    'SELECT er.registration_id, er.registration_date, er.status,
            e.event_id, e.event_name, e.event_date, e.venue, s.sport_name
     FROM event_registrations er
     INNER JOIN events e ON e.event_id = er.event_id
     INNER JOIN sports s ON s.sport_id = e.sport_id
     WHERE er.user_id = :uid
     ORDER BY e.event_date ASC'
);
$regStmt->execute([':uid' => $userId]);
$eventRegistrations = $regStmt->fetchAll();

$registeredEventIds = array_map(static fn(array $r): int => (int) $r['event_id'], $eventRegistrations);

// Fetch upcoming club events
$upcomingStmt = $pdo->query(
    'SELECT e.event_id, e.event_name, e.event_date, e.venue, s.sport_name
     FROM events e
     INNER JOIN sports s ON s.sport_id = e.sport_id
     WHERE e.event_date >= CURDATE()
     ORDER BY e.event_date ASC'
);
$upcomingEvents = $upcomingStmt->fetchAll();

$activeSportsCount = count(array_filter($memberships, static fn(array $m): bool => $m['status'] === 'Active'));

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="hero-pill mb-2"><i class="bi bi-person-badge-fill"></i> Member Portal</span>
                <h1 class="h2 fw-bold mb-1">Welcome, <?= e($member['name']) ?></h1>
                <p class="text-light-muted small mb-0">
                    Member ID: #ASC-<?= str_pad((string) $member['user_id'], 4, '0', STR_PAD_LEFT) ?> &bull;
                    Joined <?= e(date('M d, Y', strtotime($member['created_at']))) ?>
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= e(url('events.php')) ?>" class="btn btn-electric btn-sm px-3">
                    <i class="bi bi-calendar-plus me-1"></i>Browse Events
                </a>
                <a href="<?= e(url('sports.php')) ?>" class="btn btn-outline-light btn-sm px-3">
                    <i class="bi bi-dribbble me-1"></i>All Sports
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Quick Summary Tiles -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-tile d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small text-muted fw-semibold">Registered Sports</div>
                        <div class="h3 fw-bold text-navy mb-0"><?= count($memberships) ?></div>
                    </div>
                    <div class="feature-icon-box"><i class="bi bi-dribbble"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-tile d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small text-muted fw-semibold">Active Memberships</div>
                        <div class="h3 fw-bold text-success mb-0"><?= $activeSportsCount ?></div>
                    </div>
                    <div class="feature-icon-box"><i class="bi bi-patch-check-fill"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-tile d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small text-muted fw-semibold">Event Sign-Ups</div>
                        <div class="h3 fw-bold text-navy mb-0"><?= count($eventRegistrations) ?></div>
                    </div>
                    <div class="feature-icon-box"><i class="bi bi-trophy-fill"></i></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Profile & Edit Form -->
            <div class="col-lg-5">
                <div class="club-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <h5 class="fw-bold text-navy mb-0"><i class="bi bi-person-lines-fill me-2 text-success"></i>My Profile</h5>
                        <span class="badge bg-navy text-electric">Member</span>
                    </div>

                    <form action="<?= e(url('actions/profile_action.php')) ?>" method="POST" class="needs-validation" novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="action_type" value="update_profile">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Email Address (Account ID)</label>
                            <input type="email" class="form-control bg-light" value="<?= e($member['email']) ?>" disabled readonly>
                        </div>

                        <div class="mb-3">
                            <label for="profName" class="form-label small fw-semibold">Full Name</label>
                            <input type="text" class="form-control" id="profName" name="name" value="<?= e($member['name']) ?>" required minlength="2" maxlength="120">
                            <div class="invalid-feedback">Please enter your full name.</div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label for="profPhone" class="form-label small fw-semibold">Phone Number</label>
                                <input type="tel" class="form-control" id="profPhone" name="phone" value="<?= e($member['phone']) ?>" required pattern="[0-9+\-\s()]{8,20}">
                            </div>
                            <div class="col-sm-6">
                                <label for="profDob" class="form-label small fw-semibold">Date of Birth</label>
                                <input type="date" class="form-control" id="profDob" name="date_of_birth" value="<?= e($member['date_of_birth'] ?? '') ?>" max="<?= e(date('Y-m-d', strtotime('-6 years'))) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="profGender" class="form-label small fw-semibold">Gender</label>
                            <select class="form-select" id="profGender" name="gender" required>
                                <option value="">Choose...</option>
                                <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                                    <option value="<?= e($g) ?>" <?= ($member['gender'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="profAddress" class="form-label small fw-semibold">Address</label>
                            <textarea class="form-control" id="profAddress" name="address" rows="2" required minlength="5" maxlength="300"><?= e($member['address'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-navy w-100">
                            <i class="bi bi-save2 me-1"></i>Save Profile Changes
                        </button>
                    </form>
                </div>

                <!-- Enroll in Additional Sport -->
                <?php if (!empty($availableSports)): ?>
                    <div class="club-card p-4">
                        <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">
                            <i class="bi bi-plus-circle-fill me-2 text-success"></i>Join Another Sport
                        </h5>
                        <form action="<?= e(url('actions/profile_action.php')) ?>" method="POST" class="needs-validation" novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action_type" value="enroll_sport">

                            <div class="mb-3">
                                <label for="enrollSportId" class="form-label small fw-semibold">Sport</label>
                                <select class="form-select" id="enrollSportId" name="sport_id" required>
                                    <option value="">Select Sport...</option>
                                    <?php foreach ($availableSports as $sp): ?>
                                        <option value="<?= (int) $sp['sport_id'] ?>" <?= $preselectEnroll === (int) $sp['sport_id'] ? 'selected' : '' ?>>
                                            <?= e($sp['sport_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="enrollPlan" class="form-label small fw-semibold">Membership Plan</label>
                                <select class="form-select" id="enrollPlan" name="membership_type" required>
                                    <option value="Annual">Annual</option>
                                    <option value="Quarterly">Quarterly</option>
                                    <option value="Monthly">Monthly</option>
                                    <option value="Student">Student</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-electric w-100">
                                <i class="bi bi-lightning-charge-fill me-1"></i>Request Sport Membership
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Memberships, Event Registrations & Upcoming Events -->
            <div class="col-lg-7 d-flex flex-column gap-4">
                <!-- Registered Sports & Membership Status -->
                <div class="club-card p-4">
                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">
                        <i class="bi bi-card-checklist me-2 text-success"></i>My Registered Sports &amp; Status
                    </h5>

                    <?php if (empty($memberships)): ?>
                        <div class="alert alert-info mb-0 border-0">You have not enrolled in any sports yet.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-modern align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Sport</th>
                                        <th>Plan</th>
                                        <th>Registered On</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($memberships as $m): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-navy"><?= e($m['sport_name']) ?></div>
                                                <div class="small text-muted"><?= e($m['coach_name']) ?></div>
                                            </td>
                                            <td><span class="badge bg-light text-navy border"><?= e($m['membership_type']) ?></span></td>
                                            <td class="small text-muted"><?= e(date('M d, Y', strtotime($m['registration_date']))) ?></td>
                                            <td>
                                                <span class="badge-status <?= e(status_badge_class($m['status'])) ?>">
                                                    <?= e($m['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Event Registrations & Status -->
                <div class="club-card p-4">
                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">
                        <i class="bi bi-trophy-fill me-2 text-success"></i>My Tournament &amp; Event Registrations
                    </h5>

                    <?php if (empty($eventRegistrations)): ?>
                        <div class="alert alert-light border mb-0">
                            You haven&rsquo;t registered for any tournaments yet. Browse upcoming events below!
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-modern align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Date &amp; Venue</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($eventRegistrations as $er): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-navy"><?= e($er['event_name']) ?></div>
                                                <div class="small text-muted"><?= e($er['sport_name']) ?></div>
                                            </td>
                                            <td class="small">
                                                <div class="fw-medium"><?= e(date('M d, Y', strtotime($er['event_date']))) ?></div>
                                                <div class="text-muted"><?= e($er['venue']) ?></div>
                                            </td>
                                            <td>
                                                <span class="badge-status <?= e(status_badge_class($er['status'])) ?>">
                                                    <?= e($er['status']) ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <?php if ($er['status'] === 'Pending'): ?>
                                                    <form action="<?= e(url('actions/event_register_action.php')) ?>" method="POST" class="d-inline" data-confirm="Cancel your pending registration for <?= e($er['event_name']) ?>?">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="action" value="cancel">
                                                        <input type="hidden" name="registration_id" value="<?= (int) $er['registration_id'] ?>">
                                                        <input type="hidden" name="redirect_to" value="dashboard">
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">Cancel</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="small text-muted">&mdash;</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Upcoming Events Quick Sign-Up -->
                <div class="club-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <h5 class="fw-bold text-navy mb-0">
                            <i class="bi bi-calendar-event-fill me-2 text-success"></i>Upcoming Club Events
                        </h5>
                        <a href="<?= e(url('events.php')) ?>" class="small fw-semibold text-navy">View All</a>
                    </div>

                    <?php if (empty($upcomingEvents)): ?>
                        <p class="text-muted small mb-0">No upcoming events scheduled right now.</p>
                    <?php else: ?>
                        <div class="d-grid gap-3">
                            <?php foreach ($upcomingEvents as $ue): ?>
                                <?php $alreadyReg = in_array((int) $ue['event_id'], $registeredEventIds, true); ?>
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 p-3 rounded-3 bg-light border">
                                    <div>
                                        <div class="fw-bold text-navy"><?= e($ue['event_name']) ?></div>
                                        <div class="small text-muted">
                                            <span class="badge bg-navy text-electric me-1"><?= e($ue['sport_name']) ?></span>
                                            <?= e(date('M d, Y', strtotime($ue['event_date']))) ?> &bull; <?= e($ue['venue']) ?>
                                        </div>
                                    </div>
                                    <?php if ($alreadyReg): ?>
                                        <span class="badge-status badge-status-success">Registered</span>
                                    <?php else: ?>
                                        <form action="<?= e(url('actions/event_register_action.php')) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="event_id" value="<?= (int) $ue['event_id'] ?>">
                                            <input type="hidden" name="redirect_to" value="dashboard">
                                            <button type="submit" class="btn btn-electric btn-sm px-3">Register</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
