<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getPDO();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$currentUser = currentUser();

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $content = $_POST['content'] ?? '';
    $status = true;

    if ($title && $categoryId && $content) {
        $imageName = null;
        if (!empty($_FILES['image']['name'])) {
            [$uploaded, $result] = handleImageUpload($_FILES['image']);
            if ($uploaded) {
                $imageName = $result;
            } else {
                $error = $result;
                $status = false;
            }
        }

        if ($status) {
            $stmt = $pdo->prepare('
                INSERT INTO posts (title, category_id, image, content, author, created_at)
                VALUES (:title, :category_id, :image, :content, :author, NOW())
            ');
            $stmt->execute([
                ':title' => $title,
                ':category_id' => $categoryId,
                ':image' => $imageName,
                ':content' => $content,
                ':author' => $currentUser['username'],
            ]);
            $success = 'Post published successfully!';
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}

include __DIR__ . '/includes/admin_header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h4 fw-semibold mb-0">Create New Post</h2>
                    <a href="<?= BASE_PATH; ?>/admin/posts.php" class="btn btn-outline-secondary btn-sm">Back to Posts</a>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error); ?></div>
                <?php elseif ($success): ?>
                    <div class="alert alert-success"><?= e($success); ?></div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" class="row g-4">
                    <div class="col-12">
                        <label class="form-label fw-medium">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id']; ?>"><?= e($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Featured Image</label>
                        <input type="file" name="image" class="form-control" accept="image/png, image/jpeg">
                    </div>
                    <div class="col-12 rich-editor">
                        <label class="form-label fw-medium">Content</label>
                        <textarea name="content"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-theme">Publish Post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

