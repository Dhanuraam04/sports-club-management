<?php
/**
 * Sports & Activities Catalog Page
 * Displays all sports dynamically from MySQL with live search & filtering.
 */
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pageTitle = 'Sports & Activities';
$activeNav = 'sports';

$pdo = get_db();
$sports = $pdo->query(
    'SELECT sport_id, sport_name, description, facilities, coach_name, schedule, image
     FROM sports
     ORDER BY sport_id ASC'
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="hero-pill mb-2"><i class="bi bi-dribbble"></i> Sports Academies</span>
        <h1 class="display-5 fw-bold mt-2 mb-2">Sports &amp; Training Activities</h1>
        <p class="lead text-light-muted mb-0 col-lg-8">
            Explore our specialized sports programs, dedicated facilities, and coaching schedules. Choose your discipline and join today.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Search & Filter Bar -->
        <div class="club-card p-3 p-md-4 mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="search" id="catalogSearch" class="form-control border-start-0" placeholder="Search sports, facilities, or coaches...">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <button type="button" class="filter-pill active" data-filter-category="all">All Sports</button>
                        <?php foreach ($sports as $sp): ?>
                            <button type="button" class="filter-pill" data-filter-category="<?= e(strtolower($sp['sport_name'])) ?>">
                                <?= e($sp['sport_name']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sports Cards Grid -->
        <div class="row g-4" id="sportsGrid">
            <?php foreach ($sports as $sport): ?>
                <?php
                    $searchHaystack = $sport['sport_name'] . ' ' . $sport['description'] . ' ' . $sport['facilities'] . ' ' . $sport['coach_name'];
                ?>
                <div class="col-lg-4 col-md-6 filterable-item"
                     data-category="<?= e(strtolower($sport['sport_name'])) ?>"
                     data-search="<?= e($searchHaystack) ?>">
                    <div class="club-card h-100 d-flex flex-column">
                        <div class="sport-card-img-wrap">
                            <img src="<?= e(url($sport['image'])) ?>" alt="<?= e($sport['sport_name']) ?>">
                            <span class="sport-badge-overlay"><?= e($sport['sport_name']) ?></span>
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <h4 class="fw-bold text-navy mb-2"><?= e($sport['sport_name']) ?></h4>
                            <p class="text-muted small mb-3 flex-grow-1"><?= e($sport['description']) ?></p>

                            <div class="bg-light rounded-3 p-3 mb-3 small d-grid gap-2">
                                <div><strong class="text-navy"><i class="bi bi-building me-1 text-success"></i>Facilities:</strong> <?= e($sport['facilities']) ?></div>
                                <div><strong class="text-navy"><i class="bi bi-person-badge me-1 text-success"></i>Coach:</strong> <?= e($sport['coach_name']) ?></div>
                                <div><strong class="text-navy"><i class="bi bi-clock me-1 text-success"></i>Schedule:</strong> <?= e($sport['schedule']) ?></div>
                            </div>

                            <?php if (is_logged_in() && !is_admin()): ?>
                                <a href="<?= e(url('dashboard.php?enroll_sport=' . (int) $sport['sport_id'])) ?>" class="btn btn-electric w-100">
                                    <i class="bi bi-plus-circle-fill me-1"></i>Register in Dashboard
                                </a>
                            <?php else: ?>
                                <a href="<?= e(url('register.php?sport_id=' . (int) $sport['sport_id'])) ?>" class="btn btn-navy w-100">
                                    <i class="bi bi-lightning-charge-fill me-1 text-electric"></i>Register for <?= e($sport['sport_name']) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="catalogEmptyState" class="alert alert-info mt-4 d-none border-0 shadow-sm">
            <i class="bi bi-search me-2"></i>No matching sports found. Try clearing your search or selecting "All Sports".
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
