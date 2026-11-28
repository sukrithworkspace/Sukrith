<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM skills WHERE id = ?");
        $stmt->bind_param('i', $id); $stmt->execute();
        flash('Skill deleted.');
    } else {
        $name  = mb_substr(trim($_POST['name'] ?? ''), 0, 60);
        $level = max(0, min(100, (int)($_POST['level'] ?? 70)));
        $cat   = mb_substr(trim($_POST['category'] ?? 'Frontend'), 0, 40) ?: 'Other';
        $order = (int)($_POST['sort_order'] ?? 0);
        if ($name === '') { flash('Skill name is required.', 'err'); redirect('skills.php'); }

        if ($id) {
            $stmt = $conn->prepare("UPDATE skills SET name=?, level=?, category=?, sort_order=? WHERE id=?");
            $stmt->bind_param('sisii', $name, $level, $cat, $order, $id);
            flash('Skill updated.');
        } else {
            $stmt = $conn->prepare("INSERT INTO skills (name, level, category, sort_order) VALUES (?,?,?,?)");
            $stmt->bind_param('sisi', $name, $level, $cat, $order);
            flash('Skill added.');
        }
        $stmt->execute();
    }
    redirect('skills.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM skills WHERE id = ?");
    $eid = (int)$_GET['edit']; $stmt->bind_param('i', $eid); $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}
$skills = fetch_all($conn, "SELECT * FROM skills ORDER BY sort_order, id");
$cats = array_unique(array_merge(['Frontend', 'Backend', 'AI / Data', 'Design', 'Tools'], array_column($skills, 'category')));

$pageTitle = 'Skills'; $active = 'skills';
include __DIR__ . '/includes/header.php';
?>
<div class="panel">
  <h2><?= $edit ? 'Edit skill' : 'Add new skill' ?><?php if ($edit): ?> <a href="skills.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></h2>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="grid3">
      <div class="form-group"><label>Skill name</label><input type="text" name="name" value="<?= e($edit['name'] ?? '') ?>" required></div>
      <div class="form-group"><label>Category</label>
        <input type="text" name="category" list="cats" value="<?= e($edit['category'] ?? 'Frontend') ?>">
        <datalist id="cats"><?php foreach ($cats as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?></datalist>
      </div>
      <div class="form-group"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>"></div>
    </div>
    <div class="form-group"><label>Proficiency</label>
      <div class="range-row"><input type="range" name="level" min="0" max="100" value="<?= (int)($edit['level'] ?? 70) ?>"><output><?= (int)($edit['level'] ?? 70) ?>%</output></div>
    </div>
    <button class="btn btn-primary"><?= $edit ? 'Update skill' : '+ Add skill' ?></button>
  </form>
</div>

<div class="panel">
  <h2>All skills <span class="pill"><?= count($skills) ?></span></h2>
  <div class="table-wrap"><table>
    <tr><th>Name</th><th>Category</th><th>Level</th><th>Order</th><th></th></tr>
    <?php foreach ($skills as $s): ?>
    <tr>
      <td><?= e($s['name']) ?></td>
      <td><span class="pill"><?= e($s['category']) ?></span></td>
      <td><div class="mini-bar"><i style="width:<?= (int)$s['level'] ?>%"></i></div> <small class="muted"><?= (int)$s['level'] ?>%</small></td>
      <td><?= (int)$s['sort_order'] ?></td>
      <td class="actions">
        <a href="?edit=<?= (int)$s['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
        <form method="post" data-confirm="Delete this skill?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$skills): ?><tr><td colspan="5" class="empty">No skills yet.</td></tr><?php endif; ?>
  </table></div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
