<?php
const PRODUCT_SELECT = "SELECT p.*, c.name AS cat_name, c.slug AS cat_slug, c.icon AS cat_icon, c.color AS cat_color, v.store_name, v.slug AS store_slug, b.name AS brand_name
    FROM products p JOIN categories c ON c.id = p.category_id JOIN vendors v ON v.id = p.vendor_id LEFT JOIN brands b ON b.id = p.brand_id";
const VISIBLE = "p.status = 'active' AND v.status = 'active'";

function stars($avg, $count = null, bool $compact = true): string {
    $avg = (float)$avg;
    if ($compact) return '<span class="rate"><i class="bi bi-star-fill"></i> ' . number_format($avg, 1) . ($count !== null ? ' <small>(' . e(short_k($count)) . ')</small>' : '') . '</span>';
    $h = '<span class="stars">';
    for ($i = 1; $i <= 5; $i++) $h .= '<i class="bi bi-star' . ($avg >= $i ? '-fill' : ($avg >= $i - 0.5 ? '-half' : '')) . '"></i>';
    return $h . '</span>';
}
/** Product image, or a coloured icon tile when the vendor has not uploaded a photo yet */
function thumb(array $p, string $cls = ''): string {
    if (!empty($p['image'])) return '<img src="' . e(upload_url($p['image'])) . '" alt="' . e($p['name']) . '" loading="lazy" class="' . $cls . '">';
    $c = hex_ok($p['cat_color'] ?? '#2563eb');
    return '<div class="ph ' . $cls . '" style="--c:' . $c . '"><i class="bi ' . e(icon_ok($p['cat_icon'] ?? 'bi-bag')) . '"></i></div>';
}
function product_url(array $p): string { return url('product.php?slug=' . urlencode($p['slug'])); }
function wishlist_ids(): array {
    static $ids = null;
    if ($ids === null) { $u = current_user('customer'); $ids = $u ? array_map('intval', array_column(all('SELECT product_id FROM wishlists WHERE user_id = ?', [$u['id']]), 'product_id')) : []; }
    return $ids;
}
function product_card(array $p, bool $flash = false): string {
    $d = discount_pct($p); $price = eff_price($p);
    $wish = in_array((int)$p['id'], wishlist_ids());
    $h = '<div class="pcard' . ($p['stock'] < 1 ? ' soldout' : '') . '"><a href="' . e(product_url($p)) . '" class="pimg">';
    if ($d) $h .= '<span class="dbadge">-' . $d . '%</span>';
    if ($p['stock'] < 1) $h .= '<span class="sbadge">Sold out</span>';
    $h .= thumb($p) . '</a>';
    $h .= '<div class="pact"><button type="button" class="' . ($wish ? 'on' : '') . '" data-wish="' . (int)$p['id'] . '" title="Wishlist"><i class="bi bi-heart' . ($wish ? '-fill' : '') . '"></i></button><button type="button" data-compare="' . (int)$p['id'] . '" title="Compare"><i class="bi bi-arrow-left-right"></i></button></div>';
    $h .= '<div class="pbody"><a href="' . e(product_url($p)) . '" class="pname">' . e($p['name']) . '</a>';
    $h .= '<div class="pprice"><b>' . e(money($price)) . '</b>' . ($d ? ' <s>' . e(money($p['price'])) . '</s>' : '') . '</div>';
    $h .= '<div class="pfoot">' . stars($p['rating_avg'], $p['rating_count']) . '<button type="button" class="btn-cart" data-add="' . (int)$p['id'] . '" title="Add to cart"' . ($p['stock'] < 1 ? ' disabled' : '') . '><i class="bi bi-cart3"></i></button></div></div></div>';
    return $h;
}
function vendor_avatar(array $v, string $cls = ''): string {
    if (!empty($v['logo'])) return '<img src="' . e(upload_url($v['logo'])) . '" alt="' . e($v['store_name']) . '" class="vavatar ' . $cls . '">';
    $c = hex_ok($v['color'] ?? '#2563eb');
    return '<span class="vavatar ' . $cls . '" style="background:' . $c . '"><i class="bi ' . e(icon_ok($v['icon'] ?? 'bi-shop')) . '"></i></span>';
}
function site_brand_mark(): string {
    $logo = setting('site_logo');
    return $logo
        ? '<img src="' . e(upload_url($logo)) . '" alt="' . e(site_name()) . '" class="site-brand-logo">'
        : '<span class="brand-mark"><i class="bi bi-bag-heart-fill"></i></span>';
}

/* ================= STOREFRONT LAYOUT ================= */
function store_header(string $title = '', string $active = ''): void {
    $cats = all('SELECT id, name, slug, icon FROM categories WHERE active = 1 AND parent_id IS NULL ORDER BY sort_order, name');
    $cu = current_user('customer');
    $wc = $cu ? (int)val('SELECT COUNT(*) FROM wishlists WHERE user_id = ?', [$cu['id']]) : 0;
    $cc = count($_SESSION['compare'] ?? []);
    $tab = ($title ? $title . ' — ' : '') . site_name();
    $nav = ['home' => ['index.php', 'bi-house', 'Home'], 'flash' => ['shop.php?view=flash', 'bi-lightning-charge-fill', 'Flash Sale'], 'sellers' => ['sellers.php', 'bi-shop', 'All Sellers'],
            'new' => ['shop.php?view=new', 'bi-box-seam', 'New Arrivals'], 'brands' => ['brands.php', 'bi-tags', 'Brands'], 'offers' => ['shop.php?view=offers', 'bi-gift', 'Offers']];
    ?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($tab) ?></title>
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<link rel="icon" type="image/png" href="<?= e(upload_url(setting('site_logo', 'mimshop-logo.png'))) ?>">
<link rel="stylesheet" href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>">
<link rel="stylesheet" href="<?= asset('css/store.css') ?>?v=9">
<script>window.MS={base:<?= json_encode(BASE) ?>,currency:<?= json_encode(setting('currency_symbol', '৳')) ?>};</script>
</head><body class="store">
<header class="mainbar"><div class="container d-flex align-items-center gap-3 py-3">
  <a href="<?= url('index.php') ?>" class="brand text-decoration-none"><?= site_brand_mark() ?><?php if (!setting('site_logo')): ?><span><b><?= e(site_name()) ?></b><small><?= e(setting('brand_sub', 'Multi-Vendor E-Commerce')) ?></small></span><?php endif; ?></a>
  <form class="searchbar flex-grow-1 d-none d-md-flex" action="<?= url('shop.php') ?>" method="get">
    <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search for products, brands and more..." aria-label="Search"><button aria-label="Search"><i class="bi bi-search"></i></button>
  </form>
  <nav class="hicons ms-auto">
    <a href="<?= url('compare.php') ?>" class="d-none d-lg-flex"><i class="bi bi-arrow-left-right"></i><span>Compare</span><em data-count="compare"<?= $cc ? '' : ' hidden' ?>><?= $cc ?></em></a>
    <a href="<?= url('wishlist.php') ?>"><i class="bi bi-heart"></i><span class="d-none d-lg-block">Wishlist</span><em data-count="wish"<?= $wc ? '' : ' hidden' ?>><?= $wc ?></em></a>
    <a href="<?= url('cart.php') ?>" data-bs-toggle="offcanvas" data-bs-target="#cartDrawer" aria-controls="cartDrawer"><i class="bi bi-cart3"></i><span class="d-none d-lg-block">Cart</span><em data-count="cart"<?= cart_count() ? '' : ' hidden' ?>><?= cart_count() ?></em></a>
    <?php if ($cu): ?>
      <div class="dropdown"><a href="#" data-bs-toggle="dropdown" class="acct"><i class="bi bi-person-circle"></i><span class="d-none d-lg-block"><?= e(explode(' ', $cu['name'])[0]) ?> <i class="bi bi-chevron-down small"></i></span></a>
        <ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="<?= url('customer/account.php') ?>">My account</a></li><li><a class="dropdown-item" href="<?= url('customer/orders.php') ?>">My orders</a></li><li><a class="dropdown-item" href="<?= url('wishlist.php') ?>">Wishlist</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="<?= url('customer/logout.php') ?>">Sign out</a></li></ul></div>
    <?php else: ?>
      <a href="<?= url('login.php') ?>" class="acct"><i class="bi bi-person-circle"></i><span class="d-none d-lg-block">Login / Register <i class="bi bi-chevron-down small"></i></span></a>
    <?php endif; ?>
  </nav>
</div>
<div class="container d-md-none pb-3"><form class="searchbar d-flex" action="<?= url('shop.php') ?>" method="get"><input type="search" name="q" placeholder="Search products..." value="<?= e($_GET['q'] ?? '') ?>"><button><i class="bi bi-search"></i></button></form></div>
<div class="navrow"><div class="container d-flex align-items-center gap-4">
  <div class="dropdown"><button class="allcats dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-list-ul"></i> All Categories</button>
    <ul class="dropdown-menu catmenu"><?php foreach ($cats as $c): ?><li><a class="dropdown-item" href="<?= url('shop.php?cat=' . $c['slug']) ?>"><i class="bi <?= e($c['icon']) ?>"></i> <?= e($c['name']) ?></a></li><?php endforeach; ?></ul></div>
  <ul class="mainnav list-unstyled mb-0 d-flex gap-4 overflow-auto">
    <?php foreach ($nav as $k => [$href, $ic, $label]): ?><li><a href="<?= url($href) ?>" class="<?= $active === $k ? 'on' : '' ?>"><i class="bi <?= $ic ?>"></i> <?= $label ?></a></li><?php endforeach; ?>
  </ul></div></div>
</header>
  <div class="offcanvas offcanvas-end cart-drawer" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerLabel">
    <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="cartDrawerLabel">Your cart <span class="cart-drawer-count" data-cart-count><?= cart_count() ?></span></h2>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close cart"></button>
    </div>
    <div class="offcanvas-body p-0"><div class="cart-drawer-items" id="cartDrawerItems" aria-live="polite"><div class="cart-drawer-message">Loading your cart…</div></div></div>
    <div class="cart-drawer-footer">
      <div class="cart-drawer-total"><span>Subtotal</span><b data-cart-subtotal>—</b></div>
      <div class="cart-drawer-total cart-drawer-discount" data-cart-discount-row hidden><span>Discount</span><b data-cart-discount></b></div>
      <div class="cart-drawer-total cart-drawer-grand"><span>Estimated total</span><b data-cart-total>—</b></div>
      <a class="btn btn-outline-primary w-100" href="<?= url('cart.php') ?>">View cart</a>
      <a class="btn btn-primary w-100" href="<?= url('checkout.php') ?>" data-cart-checkout>Checkout</a>
    </div>
  </div>
<main>
<?php $f = render_flash(); if ($f): ?><div class="container mt-3"><?= $f ?></div><?php endif; ?>
<?php
}

function store_footer(): void {
    $cats = all('SELECT name, slug FROM categories WHERE active = 1 AND parent_id IS NULL ORDER BY sort_order, name LIMIT 6');
    $pages = all('SELECT slug, title FROM pages WHERE active = 1 ORDER BY id');
    ?></main>
<footer class="sitefooter"><div class="container"><div class="row g-4 py-4">
  <div class="col-lg-4"><a href="<?= url() ?>" class="brand text-decoration-none mb-3 d-inline-flex"><?= site_brand_mark() ?><?php if (!setting('site_logo')): ?><span><b><?= e(site_name()) ?></b><small><?= e(setting('brand_sub', 'Multi-Vendor E-Commerce')) ?></small></span><?php endif; ?></a>
    <p class="small opacity-75 mb-0"><?= e(setting('footer_about', 'A trusted multi-vendor marketplace in Bangladesh. Shop from multiple verified sellers with confidence.')) ?></p></div>
  <div class="col-6 col-lg-2"><h6>Quick Links</h6><ul><li><a href="<?= url() ?>">Home</a></li><li><a href="<?= url('shop.php') ?>">All Products</a></li><li><a href="<?= url('shop.php?view=flash') ?>">Flash Sale</a></li><li><a href="<?= url('shop.php?view=new') ?>">New Arrivals</a></li><li><a href="<?= url('shop.php?view=offers') ?>">Offers</a></li></ul></div>
  <div class="col-6 col-lg-2"><h6>For Sellers</h6><ul><li><a href="<?= url('become-seller.php') ?>">Become a Seller</a></li><li><a href="<?= url('vendor/login.php') ?>">Seller Login</a></li><li><a href="<?= url('application-status.php') ?>">Application Status</a></li><li><a href="<?= url('page.php?slug=seller-guidelines') ?>">Seller Guidelines</a></li></ul></div>
  <div class="col-6 col-lg-2"><h6>Customer Care</h6><ul><li><a href="<?= url('page.php?slug=help-support') ?>">Help &amp; Support</a></li><li><a href="<?= url('track-order.php') ?>">Track Your Order</a></li><?php foreach ($pages as $pg) if (in_array($pg['slug'], ['return-refund', 'privacy-policy', 'terms-conditions'])): ?><li><a href="<?= url('page.php?slug=' . $pg['slug']) ?>"><?= e($pg['title']) ?></a></li><?php endif; ?></ul></div>
  <div class="col-6 col-lg-2"><h6>Account</h6><ul><li><a href="<?= url('login.php') ?>">Customer Login</a></li><li><a href="<?= url('register.php') ?>">Create Account</a></li><li><a href="<?= url('customer/orders.php') ?>">My Orders</a></li><li><a href="<?= url('admin/login.php') ?>">Admin</a></li></ul></div>
</div>
<div class="d-flex flex-wrap justify-content-between align-items-center border-top border-light border-opacity-10 py-3 small gap-2">
  <span>&copy; <?= date('Y') ?> <?= e(site_name()) ?>. All Rights Reserved.</span>
  <span class="pays"><b>VISA</b><b>MasterCard</b><b class="bk">bKash</b><b class="ng">Nagad</b><b>COD</b></span></div></div></footer>
<div class="toast-wrap"><div id="msToast" class="toast align-items-center text-bg-dark border-0" role="status"><div class="d-flex"><div class="toast-body" id="msToastBody"></div><button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div></div>
<script src="<?= asset('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/store.js') ?>?v=5"></script>
</body></html>
<?php
}

/* ================= PANEL LAYOUT (admin + vendor) ================= */
function panel_menu(string $panel): array {
    if ($panel === 'admin') {
        $pa = (int)val("SELECT COUNT(*) FROM vendor_applications WHERE status = 'pending'");
        $pp = (int)val("SELECT COUNT(*) FROM products WHERE status = 'pending'");
        $po = (int)val("SELECT COUNT(*) FROM payouts WHERE status = 'requested'");
        return [
            'Overview' => [['index', 'bi-speedometer2', 'Dashboard', 0]],
            'Marketplace' => [['applications', 'bi-person-plus', 'Seller applications', $pa], ['vendors', 'bi-shop', 'Vendors', 0], ['products', 'bi-box-seam', 'Products', $pp], ['categories', 'bi-grid', 'Categories', 0], ['brands', 'bi-tags', 'Brands', 0]],
            'Sales' => [['orders', 'bi-receipt', 'Orders', 0], ['customers', 'bi-people', 'Customers', 0], ['reviews', 'bi-chat-square-text', 'Reviews', 0], ['coupons', 'bi-ticket-perforated', 'Coupons', 0]],
            'Finance' => [['finance', 'bi-graph-up-arrow', 'Profit & loss', 0], ['payouts', 'bi-cash-coin', 'Vendor payouts', $po]],
            'Website' => [['banners', 'bi-images', 'Banners & slider', 0], ['pages', 'bi-file-text', 'Pages', 0], ['subscribers', 'bi-envelope-paper', 'Subscribers', 0], ['emails', 'bi-envelope-check', 'Email log', 0], ['settings', 'bi-gear', 'Settings', 0]],
        ];
    }
    $v = current_vendor();
    $new = $v ? (int)val("SELECT COUNT(*) FROM order_items WHERE vendor_id = ? AND status = 'pending'", [$v['id']]) : 0;
    return [
        'Store' => [['index', 'bi-speedometer2', 'Dashboard', 0], ['products', 'bi-box-seam', 'My products', 0], ['orders', 'bi-receipt', 'Orders', $new], ['reviews', 'bi-star', 'Reviews', 0]],
        'Money' => [['finance', 'bi-graph-up-arrow', 'Profit & loss', 0], ['expenses', 'bi-wallet2', 'Expenses', 0], ['payouts', 'bi-cash-coin', 'Payouts', 0]],
        'Account' => [['profile', 'bi-person-gear', 'Store profile', 0]],
    ];
}
function panel_header(string $panel, string $title, string $active): void {
    $u = current_user($panel === 'admin' ? 'admin' : 'vendor');
    $v = $panel === 'vendor' ? current_vendor() : null;
    $menu = panel_menu($panel);
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> — <?= $panel === 'admin' ? 'Super Admin' : 'Vendor Panel' ?> · <?= e(site_name()) ?></title>
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<link rel="icon" type="image/png" href="<?= e(upload_url(setting('site_logo', 'mimshop-logo.png'))) ?>">
<link rel="stylesheet" href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>">
<link rel="stylesheet" href="<?= asset('css/panel.css') ?>?v=7">
<script src="<?= asset('vendor/chartjs/chart.umd.js') ?>"></script>
</head><body class="panel theme-<?= $panel ?>">
<aside class="side" id="side">
  <a class="side-brand" href="<?= url($panel . '/index.php') ?>"><?= site_brand_mark() ?><span><?php if (!setting('site_logo')): ?><b><?= e(site_name()) ?></b><?php endif; ?><small><?= $panel === 'admin' ? 'Super Admin' : 'Vendor Panel' ?></small></span></a>
  <?php if ($v): ?><div class="side-store"><?= vendor_avatar($v) ?><div><b><?= e($v['store_name']) ?></b><small>Commission <?= e(rtrim(rtrim(number_format($v['commission_rate'], 2), '0'), '.')) ?>%</small></div></div><?php endif; ?>
  <nav><?php foreach ($menu as $group => $items): ?><div class="side-group"><?= e($group) ?></div>
    <?php foreach ($items as [$f, $ic, $label, $badge]): ?><a href="<?= url($panel . '/' . $f . '.php') ?>" class="<?= $active === $f ? 'on' : '' ?>"><i class="bi <?= $ic ?>"></i><span><?= e($label) ?></span><?php if ($badge): ?><em><?= $badge ?></em><?php endif; ?></a><?php endforeach; ?>
  <?php endforeach; ?></nav>
  <div class="side-foot"><a href="<?= url() ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View storefront</a><a href="<?= url($panel . '/logout.php') ?>"><i class="bi bi-box-arrow-left"></i> Sign out</a></div>
</aside>
<div class="content">
  <header class="topnav"><button class="btn btn-light d-lg-none" onclick="document.getElementById('side').classList.toggle('open')"><i class="bi bi-list"></i></button>
    <h1><?= e($title) ?></h1>
    <div class="ms-auto d-flex align-items-center gap-2"><span class="who"><i class="bi bi-person-circle"></i> <?= e($u['name'] ?? '') ?></span></div></header>
  <div class="page"><?= render_flash() ?>
<?php
}
function panel_footer(): void { ?></div></div>
<script src="<?= asset('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/panel.js') ?>?v=3"></script>
</body></html>
<?php }

/** A small stat card used on dashboards */
function stat_card(string $label, string $value, string $icon, string $tone = 'purple', string $sub = ''): string {
    return '<div class="col-6 col-xl-3"><div class="stat stat-' . $tone . '"><div class="ic"><i class="bi ' . $icon . '"></i></div><div><div class="lbl">' . e($label) . '</div><div class="val">' . $value . '</div>' . ($sub ? '<div class="sub">' . $sub . '</div>' : '') . '</div></div></div>';
}
function money_tone($n): string { return (float)$n < 0 ? 'text-danger' : 'text-success'; }
function csrf_meta_form(string $action, string $extra = ''): string { return '<form method="post" class="d-inline">' . csrf_field() . '<input type="hidden" name="action" value="' . e($action) . '">' . $extra; }
