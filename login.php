<?php
require __DIR__ . '/includes/bootstrap.php';
function safe_next(string $n): string { return ($n !== '' && $n[0] !== '/' && !preg_match('#^[a-z]+:#i', $n) && strpos($n, '//') === false) ? $n : (strpos($n, BASE . '/') === 0 ? substr($n, strlen(BASE) + 1) : 'customer/account.php'); }
$next = safe_next(input('next'));
if (current_user('customer')) redirect($next);
$err = '';
if (is_post()) {
    [$ok, $err] = attempt_login('customer', $_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($ok) redirect($next);
}
store_header('Sign in');
?>
<div class="container"><div class="auth-card"><h1 class="h4 mb-1">Welcome back</h1><p class="text-muted mb-4">Sign in to track orders and manage your wishlist.</p>
<?php if ($err): ?><div class="alert alert-danger py-2"><?= $err ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
  <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autofocus></div>
  <div class="mb-2"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
  <div class="text-end mb-3"><a class="small" href="<?= url('forgot-password.php') ?>">Forgot password?</a></div>
  <button class="btn btn-primary w-100 py-2">Sign in</button></form>
<hr><div class="text-center small">New here? <a href="<?= url('register.php?next=' . urlencode($next)) ?>" class="fw-semibold">Create an account</a></div>
<div class="text-center small mt-2 text-muted">Selling on <?= e(site_name()) ?>? <a href="<?= url('vendor/login.php') ?>">Seller login</a></div></div></div>
<?php store_footer();
