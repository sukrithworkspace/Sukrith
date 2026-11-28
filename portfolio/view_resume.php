<?php
// Streams resume PDF inline (for the in-page viewer) and counts the view
require_once __DIR__ . '/config/db.php';

$row = $conn->query("SELECT resume_file FROM profile WHERE id = 1")->fetch_assoc();
$file = $row && $row['resume_file'] ? __DIR__ . '/uploads/resume/' . basename($row['resume_file']) : '';

if (!$file || !is_file($file)) { http_response_code(404); exit('Resume not found.'); }

$conn->query("UPDATE stats SET resume_views = resume_views + 1 WHERE id = 1");

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="resume.pdf"');
header('Content-Length: ' . filesize($file));
header('X-Content-Type-Options: nosniff');
readfile($file);
exit;
