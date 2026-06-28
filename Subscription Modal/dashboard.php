<?php 
include_once("header.php");
?>

<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-purple">Creditworthiness Dashboard</h1>
</div>

<div class="row">
    <!-- Payment History Card -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Payment History</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">Last payment: $500</div>
                <i class="fas fa-credit-card float-right custom-icon"></i>
            </div>
        </div>
    </div>

    <!-- Credit Score Card -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Credit Score</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">Credit Score: 750</div>
                <i class="fas fa-chart-line float-right custom-icon"></i>
            </div>
        </div>
    </div>

    <!-- Credit Score Improvement Recommendations -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Improvement Recommendations</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">Suggestions: Lower credit utilization</div>
                <i class="fas fa-lightbulb float-right custom-icon"></i>
            </div>
        </div>
    </div>
</div>



<!-- Resource Center/Blog Section -->
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-body">
                <h2 class="h5 mb-4 text-purple">Credit Score Improvement Resource Center</h2>
                <div class="row">
                    <!-- Credit Improvement Tips Card -->
                    <div class="col-lg-4 mb-4">
                        <div class="card border-left-purple shadow h-100 py-2">
                            <div class="card-body">
                                <h5 class="card-title">Credit Improvement Tips</h5>
                                <p class="card-text">Discover tips and advice to improve your credit score, manage debt, and enhance your financial health.</p>
                                <a href="#" class="btn btn-danger" data-toggle="modal" data-target="#improvementTipsModal"><i class="fas fa-lightbulb"></i> Explore</a>
                            </div>
                        </div>
                    </div>
                    <!-- Financial Behavior Updates Card -->
                    <div class="col-lg-4 mb-4">
                        <div class="card border-left-purple shadow h-100 py-2">
                            <div class="card-body">
                                <h5 class="card-title">Financial Behavior Updates</h5>
                                <p class="card-text">Stay up-to-date with the latest news on personal finance, credit score trends, and financial regulations.</p>
                                <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#financialUpdatesModal"><i class="fas fa-newspaper"></i> Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- Credit Management Tools Card -->
                    <div class="col-lg-4 mb-4">
                        <div class="card border-left-purple shadow h-100 py-2">
                            <div class="card-body">
                                <h5 class="card-title">Credit Management Tools</h5>
                                <p class="card-text">Access tools and resources to help you monitor and manage your credit score, including budgeting and debt management tips.</p>
                                <a href="#" class="btn btn-success" data-toggle="modal" data-target="#creditToolsModal"><i class="fas fa-tools"></i> Explore</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Credit Score Improvement Tools -->
<div class="container">
    <div class="row">
        <!-- Credit Score Calculator Form -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-4 text-purple">Credit Score Calculator</h2>
                    <form id="creditScoreCalculatorForm" class="w-100">
                        <div class="form-group">
                            <label for="income" class="text-muted">Monthly Income (in rupees)</label>
                            <input type="number" class="form-control" id="income" name="income" required>
                        </div>
                        <div class="form-group">
                            <label for="debts" class="text-muted">Total Debt Amount (in rupees)</label>
                            <input type="number" class="form-control" id="debts" name="debts" required>
                        </div>
                        <div class="form-group">
                            <label for="paymentHistory" class="text-muted">Payment History (in months)</label>
                            <input type="number" class="form-control" id="paymentHistory" name="paymentHistory" required>
                        </div>
                        <div class="form-group">
                            <label for="creditUtilization" class="text-muted">Credit Utilization Rate (%)</label>
                            <input type="number" class="form-control" id="creditUtilization" name="creditUtilization" required>
                        </div>
                        <button type="submit" class="btn btn-purple btn-block">Calculate Credit Score</button>
                    </form>
                    <p class="text-muted mt-3">Use this tool to estimate your potential credit score based on your income, debts, and payment behavior. Results may vary based on specific credit reporting factors.</p>
                </div>
            </div>
        </div>

        <!-- Credit Score Result -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title text-purple">Credit Score Result</h5>
                    <div id="creditScoreResult" style="text-align: center;"></div>
                    <!-- Speedometer Display -->
                    <canvas id="creditScoreGauge" width="600" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
        // Speedometer Setup (Horizontal Version)
        const canvas = document.getElementById('creditScoreGauge');
        const ctx = canvas.getContext('2d');
        const centerX = canvas.width / 2;
        const centerY = canvas.height / 2; 
        const radius = 90;
        const startAngle = Math.PI * 0.25;
        const endAngle = Math.PI * 1.75; 

        // Draw the Speedometer
        function drawSpeedometer(score) {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Draw the outer arc (Speedometer protector)
            ctx.beginPath();
            ctx.arc(centerX, centerY, radius, startAngle, endAngle, false);
            ctx.lineWidth = 10;
            ctx.strokeStyle = '#d3d3d3';
            ctx.stroke();

            // Draw the scale (marks)
            const marks = 9; // For 0 to 900
            for (let i = 0; i <= marks; i++) {
                const angle = startAngle + (i * (endAngle - startAngle)) / marks;
                const x1 = centerX + (radius - 10) * Math.cos(angle);
                const y1 = centerY + (radius - 10) * Math.sin(angle);
                const x2 = centerX + (radius - 15) * Math.cos(angle);
                const y2 = centerY + (radius - 15) * Math.sin(angle);
                ctx.beginPath();
                ctx.moveTo(x1, y1);
                ctx.lineTo(x2, y2);
                ctx.strokeStyle = '#333';
                ctx.lineWidth = 2;
                ctx.stroke();
                
                // Label the marks with the score value
                if (i < marks) {
                    const value = i * 100;
                    const labelAngle = angle - Math.PI / 20;
                    const labelX = centerX + (radius - 30) * Math.cos(labelAngle);
                    const labelY = centerY + (radius - 30) * Math.sin(labelAngle);
                    ctx.font = '14px Arial';
                    ctx.fillStyle = '#333';
                    ctx.fillText(value, labelX - 10, labelY + 5); 
                }
            }

            // Draw the needle
            const needleAngle = startAngle + ((score / 900) * (endAngle - startAngle));
            const needleX = centerX + (radius - 20) * Math.cos(needleAngle);
            const needleY = centerY + (radius - 20) * Math.sin(needleAngle);
            ctx.beginPath();
            ctx.moveTo(centerX, centerY);
            ctx.lineTo(needleX, needleY);
            ctx.strokeStyle = 'red';
            ctx.lineWidth = 3;
            ctx.stroke();

            // Draw the speed score text
            ctx.font = '20px Arial';
            ctx.fillStyle = 'black';
            ctx.fillText(`${score}`, centerX - 15, centerY + 50);
        }

        function animateNeedle(score) {
            let currentScore = 0;
            let step = 1;

            const interval = setInterval(() => {
                currentScore += step;
                if (currentScore >= score) {
                    currentScore = score;
                    clearInterval(interval);
                }
                drawSpeedometer(currentScore);
            }, 10);
        }

        // Form submission event to calculate score
        document.getElementById('creditScoreCalculatorForm').addEventListener('submit', function (event) {
            event.preventDefault(); 

            // Get input values
            const income = parseFloat(document.getElementById('income').value);
            const debts = parseFloat(document.getElementById('debts').value);
            const paymentHistory = parseFloat(document.getElementById('paymentHistory').value);
            const creditUtilization = parseFloat(document.getElementById('creditUtilization').value);

            // Example simple calculation for credit score (out of 900)
            const score = Math.min(
                Math.max(0, (income / 10000) * 300 + (paymentHistory / 12) * 300 - (debts / 10000) * 200 - (creditUtilization / 100) * 100),
                900
            ).toFixed(0);

            // Display the result (only one display)
            document.getElementById('creditScoreResult').innerHTML = `<h3>Calculated Credit Score: ${score}</h3>`;

            // Animate the needle movement
            animateNeedle(parseInt(score));
        });
    </script>

<!-- End of Main Content -->
<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
<i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header text-white bg-purple">
                <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-purple text-white bg-purple" href="logout.php"> Logout</a>
            </div>
        </div>
    </div>
</div>

<!-- Credit Improvement Tips Modal -->
<div class="modal fade" id="improvementTipsModal" tabindex="-1" role="dialog" aria-labelledby="improvementTipsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header text-white bg-purple">
                <h5 class="modal-title" id="improvementTipsModalLabel">Credit Improvement Tips</h5>
                <button class="close btn-close-purple" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p>1. Pay your bills on time to avoid negative marks on your credit report.</p>
                <p>2. Maintain a low credit utilization ratio (below 30%) to boost your credit score.</p>
                <p>3. Avoid opening multiple new credit accounts in a short period to protect your score.</p>
                <p>4. Regularly check your credit report for errors and dispute any inaccuracies you find.</p>
                <p>5. Keep older accounts open to build a longer credit history.</p>
                <p>6. Reduce outstanding debt, especially high-interest credit card balances.</p>
            </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary bg-primary" type="button" data-dismiss="modal">Close</button>
                </div>
        </div>
    </div>
</div>

<!-- Financial Behavior Updates Modal -->
<div class="modal fade" id="financialUpdatesModal" tabindex="-1" role="dialog" aria-labelledby="financialUpdatesModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header text-white bg-purple">
                <h5 class="modal-title" id="financialUpdatesModalLabel">Financial Behavior Updates</h5>
                <button class="close btn-close-purple" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Stay updated with the latest trends and changes in financial behavior that can affect your credit score:</p>
                <ul>
                    <li>Regulatory changes impacting consumer credit and credit reporting.</li>
                    <li>New credit scoring models and how they impact lending decisions.</li>
                    <li>Trends in consumer debt and how they may affect credit health.</li>
                    <li>Tips for improving creditworthiness, such as alternative credit data use.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary bg-success" type="button" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Credit Management Tools Modal -->
<div class="modal fade" id="creditToolsModal" tabindex="-1" role="dialog" aria-labelledby="creditToolsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header text-white bg-purple">
                <h5 class="modal-title" id="creditToolsModalLabel">Credit Management Tools</h5>
                <button class="close btn-close-purple" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Utilize these tools to better manage and improve your credit score:</p>
                <ul>
                    <li>Credit score tracking tools to monitor your credit health.</li>
                    <li>Debt management apps to help pay down high-interest debt.</li>
                    <li>Credit utilization calculators to help maintain a low utilization rate.</li>
                    <li>Budgeting tools to ensure you can make timely payments and manage expenses.</li>
                    <li>Credit report dispute services for handling errors or inaccuracies.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary bg-danger" type="button" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Credit Score Calculation Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script>
    document.getElementById("creditScoreCalculatorForm").addEventListener("submit", function(event) {
        event.preventDefault();

        // Get the form values
        var income = parseFloat(document.getElementById("income").value);
        var debts = parseFloat(document.getElementById("debts").value);
        var paymentHistory = parseInt(document.getElementById("paymentHistory").value);
        var creditUtilization = parseFloat(document.getElementById("creditUtilization").value);

        // Simple score calculation logic
        var creditScore = 600 + (income * 0.01) - (debts * 0.02) + (paymentHistory * 0.5) - (creditUtilization * 0.1);

        // Limit the score between 300 and 850
        creditScore = Math.max(300, Math.min(850, creditScore));

        // Display the result
        document.getElementById("creditScoreResult").innerHTML = "Your Estimated Credit Score: <strong>" + Math.round(creditScore) + "</strong>";

        // Create the speedometer (gauge) chart
        var ctx = document.getElementById("creditScoreGauge").getContext('2d');
        var creditGauge = new Chart(ctx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [creditScore - 300, 850 - creditScore],
                    backgroundColor: [
                        'rgba(128, 0, 128, 1)', 
                        'rgba(192, 192, 192, 0.5)' 
                    ],
                    borderWidth: 0,
                    borderColor: 'transparent'
                }]
            },
            options: {
                responsive: true,
                cutoutPercentage: 80,
                rotation: Math.PI,
                circumference: Math.PI,
                tooltips: { enabled: false },
                legend: { display: false },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuad'
                },
                plugins: {
                    datalabels: {
                        display: true,
                        color: '#333',
                        font: {
                            size: 25,
                            weight: 'bold'
                        },
                        formatter: function(value, ctx) {
                            return Math.round(creditScore);
                        }
                    }
                }
            }
        });
    });
</script>

<style>
    h1, h2, h3, h4, h5, h6 {
        color: #800080; 
    }

    #creditScoreGauge {
        width: 100%;
        height: 250px;
        max-width: 350px;
        margin: 0 auto;
        display: block;
        border-radius: 50%;
    }

    #creditScoreResult {
        font-size: 1.5em;
        font-weight: bold;
        color: #2c3e50;
        text-align: center;
        margin-top: 15px;
    }

    .card-body {
        text-align: center;
    }

    .btn-purple {
        background-color: #800080;
        color: white;
    }

    .btn-purple:hover {
        background-color: #5e005e;
    }
</style>

<?php include_once("footer.php"); ?>
