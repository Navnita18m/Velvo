<?php
// USER PROFILE PAGE
$pageTitle = 'My Profile';
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireUserLogin();

$userId = $_SESSION['user_id'];

// Fetch user
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$userId]);
$user = $user->fetch();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name    = sanitize($_POST['name'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city    = sanitize($_POST['city'] ?? '');
    $state   = sanitize($_POST['state'] ?? '');
    $pincode = sanitize($_POST['pincode'] ?? '');

    if (!$name) {
        setFlash('error', 'Name cannot be empty.');
    } else {
        $pdo->prepare("UPDATE users SET name=?, phone=?, address=?, city=?, state=?, pincode=? WHERE id=?")
            ->execute([$name, $phone, $address, $city, $state, $pincode, $userId]);
        $_SESSION['user_name'] = $name;
        setFlash('success', '✅ Profile updated successfully!');
        redirect('profile.php');
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPwd = $_POST['current_password'] ?? '';
    $newPwd     = $_POST['new_password'] ?? '';
    $confirmPwd = $_POST['confirm_password'] ?? '';

    if (!password_verify($currentPwd, $user['password'])) {
        setFlash('error', 'Current password is incorrect.');
    } elseif (strlen($newPwd) < 6) {
        setFlash('error', 'New password must be at least 6 characters.');
    } elseif ($newPwd !== $confirmPwd) {
        setFlash('error', 'New passwords do not match.');
    } else {
        $hash = password_hash($newPwd, PASSWORD_BCRYPT);
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $userId]);
        setFlash('success', '🔒 Password changed successfully!');
        redirect('profile.php');
    }
}

// Stats
$orderCount    = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$orderCount->execute([$userId]);
$orderCount    = $orderCount->fetchColumn();

$wishlistCount = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
$wishlistCount->execute([$userId]);
$wishlistCount = $wishlistCount->fetchColumn();

$totalSpent    = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE user_id = ? AND status != 'cancelled'");
$totalSpent->execute([$userId]);
$totalSpent    = $totalSpent->fetchColumn();

// Re-fetch updated user
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$userId]);
$user = $user->fetch();

$states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi'];

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>My Account</h1>
        <p>Manage your profile, address and password</p>
    </div>
</div>

<div class="container section-sm">
    <div class="profile-layout">

        <!-- Profile Card Sidebar -->
        <div>
            <div class="profile-card fade-in">
                <div class="avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                <div class="profile-name"><?= htmlspecialchars($user['name']) ?></div>
                <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
                <div class="profile-meta">Member since <?= date('M Y', strtotime($user['created_at'])) ?></div>

                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid var(--border);">
                    <div style="text-align:center;">
                        <div style="font-size:1.3rem;font-weight:800;color:var(--primary);"><?= $orderCount ?></div>
                        <div style="font-size:.7rem;color:var(--subtext);">Orders</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:1.3rem;font-weight:800;color:var(--danger);"><?= $wishlistCount ?></div>
                        <div style="font-size:.7rem;color:var(--subtext);">Wishlist</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:1rem;font-weight:800;color:var(--success);">₹<?= number_format($totalSpent, 0) ?></div>
                        <div style="font-size:.7rem;color:var(--subtext);">Spent</div>
                    </div>
                </div>

                <div class="profile-nav-links">
                    <a href="my_orders.php">📦 My Orders</a>
                    <a href="wishlist.php">❤️ Wishlist</a>
                    <a href="cart.php">🛒 Cart</a>
                    <a href="logout.php" style="color:var(--danger);">🚪 Logout</a>
                </div>
            </div>
        </div>

        <!-- Forms -->
        <div>
            <!-- Edit Profile -->
            <div class="form-card fade-in mb-24">
                <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--border);">
                    ✏️ Edit Profile
                </h2>
                <form method="POST" data-validate>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name <span class="req">*</span></label>
                            <input type="text" id="name" name="name" class="form-control"
                                   value="<?= htmlspecialchars($user['name']) ?>" required/>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled/>
                            <div class="form-hint">Email cannot be changed</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="profile_phone">Phone Number</label>
                        <input type="tel" id="profile_phone" name="phone" class="form-control"
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+91 98765 43210"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="profile_address">Address</label>
                        <textarea id="profile_address" name="address" class="form-control"
                                  placeholder="House no., Street, Landmark"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="profile_city">City</label>
                            <input type="text" id="profile_city" name="city" class="form-control"
                                   value="<?= htmlspecialchars($user['city'] ?? '') ?>" placeholder="Mumbai"/>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="profile_state">State</label>
                            <select id="profile_state" name="state" class="form-control">
                                <option value="">Select State</option>
                                <?php foreach ($states as $s): ?>
                                    <option value="<?= $s ?>" <?= ($user['state'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" style="max-width:180px;">
                        <label class="form-label" for="profile_pincode">Pincode</label>
                        <input type="text" id="profile_pincode" name="pincode" class="form-control"
                               value="<?= htmlspecialchars($user['pincode'] ?? '') ?>" placeholder="400001" maxlength="6"/>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="form-card fade-in">
                <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--border);">
                    🔒 Change Password
                </h2>
                <form method="POST" data-validate>
                    <div class="form-group">
                        <label class="form-label" for="current_password">Current Password <span class="req">*</span></label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required placeholder="Enter current password"/>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="new_password">New Password <span class="req">*</span></label>
                            <input type="password" id="new_password" name="new_password" class="form-control" required placeholder="Min. 6 characters"/>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="confirm_password">Confirm Password <span class="req">*</span></label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Repeat new password"/>
                        </div>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-danger">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
