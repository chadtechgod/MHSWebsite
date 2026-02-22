<?php
require_once __DIR__ . '/flash.php';

function require_login(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['user_id'])) {
        set_flash('Please log in to access this page.', 'error');
        $next = urlencode($_SERVER['REQUEST_URI']);
        header('Location: /login.php?next=' . $next);
        exit;
    }
}
