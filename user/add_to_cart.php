<?php
// ADD TO CART
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isUserLoggedIn()) {
    setFlash('error', 'Please login to add items to your cart.');
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('products.php');
}

$productId = (int)($_POST['product_id'] ?? 0);
$quantity  = max(1, (int)($_POST['quantity'] ?? 1));
$userId    = $_SESSION['user_id'];

if (!$productId) {
    setFlash('error', 'Invalid product.');
    redirect('products.php');
}

// Check product exists and has stock
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND stock > 0");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Product is out of stock or unavailable.');
    redirect('products.php');
}

$quantity = min($quantity, $product['stock']);

// Insert or update cart
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->execute([$userId, $productId]);
$existing = $stmt->fetch();

if ($existing) {
    $newQty = min($existing['quantity'] + $quantity, $product['stock']);
    $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
    setFlash('success', '✅ Cart updated! Quantity changed to ' . $newQty . '.');
} else {
    $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)")->execute([$userId, $productId, $quantity]);
    setFlash('success', '🛒 ' . htmlspecialchars($product['name']) . ' added to cart!');
}

$redirect = $_POST['redirect'] ?? 'cart.php';
redirect($redirect);
