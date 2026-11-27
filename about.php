<?php
/**
 * About Us Page - History, Vision, Mission, Achievements, Facilities & Sports Categories
 */
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pageTitle = 'About Us';
$activeNav = 'about';

$pdo = get_db();
$sports = $pdo->query('SELECT sport_id, sport_name, facilities, coach_name FROM sports ORDER BY sport_name ASC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="hero-pill mb-2"><i class="bi bi-info-circle-fill"></i> About <?= e(APP_NAME) ?></span>
        <h1 class="display-5 fw-bold mt-2 mb-2">Built for Discipline, Community &amp; Championship Spirit</h1>
        <p class="lead text-light-muted mb-0 col-lg-8">
            Since 2012, Apex Sports Club has united student athletes, recreational players, and certified coaches inside a modern multi-sport ecosystem.
        </p>
    </div>
</section>

<!-- Club History -->
<section class="py-5 bg-white border-bottom">
    <div class="container py-lg-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="text-uppercase fw-bold small text-success tracking-wide">Our Heritage</span>
                <h2 class="fw-bold text-navy mt-1 mb-3">Over a Decade of Sporting Excellence</h2>
                <p class="text-muted">
                    Founded in 2012 alongside the University Sports Complex, Apex Sports Club began with two turf cricket nets and a single outdoor football pitch. Over the years, sustained investment in infrastructure and sports science transformed it into a seven-discipline athletic hub.
                </p>
                <p class="text-muted mb-0">
                    Today, our centralized digital platform empowers members to register for coaching batches, enter regional tournaments, and track memberships transparently while enabling administrators to coordinate events seamlessly.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="club-card p-4 text-center bg-navy text-white h-100">
                            <div class="display-6 fw-bold text-electric">14+</div>
                            <div class="small text-light-muted mt-1">Years of Athletic Training</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="club-card p-4 text-center h-100">
                            <div class="display-6 fw-bold text-navy">45+</div>
                            <div class="small text-muted mt-1">Inter-College Trophies</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="club-card p-4 text-center h-100">
                            <div class="display-6 fw-bold text-navy">18</div>
                            <div class="small text-muted mt-1">Certified Coaches &amp; Trainers</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="club-card p-4 text-center bg-navy text-white h-100">
                            <div class="display-6 fw-bold text-electric">12 Acres</div>
                            <div class="small text-light-muted mt-1">Indoor &amp; Outdoor Campus</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="club-card p-4 p-lg-5 h-100">
                    <div class="feature-icon-box-dark mb-3"><i class="bi bi-eye-fill"></i></div>
                    <h3 class="fw-bold text-navy mb-3">Our Vision</h3>
                    <p class="text-muted mb-0">
                        To be the region&rsquo;s premier collegiate and community sports institution, recognized for developing resilient athletes, fostering inclusive sportsmanship, and setting benchmarks in sports technology and facility management.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="club-card p-4 p-lg-5 h-100">
                    <div class="feature-icon-box-dark mb-3"><i class="bi bi-bullseye"></i></div>
                    <h3 class="fw-bold text-navy mb-3">Our Mission</h3>
                    <p class="text-muted mb-0">
                        To deliver structured, accessible, and data-backed coaching across diverse sporting disciplines while maintaining safe, tournament-grade infrastructure and transparent digital operations for every member.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Achievements -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold small text-success tracking-wide">Milestones</span>
            <h2 class="fw-bold text-navy mt-1">Club Achievements</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="club-card p-4 h-100">
                    <span class="badge bg-navy text-electric mb-2">2025 Champions</span>
                    <h5 class="fw-bold text-navy">State Inter-University Cricket Cup</h5>
                    <p class="small text-muted mb-0">Undefeated 7-match campaign led by our Senior Turf Academy squad.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="club-card p-4 h-100">
                    <span class="badge bg-navy text-electric mb-2">2025 Gold</span>
                    <h5 class="fw-bold text-navy">Regional Badminton Doubles Open</h5>
                    <p class="small text-muted mb-0">Swept both Men&rsquo;s and Mixed Doubles titles at the Indoor Nationals Qualifier.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="club-card p-4 h-100">
                    <span class="badge bg-navy text-electric mb-2">2026 Accreditation</span>
                    <h5 class="fw-bold text-navy">Green Stadium Infrastructure Award</h5>
                    <p class="small text-muted mb-0">Honored for solar floodlighting and rainwater harvesting across our 12-acre campus.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Facilities & Sports Categories (Dynamic from MySQL) -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="text-uppercase fw-bold small text-success tracking-wide">Infrastructure</span>
                <h2 class="fw-bold text-navy mb-0">Sports Categories &amp; Facilities</h2>
            </div>
            <a href="<?= e(url('sports.php')) ?>" class="btn btn-electric">Explore All Sports</a>
        </div>

        <div class="row g-3">
            <?php foreach ($sports as $sport): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="club-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold text-navy mb-0"><?= e($sport['sport_name']) ?></h5>
                            <i class="bi bi-check-circle-fill text-success"></i>
                        </div>
                        <p class="small text-muted mb-2"><strong>Facilities:</strong> <?= e($sport['facilities']) ?></p>
                        <p class="small text-navy mb-0"><strong>Lead Coach:</strong> <?= e($sport['coach_name']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
