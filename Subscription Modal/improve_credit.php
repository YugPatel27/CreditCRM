<?php
$pageTitle = 'CreditCRM - Improve Credit';
include_once("header.php");

$result = null;
$recommendations = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['analyze'])) {
    $onTimePayments = (int) ($_POST['on_time_payments'] ?? 0);
    $utilization = (float) ($_POST['utilization'] ?? 0);
    $openAccounts = (int) ($_POST['open_accounts'] ?? 0);
    $inquiries = (int) ($_POST['hard_inquiries'] ?? 0);
    $historyMonths = (int) ($_POST['history_months'] ?? 0);

    $score = 0;
    $score += min(30, $onTimePayments * 3);
    $score += max(0, 30 - ($utilization / 2));
    $score += min(15, $historyMonths / 4);
    $score += max(0, 15 - ($inquiries * 3));
    $score += min(10, $openAccounts * 2);

    $score = (int) max(0, min(100, round($score)));

    if ($utilization > 30) {
        $recommendations[] = 'Lower utilization below 30% first.';
    }
    if ($onTimePayments < 12) {
        $recommendations[] = 'Build a longer streak of on-time payments.';
    }
    if ($inquiries > 2) {
        $recommendations[] = 'Avoid new hard inquiries for a few months.';
    }
    if ($historyMonths < 24) {
        $recommendations[] = 'Keep older accounts open to strengthen history.';
    }
    if ($openAccounts < 2) {
        $recommendations[] = 'Maintain at least one active revolving account and one installment account if possible.';
    }

    $result = [
        'score' => $score,
        'label' => $score >= 80 ? 'Strong' : ($score >= 60 ? 'Moderate' : 'Needs Attention'),
    ];
}
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Improve Credit</h1>
            <p class="text-muted mb-0">Analyze your current habits and get a focused improvement plan.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Credit improvement analyzer</h2>
                    <form method="post" action="improve_credit.php">
                        <div class="form-group">
                            <label for="on_time_payments">On-time payments last 12 months</label>
                            <input type="number" class="form-control" id="on_time_payments" name="on_time_payments" min="0" max="12" value="<?php echo htmlspecialchars($_POST['on_time_payments'] ?? '10', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="utilization">Current credit utilization %</label>
                            <input type="number" class="form-control" id="utilization" name="utilization" min="0" max="100" step="0.1" value="<?php echo htmlspecialchars($_POST['utilization'] ?? '28', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="open_accounts">Open active accounts</label>
                            <input type="number" class="form-control" id="open_accounts" name="open_accounts" min="0" value="<?php echo htmlspecialchars($_POST['open_accounts'] ?? '3', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="hard_inquiries">Hard inquiries last 12 months</label>
                            <input type="number" class="form-control" id="hard_inquiries" name="hard_inquiries" min="0" value="<?php echo htmlspecialchars($_POST['hard_inquiries'] ?? '1', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="history_months">Average history length in months</label>
                            <input type="number" class="form-control" id="history_months" name="history_months" min="0" value="<?php echo htmlspecialchars($_POST['history_months'] ?? '30', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" name="analyze">Analyze Credit Health</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Result</h2>
                    <?php if ($result !== null): ?>
                        <div class="display-4 font-weight-bold text-primary"><?php echo (int) $result['score']; ?>/100</div>
                        <p class="mb-3">Status: <strong><?php echo htmlspecialchars($result['label'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                        <ul class="mb-0">
                            <?php if (!empty($recommendations)): ?>
                                <?php foreach ($recommendations as $recommendation): ?>
                                    <li><?php echo htmlspecialchars($recommendation, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>Keep following your current habits and track monthly progress.</li>
                            <?php endif; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted">Submit the form to generate a personalized improvement plan.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="h5 mb-3">Action plan</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>1. Lower utilization</strong>
                        <div class="text-muted">Pay balances before statement close dates.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>2. Build history</strong>
                        <div class="text-muted">Keep accounts active and payments on time.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>3. Track monthly</strong>
                        <div class="text-muted">Use the score tracker to log progress.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once("footer.php"); ?>
