<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

$currentUser = currentUser();

?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME); ?> Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_PATH; ?>/css/admin.css">
</head>
<body>
    <div class="admin-wrapper d-flex">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main class="flex-grow-1">
            <header class="admin-topbar d-flex justify-content-between align-items-center px-4 py-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light d-lg-none" id="sidebarToggle">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="h4 mb-0 fw-semibold">Welcome back, <?= e($currentUser['username']); ?>!</h1>
                        <small class="text-muted">Manage content and settings</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge text-bg-primary"><?= e($currentUser['role']); ?></span>
                    <a href="<?= BASE_PATH; ?>/admin/settings.php" class="btn btn-light btn-sm"><i class="fa-solid fa-gear me-2"></i>Settings</a>
                    <a href="<?= BASE_PATH; ?>/admin/logout.php" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
                </div>
            </header>
            <section class="admin-content p-4">

