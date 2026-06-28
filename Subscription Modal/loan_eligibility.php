<?php
$pageTitle = 'CreditCRM - Loan Eligibility';
include_once("header.php");

$eligibility = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_eligibility'])) {
    $income = (float) ($_POST['income'] ?? 0);
    $monthlyObligations = (float) ($_POST['monthly_obligations'] ?? 0);
    $creditScore = (int) ($_POST['credit_score'] ?? 0);
    $employmentMonths = (int) ($_POST['employment_months'] ?? 0);
    $downPayment = (float) ($_POST['down_payment'] ?? 0);
    $loanAmount = (float) ($_POST['loan_amount'] ?? 0);

    $debtRatio = $income > 0 ? ($monthlyObligations / $income) * 100 : 100;
    $downPaymentRatio = $loanAmount > 0 ? ($downPayment / $loanAmount) * 100 : 0;

    $score = 0;
    $score += $creditScore >= 750 ? 35 : ($creditScore >= 700 ? 25 : ($creditScore >= 650 ? 15 : 5));
    $score += $debtRatio <= 30 ? 25 : ($debtRatio <= 40 ? 15 : 5);
    $score += $employmentMonths >= 24 ? 20 : ($employmentMonths >= 12 ? 12 : 5);
    $score += $downPaymentRatio >= 20 ? 20 : ($downPaymentRatio >= 10 ? 12 : 5);

    $score = (int) max(0, min(100, $score));

    $eligibility = [
        'score' => $score,
        'label' => $score >= 80 ? 'Eligible' : ($score >= 60 ? 'Borderline' : 'Needs Improvement'),
        'debt_ratio' => round($debtRatio, 1),
        'down_payment_ratio' => round($downPaymentRatio, 1),
    ];
}
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Loan Eligibility Checker</h1>
            <p class="text-muted mb-0">Estimate readiness before submitting a loan application.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <form method="post" action="loan_eligibility.php">
                        <div class="form-group">
                            <label for="income">Monthly income</label>
                            <input type="number" step="0.01" class="form-control" id="income" name="income" value="<?php echo htmlspecialchars($_POST['income'] ?? '60000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="monthly_obligations">Monthly obligations</label>
                            <input type="number" step="0.01" class="form-control" id="monthly_obligations" name="monthly_obligations" value="<?php echo htmlspecialchars($_POST['monthly_obligations'] ?? '18000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="credit_score">Current credit score</label>
                            <input type="number" class="form-control" id="credit_score" name="credit_score" value="<?php echo htmlspecialchars($_POST['credit_score'] ?? '720', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="employment_months">Employment stability (months)</label>
                            <input type="number" class="form-control" id="employment_months" name="employment_months" value="<?php echo htmlspecialchars($_POST['employment_months'] ?? '24', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="loan_amount">Requested loan amount</label>
                            <input type="number" step="0.01" class="form-control" id="loan_amount" name="loan_amount" value="<?php echo htmlspecialchars($_POST['loan_amount'] ?? '500000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="down_payment">Down payment / collateral value</label>
                            <input type="number" step="0.01" class="form-control" id="down_payment" name="down_payment" value="<?php echo htmlspecialchars($_POST['down_payment'] ?? '100000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" name="check_eligibility">Check Eligibility</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Result</h2>
                    <?php if ($eligibility !== null): ?>
                        <div class="display-4 font-weight-bold text-primary"><?php echo (int) $eligibility['score']; ?>/100</div>
                        <p class="mb-2">Eligibility status: <strong><?php echo htmlspecialchars($eligibility['label'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                        <ul class="mb-0">
                            <li>Debt-to-income ratio: <?php echo number_format($eligibility['debt_ratio'], 1); ?>%</li>
                            <li>Down payment ratio: <?php echo number_format($eligibility['down_payment_ratio'], 1); ?>%</li>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted">Complete the form to see a lending readiness score.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="h5 mb-3">What lenders typically review</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Capacity</strong>
                        <div class="text-muted">Can the income support the new payment?</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Character</strong>
                        <div class="text-muted">Is the payment history reliable and consistent?</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Collateral</strong>
                        <div class="text-muted">Is there enough equity or security behind the request?</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once("footer.php"); ?>
