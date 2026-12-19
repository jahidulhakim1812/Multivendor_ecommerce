<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_role('admin');
$err = '';
$profile = ['name' => $admin['name'], 'email' => $admin['email']];
if (is_post()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'profile') {
        $profile = ['name' => trim($_POST['name'] ?? ''), 'email' => strtolower(trim($_POST['email'] ?? ''))];
        if ($profile['name'] === '' || !valid_email($profile['email'])) $err = 'Enter a name and valid email address.';
        elseif (val('SELECT id FROM users WHERE email = ? AND id <> ?', [$profile['email'], $admin['id']])) $err = 'That email is used by another account.';
        if ($err === '') {
            try { $image = save_upload($_FILES['profile_image'] ?? ['error' => UPLOAD_ERR_NO_FILE]); }
            catch (RuntimeException $ex) { $err = $ex->getMessage(); $image = null; }
        }
        if ($err === '') {
            $data = ['name' => $profile['name'], 'email' => $profile['email']];
            if ($image) $data['profile_image'] = $image;
            elseif (!empty($_POST['remove_profile_image'])) $data['profile_image'] = null;
            update('users', $data, 'id = ?', [$admin['id']]);
            if ($image || !empty($_POST['remove_profile_image'])) delete_upload($admin['profile_image'] ?? null);
            flash('success', 'Profile updated.');
            redirect('admin/profile.php');
        }
    } elseif ($action === 'password') {
        if (!password_verify($_POST['current'] ?? '', $admin['password_hash'])) $err = 'Current password is incorrect.';
        elseif ($e = strong_password($_POST['new'] ?? '')) $err = $e;
        else {
            update('users', ['password_hash' => password_hash($_POST['new'], PASSWORD_DEFAULT), 'password_reset_required' => 0], 'id = ?', [$admin['id']]);
            flash('success', 'Password changed.');
            redirect('admin/profile.php');
        }
    }
}
panel_header('admin', 'My profile', 'profile');
?>
<?php if ($err): ?><div class="alert alert-danger" role="alert"><?= e($err) ?></div><?php endif; ?>
<div class="row g-3">
  <div class="col-lg-7"><form method="post" enctype="multipart/form-data" class="card-box"><?= csrf_field() ?><input type="hidden" name="action" value="profile"><h5>Personal profile</h5>
    <div class="mb-3"><label class="form-label" for="admin-name">Name</label><input id="admin-name" class="form-control" name="name" value="<?= e($profile['name']) ?>" required></div>
    <div class="mb-3"><label class="form-label" for="admin-email">Email address</label><input id="admin-email" type="email" class="form-control" name="email" value="<?= e($profile['email']) ?>" required></div>
    <div class="mb-3"><label class="form-label" for="admin-photo">Profile photo</label><input id="admin-photo" type="file" class="form-control" name="profile_image" accept="image/jpeg,image/png,image/webp,image/gif"><div class="form-text">JPG, PNG, WebP or GIF; up to 4 MB.</div><?php if (!empty($admin['profile_image'])): ?><div class="d-flex align-items-center gap-2 mt-2"><img src="<?= e(upload_url($admin['profile_image'])) ?>" class="profile-photo-preview" alt="Current profile photo"><label class="form-check-label"><input class="form-check-input me-1" type="checkbox" name="remove_profile_image" value="1">Remove current photo</label></div><?php endif; ?></div>
    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Save profile</button>
  </form></div>
  <div class="col-lg-5"><form method="post" class="card-box"><?= csrf_field() ?><input type="hidden" name="action" value="password"><h5>Password &amp; security</h5>
    <label class="form-label" for="current-password">Current password</label><input id="current-password" type="password" class="form-control mb-3" name="current" autocomplete="current-password" required>
    <label class="form-label" for="new-password">New password</label><input id="new-password" type="password" class="form-control mb-3" name="new" minlength="8" autocomplete="new-password" required>
    <button class="btn btn-outline-primary"><i class="bi bi-key me-1"></i>Change password</button>
  </form></div>
</div>
<?php panel_footer();
