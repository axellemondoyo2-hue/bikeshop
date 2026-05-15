<?php
$pageTitle = "My Account";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/header.php";
$bp = BASE_PATH;
requireLogin("$bp/login.php");

$user = getCurrentUser();
$tab = sanitize($_GET['tab'] ?? 'orders');

$orders = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$orders->bind_param("i", $_SESSION['user_id']); $orders->execute();
$orders = $orders->get_result();

$wishlist = $conn->prepare("SELECT p.* FROM wishlist w JOIN products p ON w.product_id=p.id WHERE w.user_id=? ORDER BY w.created_at DESC");
$wishlist->bind_param("i", $_SESSION['user_id']); $wishlist->execute();
$wishlist = $wishlist->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    if (verifyCSRF($_POST['csrf_token'] ?? '')) {
        $fullname = sanitize($_POST['fullname'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $stmt = $conn->prepare("UPDATE users SET fullname=?,phone=?,address=? WHERE id=?");
        $stmt->bind_param("sssi", $fullname, $phone, $address, $_SESSION['user_id']);
        if ($stmt->execute()) {
            $_SESSION['user_name'] = $fullname;
            redirectWith("$bp/dashboard.php?tab=profile", 'Profile updated successfully!');
        }
    }
}
$csrf = generateCSRF();
?>

<div class="container">
  <div class="dashboard-page">
    <aside class="dashboard-sidebar">
      <div style="text-align:center;padding:20px 0;border-bottom:1px solid var(--gray-200);margin-bottom:16px">
        <div style="width:64px;height:64px;background:var(--black);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;font-size:1.5rem;color:#fff">
          <?= strtoupper(substr($user['fullname'],0,1)) ?>
        </div>
        <div style="font-weight:700;font-size:0.95rem"><?= htmlspecialchars($user['fullname']) ?></div>
        <div style="font-size:0.78rem;color:var(--gray-500)"><?= htmlspecialchars($user['email']) ?></div>
      </div>
      <nav class="dashboard-nav">
        <a href="?tab=orders" class="<?= $tab==='orders'?'active':'' ?>">ðŸ“¦ My Orders</a>
        <a href="?tab=wishlist" class="<?= $tab==='wishlist'?'active':'' ?>">â™¡ Wishlist</a>
        <a href="?tab=profile" class="<?= $tab==='profile'?'active':'' ?>">ðŸ‘¤ Profile</a>
        <a href="<?= $bp ?>/logout.php" style="color:#e74c3c">&#128682; Logout</a>
      </nav>
    </aside>

    <div class="dashboard-content">
      <?php if ($tab === 'orders'): ?>
      <h2 class="dashboard-title">My Orders</h2>
      <?php if ($orders->num_rows === 0): ?>
      <div style="text-align:center;padding:40px;color:var(--gray-500)">
        <div style="font-size:3rem;margin-bottom:12px">ðŸ“¦</div>
        <p>No orders yet. <a href="<?= $bp ?>/products.php" style="color:var(--black);font-weight:600">Start shopping!</a></p>
      </div>
      <?php else: ?>
      <table class="orders-table">
        <thead><tr><th>Order #</th><th>Date</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
        <tbody>
        <?php while ($o = $orders->fetch_assoc()): ?>
        <tr>
          <td><strong>#<?= $o['id'] ?></strong></td>
          <td><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
          <td><?php
            $oi = $conn->prepare("SELECT COUNT(*) as c FROM order_items WHERE order_id=?");
            $oi->bind_param("i",$o['id']); $oi->execute();
            echo $oi->get_result()->fetch_assoc()['c'] . ' item(s)';
          ?></td>
          <td><?= formatPrice($o['total']) ?></td>
          <td><?= strtoupper($o['payment_method']) ?></td>
          <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
      <?php endif; ?>

      <?php elseif ($tab === 'wishlist'): ?>
      <h2 class="dashboard-title">My Wishlist</h2>
      <?php if ($wishlist->num_rows === 0): ?>
      <div style="text-align:center;padding:40px;color:var(--gray-500)">
        <div style="font-size:3rem;margin-bottom:12px">â™¡</div>
        <p>Your wishlist is empty. <a href="<?= $bp ?>/products.php" style="color:var(--black);font-weight:600">Browse products!</a></p>
      </div>
      <?php else: ?>
      <div class="products-grid">
        <?php while ($p = $wishlist->fetch_assoc()): ?>
        <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endwhile; ?>
      </div>
      <?php endif; ?>

      <?php elseif ($tab === 'profile'): ?>
      <h2 class="dashboard-title">My Profile</h2>
      <form method="POST" style="max-width:480px" onsubmit="return validateForm(this)">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="update_profile" value="1">
        <div class="form-group"><label>Full Name</label><input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['fullname']) ?>" required><div class="form-error"></div></div>
        <div class="form-group"><label>Email</label><input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:var(--gray-100)"></div>
        <div class="form-group"><label>Phone</label><input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>"></div>
        <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($user['address'] ?? '') ?></textarea></div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>