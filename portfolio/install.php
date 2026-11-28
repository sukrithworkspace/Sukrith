<?php
/* ==========================================================
   One-click installer — alternative to importing database.sql
   Open http://localhost/portfolio/install.php in your browser.
   DELETE this file after installation!
   ========================================================== */
$host = 'localhost'; $user = 'root'; $pass = ''; $db = 'portfolio_db';
if (is_file(__DIR__ . '/config/db.php')) {
    $src = file_get_contents(__DIR__ . '/config/db.php');
    foreach (['DB_HOST' => 'host', 'DB_USER' => 'user', 'DB_PASS' => 'pass', 'DB_NAME' => 'db'] as $k => $v) {
        if (preg_match("/define\('$k',\s*'([^']*)'\)/", $src, $m)) $$v = $m[1];
    }
}

require_once __DIR__ . '/config/setup.php';
[$ok, $log] = portfolio_setup($host, $user, $pass, $db);
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Installer</title>
<style>body{font-family:system-ui,sans-serif;background:#03040a;color:#e9eeff;padding:40px;max-width:900px;margin:auto}
h1{color:#2f6bff}li{padding:4px 0;font-family:monospace;font-size:13px}.ok{color:#2dff9a}.err{color:#ff6b8a}
a{color:#00c8ff}.box{padding:18px;border-radius:12px;border:1px solid #2f6bff55;background:#0e1430;margin-top:20px}</style></head><body>
<h1>Portfolio installer</h1>
<ul><?php foreach ($log as [$c, $m]): ?><li class="<?= $c ?>"><?= $c === 'ok' ? '✔' : '✖' ?> <?= htmlspecialchars($m) ?></li><?php endforeach; ?></ul>
<div class="box">
<?php if ($ok): ?>
  <b class="ok">Installation complete!</b><br><br>
  → <a href="index.php">Open portfolio</a> &nbsp; → <a href="admin/login.php">Admin login</a> (admin / admin123)<br><br>
  <b class="err">Important:</b> delete <code>install.php</code> now.
<?php else: ?>
  <b class="err">Installation failed.</b> Restart MySQL in the XAMPP Control Panel and refresh this page.
<?php endif; ?>
</div></body></html>
