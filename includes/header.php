<?php
/**
 * Shared Public & Member Header Template
 * Expects optional $pageTitle (string) and $activeNav (string).
 */
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$pageTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' | ' . APP_NAME
    : APP_NAME . ' | ' . APP_TAGLINE;

$activeNav = $activeNav ?? '';
$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Apex Sports Club Management System - Manage club memberships, sports academies, tournaments, and athletic facilities.">
    <title><?= e($pageTitle) ?></title>

    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Theme Styles -->
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark site-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('index.php')) ?>">
                <span class="brand-badge">
                    <i class="bi bi-trophy-fill"></i>
                </span>
                <span class="brand-text">
                    APEX <span class="text-electric">SPORTS</span>
                </span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeNav === 'about' ? 'active' : '' ?>" href="<?= e(url('about.php')) ?>">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeNav === 'sports' ? 'active' : '' ?>" href="<?= e(url('sports.php')) ?>">Sports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeNav === 'events' ? 'active' : '' ?>" href="<?= e(url('events.php')) ?>">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeNav === 'contact' ? 'active' : '' ?>" href="<?= e(url('contact.php')) ?>">Contact</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0">
                    <?php if (is_logged_in()): ?>
                        <?php if (is_admin()): ?>
                            <a href="<?= e(url('admin/index.php')) ?>" class="btn btn-electric btn-sm px-3">
                                <i class="bi bi-speedometer2 me-1"></i>Admin Panel
                            </a>
                        <?php else: ?>
                            <a href="<?= e(url('dashboard.php')) ?>" class="btn btn-electric btn-sm px-3">
                                <i class="bi bi-person-circle me-1"></i>Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="<?= e(url('logout.php')) ?>" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    <?php else: ?>
                        <a href="<?= e(url('login.php')) ?>" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                        <a href="<?= e(url('register.php')) ?>" class="btn btn-electric btn-sm px-3">
                            <i class="bi bi-lightning-charge-fill me-1"></i>Join Now
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Global Flash Notifications -->
    <?php if (!empty($flashes)): ?>
        <div class="container mt-3 flash-container">
            <?php foreach ($flashes as $flash): ?>
                <?php
                    $alertType = in_array($flash['type'], ['success', 'danger', 'warning', 'info'], true)
                        ? $flash['type']
                        : 'info';
                    $icon = match ($alertType) {
                        'success' => 'bi-check-circle-fill',
                        'danger'  => 'bi-exclamation-triangle-fill',
                        'warning' => 'bi-exclamation-circle-fill',
                        default   => 'bi-info-circle-fill',
                    };
                ?>
                <div class="alert alert-<?= e($alertType) ?> alert-dismissible fade show d-flex align-items-center shadow-sm border-0 auto-dismiss-alert" role="alert">
                    <i class="bi <?= e($icon) ?> me-2 fs-5"></i>
                    <div><?= e($flash['message']) ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <main class="flex-grow-1">
