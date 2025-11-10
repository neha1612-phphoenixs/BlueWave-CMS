<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$settings = getSiteSettings();

include __DIR__ . '/includes/admin_header.php';
?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 fw-semibold mb-3">Site Preferences</h2>
                <p class="text-muted">
                    Site settings are currently stored in <code>includes/functions.php</code>. Update the <code>getSiteSettings()</code>
                    function or migrate to a database table for dynamic configuration.
                </p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>Site Title:</strong> <?= e($settings['title']); ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Tagline:</strong> <?= e($settings['tagline']); ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Contact Email:</strong> <?= e($settings['contact_email']); ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Phone:</strong> <?= e($settings['contact_phone']); ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 fw-semibold mb-3">Application Details</h2>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>Application Version:</strong> 1.0.0
                    </li>
                    <li class="list-group-item">
                        <strong>Environment:</strong> Production
                    </li>
                    <li class="list-group-item">
                        <strong>Upload Directory:</strong> <code><?= e(UPLOAD_DIR); ?></code>
                    </li>
                    <li class="list-group-item">
                        <strong>Base URL:</strong> <code><?= e(APP_URL); ?></code>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

