<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/flash.php';

http_response_code(404);
$page_title = 'Page Not Found - ' . SITE_NAME;
include 'includes/header.php';
?>

<section class="error-page">
    <div style="text-align: center; padding: 4rem 2rem;">
        <h1 style="font-size: 4rem; color: var(--primary-color); margin-bottom: 1rem;">404</h1>
        <h2 style="font-size: 2rem; margin-bottom: 1rem;">Page Not Found</h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem; color: var(--gray-medium);">
            The page you're looking for doesn't exist or has been moved.
        </p>
        <a href="/index.php" class="btn btn-primary">Return to Home Page</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
