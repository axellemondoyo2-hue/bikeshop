<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/db.php";
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRF($_POST['csrf_token'] ?? '')) {
    $id = (int)$_POST['order_id'];
    $status = sanitize($_POST['status'] ?? '');
    $conn->prepare("UPDATE orders SET status=? WHERE id=?")->bind_param("si",$status,$id) && $conn->prepare("UPDATE orders SET status=? WHERE id=?")->execute();
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si",$status,$id); $stmt->execute();
    redirectWith('<?php echo BASE_PATH; ?>/admin/orders.php', 'Order status updated.');
}

$orders = $conn->query("SELECT o.*, u.fullname, u.email FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC");
$csrf = generateCSRF();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Orders | Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/style.css">
<link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/pages.css">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="admin-sidebar-logo">âš™ VeloBlack Admin</div>
    <nav class="admin-nav">
      <a href="<?php echo BASE_PATH; ?>/admin/dashboard.php">ðŸ“Š Dashboard</a>
      <a href="<?php echo BASE_PATH; ?>/admin/products.php">ðŸ“¦ Products</a>
      <a href="<?php echo BASE_PATH; ?>/admin/orders.php" class="active">ðŸ›’ Orders</a>
      <a href="<?php echo BASE_PATH; ?>/admin/users.php">ðŸ‘¥ Users</a>
      <a href="<?php echo BASE_PATH; ?>/index.php">ðŸ  View Shop</a>
      <a href="<?php echo BASE_PATH; ?>/logout.php" style="color:#e74c3c">ðŸšª Logout</a>
    </nav>
  </aside>
  <main class="admin-main">
    <div class="admin-header"><h1 class="admin-title">Orders</h1></div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Update</th></tr></thead>
        <tbody>
        <?php while ($o = $orders->fetch_assoc()): ?>
        <tr>
          <td><strong>#<?= $o['id'] ?></strong></td>
          <td><?= htmlspecialchars($o['fullname']) ?><br><small style="color:var(--gray-500)"><?= htmlspecialchars($o['email']) ?></small></td>
          <td><?= formatPrice($o['total']) ?></td>
          <td><?= strtoupper($o['payment_method']) ?></td>
          <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
          <td><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
          <td>
            <form method="POST" style="display:flex;gap:6px">
              <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
              <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
              <select name="status" class="sort-select" style="padding:5px 8px;font-size:0.78rem">
                <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn-edit">Update</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body></html>