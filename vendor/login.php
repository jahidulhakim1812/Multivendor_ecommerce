<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
if (current_user('vendor') && current_vendor()) redirect('vendor/index.php');
$err = '';
if (is_post()) { [$ok, $err] = attempt_login('vendor', $_POST['email'] ?? '', $_POST['password'] ?? ''); if ($ok) redirect('vendor/index.php'); }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Seller login — <?= e(site_name()) ?></title>
<link rel="icon" type="image/png" href="<?= e(upload_url(setting('site_logo', 'mimshop-logo.png'))) ?>"><link rel="stylesheet" href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>"><link rel="stylesheet" href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>"><link rel="stylesheet" href="<?= asset('css/panel.css') ?>?v=7"></head>
<body class="panel theme-vendor"><div class="auth-wrap"><div class="auth-box">
  <div class="d-flex align-items-center gap-2 mb-4"><?= site_brand_mark() ?><?php if (!setting('site_logo')): ?><div><b class="fs-5 d-block lh-1"><?= e(site_name()) ?></b><small class="text-muted">Seller / Vendor panel</small></div><?php else: ?><small class="text-muted">Seller / Vendor panel</small><?php endif; ?></div>
  <?= render_flash() ?><?php if ($err): ?><div class="alert alert-danger py-2"><?= $err ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autofocus></div>
  <div class="mb-2"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
  <div class="text-end mb-3"><a class="small" href="<?= url('forgot-password.php') ?>">Forgot password?</a></div><button class="btn btn-primary w-100 py-2">Sign in</button></form>
  <hr><div class="text-center small">Want to sell here? <a href="<?= url('become-seller.php') ?>" class="fw-semibold">Request to join</a><br><a href="<?= url('application-status.php') ?>" class="text-muted">Check application status</a></div></div></div></body></html>
