<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$u = require_role('vendor'); $v = current_vendor(); $vid = (int)$v['id'];
if (is_post()) {
    $act = $_POST['action'] ?? '';
    try {
        if ($act === 'store') {
            $name = trim($_POST['store_name'] ?? ''); if (mb_strlen($name) < 3) throw new RuntimeException('Store name must be at least 3 characters.');
            $logo = save_upload($_FILES['logo'] ?? ['error' => UPLOAD_ERR_NO_FILE]); $banner = save_upload($_FILES['banner'] ?? ['error' => UPLOAD_ERR_NO_FILE], 6);
            $d = ['store_name' => $name, 'tagline' => mb_substr(trim($_POST['tagline'] ?? ''), 0, 190), 'description' => trim($_POST['description'] ?? ''), 'phone' => trim($_POST['phone'] ?? ''), 'address' => trim($_POST['address'] ?? ''), 'city' => trim($_POST['city'] ?? ''),
                'payout_method' => in_array($_POST['payout_method'] ?? '', ['bkash', 'nagad', 'rocket', 'bank']) ? $_POST['payout_method'] : null, 'payout_account' => trim($_POST['payout_account'] ?? '') ?: null];
            if ($logo) { $d['logo'] = $logo; delete_upload($v['logo']); } if ($banner) { $d['banner'] = $banner; delete_upload($v['banner']); }
            if ($name !== $v['store_name']) $d['slug'] = unique_slug('vendors', $name, $vid);
            update('vendors', $d, 'id = ?', [$vid]); update('users', ['name' => trim($_POST['owner_name'] ?? '') ?: $u['name'], 'phone' => trim($_POST['phone'] ?? '') ?: null], 'id = ?', [$u['id']]); flash('success', 'Store profile saved.');
        } elseif ($act === 'password') {
            if (!password_verify($_POST['current'] ?? '', $u['password_hash'])) throw new RuntimeException('Current password is incorrect.');
            if ($e = strong_password($_POST['new'] ?? '')) throw new RuntimeException($e);
            update('users', ['password_hash' => password_hash($_POST['new'], PASSWORD_DEFAULT)], 'id = ?', [$u['id']]); flash('success', 'Password changed.');
        }
    } catch (RuntimeException $ex) { flash('error', e($ex->getMessage())); }
    redirect('vendor/profile.php');
}
panel_header('vendor', 'Store profile', 'profile');
?>
<div class="row g-3"><div class="col-lg-8"><form method="post" enctype="multipart/form-data" class="card-box"><?= csrf_field() ?><input type="hidden" name="action" value="store"><h5>Store details</h5><div class="row g-3">
  <div class="col-md-6"><label class="form-label">Store name</label><input class="form-control" name="store_name" value="<?= e($v['store_name']) ?>" required></div><div class="col-md-6"><label class="form-label">Owner name</label><input class="form-control" name="owner_name" value="<?= e($u['name']) ?>"></div>
  <div class="col-12"><label class="form-label">Tagline</label><input class="form-control" name="tagline" value="<?= e($v['tagline']) ?>" maxlength="190"></div><div class="col-12"><label class="form-label">About your store</label><textarea class="form-control" name="description" rows="3"><?= e($v['description']) ?></textarea></div>
  <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($v['phone']) ?>"></div><div class="col-md-6"><label class="form-label">City</label><input class="form-control" name="city" value="<?= e($v['city']) ?>"></div><div class="col-12"><label class="form-label">Address</label><input class="form-control" name="address" value="<?= e($v['address']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Logo</label><input type="file" class="form-control" name="logo" accept="image/*"><?php if ($v['logo']): ?><img class="preview-img mt-2" src="<?= e(upload_url($v['logo'])) ?>" alt=""><?php endif; ?></div>
  <div class="col-md-6"><label class="form-label">Store banner</label><input type="file" class="form-control" name="banner" accept="image/*"><?php if ($v['banner']): ?><img class="preview-img mt-2" src="<?= e(upload_url($v['banner'])) ?>" alt=""><?php endif; ?></div>
  <div class="col-md-6"><label class="form-label">Default payout method</label><select class="form-select" name="payout_method"><option value="">—</option><?php foreach (['bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'bank' => 'Bank'] as $k => $l): ?><option value="<?= $k ?>" <?= $v['payout_method'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Payout account</label><input class="form-control" name="payout_account" value="<?= e($v['payout_account']) ?>"></div>
  <div class="col-12"><button class="btn btn-primary">Save profile</button> <a class="btn btn-outline-secondary" target="_blank" href="<?= url('store.php?slug=' . urlencode($v['slug'])) ?>">View public store</a></div></div></form></div>
<div class="col-lg-4"><div class="card-box mb-3"><h5>Account</h5><div class="small">Sign-in email<br><b><?= e($u['email']) ?></b></div><div class="small mt-2">Marketplace commission<br><b><?= e(rtrim(rtrim(number_format($v['commission_rate'], 2), '0'), '.')) ?>%</b> <span class="text-muted">(set by the marketplace admin)</span></div></div>
 <div class="card-box"><h5>Change password</h5><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="password"><input type="password" class="form-control mb-2" name="current" placeholder="Current password" required><input type="password" class="form-control mb-3" name="new" placeholder="New password" minlength="8" required><button class="btn btn-outline-primary">Change password</button></form></div></div></div>
<?php panel_footer();
