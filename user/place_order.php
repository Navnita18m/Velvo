<?php
// PLACE ORDER
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireUserLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('checkout.php');
}

$userId        = $_SESSION['user_id'];
$fullName      = sanitize($_POST['full_name'] ?? '');
$email         = sanitize($_POST['email'] ?? '');
$phone         = sanitize($_POST['phone'] ?? '');
$address       = sanitize($_POST['address'] ?? '');
$city          = sanitize($_POST['city'] ?? '');
$state         = sanitize($_POST['state'] ?? '');
$pincode       = sanitize($_POST['pincode'] ?? '');
$paymentMethod = sanitize($_POST['payment_method'] ?? 'cod');

// Validate required fields
if (!$fullName || !$email || !$phone || !$address || !$city || !$state || !$pincode) {
    setFlash('error', 'Please fill in all required delivery details.');
    redirect('checkout.php');
}

// Fetch cart
$stmt = $pdo->prepare(
    "SELECT c.quantity, p.id AS product_id, p.name, p.price, p.discount, p.stock
     FROM cart c
     JOIN products p ON c.product_id = p.id
     WHERE c.user_id = ?"
);
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    setFlash('error', 'Your cart is empty.');
    redirect('cart.php');
}

// Calculate total
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += discountedPrice($item['price'], $item['discount']) * $item['quantity'];
}
$shipping = $subtotal > 999 ? 0 : 79;
$total    = $subtotal + $shipping;

try {
    $pdo->beginTransaction();

    // Insert order
    $orderStmt = $pdo->prepare(
        "INSERT INTO orders (user_id, full_name, email, phone, address, city, state, pincode, payment_method, total, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
    );
    $orderStmt->execute([$userId, $fullName, $email, $phone, $address, $city, $state, $pincode, $paymentMethod, $total]);
    $orderId = $pdo->lastInsertId();

    // Insert order items & reduce stock
    $itemStmt  = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
    $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

    foreach ($cartItems as $item) {
        $finalPrice = discountedPrice($item['price'], $item['discount']);
        $itemStmt->execute([$orderId, $item['product_id'], $item['name'], $item['quantity'], $finalPrice]);
        $stockStmt->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
    }

    // Clear cart
    $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$userId]);

    // Update user address
    $pdo->prepare("UPDATE users SET phone=?, address=?, city=?, state=?, pincode=? WHERE id=?")
        ->execute([$phone, $address, $city, $state, $pincode, $userId]);

    $pdo->commit();

    setFlash('success', '🎉 Order #' . $orderId . ' placed successfully! Thank you for shopping with Velvo!');
    redirect('my_orders.php');

} catch (Exception $e) {
    $pdo->rollBack();
    setFlash('error', 'Failed to place order. Please try again.');
    redirect('checkout.php');
}
