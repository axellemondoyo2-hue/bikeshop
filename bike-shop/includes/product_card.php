<?php
// Product card include - expects $p array
$discount = ($p['original_price'] && $p['original_price'] > $p['price'])
    ? round((1 - $p['price']/$p['original_price'])*100) : 0;
$displayPrice = ($p['is_flash_sale'] && $p['flash_sale_price']) ? $p['flash_sale_price'] : $p['price'];
$stars = '';
$rating = round($p['rating'] ?? 0);
for ($i=1;$i<=5;$i++) $stars .= $i<=$rating ? '<span class="filled">&#9733;</span>' : '&#9733;';
$_bp = BASE_PATH;
?>
<div class="product-card fade-in-up" data-price="<?= $displayPrice ?>">
  <div class="product-card__img">
    <?php if ($p['is_flash_sale']): ?><span class="product-card__badge product-card__badge--sale">SALE</span><?php endif; ?>
    <?php if ($discount > 0): ?><span class="product-card__badge" style="top:36px">-<?= $discount ?>%</span><?php endif; ?>
    <a href="<?= $_bp ?>/product-details.php?id=<?= $p['id'] ?>">
      <img src="<?= htmlspecialchars($p['image'] ?: $_bp . '/assets/images/placeholder.jpg') ?>"
           alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
    </a>
    <button class="product-card__wishlist" onclick="toggleWishlist(<?= $p['id'] ?>, this)" aria-label="Wishlist">&#9825;</button>
  </div>
  <div class="product-card__body">
    <div class="product-card__brand"><?= htmlspecialchars($p['brand'] ?? '') ?></div>
    <a href="<?= $_bp ?>/product-details.php?id=<?= $p['id'] ?>">
      <div class="product-card__name"><?= htmlspecialchars($p['name']) ?></div>
    </a>
    <div class="product-card__rating">
      <span class="stars"><?= $stars ?></span>
      <span class="rating-count">(<?= $p['review_count'] ?? 0 ?>)</span>
    </div>
    <div class="product-card__price">
      <span class="price-current"><?= formatPrice($displayPrice) ?></span>
      <?php if ($p['original_price'] && $p['original_price'] > $displayPrice): ?>
      <span class="price-original"><?= formatPrice($p['original_price']) ?></span>
      <?php endif; ?>
    </div>
    <div class="product-card__footer">
      <button class="btn-add-cart" onclick="addToCart(<?= $p['id'] ?>)">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Add to Cart
      </button>
    </div>
    <?php if (($p['stock'] ?? 0) <= 5 && ($p['stock'] ?? 0) > 0): ?>
    <div class="product-card__stock low">Only <?= $p['stock'] ?> left!</div>
    <?php elseif (($p['stock'] ?? 0) == 0): ?>
    <div class="product-card__stock low">Out of stock</div>
    <?php endif; ?>
  </div>
</div>