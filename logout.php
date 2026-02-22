<?php
session_start();
session_destroy();

// Start a new session to carry the flash message across the redirect
session_start();
require_once 'includes/flash.php';
set_flash('You have been logged out.', 'success');

header('Location: /index.php');
exit;
