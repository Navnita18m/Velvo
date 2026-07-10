<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (isAdminLoggedIn()) redirect('index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter admin email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            setFlash('success', 'Welcome back, ' . $admin['name'] . '!');
            redirect('index.php');
        } else {
            $error = 'Invalid admin credentials. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Login | Velvo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/style.css"/>
    <style>
        .admin-label {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            font-size: .72rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body class="auth-page">
<div class="auth-box">
    <div class="auth-logo">
        <a href="../user/index.php" class="navbar-logo" style="justify-content:center;">
            <span class="logo-icon">V</span>
            <span class="logo-text">Velvo</span>
        </a>
    </div>
    <div style="text-align:center;"><span class="admin-label">🔐 Admin Panel</span></div>
    <h1 class="auth-heading">Admin Login</h1>
    <p class="auth-sub">Access the Velvo management dashboard</p>

    <?php if ($error): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" data-validate>
        <div class="form-group">
            <label class="form-label" for="email">Admin Email</label>
            <input type="email" id="email" name="email" class="form-control"
                   placeholder="admin@velvo.com" required autocomplete="username"/>
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Enter admin password" required autocomplete="current-password"/>
        </div>
        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:8px;">
            Login to Dashboard
        </button>
    </form>

    <p class="auth-footer mt-16" style="font-size:.78rem;color:#9CA3AF;">
        Demo: <strong>admin@velvo.com</strong> / <strong>password</strong>
    </p>
    <div style="text-align:center;margin-top:16px;">
        <a href="../user/index.php" style="font-size:.82rem;color:var(--subtext);">← Back to Store</a>
    </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
