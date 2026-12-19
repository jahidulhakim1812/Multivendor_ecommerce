<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
[$from, $to] = date_range();
$ps = platform_stats($from, $to);
$vendors = all("SELECT v.id, v.store_name, v.commission_rate, v.status, v.icon, v.color, v.logo FROM vendors v ORDER BY v.store_name");
$rows = []; $tot = ['gross' => 0, 'cogs' => 0, 'commission' => 0, 'expenses' => 0, 'net' => 0];
foreach ($vendors as $v) { $p = vendor_pnl((int)$v['id'], $from, $to); $b = vendor_balance((int)$v['id']); $rows[] = [$v, $p, $b]; foreach ($tot as $k => $_) $tot[$k] += (float)$p[$k]; }
if (input('export') === 'csv') csv_download('vendor-profit-loss-' . $from . '_' . $to . '.csv', ['Vendor', 'Commission %', 'Revenue', 'Product cost', 'Commission', 'Expenses', 'Net profit/loss', 'Payout balance'],
    array_map(fn($r) => [$r[0]['store_name'], $r[0]['commission_rate'], $r[1]['gross'], $r[1]['cogs'], $r[1]['commission'], $r[1]['expenses'], $r[1]['net'], $r[2]['available']], $rows));
$paid = (float)val("SELECT COALESCE(SUM(amount),0) FROM payouts WHERE status = 'paid' AND DATE(processed_at) BETWEEN ? AND ?", [$from, $to]);
$owed = array_sum(array_map(fn($r) => $r[2]['available'] + $r[2]['requested'], $rows));
$verifiedPayments = (float)val("SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status = 'paid'");
$awaitingPayment = array_sum(array_map(fn($r) => $r[2]['awaiting_payment'], $rows));
panel_header('admin', 'Profit & loss', 'finance');
?>
<form class="toolbar no-print" method="get"><label class="small text-muted">Period</label><input type="date" name="from" value="<?= e($from) ?>" class="form-control"><input type="date" name="to" value="<?= e($to) ?>" class="form-control"><button class="btn btn-primary">Apply</button>
  <a class="btn btn-outline-secondary" href="?from=<?= date('Y-m-01') ?>&to=<?= date('Y-m-d') ?>">This month</a><a class="btn btn-outline-secondary" href="?from=<?= date('Y-m-d', strtotime('-29 days')) ?>&to=<?= date('Y-m-d') ?>">30 days</a>
  <a class="btn btn-outline-secondary ms-auto" href="<?= e(qs(['export' => 'csv'])) ?>"><i class="bi bi-download"></i> CSV</a><button type="button" class="btn btn-outline-secondary" onclick="print()"><i class="bi bi-printer"></i></button></form>
<div class="row g-3 mb-3">
  <?= stat_card('Gross merchandise value', money($ps['gmv']), 'bi-bag-check', 'purple', num($ps['orders']) . ' delivered orders') ?>
  <?= stat_card('Commission earned', money($ps['commission']), 'bi-percent', 'green') ?>
  <?= stat_card('Coupon discounts funded', money($ps['discounts']), 'bi-ticket-perforated', 'orange', 'deducted from earnings') ?>
  <?= stat_card('Marketplace net earnings', '<span class="' . money_tone($ps['revenue']) . '">' . money($ps['revenue']) . '</span>', 'bi-piggy-bank', 'blue', 'plus shipping collected ' . money($ps['shipping'])) ?></div>
<div class="row g-3 mb-3"><div class="col-lg-8"><div class="card-box"><h5>Each vendor's profit / loss</h5><div class="chart-box"><canvas id="vc"></canvas></div></div></div>
  <div class="col-lg-4"><div class="card-box h-100"><h5>Marketplace settlements</h5><div class="pnl-row"><span>Verified customer payments (all orders)</span><b><?= e(money($verifiedPayments)) ?></b></div><div class="pnl-row"><span>Delivered vendor earnings awaiting payment</span><b><?= e(money($awaitingPayment)) ?></b></div><div class="pnl-row"><span>Owed to vendors (available + requested)</span><b><?= e(money($owed)) ?></b></div><div class="pnl-row"><span>Paid out in this period</span><b><?= e(money($paid)) ?></b></div><div class="pnl-row"><span>Pending payout requests</span><b><?= e(money(val("SELECT COALESCE(SUM(amount),0) FROM payouts WHERE status = 'requested'"))) ?></b></div><div class="small text-muted mt-2">Payment receipt and vendor transfers are recorded after manual verification; no payment gateway or automatic transfer is connected.</div><a href="<?= url('admin/payouts.php') ?>" class="btn btn-primary mt-3 w-100">Manage payouts</a></div></div></div>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Vendor</th><th class="text-end">Revenue</th><th class="text-end">Product cost</th><th class="text-end">Commission</th><th class="text-end">Expenses</th><th class="text-end">Net profit / loss</th><th class="text-end">Payout balance</th></tr></thead><tbody>
<?php foreach ($rows as [$v, $p, $b]): ?><tr><td><div class="d-flex align-items-center gap-2"><?= vendor_avatar($v) ?><a class="fw-semibold" href="<?= url('admin/vendor.php?id=' . $v['id'] . '&from=' . $from . '&to=' . $to) ?>"><?= e($v['store_name']) ?></a></div></td><td class="text-end"><?= e(money($p['gross'])) ?></td><td class="text-end"><?= e(money($p['cogs'])) ?></td><td class="text-end"><?= e(money($p['commission'])) ?> <small class="text-muted">(<?= e(rtrim(rtrim($v['commission_rate'], '0'), '.')) ?>%)</small></td><td class="text-end"><?= e(money($p['expenses'])) ?></td><td class="text-end fw-bold <?= money_tone($p['net']) ?>"><?= e(money($p['net'])) ?> <small><?= $p['net'] < 0 ? 'LOSS' : '' ?></small></td><td class="text-end"><?= e(money($b['available'])) ?></td></tr><?php endforeach; ?>
<tr class="table-light fw-bold"><td>Total</td><td class="text-end"><?= e(money($tot['gross'])) ?></td><td class="text-end"><?= e(money($tot['cogs'])) ?></td><td class="text-end"><?= e(money($tot['commission'])) ?></td><td class="text-end"><?= e(money($tot['expenses'])) ?></td><td class="text-end <?= money_tone($tot['net']) ?>"><?= e(money($tot['net'])) ?></td><td></td></tr></tbody></table></div></div>
<script>msChart('vc','bar',<?= json_encode(array_map(fn($r) => $r[0]['store_name'], $rows)) ?>,[{label:'Revenue',data:<?= json_encode(array_map(fn($r) => (float)$r[1]['gross'], $rows)) ?>,backgroundColor:'#93c5fd'},{label:'Net profit / loss',data:<?= json_encode(array_map(fn($r) => round($r[1]['net'], 2), $rows)) ?>,backgroundColor:<?= json_encode(array_map(fn($r) => $r[1]['net'] < 0 ? '#dc2626' : '#16a34a', $rows)) ?>}]);</script>
<?php panel_footer();
