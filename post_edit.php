<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getPDO();

$postId = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = :id');
$stmt->execute([':id' => $postId]);
$post = $stmt->fetch();

if (!$post) {
    redirect('/admin/posts.php');
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$currentUser = currentUser();

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $content = $_POST['content'] ?? '';
    $existingImage = $post['image'];

    if ($title && $categoryId && $content) {
        $imageName = $existingImage;

        if (!empty($_POST['remove_image'])) {
            deleteUploadedFile($existingImage);
            $imageName = null;
        }

        if (!empty($_FILES['image']['name'])) {
            [$uploaded, $result] = handleImageUpload($_FILES['image']);
            if ($uploaded) {
                deleteUploadedFile($existingImage);
                $imageName = $result;
            } else {
                $error = $result;
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare('
                UPDATE posts
                SET title = :title, category_id = :category_id, image = :image, content = :content, author = :author
                WHERE id = :id
            ');
            $stmt->execute([
                ':title' => $title,
                ':category_id' => $categoryId,
                ':image' => $imageName,
                ':content' => $content,
                ':author' => $currentUser['username'],
                ':id' => $postId,
            ]);

            $success = 'Post updated successfully!';
            $post = getPostById($postId);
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
                    <h2 class="h4 fw-semibold mb-0">Edit Post</h2>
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
                        <input type="text" name="title" class="form-control" value="<?= e($post['title']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Category</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id']; ?>" <?= $category['id'] === (int) $post['category_id'] ? 'selected' : ''; ?>>
                                    <?= e($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Featured Image</label>
                        <input type="file" name="image" class="form-control" accept="image/png, image/jpeg">
                        <?php if ($post['image']): ?>
                            <div class="mt-2 d-flex align-items-center gap-3">
                                <img src="<?= e(UPLOAD_BASE_URL . $post['image']); ?>" alt="<?= e($post['title']); ?>" class="rounded" style="width: 120px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="removeImage" name="remove_image">
                                    <label class="form-check-label" for="removeImage">
                                        Remove current image
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-12 rich-editor">
                        <label class="form-label fw-medium">Content</label>
                        <textarea name="content"><?= e($post['content']); ?></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-theme">Save Changes</button>
                        <a href="<?= BASE_PATH; ?>/admin/post_delete.php?id=<?= $post['id']; ?>" class="btn btn-outline-danger ms-2">Delete Post</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

