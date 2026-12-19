<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$u = require_role('vendor');
$err = '';
$profile = ['name' => $u['name'], 'phone' => $u['phone'] ?? ''];
if (is_post()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'profile') {
        $profile = ['name' => trim($_POST['name'] ?? ''), 'phone' => trim($_POST['phone'] ?? '')];
        if ($profile['name'] === '') $err = 'Name is required.';
        elseif ($profile['phone'] !== '' && !valid_phone($profile['phone'])) $err = 'Enter a valid phone number.';
        if ($err === '') {
            try { $image = save_upload($_FILES['profile_image'] ?? ['error' => UPLOAD_ERR_NO_FILE]); }
            catch (RuntimeException $ex) { $err = $ex->getMessage(); $image = null; }
        }
        if ($err === '') {
            $data = ['name' => $profile['name'], 'phone' => $profile['phone'] ?: null];
            if ($image) $data['profile_image'] = $image;
            elseif (!empty($_POST['remove_profile_image'])) $data['profile_image'] = null;
            update('users', $data, 'id = ?', [$u['id']]);
            if ($image || !empty($_POST['remove_profile_image'])) delete_upload($u['profile_image'] ?? null);
            flash('success', 'Profile saved.');
            redirect('vendor/account.php');
        }
    } elseif ($action === 'password') {
        if (!password_verify($_POST['current'] ?? '', $u['password_hash'])) $err = 'Current password is incorrect.';
        elseif ($e = strong_password($_POST['new'] ?? '')) $err = $e;
        else {
            update('users', ['password_hash' => password_hash($_POST['new'], PASSWORD_DEFAULT), 'password_reset_required' => 0], 'id = ?', [$u['id']]);
            flash('success', 'Password changed.');
            redirect('vendor/account.php');
        }
    }
}
$v = current_vendor();
panel_header('vendor', 'Profile settings', 'account');
?>
<?php if ($err): ?><div class="alert alert-danger" role="alert"><?= e($err) ?></div><?php endif; ?>
<div class="row g-3">
  <div class="col-lg-7"><form method="post" enctype="multipart/form-data" class="card-box"><?= csrf_field() ?><input type="hidden" name="action" value="profile"><h5>Personal profile</h5>
    <div class="mb-3"><label class="form-label" for="vendor-name">Name</label><input id="vendor-name" class="form-control" name="name" value="<?= e($profile['name']) ?>" autocomplete="name" required></div>
    <div class="mb-3"><label class="form-label" for="vendor-email">Email address</label><input id="vendor-email" type="email" class="form-control" value="<?= e($u['email']) ?>" readonly><div class="form-text">Used to sign in and receive marketplace notifications.</div></div>
    <div class="mb-3"><label class="form-label" for="vendor-phone">Phone number</label><input id="vendor-phone" type="tel" class="form-control" name="phone" value="<?= e($profile['phone']) ?>" autocomplete="tel"></div>
    <div class="mb-3"><label class="form-label" for="vendor-photo">Profile photo</label><input id="vendor-photo" type="file" class="form-control" name="profile_image" accept="image/jpeg,image/png,image/webp,image/gif"><div class="form-text">JPG, PNG, WebP or GIF; up to 4 MB. This is separate from your store logo.</div><?php if (!empty($u['profile_image'])): ?><div class="d-flex align-items-center gap-2 mt-2"><img src="<?= e(upload_url($u['profile_image'])) ?>" class="profile-photo-preview" alt="Current profile photo"><label class="form-check-label"><input class="form-check-input me-1" type="checkbox" name="remove_profile_image" value="1">Remove current photo</label></div><?php endif; ?></div>
    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Save profile</button>
  </form></div>
  <div class="col-lg-5">
    <div class="card-box mb-3"><h5>Store account</h5><div class="d-flex align-items-center gap-3 mb-3"><?= user_avatar($u, 'panel-user-avatar') ?><div><strong><?= e($v['store_name']) ?></strong><div class="small text-muted">Vendor account</div></div></div><div class="small text-muted">Your store name, logo and public details are managed separately.</div><a href="<?= url('vendor/profile.php') ?>" class="btn btn-outline-primary btn-sm mt-3">Edit store profile</a></div>
    <form method="post" class="card-box"><?= csrf_field() ?><input type="hidden" name="action" value="password"><h5>Password &amp; security</h5>
      <label class="form-label" for="current-password">Current password</label><input id="current-password" type="password" class="form-control mb-3" name="current" autocomplete="current-password" required>
      <label class="form-label" for="new-password">New password</label><input id="new-password" type="password" class="form-control mb-3" name="new" minlength="8" autocomplete="new-password" required>
      <button class="btn btn-outline-primary"><i class="bi bi-key me-1"></i>Change password</button>
    </form>
  </div>
</div>
<?php panel_footer();
