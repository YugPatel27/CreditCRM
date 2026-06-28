<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Password reset workflow is ready to be connected to email delivery.';
    } else {
        $message = 'Please enter a valid email address.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CreditCRM Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #6a4c93 0%, #f7f3ff 100%);
        }
        .card {
            max-width: 420px;
            border: 0;
            border-radius: 1.25rem;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card shadow-lg w-100">
        <div class="card-body p-4 p-md-5 bg-white">
            <h1 class="h4 mb-3 text-center">Forgot Password</h1>
            <p class="text-muted text-center">Enter your email address and we will prepare the reset flow.</p>
            <?php if ($message !== ''): ?>
                <div class="alert alert-info"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form method="post" action="forgot-password.php">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Send Reset Link</button>
            </form>
            <div class="d-flex justify-content-between mt-4 small">
                <a href="Index.php">Login</a>
                <a href="register.php">Register</a>
            </div>
        </div>
    </div>
</body>
</html>
