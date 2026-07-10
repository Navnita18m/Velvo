<?php
// CART PAGE
$pageTitle = 'Shopping Cart';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireUserLogin();

// Handle quantity update & remove
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_qty'])) {
        $cartId  = (int)$_POST['cart_id'];
        $qty     = max(1, (int)$_POST['quantity']);
        $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?")
            ->execute([$qty, $cartId, $_SESSION['user_id']]);
        setFlash('success', 'Cart updated.');
    } elseif (isset($_POST['remove_item'])) {
        $cartId = (int)$_POST['cart_id'];
        $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?")
            ->execute([$cartId, $_SESSION['user_id']]);
        setFlash('success', 'Item removed from cart.');
    } elseif (isset($_POST['clear_cart'])) {
        $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$_SESSION['user_id']]);
        setFlash('success', 'Cart cleared.');
    }
    redirect('cart.php');
}

// Fetch cart items
$stmt = $pdo->prepare(
    "SELECT c.id AS cart_id, c.quantity, p.id AS product_id,
            p.name, p.price, p.discount, p.image, p.stock,
            cat.name AS cat_name
     FROM cart c
     JOIN products p ON c.product_id = p.id
     JOIN categories cat ON p.category_id = cat.id
     WHERE c.user_id = ?
     ORDER BY c.created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$cartItems = $stmt->fetchAll();

// Compute totals
$subtotal = 0;
$savings  = 0;
foreach ($cartItems as $item) {
    $final     = discountedPrice($item['price'], $item['discount']);
    $subtotal += $final * $item['quantity'];
    $savings  += ($item['price'] - $final) * $item['quantity'];
}
$shipping = $subtotal > 999 ? 0 : 79;
$total    = $subtotal + $shipping;

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Shopping Cart</h1>
        <p><?= count($cartItems) ?> item<?= count($cartItems) !== 1 ? 's' : '' ?> in your cart</p>
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="sep">/</span>
            <span>Cart</span>
        </nav>
    </div>
</div>

<div class="container section-sm">
    <?php if (empty($cartItems)): ?>
        <div class="empty-state fade-in">
            <div class="empty-icon">🛒</div>
            <h3>Your Cart is Empty</h3>
            <p>Looks like you haven't added anything to your cart yet. Start shopping!</p>
            <a href="products.php" class="btn btn-primary btn-lg">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <!-- Cart Items -->
            <div class="cart-items">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                    <h2 style="font-size:1rem;font-weight:700;">Cart Items</h2>
                    <form method="POST">
                        <input type="hidden" name="clear_cart" value="1"/>
                        <button type="submit" class="btn btn-ghost btn-sm"
                                data-confirm="Remove all items from cart?">
                            🗑 Clear Cart
                        </button>
                    </form>
                </div>

                <?php foreach ($cartItems as $item):
                    $finalPrice = discountedPrice($item['price'], $item['discount']);
                    $itemTotal  = $finalPrice * $item['quantity'];
                ?>
                <div class="cart-item fade-in">
                    <div class="cart-item-img">
                        <img src="<?= htmlspecialchars(getProductImage($item['image'])) ?>" alt="<?= htmlspecialchars($item['name']) ?>"/>
                    </div>
                    <div class="cart-item-info">
                        <div class="cart-item-category"><?= htmlspecialchars($item['cat_name']) ?></div>
                        <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
                        <div class="cart-item-price">
                            <?= formatPrice($finalPrice) ?>
                            <?php if ($item['discount'] > 0): ?>
                                <span class="cart-item-original"><?= formatPrice($item['price']) ?></span>
                                <span class="price-savings" style="font-size:.75rem;">-<?= $item['discount'] ?>%</span>
                            <?php endif; ?>
                        </div>
                        <div class="cart-item-actions">
                            <!-- Quantity -->
                            <form method="POST" class="cart-qty-form">
                                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>"/>
                                <input type="hidden" name="update_qty" value="1"/>
                                <div class="qty-selector" style="border-width:1px;">
                                    <button type="button" class="qty-btn minus">−</button>
                                    <input type="number" class="qty-input" name="quantity"
                                           value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>"/>
                                    <button type="button" class="qty-btn plus">+</button>
                                </div>
                            </form>
                            <!-- Remove -->
                            <form method="POST">
                                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>"/>
                                <input type="hidden" name="remove_item" value="1"/>
                                <button type="submit" class="cart-remove-btn" data-confirm="Remove this item from cart?">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6m4-6v6"/><path d="M9 6V4h6v2"/>
                                    </svg>
                                    Remove
                                </button>
                            </form>
                            <a href="product_details.php?id=<?= $item['product_id'] ?>" style="font-size:.8rem;color:var(--primary);">View Details</a>
                        </div>
                    </div>
                    <div class="cart-item-subtotal">
                        <?= formatPrice($itemTotal) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Summary -->
            <div class="order-summary fade-in">
                <div class="summary-title">Order Summary</div>
                <div class="summary-row">
                    <span>Subtotal (<?= count($cartItems) ?> items)</span>
                    <span><?= formatPrice($subtotal) ?></span>
                </div>
                <?php if ($savings > 0): ?>
                <div class="summary-row">
                    <span>Discount</span>
                    <span class="discount-text">-<?= formatPrice($savings) ?></span>
                </div>
                <?php endif; ?>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span><?= $shipping === 0 ? '<span style="color:var(--success);">FREE</span>' : formatPrice($shipping) ?></span>
                </div>
                <?php if ($shipping > 0): ?>
                    <div style="font-size:.75rem;color:var(--success);margin-top:-6px;padding-bottom:8px;">
                        Add ₹<?= number_format(999 - $subtotal, 2) ?> more for free delivery!
                    </div>
                <?php endif; ?>
                <div class="summary-row total">
                    <span>Total Amount</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
                <?php if ($savings > 0): ?>
                    <div style="background:#DCFCE7;color:var(--success);font-size:.8rem;font-weight:600;padding:8px 12px;border-radius:6px;margin-top:8px;text-align:center;">
                        🎉 You save <?= formatPrice($savings) ?> on this order!
                    </div>
                <?php endif; ?>
                <a href="checkout.php" class="btn btn-primary btn-full btn-lg mt-16">
                    Proceed to Checkout →
                </a>
                <a href="products.php" class="btn btn-ghost btn-full mt-8" style="font-size:.85rem;">
                    ← Continue Shopping
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
