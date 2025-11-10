<?php
require_once __DIR__ . '/includes/functions.php';

$postId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$post = getPostById($postId);

if (!$post) {
    http_response_code(404);
    include __DIR__ . '/includes/header.php';
    ?>
    <main class="py-5">
        <div class="container text-center">
            <h1 class="display-5 mb-3">Post Not Found</h1>
            <p class="lead mb-4">Sorry, we couldn’t find the article you were looking for.</p>
            <a href="<?= BASE_PATH; ?>/" class="btn btn-theme">Go Back Home</a>
        </div>
    </main>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$relatedPosts = getRelatedPosts((int) $post['category_id'], (int) $post['id']);
$comments = getCommentsForPost((int) $post['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $commentText = trim($_POST['comment'] ?? '');

    if ($name && $commentText) {
        addComment((int) $post['id'], $name, $commentText);
        redirect(BASE_PATH . '/post.php?id=' . $post['id'] . '#comments');
    }
}

include __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <article class="post-detail">
                    <div class="mb-4">
                        <a class="badge text-bg-primary rounded-pill text-decoration-none" href="<?= BASE_PATH; ?>/category.php?id=<?= $post['category_id']; ?>">
                            <?= e($post['category_name'] ?? 'General'); ?>
                        </a>
                    </div>
                    <h1 class="display-5 fw-semibold mb-3"><?= e($post['title']); ?></h1>
                    <div class="text-muted mb-4">
                        <i class="fa-solid fa-calendar-day me-2"></i><?= date('M d, Y', strtotime($post['created_at'])); ?>
                        <span class="ms-3"><i class="fa-solid fa-user me-2"></i><?= e($post['author']); ?></span>
                    </div>
                    <div class="post-image mb-4">
                        <?php if (!empty($post['image'])): ?>
                            <img src="<?= e(UPLOAD_BASE_URL . $post['image']); ?>" alt="<?= e($post['title']); ?>" class="img-fluid rounded shadow-sm">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80" alt="Post placeholder" class="img-fluid rounded shadow-sm">
                        <?php endif; ?>
                    </div>
                    <div class="post-content fs-5 lh-lg">
                        <?= $post['content']; ?>
                    </div>
                </article>

                <section id="comments" class="mt-5">
                    <h3 class="mb-4 fw-semibold">Comments</h3>
                    <?php if ($comments): ?>
                        <?php foreach ($comments as $comment): ?>
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h6 class="fw-semibold mb-1"><?= e($comment['name']); ?></h6>
                                    <small class="text-muted d-block mb-2">
                                        <?= date('M d, Y h:i A', strtotime($comment['created_at'])); ?>
                                    </small>
                                    <p class="mb-0"><?= e($comment['comment']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-info">Be the first to share your thoughts.</div>
                    <?php endif; ?>

                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-body">
                            <h5 class="fw-semibold mb-3">Leave a Comment</h5>
                            <form method="post">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="4" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-theme">Submit Comment</button>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
            <div class="col-lg-4">
                <?php if ($relatedPosts): ?>
                    <aside class="related-posts">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent">
                                <h5 class="fw-semibold mb-0">Related Posts</h5>
                            </div>
                            <div class="list-group list-group-flush">
                                <?php foreach ($relatedPosts as $related): ?>
                                    <a href="<?= BASE_PATH; ?>/post.php?id=<?= $related['id']; ?>" class="list-group-item list-group-item-action">
                                        <?= e($related['title']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </aside>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

