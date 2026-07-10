<?php
// USER LOGIN
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (isUserLoggedIn()) redirect('index.php');

$error = '';
$old_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $old_email = $email;

    if (empty($email) || empty($password)) {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            setFlash('success', '👋 Welcome back, ' . $user['name'] . '!');
            redirect($redirect);
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login | Velvo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/style.css"/>
</head>
<body class="auth-page">
<div class="auth-box">
    <div class="auth-logo">
        <a href="index.php" class="navbar-logo" style="justify-content:center;">
            <span class="logo-icon">V</span>
            <span class="logo-text">Velvo</span>
        </a>
    </div>
    <h1 class="auth-heading">Welcome Back</h1>
    <p class="auth-sub">Login to your Velvo account to continue shopping</p>

    <?php if ($error): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" data-validate>
        <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control"
                   placeholder="you@example.com" value="<?= htmlspecialchars($old_email) ?>"
                   required autocomplete="email"/>
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Enter your password" required autocomplete="current-password"/>
        </div>
        <button type="submit" class="btn btn-primary btn-full btn-lg" id="loginBtn" style="margin-top:8px;">
            Login to Velvo
        </button>
    </form>

    <div class="divider"><span>New to Velvo?</span></div>
    <a href="register.php" class="btn btn-outline btn-full">Create an Account</a>

    <p class="auth-footer mt-16" style="font-size:.78rem;color:#9CA3AF;">
        Demo credentials: <strong>user@velvo.com</strong> / <strong>password</strong>
    </p>
</div>
<script src="../js/script.js"></script>
</body>
</html>
