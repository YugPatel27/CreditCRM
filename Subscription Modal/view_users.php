<?php

$pageTitle = 'CreditCRM - View Users';
include_once("header.php");

$con = new mysqli("localhost", "root", "", "creditcrmdb");

$users = mysqli_query($con, "SELECT user_id, name, email, role, status, created_at FROM users ORDER BY user_id DESC");
?>
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">View Users</h1>
            <p class="text-muted mb-0">Current records from the `users` table.</p>
        </div>
        <a href="add_user.php" class="btn btn-primary mt-3 mt-md-0">Add User</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($users && mysqli_num_rows($users) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($users)): ?>
                                <tr>
                                    <td><?php echo (int) $row['user_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo ((int) $row['status'] === 1) ? 'Active' : 'Inactive'; ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
mysqli_close($con);
include_once("footer.php");
