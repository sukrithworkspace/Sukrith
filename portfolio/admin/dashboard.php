<?php
require_once __DIR__ . '/auth.php';
$pageTitle = 'Dashboard';

$stats    = $conn->query("SELECT * FROM stats WHERE id = 1")->fetch_assoc();
$counts   = $conn->query("SELECT
  (SELECT COUNT(*) FROM projects) projects,
  (SELECT COUNT(*) FROM skills) skills,
  (SELECT COUNT(*) FROM messages) messages,
  (SELECT COUNT(*) FROM timeline) timeline")->fetch_assoc();
$recent   = $conn->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$profile  = $conn->query("SELECT full_name, resume_file, photo FROM profile WHERE id = 1")->fetch_assoc();

$cards = [
  ['fa-eye', 'Site Visits', $stats['site_visits'], 'blue'],
  ['fa-file-pdf', 'Resume Views', $stats['resume_views'], 'cyan'],
  ['fa-download', 'Resume Downloads', $stats['resume_downloads'], 'violet'],
  ['fa-envelope', 'Unread Messages', $unread, 'pink'],
];
require __DIR__ . '/header.php';
?>
<div class="welcome glass">
  <div>
    <h2>Welcome back, <span class="grad"><?= e(explode(' ', $profile['full_name'])[0]) ?></span> 👋</h2>
    <p>Here's what's happening with your portfolio today.</p>
  </div>
  <div class="checklist">
    <span class="<?= $profile['resume_file'] ? 'done' : '' ?>"><i class="fa-solid <?= $profile['resume_file'] ? 'fa-circle-check' : 'fa-circle' ?>"></i> Resume uploaded</span>
    <span class="<?= $profile['photo'] ? 'done' : '' ?>"><i class="fa-solid <?= $profile['photo'] ? 'fa-circle-check' : 'fa-circle' ?>"></i> Profile photo</span>
    <span class="<?= $counts['projects'] >= 3 ? 'done' : '' ?>"><i class="fa-solid <?= $counts['projects'] >= 3 ? 'fa-circle-check' : 'fa-circle' ?>"></i> 3+ projects</span>
  </div>
</div>

<div class="stat-cards">
  <?php foreach ($cards as [$icon, $label, $val, $color]): ?>
  <div class="glass s-card <?= $color ?>">
    <i class="fa-solid <?= $icon ?>"></i>
    <div><b><?= number_format((int)$val) ?></b><span><?= $label ?></span></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="grid-2">
  <div class="glass panel">
    <div class="panel-head"><h3><i class="fa-solid fa-inbox"></i> Recent Messages</h3><a href="messages.php" class="link">View all →</a></div>
    <?php if (!$recent): ?><p class="empty">No messages yet.</p><?php endif; ?>
    <ul class="msg-list">
      <?php foreach ($recent as $m): ?>
      <li class="<?= $m['is_read'] ? '' : 'unread' ?>">
        <div class="ava sm"><?= strtoupper(substr($m['name'], 0, 1)) ?></div>
        <div><b><?= e($m['name']) ?></b><small><?= e(mb_strimwidth($m['subject'] ?: $m['message'], 0, 60, '…')) ?></small></div>
        <time class="mono"><?= date('d M', strtotime($m['created_at'])) ?></time>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="glass panel">
    <div class="panel-head"><h3><i class="fa-solid fa-chart-simple"></i> Content Overview</h3></div>
    <?php $max = max(1, ...array_map('intval', $counts)); foreach (['projects' => 'Projects', 'skills' => 'Skills', 'timeline' => 'Journey items', 'messages' => 'Messages'] as $k => $l): ?>
      <div class="ov-row"><span><?= $l ?></span><div class="ov-bar"><i style="width:<?= round($counts[$k] / $max * 100) ?>%"></i></div><b class="mono"><?= (int)$counts[$k] ?></b></div>
    <?php endforeach; ?>
    <div class="quick">
      <a href="projects.php" class="btn btn-ghost sm"><i class="fa-solid fa-plus"></i> Project</a>
      <a href="skills.php" class="btn btn-ghost sm"><i class="fa-solid fa-plus"></i> Skill</a>
      <a href="profile.php#resume" class="btn btn-primary sm"><i class="fa-solid fa-upload"></i> Resume</a>
    </div>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
