<?php
require_once __DIR__ . '/config/db.php';

$row  = $conn->query("SELECT full_name, resume_file FROM profile WHERE id = 1")->fetch_assoc();
$file = $row['resume_file'] ?? '';
$path = UPLOAD_DIR . 'resume/' . basename($file);

if ($file === '' || !is_file($path)) {
    http_response_code(404);
    exit('Resume not available.');
}

$conn->query("UPDATE profile SET resume_downloads = resume_downloads + 1 WHERE id = 1");

$niceName = preg_replace('/[^A-Za-z0-9_-]+/', '_', $row['full_name'] ?: 'Resume') . '_Resume.pdf';
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $niceName . '"');
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
