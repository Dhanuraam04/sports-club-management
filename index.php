<?php
/**
 * Home Page - Apex Sports Club Management System
 */
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pageTitle = 'Home';
$activeNav = 'home';

$pdo = get_db();

// Live database metrics for hero stats
$memberCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
$sportCount = (int) $pdo->query('SELECT COUNT(*) FROM sports')->fetchColumn();
$upcomingEventCount = (int) $pdo->query('SELECT COUNT(*) FROM events WHERE event_date >= CURDATE()')->fetchColumn();

// Featured sports (top 6)
$featuredSports = $pdo->query(
    'SELECT sport_id, sport_name, description, facilities, schedule, image
     FROM sports
     ORDER BY sport_id ASC
     LIMIT 6'
)->fetchAll();

// Upcoming events (next 3)
$upcomingEvents = $pdo->query(
    'SELECT e.event_id, e.event_name, e.event_date, e.venue, e.description, s.sport_name
     FROM events e
     INNER JOIN sports s ON s.sport_id = e.sport_id
     WHERE e.event_date >= CURDATE()
     ORDER BY e.event_date ASC
     LIMIT 3'
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section py-5 py-lg-6" id="top">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-pill mb-3">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <span>Premier Multi-Sport Training &amp; Tournament Hub</span>
                </div>
                <h1 class="display-4 fw-bold mb-3 lh-sm">
                    Train Harder. <span class="text-electric">Compete Smarter.</span> Achieve More.
                </h1>
                <p class="lead text-light-muted mb-4">
                    Welcome to <strong><?= e(APP_NAME) ?></strong> &mdash; a centralized sports club management platform connecting athletes, certified coaches, world-class courts, and inter-collegiate tournaments under one roof.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="<?= e(url('register.php')) ?>" class="btn btn-electric btn-lg px-4">
                        <i class="bi bi-person-plus-fill me-2"></i>Join Now
                    </a>
                    <a href="<?= e(url('sports.php')) ?>" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-grid-fill me-2"></i>Explore Sports
                    </a>
                </div>

                <!-- Live DB Stats Row -->
                <div class="row g-3 pt-2">
                    <div class="col-4">
                        <div class="hero-stat-card">
                            <div class="h3 fw-bold text-electric mb-0"><?= e((string) $memberCount) ?>+</div>
                            <div class="small text-light-muted">Active Members</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="hero-stat-card">
                            <div class="h3 fw-bold text-white mb-0"><?= e((string) $sportCount) ?></div>
                            <div class="small text-light-muted">Sports Academies</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="hero-stat-card">
                            <div class="h3 fw-bold text-electric mb-0"><?= e((string) $upcomingEventCount) ?></div>
                            <div class="small text-light-muted">Upcoming Events</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-frame">
                    <img src="<?= e(url('assets/images/hero-stadium.svg')) ?>" alt="Apex Sports Club Stadium" class="img-fluid w-100">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Welcome & Club Introduction -->
<section class="py-5 bg-white border-bottom">
    <div class="container py-lg-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-5">
                <span class="text-uppercase fw-bold small text-success tracking-wide">Welcome to Apex Sports</span>
                <h2 class="fw-bold text-navy mt-1 mb-3">A Real-World Digital Platform for Modern Athletics</h2>
                <p class="text-muted mb-3">
                    From grassroots college athletes to regional tournament contenders, Apex Sports Club provides structured coaching programs, transparent membership tracking, and instant tournament registration.
                </p>
                <a href="<?= e(url('about.php')) ?>" class="btn btn-navy">
                    Discover Our Story <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="club-card p-4 h-100">
                            <div class="feature-icon-box mb-3"><i class="bi bi-award-fill"></i></div>
                            <h5 class="fw-bold text-navy">Certified Coaching</h5>
                            <p class="text-muted small mb-0">Dedicated national and state-level coaches guiding technical drills, biomechanics, and match strategy.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="club-card p-4 h-100">
                            <div class="feature-icon-box mb-3"><i class="bi bi-building-check"></i></div>
                            <h5 class="fw-bold text-navy">Pro Infrastructure</h5>
                            <p class="text-muted small mb-0">Floodlit turf fields, BWF cushioned badminton courts, maple hardwood indoor arena, and 400m synthetic track.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="club-card p-4 h-100">
                            <div class="feature-icon-box mb-3"><i class="bi bi-calendar2-check-fill"></i></div>
                            <h5 class="fw-bold text-navy">One-Click Tournaments</h5>
                            <p class="text-muted small mb-0">Browse upcoming championships and track your registration approval status live from your member dashboard.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="club-card p-4 h-100">
                            <div class="feature-icon-box mb-3"><i class="bi bi-shield-lock-fill"></i></div>
                            <h5 class="fw-bold text-navy">Centralized Portal</h5>
                            <p class="text-muted small mb-0">Seamless member self-service and real-time administrative management backed by PHP &amp; MySQL.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Sports Section -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="text-uppercase fw-bold small text-success tracking-wide">Disciplines</span>
                <h2 class="fw-bold text-navy mb-0">Featured Sports &amp; Academies</h2>
            </div>
            <a href="<?= e(url('sports.php')) ?>" class="btn btn-outline-navy">
                View All Sports <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredSports as $sport): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="club-card h-100 d-flex flex-column">
                        <div class="sport-card-img-wrap">
                            <img src="<?= e(url($sport['image'])) ?>" alt="<?= e($sport['sport_name']) ?>">
                            <span class="sport-badge-overlay"><?= e($sport['sport_name']) ?></span>
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <h5 class="fw-bold text-navy mb-2"><?= e($sport['sport_name']) ?></h5>
                            <p class="text-muted small mb-3 flex-grow-1"><?= e($sport['description']) ?></p>
                            <div class="small text-navy fw-medium mb-3">
                                <i class="bi bi-geo-alt-fill text-success me-1"></i><?= e($sport['facilities']) ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="small text-muted"><i class="bi bi-clock me-1"></i>Daily Batches</span>
                                <a href="<?= e(url('register.php?sport_id=' . (int) $sport['sport_id'])) ?>" class="btn btn-navy btn-sm px-3">
                                    Join Sport
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Club Facilities Highlight -->
<section class="py-5 bg-navy-gradient text-white">
    <div class="container py-lg-3">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <span class="text-uppercase fw-bold small text-electric tracking-wide">World-Class Campus</span>
            <h2 class="fw-bold mt-1">Club Facilities &amp; Infrastructure</h2>
            <p class="text-light-muted">Designed for peak performance, injury prevention, and competitive match readiness.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="hero-stat-card h-100">
                    <i class="bi bi-brightness-high-fill text-electric fs-3 mb-2 d-block"></i>
                    <h5 class="fw-bold">Floodlit Grounds</h5>
                    <p class="small text-light-muted mb-0">LED stadium lighting for evening cricket, football, and tennis sessions.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="hero-stat-card h-100">
                    <i class="bi bi-heart-pulse-fill text-electric fs-3 mb-2 d-block"></i>
                    <h5 class="fw-bold">Strength &amp; Physio</h5>
                    <p class="small text-light-muted mb-0">Dedicated athletic conditioning gym, ice recovery zone, and sports physiotherapy.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="hero-stat-card h-100">
                    <i class="bi bi-stopwatch-fill text-electric fs-3 mb-2 d-block"></i>
                    <h5 class="fw-bold">Electronic Timing</h5>
                    <p class="small text-light-muted mb-0">Photo-finish timing gates, shot clocks, and video biomechanics review rooms.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="hero-stat-card h-100">
                    <i class="bi bi-cup-hot-fill text-electric fs-3 mb-2 d-block"></i>
                    <h5 class="fw-bold">Athlete Lounge</h5>
                    <p class="small text-light-muted mb-0">Modern locker rooms, nutrition bar, and tactical team briefing suites.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events Section -->
<section class="py-5 bg-white">
    <div class="container py-lg-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="text-uppercase fw-bold small text-success tracking-wide">Tournaments</span>
                <h2 class="fw-bold text-navy mb-0">Upcoming Events &amp; Trials</h2>
            </div>
            <a href="<?= e(url('events.php')) ?>" class="btn btn-outline-navy">
                View All Events <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <?php if (empty($upcomingEvents)): ?>
            <div class="alert alert-info border-0 shadow-sm">No upcoming events scheduled right now. Check back soon!</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($upcomingEvents as $event): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="club-card p-4 h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-navy text-electric px-3 py-2 rounded-pill"><?= e($event['sport_name']) ?></span>
                                <span class="small fw-semibold text-muted">
                                    <i class="bi bi-calendar3 me-1 text-success"></i><?= e(date('M d, Y', strtotime($event['event_date']))) ?>
                                </span>
                            </div>
                            <h5 class="fw-bold text-navy mb-2"><?= e($event['event_name']) ?></h5>
                            <p class="text-muted small mb-3 flex-grow-1"><?= e($event['description']) ?></p>
                            <div class="small text-navy mb-3">
                                <i class="bi bi-pin-map-fill text-success me-1"></i><?= e($event['venue']) ?>
                            </div>
                            <a href="<?= e(url('events.php')) ?>" class="btn btn-electric btn-sm w-100">
                                Register for Event
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Contact & Join CTA Strip -->
<section class="py-5">
    <div class="container">
        <div class="bg-navy text-white rounded-4 p-4 p-lg-5 shadow-lg">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-2">Ready to Step Onto the Field?</h2>
                    <p class="text-light-muted mb-3">
                        Register online in under two minutes or contact our admissions desk for trial schedules and group bookings.
                    </p>
                    <div class="d-flex flex-wrap gap-4 small text-light-muted">
                        <span><i class="bi bi-telephone-fill text-electric me-2"></i><?= e(CLUB_PHONE) ?></span>
                        <span><i class="bi bi-envelope-fill text-electric me-2"></i><?= e(CLUB_EMAIL) ?></span>
                        <span><i class="bi bi-geo-alt-fill text-electric me-2"></i><?= e(CLUB_ADDRESS) ?></span>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="<?= e(url('register.php')) ?>" class="btn btn-electric px-4">Join Now</a>
                        <a href="<?= e(url('contact.php')) ?>" class="btn btn-outline-light px-4">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
