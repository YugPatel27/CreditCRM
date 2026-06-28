<?php
$pageTitle = 'CreditCRM - Credit Calculator';
include_once("header.php");

$calculation = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate'])) {
    $income = (float) ($_POST['income'] ?? 0);
    $debts = (float) ($_POST['debts'] ?? 0);
    $paymentHistory = (int) ($_POST['payment_history'] ?? 0);
    $utilization = (float) ($_POST['utilization'] ?? 0);

    $score = 300
        + min(300, ($income / 10000) * 90)
        + min(250, ($paymentHistory / 12) * 250)
        - min(200, ($debts / 10000) * 110)
        - min(100, $utilization);

    $score = (int) max(300, min(850, round($score)));

    $calculation = [
        'score' => $score,
        'band' => $score >= 750 ? 'Excellent' : ($score >= 700 ? 'Good' : ($score >= 650 ? 'Fair' : 'Needs Improvement')),
    ];
}
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Credit Calculator</h1>
            <p class="text-muted mb-0">Estimate a score using income, debt, history, and utilization inputs.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <form method="post" action="credit_calculator.php">
                        <div class="form-group">
                            <label for="income">Monthly Income</label>
                            <input type="number" step="0.01" class="form-control" id="income" name="income" value="<?php echo htmlspecialchars($_POST['income'] ?? '50000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="debts">Total Debt</label>
                            <input type="number" step="0.01" class="form-control" id="debts" name="debts" value="<?php echo htmlspecialchars($_POST['debts'] ?? '12000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="payment_history">On-time payment months</label>
                            <input type="number" class="form-control" id="payment_history" name="payment_history" value="<?php echo htmlspecialchars($_POST['payment_history'] ?? '24', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="utilization">Utilization %</label>
                            <input type="number" step="0.1" class="form-control" id="utilization" name="utilization" value="<?php echo htmlspecialchars($_POST['utilization'] ?? '25', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" name="calculate">Calculate Score</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h2 class="h5 mb-3">Estimated score</h2>
                    <?php if ($calculation !== null): ?>
                        <div class="display-3 font-weight-bold text-primary"><?php echo (int) $calculation['score']; ?></div>
                        <div class="badge badge-info px-3 py-2 mb-3"><?php echo htmlspecialchars($calculation['band'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php else: ?>
                        <p class="text-muted">Submit the form to see a score estimate.</p>
                    <?php endif; ?>
                    <p class="text-muted mb-0">This is a planning tool for client guidance, not a bureau score.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="h5 mb-3">How the estimate is built</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Income strength</strong>
                        <div class="text-muted">Higher income can support a better debt-to-income profile.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Payment history</strong>
                        <div class="text-muted">More months of on-time payments increase confidence.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Utilization and debt</strong>
                        <div class="text-muted">Lower utilization and debt levels keep the score healthier.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once("footer.php"); ?>
