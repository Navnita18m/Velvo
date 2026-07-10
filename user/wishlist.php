<?php
// WISHLIST PAGE
$pageTitle = 'My Wishlist';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireUserLogin();

$stmt = $pdo->prepare(
    "SELECT p.*, c.name AS cat_name, c.slug AS cat_slug
     FROM wishlist w
     JOIN products p ON w.product_id = p.id
     JOIN categories c ON p.category_id = c.id
     WHERE w.user_id = ?
     ORDER BY w.created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$wishlistItems = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>My Wishlist</h1>
        <p><?= count($wishlistItems) ?> saved item<?= count($wishlistItems) !== 1 ? 's' : '' ?></p>
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="sep">/</span>
            <span>Wishlist</span>
        </nav>
    </div>
</div>

<div class="container section-sm">
    <?php if (empty($wishlistItems)): ?>
        <div class="empty-state fade-in">
            <div class="empty-icon">❤️</div>
            <h3>Your Wishlist is Empty</h3>
            <p>Save your favourite items here to buy them later!</p>
            <a href="products.php" class="btn btn-primary btn-lg">Discover Products</a>
        </div>
    <?php else: ?>
        <div class="wishlist-grid">
            <?php foreach ($wishlistItems as $p):
                $finalPrice = discountedPrice($p['price'], $p['discount']);
            ?>
            <div class="product-card fade-in">
                <div class="product-img-wrap">
                    <img src="<?= htmlspecialchars(getProductImage($p['image'])) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy"/>
                    <?php if ($p['discount'] > 0): ?>
                        <span class="discount-badge">-<?= $p['discount'] ?>%</span>
                    <?php endif; ?>
                    <!-- Remove from Wishlist -->
                    <form method="POST" action="add_wishlist.php" style="position:absolute;top:10px;right:10px;z-index:2;">
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>"/>
                        <input type="hidden" name="redirect" value="wishlist.php"/>
                        <button type="submit" class="wishlist-btn wishlisted" title="Remove from wishlist">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                        </button>
                    </form>
                </div>
                <div class="product-body">
                    <span class="product-category"><?= htmlspecialchars($p['cat_name']) ?></span>
                    <h3 class="product-name">
                        <a href="product_details.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a>
                    </h3>
                    <div class="product-rating">
                        <?= renderStars($p['rating']) ?>
                        <span class="reviews-count">(<?= $p['reviews_count'] ?>)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current"><?= formatPrice($finalPrice) ?></span>
                        <?php if ($p['discount'] > 0): ?>
                            <span class="price-original"><?= formatPrice($p['price']) ?></span>
                            <span class="price-savings">-<?= $p['discount'] ?>%</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($p['stock'] > 0): ?>
                    <div class="product-actions">
                        <form method="POST" action="add_to_cart.php" style="flex:1;">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>"/>
                            <input type="hidden" name="quantity" value="1"/>
                            <button type="submit" class="btn btn-accent btn-full">🛒 Add to Cart</button>
                        </form>
                        <a href="product_details.php?id=<?= $p['id'] ?>" class="btn btn-outline">View</a>
                    </div>
                    <?php else: ?>
                        <div class="stock-badge out-stock mt-8">Out of Stock</div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
