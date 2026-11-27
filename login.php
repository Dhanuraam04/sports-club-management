<?php
/**
 * Member & Admin Login Page
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect_to(is_admin() ? 'admin/index.php' : 'dashboard.php');
}

$pageTitle = 'Login';
$activeNav = 'login';

$oldEmail = old_input('email');
clear_old_input();

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container py-lg-4">
        <div class="row justify-content-center align-items-center g-4">
            <div class="col-lg-5">
                <div class="club-card p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <span class="feature-icon-box-dark mb-3"><i class="bi bi-shield-lock-fill"></i></span>
                        <h2 class="fw-bold text-navy mb-1">Portal Sign In</h2>
                        <p class="text-muted small mb-0">Access your Member Dashboard or Admin Console</p>
                    </div>

                    <!-- Portal Mode Pills -->
                    <ul class="nav nav-pills nav-fill mb-4 bg-light p-1 rounded-3" id="loginTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold" id="member-tab" data-bs-toggle="pill" data-bs-target="#member-pane" type="button" role="tab" onclick="document.getElementById('loginPortalInput').value='member'">
                                <i class="bi bi-person-fill me-1"></i>Member Login
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="admin-tab" data-bs-toggle="pill" data-bs-target="#admin-pane" type="button" role="tab" onclick="document.getElementById('loginPortalInput').value='admin'">
                                <i class="bi bi-shield-check me-1"></i>Admin Login
                            </button>
                        </li>
                    </ul>

                    <form action="<?= e(url('actions/login_action.php')) ?>" method="POST" class="needs-validation" novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="login_portal" id="loginPortalInput" value="member">

                        <div class="mb-3">
                            <label for="loginEmail" class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control" id="loginEmail" name="email" value="<?= e($oldEmail) ?>" required placeholder="name@example.com">
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>

                        <div class="mb-4">
                            <label for="loginPassword" class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="loginPassword" name="password" required minlength="4" placeholder="Enter your password">
                                <button class="btn btn-outline-secondary btn-toggle-pw" type="button" data-toggle-password="loginPassword" aria-label="Show password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Please enter your password.</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-electric btn-lg w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                    </form>

                    <div class="text-center small text-muted">
                        New to <?= e(APP_NAME) ?>? <a href="<?= e(url('register.php')) ?>" class="fw-semibold text-navy">Register as a Member</a>
                    </div>
                </div>
            </div>

            <!-- Demo Credentials Card for Evaluators -->
            <div class="col-lg-5">
                <div class="bg-navy text-white rounded-4 p-4 p-lg-5 shadow">
                    <span class="hero-pill mb-3"><i class="bi bi-key-fill"></i> Seeded Demo Accounts</span>
                    <h4 class="fw-bold mb-3">Quick Test Credentials</h4>
                    <p class="text-light-muted small mb-4">
                        Use the seeded accounts below after importing <code>database/sports_club_db.sql</code>, or create a brand-new member account via the registration form.
                    </p>

                    <div class="hero-stat-card mb-3">
                        <div class="small text-electric fw-bold text-uppercase mb-1">Admin Account</div>
                        <div class="small"><strong>Email:</strong> <code>admin@apexsportsclub.com</code></div>
                        <div class="small"><strong>Password:</strong> <code>password</code></div>
                    </div>

                    <div class="hero-stat-card">
                        <div class="small text-electric fw-bold text-uppercase mb-1">Member Account</div>
                        <div class="small"><strong>Email:</strong> <code>aarav@example.com</code></div>
                        <div class="small"><strong>Password:</strong> <code>password</code></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
