<?php
$pageTitle = "Products";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/header.php";
$bp = BASE_PATH;

$search = sanitize($_GET['search'] ?? '');
$category = sanitize($_GET['category'] ?? '');
$brand = sanitize($_GET['brand'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'latest');
$flash_sale = isset($_GET['flash_sale']) ? 1 : 0;
$min_price = (float)($_GET['min_price'] ?? 0);
$max_price = (float)($_GET['max_price'] ?? 999999);

$where = ["1=1"];
$params = []; $types = "";

if ($search) { $where[] = "(p.name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)"; $s = "%$search%"; $params[] = $s; $params[] = $s; $params[] = $s; $types .= "sss"; }
if ($category) { $where[] = "LOWER(p.category) = ?"; $params[] = strtolower($category); $types .= "s"; }
if ($brand) { $where[] = "p.brand = ?"; $params[] = $brand; $types .= "s"; }
if ($flash_sale) { $where[] = "p.is_flash_sale = 1"; }
if ($min_price > 0) { $where[] = "p.price >= ?"; $params[] = $min_price; $types .= "d"; }
if ($max_price < 999999) { $where[] = "p.price <= ?"; $params[] = $max_price; $types .= "d"; }

$orderBy = match($sort) {
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'popular'    => 'p.review_count DESC',
    default      => 'p.created_at DESC'
};

$sql = "SELECT p.* FROM products p WHERE " . implode(" AND ", $where) . " ORDER BY $orderBy";
$stmt = $conn->prepare($sql);
if ($params) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$products = $stmt->get_result();
$total = $products->num_rows;

$brands = $conn->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand != '' ORDER BY brand");

$catImages = [
    'brakes'     => ['brake.jpg',       'Brakes'],
    'tires'      => ['tires.jpg',       'Tires'],
    'chains'     => ['chain.webp',      'Chains'],
    'helmets'    => ['helmet.jpg',      'Helmets'],
    'suspension' => ['suspension.jpg',  'Suspension'],
    'handlebars' => ['handle bars.jpeg','Handlebars'],
    'pedals'     => ['pedal.jpg',       'Pedals'],
    'lights'     => ['light.webp',      'Lights'],
];
?>

<div class="container">
  <div class="products-page">
    <!-- SIDEBAR -->
    <aside class="sidebar">
      <form method="GET" id="filterForm">
        <?php if ($search): ?><input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>"><?php endif; ?>

        <div class="sidebar-section">
          <h3 class="sidebar-title">Categories</h3>
          <?php foreach ($catImages as $slug => [$img, $label]): ?>
          <label class="filter-option filter-option--cat">
            <input type="radio" name="category" value="<?= $slug ?>" <?= $category===$slug ? 'checked' : '' ?> onchange="this.form.submit()">
            <img src="<?= $bp ?>/assets/images/<?= rawurlencode($img) ?>" alt="<?= $label ?>" class="filter-cat-img">
            <span><?= $label ?></span>
          </label>
          <?php endforeach; ?>
          <?php if ($category): ?>
          <a href="?" style="font-size:0.78rem;color:var(--gray-500);display:block;margin-top:8px">&#x2715; Clear filter</a>
          <?php endif; ?>
        </div>

        <div class="sidebar-section">
          <h3 class="sidebar-title">Price Range</h3>
          <div class="price-range">
            <div class="price-inputs">
              <input type="number" name="min_price" placeholder="Min" value="<?= $min_price ?: '' ?>" class="form-control" style="padding:8px 10px">
              <span class="price-sep">&ndash;</span>
              <input type="number" name="max_price" placeholder="Max" value="<?= $max_price < 999999 ? $max_price : '' ?>" class="form-control" style="padding:8px 10px">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Apply</button>
          </div>
        </div>

        <div class="sidebar-section">
          <h3 class="sidebar-title">Brand</h3>
          <?php while ($b = $brands->fetch_assoc()): ?>
          <label class="filter-option">
            <input type="radio" name="brand" value="<?= htmlspecialchars($b['brand']) ?>" <?= $brand===$b['brand'] ? 'checked' : '' ?> onchange="this.form.submit()">
            <?= htmlspecialchars($b['brand']) ?>
          </label>
          <?php endwhile; ?>
        </div>
      </form>
    </aside>

    <!-- MAIN -->
    <div class="products-main">
      <div class="products-toolbar">
        <span class="products-count" id="productsCount"><?= $total ?> product<?= $total != 1 ? 's' : '' ?> found</span>
        <select class="sort-select" onchange="window.location='?<?= http_build_query(array_merge($_GET, ['sort' => ''])) ?>'+this.value">
          <option value="latest"     <?= $sort==='latest'     ? 'selected' : '' ?>>Latest</option>
          <option value="popular"    <?= $sort==='popular'    ? 'selected' : '' ?>>Most Popular</option>
          <option value="price_asc"  <?= $sort==='price_asc'  ? 'selected' : '' ?>>Price: Low to High</option>
          <option value="price_desc" <?= $sort==='price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
        </select>
      </div>

      <?php if ($total === 0): ?>
      <div class="no-products">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <h3>No products found</h3>
        <p>Try adjusting your filters or search terms.</p>
        <a href="<?= $bp ?>/products.php" class="btn btn-primary">Clear Filters</a>
      </div>
      <?php else: ?>
      <div class="products-grid">
        <?php while ($p = $products->fetch_assoc()): ?>
        <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endwhile; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
