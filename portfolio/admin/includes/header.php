<?php
/* Expects $pageTitle and $active to be set before include */
$unread = (int)$conn->query("SELECT COUNT(*) c FROM messages WHERE is_read = 0")->fetch_assoc()['c'];
$menu = [
    'index'    => ['Dashboard', '◈'],
    'profile'  => ['Profile', '◉'],
    'resume'   => ['Resume / CV', '▤'],
    'skills'   => ['Skills', '◆'],
    'projects' => ['Projects', '▣'],
    'timeline' => ['Journey', '◷'],
    'messages' => ['Messages', '✉'],
    'password' => ['Security', '⚿'],
];
$flash = flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Admin') ?> · Admin Console</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<aside class="sidebar" id="sidebar">
  <div class="side-brand"><span class="orb"></span>NEXUS<b>admin</b></div>
  <nav>
    <?php foreach ($menu as $key => [$label, $icon]): ?>
      <a href="<?= $key ?>.php" class="<?= ($active ?? '') === $key ? 'active' : '' ?>">
        <i><?= $icon ?></i><?= $label ?>
        <?php if ($key === 'messages' && $unread): ?><span class="badge"><?= $unread ?></span><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="side-foot">
    <a href="../index.php" target="_blank">↗ View site</a>
    <a href="logout.php" class="danger">⏻ Logout</a>
  </div>
</aside>
<div class="main">
  <header class="topbar">
    <button class="menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
    <h1><?= e($pageTitle ?? '') ?></h1>
    <div class="who"><span class="avatar"><?= e(strtoupper(substr($_SESSION['admin_user'] ?? 'A', 0, 1))) ?></span><?= e($_SESSION['admin_user'] ?? '') ?></div>
  </header>
  <div class="content">
  <?php if ($flash): ?><div class="alert <?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
