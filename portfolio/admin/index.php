<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$count = fn($sql) => (int)$conn->query($sql)->fetch_assoc()['c'];
$stats = [
    ['Projects', $count("SELECT COUNT(*) c FROM projects"), '▣'],
    ['Skills', $count("SELECT COUNT(*) c FROM skills"), '◆'],
    ['Unread messages', $count("SELECT COUNT(*) c FROM messages WHERE is_read = 0"), '✉'],
    ['CV downloads', (int)($conn->query("SELECT resume_downloads FROM profile WHERE id=1")->fetch_assoc()['resume_downloads'] ?? 0), '↓'],
];
$latest  = fetch_all($conn, "SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
$profile = $conn->query("SELECT full_name, resume_file, avatar FROM profile WHERE id=1")->fetch_assoc();

$checks = [
    'Profile photo uploaded' => !empty($profile['avatar']),
    'Resume (PDF) uploaded'  => !empty($profile['resume_file']),
    'At least 3 projects'    => $stats[0][1] >= 3,
    'At least 6 skills'      => $stats[1][1] >= 6,
];
$score = round(count(array_filter($checks)) / count($checks) * 100);

$pageTitle = 'Dashboard'; $active = 'index';
include __DIR__ . '/includes/header.php';
?>
<div class="cards">
  <?php foreach ($stats as [$label, $val, $icon]): ?>
  <div class="panel kpi"><i><?= $icon ?></i><span><?= $label ?></span><b><?= $val ?></b></div>
  <?php endforeach; ?>
</div>

<div class="grid2">
  <div class="panel">
    <h2>Latest messages <a href="messages.php" class="btn btn-ghost btn-sm">View all</a></h2>
    <?php if (!$latest): ?><p class="empty">No messages yet.</p><?php endif; ?>
    <?php foreach ($latest as $m): ?>
      <div class="msg-card <?= $m['is_read'] ? '' : 'unread' ?>">
        <header><b><?= e($m['name']) ?></b><span class="muted"><?= e(date('d M, H:i', strtotime($m['created_at']))) ?></span></header>
        <span class="muted"><?= e($m['subject'] ?: '(no subject)') ?></span>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="panel">
    <h2>Portfolio strength <span class="pill"><?= $score ?>%</span></h2>
    <div class="mini-bar" style="width:100%;height:10px;margin-bottom:20px"><i style="width:<?= $score ?>%"></i></div>
    <table>
      <?php foreach ($checks as $label => $done): ?>
      <tr><td><?= $done ? '<span style="color:var(--ok)">✔</span>' : '<span style="color:var(--danger)">✖</span>' ?> <?= e($label) ?></td></tr>
      <?php endforeach; ?>
    </table>
    <p class="muted" style="margin-top:16px;font-size:.88rem">💡 AI tip: recruiters spend ~7 seconds on a portfolio. A clear photo, a downloadable CV and 3+ projects with live links make the biggest difference.</p>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
