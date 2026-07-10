<?php
// ADMIN UPDATE STATUS ACTION
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status  = sanitize($_POST['status'] ?? '');

    $allowedStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    if ($orderId > 0 && in_array($status, $allowedStatuses)) {
        try {
            // Get current order status
            $checkStmt = $pdo->prepare("SELECT status FROM orders WHERE id = ?");
            $checkStmt->execute([$orderId]);
            $currentStatus = $checkStmt->fetchColumn();

            if ($currentStatus !== false) {
                // If moving to cancelled, we should return stock
                if ($status === 'cancelled' && $currentStatus !== 'cancelled') {
                    $itemsStmt = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
                    $itemsStmt->execute([$orderId]);
                    $items = $itemsStmt->fetchAll();

                    $pdo->beginTransaction();
                    
                    // Restore stock
                    $restoreStock = $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
                    foreach ($items as $item) {
                        if ($item['product_id']) {
                            $restoreStock->execute([$item['quantity'], $item['product_id']]);
                        }
                    }

                    // Update order status
                    $updateStmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
                    $updateStmt->execute([$status, $orderId]);
                    
                    $pdo->commit();
                } 
                // If moving away from cancelled, we should deduct stock (if stock is available)
                elseif ($currentStatus === 'cancelled' && $status !== 'cancelled') {
                    $itemsStmt = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
                    $itemsStmt->execute([$orderId]);
                    $items = $itemsStmt->fetchAll();

                    $pdo->beginTransaction();
                    
                    // Deduct stock
                    $deductStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
                    $hasStockIssues = false;
                    foreach ($items as $item) {
                        if ($item['product_id']) {
                            $deductStock->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
                            if ($deductStock->rowCount() === 0) {
                                $hasStockIssues = true;
                            }
                        }
                    }

                    if ($hasStockIssues) {
                        $pdo->rollBack();
                        setFlash('error', 'Cannot restore order status. Insufficient product stock for items.');
                        redirect('view_orders.php');
                    } else {
                        // Update order status
                        $updateStmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
                        $updateStmt->execute([$status, $orderId]);
                        $pdo->commit();
                    }
                } 
                // Normal status transitions
                else {
                    $updateStmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
                    $updateStmt->execute([$status, $orderId]);
                }

                setFlash('success', '✅ Order #' . $orderId . ' status updated to ' . ucfirst($status) . '.');
            } else {
                setFlash('error', 'Order not found.');
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            setFlash('error', 'Database error: ' . $e->getMessage());
        }
    } else {
        setFlash('error', 'Invalid parameters.');
    }
} else {
    setFlash('error', 'Invalid request method.');
}

redirect('view_orders.php');
