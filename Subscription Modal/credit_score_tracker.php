<?php

$pageTitle = 'CreditCRM - Credit Tracker';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$con = new mysqli("localhost", "root", "", "creditcrmdb");

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_entry'])) {
    $scoreDate = $_POST['score_date'] ?? date('Y-m-01');
    $creditScore = (int) ($_POST['credit_score'] ?? 0);
    $paymentHistoryMonths = (int) ($_POST['payment_history_months'] ?? 0);
    $utilizationRate = (float) ($_POST['utilization_rate'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    $userId = (int) ($_SESSION['user_id'] ?? 0);

    $stmt = $con->prepare("INSERT INTO credit_score_entries (user_id, score_date, credit_score, payment_history_months, utilization_rate, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isiids", $userId, $scoreDate, $creditScore, $paymentHistoryMonths, $utilizationRate, $notes);

    if ($stmt->execute()) {
        $message = 'Credit score entry saved successfully.';
    } else {
        $message = 'Unable to save the entry.';
    }

    $stmt->close();
}

$entries = [];
$result = $con->query("SELECT entry_id, score_date, credit_score, payment_history_months, utilization_rate, notes FROM credit_score_entries ORDER BY score_date DESC, entry_id DESC LIMIT 8");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $entries[] = $row;
    }
}

$averageScore = 0;
if (count($entries) > 0) {
    $sum = 0;
    foreach ($entries as $entry) {
        $sum += (int) $entry['credit_score'];
    }
    $averageScore = round($sum / count($entries), 0);
}
?>
<?php include_once("header.php"); ?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Credit Score Tracker</h1>
            <p class="text-muted mb-0">Record monthly scores and review the direction of travel over time.</p>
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
                    <h2 class="h5 mb-3">Add a score entry</h2>
                    <form method="post" action="credit_score_tracker.php">
                        <div class="form-group">
                            <label for="score_date">Score month</label>
                            <input type="date" class="form-control" id="score_date" name="score_date" value="<?php echo htmlspecialchars($_POST['score_date'] ?? date('Y-m-01'), ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="credit_score">Credit score</label>
                            <input type="number" class="form-control" id="credit_score" name="credit_score" min="300" max="850" value="<?php echo htmlspecialchars($_POST['credit_score'] ?? '720', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="payment_history_months">Payment history months</label>
                            <input type="number" class="form-control" id="payment_history_months" name="payment_history_months" min="0" value="<?php echo htmlspecialchars($_POST['payment_history_months'] ?? '24', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="utilization_rate">Utilization %</label>
                            <input type="number" step="0.1" class="form-control" id="utilization_rate" name="utilization_rate" min="0" max="100" value="<?php echo htmlspecialchars($_POST['utilization_rate'] ?? '28.5', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($_POST['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" name="save_entry">Save Entry</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Recent entries</h2>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="border rounded p-3 h-100">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Average score</div>
                                <div class="h3 mb-0"><?php echo (int) $averageScore; ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Recorded months</div>
                                <div class="h3 mb-0"><?php echo count($entries); ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Month</th>
                                    <th>Score</th>
                                    <th>History</th>
                                    <th>Utilization</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($entries)): ?>
                                    <?php foreach ($entries as $entry): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($entry['score_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo (int) $entry['credit_score']; ?></td>
                                            <td><?php echo (int) $entry['payment_history_months']; ?> mo</td>
                                            <td><?php echo number_format((float) $entry['utilization_rate'], 1); ?>%</td>
                                            <td><?php echo htmlspecialchars($entry['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No tracker entries yet.</td>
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
