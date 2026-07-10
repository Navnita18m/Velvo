<?php
// ADMIN VIEW PRODUCTS
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdminLogin();

$search   = sanitize($_GET['search'] ?? '');
$category = sanitize($_GET['category'] ?? '');

$sql    = "SELECT p.*, c.name AS cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];
if ($search) {
    $sql     .= " AND p.name LIKE ?";
    $params[] = "%$search%";
}
if ($category) {
    $sql     .= " AND p.category_id = ?";
    $params[] = $category;
}
$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Products | Velvo Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/style.css"/>
</head>
<body class="admin-body">
<?php include 'admin_sidebar.php'; ?>

<div class="admin-main">
    <div class="admin-topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <button class="hamburger" id="sidebarToggle" style="display:flex;"><span></span><span></span><span></span></button>
            <div class="admin-topbar-title">Products</div>
        </div>
        <div class="admin-topbar-right">
            <a href="add_product.php" class="btn btn-primary btn-sm">+ Add Product</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>

    <div class="admin-content">
        <?php showFlash(); ?>

        <div class="admin-table-card fade-in">
            <div class="table-header">
                <div class="table-title">All Products (<?= count($products) ?>)</div>
                <div class="table-filters">
                    <form method="GET" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                        <input type="text" name="search" class="search-input-sm"
                               placeholder="Search products..." value="<?= htmlspecialchars($search) ?>"/>
                        <select name="category" class="sort-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $category == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                        <?php if ($search || $category): ?>
                            <a href="view_products.php" class="btn btn-ghost btn-sm">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <th>Stock</th>
                            <th>Rating</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--subtext);">No products found.</td></tr>
                        <?php else: ?>
                        <?php foreach ($products as $i => $p):
                            $finalPrice = discountedPrice($p['price'], $p['discount']);
                        ?>
                        <tr>
                            <td style="color:var(--subtext);font-size:.8rem;"><?= $i + 1 ?></td>
                            <td>
                                <div class="table-product-info">
                                    <div class="product-thumb-sm">
                                        <img src="<?= htmlspecialchars(getProductImageAdmin($p['image'])) ?>" alt="<?= htmlspecialchars($p['name']) ?>"/>
                                    </div>
                                    <div>
                                        <div class="table-product-name" title="<?= htmlspecialchars($p['name']) ?>"><?= htmlspecialchars($p['name']) ?></div>
                                        <div style="font-size:.72rem;color:var(--subtext);">ID: <?= $p['id'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($p['cat_name']) ?></td>
                            <td>
                                <strong><?= formatPrice($finalPrice) ?></strong>
                                <?php if ($p['discount'] > 0): ?>
                                    <div style="font-size:.72rem;color:var(--muted);text-decoration:line-through;"><?= formatPrice($p['price']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= $p['discount'] > 0 ? '<span class="badge badge-danger">-'.$p['discount'].'%</span>' : '—' ?></td>
                            <td>
                                <?php if ($p['stock'] <= 0): ?>
                                    <span class="badge badge-danger">Out of Stock</span>
                                <?php elseif ($p['stock'] <= 5): ?>
                                    <span class="badge badge-warning"><?= $p['stock'] ?> left</span>
                                <?php else: ?>
                                    <span class="badge badge-success"><?= $p['stock'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= $p['rating'] ?> ⭐</td>
                            <td>
                                <?= $p['is_featured'] ? '<span class="badge badge-primary">Yes</span>' : '<span class="badge badge-secondary">No</span>' ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">✏️ Edit</a>
                                    <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                                       data-confirm="Delete '<?= htmlspecialchars($p['name']) ?>'? This cannot be undone.">🗑 Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
