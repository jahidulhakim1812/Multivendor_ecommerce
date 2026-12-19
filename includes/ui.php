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
function user_avatar(array $u, string $cls): string {
    $content = !empty($u['profile_image']) ? '<img src="' . e(upload_url($u['profile_image'])) . '" alt="" loading="lazy">' : '<i class="bi bi-person-fill" aria-hidden="true"></i>';
    return '<span class="' . e($cls) . '">' . $content . '</span>';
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
    $h .= '<div class="pact"><button type="button" class="' . ($wish ? 'on' : '') . '" data-wish="' . (int)$p['id'] . '" title="Wishlist" aria-label="Add to wishlist"><i class="bi bi-heart' . ($wish ? '-fill' : '') . '"></i></button></div>';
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
        ? '<img src="' . e(upload_url($logo)) . '?v=2" alt="' . e(site_name()) . '" class="site-brand-logo">'
        : '<span class="brand-mark"><i class="bi bi-bag-heart-fill"></i></span>';
}

/* ================= STOREFRONT LAYOUT ================= */
function store_header(string $title = '', string $active = ''): void {
    $cats = all('SELECT id, name, slug, icon FROM categories WHERE active = 1 AND parent_id IS NULL ORDER BY sort_order, name');
    $cu = current_user('customer');
    $wc = $cu ? (int)val('SELECT COUNT(*) FROM wishlists WHERE user_id = ?', [$cu['id']]) : 0;
    $tab = ($title ? $title . ' — ' : '') . site_name();
    $nav = ['home' => ['index.php', 'bi-house', 'Home'], 'flash' => ['shop.php?view=flash', 'bi-lightning-charge-fill', 'Flash Sale'], 'sellers' => ['sellers.php', 'bi-shop', 'All Sellers'],
            'new' => ['shop.php?view=new', 'bi-box-seam', 'New Arrivals'], 'brands' => ['brands.php', 'bi-tags', 'Brands'], 'offers' => ['shop.php?view=offers', 'bi-gift', 'Offers']];
    ?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($tab) ?></title>
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<link rel="icon" type="image/png" href="<?= e(upload_url(setting('site_logo', 'mimshop-logo.png'))) ?>?v=2">
<link rel="stylesheet" href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>">
<link rel="stylesheet" href="<?= asset('css/store.css') ?>?v=18">
<script>window.MS={base:<?= json_encode(BASE) ?>,currency:<?= json_encode(setting('currency_symbol', '৳')) ?>};</script>
</head><body class="store">
<header class="mainbar"><div class="container d-flex align-items-center gap-3 py-3">
  <a href="<?= url('index.php') ?>" class="brand text-decoration-none"><?= site_brand_mark() ?><span><b><?= e(site_name()) ?></b><small><?= e(setting('brand_sub', 'Multi-Vendor E-Commerce')) ?></small></span></a>
  <form class="searchbar flex-grow-1 d-none d-md-flex" action="<?= url('shop.php') ?>" method="get">
    <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search for products, brands and more..." aria-label="Search"><button aria-label="Search"><i class="bi bi-search"></i></button>
  </form>
  <nav class="hicons ms-auto">
    <a href="<?= url('wishlist.php') ?>"><i class="bi bi-heart"></i><span class="d-none d-lg-block">Wishlist</span><em data-count="wish"<?= $wc ? '' : ' hidden' ?>><?= $wc ?></em></a>
    <a href="<?= url('cart.php') ?>" data-bs-toggle="offcanvas" data-bs-target="#cartDrawer" aria-controls="cartDrawer"><i class="bi bi-cart3"></i><span class="d-none d-lg-block">Cart</span><em data-count="cart"<?= cart_count() ? '' : ' hidden' ?>><?= cart_count() ?></em></a>
    <?php if ($cu): ?>
      <div class="dropdown"><button type="button" data-bs-toggle="dropdown" aria-expanded="false" class="acct"><i class="bi bi-person-circle"></i><span class="acct-label"><?= e(explode(' ', $cu['name'])[0]) ?></span><i class="bi bi-chevron-down acct-chevron"></i></button>
        <ul class="dropdown-menu dropdown-menu-end account-menu">
          <li class="account-menu-user"><?= user_avatar($cu, 'account-menu-avatar') ?><span class="account-menu-identity"><strong><?= e($cu['name']) ?></strong><small><?= e($cu['email']) ?></small></span></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="<?= url('customer/account.php') ?>"><i class="bi bi-person-gear"></i>Profile settings</a></li>
          <li><a class="dropdown-item" href="<?= url('customer/orders.php') ?>"><i class="bi bi-box-seam"></i>My orders</a></li>
          <li><a class="dropdown-item" href="<?= url('wishlist.php') ?>"><i class="bi bi-heart"></i>Wishlist</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item account-menu-logout" href="<?= url('customer/logout.php') ?>"><i class="bi bi-box-arrow-right"></i>Log out</a></li>
        </ul></div>
    <?php else: ?>
      <div class="dropdown"><button type="button" data-bs-toggle="dropdown" aria-expanded="false" class="acct"><i class="bi bi-person-circle"></i><span class="acct-label">Login / Register</span><i class="bi bi-chevron-down acct-chevron"></i></button>
        <ul class="dropdown-menu dropdown-menu-end account-menu"><li><a class="dropdown-item" href="<?= url('login.php') ?>"><i class="bi bi-box-arrow-in-right"></i> Sign in</a></li><li><a class="dropdown-item" href="<?= url('register.php?role=customer') ?>"><i class="bi bi-person-plus"></i> Create customer account</a></li><li><a class="dropdown-item" href="<?= url('register.php?role=vendor') ?>"><i class="bi bi-shop"></i> Apply as a seller</a></li></ul></div>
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
  <div class="col-lg-4"><a href="<?= url() ?>" class="brand text-decoration-none mb-3 d-inline-flex"><?= site_brand_mark() ?><span><b><?= e(site_name()) ?></b><small><?= e(setting('brand_sub', 'Multi-Vendor E-Commerce')) ?></small></span></a>
    <p class="small opacity-75 mb-0"><?= e(setting('footer_about', 'A trusted multi-vendor marketplace in Bangladesh. Shop from multiple verified sellers with confidence.')) ?></p></div>
  <div class="col-6 col-lg-2"><h6>Quick Links</h6><ul><li><a href="<?= url() ?>">Home</a></li><li><a href="<?= url('shop.php') ?>">All Products</a></li><li><a href="<?= url('shop.php?view=flash') ?>">Flash Sale</a></li><li><a href="<?= url('shop.php?view=new') ?>">New Arrivals</a></li><li><a href="<?= url('shop.php?view=offers') ?>">Offers</a></li></ul></div>
  <div class="col-6 col-lg-2"><h6>For Sellers</h6><ul><li><a href="<?= url('register.php?role=vendor') ?>">Become a Seller</a></li><li><a href="<?= url('vendor/login.php') ?>">Seller Login</a></li><li><a href="<?= url('application-status.php') ?>">Application Status</a></li><li><a href="<?= url('page.php?slug=seller-guidelines') ?>">Seller Guidelines</a></li></ul></div>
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
            'Website' => [['banners', 'bi-images', 'Banners & slider', 0], ['pages', 'bi-file-text', 'Pages', 0], ['emails', 'bi-envelope-check', 'Email log', 0], ['settings', 'bi-gear', 'Settings', 0]],
            'Account' => [['profile', 'bi-person-gear', 'Profile settings', 0]],
        ];
    }
    $v = current_vendor();
    $new = $v ? (int)val("SELECT COUNT(*) FROM order_items WHERE vendor_id = ? AND status = 'pending'", [$v['id']]) : 0;
    return [
        'Store' => [['index', 'bi-speedometer2', 'Dashboard', 0], ['products', 'bi-box-seam', 'My products', 0], ['orders', 'bi-receipt', 'Orders', $new], ['reviews', 'bi-star', 'Reviews', 0]],
        'Money' => [['finance', 'bi-graph-up-arrow', 'Profit & loss', 0], ['expenses', 'bi-wallet2', 'Expenses', 0], ['payouts', 'bi-cash-coin', 'Payouts', 0]],
        'Account' => [['account', 'bi-person-circle', 'Profile settings', 0], ['profile', 'bi-shop', 'Store profile', 0]],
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
<link rel="icon" type="image/png" href="<?= e(upload_url(setting('site_logo', 'mimshop-logo.png'))) ?>?v=2">
<link rel="stylesheet" href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>">
<link rel="stylesheet" href="<?= asset('css/panel.css') ?>?v=13">
<script src="<?= asset('vendor/chartjs/chart.umd.js') ?>"></script>
</head><body class="panel theme-<?= $panel ?>">
<aside class="side" id="side">
  <div class="side-head"><a class="side-brand" href="<?= url($panel . '/index.php') ?>"><?= site_brand_mark() ?><span><b><?= e(site_name()) ?></b><small><?= $panel === 'admin' ? 'Super Admin' : 'Vendor Panel' ?></small></span></a><button type="button" class="sidebar-close" id="sidebarClose" aria-label="Close navigation"><i class="bi bi-x-lg"></i></button></div>
  <?php if ($v): ?><div class="side-store"><?= vendor_avatar($v) ?><div><b><?= e($v['store_name']) ?></b><small>Commission <?= e(rtrim(rtrim(number_format($v['commission_rate'], 2), '0'), '.')) ?>%</small></div></div><?php endif; ?>
  <nav><?php foreach ($menu as $group => $items): ?><div class="side-group"><?= e($group) ?></div>
    <?php foreach ($items as [$f, $ic, $label, $badge]): ?><a href="<?= url($panel . '/' . $f . '.php') ?>" class="<?= $active === $f ? 'on' : '' ?>"><i class="bi <?= $ic ?>"></i><span><?= e($label) ?></span><?php if ($badge): ?><em><?= $badge ?></em><?php endif; ?></a><?php endforeach; ?>
  <?php endforeach; ?></nav>
  <div class="side-foot"><a href="<?= url() ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View storefront</a><a href="<?= url($panel . '/logout.php') ?>"><i class="bi bi-box-arrow-left"></i> Sign out</a></div>
</aside>
<button type="button" class="sidebar-backdrop" id="sidebarBackdrop" aria-label="Close navigation"></button>
<div class="content">
  <header class="topnav"><button type="button" class="btn btn-light sidebar-toggle" id="sidebarToggle" aria-label="Toggle navigation" aria-controls="side" aria-expanded="true"><i class="bi bi-list"></i></button>
    <h1><?= e($title) ?></h1>
    <div class="dropdown ms-auto">
      <button type="button" class="who dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><?= user_avatar($u, 'panel-user-avatar') ?><span><?= e($u['name'] ?? '') ?></span></button>
      <ul class="dropdown-menu dropdown-menu-end panel-account-menu">
        <li class="panel-account-summary"><strong><?= e($u['name'] ?? '') ?></strong><small><?= e($u['email'] ?? '') ?></small></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="<?= url($panel === 'admin' ? 'admin/profile.php' : 'vendor/account.php') ?>"><i class="bi bi-person-gear"></i>Profile</a></li>
        <li><a class="dropdown-item panel-account-logout" href="<?= url($panel . '/logout.php') ?>"><i class="bi bi-box-arrow-right"></i>Log out</a></li>
      </ul>
    </div></header>
  <div class="page"><?= render_flash() ?>
<?php
}
function panel_footer(): void { ?></div></div>
<script src="<?= asset('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/panel.js') ?>?v=5"></script>
</body></html>
<?php }

/** A small stat card used on dashboards */
function stat_card(string $label, string $value, string $icon, string $tone = 'purple', string $sub = ''): string {
    return '<div class="col-6 col-xl-3"><div class="stat stat-' . $tone . '"><div class="ic"><i class="bi ' . $icon . '"></i></div><div><div class="lbl">' . e($label) . '</div><div class="val">' . $value . '</div>' . ($sub ? '<div class="sub">' . $sub . '</div>' : '') . '</div></div></div>';
}
function money_tone($n): string { return (float)$n < 0 ? 'text-danger' : 'text-success'; }
function csrf_meta_form(string $action, string $extra = ''): string { return '<form method="post" class="d-inline">' . csrf_field() . '<input type="hidden" name="action" value="' . e($action) . '">' . $extra; }
