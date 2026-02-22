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

$files = $_FILES['files'] ?? [];

if (empty($files['name'][0])) {
    set_flash('No files selected', 'error');
    header('Location: /upload.php');
    exit;
}

$uploaded_count = 0;
$failed_files   = [];

$dest_dir = UPLOAD_DIR . '/photos';
if (!is_dir($dest_dir)) mkdir($dest_dir, 0755, true);

$pdo  = get_db();
$stmt = $pdo->prepare("INSERT INTO photos (filename, title, description, year, category, contributor)
                        VALUES (?, ?, ?, ?, ?, ?)");

$count = count($files['name']);
for ($i = 0; $i < $count; $i++) {
    if ($files['error'][$i] !== UPLOAD_ERR_OK) {
        $failed_files[] = $files['name'][$i];
        continue;
    }
    if (!allowed_file($files['name'][$i], 'photo')) {
        $failed_files[] = $files['name'][$i];
        continue;
    }

    $original = secure_filename($files['name'][$i]);
    $ext      = get_ext($original);
    $name     = pathinfo($original, PATHINFO_FILENAME);
    // Append index to avoid collisions within the same batch
    $filename = $name . '_' . date('Ymd_His') . '_' . $i . '.' . $ext;

    if (move_uploaded_file($files['tmp_name'][$i], $dest_dir . '/' . $filename)) {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') {
            $title = 'Batch Upload - ' . $name;
        }
        $stmt->execute([
            $filename,
            $title,
            trim($_POST['description'] ?? ''),
            trim($_POST['year']        ?? ''),
            trim($_POST['category']    ?? 'other'),
            $_SESSION['username'],
        ]);
        $uploaded_count++;
    } else {
        $failed_files[] = $files['name'][$i];
    }
}

if ($uploaded_count > 0) {
    set_flash("Successfully uploaded {$uploaded_count} photo(s)!", 'success');
}
if (!empty($failed_files)) {
    set_flash('Failed to upload: ' . implode(', ', $failed_files), 'error');
}

header('Location: /gallery.php');
exit;
