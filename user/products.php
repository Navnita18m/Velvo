<?php
// PRODUCTS LISTING PAGE
$pageTitle = 'All Products';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

// Filters
$search   = sanitize($_GET['q'] ?? '');
$category = sanitize($_GET['category'] ?? '');
$sort     = sanitize($_GET['sort'] ?? 'newest');
$minPrice = (float)($_GET['min_price'] ?? 0);
$maxPrice = (float)($_GET['max_price'] ?? 99999);
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 12;

// Build query
$conditions = ['p.stock > 0'];
$params     = [];

if ($search) {
    $conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[]     = "%$search%";
    $params[]     = "%$search%";
}
if ($category) {
    $conditions[] = "c.slug = ?";
    $params[]     = $category;
}
if ($minPrice > 0) {
    $conditions[] = "(p.price * (1 - p.discount/100)) >= ?";
    $params[]     = $minPrice;
}
if ($maxPrice < 99999) {
    $conditions[] = "(p.price * (1 - p.discount/100)) <= ?";
    $params[]     = $maxPrice;
}

$where = implode(' AND ', $conditions);

$orderBy = match($sort) {
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'rating'     => 'p.rating DESC',
    'discount'   => 'p.discount DESC',
    'popular'    => 'p.reviews_count DESC',
    default      => 'p.created_at DESC',
};

$baseQuery = "SELECT p.*, c.name AS cat_name, c.slug AS cat_slug
              FROM products p
              JOIN categories c ON p.category_id = c.id
              WHERE $where";

// Count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM ($baseQuery) AS t");
$countStmt->execute($params);
$totalProducts = (int)$countStmt->fetchColumn();
$totalPages    = ceil($totalProducts / $perPage);
$offset        = ($page - 1) * $perPage;

// Fetch
$stmt = $pdo->prepare("$baseQuery ORDER BY $orderBy LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$products = $stmt->fetchAll();

// Categories for sidebar
$allCategories = $pdo->query("SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id = c.id GROUP BY c.id ORDER BY c.name")->fetchAll();

// Wishlist
$userWishlist = [];
if (isUserLoggedIn()) {
    $ws = $pdo->prepare("SELECT product_id FROM wishlist WHERE user_id = ?");
    $ws->execute([$_SESSION['user_id']]);
    $userWishlist = array_column($ws->fetchAll(), 'product_id');
}

$pageTitle = $search ? "Search: $search" : ($category ? ucfirst($category) : 'All Products');
$currentCategory = $category;
?>

<div class="page-header">
    <div class="container">
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <p><?= $totalProducts ?> products found</p>
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="sep">/</span>
            <span>Products</span>
            <?php if ($category): ?>
                <span class="sep">/</span>
                <span><?= htmlspecialchars(ucfirst($category)) ?></span>
            <?php endif; ?>
        </nav>
    </div>
</div>

<div class="container section-sm">
    <div class="products-layout">

        <!-- ===== SIDEBAR ===== -->
        <aside class="sidebar">
            <form method="GET" action="products.php" id="filterForm">
                <?php if ($search): ?>
                    <input type="hidden" name="q" value="<?= htmlspecialchars($search) ?>"/>
                <?php endif; ?>

                <div class="sidebar-section">
                    <div class="sidebar-title">Categories</div>
                    <?php foreach ($allCategories as $cat): ?>
                        <label class="filter-option">
                            <input type="radio" name="category" value="<?= htmlspecialchars($cat['slug']) ?>"
                                <?= $currentCategory === $cat['slug'] ? 'checked' : '' ?>
                                onchange="document.getElementById('filterForm').submit()"/>
                            <?= $cat['icon'] ?> <?= htmlspecialchars($cat['name']) ?>
                            <span style="margin-left:auto;font-size:.72rem;color:var(--subtext);">(<?= $cat['product_count'] ?>)</span>
                        </label>
                    <?php endforeach; ?>
                    <?php if ($currentCategory): ?>
                        <a href="products.php<?= $search ? '?q='.urlencode($search) : '' ?>" style="font-size:.8rem;color:var(--danger);margin-top:6px;display:block;">✕ Clear filter</a>
                    <?php endif; ?>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-title">Price Range</div>
                    <div class="price-range">
                        <input type="number" name="min_price" class="price-input" placeholder="Min ₹"
                               value="<?= $minPrice ?: '' ?>"/>
                        <span>—</span>
                        <input type="number" name="max_price" class="price-input" placeholder="Max ₹"
                               value="<?= $maxPrice < 99999 ? $maxPrice : '' ?>"/>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm btn-full mt-12">Apply</button>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-title">Sort By</div>
                    <?php
                    $sortOptions = [
                        'newest'     => 'Newest First',
                        'price_asc'  => 'Price: Low to High',
                        'price_desc' => 'Price: High to Low',
                        'rating'     => 'Top Rated',
                        'popular'    => 'Most Popular',
                        'discount'   => 'Biggest Discount',
                    ];
                    foreach ($sortOptions as $val => $label): ?>
                        <label class="filter-option">
                            <input type="radio" name="sort" value="<?= $val ?>"
                                <?= $sort === $val ? 'checked' : '' ?>
                                onchange="document.getElementById('filterForm').submit()"/>
                            <?= $label ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </form>
        </aside>

        <!-- ===== MAIN CONTENT ===== -->
        <div>
            <!-- Toolbar -->
            <div class="toolbar fade-in">
                <div class="toolbar-left">
                    Showing <strong><?= min(($page-1)*$perPage+1, $totalProducts) ?>–<?= min($page*$perPage, $totalProducts) ?></strong>
                    of <strong><?= $totalProducts ?></strong> products
                </div>
                <?php if ($search): ?>
                    <div>Search results for: <strong>"<?= htmlspecialchars($search) ?>"</strong></div>
                <?php endif; ?>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🔍</div>
                    <h3>No Products Found</h3>
                    <p>Try adjusting your search or filter to find what you're looking for.</p>
                    <a href="products.php" class="btn btn-primary">Browse All Products</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $p):
                        $finalPrice = discountedPrice($p['price'], $p['discount']);
                        $inWishlist = in_array($p['id'], $userWishlist);
                    ?>
                    <div class="product-card fade-in">
                        <div class="product-img-wrap">
                            <img src="<?= htmlspecialchars(getProductImage($p['image'])) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy"/>
                            <?php if ($p['discount'] > 0): ?>
                                <span class="discount-badge">-<?= $p['discount'] ?>%</span>
                            <?php endif; ?>
                            <form method="POST" action="add_wishlist.php" style="position:absolute;top:10px;right:10px;z-index:2;">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>"/>
                                <button type="submit" class="wishlist-btn <?= $inWishlist ? 'wishlisted' : '' ?>" aria-label="Wishlist">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="<?= $inWishlist ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2">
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

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php
                    $queryParams = $_GET;
                    if ($page > 1):
                        $queryParams['page'] = $page - 1;
                    ?>
                        <a href="?<?= http_build_query($queryParams) ?>" class="page-btn">‹</a>
                    <?php else: ?>
                        <span class="page-btn disabled">‹</span>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++):
                        $queryParams['page'] = $i;
                    ?>
                        <a href="?<?= http_build_query($queryParams) ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages):
                        $queryParams['page'] = $page + 1;
                    ?>
                        <a href="?<?= http_build_query($queryParams) ?>" class="page-btn">›</a>
                    <?php else: ?>
                        <span class="page-btn disabled">›</span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
