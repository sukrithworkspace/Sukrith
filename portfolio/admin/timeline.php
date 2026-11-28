<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$types = ['education' => 'Education 🎓', 'experience' => 'Experience / Internship 💼', 'certification' => 'Certification 🏅'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') {
        $stmt = $conn->prepare("DELETE FROM timeline WHERE id = ?");
        $stmt->bind_param('i', $id); $stmt->execute();
        flash('Entry deleted.');
    } else {
        $f = fn($k, $len = 150) => mb_substr(trim($_POST[$k] ?? ''), 0, $len);
        $type = array_key_exists($_POST['type'] ?? '', $types) ? $_POST['type'] : 'education';
        $title = $f('title'); $org = $f('organization'); $period = $f('period', 60);
        $details = $f('details', 2000); $order = (int)($_POST['sort_order'] ?? 0);
        if ($title === '') { flash('Title is required.', 'err'); redirect('timeline.php'); }

        if ($id) {
            $stmt = $conn->prepare("UPDATE timeline SET type=?, title=?, organization=?, period=?, details=?, sort_order=? WHERE id=?");
            $stmt->bind_param('sssssii', $type, $title, $org, $period, $details, $order, $id);
            flash('Entry updated.');
        } else {
            $stmt = $conn->prepare("INSERT INTO timeline (type, title, organization, period, details, sort_order) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('sssssi', $type, $title, $org, $period, $details, $order);
            flash('Entry added.');
        }
        $stmt->execute();
    }
    redirect('timeline.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM timeline WHERE id = ?");
    $eid = (int)$_GET['edit']; $stmt->bind_param('i', $eid); $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}
$rows = fetch_all($conn, "SELECT * FROM timeline ORDER BY sort_order, id");

$pageTitle = 'Journey — Education & Experience'; $active = 'timeline';
include __DIR__ . '/includes/header.php';
?>
<div class="panel">
  <h2><?= $edit ? 'Edit entry' : 'Add entry' ?><?php if ($edit): ?> <a href="timeline.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></h2>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="grid3">
      <div class="form-group"><label>Type</label>
        <select name="type"><?php foreach ($types as $k => $v): ?><option value="<?= $k ?>" <?= ($edit['type'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
      </div>
      <div class="form-group"><label>Title / degree / role</label><input type="text" name="title" value="<?= e($edit['title'] ?? '') ?>" required></div>
      <div class="form-group"><label>Institute / company</label><input type="text" name="organization" value="<?= e($edit['organization'] ?? '') ?>"></div>
      <div class="form-group"><label>Period</label><input type="text" name="period" value="<?= e($edit['period'] ?? '') ?>" placeholder="2022 – 2026"></div>
      <div class="form-group"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>"></div>
    </div>
    <div class="form-group"><label>Details</label><textarea name="details"><?= e($edit['details'] ?? '') ?></textarea></div>
    <button class="btn btn-primary"><?= $edit ? 'Update entry' : '+ Add entry' ?></button>
  </form>
</div>

<div class="panel">
  <h2>Timeline <span class="pill"><?= count($rows) ?></span></h2>
  <div class="table-wrap"><table>
    <tr><th>Type</th><th>Title</th><th>Organization</th><th>Period</th><th></th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><span class="pill"><?= e(ucfirst($r['type'])) ?></span></td>
      <td><b><?= e($r['title']) ?></b></td>
      <td class="muted"><?= e($r['organization']) ?></td>
      <td><?= e($r['period']) ?></td>
      <td class="actions">
        <a href="?edit=<?= (int)$r['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
        <form method="post" data-confirm="Delete this entry?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5" class="empty">No entries yet.</td></tr><?php endif; ?>
  </table></div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
