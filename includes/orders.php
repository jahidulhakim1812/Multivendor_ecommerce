<?php
/* ---------- pricing ---------- */
function eff_price(array $p): float { $s = (float)($p['sale_price'] ?? 0); return ($s > 0 && $s < (float)$p['price']) ? $s : (float)$p['price']; }
function discount_pct(array $p): int { $s = eff_price($p); return $s < (float)$p['price'] ? (int)round((1 - $s / (float)$p['price']) * 100) : 0; }
function shipping_fee(string $zone): float { return (float)($zone === 'outside' ? setting('shipping_outside', 120) : setting('shipping_inside', 60)); }
function commission_for(array $vendor): float { $r = $vendor['commission_rate'] ?? null; return $r !== null ? (float)$r : (float)setting('default_commission', 10); }

/* ---------- cart (session) ---------- */
function cart_raw(): array { return $_SESSION['cart'] ?? []; }
function cart_count(): int { return array_sum(cart_raw()); }
function cart_add(int $pid, int $qty = 1): array {
    $p = one("SELECT p.id, p.stock, p.status, v.status vs FROM products p JOIN vendors v ON v.id = p.vendor_id WHERE p.id = ?", [$pid]);
    if (!$p || $p['status'] !== 'active' || $p['vs'] !== 'active') return [false, 'This product is not available.'];
    $cur = $_SESSION['cart'][$pid] ?? 0;
    $new = min($cur + max(1, $qty), 20);
    if ($p['stock'] < 1) return [false, 'Sorry, this product is out of stock.'];
    if ($new > $p['stock']) { $new = (int)$p['stock']; $_SESSION['cart'][$pid] = $new; return [true, 'Only ' . $new . ' in stock — cart updated to the maximum available.']; }
    $_SESSION['cart'][$pid] = $new;
    return [true, 'Added to cart.'];
}
function cart_set(int $pid, int $qty): void { if ($qty <= 0) unset($_SESSION['cart'][$pid]); else $_SESSION['cart'][$pid] = min($qty, 20); }
function cart_items(): array {
    $raw = cart_raw(); if (!$raw) return [];
    $ids = array_map('intval', array_keys($raw));
    $in = implode(',', array_fill(0, count($ids), '?'));
    $rows = all(PRODUCT_SELECT . " WHERE p.id IN ($in) AND p.status = 'active' AND v.status = 'active'", $ids);
    $items = [];
    foreach ($rows as $p) {
        $qty = min((int)$raw[$p['id']], max(0, (int)$p['stock']));
        $p['qty'] = $qty; $p['unit'] = eff_price($p); $p['line'] = $p['unit'] * $qty;
        $items[] = $p;
    }
    // drop products that disappeared
    foreach ($ids as $id) if (!in_array($id, array_column($rows, 'id'))) unset($_SESSION['cart'][$id]);
    return $items;
}
function coupon_check(string $code, float $subtotal): array {
    $code = strtoupper(trim($code));
    if ($code === '') return [null, ''];
    $c = one('SELECT * FROM coupons WHERE code = ? AND active = 1', [$code]);
    if (!$c) return [null, 'Coupon code is not valid.'];
    $today = date('Y-m-d');
    if ($c['starts_at'] && $today < $c['starts_at']) return [null, 'This coupon is not active yet.'];
    if ($c['expires_at'] && $today > $c['expires_at']) return [null, 'This coupon has expired.'];
    if ($c['usage_limit'] !== null && $c['used_count'] >= $c['usage_limit']) return [null, 'This coupon has reached its usage limit.'];
    if ($subtotal < (float)$c['min_order']) return [null, 'Minimum order for this coupon is ' . money($c['min_order']) . '.'];
    $disc = $c['type'] === 'percent' ? $subtotal * (float)$c['value'] / 100 : (float)$c['value'];
    if ($c['max_discount'] !== null && $c['max_discount'] > 0) $disc = min($disc, (float)$c['max_discount']);
    $c['amount'] = round(min($disc, $subtotal), 2);
    return [$c, ''];
}
function cart_totals(array $items, string $zone = 'inside', string $coupon = ''): array {
    $sub = array_sum(array_column($items, 'line'));
    [$c, $err] = coupon_check($coupon, $sub);
    $disc = $c['amount'] ?? 0.0;
    $ship = $items ? shipping_fee($zone) : 0;
    $free = (float)setting('free_shipping_over', 0);
    if ($free > 0 && $sub >= $free) $ship = 0;
    return ['subtotal' => $sub, 'discount' => $disc, 'shipping' => $ship, 'total' => $sub - $disc + $ship, 'coupon' => $c, 'coupon_error' => $err];
}

/* ---------- placing orders ---------- */
function new_order_no(): string { do { $n = 'MS' . date('ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)); } while (val('SELECT id FROM orders WHERE order_no = ?', [$n])); return $n; }

function place_order(array $cust, array $items, string $zone, string $payMethod, string $payRef, string $couponCode, ?int $customerId): array {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $fresh = [];
        foreach ($items as $it) {
            $p = one('SELECT p.*, v.commission_rate, v.status vs FROM products p JOIN vendors v ON v.id = p.vendor_id WHERE p.id = ? FOR UPDATE', [$it['id']]);
            if (!$p || $p['status'] !== 'active' || $p['vs'] !== 'active') throw new RuntimeException('"' . $it['name'] . '" is no longer available.');
            if ($p['stock'] < $it['qty']) throw new RuntimeException('Only ' . (int)$p['stock'] . ' left of "' . $p['name'] . '".');
            $p['qty'] = $it['qty']; $p['unit'] = eff_price($p); $p['line'] = $p['unit'] * $it['qty'];
            $fresh[] = $p;
        }
        $t = cart_totals($fresh, $zone, $couponCode);
        $coupon = $t['coupon'];
        $orderNo = new_order_no();
        $oid = insert('orders', [
            'order_no' => $orderNo, 'customer_id' => $customerId, 'name' => $cust['name'], 'email' => $cust['email'], 'phone' => $cust['phone'],
            'address' => $cust['address'], 'city' => $cust['city'], 'zone' => $zone, 'subtotal' => $t['subtotal'], 'shipping' => $t['shipping'],
            'discount' => $t['discount'], 'total' => $t['total'], 'coupon_code' => $coupon['code'] ?? null, 'payment_method' => $payMethod,
            'payment_status' => 'unpaid', 'payment_ref' => $payRef ?: null, 'status' => 'pending', 'notes' => $cust['notes'] ?? null,
        ]);
        foreach ($fresh as $p) {
            $rate = commission_for($p);
            $com = round($p['line'] * $rate / 100, 2);
            insert('order_items', ['order_id' => $oid, 'product_id' => $p['id'], 'vendor_id' => $p['vendor_id'], 'name' => $p['name'], 'image' => $p['image'],
                'price' => $p['unit'], 'qty' => $p['qty'], 'cost' => $p['cost_price'], 'commission_rate' => $rate, 'commission_amount' => $com,
                'vendor_earning' => round($p['line'] - $com, 2), 'status' => 'pending']);
            q('UPDATE products SET stock = stock - ?, sold_count = sold_count + ? WHERE id = ?', [$p['qty'], $p['qty'], $p['id']]);
        }
        if ($coupon) q('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?', [$coupon['id']]);
        insert('order_status_log', ['order_id' => $oid, 'status' => 'pending', 'note' => 'Order placed', 'actor' => 'customer']);
        $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    $_SESSION['cart'] = [];
    try { notify_order_placed($oid); } catch (Throwable $e) { error_log($e->getMessage()); }
    return [$oid, $orderNo];
}

function notify_order_placed(int $oid): void {
    $o = one('SELECT * FROM orders WHERE id = ?', [$oid]);
    $items = all('SELECT * FROM order_items WHERE order_id = ?', [$oid]);
    $rows = '';
    foreach ($items as $i) $rows .= '<tr><td style="padding:6px 0">' . e($i['name']) . ' &times; ' . (int)$i['qty'] . '</td><td align="right">' . e(money($i['price'] * $i['qty'])) . '</td></tr>';
    $body = '<p>Hi ' . e($o['name']) . ', thanks for your order! We have sent it to the sellers.</p><table width="100%" style="font-size:14px">' . $rows . '<tr><td style="padding-top:10px;border-top:1px solid #eee">Shipping</td><td align="right" style="border-top:1px solid #eee">' . e(money($o['shipping'])) . '</td></tr><tr><td><b>Total</b></td><td align="right"><b>' . e(money($o['total'])) . '</b></td></tr></table><p>Payment: ' . e(pay_label($o['payment_method'])) . '</p>';
    send_mail($o['email'], 'Order ' . $o['order_no'] . ' received', email_html('Order ' . $o['order_no'] . ' confirmed', $body, 'Track your order', abs_url('track-order.php?no=' . $o['order_no'])));
    foreach (all('SELECT DISTINCT u.email, u.name FROM order_items oi JOIN vendors v ON v.id = oi.vendor_id JOIN users u ON u.id = v.user_id WHERE oi.order_id = ?', [$oid]) as $v)
        send_mail($v['email'], 'New order ' . $o['order_no'], email_html('You have a new order', '<p>Hi ' . e($v['name']) . ', order <b>' . e($o['order_no']) . '</b> contains items from your store. Open your vendor panel to confirm and ship it.</p>', 'Open vendor panel', abs_url('vendor/orders.php')));
}
function pay_methods(): array {
    $all = ['cod' => 'Cash on Delivery', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'bank' => 'Bank Transfer'];
    $enabled = array_filter(array_map('trim', explode(',', setting('payment_methods', 'cod,bkash,nagad'))));
    return array_intersect_key($all, array_flip($enabled));
}
function pay_label(string $k): string { return ['cod' => 'Cash on Delivery', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'bank' => 'Bank Transfer'][$k] ?? $k; }

/* ---------- status handling ---------- */
function item_statuses(): array { return ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'returned']; }
function set_item_status(int $itemId, string $status, string $actor, string $note = '', array $extra = []): bool {
    $it = one('SELECT * FROM order_items WHERE id = ?', [$itemId]);
    if (!$it || !in_array($status, item_statuses(), true) || $it['status'] === $status) return false;
    $upd = ['status' => $status] + array_intersect_key($extra, ['courier' => 1, 'tracking_no' => 1]);
    if ($status === 'delivered') $upd['delivered_at'] = now();
    if ($it['status'] === 'delivered' && $status !== 'delivered') $upd['delivered_at'] = null;
    update('order_items', $upd, 'id = ?', [$itemId]);
    // return stock when an item is cancelled/returned (only once)
    $gone = ['cancelled', 'returned'];
    if (in_array($status, $gone) && !in_array($it['status'], $gone) && $it['product_id'])
        q('UPDATE products SET stock = stock + ?, sold_count = GREATEST(0, sold_count - ?) WHERE id = ?', [$it['qty'], $it['qty'], $it['product_id']]);
    if (!in_array($status, $gone) && in_array($it['status'], $gone) && $it['product_id'])
        q('UPDATE products SET stock = GREATEST(0, stock - ?), sold_count = sold_count + ? WHERE id = ?', [$it['qty'], $it['qty'], $it['product_id']]);
    insert('order_status_log', ['order_id' => $it['order_id'], 'order_item_id' => $itemId, 'status' => $status, 'note' => $note !== '' ? $note : $it['name'], 'actor' => $actor]);
    refresh_order_status((int)$it['order_id']);
    return true;
}
function refresh_order_status(int $oid): void {
    $st = array_column(all('SELECT status FROM order_items WHERE order_id = ?', [$oid]), 'status');
    if (!$st) return;
    $live = array_values(array_filter($st, fn($s) => !in_array($s, ['cancelled', 'returned'])));
    if (!$live) $status = 'cancelled';
    elseif (!array_diff($live, ['delivered'])) $status = 'completed';
    elseif (array_intersect($live, ['shipped', 'delivered'])) $status = 'shipped';
    elseif (array_intersect($live, ['confirmed', 'processing'])) $status = 'processing';
    else $status = 'pending';
    $o = one('SELECT payment_method, payment_status, status FROM orders WHERE id = ?', [$oid]);
    $upd = ['status' => $status];
    if ($status === 'completed' && $o['payment_method'] === 'cod' && $o['payment_status'] === 'unpaid') $upd['payment_status'] = 'paid';
    update('orders', $upd, 'id = ?', [$oid]);
    if ($o['status'] !== $status && $status !== 'pending') {
        $ord = one('SELECT order_no, email, name FROM orders WHERE id = ?', [$oid]);
        send_mail($ord['email'], 'Order ' . $ord['order_no'] . ' is ' . $status, email_html('Order update', '<p>Hi ' . e($ord['name']) . ', your order <b>' . e($ord['order_no']) . '</b> is now <b>' . e($status) . '</b>.</p>', 'Track your order', abs_url('track-order.php?no=' . $ord['order_no'])));
    }
}
function update_ratings(int $pid): void {
    $r = one("SELECT COALESCE(AVG(rating),0) a, COUNT(*) c FROM reviews WHERE product_id = ? AND status = 'approved'", [$pid]);
    update('products', ['rating_avg' => round($r['a'], 2), 'rating_count' => $r['c']], 'id = ?', [$pid]);
    $vid = val('SELECT vendor_id FROM products WHERE id = ?', [$pid]);
    if ($vid) {
        $v = one("SELECT COALESCE(SUM(rating_avg*rating_count)/NULLIF(SUM(rating_count),0),0) a, COALESCE(SUM(rating_count),0) c FROM products WHERE vendor_id = ? AND rating_count > 0", [$vid]);
        update('vendors', ['rating_avg' => round((float)$v['a'], 2), 'rating_count' => (int)$v['c']], 'id = ?', [$vid]);
    }
}
