<?php
/* ============================================================
   Database configuration — edit these to match your server
   ============================================================ */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'portfolio_db');

define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', 'uploads/');

mysqli_report(MYSQLI_REPORT_OFF);
$conn  = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$db_ok = !$conn->connect_errno;
if ($db_ok) {
    $conn->set_charset('utf8mb4');
}

/** Escape output for HTML */
function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Run a SELECT and return all rows as associative arrays */
function fetch_all(mysqli $conn, string $sql): array
{
    $res = $conn->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

/** Only allow http(s), mailto, # and relative links */
function safe_url($url)
{
    $url = trim((string)$url);
    if ($url === '') return '';
    if (preg_match('~^(https?://|mailto:|#|/|uploads/)~i', $url)) return $url;
    return '#';
}
