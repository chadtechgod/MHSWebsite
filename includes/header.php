<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/flash.php';

$current_page = basename($_SERVER['PHP_SELF'], '.php');

function nav_active(string $page): string {
    global $current_page;
    return ($current_page === $page) ? ' class="active"' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? SITE_NAME) ?></title>
    <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>Millersburg Historical Society</h1>
                    <p class="tagline">Preserving Our Heritage in Millersburg, PA</p>
                </div>
                <nav>
                    <ul>
                        <li><a href="/index.php"<?= nav_active('index') ?>>Home</a></li>
                        <li><a href="/gallery.php"<?= nav_active('gallery') ?>>Gallery</a></li>
                        <li><a href="/documents.php"<?= nav_active('documents') ?>>Documents</a></li>
                        <li><a href="/upload.php"<?= nav_active('upload') ?>>Upload</a></li>
                        <li><a href="/about.php"<?= nav_active('about') ?>>About</a></li>
                        <?php if (!empty($_SESSION['user_id'])): ?>
                            <li><a href="/logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
                        <?php else: ?>
                            <li><a href="/login.php"<?= nav_active('login') ?>>Admin Login</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <?php foreach (get_flash() as $flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash['category']) ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endforeach; ?>
