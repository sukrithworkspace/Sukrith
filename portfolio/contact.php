<?php
require_once __DIR__ . '/config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'message' => 'Invalid request.']); exit;
}
// honeypot (bots fill hidden field)
if (!empty($_POST['website'])) { echo json_encode(['ok' => true, 'message' => 'Thanks!']); exit; }

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'message' => 'Please provide a name, a valid email and a message.']); exit;
}

$name    = mb_substr($name, 0, 100);
$email   = mb_substr($email, 0, 120);
$subject = mb_substr($subject, 0, 150);
$message = mb_substr($message, 0, 3000);

$stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $name, $email, $subject, $message);
$ok = $stmt->execute();

echo json_encode([
    'ok'      => $ok,
    'message' => $ok ? 'Message sent successfully! I will get back to you soon. 🚀' : 'Something went wrong. Please try again.'
]);
