<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['user_id'])) {
    header("Location: ../Subscription Modal/dashboard.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $conn = new mysqli("localhost", "root", "", "creditcrmdb");
        if ($conn->connect_error) {
            $error = 'Database connection failed.';
        } else {
            $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $existing = $stmt->get_result();

            if ($existing->num_rows > 0) {
                $error = 'An account with this email already exists.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $role = 'Viewer';

                $insert = $conn->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, 1)");
                $insert->bind_param("ssss", $name, $email, $hashedPassword, $role);

                if ($insert->execute()) {
                    $success = 'Registration successful. You can now log in.';
                } else {
                    $error = 'Registration failed. Please try again.';
                }

                $insert->close();
            }

            $stmt->close();
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CreditCRM Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f7f3ff 0%, #d5c7ef 40%, #6a4c93 100%);
        }
        .auth-card {
            max-width: 560px;
            border: 0;
            border-radius: 1.25rem;
            overflow: hidden;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card auth-card shadow-lg w-100">
        <div class="row g-0">
            <div class="col-md-5 p-4 text-white" style="background: #6a4c93;">
                <div class="d-flex align-items-center mb-4">
                    <img src="./img/Logo.png" alt="CreditCRM logo" style="width: 44px; height: 44px;" class="me-2">
                    <strong>CreditCRM</strong>
                </div>
                <h2 class="h4">Create your account</h2>
                <p class="text-white-50 mb-0">Register with the `users` table and get access to the CRM dashboard.</p>
            </div>
            <div class="col-md-7 p-4 p-md-5 bg-white">
                <h1 class="h4 mb-3">Join Us</h1>
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <?php if ($success !== ''): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                        <div class="mt-2"><a href="login.php">Go to login</a></div>
                    </div>
                <?php endif; ?>
                <form method="post" action="register.php" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Account</button>
                </form>
                <div class="d-flex justify-content-between mt-4 small">
                    <a href="login.php">Already have an account?</a>
                    <a href="index.php">Back to site</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
