<?php
$pageTitle = 'CreditCRM - Budget Planner';
include_once("header.php");

$budget = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan_budget'])) {
    $income = (float) ($_POST['income'] ?? 0);
    $needs = (float) ($_POST['needs'] ?? 0);
    $wants = (float) ($_POST['wants'] ?? 0);
    $savings = (float) ($_POST['savings'] ?? 0);
    $debt = (float) ($_POST['debt'] ?? 0);

    $totalOutflow = $needs + $wants + $savings + $debt;
    $remaining = $income - $totalOutflow;

    $budget = [
        'remaining' => $remaining,
        'health' => $remaining >= 0 ? 'Balanced' : 'Over Budget',
        'savings_rate' => $income > 0 ? round(($savings / $income) * 100, 1) : 0,
    ];
}
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Budget Planner</h1>
            <p class="text-muted mb-0">Plan income, spending, savings, and debt repayment in one view.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <form method="post" action="budget_planner.php">
                        <div class="form-group">
                            <label for="income">Monthly income</label>
                            <input type="number" step="0.01" class="form-control" id="income" name="income" value="<?php echo htmlspecialchars($_POST['income'] ?? '50000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="needs">Needs / essentials</label>
                            <input type="number" step="0.01" class="form-control" id="needs" name="needs" value="<?php echo htmlspecialchars($_POST['needs'] ?? '20000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="wants">Wants / lifestyle</label>
                            <input type="number" step="0.01" class="form-control" id="wants" name="wants" value="<?php echo htmlspecialchars($_POST['wants'] ?? '8000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="savings">Savings goal</label>
                            <input type="number" step="0.01" class="form-control" id="savings" name="savings" value="<?php echo htmlspecialchars($_POST['savings'] ?? '7000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="debt">Debt repayment</label>
                            <input type="number" step="0.01" class="form-control" id="debt" name="debt" value="<?php echo htmlspecialchars($_POST['debt'] ?? '5000', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" name="plan_budget">Plan Budget</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Budget result</h2>
                    <?php if ($budget !== null): ?>
                        <div class="h2 mb-2 <?php echo $budget['remaining'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo number_format($budget['remaining'], 2); ?>
                        </div>
                        <p class="mb-2">Status: <strong><?php echo htmlspecialchars($budget['health'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                        <p class="mb-0">Savings rate: <strong><?php echo number_format($budget['savings_rate'], 1); ?>%</strong></p>
                    <?php else: ?>
                        <p class="text-muted">Submit the budget form to calculate the monthly remainder and savings rate.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="h5 mb-3">Best-practice allocation</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Needs first</strong>
                        <div class="text-muted">Cover housing, food, transport, and mandatory payments first.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Debt second</strong>
                        <div class="text-muted">Keep repayment steady to reduce credit pressure.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Savings third</strong>
                        <div class="text-muted">Automate savings so the plan remains consistent.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once("footer.php"); ?>
