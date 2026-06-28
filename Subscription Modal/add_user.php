<?php

$pageTitle = 'CreditCRM - Add User';
include_once("header.php");

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])) {
    $con = new mysqli("localhost", "root", "", "creditcrmdb");
    if ($con->connect_error) {
        $error = 'Database connection failed.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'Viewer';

        if ($name === '' || $email === '' || $password === '') {
            $error = 'Please complete all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $stmt = $con->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $existing = $stmt->get_result();

            if ($existing->num_rows > 0) {
                $error = 'A user with this email already exists.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insert = $con->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, 1)");
                $insert->bind_param("ssss", $name, $email, $hashedPassword, $role);

                if ($insert->execute()) {
                    $message = 'User added successfully.';
                } else {
                    $error = 'Unable to create user.';
                }

                $insert->close();
            }

            $stmt->close();
        }

        $con->close();
    }
}
?>
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Add User</h1>
            <p class="text-muted mb-0">Create a new CRM account.</p>
        </div>
        <a href="view_users.php" class="btn btn-secondary mt-3 mt-md-0">View Users</a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="post" action="add_user.php">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="role">Role</label>
                        <select class="form-control" id="role" name="role">
                            <option value="Viewer">Viewer</option>
                            <option value="Sales">Sales</option>
                            <option value="Logistics">Logistics</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" name="create_user">Create User</button>
            </form>
        </div>
    </div>
</div>
<?php include_once("footer.php"); ?>
