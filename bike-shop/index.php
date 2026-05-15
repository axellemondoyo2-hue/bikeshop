<?php
$pageTitle = "Home";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/header.php";

// Fetch featured products
$featured = $conn->query("SELECT * FROM products WHERE is_featured=1 ORDER BY created_at DESC LIMIT 8");
$flash_products = $conn->query("SELECT * FROM products WHERE is_flash_sale=1 ORDER BY created_at DESC LIMIT 8");
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
$bp = BASE_PATH;
?>

<!-- HERO SECTION -->
<section class="hero">
  <div class="hero-slider">
    <div class="hero-slide active">
      <div class="hero-slide__bg" style="background-image:url('<?= $bp ?>/assets/images/hero1.jpg');background-color:#111;"></div>
      <div class="hero-slide__content container">
        <span class="hero-slide__tag">New Arrivals 2026</span>
        <h1 class="hero-slide__title">Ride Harder.<br>Stop Faster.</h1>
        <p class="hero-slide__sub">Premium hydraulic disc brakes engineered for mountain and trail riding.</p>
        <div class="hero-slide__actions">
          <a href="<?= $bp ?>/products.php?category=brakes" class="btn btn-primary">Shop Brakes</a>
          <a href="<?= $bp ?>/products.php" class="btn btn-outline" style="color:#fff;border-color:#fff">View All</a>
        </div>
      </div>
    </div>
    <div class="hero-slide">
      <div class="hero-slide__bg" style="background-image:url('<?= $bp ?>/assets/images/hero2.jpg');background-color:#1a1a1a;"></div>
      <div class="hero-slide__content container">
        <span class="hero-slide__tag">Flash Sale &mdash; Up to 40% Off</span>
        <h1 class="hero-slide__title">Gear Up.<br>Save Big.</h1>
        <p class="hero-slide__sub">Limited time deals on top-brand helmets, tires, and suspension forks.</p>
        <div class="hero-slide__actions">
          <a href="<?= $bp ?>/products.php?flash_sale=1" class="btn btn-primary">Shop Flash Sale</a>
          <a href="<?= $bp ?>/products.php" class="btn btn-outline" style="color:#fff;border-color:#fff">Browse All</a>
        </div>
      </div>
    </div>
    <div class="hero-slide">
      <div class="hero-slide__bg" style="background-image:url('<?= $bp ?>/assets/images/hero3.jpg');background-color:#222;"></div>
      <div class="hero-slide__content container">
        <span class="hero-slide__tag">Premium Helmets</span>
        <h1 class="hero-slide__title">Protect<br>Your Ride.</h1>
        <p class="hero-slide__sub">MIPS-certified helmets from Bell, Fox, and more. Safety meets style.</p>
        <div class="hero-slide__actions">
          <a href="<?= $bp ?>/products.php?category=helmets" class="btn btn-primary">Shop Helmets</a>
        </div>
      </div>
    </div>
  </div>
  <div class="hero-arrows">
    <button class="hero-arrow hero-arrow-prev" aria-label="Previous">&#8592;</button>
    <button class="hero-arrow hero-arrow-next" aria-label="Next">&#8594;</button>
  </div>
  <div class="hero-dots">
    <button class="hero-dot active" aria-label="Slide 1"></button>
    <button class="hero-dot" aria-label="Slide 2"></button>
    <button class="hero-dot" aria-label="Slide 3"></button>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section" style="background:var(--gray-50)">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Shop by Category</h2>
      <a href="<?= $bp ?>/products.php" class="section-link">View All Products &rarr;</a>
    </div>
    <div class="categories-grid">
      <?php
      $cats = [
        ['brakes',    'brake.jpg',        'Brakes',     'Stop with confidence'],
        ['tires',     'tires.jpg',        'Tires',      'Grip the trail'],
        ['chains',    'chain.webp',       'Chains',     'Smooth shifting'],
        ['helmets',   'helmet.jpg',       'Helmets',    'Stay protected'],
        ['suspension','suspension.jpg',   'Suspension', 'Absorb the impact'],
        ['handlebars','handle bars.jpeg', 'Handlebars', 'Control your ride'],
        ['pedals',    'pedal.jpg',        'Pedals',     'Power transfer'],
        ['lights',    'light.webp',       'Lights',     'See and be seen'],
      ];
      foreach ($cats as $cat): ?>
      <a href="<?= $bp ?>/products.php?category=<?= $cat[0] ?>" class="category-card">
        <div class="category-card__bg" style="background-image:url('<?= $bp ?>/assets/images/<?= rawurlencode($cat[1]) ?>');background-color:#1a1a1a;"></div>
        <div class="category-card__content">
          <div class="category-card__name"><?= $cat[2] ?></div>
          <div class="category-card__count"><?= $cat[3] ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Featured Products</h2>
      <a href="<?= $bp ?>/products.php" class="section-link">See All &rarr;</a>
    </div>
    <div class="products-grid">
      <?php while ($p = $featured->fetch_assoc()): ?>
      <?php include __DIR__ . '/includes/product_card.php'; ?>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- FLASH SALE -->
<section class="flash-sale section">
  <div class="container">
    <div class="section-header">
      <div>
        <h2 class="section-title" style="color:#fff">&#9889; Flash Sale</h2>
        <div class="countdown" id="countdown"></div>
      </div>
      <a href="<?= $bp ?>/products.php?flash_sale=1" class="section-link">View All Deals &rarr;</a>
    </div>
    <div class="products-grid">
      <?php while ($p = $flash_products->fetch_assoc()): ?>
      <?php include __DIR__ . '/includes/product_card.php'; ?>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
