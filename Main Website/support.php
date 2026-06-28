<?php
include_once("header.php");
?>
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h3 mb-3">Support</h1>
                        <p class="mb-0">For deployment help, database import issues, or login troubleshooting, check the SQL schema and the updated auth files first.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h5 mb-3">Quick Fixes</h2>
                        <ul class="mb-0">
                            <li>Import <code>crmcrude.sql</code> into a database named <code>creditcrmdb</code>.</li>
                            <li>Update the public site login to use the <code>users</code> table.</li>
                            <li>Open the dashboard from <code>Subscription Modal/dashboard.php</code>.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once("footer.php"); ?>
