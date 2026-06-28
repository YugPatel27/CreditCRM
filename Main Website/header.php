<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = !empty($_SESSION['user_id']);
$displayName = $_SESSION['user_name'] ?? 'Guest';
$currentPage = basename($_SERVER['PHP_SELF']);

function creditcrm_is_active(array $pages, string $currentPage): string
{
    return in_array($currentPage, $pages, true) ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>CreditCRM</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="CreditCRM loan and credit management" name="description">
    <meta content="credit crm, loan management, credit score" name="keywords">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <style>
        :root {
            --crm-primary: #6a4c93;
            --crm-primary-dark: #56357f;
            --crm-accent: #a88ad8;
            --crm-bg: #f7f3ff;
        }

        body {
            background: var(--crm-bg);
            font-family: "Roboto", sans-serif;
        }

        .navbar-brand h1,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: "Poppins", sans-serif;
        }

        .navbar-crm {
            background: rgba(106, 76, 147, 0.96);
            box-shadow: 0 10px 30px rgba(86, 53, 127, 0.15);
        }

        .navbar-nav .nav-link {
            color: #32224d !important;
            position: relative;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--crm-primary) !important;
        }

        .btn-crm-primary {
            background: var(--crm-primary);
            border-color: var(--crm-primary);
            color: #fff;
        }

        .btn-crm-primary:hover,
        .btn-crm-primary:focus {
            background: var(--crm-primary-dark);
            border-color: var(--crm-primary-dark);
            color: #fff;
        }

        .modal-content {
            border: 0;
            overflow: hidden;
            border-radius: 1rem;
        }

        .modal-header {
            background: var(--crm-primary);
            color: #fff;
        }

        .modal-body {
            background: #fff;
        }

        .site-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border-radius: 999px;
            padding: 0.35rem 0.8rem;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>
    <div class="container-fluid bg-dark text-white-50 py-2 px-0 d-none d-lg-block">
        <div class="row gx-0 align-items-center">
            <div class="col-lg-7 px-5 text-start">
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <small class="fa fa-phone-alt me-2"></small>
                    <small>+91 98765 43210</small>
                </div>
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <small class="far fa-envelope-open me-2"></small>
                    <small>support@creditcrm.local</small>
                </div>
            </div>
            <div class="col-lg-5 px-5 text-end">
                <div class="h-100 d-inline-flex align-items-center">
                    <a class="text-white-50 ms-4" href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a class="text-white-50 ms-4" href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a class="text-white-50 ms-4" href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a class="text-white-50 ms-4" href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top px-3 px-lg-4 navbar-crm">
        <a href="index.php" class="navbar-brand d-flex align-items-center">
            <h1 class="m-0 text-white d-flex align-items-center">
                <img class="img-fluid me-3" src="./img/Logo.png" alt="CreditCRM logo" style="width: 50px; height: auto; max-height: 50px; object-fit: contain;">
                CreditCRM
            </h1>
        </a>

        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto bg-light rounded pe-3 py-2 py-lg-0" id="nav">
                <a href="index.php" class="nav-item nav-link<?php echo creditcrm_is_active(['index.php'], $currentPage); ?>">Home</a>
                <a href="about.php" class="nav-item nav-link<?php echo creditcrm_is_active(['about.php'], $currentPage); ?>">About</a>
                <a href="service.php" class="nav-item nav-link<?php echo creditcrm_is_active(['service.php'], $currentPage); ?>">Services</a>
                <a href="team.php" class="nav-item nav-link<?php echo creditcrm_is_active(['team.php'], $currentPage); ?>">Team</a>
                <a href="contact.php" class="nav-item nav-link<?php echo creditcrm_is_active(['contact.php'], $currentPage); ?>">Contact</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle<?php echo creditcrm_is_active(['support.php', 'terms.php', 'policies.php', '404.php', 'customer_details.php'], $currentPage); ?>" data-bs-toggle="dropdown">More</a>
                    <div class="dropdown-menu bg-light border-0 m-0">
                        <a href="support.php" class="dropdown-item<?php echo creditcrm_is_active(['support.php'], $currentPage); ?>">Support</a>
                        <a href="terms.php" class="dropdown-item<?php echo creditcrm_is_active(['terms.php'], $currentPage); ?>">Terms &amp; Conditions</a>
                        <?php if ($isLoggedIn): ?>
                            <a href="customer_details.php" class="dropdown-item<?php echo creditcrm_is_active(['customer_details.php'], $currentPage); ?>">Customer Details</a>
                            <a href="policies.php" class="dropdown-item<?php echo creditcrm_is_active(['policies.php'], $currentPage); ?>">Policies</a>
                        <?php endif; ?>
                        <a href="404.php" class="dropdown-item<?php echo creditcrm_is_active(['404.php'], $currentPage); ?>">404 Page</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-none d-lg-flex align-items-center gap-2 ms-3">
            <?php if ($isLoggedIn): ?>
                <span class="site-chip"><i class="bi bi-person-circle"></i><?php echo htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8'); ?></span>
                <a href="../Subscription Modal/dashboard.php" class="btn btn-light px-3">Dashboard</a>
                <a href="logout.php" class="btn btn-crm-primary px-3">Logout</a>
            <?php else: ?>
                <a href="#" class="btn btn-light px-3" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
                <a href="#" class="btn btn-crm-primary px-3" data-bs-toggle="modal" data-bs-target="#joinUsModal">Join Us</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container d-lg-none py-3">
        <div class="d-flex flex-wrap gap-2">
            <?php if ($isLoggedIn): ?>
                <span class="site-chip"><i class="bi bi-person-circle"></i><?php echo htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8'); ?></span>
                <a href="../Subscription Modal/dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
                <a href="logout.php" class="btn btn-crm-primary btn-sm">Logout</a>
            <?php else: ?>
                <a href="#" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
                <a href="#" class="btn btn-crm-primary btn-sm" data-bs-toggle="modal" data-bs-target="#joinUsModal">Join Us</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="./login.php" method="post" id="loginForm">
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="loginEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="loginPassword" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-crm-primary w-100" name="login">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="joinUsModal" tabindex="-1" aria-labelledby="joinUsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="joinUsModalLabel">Join Us</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="./register.php" method="post" id="joinUsForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="joinName" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="joinName" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="joinEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="joinEmail" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="joinPassword" class="form-label">Password</label>
                                <input type="password" class="form-control" id="joinPassword" name="password" required>
                            </div>
                            <div class="col-md-6">
                                <label for="confirmPassword" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-crm-primary w-100" name="submit">Create Account</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
