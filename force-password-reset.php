<?php
require __DIR__ . '/includes/bootstrap.php';

$userId = (int)($_SESSION['password_reset_user'] ?? 0);
$role = (string)($_SESSION['password_reset_role'] ?? '');
$roles = ['admin', 'vendor', 'customer'];
$u = in_array($role, $roles, true) && $userId
    ? one("SELECT * FROM users WHERE id = ? AND role = ? AND status = 'active' AND password_reset_required = 1", [$userId, $role])
    : null;

if (!$u) {
    unset($_SESSION['password_reset_user'], $_SESSION['password_reset_role'], $_SESSION['password_reset_next']);
    redirect('login.php');
}

$err = '';
if (is_post()) {
    if (($_POST['action'] ?? '') === 'logout') {
        unset($_SESSION['password_reset_user'], $_SESSION['password_reset_role'], $_SESSION['password_reset_next'], $_SESSION['uid']);
        session_regenerate_id(true);
        redirect('index.php');
    }

    $pw = (string)($_POST['password'] ?? '');
    if ($e = strong_password($pw)) $err = $e;
    elseif ($pw !== ($_POST['password2'] ?? '')) $err = 'Passwords do not match.';
    elseif (password_verify($pw, $u['password_hash'])) $err = 'Choose a password different from your current password.';
    else {
        update('users', ['password_hash' => password_hash($pw, PASSWORD_DEFAULT), 'password_reset_required' => 0, 'last_login' => now()], 'id = ? AND password_reset_required = 1', [$userId]);
        log_activity('password_reset', 'Required password change completed', $userId, $role);
        $next = (string)($_SESSION['password_reset_next'] ?? '');
        login_session($role, $userId);
        flash('success', 'Your password has been updated.');
        $target = $role === 'admin' ? 'admin/index.php' : ($role === 'vendor' ? 'vendor/index.php' : ($next !== '' ? $next : 'customer/account.php'));
        redirect($target);
    }
}

$title = $role === 'admin' ? 'Super Admin' : ($role === 'vendor' ? 'Seller' : 'Customer');
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Update password — <?= e(site_name()) ?></title>
<link rel="icon" type="image/png" href="<?= e(upload_url(setting('site_logo', 'mimshop-logo.png'))) ?>?v=2">
<link rel="stylesheet" href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>">
<link rel="stylesheet" href="<?= asset('css/panel.css') ?>?v=8">
</head><body class="panel"><div class="auth-wrap"><div class="auth-box">
  <div class="d-flex align-items-center gap-2 mb-4"><?= site_brand_mark() ?><div><b class="fs-5 d-block lh-1"><?= e(site_name()) ?></b><small class="text-muted"><?= e($title) ?> account security</small></div></div>
  <h1 class="h4">Choose a new password</h1>
  <p class="text-muted">For your security, update your password before continuing. Signed in as <?= e($u['email']) ?>.</p>
  <?php if ($err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">New password</label><input type="password" class="form-control" name="password" minlength="8" required autofocus><div class="form-text">At least 8 characters, including letters and numbers.</div></div>
    <div class="mb-3"><label class="form-label">Confirm new password</label><input type="password" class="form-control" name="password2" required></div>
    <button class="btn btn-primary w-100 py-2">Update password and continue</button>
  </form>
  <form method="post" class="text-center mt-3"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button type="submit" class="btn btn-link btn-sm">Sign out</button></form>
  <div class="text-center small"><a href="<?= url('forgot-password.php') ?>">Forgot your current password?</a></div>
</div></div></body></html>
