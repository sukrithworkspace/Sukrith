<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    switch ($_POST['action'] ?? '') {
        case 'read':
            $stmt = $conn->prepare("UPDATE messages SET is_read = 1 - is_read WHERE id = ?");
            $stmt->bind_param('i', $id); $stmt->execute(); break;
        case 'delete':
            $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
            $stmt->bind_param('i', $id); $stmt->execute(); flash('Message deleted.'); break;
        case 'read_all':
            $conn->query("UPDATE messages SET is_read = 1"); flash('All messages marked as read.'); break;
    }
    redirect('messages.php' . (isset($_GET['filter']) ? '?filter=' . urlencode($_GET['filter']) : ''));
}

$filter = $_GET['filter'] ?? 'all';
$where  = $filter === 'unread' ? 'WHERE is_read = 0' : '';
$msgs   = fetch_all($conn, "SELECT * FROM messages $where ORDER BY created_at DESC");

$pageTitle = 'Messages'; $active = 'messages';
include __DIR__ . '/includes/header.php';
?>
<div class="panel">
  <h2>
    <span class="actions">
      <a href="?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-ghost' ?>">All</a>
      <a href="?filter=unread" class="btn btn-sm <?= $filter === 'unread' ? 'btn-primary' : 'btn-ghost' ?>">Unread</a>
    </span>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="read_all"><button class="btn btn-ghost btn-sm">Mark all read</button></form>
  </h2>

  <?php if (!$msgs): ?><p class="empty">No messages here.</p><?php endif; ?>
  <?php foreach ($msgs as $m): ?>
  <div class="msg-card <?= $m['is_read'] ? '' : 'unread' ?>">
    <header>
      <div><b><?= e($m['name']) ?></b> · <a href="mailto:<?= e($m['email']) ?>" class="muted"><?= e($m['email']) ?></a>
        <?php if (!$m['is_read']): ?><span class="pill new">new</span><?php endif; ?></div>
      <span class="muted"><?= e(date('d M Y, H:i', strtotime($m['created_at']))) ?></span>
    </header>
    <b><?= e($m['subject'] ?: '(no subject)') ?></b>
    <p><?= e($m['message']) ?></p>
    <div class="actions">
      <a class="btn btn-primary btn-sm" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: ' . ($m['subject'] ?: 'Your message')) ?>">Reply ✉</a>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="read"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-ghost btn-sm"><?= $m['is_read'] ? 'Mark unread' : 'Mark read' ?></button></form>
      <form method="post" data-confirm="Delete this message?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
