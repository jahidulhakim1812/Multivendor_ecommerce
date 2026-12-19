<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('vendor'); $v = current_vendor(); $vid = (int)$v['id'];
$today = date('Y-m-d'); $m1 = date('Y-m-01');
$pnl = vendor_pnl($vid, $m1, $today); $bal = vendor_balance($vid);
$counts = array_column(all('SELECT status, COUNT(*) n FROM order_items WHERE vendor_id = ? GROUP BY status', [$vid]), 'n', 'status');
$prod = one("SELECT COUNT(*) total, SUM(status = 'active') active, SUM(status = 'pending') pending, SUM(status = 'active' AND stock <= 5) low FROM products WHERE vendor_id = ?", [$vid]);
[$labels, $rev, $profit] = vendor_daily($vid, date('Y-m-d', strtotime('-29 days')), $today);
$recent = all('SELECT oi.*, o.order_no, o.name cname, o.created_at odate FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE oi.vendor_id = ? ORDER BY oi.id DESC LIMIT 6', [$vid]);
$top = all("SELECT name, SUM(qty) q, SUM(price*qty) s FROM order_items WHERE vendor_id = ? AND status NOT IN ('cancelled','returned') GROUP BY product_id, name ORDER BY q DESC LIMIT 5", [$vid]);
panel_header('vendor', 'Dashboard', 'index');
?>
<div class="row g-3 mb-3">
  <?= stat_card('Sales this month', money($pnl['gross']), 'bi-bag-check', 'purple', num($pnl['orders']) . ' delivered orders') ?>
  <?= stat_card('Net profit / loss (month)', '<span class="' . money_tone($pnl['net']) . '">' . money($pnl['net']) . '</span>', $pnl['net'] < 0 ? 'bi-graph-down-arrow' : 'bi-graph-up-arrow', $pnl['net'] < 0 ? 'red' : 'green', 'margin ' . $pnl['margin'] . '%') ?>
  <?= stat_card('Available to withdraw', money($bal['available']), 'bi-wallet2', 'blue', 'in progress ' . money($pnl['pending'])) ?>
  <?= stat_card('New orders to confirm', num($counts['pending'] ?? 0), 'bi-bell', 'orange', num($counts['shipped'] ?? 0) . ' on the way') ?></div>
<?php if (($prod['pending'] ?? 0) > 0): ?><div class="alert alert-info py-2"><i class="bi bi-hourglass-split"></i> <?= (int)$prod['pending'] ?> product(s) are waiting for admin approval.</div><?php endif; ?>
<?php if (($prod['low'] ?? 0) > 0): ?><div class="alert alert-warning py-2"><i class="bi bi-exclamation-triangle"></i> <?= (int)$prod['low'] ?> active product(s) are running low on stock. <a href="<?= url('vendor/products.php?stock=low') ?>">Review</a></div><?php endif; ?>
<div class="row g-3 mb-3"><div class="col-lg-8"><div class="card-box"><h5>Last 30 days — revenue &amp; profit</h5><div class="chart-box"><canvas id="c1"></canvas></div></div></div>
  <div class="col-lg-4"><div class="card-box h-100"><h5>This month at a glance</h5><div class="pnl-row"><span>Revenue</span><b><?= e(money($pnl['gross'])) ?></b></div><div class="pnl-row"><span>Product cost</span><span>-<?= e(money($pnl['cogs'])) ?></span></div><div class="pnl-row"><span>Commission</span><span>-<?= e(money($pnl['commission'])) ?></span></div><div class="pnl-row"><span>Expenses</span><span>-<?= e(money($pnl['expenses'])) ?></span></div><div class="pnl-row total"><span><?= $pnl['net'] < 0 ? 'Loss' : 'Profit' ?></span><span class="<?= money_tone($pnl['net']) ?>"><?= e(money($pnl['net'])) ?></span></div><a href="<?= url('vendor/finance.php') ?>" class="btn btn-outline-primary btn-sm mt-3 w-100">Full profit &amp; loss report</a></div></div></div>
<div class="row g-3"><div class="col-lg-7"><div class="card-box"><div class="d-flex justify-content-between"><h5>Recent order items</h5><a class="small" href="<?= url('vendor/orders.php') ?>">All orders</a></div><div class="table-responsive"><table class="table tbl align-middle mb-0"><tbody><?php foreach ($recent as $i): ?><tr><td><a class="fw-semibold" href="<?= url('vendor/order.php?id=' . $i['order_id']) ?>"><?= e($i['order_no']) ?></a><div class="small text-muted"><?= e($i['cname']) ?></div></td><td><?= e($i['name']) ?> × <?= (int)$i['qty'] ?></td><td><?= badge($i['status']) ?></td><td class="text-end"><?= e(money($i['price'] * $i['qty'])) ?></td></tr><?php endforeach; ?><?php if (!$recent): ?><tr><td class="empty">No orders yet — add products to start selling.</td></tr><?php endif; ?></tbody></table></div></div></div>
<div class="col-lg-5"><div class="card-box"><h5>Best sellers</h5><?php foreach ($top as $t): ?><div class="d-flex justify-content-between py-2 border-bottom"><span><?= e($t['name']) ?></span><span class="text-muted"><?= (int)$t['q'] ?> sold · <b class="text-dark"><?= e(money($t['s'])) ?></b></span></div><?php endforeach; ?><?php if (!$top): ?><div class="text-muted">Nothing sold yet.</div><?php endif; ?></div></div></div>
<script>msChart('c1','line',<?= json_encode($labels) ?>,[{label:'Revenue',data:<?= json_encode($rev) ?>,borderColor:'#2563eb',backgroundColor:'rgba(37,99,235,.12)',fill:true,tension:.35,pointRadius:0},{label:'Profit',data:<?= json_encode($profit) ?>,borderColor:'#16a34a',backgroundColor:'rgba(22,163,74,.1)',fill:true,tension:.35,pointRadius:0}]);</script>
<?php panel_footer();
