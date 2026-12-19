<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_role('admin');
if (is_post()) {
    $act = $_POST['action'] ?? '';
    if ($act === 'settings') {
        $newLogo = null;
        try {
            if (empty($_POST['remove_site_logo']) && isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $newLogo = save_upload($_FILES['site_logo'], 2);
            }
        } catch (RuntimeException $e) {
            flash('error', e($e->getMessage()));
            redirect('admin/settings.php');
        }
        $text = ['site_name', 'brand_sub', 'site_url', 'currency_symbol', 'tagline_top', 'tagline_top2', 'footer_about', 'bkash_number', 'nagad_number', 'bank_details', 'mail_from', 'smtp_host', 'smtp_port', 'smtp_user', 'social_facebook', 'social_youtube', 'social_instagram', 'social_tiktok'];
        foreach ($text as $k) if (isset($_POST[$k])) set_setting($k, trim($_POST[$k]));
        if (!empty($_POST['remove_site_logo'])) {
            $oldLogo = setting('site_logo');
            set_setting('site_logo', '');
            delete_upload($oldLogo);
        } elseif ($newLogo) {
            $oldLogo = setting('site_logo');
            set_setting('site_logo', $newLogo);
            delete_upload($oldLogo);
        }
        foreach (['default_commission', 'shipping_inside', 'shipping_outside', 'free_shipping_over', 'min_payout'] as $k) if (isset($_POST[$k])) set_setting($k, max(0, (float)$_POST[$k]));
        set_setting('require_product_approval', !empty($_POST['require_product_approval']) ? '1' : '0');
        set_setting('vendor_registration', !empty($_POST['vendor_registration']) ? '1' : '0');
        set_setting('payment_methods', implode(',', array_intersect((array)($_POST['payment_methods'] ?? []), ['cod', 'bkash', 'nagad', 'rocket', 'bank'])) ?: 'cod');
        set_setting('smtp_encryption', in_array($_POST['smtp_encryption'] ?? '', ['tls', 'ssl', 'none']) ? $_POST['smtp_encryption'] : 'tls');
        if (($_POST['smtp_pass'] ?? '') !== '') set_setting('smtp_pass', $_POST['smtp_pass']);
        $fe = trim($_POST['flash_sale_ends_at'] ?? ''); set_setting('flash_sale_ends_at', $fe !== '' && strtotime($fe) ? date('Y-m-d H:i:s', strtotime($fe)) : '');
        flash('success', 'Settings saved.');
    } elseif ($act === 'testmail') {
        $ok = send_mail($admin['email'], 'Test email from ' . site_name(), email_html('It works!', '<p>This is a test message. Your email settings can deliver mail.</p>'));
        $ok ? flash('success', 'Test email sent to ' . e($admin['email']) . '.') : flash('error', 'Could not send. See the <a href="' . url('admin/emails.php') . '">email log</a> for the exact error.');
    } elseif ($act === 'password') {
        if (!password_verify($_POST['current'] ?? '', $admin['password_hash'])) flash('error', 'Current password is incorrect.');
        elseif ($e = strong_password($_POST['new'] ?? '')) flash('error', e($e));
        else { update('users', ['password_hash' => password_hash($_POST['new'], PASSWORD_DEFAULT)], 'id = ?', [$admin['id']]); flash('success', 'Admin password changed.'); }
    } elseif ($act === 'profile') {
        $em = strtolower(trim($_POST['email'] ?? '')); $nm = trim($_POST['name'] ?? '');
        if ($nm === '' || !valid_email($em)) flash('error', 'Enter a name and valid email.');
        elseif (val('SELECT id FROM users WHERE email = ? AND id <> ?', [$em, $admin['id']])) flash('error', 'That email is used by another account.');
        else { update('users', ['name' => $nm, 'email' => $em], 'id = ?', [$admin['id']]); flash('success', 'Profile updated.'); }
    }
    redirect('admin/settings.php');
}
$S = fn($k, $d = '') => e(setting($k, $d));
$pm = array_keys(pay_methods());
panel_header('admin', 'Settings', 'settings');
?>
<form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="settings">
<div class="row g-3"><div class="col-lg-6">
 <div class="card-box mb-3"><h5>General</h5><label class="form-label">Marketplace name</label><input class="form-control mb-3" name="site_name" value="<?= $S('site_name') ?>"><label class="form-label">Tagline under logo</label><input class="form-control mb-3" name="brand_sub" value="<?= $S('brand_sub') ?>">
  <label class="form-label">Store logo</label>
  <?php if (setting('site_logo')): ?><div class="mb-2"><img class="site-logo-preview" src="<?= e(upload_url(setting('site_logo'))) ?>" alt="<?= e(site_name()) ?> logo"></div><?php endif; ?>
  <input class="form-control mb-2" type="file" name="site_logo" accept="image/jpeg,image/png,image/webp,image/gif">
  <div class="form-text mb-2">JPG, PNG, WebP or GIF; maximum 2 MB. Leave empty to keep the current logo.</div>
  <?php if (setting('site_logo')): ?><div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remove_site_logo" id="removeSiteLogo" value="1"><label class="form-check-label" for="removeSiteLogo">Remove uploaded logo</label></div><?php endif; ?>
  <div class="row"><div class="col-6"><label class="form-label">Top bar text 1</label><input class="form-control mb-3" name="tagline_top" value="<?= $S('tagline_top') ?>"></div><div class="col-6"><label class="form-label">Top bar text 2</label><input class="form-control mb-3" name="tagline_top2" value="<?= $S('tagline_top2') ?>"></div></div>
  <label class="form-label">Site URL <span class="text-muted">(used in emails)</span></label><input class="form-control mb-3" name="site_url" value="<?= $S('site_url') ?>" placeholder="https://yourdomain.com"><label class="form-label">Currency symbol</label><input class="form-control mb-3" name="currency_symbol" value="<?= $S('currency_symbol', '৳') ?>" style="max-width:120px">
  <label class="form-label">Footer description</label><textarea class="form-control" name="footer_about" rows="2"><?= $S('footer_about') ?></textarea></div>
 <div class="card-box mb-3"><h5>Marketplace rules</h5><label class="form-label">Default commission for new vendors (%)</label><input type="number" step="0.01" class="form-control mb-3" name="default_commission" value="<?= $S('default_commission', 10) ?>">
  <label class="form-label">Minimum payout amount</label><input type="number" step="1" class="form-control mb-3" name="min_payout" value="<?= $S('min_payout', 500) ?>">
  <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="require_product_approval" id="rpa" value="1" <?= setting('require_product_approval', '1') === '1' ? 'checked' : '' ?>><label class="form-check-label" for="rpa">New vendor products need admin approval before going live</label></div>
  <div class="form-check"><input class="form-check-input" type="checkbox" name="vendor_registration" id="vr" value="1" <?= setting('vendor_registration', '1') === '1' ? 'checked' : '' ?>><label class="form-check-label" for="vr">Accept new seller applications</label></div></div>
 <div class="card-box mb-3"><h5>Flash sale</h5><label class="form-label">Flash sale ends at</label><input type="datetime-local" class="form-control" name="flash_sale_ends_at" value="<?= e(setting('flash_sale_ends_at') ? date('Y-m-d\TH:i', strtotime(setting('flash_sale_ends_at'))) : '') ?>"><div class="form-text">The home page flash-sale section and countdown show only while this time is in the future. Choose the products from Admin &rarr; Products (lightning icon).</div></div>
</div><div class="col-lg-6">
 <div class="card-box mb-3"><h5>Shipping &amp; payments</h5><div class="row"><div class="col-6"><label class="form-label">Inside Dhaka fee</label><input type="number" step="1" class="form-control mb-3" name="shipping_inside" value="<?= $S('shipping_inside', 60) ?>"></div><div class="col-6"><label class="form-label">Outside Dhaka fee</label><input type="number" step="1" class="form-control mb-3" name="shipping_outside" value="<?= $S('shipping_outside', 120) ?>"></div></div>
  <label class="form-label">Free shipping over (0 = never)</label><input type="number" step="1" class="form-control mb-3" name="free_shipping_over" value="<?= $S('free_shipping_over', 0) ?>">
  <label class="form-label d-block">Payment methods offered at checkout</label><?php foreach (['cod' => 'Cash on Delivery', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'bank' => 'Bank transfer'] as $k => $l): ?><div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="payment_methods[]" value="<?= $k ?>" id="pm<?= $k ?>" <?= in_array($k, $pm) ? 'checked' : '' ?>><label class="form-check-label" for="pm<?= $k ?>"><?= $l ?></label></div><?php endforeach; ?>
  <div class="row mt-3"><div class="col-6"><label class="form-label">bKash number</label><input class="form-control mb-3" name="bkash_number" value="<?= $S('bkash_number') ?>"></div><div class="col-6"><label class="form-label">Nagad number</label><input class="form-control mb-3" name="nagad_number" value="<?= $S('nagad_number') ?>"></div></div><label class="form-label">Bank details</label><textarea class="form-control" name="bank_details" rows="2"><?= $S('bank_details') ?></textarea></div>
 <div class="card-box mb-3"><h5>Email (SMTP)</h5><p class="small text-muted">Needed so seller confirmation emails, order updates and password resets are actually delivered. Gmail: host <code>smtp.gmail.com</code>, port 587, TLS, and an <b>app password</b>.</p>
  <label class="form-label">From address</label><input class="form-control mb-3" name="mail_from" value="<?= $S('mail_from') ?>" placeholder="no-reply@yourdomain.com">
  <div class="row"><div class="col-8"><label class="form-label">SMTP host</label><input class="form-control mb-3" name="smtp_host" value="<?= $S('smtp_host') ?>" placeholder="leave empty to use PHP mail()"></div><div class="col-4"><label class="form-label">Port</label><input class="form-control mb-3" name="smtp_port" value="<?= $S('smtp_port', 587) ?>"></div></div>
  <div class="row"><div class="col-6"><label class="form-label">Username</label><input class="form-control mb-3" name="smtp_user" value="<?= $S('smtp_user') ?>" autocomplete="off"></div><div class="col-6"><label class="form-label">Password</label><input type="password" class="form-control mb-3" name="smtp_pass" placeholder="<?= setting('smtp_pass') ? '•••••••• (saved)' : '' ?>" autocomplete="new-password"></div></div>
  <label class="form-label">Encryption</label><select class="form-select" name="smtp_encryption"><?php foreach (['tls' => 'TLS (587)', 'ssl' => 'SSL (465)', 'none' => 'None'] as $k => $l): ?><option value="<?= $k ?>" <?= setting('smtp_encryption', 'tls') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
 <div class="card-box mb-3"><h5>Social links</h5><?php foreach (['facebook', 'youtube', 'instagram', 'tiktok'] as $s): ?><div class="input-group mb-2"><span class="input-group-text"><i class="bi bi-<?= $s ?>"></i></span><input class="form-control" name="social_<?= $s ?>" value="<?= $S('social_' . $s) ?>" placeholder="https://"></div><?php endforeach; ?></div>
</div></div><button class="btn btn-primary px-4 mb-4">Save all settings</button></form>
<div class="row g-3"><div class="col-lg-4"><div class="card-box"><h5>Send a test email</h5><p class="small text-muted">Sends to <?= e($admin['email']) ?> using the settings above (save first).</p><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="testmail"><button class="btn btn-outline-primary">Send test email</button></form></div></div>
<div class="col-lg-4"><div class="card-box"><h5>My admin profile</h5><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="profile"><input class="form-control mb-2" name="name" value="<?= e($admin['name']) ?>" required><input type="email" class="form-control mb-3" name="email" value="<?= e($admin['email']) ?>" required><button class="btn btn-outline-primary">Update profile</button></form></div></div>
<div class="col-lg-4"><div class="card-box"><h5>Change admin password</h5><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="password"><input type="password" class="form-control mb-2" name="current" placeholder="Current password" required><input type="password" class="form-control mb-3" name="new" placeholder="New password" minlength="8" required><button class="btn btn-outline-primary">Change password</button></form></div></div></div>
<?php panel_footer();
