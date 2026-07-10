<?php
// ADMIN VIEW USERS
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdminLogin();

$search = sanitize($_GET['search'] ?? '');

$sql = "SELECT u.*, 
               COUNT(DISTINCT o.id) AS order_count, 
               COALESCE(SUM(o.total), 0) AS total_spent 
        FROM users u 
        LEFT JOIN orders o ON u.id = o.user_id AND o.status != 'cancelled'
        WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " GROUP BY u.id ORDER BY u.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Users | Velvo Admin</title>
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
            <div class="admin-topbar-title">Registered Users</div>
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
                <div class="table-title">User Listings (<?= count($users) ?>)</div>
                <div class="table-filters">
                    <form method="GET" style="display:flex;gap:8px;align-items:center;">
                        <input type="text" name="search" class="search-input-sm"
                               placeholder="Search name, email, phone..." value="<?= htmlspecialchars($search) ?>"/>
                        <button type="submit" class="btn btn-primary btn-sm">Search</button>
                        <?php if ($search): ?>
                            <a href="users.php" class="btn btn-ghost btn-sm">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Avatar</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
                            <th>Location</th>
                            <th>Joined Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--subtext);">No users found.</td></tr>
                        <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong>#<?= $user['id'] ?></strong></td>
                            <td>
                                <div class="reviewer-avatar" style="width:32px; height:32px; font-size:.8rem; background:var(--primary-dark);">
                                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                </div>
                            </td>
                            <td><strong><?= htmlspecialchars($user['name']) ?></strong></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= $user['phone'] ? htmlspecialchars($user['phone']) : '<span style="color:var(--muted)">Not provided</span>' ?></td>
                            <td>
                                <span class="badge badge-info"><?= $user['order_count'] ?> orders</span>
                            </td>
                            <td>
                                <strong><?= formatPrice($user['total_spent']) ?></strong>
                            </td>
                            <td style="font-size:.82rem;">
                                <?php if ($user['city'] || $user['state']): ?>
                                    <?= htmlspecialchars($user['city']) ?>, <?= htmlspecialchars($user['state']) ?>
                                <?php else: ?>
                                    <span style="color:var(--muted)">Not set</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-size:.78rem;color:var(--subtext);"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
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
