<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $current = $_POST['current'] ?? '';
    $new     = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $user    = mb_substr(trim($_POST['username'] ?? ''), 0, 50);

    $stmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
    $stmt->bind_param('i', $_SESSION['admin_id']); $stmt->execute();
    $hash = $stmt->get_result()->fetch_assoc()['password'] ?? '';

    if (!password_verify($current, $hash))      flash('Current password is incorrect.', 'err');
    elseif ($user === '')                        flash('Username cannot be empty.', 'err');
    elseif ($new !== '' && strlen($new) < 8)     flash('New password must be at least 8 characters.', 'err');
    elseif ($new !== $confirm)                   flash('New passwords do not match.', 'err');
    else {
        $finalHash = $new !== '' ? password_hash($new, PASSWORD_DEFAULT) : $hash;
        $stmt = $conn->prepare("UPDATE admins SET username = ?, password = ? WHERE id = ?");
        $stmt->bind_param('ssi', $user, $finalHash, $_SESSION['admin_id']);
        try {
            $stmt->execute();
            $_SESSION['admin_user'] = $user;
            flash('Account updated.');
        } catch (mysqli_sql_exception $ex) {
            flash('That username is already taken.', 'err');
        }
    }
    redirect('password.php');
}

$pageTitle = 'Security'; $active = 'password';
include __DIR__ . '/includes/header.php';
?>
<div class="panel" style="max-width:560px">
  <h2>Change username / password</h2>
  <form method="post">
    <?= csrf_field() ?>
    <div class="form-group"><label>Username</label><input type="text" name="username" value="<?= e($_SESSION['admin_user']) ?>" required></div>
    <div class="form-group"><label>Current password</label><input type="password" name="current" required></div>
    <div class="form-group"><label>New password (leave empty to keep)</label><input type="password" name="new" minlength="8"></div>
    <div class="form-group"><label>Confirm new password</label><input type="password" name="confirm"></div>
    <button class="btn btn-primary">Update account</button>
  </form>
  <p class="muted" style="margin-top:18px;font-size:.85rem">⚠ Change the default <b>admin / admin123</b> login before going live.</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
