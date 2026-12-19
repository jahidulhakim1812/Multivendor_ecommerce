<?php
require __DIR__ . '/includes/bootstrap.php';
$qtext = input('q'); $w = "v.status = 'active'"; $a = [];
if ($qtext !== '') { $w .= ' AND (v.store_name LIKE ? OR v.city LIKE ?)'; $a = ['%' . $qtext . '%', '%' . $qtext . '%']; }
$vendors = all("SELECT v.*, (SELECT COUNT(*) FROM products p WHERE p.vendor_id = v.id AND p.status = 'active') pc FROM vendors v WHERE $w ORDER BY v.is_featured DESC, v.rating_avg DESC, v.store_name", $a);
store_header('All Sellers', 'sellers');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / All Sellers</div>
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2"><h1 class="h4 mb-0">All Sellers <small class="text-muted">(<?= count($vendors) ?>)</small></h1>
    <form class="d-flex gap-2"><input class="form-control" name="q" value="<?= e($qtext) ?>" placeholder="Search sellers or city"><button class="btn btn-primary">Search</button></form></div>
  <div class="sellers5" style="grid-template-columns:repeat(auto-fill,minmax(250px,1fr))"><?php foreach ($vendors as $v): ?>
    <a class="scard" href="<?= url('store.php?slug=' . urlencode($v['slug'])) ?>"><?= vendor_avatar($v) ?><span><b><?= e($v['store_name']) ?></b><span class="vf"><?php if ($v['is_verified']): ?><i class="bi bi-patch-check-fill"></i> Verified Seller &middot; <?php endif; ?><?= (int)$v['pc'] ?> products</span><?= stars($v['rating_avg'], $v['rating_count']) ?></span></a><?php endforeach; ?></div>
  <?php if (!$vendors): ?><div class="box empty"><i class="bi bi-shop"></i>No sellers found.</div><?php endif; ?>
</div>
<?php store_footer();
