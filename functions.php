<?php

require_once __DIR__ . '/../config.php';

/**
 * Escape string for safe HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Fetch site settings defaults.
 * Easily replace with DB-driven configuration later.
 */
function getSiteSettings(): array
{
    return [
        'title' => APP_NAME,
        'tagline' => 'Create, curate, and share your stories with ease.',
        'description' => 'A modern CMS platform built with PHP, MySQL, and Bootstrap.',
        'contact_email' => 'info@example.com',
        'contact_phone' => '+1 (555) 123-4567',
        'address' => '123 Innovation Way, Springfield, USA',
        'social' => [
            'facebook' => 'https://facebook.com',
            'twitter' => 'https://twitter.com',
            'linkedin' => 'https://linkedin.com',
            'instagram' => 'https://instagram.com',
        ],
        'hero_image' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1350&q=80',
        'about_image' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1350&q=80',
    ];
}

/**
 * Retrieve latest posts with optional limit.
 */
function getLatestPosts(int $limit = 6): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('
        SELECT p.*, c.name AS category_name
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC
        LIMIT :limit
    ');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Retrieve categories with post counts.
 */
function getCategoriesWithCounts(): array
{
    $pdo = getPDO();
    $stmt = $pdo->query('
        SELECT c.*, COUNT(p.id) AS post_count
        FROM categories c
        LEFT JOIN posts p ON p.category_id = c.id
        GROUP BY c.id
        ORDER BY c.name ASC
    ');

    return $stmt->fetchAll();
}

/**
 * Retrieve recent posts for sidebar.
 */
function getRecentPosts(int $limit = 5): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, title, image, created_at FROM posts ORDER BY created_at DESC LIMIT :limit');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Retrieve distinct tags parsed from posts table.
 * For demo purposes, tags are stored as comma-separated values in post content metadata.
 */
function getPopularTags(): array
{
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT content FROM posts ORDER BY created_at DESC LIMIT 100');
    $tags = [];

    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $content) {
        if (preg_match_all('/#([\w\-]+)/', $content, $matches)) {
            foreach ($matches[1] as $tag) {
                $tags[strtolower($tag)] = ($tags[strtolower($tag)] ?? 0) + 1;
            }
        }
    }

    arsort($tags);

    return array_slice(array_keys($tags), 0, 10);
}

/**
 * Retrieve a single post by slug or ID.
 */
function getPostById(int $postId): ?array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('
        SELECT p.*, c.name AS category_name
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = :id
    ');
    $stmt->execute([':id' => $postId]);
    $post = $stmt->fetch();

    return $post ?: null;
}

/**
 * Retrieve related posts by category.
 */
function getRelatedPosts(int $categoryId, int $excludeId, int $limit = 3): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('
        SELECT id, title, image, created_at
        FROM posts
        WHERE category_id = :category_id AND id != :exclude_id
        ORDER BY created_at DESC
        LIMIT :limit
    ');
    $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
    $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Retrieve posts filtered by category.
 */
function getPostsByCategory(int $categoryId, int $limit = 12): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('
        SELECT p.*, c.name AS category_name
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.category_id = :category_id
        ORDER BY p.created_at DESC
        LIMIT :limit
    ');
    $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Search posts by keyword.
 */
function searchPosts(string $keyword, int $limit = 20): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('
        SELECT p.*, c.name AS category_name
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.title LIKE :keyword OR p.content LIKE :keyword
        ORDER BY p.created_at DESC
        LIMIT :limit
    ');
    $stmt->bindValue(':keyword', '%' . $keyword . '%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Retrieve comments for a post.
 */
function getCommentsForPost(int $postId): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('
        SELECT name, comment, created_at
        FROM comments
        WHERE post_id = :post_id
        ORDER BY created_at DESC
    ');
    $stmt->execute([':post_id' => $postId]);

    return $stmt->fetchAll();
}

/**
 * Add comment for a post.
 */
function addComment(int $postId, string $name, string $comment): void
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('
        INSERT INTO comments (post_id, name, comment, created_at)
        VALUES (:post_id, :name, :comment, NOW())
    ');
    $stmt->execute([
        ':post_id' => $postId,
        ':name' => $name,
        ':comment' => $comment,
    ]);
}

/**
 * Handle image upload for posts.
 */
function handleImageUpload(array $file): array
{
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if (!isset($file['error']) || is_array($file['error'])) {
        return [false, 'Invalid upload parameters.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'File upload error.'];
    }

    if (!in_array($file['type'], $allowedTypes, true)) {
        return [false, 'Only JPG and PNG files are allowed.'];
    }

    if ($file['size'] > $maxSize) {
        return [false, 'File size exceeds 2MB limit.'];
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . strtolower($extension);
    $destination = UPLOAD_DIR . $filename;

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return [false, 'Failed to move uploaded file.'];
    }

    return [true, $filename];
}

/**
 * Delete an uploaded file.
 */
function deleteUploadedFile(?string $filename): void
{
    if ($filename && file_exists(UPLOAD_DIR . $filename)) {
        unlink(UPLOAD_DIR . $filename);
    }
}

/**
 * Determine if the current user is authenticated.
 */
function isAuthenticated(): bool
{
    startSession();
    return isset($_SESSION['user_id']);
}

/**
 * Retrieve authenticated user data.
 */
function currentUser(): ?array
{
    startSession();

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, username, email, role FROM users WHERE id = :id');
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

/**
 * Check if current user has the given role.
 */
function userHasRole(string $role): bool
{
    $user = currentUser();
    if (!$user) {
        return false;
    }

    $rolesHierarchy = [
        'Viewer' => 1,
        'Editor' => 2,
        'Admin' => 3,
        'Super Admin' => 4,
    ];

    return ($rolesHierarchy[$user['role']] ?? 0) >= ($rolesHierarchy[$role] ?? 0);
}

/**
 * Redirect helper.
 */
function redirect(string $path): void
{
    // Clean any output buffers
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    // Ensure path is absolute if it starts with /
    if (strpos($path, 'http') !== 0 && strpos($path, '/') === 0) {
        // Already absolute path, use as is
    }
    
    header('Location: ' . $path);
    header('Cache-Control: no-cache, must-revalidate');
    exit;
}

