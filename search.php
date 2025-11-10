<?php
require_once __DIR__ . '/includes/functions.php';

$query = trim($_GET['q'] ?? '');
$results = [];

if ($query) {
    $results = searchPosts($query, 30);
}

include __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="mb-4">
                    <h1 class="fw-semibold mb-2">Search Results</h1>
                    <p class="text-muted mb-0">
                        <?= $query ? 'Showing results for "' . e($query) . '"' : 'Enter a keyword to search our articles.'; ?>
                    </p>
                </div>

                <?php if ($query && $results): ?>
                    <div class="list-group shadow-sm">
                        <?php foreach ($results as $post): ?>
                            <a href="/post.php?id=<?= $post['id']; ?>" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between align-items-start">
                                    <div>
                                        <h5 class="mb-1"><?= e($post['title']); ?></h5>
                                        <p class="mb-1 text-muted"><?= e(substr(strip_tags($post['content']), 0, 160)); ?>...</p>
                                    </div>
                                    <small class="text-secondary ms-3">
                                        <?= date('M d, Y', strtotime($post['created_at'])); ?>
                                    </small>
                                </div>
                                <div class="mt-2">
                                    <span class="badge text-bg-primary"><?= e($post['category_name'] ?? 'General'); ?></span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php elseif ($query): ?>
                    <div class="alert alert-info">No results found for your search. Try a different keyword.</div>
                <?php else: ?>
                    <div class="alert alert-secondary">Start typing in the search box above to look for posts.</div>
                <?php endif; ?>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 sticky-top" style="top: 90px;">
                    <div class="card-body">
                        <h5 class="fw-semibold mb-3">Refine Your Search</h5>
                        <form>
                            <div class="mb-3">
                                <label for="searchKeyword" class="form-label">Keyword</label>
                                <input type="text" class="form-control" id="searchKeyword" name="q" value="<?= e($query); ?>" placeholder="E.g. technology, marketing" required>
                            </div>
                            <button type="submit" class="btn btn-theme w-100">Search</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

