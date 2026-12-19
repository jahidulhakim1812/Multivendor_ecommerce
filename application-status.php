<?php
require __DIR__ . '/includes/bootstrap.php';
$ref = strtoupper(input('ref')); $em = strtolower(input('email')); $app = null; $err = '';
if ($ref !== '') {
    $app = one('SELECT * FROM vendor_applications WHERE ref = ?', [$ref]);
    if ($app && $em !== '' && strtolower($app['email']) !== $em) $app = null;
    if (!$app) $err = 'No application found with that reference number.';
}
store_header('Application status');
?>
<div class="container"><div class="auth-card" style="max-width:560px"><h1 class="h4 mb-1">Seller application status</h1><p class="text-muted mb-4">Enter the reference number from your confirmation email.</p>
<form class="d-flex gap-2 mb-3"><input class="form-control" name="ref" placeholder="APP-XXXXXX" value="<?= e($ref) ?>" required><button class="btn btn-primary">Check</button></form>
<?php if ($err): ?><div class="alert alert-warning py-2"><?= e($err) ?></div><?php endif; ?>
<?php if ($app): ?><div class="border rounded-3 p-3"><div class="d-flex justify-content-between"><b><?= e($app['store_name']) ?></b><?= badge($app['status']) ?></div><div class="small text-muted">Submitted <?= dt($app['created_at']) ?></div>
  <?php if ($app['status'] === 'pending'): ?><p class="mt-3 mb-0">Your request is waiting for the super admin to review it. You will receive an email as soon as there is a decision.</p>
  <?php elseif ($app['status'] === 'approved'): ?><p class="mt-3 mb-2">Approved! A confirmation email with your password-setup link was sent to <?= e($app['email']) ?>.</p><a class="btn btn-primary btn-sm" href="<?= url('vendor/login.php') ?>">Go to seller login</a>
  <?php else: ?><p class="mt-3 mb-0">Unfortunately your application was not approved.<?= $app['admin_note'] ? ' Reason: ' . e($app['admin_note']) : '' ?></p><?php endif; ?></div><?php endif; ?></div></div>
<?php store_footer();
