<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$p = $conn->query("SELECT * FROM profile WHERE id = 1")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $avatar = $p['avatar'];
        if ($new = handle_upload('avatar', '', IMG_TYPES, 3)) { delete_upload('', $avatar); $avatar = $new; }
        if (!empty($_POST['remove_avatar'])) { delete_upload('', $avatar); $avatar = ''; }

        $f = fn($k, $len = 255) => mb_substr(trim($_POST[$k] ?? ''), 0, $len);
        $name = $f('full_name', 100) ?: 'Your Name';
        $title = $f('title', 150); $roles = $f('typed_roles'); $tagline = $f('tagline');
        $about = $f('about', 5000); $email = $f('email', 120); $phone = $f('phone', 30);
        $loc = $f('location', 100); $gh = $f('github'); $li = $f('linkedin');

        $stmt = $conn->prepare("UPDATE profile SET full_name=?, title=?, typed_roles=?, tagline=?, about=?, email=?, phone=?, location=?, github=?, linkedin=?, avatar=? WHERE id=1");
        $stmt->bind_param('sssssssssss', $name, $title, $roles, $tagline, $about, $email, $phone, $loc, $gh, $li, $avatar);
        $stmt->execute();
        flash('Profile updated successfully.');
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'err');
    }
    redirect('profile.php');
}

$pageTitle = 'Profile'; $active = 'profile';
include __DIR__ . '/includes/header.php';
?>
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="panel">
    <h2>Personal information</h2>
    <div class="grid2">
      <div class="form-group"><label>Full name</label><input type="text" name="full_name" value="<?= e($p['full_name']) ?>" required></div>
      <div class="form-group"><label>Title / headline</label><input type="text" name="title" value="<?= e($p['title']) ?>"></div>
      <div class="form-group span2"><label>Typing roles (comma separated — animated in hero)</label><input type="text" name="typed_roles" value="<?= e($p['typed_roles']) ?>"></div>
      <div class="form-group span2"><label>Tagline</label><input type="text" name="tagline" value="<?= e($p['tagline']) ?>"></div>
      <div class="form-group span2"><label>About me</label><textarea name="about" rows="6"><?= e($p['about']) ?></textarea></div>
    </div>
  </div>

  <div class="panel">
    <h2>Contact & social</h2>
    <div class="grid3">
      <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= e($p['email']) ?>"></div>
      <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= e($p['phone']) ?>"></div>
      <div class="form-group"><label>Location</label><input type="text" name="location" value="<?= e($p['location']) ?>"></div>
    </div>
    <div class="grid2">
      <div class="form-group"><label>GitHub URL</label><input type="url" name="github" value="<?= e($p['github']) ?>"></div>
      <div class="form-group"><label>LinkedIn URL</label><input type="url" name="linkedin" value="<?= e($p['linkedin']) ?>"></div>
    </div>
  </div>

  <div class="panel">
    <h2>Profile photo</h2>
    <div class="form-group">
      <input type="file" name="avatar" accept="image/*" data-preview="#avPrev">
      <img id="avPrev" class="preview-img" src="<?= $p['avatar'] ? '../uploads/' . e($p['avatar']) : '' ?>" style="<?= $p['avatar'] ? '' : 'display:none' ?>" alt="">
      <?php if ($p['avatar']): ?><label style="margin-top:10px"><input type="checkbox" name="remove_avatar" value="1"> Remove current photo</label><?php endif; ?>
    </div>
    <p class="muted" style="font-size:.85rem">Square JPG/PNG/WebP, max 3 MB. Shown inside the 3D hologram on the homepage.</p>
  </div>

  <button class="btn btn-primary">Save profile</button>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
