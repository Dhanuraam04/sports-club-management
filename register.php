<?php
/**
 * Member Registration Page
 * Captures member profile, password, sport selection, and membership type.
 */
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect_to(is_admin() ? 'admin/index.php' : 'dashboard.php');
}

$pageTitle = 'Member Registration';
$activeNav = 'register';

$pdo = get_db();
$sports = $pdo->query('SELECT sport_id, sport_name FROM sports ORDER BY sport_name ASC')->fetchAll();

$preselectedSportId = (int) ($_GET['sport_id'] ?? old_input('sport_id', '0'));
$oldName = old_input('name');
$oldEmail = old_input('email');
$oldPhone = old_input('phone');
$oldDob = old_input('date_of_birth');
$oldGender = old_input('gender');
$oldAddress = old_input('address');
$oldMembershipType = old_input('membership_type', 'Annual');
$oldRegDate = old_input('registration_date', date('Y-m-d'));
clear_old_input();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="hero-pill mb-2"><i class="bi bi-person-plus-fill"></i> Membership Sign-Up</span>
        <h1 class="display-5 fw-bold mt-2 mb-2">Become an Apex Club Member</h1>
        <p class="lead text-light-muted mb-0 col-lg-8">
            Complete your registration below to activate your club profile, select your primary sport, and gain access to tournaments.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="club-card p-4 p-lg-5">
                    <form action="<?= e(url('actions/register_action.php')) ?>" method="POST" class="needs-validation" novalidate>
                        <?= csrf_field() ?>

                        <h4 class="fw-bold text-navy mb-3 pb-2 border-bottom">1. Personal Information</h4>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="regName" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="regName" name="name" value="<?= e($oldName) ?>" required minlength="2" maxlength="120" placeholder="e.g., Aarav Sharma">
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="regEmail" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="regEmail" name="email" value="<?= e($oldEmail) ?>" required maxlength="160" placeholder="you@example.com">
                                <div class="invalid-feedback">Please provide a valid email address.</div>
                            </div>

                            <div class="col-md-4">
                                <label for="regPhone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="regPhone" name="phone" value="<?= e($oldPhone) ?>" required pattern="[0-9+\-\s()]{8,20}" placeholder="+91 98765 43210">
                                <div class="invalid-feedback">Please enter a valid 8-20 digit phone number.</div>
                            </div>

                            <div class="col-md-4">
                                <label for="regDob" class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="regDob" name="date_of_birth" value="<?= e($oldDob) ?>" max="<?= e(date('Y-m-d', strtotime('-6 years'))) ?>" required>
                                <div class="invalid-feedback">Please select a valid date of birth (minimum age 6 years).</div>
                            </div>

                            <div class="col-md-4">
                                <label for="regGender" class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
                                <select class="form-select" id="regGender" name="gender" required>
                                    <option value="">Choose...</option>
                                    <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                                        <option value="<?= e($g) ?>" <?= $oldGender === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Please select your gender.</div>
                            </div>

                            <div class="col-12">
                                <label for="regAddress" class="form-label fw-semibold">Residential Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="regAddress" name="address" rows="2" required minlength="5" maxlength="300" placeholder="House No, Street, City, PIN"><?= e($oldAddress) ?></textarea>
                                <div class="invalid-feedback">Please enter your complete residential address.</div>
                            </div>
                        </div>

                        <h4 class="fw-bold text-navy mb-3 pb-2 border-bottom">2. Sport &amp; Membership Plan</h4>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label for="sportSelect" class="form-label fw-semibold">Selected Sport <span class="text-danger">*</span></label>
                                <select class="form-select" id="sportSelect" name="sport_id" required>
                                    <option value="">Select Sport...</option>
                                    <?php foreach ($sports as $sport): ?>
                                        <option value="<?= (int) $sport['sport_id'] ?>" <?= $preselectedSportId === (int) $sport['sport_id'] ? 'selected' : '' ?>>
                                            <?= e($sport['sport_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Please choose a primary sport.</div>
                            </div>

                            <div class="col-md-4">
                                <label for="membershipTypeSelect" class="form-label fw-semibold">Membership Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="membershipTypeSelect" name="membership_type" required>
                                    <?php foreach (['Monthly', 'Quarterly', 'Annual', 'Student'] as $plan): ?>
                                        <option value="<?= e($plan) ?>" <?= $oldMembershipType === $plan ? 'selected' : '' ?>><?= e($plan) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Please select a membership type.</div>
                            </div>

                            <div class="col-md-4">
                                <label for="regDate" class="form-label fw-semibold">Registration Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="regDate" name="registration_date" value="<?= e($oldRegDate) ?>" required>
                                <div class="invalid-feedback">Please confirm the registration date.</div>
                            </div>

                            <div class="col-12">
                                <div id="membershipSummaryPreview" class="p-3 rounded-3 bg-light border"></div>
                            </div>
                        </div>

                        <h4 class="fw-bold text-navy mb-3 pb-2 border-bottom">3. Account Security</h4>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="regPassword" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="regPassword" name="password" required minlength="6" placeholder="Minimum 6 characters">
                                    <button class="btn btn-outline-secondary btn-toggle-pw" type="button" data-toggle-password="regPassword" aria-label="Show password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback">Password must be at least 6 characters long.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="regConfirmPassword" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="regConfirmPassword" name="confirm_password" required minlength="6" placeholder="Re-enter password">
                                    <button class="btn btn-outline-secondary btn-toggle-pw" type="button" data-toggle-password="regConfirmPassword" aria-label="Show password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback">Passwords must match.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <span class="small text-muted">
                                Already registered? <a href="<?= e(url('login.php')) ?>" class="fw-semibold text-navy">Log in here</a>
                            </span>
                            <button type="submit" class="btn btn-electric btn-lg px-5">
                                <i class="bi bi-check2-circle me-2"></i>Complete Registration
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
