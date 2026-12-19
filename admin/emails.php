<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
if (isset($_GET['view'])) { $m = one('SELECT * FROM email_log WHERE id = ?', [(int)$_GET['view']]); if ($m) { echo '<div style="font:13px sans-serif;padding:8px 14px;background:#f3f0fa"><b>To:</b> ' . e($m['to_email']) . ' &nbsp; <b>Subject:</b> ' . e($m['subject']) . ' &nbsp; <b>Status:</b> ' . e($m['status']) . ($m['error'] ? ' — ' . e($m['error']) : '') . '</div>' . $m['body']; } exit; }
$per = 25; $total = (int)val('SELECT COUNT(*) FROM email_log');
$rows = all("SELECT id, to_email, subject, status, error, created_at FROM email_log ORDER BY id DESC LIMIT $per OFFSET " . ((page_no() - 1) * $per));
panel_header('admin', 'Email log', 'emails');
?>
<div class="alert alert-info small">Every email the system sends (seller confirmations, order updates, resets) is recorded here. If a message shows <b>failed</b>, configure SMTP in <a href="<?= url('admin/settings.php') ?>">Settings</a> — on a local XAMPP server PHP mail() usually cannot deliver.</div>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>When</th><th>To</th><th>Subject</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td class="text-nowrap"><?= dt($r['created_at'], 'd M, h:i A') ?></td><td><?= e($r['to_email']) ?></td><td><?= e($r['subject']) ?><?php if ($r['error']): ?><div class="small text-danger"><?= e($r['error']) ?></div><?php endif; ?></td><td><?= badge($r['status']) ?></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" target="_blank" href="?view=<?= $r['id'] ?>">Preview</a></td></tr><?php endforeach; ?><?php if (!$rows): ?><tr><td colspan="5" class="empty">No emails yet</td></tr><?php endif; ?></tbody></table></div></div><?= pager($total, $per) ?>
<?php panel_footer();
