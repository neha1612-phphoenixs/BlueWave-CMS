<?php
require_once __DIR__ . '/includes/functions.php';

$pdo = getPDO();
$categories = getCategoriesWithCounts();

$categoryId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$selectedCategory = null;
$posts = [];

if ($categoryId) {
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = :id');
    $stmt->execute([':id' => $categoryId]);
    $selectedCategory = $stmt->fetch();

    if ($selectedCategory) {
        $posts = getPostsByCategory($categoryId, 20);
    }
} else {
    $stmt = $pdo->query('
        SELECT p.*, c.name AS category_name
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC
        LIMIT 12
    ');
    $posts = $stmt->fetchAll();
}

include __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="card shadow-sm border-0 mb-4 sticky-top" style="top: 90px;">
                    <div class="card-header bg-transparent">
                        <h5 class="fw-semibold mb-0">Categories</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="<?= BASE_PATH; ?>/category.php" class="list-group-item list-group-item-action <?= $categoryId ? '' : 'active'; ?>">
                            All Categories
                        </a>
                        <?php foreach ($categories as $category): ?>
                            <a href="<?= BASE_PATH; ?>/category.php?id=<?= $category['id']; ?>" class="list-group-item list-group-item-action <?= $categoryId === (int) $category['id'] ? 'active' : ''; ?>">
                                <?= e($category['name']); ?>
                                <span class="badge bg-theme rounded-pill ms-2"><?= $category['post_count']; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="fw-semibold mb-1">
                            <?= $selectedCategory ? e($selectedCategory['name']) : 'All Articles'; ?>
                        </h1>
                        <p class="text-muted mb-0">Browse our curated collection of insights, stories, and updates.</p>
                    </div>
                </div>
                <div class="row g-4">
                    <?php if ($posts): ?>
                        <?php foreach ($posts as $post): ?>
                            <div class="col-md-6" data-aos="fade-up">
                                <article class="card h-100 shadow-sm border-0 post-card">
                                    <div class="ratio ratio-16x9 card-img-top skeleton">
                                        <?php if (!empty($post['image'])): ?>
                                            <img src="<?= e(UPLOAD_BASE_URL . $post['image']); ?>" alt="<?= e($post['title']); ?>" class="img-fluid rounded-top">
                                        <?php else: ?>
                                            <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1080&q=80" alt="Post placeholder" class="img-fluid rounded-top">
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body">
                                        <a class="badge rounded-pill text-bg-primary text-decoration-none" href="<?= BASE_PATH; ?>/category.php?id=<?= $post['category_id']; ?>">
                                            <?= e($post['category_name'] ?? ($selectedCategory['name'] ?? 'General')); ?>
                                        </a>
                                        <h3 class="card-title mt-3">
                                            <a href="<?= BASE_PATH; ?>/post.php?id=<?= $post['id']; ?>" class="text-decoration-none stretched-link">
                                                <?= e($post['title']); ?>
                                            </a>
                                        </h3>
                                        <p class="text-secondary small mb-2">
                                            <i class="fa-solid fa-calendar-day me-2"></i><?= date('M d, Y', strtotime($post['created_at'])); ?>
                                        </p>
                                        <p class="card-text text-muted"><?= e(substr(strip_tags($post['content']), 0, 120)); ?>...</p>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info">
                                No posts available in this category yet. Please check back later.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

