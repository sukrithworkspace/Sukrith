<?php
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
// Idle timeout: 30 minutes
if (!empty($_SESSION['last_active']) && time() - $_SESSION['last_active'] > 1800) {
    session_unset(); session_destroy();
    header('Location: login.php?timeout=1');
    exit;
}
$_SESSION['last_active'] = time();

function flash($msg = null, $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return; }
    if (!empty($_SESSION['flash'])) {
        [$m, $t] = $_SESSION['flash']; unset($_SESSION['flash']);
        return '<div class="alert ' . $t . '"><i class="fa-solid ' . ($t === 'ok' ? 'fa-circle-check' : 'fa-triangle-exclamation') . '"></i> ' . e($m) . '</div>';
    }
    return '';
}
function redirect($url) { header('Location: ' . $url); exit; }

$unread = (int)$conn->query("SELECT COUNT(*) c FROM messages WHERE is_read = 0")->fetch_assoc()['c'];
