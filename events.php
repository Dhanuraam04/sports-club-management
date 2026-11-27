<?php
/**
 * Events & Tournaments Page
 * Displays upcoming events with live search/filtering and member event registration.
 */
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Events & Tournaments';
$activeNav = 'events';

$pdo = get_db();

$events = $pdo->query(
    'SELECT e.event_id, e.event_name, e.sport_id, e.event_date, e.venue, e.description,
            s.sport_name,
            (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.event_id) AS total_registered
     FROM events e
     INNER JOIN sports s ON s.sport_id = e.sport_id
     ORDER BY e.event_date ASC'
)->fetchAll();

$sportCategories = $pdo->query('SELECT sport_id, sport_name FROM sports ORDER BY sport_name ASC')->fetchAll();

// Map current user's event registrations if logged in
$userRegistrations = [];
if (is_logged_in()) {
    $stmt = $pdo->prepare('SELECT event_id, status FROM event_registrations WHERE user_id = :uid');
    $stmt->execute([':uid' => current_user_id()]);
    foreach ($stmt->fetchAll() as $row) {
        $userRegistrations[(int) $row['event_id']] = $row['status'];
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="hero-pill mb-2"><i class="bi bi-calendar-event-fill"></i> Competitive Calendar</span>
        <h1 class="display-5 fw-bold mt-2 mb-2">Events &amp; Tournaments</h1>
        <p class="lead text-light-muted mb-0 col-lg-8">
            Discover upcoming championships, selection trials, and inter-college leagues. Register directly and track your approval status.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Search & Sport Category Filter -->
        <div class="club-card p-3 p-md-4 mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="search" id="catalogSearch" class="form-control border-start-0" placeholder="Search tournaments, venues, or sports...">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <button type="button" class="filter-pill active" data-filter-category="all">All Categories</button>
                        <?php foreach ($sportCategories as $cat): ?>
                            <button type="button" class="filter-pill" data-filter-category="<?= e(strtolower($cat['sport_name'])) ?>">
                                <?= e($cat['sport_name']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if (empty($events)): ?>
            <div class="alert alert-info border-0 shadow-sm">No tournaments or events are currently listed.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($events as $event): ?>
                    <?php
                        $eventId = (int) $event['event_id'];
                        $regStatus = $userRegistrations[$eventId] ?? null;
                        $isPast = strtotime($event['event_date']) < strtotime(date('Y-m-d'));
                        $haystack = $event['event_name'] . ' ' . $event['sport_name'] . ' ' . $event['venue'] . ' ' . $event['description'];
                    ?>
                    <div class="col-lg-6 filterable-item"
                         data-category="<?= e(strtolower($event['sport_name'])) ?>"
                         data-search="<?= e($haystack) ?>">
                        <div class="club-card p-4 h-100 d-flex flex-column">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <span class="badge bg-navy text-electric px-3 py-2 rounded-pill">
                                    <i class="bi bi-trophy me-1"></i><?= e($event['sport_name']) ?>
                                </span>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($regStatus !== null): ?>
                                        <span class="badge-status <?= e(status_badge_class($regStatus)) ?>">
                                            Status: <?= e($regStatus) ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="small fw-semibold <?= $isPast ? 'text-muted' : 'text-success' ?>">
                                        <i class="bi bi-calendar3 me-1"></i><?= e(date('M d, Y', strtotime($event['event_date']))) ?>
                                    </span>
                                </div>
                            </div>

                            <h4 class="fw-bold text-navy mb-2"><?= e($event['event_name']) ?></h4>
                            <p class="text-muted small mb-3 flex-grow-1"><?= e($event['description']) ?></p>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 bg-light rounded-3 p-3 mb-3 small">
                                <span><i class="bi bi-geo-alt-fill text-success me-1"></i><strong>Venue:</strong> <?= e($event['venue']) ?></span>
                                <span class="text-muted"><i class="bi bi-people-fill me-1"></i><?= e((string) $event['total_registered']) ?> Registered</span>
                            </div>

                            <?php if ($isPast): ?>
                                <button type="button" class="btn btn-secondary w-100" disabled>Event Completed</button>
                            <?php elseif (!is_logged_in()): ?>
                                <a href="<?= e(url('login.php')) ?>" class="btn btn-navy w-100">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Login to Register
                                </a>
                            <?php elseif (is_admin()): ?>
                                <a href="<?= e(url('admin/registrations.php')) ?>" class="btn btn-outline-navy w-100">
                                    Manage Registrations in Admin
                                </a>
                            <?php elseif ($regStatus !== null): ?>
                                <button type="button" class="btn btn-outline-success w-100" disabled>
                                    <i class="bi bi-check-circle-fill me-1"></i>Registered (<?= e($regStatus) ?>)
                                </button>
                            <?php else: ?>
                                <form action="<?= e(url('actions/event_register_action.php')) ?>" method="POST" class="d-grid">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="event_id" value="<?= $eventId ?>">
                                    <button type="submit" class="btn btn-electric">
                                        <i class="bi bi-lightning-charge-fill me-1"></i>Register for Tournament
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="catalogEmptyState" class="alert alert-info mt-4 d-none border-0 shadow-sm">
                <i class="bi bi-search me-2"></i>No events match your current search or category filter.
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
