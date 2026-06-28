<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['user_id'])) {
    header("Location: ../Subscription Modal/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $conn = new mysqli("localhost", "root", "", "creditcrmdb");
    if ($conn->connect_error) {
        $error = "Database connection failed.";
    } else {
        $stmt = $conn->prepare("SELECT user_id, name, email, password, role FROM users WHERE email = ? AND status = 1 LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $storedPassword = (string) $row['password'];
            $passwordMatches = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);

            if ($passwordMatches) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['user_role'] = $row['role'];

                header("Location: ../Subscription Modal/dashboard.php");
                exit();
            }
        }

        $error = "Invalid email or password.";
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CreditCRM Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #5f3f8f 0%, #8d6cc9 55%, #f7f3ff 100%);
        }
        .auth-card {
            max-width: 460px;
            border: 0;
            border-radius: 1.25rem;
            overflow: hidden;
        }
        .auth-side {
            background: linear-gradient(180deg, rgba(95, 63, 143, 0.95), rgba(106, 76, 147, 0.95));
            color: #fff;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="w-100 mb-3 d-flex justify-content-center align-items-center" style="pointer-events:none;">
        <img src="../Subscription Modal/img/Logo.png" alt="CreditCRM Logo" style="width:28px;height:auto;object-fit:contain;margin-right:8px;pointer-events:auto;">
        <span class="font-weight-bold text-white" style="font-size:1.05rem;letter-spacing:0.2px;">CreditCRM Login</span>
    </div>
    <div class="card auth-card shadow-lg w-100">
        <div class="row g-0">
            <div class="col-md-5 auth-side p-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="mb-4">
                        <strong>CreditCRM</strong>
                    </div>
                    <h2 class="h4">Welcome back</h2>
                    <p class="mb-0 text-white-50">Sign in to reach the dashboard and manage your CRM workspace.</p>
                </div>
                <small class="text-white-50">Secure login using the `users` table from `crmcrude.sql`.</small>
            </div>
            <div class="col-md-7 p-4 p-md-5 bg-white">
                <h1 class="h4 mb-3">Login</h1>
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <form method="post" action="login.php" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <div class="d-flex justify-content-between mt-4 small">
                    <a href="register.php">Create an account</a>
                    <a href="index.php">Back to site</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
