<?php
// USER REGISTRATION
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (isUserLoggedIn()) redirect('index.php');

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']     = sanitize($_POST['name'] ?? '');
    $old['email']    = sanitize($_POST['email'] ?? '');
    $old['phone']    = sanitize($_POST['phone'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($old['name']))  $errors[] = 'Full name is required.';
    if (empty($old['email'])) $errors[] = 'Email address is required.';
    elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check email uniqueness
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$old['email']]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already registered. Please login.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
            $stmt->execute([$old['name'], $old['email'], $hash, $old['phone']]);
            $userId = $pdo->lastInsertId();

            $_SESSION['user_id']    = $userId;
            $_SESSION['user_name']  = $old['name'];
            $_SESSION['user_email'] = $old['email'];
            setFlash('success', '🎉 Welcome to Velvo, ' . $old['name'] . '! Start shopping!');
            redirect('index.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Create Account | Velvo</title>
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
    <h1 class="auth-heading">Create Account</h1>
    <p class="auth-sub">Join thousands of happy shoppers on Velvo</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul style="list-style:none;padding:0;margin:0;">
                <?php foreach ($errors as $err): ?>
                    <li>❌ <?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="register.php" data-validate>
        <div class="form-group">
            <label class="form-label" for="name">Full Name <span class="req">*</span></label>
            <input type="text" id="name" name="name" class="form-control"
                   placeholder="John Doe" value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                   required autocomplete="name"/>
        </div>
        <div class="form-group">
            <label class="form-label" for="email">Email Address <span class="req">*</span></label>
            <input type="email" id="email" name="email" class="form-control"
                   placeholder="you@example.com" value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                   required autocomplete="email"/>
        </div>
        <div class="form-group">
            <label class="form-label" for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" class="form-control"
                   placeholder="+91 98765 43210" value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
                   autocomplete="tel" maxlength="15"/>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="password">Password <span class="req">*</span></label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="Min. 6 characters" required autocomplete="new-password"/>
            </div>
            <div class="form-group">
                <label class="form-label" for="confirm_password">Confirm Password <span class="req">*</span></label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                       placeholder="Repeat password" required autocomplete="new-password"/>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-full btn-lg" id="registerBtn">
            Create My Account
        </button>
    </form>

    <div class="divider"><span>Already have an account?</span></div>
    <a href="login.php" class="btn btn-outline btn-full">Login to Velvo</a>

    <p class="auth-footer mt-12" style="font-size:.75rem;">
        By registering, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
    </p>
</div>
<script src="../js/script.js"></script>
</body>
</html>
