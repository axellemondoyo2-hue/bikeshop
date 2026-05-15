<?php
$pageTitle = "Checkout";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/header.php";
$bp = BASE_PATH;
requireLogin("$bp/login.php");

$cartItems = [];
$subtotal = 0;
$stmt = $conn->prepare("SELECT c.id as cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
$stmt->bind_param("i", $_SESSION['user_id']); $stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $price = ($row['is_flash_sale'] && $row['flash_sale_price']) ? $row['flash_sale_price'] : $row['price'];
    $row['display_price'] = $price;
    $cartItems[] = $row;
    $subtotal += $price * $row['quantity'];
}
if (empty($cartItems)) { header("Location: $bp/cart.php"); exit; }

$shipping = $subtotal >= 2000 ? 0 : 150;
$total = $subtotal + $shipping;
$user = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) { die('Invalid request'); }
    $name = sanitize($_POST['shipping_name'] ?? '');
    $phone = sanitize($_POST['shipping_phone'] ?? '');
    $address = sanitize($_POST['shipping_address'] ?? '');
    $city = sanitize($_POST['shipping_city'] ?? '');
    $zip = sanitize($_POST['shipping_zip'] ?? '');
    $payment = sanitize($_POST['payment_method'] ?? 'cod');
    $notes = sanitize($_POST['notes'] ?? '');

    if ($name && $phone && $address && $city) {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO orders (user_id,total,subtotal,shipping_fee,payment_method,status,shipping_name,shipping_phone,shipping_address,shipping_city,shipping_zip,notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("idddsssssss", $_SESSION['user_id'], $total, $subtotal, $shipping, $payment, 'pending', $name, $phone, $address, $city, $zip, $notes);
            $stmt->execute();
            $orderId = $conn->insert_id;
            foreach ($cartItems as $item) {
                $is = $conn->prepare("INSERT INTO order_items (order_id,product_id,quantity,price,product_name,product_image) VALUES (?,?,?,?,?,?)");
                $is->bind_param("iiidss", $orderId, $item['id'], $item['quantity'], $item['display_price'], $item['name'], $item['image']);
                $is->execute();
                $conn->query("UPDATE products SET stock=stock-{$item['quantity']} WHERE id={$item['id']}");
            }
            $conn->query("DELETE FROM cart WHERE user_id={$_SESSION['user_id']}");
            $conn->commit();
            redirectWith("$bp/dashboard.php", "Order #$orderId placed successfully! Thank you for your purchase.", 'success');
        } catch (Exception $e) {
            $conn->rollback();
            $orderError = "Failed to place order. Please try again.";
        }
    } else { $orderError = "Please fill in all required shipping fields."; }
}
$csrf = generateCSRF();
?>

<div class="container">
  <h1 style="font-size:1.6rem;font-weight:800;padding:24px 0 8px">Checkout</h1>
  <?php if (isset($orderError)): ?><div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:6px;margin-bottom:20px"><?= htmlspecialchars($orderError) ?></div><?php endif; ?>

  <form method="POST" onsubmit="return validateForm(this)">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="checkout-page">
      <div>
        <div class="checkout-form-section" style="margin-bottom:20px">
          <h3 class="checkout-section-title">Shipping Information</h3>
          <div class="form-row">
            <div class="form-group"><label>Full Name *</label><input type="text" name="shipping_name" class="form-control" required value="<?= htmlspecialchars($user['fullname'] ?? '') ?>"><div class="form-error"></div></div>
            <div class="form-group"><label>Phone *</label><input type="tel" name="shipping_phone" class="form-control" required value="<?= htmlspecialchars($user['phone'] ?? '') ?>"><div class="form-error"></div></div>
          </div>
          <div class="form-group"><label>Address *</label><input type="text" name="shipping_address" class="form-control" required value="<?= htmlspecialchars($user['address'] ?? '') ?>"><div class="form-error"></div></div>
          <div class="form-row">
            <div class="form-group"><label>City *</label><input type="text" name="shipping_city" class="form-control" required><div class="form-error"></div></div>
            <div class="form-group"><label>ZIP Code</label><input type="text" name="shipping_zip" class="form-control"></div>
          </div>
          <div class="form-group"><label>Order Notes</label><textarea name="notes" class="form-control" rows="3" placeholder="Special instructions..."></textarea></div>
        </div>

        <div class="checkout-form-section">
          <h3 class="checkout-section-title">Payment Method</h3>
          <div class="payment-options">
            <label class="payment-option selected" onclick="selectPayment(this,'cod')">
              <input type="radio" name="payment_method" value="cod" checked>
              <div><div class="payment-option-label">ðŸ’µ Cash on Delivery</div><div class="payment-option-sub">Pay when your order arrives</div></div>
            </label>
            <label class="payment-option" onclick="selectPayment(this,'gcash')">
              <input type="radio" name="payment_method" value="gcash">
              <div><div class="payment-option-label">ðŸ“± GCash</div><div class="payment-option-sub">Pay via GCash mobile wallet</div></div>
            </label>
            <label class="payment-option" onclick="selectPayment(this,'credit_card')">
              <input type="radio" name="payment_method" value="credit_card">
              <div><div class="payment-option-label">ðŸ’³ Credit / Debit Card</div><div class="payment-option-sub">Visa, Mastercard, JCB</div></div>
            </label>
          </div>
        </div>
      </div>

      <div class="cart-summary">
        <h3>Order Summary</h3>
        <?php foreach ($cartItems as $item): ?>
        <div style="display:flex;gap:10px;padding:10px 0;border-bottom:1px solid var(--gray-100)">
          <img src="<?= htmlspecialchars($item['image'] ?: $bp . '/assets/images/placeholder.jpg') ?>" style="width:48px;height:48px;object-fit:cover;border-radius:6px">
          <div style="flex:1"><div style="font-size:0.85rem;font-weight:600"><?= htmlspecialchars($item['name']) ?></div><div style="font-size:0.78rem;color:var(--gray-500)">Ã—<?= $item['quantity'] ?></div></div>
          <div style="font-size:0.875rem;font-weight:600"><?= formatPrice($item['display_price'] * $item['quantity']) ?></div>
        </div>
        <?php endforeach; ?>
        <div class="summary-row" style="margin-top:12px"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
        <div class="summary-row"><span>Shipping</span><span><?= $shipping === 0 ? '<span style="color:#065f46">FREE</span>' : formatPrice($shipping) ?></span></div>
        <div class="summary-row total"><span>Total</span><span><?= formatPrice($total) ?></span></div>
        <button type="submit" class="btn btn-primary btn-full" style="margin-top:12px">Place Order</button>
      </div>
    </div>
  </form>
</div>

<script>
function selectPayment(el, val) {
  document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
  el.classList.add('selected');
}
</script>
<?php require_once __DIR__ . "/includes/footer.php"; ?>