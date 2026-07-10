<?php
// ADMIN DASHBOARD
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdminLogin();

// Stats
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue  = $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();

$pendingOrders   = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$processOrders   = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'processing'")->fetchColumn();
$deliveredOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'delivered'")->fetchColumn();
$cancelledOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'")->fetchColumn();

// Recent Orders
$recentOrders = $pdo->query(
    "SELECT o.*, u.name AS user_name
     FROM orders o
     JOIN users u ON o.user_id = u.id
     ORDER BY o.created_at DESC
     LIMIT 10"
)->fetchAll();

// Low stock products
$lowStock = $pdo->query(
    "SELECT p.*, c.name AS cat_name FROM products p
     JOIN categories c ON p.category_id = c.id
     WHERE p.stock <= 5
     ORDER BY p.stock ASC
     LIMIT 5"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dashboard | Velvo Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/style.css"/>
</head>
<body class="admin-body">

<!-- ===== ADMIN SIDEBAR ===== -->
<?php include 'admin_sidebar.php'; ?>

<!-- ===== ADMIN MAIN ===== -->
<div class="admin-main">

    <!-- Top Bar -->
    <div class="admin-topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <button class="hamburger" id="sidebarToggle" style="display:flex;" aria-label="Toggle sidebar">
                <span></span><span></span><span></span>
            </button>
            <div class="admin-topbar-title">Dashboard</div>
        </div>
        <div class="admin-topbar-right">
            <span style="font-size:.85rem;color:var(--subtext);">Welcome, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong></span>
            <a href="../user/index.php" class="btn btn-ghost btn-sm" target="_blank">View Store</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>

    <div class="admin-content">
        <?php showFlash(); ?>

        <!-- Stats Cards -->
        <div class="stats-grid fade-in">
            <div class="stat-card">
                <div class="stat-icon blue">📦</div>
                <div>
                    <div class="stat-value" data-count="<?= $totalProducts ?>"><?= number_format($totalProducts) ?></div>
                    <div class="stat-label">Total Products</div>
                    <div class="stat-change up">↑ Active listings</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">👥</div>
                <div>
                    <div class="stat-value" data-count="<?= $totalUsers ?>"><?= number_format($totalUsers) ?></div>
                    <div class="stat-label">Registered Users</div>
                    <div class="stat-change up">↑ Growing community</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">🛒</div>
                <div>
                    <div class="stat-value" data-count="<?= $totalOrders ?>"><?= number_format($totalOrders) ?></div>
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-change" style="color:var(--warning);">⏳ <?= $pendingOrders ?> pending</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">💰</div>
                <div>
                    <div class="stat-value" data-prefix="₹" data-count="<?= round($totalRevenue) ?>">₹<?= number_format($totalRevenue, 0) ?></div>
                    <div class="stat-label">Total Revenue</div>
                    <div class="stat-change up">↑ All time earnings</div>
                </div>
            </div>
        </div>

        <!-- Order Status Overview -->
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:28px;" class="fade-in">
            <?php
            $statusCards = [
                ['label'=>'Pending',    'count'=>$pendingOrders,   'cls'=>'badge-warning', 'icon'=>'⏳'],
                ['label'=>'Processing', 'count'=>$processOrders,   'cls'=>'badge-info',    'icon'=>'⚙️'],
                ['label'=>'Delivered',  'count'=>$deliveredOrders, 'cls'=>'badge-success', 'icon'=>'✅'],
                ['label'=>'Cancelled',  'count'=>$cancelledOrders, 'cls'=>'badge-danger',  'icon'=>'❌'],
            ];
            foreach ($statusCards as $sc): ?>
            <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:16px;display:flex;align-items:center;gap:12px;">
                <span style="font-size:1.5rem;"><?= $sc['icon'] ?></span>
                <div>
                    <div style="font-size:1.4rem;font-weight:800;"><?= $sc['count'] ?></div>
                    <div style="font-size:.78rem;color:var(--subtext);"><?= $sc['label'] ?> Orders</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;">

            <!-- Recent Orders Table -->
            <div class="admin-table-card fade-in">
                <div class="table-header">
                    <div class="table-title">Recent Orders</div>
                    <a href="view_orders.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                                <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--subtext);">No orders yet</td></tr>
                            <?php else: ?>
                            <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><strong>#<?= str_pad($order['id'],5,'0',STR_PAD_LEFT) ?></strong></td>
                                <td><?= htmlspecialchars($order['user_name']) ?></td>
                                <td><strong><?= formatPrice($order['total']) ?></strong></td>
                                <td><span class="badge badge-secondary"><?= strtoupper($order['payment_method']) ?></span></td>
                                <td><?= statusBadge($order['status']) ?></td>
                                <td style="font-size:.78rem;color:var(--subtext);"><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Low Stock & Quick Actions -->
            <div>
                <!-- Quick Actions -->
                <div class="admin-table-card fade-in" style="margin-bottom:20px;">
                    <div class="table-header"><div class="table-title">Quick Actions</div></div>
                    <div style="padding:16px;display:flex;flex-direction:column;gap:8px;">
                        <a href="add_product.php" class="btn btn-primary btn-full">+ Add New Product</a>
                        <a href="view_products.php" class="btn btn-ghost btn-full">📦 Manage Products</a>
                        <a href="view_orders.php" class="btn btn-ghost btn-full">🛒 View All Orders</a>
                        <a href="users.php" class="btn btn-ghost btn-full">👥 Manage Users</a>
                    </div>
                </div>

                <!-- Low Stock Alert -->
                <?php if (!empty($lowStock)): ?>
                <div class="admin-table-card fade-in">
                    <div class="table-header">
                        <div class="table-title">⚠️ Low Stock</div>
                        <a href="view_products.php" class="btn btn-ghost btn-sm">Manage</a>
                    </div>
                    <div style="padding:0 0 8px;">
                        <?php foreach ($lowStock as $lp): ?>
                        <div style="display:flex;align-items:center;gap:10px;padding:10px 16px;border-bottom:1px solid var(--border-light);">
                            <img src="<?= htmlspecialchars(getProductImageAdmin($lp['image'])) ?>" style="width:36px;height:36px;border-radius:6px;object-fit:cover;" alt=""/>
                            <div style="flex:1;min-width:0;">
                                <div style="font-size:.82rem;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($lp['name']) ?></div>
                                <div style="font-size:.72rem;color:var(--subtext);"><?= htmlspecialchars($lp['cat_name']) ?></div>
                            </div>
                            <span class="badge badge-danger"><?= $lp['stock'] ?> left</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div><!-- /.admin-content -->
</div><!-- /.admin-main -->

<script src="../js/script.js"></script>
</body>
</html>
