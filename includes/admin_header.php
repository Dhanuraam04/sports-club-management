<?php
/**
 * Shared Admin Layout Header & Sidebar Template
 * Enforces admin authentication automatically.
 */
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_admin();

$adminPageTitle = isset($adminPageTitle) && $adminPageTitle !== ''
    ? $adminPageTitle . ' | Admin - ' . APP_NAME
    : 'Admin Dashboard | ' . APP_NAME;

$adminNav = $adminNav ?? 'overview';
$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminPageTitle) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-wrapper d-flex min-vh-100">
    <!-- Sidebar (Desktop) + Offcanvas (Mobile) -->
    <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25 d-lg-none">
            <h5 class="offcanvas-title text-white fw-bold" id="adminSidebarLabel">
                APEX <span class="text-electric">ADMIN</span>
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
        </div>

        <div class="d-flex flex-column h-100 p-3">
            <a href="<?= e(url('admin/index.php')) ?>" class="d-none d-lg-flex align-items-center gap-2 text-decoration-none mb-4 px-2 pt-1">
                <span class="brand-badge"><i class="bi bi-shield-check"></i></span>
                <span class="brand-text fs-5 text-white fw-bold">APEX <span class="text-electric">ADMIN</span></span>
            </a>

            <div class="small text-uppercase text-light-muted fw-semibold px-2 mb-2 tracking-wide">Management</div>
            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <li class="nav-item">
                    <a href="<?= e(url('admin/index.php')) ?>" class="nav-link admin-nav-link <?= $adminNav === 'overview' ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard Overview
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= e(url('admin/members.php')) ?>" class="nav-link admin-nav-link <?= $adminNav === 'members' ? 'active' : '' ?>">
                        <i class="bi bi-people-fill me-2"></i>Members &amp; Plans
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= e(url('admin/sports.php')) ?>" class="nav-link admin-nav-link <?= $adminNav === 'sports' ? 'active' : '' ?>">
                        <i class="bi bi-dribbble me-2"></i>Sports Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= e(url('admin/events.php')) ?>" class="nav-link admin-nav-link <?= $adminNav === 'events' ? 'active' : '' ?>">
                        <i class="bi bi-calendar-event-fill me-2"></i>Events &amp; Tournaments
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= e(url('admin/registrations.php')) ?>" class="nav-link admin-nav-link <?= $adminNav === 'registrations' ? 'active' : '' ?>">
                        <i class="bi bi-clipboard-check-fill me-2"></i>Event Registrations
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= e(url('admin/messages.php')) ?>" class="nav-link admin-nav-link <?= $adminNav === 'messages' ? 'active' : '' ?>">
                        <i class="bi bi-envelope-paper-fill me-2"></i>Contact Enquiries
                    </a>
                </li>
            </ul>

            <hr class="border-secondary border-opacity-25">
            <div class="d-grid gap-2">
                <a href="<?= e(url('index.php')) ?>" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-globe me-1"></i>View Public Site
                </a>
                <a href="<?= e(url('logout.php')) ?>" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Sign Out
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Admin Content Column -->
    <div class="admin-main flex-grow-1 d-flex flex-column">
        <header class="admin-topbar bg-white border-bottom px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center sticky-top">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-navy d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h5 mb-0 fw-bold text-navy"><?= e($adminHeading ?? 'Admin Dashboard') ?></h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-navy text-white px-3 py-2 rounded-pill">
                    <i class="bi bi-person-badge me-1 text-electric"></i><?= e(current_user_name()) ?>
                </span>
            </div>
        </header>

        <div class="p-3 p-lg-4 flex-grow-1">
            <?php if (!empty($flashes)): ?>
                <?php foreach ($flashes as $flash): ?>
                    <?php
                        $alertType = in_array($flash['type'], ['success', 'danger', 'warning', 'info'], true)
                            ? $flash['type']
                            : 'info';
                    ?>
                    <div class="alert alert-<?= e($alertType) ?> alert-dismissible fade show shadow-sm border-0 auto-dismiss-alert" role="alert">
                        <?= e($flash['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
