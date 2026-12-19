<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$today = date('Y-m-d'); $m1 = date('Y-m-01');
$ps = platform_stats($m1, $today); $psAll = platform_stats('2000-01-01', $today);
$cnt = [
    'vendors' => (int)val("SELECT COUNT(*) FROM vendors WHERE status = 'active'"), 'customers' => (int)val("SELECT COUNT(*) FROM users WHERE role = 'customer'"),
    'products' => (int)val("SELECT COUNT(*) FROM products WHERE status = 'active'"), 'orders_today' => (int)val('SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()'),
    'apps' => (int)val("SELECT COUNT(*) FROM vendor_applications WHERE status = 'pending'"), 'pprod' => (int)val("SELECT COUNT(*) FROM products WHERE status = 'pending'"),
    'payouts' => (int)val("SELECT COUNT(*) FROM payouts WHERE status = 'requested'"), 'lowstock' => (int)val("SELECT COUNT(*) FROM products WHERE status = 'active' AND stock <= 5"),
];
// last 30 days: sales (all non-cancelled orders) and platform commission
$days = []; for ($i = 29; $i >= 0; $i--) $days[date('Y-m-d', strtotime("-$i day"))] = ['s' => 0, 'c' => 0];
foreach (all("SELECT DATE(created_at) d, SUM(price*qty) s FROM order_items WHERE status NOT IN ('cancelled','returned') AND created_at >= (CURDATE() - INTERVAL 29 DAY) GROUP BY d") as $r) if (isset($days[$r['d']])) $days[$r['d']]['s'] = (float)$r['s'];
foreach (all("SELECT DATE(COALESCE(delivered_at, created_at)) d, SUM(commission_amount) c FROM order_items WHERE status = 'delivered' AND COALESCE(delivered_at, created_at) >= (CURDATE() - INTERVAL 29 DAY) GROUP BY d") as $r) if (isset($days[$r['d']])) $days[$r['d']]['c'] = (float)$r['c'];
$stat = all('SELECT status, COUNT(*) n FROM orders GROUP BY status');
$top = all("SELECT v.id, v.store_name, v.icon, v.color, v.logo, COALESCE(SUM(oi.price*oi.qty),0) gmv, COALESCE(SUM(oi.commission_amount),0) com FROM vendors v LEFT JOIN order_items oi ON oi.vendor_id = v.id AND oi.status = 'delivered' GROUP BY v.id ORDER BY gmv DESC LIMIT 5");
$recent = all('SELECT * FROM orders ORDER BY id DESC LIMIT 7');
$apps = all("SELECT * FROM vendor_applications WHERE status = 'pending' ORDER BY id DESC LIMIT 4");
panel_header('admin', 'Dashboard', 'index');
?>
<div class="row g-3 mb-3">
  <?= stat_card('Sales this month (delivered)', money($ps['gmv']), 'bi-bag-check', 'purple', num($ps['orders']) . ' orders') ?>
  <?= stat_card('Platform earnings this month', money($ps['revenue']), 'bi-piggy-bank', 'green', 'commission − platform discounts') ?>
  <?= stat_card('Active vendors', num($cnt['vendors']), 'bi-shop', 'blue', num($cnt['products']) . ' live products') ?>
  <?= stat_card('Customers', num($cnt['customers']), 'bi-people', 'pink', num($cnt['orders_today']) . ' orders today') ?>
</div>
<?php if ($cnt['apps'] || $cnt['pprod'] || $cnt['payouts']): ?>
<div class="row g-3 mb-3">
  <?php foreach ([['apps', 'applications.php', 'seller application', 'bi-person-plus', 'warning'], ['pprod', 'products.php?status=pending', 'product awaiting approval', 'bi-box-seam', 'info'], ['payouts', 'payouts.php', 'payout request', 'bi-cash-coin', 'success']] as [$k, $href, $label, $ic, $tone]): if (!$cnt[$k]) continue; ?>
  <div class="col-md-4"><a href="<?= url('admin/' . $href) ?>" class="alert alert-<?= $tone ?> d-flex align-items-center gap-3 mb-0 text-decoration-none"><i class="bi <?= $ic ?> fs-3"></i><div><b><?= $cnt[$k] ?> <?= $label ?><?= $cnt[$k] > 1 ? 's' : '' ?></b><div class="small">Needs your attention</div></div><i class="bi bi-chevron-right ms-auto"></i></a></div>
  <?php endforeach; ?></div><?php endif; ?>
<div class="row g-3 mb-3">
  <div class="col-lg-8"><div class="card-box"><h5>Last 30 days — sales &amp; platform commission</h5><div class="chart-box"><canvas id="c1"></canvas></div></div></div>
  <div class="col-lg-4"><div class="card-box h-100"><h5>Orders by status</h5><div class="chart-box" style="height:260px"><canvas id="c2"></canvas></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-7"><div class="card-box"><div class="d-flex justify-content-between"><h5>Recent orders</h5><a href="<?= url('admin/orders.php') ?>" class="small">View all</a></div>
    <div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Order</th><th>Customer</th><th>Status</th><th class="text-end">Total</th></tr></thead><tbody>
    <?php foreach ($recent as $o): ?><tr><td><a href="<?= url('admin/order.php?id=' . $o['id']) ?>" class="fw-semibold"><?= e($o['order_no']) ?></a><div class="small text-muted"><?= dt($o['created_at'], 'd M, h:i A') ?></div></td><td><?= e($o['name']) ?></td><td><?= badge($o['status']) ?></td><td class="text-end"><?= e(money($o['total'])) ?></td></tr><?php endforeach; ?>
    <?php if (!$recent): ?><tr><td colspan="4" class="empty">No orders yet</td></tr><?php endif; ?></tbody></table></div></div></div>
  <div class="col-lg-5"><div class="card-box mb-3"><div class="d-flex justify-content-between"><h5>Top vendors (delivered sales)</h5><a href="<?= url('admin/finance.php') ?>" class="small">Profit &amp; loss</a></div>
    <?php foreach ($top as $v): ?><div class="d-flex align-items-center gap-3 py-2 border-bottom"><?= vendor_avatar($v) ?><div class="flex-grow-1"><a class="fw-semibold" href="<?= url('admin/vendor.php?id=' . $v['id']) ?>"><?= e($v['store_name']) ?></a><div class="small text-muted">Commission earned <?= e(money($v['com'])) ?></div></div><b><?= e(money($v['gmv'])) ?></b></div><?php endforeach; ?></div>
    <?php if ($apps): ?><div class="card-box"><h5>Waiting for approval</h5><?php foreach ($apps as $a): ?><div class="d-flex align-items-center justify-content-between py-2 border-bottom"><div><b><?= e($a['store_name']) ?></b><div class="small text-muted"><?= e($a['owner_name']) ?> · <?= d($a['created_at']) ?></div></div><a class="btn btn-sm btn-primary" href="<?= url('admin/application.php?id=' . $a['id']) ?>">Review</a></div><?php endforeach; ?></div><?php endif; ?></div>
</div>
<?php if ($cnt['lowstock']): ?><div class="alert alert-warning mt-3 mb-0"><i class="bi bi-exclamation-triangle"></i> <?= $cnt['lowstock'] ?> active product(s) have 5 or fewer items in stock. <a href="<?= url('admin/products.php?stock=low') ?>">View</a></div><?php endif; ?>
<script>
msChart('c1','line',<?= json_encode(array_map(fn($d) => date('d M', strtotime($d)), array_keys($days))) ?>,[
 {label:'Sales',data:<?= json_encode(array_column($days, 's')) ?>,borderColor:'#2563eb',backgroundColor:'rgba(37,99,235,.12)',fill:true,tension:.35,pointRadius:0},
 {label:'Commission',data:<?= json_encode(array_column($days, 'c')) ?>,borderColor:'#16a34a',backgroundColor:'rgba(22,163,74,.1)',fill:true,tension:.35,pointRadius:0}]);
msChart('c2','doughnut',<?= json_encode(array_map('ucfirst', array_column($stat, 'status'))) ?>,[{data:<?= json_encode(array_map('intval', array_column($stat, 'n'))) ?>,backgroundColor:['#f59e0b','#3b82f6','#60a5fa','#16a34a','#2563eb']}]);
</script>
<?php panel_footer();
