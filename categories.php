<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getPDO();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);

    if ($name) {
        if ($categoryId) {
            $stmt = $pdo->prepare('UPDATE categories SET name = :name WHERE id = :id');
            $stmt->execute([':name' => $name, ':id' => $categoryId]);
            $success = 'Category updated successfully.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (name, created_at) VALUES (:name, NOW())');
            $stmt->execute([':name' => $name]);
            $success = 'Category added successfully.';
        }
    } else {
        $error = 'Category name is required.';
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM posts WHERE category_id = :id');
    $stmt->execute([':id' => $deleteId]);
    $postCount = (int) $stmt->fetchColumn();

    if ($postCount > 0) {
        $error = 'Cannot delete category with assigned posts.';
    } else {
        $pdo->prepare('DELETE FROM categories WHERE id = :id')->execute([':id' => $deleteId]);
        $success = 'Category removed.';
    }
}

$categories = $pdo->query('
    SELECT c.*, COUNT(p.id) AS post_count
    FROM categories c
    LEFT JOIN posts p ON p.category_id = c.id
    GROUP BY c.id
    ORDER BY c.created_at DESC
')->fetchAll();

$editCategory = null;
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = :id');
    $stmt->execute([':id' => $editId]);
    $editCategory = $stmt->fetch();
}

include __DIR__ . '/includes/admin_header.php';
?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 fw-semibold mb-3"><?= $editCategory ? 'Edit Category' : 'Add Category'; ?></h2>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error); ?></div>
                <?php elseif ($success): ?>
                    <div class="alert alert-success"><?= e($success); ?></div>
                <?php endif; ?>
                <form method="post" class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-medium">Category Name</label>
                        <input type="text" class="form-control" name="name" value="<?= e($editCategory['name'] ?? ''); ?>" required>
                        <?php if ($editCategory): ?>
                            <input type="hidden" name="category_id" value="<?= $editCategory['id']; ?>">
                        <?php endif; ?>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-theme">
                            <?= $editCategory ? 'Update Category' : 'Add Category'; ?>
                        </button>
                        <?php if ($editCategory): ?>
                            <a href="<?= BASE_PATH; ?>/admin/categories.php" class="btn btn-outline-secondary ms-2">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive table-rounded">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Posts</th>
                                <th>Created</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?= e($category['name']); ?></td>
                                    <td><span class="badge text-bg-primary"><?= $category['post_count']; ?></span></td>
                                    <td><?= date('M d, Y', strtotime($category['created_at'])); ?></td>
                                    <td class="text-end">
                                        <a href="<?= BASE_PATH; ?>/admin/categories.php?edit=<?= $category['id']; ?>" class="btn btn-light btn-sm">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href="<?= BASE_PATH; ?>/admin/categories.php?delete=<?= $category['id']; ?>" class="btn btn-outline-danger btn-sm" data-confirm-delete>
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$categories): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No categories found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

