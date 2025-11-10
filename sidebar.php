<?php
$currentRoute = $_SERVER['SCRIPT_NAME'] ?? '';

$navItems = [
    [
        'label' => 'Dashboard',
        'icon' => 'fa-chart-line',
        'href' => BASE_PATH . '/admin/index.php',
        'active' => str_contains($currentRoute, '/admin/index.php'),
    ],
    [
        'label' => 'Posts',
        'icon' => 'fa-newspaper',
        'href' => BASE_PATH . '/admin/posts.php',
        'active' => str_contains($currentRoute, '/admin/posts'),
    ],
    [
        'label' => 'Categories',
        'icon' => 'fa-tags',
        'href' => BASE_PATH . '/admin/categories.php',
        'active' => str_contains($currentRoute, '/admin/categories'),
    ],
    [
        'label' => 'Users',
        'icon' => 'fa-users',
        'href' => BASE_PATH . '/admin/users.php',
        'active' => str_contains($currentRoute, '/admin/users'),
    ],
    [
        'label' => 'Media Library',
        'icon' => 'fa-photo-film',
        'href' => BASE_PATH . '/admin/media.php',
        'active' => str_contains($currentRoute, '/admin/media'),
    ],
    [
        'label' => 'Settings',
        'icon' => 'fa-gear',
        'href' => BASE_PATH . '/admin/settings.php',
        'active' => str_contains($currentRoute, '/admin/settings'),
    ],
];
?>
<aside class="admin-sidebar d-flex flex-column shadow-sm">
    <div class="sidebar-brand text-center py-4">
        <a href="<?= BASE_PATH; ?>/admin/index.php" class="text-decoration-none fw-semibold">
            <i class="fa-solid fa-gem me-2 text-primary"></i><?= e(APP_NAME); ?>
        </a>
    </div>
    <nav class="flex-grow-1 px-3">
        <ul class="nav flex-column gap-2">
            <?php foreach ($navItems as $item): ?>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2 <?= $item['active'] ? 'active' : ''; ?>" href="<?= $item['href']; ?>">
                        <i class="fa-solid <?= $item['icon']; ?>"></i>
                        <?= e($item['label']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <div class="mt-auto p-3 small text-muted">
        &copy; <?= date('Y'); ?> <?= e(APP_NAME); ?>
    </div>
</aside>

