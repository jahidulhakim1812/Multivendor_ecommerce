<?php
require __DIR__ . '/includes/bootstrap.php';

function safe_next(string $n): string {
    return ($n !== '' && $n[0] !== '/' && !preg_match('#^[a-z]+:#i', $n) && strpos($n, '//') === false)
        ? $n
        : (strpos($n, BASE . '/') === 0 ? substr($n, strlen(BASE) + 1) : 'customer/account.php');
}

$next = safe_next(input('next'));
if (current_user('admin')) redirect('admin/index.php');
if (current_user('vendor') && current_vendor()) redirect('vendor/index.php');
if (current_user('customer')) redirect($next);

$err = '';
if (is_post()) {
    [$ok, $err, $role] = attempt_login_any_role($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($ok) {
        if (!empty($_SESSION['password_reset_user'])) {
            if ($role === 'customer') $_SESSION['password_reset_next'] = $next;
            redirect('force-password-reset.php');
        }
        $destination = $role === 'admin' ? 'admin/index.php' : ($role === 'vendor' ? 'vendor/index.php' : $next);
        redirect($destination);
    }
}

store_header('Sign in');
?>
<div class="container"><div class="auth-card">
  <h1 class="h4 mb-1">Sign in to <?= e(site_name()) ?></h1>
  <p class="text-muted mb-4">Use your account email and password. Customer, seller, and admin accounts are recognized automatically.</p>
  <?php if ($err): ?><div class="alert alert-danger py-2"><?= $err ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autofocus autocomplete="username"></div>
    <div class="mb-2"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required autocomplete="current-password"></div>
    <div class="text-end mb-3"><a class="small" href="<?= url('forgot-password.php') ?>">Forgot password?</a></div>
    <button class="btn btn-primary w-100 py-2">Sign in</button>
  </form>
  <hr><div class="text-center small">New to <?= e(site_name()) ?>? <a href="<?= url('register.php?role=customer') ?>" class="fw-semibold">Create a customer account</a> or <a href="<?= url('register.php?role=vendor') ?>" class="fw-semibold">apply as a seller</a></div>
</div></div>
<?php store_footer();
