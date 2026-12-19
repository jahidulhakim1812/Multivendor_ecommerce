<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_role('customer');
$items = all(PRODUCT_SELECT . ' JOIN wishlists w ON w.product_id = p.id WHERE w.user_id = ? AND ' . VISIBLE . ' ORDER BY w.created_at DESC', [$u['id']]);
store_header('Wishlist');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / Wishlist</div><h1 class="h4 mb-3">My wishlist</h1>
<?php if ($items): ?><div class="grid-shop"><?php foreach ($items as $p) echo str_replace('data-wish=', 'data-remove="1" data-wish=', product_card($p)); ?></div>
<?php else: ?><div class="box empty"><i class="bi bi-heart"></i><h5>Your wishlist is empty</h5><p>Tap the heart on any product to save it here.</p><a class="btn btn-primary" href="<?= url('shop.php') ?>">Browse products</a></div><?php endif; ?></div>
<?php store_footer();
