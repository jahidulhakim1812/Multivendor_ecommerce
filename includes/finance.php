<?php
/**
 * Vendor profit & loss.
 *  Revenue    = sales of DELIVERED items in the period
 *  Cost       = product cost price x qty of those items
 *  Commission = marketplace commission on those items
 *  Expenses   = vendor-recorded expenses in the period (ads, rent, packaging ...)
 *  Net        = Revenue - Cost - Commission - Expenses   (negative = loss)
 */
function vendor_pnl(int $vid, string $from, string $to): array {
    $r = one("SELECT COALESCE(SUM(price*qty),0) gross, COALESCE(SUM(cost*qty),0) cogs, COALESCE(SUM(commission_amount),0) commission,
                     COALESCE(SUM(vendor_earning),0) earning, COALESCE(SUM(qty),0) units, COUNT(DISTINCT order_id) orders
              FROM order_items WHERE vendor_id = ? AND status = 'delivered' AND DATE(COALESCE(delivered_at, created_at)) BETWEEN ? AND ?", [$vid, $from, $to]);
    $exp = (float)val('SELECT COALESCE(SUM(amount),0) FROM vendor_expenses WHERE vendor_id = ? AND expense_date BETWEEN ? AND ?', [$vid, $from, $to]);
    $pending = (float)val("SELECT COALESCE(SUM(price*qty),0) FROM order_items WHERE vendor_id = ? AND status IN ('pending','confirmed','processing','shipped')", [$vid]);
    $r['expenses'] = $exp;
    $r['net'] = (float)$r['gross'] - (float)$r['cogs'] - (float)$r['commission'] - $exp;
    $r['margin'] = (float)$r['gross'] > 0 ? round($r['net'] / (float)$r['gross'] * 100, 1) : 0;
    $r['pending'] = $pending;
    return $r;
}
function vendor_balance(int $vid): array {
    $earned = (float)val("SELECT COALESCE(SUM(oi.vendor_earning),0) FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE oi.vendor_id = ? AND oi.status = 'delivered' AND o.payment_status = 'paid'", [$vid]);
    $awaiting = (float)val("SELECT COALESCE(SUM(oi.vendor_earning),0) FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE oi.vendor_id = ? AND oi.status = 'delivered' AND o.payment_status = 'unpaid'", [$vid]);
    $paid = (float)val("SELECT COALESCE(SUM(amount),0) FROM payouts WHERE vendor_id = ? AND status = 'paid'", [$vid]);
    $req = (float)val("SELECT COALESCE(SUM(amount),0) FROM payouts WHERE vendor_id = ? AND status = 'requested'", [$vid]);
    return ['earned' => $earned, 'awaiting_payment' => $awaiting, 'paid' => $paid, 'requested' => $req, 'available' => max(0, $earned - $paid - $req)];
}
/** Daily series between two dates for charts: [labels, revenue, profit] */
function vendor_daily(int $vid, string $from, string $to): array {
    $rows = all("SELECT DATE(COALESCE(delivered_at, created_at)) d, SUM(price*qty) gross, SUM(cost*qty) cogs, SUM(commission_amount) com
                 FROM order_items WHERE vendor_id = ? AND status = 'delivered' AND DATE(COALESCE(delivered_at, created_at)) BETWEEN ? AND ? GROUP BY d", [$vid, $from, $to]);
    $exp = all('SELECT expense_date d, SUM(amount) a FROM vendor_expenses WHERE vendor_id = ? AND expense_date BETWEEN ? AND ? GROUP BY d', [$vid, $from, $to]);
    $m = []; foreach ($rows as $r) $m[$r['d']] = $r; $em = []; foreach ($exp as $r) $em[$r['d']] = (float)$r['a'];
    $labels = $rev = $profit = [];
    for ($t = strtotime($from), $end = strtotime($to), $n = 0; $t <= $end && $n < 400; $t += 86400, $n++) {
        $d = date('Y-m-d', $t); $labels[] = date('d M', $t);
        $g = (float)($m[$d]['gross'] ?? 0); $rev[] = $g;
        $profit[] = round($g - (float)($m[$d]['cogs'] ?? 0) - (float)($m[$d]['com'] ?? 0) - ($em[$d] ?? 0), 2);
    }
    return [$labels, $rev, $profit];
}
function platform_stats(string $from, string $to): array {
    $r = one("SELECT COALESCE(SUM(price*qty),0) gmv, COALESCE(SUM(commission_amount),0) commission, COUNT(DISTINCT order_id) orders
              FROM order_items WHERE status = 'delivered' AND DATE(COALESCE(delivered_at, created_at)) BETWEEN ? AND ?", [$from, $to]);
    $r['discounts'] = (float)val("SELECT COALESCE(SUM(o.discount),0) FROM orders o WHERE o.status = 'completed' AND DATE(o.created_at) BETWEEN ? AND ?", [$from, $to]);
    $r['shipping'] = (float)val("SELECT COALESCE(SUM(o.shipping),0) FROM orders o WHERE o.status = 'completed' AND DATE(o.created_at) BETWEEN ? AND ?", [$from, $to]);
    $r['revenue'] = (float)$r['commission'] - (float)$r['discounts'];
    return $r;
}
