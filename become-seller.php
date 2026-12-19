<?php
require __DIR__ . '/includes/bootstrap.php';
if (setting('vendor_registration', '1') !== '1') { store_header('Become a seller'); echo '<div class="container"><div class="box empty my-5"><i class="bi bi-door-closed"></i><h4>Seller registration is closed</h4><p>We are not accepting new sellers right now. Please check back later.</p></div></div>'; store_footer(); exit; }
$errors = []; $done = null;
$f = ['owner_name' => '', 'email' => '', 'phone' => '', 'store_name' => '', 'category_interest' => '', 'address' => '', 'city' => '', 'description' => ''];
if (is_post()) {
    foreach ($f as $k => $_) $f[$k] = trim((string)($_POST[$k] ?? ''));
    $f['email'] = strtolower($f['email']);
    if ($f['owner_name'] === '') $errors[] = 'Enter the owner name.';
    if (!valid_email($f['email'])) $errors[] = 'Enter a valid email address — your approval email is sent here.';
    elseif (val('SELECT id FROM users WHERE email = ?', [$f['email']])) $errors[] = 'This email already has an account. Use a different email for your store.';
    elseif (val("SELECT id FROM vendor_applications WHERE email = ? AND status = 'pending'", [$f['email']])) $errors[] = 'You already have a pending application with this email. Check its status on the Application Status page.';
    if (!valid_phone($f['phone'])) $errors[] = 'Enter a valid phone number.';
    if (mb_strlen($f['store_name']) < 3) $errors[] = 'Enter your store name (at least 3 characters).';
    if (mb_strlen($f['address']) < 6) $errors[] = 'Enter your business address.';
    if (empty($_POST['agree'])) $errors[] = 'Please accept the seller terms.';
    $docs = [];
    if (!$errors) {
        try { foreach (['nid_front', 'nid_back', 'trade_license'] as $k) $docs[$k] = save_private_doc($_FILES[$k] ?? ['error' => UPLOAD_ERR_NO_FILE]); }
        catch (RuntimeException $ex) { $errors[] = $ex->getMessage(); }
        if (!$errors && (!$docs['nid_front'] || !$docs['nid_back'])) $errors[] = 'Upload both the front and back of your National ID card.';
    }
    if (!$errors) {
        $ref = 'APP-' . strtoupper(bin2hex(random_bytes(3)));
        $id = insert('vendor_applications', $f + ['ref' => $ref, 'nid_front' => $docs['nid_front'], 'nid_back' => $docs['nid_back'], 'trade_license' => $docs['trade_license'] ?? null]);
        send_mail($f['email'], 'We received your seller application (' . $ref . ')', email_html('Application received', '<p>Hi ' . e($f['owner_name']) . ', thanks for applying to sell on ' . e(site_name()) . '.</p><p>Your reference number is <b>' . e($ref) . '</b>. Our team will review your details and email you the decision. You can only sign in to the vendor panel after the marketplace admin approves your request.</p>', 'Check application status', abs_url('application-status.php?ref=' . $ref)));
        foreach (all("SELECT email FROM users WHERE role = 'admin' AND status = 'active'") as $ad)
            send_mail($ad['email'], 'New seller application: ' . $f['store_name'], email_html('New seller application', '<p><b>' . e($f['store_name']) . '</b> (' . e($f['owner_name']) . ') has asked to join the marketplace. Review the documents and approve or reject the request.</p>', 'Review application', abs_url('admin/application.php?id=' . $id)));
        $done = $ref;
    }
}
store_header('Become a seller');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / Become a seller</div>
<?php if ($done): ?><div class="auth-card text-center" style="max-width:600px"><div class="display-3 text-success"><i class="bi bi-send-check-fill"></i></div><h1 class="h3">Request sent!</h1><p class="text-muted">Your reference number is</p><div class="fs-3 fw-bold text-primary mb-2"><?= e($done) ?></div><p class="text-muted">We emailed a copy to <?= e($f['email']) ?>. Once the super admin approves your request you will receive a <b>confirmation email</b> with a link to set your password and open your store.</p><a class="btn btn-primary" href="<?= url('application-status.php?ref=' . $done) ?>">Check status</a> <a class="btn btn-outline-primary" href="<?= url() ?>">Back to shop</a></div>
<?php else: ?>
<div class="row g-4"><div class="col-lg-4"><div class="sellcard"><h3>Sell on <?= e(site_name()) ?></h3><ul class="mt-4"><li><i class="bi bi-check"></i> Your own store page</li><li><i class="bi bi-check"></i> Add &amp; manage products</li><li><i class="bi bi-check"></i> Live orders and sales reports</li><li><i class="bi bi-check"></i> Profit &amp; loss for your business</li><li><i class="bi bi-check"></i> Easy payout requests</li></ul><div class="small text-muted">How it works: send this request → admin reviews → you get a confirmation email → set your password → start selling.</div></div></div>
<div class="col-lg-8"><div class="box"><h1 class="h4">Request to join as a seller</h1><p class="text-muted">Fill in your business details. Your documents are kept private and only the marketplace admin can see them.</p>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="row g-3"><?= csrf_field() ?>
  <div class="col-md-6"><label class="form-label">Owner full name *</label><input class="form-control" name="owner_name" value="<?= e($f['owner_name']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Store / business name *</label><input class="form-control" name="store_name" value="<?= e($f['store_name']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Email *</label><input type="email" class="form-control" name="email" value="<?= e($f['email']) ?>" required><div class="form-text">The approval email is sent here and becomes your login.</div></div>
  <div class="col-md-6"><label class="form-label">Phone *</label><input class="form-control" name="phone" value="<?= e($f['phone']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">What will you sell?</label><input class="form-control" name="category_interest" value="<?= e($f['category_interest']) ?>" placeholder="e.g. Mobiles, Fashion"></div>
  <div class="col-md-6"><label class="form-label">City</label><input class="form-control" name="city" value="<?= e($f['city']) ?>"></div>
  <div class="col-12"><label class="form-label">Business address *</label><textarea class="form-control" name="address" rows="2" required><?= e($f['address']) ?></textarea></div>
  <div class="col-12"><label class="form-label">About your business</label><textarea class="form-control" name="description" rows="3" placeholder="Products, experience, where you source from…"><?= e($f['description']) ?></textarea></div>
  <div class="col-md-6"><label class="form-label">NID — front side *</label><input type="file" class="form-control" name="nid_front" accept="image/*,.pdf" required></div>
  <div class="col-md-6"><label class="form-label">NID — back side *</label><input type="file" class="form-control" name="nid_back" accept="image/*,.pdf" required></div>
  <div class="col-12"><label class="form-label">Trade licence <span class="text-muted">(optional)</span></label><input type="file" class="form-control" name="trade_license" accept="image/*,.pdf"></div>
  <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="agree" id="agree" value="1" required><label class="form-check-label small" for="agree">I confirm the information is correct and I accept the <a href="<?= url('page.php?slug=seller-guidelines') ?>" target="_blank">seller guidelines</a> and <a href="<?= url('page.php?slug=terms-conditions') ?>" target="_blank">terms</a>.</label></div></div>
  <div class="col-12"><button class="btn btn-primary px-4 py-2">Send request</button></div></form></div></div></div><?php endif; ?></div>
<?php store_footer();
