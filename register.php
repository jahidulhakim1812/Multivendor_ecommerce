<?php
require __DIR__ . '/includes/bootstrap.php';
if (current_user('customer')) redirect('customer/account.php');
$errors = []; $f = ['name' => '', 'email' => '', 'phone' => ''];
$next = input('next');
if (is_post()) {
    foreach ($f as $k => $_) $f[$k] = trim((string)($_POST[$k] ?? ''));
    $f['email'] = strtolower($f['email']); $pw = (string)($_POST['password'] ?? '');
    if ($f['name'] === '') $errors[] = 'Enter your name.';
    if (!valid_email($f['email'])) $errors[] = 'Enter a valid email address.';
    elseif (val('SELECT id FROM users WHERE email = ?', [$f['email']])) $errors[] = 'An account with this email already exists. Try signing in.';
    if ($f['phone'] !== '' && !valid_phone($f['phone'])) $errors[] = 'Enter a valid phone number.';
    if ($e = strong_password($pw)) $errors[] = $e;
    if ($pw !== ($_POST['password2'] ?? '')) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        $id = insert('users', ['role' => 'customer', 'name' => $f['name'], 'email' => $f['email'], 'phone' => $f['phone'] ?: null, 'password_hash' => password_hash($pw, PASSWORD_DEFAULT)]);
        login_session('customer', $id);
        send_mail($f['email'], 'Welcome to ' . site_name(), email_html('Welcome, ' . explode(' ', $f['name'])[0] . '!', '<p>Your account is ready. Start exploring thousands of products from verified sellers.</p>', 'Start shopping', abs_url('')));
        flash('success', 'Account created. Welcome!');
        $n = ($next !== '' && $next[0] !== '/' && strpos($next, ':') === false) ? $next : 'customer/account.php';
        redirect($n);
    }
}
store_header('Create account');
?>
<div class="container"><div class="auth-card"><h1 class="h4 mb-1">Create your account</h1><p class="text-muted mb-4">Shop faster and track every order.</p>
<?php if ($errors): ?><div class="alert alert-danger py-2"><ul class="mb-0 ps-3"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
  <div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name" value="<?= e($f['name']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= e($f['email']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Phone <span class="text-muted">(optional)</span></label><input class="form-control" name="phone" value="<?= e($f['phone']) ?>"></div>
  <div class="row"><div class="col-6 mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" minlength="8" required></div><div class="col-6 mb-3"><label class="form-label">Confirm</label><input type="password" class="form-control" name="password2" required></div></div>
  <button class="btn btn-primary w-100 py-2">Create account</button></form>
<hr><div class="text-center small">Already registered? <a class="fw-semibold" href="<?= url('login.php') ?>">Sign in</a></div></div></div>
<?php store_footer();
