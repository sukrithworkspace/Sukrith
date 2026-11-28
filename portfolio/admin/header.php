<?php
/** @var string $pageTitle */
$current = basename($_SERVER['PHP_SELF']);
$menu = [
  'dashboard.php' => ['fa-gauge-high', 'Dashboard'],
  'profile.php'   => ['fa-id-card', 'Profile & Resume'],
  'skills.php'    => ['fa-layer-group', 'Skills'],
  'projects.php'  => ['fa-diagram-project', 'Projects'],
  'timeline.php'  => ['fa-timeline', 'Journey'],
  'messages.php'  => ['fa-envelope', 'Messages'],
  'settings.php'  => ['fa-gear', 'Settings'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin') ?> · Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<aside class="sidebar glass" id="sidebar">
  <div class="brand"><i class="fa-solid fa-cube"></i> Neo<span>Admin</span></div>
  <nav>
    <?php foreach ($menu as $file => [$icon, $label]): ?>
      <a href="<?= $file ?>" class="<?= $current === $file ? 'active' : '' ?>">
        <i class="fa-solid <?= $icon ?>"></i><span><?= $label ?></span>
        <?php if ($file === 'messages.php' && $unread): ?><b class="badge"><?= $unread ?></b><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="side-foot">
    <a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i><span>View Site</span></a>
    <a href="logout.php" class="logout"><i class="fa-solid fa-power-off"></i><span>Logout</span></a>
  </div>
</aside>
<div class="main">
  <header class="topbar">
    <button class="menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="fa-solid fa-bars"></i></button>
    <h1><?= e($pageTitle ?? '') ?></h1>
    <div class="user"><span class="mono">@<?= e($_SESSION['admin_user']) ?></span><div class="ava"><?= strtoupper(substr($_SESSION['admin_user'], 0, 1)) ?></div></div>
  </header>
  <div class="content">
    <?= flash() ?>
