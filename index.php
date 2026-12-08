<?php
require_once 'config.php';

$search = trim($_GET['q'] ?? '');
$cat = (int)($_GET['cat'] ?? 0);
$showAllCategories = ($_GET['categories'] ?? '') === 'all';

$sql = "SELECT p.*, u.shop_name FROM products p
        JOIN users u ON u.id = p.vendor_id
        WHERE u.status = 'approved' AND p.active=1";
$params = []; $types = '';
if ($search !== '') { $sql .= " AND p.name LIKE ?"; $params[] = "%$search%"; $types .= 's'; }
if ($cat > 0)       { $sql .= " AND p.category_id = ?"; $params[] = $cat; $types .= 'i'; }
$sql .= " ORDER BY p.id DESC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result();
$catsResult = $conn->query("SELECT * FROM categories ORDER BY name");
$cats = [];
while ($c = $catsResult->fetch_assoc()) {
  $cats[] = $c;
}
$visibleCategories = $showAllCategories ? $cats : array_slice($cats, 0, 6);

$heroSlides = [];
$heroSlideResult = $conn->query(
  "SELECT title, subtitle, image FROM homepage_slides
   WHERE is_active = 1 ORDER BY sort_order, id"
);
while ($row = $heroSlideResult->fetch_assoc()) $heroSlides[] = $row;

$heroProductImages = [];
$heroImagesResult = $conn->query(
  "SELECT p.name, p.image FROM products p
   JOIN users u ON u.id = p.vendor_id
   WHERE u.status = 'approved' AND p.active=1 AND p.stock > 0 AND p.image IS NOT NULL AND p.image <> ''
   ORDER BY p.id DESC LIMIT 3"
);
while ($row = $heroImagesResult->fetch_assoc()) $heroProductImages[] = $row;

$featuredProducts = [];
$featuredResult = $conn->query(
  "SELECT p.*, u.shop_name FROM products p
   JOIN users u ON u.id = p.vendor_id
   WHERE u.status = 'approved' AND p.active=1 AND p.stock > 0 AND p.is_featured = 1
   ORDER BY p.id DESC LIMIT 8"
);
while ($row = $featuredResult->fetch_assoc()) $featuredProducts[] = $row;

$flashProducts = [];
$flashResult = $conn->query(
  "SELECT p.*, u.shop_name FROM products p
   JOIN users u ON u.id = p.vendor_id
   WHERE u.status = 'approved' AND p.active=1 AND p.stock > 0
     AND p.is_flash_sale = 1 AND p.sale_price IS NOT NULL
   ORDER BY p.id DESC LIMIT 8"
);
while ($row = $flashResult->fetch_assoc()) $flashProducts[] = $row;

$popularProducts = [];
$popularResult = $conn->query(
  "SELECT p.*, u.shop_name, COALESCE(SUM(oi.quantity), 0) AS units_sold
   FROM products p
   JOIN users u ON u.id = p.vendor_id
   LEFT JOIN order_items oi ON oi.product_id = p.id
   WHERE u.status = 'approved' AND p.active=1 AND p.stock > 0
   GROUP BY p.id
   ORDER BY units_sold DESC, p.id DESC LIMIT 8"
);
while ($row = $popularResult->fetch_assoc()) $popularProducts[] = $row;

function renderProductCard($p) {
  $image = $p['image'] ? BASE . '/uploads/' . rawurlencode($p['image']) : '';
  $displayPrice = $p['is_flash_sale'] && $p['sale_price'] ? $p['sale_price'] : $p['price'];
  ?>
  <article class="card product-card">
    <a class="product-image" href="<?= BASE ?>/product.php?id=<?= (int)$p['id'] ?>">
      <?php if ($image): ?>
        <img src="<?= e($image) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
      <?php else: ?>
        <span class="placeholder-mark">M</span>
      <?php endif; ?>
      <?php if ((int)$p['stock'] < 1): ?>
        <span class="stock-label">Out of stock</span>
      <?php elseif ($p['is_flash_sale'] && $p['sale_price']): ?>
        <span class="sale-label">Sale</span>
      <?php endif; ?>
      <span class="product-arrow" aria-hidden="true">↗</span>
    </a>
    <div class="product-info">
      <div class="muted">Sold by <?= e($p['shop_name']) ?></div>
      <h3><a href="<?= BASE ?>/product.php?id=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a></h3>
      <div class="product-footer">
        <div>
          <?php if ($p['is_flash_sale'] && $p['sale_price']): ?>
            <del class="old-price"><?= taka($p['price']) ?></del>
          <?php endif; ?>
          <div class="price"><?= taka($displayPrice) ?></div>
        </div>
        <?php if ((int)$p['stock'] > 0): ?>
          <form method="post" action="<?= BASE ?>/cart.php"><?= csrf_field() ?>
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
            <button class="cart-button" type="submit" aria-label="Add <?= e($p['name']) ?> to cart">Add to cart</button>
          </form>
        <?php else: ?>
          <span class="stock-unavailable">Unavailable</span>
        <?php endif; ?>
      </div>
    </div>
  </article>
  <?php
}

include 'includes/header.php';
?>
<main class="home-page">
  <?php if ($heroSlides): ?>
    <section class="hero hero-slider" data-hero-slider aria-label="Featured promotions" aria-roledescription="carousel">
      <div class="hero-slides" data-hero-slides>
      <?php foreach ($heroSlides as $index => $slide): ?>
        <article class="hero-slide" aria-roledescription="slide" aria-label="<?= $index + 1 ?> of <?= count($heroSlides) ?>">
          <div class="hero-copy">
            <span class="eyebrow">The Multi Shop marketplace</span>
            <h1><?= e($slide['title']) ?></h1>
            <?php if ($slide['subtitle'] !== ''): ?><p><?= e($slide['subtitle']) ?></p><?php endif; ?>
            <a class="hero-explore-link" href="<?= BASE ?>/index.php#category-section">Explore collections <span aria-hidden="true">→</span></a>
          </div>
          <div class="hero-art hero-art-photo">
            <img src="<?= BASE ?>/uploads/<?= rawurlencode($slide['image']) ?>" alt="">
          </div>
        </article>
      <?php endforeach; ?>
      </div>
      <?php if (count($heroSlides) > 1): ?>
        <div class="hero-slider-controls" aria-label="Hero slide controls">
          <button type="button" class="hero-slide-arrow" data-slide-step="-1" aria-label="Previous slide">←</button>
          <?php foreach ($heroSlides as $index => $slide): ?>
            <button type="button" class="hero-slide-dot" data-slide-index="<?= $index ?>" aria-label="Show slide <?= $index + 1 ?>" <?= $index === 0 ? 'aria-current="true"' : '' ?>></button>
          <?php endforeach; ?>
          <button type="button" class="hero-slide-arrow" data-slide-step="1" aria-label="Next slide">→</button>
        </div>
      <?php endif; ?>
    </section>
  <?php else: ?>
    <section class="hero">
      <div class="hero-copy">
        <span class="eyebrow">The Multi Shop marketplace</span>
        <h1>Find your next<br><span>favorite thing.</span></h1>
        <p>Discover standout finds from independent shops. Browse collections, meet new sellers, and find something you will love.</p>
        <a class="hero-explore-link" href="<?= BASE ?>/index.php#category-section">Explore collections <span aria-hidden="true">→</span></a>
      </div>
      <div class="hero-art" aria-hidden="true">
        <div class="hero-art-glow"></div>
        <?php if ($heroProductImages): ?>
          <div class="hero-photo-grid hero-photo-count-<?= count($heroProductImages) ?>">
            <?php foreach ($heroProductImages as $index => $productImage): ?>
              <div class="hero-photo hero-photo-<?= $index + 1 ?>">
                <img src="<?= BASE ?>/uploads/<?= rawurlencode($productImage['image']) ?>" alt="" <?= $index > 0 ? 'loading="lazy"' : 'fetchpriority="high"' ?>>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="hero-orbit orbit-one"></div>
          <div class="hero-orbit orbit-two"></div>
          <div class="hero-art-shape hero-art-shape-one"></div>
          <div class="hero-art-shape hero-art-shape-two"></div>
          <div class="hero-bag">M</div>
        <?php endif; ?>
        <div class="hero-badge">
          <span>Collections</span>
          <strong><?= count($cats) ?></strong>
          <small>categories to explore</small>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <div class="store-metrics" aria-label="Marketplace overview">
    <a class="store-metric-cta" href="#category-section">
      <strong>Browse by interest</strong>
      <span>Explore <?= count($cats) ?> categories <b aria-hidden="true">→</b></span>
    </a>
    <a class="store-metric-cta" href="#latest-products">
      <strong>Find your next favorite</strong>
      <span>See the latest listings <b aria-hidden="true">→</b></span>
    </a>
    <a class="store-metric-cta" href="<?= BASE ?>/register.php">
      <strong>Have a shop?</strong>
      <span>Become a Multi Shop seller <b aria-hidden="true">→</b></span>
    </a>
  </div>

  <section class="category-section" id="category-section" aria-labelledby="category-title">
    <div class="section-heading">
      <div>
        <span class="eyebrow">A good place to start</span>
        <h2 id="category-title">Explore the collections</h2>
      </div>
      <a class="text-link" href="<?= BASE ?>/index.php<?= $showAllCategories ? '' : '?categories=all' ?>">
        <?= $showAllCategories ? 'Show fewer' : 'View all categories' ?> <span>→</span>
      </a>
    </div>
    <div class="category-grid">
      <?php foreach ($visibleCategories as $index => $c): ?>
        <a class="category-card category-<?= ($index % 5) + 1 ?> <?= $index < 2 ? 'category-featured' : 'category-small' ?> <?= !empty($c['image']) ? 'category-has-image' : '' ?>" href="<?= BASE ?>/index.php?cat=<?= (int)$c['id'] ?>">
          <?php if (!empty($c['image'])): ?>
            <img class="category-photo" src="<?= BASE ?>/uploads/<?= rawurlencode($c['image']) ?>" alt="" loading="lazy">
            <span class="category-overlay" aria-hidden="true"></span>
          <?php endif; ?>
          <span class="category-icon" aria-hidden="true"><?= e(strtoupper(substr($c['name'], 0, 1))) ?></span>
          <span class="category-name"><?= e($c['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php if ($search === '' && $cat === 0 && $flashProducts): ?>
  <section class="products-section sale-section" id="flash-sale" aria-labelledby="flash-title">
    <div class="section-heading">
      <div>
        <span class="eyebrow">Limited-time deals</span>
        <h2 id="flash-title">Flash sale</h2>
      </div>
      <a class="text-link" href="#latest-products">Shop deals <span>→</span></a>
    </div>
    <div class="grid product-grid">
      <?php foreach ($flashProducts as $p) renderProductCard($p); ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($search === '' && $cat === 0 && $featuredProducts): ?>
  <section class="products-section" id="favourites" aria-labelledby="featured-title">
    <div class="section-heading">
      <div>
        <span class="eyebrow">Customer favourites</span>
        <h2 id="featured-title">Favourite products</h2>
      </div>
      <a class="text-link" href="#latest-products">View products <span>→</span></a>
    </div>
    <div class="grid product-grid">
      <?php foreach ($featuredProducts as $p) renderProductCard($p); ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($search === '' && $cat === 0 && $popularProducts): ?>
  <section class="products-section" id="popular" aria-labelledby="popular-title">
    <div class="section-heading">
      <div>
        <span class="eyebrow">Trending now</span>
        <h2 id="popular-title">Popular products</h2>
      </div>
      <a class="text-link" href="#latest-products">View products <span>→</span></a>
    </div>
    <div class="grid product-grid">
      <?php foreach ($popularProducts as $p) renderProductCard($p); ?>
    </div>
  </section>
  <?php endif; ?>

  <section class="products-section" id="latest-products" aria-labelledby="products-title">
    <div class="section-heading">
      <div>
        <span class="eyebrow"><?= $search !== '' ? 'Search results' : ($cat > 0 ? 'Category selection' : 'Fresh from our sellers') ?></span>
        <h2 id="products-title"><?= $search !== '' ? 'Results for "' . e($search) . '"' : 'Latest products' ?></h2>
      </div>
    </div>

    <form class="filters" method="get" aria-label="Filter products">
      <?php if ($search !== ''): ?>
        <input type="hidden" name="q" value="<?= e($search) ?>">
      <?php endif; ?>
      <label for="category-filter" class="sr-only">Category</label>
      <select id="category-filter" name="cat">
        <option value="0">All categories</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if ($search === ''): ?>
        <label for="search-filter" class="sr-only">Search products</label>
        <input id="search-filter" type="text" name="q" placeholder="Search products...">
      <?php endif; ?>
      <button class="btn filter-btn" type="submit">Apply</button>
    </form>

    <div class="grid product-grid">
    <?php if ($products->num_rows > 0): ?>
    <?php while ($p = $products->fetch_assoc()): ?>
      <?php renderProductCard($p); ?>
    <?php endwhile; ?>
    <?php else: ?>
      <div class="empty-state">
        <span aria-hidden="true">M</span>
        <h3><?= $search === '' && $cat === 0 ? 'No products available yet' : 'No products found' ?></h3>
        <p><?= $search === '' && $cat === 0 ? 'New finds from independent shops will appear here as soon as they are listed.' : 'Try another search or choose a different category.' ?></p>
        <a class="btn" href="<?= BASE ?>/index.php#category-section">Browse categories</a>
      </div>
    <?php endif; ?>
    </div>
  </section>
</main>
<?php if (count($heroSlides) > 1): ?>
<script>
(() => {
  const slider = document.querySelector('[data-hero-slider]');
  if (!slider) return;
  const track = slider.querySelector('[data-hero-slides]');
  const slides = Array.from(track.querySelectorAll('.hero-slide'));
  const dots = Array.from(slider.querySelectorAll('.hero-slide-dot'));
  const moveTrack = (index) => {
    track.style.transform = `translateX(-${index * 100}%)`;
  };
  const firstClone = slides[0].cloneNode(true);
  const lastClone = slides[slides.length - 1].cloneNode(true);
  [firstClone, lastClone].forEach((clone) => {
    clone.setAttribute('aria-hidden', 'true');
    clone.setAttribute('inert', '');
  });
  track.appendChild(firstClone);
  track.insertBefore(lastClone, slides[0]);
  let position = 1;
  let active = 0;
  const showSlide = (nextPosition) => {
    position = nextPosition;
    track.style.transition = '';
    moveTrack(position);
    active = (position - 1 + slides.length) % slides.length;
    slides.forEach((slide, i) => {
      slide.setAttribute('aria-hidden', i === active ? 'false' : 'true');
    });
    dots.forEach((dot, i) => {
      if (i === active) dot.setAttribute('aria-current', 'true');
      else dot.removeAttribute('aria-current');
    });
  };
  moveTrack(position);
  track.addEventListener('transitionend', () => {
    if (position === slides.length + 1) {
      track.style.transition = 'none';
      position = 1;
      moveTrack(position);
    } else if (position === 0) {
      track.style.transition = 'none';
      position = slides.length;
      moveTrack(position);
    }
  });
  slider.querySelectorAll('[data-slide-step]').forEach((button) => {
    button.addEventListener('click', () => showSlide(position + Number(button.dataset.slideStep)));
  });
  dots.forEach((dot) => dot.addEventListener('click', () => showSlide(Number(dot.dataset.slideIndex) + 1)));
  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    window.setInterval(() => {
      if (!slider.matches(':hover') && !slider.contains(document.activeElement)) showSlide(position + 1);
    }, 6000);
  }
})();
</script>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
