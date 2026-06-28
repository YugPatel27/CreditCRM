<?php

$pageTitle = 'CreditCRM - Credit Report';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$con = new mysqli("localhost", "root", "", "creditcrmdb");

$userCount = 0;
$messageCount = 0;
$entryCount = 0;
$disputeCount = 0;
if (!$con->connect_error) {
    $userCount = (int) $con->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
    $messageCount = (int) $con->query("SELECT COUNT(*) AS total FROM contact_messages")->fetch_assoc()['total'];
    $entryCount = (int) $con->query("SELECT COUNT(*) AS total FROM credit_score_entries")->fetch_assoc()['total'];
    $disputeCount = (int) $con->query("SELECT COUNT(*) AS total FROM credit_disputes")->fetch_assoc()['total'];
}

$latestEntries = [];
$scoreResult = $con->query("SELECT score_date, credit_score, payment_history_months, utilization_rate, notes FROM credit_score_entries ORDER BY score_date DESC, entry_id DESC LIMIT 5");
if ($scoreResult) {
    while ($row = $scoreResult->fetch_assoc()) {
        $latestEntries[] = $row;
    }
}

$latestMessages = [];
$msgResult = $con->query("SELECT name, email, status, created_at FROM contact_messages ORDER BY created_at DESC, message_id DESC LIMIT 5");
if ($msgResult) {
    while ($row = $msgResult->fetch_assoc()) {
        $latestMessages[] = $row;
    }
}
?>
<?php include_once("header.php"); ?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Credit Report</h1>
            <p class="text-muted mb-0">A snapshot of CRM health, tracker activity, and inbound requests.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 col-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Users</div>
                    <div class="h3 mb-0"><?php echo $userCount; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Messages</div>
                    <div class="h3 mb-0"><?php echo $messageCount; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Score Entries</div>
                    <div class="h3 mb-0"><?php echo $entryCount; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Disputes</div>
                    <div class="h3 mb-0"><?php echo $disputeCount; ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Latest score entries</h2>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Score</th>
                                    <th>Utilization</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($latestEntries)): ?>
                                    <?php foreach ($latestEntries as $entry): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($entry['score_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo (int) $entry['credit_score']; ?></td>
                                            <td><?php echo number_format((float) $entry['utilization_rate'], 1); ?>%</td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center">No score entries yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Recent contact requests</h2>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($latestMessages)): ?>
                                    <?php foreach ($latestMessages as $message): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($message['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center">No contact requests yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$con->close();
include_once("footer.php");
