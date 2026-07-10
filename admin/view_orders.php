<?php
// ADMIN VIEW ORDERS
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdminLogin();

$search = sanitize($_GET['search'] ?? '');
$status = sanitize($_GET['status'] ?? '');

$sql = "SELECT o.*, u.name AS user_name, u.email AS user_email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (o.id = ? OR o.full_name LIKE ? OR o.email LIKE ? OR o.phone LIKE ?)";
    $params[] = $search; // exact ID matching
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($status) {
    $sql .= " AND o.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Orders | Velvo Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;family=Playfair+Display:wght@600;700&amp;display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/style.css"/>
</head>
<body class="admin-body">
<?php include 'admin_sidebar.php'; ?>

<div class="admin-main">
    <div class="admin-topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <button class="hamburger" id="sidebarToggle" style="display:flex;"><span></span><span></span><span></span></button>
            <div class="admin-topbar-title">Orders Management</div>
        </div>
        <div class="admin-topbar-right">
            <a href="../user/index.php" class="btn btn-ghost btn-sm" target="_blank">View Store</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>

    <div class="admin-content">
        <?php showFlash(); ?>

        <div class="admin-table-card fade-in">
            <div class="table-header">
                <div class="table-title">Orders Listing (<?= count($orders) ?>)</div>
                <div class="table-filters">
                    <form method="GET" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                        <input type="text" name="search" class="search-input-sm"
                               placeholder="Search ID, Name, Phone..." value="<?= htmlspecialchars($search) ?>"/>
                        <select name="status" class="sort-select">
                            <option value="">All Statuses</option>
                            <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="processing" <?= $status === 'processing' ? 'selected' : '' ?>>Processing</option>
                            <option value="shipped" <?= $status === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                            <option value="delivered" <?= $status === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                            <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                        <?php if ($search || $status): ?>
                            <a href="view_orders.php" class="btn btn-ghost btn-sm">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Info</th>
                            <th>Shipping Details</th>
                            <th>Total Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Order Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--subtext);">No orders found matching filters.</td></tr>
                        <?php else: ?>
                        <?php foreach ($orders as $order):
                            // Fetch items preview for this order
                            $itemsStmt = $pdo->prepare("SELECT product_name, quantity FROM order_items WHERE order_id = ?");
                            $itemsStmt->execute([$order['id']]);
                            $items = $itemsStmt->fetchAll();
                        ?>
                        <tr>
                            <td>
                                <strong>#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></strong>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($order['full_name']) ?></strong>
                                <div style="font-size:.75rem;color:var(--subtext);"><?= htmlspecialchars($order['email']) ?></div>
                                <div style="font-size:.75rem;color:var(--subtext);"><?= htmlspecialchars($order['phone']) ?></div>
                            </td>
                            <td style="max-width:250px; font-size:.82rem;">
                                <div style="font-weight:500;"><?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> - <?= htmlspecialchars($order['pincode']) ?></div>
                                <div style="font-size:.72rem;color:var(--subtext);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= htmlspecialchars($order['address']) ?>"><?= htmlspecialchars($order['address']) ?></div>
                            </td>
                            <td>
                                <strong><?= formatPrice($order['total']) ?></strong>
                                <div style="font-size:.72rem;color:var(--subtext);"><?= count($items) ?> distinct item(s)</div>
                            </td>
                            <td>
                                <span class="badge badge-secondary"><?= strtoupper($order['payment_method']) ?></span>
                            </td>
                            <td>
                                <?= statusBadge($order['status']) ?>
                            </td>
                            <td style="font-size:.78rem;color:var(--subtext);">
                                <?= date('d M Y', strtotime($order['created_at'])) ?>
                                <div style="font-size:.72rem;color:var(--muted);"><?= date('h:i A', strtotime($order['created_at'])) ?></div>
                            </td>
                            <td>
                                <div style="display:flex;flex-direction:column;gap:4px;">
                                    <form method="POST" action="update_status.php" style="display:flex;gap:4px;align-items:center;">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>"/>
                                        <select name="status" class="sort-select" style="padding:4px 8px;font-size:.75rem;" onchange="this.form.submit()">
                                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                                            <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                            <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                    </form>
                                    <div style="font-size:.72rem;color:var(--primary);margin-top:2px;">
                                        Items: 
                                        <?php 
                                            $names = [];
                                            foreach($items as $it) {
                                                $names[] = htmlspecialchars($it['product_name']) . " (x" . $it['quantity'] . ")";
                                            }
                                            echo truncate(implode(', ', $names), 60);
                                        ?>
                                    </div>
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
