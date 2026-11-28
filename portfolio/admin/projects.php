<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    $old = null;
    if ($id) {
        $stmt = $conn->prepare("SELECT image FROM projects WHERE id = ?");
        $stmt->bind_param('i', $id); $stmt->execute();
        $old = $stmt->get_result()->fetch_assoc();
    }

    if ($action === 'delete') {
        if ($old) delete_upload('projects', $old['image']);
        $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->bind_param('i', $id); $stmt->execute();
        flash('Project deleted.');
        redirect('projects.php');
    }

    try {
        $f = fn($k, $len = 255) => mb_substr(trim($_POST[$k] ?? ''), 0, $len);
        $title = $f('title', 120); $desc = $f('description', 3000); $tech = $f('tech');
        $live = $f('live_url'); $gh = $f('github_url'); $order = (int)($_POST['sort_order'] ?? 0);
        if ($title === '') throw new RuntimeException('Project title is required.');

        $image = $old['image'] ?? '';
        if ($new = handle_upload('image', 'projects', IMG_TYPES, 4)) { delete_upload('projects', $image); $image = $new; }

        if ($id) {
            $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, tech=?, image=?, live_url=?, github_url=?, sort_order=? WHERE id=?");
            $stmt->bind_param('ssssssii', $title, $desc, $tech, $image, $live, $gh, $order, $id);
            flash('Project updated.');
        } else {
            $stmt = $conn->prepare("INSERT INTO projects (title, description, tech, image, live_url, github_url, sort_order) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param('ssssssi', $title, $desc, $tech, $image, $live, $gh, $order);
            flash('Project added.');
        }
        $stmt->execute();
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'err');
    }
    redirect('projects.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
    $eid = (int)$_GET['edit']; $stmt->bind_param('i', $eid); $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}
$projects = fetch_all($conn, "SELECT * FROM projects ORDER BY sort_order, id");

$pageTitle = 'Projects'; $active = 'projects';
include __DIR__ . '/includes/header.php';
?>
<div class="panel">
  <h2><?= $edit ? 'Edit project' : 'Add new project' ?><?php if ($edit): ?> <a href="projects.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></h2>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="grid2">
      <div class="form-group"><label>Title</label><input type="text" name="title" value="<?= e($edit['title'] ?? '') ?>" required></div>
      <div class="form-group"><label>Tech used (comma separated)</label><input type="text" name="tech" value="<?= e($edit['tech'] ?? '') ?>" placeholder="PHP, MySQL, JavaScript"></div>
      <div class="form-group span2"><label>Description</label><textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
      <div class="form-group"><label>Live demo URL</label><input type="text" name="live_url" value="<?= e($edit['live_url'] ?? '') ?>"></div>
      <div class="form-group"><label>GitHub URL</label><input type="text" name="github_url" value="<?= e($edit['github_url'] ?? '') ?>"></div>
      <div class="form-group"><label>Cover image (JPG/PNG/WebP, max 4 MB)</label>
        <input type="file" name="image" accept="image/*" data-preview="#pPrev">
        <img id="pPrev" class="preview-img" src="<?= !empty($edit['image']) ? '../uploads/projects/' . e($edit['image']) : '' ?>" style="<?= !empty($edit['image']) ? '' : 'display:none' ?>" alt="">
      </div>
      <div class="form-group"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>"></div>
    </div>
    <button class="btn btn-primary"><?= $edit ? 'Update project' : '+ Add project' ?></button>
  </form>
</div>

<div class="panel">
  <h2>All projects <span class="pill"><?= count($projects) ?></span></h2>
  <div class="table-wrap"><table>
    <tr><th>Cover</th><th>Title</th><th>Tech</th><th>Order</th><th></th></tr>
    <?php foreach ($projects as $p): ?>
    <tr>
      <td><?php if ($p['image']): ?><img class="thumb" src="../uploads/projects/<?= e($p['image']) ?>" alt=""><?php else: ?><div class="thumb"></div><?php endif; ?></td>
      <td><b><?= e($p['title']) ?></b></td>
      <td class="muted"><?= e($p['tech']) ?></td>
      <td><?= (int)$p['sort_order'] ?></td>
      <td class="actions">
        <a href="?edit=<?= (int)$p['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
        <form method="post" data-confirm="Delete this project?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$projects): ?><tr><td colspan="5" class="empty">No projects yet.</td></tr><?php endif; ?>
  </table></div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
