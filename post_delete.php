<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$postId = (int) ($_GET['id'] ?? 0);

if ($postId) {
    $pdo = getPDO();

    $stmt = $pdo->prepare('SELECT image FROM posts WHERE id = :id');
    $stmt->execute([':id' => $postId]);
    $post = $stmt->fetch();

    if ($post) {
        $pdo->prepare('DELETE FROM posts WHERE id = :id')->execute([':id' => $postId]);
        deleteUploadedFile($post['image'] ?? null);
    }
}

redirect('/admin/posts.php');

