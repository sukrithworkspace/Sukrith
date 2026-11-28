<?php
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) redirect('index.php');

$error = '';
$_SESSION['attempts'] = $_SESSION['attempts'] ?? 0;
$_SESSION['lock_until'] = $_SESSION['lock_until'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (time() < $_SESSION['lock_until']) {
        $error = 'Too many attempts. Try again in ' . ($_SESSION['lock_until'] - time()) . ' seconds.';
    } else {
        $user = trim($_POST['username'] ?? '');
        $pass = $_POST['password'] ?? '';
        $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $user);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($pass, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_user'] = $admin['username'];
            $_SESSION['attempts']   = 0;
            redirect('index.php');
        }
        $_SESSION['attempts']++;
        if ($_SESSION['attempts'] >= 5) { $_SESSION['lock_until'] = time() + 60; $_SESSION['attempts'] = 0; }
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="login-wrap">
  <form class="login-box" method="post" autocomplete="off">
    <div class="core"></div>
    <h1>ACCESS PORTAL</h1>
    <p class="sub">Authenticate to manage your portfolio</p>
    <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <div class="form-group"><label>Username</label><input type="text" name="username" required autofocus></div>
    <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn btn-primary" type="submit">Sign in →</button>
    <a href="../index.php" class="back">← Back to portfolio</a>
  </form>
</div>
</body>
</html>
