<?php
require __DIR__ . '/includes/bootstrap.php';
$brands = all("SELECT b.*, COUNT(p.id) n FROM brands b LEFT JOIN products p ON p.brand_id = b.id AND p.status = 'active' WHERE b.active = 1 GROUP BY b.id ORDER BY b.name");
store_header('Brands', 'brands');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / Brands</div><h1 class="h4 mb-3">Shop by brand</h1>
  <div class="grid-shop" style="grid-template-columns:repeat(auto-fill,minmax(170px,1fr))"><?php foreach ($brands as $b): ?>
    <a class="box text-center text-decoration-none" href="<?= url('shop.php?brand=' . urlencode($b['slug'])) ?>"><div class="mb-2" style="height:56px;display:grid;place-items:center"><?php if ($b['logo']): ?><img src="<?= e(upload_url($b['logo'])) ?>" alt="" style="max-height:52px">    <?php else: ?><span class="vavatar" style="background:#2563eb"><?= e(mb_strtoupper(mb_substr($b['name'], 0, 1))) ?></span><?php endif; ?></div><b class="text-dark"><?= e($b['name']) ?></b><div class="small text-muted"><?= (int)$b['n'] ?> products</div></a><?php endforeach; ?></div>
  <?php if (!$brands): ?><div class="box empty"><i class="bi bi-tags"></i>No brands yet.</div><?php endif; ?>
</div>
<?php store_footer();
