<?php
// PRODUCT DETAILS PAGE
require_once '../includes/db.php';
require_once '../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { redirect('products.php'); }

$stmt = $pdo->prepare(
    "SELECT p.*, c.name AS cat_name, c.slug AS cat_slug
     FROM products p
     JOIN categories c ON p.category_id = c.id
     WHERE p.id = ?"
);
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { redirect('products.php'); }

$pageTitle = $product['name'];

// Related products
$related = $pdo->prepare(
    "SELECT p.*, c.name AS cat_name
     FROM products p
     JOIN categories c ON p.category_id = c.id
     WHERE p.category_id = ? AND p.id != ?
     ORDER BY RAND()
     LIMIT 4"
);
$related->execute([$product['category_id'], $id]);
$relatedProducts = $related->fetchAll();

// Reviews
$reviews = $pdo->prepare(
    "SELECT r.*, u.name AS user_name
     FROM reviews r
     JOIN users u ON r.user_id = u.id
     WHERE r.product_id = ?
     ORDER BY r.created_at DESC
     LIMIT 6"
);
$reviews->execute([$id]);
$reviews = $reviews->fetchAll();

// In wishlist?
$inWishlist = false;
if (isUserLoggedIn()) {
    $ws = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $ws->execute([$_SESSION['user_id'], $id]);
    $inWishlist = (bool)$ws->fetch();
}

$finalPrice = discountedPrice($product['price'], $product['discount']);

require_once '../includes/header.php';
?>

<div class="page-header" style="padding:28px 0;">
    <div class="container">
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="sep">/</span>
            <a href="products.php">Products</a>
            <span class="sep">/</span>
            <a href="products.php?category=<?= urlencode($product['cat_slug']) ?>"><?= htmlspecialchars($product['cat_name']) ?></a>
            <span class="sep">/</span>
            <span><?= htmlspecialchars(truncate($product['name'], 40)) ?></span>
        </nav>
    </div>
</div>

<div class="container" style="padding-bottom:60px;">

    <!-- Product Main -->
    <div class="product-detail-grid">

        <!-- Gallery -->
        <div class="product-gallery">
            <div class="main-image">
                <img src="<?= htmlspecialchars(getProductImage($product['image'])) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     id="mainProductImage"/>
            </div>
            <div class="thumb-grid">
                <?php for ($i = 0; $i < 4; $i++): ?>
                <div class="thumb <?= $i === 0 ? 'active' : '' ?>"
                     data-src="<?= htmlspecialchars(getProductImage($product['image'])) ?>">
                    <img src="<?= htmlspecialchars(getProductImage($product['image'])) ?>"
                         alt="View <?= $i + 1 ?>"/>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Info Panel -->
        <div class="product-info-panel">
            <span class="product-category"><?= htmlspecialchars($product['cat_name']) ?></span>
            <h1><?= htmlspecialchars($product['name']) ?></h1>

            <div class="product-rating">
                <?= renderStars($product['rating']) ?>
                <span class="reviews-count"><?= $product['rating'] ?> (<?= $product['reviews_count'] ?> reviews)</span>
            </div>

            <!-- Price -->
            <div class="big-price" style="margin:16px 0;">
                <span class="price-current" style="font-size:2rem;"><?= formatPrice($finalPrice) ?></span>
                <?php if ($product['discount'] > 0): ?>
                    <span class="price-original" style="font-size:1.1rem;margin-left:8px;"><?= formatPrice($product['price']) ?></span>
                    <span class="savings-chip">Save <?= $product['discount'] ?>%</span>
                <?php endif; ?>
            </div>

            <!-- Stock -->
            <?php if ($product['stock'] > 10): ?>
                <span class="stock-badge in-stock">✅ In Stock (<?= $product['stock'] ?> available)</span>
            <?php elseif ($product['stock'] > 0): ?>
                <span class="stock-badge low-stock">⚠️ Only <?= $product['stock'] ?> left!</span>
            <?php else: ?>
                <span class="stock-badge out-stock">❌ Out of Stock</span>
            <?php endif; ?>

            <!-- Description -->
            <p style="color:var(--subtext);line-height:1.8;margin:16px 0;font-size:.92rem;">
                <?= htmlspecialchars($product['description']) ?>
            </p>

            <?php if ($product['stock'] > 0): ?>
            <!-- Quantity Selector -->
            <div class="qty-label" style="font-size:.85rem;font-weight:600;margin-bottom:6px;">Quantity:</div>
            <div class="qty-selector">
                <button type="button" class="qty-btn minus">−</button>
                <input type="number" class="qty-input" id="mainQty" value="1" min="1" max="<?= $product['stock'] ?>"/>
                <button type="button" class="qty-btn plus">+</button>
            </div>

            <!-- Actions -->
            <div class="detail-actions">
                <form method="POST" action="add_to_cart.php" style="flex:1;">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>"/>
                    <input type="hidden" name="quantity" id="cartQty" value="1"/>
                    <button type="submit" class="btn btn-accent btn-full" onclick="document.getElementById('cartQty').value=document.getElementById('mainQty').value;">
                        🛒 Add to Cart
                    </button>
                </form>
                <form method="POST" action="checkout.php" style="flex:1;">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>"/>
                    <input type="hidden" name="buy_now" value="1"/>
                    <input type="hidden" name="quantity" id="buyQty" value="1"/>
                    <button type="submit" class="btn btn-success btn-full" onclick="document.getElementById('buyQty').value=document.getElementById('mainQty').value;">
                        ⚡ Buy Now
                    </button>
                </form>
            </div>
            <?php else: ?>
                <div class="mt-16"><a href="products.php" class="btn btn-ghost">Browse Similar Products</a></div>
            <?php endif; ?>

            <!-- Wishlist -->
            <form method="POST" action="add_wishlist.php" class="mt-12">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>"/>
                <input type="hidden" name="redirect" value="product_details.php?id=<?= $product['id'] ?>"/>
                <button type="submit" class="btn btn-ghost" style="width:100%;<?= $inWishlist ? 'color:var(--danger)' : '' ?>">
                    <?= $inWishlist ? '❤️ Wishlisted' : '🤍 Add to Wishlist' ?>
                </button>
            </form>

            <!-- Product Meta -->
            <div class="product-meta mt-16">
                <div class="meta-row">
                    <span class="meta-label">Category</span>
                    <span class="meta-value"><?= htmlspecialchars($product['cat_name']) ?></span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Stock</span>
                    <span class="meta-value"><?= $product['stock'] > 0 ? $product['stock'] . ' units' : 'Out of Stock' ?></span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Rating</span>
                    <span class="meta-value"><?= $product['rating'] ?> / 5.0</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Delivery</span>
                    <span class="meta-value">Free on orders above ₹999</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Returns</span>
                    <span class="meta-value">Easy 30-day returns</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="reviews-section fade-in">
        <h2 class="section-title">Customer Reviews</h2>

        <?php if (empty($reviews)): ?>
            <div style="padding:30px;background:var(--bg);border-radius:var(--radius);text-align:center;color:var(--subtext);margin-top:20px;">
                No reviews yet. Be the first to review this product!
            </div>
        <?php else: ?>
            <div style="margin-top:20px;">
                <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar"><?= strtoupper(substr($review['user_name'], 0, 1)) ?></div>
                            <div>
                                <div class="reviewer-name"><?= htmlspecialchars($review['user_name']) ?></div>
                                <div class="reviewer-date"><?= date('M d, Y', strtotime($review['created_at'])) ?></div>
                            </div>
                        </div>
                        <?= renderStars($review['rating']) ?>
                    </div>
                    <?php if ($review['comment']): ?>
                        <p class="review-text"><?= htmlspecialchars($review['comment']) ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
    <div style="margin-top:60px;" class="fade-in">
        <div class="section-header">
            <div>
                <h2 class="section-title">Related Products</h2>
                <p class="section-subtitle">You might also like</p>
            </div>
            <a href="products.php?category=<?= urlencode($product['cat_slug']) ?>" class="section-link">View More →</a>
        </div>
        <div class="products-grid">
            <?php foreach ($relatedProducts as $p):
                $fp = discountedPrice($p['price'], $p['discount']);
            ?>
            <div class="product-card">
                <div class="product-img-wrap">
                    <img src="<?= htmlspecialchars(getProductImage($p['image'])) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy"/>
                    <?php if ($p['discount'] > 0): ?>
                        <span class="discount-badge">-<?= $p['discount'] ?>%</span>
                    <?php endif; ?>
                </div>
                <div class="product-body">
                    <span class="product-category"><?= htmlspecialchars($p['cat_name']) ?></span>
                    <h3 class="product-name"><a href="product_details.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
                    <?= renderStars($p['rating']) ?>
                    <div class="product-price">
                        <span class="price-current"><?= formatPrice($fp) ?></span>
                        <?php if ($p['discount'] > 0): ?>
                            <span class="price-original"><?= formatPrice($p['price']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="product-actions">
                        <form method="POST" action="add_to_cart.php" style="flex:1;">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>"/>
                            <input type="hidden" name="quantity" value="1"/>
                            <button type="submit" class="btn btn-accent btn-full">🛒 Add to Cart</button>
                        </form>
                        <a href="product_details.php?id=<?= $p['id'] ?>" class="btn btn-outline">View</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php require_once '../includes/footer.php'; ?>
