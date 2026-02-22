<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/flash.php';
require_once 'includes/helpers.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /upload.php');
    exit;
}

if (empty($_FILES['file']['name'])) {
    set_flash('No file selected', 'error');
    header('Location: /upload.php');
    exit;
}

$file = $_FILES['file'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    set_flash('Upload error occurred. Please try again.', 'error');
    header('Location: /upload.php');
    exit;
}

if ($file['size'] > MAX_FILE_SIZE) {
    set_flash('File is too large. Maximum file size is 20MB.', 'error');
    header('Location: /upload.php');
    exit;
}

if (!allowed_file($file['name'], 'document')) {
    set_flash('Invalid file type. Please upload a valid document file (PDF, DOC, DOCX, TXT, JPG, PNG).', 'error');
    header('Location: /upload.php');
    exit;
}

$original = secure_filename($file['name']);
$ext      = get_ext($original);
$name     = pathinfo($original, PATHINFO_FILENAME);
$filename = $name . '_' . date('Ymd_His') . '.' . $ext;

$dest_dir = UPLOAD_DIR . '/documents';
if (!is_dir($dest_dir)) mkdir($dest_dir, 0755, true);

if (!move_uploaded_file($file['tmp_name'], $dest_dir . '/' . $filename)) {
    set_flash('Failed to save file. Check directory permissions.', 'error');
    header('Location: /upload.php');
    exit;
}

$pdo  = get_db();
$stmt = $pdo->prepare("INSERT INTO documents (filename, title, description, year, category, contributor)
                        VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $filename,
    trim($_POST['title']       ?? ''),
    trim($_POST['description'] ?? ''),
    trim($_POST['year']        ?? ''),
    trim($_POST['category']    ?? 'other'),
    trim($_POST['contributor'] ?? ''),
]);

set_flash('Document uploaded successfully!', 'success');
header('Location: /documents.php');
exit;
