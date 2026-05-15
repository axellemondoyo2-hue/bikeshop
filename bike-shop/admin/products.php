<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/db.php";
requireAdmin();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) die('Invalid request');
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM products WHERE id=$id");
        redirectWith('<?php echo BASE_PATH; ?>/admin/products.php', 'Product deleted.');
    } elseif ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $desc = sanitize($_POST['description'] ?? '');
        $cat = sanitize($_POST['category'] ?? '');
        $brand = sanitize($_POST['brand'] ?? '');
        $price = (float)$_POST['price'];
        $orig = (float)($_POST['original_price'] ?? 0);
        $stock = (int)$_POST['stock'];
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        $flash = isset($_POST['is_flash_sale']) ? 1 : 0;
        $flash_price = (float)($_POST['flash_sale_price'] ?? 0);
        $image = sanitize($_POST['image'] ?? '');
        if ($id) {
            $stmt = $conn->prepare("UPDATE products SET name=?,description=?,category=?,brand=?,price=?,original_price=?,stock=?,image=?,is_featured=?,is_flash_sale=?,flash_sale_price=? WHERE id=?");
            $stmt->bind_param("ssssddisiii", $name,$desc,$cat,$brand,$price,$orig,$stock,$image,$featured,$flash,$flash_price,$id);
        } else {
            $stmt = $conn->prepare("INSERT INTO products (name,description,category,brand,price,original_price,stock,image,is_featured,is_flash_sale,flash_sale_price) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("ssssddisiii", $name,$desc,$cat,$brand,$price,$orig,$stock,$image,$featured,$flash,$flash_price);
        }
        $stmt->execute();
        redirectWith('<?php echo BASE_PATH; ?>/admin/products.php', $id ? 'Product updated.' : 'Product added.');
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $_GET['edit']); $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
$csrf = generateCSRF();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Products | Admin</title>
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
      <a href="<?php echo BASE_PATH; ?>/admin/products.php" class="active">ðŸ“¦ Products</a>
      <a href="<?php echo BASE_PATH; ?>/admin/orders.php">ðŸ›’ Orders</a>
      <a href="<?php echo BASE_PATH; ?>/admin/users.php">ðŸ‘¥ Users</a>
      <a href="<?php echo BASE_PATH; ?>/index.php">ðŸ  View Shop</a>
      <a href="<?php echo BASE_PATH; ?>/logout.php" style="color:#e74c3c">ðŸšª Logout</a>
    </nav>
  </aside>
  <main class="admin-main">
    <div class="admin-header">
      <h1 class="admin-title"><?= $edit ? 'Edit Product' : 'Products' ?></h1>
      <?php if (!$edit): ?><button class="btn btn-primary" onclick="document.getElementById('addForm').style.display=document.getElementById('addForm').style.display==='none'?'block':'none'">+ Add Product</button><?php endif; ?>
    </div>

    <!-- ADD/EDIT FORM -->
    <div id="addForm" style="<?= $edit ? '' : 'display:none' ?>;background:#fff;border-radius:var(--radius-lg);border:1px solid var(--gray-200);padding:24px;margin-bottom:24px">
      <h3 style="font-weight:700;margin-bottom:20px"><?= $edit ? 'Edit: '.htmlspecialchars($edit['name']) : 'Add New Product' ?></h3>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="action" value="save">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
        <div class="form-row">
          <div class="form-group"><label>Product Name *</label><input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($edit['name'] ?? '') ?>"></div>
          <div class="form-group"><label>Brand</label><input type="text" name="brand" class="form-control" value="<?= htmlspecialchars($edit['brand'] ?? '') ?>"></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($edit['description'] ?? '') ?></textarea></div>
        <div class="form-row">
          <div class="form-group"><label>Category</label>
            <select name="category" class="form-control sort-select">
              <?php foreach (['Brakes','Tires','Chains','Helmets','Suspension','Handlebars','Pedals','Lights'] as $c): ?>
              <option value="<?= $c ?>" <?= ($edit['category']??'')===$c?'selected':'' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label>Stock</label><input type="number" name="stock" class="form-control" min="0" value="<?= $edit['stock'] ?? 0 ?>"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Price (â‚±) *</label><input type="number" name="price" class="form-control" step="0.01" required value="<?= $edit['price'] ?? '' ?>"></div>
          <div class="form-group"><label>Original Price (â‚±)</label><input type="number" name="original_price" class="form-control" step="0.01" value="<?= $edit['original_price'] ?? '' ?>"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Flash Sale Price (â‚±)</label><input type="number" name="flash_sale_price" class="form-control" step="0.01" value="<?= $edit['flash_sale_price'] ?? '' ?>"></div>
          <div class="form-group"><label>Image URL</label><input type="text" name="image" class="form-control" value="<?= htmlspecialchars($edit['image'] ?? '') ?>"></div>
        </div>
        <div style="display:flex;gap:20px;margin-bottom:20px">
          <label class="form-check"><input type="checkbox" name="is_featured" <?= ($edit['is_featured']??0)?'checked':'' ?>> Featured Product</label>
          <label class="form-check"><input type="checkbox" name="is_flash_sale" <?= ($edit['is_flash_sale']??0)?'checked':'' ?>> Flash Sale</label>
        </div>
        <div style="display:flex;gap:10px">
          <button type="submit" class="btn btn-primary"><?= $edit ? 'Update Product' : 'Add Product' ?></button>
          <a href="<?php echo BASE_PATH; ?>/admin/products.php" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>

    <!-- TABLE -->
    <div class="admin-table-wrap">
      <div class="admin-table-header"><span style="font-size:0.875rem;color:var(--gray-500)"><?= $products->num_rows ?> products</span></div>
      <table class="admin-table">
        <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($p = $products->fetch_assoc()): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><strong><?= htmlspecialchars($p['name']) ?></strong><br><small style="color:var(--gray-500)"><?= htmlspecialchars($p['brand'] ?? '') ?></small></td>
          <td><?= htmlspecialchars($p['category']) ?></td>
          <td><?= formatPrice($p['price']) ?></td>
          <td><?= $p['stock'] <= 5 ? '<span style="color:#e74c3c">'.$p['stock'].'</span>' : $p['stock'] ?></td>
          <td><?= $p['is_featured'] ? 'âœ…' : 'â€”' ?></td>
          <td>
            <div class="action-btns">
              <a href="?edit=<?= $p['id'] ?>" class="btn-edit">Edit</a>
              <form method="POST" style="display:inline" onsubmit="return confirm('Delete this product?')">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="btn-delete">Delete</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body></html>