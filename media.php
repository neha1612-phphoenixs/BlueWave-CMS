<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$files = [];

if (is_dir(UPLOAD_DIR)) {
    $directory = new DirectoryIterator(UPLOAD_DIR);
    foreach ($directory as $fileinfo) {
        if ($fileinfo->isDot() || !$fileinfo->isFile()) {
            continue;
        }

        $files[] = [
            'name' => $fileinfo->getFilename(),
            'size' => $fileinfo->getSize(),
            'mtime' => $fileinfo->getMTime(),
            'url' => UPLOAD_BASE_URL . $fileinfo->getFilename(),
        ];
    }
}

usort($files, fn($a, $b) => $b['mtime'] <=> $a['mtime']);

if (isset($_GET['delete'])) {
    $target = basename($_GET['delete']);
    deleteUploadedFile($target);
    redirect('/admin/media.php');
}

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media'])) {
    [$uploaded, $result] = handleImageUpload($_FILES['media']);
    if ($uploaded) {
        $success = 'Media file uploaded successfully.';
        redirect('/admin/media.php');
    } else {
        $error = $result;
    }
}

include __DIR__ . '/includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-semibold mb-0">Media Library</h2>
        <small class="text-muted">Upload and manage images for your content</small>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error); ?></div>
<?php elseif ($success): ?>
    <div class="alert alert-success"><?= e($success); ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" class="row g-3 align-items-center">
            <div class="col-md-6">
                <label for="media" class="form-label fw-medium">Upload Media</label>
                <input type="file" class="form-control" id="media" name="media" accept="image/png, image/jpeg" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-theme mt-4 d-block">Upload</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    <?php foreach ($files as $file): ?>
        <div class="col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="ratio ratio-1x1">
                    <img src="<?= e($file['url']); ?>" alt="<?= e($file['name']); ?>" class="object-fit-cover rounded-top">
                </div>
                <div class="card-body d-flex flex-column">
                    <h6 class="fw-semibold text-truncate"><?= e($file['name']); ?></h6>
                    <small class="text-muted mb-3">
                        <?= number_format($file['size'] / 1024, 2); ?> KB<br>
                        <?= date('M d, Y', $file['mtime']); ?>
                    </small>
                    <div class="mt-auto d-flex justify-content-between">
                        <a href="<?= e($file['url']); ?>" class="btn btn-light btn-sm" target="_blank">Preview</a>
                        <a href="<?= BASE_PATH; ?>/admin/media.php?delete=<?= urlencode($file['name']); ?>" class="btn btn-outline-danger btn-sm" data-confirm-delete>Delete</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$files): ?>
        <div class="col-12">
            <div class="alert alert-info">No media files available yet.</div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

