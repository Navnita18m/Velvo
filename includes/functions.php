<?php
// =============================================
// VELVO HELPER FUNCTIONS
// =============================================

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- AUTH HELPERS ----

function isUserLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireUserLogin() {
    if (!isUserLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect('../user/login.php');
    }
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        redirect('../admin/admin_login.php');
    }
}

function redirect($url) {
    header("Location: $url");
    exit();
}

// ---- SANITIZATION ----

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// ---- FLASH MESSAGES ----

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash() {
    $flash = getFlash();
    if ($flash) {
        $type = $flash['type']; // success | error | info | warning
        $message = htmlspecialchars($flash['message']);
        echo "<div class='alert alert-{$type}'>{$message}</div>";
    }
}

// ---- PRICE HELPERS ----

function discountedPrice($price, $discount) {
    return $price - ($price * $discount / 100);
}

function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

// ---- CART COUNT ----

function getCartCount($pdo) {
    if (!isUserLoggedIn()) return 0;
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return (int)$stmt->fetchColumn();
}

function getWishlistCount($pdo) {
    if (!isUserLoggedIn()) return 0;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return (int)$stmt->fetchColumn();
}

// ---- STAR RATING ----

function renderStars($rating) {
    $html = '<div class="stars">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) {
            $html .= '<span class="star filled">★</span>';
        } elseif ($i - $rating < 1 && $i - $rating > 0) {
            $html .= '<span class="star half">★</span>';
        } else {
            $html .= '<span class="star">☆</span>';
        }
    }
    $html .= '</div>';
    return $html;
}

// ---- PRODUCT IMAGE ----

function getProductImage($image) {
    if (empty($image)) {
        return '../image/placeholder.jpg';
    }
    // If it's an external URL (Unsplash seed data)
    if (strpos($image, 'http') === 0) {
        return $image;
    }
    return '../image/' . $image;
}

function getProductImageAdmin($image) {
    if (empty($image)) {
        return '../image/placeholder.jpg';
    }
    if (strpos($image, 'http') === 0) {
        return $image;
    }
    return '../image/' . $image;
}

// ---- STATUS BADGE ----

function statusBadge($status) {
    $classes = [
        'pending'    => 'badge-warning',
        'processing' => 'badge-info',
        'shipped'    => 'badge-primary',
        'delivered'  => 'badge-success',
        'cancelled'  => 'badge-danger',
    ];
    $class = $classes[$status] ?? 'badge-secondary';
    return "<span class='badge {$class}'>" . ucfirst($status) . "</span>";
}

// ---- PAGINATION ----

function paginate($pdo, $query, $params, $page, $perPage = 12) {
    $page = max(1, (int)$page);
    $offset = ($page - 1) * $perPage;

    // Count total
    $countQuery = "SELECT COUNT(*) FROM (" . $query . ") AS t";
    $stmt = $pdo->prepare($countQuery);
    $stmt->execute($params);
    $total = $stmt->fetchColumn();

    // Fetch results
    $stmt = $pdo->prepare($query . " LIMIT {$perPage} OFFSET {$offset}");
    $stmt->execute($params);
    $results = $stmt->fetchAll();

    return [
        'data'       => $results,
        'total'      => $total,
        'page'       => $page,
        'perPage'    => $perPage,
        'totalPages' => ceil($total / $perPage),
    ];
}

// ---- TRUNCATE TEXT ----

function truncate($text, $length = 80) {
    return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
}
