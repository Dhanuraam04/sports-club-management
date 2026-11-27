<?php
/**
 * Shared Public & Member Footer Template
 */
declare(strict_types=1);
?>
    </main>

    <footer class="site-footer mt-auto pt-5 pb-4">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-badge">
                            <i class="bi bi-trophy-fill"></i>
                        </span>
                        <span class="brand-text fs-5 text-white fw-bold">
                            APEX <span class="text-electric">SPORTS</span>
                        </span>
                    </div>
                    <p class="text-light-muted small mb-3">
                        A premier multi-discipline sports club dedicated to athletic excellence, structured coaching, competitive tournaments, and community fitness.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#top" class="social-icon" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#top" class="social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#top" class="social-icon" aria-label="Twitter X"><i class="bi bi-twitter-x"></i></a>
                        <a href="#top" class="social-icon" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="text-white fw-semibold mb-3">Quick Links</h6>
                    <ul class="list-unstyled footer-links small">
                        <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                        <li><a href="<?= e(url('about.php')) ?>">About Club</a></li>
                        <li><a href="<?= e(url('sports.php')) ?>">Sports &amp; Facilities</a></li>
                        <li><a href="<?= e(url('events.php')) ?>">Events &amp; Leagues</a></li>
                        <li><a href="<?= e(url('contact.php')) ?>">Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 col-6">
                    <h6 class="text-white fw-semibold mb-3">Member Portal</h6>
                    <ul class="list-unstyled footer-links small">
                        <li><a href="<?= e(url('register.php')) ?>">Member Registration</a></li>
                        <li><a href="<?= e(url('login.php')) ?>">Member &amp; Admin Login</a></li>
                        <li><a href="<?= e(url('dashboard.php')) ?>">My Dashboard</a></li>
                        <li><a href="<?= e(url('events.php')) ?>">Tournament Sign-Up</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-semibold mb-3">Club Contact</h6>
                    <ul class="list-unstyled text-light-muted small d-grid gap-2">
                        <li><i class="bi bi-geo-alt-fill text-electric me-2"></i><?= e(CLUB_ADDRESS) ?></li>
                        <li><i class="bi bi-telephone-fill text-electric me-2"></i><?= e(CLUB_PHONE) ?></li>
                        <li><i class="bi bi-envelope-fill text-electric me-2"></i><?= e(CLUB_EMAIL) ?></li>
                        <li><i class="bi bi-clock-fill text-electric me-2"></i>Mon - Sun: 5:30 AM - 9:30 PM</li>
                    </ul>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 gap-2">
                <p class="mb-0 text-light-muted small">
                    &copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. Built with PHP, MySQL, Bootstrap 5 &amp; JavaScript.
                </p>
                <a href="#top" class="btn btn-sm btn-outline-light border-opacity-25 smooth-scroll">
                    <i class="bi bi-arrow-up me-1"></i>Back to Top
                </a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- Custom JS -->
    <script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
