<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
$cartCount = getCartCount();
$flash = getFlashMessage();
$currentPage = basename($_SERVER['PHP_SELF']);
$bp = BASE_PATH;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>VeloBlack Bike Shop</title>
    <meta name="description" content="Premium bike parts and accessories. Shop brakes, tires, chains, helmets and more.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $bp ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= $bp ?>/assets/css/components.css">
    <link rel="stylesheet" href="<?= $bp ?>/assets/css/components2.css">
    <link rel="stylesheet" href="<?= $bp ?>/assets/css/pages.css">
    <?= isset($extraCSS) ? $extraCSS : '' ?>
</head>
<body>

<?php if ($flash): ?>
<div class="flash-toast flash-<?= $flash['type'] ?>" id="flashToast">
    <span><?= htmlspecialchars($flash['message']) ?></span>
    <button onclick="this.parentElement.remove()">&#x2715;</button>
</div>
<?php endif; ?>

<!-- NAVBAR -->
<header class="navbar" id="navbar">
    <div class="nav-container">
        <a href="<?= $bp ?>/index.php" class="nav-logo">
            <span class="logo-icon">&#9881;</span>
            <span class="logo-text">Velo<strong>Black</strong></span>
        </a>
        <div class="nav-search">
            <form action="<?= $bp ?>/products.php" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search bike parts, brands..."
                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                       id="searchInput" autocomplete="off">
                <button type="submit" class="search-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                </button>
            </form>
            <div class="search-suggestions" id="searchSuggestions"></div>
        </div>
        <div class="nav-actions">
            <?php if (isLoggedIn()): ?>
                <a href="<?= $bp ?>/dashboard.php" class="nav-user">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span class="nav-user-name"><?= htmlspecialchars(explode(' ', $_SESSION['user_name'] ?? 'Account')[0]) ?></span>
                </a>
                <?php if (isAdmin()): ?>
                <a href="<?= $bp ?>/admin/dashboard.php" class="nav-admin-btn">Admin</a>
                <?php endif; ?>
                <a href="<?= $bp ?>/logout.php" class="nav-logout">Logout</a>
            <?php else: ?>
                <a href="<?= $bp ?>/login.php" class="nav-auth-btn">Login</a>
                <a href="<?= $bp ?>/register.php" class="nav-auth-btn nav-auth-btn--outline">Register</a>
            <?php endif; ?>
            <a href="<?= $bp ?>/cart.php" class="nav-cart" id="cartIconLink">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                <span class="cart-badge" id="cartBadge"><?= $cartCount ?></span>
            </a>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-search">
            <form action="<?= $bp ?>/products.php" method="GET">
                <input type="text" name="search" placeholder="Search bike parts...">
                <button type="submit">Search</button>
            </form>
        </div>
        <nav class="mobile-nav">
            <a href="<?= $bp ?>/index.php">Home</a>
            <a href="<?= $bp ?>/products.php">Products</a>
            <a href="<?= $bp ?>/products.php?category=brakes">Brakes</a>
            <a href="<?= $bp ?>/products.php?category=tires">Tires</a>
            <a href="<?= $bp ?>/products.php?category=helmets">Helmets</a>
            <a href="<?= $bp ?>/cart.php">Cart (<?= $cartCount ?>)</a>
            <?php if (isLoggedIn()): ?>
                <a href="<?= $bp ?>/dashboard.php">My Account</a>
                <a href="<?= $bp ?>/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?= $bp ?>/login.php">Login</a>
                <a href="<?= $bp ?>/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="cat-nav">
    <div class="cat-nav-inner">
        <?php
        $cats = ['brakes'=>'&#128721; Brakes','tires'=>'&#11093; Tires','chains'=>'&#9939;&#65039; Chains','helmets'=>'&#9937;&#65039; Helmets','suspension'=>'&#128295; Suspension','handlebars'=>'&#128690; Handlebars','pedals'=>'&#129430; Pedals','lights'=>'&#128161; Lights'];
        foreach ($cats as $slug => $label):
            $active = (isset($_GET['category']) && $_GET['category'] === $slug) ? 'active' : '';
        ?>
        <a href="<?= $bp ?>/products.php?category=<?= $slug ?>" class="cat-nav-item <?= $active ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>
</div>

<main class="main-content">
