<?php
/* ==========================================================
   Database configuration — edit these to match your server
   ========================================================== */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'portfolio_db');

require_once __DIR__ . '/setup.php';

function db_fail($msg) {
    http_response_code(500);
    die('<div style="font-family:sans-serif;padding:40px;background:#05060d;color:#fff;min-height:100vh">
         <h2 style="color:#2f6bff">Database problem</h2><p>' . $msg . '</p>
         <p style="color:#8a94b8">Open the XAMPP Control Panel, Stop and Start MySQL, then refresh this page.</p></div>');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    $conn->set_charset('utf8mb4');
    $conn->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db(DB_NAME);

    // First run (or failed import): create tables + sample data automatically
    $required = ['admins', 'profile', 'skills', 'projects', 'timeline', 'messages'];
    $have = array_column($conn->query("SHOW TABLES")->fetch_all(), 0);
    if (array_diff($required, $have)) {
        [$ok, $log] = portfolio_setup(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if (!$ok) {
            $last = end($log);
            db_fail('Automatic setup failed: <code>' . htmlspecialchars($last[1]) . '</code>');
        }
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset('utf8mb4');
    }
} catch (mysqli_sql_exception $ex) {
    db_fail('Could not connect: <code>' . htmlspecialchars($ex->getMessage()) . '</code>. Check that MySQL is running and the credentials in <code>config/db.php</code> are correct.');
}

/** Escape output for HTML */
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/** Fetch all rows of a simple query */
function fetch_all($conn, $sql) {
    $res = $conn->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

/** Base path to uploads (relative to project root) */
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
