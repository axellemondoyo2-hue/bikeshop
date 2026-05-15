<?php
$pageTitle = "Register";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/auth.php";
$bp = BASE_PATH;
if (isLoggedIn()) { header("Location: $bp/index.php"); exit; }

$error = ""; $success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCSRF($_POST["csrf_token"] ?? "")) { $error = "Invalid request."; }
    else {
        $fullname = sanitize($_POST["fullname"] ?? "");
        $email = sanitize($_POST["email"] ?? "");
        $phone = sanitize($_POST["phone"] ?? "");
        $password = $_POST["password"] ?? "";
        $confirm = $_POST["confirm_password"] ?? "";
        if (!$fullname || !$email || !$password) { $error = "Please fill in all required fields."; }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $error = "Invalid email address."; }
        elseif (strlen($password) < 6) { $error = "Password must be at least 6 characters."; }
        elseif ($password !== $confirm) { $error = "Passwords do not match."; }
        else {
            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->bind_param("s", $email); $check->execute();
            if ($check->get_result()->num_rows > 0) { $error = "Email already registered."; }
            else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, phone) VALUES (?,?,?,?)");
                $stmt->bind_param("ssss", $fullname, $email, $hash, $phone);
                if ($stmt->execute()) {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = $conn->insert_id;
                    $_SESSION["user_name"] = $fullname;
                    $_SESSION["user_role"] = "user";
                    header("Location: $bp/index.php"); exit;
                } else { $error = "Registration failed. Please try again."; }
            }
        }
    }
}
$csrf = generateCSRF();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Register | VeloBlack</title>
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
      <h2 class="auth-left-title">Join the<br>VeloBlack Community.</h2>
      <p class="auth-left-sub">Create your account and get access to exclusive deals, order tracking, and more.</p>
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
      <h2>Create Account</h2>
      <p>Already have an account? <a href="<?= $bp ?>/login.php">Sign in</a></p>
      <?php if ($error): ?><div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:6px;margin-bottom:20px;font-size:0.875rem"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="POST" onsubmit="return validateForm(this)">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <div class="form-row">
          <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="fullname" class="form-control" placeholder="Juan dela Cruz" required value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>">
            <div class="form-error"></div>
          </div>
          <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" class="form-control" placeholder="+63 912 345 6789" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
          </div>
        </div>
        <div class="form-group">
          <label>Email Address *</label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          <div class="form-error"></div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Password *</label>
            <div class="input-wrap">
              <input type="password" id="pwd" name="password" class="form-control" placeholder="Min. 6 characters" required>
              <button type="button" class="input-toggle" onclick="togglePwd('pwd',this)">&#128065;</button>
            </div>
            <div class="form-error"></div>
          </div>
          <div class="form-group">
            <label>Confirm Password *</label>
            <div class="input-wrap">
              <input type="password" id="cpwd" name="confirm_password" class="form-control" placeholder="Repeat password" required>
              <button type="button" class="input-toggle" onclick="togglePwd('cpwd',this)">&#128065;</button>
            </div>
            <div class="form-error"></div>
          </div>
        </div>
        <label class="form-check" style="margin-bottom:20px">
          <input type="checkbox" required> I agree to the <a href="#">Terms of Service</a>
        </label>
        <button type="submit" class="btn btn-primary btn-full">Create Account</button>
      </form>
      <div class="auth-footer"><a href="<?= $bp ?>/index.php">&larr; Back to Shop</a></div>
    </div>
  </div>
</div>
<script>const BASE_PATH = '<?= $bp ?>';</script>
<script src="<?= $bp ?>/assets/js/main.js"></script>
<script>function togglePwd(id,btn){const f=document.getElementById(id);f.type=f.type==='password'?'text':'password';btn.textContent=f.type==='password'?'&#128065;':'&#128584;';}</script>
</body></html>
