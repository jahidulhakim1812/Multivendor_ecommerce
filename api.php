<?php
require __DIR__ . '/includes/bootstrap.php';
if (!is_post()) json_out(['ok' => false, 'message' => 'Invalid request'], 405);
$a = $_POST['action'] ?? '';
$id = (int)($_POST['id'] ?? 0);

function cart_response(bool $ok = true, string $message = ''): void {
    $items = cart_items();
    $totals = cart_totals($items, 'inside', $_SESSION['coupon'] ?? '');
    if (!empty($_SESSION['coupon']) && !$totals['coupon']) unset($_SESSION['coupon']);
    $payload = array_map(function ($item) {
        return [
            'id' => (int)$item['id'], 'name' => $item['name'], 'url' => product_url($item),
            'image' => $item['image'] ? upload_url($item['image']) : '',
            'store' => $item['store_name'], 'qty' => (int)$item['qty'], 'stock' => (int)$item['stock'],
            'unit' => money($item['unit']), 'line' => money($item['line']),
        ];
    }, $items);
    json_out([
        'ok' => $ok, 'message' => $message, 'cart' => cart_count(), 'items' => $payload,
        'subtotal' => money($totals['subtotal']), 'discount' => money($totals['discount']),
        'total' => money($totals['subtotal'] - $totals['discount']),
        'hasDiscount' => $totals['discount'] > 0,
    ]);
}

switch ($a) {
    case 'cart_add':
        [$ok, $msg] = cart_add($id, max(1, (int)($_POST['qty'] ?? 1)));
        json_out(['ok' => $ok, 'message' => $msg, 'cart' => cart_count()]);
    case 'cart_set':
        if ($id < 1) json_out(['ok' => false, 'message' => 'Invalid cart item.'], 400);
        cart_set($id, (int)($_POST['qty'] ?? 0));
        cart_response(true, 'Cart updated.');
    case 'cart_summary':
        cart_response();
    case 'wish_toggle':
        $u = current_user('customer');
        if (!$u) json_out(['ok' => false, 'login' => true, 'message' => 'Please sign in to use your wishlist.']);
        if (!val('SELECT id FROM products WHERE id = ?', [$id])) json_out(['ok' => false, 'message' => 'Product not found.']);
        if (val('SELECT 1 FROM wishlists WHERE user_id = ? AND product_id = ?', [$u['id'], $id])) { q('DELETE FROM wishlists WHERE user_id = ? AND product_id = ?', [$u['id'], $id]); $on = false; }
        else { insert('wishlists', ['user_id' => $u['id'], 'product_id' => $id]); $on = true; }
        json_out(['ok' => true, 'on' => $on, 'message' => $on ? 'Added to wishlist.' : 'Removed from wishlist.', 'wish' => (int)val('SELECT COUNT(*) FROM wishlists WHERE user_id = ?', [$u['id']])]);
    case 'compare_toggle':
        $c = $_SESSION['compare'] ?? [];
        if (in_array($id, $c)) { $c = array_values(array_diff($c, [$id])); $msg = 'Removed from compare.'; }
        else { if (count($c) >= 4) json_out(['ok' => false, 'message' => 'You can compare up to 4 products.']); $c[] = $id; $msg = 'Added to compare.'; }
        $_SESSION['compare'] = $c;
        json_out(['ok' => true, 'message' => $msg, 'compare' => count($c)]);
    case 'subscribe':
        $em = strtolower(trim($_POST['email'] ?? ''));
        if (!valid_email($em)) json_out(['ok' => false, 'message' => 'Please enter a valid email address.']);
        q('INSERT IGNORE INTO newsletter (email) VALUES (?)', [$em]);
        json_out(['ok' => true, 'message' => 'Thanks for subscribing!']);
}
json_out(['ok' => false, 'message' => 'Unknown action'], 400);
