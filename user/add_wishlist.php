<?php
// ADD TO WISHLIST
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isUserLoggedIn()) {
    setFlash('error', 'Please login to save items to your wishlist.');
    redirect('login.php');
}

$productId = (int)($_POST['product_id'] ?? 0);
$userId    = $_SESSION['user_id'];
$redirectTo = sanitize($_POST['redirect'] ?? 'wishlist.php');

if (!$productId) {
    setFlash('error', 'Invalid product.');
    redirect('products.php');
}

// Check if already wishlisted
$stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
$stmt->execute([$userId, $productId]);
$existing = $stmt->fetch();

if ($existing) {
    $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$userId, $productId]);
    setFlash('info', '💔 Removed from wishlist.');
} else {
    $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$userId, $productId]);
    setFlash('success', '❤️ Added to wishlist!');
}

redirect($redirectTo);
