<?php
include_once("header.php");

$pageTitle = $pageTitle ?? 'CreditCRM Module';
$pageHeading = $pageHeading ?? 'Module';
$pageSummary = $pageSummary ?? '';
$pageFeatures = $pageFeatures ?? [];
$pageActions = $pageActions ?? [];
?>
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800"><?php echo htmlspecialchars($pageHeading, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p class="text-muted mb-0"><?php echo htmlspecialchars($pageSummary, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>

    <div class="row">
        <?php foreach ($pageFeatures as $feature): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-2">
                            <?php echo htmlspecialchars($feature['eyebrow'] ?? 'Feature', ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <h5 class="card-title"><?php echo htmlspecialchars($feature['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h5>
                        <p class="card-text mb-0"><?php echo htmlspecialchars($feature['body'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($pageActions)): ?>
        <div class="card shadow-sm border-0 mt-2">
            <div class="card-body">
                <div class="row g-3">
                    <?php foreach ($pageActions as $action): ?>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <a href="<?php echo htmlspecialchars($action['href'] ?? '#', ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-light btn-block text-left border">
                                <strong><?php echo htmlspecialchars($action['title'] ?? 'Action', ENT_QUOTES, 'UTF-8'); ?></strong>
                                <div class="small text-muted"><?php echo htmlspecialchars($action['body'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php include_once("footer.php"); ?>
