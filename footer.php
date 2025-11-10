<?php
$settings = $settings ?? getSiteSettings();
?>
    <footer class="site-footer mt-5 py-5 bg-dark text-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-semibold text-uppercase mb-3"><?= e(APP_NAME); ?></h5>
                    <p><?= e($settings['description']); ?></p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-semibold text-uppercase mb-3">Contact</h5>
                    <p><i class="fa-solid fa-envelope me-2"></i><?= e($settings['contact_email']); ?></p>
                    <p><i class="fa-solid fa-phone me-2"></i><?= e($settings['contact_phone']); ?></p>
                    <p><i class="fa-solid fa-location-dot me-2"></i><?= e($settings['address']); ?></p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-semibold text-uppercase mb-3">Follow</h5>
                    <div class="d-flex gap-3 social-links">
                        <?php foreach ($settings['social'] as $network => $url): ?>
                            <a class="text-light" href="<?= e($url); ?>" target="_blank" rel="noopener">
                                <i class="fa-brands fa-<?= e($network); ?>"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4 pt-4 border-top border-secondary">
                <small>&copy; <?= date('Y'); ?> <?= e(APP_NAME); ?>. All rights reserved.</small>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="<?= BASE_PATH; ?>/js/main.js"></script>
</body>
</html>

