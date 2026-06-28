<?php

$pageTitle = 'CreditCRM - Dispute Report';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$con = new mysqli("localhost", "root", "", "creditcrmdb");

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_dispute'])) {
    $reportType = trim($_POST['report_type'] ?? '');
    $institution = trim($_POST['institution'] ?? '');
    $issueTitle = trim($_POST['issue_title'] ?? '');
    $issueDescription = trim($_POST['issue_description'] ?? '');
    $userId = (int) ($_SESSION['user_id'] ?? 0);

    if ($reportType === '' || $institution === '' || $issueTitle === '' || $issueDescription === '') {
        $message = 'Please complete all dispute fields.';
    } else {
        $stmt = $con->prepare("INSERT INTO credit_disputes (user_id, report_type, institution, issue_title, issue_description, status) VALUES (?, ?, ?, ?, ?, 'Open')");
        $stmt->bind_param("issss", $userId, $reportType, $institution, $issueTitle, $issueDescription);
        $message = $stmt->execute() ? 'Dispute saved successfully.' : 'Unable to save the dispute.';
        $stmt->close();
    }
}

$disputes = [];
$result = $con->query("SELECT dispute_id, report_type, institution, issue_title, status, created_at FROM credit_disputes ORDER BY created_at DESC, dispute_id DESC LIMIT 10");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $disputes[] = $row;
    }
}
?>
<?php include_once("header.php"); ?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Dispute Report</h1>
            <p class="text-muted mb-0">Log disputes and track their current review status.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">File a dispute</h2>
                    <form method="post" action="dispute_report.php">
                        <div class="form-group">
                            <label for="report_type">Report type</label>
                            <select class="form-control" id="report_type" name="report_type">
                                <option value="Credit Bureau">Credit Bureau</option>
                                <option value="Bank Statement">Bank Statement</option>
                                <option value="Loan Account">Loan Account</option>
                                <option value="Collection Agency">Collection Agency</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="institution">Institution</label>
                            <input type="text" class="form-control" id="institution" name="institution" value="<?php echo htmlspecialchars($_POST['institution'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="issue_title">Issue title</label>
                            <input type="text" class="form-control" id="issue_title" name="issue_title" value="<?php echo htmlspecialchars($_POST['issue_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="issue_description">Issue description</label>
                            <textarea class="form-control" id="issue_description" name="issue_description" rows="4"><?php echo htmlspecialchars($_POST['issue_description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" name="save_dispute">Save Dispute</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Recent disputes</h2>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Type</th>
                                    <th>Institution</th>
                                    <th>Issue</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($disputes)): ?>
                                    <?php foreach ($disputes as $dispute): ?>
                                        <tr>
                                            <td><?php echo (int) $dispute['dispute_id']; ?></td>
                                            <td><?php echo htmlspecialchars($dispute['report_type'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($dispute['institution'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($dispute['issue_title'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($dispute['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No disputes logged yet.</td>
                                    </tr>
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
