<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/db.php";
requireAdmin();
$users = $conn->query("SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id=u.id) as order_count FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Users | Admin</title>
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
      <a href="<?php echo BASE_PATH; ?>/admin/orders.php">ðŸ›’ Orders</a>
      <a href="<?php echo BASE_PATH; ?>/admin/users.php" class="active">ðŸ‘¥ Users</a>
      <a href="<?php echo BASE_PATH; ?>/index.php">ðŸ  View Shop</a>
      <a href="<?php echo BASE_PATH; ?>/logout.php" style="color:#e74c3c">ðŸšª Logout</a>
    </nav>
  </aside>
  <main class="admin-main">
    <div class="admin-header"><h1 class="admin-title">Users</h1></div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Orders</th><th>Joined</th></tr></thead>
        <tbody>
        <?php while ($u = $users->fetch_assoc()): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><strong><?= htmlspecialchars($u['fullname']) ?></strong></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['phone'] ?? 'â€”') ?></td>
          <td><span class="status-badge <?= $u['role']==='admin'?'status-processing':'status-delivered' ?>"><?= ucfirst($u['role']) ?></span></td>
          <td><?= $u['order_count'] ?></td>
          <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body></html>