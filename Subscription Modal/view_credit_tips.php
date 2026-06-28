<?php
$pageTitle = 'CreditCRM - Credit Tips';
include_once("header.php");

$tipSets = [
    'payment' => [
        ['title' => 'Always pay on time', 'body' => 'Late payments are one of the biggest score impacts. Set alerts or auto-pay where possible.'],
        ['title' => 'Keep older accounts active', 'body' => 'A longer account history helps the score profile stay stable.'],
        ['title' => 'Review statements monthly', 'body' => 'Catch errors early and keep your repayment record clean.'],
    ],
    'utilization' => [
        ['title' => 'Stay below 30%', 'body' => 'Lower utilization is healthier and easier to sustain.'],
        ['title' => 'Pay before the statement closes', 'body' => 'Balances reported to bureaus matter more than the final due date alone.'],
        ['title' => 'Spread usage carefully', 'body' => 'Avoid maxing out a single card while others stay idle.'],
    ],
    'growth' => [
        ['title' => 'Add small positive credit history', 'body' => 'A balanced mix of revolving and installment behavior can help over time.'],
        ['title' => 'Avoid unnecessary hard checks', 'body' => 'Multiple inquiries can weaken your profile briefly.'],
        ['title' => 'Track your progress monthly', 'body' => 'Small gains compound when you keep monitoring.'],
    ],
];
$goal = $_GET['goal'] ?? 'payment';
$goal = array_key_exists($goal, $tipSets) ? $goal : 'payment';
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Credit Tips</h1>
            <p class="text-muted mb-0">Practical guidance organized by the area you want to improve first.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="get" action="view_credit_tips.php" class="form-inline">
                <label class="mr-2 font-weight-bold" for="goal">Focus area</label>
                <select class="form-control mr-2" id="goal" name="goal">
                    <option value="payment" <?php echo $goal === 'payment' ? 'selected' : ''; ?>>Payment history</option>
                    <option value="utilization" <?php echo $goal === 'utilization' ? 'selected' : ''; ?>>Credit utilization</option>
                    <option value="growth" <?php echo $goal === 'growth' ? 'selected' : ''; ?>>Score growth</option>
                </select>
                <button type="submit" class="btn btn-outline-primary">Show Tips</button>
            </form>
        </div>
    </div>

    <div class="row">
        <?php foreach ($tipSets[$goal] as $tip): ?>
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-2">Tip</div>
                        <h5 class="card-title"><?php echo htmlspecialchars($tip['title'], ENT_QUOTES, 'UTF-8'); ?></h5>
                        <p class="card-text mb-0"><?php echo htmlspecialchars($tip['body'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="h5 mb-3">3-step checklist</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Week 1</strong>
                        <div class="text-muted">Set payment reminders and review all balances.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Week 2</strong>
                        <div class="text-muted">Reduce one high-balance account and keep utilization below target.</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <strong>Week 3</strong>
                        <div class="text-muted">Log progress in the tracker and adjust the plan if needed.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once("footer.php"); ?>
