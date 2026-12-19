<?php
require __DIR__ . '/includes/bootstrap.php';
$raw = input('token'); $t = find_token($raw); $err = ''; $done = false;
if ($t && is_post()) {
    $pw = (string)($_POST['password'] ?? '');
    if ($e = strong_password($pw)) $err = $e;
    elseif ($pw !== ($_POST['password2'] ?? '')) $err = 'Passwords do not match.';
    else {
        update('users', ['password_hash' => password_hash($pw, PASSWORD_DEFAULT), 'password_reset_required' => 0], 'id = ?', [$t['user_id']]);
        update('password_tokens', ['used_at' => now()], 'id = ?', [$t['id']]);
        log_activity('password_set', $t['purpose'], (int)$t['user_id'], $t['role']);
        $done = true;
    }
}
$loginUrl = $t ? ($t['role'] === 'customer' ? 'login.php' : $t['role'] . '/login.php') : 'login.php';
$setup = $t && $t['purpose'] === 'setup';
store_header($setup ? 'Set your password' : 'Reset password');
?>
<div class="container"><div class="auth-card">
<?php if ($done): ?><div class="text-center"><div class="display-4 text-success"><i class="bi bi-check-circle-fill"></i></div><h1 class="h4"><?= $setup ? 'Your account is ready' : 'Password updated' ?></h1><p class="text-muted">You can now sign in with your new password.</p><a class="btn btn-primary" href="<?= url($loginUrl) ?>">Sign in</a></div>
<?php elseif (!$t): ?><div class="text-center"><div class="display-4 text-danger"><i class="bi bi-x-circle-fill"></i></div><h1 class="h4">This link is not valid</h1><p class="text-muted">It may have expired or been used already. Request a new one.</p><a class="btn btn-primary" href="<?= url('forgot-password.php') ?>">Request new link</a></div>
<?php else: ?><h1 class="h4 mb-1"><?= $setup ? 'Welcome aboard! Set your password' : 'Choose a new password' ?></h1><p class="text-muted mb-4">For <?= e($t['email']) ?></p>
<?php if ($err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="token" value="<?= e($raw) ?>">
  <div class="mb-3"><label class="form-label">New password</label><input type="password" class="form-control" name="password" minlength="8" required autofocus><div class="form-text">At least 8 characters with letters and numbers.</div></div>
  <div class="mb-3"><label class="form-label">Confirm password</label><input type="password" class="form-control" name="password2" required></div>
  <button class="btn btn-primary w-100 py-2"><?= $setup ? 'Activate my account' : 'Update password' ?></button></form><?php endif; ?>
</div></div>
<?php store_footer();
