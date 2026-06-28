<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    header("Location: Index.php");
    exit();
}

$currentUser = $_SESSION['user_name'] ?? 'User';
$currentRole = $_SESSION['user_role'] ?? 'Viewer';
$pageTitle = $pageTitle ?? 'CreditCRM Dashboard';
$currentPage = basename($_SERVER['PHP_SELF']);

function creditcrm_dash_active(array $pages, string $currentPage): string
{
    return in_array($currentPage, $pages, true) ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="CreditCRM dashboard">
    <meta name="author" content="">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    
    <!-- Favicon (use Subscription Modal local Logo) -->
    <link rel="icon" type="image/png" href="img/Logo.png">
    <link rel="shortcut icon" href="img/Logo.png" type="image/x-icon">
    <meta name="msapplication-TileImage" content="img/Logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        .bg-gradient-purple {
            background: linear-gradient(180deg, #6a4c93 10%, #4d2f79 100%);
        }

        .sidebar {
            min-height: 100vh;
        }

        .sidebar .nav-item .nav-link {
            color: rgba(255, 255, 255, 0.8);
        }

        .sidebar .nav-item .nav-link:hover,
        .sidebar .nav-item.active .nav-link {
            color: #fff;
        }

        .topbar {
            min-height: 4.375rem;
        }

        .brand-avatar {
            width: 38px;
            height: 38px;
            object-fit: cover;
        }

        .content-shell {
            background: #f8f9fc;
            min-height: 100vh;
        }
    </style>
</head>
<body id="page-top">
<div id="wrapper">
    <ul class="navbar-nav bg-gradient-purple sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
            <img src="img/Logo.png" alt="CreditCRM Logo" style="width: 45px; height: auto; max-height: 45px; object-fit: contain;">
            <div class="sidebar-brand-text mx-2" style="font-size: 1rem; font-weight: 600;">CreditCRM</div>
        </a>

        <hr class="sidebar-divider my-0">
        <li class="nav-item<?php echo creditcrm_dash_active(['dashboard.php'], $currentPage); ?>">
            <a class="nav-link" href="dashboard.php">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">User Management</div>
        <li class="nav-item<?php echo creditcrm_dash_active(['view_users.php'], $currentPage); ?>">
            <a class="nav-link" href="view_users.php">
                <i class="fas fa-users mr-2"></i>
                <span>View Users</span>
            </a>
        </li>
        <li class="nav-item<?php echo creditcrm_dash_active(['add_user.php'], $currentPage); ?>">
            <a class="nav-link" href="add_user.php">
                <i class="fas fa-user-plus mr-2"></i>
                <span>Add User</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Credit Management</div>
        <li class="nav-item<?php echo creditcrm_dash_active(['view_credit_tips.php'], $currentPage); ?>">
            <a class="nav-link" href="view_credit_tips.php">
                <i class="fas fa-lightbulb mr-2"></i>
                <span>Credit Tips</span>
            </a>
        </li>
        <li class="nav-item<?php echo creditcrm_dash_active(['improve_credit.php'], $currentPage); ?>">
            <a class="nav-link" href="improve_credit.php">
                <i class="fas fa-tools mr-2"></i>
                <span>Improve Credit</span>
            </a>
        </li>
        <li class="nav-item<?php echo creditcrm_dash_active(['credit_score_tracker.php'], $currentPage); ?>">
            <a class="nav-link" href="credit_score_tracker.php">
                <i class="fas fa-chart-bar mr-2"></i>
                <span>Credit Tracker</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Financial Tools</div>
        <li class="nav-item<?php echo creditcrm_dash_active(['credit_calculator.php'], $currentPage); ?>">
            <a class="nav-link" href="credit_calculator.php">
                <i class="fas fa-calculator mr-2"></i>
                <span>Credit Calculator</span>
            </a>
        </li>
        <li class="nav-item<?php echo creditcrm_dash_active(['budget_planner.php'], $currentPage); ?>">
            <a class="nav-link" href="budget_planner.php">
                <i class="fas fa-piggy-bank mr-2"></i>
                <span>Budget Planner</span>
            </a>
        </li>
        <li class="nav-item<?php echo creditcrm_dash_active(['loan_eligibility.php'], $currentPage); ?>">
            <a class="nav-link" href="loan_eligibility.php">
                <i class="fas fa-file-invoice-dollar mr-2"></i>
                <span>Loan Eligibility</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Reports</div>
        <li class="nav-item<?php echo creditcrm_dash_active(['view_credit_report.php'], $currentPage); ?>">
            <a class="nav-link" href="view_credit_report.php">
                <i class="fas fa-file-alt mr-2"></i>
                <span>Credit Report</span>
            </a>
        </li>
        <li class="nav-item<?php echo creditcrm_dash_active(['dispute_report.php'], $currentPage); ?>">
            <a class="nav-link" href="dispute_report.php">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <span>Dispute Report</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="btn btn-light rounded-circle border-0" id="sidebarToggle" type="button">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column content-shell">
        <div id="content">
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <div class="d-none d-md-flex align-items-center mr-3">
                    <img src="img/Logo.png" alt="Logo" style="width:28px;height:auto;object-fit:contain;margin-right:8px;">
                    <span class="font-weight-bold text-dark" style="font-size:1rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:400px;">
                        <?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo htmlspecialchars($currentUser, ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars($currentRole, ENT_QUOTES, 'UTF-8'); ?>)</span>
                            <img class="img-profile rounded-circle brand-avatar" src="img/undraw_profile.svg" alt="profile">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="../Main Website/index.php">
                                <i class="fas fa-home fa-sm fa-fw mr-2 text-gray-400"></i> Public Site
                            </a>
                            <a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
            <div class="container-fluid mb-4 d-md-none">
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-sm btn-primary" href="view_users.php">Users</a>
                    <a class="btn btn-sm btn-primary" href="add_user.php">Add User</a>
                    <a class="btn btn-sm btn-light" href="../Main Website/index.php">Public Site</a>
                    <a class="btn btn-sm btn-danger" href="logout.php">Logout</a>
                </div>
            </div>
