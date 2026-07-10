<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdminLogin();

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        // Fetch product to see if there is an image to delete
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if ($product) {
            
            $deleteStmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $deleteStmt->execute([$id]);

            
            $imageFile = $product['image'];
            if (!empty($imageFile) && strpos($imageFile, 'http') !== 0) {
                $filePath = '../image/' . $imageFile;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            setFlash('success', '🗑 Product deleted successfully!');
        } else {
            setFlash('error', 'Product not found.');
        }
    } catch (Exception $e) {
        setFlash('error', 'Database error: ' . $e->getMessage());
    }
} else {
    setFlash('error', 'Invalid product selection.');
}

redirect('view_products.php');
