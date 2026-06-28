<?php
include_once("header.php");
$isLoggedIn = !empty($_SESSION['user_id']);
?>
<div class="container-xxl py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h3 mb-3">Customer Details</h1>
                        <?php if ($isLoggedIn): ?>
                            <p class="mb-4">Your active session is tied to the users table and is ready for CRM features.</p>
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Name</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></dd>
                                <dt class="col-sm-4">Email</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars($_SESSION['user_email'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></dd>
                                <dt class="col-sm-4">Role</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars($_SESSION['user_role'] ?? 'Viewer', ENT_QUOTES, 'UTF-8'); ?></dd>
                            </dl>
                        <?php else: ?>
                            <p class="mb-0">Please log in to view customer-specific information.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once("footer.php"); ?>
