<?php
function secure_filename(string $filename): string {
    $filename = basename($filename);
    $filename = preg_replace('/[^\w\-.]/', '_', $filename);
    $filename = preg_replace('/_+/', '_', $filename);
    return ltrim($filename, '._');
}

function allowed_file(string $filename, string $type = 'photo'): bool {
    $ext     = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowed = ($type === 'photo') ? ALLOWED_PHOTO_EXTENSIONS : ALLOWED_DOCUMENT_EXTENSIONS;
    return in_array($ext, $allowed, true);
}

function format_date(string $datetime): string {
    return date('F j, Y', strtotime($datetime));
}

function get_ext(string $filename): string {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}
