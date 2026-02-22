<?php
function set_flash(string $message, string $category = 'info'): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash_messages'][] = ['category' => $category, 'message' => $message];
}

function get_flash(): array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}
