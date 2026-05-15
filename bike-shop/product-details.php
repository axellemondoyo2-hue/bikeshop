<?php
$pageTitle = "Product Details";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/header.php";
$bp = BASE_PATH;

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: $bp/products.php"); exit; }

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id); $stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header("Location: $bp/products.php"); exit; }

$reviews = $conn->prepare("SELECT r.*, u.fullname FROM reviews r JOIN users u ON r.user_id=u.id WHERE r.product_id=? ORDER BY r.created_at DESC");
$reviews->bind_param("i", $id); $reviews->execute();
$reviews = $reviews->get_result();

$related = $conn->prepare("SELECT * FROM products WHERE category=? AND id!=? LIMIT 4");
$related->bind_param("si", $p['category'], $id); $related->execute();
$related = $related->get_result();

$discount = ($p['original_price'] && $p['original_price'] > $p['price']) ? round((1-$p['price']/$p['original_price'])*100) : 0;
$displayPrice = ($p['is_flash_sale'] && $p['flash_sale_price']) ? $p['flash_sale_price'] : $p['price'];
$stars = ''; for ($i=1;$i<=5;$i++) $stars .= $i<=round($p['rating']??0)?'<span style="color:#222">â˜…</span>':'â˜…';
?>

<div class="container">
  <nav style="padding:16px 0;font-size:0.82rem;color:var(--gray-500)">
    <a href="<?= $bp ?>/index.php">Home</a> / <a href="<?= $bp ?>/products.php">Products</a> / <a href="<?= $bp ?>/products.php?category=<?= urlencode(strtolower($p['category'])) ?>"><?= htmlspecialchars($p['category']) ?></a> / <?= htmlspecialchars($p['name']) ?>
  </nav>

  <div class="product-detail">
    <!-- GALLERY -->
    <div class="product-gallery">
      <div class="gallery-main">
        <img id="mainImg" src="<?= htmlspecialchars($p['image'] ?: $bp . '/assets/images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($p['name']) ?>">
      </div>
      <div class="gallery-thumbs">
        <div class="gallery-thumb active"><img src="<?= htmlspecialchars($p['image'] ?: $bp . '/assets/images/placeholder.jpg') ?>" alt=""></div>
      </div>
    </div>

    <!-- INFO -->
    <div class="product-info">
      <div class="product-info__brand"><?= htmlspecialchars($p['brand'] ?? '') ?></div>
      <h1 class="product-info__name"><?= htmlspecialchars($p['name']) ?></h1>
      <div class="product-info__rating">
        <span class="stars"><?= $stars ?></span>
        <span style="font-size:0.875rem;color:var(--gray-500)">(<?= $p['review_count'] ?? 0 ?> reviews)</span>
        <?php if ($p['stock'] > 0): ?><span style="font-size:0.82rem;color:#065f46;background:#d1fae5;padding:2px 8px;border-radius:20px">In Stock</span><?php else: ?><span style="font-size:0.82rem;color:#991b1b;background:#fee2e2;padding:2px 8px;border-radius:20px">Out of Stock</span><?php endif; ?>
      </div>
      <div class="product-info__price">
        <span class="price-current"><?= formatPrice($displayPrice) ?></span>
        <?php if ($p['original_price'] && $p['original_price'] > $displayPrice): ?>
        <span class="price-original" style="margin-left:10px"><?= formatPrice($p['original_price']) ?></span>
        <span style="background:var(--black);color:#fff;font-size:0.75rem;font-weight:700;padding:2px 8px;border-radius:4px;margin-left:8px">-<?= $discount ?>%</span>
        <?php endif; ?>
      </div>
      <div class="product-info__qty">
        <span class="qty-label">Quantity:</span>
        <div class="qty-control">
          <button class="qty-btn" data-action="minus">âˆ’</button>
          <input type="number" class="qty-input" id="qtyInput" value="1" min="1" max="<?= $p['stock'] ?>">
          <button class="qty-btn" data-action="plus">+</button>
        </div>
        <span style="font-size:0.82rem;color:var(--gray-500)"><?= $p['stock'] ?> available</span>
      </div>
      <div class="product-info__actions">
        <button class="btn btn-primary" onclick="addToCart(<?= $p['id'] ?>, parseInt(document.getElementById('qtyInput').value))">
          ðŸ›’ Add to Cart
        </button>
        <button class="btn btn-outline" onclick="buyNow(<?= $p['id'] ?>)">Buy Now</button>
        <button class="btn btn-icon btn-outline" onclick="toggleWishlist(<?= $p['id'] ?>, this)" aria-label="Wishlist">â™¡</button>
      </div>
      <div style="background:var(--gray-50);border-radius:var(--radius-md);padding:16px;font-size:0.875rem;color:var(--gray-600)">
        <div style="margin-bottom:6px">ðŸšš Free shipping on orders over â‚±2,000</div>
        <div style="margin-bottom:6px">ðŸ”„ 30-day return policy</div>
        <div>âœ… Authentic products guaranteed</div>
      </div>
    </div>
  </div>

  <!-- TABS -->
  <div class="product-tabs">
    <div class="tabs-nav">
      <button class="tab-btn active" data-tab="tab-desc">Description</button>
      <button class="tab-btn" data-tab="tab-specs">Specifications</button>
      <button class="tab-btn" data-tab="tab-reviews">Reviews (<?= $p['review_count'] ?? 0 ?>)</button>
    </div>
    <div id="tab-desc" class="tab-content active">
      <p style="line-height:1.8;color:var(--gray-700)"><?= nl2br(htmlspecialchars($p['description'] ?? 'No description available.')) ?></p>
    </div>
    <div id="tab-specs" class="tab-content">
      <table style="width:100%;border-collapse:collapse">
        <tr style="border-bottom:1px solid var(--gray-200)"><td style="padding:10px;font-weight:600;width:160px">Brand</td><td style="padding:10px;color:var(--gray-700)"><?= htmlspecialchars($p['brand'] ?? 'N/A') ?></td></tr>
        <tr style="border-bottom:1px solid var(--gray-200)"><td style="padding:10px;font-weight:600">Category</td><td style="padding:10px;color:var(--gray-700)"><?= htmlspecialchars($p['category'] ?? 'N/A') ?></td></tr>
        <tr style="border-bottom:1px solid var(--gray-200)"><td style="padding:10px;font-weight:600">Stock</td><td style="padding:10px;color:var(--gray-700)"><?= $p['stock'] ?> units</td></tr>
        <tr><td style="padding:10px;font-weight:600">SKU</td><td style="padding:10px;color:var(--gray-700)">VB-<?= str_pad($p['id'],5,'0',STR_PAD_LEFT) ?></td></tr>
      </table>
    </div>
    <div id="tab-reviews" class="tab-content">
      <?php if ($reviews->num_rows === 0): ?>
      <p style="color:var(--gray-500);padding:20px 0">No reviews yet. Be the first to review this product!</p>
      <?php else: ?>
      <?php while ($r = $reviews->fetch_assoc()): ?>
      <div style="padding:16px 0;border-bottom:1px solid var(--gray-100)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
          <strong><?= htmlspecialchars($r['fullname']) ?></strong>
          <span style="color:#222"><?= str_repeat('â˜…', $r['rating']) ?><?= str_repeat('â˜†', 5-$r['rating']) ?></span>
          <span style="font-size:0.78rem;color:var(--gray-400)"><?= date('M d, Y', strtotime($r['created_at'])) ?></span>
        </div>
        <p style="color:var(--gray-700);font-size:0.9rem"><?= htmlspecialchars($r['comment']) ?></p>
      </div>
      <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- RELATED -->
  <?php if ($related->num_rows > 0): ?>
  <div class="section">
    <div class="section-header"><h2 class="section-title">Related Products</h2></div>
    <div class="products-grid">
      <?php while ($p = $related->fetch_assoc()): ?>
      <?php include __DIR__ . '/includes/product_card.php'; ?>
      <?php endwhile; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
function buyNow(id) {
  fetch('<?= $bp ?>/api/cart.php', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'add',product_id:id,quantity:parseInt(document.getElementById('qtyInput').value)})})
  .then(r=>r.json()).then(d=>{ if(d.success) window.location='<?= $bp ?>/checkout.php'; });
}
</script>
<?php require_once __DIR__ . "/includes/footer.php"; ?>