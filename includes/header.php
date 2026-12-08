<?php
require_once __DIR__ . '/../config.php';
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$user = $_SESSION['user'] ?? null;
$currentPage = basename($_SERVER['PHP_SELF']);
$normalizedPath = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');
$panelSupportPages = ['finance.php', 'payouts.php'];
$customerPanel = $user && $user['role'] === 'customer'
    && (in_array($currentPage, ['my_orders.php', 'cart.php', 'wishlist.php'], true) || strpos($normalizedPath, '/customer/') !== false);
$adminPanel = $user && $user['role'] === 'admin'
    && (strpos($normalizedPath, '/admin/') !== false || in_array($currentPage, array_merge($panelSupportPages, ['reviews.php']), true));
$vendorPanel = $user && $user['role'] === 'vendor'
    && (strpos($normalizedPath, '/vendor/') !== false || in_array($currentPage, $panelSupportPages, true));
$panelLayout = $adminPanel || $vendorPanel || $customerPanel;
$panelClass = $user && $user['role'] === 'admin' ? 'admin-site' : ($user && $user['role'] === 'vendor' ? 'vendor-site' : 'customer-site');
$panelTitle = $user && $user['role'] === 'admin'
    ? 'Super Admin Console'
    : ($user && $user['role'] === 'vendor' ? 'Vendor Workspace' : 'Customer Account');

if ($panelLayout && $user['role'] === 'admin') {
    $panelLinks = [
        ['Overview', BASE . '/admin/dashboard.php', 'overview'],
        ['Vendor approvals', BASE . '/admin/vendors.php', 'vendors'],
        ['Categories', BASE . '/admin/categories.php', 'categories'],
        ['Hero slides', BASE . '/admin/sliders.php', 'slides'],
        ['Marketplace controls', BASE . '/admin/manage.php', 'controls'],
        ['Finances', BASE . '/finance.php', 'finances'],
        ['Payouts', BASE . '/payouts.php', 'payouts'],
        ['Reviews', BASE . '/reviews.php', 'reviews']
    ];
} elseif ($panelLayout && $user['role'] === 'vendor') {
    $panelLinks = [
        ['Overview', BASE . '/vendor/dashboard.php', 'overview'],
        ['My products', BASE . '/vendor/my_products.php', 'products'],
        ['Add product', BASE . '/vendor/product_form.php', 'add'],
        ['Orders', BASE . '/vendor/orders.php', 'orders'],
        ['Profit & loss', BASE . '/finance.php', 'finances'],
        ['Payouts', BASE . '/payouts.php', 'payouts']
    ];
} elseif ($panelLayout) {
    $panelLinks = [
        ['Overview', BASE . '/customer/dashboard.php', 'overview'],
        ['My orders', BASE . '/my_orders.php', 'orders'],
        ['Cart', BASE . '/cart.php', 'cart'],
        ['Wishlist', BASE . '/wishlist.php', 'wishlist']
    ];
}
$panelIcons = [
    'overview' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"></rect><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"></rect><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"></rect><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"></rect></svg>',
    'vendors' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="9" cy="8" r="3"></circle><path d="M3.5 19v-1.5A4.5 4.5 0 0 1 8 13h2a4.5 4.5 0 0 1 4.5 4.5V19zM16 5.5a3 3 0 0 1 0 5.8M17 13h1a3 3 0 0 1 3 3v3h-4"></path></svg>',
    'categories' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 5.5h7v6H4zM14 5.5h6v6h-6zM4 14.5h7v4H4zM14 14.5h6v4h-6z"></path></svg>',
    'slides' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3.5" y="4.5" width="17" height="15" rx="2"></rect><circle cx="9" cy="10" r="1.5"></circle><path d="m5 17 4.5-4 3 2.5 2.5-2 4 3.5"></path></svg>',
    'controls' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 6h16M4 12h16M4 18h16"></path><circle cx="9" cy="6" r="2"></circle><circle cx="15" cy="12" r="2"></circle><circle cx="8" cy="18" r="2"></circle></svg>',
    'finances' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 19.5h16M6.5 16V11M12 16V5M17.5 16V8"></path></svg>',
    'payouts' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3.5" y="5" width="17" height="14" rx="2"></rect><path d="M3.5 9h17M7 14h4"></path></svg>',
    'reviews' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z"></path></svg>',
    'products' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3z"></path><path d="m4.5 7.7 7.5 4.4 7.5-4.4M12 12v8.5"></path></svg>',
    'add' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="8.5"></circle><path d="M12 8v8M8 12h8"></path></svg>',
    'orders' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 4.5h14v16H5zM8 8h8M8 12h8M8 16h5"></path><path d="m3 7 2-2"></path></svg>',
    'cart' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 1.9-1.4L22 8H6"></path><circle cx="9.5" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle></svg>',
    'wishlist' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.5 8.8c0 4.2-8.5 10-8.5 10s-8.5-5.8-8.5-10a4.5 4.5 0 0 1 8.5-2 4.5 4.5 0 0 1 8.5 2z"></path></svg>'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Multi Shop</title>
<link rel="stylesheet" href="<?= BASE ?>/assets/style.css">
</head>
<body class="<?= $panelLayout ? 'panel-site ' . e($panelClass) : '' ?>">
<?php if ($panelLayout): ?>
<div class="admin-layout">
  <aside class="admin-sidebar" id="panel-sidebar" aria-label="<?= e($panelTitle) ?> navigation">
    <div class="admin-sidebar-top">
      <a class="admin-sidebar-brand" href="<?= e($panelLinks[0][1]) ?>">
        <span class="admin-brand-mark">M</span>
        <span><strong>Multi Shop</strong><small><?= e(strtoupper($panelTitle)) ?></small></span>
      </a>
      <span class="admin-sidebar-label">WORKSPACE</span>
      <nav class="admin-sidebar-nav" aria-label="<?= e($panelTitle) ?> navigation">
        <?php foreach ($panelLinks as [$label, $href, $icon]): ?>
          <a class="<?= $currentPage === basename(parse_url($href, PHP_URL_PATH)) ? 'is-active' : '' ?>" href="<?= e($href) ?>" aria-label="<?= e($label) ?>" title="<?= e($label) ?>"><span class="admin-nav-icon"><?= $panelIcons[$icon] ?></span><span class="admin-nav-label"><?= e($label) ?></span></a>
        <?php endforeach; ?>
      </nav>
    </div>
    <div class="admin-sidebar-bottom">
      <a class="admin-sidebar-store" href="<?= BASE ?>/index.php"><span class="admin-store-icon" aria-hidden="true">↗</span><span class="admin-store-label"><?= $user['role'] === 'customer' ? 'Browse storefront' : 'View storefront' ?></span></a>
      <div class="admin-sidebar-profile">
        <span class="admin-profile-avatar" aria-hidden="true"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span>
        <span class="admin-profile-name"><strong><?= e($user['name']) ?></strong><small><?= e(ucfirst($user['role'])) ?></small></span>
        <a class="admin-profile-logout" href="<?= BASE ?>/logout.php">Logout</a>
      </div>
    </div>
  </aside>
  <div class="admin-main-shell">
    <header class="admin-topbar">
      <div class="admin-topbar-heading">
        <button class="admin-sidebar-toggle" type="button" aria-controls="panel-sidebar" aria-expanded="true" aria-label="Collapse navigation" title="Collapse navigation">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 6h16M4 12h16M4 18h16"></path><path class="toggle-chevron" d="m15 8-4 4 4 4"></path></svg>
        </button>
        <span class="admin-topbar-label"><?= e($panelTitle) ?></span>
      </div>
      <span class="admin-topbar-user"><?= e($user['name']) ?></span>
    </header>
<?php else: ?>
<header class="site-header">
<nav class="nav" aria-label="Main navigation">
  <a class="logo" href="<?= BASE ?>/index.php"><span>M</span> <strong>Multi Shop</strong></a>
  <form class="header-search" method="get" action="<?= BASE ?>/index.php" role="search">
    <label class="sr-only" for="header-search">Search products</label>
    <input id="header-search" type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search products...">
    <button type="submit" aria-label="Search">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg>
      <span>Search</span>
    </button>
  </form>
  <div class="links store-links" aria-label="Shop sections">
    <a class="nav-home" href="<?= BASE ?>/index.php">Home</a>
    <a href="<?= BASE ?>/index.php#category-section">Categories</a>
    <?php if (isset($flashProducts) && $flashProducts): ?><a href="<?= BASE ?>/index.php#flash-sale">Flash sale</a><?php endif; ?>
    <?php if (isset($featuredProducts) && $featuredProducts): ?><a href="<?= BASE ?>/index.php#favourites">Favourites</a><?php endif; ?>
    <?php if (isset($popularProducts) && $popularProducts): ?><a href="<?= BASE ?>/index.php#popular">Popular</a><?php endif; ?>
    <a href="<?= BASE ?>/index.php#latest-products">Latest products</a>
  </div>
  <div class="links nav-account">
    <?php if (!$user || $user['role'] === 'customer'): ?>
      <a class="header-cart" href="<?= BASE ?>/cart.php" aria-label="Shopping cart<?= $cartCount > 0 ? ', ' . $cartCount . ' items' : '' ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L22 8H6"></path><circle cx="9.5" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle></svg>
        <?php if ($cartCount > 0): ?><span class="cart-count"><?= $cartCount ?></span><?php endif; ?>
      </a>
    <?php endif; ?>
    <?php if (!$user): ?>
      <a href="<?= BASE ?>/login.php">Login</a> <a href="<?= BASE ?>/vendor/login.php">Seller login</a>
      <a class="nav-cta" href="<?= BASE ?>/register.php">Create account</a>
    <?php else: ?>
      <?php if ($user['role'] === 'customer'): ?>
        <a href="<?= BASE ?>/customer/dashboard.php">My Account</a>
      <?php elseif ($user['role'] === 'vendor'): ?>
        <a href="<?= BASE ?>/vendor/dashboard.php">Vendor Panel</a>
      <?php endif; ?>
      <a href="<?= BASE ?>/logout.php">Logout</a>
    <?php endif; ?>
  </div>
</nav>
</header>
<?php endif; ?>
<div class="container">
