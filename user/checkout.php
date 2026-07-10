<?php
// CHECKOUT PAGE
$pageTitle = 'Checkout';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireUserLogin();

// Fetch cart items
$stmt = $pdo->prepare(
    "SELECT c.quantity, p.id AS product_id, p.name, p.price, p.discount, p.image, p.stock
     FROM cart c
     JOIN products p ON c.product_id = p.id
     WHERE c.user_id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    setFlash('error', 'Your cart is empty. Add items before checkout.');
    redirect('products.php');
}

// Totals
$subtotal = 0;
$savings  = 0;
foreach ($cartItems as $item) {
    $fp       = discountedPrice($item['price'], $item['discount']);
    $subtotal += $fp * $item['quantity'];
    $savings  += ($item['price'] - $fp) * $item['quantity'];
}
$shipping = $subtotal > 999 ? 0 : 79;
$total    = $subtotal + $shipping;

// Pre-fill user info
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$_SESSION['user_id']]);
$user = $user->fetch();

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Checkout</h1>
        <p>Complete your purchase securely</p>
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="sep">/</span>
            <a href="cart.php">Cart</a>
            <span class="sep">/</span>
            <span>Checkout</span>
        </nav>
    </div>
</div>

<div class="container section-sm">
    <div class="checkout-layout">

        <!-- Checkout Form -->
        <div>
            <form method="POST" action="place_order.php" data-validate>

                <!-- Step 1: Customer Details -->
                <div class="checkout-form-card mb-16">
                    <div class="checkout-step-title">
                        <span class="step-num">1</span>
                        Delivery Information
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="full_name">Full Name <span class="req">*</span></label>
                            <input type="text" id="full_name" name="full_name" class="form-control"
                                   value="<?= htmlspecialchars($user['name'] ?? '') ?>" required placeholder="John Doe"/>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email <span class="req">*</span></label>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>" required placeholder="you@example.com"/>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number <span class="req">*</span></label>
                        <input type="tel" id="phone" name="phone" class="form-control"
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required placeholder="+91 98765 43210"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="address">Delivery Address <span class="req">*</span></label>
                        <textarea id="address" name="address" class="form-control" required
                                  placeholder="House no., Street, Landmark"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="city">City <span class="req">*</span></label>
                            <input type="text" id="city" name="city" class="form-control"
                                   value="<?= htmlspecialchars($user['city'] ?? '') ?>" required placeholder="Mumbai"/>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="state">State <span class="req">*</span></label>
                            <select id="state" name="state" class="form-control" required>
                                <option value="">Select State</option>
                                <?php
                                $states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi'];
                                foreach ($states as $s):
                                    $sel = ($user['state'] ?? '') === $s ? 'selected' : '';
                                ?>
                                    <option value="<?= $s ?>" <?= $sel ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" style="max-width:200px;">
                        <label class="form-label" for="pincode">Pincode <span class="req">*</span></label>
                        <input type="text" id="pincode" name="pincode" class="form-control"
                               value="<?= htmlspecialchars($user['pincode'] ?? '') ?>" required
                               placeholder="400001" maxlength="6" pattern="[0-9]{6}"/>
                    </div>
                </div>

                <!-- Step 2: Payment Method -->
                <div class="checkout-form-card mb-16">
                    <div class="checkout-step-title">
                        <span class="step-num">2</span>
                        Payment Method
                    </div>
                    <div class="payment-options">
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="pay_cod" value="cod" checked/>
                            <span class="payment-icon">💵</span>
                            <label for="pay_cod">
                                <strong>Cash on Delivery</strong><br/>
                                <small style="color:var(--subtext);">Pay when your order arrives</small>
                            </label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="pay_upi" value="upi"/>
                            <span class="payment-icon">📱</span>
                            <label for="pay_upi">
                                <strong>UPI / QR Code</strong><br/>
                                <small style="color:var(--subtext);">PhonePe, Google Pay, Paytm</small>
                            </label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="pay_card" value="card"/>
                            <span class="payment-icon">💳</span>
                            <label for="pay_card">
                                <strong>Credit / Debit Card</strong><br/>
                                <small style="color:var(--subtext);">Visa, Mastercard, RuPay</small>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-full btn-lg" id="placeOrderBtn">
                    🔒 Place Order — <?= formatPrice($total) ?>
                </button>
                <p style="text-align:center;font-size:.75rem;color:var(--subtext);margin-top:10px;">
                    🔒 Secure & Encrypted Checkout. Your data is safe with us.
                </p>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="order-summary fade-in">
            <div class="summary-title">Order Summary</div>

            <?php foreach ($cartItems as $item):
                $fp = discountedPrice($item['price'], $item['discount']);
            ?>
            <div style="display:flex;gap:10px;padding:10px 0;border-bottom:1px solid var(--border-light);align-items:center;">
                <img src="<?= htmlspecialchars(getProductImage($item['image'])) ?>" style="width:44px;height:44px;object-fit:cover;border-radius:6px;border:1px solid var(--border);" alt=""/>
                <div style="flex:1;">
                    <div style="font-size:.82rem;font-weight:600;"><?= htmlspecialchars(truncate($item['name'], 35)) ?></div>
                    <div style="font-size:.75rem;color:var(--subtext);">Qty: <?= $item['quantity'] ?></div>
                </div>
                <div style="font-size:.88rem;font-weight:700;"><?= formatPrice($fp * $item['quantity']) ?></div>
            </div>
            <?php endforeach; ?>

            <div class="summary-row mt-12">
                <span>Subtotal</span>
                <span><?= formatPrice($subtotal) ?></span>
            </div>
            <?php if ($savings > 0): ?>
            <div class="summary-row">
                <span>Savings</span>
                <span class="discount-text">-<?= formatPrice($savings) ?></span>
            </div>
            <?php endif; ?>
            <div class="summary-row">
                <span>Shipping</span>
                <span><?= $shipping === 0 ? '<span style="color:var(--success)">FREE</span>' : formatPrice($shipping) ?></span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span><?= formatPrice($total) ?></span>
            </div>
            <?php if ($savings > 0): ?>
                <div style="background:#DCFCE7;color:var(--success);font-size:.78rem;font-weight:600;padding:8px;border-radius:6px;text-align:center;margin-top:8px;">
                    🎉 Saving <?= formatPrice($savings) ?> on this order!
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
