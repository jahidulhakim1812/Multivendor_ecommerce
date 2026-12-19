<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_role('admin');
$v = one('SELECT v.*, u.email, u.name owner, u.phone uphone, u.last_login FROM vendors v JOIN users u ON u.id = v.user_id WHERE v.id = ?', [(int)($_GET['id'] ?? 0)]);
if (!$v) redirect('admin/vendors.php');
if (is_post()) {
    $act = $_POST['action'] ?? '';
    if ($act === 'save') {
        update('vendors', ['commission_rate' => max(0, min(60, (float)$_POST['commission_rate'])), 'is_verified' => !empty($_POST['is_verified']) ? 1 : 0, 'is_featured' => !empty($_POST['is_featured']) ? 1 : 0,
            'status' => ($_POST['status'] ?? '') === 'suspended' ? 'suspended' : 'active'], 'id = ?', [$v['id']]);
        log_activity('vendor_updated', $v['store_name'], (int)$admin['id'], 'admin');
        flash('success', 'Vendor updated. A new commission rate applies to future orders only.');
    } elseif ($act === 'resend') {
        [$sent, $link] = send_vendor_confirmation((int)$v['user_id']);
        $sent ? flash('success', 'Confirmation email sent to ' . e($v['email']) . '.') : flash('warning', 'Email could not be sent from this server. Share this link manually:<input class="form-control form-control-sm mt-2" readonly onclick="this.select()" value="' . e($link) . '">');
    }
    redirect('admin/vendor.php?id=' . $v['id']);
}
[$from, $to] = date_range();
$pnl = vendor_pnl((int)$v['id'], $from, $to); $bal = vendor_balance((int)$v['id']);
$prods = all('SELECT id, name, price, stock, status FROM products WHERE vendor_id = ? ORDER BY id DESC LIMIT 8', [$v['id']]);
panel_header('admin', $v['store_name'], 'vendors');
?>
<div class="row g-3 mb-3">
  <?= stat_card('Sales (delivered)', money($pnl['gross']), 'bi-bag-check', 'purple', e(d($from)) . ' – ' . e(d($to))) ?>
  <?= stat_card('Commission paid to platform', money($pnl['commission']), 'bi-percent', 'orange') ?>
  <?= stat_card('Vendor net profit / loss', '<span class="' . money_tone($pnl['net']) . '">' . money($pnl['net']) . '</span>', $pnl['net'] < 0 ? 'bi-graph-down-arrow' : 'bi-graph-up-arrow', $pnl['net'] < 0 ? 'red' : 'green', 'margin ' . $pnl['margin'] . '%') ?>
  <?= stat_card('Payout balance', money($bal['available']), 'bi-wallet2', 'blue', 'paid so far ' . money($bal['paid'])) ?></div>
<div class="row g-3"><div class="col-lg-5"><div class="card-box mb-3"><h5>Store settings</h5>
  <div class="d-flex gap-3 align-items-center mb-3"><?= vendor_avatar($v, 'vavatar-lg') ?><div><b><?= e($v['store_name']) ?></b><div class="small text-muted"><?= e($v['owner']) ?> · <?= e($v['email']) ?><br>Phone <?= e($v['uphone'] ?: '—') ?><br>Last sign-in <?= dt($v['last_login']) ?></div></div></div>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save">
    <label class="form-label">Commission rate (%)</label><input type="number" step="0.01" min="0" max="60" name="commission_rate" class="form-control mb-3" value="<?= e($v['commission_rate']) ?>">
    <label class="form-label">Account status</label><select name="status" class="form-select mb-3"><option value="active" <?= $v['status'] === 'active' ? 'selected' : '' ?>>Active</option><option value="suspended" <?= $v['status'] === 'suspended' ? 'selected' : '' ?>>Suspended (cannot sign in, products hidden)</option></select>
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_verified" id="iv" value="1" <?= $v['is_verified'] ? 'checked' : '' ?>><label class="form-check-label" for="iv">Verified seller badge</label></div>
    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_featured" id="if" value="1" <?= $v['is_featured'] ? 'checked' : '' ?>><label class="form-check-label" for="if">Featured on home page</label></div>
    <button class="btn btn-primary">Save changes</button> <a class="btn btn-outline-secondary" target="_blank" href="<?= url('store.php?slug=' . urlencode($v['slug'])) ?>">View store</a></form>
  <hr><form method="post" data-confirm="Email a new password-setup link to this vendor?"><?= csrf_field() ?><input type="hidden" name="action" value="resend"><button class="btn btn-sm btn-outline-primary"><i class="bi bi-envelope"></i> Resend confirmation / password link</button></form></div></div>
<div class="col-lg-7"><div class="card-box mb-3"><div class="d-flex justify-content-between flex-wrap gap-2"><h5>Profit &amp; loss</h5><form class="d-flex gap-2 no-print" method="get"><input type="hidden" name="id" value="<?= (int)$v['id'] ?>"><input type="date" name="from" value="<?= e($from) ?>" class="form-control form-control-sm"><input type="date" name="to" value="<?= e($to) ?>" class="form-control form-control-sm"><button class="btn btn-sm btn-primary">Go</button></form></div>
  <div class="pnl-row"><span>Revenue (delivered items)</span><b><?= e(money2($pnl['gross'])) ?></b></div><div class="pnl-row"><span>− Product cost</span><span><?= e(money2($pnl['cogs'])) ?></span></div><div class="pnl-row"><span>− Marketplace commission</span><span><?= e(money2($pnl['commission'])) ?></span></div><div class="pnl-row"><span>− Vendor expenses</span><span><?= e(money2($pnl['expenses'])) ?></span></div>
  <div class="pnl-row total"><span><?= $pnl['net'] < 0 ? 'Net loss' : 'Net profit' ?></span><span class="<?= money_tone($pnl['net']) ?>"><?= e(money2($pnl['net'])) ?></span></div></div>
  <div class="card-box"><div class="d-flex justify-content-between"><h5>Latest products</h5><a class="small" href="<?= url('admin/products.php?vendor=' . $v['id']) ?>">All products</a></div><table class="table tbl mb-0"><tbody><?php foreach ($prods as $p): ?><tr><td><a href="<?= url('admin/product.php?id=' . $p['id']) ?>"><?= e($p['name']) ?></a></td><td><?= e(money($p['price'])) ?></td><td><?= (int)$p['stock'] ?> in stock</td><td><?= badge($p['status']) ?></td></tr><?php endforeach; ?><?php if (!$prods): ?><tr><td class="text-muted">No products yet</td></tr><?php endif; ?></tbody></table></div></div></div>
<style>.vavatar-lg{width:64px;height:64px;font-size:28px}</style>
<?php panel_footer();
