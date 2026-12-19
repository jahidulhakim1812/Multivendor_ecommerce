<?php
require __DIR__ . '/includes/bootstrap.php';
$sent = false;
if (is_post()) {
    $em = strtolower(trim($_POST['email'] ?? ''));
    if (!throttle_blocked('fp:' . $em)) {
        insert('login_attempts', ['ip' => ip(), 'ident' => 'fp:' . $em]);
        $u = valid_email($em) ? one("SELECT * FROM users WHERE email = ? AND status = 'active'", [$em]) : null;
        if ($u) { $tok = create_token((int)$u['id'], 'reset', 2); send_mail($u['email'], 'Reset your password', email_html('Reset your password', '<p>Hi ' . e($u['name']) . ', we received a request to reset your password. This link works for 2 hours. If you did not ask for this, you can ignore this email.</p>', 'Choose a new password', abs_url('reset-password.php?token=' . $tok))); }
    }
    $sent = true; // same answer whether or not the account exists
}
store_header('Forgot password');
?>
<div class="container"><div class="auth-card"><h1 class="h4 mb-1">Forgot your password?</h1><p class="text-muted mb-4">Enter your email and we will send you a reset link.</p>
<?php if ($sent): ?><div class="alert alert-success">If an account exists for that email, a reset link is on its way. Check your inbox (and spam folder).</div><?php endif; ?>
<form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required autofocus></div><button class="btn btn-primary w-100 py-2">Send reset link</button></form>
<div class="text-center small mt-3"><a href="<?= url('login.php') ?>">Back to sign in</a></div></div></div>
<?php store_footer();
