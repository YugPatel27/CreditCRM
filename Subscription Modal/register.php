<?php
require_once __DIR__ . '/../db_bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $host = "localhost";
    $con = creditcrm_connect();
    creditcrm_ensure_schema($con);

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $error = 'Please complete all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $con->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $existing = $stmt->get_result();

        if ($existing->num_rows > 0) {
            $error = 'This email is already registered.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'Viewer';
            $insert = $con->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, 1)");
            $insert->bind_param("ssss", $name, $email, $hashedPassword, $role);

            if ($insert->execute()) {
                $success = 'Account created successfully. Please log in.';
            } else {
                $error = 'Registration failed.';
            }

            $insert->close();
        }

        $stmt->close();
        $con->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CreditCRM Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f7f3ff 0%, #d3c1ee 50%, #6a4c93 100%);
            min-height: 100vh;
        }
        .register-card {
            max-width: 560px;
            border: 0;
            border-radius: 1.25rem;
            overflow: hidden;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card register-card shadow-lg w-100">
        <div class="row no-gutters">
            <div class="col-md-4 p-4 text-white" style="background: #6a4c93;">
                <img src="../Main Website/img/Logo.png" alt="CreditCRM logo" style="width: 56px; height: 56px;" class="mb-3">
                <h2 class="h4">Join CreditCRM</h2>
                <p class="text-white-50 mb-0">Create a secure dashboard account.</p>
            </div>
            <div class="col-md-8 p-4 p-md-5 bg-white">
                <h1 class="h4 mb-3">Register</h1>
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <?php if ($success !== ''): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                        <div class="mt-2"><a href="Index.php">Go to login</a></div>
                    </div>
                <?php endif; ?>
                <form method="post" action="register.php">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block" name="submit">Create Account</button>
                </form>
                <div class="d-flex justify-content-between mt-4 small">
                    <a href="Index.php">Already have an account?</a>
                    <a href="../Main Website/index.php">Public site</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
