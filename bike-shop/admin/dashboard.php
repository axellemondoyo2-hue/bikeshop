<?php
$pageTitle = "Admin Dashboard";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/db.php";
requireAdmin();

$totalOrders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$totalRevenue = $conn->query("SELECT SUM(total) as s FROM orders WHERE status != 'cancelled'")->fetch_assoc()['s'] ?? 0;
$totalProducts = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$totalUsers = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
$recentOrders = $conn->query("SELECT o.*, u.fullname FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Dashboard | VeloBlack</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/style.css">
<link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/pages.css">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="admin-sidebar-logo">âš™ VeloBlack Admin</div>
    <nav class="admin-nav">
      <a href="<?php echo BASE_PATH; ?>/admin/dashboard.php" class="active">ðŸ“Š Dashboard</a>
      <a href="<?php echo BASE_PATH; ?>/admin/products.php">ðŸ“¦ Products</a>
      <a href="<?php echo BASE_PATH; ?>/admin/orders.php">ðŸ›’ Orders</a>
      <a href="<?php echo BASE_PATH; ?>/admin/users.php">ðŸ‘¥ Users</a>
      <a href="<?php echo BASE_PATH; ?>/index.php">ðŸ  View Shop</a>
      <a href="<?php echo BASE_PATH; ?>/logout.php" style="color:#e74c3c;margin-top:auto">ðŸšª Logout</a>
    </nav>
  </aside>
  <main class="admin-main">
    <div class="admin-header">
      <h1 class="admin-title">Dashboard</h1>
      <span style="font-size:0.875rem;color:var(--gray-500)"><?= date('l, F j, Y') ?></span>
    </div>
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-card__label">Total Orders</div><div class="stat-card__value"><?= number_format($totalOrders) ?></div></div>
      <div class="stat-card"><div class="stat-card__label">Total Revenue</div><div class="stat-card__value"><?= formatPrice($totalRevenue) ?></div></div>
      <div class="stat-card"><div class="stat-card__label">Products</div><div class="stat-card__value"><?= number_format($totalProducts) ?></div></div>
      <div class="stat-card"><div class="stat-card__label">Customers</div><div class="stat-card__value"><?= number_format($totalUsers) ?></div></div>
    </div>
    <div class="admin-table-wrap">
      <div class="admin-table-header"><h3 style="font-weight:700">Recent Orders</h3></div>
      <table class="admin-table">
        <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
        <?php while ($o = $recentOrders->fetch_assoc()): ?>
        <tr>
          <td><strong>#<?= $o['id'] ?></strong></td>
          <td><?= htmlspecialchars($o['fullname']) ?></td>
          <td><?= formatPrice($o['total']) ?></td>
          <td><?= strtoupper($o['payment_method']) ?></td>
          <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
          <td><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
          <td><a href="<?php echo BASE_PATH; ?>/admin/orders.php?id=<?= $o['id'] ?>" class="btn-edit">View</a></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body></html>