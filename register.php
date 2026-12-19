<?php
require __DIR__ . '/includes/bootstrap.php';
if (current_user('customer')) redirect('customer/account.php');

$role = ($_GET['role'] ?? $_POST['role'] ?? '') === 'vendor' ? 'vendor' : 'customer';
$next = input('next');
$errors = [];
$customer = ['name' => '', 'email' => '', 'phone' => ''];
$vendor = ['owner_name' => '', 'email' => '', 'phone' => '', 'store_name' => '', 'category_interest' => '', 'address' => '', 'city' => '', 'description' => ''];
$vendorDone = null;

if (is_post()) {
    $role = ($_POST['role'] ?? '') === 'vendor' ? 'vendor' : 'customer';
    if ($role === 'customer') {
        foreach ($customer as $k => $_) $customer[$k] = trim((string)($_POST[$k] ?? ''));
        $customer['email'] = strtolower($customer['email']);
        $pw = (string)($_POST['password'] ?? '');
        if ($customer['name'] === '') $errors[] = 'Enter your name.';
        if (!valid_email($customer['email'])) $errors[] = 'Enter a valid email address.';
        elseif (val('SELECT id FROM users WHERE email = ?', [$customer['email']])) $errors[] = 'An account with this email already exists. Try signing in.';
        if ($customer['phone'] !== '' && !valid_phone($customer['phone'])) $errors[] = 'Enter a valid phone number.';
        if ($e = strong_password($pw)) $errors[] = $e;
        if ($pw !== ($_POST['password2'] ?? '')) $errors[] = 'Passwords do not match.';
        if (!$errors) {
            $id = insert('users', ['role' => 'customer', 'name' => $customer['name'], 'email' => $customer['email'], 'phone' => $customer['phone'] ?: null, 'password_hash' => password_hash($pw, PASSWORD_DEFAULT)]);
            login_session('customer', $id);
            send_mail($customer['email'], 'Welcome to ' . site_name(), email_html('Welcome, ' . explode(' ', $customer['name'])[0] . '!', '<p>Your account is ready. Start exploring thousands of products from verified sellers.</p>', 'Start shopping', abs_url('')));
            flash('success', 'Account created. Welcome!');
            $n = ($next !== '' && $next[0] !== '/' && strpos($next, ':') === false) ? $next : 'customer/account.php';
            redirect($n);
        }
    } else {
        if (setting('vendor_registration', '1') !== '1') $errors[] = 'Seller registration is currently closed.';
        foreach ($vendor as $k => $_) $vendor[$k] = trim((string)($_POST[$k] ?? ''));
        $vendor['email'] = strtolower($vendor['email']);
        if ($vendor['owner_name'] === '') $errors[] = 'Enter the owner name.';
        if (!valid_email($vendor['email'])) $errors[] = 'Enter a valid email address.';
        elseif (val('SELECT id FROM users WHERE email = ?', [$vendor['email']])) $errors[] = 'This email already has an account. Sign in or use another email.';
        elseif (val("SELECT id FROM vendor_applications WHERE email = ? AND status = 'pending'", [$vendor['email']])) $errors[] = 'You already have a pending seller application.';
        if (!valid_phone($vendor['phone'])) $errors[] = 'Enter a valid phone number.';
        if (mb_strlen($vendor['store_name']) < 3) $errors[] = 'Enter your store name (at least 3 characters).';
        if (mb_strlen($vendor['address']) < 6) $errors[] = 'Enter your business address.';
        if (empty($_POST['agree'])) $errors[] = 'Please accept the seller terms.';

        $docs = [];
        if (!$errors) {
            try {
                foreach (['nid_front', 'nid_back', 'trade_license'] as $k) $docs[$k] = save_private_doc($_FILES[$k] ?? ['error' => UPLOAD_ERR_NO_FILE]);
            } catch (RuntimeException $ex) { $errors[] = $ex->getMessage(); }
            if (!$errors && (!$docs['nid_front'] || !$docs['nid_back'])) $errors[] = 'Upload both the front and back of your National ID card.';
        }
        if (!$errors) {
            $ref = 'APP-' . strtoupper(bin2hex(random_bytes(3)));
            $id = insert('vendor_applications', $vendor + ['ref' => $ref, 'nid_front' => $docs['nid_front'], 'nid_back' => $docs['nid_back'], 'trade_license' => $docs['trade_license'] ?? null]);
            send_mail($vendor['email'], 'We received your seller application (' . $ref . ')', email_html('Application received', '<p>Hi ' . e($vendor['owner_name']) . ', thanks for applying to sell on ' . e(site_name()) . '. Your reference number is <b>' . e($ref) . '</b>.</p>', 'Check application status', abs_url('application-status.php?ref=' . $ref)));
            foreach (all("SELECT email FROM users WHERE role = 'admin' AND status = 'active'") as $ad)
                send_mail($ad['email'], 'New seller application: ' . $vendor['store_name'], email_html('New seller application', '<p><b>' . e($vendor['store_name']) . '</b> (' . e($vendor['owner_name']) . ') has asked to join the marketplace.</p>', 'Review application', abs_url('admin/application.php?id=' . $id)));
            $vendorDone = $ref;
        }
    }
}

store_header('Create account');
?>
<div class="container py-4">
  <div class="auth-card" style="max-width:760px">
    <h1 class="h4 mb-1">Join <?= e(site_name()) ?></h1>
    <p class="text-muted mb-3">Create a customer account or apply to open your own store.</p>
    <ul class="nav nav-pills nav-fill gap-2 mb-4 p-1 border rounded-3">
      <li class="nav-item"><a class="nav-link <?= $role === 'customer' ? 'active' : '' ?>" href="<?= url('register.php?role=customer') ?>"><i class="bi bi-person me-1"></i> Customer</a></li>
      <li class="nav-item"><a class="nav-link <?= $role === 'vendor' ? 'active' : '' ?>" href="<?= url('register.php?role=vendor') ?>"><i class="bi bi-shop me-1"></i> Seller / Vendor</a></li>
    </ul>
    <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?php if ($vendorDone): ?>
      <div class="text-center py-3"><div class="display-5 text-success"><i class="bi bi-send-check-fill"></i></div><h2 class="h4">Application sent</h2><p class="text-muted">Reference: <b><?= e($vendorDone) ?></b></p><a class="btn btn-primary" href="<?= url('application-status.php?ref=' . $vendorDone) ?>">Check status</a></div>
    <?php elseif ($role === 'customer'): ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="role" value="customer"><input type="hidden" name="next" value="<?= e($next) ?>">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" name="name" value="<?= e($customer['name']) ?>" required></div>
          <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= e($customer['email']) ?>" required></div>
          <div class="col-12"><label class="form-label">Phone <span class="text-muted">(optional)</span></label><input class="form-control" name="phone" value="<?= e($customer['phone']) ?>"></div>
          <div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" name="password" minlength="8" required></div>
          <div class="col-md-6"><label class="form-label">Confirm password</label><input type="password" class="form-control" name="password2" required></div>
        </div>
        <button class="btn btn-primary w-100 py-2 mt-3">Create customer account</button>
      </form>
      <div class="text-center small mt-3">Already registered? <a class="fw-semibold" href="<?= url('login.php?next=' . urlencode($next)) ?>">Sign in</a></div>
    <?php elseif (setting('vendor_registration', '1') !== '1'): ?>
      <div class="box empty"><i class="bi bi-door-closed"></i><h4>Seller registration is closed</h4><p>We are not accepting new sellers right now.</p></div>
    <?php else: ?>
      <form method="post" enctype="multipart/form-data" class="row g-3"><?= csrf_field() ?><input type="hidden" name="role" value="vendor">
        <div class="col-md-6"><label class="form-label">Owner full name *</label><input class="form-control" name="owner_name" value="<?= e($vendor['owner_name']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Store / business name *</label><input class="form-control" name="store_name" value="<?= e($vendor['store_name']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Email *</label><input type="email" class="form-control" name="email" value="<?= e($vendor['email']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Phone *</label><input class="form-control" name="phone" value="<?= e($vendor['phone']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">What will you sell?</label><input class="form-control" name="category_interest" value="<?= e($vendor['category_interest']) ?>"></div>
        <div class="col-md-6"><label class="form-label">City</label><input class="form-control" name="city" value="<?= e($vendor['city']) ?>"></div>
        <div class="col-12"><label class="form-label">Business address *</label><textarea class="form-control" name="address" rows="2" required><?= e($vendor['address']) ?></textarea></div>
        <div class="col-12"><label class="form-label">About your business</label><textarea class="form-control" name="description" rows="3"><?= e($vendor['description']) ?></textarea></div>
        <div class="col-md-6"><label class="form-label">NID — front side *</label><input type="file" class="form-control" name="nid_front" accept="image/*,.pdf" required></div>
        <div class="col-md-6"><label class="form-label">NID — back side *</label><input type="file" class="form-control" name="nid_back" accept="image/*,.pdf" required></div>
        <div class="col-12"><label class="form-label">Trade licence <span class="text-muted">(optional)</span></label><input type="file" class="form-control" name="trade_license" accept="image/*,.pdf"></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="agree" id="agree" value="1" required><label class="form-check-label small" for="agree">I confirm the information is correct and accept the seller guidelines and terms.</label></div></div>
        <div class="col-12"><button class="btn btn-primary w-100 py-2">Apply for a vendor account</button></div>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php store_footer();
