<?php
/* Admin bootstrap: session, auth guard, CSRF, flash messages, uploads */
require_once __DIR__ . '/../../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function is_logged_in() { return !empty($_SESSION['admin_id']); }

function require_login() {
    if (!is_logged_in()) { header('Location: login.php'); exit; }
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Session expired. Go back and refresh the page.');
    }
}

function flash($msg = null, $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}

function redirect($url) { header('Location: ' . $url); exit; }

/**
 * Validate and store an uploaded file.
 * @return string|null stored filename, or null if nothing was uploaded
 * @throws RuntimeException on invalid upload
 */
function handle_upload($field, $subdir, array $allowed, $maxMB = 5) {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed (error code ' . $f['error'] . ').');
    if ($f['size'] > $maxMB * 1024 * 1024) throw new RuntimeException("File is larger than {$maxMB} MB.");

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($allowed[$mime])) throw new RuntimeException('File type not allowed (' . $mime . ').');

    $dir = UPLOAD_DIR . ($subdir ? rtrim($subdir, '/') . '/' : '');
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . $name)) throw new RuntimeException('Could not save the file. Check folder permissions.');
    return $name;
}

function delete_upload($subdir, $file) {
    if (!$file) return;
    $p = UPLOAD_DIR . ($subdir ? rtrim($subdir, '/') . '/' : '') . basename($file);
    if (is_file($p)) @unlink($p);
}

const IMG_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
const PDF_TYPES = ['application/pdf' => 'pdf'];
