<?php
$pageTitle = "Login";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/auth.php";
$bp = BASE_PATH;
if (isLoggedIn()) { header("Location: $bp/index.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCSRF($_POST["csrf_token"] ?? "")) { $error = "Invalid request."; }
    else {
        $email = sanitize($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        if ($email && $password) {
            $stmt = $conn->prepare("SELECT id, fullname, password, role FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            if ($user && password_verify($password, $user["password"])) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["fullname"];
                $_SESSION["user_role"] = $user["role"];
                $redirect = $_SESSION["redirect_after_login"] ?? "$bp/index.php";
                unset($_SESSION["redirect_after_login"]);
                header("Location: $redirect"); exit;
            } else { $error = "Invalid email or password."; }
        } else { $error = "Please fill in all fields."; }
    }
}
$csrf = generateCSRF();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login | VeloBlack</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $bp ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= $bp ?>/assets/css/pages.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-left">
    <div class="auth-left-bg"></div>
    <div class="auth-left-content">
      <a href="<?= $bp ?>/index.php" class="auth-left-logo">&#9881; VeloBlack</a>
      <h2 class="auth-left-title">Welcome Back,<br>Rider.</h2>
      <p class="auth-left-sub">Log in to access your orders,<br>wishlist, and exclusive deals.</p>
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
      <h2>Sign In</h2>
      <p>Don't have an account? <a href="<?= $bp ?>/register.php">Register here</a></p>
      <?php if ($error): ?><div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:6px;margin-bottom:20px;font-size:0.875rem"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="POST" onsubmit="return validateForm(this)">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          <div class="form-error"></div>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrap">
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            <button type="button" class="input-toggle" onclick="togglePwd('password',this)">&#128065;</button>
          </div>
          <div class="form-error"></div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
          <label class="form-check"><input type="checkbox" name="remember"> Remember me</label>
          <a href="#" style="font-size:0.82rem;color:var(--gray-600)">Forgot password?</a>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Sign In</button>
      </form>
      <div class="auth-footer">
        <a href="<?= $bp ?>/index.php">&larr; Back to Shop</a>
      </div>
    </div>
  </div>
</div>
<script>const BASE_PATH = '<?= $bp ?>';</script>
<script src="<?= $bp ?>/assets/js/main.js"></script>
<script>
function togglePwd(id, btn) {
  const f = document.getElementById(id);
  f.type = f.type === 'password' ? 'text' : 'password';
  btn.textContent = f.type === 'password' ? '&#128065;' : '&#128584;';
}
</script>
</body></html>
