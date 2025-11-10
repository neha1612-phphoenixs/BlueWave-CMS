<?php
require_once __DIR__ . '/functions.php';
startSession();
$settings = getSiteSettings();
$currentUser = currentUser();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($settings['title']); ?></title>
    <meta name="description" content="<?= e($settings['description']); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="<?= BASE_PATH; ?>/css/style.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg navbar-dark bg-gradient shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="<?= BASE_PATH; ?>/"><?= e(APP_NAME); ?></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH; ?>/">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH; ?>/category.php">Categories</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH; ?>/contact.php">Contact</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH; ?>/admin/">Admin</a></li>
                        <li class="nav-item">
                            <button class="btn btn-theme ms-lg-3" id="darkModeToggle">
                                <i class="fa-solid fa-moon me-2"></i>Dark Mode
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

