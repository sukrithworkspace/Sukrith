<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$p = $conn->query("SELECT resume_file, resume_downloads FROM profile WHERE id = 1")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        if (($_POST['action'] ?? '') === 'delete') {
            delete_upload('resume', $p['resume_file']);
            $conn->query("UPDATE profile SET resume_file = '' WHERE id = 1");
            flash('Resume removed.');
        } else {
            $new = handle_upload('resume', 'resume', PDF_TYPES, 8);
            if (!$new) throw new RuntimeException('Please choose a PDF file.');
            delete_upload('resume', $p['resume_file']);
            $stmt = $conn->prepare("UPDATE profile SET resume_file = ? WHERE id = 1");
            $stmt->bind_param('s', $new);
            $stmt->execute();
            flash('Resume uploaded. It is now live on your portfolio.');
        }
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'err');
    }
    redirect('resume.php');
}

$pageTitle = 'Resume / CV'; $active = 'resume';
include __DIR__ . '/includes/header.php';
?>
<div class="grid2">
  <div class="panel">
    <h2>Upload resume (PDF)</h2>
    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-group"><input type="file" name="resume" accept="application/pdf" required></div>
      <p class="muted" style="font-size:.85rem;margin-bottom:16px">PDF only, max 8 MB. Uploading replaces the current file.</p>
      <button class="btn btn-primary">Upload ↑</button>
    </form>
  </div>
  <div class="panel">
    <h2>Status</h2>
    <?php if ($p['resume_file']): ?>
      <p>Current file: <span class="pill"><?= e($p['resume_file']) ?></span></p>
      <p style="margin:12px 0">Downloads: <b><?= (int)$p['resume_downloads'] ?></b></p>
      <div class="actions">
        <a class="btn btn-ghost btn-sm" href="../download.php">Download ↓</a>
        <form method="post" data-confirm="Remove the resume from your portfolio?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete">
          <button class="btn btn-danger btn-sm">Remove</button>
        </form>
      </div>
    <?php else: ?>
      <p class="muted">No resume uploaded yet. Visitors will see a "coming soon" message.</p>
    <?php endif; ?>
  </div>
</div>
<?php if ($p['resume_file']): ?>
<div class="panel">
  <h2>Preview</h2>
  <iframe class="cv-frame" src="../uploads/resume/<?= e(rawurlencode($p['resume_file'])) ?>" title="Resume preview"></iframe>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
