<?php
// MY ORDERS
$pageTitle = 'My Orders';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireUserLogin();

// Fetch orders
$stmt = $pdo->prepare(
    "SELECT o.*, COUNT(oi.id) AS item_count
     FROM orders o
     LEFT JOIN order_items oi ON o.id = oi.order_id
     WHERE o.user_id = ?
     GROUP BY o.id
     ORDER BY o.created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>My Orders</h1>
        <p><?= count($orders) ?> order<?= count($orders) !== 1 ? 's' : '' ?> placed</p>
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="sep">/</span>
            <span>My Orders</span>
        </nav>
    </div>
</div>

<div class="container section-sm">
    <?php if (empty($orders)): ?>
        <div class="empty-state fade-in">
            <div class="empty-icon">📦</div>
            <h3>No Orders Yet</h3>
            <p>You haven't placed any orders. Start shopping to see your orders here!</p>
            <a href="products.php" class="btn btn-primary btn-lg">Shop Now</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order):
            // Fetch order items
            $itemsStmt = $pdo->prepare(
                "SELECT oi.*, p.image FROM order_items oi
                 LEFT JOIN products p ON oi.product_id = p.id
                 WHERE oi.order_id = ?"
            );
            $itemsStmt->execute([$order['id']]);
            $items = $itemsStmt->fetchAll();
        ?>
        <div class="order-card fade-in">
            <div class="order-card-header">
                <div>
                    <div class="order-id">Order #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></div>
                    <div class="order-date">
                        Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;">
                    <?= statusBadge($order['status']) ?>
                    <span style="font-size:.82rem;color:var(--subtext);"><?= $order['item_count'] ?> item<?= $order['item_count'] !== 1 ? 's' : '' ?></span>
                </div>
            </div>

            <div class="order-card-body">
                <?php foreach (array_slice($items, 0, 3) as $item): ?>
                <div class="order-item-row">
                    <div class="order-item-img">
                        <?php if ($item['image']): ?>
                            <img src="<?= htmlspecialchars(getProductImage($item['image'])) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>"/>
                        <?php else: ?>
                            <div style="width:100%;height:100%;background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">📦</div>
                        <?php endif; ?>
                    </div>
                    <div style="flex:1;">
                        <div class="order-item-name"><?= htmlspecialchars($item['product_name']) ?></div>
                        <div class="order-item-qty">Qty: <?= $item['quantity'] ?> × <?= formatPrice($item['price']) ?></div>
                    </div>
                    <div class="order-item-price"><?= formatPrice($item['price'] * $item['quantity']) ?></div>
                </div>
                <?php endforeach; ?>
                <?php if (count($items) > 3): ?>
                    <div style="font-size:.8rem;color:var(--subtext);padding:8px 0;">
                        + <?= count($items) - 3 ?> more item<?= (count($items) - 3) > 1 ? 's' : '' ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="order-card-footer">
                <div>
                    <div class="order-total">Total: <?= formatPrice($order['total']) ?></div>
                    <div style="font-size:.78rem;color:var(--subtext);margin-top:2px;">
                        Payment: <?= strtoupper($order['payment_method']) ?> •
                        Delivered to: <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?>
                    </div>
                </div>
                <div style="display:flex;gap:8px;">
                    <?php if ($order['status'] === 'pending'): ?>
                        <span class="badge badge-warning">⏳ Awaiting Confirmation</span>
                    <?php elseif ($order['status'] === 'delivered'): ?>
                        <span class="badge badge-success">✅ Delivered</span>
                    <?php elseif ($order['status'] === 'shipped'): ?>
                        <span class="badge badge-primary">🚚 On the Way</span>
                    <?php elseif ($order['status'] === 'cancelled'): ?>
                        <span class="badge badge-danger">❌ Cancelled</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
