<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_role('admin');
$a = one('SELECT * FROM vendor_applications WHERE id = ?', [(int)($_GET['id'] ?? 0)]);
if (!$a) redirect('admin/applications.php');
if (is_post()) {
    $act = $_POST['action'] ?? '';
    if ($act === 'approve') {
        $rate = max(0, min(60, (float)($_POST['rate'] ?? setting('default_commission', 10))));
        [$ok, $msg, $res] = approve_application((int)$a['id'], (int)$admin['id'], $rate, trim($_POST['note'] ?? ''));
        if (!$ok) flash('error', e($msg));
        elseif ($res['sent']) flash('success', 'Approved! A confirmation email with the password-setup link was sent to <b>' . e($a['email']) . '</b>.');
        else flash('warning', 'Approved, but the email could not be sent (mail is not configured on this server). Copy this setup link and send it to the vendor yourself: <br><input class="form-control form-control-sm mt-2" readonly onclick="this.select()" value="' . e($res['link']) . '">');
    } elseif ($act === 'reject') {
        reject_application((int)$a['id'], (int)$admin['id'], trim($_POST['reason'] ?? '')) ? flash('success', 'Application rejected and the applicant was notified.') : flash('error', 'This application is no longer pending.');
    }
    redirect('admin/application.php?id=' . $a['id']);
}
$vendor = $a['status'] === 'approved' ? one('SELECT v.id FROM vendors v WHERE v.application_id = ?', [$a['id']]) : null;
panel_header('admin', 'Application ' . $a['ref'], 'applications');
function doc_link($f, $label) { if (!$f) return '<span class="text-muted">' . e($label) . ': not provided</span>'; $u = url('admin/document.php?f=' . urlencode($f)); $pdf = substr($f, -4) === '.pdf';
    return '<div class="mb-3"><div class="small text-muted mb-1">' . e($label) . '</div>' . ($pdf ? '<a class="btn btn-outline-primary btn-sm" target="_blank" href="' . e($u) . '"><i class="bi bi-file-earmark-pdf"></i> Open PDF</a>' : '<a href="' . e($u) . '" target="_blank"><img src="' . e($u) . '" alt="' . e($label) . '" class="img-fluid rounded border" style="max-height:200px"></a>') . '</div>'; }
?>
<div class="row g-3"><div class="col-lg-7"><div class="card-box"><div class="d-flex justify-content-between"><h5><?= e($a['store_name']) ?></h5><?= badge($a['status']) ?></div>
  <dl class="row mb-0 small"><dt class="col-sm-4">Owner</dt><dd class="col-sm-8"><?= e($a['owner_name']) ?></dd><dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= e($a['email']) ?></dd><dt class="col-sm-4">Phone</dt><dd class="col-sm-8"><?= e($a['phone']) ?></dd>
  <dt class="col-sm-4">Address</dt><dd class="col-sm-8"><?= nl2br(e($a['address'])) ?> <?= e($a['city']) ?></dd><dt class="col-sm-4">Will sell</dt><dd class="col-sm-8"><?= e($a['category_interest'] ?: '—') ?></dd><dt class="col-sm-4">About</dt><dd class="col-sm-8"><?= nl2br(e($a['description'] ?: '—')) ?></dd>
  <dt class="col-sm-4">Applied</dt><dd class="col-sm-8"><?= dt($a['created_at']) ?></dd><?php if ($a['reviewed_at']): ?><dt class="col-sm-4">Reviewed</dt><dd class="col-sm-8"><?= dt($a['reviewed_at']) ?></dd><?php endif; ?><?php if ($a['admin_note']): ?><dt class="col-sm-4">Admin note</dt><dd class="col-sm-8"><?= e($a['admin_note']) ?></dd><?php endif; ?></dl></div>
  <div class="card-box mt-3"><h5>Identity documents <small class="text-muted fw-normal">(private — visible only to you)</small></h5><div class="row"><div class="col-md-6"><?= doc_link($a['nid_front'], 'NID front') ?></div><div class="col-md-6"><?= doc_link($a['nid_back'], 'NID back') ?></div><div class="col-12"><?= doc_link($a['trade_license'], 'Trade licence') ?></div></div></div></div>
<div class="col-lg-5"><?php if ($a['status'] === 'pending'): ?>
  <div class="card-box mb-3"><h5><i class="bi bi-check-circle text-success"></i> Approve &amp; send confirmation email</h5><p class="small text-muted">Creates the vendor account and store, then emails <b><?= e($a['email']) ?></b> a confirmation with a link to set their password.</p>
    <form method="post" data-confirm="Approve this seller and send the confirmation email?"><?= csrf_field() ?><input type="hidden" name="action" value="approve">
      <label class="form-label">Commission rate (%)</label><input type="number" step="0.01" min="0" max="60" name="rate" class="form-control mb-3" value="<?= e(setting('default_commission', 10)) ?>">
      <label class="form-label">Note to vendor <span class="text-muted">(optional)</span></label><input name="note" class="form-control mb-3" maxlength="200"><button class="btn btn-success w-100">Approve &amp; email vendor</button></form></div>
  <div class="card-box"><h5><i class="bi bi-x-circle text-danger"></i> Reject</h5><form method="post" data-confirm="Reject this application?"><?= csrf_field() ?><input type="hidden" name="action" value="reject"><label class="form-label">Reason (sent to applicant)</label><textarea name="reason" class="form-control mb-3" rows="2" maxlength="250"></textarea><button class="btn btn-outline-danger w-100">Reject application</button></form></div>
<?php elseif ($a['status'] === 'approved'): ?><div class="card-box"><div class="text-success fs-5 mb-2"><i class="bi bi-check-circle-fill"></i> Approved</div><p class="small text-muted">The vendor account exists. If they lost the email, open the vendor and resend the confirmation.</p><?php if ($vendor): ?><a class="btn btn-primary" href="<?= url('admin/vendor.php?id=' . $vendor['id']) ?>">Open vendor</a><?php endif; ?></div>
<?php else: ?><div class="card-box"><div class="text-danger fs-5"><i class="bi bi-x-circle-fill"></i> Rejected</div></div><?php endif; ?></div></div>
<?php panel_footer();
