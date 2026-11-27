<?php
/**
 * Contact Us Page
 * Displays club contact details, social links, and stores enquiries in MySQL.
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Contact Us';
$activeNav = 'contact';

$oldName = old_input('name');
$oldEmail = old_input('email');
$oldSubject = old_input('subject');
$oldMessage = old_input('message');
clear_old_input();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="hero-pill mb-2"><i class="bi bi-envelope-fill"></i> Get In Touch</span>
        <h1 class="display-5 fw-bold mt-2 mb-2">Contact <?= e(APP_NAME) ?></h1>
        <p class="lead text-light-muted mb-0 col-lg-8">
            Have questions about memberships, coaching trials, or ground bookings? Send us a message and our team will respond promptly.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Information Column -->
            <div class="col-lg-5">
                <div class="bg-navy text-white rounded-4 p-4 p-lg-5 h-100 shadow">
                    <h3 class="fw-bold mb-3">Club Desk &amp; Location</h3>
                    <p class="text-light-muted small mb-4">
                        Visit our administrative reception at the main pavilion or reach out through phone and email during operating hours.
                    </p>

                    <div class="d-grid gap-4 mb-4">
                        <div class="d-flex gap-3">
                            <span class="brand-badge flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></span>
                            <div>
                                <div class="fw-semibold">Address</div>
                                <div class="small text-light-muted"><?= e(CLUB_ADDRESS) ?></div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <span class="brand-badge flex-shrink-0"><i class="bi bi-telephone-fill"></i></span>
                            <div>
                                <div class="fw-semibold">Phone</div>
                                <div class="small text-light-muted"><?= e(CLUB_PHONE) ?></div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <span class="brand-badge flex-shrink-0"><i class="bi bi-envelope-fill"></i></span>
                            <div>
                                <div class="fw-semibold">Email</div>
                                <div class="small text-light-muted"><?= e(CLUB_EMAIL) ?></div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <span class="brand-badge flex-shrink-0"><i class="bi bi-clock-fill"></i></span>
                            <div>
                                <div class="fw-semibold">Operating Hours</div>
                                <div class="small text-light-muted">Monday - Sunday: 5:30 AM - 9:30 PM</div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-secondary border-opacity-25">
                    <div class="small fw-semibold mb-2">Follow Us</div>
                    <div class="d-flex gap-2">
                        <a href="#top" class="social-icon" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#top" class="social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#top" class="social-icon" aria-label="Twitter X"><i class="bi bi-twitter-x"></i></a>
                        <a href="#top" class="social-icon" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form Column -->
            <div class="col-lg-7">
                <div class="club-card p-4 p-lg-5 h-100">
                    <h3 class="fw-bold text-navy mb-2">Send an Enquiry</h3>
                    <p class="text-muted small mb-4">All enquiries are recorded in our club database for quick administrative follow-up.</p>

                    <form action="<?= e(url('actions/contact_action.php')) ?>" method="POST" class="needs-validation" novalidate>
                        <?= csrf_field() ?>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactName" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="contactName" name="name" value="<?= e($oldName) ?>" required minlength="2" maxlength="120" placeholder="Enter your name">
                                <div class="invalid-feedback">Please enter your full name (at least 2 characters).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="contactEmail" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="contactEmail" name="email" value="<?= e($oldEmail) ?>" required maxlength="160" placeholder="you@example.com">
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>

                            <div class="col-12">
                                <label for="contactSubject" class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="contactSubject" name="subject" value="<?= e($oldSubject) ?>" required minlength="3" maxlength="200" placeholder="e.g., Football Trial Enquiry">
                                <div class="invalid-feedback">Please enter a subject (at least 3 characters).</div>
                            </div>

                            <div class="col-12">
                                <label for="contactMessage" class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="contactMessage" name="message" rows="5" required minlength="10" maxlength="1500" data-char-target="contactCharCount" placeholder="Write your message here..."><?= e($oldMessage) ?></textarea>
                                <div class="d-flex justify-content-between mt-1">
                                    <div class="invalid-feedback">Please write at least 10 characters.</div>
                                    <small id="contactCharCount" class="text-muted ms-auto">0 / 1500 characters</small>
                                </div>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-electric btn-lg px-4">
                                    <i class="bi bi-send-fill me-2"></i>Submit Enquiry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
