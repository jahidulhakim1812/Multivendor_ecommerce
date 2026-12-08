</div>
<?php if ($panelLayout): ?>
<footer class="admin-footer">
  <span><strong>Multi Shop</strong> <?= e($panelTitle) ?></span>
  <span>Signed in as <?= e($user['name']) ?></span>
</footer>
</div>
</div>
<?php else: ?>
<footer class="footer">
  <div class="footer-main">
    <div class="footer-about">
      <a class="footer-brand" href="<?= BASE ?>/index.php"><span>M</span> Multi Shop</a>
      <p>Discover everyday finds from independent sellers, all in one place.</p>
    </div>

    <nav class="footer-links" aria-label="Explore">
      <h2>Explore</h2>
      <a href="<?= BASE ?>/index.php#category-section">Categories</a>
      <?php if (isset($flashProducts) && $flashProducts): ?><a href="<?= BASE ?>/index.php#flash-sale">Flash sale</a><?php endif; ?>
      <?php if (isset($popularProducts) && $popularProducts): ?><a href="<?= BASE ?>/index.php#popular">Popular products</a><?php endif; ?>
      <a href="<?= BASE ?>/index.php#latest-products">Latest products</a>
    </nav>

    <nav class="footer-links" aria-label="Your account">
      <h2>Your account</h2>
      <?php if (!$user): ?>
        <a href="<?= BASE ?>/login.php">Login</a>
        <a href="<?= BASE ?>/register.php">Create an account</a>
      <?php elseif ($user['role'] === 'customer'): ?>
        <a href="<?= BASE ?>/cart.php">Shopping cart</a>
        <a href="<?= BASE ?>/my_orders.php">My orders</a>
      <?php elseif ($user['role'] === 'vendor'): ?>
        <a href="<?= BASE ?>/vendor/dashboard.php">Vendor dashboard</a>
        <a href="<?= BASE ?>/vendor/my_products.php">My products</a>
      <?php else: ?>
        <a href="<?= BASE ?>/admin/dashboard.php">Admin dashboard</a>
      <?php endif; ?>
    </nav>

    <div class="footer-note">
      <h2>Shop with confidence</h2>
      <p>Browse products, compare prices, and order from trusted shops.</p>
      <a class="footer-browse" href="<?= BASE ?>/index.php#latest-products">Browse products <span aria-hidden="true">→</span></a>
    </div>
  </div>
  <div class="footer-bottom">
    <small>&copy; <?= date('Y') ?> Multi Shop. All rights reserved.</small>
    <small>Prices shown in Bangladeshi Taka (৳ BDT)</small>
  </div>
</footer>
<?php endif; ?>
<?php if ($panelLayout): ?>
<script>
document.querySelector('.admin-sidebar-toggle').addEventListener('click', function () {
  var layout = document.querySelector('.admin-layout');
  var expanded = this.getAttribute('aria-expanded') === 'true';
  layout.classList.toggle('sidebar-collapsed', expanded);
  this.setAttribute('aria-expanded', expanded ? 'false' : 'true');
  this.setAttribute('aria-label', expanded ? 'Expand navigation' : 'Collapse navigation');
  this.setAttribute('title', expanded ? 'Expand navigation' : 'Collapse navigation');
});
</script>
<?php endif; ?>
</body>
</html>
