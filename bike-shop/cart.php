<?php
$pageTitle = "Shopping Cart";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/header.php";
$bp = BASE_PATH;

$cartItems = [];
$subtotal = 0;

if (isLoggedIn()) {
    $stmt = $conn->prepare("SELECT c.id as cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
    $stmt->bind_param("i", $_SESSION['user_id']); $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $price = ($row['is_flash_sale'] && $row['flash_sale_price']) ? $row['flash_sale_price'] : $row['price'];
        $row['display_price'] = $price;
        $cartItems[] = $row;
        $subtotal += $price * $row['quantity'];
    }
} else {
    $_SESSION['redirect_after_login'] = "$bp/cart.php";
}

$shipping = $subtotal >= 2000 ? 0 : ($subtotal > 0 ? 150 : 0);
$total = $subtotal + $shipping;
?>

<div class="container">
  <h1 style="font-size:1.6rem;font-weight:800;padding:24px 0 8px">Shopping Cart</h1>

  <?php if (!isLoggedIn()): ?>
  <div style="text-align:center;padding:60px 20px">
    <div style="font-size:3rem;margin-bottom:16px">ðŸ›’</div>
    <h3 style="font-size:1.3rem;font-weight:700;margin-bottom:8px">Please log in to view your cart</h3>
    <p style="color:var(--gray-500);margin-bottom:24px">Sign in to access your saved items.</p>
    <a href="<?= $bp ?>/login.php" class="btn btn-primary">Sign In</a>
  </div>
  <?php elseif (empty($cartItems)): ?>
  <div class="cart-empty">
    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
    <h3>Your cart is empty</h3>
    <p>Looks like you haven't added anything yet.</p>
    <a href="<?= $bp ?>/products.php" class="btn btn-primary">Start Shopping</a>
  </div>
  <?php else: ?>
  <div class="cart-page">
    <div>
      <div class="cart-items">
        <div class="cart-items-header">
          <span>Product</span><span>Price</span><span>Quantity</span><span>Total</span><span></span>
        </div>
        <?php foreach ($cartItems as $item): ?>
        <div class="cart-item" data-item-id="<?= $item['cart_id'] ?>">
          <div class="cart-item__product">
            <img class="cart-item__img" src="<?= htmlspecialchars($item['image'] ?: $bp . '/assets/images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($item['name']) ?>">
            <div>
              <div class="cart-item__name"><?= htmlspecialchars($item['name']) ?></div>
              <div class="cart-item__brand"><?= htmlspecialchars($item['brand'] ?? '') ?></div>
            </div>
          </div>
          <div class="cart-item__price"><?= formatPrice($item['display_price']) ?></div>
          <div>
            <div class="cart-item__qty">
              <button class="qty-btn" data-action="minus" onclick="changeQty(<?= $item['cart_id'] ?>, -1, this)">âˆ’</button>
              <input type="number" class="qty-input" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" onchange="updateCartQty(<?= $item['cart_id'] ?>, this.value)">
              <button class="qty-btn" data-action="plus" onclick="changeQty(<?= $item['cart_id'] ?>, 1, this)">+</button>
            </div>
          </div>
          <div class="cart-item__total"><?= formatPrice($item['display_price'] * $item['quantity']) ?></div>
          <button class="cart-item__remove" data-item-id="<?= $item['cart_id'] ?>" onclick="removeCartItem(<?= $item['cart_id'] ?>)" aria-label="Remove">âœ•</button>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="margin-top:16px;display:flex;gap:12px">
        <a href="<?= $bp ?>/products.php" class="btn btn-outline">&larr; Continue Shopping</a>
      </div>
    </div>

    <div class="cart-summary">
      <h3>Order Summary</h3>
      <div class="summary-row"><span>Subtotal</span><span id="cartSubtotal"><?= formatPrice($subtotal) ?></span></div>
      <div class="summary-row"><span>Shipping</span><span><?= $shipping === 0 ? '<span style="color:#065f46">FREE</span>' : formatPrice($shipping) ?></span></div>
      <?php if ($shipping > 0): ?><div style="font-size:0.78rem;color:var(--gray-500);margin-bottom:12px">Add <?= formatPrice(2000 - $subtotal) ?> more for free shipping</div><?php endif; ?>
      <div class="summary-row total"><span>Total</span><span id="cartTotal"><?= formatPrice($total) ?></span></div>
      <a href="<?= $bp ?>/checkout.php" class="btn btn-primary btn-full" style="margin-top:8px">Proceed to Checkout</a>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
function changeQty(itemId, delta, btn) {
  const input = btn.closest('.cart-item__qty').querySelector('.qty-input');
  let val = parseInt(input.value) + delta;
  val = Math.max(1, Math.min(val, parseInt(input.max)||999));
  input.value = val;
  updateCartQty(itemId, val);
}
</script>
<?php require_once __DIR__ . "/includes/footer.php"; ?>