<?php
require_once __DIR__ . '/includes/functions.php';

$settings = getSiteSettings();
$latestPosts = getLatestPosts(6);
$categories = getCategoriesWithCounts();
$recentPosts = getRecentPosts(5);
$tags = getPopularTags();

include __DIR__ . '/includes/header.php';
?>

<section class="hero-section text-light py-5" style="background-image: url('<?= e($settings['hero_image']); ?>');">
    <div class="overlay"></div>
    <div class="container position-relative">
        <div class="row align-items-center py-5">
            <div class="col-lg-7">
                <h1 class="display-4 fw-semibold mb-3 hero-title" data-aos="fade-up">
                    Empower Your Voice with <?= e(APP_NAME); ?>
                </h1>
                <p class="lead mb-4 hero-text" data-aos="fade-up" data-aos-delay="100">
                    <?= e($settings['tagline']); ?>
                </p>
                <a href="#latest-posts" class="btn btn-lg btn-theme" data-aos="fade-up" data-aos-delay="200">
                    Explore Latest Stories <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<main class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <section id="latest-posts" class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-semibold section-title">Latest Posts</h2>
                        <a href="<?= BASE_PATH; ?>/category.php" class="btn btn-outline-theme btn-sm">Browse Categories</a>
                    </div>
                    <div class="row g-4">
                        <?php if ($latestPosts): ?>
                            <?php foreach ($latestPosts as $post): ?>
                                <div class="col-md-6" data-aos="fade-up">
                                    <article class="card post-card h-100 shadow-sm border-0">
                                        <div class="ratio ratio-16x9 card-img-top skeleton">
                                            <?php if (!empty($post['image'])): ?>
                                                <img src="<?= e(UPLOAD_BASE_URL . $post['image']); ?>" alt="<?= e($post['title']); ?>" class="img-fluid rounded-top">
                                            <?php else: ?>
                                                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1080&q=80" alt="Post placeholder" class="img-fluid rounded-top">
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-body">
                                            <a class="badge rounded-pill text-bg-primary text-decoration-none" href="<?= BASE_PATH; ?>/category.php?id=<?= $post['category_id']; ?>">
                                                <?= e($post['category_name'] ?? 'General'); ?>
                                            </a>
                                            <h3 class="card-title mt-3">
                                                <a href="<?= BASE_PATH; ?>/post.php?id=<?= $post['id']; ?>" class="text-decoration-none stretched-link">
                                                    <?= e($post['title']); ?>
                                                </a>
                                            </h3>
                                            <p class="text-secondary small mb-2">
                                                <i class="fa-solid fa-calendar-day me-2"></i><?= date('M d, Y', strtotime($post['created_at'])); ?>
                                                <span class="ms-3"><i class="fa-solid fa-user me-2"></i><?= e($post['author']); ?></span>
                                            </p>
                                            <p class="card-text text-muted"><?= e(substr(strip_tags($post['content']), 0, 120)); ?>...</p>
                                        </div>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-info">No posts found. Check back later!</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Features Section -->
                <section class="features-section mb-5 py-4" data-aos="fade-up">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="text-center p-4 rounded bg-light h-100">
                                <div class="feature-icon mb-3">
                                    <i class="fa-solid fa-pen-fancy fa-3x text-primary"></i>
                                </div>
                                <h4 class="fw-semibold mb-3">Easy Content Creation</h4>
                                <p class="text-muted mb-0">Create and publish beautiful content with our intuitive editor. No technical skills required.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-4 rounded bg-light h-100">
                                <div class="feature-icon mb-3">
                                    <i class="fa-solid fa-mobile-screen-button fa-3x text-primary"></i>
                                </div>
                                <h4 class="fw-semibold mb-3">Fully Responsive</h4>
                                <p class="text-muted mb-0">Your content looks perfect on all devices - desktop, tablet, and mobile.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-4 rounded bg-light h-100">
                                <div class="feature-icon mb-3">
                                    <i class="fa-solid fa-rocket fa-3x text-primary"></i>
                                </div>
                                <h4 class="fw-semibold mb-3">Fast & Secure</h4>
                                <p class="text-muted mb-0">Lightning-fast performance with enterprise-grade security to keep your data safe.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Newsletter Section -->
                <section class="newsletter-section mb-5" data-aos="fade-up">
                    <div class="card border-0 shadow-lg bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="card-body p-5 text-center">
                            <div class="row align-items-center">
                                <div class="col-lg-6 mb-4 mb-lg-0">
                                    <h3 class="fw-bold mb-3">Stay Updated</h3>
                                    <p class="mb-0">Subscribe to our newsletter and never miss the latest articles, tips, and updates.</p>
                                </div>
                                <div class="col-lg-6">
                                    <form class="d-flex gap-2" onsubmit="event.preventDefault(); alert('Thank you for subscribing!');">
                                        <input type="email" class="form-control form-control-lg" placeholder="Enter your email" required>
                                        <button type="submit" class="btn btn-light btn-lg px-4">
                                            <i class="fa-solid fa-paper-plane me-2"></i>Subscribe
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Popular Categories with Images -->
                <section class="popular-categories mb-5" data-aos="fade-up">
                    <h2 class="fw-semibold section-title mb-4">Explore Categories</h2>
                    <div class="row g-4">
                        <?php 
                        $categoryImages = [
                            1 => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80',
                            2 => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
                            3 => 'https://images.unsplash.com/photo-1561070791-2526d94294b5?auto=format&fit=crop&w=800&q=80',
                            4 => 'https://images.unsplash.com/photo-1490578474895-699cd4e2cf59?auto=format&fit=crop&w=800&q=80',
                        ];
                        $displayCategories = array_slice($categories, 0, 4);
                        foreach ($displayCategories as $index => $category): 
                            $imageIndex = ($category['id'] <= 4) ? $category['id'] : (($index % 4) + 1);
                            $categoryImage = $categoryImages[$imageIndex] ?? $categoryImages[1];
                        ?>
                            <div class="col-md-6 col-lg-3">
                                <a href="<?= BASE_PATH; ?>/category.php?id=<?= $category['id']; ?>" class="text-decoration-none">
                                    <div class="card border-0 shadow-sm h-100 category-card overflow-hidden">
                                        <div class="ratio ratio-4x3">
                                            <img src="<?= e($categoryImage); ?>" alt="<?= e($category['name']); ?>" class="img-fluid object-fit-cover">
                                        </div>
                                        <div class="card-body text-center">
                                            <h5 class="card-title fw-semibold mb-2"><?= e($category['name']); ?></h5>
                                            <span class="badge bg-theme rounded-pill"><?= $category['post_count']; ?> Posts</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
            <div class="col-lg-4">
                <aside class="sidebar">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <form action="<?= BASE_PATH; ?>/search.php" method="get" class="search-widget">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Search articles..." name="q" required>
                                    <button class="btn btn-theme" type="submit">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-transparent">
                            <h5 class="mb-0 fw-semibold">Categories</h5>
                        </div>
                        <div class="list-group list-group-flush">
                            <?php foreach ($categories as $category): ?>
                                <a href="<?= BASE_PATH; ?>/category.php?id=<?= $category['id']; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <?= e($category['name']); ?>
                                    <span class="badge bg-theme rounded-pill"><?= $category['post_count']; ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-transparent">
                            <h5 class="mb-0 fw-semibold">Recent Posts</h5>
                        </div>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($recentPosts as $recent): ?>
                                <li class="list-group-item">
                                    <a href="<?= BASE_PATH; ?>/post.php?id=<?= $recent['id']; ?>" class="text-decoration-none">
                                        <?= e($recent['title']); ?>
                                    </a>
                                    <div class="small text-muted"><?= date('M d, Y', strtotime($recent['created_at'])); ?></div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php if ($tags): ?>
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent">
                                <h5 class="mb-0 fw-semibold">Popular Tags</h5>
                            </div>
                            <div class="card-body">
                                <?php foreach ($tags as $tag): ?>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill me-2 mb-2">#<?= e($tag); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </aside>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

