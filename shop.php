<?php
require __DIR__ . '/includes/bootstrap.php';

$view = $_GET['view'] ?? '';
$titles = ['flash' => 'Flash Sale', 'new' => 'New Arrivals', 'offers' => 'Offers', 'featured' => 'Featured Products'];
$where = [VISIBLE]; $args = [];
$heading = $titles[$view] ?? 'All Products';
$activeNav = ['flash' => 'flash', 'new' => 'new', 'offers' => 'offers'][$view] ?? '';

if ($view === 'flash') { $where[] = 'p.is_flash = 1'; }
if ($view === 'offers') { $where[] = 'p.sale_price > 0 AND p.sale_price < p.price'; }
if ($view === 'featured') { $where[] = 'p.is_featured = 1'; }

$catSlug = input('cat'); $curCat = null;
if ($catSlug !== '') {
    $curCat = one('SELECT * FROM categories WHERE slug = ? AND active = 1', [$catSlug]);
    if ($curCat) {
        $ids = array_merge([(int)$curCat['id']], array_map('intval', array_column(all('SELECT id FROM categories WHERE parent_id = ?', [$curCat['id']]), 'id')));
        $where[] = 'p.category_id IN (' . implode(',', $ids) . ')'; $heading = $curCat['name'];
    }
}
$brandSlug = input('brand'); $curBrand = null;
if ($brandSlug !== '') { $curBrand = one('SELECT * FROM brands WHERE slug = ?', [$brandSlug]); if ($curBrand) { $where[] = 'p.brand_id = ?'; $args[] = $curBrand['id']; $heading = $curBrand['name']; } }
$vslug = input('vendor'); if ($vslug !== '') { $where[] = 'v.slug = ?'; $args[] = $vslug; }
$qtext = input('q');
if ($qtext !== '') { $where[] = '(p.name LIKE ? OR p.short_desc LIKE ? OR b.name LIKE ? OR c.name LIKE ?)'; $like = '%' . $qtext . '%'; array_push($args, $like, $like, $like, $like); $heading = 'Results for “' . $qtext . '”'; }
$min = input('min'); $max = input('max');
$priceExpr = 'IF(p.sale_price > 0 AND p.sale_price < p.price, p.sale_price, p.price)';
if ($min !== '' && is_numeric($min)) { $where[] = "$priceExpr >= ?"; $args[] = $min; }
if ($max !== '' && is_numeric($max)) { $where[] = "$priceExpr <= ?"; $args[] = $max; }
if (!empty($_GET['instock'])) $where[] = 'p.stock > 0';

$sort = input('sort', $view === 'new' ? 'newest' : 'popular');
$orderBy = ['newest' => 'p.created_at DESC, p.id DESC', 'price_asc' => "$priceExpr ASC", 'price_desc' => "$priceExpr DESC", 'rating' => 'p.rating_avg DESC, p.rating_count DESC', 'popular' => 'p.sold_count DESC, p.views DESC'][$sort] ?? 'p.sold_count DESC';

$per = 20; $w = implode(' AND ', $where);
$total = (int)val('SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id JOIN vendors v ON v.id = p.vendor_id LEFT JOIN brands b ON b.id = p.brand_id WHERE ' . $w, $args);
$off = (page_no() - 1) * $per;
$items = all(PRODUCT_SELECT . " WHERE $w ORDER BY $orderBy LIMIT $per OFFSET $off", $args);

$tree = all('SELECT id, parent_id, name, slug FROM categories WHERE active = 1 ORDER BY sort_order, name');
$brands = all("SELECT b.name, b.slug, COUNT(p.id) n FROM brands b JOIN products p ON p.brand_id = b.id AND p.status = 'active' WHERE b.active = 1 GROUP BY b.id ORDER BY n DESC LIMIT 12");

store_header($heading, $activeNav);
?>
<div class="container">
  <div class="crumbs"><a href="<?= url() ?>">Home</a> / <span><?= e($heading) ?></span></div>
  <div class="row g-3">
    <aside class="col-lg-3 filters">
      <div class="box mb-3"><h6>Categories</h6><div class="cat">
        <a href="<?= e(qs([], ['cat', 'page'])) ?>" class="<?= $curCat ? '' : 'on' ?>">All categories</a>
        <?php foreach ($tree as $c): if (!$c['parent_id']): $isOn = $curCat && ($curCat['id'] == $c['id'] || $curCat['parent_id'] == $c['id']); ?>
          <a href="<?= e(qs(['cat' => $c['slug']], ['page'])) ?>" class="<?= $curCat && $curCat['id'] == $c['id'] ? 'on' : '' ?>"><?= e($c['name']) ?></a>
          <?php if ($isOn): foreach ($tree as $s): if ($s['parent_id'] == $c['id']): ?><a href="<?= e(qs(['cat' => $s['slug']], ['page'])) ?>" class="ms-3 <?= $curCat && $curCat['id'] == $s['id'] ? 'on' : '' ?>">&mdash; <?= e($s['name']) ?></a><?php endif; endforeach; endif; ?>
        <?php endif; endforeach; ?></div></div>
      <form class="box mb-3" method="get">
        <?php foreach (['q', 'cat', 'brand', 'vendor', 'view', 'sort'] as $k) if (!empty($_GET[$k])): ?><input type="hidden" name="<?= $k ?>" value="<?= e($_GET[$k]) ?>"><?php endif; ?>
        <h6>Price (<?= e(setting('currency_symbol', '৳')) ?>)</h6>
        <div class="d-flex gap-2 mb-2"><input class="form-control form-control-sm" type="number" min="0" name="min" placeholder="Min" value="<?= e($min) ?>"><input class="form-control form-control-sm" type="number" min="0" name="max" placeholder="Max" value="<?= e($max) ?>"></div>
        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="instock" value="1" id="instock" <?= !empty($_GET['instock']) ? 'checked' : '' ?>><label class="form-check-label small" for="instock">In stock only</label></div>
        <button class="btn btn-primary btn-sm w-100">Apply filters</button></form>
      <?php if ($brands): ?><div class="box"><h6>Brands</h6><div class="cat"><?php foreach ($brands as $b): ?><a href="<?= e(qs(['brand' => $b['slug']], ['page'])) ?>" class="<?= $brandSlug === $b['slug'] ? 'on' : '' ?>"><?= e($b['name']) ?><small class="text-muted"><?= (int)$b['n'] ?></small></a><?php endforeach; ?></div></div><?php endif; ?>
    </aside>
    <section class="col-lg-9">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h1 class="h4 mb-0"><?= e($heading) ?></h1><small class="text-muted"><?= num($total) ?> product<?= $total == 1 ? '' : 's' ?> found</small></div>
        <form method="get" class="d-flex align-items-center gap-2"><?php foreach ($_GET as $k => $v) if ($k !== 'sort' && $k !== 'page' && is_string($v)): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endif; ?>
          <label class="small text-muted">Sort by</label><select name="sort" class="form-select form-select-sm" onchange="this.form.submit()"><?php foreach (['popular' => 'Popularity', 'newest' => 'Newest', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'rating' => 'Top rated'] as $k => $l): ?><option value="<?= $k ?>" <?= $sort === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></form>
      </div>
      <?php if ($items): ?><div class="grid-shop"><?php foreach ($items as $p) echo product_card($p); ?></div><?= pager($total, $per) ?>
      <?php else: ?><div class="box empty"><i class="bi bi-search"></i><h5>No products found</h5><p class="mb-3">Try different keywords or clear some filters.</p><a href="<?= url('shop.php') ?>" class="btn btn-primary">Browse all products</a></div><?php endif; ?>
    </section>
  </div>
</div>
<?php store_footer();
