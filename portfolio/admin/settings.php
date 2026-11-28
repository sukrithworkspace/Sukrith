<?php
require_once __DIR__ . '/auth.php';
$pageTitle = 'Settings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int)$_SESSION['admin_id'];

    if ($action === 'password') {
        $cur = $_POST['current'] ?? ''; $new = $_POST['new'] ?? ''; $conf = $_POST['confirm'] ?? '';
        $hash = $conn->query("SELECT password FROM admins WHERE id=$id")->fetch_assoc()['password'];
        if (!password_verify($cur, $hash)) flash('Current password is incorrect.', 'err');
        elseif (strlen($new) < 8) flash('New password must be at least 8 characters.', 'err');
        elseif ($new !== $conf) flash('Passwords do not match.', 'err');
        else {
            $h = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admins SET password=? WHERE id=?"); $stmt->bind_param('si', $h, $id); $stmt->execute();
            flash('Password changed successfully.');
        }
    }
    if ($action === 'username') {
        $u = trim($_POST['username'] ?? '');
        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $u)) flash('Username must be 3–50 letters, numbers or underscores.', 'err');
        else {
            try {
                $stmt = $conn->prepare("UPDATE admins SET username=? WHERE id=?"); $stmt->bind_param('si', $u, $id); $stmt->execute();
                $_SESSION['admin_user'] = $u; flash('Username updated.');
            } catch (mysqli_sql_exception $e) { flash('That username is taken.', 'err'); }
        }
    }
    if ($action === 'reset_stats') {
        $conn->query("UPDATE stats SET resume_views=0, resume_downloads=0, site_visits=0 WHERE id=1");
        flash('Statistics reset.');
    }
    redirect('settings.php');
}
require __DIR__ . '/header.php';
?>
<div class="grid-2">
  <form method="post" class="glass panel form">
    <div class="panel-head"><h3><i class="fa-solid fa-key"></i> Change Password</h3></div>
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="password">
    <label>Current Password<input type="password" name="current" required></label>
    <label>New Password<input type="password" name="new" minlength="8" required><small>At least 8 characters</small></label>
    <label>Confirm New Password<input type="password" name="confirm" minlength="8" required></label>
    <button class="btn btn-primary"><i class="fa-solid fa-shield-halved"></i> Update Password</button>
  </form>
  <div class="stack">
    <form method="post" class="glass panel form">
      <div class="panel-head"><h3><i class="fa-solid fa-user-gear"></i> Username</h3></div>
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="username">
      <label>Username<input name="username" value="<?= e($_SESSION['admin_user']) ?>" required></label>
      <button class="btn btn-ghost"><i class="fa-solid fa-floppy-disk"></i> Save</button>
    </form>
    <form method="post" class="glass panel form" data-confirm="Reset all visit and resume counters to zero?">
      <div class="panel-head"><h3><i class="fa-solid fa-rotate"></i> Statistics</h3></div>
      <p class="muted">Reset site visits, resume views and downloads counters.</p>
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="reset_stats">
      <button class="btn btn-danger"><i class="fa-solid fa-rotate-left"></i> Reset Stats</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
