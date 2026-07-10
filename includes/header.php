<?php
// =============================================
// VELVO HEADER / NAVBAR
// =============================================
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$cartCount     = getCartCount($pdo);
$wishlistCount = getWishlistCount($pdo);

// Fetch categories for nav
$cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// Determine base path relative to calling file
$depth = substr_count(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']), '/') 
       - substr_count(str_replace('\\', '/', realpath(__DIR__ . '/../')), '/');
$base = str_repeat('../', $depth - substr_count(str_replace('\\', '/', realpath(__DIR__ . '/../')), '/') + substr_count(str_replace('\\', '/', realpath(__DIR__ . '/../')), '/'));

// Simple base path logic
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
$rootPath   = str_replace('\\', '/', realpath(__DIR__ . '/../'));
$relPath    = str_replace($rootPath, '', $scriptPath);
$depth      = substr_count(trim($relPath, '/'), '/');
$basePath   = str_repeat('../', $depth);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Velvo – Your premium one-stop online shopping destination for fashion, electronics, beauty and more." />
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | Velvo' : 'Velvo – Shop the Future' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?= $basePath ?>css/style.css" />
    <link rel="icon" href="<?= $basePath ?>image/favicon.png" type="image/png" />
</head>
<body>

<!-- ===== TOP BAR ===== -->
<div class="top-bar">
    <div class="container">
        <span>🎉 Free Shipping on Orders Above ₹999 | Use Code: VELVO10 for 10% Off</span>
        <div class="top-bar-right">
            <?php if (isUserLoggedIn()): ?>
                <span>Hello, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
            <?php else: ?>
                <a href="<?= $basePath ?>user/login.php">Login</a>
                <a href="<?= $basePath ?>user/register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ===== MAIN NAVBAR ===== -->
<header class="navbar" id="mainNavbar">
    <div class="container navbar-inner">

        <!-- Logo -->
        <a href="<?= $basePath ?>user/index.php" class="navbar-logo">
            <span class="logo-icon">V</span>
            <span class="logo-text">Velvo</span>
        </a>

        <!-- Search Bar -->
        <form class="search-bar" action="<?= $basePath ?>user/products.php" method="GET" role="search">
            <select name="category" class="search-category" aria-label="Category">
                <option value="">All Categories</option>
                <?php foreach ($cats as $cat): ?>
                    <option value="<?= htmlspecialchars($cat['slug']) ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input
                type="text"
                name="q"
                placeholder="Search for products, brands, categories..."
                value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                aria-label="Search products"
                class="search-input"
            />
            <button type="submit" class="search-btn" aria-label="Search">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
            </button>
        </form>

        <!-- Nav Icons -->
        <nav class="nav-icons" aria-label="User actions">

            <!-- Wishlist -->
            <a href="<?= $basePath ?>user/wishlist.php" class="nav-icon-btn" aria-label="Wishlist" title="Wishlist">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
                <?php if ($wishlistCount > 0): ?>
                    <span class="badge-count"><?= $wishlistCount ?></span>
                <?php endif; ?>
                <span class="icon-label">Wishlist</span>
            </a>

            <!-- Cart -->
            <a href="<?= $basePath ?>user/cart.php" class="nav-icon-btn" aria-label="Cart" title="Cart">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                <?php if ($cartCount > 0): ?>
                    <span class="badge-count"><?= $cartCount ?></span>
                <?php endif; ?>
                <span class="icon-label">Cart</span>
            </a>

            <!-- Profile Dropdown -->
            <div class="profile-dropdown">
                <button class="nav-icon-btn profile-btn" aria-label="Account" title="Account" id="profileToggle">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span class="icon-label">Account</span>
                </button>
                <div class="dropdown-menu" id="profileDropdown">
                    <?php if (isUserLoggedIn()): ?>
                        <div class="dropdown-header">
                            <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></strong>
                            <small><?= htmlspecialchars($_SESSION['user_email'] ?? '') ?></small>
                        </div>
                        <a href="<?= $basePath ?>user/profile.php">My Profile</a>
                        <a href="<?= $basePath ?>user/my_orders.php">My Orders</a>
                        <a href="<?= $basePath ?>user/wishlist.php">Wishlist</a>
                        <hr class="dropdown-divider"/>
                        <a href="<?= $basePath ?>user/logout.php" class="logout-link">Logout</a>
                    <?php else: ?>
                        <a href="<?= $basePath ?>user/login.php" class="btn-primary-sm">Login</a>
                        <a href="<?= $basePath ?>user/register.php">Create Account</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Hamburger (Mobile) -->
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </nav>
    </div>

    <!-- Category Navigation -->
    <nav class="category-nav" id="categoryNav" aria-label="Product categories">
        <div class="container">
            <ul class="category-list">
                <?php foreach ($cats as $cat): ?>
                    <li>
                        <a href="<?= $basePath ?>user/products.php?category=<?= urlencode($cat['slug']) ?>">
                            <span><?= $cat['icon'] ?></span>
                            <?= htmlspecialchars($cat['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li><a href="<?= $basePath ?>user/products.php?sort=newest"><span>🆕</span> New Arrivals</a></li>
                <li><a href="<?= $basePath ?>user/products.php?sort=discount"><span>🔥</span> Deals</a></li>
            </ul>
        </div>
    </nav>
</header>

<!-- Flash Message -->
<div class="flash-container">
    <?php showFlash(); ?>
</div>

<!-- Mobile Nav Overlay -->
<div class="mobile-overlay" id="mobileOverlay"></div>

<main class="main-content">
